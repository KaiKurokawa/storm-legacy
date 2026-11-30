<?php
require_once __DIR__ . "/../../common/bootstrap.php";

if (!isset($_SESSION['login'])) {
	header("Location: /common/pages/login.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
useAppTimezone('utc');
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=/data/static/styles/style.css');
echo "<html><head><title>Добавление нового контакта для оповещений</title><link rel=stylesheet href=/data/static/styles/style.css></head></html>";
require_once __DIR__ . "/../../common/legacy_database.php";

if (empty($_POST['add_contact']) and empty($_POST['edit'])) {

	echo "<form action='' method=POST>";
	echo "<table style= 'alignment: center;
	float: center;
	width: 1050px;
font-size: 11px;
border-radius: 5px;
border-spacing: 0;
text-align: center;'>";
	echo "<caption><tr><th>Наименование <br> организации</th><th>Телефон</th><th>Факс</th><th>Электронная <br> почта</th><th>Зона <br> оповещения</th><th>Комментарий</th></tr></caption>";
	echo "<tr><p><H3><td><textarea name='name' cols='20' rows='7'></textarea></td></H3></p>";
	echo "<p><H3><td><textarea name='phone' cols='12' rows='3'></textarea></td></H3></p>";
	echo "<p><H3><td><textarea name='faks' cols='12' rows='1'></textarea></td></H3></p>";
	echo "<p><H3><td><textarea name='email' cols='20' rows='4'></textarea></td></H3></p>";
	echo "<p><H3><td>Зона действия    <p><select size='10'  name='area'>
	<option value='RO'>РО</option>
    <option value='UFO'>ЮФО</option>
    <option value='SKFO'>СКФО</option>
	<option value='CHR'>ЧР</option>
	<option value='AZOV'>Азовское море</option>
	<option value='ZPR'>Запорожье</option>
	<option value='HRS'>Херсон</option>
	<option value='RSO'>РСО</option>
	<option value='ING'>Ингушетия</option>
	<option value='KALM'>Калмыкия</option>
	<option value='MOS'>МОС</option>
	</select></td></p> </H3></p>";
	echo "<p><H3><td><textarea name='comment' cols='15' rows='3'></textarea></td></H3></p></tr></table>";
	echo "<br><p align='center'><input type='submit' class='btn-style2' name='add_contact' value='Сохранить'></p></form>";
}

if (empty($_POST['add_contact']) and !empty($_POST['edit'])) {
	$id_edit = $_POST['id_edit'];
	$result = "SELECT * FROM `contacts` WHERE `id`='$id_edit'";
	$res = mysql_query($result);
	$f = mysql_fetch_array($res);
	$name = strip_tags($f[name]);
	echo "<form action='' method=POST>";
	echo "<table style= 'alignment: center;
	float: center;
	width: 1050px;
font-size: 11px;
border-radius: 5px;
border-spacing: 0;
text-align: center;'>";
	echo "<caption><tr><th>Наименование <br> организации</th><th>Телефон</th><th>Факс</th><th>Электронная <br> почта</th><th>Зона <br> оповещения</th><th>Комментарий</th></tr></caption>";

	echo "<tr><input type='hidden' name='id_edit' value=" . $f[id] . " /><p><H3><td><textarea name='name' cols='20' rows='5'>" . $name . "</textarea></td></H3></p>";
	echo "<p><H3><td><textarea name='phone' cols='12' rows='2'>" . $f[phone] . "</textarea></td></H3></p>";
	echo "<p><H3><td><textarea name='faks' cols='12' rows='1'>" . $f[faks] . "</textarea></td></H3></p>";
	echo "<p><H3><td><textarea name='email' cols='20' rows='2'>" . $f[email] . "</textarea></td></H3></p>";

	if ($f[area] == 'RO') {
		$checkedRO = "selected";
	}
	if ($f[area] !== 'RO') {
		$checkedRO = "";
	}
	if ($f[area] == 'UFO') {
		$checkedUFO = "selected";
	}
	if ($f[area] !== 'UFO') {
		$checkedUFO = "";
	}
	if ($f[area] == 'SKFO') {
		$checkedSKFO = "selected";
	}
	if ($f[area] !== 'SKFO') {
		$checkedSKFO = "";
	}
	if ($f[area] == 'CHR') {
		$checkedCHR = "selected";
	}
	if ($f[area] !== 'CHR') {
		$checkedCHR = "";
	}
	if ($f[area] == 'AZOV') {
		$checkedAZOV = "selected";
	}
	if ($f[area] !== 'AZOV') {
		$checkedAZOV = "";
	}
	if ($f[area] == 'ZPR') {
		$checkedZPR = "selected";
	}
	if ($f[area] !== 'ZPR') {
		$checkedZPR = "";
	}
	if ($f[area] == 'HRS') {
		$checkedHRS = "selected";
	}
	if ($f[area] !== 'HRS') {
		$checkedHRS = "";
	}
	if ($f[area] == 'RSO') {
		$checkedRSO = "selected";
	}
	if ($f[area] !== 'RSO') {
		$checkedRSO = "";
	}
	if ($f[area] == 'ING') {
		$checkedING = "selected";
	}
	if ($f[area] !== 'ING') {
		$checkedING = "";
	}
	if ($f[area] == 'KALM') {
		$checkedKALM = "selected";
	}
	if ($f[area] !== 'KALM') {
		$checkedKALM = "";
	}
	if ($f[area] == 'MOS') {
		$checkedMOS = "selected";
	}
	if ($f[area] !== 'MOS') {
		$checkedMOS = "";
	}

	echo "<p><H3><td>Зона действия    <p><select size='10'  name='area'>
	<option $checkedRO value='RO'>РО</option>
    <option $checkedUFO value='UFO'>ЮФО</option>
    <option $checkedSKFO value='SKFO'>СКФО</option>
	<option $checkedCHR value='CHR'>ЧР</option>
	<option $checkedAZOV value='AZOV'>Азовское море</option>
	<option $checkedKBR value='ZPR'>Запорожье</option>
	<option $checkedKBR value='HRS'>Херсон</option>
	<option $checkedRSO value='RSO'>РСО</option>
	<option $checkedING value='ING'>Ингушетия</option>
	<option $checkedKALM value='KALM'>Калмыкия</option>
	<option $checkedMOS value='MOS'>МОС</option>
	</select></td></p> </H3></p>";
	echo "<p><H3><td><textarea name='comment' cols='15' rows='3'>" . $f[comment] . "</textarea></td></H3></p></tr></table>";
	echo "<br><p align='center'><input type='submit' class='btn-style2' name='edit_contact' value='Сохранить'></p></form>";
}


if (!empty($_POST['add_contact'])) {
	useAppLocale('plain');

	$name = $_POST['name'];
	$name = nl2br($name);
	$phone = $_POST['phone'];
	$faks = $_POST['faks'];
	$email = nl2br($_POST['email']);
	$comment = $_POST['comment'];
	$area = $_POST['area'];



	$result = "INSERT INTO  `contacts` ( name, phone, faks, email, area, comment) VALUES ('$name',  '$phone',  '$faks', '$email', '$area', '$comment')";
	$res = mysql_query($result);
	echo "<meta http-equiv='close' content='4;URL=/bulletins/pages/contacts.php'><p align='center'><H2>Запись внесена в БД<p>&nbsp;</H2></p>";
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
	$phone = $_POST['phone'];
	$faks = $_POST['faks'];
	$email = nl2br($_POST['email']);
	$comment = $_POST['comment'];
	$area = $_POST['area'];

	$result = "UPDATE `contacts` SET `name`='$name', `phone`='$phone', `faks`='$faks', `email`='$email', `area`='$area', `comment`='$comment' WHERE `id` ='$id'";
	$res = mysql_query($result);
	echo "<meta http-equiv='refresh' content='2;URL=/bulletins/pages/contacts.php'><p align='center'><H2>Запись обновлена в БД<p>&nbsp;</H2></p>";
}
?>

</div>