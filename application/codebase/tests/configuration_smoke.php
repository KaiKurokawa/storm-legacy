<?php

/* ====================================================================== */
/* Проверка общей конфигурации                                            */
/* ====================================================================== */
/*
 * Значения окружения устанавливаются до первой загрузки конфигурации.
 * Проверки не открывают соединение с БД и не создают сессию.
 */

putenv('DATABASE__INTERFACE__HOSTNAME=example-database');
putenv('DATABASE__GENERAL__NAME=example-schema');
putenv('DATABASE__CREDENTIALS__DEFAULT__USERNAME=example-user');
putenv('DATABASE__CREDENTIALS__DEFAULT__PASSWORD=');
putenv('DATABASE_SOCKET=/tmp/example-mysql.sock');
putenv('MAIL_SERVER__INTERFACE__HOSTNAME=smtp.example.invalid');
putenv('MAIL_SERVER__INTERFACE__PORT__CONTAINER=2525');
putenv('MAIL_SERVER__IDENTITY__DEFAULT_SENDER=sender@example.org');
putenv('MAIL_SERVER__INTERFACE__CREDENTIALS__USERNAME=smtp-user');
putenv('MAIL_SERVER__INTERFACE__CREDENTIALS__PASSWORD=smtp-password');
putenv('MAIL_SERVER__INTERFACE__CONNECTION__TLS__ENABLED=True');
putenv('MAIL_SERVER__INTERFACE__CONNECTION__SSL__ENABLED=False');
putenv('MAIL_SERVER__CONNECTION__TIMEOUT=12');
putenv('APPLICATION__INTEGRATION__ASPD__API_URL=http://example/api/');
putenv('APPLICATION__INTEGRATION__ASPD__OUTGOING_EMAIL=to@example.org');
putenv('COMMON__TIME_ZONE=Europe/Moscow');
putenv('APPLICATION__SESSION__LIFETIME=86400');
$sessionPath = sys_get_temp_dir() . '/storm-session-config-' . uniqid('', true);
putenv('APPLICATION__SESSION__STORAGE_PATH=' . $sessionPath);

chdir(sys_get_temp_dir());
require_once dirname(__DIR__) . '/common/bootstrap.php';

$checks = array(
    array(appConfig('database', 'host'), 'example-database'),
    array(appConfig('database', 'name'), 'example-schema'),
    array(appConfig('database', 'user'), 'example-user'),
    array(appConfig('database', 'password'), ''),
    array(appConfig('database', 'socket'), '/tmp/example-mysql.sock'),
    array(appConfig('mail', 'host'), 'smtp.example.invalid'),
    array(appConfig('mail', 'port'), 2525),
    array(appConfig('mail', 'sender'), 'sender@example.org'),
    array(appConfig('mail', 'username'), 'smtp-user'),
    array(appConfig('mail', 'password'), 'smtp-password'),
    array(appConfig('mail', 'tls'), true),
    array(appConfig('mail', 'ssl'), false),
    array(appConfig('mail', 'timeout'), 12),
    array(appConfig('aspd', 'api_url'), 'http://example/api'),
    array(appConfig('aspd', 'outgoing_email'), 'to@example.org'),
    array(date_default_timezone_get(), 'Europe/Moscow'),
    array(session_status(), PHP_SESSION_NONE),
    array(appConfig('session', 'lifetime'), 86400),
    array(session_save_path(), $sessionPath),
    array((int) ini_get('session.gc_maxlifetime'), 86400),
);

foreach ($checks as $check) {
    if ($check[0] !== $check[1]) {
        throw new RuntimeException('Неверное значение конфигурации.');
    }
}

putenv('DATABASE__INTERFACE__HOSTNAME=changed');

if (appConfig('database', 'host') !== 'example-database') {
    throw new RuntimeException('Окружение прочитано повторно.');
}

useAppTimezone('utc');

if (date_default_timezone_get() !== 'UTC') {
    throw new RuntimeException('Не выбран часовой пояс UTC.');
}

rmdir($sessionPath);
echo "Конфигурация: проверки пройдены.\n";
