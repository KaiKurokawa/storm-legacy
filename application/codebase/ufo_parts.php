<?php
session_start();
if (!isset($_SESSION['login']) or ($_SESSION['access'] !== "agro") and ($_SESSION['access'] !== "regions") and ($_SESSION['access'] !== "rivers") and ($_SESSION['access'] !== "sea") and ($_SESSION['access'] !== "envwaste") and ($_SESSION['access'] !== "synop")) {
	header("Location: index.php");
}
header('Content-type: text/html; charset=utf-8');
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
	<div id="navigation" align="center" style=" background-color:#206080;">
		<img alt="" src="./ugms/ugms.png" height="70px" width="70px" border="0" align="center">
		<br>
		<H3>
			<p align="center" style="color:#FFF" ;>Федеральное государственное бюджетное учреждение <br>«Северо-Кавказское управление по гидрометеорологии и мониторингу окружающей среды»</p>
		</H3>
		<br>
		<H4>

			<a href="/ufo_parts.php">Раздел ЮФО</a>
			<?php
			if ($_SESSION['access'] !== "regions") {
				echo "<a href='/skfo_parts.php'>Раздел СКФО</a>";
			}
			if (($_SESSION['access'] == "sea") or ($_SESSION['access'] == "oper")) {
				echo "<a href='/SEA/sea.php'>Навтекс</a>";
			}
			//		if($_SESSION['access']=="agro" or ($_SESSION['access']=="synop") or ($_SESSION['access']=="rivers")) {
			echo "<a href='/warning.php'>Опасные явления</a>";
			//		}

			?>
			<a href='/informations.php'>Донесения</a>
			<a href="/logout.php">Выход</a>
		</H4>
	</div>

	<?php
	echo "<H5>  <p align=right text-color:#ffffff> Выполнен вход под уч.записью: " . $_SESSION['login'] . "</p</H5>";
	?>

	<div id="content">

		<?php
		date_default_timezone_set("UTC");
		setlocale(LC_ALL, 'ru_RU.windows-1251');
		echo "<br><br>";
		include 'dbconn.php';
		include 'route.php';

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


		if (empty($_POST['update_parts'])) {

			echo "<form action='ufo_parts.php' method='POST'>";

			echo "<table align=center style= 'alignment: center; 
	float: center;
	width: 900px;
font-size: 11px;
padding-left: 0.1%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
text-align: center;'><br><H3>";

			//А Г Р О
			if ($_SESSION['access'] == "agro") {
				$xml = simplexml_load_file('xml/xml_parts/ufo_agro.xml');

				echo "<caption>Раздел опасных явлений ЮФО</caption></H3>";


				echo "<p><H5><tr><td colspan='2'>Раздел опасных явлений агрометеорологии <br><textarea name='agro_warning' cols='100' rows='11'>" . $xml->warning->text[1] . "</textarea></p></td></tr></table>";

				echo "<table align='center' style= 'alignment: center; 
	float: center;
	width: 900px;'><br><H3>";
				//echo "<caption>Раздел обзора агрометеорологических условий ЮФО</caption></H3><p>";
				echo "<caption>Раздел обзора агрометеорологических условий ЮФО</caption></H3><p>
<H5><tr><td colspan='2'>Заголовок раздела <br><input type=text name='agro_title' size='100'
		value='{$xml->agro->title}' /></p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='agro_text' cols='100' rows='11'>" . $xml->agro->text[0] . "</textarea></p></td></tr>";
				$file = "ufo_agro.xml";
			}

			//П Р О Г Н О З
			if ($_SESSION['access'] == "regions") {
				$xml = simplexml_load_file('xml/xml_parts/ufo_regions.xml');

				echo "<caption>Раздел прогноза ЮФО</caption></H3><p>
<H5><tr><td colspan='2'>Заголовок раздела <br><input type=text name='regions_title' size='100'
		value='ПРОГНОЗ  ПОГОДЫ  С 18 ч " . $date_array_now[0] . " " . $monthes[$m_now] . " ДО 18 ч " . $date_posle . " " . $monthes[$m3] . "' /></p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='regions_text3' cols='100' rows='11'>" . $xml->regions->text[3] . "</textarea></p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='regions_text4' cols='100' rows='11'>" . $xml->regions->text[4] . "</textarea></p></td></tr>";
				$file = "ufo_regions.xml";
			}


			//С И Н О П Т И К
			if ($_SESSION['access'] == "synop") {
				$xml = simplexml_load_file('xml/xml_parts/ufo_synoptic.xml');
				echo "<caption>Раздел опасных явлений ЮФО</caption></H3><p>";
				echo "<p><H5><tr><td colspan='2'><br><textarea name='synop_warning' cols='100' rows='11'>" . $xml->warning->text[0] . "</textarea></p></td></tr>";
				echo "</table>";
				echo "<table align='center' style= 'alignment: center; 
	float: center;
	width: 900px;'><br><H3>";
				echo "<caption>Раздел прогноза ЮФО</caption></H3><p>";
				echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='synop_text0' cols='100' rows='11'>" . $xml->regions->text[0] . "</textarea></p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='synop_text1' cols='100' rows='11'>" . $xml->regions->text[1] . "</textarea></p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='synop_text2' cols='100' rows='11'>" . $xml->regions->text[2] . "</textarea></p></td></tr>";
				//echo "<p><H5><tr><td>Раздел опасных явлений <br><textarea name='synop_warning' cols='110' rows='11'>".$xml->warning->text[0]."</textarea></p></td></tr>";
				$file = "ufo_synoptic.xml";
			}

			//Р Е К И
			if ($_SESSION['access'] == "rivers") {
				$xml = simplexml_load_file('xml/xml_parts/ufo_rivers.xml');

				echo "<caption>Раздел гидрологической обстановки на реках и водохранилищах ЮФО</caption></H3><p>
<H5><tr><td colspan='2'>Заголовок раздела <br><input type=text name='rivers_title' size='100'
		value='{$xml->rivers->title}' /></p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='rivers_text' cols='100' rows='11'>" . $xml->rivers->text[0] . "</textarea></p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>Раздел опасных явлений по гидрологии <br><textarea name='rivers_warning' cols='100' rows='11'>" . $xml->warning->text[2] . "</textarea></p></td></tr>";
				$file = "ufo_rivers.xml";
			}

			//М О Р Я
			if ($_SESSION['access'] == "sea") {
				$xml = simplexml_load_file('xml/xml_parts/ufo_sea.xml');

				echo "<caption>Раздел обзора состояния морей/Раздел прогноза погоды и состояния морей ЮФО</caption></H3><p>
<br><br><br><H1><tr><td colspan='2'>-------------Раздел обзора состояния морей---------------<br></td></tr></H1>
<H5><tr><td colspan='2'>Заголовок раздела <br><input type=text name='seareport_title' size='100'
		value='ОБЗОР НЕБЛАГОПРИЯТНЫХ И ОПАСНЫХ МОРСКИХ ЯВЛЕНИЙ ПРОШЕДШИХ СУТОК С 06 ч " . $date_v4era . " " . $monthes[$m_1] . " ДО 06 ч " . $date_array_now[0] . " " . $monthes[$m_now] . "' /></p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='seareport_text' cols='100' rows='6'>" . $xml->seareport->text[0] . "</textarea></p></td></tr>";


				//10.12.2021 Добавлен раздел ОЯ для океанолога
				echo "<br><br><br><H1><tr><td colspan='2'>-------------Раздел штормовых предупреждений---------------<br></td></tr></H1>

<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='sea_warning' cols='100' rows='6'>" . $xml->warning->text[3] . "</textarea></p></td></tr>";

				//////////////////////////////////////////////


				echo "<br><br><br><H1><tr><td colspan='2'>-------------Раздел прогноза погоды и состояния морей---------------<br></td></tr></H1><p>
<H5><tr><td colspan='2'>Заголовок раздела <br><input type=text name='seaforecast_title' size='100'
		value='Прогноз погоды и состояния морей с 21 ч " . $date_array_now[0] . " " . $monthes[$m_now] . " до 21 ч " . $date_zavtra . " " . $monthes[$m_now] . "' /></p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>Азовское море (восточная половина)</p></td></tr>";
				echo "<p><H5><tr><td colspan='2'><textarea name='seaforecast_text0' cols='100' rows='6'>" . $xml->seaforecast->sea[0]->text[0] . "</textarea></p></td></tr>";

				echo "<p><H5><tr><td colspan='2'>Чёрное море (прибрежная зона РФ в пределах границ Краснодарского края)</td></tr>";
				echo "<p><H5><tr><td colspan='2'><textarea name='seaforecast_text1' cols='100' rows='6'>" . $xml->seaforecast->sea[1]->text[0] . "</textarea></p></td></tr>";

				echo "<p><H5><tr><td colspan='2'>Северный Каспий</p></td></tr>";
				echo "<p><H5><tr><td colspan='2'><textarea name='seaforecast_text2' cols='100' rows='6'>" . $xml->seaforecast->sea[2]->text[0] . "</textarea></p></td></tr>";
				$file = "ufo_sea.xml";
			}

			//З А Г Р Я З Н Е Н И Я
			if ($_SESSION['access'] == "envwaste") {
				$xml = simplexml_load_file('xml/xml_parts/ufo_envwaste.xml');

				echo "<caption> Раздел информации по мониторингу загрязнения окружающей среды ЮФО</caption></H3><p>
<H5><tr><td colspan='2'>Заголовок раздела <br><input type=text name='envwaste_title' size='100'
		value='{$xml->envwaste->title}' /></p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='envwaste_text0' cols='100' rows='11'>" . $xml->envwaste->text[0] . "</textarea></p></td></tr>
<tr><td colspan='2'>Текстовый абзац раздела <br><textarea name='envwaste_text1' cols='100' rows='11'>" . $xml->envwaste->text[1] . "</textarea></p></td></tr>";
				$file = "ufo_envwaste.xml";
			}
			include 'parts_local.php';

			echo "</table>";
			echo "<br><p align='center'><input type='submit' class='btn-style2' name='update_parts'  value='Сохранить'></p></form><br><br>";
		}

		if (!empty($_POST['update_parts'])) {
			//А Г Р О
			if (isset($_POST['agro_text'])) {
				$xml = simplexml_load_file('xml/xml_parts/ufo_agro.xml');
				$agro_title = $_POST['agro_title'];
				$agro_text = $_POST['agro_text'];
				$agro_warning = $_POST['agro_warning'];
				$xml->agro->title = $agro_title;
				$xml->agro->text[0] = $agro_text;
				$xml->warning->text[1] = $agro_warning;

				echo "<table align='center' bgcolor='ffcc55'><br><H3>";
				echo "<caption>Раздел обзора агрометеорологических условий ЮФО</caption></H3><p>
		<H5><tr><td colspan='2'>Заголовок раздела <br>{$xml->agro->title}</p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>{$xml->agro->text[0]}</td></tr>";
				echo "<p><H5><tr><td colspan='2'>{$xml->warning->text[1]}</td></tr>";

				$xml->asXML('xml/xml_parts/ufo_agro.xml');
				$xmldb = $xml->asXML();
				$file = "ufo_agro.xml";
				include 'parts_local.php';
				echo "</table>";

				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " внесены изменения в файл " . $file . ".<br> Заголовок: " . $agro_title . "<br> Текст: " . $agro_text . "<br> После изменений файл имеет дату редактирования:" . date($dateFormat, filemtime($fl));
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
			}

			//П Р О Г Н О З
			if (isset($_POST['regions_text3'])) {
				$xml = simplexml_load_file('xml/xml_parts/ufo_regions.xml');
				$regions_title = $_POST['regions_title'];
				$regions_text3 = $_POST['regions_text3'];
				$regions_text4 = $_POST['regions_text4'];
				$xml->regions->title = $regions_title;
				$xml->regions->text[3] = $regions_text3;
				$xml->regions->text[4] = $regions_text4;

				echo "<table align='center' bgcolor='ffcc55'><br><H3>";
				echo "<caption>Раздел обзора агрометеорологических условий ЮФО</caption></H3><p>
		<H5><tr><td colspan='2'>Заголовок раздела <br>{$xml->regions->title}</p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>{$xml->regions->text[3]}</td></tr><tr><td colspan='2'>{$xml->regions->text[4]}</td></tr></p>";

				$xml->asXML('xml/xml_parts/ufo_regions.xml');
				$xmldb = $xml->asXML();
				$file = "ufo_regions.xml";
				include 'parts_local.php';
				echo "</table>";


				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " внесены изменения в файл " . $file . ".<br> Заголовок: " . $regions_title . "<br> Текст: " . $regions_text3 . "<br>" . $regions_text4 . "<br> После изменений файл имеет дату редактирования:" . date($dateFormat, filemtime($fl));
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
			}



			//С И Н О П Т И К
			if (isset($_POST['synop_text0'])) {
				$xml = simplexml_load_file('xml/xml_parts/ufo_synoptic.xml');

				$synop_text0 = $_POST['synop_text0'];
				$synop_text1 = $_POST['synop_text1'];
				$synop_text2 = $_POST['synop_text2'];
				$synop_warning = $_POST['synop_warning'];


				$xml->regions->text[0] = $synop_text0;
				$xml->regions->text[1] = $synop_text1;
				$xml->regions->text[2] = $synop_text2;

				$xml->warning->text[0] = $synop_warning;

				echo "<table align='center' bgcolor='ffcc55'><br><H3>";
				echo "<caption>Раздел опасных явлений ЮФО</caption></H3><p>";
				echo "<p><H5><tr><td colspan='2'>{$xml->warning->text[0]}</td></tr> </p></table>";

				echo "<table align='center' bgcolor='ffcc55'><br><H3>";
				echo "<caption>Раздел ПРОГНОЗ ЮФО 1-3 </caption></H3><p>";
				echo "<p><H5><tr><td colspan='2'>{$xml->regions->text[0]}</td></tr><tr><td colspan='2'>{$xml->regions->text[1]}</td></tr><tr><td colspan='2'>{$xml->regions->text[2]}</td></tr> </p>";
				//		echo "<p><H5><tr><td>{$xml->warning->text[0]}</td></tr><tr><td>{$xml->regions->text[0]}</td></tr><tr><td>{$xml->regions->text[1]}</td></tr><tr><td>{$xml->regions->text[2]}</td></tr> </p></table>";

				$xml->asXML('xml/xml_parts/ufo_synoptic.xml');
				$xmldb = $xml->asXML();
				$file = "ufo_synoptic.xml";
				include 'parts_local.php';
				echo "</table>";

				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " внесены изменения в файл " . $file . ".<br>Текст: " . $synop_text0 . "<br>" . $synop_text1 . "<br>" . $synop_text2 . "<br>" . $synop_warning . "<br> После изменений файл имеет дату редактирования:" . date($dateFormat, filemtime($fl));
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
			}


			//Р Е К И
			if (isset($_POST['rivers_text'])) {
				$xml = simplexml_load_file('xml/xml_parts/ufo_rivers.xml');
				$rivers_title = $_POST['rivers_title'];
				$rivers_text = $_POST['rivers_text'];
				$rivers_warning = $_POST['rivers_warning'];
				$xml->rivers->title = $rivers_title;
				$xml->rivers->text[0] = $rivers_text;
				$xml->warning->text[2] = $rivers_warning;

				echo "<table align='center' bgcolor='ffcc55'><br><H3>";
				echo "<caption>Раздел гидрологической обстановки на реках и водохранилищах ЮФО</caption></H3><p>
		<H5><tr><td colspan='2'>Заголовок раздела <br>{$xml->rivers->title}</p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>{$xml->rivers->text[0]}</td></tr>";
				echo "<p><H5><tr><td colspan='2'>{$xml->warning->text[2]}</td></tr>";

				$xml->asXML('xml/xml_parts/ufo_rivers.xml');
				$xmldb = $xml->asXML();
				$file = "ufo_rivers.xml";
				include 'parts_local.php';
				echo "</table>";

				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " внесены изменения в файл " . $file . ".<br> Заголовок: " . $rivers_title . "<br> Текст: " . $rivers_text . "<br>" . $rivers_warning . "<br> После изменений файл имеет дату редактирования:" . date($dateFormat, filemtime($fl));
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
			}


			//М О Р Я
			if (isset($_POST['seareport_text'])) {
				$xml = simplexml_load_file('xml/xml_parts/ufo_sea.xml');
				$seareport_title = $_POST['seareport_title'];
				$seareport_text = $_POST['seareport_text'];
				$sea_warning = $_POST['sea_warning'];
				$xml->seareport->title = $seareport_title;
				$xml->seareport->text[0] = $seareport_text;
				$xml->warning->text[3] = $sea_warning;

				$seaforecast_title = $_POST['seaforecast_title'];
				//	$seaforecast_sea0=$_POST['seaforecast_sea0'];
				$seaforecast_text0 = $_POST['seaforecast_text0'];
				//	$seaforecast_sea1=$_POST['seaforecast_sea1'];
				$seaforecast_text1 = $_POST['seaforecast_text1'];
				//	$seaforecast_sea2=$_POST['seaforecast_sea2'];
				$seaforecast_text2 = $_POST['seaforecast_text2'];
				$xml->seaforecast->title = $seaforecast_title;
				//	$xml->seaforecast->sea[0]->name=$seaforecast_sea0;
				$xml->seaforecast->sea[0]->text[0] = $seaforecast_text0;
				//	$xml->seaforecast->sea[1]->name=$seaforecast_sea1;
				$xml->seaforecast->sea[1]->text[0] = $seaforecast_text1;
				//	$xml->seaforecast->sea[2]->name=$seaforecast_sea2;
				$xml->seaforecast->sea[2]->text[0] = $seaforecast_text2;

				echo "<table align='center' bgcolor='ffcc55'><br><H3>";
				echo "<caption>Раздел обзора состояния морей ЮФО</caption></H3><p>
		<H5><tr><td colspan='2'>Заголовок раздела <br>{$xml->seareport->title}</p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>{$xml->seareport->text[0]}</td></tr></table>";


				echo "<table align='center' bgcolor='ffcc55'><br><H3>";
				echo "<caption>Раздел штормовых предупреждений ЮФО</caption></H3><p>";
				echo "<p><H5><tr><td colspan='2'>{$xml->warning->text[3]}</td></tr></table>";


				echo "<table align='center' bgcolor='ffcc55'><br><H3>";
				echo "<caption>Раздел прогноза погоды и состояния морей</caption></H3><p>
		<H5><tr><td colspan='2'>Заголовок раздела <br>{$xml->seaforecast->title}</p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>{$xml->seaforecast->sea[0]->name}</td></tr>
		<tr><td colspan='2'>{$xml->seaforecast->sea[0]->text[0]}</td></tr><tr><td colspan='2'></td></tr>
		<tr><td colspan='2'>{$xml->seaforecast->sea[1]->name}</td></tr>
		<tr><td colspan='2'>{$xml->seaforecast->sea[1]->text[0]}</td></tr><tr><td colspan='2'></td></tr>
		<tr><td colspan='2'>{$xml->seaforecast->sea[2]->name}</td></tr>
		<tr><td colspan='2'>{$xml->seaforecast->sea[2]->text[0]}</td></tr>";

				$xml->asXML('xml/xml_parts/ufo_sea.xml');
				$xmldb = $xml->asXML();
				$file = "ufo_sea.xml";
				include 'parts_local.php';
				echo "</table>";

				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " внесены изменения в файл " . $file . ".<br>--Раздел обзора состояния морей-- Заголовок: " . $seareport_title . "<br> Текст: " . $seareport_text . "<br>" . $rivers_warning . "<br> --Раздел прогноза погоды и состояния морей-- Заголовок: " . $seaforecast_title . "<br> Текст: " . $seaforecast_text0 . "<br>" . $seaforecast_text1 . "<br>" . $seaforecast_text2 . "<br>После изменений файл имеет дату редактирования:" . date($dateFormat, filemtime($fl));
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
			}

			//З А Г Р Я З Н Е Н И Я
			if (isset($_POST['envwaste_text1'])) {
				$xml = simplexml_load_file('xml/xml_parts/ufo_envwaste.xml');
				$envwaste_title = $_POST['envwaste_title'];
				$envwaste_text0 = $_POST['envwaste_text0'];
				$envwaste_text1 = $_POST['envwaste_text1'];
				$xml->envwaste->title = $envwaste_title;
				$xml->envwaste->text[0] = $envwaste_text0;
				$xml->envwaste->text[1] = $envwaste_text1;

				echo "<table align='center' bgcolor='ffcc55'><br><H3>";
				echo "<caption> Раздел информации по мониторингу загрязнения окружающей среды ЮФО</caption></H3><p>
		<H5><tr><td colspan='2'>Заголовок раздела <br>{$xml->envwaste->title}</p></td></tr>";
				echo "<p><H5><tr><td colspan='2'>{$xml->envwaste->text[0]}</td></tr>
		<tr><td colspan='2'>{$xml->envwaste->text[1]}</td></tr>";

				$xml->asXML('xml/xml_parts/ufo_envwaste.xml');
				$xmldb = $xml->asXML();
				$file = "ufo_envwaste.xml";
				include 'parts_local.php';
				echo "</table>";
				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " внесены изменения в файл " . $file . ".<br> Заголовок: " . $envwaste_title . "<br> Текст: " . $envwaste_text0 . "<br>" . $envwaste_text1 . "<br> После изменений файл имеет дату редактирования:" . date($dateFormat, filemtime($fl));
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('3333','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
			}
		}

		?>

	</div>