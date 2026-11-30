<?php

/* ====================================================================== */
/* Соединения с базой данных                                              */
/* ====================================================================== */
/*
 * Старые страницы используют mysql, хранилище буферов — PDO. Оба API
 * получают параметры из одной конфигурации и открываются по требованию.
 * Схема, данные и кодировка старого соединения остаются прежними.
 */

require_once __DIR__ . '/bootstrap.php';


function legacyDatabaseConnection()
{
    static $link = null;

    if ($link === null) {
        $settings = appConfig('database');
        $host = $settings['socket'] !== ''
            ? 'localhost:' . $settings['socket'] : $settings['host'];
        $link = @mysql_connect(
            $host, $settings['user'], $settings['password']
        );

        if (!$link) {
            legacyDatabaseUnavailable('connect');
        }

        if (!mysql_select_db($settings['name'], $link)) {
            legacyDatabaseUnavailable('select_database', array('mysql_errno' => mysql_errno($link)));
        }
    }

    return $link;
}


function legacyDatabaseUnavailable($step, array $details = array())
{
    require_once __DIR__ . '/helpers/operation_log.php';
    logAppOperation('database.legacy', $step, 'failed', $details);
    if (!headers_sent()) {
        http_response_code(503);
        header('Content-Type: text/plain; charset=utf-8');
    }
    exit('База данных недоступна. Код операции: ' . appOperationId());
}


function databaseConnection()
{
    static $database = null;

    if ($database === null) {
        $settings = appConfig('database');
        $dsn = $settings['socket'] !== ''
            ? 'mysql:unix_socket=' . $settings['socket']
            : 'mysql:host=' . $settings['host'];
        $dsn .= ';dbname=' . $settings['name'] . ';charset=utf8mb4';
        $database = new PDO(
            $dsn,
            $settings['user'],
            $settings['password'],

            array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false,
            )
        );
    }

    return $database;
}
