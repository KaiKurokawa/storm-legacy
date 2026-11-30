<?php

/* ====================================================================== */
/* Проверка запуска импорта без записи                                    */
/* ====================================================================== */
/*
 * Проверяет подключения CLI-инструмента и разбор XML из временной папки.
 * Ключ --apply не передаётся, соединение с БД не открывается.
 */

$root = sys_get_temp_dir() . '/storm-import-layout-' . uniqid('', true);
$file = $root . '/layout.xml';
mkdir($root);

try {
    file_put_contents($file, '<test><value>example</value></test>');
    chdir(sys_get_temp_dir());
    $output = array();
    $status = 0;
    exec(
        escapeshellarg(PHP_BINARY) . ' '
            . escapeshellarg(__DIR__ . '/../tools/import_buffers.php')
            . ' ' . escapeshellarg($root) . ' 2>&1',

        $output,
        $status
    );

    if ($status !== 0
        || strpos(implode("\n", $output), 'layout:') === false) {
        throw new RuntimeException('Импорт не запускается без записи.');
    }

    echo "Импорт: пробный запуск без записи проверен.\n";

} finally {
    unlink($file);
    rmdir($root);
}
