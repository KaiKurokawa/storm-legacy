<?php
require_once __DIR__ . '/smtp.php';
require_once __DIR__ . '/../helpers/filesystem.php';

/* ====================================================================== */
/* Документ и результат его отправки                                      */
/* ====================================================================== */
/*
 * Архивная копия появляется до SMTP. Результат хранится для каждой пары
 * «содержимое — адресат», чтобы частичная рассылка не создавала дублей.
 * Удаление выбранного исходника выполняется отдельно, после всей рассылки.
 */
function outgoingDocumentNameValid($filename)
{
    return is_string($filename) && $filename === basename($filename)
        && !preg_match('/[\\\\\r\n\x00]/', $filename)
        && preg_match('/\.(pdf|rtf)$/iD', $filename);
}

function outgoingMailStatePath($archiveDir, $filename, $contents, $recipient,
    $prefix = '.mail-state-')
{
    $key = hash('sha256', $filename . "\0" . $contents . "\0" . $recipient);
    return rtrim($archiveDir, '/\\') . '/' . $prefix . $key;
}

/** Существующий документ никогда не заменяется другим содержимым. */
function storeOutgoingSnapshot($destination, $contents)
{
    if (is_link($destination)) {
        throw new RuntimeException('Архивная копия является ссылкой');
    }
    $file = @fopen($destination, 'x');
    if ($file) {
        $written = fwrite($file, $contents);
        $closed = fclose($file);
        if ($written !== strlen($contents) || !$closed
            || @file_get_contents($destination) !== $contents) {
            @unlink($destination);
            throw new RuntimeException('Не удалось сохранить архивную копию');
        }
    } elseif (!is_file($destination)
        || @file_get_contents($destination) !== $contents) {
        throw new RuntimeException(
            'Архив недоступен или содержит другой файл с таким именем'
        );
    }
}

