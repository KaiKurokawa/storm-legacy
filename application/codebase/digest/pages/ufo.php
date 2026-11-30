<?php
require_once __DIR__ . "/../../common/bootstrap.php";
    if (
        !isset($_SESSION["login"]) or
            $_SESSION["access"] == "agro" or
            $_SESSION["access"] == "regions" or
            $_SESSION["access"] == "rivers" or
            $_SESSION["access"] == "sea" or
            $_SESSION["access"] == "envwaste" or
            $_SESSION["access"] == "synop"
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
    <body class="app-shell digest-page digest-assembly" style="font-family:Tahoma;">
        <?php require __DIR__ . "/../../common/templates/header.php"; ?>
        <div id="content">
<div class="page-heading"><p class="page-heading__eyebrow">Дайджест · ЮФО</p><h1>Подготовка выпуска</h1><p>Карта, данные разделов и параметры бюллетеня.</p></div>
            <?php
                useAppLocale('windows');
                require_once __DIR__ . "/../../common/legacy_database.php";
                require_once __DIR__ . "/../../common/paths.php";
                echo '<div class="parts-panel">';
                $digestRegion = 'ufo';
                include __DIR__ . "/../templates/sections_status.php";
            ?>
            <form onsubmit="return checkForm(this)" action="/digest/pages/ufo.php" method="POST">
                <input type="submit" class="ui-button ui-button--secondary" name="loadfiles" value="Загрузить данные разделов">
            </form>
            </div>
            <div class="form-main">
            <?php
                if (!bufferExists("xml/ufotest.xml")) {
                    http_response_code(500);
                    exit("Критическая ошибка: отсутствует буфер выпуска ЮФО");
                }
                $xml           = bufferOpen("xml/ufotest.xml");
                $xml_regions   = bufferOpen("xml/ufotest.xml");
                $xml_agro      = bufferOpen("xml/ufotest.xml");
                $xml_envwaste  = bufferOpen("xml/ufotest.xml");
                $xml_rivers    = bufferOpen("xml/ufotest.xml");
                $xml_sea       = bufferOpen("xml/ufotest.xml");
                $xml_synop     = bufferOpen("xml/ufotest.xml");
                require_once __DIR__ . "/../../common/storage/buffer_document.php";
                $xml_mapLegend = BufferDocument::load(
                    BufferStore::fromEnvironment(), 'MapLegend'
                );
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
                //
                // Загрузка актуальных буферов разделов
                //
                $loaded_xml_files = "";
                if (!empty($_POST["loadfiles"])) {
                    $xml_files = [
                        'agro'    => 'xml/xml_parts/ufo_agro.xml',
                        'envwaste'=> 'xml/xml_parts/ufo_envwaste.xml',
                        'regions' => 'xml/xml_parts/ufo_regions.xml',
                        'rivers'  => 'xml/xml_parts/ufo_rivers.xml',
                        'sea'     => 'xml/xml_parts/ufo_sea.xml',
                        'synoptic'=> 'xml/xml_parts/ufo_synoptic.xml',
                    ];
                    $today = date("Y-m-d");
                    foreach ($xml_files as $key => $file) {
                        if (!bufferExists($file)) {
                            continue;
                        }
                        if (date("Y-m-d", bufferMtime($file)) !== $today) {
                            continue;
                        }
                        ${"xml_$key"} = bufferOpen($file);
                        $loaded_xml_files .= " " . basename($file) . " ";
                        ?>
                        <p class="ui-notice">
                            Загружены данные раздела <?= htmlspecialchars(bufferKey($file), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <?php
                    }
                    //
                    // Запись в базу данных
                    //
                    require_once __DIR__ . "/../../common/legacy_database.php";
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
                //
                // Дата и время
                //
                useAppTimezone('local');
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
                    var obj = typeof d === 'string' ? JSON.parse(d) : d;
                    var status = document.getElementById('map-upload-status');
                    status.textContent = obj.message;
                    status.className = obj.success ? 'map-upload__status map-upload__ready' : 'map-upload__status detail-notice';
                }
            </script>
            <iframe id="rFrame" name="rFrame" style="display: none">no iframe
            </iframe>
            <?php require __DIR__ . "/../templates/map_upload.php"; ?>
            <form onsubmit="return checkForm(this)" action="/digest/actions/save_ufo.php" method="POST">
                <table align="center" style="text-align:center" bgcolor="#afffaa"><caption><h2>Параметры выпуска</h2></caption>
                    <tr align="center">
                        <td>
                            Номер выпуска
                                <input type="text" name="release" value="<?= $xml->number ?>" id="release"/>
                            <span id="err_release" class="error"></span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Дата составления выпуска
                                <input type="text" name="date" value="<?= render_date('{j} {M} {Y} г.', $today) ?>"/>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Заголовок карты
                                <input type="text" name="map" size="40" value="Карта погоды за прошедшие сутки с 6 ч <?= render_date('{j} {M}', $yesterday) ?> до 6 ч <?= render_date('{j} {M}', $today) ?>"/>
                        </td>
                    </tr>
                </table>
                <table align="center" bgcolor="#ffcc55"><caption><h2>Опасные явления и неблагоприятные условия</h2></caption>
                    <tr>
                        <td>
                            Заголовок раздела
                                <input type="text" name="warning_title" size="80" value="<?= $xml->warning->title ?>" />
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Раздел синоптика
                                <textarea name="warning_text0" cols="110" rows="5"><?= $xml_synop->warning->text[0] ?>
                                </textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Раздел агрометеоролога
                                <textarea name="warning_text1" cols="110" rows="5"><?= $xml_agro->warning->text[1] ?>
                                </textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Раздел гидролога
                                <textarea name="warning_text2" cols="110" rows="5"><?= $xml_rivers->warning->text[2] ?>
                                </textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Раздел океанолога
                                <textarea name="warning_text3" cols="110" rows="5"><?= $xml_sea->warning->text[3] ?>
                                </textarea>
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
                <table align="center" bgcolor="#ffcc55"><caption><h2>Обзор погоды</h2></caption>
                    <tr>
                        <td>
                            Заголовок раздела
                                <input type="text" name="obzor_title" size="80" value="Обзор неблагоприятных и опасных метеорологических явлений за прошедшие сутки (с 6 часов <?= render_date('{j} {M}', $yesterday) ?>, до 6 часов <?= render_date('{j} {M}', $today) ?>)"/>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Текстовый абзац раздела
                                <textarea name="obzor_text" cols="90" rows="11"><?= $xml->report->text[0] ?>
                                </textarea>
                        </td>
                    </tr>
                </table>
                <table align="center" bgcolor="#ffcc55"><caption><h2>Прогноз погоды</h2></caption>
                    <tr>
                        <td>
                            Заголовок раздела
                                <input type="text" name="regions_title" size="80" value="Прогноз погоды на ближайшие сутки (с 18 часов <?= render_date('{j} {M}', $today) ?>, до 18 часов <?= render_date('{j} {M}', $tomorrow) ?>)"/>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Текстовый абзац раздела (Общий)
                            <textarea name="regions_text" cols="120" rows="7"><?= $xml_synop->regions->text[0] ?>
                            </textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Заголовок раздела
                                <input type="text" name="regions_title2" size="80" value="Прогноз погоды на последующие двое суток (с 18 часов <?= render_date('{j} {M}', $tomorrow) ?>, до 18 часов <?= render_date('{j} {M}', $after) ?>)"/>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Новый абзац
                            <textarea name="regions_text1" cols="120" rows="7"><?= $xml_synop->regions->text[1] ?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Новый абзац
                            <textarea name="regions_text2" cols="120" rows="7"><?= $xml_synop->regions->text[2] ?>
                            </textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Новый абзац
                            <textarea name="regions_text3" cols="120" rows="7"><?= $xml_regions->regions->text[3] ?>
                            </textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Текстовый абзац раздела (Ростов-на-Дону)
                            <textarea name="regions_text4" cols="120" rows="7"><?= $xml_regions->regions->text[4] ?>
                            </textarea>
                        </td>
                    </tr>
                </table>
                <table align="center" bgcolor="#ffcc55"><caption><h2>Реки и водохранилища</h2></caption>
                    <tr>
                        <td>
                            Заголовок раздела
                                <input type="text" name="rivers_title" size="80" value="<?= $xml_rivers->rivers->title ?>" />
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Текстовый абзац раздела
                            <textarea name="rivers_text" cols="90" rows="15"><?= $xml_rivers->rivers->text[0] ?>
                            </textarea>
                        </td>
                    </tr>
                </table>
                <table align="center" bgcolor="#ffcc55"><caption><h2>Состояние морей</h2></caption>
                    <tr>
                        <td>
                            Заголовок раздела
                                <input type="text" name="seareport_title" size="80" value="Обзор неблагоприятных и опасных морских явлений за прошедшие сутки (с 6 часов <?= render_date('{j} {M}', $yesterday) ?>, до 6 часов <?= render_date('{j} {M}', $today) ?>)"/>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Текстовый абзац раздела
                            <textarea name="seareport_text" cols="90" rows="15"><?= $xml_sea->seareport->text[0] ?>
                            </textarea>
                        </td>
                    </tr>
                </table>
                <table align="center" bgcolor="#ffcc55"><caption><h2>Прогноз погоды и состояния морей</h2></caption>
                    <tr>
                        <td align="right">Заголовок раздела
                            <input type="text" name="seaforecast_title" size="80" value="Прогноз погоды и состояния морей на ближайшие сутки (с 18 часов <?= render_date('{j} {M}', $today) ?>, до 18 часов <?= render_date('{j} {M}', $tomorrow) ?>)"/>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Азовское море (восточная половина)
                            <textarea name="azovskoe_text" cols="90" rows="7"><?= $xml_sea->seaforecast->sea[0]->text[0] ?>
                            </textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Чёрное море (прибрежная зона России в пределах границ Краснодарского края)
                            <textarea name="black_text" cols="90" rows="7"><?= $xml_sea->seaforecast->sea[1]->text[0] ?>
                            </textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Северный Каспий
                            <textarea name="kaspii_text" cols="90" rows="7"><?= $xml_sea->seaforecast->sea[2]->text[0] ?>
                            </textarea>
                        </td>
                    </tr>
                </table>
                <table align="center" bgcolor="#ffcc55"><caption><h2>Агрометеорологические условия</h2></caption>
                    <tr>
                        <td>
                            Заголовок раздела
                                <input type="text" name="agro_title" size="80" value="<?= $xml_agro->agro->title ?>" />
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Текстовый абзац раздела
                                <textarea name="agro_text" cols="90" rows="11"><?= $xml_agro->agro->text[0] ?>
                                </textarea>
                        </td>
                    </tr>
                </table>
                <table align="center" bgcolor="#ffcc55"><caption><h2>Мониторинг загрязнения среды</h2></caption>
                    <tr>
                        <td align="right">
                            Заголовок раздела
                            <input type="text" name="envwaste_title" size="90" value="<?= $xml_envwaste->envwaste->title ?>" />
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Текстовый абзац раздела
                            <textarea name="envwaste_text0" cols="90" rows="7"><?= $xml_envwaste->envwaste->text[0] ?>
                            </textarea>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Текстовый абзац раздела
                            <textarea name="envwaste_text1" cols="90" rows="7"><?= $xml_envwaste->envwaste->text[1] ?>
                            </textarea>
                        </td>
                    </tr>
                </table>
                <table align="center" bgcolor="#ffcc55"><caption><h2>Подпись в бюллетене</h2></caption>
                    <tr>
                        <td>
                                <select name="signature">
                                    <?php
                                        $xml_signature = bufferOpen("xml/signature.xml");
                                        $index = 0;
                                        foreach ($xml_signature->sub as $crc) {
                                            echo "<option value=" . $index . ">" . $crc . "</option>";
                                            $index = $index + 1;
                                        }
                                    ?>
                                </select>
                        </td>
                    </tr>
                </table>
                <p align="center">
                    <input id="submit-form" type="submit" class="btn-style2" name="updatepost" value="Сохранить">
                </p>
            </form>
            </div>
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