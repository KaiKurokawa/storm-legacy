<?php
session_start();
if (!isset($_SESSION['login'])) {
	header("Location: http://skgmc.ru/index.php");
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
	<title>SSI</title>
	<meta http-equiv="Content-Type" content="text/html; charset=Cp1251" />
	<meta charset="Cp1251">

	<link rel="stylesheet" href="./ugms/bootstrap.min.css" type="text/css">
	<link rel="stylesheet" href="./ugms/style.css" type="text/css">
	<link rel="stylesheet" href="./ugms/page.css">




</head>

<body style="font-family:Tahoma;">


	<div id="header" style="min-width: 550px; background-color:#206080;">
		<div id="deplogo">
			<img alt="" src="./ugms/ugms.png" height="84px" width="86px" border="0">
		</div>
		<div id="deptitle">Федеральное государственное бюджетное учреждение <br>«Северо-Кавказское управление по гидрометеорологии и мониторингу окружающей среды»</div>
		<div id="map"><img alt="" src="./ugms/little_bl.gif" border="0"></div>
		<div id="headerclean"></div>
	</div>
	<div id="menu" style="min-width: 550px; ">
		<div class="nav">
			<br>

			<H3>
				<a href="/ufo.php">Новый выпуск по ЮФО</a>
				<a href="/skfo.php">Новый выпуск по СКФО</a>
				<a href="/warning.php">Опасные явления</a>

			</H3>


		</div>

	</div>
	<?php
	echo "<H5>  <p align=right text-color:#ffffff> Выполнен вход под уч.записью: " . $_SESSION['login'] . "</p</H5>";
	?>





	<div id='content2'>

		<input type="button" class="btn-style2" value="Добавить инф. об ОЯ" onclick="window.open('addwarning.php','Добавление сведений об опасных явлениях','width=800,height=400,location=no,status=0,titlebar=no,toolbar=0,left=0')"><br>

		<?php
		include 'dbconn.php';

		$xml = simplexml_load_file('warning.xml');
		$c = 0;
		foreach ($xml->warning as $text) {
			printf("%s имеет %d детей.\n", $text['text'], $text->count());

			$text[$c] = "";
			$c = $c + 1;
		}

		$q = mysql_query("SELECT * FROM  `warning_active` WHERE `public`=0");
		$rows = mysql_num_rows($q);
		$fields = mysql_num_fields($q);
		for ($c = 0; $c < mysql_num_rows($q); $c++) {
			$f = mysql_fetch_array($q);

			$xml->warning->text[$c] = $f[text];
		}

		$xml->asXML('warning.xml');
		$xmldb = $xml->asXML();


		?>

	</div>