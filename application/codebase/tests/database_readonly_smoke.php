<?php

/* ====================================================================== */
/* Проверка подключений без записи                                        */
/* ====================================================================== */
/*
 * Оба API должны выбирать одну базу и повторно использовать соединения.
 * Проверка выполняет только SELECT и не вызывает миграции.
 */

chdir(sys_get_temp_dir());
require_once dirname(__DIR__) . '/common/legacy_database.php';
require_once dirname(__DIR__) . '/common/storage/buffer_store.php';

$database = databaseConnection();
$legacyName = mysql_result(mysql_query('SELECT DATABASE()', $link), 0);
$pdoName = $database->query('SELECT DATABASE()')->fetchColumn();

if ($legacyName !== $pdoName
    || $pdoName !== appConfig('database', 'name')
    || $link !== legacyDatabaseConnection()
    || $database !== databaseConnection()
    || $database !== BufferStore::connectFromEnvironment()) {
    throw new RuntimeException('Подключения к БД не согласованы.');
}

echo "БД: оба подключения проверены без записи.\n";
