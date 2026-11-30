<?php
// Файловые проверки на временном каталоге, без БД и пользовательских документов.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/common/helpers/document_files.php';
set_error_handler(function ($severity, $message) {
    if (!(error_reporting() & $severity)) { return false; }
    throw new RuntimeException($message);
});
$directory = sys_get_temp_dir() . '/document-list-' . uniqid('', true);
mkdir($directory);
try {
    file_put_contents($directory . '/имя с пробелом.pdf', 'example');
    mkdir($directory . '/folder');
    foreach (array('', $directory . '/missing', null, array()) as $missing) {
        if (documentDirectoryEntries($missing) !== array()) { throw new RuntimeException('Отсутствующий каталог не пуст'); }
    }
    $entries = documentDirectoryEntries($directory);
    if (count($entries) !== 1 || $entries[0]['name'] !== 'имя с пробелом.pdf'
        || $entries[0]['size'] !== 7 || $entries[0]['directory']) {
        throw new RuntimeException('Список файлов повреждён');
    }
    if (count(documentDirectoryEntries($directory, true)) !== 2
        || documentFileNames($directory) !== array('имя с пробелом.pdf')
        || documentFileBytes($directory . '/missing') !== 0
        || documentFileMtime($directory . '/missing') !== 0
        || documentDownload($directory . '/missing') !== false) {
        throw new RuntimeException('Неверная обработка файлов и каталогов');
    }
    echo "Документы: отсутствующие каталоги, вложенные папки, пробелы и кириллица проверены без предупреждений.\n";
} finally {
    unlink($directory . '/имя с пробелом.pdf');
    rmdir($directory . '/folder');
    rmdir($directory);
    restore_error_handler();
}
