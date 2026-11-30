<?php
require_once __DIR__ . "/../../common/bootstrap.php";

if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /common/pages/login.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
useAppTimezone('utc');
$utilityTitle = 'Редактирование ОЯ';
$utilityBack = '/bulletins/pages/warning.php';
$utilityDescription = 'Параметры записи и текст сообщения.';
require __DIR__ . '/../../common/templates/utility_start.php';
?>



<script language="JavaScript">
	document.onkeydown = function(e) {
		e = e || window.event;
		if (e.shiftKey && e.ctrlKey && e.keyCode == 90 && document.getElementById('textareaid')) {

			insertTextAtCursor(document.getElementById('textareaid'), "°");
		}
		return true;
	}

	function insertTextAtCursor(el, text, offset) {
		var val = el.value,
			endIndex, range, doc = el.ownerDocument;
		if (typeof el.selectionStart == "number" &&
			typeof el.selectionEnd == "number") {
			endIndex = el.selectionEnd;
			el.value = val.slice(0, endIndex) + text + val.slice(endIndex);
			el.selectionStart = el.selectionEnd = endIndex + text.length + (offset ? offset : 0);
		} else if (doc.selection != "undefined" && doc.selection.createRange) {
			el.focus();
			range = doc.selection.createRange();
			range.collapse(false);
			range.text = text;
			range.select();
		}
	}
</script>



<?php
$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
require_once __DIR__ . "/../../common/legacy_database.php";
$date_now = date('Y-m-d');
$editingObservation = false;
if (!empty($_POST['edit']) && !empty($_POST['id_edit'])) {
    $id = (int) $_POST['id_edit'];
    $q = mysql_query("SELECT * FROM warning_active WHERE id='$id'");
    $f = mysql_fetch_array($q);
    if ($f) {
        require __DIR__ . '/../templates/warning_form.php';
    } else {
        echo '<section class="empty-state"><h2>Запись не найдена</h2><p>Вернитесь в раздел и обновите список.</p></section>';
    }
}
if (empty($_POST)) {
    echo '<section class="empty-state"><h2>Выберите запись для редактирования</h2><p>Откройте нужную запись кнопкой «Изменить» в разделе.</p></section>';
}
if (!empty($_POST['updatepost'])) {
	useAppLocale('plain');

	$date_start = $_POST['date_start'];
	$date_end = $_POST['date_end'];
	$time_end = $_POST['time_end'];
	$warning = $_POST['warning'];
	$area = $_POST['area'];
	$id = $_POST['id_edit'];

	$date_end = $date_end . ' ' . $time_end;

	require_once __DIR__ . "/../../common/legacy_database.php";

	$result = ("UPDATE `warning_active` SET `date_start`='$date_start', `date_end`='$date_end', `text`='$warning', `area`='$area', `public`='0' WHERE `id` ='$id'");
	mysql_query($result);

	$ip = $_SERVER['REMOTE_ADDR'];
	$login_user = $_SESSION['login'];
	$res_text = "Под учетной записью " . $login_user . " <br> Изменена запись и снята с публикации запись ID= " . $id . " <br> Новый текст ОЯ: " . $warning . "
		<br> Дата начала: $date_start <br> Дата завершения: $date_end <br> Зона действия $area ";
	$result_log = "INSERT INTO  `log` ( id_warning, text, user, ip, data) VALUES ('$id',  '$res_text', '{$_SESSION['login']}', '$ip', '$data_log')";
	mysql_query($result_log);

	include __DIR__ . "/../helpers/update_warning_buffer.php";
	echo "<meta http-equiv='refresh' content='1;URL=/bulletins/pages/warning.php'>Запись изменена в БД<p>&nbsp;</p>";
}

if (!empty($_POST['delit']) && !empty($_POST['id_edit'])) {
    $id = (int) $_POST['id_edit'];
    $q = mysql_query("SELECT * FROM warning_active WHERE id='$id'");
    $f = mysql_fetch_array($q);
    if ($f) { require __DIR__ . '/../templates/delete_confirmation.php'; }
    else { echo '<section class="empty-state"><h2>Запись не найдена</h2></section>'; }
}

if (!empty($_POST['drop']) and !empty($_POST['id_edit'])) {

	$id = $_POST['id_edit'];
	$q = mysql_query("SELECT * FROM  `warning_active` WHERE `id`= '$id'");
	$z = mysql_query("INSERT INTO warning_arhcive SELECT * FROM warning_active WHERE id = '$id'");
	mysql_query($z);
	$f = mysql_fetch_array($q);

	$del = mysql_query("DELETE FROM `warning_active` WHERE `id`= '$id'");
	$res = mysql_query($del);

	$res_text = "Под учетной записью " . $login_user . "<br> Удалена запись ОЯ id=" . $id . "  Текст ОЯ: " . $f[text];

	$ip = $_SERVER['REMOTE_ADDR'];
	$login_user = $_SESSION['login'];
	$result_log = "INSERT INTO  `log` ( id_warning, text, user, ip, data) VALUES ('$id',  '$res_text', '{$_SESSION['login']}', '$ip', '$data_log')";
	mysql_query($result_log);

	echo "<meta http-equiv='refresh' content='1;URL=/bulletins/pages/warning.php'>Запись удалена<p>&nbsp;</p>";
}
if (!empty($_POST['drop'])) {
    include __DIR__ . "/../helpers/update_warning_buffer.php";
}
?>

<?php require __DIR__ . '/../../common/templates/utility_end.php'; ?>
