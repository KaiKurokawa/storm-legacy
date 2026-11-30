<?php

require_once __DIR__ . "/../common/helpers/filesystem.php";

$root = sys_get_temp_dir() . '/storm-filesystem-' . uniqid('', true);
$source = $root . '/source.txt';
$destination = $root . '/archive/2026/12/document.txt';

try {
    ensureStorageParent($source);
    if (file_put_contents($source, 'test') === false) {
        throw new RuntimeException('Could not write source file');
    }

    ensureStorageDirectory(dirname($destination));
    ensureStorageDirectory(dirname($destination)); // exist_ok
    if (!copyToStorage($source, $destination) || file_get_contents($destination) !== 'test') {
        throw new RuntimeException('Nested copy failed');
    }

    $failedAsExpected = false;
    try {
        ensureStorageDirectory($source . '/child');
    } catch (RuntimeException $exception) {
        $failedAsExpected = true;
    }
    if (!$failedAsExpected) {
        throw new RuntimeException('A file was accepted as a parent directory');
    }

    echo "filesystem smoke: OK\n";
} finally {
    if (is_file($destination)) {
        unlink($destination);
    }
    if (is_file($source)) {
        unlink($source);
    }
    foreach (array($root . '/archive/2026/12', $root . '/archive/2026', $root . '/archive', $root) as $directory) {
        if (is_dir($directory)) {
            rmdir($directory);
        }
    }
}
