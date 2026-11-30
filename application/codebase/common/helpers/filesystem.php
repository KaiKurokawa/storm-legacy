<?php

/** Create a storage directory recursively; an existing directory is success. */
function ensureStorageDirectory($path)
{
    if (is_dir($path)) {
        return;
    }

    // Another request may create the directory between is_dir() and mkdir().
    if (!@mkdir($path, 0775, true) && !is_dir($path)) {
        throw new RuntimeException('Не удалось создать каталог: ' . $path);
    }
}

function ensureStorageParent($filename)
{
    ensureStorageDirectory(dirname($filename));
}

function copyToStorage($source, $destination)
{
    ensureStorageParent($destination);
    return copy($source, $destination);
}
