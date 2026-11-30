<?php

function documentDirectoryEntries($directory, $includeDirectories = false)
{
    if (!is_string($directory) || trim($directory) === '' || !is_dir($directory) || !is_readable($directory)) {
        return array();
    }
    $names = @scandir($directory);
    if ($names === false) {
        return array();
    }
    $entries = array();
    foreach ($names as $name) {
        if ($name === '.' || $name === '..') {
            continue;
        }
        $path = rtrim($directory, '/\\') . '/' . $name;
        $isDirectory = is_dir($path);
        if ((!$includeDirectories && $isDirectory) || (!$isDirectory && !is_file($path))) {
            continue;
        }
        $stat = @stat($path);
        if ($stat === false || !is_readable($path)) {
            continue;
        }
        $entries[] = array('name' => $name, 'path' => $path, 'directory' => $isDirectory,
            'size' => $stat['size'], 'mtime' => $stat['mtime']);
    }
    return $entries;
}

function documentDownload($path)
{
    if (!is_string($path) || $path === '' || !is_file($path) || !is_readable($path)) {
        return false;
    }
    $stream = @fopen($path, 'rb');
    if ($stream === false) {
        return false;
    }
    $stat = fstat($stream);
    $name = basename($path);
    header('Content-Type: application/octet-stream');
    header('Content-Length: ' . $stat['size']);
    header("Content-Disposition: attachment; filename=\"document\"; filename*=UTF-8''" . rawurlencode($name));
    fpassthru($stream);
    fclose($stream);
    exit;
}

function documentFileNames($directory)
{
    $names = array();
    foreach (documentDirectoryEntries($directory) as $entry) { $names[] = $entry['name']; }
    return $names;
}

function documentFileBytes($path)
{
    $stat = is_string($path) && is_file($path) ? @stat($path) : false;
    return $stat ? $stat['size'] : 0;
}

function documentFileMtime($path)
{
    $stat = is_string($path) && is_file($path) ? @stat($path) : false;
    return $stat ? $stat['mtime'] : 0;
}

function documentFileSize($bytes)
{
    return $bytes < 1024 ? $bytes . ' Б' : number_format($bytes / 1024, 1, ',', ' ') . ' КБ';
}
