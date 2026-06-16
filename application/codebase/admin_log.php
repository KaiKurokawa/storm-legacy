<?php
session_start();
if (!isset($_SESSION['login']) or ($_SESSION['access'] !== "root")) {
	header("Location: index.php");
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
	<title>Раздел Опасные явления</title>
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
			<?php
			if (($_SESSION['access'] == "agro") or ($_SESSION['access'] == "synop") or ($_SESSION['access'] == "rivers")) {
				echo "<a href='/ufo_parts.php'>Раздел ЮФО</a>";
				echo "<a href='/skfo_parts.php'>Раздел СКФО</a>";
			}
			if (($_SESSION['access'] !== "agro") and ($_SESSION['access'] !== "synop") and ($_SESSION['access'] !== "rivers")) {
				echo "<a href='/main.php'>Согласование отчетов ЮФО и СКФО</a>";
				echo "<a href='/ufo.php'>Новый выпуск по ЮФО</a>";
				echo "<a href='/skfo.php'>Новый выпуск по СКФО</a>";
				echo "<a href='/warning.php'>Опасные явления</a>";
				echo "<a href='/informations.php'>Донесения</a>";
			}
			echo "<a href='/logout.php'>Выход</a>";
			?>

		</H4>


	</div>
	<?php
	echo "<H5>  <p align=right text-color:#ffffff> Выполнен вход под уч.записью: " . $_SESSION['login'] . "</p</H5>";
	?>





	<div id='content'>


		<?php

		include 'dbconn.php';
		include 'route.php';

		/////////////////////

		echo "<table class='btn-style8' align=right style= '	
width: 750px;
font-size: 11px;
padding-left: 0%; padding-right: 12%;'>";
		echo "<form action='admin_log.php' method=POST>";
		//echo "<caption><H3>Поиск: </H3></caption>";



		$select = mysql_query("SELECT DISTINCT `login` FROM `users`");
		echo "<tr><td width='20%'>" . $_POST['user'] . "</td><td><select name='user' style='width: 120px;'>";
		echo "<option value = '%'>ВСЕ</option>";
		for ($c = 0; $c < mysql_num_rows($select); $c++) {

			$f = mysql_fetch_array($select);
			echo "<option>" . $f['login'] . "</option>";
			echo $f['login'];
		}
		echo "</select></td>";

		echo "<td><input type=date name='date_search'/></td><td><input type='Submit' class='btn-style2' name='run' value='Показать'></td></tr></form>";
		echo "</table>";

		/////////////////////
		if (isset($_POST['run'])) {
			$user = $_POST['user'];
			if (!empty($_POST['date_search'])) {
				$date_search = $_POST['date_search'];
				$date_search = $date_search . "%";
				//echo $date_search;
				$q = mysql_query("SELECT * FROM `log` WHERE `user` like '$user' and `data` like '$date_search' ORDER BY id desc LIMIT 200");
			} else {
				$q = mysql_query("SELECT * FROM `log` WHERE `user` like '$user' ORDER BY id desc LIMIT 200");
			}
		}

		if (!isset($_POST['run'])) {
			$q = mysql_query("SELECT * FROM  `log` ORDER BY id desc LIMIT 200");
		}
		$rows = mysql_num_rows($q);
		$fields = mysql_num_fields($q);
		echo "\n";
		echo "<table align=center style= 'width: 1350px;'>";
		echo "<caption><tr><th width='8%'>ID</th><th width='8%'>ID Warning</th><th width='50%'>Содержание</th><th>Пользователь</th><th>IP адрес</th><th width='13%'>Дата</th></tr></caption>";

		for ($c = 0; $c < mysql_num_rows($q); $c++) {


			$f = mysql_fetch_array($q);
			/*
if ($f['public']=='1'){
	$bgcolor="#99ff66";
}
if ($f['public']=='0'){
	$bgcolor="#d6d6c2";
}

echo	"<tr bgcolor=$bgcolor>";
*/

			echo "<tr><td>$f[id]</td><td>$f[id_warning]</td> <td>$f[text]</td> <td>$f[user]</td><td>$f[IP]</td><td>$f[data]</td></tr>";
			echo "\n";
		}
		echo "</table>";
		/////////////////////////


		//	echo $warning;


		//$xml = new SimpleXMLElement($pass);
		//$xml = new SimpleXMLElement('<xml/>');


		//$xml->asXML('test2.xml');

		?>

	</div>