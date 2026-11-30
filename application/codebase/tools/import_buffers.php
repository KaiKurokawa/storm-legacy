<?php
require_once __DIR__ . "/../common/bootstrap.php";

/* ====================================================================== */
/* Разовый перенос рабочих буферов в MariaDB                              */
/* ====================================================================== */
/*
 * Скрипт читает старые файлы только во время миграции. Обычные страницы
 * должны использовать BufferStore и никогда не обращаться к этим файлам.
 * Повторный запуск не затирает уже созданный буфер.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . "/../common/storage/buffer_store.php";

function elementToData(DOMElement $element)
{
    $children = array();
    $directText = '';

    foreach ($element->childNodes as $child) {
        if ($child instanceof DOMElement) {
            $name = $child->tagName;

            if (!isset($children[$name])) {
                $children[$name] = array();
            }

            $children[$name][] = elementToData($child);

        } elseif ($child instanceof DOMText
            || $child instanceof DOMCdataSection) {
            $directText .= $child->nodeValue;
        }
    }

    $attributes = array();

    foreach ($element->attributes as $attribute) {
        $attributes[$attribute->name] = $attribute->value;
    }

    return array(
        'text' => $children && trim($directText) === ''
            ? '' : $directText,
        'children' => $children,
        'attributes' => $attributes,
    );
}

$apply = isset($argv[1]) && $argv[1] === '--apply';
$root = $apply && isset($argv[2]) ? $argv[2]
    : (!$apply && isset($argv[1]) ? $argv[1] : appConfig('paths', 'legacy_buffers'));

if (!$root || !is_dir($root)) {
    fwrite(STDERR, "Каталог старых буферов не найден.\n");
    exit(1);
}

$root = rtrim(realpath($root), DIRECTORY_SEPARATOR);
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(
        $root,
        FilesystemIterator::SKIP_DOTS
    )
);
$buffers = array();

foreach ($iterator as $file) {
    if (strtolower($file->getExtension()) !== 'xml') {
        continue;
    }

    $document = new DOMDocument();

    if (!@$document->load($file->getPathname())) {
        fwrite(STDERR, 'Не удалось прочитать: '
            . $file->getPathname() . "\n");
        exit(1);
    }

    $key = substr($file->getPathname(), strlen($root) + 1);
    $key = str_replace(DIRECTORY_SEPARATOR, '/', $key);
    $key = substr($key, 0, -4);
    if (strpos($key, 'xml/') === 0) {
        fwrite(STDERR, "Передайте каталог самих XML-файлов, а не его родителя: $root\n");
        exit(1);
    }
    $buffers[$key] = array(
        'data' => array(
            'root' => $document->documentElement->tagName,
            'node' => elementToData($document->documentElement),
        ),
        'modified_at' => gmdate('Y-m-d H:i:s', $file->getMTime()),
    );
}

ksort($buffers);
if (!$buffers) {
    fwrite(STDERR, "XML-файлы не найдены; миграция не выполнялась.\n");
    exit(1);
}

$store = null;
if ($apply) {
    $database = BufferStore::connectFromEnvironment();
    $legacyTables = array(
        'users', 'contacts', 'informations', 'warning_active', 'ufo', 'skfo'
    );
    $check = $database->prepare(
        'SELECT COUNT(*) FROM information_schema.tables '
        . 'WHERE table_schema = DATABASE() AND table_name = ?'
    );
    $missingTables = array();
    foreach ($legacyTables as $table) {
        $check->execute(array($table));
        if ((int) $check->fetchColumn() === 0) {
            $missingTables[] = $table;
        }
    }
    if ($missingTables) {
        throw new RuntimeException(
            'Нет старых таблиц: ' . implode(', ', $missingTables)
            . '. Сначала восстановите исходный дамп MySQL.'
        );
    }

    $migration = __DIR__ . "/../data/migrations/02_bulletin_buffers.sql";
    $sql = file_get_contents($migration);
    if ($sql === false) {
        throw new RuntimeException('Не найден SQL-файл миграции: ' . $migration);
    }
    $sql = preg_replace('/^--[^\r\n]*/m', '', $sql);
    foreach (explode(';', $sql) as $statement) {
        if (trim($statement) !== '') {
            $database->exec($statement);
        }
    }
    $store = new BufferStore($database);
}

foreach ($buffers as $key => $buffer) {
    $status = 'готов к переносу';

    if ($apply) {
        if ($store->load($key) !== null) {
            $status = 'уже существует';

        } else {
            $store->import(
                $key, $buffer['data'], $buffer['modified_at']
            );
            $status = 'перенесён';
        }
    }

    echo $key . ': ' . $status . "\n";
}

echo 'Всего буферов: ' . count($buffers) . "\n";

if ($apply) {
    $required = array(
        'MapLegend', 'norma-skfo', 'norma-ufo', 'signature',
        'skfo', 'skfotest', 'table-skfo', 'table-ufo',
        'ufo', 'ufotest', 'warning',
    );
    foreach (array('skfo', 'ufo') as $area) {
        foreach (array('agro', 'envwaste', 'regions', 'rivers', 'sea', 'synoptic') as $part) {
            $required[] = 'xml_parts/' . $area . '_' . $part;
        }
    }

    $missing = array();
    foreach ($required as $key) {
        if ($store->load($key) === null) {
            $missing[] = $key;
        }
    }
    if ($missing) {
        fwrite(STDERR, 'Не хватает обязательных буферов: ' . implode(', ', $missing) . "\n");
        exit(1);
    }
    echo "Обязательные буферы (23): OK\n";
}
