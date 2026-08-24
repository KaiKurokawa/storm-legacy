<?php
    // ---------------------------------------------------------------------
    // АРХИТЕКТУРНОЕ НАСЛЕДИЕ СИСТЕМЫ
    // ---------------------------------------------------------------------

    // 1. XML как псевдо-база данных
    // ---------------------------------------------------------------------
    // В текущей архитектуре XML-файлы используются не как формат обмена,
    // а как примитивное хранилище состояния (file-based state storage).
    //
    // Это историческое решение: система фактически работает как "база данных
    // в файловой системе", где каждое изменение перезаписывает XML.
    //
    // В коде часто происходит повторное чтение XML даже там,
    // где логически достаточно уже загруженного состояния.
    //
    // Это создаёт:
    // - лишние операции I/O
    // - зависимость логики от файловой структуры
    // - скрытую связность между слоями приложения


    // 2. Историческая попытка "XML → база данных"
    // ---------------------------------------------------------------------
    // Судя по структуре кода, была попытка перенести XML-содержимое в БД,
    // либо использовать БД как журнал состояния XML.
    //
    // Однако эта интеграция не была завершена:
    // - присутствуют следы формирования payload
    // - но нет полноценного слоя синхронизации
    // - часть данных дублируется (XML + log + JSON)


    // 3. Хрупкость файловых путей и структуры
    // ---------------------------------------------------------------------
    // Система сильно зависит от конкретных XML-путей:
    //
    //   xml/xml_parts/ufo_*.xml
    //
    // Это создаёт хрупкость:
    // - отсутствие абстракции хранения
    // - невозможность легко изменить структуру каталогов
    // - логика напрямую привязана к файловой системе
    //
    // Любое изменение структуры файлов = потенциальный сбой логики


    // 4. XML как носитель "текущего состояния"
    // ---------------------------------------------------------------------
    // XML здесь не является источником истины в классическом смысле.
    //
    // Он используется как:
    // - snapshot текущего состояния раздела
    // - шаблон для RTF/выходного документа
    //
    // Важно: историческая "грязь" XML (пустые узлы, ручная структура)
    // вероятно сохранялась сознательно, потому что:
    //
    // - итоговый RTF рендер зависит от структуры узлов
    // - удаление "пустых" элементов может менять форматирование


    // 5. Переход к событийной модели через JSON
    // ---------------------------------------------------------------------
    // Добавление write_event(...) — это фактически первый шаг к:
    //
    //   event-driven архитектуре (событийно-ориентированная модель)
    //
    // Вместо хранения состояния система начинает фиксировать события:
    //
    //   "report", "warning", "forecast", "message"
    //
    // Это означает:
    // - данные больше не просто перезаписываются
    // - они фиксируются как атомарные события
    // - появляется возможность реконструировать состояние через историю


    // 6. Текущая гибридная стадия системы
    // ---------------------------------------------------------------------
    // Сейчас система находится между двумя моделями:
    //
    // (A) Старая:
    //     XML = текущее состояние (mutable snapshot)
    //
    // (B) Новая:
    //     JSON/лог = поток событий (immutable event stream)
    //
    // Из-за этого возникает дублирование:
    // - XML хранит итоговое состояние
    // - JSON/лог хранит события изменений
    //
    // Это временно допустимая, но архитектурно неустойчивая стадия
    // до появления полноценного backend-слоя (например, на Python)

    session_start();

    if (
        !isset($_SESSION["login"]) or
            $_SESSION["access"] !== "agro" and
            $_SESSION["access"] !== "regions" and
            $_SESSION["access"] !== "rivers" and
            $_SESSION["access"] !== "sea" and
            $_SESSION["access"] !== "envwaste" and
            $_SESSION["access"] !== "synop"

    ) {
        header("Location: index.php");

    }

    header("Content-type: text/html; charset=utf-8");
?>

<!DOCTYPE html>

