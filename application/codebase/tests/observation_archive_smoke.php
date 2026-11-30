<?php
// Временные каталоги, без БД и без обращения к рабочему архиву.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/bulletins/helpers/observation_archive.php';
$root = sys_get_temp_dir() . '/observation-archive-' . uniqid('', true);
mkdir($root);
function archiveAssert($condition, $message)
{
    if (!$condition) { throw new RuntimeException($message); }
}
try {
    archiveAssert(prepareObservationArchive($root . '/documents', '12/А') === 'ready', 'Не создан каталог');
    $old = $root . '/documents/12-А';
    file_put_contents($old . '/report.pdf', 'document');
    archiveAssert(prepareObservationArchive($root . '/documents', '12/А', '12/А') === 'ready', 'Существующий каталог не принят');
    archiveAssert(prepareObservationArchive($root . '/documents', '13/А', '12/А') === 'ready', 'Не выполнено переименование');
    $renamed = $root . '/documents/13-А';
    archiveAssert(file_get_contents($renamed . '/report.pdf') === 'document' && !is_dir($old), 'Потеряны документы');
    mkdir($root . '/documents/14-А');
    archiveAssert(prepareObservationArchive($root . '/documents', '14/А', '13/А') === 'rename_failed', 'Не выявлен конфликт каталогов');
    archiveAssert(file_get_contents($renamed . '/report.pdf') === 'document', 'Изменены документы при конфликте');
    file_put_contents($root . '/blocked', 'not a directory');
    archiveAssert(prepareObservationArchive($root . '/blocked/region/DONESENIE', '12-2049/1', '12-2049/1') === 'unavailable', 'Недоступный архив вызвал ошибку');
    // Именно сообщение после сохранения должно оставаться доступным при сбое архива.
    $archiveStatus = 'unavailable';
    ob_start();
    require dirname(__DIR__) . '/bulletins/templates/observation_saved.php';
    $markup = ob_get_clean();
    archiveAssert(strpos($markup, 'Донесение сохранено') !== false
        && strpos($markup, 'Каталог документов сейчас недоступен') !== false
        && strpos($markup, 'http-equiv="refresh"') === false, 'Неверное сообщение о частичном результате');
    echo "Архив донесений: создание, переименование, сохранность файлов и недоступный каталог проверены без БД.\n";
} finally {
    foreach (array($root . '/documents/13-А/report.pdf', $root . '/documents/12-А/report.pdf', $root . '/blocked') as $file) {
        if (is_file($file)) { unlink($file); }
    }
    foreach (array($root . '/documents/14-А', $root . '/documents/13-А', $root . '/documents/12-А', $root . '/documents', $root) as $directory) {
        if (is_dir($directory)) { rmdir($directory); }
    }
}
