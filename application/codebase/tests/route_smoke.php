<?php
// Каждый сценарий запускается отдельно: настройки неизменны в запросе.
if (!isset($argv[1])) {
    foreach (array('defaults', 'overrides', 'display') as $scenario) {
        passthru(
            escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__)
                . ' ' . escapeshellarg($scenario),

            $status
        );

        if ($status !== 0) {
            exit($status);
        }
    }

    echo "route smoke OK\n";
    exit;
}
function checkRoute($actual, $expected, $label)
{
    if ($actual !== $expected) {
        fwrite(STDERR, $label . ': ' . var_export($actual, true) . "\n");
        exit(1);
    }
}

putenv('APPLICATION__STORAGE__ARTIFACTS__PATH');
putenv('COMMON__STORAGE__ARTIFACTS__NETWORK_PATH');

if ($argv[1] === 'overrides' || $argv[1] === 'display') {
    putenv('APPLICATION__STORAGE__ARTIFACTS__PATH=/var/www/html/data/artifacts');
}

if ($argv[1] === 'overrides') {
    putenv('COMMON__STORAGE__ARTIFACTS__NETWORK_PATH=display-path/');
}

require_once __DIR__ . "/../common/paths.php";
$expectedRoot = $argv[1] === 'defaults'
    ? '/u01/shared/SKGMC/site/public/' : '/var/www/html/data/artifacts/';
$expectedDisplay = $argv[1] === 'overrides'
    ? 'display-path/' : '\\\\NS\common\SKGMC\site\public\\';
checkRoute($dir, $expectedRoot, 'artifacts root');
checkRoute($dir_public, $dir, 'public root');
checkRoute($dir_files, $expectedDisplay, 'display path');
checkRoute($dir . 'user/' . $artifact_suffixes['donesenie'] . '123', $expectedRoot . 'user/DONESENIE/123', 'dynamic path');
checkRoute($dir . $artifact_suffixes['nmu'] . '2026/12/01/123', $expectedRoot . 'NMU/2026/12/01/123', 'NMU path');
checkRoute($artifact_suffixes['archive'], 'archive/', 'archive');
checkRoute($artifact_suffixes['aspd'], 'aspd/', 'ASPD');
checkRoute($artifact_suffixes['digest'], 'digest/', 'digest');
checkRoute($artifact_suffixes['mail_report'], 'mail_report/', 'mail report');

putenv('APPLICATION__STORAGE__ARTIFACTS__PATH=/changed');
checkRoute(appConfig('paths', 'artifacts'), $expectedRoot, 'cached settings');
