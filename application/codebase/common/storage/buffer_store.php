<?php
require_once __DIR__ . "/../bootstrap.php";
require_once __DIR__ . '/../database.php';

/* ====================================================================== */
/* Буферы бюллетеней (MariaDB)                                             */
/* ====================================================================== */
/*
 * Буфер хранит редактируемое состояние под постоянным ключом. Публикация
 * копирует его в отдельную неизменяемую ревизию. Хранилище не знает о
 * прежнем файловом формате и принимает обычные массивы PHP.
 */

class BufferStore
{
    private $database;

    public function __construct(PDO $database)
    {
        $this->database = $database;
        $this->database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public static function fromEnvironment()
    {
        return new self(self::connectFromEnvironment());
    }

    public static function connectFromEnvironment()
    {
        return databaseConnection();
    }

    public function load($key)
    {
        $statement = $this->database->prepare(
            'SELECT data_json, revision, updated_at, updated_by '
            . 'FROM bulletin_buffer WHERE buffer_key = ?'
        );
        $statement->execute(array($key));
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return array(
            'data' => $this->decode($row['data_json']),
            'revision' => (int) $row['revision'],
            'updated_at' => $row['updated_at'],
            'updated_by' => $row['updated_by'],
        );
    }

    public function import($key, array $data, $modifiedAt)
    {
        $statement = $this->database->prepare(
            'INSERT INTO bulletin_buffer '
            . '(buffer_key, data_json, revision, updated_at, updated_by) '
            . 'VALUES (?, ?, 1, ?, ?) '
            . 'ON DUPLICATE KEY UPDATE buffer_key = buffer_key'
        );
        $statement->execute(array(
            $key,
            $this->encode($data),
            $modifiedAt,
            'migration',
        ));
    }

    public function listKeys($prefix)
    {
        $statement = $this->database->prepare(
            'SELECT buffer_key, updated_at FROM bulletin_buffer '
            . 'WHERE buffer_key LIKE ? ORDER BY buffer_key'
        );
        $statement->execute(array($prefix . '%'));
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($key)
    {
        $statement = $this->database->prepare(
            'DELETE FROM bulletin_buffer WHERE buffer_key = ?'
        );
        $statement->execute(array($key));
        return $statement->rowCount() > 0;
    }

    public function save($key, array $data, $user, $expectedRevision = null)
    {
        $json = $this->encode($data);
        $this->database->beginTransaction();

        try {
            $statement = $this->database->prepare(
                'SELECT revision FROM bulletin_buffer '
                . 'WHERE buffer_key = ? FOR UPDATE'
            );
            $statement->execute(array($key));
            $current = $statement->fetchColumn();

            if ($expectedRevision !== null
                && (int) $current !== (int) $expectedRevision) {
                throw new RuntimeException(
                    'Буфер изменён другим пользователем. Обновите страницу.'
                );
            }

            if ($current === false) {
                $statement = $this->database->prepare(
                    'INSERT INTO bulletin_buffer '
                    . '(buffer_key, data_json, revision, updated_at, updated_by) '
                    . 'VALUES (?, ?, 1, UTC_TIMESTAMP(), ?)'
                );
                $statement->execute(array($key, $json, $user));
                $revision = 1;

            } else {
                $statement = $this->database->prepare(
                    'UPDATE bulletin_buffer SET data_json = ?, '
                    . 'revision = revision + 1, '
                    . 'updated_at = UTC_TIMESTAMP(), '
                    . 'updated_by = ? WHERE buffer_key = ?'
                );
                $statement->execute(array($json, $user, $key));
                $revision = (int) $current + 1;
            }

            $this->database->commit();
            return $revision;

        } catch (Exception $error) {
            $this->database->rollBack();
            throw $error;
        }
    }

    public function publish($area, $number, $bufferKey, $user)
    {
        $this->database->beginTransaction();

        try {
            $statement = $this->database->prepare(
                'SELECT data_json, revision FROM bulletin_buffer '
                . 'WHERE buffer_key = ? FOR UPDATE'
            );
            $statement->execute(array($bufferKey));
            $buffer = $statement->fetch(PDO::FETCH_ASSOC);

            if (!$buffer) {
                throw new RuntimeException('Буфер выпуска не найден.');
            }

            $statement = $this->database->prepare(
                'INSERT INTO bulletin_revision '
                . '(area, release_number, data_json, source_revision, '
                . 'published_at, published_by) '
                . 'VALUES (?, ?, ?, ?, UTC_TIMESTAMP(), ?)'
            );
            $statement->execute(array(
                $area,
                $number,
                $buffer['data_json'],
                $buffer['revision'],
                $user,
            ));
            $id = $this->database->lastInsertId();
            $this->database->commit();
            return $id;

        } catch (Exception $error) {
            $this->database->rollBack();
            throw $error;
        }
    }

    public function recordMessage(
        $eventType, $source, $messageType, $priority, $messageText,
        $user, $address
    ) {
        $statement = $this->database->prepare(
            'INSERT INTO bulletin_message '
            . '(created_at, event_type, source, message_type, priority, '
            . 'text, created_by, remote_address) '
            . 'VALUES (UTC_TIMESTAMP(), ?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute(array(
            $eventType, $source, $messageType, $priority,
            $messageText, $user, $address,
        ));
        return $this->database->lastInsertId();
    }

    private function encode(array $data)
    {
        $json = json_encode($data, JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            throw new RuntimeException('Буфер содержит некорректный текст.');
        }

        return $json;
    }

    private function decode($json)
    {
        $data = json_decode($json, true);

        if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('Буфер в базе данных повреждён.');
        }

        return $data;
    }
}
