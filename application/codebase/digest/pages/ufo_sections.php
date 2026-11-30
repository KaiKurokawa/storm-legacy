<?php
require_once __DIR__ . "/../../common/bootstrap.php";
    // Разделы ЮФО используют буферы MariaDB. Каждая роль меняет только
    // свои поля; общий выпуск собирается отдельно при публикации.
    require_once __DIR__ . "/../../common/storage/buffer_document.php";
    if (
        !isset($_SESSION["login"]) or
            $_SESSION["access"] !== "agro" and
            $_SESSION["access"] !== "regions" and
            $_SESSION["access"] !== "rivers" and
            $_SESSION["access"] !== "sea" and
            $_SESSION["access"] !== "envwaste" and
            $_SESSION["access"] !== "synop"
    ) {
        header("Location: /common/pages/login.php");
    }
    header("Content-type: text/html; charset=utf-8");
?>
<!DOCTYPE html>
<html>
    <head>
        <title>ЮФО заполнение данных</title>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta charset="utf-8">
        <link rel="stylesheet" href="/data/static/styles/style.css" type="text/css">
    </head>
    <body class="app-shell digest-page digest-editor" style="font-family:Tahoma;">
        <?php require __DIR__ . "/../../common/templates/header.php"; ?>
        <div id="content">
