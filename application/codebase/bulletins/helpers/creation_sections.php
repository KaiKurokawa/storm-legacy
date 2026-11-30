<?php

function bulletinCreationSections($login)
{
    $sections = array(
        'agro' => 'АГРО',
        'rostov' => 'Ростов',
        'rivers' => 'Гидрология',
        'sea' => 'Море',
        'envwaste' => 'ОМОС',
        'synoptic' => 'Деж. синоптик',
        'region' => 'Регион',
    );

    if (in_array($login, array('synoptic', 'operator', 'rostov', 'region', 'admin'), true)) {
        return $sections;
    }

    return array_intersect_key($sections, array($login => true));
}
