<?php
require_once __DIR__ . "/../bootstrap.php";

if (!isset($_SESSION['login'], $_SESSION['access']) || $_SESSION['access'] !== 'root') {
	header("Location: /common/pages/login.php");
	exit;
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
	<title>Раздел Опасные явления</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="/data/static/styles/style.css" type="text/css">
</head>

<body class="app-shell" style="font-family:Tahoma;">

	<?php require __DIR__ . "/../templates/header.php"; ?>






	<div id='content'>


		<?php

		require_once __DIR__ . "/../legacy_database.php";
		require_once __DIR__ . "/../paths.php";

		echo "<table class='btn-style8' align=right style= '	
width: 750px;
font-size: 11px;
padding-left: 0%; padding-right: 12%;'>";
		echo "<form action='/common/pages/activity_log.php' method=POST>";


		$select = mysql_query("SELECT DISTINCT `login` FROM `users`");
		$selectedUser = isset($_POST['user']) && is_string($_POST['user']) ? $_POST['user'] : '%';
		echo "<tr><td width='20%'>" . htmlspecialchars($selectedUser === '%' ? '' : $selectedUser, ENT_QUOTES, 'UTF-8') . "</td><td><select name='user' style='width: 120px;'>";
		echo "<option value = '%'>ВСЕ</option>";
		for ($c = 0; $c < mysql_num_rows($select); $c++) {

			$f = mysql_fetch_array($select);
			echo "<option>" . $f['login'] . "</option>";
			echo $f['login'];
		}
		echo "</select></td>";

		echo "<td><input type=date name='date_search'/></td><td><input type='Submit' class='btn-style2' name='run' value='Показать'></td></tr></form>";
		echo "</table>";

		if (isset($_POST['run'])) {
			$user = mysql_real_escape_string($selectedUser);
			if (!empty($_POST['date_search'])) {
				$date_search = $_POST['date_search'];
				$date_search = $date_search . "%";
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


			echo "<tr><td>$f[id]</td><td>$f[id_warning]</td> <td>$f[text]</td> <td>$f[user]</td><td>$f[IP]</td><td>$f[data]</td></tr>";
			echo "\n";
		}
		echo "</table>";

		?>

	</div>
