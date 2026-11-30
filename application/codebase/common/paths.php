<?php

/* ====================================================================== */
/* Пути для существующих обработчиков                                     */
/* ====================================================================== */
/*
 * Значения берутся из общей конфигурации без повторного чтения окружения.
 * Старые имена сохранены: обработчики дополняют $dir каталогом получателя.
 */

require_once dirname(__DIR__) . '/configuration.php';
require_once __DIR__ . '/helpers/filesystem.php';

$base = appConfig('paths', 'application');
$artifacts_path = appConfig('paths', 'artifacts');
$tips_artifacts_path = appConfig('paths', 'network_artifacts');
$dir = $artifacts_path;
$dir_public = $artifacts_path;
$dir_files = $tips_artifacts_path;
$artifact_suffixes = appConfig('artifact_suffixes');
