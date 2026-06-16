<?php
session_start();
if (!isset($_SESSION['login'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
date_default_timezone_set("UTC");
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=nmu_style.css');
echo "<html><head><title>Добавление нового контакта для оповещений</title><link rel=stylesheet href=nmu_style.css></head></html>";
include '../dbconn.php';

if (empty($_POST['add_contact']) and empty($_POST['edit']) and empty($_POST['edit_contact'])) {



	echo "<form action='' method=POST>";
	echo "<table>";
	echo "<caption><tr><th>Наименование <br> организации</th><th>Электронная <br> почта</th><th>Телефон</th><th>Комментарий</th></tr></caption>";
	echo "<tr><p><H3><td><textarea name='name' cols='26' rows='8'></textarea></td></H3></p>";
	echo "<p><H3><td><textarea name='email' cols='20' rows='8'></textarea></td></H3></p>";
	echo "<p><H3><td><textarea name='phone' cols='14' rows='8'></textarea></td></H3></p>
<p><H3><td><textarea name='comment' cols='20' rows='8'></textarea></td></H3></p></tr>";
	///////////////////////////////////////////////////////////////////////////////////


	echo "</tr></table>";
	echo "<br><p align='center'><input type='submit' class='btn-style2' name='add_contact' value='Сохранить'></p></form>";
}

if (empty($_POST['add_contact']) and !empty($_POST['edit'])) {
	$id_edit = $_POST['id_edit'];
	$result = "SELECT * FROM `nmu_contacts_new` WHERE `id_nmu_contacts`='$id_edit'";
	$res = mysql_query($result);
	$f = mysql_fetch_array($res);
	$name = strip_tags($f[name]);
	echo "<form action='' method=POST>";
	echo "<table>";
	echo "<caption><tr><th>Наименование <br> организации</th><th>Электронная <br> почта</th><th>Телефон</th><th>Комментарий</th></tr></caption>";

	echo "<tr><input type='hidden' name='id_edit' value=" . $f[id_nmu_contacts] . " /><p><H3><td><textarea name='name' cols='30' rows='8'>" . $name . "</textarea></td></H3></p>";

	echo "<p><H3><td><textarea name='email' cols='30' rows='8'>" . $f[email] . "</textarea></td></H3></p>";
	echo "<p><H3><td><textarea name='phone' cols='15' rows='8'>" . $f[phone] . "</textarea></td></H3></p>";
	echo "<p><H3><td><textarea name='comment' cols='30' rows='8'>" . $f[comment] . "</textarea></td></H3></p>";


	////////////////////////////////////////////////////////
	echo "</tr></table>";
	echo "<br><p align='left'><input type='submit' class='btn-style2' name='edit_contact' value='Сохранить'></p></form>";
}


if (!empty($_POST['add_contact'])) {
	setlocale(LC_ALL, 'utf-8');

	$name = $_POST['name'];
	$name = nl2br($name);
	$phone = $_POST['phone'];
	$email = nl2br($_POST['email']);
	$comment = $_POST['comment'];

	$result = "INSERT INTO  `nmu_contacts_new` (name, phone, email, comment) VALUES ('$name',  '$phone',  '$email', '$comment')";
	$res = mysql_query($result);
	echo "<meta http-equiv='close' content='2;URL=nmu_contact_list_new.php'><p align='center'><H2>Запись внесена в БД<p>&nbsp;</H2></p>";
?>
	<button type="button" class="btn-style2"
		onclick="window.open('', '_self', ''); window.close();">Закрыть</button>
<?php
}

if (!empty($_POST['edit_contact'])) {
	setlocale(LC_ALL, 'utf-8');
	$id = $_POST['id_edit'];
	$name = $_POST['name'];
	$name = nl2br($name);
	$phone = $_POST['phone'];
	$email = nl2br($_POST['email']);
	$comment = $_POST['comment'];


	$area_str = implode(",", $area);


	$result = "UPDATE `nmu_contacts_new` SET `name`='$name', `phone`='$phone', `email`='$email', `comment`='$comment' WHERE `id_nmu_contacts` ='$id'";
	$res = mysql_query($result);
	echo "<meta http-equiv='refresh' content='2;URL=nmu_contact_list_new.php'><p align='center'><H2>Запись обновлена в БД<p>&nbsp;</H2></p>";
}
?>

</div>