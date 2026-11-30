<?php
require_once __DIR__ . "/../../common/bootstrap.php";
if (!isset($_SESSION['login']) or ($_SESSION['access'] == "agro") or ($_SESSION['access'] == "regions") or ($_SESSION['access'] == "rivers") or ($_SESSION['access'] == "sea") or ($_SESSION['access'] == "envwaste") or ($_SESSION['access'] == "synop")) {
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
<body class="app-shell digest-page digest-assembly" style="font-family:Tahoma;">
	<?php require __DIR__ . "/../../common/templates/header.php"; ?>
	<div id='content2'>
<div class="page-heading"><p class="page-heading__eyebrow">Дайджест · СКФО</p><h1>Подготовка выпуска</h1><p>Карта, данные разделов и параметры бюллетеня.</p></div>
		<?php
		useAppLocale('utf8');
		require_once __DIR__ . "/../../common/legacy_database.php";
		require_once __DIR__ . "/../../common/paths.php";
		// таблица файлов
		echo '<div class="parts-panel">';
		$digestRegion = 'skfo';
                include __DIR__ . "/../templates/sections_status.php";
		echo "<form onsubmit='return checkForm(this)' action='/digest/pages/skfo.php' method='POST'>
	<input type='submit' class='ui-button ui-button--secondary' name='loadfiles' value='Загрузить данные разделов'></form>";
		echo '</div>';
		echo '<div class="form-main">';
		if (bufferExists('xml/skfotest.xml')) {
			$xml = bufferOpen('xml/skfotest.xml');
			$xml_regions = bufferOpen('xml/skfotest.xml');
			$xml_agro = bufferOpen('xml/skfotest.xml');
			$xml_envwaste = bufferOpen('xml/skfotest.xml');
			$xml_rivers = bufferOpen('xml/skfotest.xml');
			$xml_sea = bufferOpen('xml/skfotest.xml');
			require_once __DIR__ . "/../../common/storage/buffer_document.php";
			$xml_mapLegend = BufferDocument::load(
				BufferStore::fromEnvironment(), 'MapLegend'
			);
			$mapLegend = $xml_mapLegend->legend;
			if ($mapLegend == "summer") {
				$mapLegend_summer = "checked";
			} else {
				$mapLegend_summer = "";
			}
			if ($mapLegend == 'winter') {
				$mapLegend_winter = "checked";
			} else {
				$mapLegend_winter = "";
			}
			$d = (string) $xml;
			if (!empty($_POST['loadfiles'])) {
				if (date('Y-m-d') == date('Y-m-d', bufferMtime('xml/xml_parts/skfo_agro.xml'))) {
					$xml_agro = bufferOpen('xml/xml_parts/skfo_agro.xml');
					echo "<p class='ui-notice'>Загружена информация из файла skfo_agro</p>";
					$files = " skfo_agro.xml ";
				}
				if (date('Y-m-d') == date('Y-m-d', bufferMtime('xml/xml_parts/skfo_envwaste.xml'))) {
					$xml_envwaste = bufferOpen('xml/xml_parts/skfo_envwaste.xml');
					echo "<p class='ui-notice'>Загружена информация из файла skfo_envwaste</p>";
					$files = $files . " skfo_envwaste.xml ";
				}
				if (date('Y-m-d') == date('Y-m-d', bufferMtime('xml/xml_parts/skfo_rivers.xml'))) {
					$xml_rivers = bufferOpen('xml/xml_parts/skfo_rivers.xml');
					echo "<p class='ui-notice'>Загружена информация из файла skfo_rivers</p>";
					$files = $files . " skfo_rivers.xml ";
				}
				if (date('Y-m-d') == date('Y-m-d', bufferMtime('xml/xml_parts/skfo_sea.xml'))) {
					$xml_sea = bufferOpen('xml/xml_parts/skfo_sea.xml');
					echo "<p class='ui-notice'>Загружена информация из файла skfo_sea</p>";
					$files = $files . " skfo_sea.xml ";
				}
				if (date('Y-m-d') == date('Y-m-d', bufferMtime('xml/xml_parts/skfo_synoptic.xml'))) {
					$xml_regions = bufferOpen('xml/xml_parts/skfo_synoptic.xml');
					echo "<p class='ui-notice'>Загружена информация из файла skfo_synoptic</p>";
					$files = $files . " skfo_synoptic.xml ";
				}
				require_once __DIR__ . "/../../common/legacy_database.php";
				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " загружены данные из файлов разделов: " . $files;
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('4444','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
			}
			$d = (string) $xml;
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
			useAppTimezone('utc');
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
			// раздел загрузки карты прогноза (сделано 26.03.2020 в связи карантинным режимом работы)
			echo "<script type='text/javascript'>
 function onResponse(d) {
 var obj = typeof d === 'string' ? JSON.parse(d) : d;
 var status = document.getElementById('map-upload-status');
 status.textContent = obj.message;
 status.className = obj.success ? 'map-upload__status map-upload__ready' : 'map-upload__status detail-notice';
 }
 </script>
 <iframe id='rFrame' name='rFrame' style='display: none'>  no iframe
</iframe>
";
            require __DIR__ . "/../templates/map_upload.php";
			echo "<form onsubmit='return checkForm(this)' action='/digest/actions/save_skfo.php' method=POST>";
			echo "<table align='center' text-align=center bgcolor='afffaa'><caption><h2>Параметры выпуска</h2></caption><tr align=center ><td>Номер выпуска <input type=text name='release' value='{$xml->number}' id='release' /><span id='err_release' class='error'></span></td></tr>";
			echo "<tr><td>Дата составления выпуска  <input type=text name='date' value='$segodnya'/> </td></tr>";
			echo "<tr><td>Заголовок карты <input type=text name='map'  size='40' value='Карта погоды за прошедшие сутки с 06 ч " . $date_v4era . " " . $monthes[$m_1] . " до 06 ч " . $date_array_now[2] . " " . $monthes[$m_now] . "'/> </td></tr></table>";
			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Опасные явления и неблагоприятные условия</h2></caption><tr><td>Заголовок раздела<input type=text name='warning_title' size='80'
		value='{$xml->warning->title}' /></td></tr>";
			echo "<tr><td>Раздел синоптика<textarea name='warning_text0' cols='110' rows='5'>" . $xml_regions->warning->text[0] . "</textarea></td></tr>";
			echo "<tr><td>Раздел агрометеоролога<textarea name='warning_text1' cols='110' rows='5'>" . $xml_agro->warning->text[1] . "</textarea></td></tr>";
			echo "<tr><td>Раздел гидролога<textarea name='warning_text2' cols='110' rows='5'>" . $xml_rivers->warning->text[2] . "</textarea></td></tr>
<tr><td>Раздел океанолога<textarea name='warning_text3' cols='110' rows='5'>" . $xml_sea->warning->text[3] . "</textarea></td></tr>
</table>";
			echo "<br><p align='center'><input type='radio' name='radio' value='Не заполнять раздел снежного покрова' onclick='hideFields(true)' checked> Не заполнять раздел снежного покрова</p>
<p align='center'><input type='radio' name='radio' value='Заполнить раздел снежного покрова' onclick='hideFields(false)'> Заполнить раздел снежного покрова </p>";
			echo "<div id='hidden_fields'>
        <p align='center'>Заголовок: <input type=text name='montain_title' size='80' /></p>
        <p align='center'>Текстовый абзац раздела: <textarea name='montain_text' cols='90' rows='6'>" . $xml->montain->text . "</textarea></p>
</div>
<script type='text/javascript'>
        document.getElementById('hidden_fields').style.display = 'none';
function hideFields(hide){
        document.getElementById('hidden_fields').style.display = hide ? 'none' : 'block';
}
</script>";
			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Фактическая погода</h2></caption><tr><td>Заголовок раздела <input type=text name='fact_pogoda' size='80'
		value='Фактическая  погода  прошедших суток с 06 ч  " . $date_v4era . " " . $monthes[$m_1] . " до 06 ч " . $date_array_now[2] . " " . $monthes[$m_now] . "' /></td></tr>";
			//чтение xml для нормы осадков
			$xml_n_skfo = bufferOpen('xml/norma-skfo.xml');
			$xml_t_skfo = bufferOpen('xml/table-skfo.xml');
			$date_M = date('F');
			//формирование таблицы по городам
			echo "</table><div class='table-scroll' role='region' aria-label='Наблюдения на станциях' tabindex='0'><table class='observation-grid' align='center' border='0' cellspacing='0' cellpdding='0' width='100%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<tr style='background-color: rgb(242,253,255);'>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)' rowspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Пункт наблюдения</div>
</td>
<td width='24%' style='border: 1px solid; border-color: rgb(37,43,78)' colspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Температура воздуха,С</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)' rowspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Макс. скорость ветра, м/с</div></td>
<td width='24%' style='border: 1px solid; border-color: rgb(37,43,78)' colspan='3'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Атмосферные осадки, мм</div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)' rowspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Явления погоды</div></td></tr>
<tr style='background-color: rgb(242,253,255);'>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Макс. вчерашнего дня</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Мин. прошедшей ночи</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>За сутки</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>С  начала месяца</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Норма (" . $monthes[$m_now] . ") </div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='s0'  size='12' value='Ставрополь'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='s1'  size='2' value='{$xml_t_skfo->Ставрополь->s1}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='s2'  size='2' value='{$xml_t_skfo->Ставрополь->s2}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='s3'  size='2' value='{$xml_t_skfo->Ставрополь->s3}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='s4'  size='2' value='{$xml_t_skfo->Ставрополь->s4}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='s5'  size='2' value='{$xml_t_skfo->Ставрополь->s5}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='sn'  size='2' value='" . $xml_n_skfo->$date_M->Ставрополь . "'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='s6'  size='35' value='{$xml_t_skfo->Ставрополь->s6}'/></div></td></tr>
<tr><td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='ch0'  size='12' value='Черкесск'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='ch1'  size='2' value='{$xml_t_skfo->Черкесск->ch1}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='ch2'  size='2' value='{$xml_t_skfo->Черкесск->ch2}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='ch3'  size='2' value='{$xml_t_skfo->Черкесск->ch3}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='ch4'  size='2' value='{$xml_t_skfo->Черкесск->ch4}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='ch5'  size='2' value='{$xml_t_skfo->Черкесск->ch5}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='chn'  size='2' value='" . $xml_n_skfo->$date_M->Черкесск . "'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='ch6'  size='35' value='{$xml_t_skfo->Черкесск->ch6}'/></div></td></tr>
<tr><td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='nl0'  size='12' value='Нальчик'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='nl1'  size='2' value='{$xml_t_skfo->Нальчик->nl1}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='nl2'  size='2' value='{$xml_t_skfo->Нальчик->nl2}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='nl3'  size='2' value='{$xml_t_skfo->Нальчик->nl3}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='nl4'  size='2' value='{$xml_t_skfo->Нальчик->nl4}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='nl5'  size='2' value='{$xml_t_skfo->Нальчик->nl5}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='nln'  size='2' value='" . $xml_n_skfo->$date_M->Нальчик . "'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='nl6'  size='35' value='{$xml_t_skfo->Нальчик->nl6}'/></div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='v0'  size='12' value='Владикавказ'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='v1'  size='2' value='{$xml_t_skfo->Владикавказ->v1}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='v2'  size='2' value='{$xml_t_skfo->Владикавказ->v2}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='v3'  size='2' value='{$xml_t_skfo->Владикавказ->v3}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='v4'  size='2' value='{$xml_t_skfo->Владикавказ->v4}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='v5'  size='2' value='{$xml_t_skfo->Владикавказ->v5}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='vn'  size='2' value='" . $xml_n_skfo->$date_M->Владикавказ . "'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='v6'  size='35' value='{$xml_t_skfo->Владикавказ->v6}'/></div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='nz0'  size='12' value='Назрань'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='nz1'  size='2' value='{$xml_t_skfo->Назрань->nz1}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='nz2'  size='2' value='{$xml_t_skfo->Назрань->nz2}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='nz3'  size='2' value='{$xml_t_skfo->Назрань->nz3}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='nz4'  size='2' value='{$xml_t_skfo->Назрань->nz4}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='nz5'  size='2' value='{$xml_t_skfo->Назрань->nz5}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='nzn'  size='2' value='" . $xml_n_skfo->$date_M->Назрань . "'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='nz6'  size='35' value='{$xml_t_skfo->Назрань->nz6}'/></div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='g0'  size='12' value='Грозный'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='g1'  size='2' value='{$xml_t_skfo->Грозный->g1}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='g2'  size='2' value='{$xml_t_skfo->Грозный->g2}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='g3'  size='2' value='{$xml_t_skfo->Грозный->g3}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='g4'  size='2' value='{$xml_t_skfo->Грозный->g4}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='g5'  size='2' value='{$xml_t_skfo->Грозный->g5}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='gn'  size='2' value='" . $xml_n_skfo->$date_M->Грозный . "'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='g6'  size='35' value='{$xml_t_skfo->Грозный->g6}'/></div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='m0'  size='12' value='Махачкала'/></div>
</td><td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='m1'  size='2' value='{$xml_t_skfo->Махачкала->m1}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='m2'  size='2' value='{$xml_t_skfo->Махачкала->m2}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='m3'  size='2' value='{$xml_t_skfo->Махачкала->m3}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='m4'  size='2' value='{$xml_t_skfo->Махачкала->m4}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='m5'  size='2' value='{$xml_t_skfo->Махачкала->m5}'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='mn'  size='2' value='" . $xml_n_skfo->$date_M->Махачкала . "'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='m6'  size='35' value='{$xml_t_skfo->Махачкала->m6}'/></div></td></tr>
</table></div>";
			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Обзор погоды</h2></caption><tr><td>Заголовок раздела <input type=text name='obzor_title' size='80'
		value='ОБЗОР НЕБЛАГОПРИЯТНЫХ И ОПАСНЫХ МЕТЕОРОЛОГИЧЕСКИХ ЯВЛЕНИЙ ПРОШЕДШИХ СУТОК С 06 ч  " . $date_v4era . " " . $monthes[$m_1] . "  до  06 ч " . $date_array_now[2] . " " . $monthes[$m_now] . "' /></td></tr>";
			echo "<tr><td>Текстовый абзац раздела <br><textarea name='obzor_text' cols='90' rows='11'>" . $xml->report->text[0] . "</textarea></td></tr></table>";
			/*
echo "<table align='center' bgcolor='ffcc55'><caption><h2>Агрометеорологические условия</h2></caption><tr><td>Заголовок раздела <input type=text name='agro_title' size='80'
		value='{$xml->agro->title}' /></td></tr>";
echo "<tr><td>Текстовый абзац раздела <br><textarea name='agro_text' cols='90' rows='11'>".$xml->agro->text[0]."</textarea></td></tr></table>";
*/
			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Прогноз погоды</h2></caption><tr><td>Заголовок раздела <input type=text name='regions_title' size='80'
		value='ПРОГНОЗ  ПОГОДЫ  С 18 ч " . $date_array_now[2] . " " . $monthes[$m_now] . " ДО 18 ч " . $date_zavtra . " " . $monthes[$m1] . "' /></td></tr>";
			echo "<tr><td>Текстовый абзац раздела <textarea name='regions_text0' cols='120' rows='10'>" . $xml_regions->regions->text[0] . "</textarea></td></tr>";
			echo "<tr><td>Заголовок раздела <input type=text name='regions_title2' size='80'
		value='ПРОГНОЗ  ПОГОДЫ  С 18 ч " . $date_zavtra . " " . $monthes[$m1] . " ДО 18 ч " . $date_posle . " " . $monthes[$m3] . "' /></td></tr>
<tr><td>Новый абзац <textarea name='regions_text1' cols='120' rows='10'>" . $xml_regions->regions->text[1] . "</textarea></td></tr>";
			echo "<tr><td>Новый абзац <textarea name='regions_text2' cols='120' rows='10'>" . $xml_regions->regions->text[2] . "</textarea></td></tr>";
			echo "</table>";
			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Реки и водохранилища</h2></caption><tr><td>Заголовок раздела <input type=text name='rivers_title' size='80'
		value='{$xml_rivers->rivers->title}' /></td></tr>";
			echo "<tr><td>Текстовый абзац раздела <textarea name='rivers_text' cols='90' rows='15'>" . $xml_rivers->rivers->text[0] . "</textarea></td></tr></table>";
			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Состояние морей</h2></caption><tr><td>Заголовок раздела <input type=text name='seareport_title' size='80'
		value='ОБЗОР НЕБЛАГОПРИЯТНЫХ И ОПАСНЫХ МОРСКИХ ЯВЛЕНИЙ  ПРОШЕДШИХ СУТОК С 06 ч  " . $date_v4era . " " . $monthes[$m_1] . "  до  06 ч " . $date_array_now[2] . " " . $monthes[$m_now] . "' /></td></tr>";
			echo "<tr><td>Текстовый абзац раздела <textarea name='seareport_text' cols='90' rows='15'>" . $xml_sea->seareport->text[0] . "</textarea></td></tr></table>";
			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Прогноз погоды и состояния морей</h2></caption>
<tr><td align=right>Заголовок раздела <input type=text name='seaforecast_title' size='80'
value='ПРОГНОЗ ПОГОДЫ И СОСТОЯНИЯ КАСПИЙСКОГО МОРЯ  С  18 ч  " . $date_array_now[2] . " " . $monthes[$m_now] . "  ДО  18 ч  " . $date_zavtra . " " . $monthes[$m1] . "' /></td></tr>";
			echo "<tr><td>Северный и Средний Каспий <textarea name='sevkaspii_text' cols='90' rows='7'>" . $xml_sea->seaforecast->sea[0]->text[0] . "</textarea></td></tr>";
			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Агрометеорологические условия</h2></caption><tr><td>Заголовок раздела <input type=text name='agro_title' size='80'
		value='{$xml_agro->agro->title}' /></td></tr>";
			echo "<tr><td>Текстовый абзац раздела <br><textarea name='agro_text' cols='90' rows='11'>" . $xml_agro->agro->text[0] . "</textarea></td></tr></table>";
			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Мониторинг загрязнения среды</h2></caption>
<tr><td align=right>Заголовок раздела <input type=text name='envwaste_title' size='90'	value='{$xml_envwaste->envwaste->title}' /></td></tr>";
			echo "<tr><td>Текстовый абзац раздела <textarea name='envwaste_text0' cols='90' rows='7'>" . $xml_envwaste->envwaste->text[0] . "</textarea></td></tr>";
			echo "<tr><td>Текстовый абзац раздела <textarea name='envwaste_text1' cols='90' rows='7'>" . $xml_envwaste->envwaste->text[1] . "</textarea></td></tr>";
			echo "</table>";
			$xml_signature = bufferOpen('xml/signature.xml');
			echo "<br><br><table align='center' bgcolor='ffcc55'><caption><h2>Подпись в бюллетене</h2></caption>";
			echo "<tr><td><select name='signature'>";
			$i = 0;
			foreach ($xml_signature->sub as $crc) {
				echo "<option value=" . $i . ">" . $crc . "</option>";
				$i = $i + 1;
			}
			echo "  </select></td></tr></table>";
			echo "<p align='center'><input id='submit-form' type='submit' class='btn-style2' name='updatepost' value='Сохранить'></p></form>";
		} else {
			exit('Не удалось открыть файл skfo.xml');
		}
		?>
		</div>
	</div>
	<script type="text/javascript">
		function checkForm(form) {
			var rel = document.getElementById('release').value;
			rel_split = rel.split("-");
			if (isNaN(rel_split[0]) || rel_split[0] == '') {
				document.getElementById('err_release').innerHTML = 'Поле заполняется в формате "00-ю или 00-ск';
				window.scrollTo(0, 0);
				window.alert("Некорректно заполнено поле: Номер выпуска");
				release.focus();
				return false;
			};
			return true;
		};
	</script>