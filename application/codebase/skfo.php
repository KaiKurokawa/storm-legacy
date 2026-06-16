<?php
session_start();
if (!isset($_SESSION['login']) or ($_SESSION['access'] == "agro") or ($_SESSION['access'] == "regions") or ($_SESSION['access'] == "rivers") or ($_SESSION['access'] == "sea") or ($_SESSION['access'] == "envwaste") or ($_SESSION['access'] == "synop")) {
	header("Location: index.php");
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
	<title>СКФО заполнение данных</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="style.css" type="text/css">
</head>

<body style="font-family:Tahoma;">

	<div id="navigation" align="center" style=" background-color:#206080;">

		<img alt="" src="./ugms/ugms.png" height="70px" width="70px" border="0" align="center">
		<br>
		<H3>
			<p align="center" style="color:#FFF" ;>Федеральное государственное бюджетное учреждение <br>«Северо-Кавказское управление по гидрометеорологии и мониторингу окружающей среды»</p>
		</H3>
		<br>
		<H4>
			<a href="/ufo.php">Новый выпуск по ЮФО</a>
			<a href="/skfo.php">Новый выпуск по СКФО</a>
			<a href="/warning.php">Опасные явления</a>
			<a href='/informations.php'>Донесения</a>
			<a href="/logout.php">Выход</a>

		</H4>


	</div>
	<?php
	echo "<H5>  <p align=right text-color:#ffffff> Выполнен вход под уч.записью: " . $_SESSION['login'] . "</p</H5>";
	?>





	<div id='content2'>

		<?php







		setlocale(LC_ALL, 'ru_RU.utf-8');
		echo "<br><br>";
		include 'dbconn.php';
		include 'route.php';

		// таблица файлов
		include 'parts.php';
		echo "<form onsubmit='return checkForm(this)' action='skfo.php' method='POST'>
	<tr><td colspan='2'><input  type='submit' class='btn-style2' name='loadfiles'  value='Загрузить данные из файлов'></td></tr></form></table>";
		// end table files


		if (file_exists('xml/skfotest.xml')) {
			$xml = simplexml_load_file('xml/skfotest.xml');
			$xml_regions = simplexml_load_file('xml/skfotest.xml');
			$xml_agro = simplexml_load_file('xml/skfotest.xml');
			$xml_envwaste = simplexml_load_file('xml/skfotest.xml');
			$xml_rivers = simplexml_load_file('xml/skfotest.xml');
			$xml_sea = simplexml_load_file('xml/skfotest.xml');
			//SE20180707	$xml_synop = simplexml_load_file('xml/skfotest.xml');

			////////////////////////////////////////
			$xml_mapLegend = simplexml_load_file('xml/MapLegend.xml');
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

			//echo $mapLegend;
			/////////////////////////////////////////////


			$d = (string) $xml;



			if (!empty($_POST['loadfiles'])) {
				/*SE20180707	if (date('Y-m-d')==date('Y-m-d', filemtime('xml/xml_parts/skfo_regions.xml'))){
	$xml_regions =simplexml_load_file('xml/xml_parts/skfo_regions.xml');
	echo "<H1 align=center>Загружена информация из файла skfo_regions</H1>";
	}
*/
				if (date('Y-m-d') == date('Y-m-d', filemtime('xml/xml_parts/skfo_agro.xml'))) {
					$xml_agro = simplexml_load_file('xml/xml_parts/skfo_agro.xml');
					echo "<H1 align=center>Загружена информация из файла skfo_agro</H1>";
					$files = " skfo_agro.xml ";
				}
				if (date('Y-m-d') == date('Y-m-d', filemtime('xml/xml_parts/skfo_envwaste.xml'))) {
					$xml_envwaste = simplexml_load_file('xml/xml_parts/skfo_envwaste.xml');
					echo "<H1 align=center>Загружена информация из файла skfo_envwaste</H1>";
					$files = $files . " skfo_envwaste.xml ";
				}
				if (date('Y-m-d') == date('Y-m-d', filemtime('xml/xml_parts/skfo_rivers.xml'))) {
					$xml_rivers = simplexml_load_file('xml/xml_parts/skfo_rivers.xml');
					echo "<H1 align=center>Загружена информация из файла skfo_rivers</H1>";
					$files = $files . " skfo_rivers.xml ";
				}
				if (date('Y-m-d') == date('Y-m-d', filemtime('xml/xml_parts/skfo_sea.xml'))) {
					$xml_sea = simplexml_load_file('xml/xml_parts/skfo_sea.xml');
					echo "<H1 align=center>Загружена информация из файла skfo_sea</H1>";
					$files = $files . " skfo_sea.xml ";
				}

				if (date('Y-m-d') == date('Y-m-d', filemtime('xml/xml_parts/skfo_synoptic.xml'))) {
					//SE20180707	$xml_synop =simplexml_load_file('xml/xml_parts/skfo_synoptic.xml');
					$xml_regions = simplexml_load_file('xml/xml_parts/skfo_synoptic.xml');
					echo "<H1 align=center>Загружена информация из файла skfo_synoptic</H1>";
					$files = $files . " skfo_synoptic.xml ";
				}

				include 'dbconn.php';
				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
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


			date_default_timezone_set("UTC");
			$date_now = date('Y-m-d');
			$time_1 = strtotime("-1 day");
			$time1 = strtotime("+1 day");
			$time3 = strtotime("+3 day");

			$date_1 = date("Y-m-d", $time_1);
			$date1 = date("Y-m-d", $time1);
			$date3 = date("Y-m-d", $time3);

			//echo "<br>".$date_1;

			$date_array_now = explode("-", $date_now);
			$time_array_1 = explode("-", $date_1);
			$time_array1 = explode("-", $date1);
			$time_array3 = explode("-", $date3);

			$m_now = $date_array_now[1];
			$m_1 = $time_array_1[1];
			$m1 = $time_array1[1];
			$m3 = $time_array3[1];

			$date_v4era = $time_array_1[0];
			$date_zavtra = $time_array1[0];
			$date_posle = $time_array3[0];
			$segodnya = $date_array_now[0] . " " . $monthes[$m_now] . " " . $date_array_now[2] . " г.";
			$zavtra = $date_zavtra . " " . $monthes[$m1] . " " . $date_array_now[2] . " г.";


			// раздел загрузки карты прогноза (сделано 26.03.2020 в связи карантинным режимом работы)
			echo "<script type='text/javascript'>  
 function onResponse(d) {  
 eval('var obj = ' + d + ';');  
 alert('Файл ' + obj.filename + (obj.success ? ' ' : ' НЕ ') +   
    'загружен.');  
 }  
 </script> 
 <iframe id='rFrame' name='rFrame' style='display: none'>  no iframe
</iframe>  
  <table align='center' bgcolor='afffaa'><br><H2><caption >Карта по СКФО</caption></H2><p align=center ><tr align=center ><td colspan=4>
<form action='handler_skfo.php' target='rFrame' method='POST'   
   enctype='multipart/form-data'>  
<input type='file' name='loadfile' value='Загрузить' accept='image/gif'>  </td><tr>


</tr><td> 
   Условные обозначения карты:
   
 </td>
 <td>
 <label><input type='radio' name='mapLegend' value='summer' $mapLegend_summer>
 Летние символы
 </label>
 </td>
  <td>
  <label><input type='radio' name='mapLegend' value='winter' $mapLegend_winter>
 Зимние символы
 </label>
 </td>
 <td>
 <input type='submit' value='Загрузить'>  
 </td>
 </tr>
  </form>
</table>";
			///
			echo "<form onsubmit='return checkForm(this)' action='addskfo.php' method=POST>";
			echo "<table align='center' text-align=center bgcolor='afffaa'><br><H2><caption >Погода по СКФО</caption></H2><p align=center >
<H3><tr align=center ><td>Номер выпуска <input type=text name='release' value='{$xml->number}' id='release' autofocus /></H3> </p><p id='err_release' class='error'></p>
</td></tr>";
			echo "<p><H3><tr><td>Дата составления выпуска  <input type=text name='date' value='$segodnya'/> </H3></caption></p></td></tr>";
			echo "<p><H3><tr><td>Заголовок карты <input type=text name='map'  size='40' value='Карта погоды за прошедшие сутки с 06 ч " . $date_v4era . " " . $monthes[$m_1] . " до 06 ч " . $date_array_now[0] . " " . $monthes[$m_now] . "'/> </H3></caption></p></td></tr></table>";
			//echo "<p><H3><tr><td>Заголовок карты <input type=text name='map'  size='40' value='Карта прогноза погоды на ".$zavtra."'/> </H3></caption></p></td></tr></table>";

			echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел предупреждения об опасных явлениях и неблагоприятных условиях </caption></H3><p>
<H5><tr><td>Заголовок раздела<input type=text name='warning_title' size='80'
		value='{$xml->warning->title}' /></p></td></tr>";
			//SE20180707 echo "<p><H5><tr><td>Раздел синоптика<textarea name='warning_text0' cols='110' rows='5'>".$xml_synop->warning->text[0]."</textarea></p></p></td></tr>";
			echo "<p><H5><tr><td>Раздел синоптика<textarea name='warning_text0' cols='110' rows='5'>" . $xml_regions->warning->text[0] . "</textarea></p></p></td></tr>";
			echo "<p><H5><tr><td>Раздел агрометеоролога<textarea name='warning_text1' cols='110' rows='5'>" . $xml_agro->warning->text[1] . "</textarea></p></p></td></tr>";
			echo "<p><H5><tr><td>Раздел гидролога<textarea name='warning_text2' cols='110' rows='5'>" . $xml_rivers->warning->text[2] . "</textarea></p></p></td></tr>
<p><H5><tr><td>Раздел океанолога<textarea name='warning_text3' cols='110' rows='5'>" . $xml_sea->warning->text[3] . "</textarea></H5></p></td></tr>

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


			echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел фактической погоды за период</caption></H3><p>
<H5><tr><td>Заголовок раздела <input type=text name='fact_pogoda' size='80'
		value='Фактическая  погода  прошедших суток с 06 ч  " . $date_v4era . " " . $monthes[$m_1] . " до 06 ч " . $date_array_now[0] . " " . $monthes[$m_now] . "' /></p></td></tr>";
			//echo "<p><H5><tr><td>Значения фактической погоды <br><textarea name='fact_data' cols='90' rows='20'>".$xml->real->data."</textarea></p></td></tr></table>";


			//--------------чтение xml для нормы осадков

			$xml_n_skfo = simplexml_load_file('xml/norma-skfo.xml');
			$xml_t_skfo = simplexml_load_file('xml/table-skfo.xml');
			$date_M = date('F');

			//------------------------------------------

			//--------------формирование таблицы по городам
			echo "<table align='center' border='0' cellspacing='0' cellpdding='0' width='100%' style='border: 1px solid; border-color: rgb(37,43,78)'>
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
</table>";


			//--------------



			echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел обзора погоды</caption></H3><p>
<H5><tr><td>Заголовок раздела <input type=text name='obzor_title' size='80'
		value='ОБЗОР НЕБЛАГОПРИЯТНЫХ И ОПАСНЫХ МЕТЕОРОЛОГИЧЕСКИХ ЯВЛЕНИЙ ПРОШЕДШИХ СУТОК С 06 ч  " . $date_v4era . " " . $monthes[$m_1] . "  до  06 ч " . $date_array_now[0] . " " . $monthes[$m_now] . "' /></p></td></tr>";
			echo "<p><H5><tr><td>Текстовый абзац раздела <br><textarea name='obzor_text' cols='90' rows='11'>" . $xml->report->text[0] . "</textarea></p></td></tr></table>";

			/*
echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел обзора агрометеорологических условий</caption></H3><p>
<H5><tr><td>Заголовок раздела <input type=text name='agro_title' size='80'
		value='{$xml->agro->title}' /></p></td></tr>";
echo "<p><H5><tr><td>Текстовый абзац раздела <br><textarea name='agro_text' cols='90' rows='11'>".$xml->agro->text[0]."</textarea></p></td></tr></table>";
*/
			echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел прогноза погоды</caption></H3><p>
<H5><tr><td>Заголовок раздела <input type=text name='regions_title' size='80'
		value='ПРОГНОЗ  ПОГОДЫ  С 18 ч " . $date_array_now[0] . " " . $monthes[$m_now] . " ДО 18 ч " . $date_zavtra . " " . $monthes[$m1] . "' /></p></td></tr>";
			echo "<p><H5><tr><td>Текстовый абзац раздела </H5><textarea name='regions_text0' cols='120' rows='10'>" . $xml_regions->regions->text[0] . "</textarea></p></td></tr>";
			echo "<p>
<H5><tr><td>Заголовок раздела <input type=text name='regions_title2' size='80'
		value='ПРОГНОЗ  ПОГОДЫ  С 18 ч " . $date_zavtra . " " . $monthes[$m1] . " ДО 18 ч " . $date_posle . " " . $monthes[$m3] . "' /></p></td></tr>

<p><H5><tr><td>Новый абзац </H5><textarea name='regions_text1' cols='120' rows='10'>" . $xml_regions->regions->text[1] . "</textarea></p></td></tr>";
			echo "<p><H5><tr><td>Новый абзац </H5><textarea name='regions_text2' cols='120' rows='10'>" . $xml_regions->regions->text[2] . "</textarea></p></td></tr>";

			echo "</table>";


			echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел гидрологической обстановки на реках и водохранилищах</caption></H3><p>
<H5><tr><td>Заголовок раздела <input type=text name='rivers_title' size='80'
		value='{$xml_rivers->rivers->title}' /></p></td></tr>";
			echo "<p><H5><tr><td>Текстовый абзац раздела </H5><textarea name='rivers_text' cols='90' rows='15'>" . $xml_rivers->rivers->text[0] . "</textarea></p></td></tr></table>";



			echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел обзора состояния морей</caption></H3><p>
<H5><tr><td>Заголовок раздела <input type=text name='seareport_title' size='80'
		value='ОБЗОР НЕБЛАГОПРИЯТНЫХ И ОПАСНЫХ МОРСКИХ ЯВЛЕНИЙ  ПРОШЕДШИХ СУТОК С 06 ч  " . $date_v4era . " " . $monthes[$m_1] . "  до  06 ч " . $date_array_now[0] . " " . $monthes[$m_now] . "' /></p></td></tr>";
			echo "<p><H5><tr><td>Текстовый абзац раздела </H5><textarea name='seareport_text' cols='90' rows='15'>" . $xml_sea->seareport->text[0] . "</textarea></p></td></tr></table>";


			echo "<table align='center' bgcolor='ffcc55'><br><H4><caption>Раздел прогноза погоды и состояния морей</caption></H4>
<tr><td align=right>Заголовок раздела <input type=text name='seaforecast_title' size='80'	
value='ПРОГНОЗ ПОГОДЫ И СОСТОЯНИЯ КАСПИЙСКОГО МОРЯ  С  18 ч  " . $date_array_now[0] . " " . $monthes[$m_now] . "  ДО  18 ч  " . $date_zavtra . " " . $monthes[$m1] . "' /></td></tr>";
			echo "<p><H5><tr><td>Северный и Средний Каспий </H5><textarea name='sevkaspii_text' cols='90' rows='7'>" . $xml_sea->seaforecast->sea[0]->text[0] . "</textarea></p></td></tr>";


			echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел обзора агрометеорологических условий</caption></H3><p>
<H5><tr><td>Заголовок раздела <input type=text name='agro_title' size='80'
		value='{$xml_agro->agro->title}' /></p></td></tr>";
			echo "<p><H5><tr><td>Текстовый абзац раздела <br><textarea name='agro_text' cols='90' rows='11'>" . $xml_agro->agro->text[0] . "</textarea></p></td></tr></table>";

			echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел информации по мониторингу загрязнения окружающей среды</caption></H3>
<tr><td align=right>Заголовок раздела <input type=text name='envwaste_title' size='90'	value='{$xml_envwaste->envwaste->title}' /></td></tr>";
			echo "<p><H5><tr><td>Текстовый абзац раздела </H5><textarea name='envwaste_text0' cols='90' rows='7'>" . $xml_envwaste->envwaste->text[0] . "</textarea></p></td></tr>";
			echo "<p><H5><tr><td>Текстовый абзац раздела </H5><textarea name='envwaste_text1' cols='90' rows='7'>" . $xml_envwaste->envwaste->text[1] . "</textarea></p></td></tr>";
			echo "</table>";


			$xml_signature = simplexml_load_file('xml/signature.xml');
			echo "<br><br><table align='center' bgcolor='ffcc55'><br><H3><caption>Подпись в бюллетене    <p></caption></H3>";
			echo "<p><H5><tr><td><select name='signature'>";
			$i = 0;
			foreach ($xml_signature->sub as $crc) {

				echo "<option value=" . $i . ">" . $crc . "</option>";
				$i = $i + 1;
			}
			echo "  </select></p> </H3></p></td></tr></table>";


			echo "<p align='center'><input id='submit-form' type='submit' class='btn-style2' name='updatepost' value='Сохранить'></p></form>";
		} else {
			exit('Не удалось открыть файл skfo.xml');
		}

		?>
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
				//	 document.getElementById("input").focus();

				return false;
			};
			return true;
		};
	</script>