<html>
    <head>
        <title>ЮФО заполнение данных</title>

        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

        <meta charset="utf-8">

        <link rel="stylesheet" href="style.css" type="text/css">

    </head>

    <body style="font-family:Tahoma;">

        <div id="navigation" align="center" style="background-color:#206080;">

            <img alt="" src="./ugms/ugms.png" height="70px" width="70px" border="0"  align="center">

            <br><H3>
                <p align="center" style="color:#FFF";>
                    Федеральное государственное бюджетное учреждение<br>
                    «Северо-Кавказское управление по гидрометеорологии и мониторингу окружающей среды»
                </p>
            <br></H3>

            <H4>
                <a href="/ufo_parts.php">Раздел ЮФО</a>

                <?php
                    if ($_SESSION["access"] !== "regions") {
                        echo "<a href='/skfo_parts.php'>Раздел СКФО</a>";
                    }

                    if ($_SESSION["access"] == "sea" or $_SESSION["access"] == "oper") {
                        echo "<a href='/SEA/sea.php'>Навтекс</a>";
                    }

                    echo "<a href='/warning.php'>Опасные явления</a>";
                ?>

                <a href='/informations.php'>Донесения</a>

                <a href="/logout.php">Выход</a>

            </H4>

        </div>

        <?php
            echo "<H5>  <p align=right text-color:#ffffff> Выполнен вход под уч.записью: " .
                $_SESSION["login"] .
                "</p</H5>";
        ?>

        <div id="content">

            <?php
                date_default_timezone_set("UTC");
                setlocale(LC_ALL, "ru_RU.windows-1251");

                echo "<br><br>";

                include "dbconn.php";
                include "route.php";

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

                    echo "<form action='ufo_parts.php' method='POST'>";

                    echo "<table align=center style= 'alignment: center;
                        float: center;
                        width: 900px;
                        font-size: 11px;
                        padding-left: 0.1%; padding-right: 0.4%;
                        border-radius: 0px;
                        border-spacing: 0;
                        text-align: center;'><br><H3>";

                    // Агро
                    if ($_SESSION["access"] == "agro") {

                        $xml = simplexml_load_file("xml/xml_parts/ufo_agro.xml");

                        echo "<caption>Раздел опасных явлений ЮФО</caption></H3>";

                        echo "<p><H5><tr><td colspan='2'>Раздел опасных явлений агрометеорологии <br><textarea name='summary_warning_agro' cols='100' rows='11'>" .
                            $xml->warning->text[1] .
                            "</textarea></p></td></tr></table>";

                        echo "<table align='center' style= 'alignment: center;
                            float: center;
                            width: 900px;'><br><H3>";

                        echo "<caption>Раздел обзора агрометеорологических условий ЮФО</caption></H3><p>
                            <H5><tr><td colspan='2'>Заголовок раздела <br><input type=text name='agro_title' size='100'
                            value='{$xml->agro->title}' /></p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_agro' cols='100' rows='11'>" .
                            $xml->agro->text[0] .
                            "</textarea></p></td></tr>";

                        $file = "ufo_agro.xml";
                    }

                    // Ростов (бывший "регион")
                    if ($_SESSION["access"] == "regions") {

                        $xml = simplexml_load_file("xml/xml_parts/ufo_regions.xml");

                        echo "<caption>Раздел прогноза ЮФО</caption></H3><p>
                            <H5><tr><td colspan='2'>Заголовок раздела <br><input type=text name='regions_title' size='100'
                            value='ПРОГНОЗ  ПОГОДЫ  С 18 ч " .
                            $date_array_now[0] .
                            " " .
                            $monthes[$m_now] .
                            " ДО 18 ч " .
                            $date_after .
                            " " .
                            $monthes[$m3] .
                            "' /></p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_region_1' cols='100' rows='11'>" .
                            $xml->regions->text[3] .
                            "</textarea></p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_region_2' cols='100' rows='11'>" .
                            $xml->regions->text[4] .
                            "</textarea></p></td></tr>";

                        $file = "ufo_regions.xml";
                    }

                    // Синоптик
                    // ! Вероятно этот раздел не используется
                    if ($_SESSION["access"] == "synop") {

                        $xml = simplexml_load_file("xml/xml_parts/xml_not_used/ufo_synoptic.xml");

                        echo "<caption>Раздел опасных явлений ЮФО</caption></H3><p>";

                        echo "<p><H5><tr><td colspan='2'><br><textarea name='summary_warning_synoptic' cols='100' rows='11'>" .
                            $xml->warning->text[0] .
                            "</textarea></p></td></tr>";

                        echo "</table>";

                        echo "<table align='center' style= 'alignment: center; 
                            float: center;
                            width: 900px;'><br><H3>";

                        echo "<caption>Раздел прогноза ЮФО</caption></H3><p>";

                        echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_synoptic_1' cols='100' rows='11'>" .
                            $xml->regions->text[0] .
                            "</textarea></p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_synoptic_2' cols='100' rows='11'>" .
                            $xml->regions->text[1] .
                            "</textarea></p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_synoptic_3' cols='100' rows='11'>" .
                            $xml->regions->text[2] .
                            "</textarea></p></td></tr>";

                        $file = "ufo_synoptic.xml";
                    }

                    // Реки
                    if ($_SESSION["access"] == "rivers") {

                        $xml = simplexml_load_file("xml/xml_parts/ufo_rivers.xml");

                        echo "<caption>Раздел гидрологической обстановки на реках и водохранилищах ЮФО</caption></H3><p>
                            <H5><tr><td colspan='2'>Заголовок раздела <br><input type=text name='rivers_title' size='100'
                            value='{$xml->rivers->title}' /></p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_rivers' cols='100' rows='11'>" .
                            $xml->rivers->text[0] .
                            "</textarea></p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>Раздел опасных явлений по гидрологии <br><textarea name='summary_warning_rivers' cols='100' rows='11'>" .
                            $xml->warning->text[2] .
                            "</textarea></p></td></tr>";

                        $file = "ufo_rivers.xml";
                    }

                    // Моря
                    if ($_SESSION["access"] == "sea") {

                        $xml = simplexml_load_file("xml/xml_parts/ufo_sea.xml");

                        echo "<caption>Раздел обзора состояния морей/Раздел прогноза погоды и состояния морей ЮФО</caption></H3><p>
                            <br><br><br><H1><tr><td colspan='2'>-------------Раздел обзора состояния морей---------------<br></td></tr></H1>
                            <H5><tr><td colspan='2'>Заголовок раздела <br><input type=text name='seareport_title' size='100'
                            value='ОБЗОР НЕБЛАГОПРИЯТНЫХ И ОПАСНЫХ МОРСКИХ ЯВЛЕНИЙ ПРОШЕДШИХ СУТОК С 06 ч " .
                            $date_yesterday .
                            " " .
                            $monthes[$m_1] .
                            " ДО 06 ч " .
                            $date_array_now[0] .
                            " " .
                            $monthes[$m_now] .
                            "' /></p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_sea' cols='100' rows='6'>" .
                            $xml->seareport->text[0] .
                            "</textarea></p></td></tr>";

                        echo "<br><br><br><H1><tr><td colspan='2'>-------------Раздел штормовых предупреждений---------------<br></td></tr></H1>
                            <p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_warning_sea' cols='100' rows='6'>" .
                            $xml->warning->text[3] .
                            "</textarea></p></td></tr>";

                        echo "<br><br><br><H1><tr><td colspan='2'>-------------Раздел прогноза погоды и состояния морей---------------<br></td></tr></H1><p>
                            <H5><tr><td colspan='2'>Заголовок раздела <br><input type=text name='forecast_sea_title' size='100'
                            value='Прогноз погоды и состояния морей с 21 ч " .
                            $date_array_now[0] .
                            " " .
                            $monthes[$m_now] .
                            " до 21 ч " .
                            $date_tomorrow .
                            " " .
                            $monthes[$m_now] .
                            "' /></p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>Азовское море (восточная половина)</p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'><textarea name='forecast_azov_sea_east' cols='100' rows='6'>" .
                            $xml->seaforecast->sea[0]->text[0] .
                            "</textarea></p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>Чёрное море (прибрежная зона РФ в пределах границ Краснодарского края)</td></tr>";

                        echo "<p><H5><tr><td colspan='2'><textarea name='forecast_black_sea_north' cols='100' rows='6'>" .
                            $xml->seaforecast->sea[1]->text[0] .
                            "</textarea></p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>Северный Каспий</p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'><textarea name='forecast_caspian_sea_north' cols='100' rows='6'>" .
                            $xml->seaforecast->sea[2]->text[0] .
                            "</textarea></p></td></tr>";

                        $file = "ufo_sea.xml";
                    }

                    // Загрязнения
                    if ($_SESSION["access"] == "envwaste") {

                        $xml = simplexml_load_file("xml/xml_parts/ufo_envwaste.xml");

                        $title_envwaste = $xml->envwaste->title

                        echo "<caption> Раздел информации по мониторингу загрязнения окружающей среды ЮФО</caption></H3><p>
                            <H5><tr><td colspan='2'>Заголовок раздела <br><input type=text name='envwaste_title' size='100'
                            value='{$title_envwaste}' /></p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_envwaste_1' cols='100' rows='11'>" .
                            $xml->envwaste->text[0] .
                            "</textarea></p></td></tr>
                            <tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='summary_observation_envwaste_2' cols='100' rows='11'>" .
                            $xml->envwaste->text[1] .
                            "</textarea></p></td></tr>";

                        $file = "ufo_envwaste.xml";
                    }

                    include "parts_local.php";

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

                include "logger.php";  // Это черновик для подготовки перехода на новый бэкенд


                // Получает текст из $_POST по ключу,
                // проверяет наличие значения и приводит к строке без пробелов по краям.
                function get_post_string($key) {
                    return isset($_POST[$key]) ? trim($_POST[$key]) : '';
                }


                if (!empty($_POST["update_parts"])) {

                    // Агро
                    if (isset($_POST["summary_observation_agro"])) {

                        // ----------------------------------------------------
                        // Создание переменных из текста введенного пользователем
                        // ----------------------------------------------------

                        $summary_warning_agro        = get_post_string("summary_warning_agro");
                        $summary_observation_agro    = get_post_string("summary_observation_agro");


                        // ----------------------------------------------------
                        // Запись в XML-файл
                        // ----------------------------------------------------

                        // ! Чтение имеющегося файла, чтобы сохранить его историческую структуру
                        $xml = simplexml_load_file("xml/xml_parts/ufo_agro.xml");

                        // Выборочная перезапись изменившихся полей
                        $xml->warning->text[1]       = $summary_warning_agro;
                        $xml->agro->text[0]          = $summary_observation_agro;

                        // Сохранение XML-файла (создание нового или перезапись)
                        $xml->asXML("xml/xml_parts/ufo_agro.xml");


                        // ----------------------------------------------------
                        // Дублирование данных в JSON (атомарные сообщения)
                        // ----------------------------------------------------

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


                        // ----------------------------------------------------
                        // Вывод пользователю введенного им текста в статическом виде
                        // ----------------------------------------------------

                        echo "<table align='center' bgcolor='ffcc55'><br><H3>";

                        echo "<caption>Раздел обзора агрометеорологических условий ЮФО</caption></H3><p>
                            <H5><tr><td colspan='2'>Заголовок раздела <br>{$xml->agro->title}</p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>{$summary_observation_agro}</td></tr>";

                        echo "<p><H5><tr><td colspan='2'>{$summary_warning_agro}</td></tr>";

                        $file = "ufo_agro.xml";
                        include "parts_local.php";

                        echo "</table>";


                        // ----------------------------------------------------
                        // Запись в базу данных
                        // ----------------------------------------------------

                        // Вероятно это не реализованная попытка хранить XML-структуру в базе данных
                        // ! В текущем коде не используется
                        $xmldb               = $xml->asXML();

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
                            date($dateFormat, filemtime($fl));

                        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$payload', '$user', '$user_remote_address', '$timestamp')";

                        mysql_query($result_log);
                    }

                    // Ростов (бывший "регион")
                    if (isset($_POST["summary_observation_region_1"])) {

                        // ----------------------------------------------------
                        // Создание переменных из текста введенного пользователем
                        // ----------------------------------------------------

                        $summary_observation_region_1  = get_post_string("summary_observation_region_1");
                        $summary_observation_region_2  = get_post_string("summary_observation_region_2");


                        // ----------------------------------------------------
                        // Запись в XML-файл
                        // ----------------------------------------------------

                        // ! Чтение имеющегося файла, чтобы сохранить его историческую структуру
                        $xml = simplexml_load_file("xml/xml_parts/ufo_regions.xml");

                        // Выборочная перезапись изменившихся полей
                        $xml->regions->text[3]         = $summary_observation_region_1;
                        $xml->regions->text[4]         = $summary_observation_region_2;

                        // Сохранение XML-файла (создание нового или перезапись)
                        $xml->asXML("xml/xml_parts/ufo_regions.xml");


                        // ----------------------------------------------------
                        // Дублирование данных в JSON (атомарные сообщения)
                        // ----------------------------------------------------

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


                        // ----------------------------------------------------
                        // Вывод пользователю введенного им текста в статическом виде
                        // ----------------------------------------------------
                    
                        echo "<table align='center' bgcolor='ffcc55'><br><H3>";

                        echo "<caption>Раздел обзора агрометеорологических условий ЮФО</caption></H3><p>
                            <H5><tr><td colspan='2'>Заголовок раздела <br>{$xml->regions->title}</p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>{$summary_observation_region_1}</td></tr><tr><td colspan='2'>{$summary_observation_region_2}</td></tr></p>";

                        // Инициализация скрипта для отображения статуса сохранения введенного текста
                        $file = "ufo_regions.xml";
                        include "parts_local.php";

                        echo "</table>";


                        // ----------------------------------------------------
                        // Запись в базу данных
                        // ----------------------------------------------------

                        // Вероятно это не реализованная попытка хранить XML-структуру в базе данных
                        // ! В текущем коде не используется
                        $xmldb               = $xml->asXML();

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
                            date($dateFormat, filemtime($fl));

                        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$payload', '$user', '$user_remote_address', '$timestamp')";

                        mysql_query($result_log);
                    }

                    // Синоптик
                    // ! Вероятно раздел не используется
                    if (isset($_POST["summary_observation_synoptic_1"])) {
                    
                        // ----------------------------------------------------
                        // Создание переменных из текста введенного пользователем
                        // ----------------------------------------------------

                        $summary_warning_synoptic         = get_post_string("summary_warning_synoptic");
                        $summary_observation_synoptic_1   = get_post_string("summary_observation_synoptic_1");
                        $summary_observation_synoptic_2   = get_post_string("summary_observation_synoptic_2");
                        $summary_observation_synoptic_3   = get_post_string("summary_observation_synoptic_3");


                        // ----------------------------------------------------
                        // Запись в XML-файл
                        // ----------------------------------------------------

                        // ! Чтение имеющегося файла, чтобы сохранить его историческую структуру
                        $xml = simplexml_load_file("xml/xml_parts/xml_not_used/ufo_synoptic.xml");

                        // Выборочная перезапись изменившихся полей
                        $xml->warning->text[0]     = $summary_warning_synoptic;
                        $xml->regions->text[0]     = $summary_observation_synoptic_1;
                        $xml->regions->text[1]     = $summary_observation_synoptic_2;
                        $xml->regions->text[2]     = $summary_observation_synoptic_3;

                        // Сохранение XML-файла (создание нового или перезапись)
                        $xml->asXML("xml/xml_parts/xml_not_used/ufo_synoptic.xml");

                        // ----------------------------------------------------
                        // Дублирование данных в JSON (атомарные сообщения)
                        // ----------------------------------------------------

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


                        // ----------------------------------------------------
                        // Вывод пользователю введенного им текста в статическом виде
                        // ----------------------------------------------------

                        echo "<table align='center' bgcolor='ffcc55'><br><H3>";

                        echo "<caption>Раздел опасных явлений ЮФО</caption></H3><p>";

                        echo "<p><H5><tr><td colspan='2'>{$summary_warning_synoptic}</td></tr> </p></table>";

                        echo "<table align='center' bgcolor='ffcc55'><br><H3>";

                        echo "<caption>Раздел ПРОГНОЗ ЮФО 1-3 </caption></H3><p>";

                        echo "<p><H5><tr><td colspan='2'>{$summary_observation_synoptic_1}</td></tr><tr><td colspan='2'>{$summary_observation_synoptic_2}</td></tr><tr><td colspan='2'>{$summary_observation_synoptic_3}</td></tr> </p>";

                        $file = "ufo_synoptic.xml";
                        include "parts_local.php";

                        echo "</table>";


                        // ----------------------------------------------------
                        // Запись в базу данных
                        // ----------------------------------------------------

                        // Вероятно это не реализованная попытка хранить XML-структуру в базе данных
                        // ! В текущем коде не используется
                        $xmldb               = $xml->asXML();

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
                            date($dateFormat, filemtime($fl));

                        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$payload', '$user', '$user_remote_address', '$timestamp')";

                        mysql_query($result_log);
                    }

                    // Реки
                    if (isset($_POST["summary_observation_rivers"])) {

                        // ----------------------------------------------------
                        // Создание переменных из текста введенного пользователем
                        // ----------------------------------------------------

                        $summary_warning_rivers      = get_post_string("summary_warning_rivers");
                        $summary_observation_rivers  = get_post_string("summary_observation_rivers");
                    

                        // ----------------------------------------------------
                        // Запись в XML-файл
                        // ----------------------------------------------------

                        // ! Чтение имеющегося файла, чтобы сохранить его историческую структуру
                        $xml = simplexml_load_file("xml/xml_parts/ufo_rivers.xml");

                        // Выборочная перезапись изменившихся полей
                        $xml->warning->text[2]          = $summary_warning_rivers;
                        $xml->rivers->text[0]           = $summary_observation_rivers;

                        // Сохранение XML-файла (создание нового или перезапись)
                        $xml->asXML("xml/xml_parts/ufo_rivers.xml");


                        // ----------------------------------------------------
                        // Дублирование данных в JSON (атомарные сообщения)
                        // ----------------------------------------------------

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


                        // ----------------------------------------------------
                        // Вывод пользователю введенного им текста в статическом виде
                        // ----------------------------------------------------

                        echo "<table align='center' bgcolor='ffcc55'><br><H3>";

                        echo "<caption>Раздел гидрологической обстановки на реках и водохранилищах ЮФО</caption></H3><p>
                            <H5><tr><td colspan='2'>Заголовок раздела <br>{$xml->rivers->title}</p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>{$summary_observation_rivers}</td></tr>";

                        echo "<p><H5><tr><td colspan='2'>{$summary_warning_rivers}</td></tr>";

                        // Инициализация скрипта для отображения статуса сохранения введенного текста
                        $file = "ufo_rivers.xml";
                        include "parts_local.php";

                        echo "</table>";


                        // ----------------------------------------------------
                        // Запись в базу данных
                        // ----------------------------------------------------

                        // Вероятно это не реализованная попытка хранить XML-структуру в базе данных
                        // ! В текущем коде не используется
                        $xmldb               = $xml->asXML();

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
                            date($dateFormat, filemtime($fl));

                        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$payload', '$user', '$user_remote_address', '$timestamp')";

                        mysql_query($result_log);
                    }

                    // Моря
                    if (isset($_POST["summary_observation_sea"])) {

                        // ----------------------------------------------------
                        // Создание переменных из текста введенного пользователем
                        // ----------------------------------------------------

                        $summary_warning_sea           = get_post_string("summary_warning_sea");        // Штормовые предупреждения
                        $summary_observation_sea       = get_post_string("summary_observation_sea");    // Общие наблюдения
                        $forecast_azov_sea_east        = get_post_string("forecast_azov_sea_east");     // Азовское море (восточная половина)
                        $forecast_black_sea_north      = get_post_string("forecast_black_sea_north");   // Чёрное море (прибрежная зона РФ в пределах границ Краснодарского края)
                        $forecast_caspian_sea_north    = get_post_string("forecast_caspian_sea_north"); // Северный Каспий


                        // ----------------------------------------------------
                        // Запись в XML-файл
                        // ----------------------------------------------------

                        // ! Чтение имеющегося файла, чтобы сохранить его историческую структуру
                        $xml = simplexml_load_file("xml/xml_parts/ufo_sea.xml");

                        // Выборочная перезапись изменившихся полей
                        $xml->warning->text[3]               = $summary_warning_sea;
                        $xml->seareport->text[0]             = $summary_observation_sea;
                        $xml->seaforecast->sea[0]->text[0]   = $forecast_azov_sea_east;
                        $xml->seaforecast->sea[1]->text[0]   = $forecast_black_sea_north;
                        $xml->seaforecast->sea[2]->text[0]   = $forecast_caspian_sea_north;

                        // Сохранение XML-файла (создание нового или перезапись)
                        $xml->asXML("xml/xml_parts/ufo_sea.xml");


                        // ----------------------------------------------------
                        // Дублирование данных в JSON (атомарные сообщения)
                        // ----------------------------------------------------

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


                        // ----------------------------------------------------
                        // Вывод пользователю введенного им текста в статическом виде
                        // ----------------------------------------------------

                        echo "<table align='center' bgcolor='ffcc55'><br><H3>";

                        echo "<caption>Раздел обзора состояния морей ЮФО</caption></H3><p>
                            <H5><tr><td colspan='2'>Заголовок раздела <br>{$xml->seareport->title}</p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>{$summary_observation_sea}</td></tr></table>";
                        
                        echo "<table align='center' bgcolor='ffcc55'><br><H3>";
                        
                        echo "<caption>Раздел штормовых предупреждений ЮФО</caption></H3><p>";
                        
                        echo "<p><H5><tr><td colspan='2'>{$summary_warning_sea}</td></tr></table>";

                        echo "<table align='center' bgcolor='ffcc55'><br><H3>";

                        echo "<caption>Раздел прогноза погоды и состояния морей</caption></H3><p>
                            <H5><tr><td colspan='2'>Заголовок раздела <br>{$xml->seaforecast->title}</p></td></tr>";

                        echo "<p><H5><tr><td colspan='2'>{$xml->seaforecast->sea[0]->name}</td></tr>
                            <tr><td colspan='2'>{$forecast_azov_sea_east}</td></tr><tr><td colspan='2'></td></tr>
                            <tr><td colspan='2'>{$xml->seaforecast->sea[1]->name}</td></tr>
                            <tr><td colspan='2'>{$forecast_black_sea_north}</td></tr><tr><td colspan='2'></td></tr>
                            <tr><td colspan='2'>{$xml->seaforecast->sea[2]->name}</td></tr>
                            <tr><td colspan='2'>{$forecast_caspian_sea_north}</td></tr>";

                        // Инициализация скрипта для отображения статуса сохранения введенного текста
                        $file = "ufo_sea.xml";
                        include "parts_local.php";

                        echo "</table>";


                        // ----------------------------------------------------
                        // Запись в базу данных
                        // ----------------------------------------------------

                        // Вероятно это не реализованная попытка хранить XML-структуру в базе данных
                        // ! В текущем коде не используется
                        $xmldb               = $xml->asXML();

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
                            date($dateFormat, filemtime($fl));
                    
                        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$payload', '$user', '$user_remote_address', '$timestamp')";
                    
                        mysql_query($result_log);
                    }

                    // Загрязнения
                    if (isset($_POST["summary_observation_envwaste_2"])) {

                        // ----------------------------------------------------
                        // Создание переменных из текста введенного пользователем
                        // ----------------------------------------------------

                        $summary_observation_envwaste_1  = get_post_string("summary_observation_envwaste_1");
                        $summary_observation_envwaste_2  = get_post_string("summary_observation_envwaste_2");


                        // ----------------------------------------------------
                        // Запись в XML-файл
                        // ----------------------------------------------------

                        // ! Чтение имеющегося файла, чтобы сохранить его историческую структуру
                        $xml = simplexml_load_file("xml/xml_parts/ufo_envwaste.xml");

                        // Выборочная перезапись изменившихся полей
                        $xml->envwaste->text[0] = $summary_observation_envwaste_1;
                        $xml->envwaste->text[1] = $summary_observation_envwaste_2;

                        // Сохранение XML-файла (создание нового или перезапись)
                        $xml->asXML("xml/xml_parts/ufo_envwaste.xml");


                        // ----------------------------------------------------
                        // Дублирование данных в JSON (атомарные сообщения)
                        // ----------------------------------------------------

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


                        // ----------------------------------------------------
                        // Вывод пользователю введенного им текста в статическом виде
                        // ----------------------------------------------------

                        echo "<table align='center' bgcolor='ffcc55'><br><H3>";

                        echo "<caption>Раздел информации по мониторингу загрязнения окружающей среды ЮФО</caption>
                            </H3><p><H5><tr><td colspan='2'>Заголовок раздела <br>{$title_envwaste}</td></tr>";

                        echo "<tr><td colspan='2'>{$summary_observation_envwaste_1}</td></tr>
                            <tr><td colspan='2'>{$summary_observation_envwaste_2}</td></tr>";

                        echo "</table>";

                        // Инициализация скрипта для отображения статуса сохранения введенного текста
                        $file = "ufo_envwaste.xml";
                        include "parts_local.php";

                        echo "</table>";

                        // ----------------------------------------------------
                        // Запись в базу данных
                        // ----------------------------------------------------

                        // Вероятно это не реализованная попытка хранить XML-структуру в базе данных
                        // ! В текущем коде не используется
                        $xmldb               = $xml->asXML();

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
                            date($dateFormat, filemtime($fl));

                        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$payload', '$user', '$user_remote_address', '$timestamp')";

                        mysql_query($result_log);
                    }
                }
            ?>

        </div>

    </body>

</html>
