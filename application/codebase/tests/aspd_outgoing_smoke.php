<?php
if (!isset($argv[1])) {
    $recipients = array(
        'operator@example.org', 'operator@skgmc',
        "operator@skgmc\r\nRCPT TO:<other@skgmc>",
        "operator@skgmc\n", 'operator@skgmc>'
    );
    foreach ($recipients as $recipient) {
        passthru(escapeshellarg(PHP_BINARY) . ' '
            . escapeshellarg(__FILE__) . ' '
            . escapeshellarg(base64_encode($recipient)), $status);
        if ($status !== 0) exit($status);
    }
    echo "ASPD outgoing smoke OK\n";
    exit;
}
putenv('APPLICATION__INTEGRATION__ASPD__OUTGOING_EMAIL='
    . base64_decode($argv[1]));
require_once __DIR__ . "/../common/helpers/filesystem.php";
require_once __DIR__ . "/../bulletins/helpers/outgoing_mail.php";

function assertAspd($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}

function aspdTestTransport($recipient, $name, $contents)
{
    $GLOBALS['aspdTestCalls']++;
    assertAspd($recipient === 'operator@example.org' || $recipient === 'operator@skgmc', 'recipient');
    assertAspd($contents === '{\\rtf1 test}', 'attachment');
    return array($GLOBALS['aspdTestResult'], '');
}

$GLOBALS['aspdTestCalls'] = 0;

if (!smtpValidAddress(appConfig('aspd', 'outgoing_email'))) {
    $result = sendAspdOutgoing('/missing-source', 'invalid.rtf',
        '/missing-archive', 'aspdTestTransport', '/missing-aspd');
    assertAspd($result[0] === 'failed' && $GLOBALS['aspdTestCalls'] === 0,
        'reject invalid recipient');
    exit;
}

$root = sys_get_temp_dir() . '/storm-aspd-' . uniqid('', true);
$source = $root . '/source';
$archive = $root . '/archive';
$aspd = $root . '/aspd';
$dated = $aspd . '/' . (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y/m/d');
ensureStorageDirectory($source);

$GLOBALS['aspdTestCalls'] = 0;
try {
    foreach (array('failed', 'unknown', 'accepted') as $outcome) {
        $filename = $outcome . '.rtf';
        $path = $source . '/' . $filename;
        file_put_contents($path, '{\\rtf1 test}');
        $GLOBALS['aspdTestResult'] = $outcome;
        $result = sendAspdOutgoing($source, $filename, $archive, 'aspdTestTransport', $aspd);
        assertAspd($result[0] === $outcome, 'delivery outcome');
        if ($outcome === 'accepted') {
            completeAspdOutgoing($source, $filename, $archive);
        }
        assertAspd(is_file($archive . '/' . $filename), 'archive copy');
        assertAspd(is_file($path), 'source retention');
        assertAspd(file_get_contents($dated . '/' . $filename) === '{\\rtf1 test}', 'dated copy');
        if ($outcome === 'unknown' || $outcome === 'accepted') {
            $calls = $GLOBALS['aspdTestCalls'];
            $retry = sendAspdOutgoing($source, $filename, $archive, 'aspdTestTransport', $aspd);
            assertAspd($retry[0] === $outcome && $GLOBALS['aspdTestCalls'] === $calls, 'blocked retry');
        }
    }
    file_put_contents($source . '/collision.rtf', '{\\rtf1 test}');
    file_put_contents($dated . '/collision.rtf', 'existing');
    $calls = $GLOBALS['aspdTestCalls'];
    $result = sendAspdOutgoing($source, 'collision.rtf', $archive, 'aspdTestTransport', $aspd);
    assertAspd($result[0] === 'failed' && $GLOBALS['aspdTestCalls'] === $calls, 'collision prevents sending');
    assertAspd(file_get_contents($dated . '/collision.rtf') === 'existing', 'collision preserves existing file');
} finally {
    foreach (array($source, $archive) as $directory) {
        if (is_dir($directory)) {
            foreach (glob($directory . '/*') as $file) unlink($file);
            foreach (glob($directory . '/.aspd-mail-*') as $file) unlink($file);
            foreach (glob($directory . '/.mail-lock-*') as $file) unlink($file);
            rmdir($directory);
        }
    }
    if (is_dir($aspd)) {
        $items = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($aspd, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($items as $item) {
            if ($item->isDir()) rmdir($item->getPathname()); else unlink($item->getPathname());
        }
        rmdir($aspd);
    }
    rmdir($root);
}
