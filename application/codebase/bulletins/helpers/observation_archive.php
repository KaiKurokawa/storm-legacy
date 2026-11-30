<?php
require_once __DIR__ . '/../../common/helpers/filesystem.php';

// Сохранение текста не зависит от доступности архива документов.
function prepareObservationArchive($directory, $number, $previousNumber = null)
{
    $normalize = function ($value) {
        return mb_strtoupper(str_replace(array('/', '\\'), '-', $value));
    };
    $directory = rtrim($directory, '/\\') . '/';
    $destination = $directory . $normalize($number);
    if ($previousNumber !== null) {
        $source = $directory . $normalize($previousNumber);
        if (is_dir($source)) {
            if ($source === $destination) { return 'ready'; }
            // Не заменяем каталог с уже существующими документами.
            if (file_exists($destination) || !@rename($source, $destination)) {
                return 'rename_failed';
            }
            return 'ready';
        }
    }
    try {
        ensureStorageDirectory($destination);
        return 'ready';
    } catch (RuntimeException $exception) {
        return 'unavailable';
    }
}
