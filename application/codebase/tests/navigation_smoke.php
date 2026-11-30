<?php

/* ====================================================================== */
/* Раздел верхнего меню для страниц и вложенных форм                       */
/* ====================================================================== */
/*
 * Проверяем переходы между приложениями, варианты дайжеста и общий
 * обработчик бюллетеней. Проверка не открывает сессию и не обращается к БД.
 */

require_once __DIR__ . '/../common/helpers/navigation.php';

$cases = array(
    array('/digest/pages/ufo.php', array(), 'ufo'),
    array('/digest/actions/save_skfo.php', array(), 'skfo'),
    array('/digest/pages/ufo_sections.php', array(), 'ufo'),
    array('/bulletins/pages/create_warning.php', array(), 'warning'),
    array('/bulletins/pages/edit_observation.php', array(), 'observation'),
    array('/bulletins/pages/aspd.php', array(), 'aspd'),
    array('/bulletins/pages/notifications.php', array('info' => 'info'), 'observation'),
    array('/bulletins/pages/notifications.php', array(), 'warning'),
    array('C:\\site\\environment\\pages\\create.php', array(), 'environment'),
    array('/common/pages/login.php', array(), ''),
);

foreach ($cases as $case) {
    if (navigationSection($case[0], $case[1]) !== $case[2]) {
        throw new RuntimeException('Неверный раздел меню: ' . $case[0]);
    }
}

$_SERVER['SCRIPT_FILENAME'] = '/site/bulletins/pages/create_observation.php';
$_POST = array();
$active = navigationLink('/bulletins/pages/observation.php', 'Донесения');
$inactive = navigationLink('/bulletins/pages/warning.php', 'Опасные явления');

if (strpos($active, 'aria-current="page"') === false
    || strpos($inactive, 'aria-current') !== false) {
    throw new RuntimeException('Неверно отмечена активная ссылка.');
}

echo "Меню: разделы и вложенные страницы проверены.\n";

$regional = navigationItems('regions');
$regionalUrls = array_map(function ($item) { return $item[0]; }, $regional);

if (in_array('/digest/pages/skfo_sections.php', $regionalUrls, true)
    || !in_array('/digest/pages/ufo_sections.php', $regionalUrls, true)
    || count(navigationItems('rostov')) !== 2
    || count(navigationItems('operator')) !== 6) {
    throw new RuntimeException('Изменился состав меню для роли.');
}
