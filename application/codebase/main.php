<?php

/* ====================================================================== */
/* Вход в приложение                                                      */
/* ====================================================================== */
/*
 * Выбирает начальный экран по существующей роли пользователя.
 * Формирование выпусков находится внутри дайжеста.
 */

require_once __DIR__ . '/common/bootstrap.php';

if (!isset($_SESSION['login'])) {
    header('Location: /common/pages/login.php');
    exit;
}

$sectionRoles = array('agro', 'regions', 'rivers', 'sea', 'envwaste', 'synop');
$access = isset($_SESSION['access']) ? $_SESSION['access'] : '';

if ($access === 'root') {
    $page = '/common/pages/activity_log.php';

} elseif (in_array($access, $sectionRoles, true)) {
    $page = '/digest/pages/ufo_sections.php';

} else {
    $page = '/digest/pages/publication.php';
}

header('Location: ' . $page);
exit;
