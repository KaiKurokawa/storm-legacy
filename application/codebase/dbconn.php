<?php
    /**
     * Конфигурация подключения к базе данных (Legacy MySQL)
     * Принцип автономности: приложение не зависит от среды исполнения.
     * Параметры извлекаются из переменных окружения (Docker/OS).
     * В случае отсутствия внешних настроек используются локальные fallback-значения.
     */

    // Извлечение параметров инфраструктуры
    $db_host = getenv('DATABASE_HOST')     ?: "localhost";
    $db_name = getenv('DATABASE_SCHEMA')   ?: "synop";
    $db_user = getenv('DATABASE_USER')     ?: "admin";
    $db_pass = getenv('DATABASE_PASSWORD') ?: "ro345@in";

    // Инициализация соединения
    $link = @mysql_connect($db_host, $db_user, $db_pass);
    
    if (!$link) {
        // Системная ошибка при невозможности достичь узла БД
        die("КРИТИЧЕСКАЯ ОШИБКА: Узел базы данных [{$db_host}] недоступен. " . mysql_error());
    }

    // Выбор схемы данных
    $connection = mysql_select_db($db_name, $link);
    
    if (!$connection) {
        // Ошибка авторизации или отсутствия схемы
        die("КРИТИЧЕСКАЯ ОШИБКА: Схема [{$db_name}] не найдена или доступ отклонен. " . mysql_error());
    }

    /**
     * Кодировка соединения. 
     * Раскомментируй нужную в зависимости от состояния исторических данных:
     */
    // mysql_query('SET NAMES cp1251', $link); 
    // mysql_query('SET NAMES utf8', $link);
?>