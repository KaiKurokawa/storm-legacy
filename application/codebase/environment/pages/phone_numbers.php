<?php
require_once __DIR__ . "/../../common/bootstrap.php";

if (!isset($_SESSION['login'])) {
	header("Location: /common/pages/login.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
useAppTimezone('utc');
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=/data/static/styles/style.css');
echo "<html><head><title>Редактирование списка номеров телефонов (только для НМУ)</title><link rel=stylesheet href=/data/static/styles/style.css></head></html>";
require_once __DIR__ . "/../../common/legacy_database.php";

if (empty($_POST['number']) and empty($_POST['delit'])) {
	$q = mysql_query("SELECT * FROM  `phonenumber_nmu` ORDER BY `id`");


	echo "<table style= 'alignment: center;
	float: center;
	width: 300px;
font-size: 10px;
border-radius: 2px;
border-spacing: 0;
text-align: center;'>";
	echo "<caption><tr><th>Номер</th><th>Действие</th></tr></caption>";

	for ($c = 0; $c < mysql_num_rows($q); $c++) {
		echo	"<tr>";
		$f = mysql_fetch_array($q);
		echo "<td>" . $f['number'] . "</td> 
<td><form action='/environment/pages/phone_numbers.php' method='POST'>
				<input type='submit' class='btn-style4' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_edit' value=" . $f[id] . " /></form> <br></td>";
		echo "\n";
		echo "</tr>";
	}
	echo "</table>";




	echo "<form action='/environment/pages/phone_numbers.php' method=POST>";
	echo "<br><br><p><H3><textarea name='number' cols='20' rows='1' placeholder='Номер'></textarea></H3><input type='submit' class='btn-style4' name='add_number' value='Добавить'> 
</p></form>";
}

if (!empty($_POST['number'])) {
	useAppLocale('plain');
	$number = $_POST['number'];
	$result = "INSERT INTO  `phonenumber_nmu` (number) VALUES ('$number')";
	$res = mysql_query($result);
	echo "<meta http-equiv='refresh' content='1;URL=/environment/pages/phone_numbers.php'><p align='center'><H2>Номер добавлен&nbsp;</H2></p>";
}

if (!empty($_POST['delit'])) {
	useAppLocale('plain');
	$id_edit = $_POST['id_edit'];
	$result = "DELETE FROM `phonenumber_nmu` WHERE `id`= '$id_edit'";
	$res = mysql_query($result);
	echo "<meta http-equiv='refresh' content='1;URL=/environment/pages/phone_numbers.php'><p align='center'><H2>Номер удален<p>&nbsp;</H2></p>";
}
?>

</div>
