<?php

/* ====================================================================== */
/* Общая инициализация                                                    */
/* ====================================================================== */
/*
 * Страницы и обработчики подключают этот файл до вывода и заголовков.
 * CLI-инструменты получают настройки без сессии и подключения к БД.
 */

require_once dirname(__DIR__) . '/configuration.php';
require_once __DIR__ . '/helpers/filesystem.php';
require_once __DIR__ . '/paths.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helpers/navigation.php';


function useAppTimezone($name)
{
    date_default_timezone_set(appConfig('timezones', $name));
}


function useAppLocale($name)
{
    setlocale(LC_ALL, appConfig('locales', $name));
}


useAppTimezone('local');

initializeAppSession();
