<?php

/* ====================================================================== */
/* Активный раздел верхнего меню                                          */
/* ====================================================================== */
/*
 * Раздел определяется по исполняемому файлу, поэтому старые адреса Apache
 * и вложенные формы сохраняют ту же подсветку. В общих формах бюллетеней
 * учитывается существующий признак донесения из POST.
 */

function navigationSection($file, array $context = array())
{
    $file = str_replace('\\', '/', $file);
    $name = basename($file);

    if (strpos($file, '/environment/') !== false) {
        return 'environment';
    }

    if (strpos($file, '/digest/') !== false) {
        if (strpos($name, 'skfo') !== false) {
            return 'skfo';
        }

        return strpos($name, 'ufo') !== false ? 'ufo' : '';
    }

    if (strpos($file, '/bulletins/') !== false) {
        if ($name === 'aspd.php') {
            return 'aspd';
        }

        if (strpos($name, 'observation') !== false
            || (isset($context['info']) && $context['info'] === 'info')) {
            return 'observation';
        }

        if (strpos($name, 'warning') !== false
            || in_array($name, array(
                'notifications.php', 'recipient_list.php',
                'mos_notification.php', 'select_areas.php',
                'select_recipient_list_areas.php',
            ), true)) {
            return 'warning';
        }
    }

    return '';
}


function navigationLink($url, $label)
{
    $file = isset($_SERVER['SCRIPT_FILENAME'])
        ? $_SERVER['SCRIPT_FILENAME'] : '';
    $section = navigationSection($file, $_POST);
    $target = navigationSection($url);
    $active = $section !== '' && $section === $target;

    return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"'
        . ($active ? ' class="is-current" aria-current="page"' : '')
        . '>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</a>';
}


function navigationItems($access)
{
    $sections = in_array($access, array(
        'agro', 'synop', 'rivers', 'sea', 'envwaste', 'regions',
    ), true);
    $items = array();

    if ($sections) {
        $items[] = array('/digest/pages/ufo_sections.php', 'Раздел ЮФО');

        if ($access !== 'regions') {
            $items[] = array('/digest/pages/skfo_sections.php', 'Раздел СКФО');
        }

    } elseif ($access !== 'rostov') {
        $items[] = array('/digest/pages/ufo.php', 'Новый выпуск по ЮФО');
        $items[] = array('/digest/pages/skfo.php', 'Новый выпуск по СКФО');
    }

    if ($access !== 'rostov') {
        $items[] = array('/bulletins/pages/warning.php', 'Опасные явления');
        $items[] = array('/bulletins/pages/observation.php', 'Донесения');
    }

    $items[] = array('/bulletins/pages/aspd.php', 'АСПД');
    $items[] = array('/environment/pages/index.php', 'НМУ');

    return $items;
}
