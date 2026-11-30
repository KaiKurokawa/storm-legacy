<?php
require_once __DIR__ . "/../../common/bootstrap.php";
require_once __DIR__ . "/../../common/storage/buffer_document.php";
if (!isset($_SESSION['login']) or ($_SESSION['access'] !== "agro") and ($_SESSION['access'] !== "regions") and ($_SESSION['access'] !== "rivers") and ($_SESSION['access'] !== "sea") and ($_SESSION['access'] !== "envwaste") and ($_SESSION['access'] !== "synop")) {
	header("Location: /common/pages/login.php");
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
	<title>СКФО заполнение данных</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="/data/static/styles/style.css" type="text/css">
</head>
<body class="app-shell digest-page digest-editor" style="font-family:Tahoma;">
	<?php require __DIR__ . "/../../common/templates/header.php"; ?>
	<div id="content">
<div class="page-heading"><p class="page-heading__eyebrow">Дайджест · СКФО</p><h1>Подготовка раздела</h1><p>Заполните данные своего раздела для общего выпуска.</p></div>
		<?php
		useAppTimezone('utc');
		useAppLocale('windows');
		require_once __DIR__ . "/../../common/legacy_database.php";
		require_once __DIR__ . "/../../common/paths.php";
		$monthes = array(
			'01' => 'Января',
			'02' => 'Февраля',
			'03' => 'Марта',
			'04' => 'Апреля',
			'05' => 'Мая',
			'06' => 'Июня',
			'07' => 'Июля',
			'08' => 'Августа',
			'09' => 'Сентября',
			'10' => 'Октября',
			'11' => 'Ноября',
			'12' => 'Декабря'
		);
		$date_now = date('Y-m-d');
		$time_1 = strtotime("-1 day");
		$time1 = strtotime("+1 day");
		$time3 = strtotime("+3 day");
		$date_1 = date("Y-m-d", $time_1);
		$date1 = date("Y-m-d", $time1);
		$date3 = date("Y-m-d", $time3);
		$date_array_now = explode("-", $date_now);
		$time_array_1 = explode("-", $date_1);
		$time_array1 = explode("-", $date1);
		$time_array3 = explode("-", $date3);
		$m_now = $date_array_now[1];
		$m_1 = $time_array_1[1];
		$m1 = $time_array1[1];
		$m3 = $time_array3[1];
		$date_v4era = $time_array_1[2];
		$date_zavtra = $time_array1[2];
		$date_posle = $time_array3[2];
		$segodnya = $date_array_now[2] . " " . $monthes[$m_now] . " " . $date_array_now[0] . " г.";
		$zavtra = $date_zavtra . " " . $monthes[$m1] . " " . $time_array1[0] . " г.";
		if (empty($_POST['update_parts'])) {
			echo "<form action='/digest/pages/skfo_sections.php' method='POST'>";
			echo "<table align=center style= 'alignment: center;
	float: center;
	width: 900px;
font-size: 11px;
padding-left: 0.1%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
text-align: center;'><br>";
			//А Г Р О
			if ($_SESSION['access'] == "agro") {
				$xml = bufferOpen('xml/xml_parts/skfo_agro.xml');
				echo "<caption><h2>Раздел опасных явлений СКФО</h2></caption>";
				echo "<tr><td colspan='2'>Раздел опасных явлений по агрометеорологии <br><textarea name='agro_warning' cols='100' rows='11'>" . $xml->warning->text[1] . "</textarea></td></tr></table>";
				echo "<table align=center style= 'alignment: center;
	float: center;
	width: 900px;
font-size: 11px;
padding-left: 0.1%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
text-align: center;'><br>";
				echo "<caption><h2>Агрометеорологические условия</h2></caption><tr><td colspan='2'>Заголовок раздела <br><input type=text name='agro_title' size='100'
		value='{$xml->agro->title}' /></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='agro_text' cols='100' rows='11'>" . $xml->agro->text[0] . "</textarea></td></tr>";
				$file = "skfo_agro.xml";
			}
			//П Р О Г Н О З
			if ($_SESSION['access'] == "regions") {
				$xml = bufferOpen('xml/xml_parts/skfo_regions.xml');
				echo "<caption><h2>Раздел прогноза СКФО</h2></caption><tr><td colspan='2'>Заголовок раздела <br><input type=text name='regions_title' size='100'
		value='ПРОГНОЗ  ПОГОДЫ  С 18 ч " . $date_array_now[2] . " " . $monthes[$m_now] . " ДО 18 ч " . $date_posle . " " . $monthes[$m3] . "' /></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='regions_text0' cols='100' rows='11'>" . $xml->regions->text[0] . "</textarea></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='regions_text1' cols='100' rows='11'>" . $xml->regions->text[1] . "</textarea></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='regions_text2' cols='100' rows='11'>" . $xml->regions->text[2] . "</textarea></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='synop_text0' cols='100' rows='11'>" . $xml->synop->text[0] . "</textarea></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='synop_text1' cols='100' rows='11'>" . $xml->synop->text[1] . "</textarea></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='synop_text2' cols='100' rows='11'>" . $xml->synop->text[2] . "</textarea></td></tr>";
				$file = "skfo_regions.xml";
			}
			//С И Н О П Т И К
			if ($_SESSION['access'] == "synop") {
				$xml = bufferOpen('xml/xml_parts/skfo_synoptic.xml');
				echo "<caption><h2>Раздел опасных явлений СКФО</h2></caption>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='synop_warning' cols='100' rows='11'>" . $xml->warning->text[0] . "</textarea></td></tr>";
				echo "</table>";
				echo "<table align='center' style= 'alignment: center;
	float: center;
	width: 900px;'><br>";
				echo "<caption><h2>Раздел прогноза СКФО</h2></caption>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='regions_text0' cols='100' rows='11'>" . $xml->regions->text[0] . "</textarea></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='regions_text1' cols='100' rows='11'>" . $xml->regions->text[1] . "</textarea></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='regions_text2' cols='100' rows='11'>" . $xml->regions->text[2] . "</textarea></td></tr>";
				$file = "skfo_synoptic.xml";
			}
			//Р Е К И
			if ($_SESSION['access'] == "rivers") {
				$xml = bufferOpen('xml/xml_parts/skfo_rivers.xml');
				echo "<caption><h2>Реки и водохранилища</h2></caption><tr><td colspan='2'>Заголовок раздела <br><input type=text name='rivers_title' size='100'
		value='{$xml->rivers->title}' /></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='rivers_text' cols='100' rows='11'>" . $xml->rivers->text[0] . "</textarea></td></tr>";
				echo "<tr><td colspan='2'>Раздел опасных явлений по гидрологии <br><textarea name='rivers_warning' cols='100' rows='11'>" . $xml->warning->text[2] . "</textarea></td></tr>";
				$file = "skfo_rivers.xml";
			}
			//М О Р Я
			if ($_SESSION['access'] == "sea") {
				$xml = bufferOpen('xml/xml_parts/skfo_sea.xml');
				echo "<caption><h2>Раздел обзора состояния морей/Раздел прогноза погоды и состояния морей СКФО</h2></caption><tr class='digest-subheading'><td colspan='2'>Раздел обзора состояния морей</td></tr>
<tr><td colspan='2'>Заголовок раздела <br><input type=text name='seareport_title' size='100'
		value='ОБЗОР НЕБЛАГОПРИЯТНЫХ И ОПАСНЫХ МОРСКИХ ЯВЛЕНИЙ ПРОШЕДШИХ СУТОК С 06 ч " . $date_v4era . " " . $monthes[$m_1] . " ДО 06 ч " . $date_array_now[2] . " " . $monthes[$m_now] . "' /></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='seareport_text' cols='100' rows='6'>" . $xml->seareport->text[0] . "</textarea></td></tr>";
				echo "<tr class='digest-subheading'><td colspan='2'>Раздел штормовых предупреждений</td></tr>
<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='sea_warning' cols='100' rows='6'>" . $xml->warning->text[3] . "</textarea></td></tr>";
				echo "<tr class='digest-subheading'><td colspan='2'>Раздел прогноза погоды и состояния морей</td></tr><tr><td colspan='2'>Заголовок раздела <br><input type=text name='seaforecast_title' size='100'
		value='ПРОГНОЗ ПОГОДЫ И СОСТОЯНИЯ КАСПИЙСКОГО МОРЯ  С 21 ч " . $date_array_now[2] . " " . $monthes[$m_now] . " ДО 21 ч " . $date_zavtra . " " . $monthes[$m1] . "' /></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='seaforecast_text0' cols='100' rows='6'>" . $xml->seaforecast->sea[0]->text[0] . "</textarea></td></tr>";
				$file = "skfo_sea.xml";
			}
			//З А Г Р Я З Н Е Н И Я
			if ($_SESSION['access'] == "envwaste") {
				$xml = bufferOpen('xml/xml_parts/skfo_envwaste.xml');
				echo "<caption><h2>Мониторинг загрязнения среды</h2></caption><tr><td colspan='2'>Заголовок раздела <br><input type=text name='envwaste_title' size='100'
		value='{$xml->envwaste->title}' /></td></tr>";
				echo "<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='envwaste_text0' cols='100' rows='11'>" . $xml->envwaste->text[0] . "</textarea></td></tr>
<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='envwaste_text1' cols='100' rows='11'>" . $xml->envwaste->text[1] . "</textarea></td></tr>";
				$file = "skfo_envwaste.xml";
			}
			include __DIR__ . "/../templates/section_status.php";
			echo "</table>";
			echo "<br><p align='center'><input type='submit' class='btn-style2' name='update_parts'  value='Сохранить'></p></form><br><br>";
		}
		if (!empty($_POST['update_parts'])) {
			//А Г Р О
			if (isset($_POST['agro_text'])) {
				$xml = bufferOpen('xml/xml_parts/skfo_agro.xml');
				$agro_title = $_POST['agro_title'];
				$agro_text = $_POST['agro_text'];
				$agro_warning = $_POST['agro_warning'];
				$xml->agro->title = $agro_title;
				$xml->agro->text[0] = $agro_text;
				$xml->warning->text[1] = $agro_warning;
				echo "<table align='center' bgcolor='ffcc55'><br>";
				echo "<caption><h2>Агрометеорологические условия</h2></caption><tr><td colspan='2'>Заголовок раздела <br>{$xml->agro->title}</td></tr>";
				echo "<tr><td colspan='2'>{$xml->agro->text[0]}</td></tr>";
				echo "<tr><td colspan='2'>{$xml->warning->text[1]}</td></tr>";
				bufferWrite($xml);
				$xmldb = bufferJson($xml);
				$file = "skfo_agro.xml";
				include __DIR__ . "/../templates/section_status.php";
				echo "</table>";
				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " внесены изменения в файл " . $file . ".<br> Заголовок: " . $agro_title . "<br> Текст: " . $agro_text . "<br> После изменений файл имеет дату редактирования:" . date($dateFormat, bufferMtime($fl));
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
			}
			//С И Н О П Т И К
			if (isset($_POST['synop_warning'])) {
				$xml = bufferOpen('xml/xml_parts/skfo_synoptic.xml');
				$synop_warning = $_POST['synop_warning'];
				$synop_text0 = $_POST['regions_text0'];
				$synop_text1 = $_POST['regions_text1'];
				$synop_text2 = $_POST['regions_text2'];
				$xml->regions->text[0] = $synop_text0;
				$xml->regions->text[1] = $synop_text1;
				$xml->regions->text[2] = $synop_text2;
				$xml->warning->text[0] = $synop_warning;
				echo "<table align='center' bgcolor='ffcc55'><br>";
				echo "<caption><h2>Раздел опасных явлений СКФО</h2></caption>";
				echo "<tr><td colspan='2'>{$xml->warning->text[0]}</td></tr></td></tr></table>";
				echo "<table align='center' bgcolor='ffcc55'><br>";
				echo "<caption><h2>Раздел ПРОГНОЗ СКФО</h2></caption>";
				echo "<tr><td colspan='2'>{$xml->regions->text[0]}</td></tr><tr><td colspan='2'>{$xml->regions->text[1]}</td></tr><tr><td colspan='2'>{$xml->regions->text[2]}</td></tr>";
				bufferWrite($xml);
				$xmldb = bufferJson($xml);
				$file = "skfo_synoptic.xml";
				include __DIR__ . "/../templates/section_status.php";
				echo "</table>";
				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " внесены изменения в файл " . $file . ".<br>Текст: " . $synop_text0 . "<br>" . $synop_text1 . "<br>" . $synop_text2 . "<br>" . $synop_warning . "<br> После изменений файл имеет дату редактирования:" . date($dateFormat, bufferMtime($fl));
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
			}
			//Р Е К И
			if (isset($_POST['rivers_text'])) {
				$xml = bufferOpen('xml/xml_parts/skfo_rivers.xml');
				$rivers_title = $_POST['rivers_title'];
				$rivers_text = $_POST['rivers_text'];
				$rivers_warning = $_POST['rivers_warning'];
				$xml->rivers->title = $rivers_title;
				$xml->rivers->text[0] = $rivers_text;
				$xml->warning->text[2] = $rivers_warning;
				echo "<table align='center' bgcolor='ffcc55'><br>";
				echo "<caption><h2>Реки и водохранилища</h2></caption><tr><td colspan='2'>Заголовок раздела <br>{$xml->rivers->title}</td></tr>";
				echo "<tr><td colspan='2'>{$xml->rivers->text[0]}</td></tr>";
				echo "<tr><td colspan='2'>{$xml->warning->text[2]}</td></tr>";
				bufferWrite($xml);
				$xmldb = bufferJson($xml);
				$file = "skfo_rivers.xml";
				include __DIR__ . "/../templates/section_status.php";
				echo "</table>";
				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " внесены изменения в файл " . $file . ".<br> Заголовок: " . $rivers_title . "<br> Текст: " . $rivers_text . "<br>" . $rivers_warning . "<br> После изменений файл имеет дату редактирования:" . date($dateFormat, bufferMtime($fl));
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
			}
			//М О Р Я
			if (isset($_POST['seareport_text'])) {
				$xml = bufferOpen('xml/xml_parts/skfo_sea.xml');
				$seareport_title = $_POST['seareport_title'];
				$seareport_text = $_POST['seareport_text'];
				$sea_warning = $_POST['sea_warning'];
				$xml->seareport->title = $seareport_title;
				$xml->seareport->text[0] = $seareport_text;
				$seaforecast_title = $_POST['seaforecast_title'];
				$seaforecast_text0 = $_POST['seaforecast_text0'];
				$xml->seaforecast->title = $seaforecast_title;
				$xml->seaforecast->sea[0]->text[0] = $seaforecast_text0;
				$xml->warning->text[3] = $sea_warning;
				echo "<table align='center' bgcolor='ffcc55'><br>";
				echo "<caption><h2>Состояние морей</h2></caption><tr><td colspan='2'>Заголовок раздела <br>{$xml->seareport->title}</td></tr>";
				echo "<tr><td colspan='2'>{$xml->seareport->text[0]}</td></tr></table>";
				echo "<table align='center' bgcolor='ffcc55'><br>";
				echo "<caption><h2>Раздел штормовых предупреждений ЮФО</h2></caption>";
				echo "<tr><td colspan='2'>{$xml->warning->text[3]}</td></tr></table>";
				echo "<table align='center' bgcolor='ffcc55'><br>";
				echo "<caption><h2>Прогноз погоды и состояния морей</h2></caption><tr><td colspan='2'>Заголовок раздела <br>{$xml->seaforecast->title}</td></tr>";
				echo "<tr><td colspan='2'>{$xml->seaforecast->sea[0]->text[0]}</td></tr><tr><td colspan='2'></td></tr>";
				bufferWrite($xml);
				$xmldb = bufferJson($xml);
				$file = "skfo_sea.xml";
				include __DIR__ . "/../templates/section_status.php";
				echo "</table>";
				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " внесены изменения в файл " . $file . ".<br>--Раздел обзора состояния морей-- Заголовок: " . $seareport_title . "<br> Текст: " . $seareport_text . "<br> --Раздел прогноза погоды и состояния морей-- Заголовок: " . $seaforecast_title . "<br> Текст: " . $seaforecast_text0 . " <br> Информация об ОЯ: " . $sea_warning . " <br> После изменений файл имеет дату редактирования:" . date($dateFormat, bufferMtime($fl));
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
			}
			//З А Г Р Я З Н Е Н И Я
			if (isset($_POST['envwaste_text1'])) {
				$xml = bufferOpen('xml/xml_parts/skfo_envwaste.xml');
				$envwaste_title = $_POST['envwaste_title'];
				$envwaste_text0 = $_POST['envwaste_text0'];
				$envwaste_text1 = $_POST['envwaste_text1'];
				$xml->envwaste->title = $envwaste_title;
				$xml->envwaste->text[0] = $envwaste_text0;
				$xml->envwaste->text[1] = $envwaste_text1;
				echo "<table align='center' bgcolor='ffcc55'><br>";
				echo "<caption><h2>Мониторинг загрязнения среды</h2></caption><tr><td colspan='2'>Заголовок раздела <br>{$xml->envwaste->title}</td></tr>";
				echo "<tr><td colspan='2'>{$xml->envwaste->text[0]}</td></tr>
		<tr><td colspan='2'>{$xml->envwaste->text[1]}</td></tr>";
				bufferWrite($xml);
				$xmldb = bufferJson($xml);
				$file = "skfo_envwaste.xml";
				include __DIR__ . "/../templates/section_status.php";
				echo "</table>";
				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " внесены изменения в файл " . $file . ".<br> Заголовок: " . $envwaste_title . "<br> Текст: " . $envwaste_text0 . "<br>" . $envwaste_text1 . "<br> После изменений файл имеет дату редактирования:" . date($dateFormat, bufferMtime($fl));
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
			}
		}
		?>
	</div>