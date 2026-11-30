<?php

/* ====================================================================== */
/* Проверка структуры и подключений                                       */
/* ====================================================================== */
/*
 * Проверяет синтаксис, статические подключения, ресурсы и внутренние URL
 * без выполнения страниц, отправки почты и записи в базу данных.
 */

$root = dirname(__DIR__);
$directories = new RecursiveDirectoryIterator(
    $root, FilesystemIterator::SKIP_DOTS
);
$sources = new RecursiveCallbackFilterIterator(
    $directories,

    function ($file) use ($root) {
        $name = str_replace('\\', '/', $file->getPathname());

        return $name !== $root . '/common/libraries'
            && $name !== $root . '/data/artifacts';
    }
);
$iterator = new RecursiveIteratorIterator($sources);
$errors = array();
$count = 0;
$imports = 0;
$references = 0;
$appPrefixes = array(
    'digest' => 'digest',
    'bulletins' => 'bulletins?',
    'environment' => 'environment|enviroment|nmu',
);
$aliases = array();
preg_match_all(
    '~^RewriteRule \^([\w/\\\\.]+)\$ ([\w/.-]+) \[L\]$~m',
    file_get_contents($root . '/.htaccess'),
    $routes,
    PREG_SET_ORDER
);

foreach ($routes as $route) {
    $aliases['/' . str_replace('\\.', '.', $route[1])] = '/' . $route[2];

    if (!is_file($root . '/' . $route[2])) {
        $errors[] = '.htaccess: нет файла ' . $route[2];
    }
}

foreach ($iterator as $file) {
    $name = str_replace('\\', '/', $file->getPathname());
    $relative = substr($name, strlen($root) + 1);

    if (strpos($relative, 'common/libraries/') === 0
        || strpos($relative, 'data/artifacts/') === 0
        || substr($name, -4) !== '.php') {
        continue;
    }

    $parts = explode('/', $relative);

    if (isset($appPrefixes[$parts[0]])
        && preg_match('/^(?:' . $appPrefixes[$parts[0]] . ')(?:_|\.php$)/i',
            basename($relative))) {
        $errors[] = $relative . ': имя повторяет название приложения';
    }

    if ($parts[0] === 'bulletins'
        && stripos(basename($relative), 'information') !== false) {
        $errors[] = $relative . ': для донесений используется observation';
    }

    $output = array();
    $status = 0;
    exec(
        escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($name)
            . ' 2>&1',

        $output,
        $status
    );

    if ($status !== 0) {
        $errors[] = $relative . ': ' . implode("\n", $output);
    }

    $count++;
    $source = file_get_contents($name);
    preg_match_all(
        '~(__DIR__|dirname\(__DIR__\))\s*\.\s*([\'"])([^\'"\r\n]+)\2~',
        $source,
        $matches,
        PREG_SET_ORDER
    );

    foreach ($matches as $match) {
        $directory = $match[1] === '__DIR__'
            ? dirname($name) : dirname(dirname($name));
        $target = $directory . $match[3];

        if (!file_exists($target)) {
            $errors[] = $relative . ': нет файла ' . $match[3];
        }

        $imports++;
    }

    preg_match_all(
        '~(?<![\w:/])/(?:digest|bulletins|environment|common|data/static)/'
            . '[\w/.-]+\.(?:php|css|js|png|gif|jpg|ico)\b~',

        $source,
        $matches
    );

    foreach (array_unique($matches[0]) as $url) {
        $target = isset($aliases[$url]) ? $aliases[$url] : $url;

        if (!is_file($root . $target)) {
            $errors[] = $relative . ': нет ресурса ' . $url;
        }

        $references++;
    }

    if ($relative !== 'configuration.php'
        && strpos($relative, 'tests/') !== 0
        && preg_match('/\bgetenv\s*\(/', $source)) {
        $errors[] = $relative . ': чтение окружения вне конфигурации';
    }
}

if ($errors) {
    fwrite(STDERR, implode("\n", $errors) . "\n");
    exit(1);
}

echo 'Структура: ' . $count . ' PHP-файлов, ' . $imports
    . ' файловых ссылок, ' . $references . " URL — проверено.\n";
