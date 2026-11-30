<?php
require_once __DIR__ . "/../../common/bootstrap.php";

if (!isset($_SESSION['login'])) {
	header("Location: /common/pages/login.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
useAppTimezone('utc');
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=/data/static/styles/style.css');
echo "<html><head><title>Редактирование списка согласующих оповещения</title><link rel=stylesheet href=/data/static/styles/style.css></head></html>";
require_once __DIR__ . "/../../common/legacy_database.php";

if (empty($_POST['name']) and empty($_POST['delit'])) {
	$q = mysql_query("SELECT * FROM  `signature_nmu` ORDER BY `name`");


	echo "<table style= 'alignment: center;
	float: center;
	width: 300px;
font-size: 10px;
border-radius: 2px;
border-spacing: 0;
text-align: center;'>";
	echo "<caption><tr><th>ФИО</th><th>Действие</th></tr></caption>";

	for ($c = 0; $c < mysql_num_rows($q); $c++) {
		echo	"<tr>";
		$f = mysql_fetch_array($q);
		echo "<td>" . $f['name'] . "</td> 
<td><form action='/environment/pages/signatures.php' method='POST'>
				<input type='submit' class='btn-style4' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_edit' value=" . $f[id] . " /></form> <br></td>";
		echo "\n";
		echo "</tr>";
	}
	echo "</table>";




	echo "<form action='/environment/pages/signatures.php' method=POST>";
	echo "<br><br><p><H3><textarea name='name' cols='40' rows='1'>ФИО</textarea></H3><input type='submit' class='btn-style4' name='add_name' value='Добавить'> </p></form>";
}

if (!empty($_POST['name'])) {
	useAppLocale('plain');
	$name = $_POST['name'];
	$result = "INSERT INTO  `signature_nmu` ( name) VALUES ('$name')";
	$res = mysql_query($result);
	echo "<meta http-equiv='refresh' content='1;URL=/environment/pages/signatures.php'><p align='center'><H2>Запись добавлена&nbsp;</H2></p>";
}

if (!empty($_POST['delit'])) {
	useAppLocale('plain');
	$id_edit = $_POST['id_edit'];
	$result = "DELETE FROM `signature_nmu` WHERE `id`= '$id_edit'";
	$res = mysql_query($result);
	echo "<meta http-equiv='refresh' content='1;URL=/environment/pages/signatures.php'><p align='center'><H2>Запись удалена<p>&nbsp;</H2></p>";
}
?>

</div>
