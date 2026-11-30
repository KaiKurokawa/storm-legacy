<?php

/* ====================================================================== */
/* Переходы меню и длительная сессия                                      */
/* ====================================================================== */
/*
 * Отдельная файловая сессия проверяет смену разделов без формы входа.
 * Неавторизованный ответ 302 должен запрещать кэширование, а явный
 * выход — уничтожать сессию. Запросы не меняют базу данных.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/common/bootstrap.php';
ini_set('session.use_cookies', '0');
session_cache_limiter('');

$authenticated = 'nav' . md5(uniqid('', true));
$guest = 'guest' . md5(uniqid('', true));
$sessionIds = array($authenticated, $guest);

function navigationRequest($path, $id)
{
    $context = stream_context_create(array(
        'http' => array(
            'header' => 'Cookie: ' . session_name() . '=' . $id . "\r\n",
            'ignore_errors' => true,
            'follow_location' => 0,
            'timeout' => 15,
        ),
    ));
    $body = file_get_contents('http://127.0.0.1' . $path, false, $context);

    return array($http_response_header, $body);
}

function checkNavigation($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function checkNoStore(array $headers)
{
    $cache = implode("\n", preg_grep('/^Cache-Control:/i', $headers));
    checkNavigation(stripos($cache, 'no-store') !== false,
        'Ответ может сохраняться в браузерном кэше.');
    checkNavigation(stripos($cache, 'max-age=10800') === false,
        'Осталось старое разрешение кэшировать три часа.');
}

try {
    session_id($authenticated);
    session_start();
    $_SESSION = array('id' => 1, 'login' => '__navigation_test', 'access' => 'root');
    session_write_close();

    $path = '/bulletins/pages/warning.php';
    list($headers, $body) = navigationRequest($path, $guest);
    checkNavigation(strpos($headers[0], ' 302 ') !== false,
        'Гость не направлен на страницу входа.');
    checkNavigation($body === '', 'После перенаправления выводятся данные.');
    checkNoStore($headers);

    $pages = array(
        '/bulletins/pages/observation.php',
        '/bulletins/pages/warning.php',
        '/bulletins/pages/observation.php',
        '/bulletins/pages/warning.php',
        '/digest/pages/ufo.php',
        '/environment/pages/index.php',
    );

    foreach ($pages as $page) {
        list($headers, $body) = navigationRequest($page, $authenticated);
        checkNavigation(strpos($headers[0], ' 200 ') !== false,
            'Переход потерял вход: ' . $page);
        checkNoStore($headers);
        checkNavigation(!preg_grep('/^Location:/i', $headers),
            'При переходе появилось перенаправление на вход.');
        $cookies = implode("\n", preg_grep('/^Set-Cookie:/i', $headers));
        checkNavigation(preg_match('/Max-Age=(\d+)/i', $cookies, $match)
            && (int) $match[1] >= appConfig('session', 'lifetime') - 1,
            'Срок cookie входа не продлён.');
        checkNavigation(stripos($cookies, 'HttpOnly') !== false,
            'Cookie сессии доступна скриптам страницы.');
    }

    list($headers, $body) = navigationRequest(
        '/data/runtime/sessions/sess_' . $authenticated, $authenticated
    );
    checkNavigation(strpos($headers[0], ' 403 ') !== false,
        'Файл сессии доступен через HTTP.');

    navigationRequest('/common/actions/logout.php', $authenticated);
    list($headers) = navigationRequest($path, $authenticated);
    checkNavigation(strpos($headers[0], ' 302 ') !== false,
        'Явный выход не завершает сессию.');
    checkNoStore($headers);

} finally {
    foreach ($sessionIds as $id) {
        session_id($id);
        session_start();
        $_SESSION = array();
        session_destroy();
    }
}

echo "Сессия: переходы меню, срок cookie, запрет кэша и выход проверены.\n";
