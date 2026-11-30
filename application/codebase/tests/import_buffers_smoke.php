<?php

require_once __DIR__ . "/../common/storage/buffer_store.php";

$key = '__migration_smoke_' . getmypid();
$root = sys_get_temp_dir() . '/storm-import-' . uniqid('', true);
$file = $root . '/' . $key . '.xml';
$store = BufferStore::fromEnvironment();

if ($store->load($key) !== null || !mkdir($root)) {
    throw new RuntimeException('Cannot prepare migration smoke test');
}

try {
    file_put_contents($file, '<test><value>first</value></test>');
    $command = escapeshellarg(PHP_BINARY) . ' '
        . escapeshellarg(__DIR__ . "/../tools/import_buffers.php")
        . ' --apply ' . escapeshellarg($root) . ' 2>&1';
    $output = array();
    $status = 0;
    exec($command, $output, $status);
    if ($status !== 0) {
        throw new RuntimeException('First import failed: ' . implode("\n", $output));
    }

    $first = $store->load($key);
    if (!$first || $first['data']['node']['children']['value'][0]['text'] !== 'first') {
        throw new RuntimeException('XML was not imported');
    }

    file_put_contents($file, '<test><value>second</value></test>');
    exec($command, $output, $status);
    $second = $store->load($key);
    if ($status !== 0 || $second['data'] !== $first['data']
        || $second['revision'] !== $first['revision']) {
        throw new RuntimeException('Repeat import overwrote the existing buffer');
    }

    echo "import buffers smoke: OK\n";
} finally {
    $store->delete($key);
    if (is_file($file)) {
        unlink($file);
    }
    rmdir($root);
}
