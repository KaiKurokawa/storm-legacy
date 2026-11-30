<?php
require_once __DIR__ . "/../../common/bootstrap.php";
 // works

if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /common/pages/login.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
useAppTimezone('utc');
$utilityTitle = 'Редактирование донесения';
$utilityBack = '/bulletins/pages/observation.php';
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
require_once __DIR__ . "/../../common/paths.php";
require_once __DIR__ . '/../helpers/observation_archive.php';
$date_now = date('Y-m-d');
$editingObservation = true;
if (!empty($_POST['edit']) && !empty($_POST['id_edit'])) {
    $id = (int) $_POST['id_edit'];
    $q = mysql_query("SELECT * FROM informations WHERE id='$id'");
    $f = mysql_fetch_array($q);
    if ($f) {
        require __DIR__ . '/../templates/observation_form.php';
    } else {
        echo '<section class="empty-state"><h2>Запись не найдена</h2><p>Вернитесь в раздел и обновите список.</p></section>';
    }
}
if (empty($_POST)) {
    echo '<section class="empty-state"><h2>Выберите запись для редактирования</h2><p>Откройте нужную запись кнопкой «Изменить» в разделе.</p></section>';
}
if (!empty($_POST['updatepost'])) {
	useAppLocale('plain');

	$type = $_POST['type'];
	$date = $_POST['date'];
	$user = $_POST['user'];
	$text_old = $_POST['text_old'];
	$text = $_POST['text'];
	$number = $_POST['number'];
	$number_old = $_POST['number_old'];
	$id = (int) $_POST['id_edit'];


	require_once __DIR__ . "/../../common/legacy_database.php";
	$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
	$escapedDate = mysql_real_escape_string($date);
	$escapedText = mysql_real_escape_string($text);
	$escapedType = mysql_real_escape_string($type);
	$escapedNumber = mysql_real_escape_string($number);
	$result = "UPDATE `informations` SET `date`='$escapedDate', `text`='$escapedText', `type`='$escapedType', `number`='$escapedNumber' WHERE `id` ='$id'";
	if (!mysql_query($result)) {
        echo '<p class="detail-notice">Не удалось сохранить донесение. Введённые данные оставлены в форме.</p>';
        $f = array('id' => $id, 'date' => $date, 'type' => $type, 'number' => $number, 'text' => $text, 'user' => $user);
        require __DIR__ . '/../templates/observation_form.php';
        require __DIR__ . '/../../common/templates/utility_end.php';
        exit;
    }

	$res_text = "Изменена запись Донесения ID= " . $id . ". <br>Старый номер донесения: " . $number_old . ". <br>Новый номер донесения: " . $number . ".  <br>Старый текст донесения: " . $text_old . ". <br>Новый текст Донесения: " . $text;
	$ip = $_SERVER['REMOTE_ADDR'];
	$escapedLogText = mysql_real_escape_string($res_text);
	$escapedLogin = mysql_real_escape_string($_SESSION['login']);
	$escapedIp = mysql_real_escape_string($ip);
	$result_log = "INSERT INTO  `log` ( id_warning, text, user, ip, data) VALUES ('$id', '$escapedLogText', '$escapedLogin', '$escapedIp', '$data_log')";
	mysql_query($result_log);

	$archiveStatus = prepareObservationArchive($dir . $user . '/' . $artifact_suffixes['donesenie'], $number, $number_old);
    require __DIR__ . '/../templates/observation_saved.php';
}

if (!empty($_POST['delit']) && !empty($_POST['id_edit'])) {
    $id = (int) $_POST['id_edit'];
    $q = mysql_query("SELECT * FROM informations WHERE id='$id'");
    $f = mysql_fetch_array($q);
    if ($f) { require __DIR__ . '/../templates/delete_confirmation.php'; }
    else { echo '<section class="empty-state"><h2>Запись не найдена</h2></section>'; }
}

if (!empty($_POST['drop']) and !empty($_POST['id_edit'])) {
	$user = $_POST['user'];
	$id = $_POST['id_edit'];
	$q = mysql_query("SELECT * FROM  `informations` WHERE `id`= '$id'");
	$f = mysql_fetch_array($q);
	$number = str_replace("/", "-", $f[number]);
	$number = mb_strtoupper($number);
	$del = mysql_query("DELETE FROM `informations` WHERE `id`= '$id'");
	$res = mysql_query($del);

	$res_text = "Удалена запись Донесения id=" . $id . "
		<br>Текст Донесения: " . $f[text];
	$ip = $_SERVER['REMOTE_ADDR'];
	$result_log = "INSERT INTO  `log` ( id_warning, text, user, ip, data) VALUES ('$id',  '$res_text', '{$_SESSION['login']}', '$ip', '$data_log')";
	mysql_query($result_log);

	require_once __DIR__ . "/../../common/paths.php";
	if (file_exists($dir . $user . '/' . $artifact_suffixes['donesenie'] . $number)) {
		foreach (glob($dir . $user . '/' . $artifact_suffixes['donesenie'] . $number . '/*') as $file) {
			unlink($file);
		}
		rmdir($dir . $user . '/' . $artifact_suffixes['donesenie'] . $number);
	}
	echo $dir . $user . '/' . $artifact_suffixes['donesenie'] . $number;
	echo "<meta http-equiv='refresh' content='1;URL=/bulletins/pages/observation.php'>Запись удалена<p>&nbsp;</p>";
}

?>

<?php require __DIR__ . '/../../common/templates/utility_end.php'; ?>