function sendArchivedAttachment($source, $filename, $recipient, $archiveDir,
    $transport = null, $prefix = '.mail-state-', $beforeSend = null)
{
    if (!outgoingDocumentNameValid($filename)
        || basename($source) !== $filename || !smtpValidAddress($recipient)) {
        return array('failed', 'Некорректное имя документа или адрес получателя');
    }
    if (is_link($source)) {
        return array('failed', 'Исходный документ является ссылкой');
    }
    $archive = rtrim($archiveDir, '/\\') . '/' . $filename;
    $sourceExists = is_file($source);
    $contents = $sourceExists ? @file_get_contents($source)
        : (!is_link($archive) && is_file($archive)
            ? @file_get_contents($archive) : false);
    if ($contents === false) {
        return array('failed', 'Исходный документ недоступен');
    }
    $lock = null;
    try {
        ensureStorageDirectory($archiveDir);
        $lockPath = rtrim($archiveDir, '/\\') . '/.mail-lock-'
            . hash('sha256', $filename);
        if (is_link($lockPath)) {
            throw new RuntimeException('Файл блокировки является ссылкой');
        }
        $lock = @fopen($lockPath, 'c');
        if (!$lock || !flock($lock, LOCK_EX)) {
            throw new RuntimeException('Не удалось заблокировать отправку');
        }
        $state = outgoingMailStatePath(
            $archiveDir, $filename, $contents, $recipient, $prefix
        );
        if (is_link($state)) {
            throw new RuntimeException('Файл состояния является ссылкой');
        }
        $previous = is_file($state)
            ? trim((string) @file_get_contents($state)) : '';
        if ($previous === 'accepted') {
            storeOutgoingSnapshot($archive, $contents);
            return array('accepted', 'Уже принято SMTP; повтор не выполнялся');
        }
        if (file_exists($state) && $previous !== 'failed') {
            return array('unknown', 'Повтор заблокирован: проверьте предыдущую отправку');
        }
        if (!$sourceExists) {
            throw new RuntimeException('Исходный документ отсутствует');
        }
        storeOutgoingSnapshot($archive, $contents);
        if ($beforeSend !== null) call_user_func($beforeSend, $contents);
        if (@file_put_contents($state, 'sending', LOCK_EX) !== 7) {
            throw new RuntimeException('Не удалось записать состояние отправки');
        }
        try {
            $result = $transport === null
                ? smtpSendAttachment($recipient, $filename, $contents)
                : call_user_func($transport, $recipient, $filename, $contents);
        } catch (Exception $error) {
            $result = array('unknown', 'Соединение прервано во время отправки');
        }
        if (!is_array($result) || !isset($result[0], $result[1])
            || !in_array($result[0], array('accepted', 'failed', 'unknown'), true)) {
            $result = array('unknown', 'SMTP не вернул определённый результат');
        }
        if (@file_put_contents($state, $result[0], LOCK_EX)
            !== strlen($result[0])) {
            return array('unknown', 'Результат не записан; проверьте SMTP перед повтором');
        }
        return $result;
    } catch (Exception $error) {
        return array('failed', $error->getMessage());
    } finally {
        if (is_resource($lock)) {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}

/** Проверяет архивную копию и подтверждение SMTP по всем адресатам. */
function completeOutgoingDocument($source, $recipients, $archiveDir,
    $prefix = '.mail-state-')
{
    if (!file_exists($source) && !is_link($source)) return;
    $filename = basename($source);
    $archive = rtrim($archiveDir, '/\\') . '/' . $filename;
    if (!outgoingDocumentNameValid($filename) || is_link($source)
        || is_link($archive) || realpath($source) === realpath($archive)
        || !$recipients) {
        throw new RuntimeException('Нельзя завершить обработку документа');
    }
    $contents = @file_get_contents($source);
    if ($contents === false || @file_get_contents($archive) !== $contents) {
        throw new RuntimeException('Исходник сохранён: архивная копия не проверена');
    }
    foreach (array_unique($recipients) as $recipient) {
        $state = outgoingMailStatePath(
            $archiveDir, $filename, $contents, $recipient, $prefix
        );
        if (is_link($state) || @file_get_contents($state) !== 'accepted') {
            throw new RuntimeException('Исходник сохранён: отправка завершена не всем адресатам');
        }
    }
}

function stopOnOutgoingMailError($result)
{
    if ($result[0] === 'accepted') return;
    $message = $result[0] === 'unknown'
        ? 'Результат неизвестен. Проверьте SMTP перед повтором: '
        : 'Отправка не выполнена: ';
    echo '<p>' . htmlspecialchars(
        $message . $result[1], ENT_QUOTES, 'UTF-8'
    ) . '</p><p>Рассылка остановлена. Необработанные исходники сохранены. '
        . 'Принятые SMTP письма при повторе пропускаются.</p>';
    exit;
}

function completeOutgoingMailBatch($completed, $archiveDir, $protected)
{
    try {
        foreach ($completed as $source => $recipients) {
            if (!in_array($source, $protected, true)) {
                completeOutgoingDocument($source, $recipients, $archiveDir);
            }
        }
    } catch (Exception $error) {
        stopOnOutgoingMailError(array('failed', $error->getMessage()));
    }
}

/** Скрытые поля формы не могут выбирать файлы вне рабочего хранилища. */
function validateOutgoingMailRequest($request, $storageRoot)
{
    $root = realpath($storageRoot);
    try {
        if ($root === false) {
            throw new RuntimeException('Рабочее хранилище недоступно');
        }
        foreach (array('chk_dir', 'folder', 'areaMOS') as $field) {
            if (!isset($request[$field]) || $request[$field] === '') continue;
            $directory = is_string($request[$field])
                ? realpath($request[$field]) : false;
            if ($directory === false || !is_dir($directory)
                || strpos($directory . '/', $root . '/') !== 0) {
                throw new RuntimeException('Каталог рассылки вне рабочего хранилища');
            }
        }
        foreach (array('file', 'fileASPD', 'fileMOS', 'file_send',
            'mail_str', 'mail_strASPD', 'mail_strMOS') as $field) {
            if (!isset($request[$field])) continue;
            if (!is_array($request[$field])) {
                throw new RuntimeException('Некорректный список документов');
            }
            foreach ($request[$field] as $entry) {
                if (!is_string($entry)) {
                    throw new RuntimeException('Некорректное имя документа');
                }
                $parts = explode('***', $entry);
                if (!outgoingDocumentNameValid($parts[0])
                    || (count($parts) > 1
                        && (count($parts) !== 2 || !ctype_digit($parts[1])))) {
                    throw new RuntimeException('Некорректный документ или получатель');
                }
            }
        }
    } catch (Exception $error) {
        stopOnOutgoingMailError(array('failed', $error->getMessage()));
    }
}
