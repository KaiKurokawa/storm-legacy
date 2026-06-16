<?php
session_start();
if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
date_default_timezone_set("UTC");
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style2.css');
echo "<html><head><title>ssi</title><link rel=stylesheet href=style2.css></head></html>";
?>



<script language="JavaScript">
	document.onkeydown = function(e) {
		e = e || window.event;
		if (e.shiftKey && e.ctrlKey && e.keyCode == 90) {
			alert('Вставлен символ "°"');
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
$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
include 'dbconn.php';
$date_now = date('Y-m-d');
if (!empty($_POST['edit']) and !empty($_POST['id_edit'])) {
	//$xml = simplexml_load_file('warning.xml');
	//$xml = simplexml_load_file('xml/warning.xml');
	$id = $_POST['id_edit'];
	$q = mysql_query("SELECT * FROM  `warning_active` WHERE `id`= '$id' ORDER BY date_end desc");
	if (mysql_num_rows($q) > 0) {
		$rows = mysql_num_rows($q);
		$fields = mysql_num_fields($q);
		$f = mysql_fetch_array($q);
		$timedata = explode(" ", $f["date_end"]);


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

		echo "<H2><p style= 'text-align: left; padding-left: 1%; padding-right: 1%;'>Редактирование ОЯ</p></H2>";
		echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: left; padding-left: 1%; padding-right: 1%;' action='' method=POST>";
		echo "<p align=center > <H3>Дата начала <input type=date name='date_start' value=" . $f[date_start] . " />";
		echo "<br><br>Дата окончания  <input type=date name='date_end' value=" . $timedata[0] . " />  Время окончания <input type=time name='time_end' value=" . $timedata[1] . " /> </H3></p>";

		echo "<br><br><table><tr><td><H3>Зона действия   </td><td><H3> Текст ОЯ: <br> <h4>Комбинация клавиш Cntrl+Shift+Z вставит символ °</h4></td>

 </tr><tr><td><select size='10'  name='area'>
	<option $checkedRO value='RO'>РО</option>
    <option $checkedUFO value='UFO'>ЮФО</option>
    <option $checkedSKFO value='SKFO'>СКФО</option>
	<option $checkedCHR value='CHR'>Чечня</option>
	<option $checkedAZOV value='AZOV'>Азовское море</option>
	<option $checkedZPR value='ZPR'>Запорожье</option>
	<option $checkedHRS value='HRS'>Херсон</option>
	<option $checkedRSO value='RSO'>РСО</option>
	<option $checkedING value='ING'>Ингушетия</option>
	<option $checkedKALM value='KALM'>Калмыкия</option>
	<option $checkedMOS value='MOS'>МОС</option>
   </select></td>";
		echo "<td><textarea id='textareaid' name='warning' cols='65' rows='10'>" . $f[text] . "</textarea></td></tr></H3>";

		echo "<tr><td colspan=2><input type='hidden' name='id_edit' value=" . $f[id] . " /><input type='submit' class='btn-style2' name='updatepost' value='Сохранить'></td></tr></table></form>";
		echo $q[text];
	}
}
if (!empty($_POST['updatepost'])) {
	setlocale(LC_ALL, 'utf-8');

	$date_start = $_POST['date_start'];
	$date_end = $_POST['date_end'];
	$time_end = $_POST['time_end'];
	$warning = $_POST['warning'];
	$area = $_POST['area'];
	$id = $_POST['id_edit'];

	$date_end = $date_end . ' ' . $time_end;

	include 'dbconn.php';

	$result = ("UPDATE `warning_active` SET `date_start`='$date_start', `date_end`='$date_end', `text`='$warning', `area`='$area', `public`='0' WHERE `id` ='$id'");
	mysql_query($result);

	//$res_text=$result."_";
	//$res_text = mysql_real_escape_string($res_text);
	$ip = $_SERVER['REMOTE_ADDR'];
	$login_user = $_SESSION['login'];
	$res_text = "Под учетной записью " . $login_user . " <br> Изменена запись и снята с публикации запись ID= " . $id . " <br> Новый текст ОЯ: " . $warning . "
		<br> Дата начала: $date_start <br> Дата завершения: $date_end <br> Зона действия $area ";
	$result_log = "INSERT INTO  `log` ( id_warning, text, user, ip, data) VALUES ('$id',  '$res_text', '{$_SESSION['login']}', '$ip', '$data_log')";
	mysql_query($result_log);

	include 'warning_xml_update.php';
	echo "<meta http-equiv='refresh' content='1;URL=warning.php'>Запись изменена в БД<p>&nbsp;</p>";
}

if (!empty($_POST['delit']) and !empty($_POST['id_edit'])) {
	//$xml = simplexml_load_file('warning.xml');

	$id = $_POST['id_edit'];


	$q = mysql_query("SELECT * FROM  `warning_active` WHERE `id`= '$id' ORDER BY date_end desc");
	if (mysql_num_rows($q) > 0) {
		$rows = mysql_num_rows($q);
		$fields = mysql_num_fields($q);


		echo "<H3 align='center'>Подтвердите удаление записи </H3><table width='100%' align=center>";
		echo "<tr><th>Дата начала</th><th>Дата и время завершения</th><th width='35%'>Содержание ОЯ</th><th>Округ</th><th>Автор</th></tr>";

		for ($c = 0; $c < mysql_num_rows($q); $c++) {
			echo	"<tr>";
			$f = mysql_fetch_array($q);
			echo "<td>$f[date_start]</td> <td>$f[date_end]</td> <td>$f[text]</td> <td>$f[area]</td><td>$f[user]</td></tr><tr>
<td><form action='warning_edit.php' method='POST'></td><td>
                  <input type='submit' class='btn-style3' name='drop' value='Удалить' /><input type='hidden' name='id_edit' value=" . $f[id] . " />
				  </form></td><td></td><td></td><td>
				<form action='warning.php' method='POST'>  <input type='submit' class='btn-style2' name='delit' value='Отмена'/>
				  </form></td> <br>";
			echo "\n";
			echo "</tr>";
		}
		echo "</table>";
	}
}

if (!empty($_POST['drop']) and !empty($_POST['id_edit'])) {
	//$xml = simplexml_load_file('warning.xml');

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

	echo "<meta http-equiv='refresh' content='1;URL=warning.php'>Запись удалена<p>&nbsp;</p>";
}
include 'warning_xml_update.php';
?>

</div>