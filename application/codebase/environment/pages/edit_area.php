<?php
require_once __DIR__ . "/../../common/bootstrap.php";

if (!isset($_SESSION['login'])) {
	header("Location: /common/pages/login.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
useAppTimezone('utc');
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=/data/static/styles/nmu_style.css');
echo "<html><head><title>Добавление нового Н.П.</title><link rel=stylesheet href=/data/static/styles/nmu_style.css></head></html>";
require_once __DIR__ . "/../../common/legacy_database.php";

if (empty($_POST['add_contact']) and empty($_POST['edit']) and empty($_POST['delit'])) {

	echo "<form action='' method=POST>";
	echo "<table>";
	echo "<caption><tr><th>Название Н.П.</th><th>Район н.п.</th></tr></caption>";
	echo "<tr><p><H3><td><textarea name='name' cols='40' rows='10'></textarea></td></H3></p>";
	echo "<p><H3><td><textarea name='full_name' cols='60' rows='10'></textarea></td></H3></p>";

	echo "</tr></table>";
	echo "<br><p align='center'><input type='submit' class='btn-style2' name='add_contact' value='Сохранить'></p></form>";
}

if (empty($_POST['add_contact']) and !empty($_POST['edit'])) {
	$id_edit = $_POST['id_edit'];
	$result = "SELECT * FROM `nmu_area_new` WHERE `id_nmu_area`='$id_edit'";
	$res = mysql_query($result);
	$f = mysql_fetch_array($res);
	$full_name = strip_tags($f[full_name]);
	echo "<form action='' method=POST>";
	echo "<table>";
	echo "<caption><tr><th>Название Н.П.</th><th>Район н.п.</th></tr></caption>";

	echo "<tr><input type='hidden' name='id_edit' value=" . $f[id_nmu_area] . " /><p><H3>
				<td><textarea name='name' cols='40' rows='10'>" . $f[name] . "</textarea></td></H3></p>
				<td><textarea name='full_name' cols='60' rows='10'>" . $full_name . "</textarea></td></H3></p>";

	echo "</tr></table>";
	echo "<br><p align='left'><input type='submit' class='btn-style2' name='edit_contact' value='Сохранить'></p></form>";
}


if (!empty($_POST['add_contact'])) {
	useAppLocale('plain');

	$name = $_POST['name'];
	$full_name = $_POST['full_name'];
	$full_name = nl2br($full_name);
	$phone = $_POST['phone'];
	$email = nl2br($_POST['email']);
	$area = $_POST['area'];



	$result = "INSERT INTO  `nmu_area_new` ( name, full_name) VALUES ('$name', '$full_name')";
	$res = mysql_query($result);
	echo "<meta http-equiv='close' content='2;URL=/environment/pages/areas.php'><p align='center'><H2>Запись внесена в БД<p>&nbsp;</H2></p>";
?>
	<button type="button" class="btn-style2"
		onclick="window.open('', '_self', ''); window.close();">Закрыть</button>
<?php
}

if (!empty($_POST['edit_contact'])) {
	useAppLocale('plain');
	$id = $_POST['id_edit'];
	$name = $_POST['name'];
	$name = nl2br($name);
	$full_name = $_POST['full_name'];
	$full_name = nl2br($full_name);
	$phone = $_POST['phone'];
	$faks = $_POST['faks'];
	$email = nl2br($_POST['email']);
	$comment = $_POST['comment'];
	$area = $_POST['area'];

	$result = "UPDATE `nmu_area_new` SET `name`='$name', `full_name`='$full_name' WHERE `id_nmu_area` ='$id'";
	$res = mysql_query($result);
	echo "<meta http-equiv='refresh' content='1;URL=/environment/pages/areas.php'><p align='center'><H2>Запись обновлена в БД<p>&nbsp;</H2></p>";
}

if (!empty($_POST['delit']) and !empty($_POST['id_edit'])) {
	$id_edit = $_POST['id_edit'];
	$result = "SELECT * FROM `nmu_area_new` WHERE `id_nmu_area`='$id_edit'";
	$res = mysql_query($result);
	$f = mysql_fetch_array($res);
	$full_name = strip_tags($f[full_name]);
	echo "<form action='' method=POST>";
	echo "<table>";
	echo "<caption><tr><th>Краткое название Н.П.</th><th>Район н.п.</th></tr></caption>";

	echo "<tr><input type='hidden' name='id_edit' value=" . $f[id_nmu_area] . " /><p><H3>
				<td><textarea name='name' cols='40' rows='10' disabled>" . $f[name] . "</textarea></td></H3></p>
				<td><textarea name='full_name' cols='60' rows='10' disabled>" . $full_name . "</textarea></td></H3></p>";

	echo "</tr></table>";
	echo "<br><p align='left'><input type='submit' class='btn-style2' name='drop_area' value='Удалить'></p></form>";
}
if (!empty($_POST['drop_area']) and !empty($_POST['id_edit'])) {
	$id_edit = $_POST['id_edit'];
	$result = "DELETE FROM `nmu_area_new` WHERE `id_nmu_area`= '$id_edit'";
	$res = mysql_query($result);
	echo "<meta http-equiv='refresh' content='1;URL=/environment/pages/areas.php'><p align='center'><H2>Запись удалена<p>&nbsp;</H2></p>";
}

?>

</div>