<?php
    session_start();

    if (
        !isset($_SESSION["login"]) or
            $_SESSION["access"] == "agro" or
            $_SESSION["access"] == "regions" or
            $_SESSION["access"] == "rivers" or
            $_SESSION["access"] == "sea" or
            $_SESSION["access"] == "envwaste" or
            $_SESSION["access"] == "synop"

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
                <!-- 
                <a href="/main.php">Согласование отчетов ЮФО и СКФО</a>

                Вероятно, это служебная (debug / аварийная) функция,
                используемая для отправки отчетов через локальный SMTP-релей
                (127.0.0.1:925) на личную почту разработчика:

                k.tolstor@yandex.ru

                Назначение:
                - проверка канала доставки сообщений
                - тестирование формирования отчетов
                - возможный аварийный/страховой канал уведомлений

                Примечание:
                Функционал может быть не связан с основной логикой приложения
                и сохранён из ранних версий системы.
                -->

                <a href="/ufo.php">Новый выпуск по ЮФО</a>

                <a href="/skfo.php">Новый выпуск по СКФО</a>

                <a href="/warning.php">Опасные явления</a>

                <a href='/informations.php'>Донесения</a>

                <a href="/logout.php">Выход</a>

            </H4>

            <?php
                $login = $_SESSION['login'];
            ?>

            <h5>
                <p align="right" style="color:#ffffff">
                    Выполнен вход под уч. записью: <?= $login ?>
                </p>

            </h5>

        </div>

        <div id="content">

            <?php
                setlocale(LC_ALL, "ru_RU.windows-1251");

                include "dbconn.php";
                include "route.php";
                include "parts.php";
            ?>

            <form onsubmit="return checkForm(this)" action="ufo.php" method="POST">
                <td colspan="2">
                    <input type="submit" class="btn-style2" name="loadfiles" value="Загрузить данные из файлов">
                </td>
            </form>

            <?php
                if (!file_exists("xml/ufotest.xml")) {
                    http_response_code(500);
                    exit("Критическая ошибка: отсутствует базовый XML файл");
                }
            
                $xml           = simplexml_load_file("xml/ufotest.xml");
                $xml_regions   = simplexml_load_file("xml/ufotest.xml");
                $xml_agro      = simplexml_load_file("xml/ufotest.xml");
                $xml_envwaste  = simplexml_load_file("xml/ufotest.xml");
                $xml_rivers    = simplexml_load_file("xml/ufotest.xml");
                $xml_sea       = simplexml_load_file("xml/ufotest.xml");
                $xml_synop     = simplexml_load_file("xml/ufotest.xml");

                $xml_mapLegend = simplexml_load_file("xml/MapLegend.xml");
            
                $mapLegend     = $xml_mapLegend->legend;
                
                if ($mapLegend == "summer") {
                    $mapLegend_summer = "checked";

                } else {
                    $mapLegend_summer = "";
                }


                if ($mapLegend == "winter") {
                    $mapLegend_winter = "checked";

                } else {
                    $mapLegend_winter = "";
                }


                // ----------------------------------------------------
                // Загрузка XML-файлов
                // ----------------------------------------------------

                $loaded_xml_files = "";

                if (!empty($_POST["loadfiles"])) {
                        
                    $xml_files = [
                        'agro'    => 'xml/xml_parts/ufo_agro.xml',
                        'envwaste'=> 'xml/xml_parts/ufo_envwaste.xml',
                        'regions' => 'xml/xml_parts/ufo_regions.xml',
                        'rivers'  => 'xml/xml_parts/ufo_rivers.xml',
                        'sea'     => 'xml/xml_parts/ufo_sea.xml',

                        'synoptic'=> 'xml/xml_parts/xml_not_used/ufo_synoptic.xml',
                    ];

                    $today = date("Y-m-d");

                    foreach ($xml_files as $key => $file) {

                        if (!file_exists($file)) {
                            continue;
                        }

                        if (date("Y-m-d", filemtime($file)) !== $today) {
                            continue;
                        }

                        ${"xml_$key"} = simplexml_load_file($file);
                        $loaded_xml_files .= " " . basename($file) . " ";

                        ?>

                        <h1 align="center">
                            Загружена информация из файла <?= basename($file) ?>
                        </h1>

                        <?php
                    }

                    // ----------------------------------------------------
                    // Запись в базу данных
                    // ----------------------------------------------------

                    include "dbconn.php";

                    $user            = $_SESSION["login"];
                    $remote_address  = $_SERVER["REMOTE_ADDR"];
                    $timestamp       = date("Y-m-d-H-i-s");

                    $payload =
                        "Под учетной записью " .
                        $user .
                        " загружены данные из файлов разделов: " .
                        $loaded_xml_files;

                    $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('4444','$payload', '$user', '$remote_address', '$timestamp')";

                    mysql_query($result_log);
                }
            ?>

            <?php
                // ----------------------------------------------------
                // Дата и время
                // ----------------------------------------------------

                date_default_timezone_set("Europe/Moscow");

                /**
                 * Основные объекты дат
                 */
                $today = new DateTime("today");

                $yesterday = clone $today;
                $yesterday->modify("-1 day");

                $tomorrow = clone $today;
                $tomorrow->modify("+1 day");

                $after = clone $today;
                $after->modify("+3 day");

                /**
                 * Функция рендеринга даты по шаблону (аналог f-строк)
                 * 
                 * Поддерживаемые теги:
                 * {j} - день месяца без ведущего нуля (1, 2, 10...)
                 * {d} - день месяца с ведущим нулем (01, 02, 10...)
                 * {M} - название месяца из массива $monthes (января, февраля...)
                 * {m} - порядковый номер месяца с нулем (01, 02...)
                 * {Y} - полный год (2026)
                 * 
                 * @param string $template Строка шаблона
                 * @param DateTime $date Объект даты
                 * @param array $months_list Массив с названиями месяцев
                 * @return string Отформатированная строка
                 */
                function render_date($template, DateTime $date, $months_list = null) {

                    // Если список не передан, используем встроенный (локальный для функции)
                    if ($months_list === null) {
                        
                        // Лингвистический список месяцев (родительный падеж)
                        static $default_months = [
                            "01" => "января",
                            "02" => "февраля",
                            "03" => "марта",
                            "04" => "апреля",
                            "05" => "мая",
                            "06" => "июня",
                            "07" => "июля",
                            "08" => "августа",
                            "09" => "сентября",
                            "10" => "октября",
                            "11" => "ноября",
                            "12" => "декабря",
                        ];

                        $months_list = $default_months;
                    }

                    $map = [
                        '{j}' => $date->format('j'),
                        '{d}' => $date->format('d'),
                        '{M}' => isset($months_list[$date->format('m')]) ? $months_list[$date->format('m')] : '',
                        '{m}' => $date->format('m'),
                        '{Y}' => $date->format('Y'),
                    ];
                    
                    return strtr($template, $map);
                }

                /**
                 * Примеры использования:
                 * 
                 * Просто число:         <?= render_date('{j}', $today) ?>            -> 3
                 * Число и месяц:        <?= render_date('{j} {M}', $tomorrow) ?>     -> 4 мая
                 * Полная дата с годом:  <?= render_date('{j} {M} {Y} г.', $after) ?> -> 6 мая 2026 г.
                 * Через точку:          <?= render_date('{d}.{m}.{Y}', $today) ?>    -> 03.05.2026
                 */
            ?>

            <script type="text/javascript">
                function onResponse(d) {
                    eval('var obj = ' + d + ';');
                    alert('Файл ' + obj.filename + (obj.success ? ' ' : ' НЕ ') + 'загружен.');
                }

            </script>

            <iframe id="rFrame" name="rFrame" style="display: none">no iframe
            </iframe>

            <table align="center" bgcolor="#afffaa">
                <caption>
                    <h2>Карта по ЮФО
                    </h2>
                </caption>

                <tr align="center">
                    <td colspan="4">
                        <form action="handler_ufo.php" target="rFrame" method="POST" enctype="multipart/form-data">
                            <input type="file" name="loadfile" value="Загрузить" accept="image/gif">
                    </td>
                </tr>

                <tr>
                    <td>Условные обозначения карты:
                    </td>

                    <td>
                        <label>
                            <input type="radio" name="mapLegend" value="summer" <?=$mapLegend_summer ?>> Летние символы
                        </label>
                    </td>

                    <td>
                        <label>
                            <input type="radio" name="mapLegend" value="winter" <?=$mapLegend_winter ?>> Зимние символы
                        </label>
                    </td>

                    <td>
                        <input type="submit" value="Загрузить">
                    </td>

                </tr>

                </form>

            </table>

            <form onsubmit="return checkForm(this)" action="addufo.php" method="POST">

                <table align="center" style="text-align:center" bgcolor="#afffaa">
                    <caption>
                        <h2>Погода по ЮФО
                        </h2>

                    </caption>

                    <tr align="center">
                        <td>
                            <h3>Номер выпуска 
                                <input type="text" name="release" value="<?= $xml->number ?>" id="release" autofocus/>
                            </h3>

                            <p id="err_release" class="error">
                            </p>

                        </td>

                    </tr>

                    <tr>
                        <td>
                            <h3>Дата составления выпуска 
                                <input type="text" name="date" value="<?= $today_text ?>"/>
                            </h3>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h3>Заголовок карты 
                                <input type="text" name="map" size="40" value="Карта погоды за прошедшие сутки с 6 ч <?= render_date('{j} {M}', $yesterday) ?> до 6 ч <?= render_date('{j} {M}', $today) ?>"/>
                            </h3>
                        </td>
                    </tr>

                </table>

                <table align="center" bgcolor="#ffcc55">
                    <caption>
                        <h3>Раздел предупреждения об опасных явлениях и неблагоприятных условиях
                        </h3>
                    </caption>
                
                    <tr>
                        <td>
                            <h5>Заголовок раздела
                                <input type="text" name="warning_title" size="80" value="<?= $xml->warning->title ?>" />
                            </h5>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Раздел синоптика
                                <textarea name="warning_text0" cols="110" rows="5"><?= $xml_synop->warning->text[0] ?>
                                </textarea>
                            </h5>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Раздел агрометеоролога
                                <textarea name="warning_text1" cols="110" rows="5"><?= $xml_agro->warning->text[1] ?>
                                </textarea>
                            </h5>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Раздел гидролога
                                <textarea name="warning_text2" cols="110" rows="5"><?= $xml_rivers->warning->text[2] ?>
                                </textarea>
                            </h5>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Раздел океанолога
                                <textarea name="warning_text3" cols="110" rows="5"><?= $xml_sea->warning->text[3] ?>
                                </textarea>
                            </h5>
                        </td>
                    </tr>
                </table>

                <p align="center">
                    <label>
                        <input type="radio" name="radio" value="Не заполнять раздел снежного покрова" onclick="hideFields(true)" checked> Не заполнять раздел снежного покрова
                    </label>
                </p>

                <p align="center">
                    <label>
                        <input type="radio" name="radio" value="Заполнить раздел снежного покрова" onclick="hideFields(false)"> Заполнить раздел снежного покрова
                    </label>
                </p>

                <div id="hidden_fields" align="center" style="display: none;">
                    <p>Заголовок:
                        <input type="text" name="montain_title" size="80" />
                    </p>

                    <p>Текстовый абзац раздела:
                        <textarea name="montain_text" cols="90" rows="6"><?= $xml->montain->text ?>
                        </textarea>
                    </p>

                </div>

                <script type="text/javascript">
                    function hideFields(hide) {
                        document.getElementById('hidden_fields').style.display = hide ? 'none' : 'block';
                    }
                </script>

                <table align="center" bgcolor="#ffcc55">
                    <caption>
                        <h3>Раздел обзора погоды
                        </h3>
                    </caption>

                    <tr>
                        <td>
                            <h5>Заголовок раздела 
                                <input type="text" name="obzor_title" size="80" value="Обзор неблагоприятных и опасных метеорологических явлений за прошедшие сутки (с 6 часов <?= render_date('{j} {M}', $yesterday) ?>, до 6 часов <?= render_date('{j} {M}', $today) ?>)"/>
                            </h5>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Текстовый абзац раздела
                                <textarea name="obzor_text" cols="90" rows="11"><?= $xml->report->text[0] ?>
                                </textarea>
                            </h5>
                        </td>
                    </tr>

                </table>

                <table align="center" bgcolor="#ffcc55">
                    <caption>
                        <h3>Раздел прогноза погоды
                        </h3>
                    </caption>

                    <tr>
                        <td>
                            <h5>Заголовок раздела 
                                <input type="text" name="regions_title" size="80" value="Прогноз погоды на ближайшие сутки (с 18 часов <?= render_date('{j} {M}', $today) ?>, до 18 часов <?= render_date('{j} {M}', $tomorrow) ?>)"/>
                            </h5>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Текстовый абзац раздела (Общий)
                            </h5>

                            <textarea name="regions_text" cols="120" rows="7"><?= $xml_synop->regions->text[0] ?>
                            </textarea>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Заголовок раздела 
                                <input type="text" name="regions_title2" size="80" value="Прогноз погоды на последующие двое суток (с 18 часов <?= render_date('{j} {M}', $tomorrow) ?>, до 18 часов <?= render_date('{j} {M}', $after) ?>)"/>
                            </h5>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Новый абзац
                            </h5>

                            <textarea name="regions_text1" cols="120" rows="7"><?= $xml_synop->regions->text[1] ?></textarea>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Новый абзац
                            </h5>

                            <textarea name="regions_text2" cols="120" rows="7"><?= $xml_synop->regions->text[2] ?>
                            </textarea>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Новый абзац
                            </h5>

                            <textarea name="regions_text3" cols="120" rows="7"><?= $xml_regions->regions->text[3] ?>
                            </textarea>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Текстовый абзац раздела (Ростов-на-Дону)
                            </h5>

                            <textarea name="regions_text4" cols="120" rows="7"><?= $xml_regions->regions->text[4] ?>
                            </textarea>
                        </td>
                    </tr>

                </table>

                <table align="center" bgcolor="#ffcc55">
                    <caption>
                        <h3>Раздел гидрологической обстановки на реках и водохранилищах
                        </h3>
                    </caption>

                    <tr>
                        <td>
                            <h5>Заголовок раздела 
                                <input type="text" name="rivers_title" size="80" value="<?= $xml_rivers->rivers->title ?>" />
                            </h5>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Текстовый абзац раздела
                            </h5>

                            <textarea name="rivers_text" cols="90" rows="15"><?= $xml_rivers->rivers->text[0] ?>
                            </textarea>
                        </td>
                    </tr>

                </table>

                <table align="center" bgcolor="#ffcc55">
                    <caption>
                        <h3>Раздел обзора состояния морей
                        </h3>
                    </caption>

                    <tr>
                        <td>
                            <h5>Заголовок раздела 
                                <input type="text" name="seareport_title" size="80" value="Обзор неблагоприятных и опасных морских явлений за прошедшие сутки (с 6 часов <?= render_date('{j} {M}', $yesterday) ?>, до 6 часов <?= render_date('{j} {M}', $today) ?>)"/>
                            </h5>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Текстовый абзац раздела
                            </h5>

                            <textarea name="seareport_text" cols="90" rows="15"><?= $xml_sea->seareport->text[0] ?>
                            </textarea>
                        </td>
                    </tr>

                </table>

                <table align="center" bgcolor="#ffcc55">
                    <caption>
                        <h4>Раздел прогноза погоды и состояния морей
                        </h4>
                    </caption>

                    <tr>
                        <td align="right">Заголовок раздела 
                            <input type="text" name="seaforecast_title" size="80" value="Прогноз погоды и состояния морей на ближайшие сутки (с 18 часов <?= render_date('{j} {M}', $today) ?>, до 18 часов <?= render_date('{j} {M}', $tomorrow) ?>)"/>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Азовское море (восточная половина)
                            </h5>

                            <textarea name="azovskoe_text" cols="90" rows="7"><?= $xml_sea->seaforecast->sea[0]->text[0] ?>
                            </textarea>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Чёрное море (прибрежная зона России в пределах границ Краснодарского края)
                            </h5>

                            <textarea name="black_text" cols="90" rows="7"><?= $xml_sea->seaforecast->sea[1]->text[0] ?>
                            </textarea>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Северный Каспий
                            </h5>

                            <textarea name="kaspii_text" cols="90" rows="7"><?= $xml_sea->seaforecast->sea[2]->text[0] ?>
                            </textarea>
                        </td>
                    </tr>

                </table>

                <table align="center" bgcolor="#ffcc55">
                    <caption>
                        <h3>Раздел обзора агрометеорологических условий
                        </h3>
                    </caption>

                    <tr>
                        <td>
                            <h5>Заголовок раздела 
                                <input type="text" name="agro_title" size="80" value="<?= $xml_agro->agro->title ?>" />
                            </h5>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Текстовый абзац раздела
                                <textarea name="agro_text" cols="90" rows="11"><?= $xml_agro->agro->text[0] ?>
                                </textarea>
                            </h5>
                        </td>
                    </tr>

                </table>

                <table align="center" bgcolor="#ffcc55">
                    <caption>
                        <h3>Раздел информации по мониторингу загрязнения окружающей среды
                        </h3>
                    </caption>

                    <tr>
                        <td align="right">
                            Заголовок раздела 
                            <input type="text" name="envwaste_title" size="90" value="<?= $xml_envwaste->envwaste->title ?>" />
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Текстовый абзац раздела
                            </h5>

                            <textarea name="envwaste_text0" cols="90" rows="7"><?= $xml_envwaste->envwaste->text[0] ?>
                            </textarea>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <h5>Текстовый абзац раздела
                            </h5>

                            <textarea name="envwaste_text1" cols="90" rows="7"><?= $xml_envwaste->envwaste->text[1] ?>
                            </textarea>
                        </td>
                    </tr>

                </table>

                <table align="center" bgcolor="#ffcc55">
                    <caption>
                        <h3>Подпись в бюллетене
                        </h3>
                    </caption>

                    <tr>
                        <td>
                            <h5>
                                <select name="signature">

                                    <?php
                                        $xml_signature = simplexml_load_file("xml/signature.xml");

                                        $index = 0;

                                        foreach ($xml_signature->sub as $crc) {
                                            echo "<option value=" . $index . ">" . $crc . "</option>";

                                            $index = $index + 1;
                                        }
                                    ?>

                                </select>

                            </h5>

                        </td>

                    </tr>

                </table>

                <p align="center">
                    <input id="submit-form" type="submit" class="btn-style2" name="updatepost" value="Сохранить">
                </p>
                
            </form>

        </div>

        <script type="text/javascript">
            function checkForm(form){
                var rel=document.getElementById('release').value;
                rel_split=rel.split("-");

                if(isNaN(rel_split[0]) || rel_split[0]=='') {
                    document.getElementById('err_release').innerHTML='Поле заполняется в формате "00-ю или 00-ск';
                    window.scrollTo(0, 0);
                    window.alert("Некорректно заполнено поле: Номер выпуска");
                    release.focus();
                    return false;

                };

                return true;

            };

        </script>

    </body>

</html>