<div class="page-heading"><p class="page-heading__eyebrow">Дайджест · ЮФО</p><h1>Подготовка раздела</h1><p>Заполните данные своего раздела для общего выпуска.</p></div>
            <?php
                useAppTimezone('utc');
                useAppLocale('windows');
                require_once __DIR__ . "/../../common/legacy_database.php";
                require_once __DIR__ . "/../../common/paths.php";
                $monthes = [
                    "01" => "Января",
                    "02" => "Февраля",
                    "03" => "Марта",
                    "04" => "Апреля",
                    "05" => "Мая",
                    "06" => "Июня",
                    "07" => "Июля",
                    "08" => "Августа",
                    "09" => "Сентября",
                    "10" => "Октября",
                    "11" => "Ноября",
                    "12" => "Декабря",
                ];
                $date_now          = date("d-m-Y");
                $time_1            = strtotime("-1 day");
                $time1             = strtotime("+1 day");
                $time3             = strtotime("+3 day");
                $date_1            = date("d-m-Y", $time_1);
                $date1             = date("d-m-Y", $time1);
                $date3             = date("d-m-Y", $time3);
                $date_array_now    = explode("-", $date_now);
                $time_array_1      = explode("-", $date_1);
                $time_array1       = explode("-", $date1);
                $time_array3       = explode("-", $date3);
                $m_now             = $date_array_now[1];
                $m_1               = $time_array_1[1];
                $m1                = $time_array1[1];
                $m3                = $time_array3[1];
                $date_yesterday    = $time_array_1[0];
                $date_tomorrow     = $time_array1[0];
                $date_after        = $time_array3[0];
                $today =
                    $date_array_now[0] .
                    " " .
                    $monthes[$m_now] .
                    " " .
                    $date_array_now[2] .
                    " г.";
                $tomorrow = $date_tomorrow . " " . $monthes[$m1] . " " . $date_array_now[2] . " г.";
                if (empty($_POST["update_parts"])) {
                    echo "<form action='/digest/pages/ufo_sections.php' method='POST'>";
                    echo "<table align=center style= 'alignment: center;
                        float: center;
                        width: 900px;
                        font-size: 11px;
                        padding-left: 0.1%; padding-right: 0.4%;
                        border-radius: 0px;
                        border-spacing: 0;
                        text-align: center;'><br>";
                    // Агро
                    if ($_SESSION["access"] == "agro") {
                        $xml = bufferOpen("xml/xml_parts/ufo_agro.xml");
                        echo "<caption><h2>Раздел опасных явлений ЮФО</h2></caption>";
                        echo "<tr><td colspan='2'>Раздел опасных явлений агрометеорологии <br><textarea name='summary_warning_agro' cols='100' rows='11'>" .
                            $xml->warning->text[1] .
                            "</textarea></td></tr></table>";
                        echo "<table align='center' style= 'alignment: center;
                            float: center;
                            width: 900px;'><br>";
                        echo "<caption><h2>Агрометеорологические условия</h2></caption><tr><td colspan='2'>Заголовок раздела <br><input type=text name='agro_title' size='100'
                            value='{$xml->agro->title}' /></td></tr>";
                        echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_agro' cols='100' rows='11'>" .
                            $xml->agro->text[0] .
                            "</textarea></td></tr>";
                        $file = "ufo_agro.xml";
                    }
                    // Ростов (бывший "регион")
                    if ($_SESSION["access"] == "regions") {
                        $xml = bufferOpen("xml/xml_parts/ufo_regions.xml");
                        echo "<caption><h2>Раздел прогноза ЮФО</h2></caption><tr><td colspan='2'>Заголовок раздела <br><input type=text name='regions_title' size='100'
                            value='ПРОГНОЗ  ПОГОДЫ  С 18 ч " .
                            $date_array_now[0] .
                            " " .
                            $monthes[$m_now] .
                            " ДО 18 ч " .
                            $date_after .
                            " " .
                            $monthes[$m3] .
                            "' /></td></tr>";
                        echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_region_1' cols='100' rows='11'>" .
                            $xml->regions->text[3] .
                            "</textarea></td></tr>";
                        echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_region_2' cols='100' rows='11'>" .
                            $xml->regions->text[4] .
                            "</textarea></td></tr>";
                        $file = "ufo_regions.xml";
                    }
                    // Синоптик
                    // ! Вероятно этот раздел не используется
                    if ($_SESSION["access"] == "synop") {
                        $xml = bufferOpen("xml/xml_parts/ufo_synoptic.xml");
                        echo "<caption><h2>Раздел опасных явлений ЮФО</h2></caption>";
                        echo "<tr><td colspan='2'><br><textarea name='summary_warning_synoptic' cols='100' rows='11'>" .
                            $xml->warning->text[0] .
                            "</textarea></td></tr>";
                        echo "</table>";
                        echo "<table align='center' style= 'alignment: center;
                            float: center;
                            width: 900px;'><br>";
                        echo "<caption><h2>Раздел прогноза ЮФО</h2></caption>";
                        echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_synoptic_1' cols='100' rows='11'>" .
                            $xml->regions->text[0] .
                            "</textarea></td></tr>";
                        echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_synoptic_2' cols='100' rows='11'>" .
                            $xml->regions->text[1] .
                            "</textarea></td></tr>";
                        echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_synoptic_3' cols='100' rows='11'>" .
                            $xml->regions->text[2] .
                            "</textarea></td></tr>";
                        $file = "ufo_synoptic.xml";
                    }
                    // Реки
                    if ($_SESSION["access"] == "rivers") {
                        $xml = bufferOpen("xml/xml_parts/ufo_rivers.xml");
                        echo "<caption><h2>Реки и водохранилища</h2></caption><tr><td colspan='2'>Заголовок раздела <br><input type=text name='rivers_title' size='100'
                            value='{$xml->rivers->title}' /></td></tr>";
                        echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_rivers' cols='100' rows='11'>" .
                            $xml->rivers->text[0] .
                            "</textarea></td></tr>";
                        echo "<tr><td colspan='2'>Раздел опасных явлений по гидрологии <br><textarea name='summary_warning_rivers' cols='100' rows='11'>" .
                            $xml->warning->text[2] .
                            "</textarea></td></tr>";
                        $file = "ufo_rivers.xml";
                    }
                    // Моря
                    if ($_SESSION["access"] == "sea") {
                        $xml = bufferOpen("xml/xml_parts/ufo_sea.xml");
                        echo "<caption><h2>Раздел обзора состояния морей/Раздел прогноза погоды и состояния морей ЮФО</h2></caption><tr class='digest-subheading'><td colspan='2'>Раздел обзора состояния морей</td></tr>
                            <tr><td colspan='2'>Заголовок раздела <br><input type=text name='seareport_title' size='100'
                            value='ОБЗОР НЕБЛАГОПРИЯТНЫХ И ОПАСНЫХ МОРСКИХ ЯВЛЕНИЙ ПРОШЕДШИХ СУТОК С 06 ч " .
                            $date_yesterday .
                            " " .
                            $monthes[$m_1] .
                            " ДО 06 ч " .
                            $date_array_now[0] .
                            " " .
                            $monthes[$m_now] .
                            "' /></td></tr>";
                        echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_sea' cols='100' rows='6'>" .
                            $xml->seareport->text[0] .
                            "</textarea></td></tr>";
                        echo "<tr class='digest-subheading'><td colspan='2'>Раздел штормовых предупреждений</td></tr>
                            <tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_warning_sea' cols='100' rows='6'>" .
                            $xml->warning->text[3] .
                            "</textarea></td></tr>";
                        echo "<tr class='digest-subheading'><td colspan='2'>Раздел прогноза погоды и состояния морей</td></tr><tr><td colspan='2'>Заголовок раздела <br><input type=text name='forecast_sea_title' size='100'
                            value='Прогноз погоды и состояния морей с 21 ч " .
                            $date_array_now[0] .
                            " " .
                            $monthes[$m_now] .
                            " до 21 ч " .
                            $date_tomorrow .
                            " " .
                            $monthes[$m_now] .
                            "' /></td></tr>";
                        echo "<tr><td colspan='2'>Азовское море (восточная половина)</td></tr>";
                        echo "<tr><td colspan='2'><textarea name='forecast_azov_sea_east' cols='100' rows='6'>" .
                            $xml->seaforecast->sea[0]->text[0] .
                            "</textarea></td></tr>";
                        echo "<tr><td colspan='2'>Чёрное море (прибрежная зона РФ в пределах границ Краснодарского края)</td></tr>";
                        echo "<tr><td colspan='2'><textarea name='forecast_black_sea_north' cols='100' rows='6'>" .
                            $xml->seaforecast->sea[1]->text[0] .
                            "</textarea></td></tr>";
                        echo "<tr><td colspan='2'>Северный Каспий</td></tr>";
                        echo "<tr><td colspan='2'><textarea name='forecast_caspian_sea_north' cols='100' rows='6'>" .
                            $xml->seaforecast->sea[2]->text[0] .
                            "</textarea></td></tr>";
                        $file = "ufo_sea.xml";
                    }
                    // Загрязнения
                    if ($_SESSION["access"] == "envwaste") {
                        $xml = bufferOpen("xml/xml_parts/ufo_envwaste.xml");
                        $title_envwaste = $xml->envwaste->title;
                        echo "<caption><h2>Мониторинг загрязнения среды</h2></caption><tr><td colspan='2'>Заголовок раздела <br><input type=text name='envwaste_title' size='100'
                            value='{$title_envwaste}' /></td></tr>";
                        echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_envwaste_1' cols='100' rows='11'>" .
                            $xml->envwaste->text[0] .
                            "</textarea></td></tr>
                            <tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_envwaste_2' cols='100' rows='11'>" .
                            $xml->envwaste->text[1] .
                            "</textarea></td></tr>";
                        $file = "ufo_envwaste.xml";
                    }
                    include __DIR__ . "/../templates/section_status.php";
                    echo "</table>";
                    echo "<br><p align='center'><input type='submit' class='btn-style2' name='update_parts'  value='Сохранить'></p></form><br><br>";
                }
                // Проверка факта отправки формы данного раздела.
                // isset() проверяет наличие ключа в массиве $_POST,
                // что означает, что форма с соответствующим полем была отправлена браузером.
                //
                // Важно: даже пустые поля формы отправляются как пустая строка "",
                // поэтому isset() не означает наличие введённого текста,
                // а только факт присутствия поля в POST-запросе.
                include __DIR__ . "/../helpers/messages.php";  // Сообщения разделов сохраняются в БД
                // Получает текст из $_POST по ключу,
                // проверяет наличие значения и приводит к строке без пробелов по краям.
                function get_post_string($key) {
                    return isset($_POST[$key]) ? trim($_POST[$key]) : '';
                }
                if (!empty($_POST["update_parts"])) {
                    // Агро
                    if (isset($_POST["summary_observation_agro"])) {
                        //
                        // Создание переменных из текста введенного пользователем
                        //
                        $summary_warning_agro        = get_post_string("summary_warning_agro");
                        $summary_observation_agro    = get_post_string("summary_observation_agro");
                        //
                        // Обновление буфера раздела
                        //
                        // ! Чтение имеющегося файла, чтобы сохранить его историческую структуру
                        $xml = bufferOpen("xml/xml_parts/ufo_agro.xml");
                        // Выборочная перезапись изменившихся полей
                        $xml->warning->text[1]       = $summary_warning_agro;
                        $xml->agro->text[0]          = $summary_observation_agro;
                        // Сохранение буфера в базе данных
                        bufferWrite($xml);
                        //
                        // Отдельные сообщения раздела в базе данных
                        //
                        if ($summary_warning_agro !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'agro',
                                    'message_type'     => 'summary',
                                    'priority'         => 'warning',
                                    'text'             => $summary_warning_agro,
                                ]
                            );
                        }
                        if ($summary_observation_agro !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'agro',
                                    'message_type'     => 'summary',
                                    'priority'         => 'observation',
                                    'text'             => $summary_observation_agro,
                                ]
                            );
                        }
                        //
                        // Вывод пользователю введенного им текста в статическом виде
                        //
                        echo "<table align='center' bgcolor='ffcc55'><br>";
                        echo "<caption><h2>Агрометеорологические условия</h2></caption><tr><td colspan='2'>Заголовок раздела <br>{$xml->agro->title}</td></tr>";
                        echo "<tr><td colspan='2'>{$summary_observation_agro}</td></tr>";
                        echo "<tr><td colspan='2'>{$summary_warning_agro}</td></tr>";
                        $file = "ufo_agro.xml";
                        include __DIR__ . "/../templates/section_status.php";
                        echo "</table>";
                        //
                        // Запись в базу данных
                        //
                        // Вероятно это не реализованная попытка хранить XML-структуру в базе данных
                        // ! В текущем коде не используется
                        $xmldb               = bufferJson($xml);
                        // ! В таблицу log передаются метаданные
                        $user                = $_SESSION["login"];
                        $user_remote_address = $_SERVER["REMOTE_ADDR"];
                        $timestamp           = date("Y-m-d-H-i-s");
                        // ! Эти же метаданные дублируются в payload, загрязняя его для аудита
                        $payload =
                            "Под учетной записью " .
                            $user .
                            " внесены изменения в файл " .
                            $file .
                            ".<br> Заголовок: " .
                            $xml->agro->title .
                            "<br> Текст: " .
                            $summary_observation_agro .
                            "<br> После изменений файл имеет дату редактирования:" .
                            date($dateFormat, bufferMtime($fl));
                        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$payload', '$user', '$user_remote_address', '$timestamp')";
                        mysql_query($result_log);
                    }
                    // Ростов (бывший "регион")
                    if (isset($_POST["summary_observation_region_1"])) {
                        //
                        // Создание переменных из текста введенного пользователем
                        //
                        $summary_observation_region_1  = get_post_string("summary_observation_region_1");
                        $summary_observation_region_2  = get_post_string("summary_observation_region_2");
                        //
                        // Обновление буфера раздела
                        //
                        // ! Чтение имеющегося файла, чтобы сохранить его историческую структуру
                        $xml = bufferOpen("xml/xml_parts/ufo_regions.xml");
                        // Выборочная перезапись изменившихся полей
                        $xml->regions->text[3]         = $summary_observation_region_1;
                        $xml->regions->text[4]         = $summary_observation_region_2;
                        // Сохранение буфера в базе данных
                        bufferWrite($xml);
                        //
                        // Отдельные сообщения раздела в базе данных
                        //
                        if ($summary_observation_region_1 !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'region',
                                    'message_type'     => 'summary',
                                    'priority'         => 'observation',
                                    'text'             => $summary_observation_region_1,
                                ]
                            );
                        }
                        if ($summary_observation_region_2 !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'region',
                                    'message_type'     => 'summary',
                                    'priority'         => 'observation',
                                    'text'             => $summary_observation_region_2,
                                ]
                            );
                        }
                        //
                        // Вывод пользователю введенного им текста в статическом виде
                        //
                        echo "<table align='center' bgcolor='ffcc55'><br>";
                        echo "<caption><h2>Агрометеорологические условия</h2></caption><tr><td colspan='2'>Заголовок раздела <br>{$xml->regions->title}</td></tr>";
                        echo "<tr><td colspan='2'>{$summary_observation_region_1}</td></tr><tr><td colspan='2'>{$summary_observation_region_2}</td></tr>";
                        // Инициализация скрипта для отображения статуса сохранения введенного текста
                        $file = "ufo_regions.xml";
                        include __DIR__ . "/../templates/section_status.php";
                        echo "</table>";
                        //
                        // Запись в базу данных
                        //
                        // Вероятно это не реализованная попытка хранить XML-структуру в базе данных
                        // ! В текущем коде не используется
                        $xmldb               = bufferJson($xml);
                        // ! В таблицу log передаются метаданные
                        $user                = $_SESSION["login"];
                        $user_remote_address = $_SERVER["REMOTE_ADDR"];
                        $timestamp           = date("Y-m-d-H-i-s");
                        // ! Эти же метаданные дублируются в payload, загрязняя его для аудита
                        $payload =
                            "Под учетной записью " .
                            $user .
                            " внесены изменения в файл " .
                            $file .
                            ".<br> Заголовок: " .
                            $xml->regions->title .
                            "<br> Текст: " .
                            $summary_observation_region_1 .
                            "<br>" .
                            $summary_observation_region_2 .
                            "<br> После изменений файл имеет дату редактирования:" .
                            date($dateFormat, bufferMtime($fl));
                        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$payload', '$user', '$user_remote_address', '$timestamp')";
                        mysql_query($result_log);
                    }
                    // Синоптик
                    // ! Вероятно раздел не используется
                    if (isset($_POST["summary_observation_synoptic_1"])) {
                        //
                        // Создание переменных из текста введенного пользователем
                        //
                        $summary_warning_synoptic         = get_post_string("summary_warning_synoptic");
                        $summary_observation_synoptic_1   = get_post_string("summary_observation_synoptic_1");
                        $summary_observation_synoptic_2   = get_post_string("summary_observation_synoptic_2");
                        $summary_observation_synoptic_3   = get_post_string("summary_observation_synoptic_3");
                        //
                        // Обновление буфера раздела
                        //
                        // ! Чтение имеющегося файла, чтобы сохранить его историческую структуру
                        $xml = bufferOpen("xml/xml_parts/ufo_synoptic.xml");
                        // Выборочная перезапись изменившихся полей
                        $xml->warning->text[0]     = $summary_warning_synoptic;
                        $xml->regions->text[0]     = $summary_observation_synoptic_1;
                        $xml->regions->text[1]     = $summary_observation_synoptic_2;
                        $xml->regions->text[2]     = $summary_observation_synoptic_3;
                        // Сохранение буфера в базе данных
                        bufferWrite($xml);
                        //
                        // Отдельные сообщения раздела в базе данных
                        //
                        if ($summary_warning_synoptic !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'synoptic',
                                    'message_type'     => 'summary',
                                    'priority'         => 'warning',
                                    'text'             => $summary_warning_synoptic,
                                ]
                            );
                        }
                        if ($summary_observation_synoptic_1 !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'synoptic',
                                    'message_type'     => 'summary',
                                    'priority'         => 'observation',
                                    'text'             => $summary_observation_synoptic_1,
                                ]
                            );
                        }
                        if ($summary_observation_synoptic_2 !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'synoptic',
                                    'message_type'     => 'summary',
                                    'priority'         => 'observation',
                                    'text'             => $summary_observation_synoptic_2,
                                ]
                            );
                        }
                        if ($summary_observation_synoptic_3 !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'synoptic',
                                    'message_type'     => 'summary',
                                    'priority'         => 'observation',
                                    'text'             => $summary_observation_synoptic_3,
                                ]
                            );
                        }
                        //
                        // Вывод пользователю введенного им текста в статическом виде
                        //
                        echo "<table align='center' bgcolor='ffcc55'><br>";
                        echo "<caption><h2>Раздел опасных явлений ЮФО</h2></caption>";
                        echo "<tr><td colspan='2'>{$summary_warning_synoptic}</td></tr></table>";
                        echo "<table align='center' bgcolor='ffcc55'><br>";
                        echo "<caption><h2>Раздел ПРОГНОЗ ЮФО 1-3</h2></caption>";
                        echo "<tr><td colspan='2'>{$summary_observation_synoptic_1}</td></tr><tr><td colspan='2'>{$summary_observation_synoptic_2}</td></tr><tr><td colspan='2'>{$summary_observation_synoptic_3}</td></tr>";
                        $file = "ufo_synoptic.xml";
                        include __DIR__ . "/../templates/section_status.php";
                        echo "</table>";
                        //
                        // Запись в базу данных
                        //
                        // Вероятно это не реализованная попытка хранить XML-структуру в базе данных
                        // ! В текущем коде не используется
                        $xmldb               = bufferJson($xml);
                        // ! В таблицу log передаются метаданные
                        $user                = $_SESSION["login"];
                        $user_remote_address = $_SERVER["REMOTE_ADDR"];
                        $timestamp           = date("Y-m-d-H-i-s");
                        // ! Эти же метаданные дублируются в payload, загрязняя его для аудита
                        $payload =
                            "Под учетной записью " .
                            $user .
                            " внесены изменения в файл " .
                            $file .
                            ".<br>Текст: " .
                            $summary_observation_synoptic_1 .
                            "<br>" .
                            $summary_observation_synoptic_2 .
                            "<br>" .
                            $summary_observation_synoptic_3 .
                            "<br>" .
                            $summary_warning_synoptic .
                            "<br> После изменений файл имеет дату редактирования:" .
                            date($dateFormat, bufferMtime($fl));
                        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$payload', '$user', '$user_remote_address', '$timestamp')";
                        mysql_query($result_log);
                    }
                    // Реки
                    if (isset($_POST["summary_observation_rivers"])) {
                        //
                        // Создание переменных из текста введенного пользователем
                        //
                        $summary_warning_rivers      = get_post_string("summary_warning_rivers");
                        $summary_observation_rivers  = get_post_string("summary_observation_rivers");
                        //
                        // Обновление буфера раздела
                        //
                        // ! Чтение имеющегося файла, чтобы сохранить его историческую структуру
                        $xml = bufferOpen("xml/xml_parts/ufo_rivers.xml");
                        // Выборочная перезапись изменившихся полей
                        $xml->warning->text[2]          = $summary_warning_rivers;
                        $xml->rivers->text[0]           = $summary_observation_rivers;
                        // Сохранение буфера в базе данных
                        bufferWrite($xml);
                        //
                        // Отдельные сообщения раздела в базе данных
                        //
                        if ($summary_warning_rivers !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'river',
                                    'message_type'     => 'summary',
                                    'priority'         => 'warning',
                                    'text'             => $summary_warning_rivers,
                                ]
                            );
                        }
                        if ($summary_observation_rivers !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'river',
                                    'message_type'     => 'summary',
                                    'priority'         => 'observation',
                                    'text'             => $summary_observation_rivers,
                                ]
                            );
                        }
                        //
                        // Вывод пользователю введенного им текста в статическом виде
                        //
                        echo "<table align='center' bgcolor='ffcc55'><br>";
                        echo "<caption><h2>Реки и водохранилища</h2></caption><tr><td colspan='2'>Заголовок раздела <br>{$xml->rivers->title}</td></tr>";
                        echo "<tr><td colspan='2'>{$summary_observation_rivers}</td></tr>";
                        echo "<tr><td colspan='2'>{$summary_warning_rivers}</td></tr>";
                        // Инициализация скрипта для отображения статуса сохранения введенного текста
                        $file = "ufo_rivers.xml";
                        include __DIR__ . "/../templates/section_status.php";
                        echo "</table>";
                        //
                        // Запись в базу данных
                        //
                        // Вероятно это не реализованная попытка хранить XML-структуру в базе данных
                        // ! В текущем коде не используется
                        $xmldb               = bufferJson($xml);
                        // ! В таблицу log передаются метаданные
                        $user                = $_SESSION["login"];
                        $user_remote_address = $_SERVER["REMOTE_ADDR"];
                        $timestamp           = date("Y-m-d-H-i-s");
                        // ! Эти же метаданные дублируются в payload, загрязняя его для аудита
                        $payload =
                            "Под учетной записью " .
                            $user .
                            " внесены изменения в файл " .
                            $file .
                            ".<br> Заголовок: " .
                            $xml->rivers->title .
                            "<br> Текст: " .
                            $summary_observation_rivers .
                            "<br>" .
                            $summary_warning_rivers .
                            "<br> После изменений файл имеет дату редактирования:" .
                            date($dateFormat, bufferMtime($fl));
                        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$payload', '$user', '$user_remote_address', '$timestamp')";
                        mysql_query($result_log);
                    }
                    // Моря
                    if (isset($_POST["summary_observation_sea"])) {
                        //
                        // Создание переменных из текста введенного пользователем
                        //
                        $summary_warning_sea           = get_post_string("summary_warning_sea");        // Штормовые предупреждения
                        $summary_observation_sea       = get_post_string("summary_observation_sea");    // Общие наблюдения
                        $forecast_azov_sea_east        = get_post_string("forecast_azov_sea_east");     // Азовское море (восточная половина)
                        $forecast_black_sea_north      = get_post_string("forecast_black_sea_north");   // Чёрное море (прибрежная зона РФ в пределах границ Краснодарского края)
                        $forecast_caspian_sea_north    = get_post_string("forecast_caspian_sea_north"); // Северный Каспий
                        //
                        // Обновление буфера раздела
                        //
                        // ! Чтение имеющегося файла, чтобы сохранить его историческую структуру
                        $xml = bufferOpen("xml/xml_parts/ufo_sea.xml");
                        // Выборочная перезапись изменившихся полей
                        $xml->warning->text[3]               = $summary_warning_sea;
                        $xml->seareport->text[0]             = $summary_observation_sea;
                        $xml->seaforecast->sea[0]->text[0]   = $forecast_azov_sea_east;
                        $xml->seaforecast->sea[1]->text[0]   = $forecast_black_sea_north;
                        $xml->seaforecast->sea[2]->text[0]   = $forecast_caspian_sea_north;
                        // Сохранение буфера в базе данных
                        bufferWrite($xml);
                        //
                        // Отдельные сообщения раздела в базе данных
                        //
                        if ($summary_warning_sea !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'sea',
                                    'message_type'     => 'summary',
                                    'priority'         => 'warning',
                                    'text'             => $summary_warning_sea,
                                ]
                            );
                        }
                        if ($summary_observation_sea !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'sea',
                                    'message_type'     => 'summary',
                                    'priority'         => 'observation',
                                    'text'             => $summary_observation_sea,
                                ]
                            );
                        }
                        if ($forecast_azov_sea_east !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'sea',
                                    'message_type'     => 'forecast',
                                    'priority'         => 'observation',
                                    'text'             => $forecast_azov_sea_east,
                                ]
                            );
                        }
                        if ($forecast_black_sea_north !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'sea',
                                    'message_type'     => 'forecast',
                                    'priority'         => 'observation',
                                    'text'             => $forecast_black_sea_north,
                                ]
                            );
                        }
                        if ($forecast_caspian_sea_north !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'sea',
                                    'message_type'     => 'forecast',
                                    'priority'         => 'observation',
                                    'text'             => $forecast_caspian_sea_north,
                                ]
                            );
                        }
                        //
                        // Вывод пользователю введенного им текста в статическом виде
                        //
                        echo "<table align='center' bgcolor='ffcc55'><br>";
                        echo "<caption><h2>Состояние морей</h2></caption><tr><td colspan='2'>Заголовок раздела <br>{$xml->seareport->title}</td></tr>";
                        echo "<tr><td colspan='2'>{$summary_observation_sea}</td></tr></table>";
                        echo "<table align='center' bgcolor='ffcc55'><br>";
                        echo "<caption><h2>Раздел штормовых предупреждений ЮФО</h2></caption>";
                        echo "<tr><td colspan='2'>{$summary_warning_sea}</td></tr></table>";
                        echo "<table align='center' bgcolor='ffcc55'><br>";
                        echo "<caption><h2>Прогноз погоды и состояния морей</h2></caption><tr><td colspan='2'>Заголовок раздела <br>{$xml->seaforecast->title}</td></tr>";
                        echo "<tr><td colspan='2'>{$xml->seaforecast->sea[0]->name}</td></tr>
                            <tr><td colspan='2'>{$forecast_azov_sea_east}</td></tr><tr><td colspan='2'></td></tr>
                            <tr><td colspan='2'>{$xml->seaforecast->sea[1]->name}</td></tr>
                            <tr><td colspan='2'>{$forecast_black_sea_north}</td></tr><tr><td colspan='2'></td></tr>
                            <tr><td colspan='2'>{$xml->seaforecast->sea[2]->name}</td></tr>
                            <tr><td colspan='2'>{$forecast_caspian_sea_north}</td></tr>";
                        // Инициализация скрипта для отображения статуса сохранения введенного текста
                        $file = "ufo_sea.xml";
                        include __DIR__ . "/../templates/section_status.php";
                        echo "</table>";
                        //
                        // Запись в базу данных
                        //
                        // Вероятно это не реализованная попытка хранить XML-структуру в базе данных
                        // ! В текущем коде не используется
                        $xmldb               = bufferJson($xml);
                        // ! В таблицу log передаются метаданные
                        $user                = $_SESSION["login"];
                        $user_remote_address = $_SERVER["REMOTE_ADDR"];
                        $timestamp           = date("Y-m-d-H-i-s");
                        // ! Эти же метаданные дублируются в payload, загрязняя его для аудита
                        $payload =
                            "Под учетной записью " .
                            $user .
                            " внесены изменения в файл " .
                            $file .
                            ".<br>--Раздел обзора состояния морей-- Заголовок: " .
                            $xml->seareport->title .
                            "<br> Текст: " .
                            $summary_observation_sea .
                            "<br>" .
                            $summary_warning_sea .
                            "<br> --Раздел прогноза погоды и состояния морей-- Заголовок: " .
                            $xml->seaforecast->title .
                            "<br> Текст: " .
                            $forecast_azov_sea_east .
                            "<br>" .
                            $forecast_black_sea_north .
                            "<br>" .
                            $forecast_caspian_sea_north .
                            "<br>После изменений файл имеет дату редактирования:" .
                            date($dateFormat, bufferMtime($fl));
                        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$payload', '$user', '$user_remote_address', '$timestamp')";
                        mysql_query($result_log);
                    }
                    // Загрязнения
                    if (isset($_POST["summary_observation_envwaste_2"])) {
                        //
                        // Создание переменных из текста введенного пользователем
                        //
                        $summary_observation_envwaste_1  = get_post_string("summary_observation_envwaste_1");
                        $summary_observation_envwaste_2  = get_post_string("summary_observation_envwaste_2");
                        //
                        // Обновление буфера раздела
                        //
                        // ! Чтение имеющегося файла, чтобы сохранить его историческую структуру
                        $xml = bufferOpen("xml/xml_parts/ufo_envwaste.xml");
                        // Выборочная перезапись изменившихся полей
                        $xml->envwaste->text[0] = $summary_observation_envwaste_1;
                        $xml->envwaste->text[1] = $summary_observation_envwaste_2;
                        // Сохранение буфера в базе данных
                        bufferWrite($xml);
                        //
                        // Отдельные сообщения раздела в базе данных
                        //
                        // Исторически было два абзаца в форме ввода,
                        // и эта логика была сохранена, чтобы избежать проблем с форматированием в шаблоне
                        // ! Сообщение-1 (возможно изначально оно попадало в предупреждения, но сейчас это не так, ошибка?)
                        if ($summary_observation_envwaste_1 !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'envwaste',
                                    'message_type'     => 'summary',
                                    'priority'         => 'warning',
                                    'text'             => $summary_observation_envwaste_1,
                                ]
                            );
                        }
                        // Сообщение-2 (а это сообщение предполагалось для регулярных отчетов)
                        if ($summary_observation_envwaste_2 !== '') {
                            write_event(
                                'message',
                                [
                                    'source'           => 'envwaste',
                                    'message_type'     => 'summary',
                                    'priority'         => 'observation',
                                    'text'             => $summary_observation_envwaste_2,
                                ]
                            );
                        }
                        //
                        // Вывод пользователю введенного им текста в статическом виде
                        //
                        echo "<table align='center' bgcolor='ffcc55'><br>";
                        echo "<caption><h2>Мониторинг загрязнения среды</h2></caption>
                            <tr><td colspan='2'>Заголовок раздела <br>{$title_envwaste}</td></tr>";
                        echo "<tr><td colspan='2'>{$summary_observation_envwaste_1}</td></tr>
                            <tr><td colspan='2'>{$summary_observation_envwaste_2}</td></tr>";
                        echo "</table>";
                        // Инициализация скрипта для отображения статуса сохранения введенного текста
                        $file = "ufo_envwaste.xml";
                        include __DIR__ . "/../templates/section_status.php";
                        echo "</table>";
                        //
                        // Запись в базу данных
                        //
                        // Вероятно это не реализованная попытка хранить XML-структуру в базе данных
                        // ! В текущем коде не используется
                        $xmldb               = bufferJson($xml);
                        // ! В таблицу log передаются метаданные
                        $user                = $_SESSION["login"];
                        $user_remote_address = $_SERVER["REMOTE_ADDR"];
                        $timestamp           = date("Y-m-d-H-i-s");
                        // ! Эти же метаданные дублируются в payload, загрязняя его для аудита
                        $payload =
                            "Под учетной записью " .
                            $user .
                            " внесены изменения в файл " .
                            $file .
                            ".<br> Заголовок: " .
                            $title_envwaste .
                            "<br> Текст: " .
                            $summary_observation_envwaste_1 .
                            "<br>" .
                            $summary_observation_envwaste_2 .
                            "<br> После изменений файл имеет дату редактирования:" .
                            date($dateFormat, bufferMtime($fl));
                        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$payload', '$user', '$user_remote_address', '$timestamp')";
                        mysql_query($result_log);
                    }
                }
            ?>
        </div>
    </body>
</html>