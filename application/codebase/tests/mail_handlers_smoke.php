<?php
/* ====================================================================== */
/* Полный путь выбранных документов через почтовые обработчики             */
/* ====================================================================== */
/*
 * Используются Mailpit и временные таблицы contacts/log, которые скрывают
 * рабочие таблицы только внутри тестового соединения. Документы живут
 * в отдельном временном каталоге и удаляются вместе с маркерами отправки.
 */
if (!isset($argv[1])) {
    require_once __DIR__ . '/../common/bootstrap.php';
    if (appConfig('mail', 'host') !== 'mail-server'
        || appConfig('mail', 'port') !== 1025) {
        throw new RuntimeException('Проверка разрешена только с Mailpit');
    }
    $root = sys_get_temp_dir() . '/storm-handlers-' . uniqid('', true);
    mkdir($root, 0700);
    $handlers = array(
        'actions/send_mail.php',
        'pages/send_warning_mail.php',
        'pages/send_warning_mail_alternative.php',
        'pages/send_observation_mail.php',
        'pages/send_warning_recipient_list.php',
        'pages/send_observation_recipient_list.php',
    );
    try {
        foreach ($handlers as $index => $handler) {
            foreach (array('first', 'repeat') as $stage) {
                $command = escapeshellarg(PHP_BINARY) . ' '
                    . escapeshellarg(__FILE__) . ' ' . escapeshellarg($handler)
                    . ' ' . escapeshellarg($root . '/case-' . $index)
                    . ' ' . escapeshellarg($stage);
                passthru($command, $status);
                if ($status !== 0) throw new RuntimeException($handler . ': ' . $stage);
            }
        }
    } finally {
        $items = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(
            $root, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($items as $item) {
            if ($item->isDir()) rmdir($item->getPathname());
            else unlink($item->getPathname());
        }
        rmdir($root);
    }
    echo "Почтовые обработчики: все 6 сценариев и повторные POST проверены.\n";
    exit;
}
$handler = $argv[1];
$root = $argv[2];
$stage = $argv[3];
putenv('APPLICATION__STORAGE__ARTIFACTS__PATH=' . $root);
require_once __DIR__ . '/../common/paths.php';
require_once __DIR__ . '/../common/legacy_database.php';
if (appConfig('mail', 'host') !== 'mail-server'
    || appConfig('mail', 'port') !== 1025) exit(1);
foreach (array(
    'CREATE TEMPORARY TABLE contacts (id INT, name TEXT, email TEXT, phone TEXT, comment TEXT)',
    'CREATE TEMPORARY TABLE log (id_warning TEXT, text TEXT, user TEXT, ip TEXT, data TEXT)',
    "INSERT INTO contacts VALUES (1001,'SMTP test','one@example.invalid;two@example.invalid;','000',''),(1002,'SMTP test 2','three@example.invalid','000','')"
) as $query) {
    if (!mysql_query($query)) throw new RuntimeException(mysql_error());
}
$pending = $root . '/pending/';
$mos = strpos($handler, 'observation') !== false ? $pending : $root . '/MOS/';
$filename = basename(dirname($root)) . '-selected_1001.pdf';
$aspd = basename(dirname($root)) . '_ASPD_1001.rtf';
$mosFile = basename(dirname($root)) . '_MOS_1001.rtf';
if ($stage === 'first') {
    ensureStorageDirectory($pending);
    ensureStorageDirectory($mos);
    file_put_contents($pending . $filename, '%PDF-1.4 test');
    file_put_contents($pending . str_replace('.pdf', '.rtf', $filename), '{\\rtf1 original}');
    file_put_contents($pending . 'unselected_1002.pdf', '%PDF-1.4 untouched');
    file_put_contents($pending . $aspd, '{\\rtf1 ASPD}');
    file_put_contents($mos . $mosFile, '{\\rtf1 MOS}');
}
$_SESSION = array('login' => 'smtp-check', 'id' => 1, 'access' => 'root');
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
$_POST = array(
    'mail_send' => '1', 'chk_dir' => $pending, 'folder' => $pending,
    'areaMOS' => $mos, 'mail_str' => array($filename),
    'mail_strASPD' => array($aspd), 'mail_strMOS' => array($mosFile),
    'file_send' => array($filename . '***1001', $filename . '***1002'),
    'number_signal' => 'SMTP-test', 'otherContacts' => '',
);
ob_start();
include __DIR__ . '/../bulletins/' . $handler;
$output = ob_get_clean();
if (preg_match('/Warning:|Fatal error:|Отправка не выполнена|Повтор заблокирован|Ошибка отправки/', $output)
    || !is_file($pending . $filename) || !is_file($pending . $aspd)
    || !is_file($mos . $mosFile)
    || !is_file($pending . str_replace('.pdf', '.rtf', $filename))
    || !is_file($pending . 'unselected_1002.pdf')
    || !is_file($root . '/archive/' . $filename)) {
    fwrite(STDERR, $output);
    exit(1);
}
echo $handler . ': ' . $stage . " OK\n";
