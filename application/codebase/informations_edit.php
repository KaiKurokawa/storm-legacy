<?php
header('Cache-Control: no cache'); //no cache
session_cache_limiter('private_no_expire'); // works
session_start();
if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
date_default_timezone_set("UTC");
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');
echo "<html><head><title>Редактирование донесения</title><link rel=stylesheet href=style.css></head></html>";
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
include 'route.php';
$date_now = date('Y-m-d');
if (!empty($_POST['edit']) and !empty($_POST['id_edit'])) {
	$id = $_POST['id_edit'];
	$user = $_POST['user'];
	echo $user;
	$q = mysql_query("SELECT * FROM  `informations` WHERE `id`= '$id'");
	if (mysql_num_rows($q) > 0) {
		$rows = mysql_num_rows($q);
		$fields = mysql_num_fields($q);
		$f = mysql_fetch_array($q);
		echo "<form action='' method=POST>";
		echo "<input type='hidden' name='date' value=" . $date_now . " />";
		echo "<p style= 'float:center;'><H3>Исходящий номер: <p><textarea name='number' cols='15' rows='1'>$f[number]</textarea></H3>";
		echo "<H3> <p style= 'float:center;'> Тип донесения<p><select size='11'  name='type'>";
		if ($f[type] == 'WWRS40 RURD') {
			echo "<option selected='selected' value='WWRS40 RURD'>WWRS40 RURD  - Предупреждение Прогноз возникновения СГЯ (включая прогнозы 1-2,3 сутки, содержащие прогноз ОЯ и СГЯ) </option>";
		} else {
			echo "<option value='WWRS40 RURD'>WWRS40 RURD  - Предупреждение Прогноз возникновения СГЯ (включая прогнозы 1-2,3 сутки, содержащие прогноз ОЯ и СГЯ) </option>";
		}
		if ($f[type] == 'WWRS41 RURD') {
			echo "  <option selected='selected' value='WWRS41 RURD'>WWRS41 RURD  - Уточнение к предупреждению о возникновении СГЯ</option>";
		} else {
			echo "  <option value='WWRS41 RURD'>WWRS41 RURD  - Уточнение к предупреждению о возникновении СГЯ</option>";
		}
		if ($f[type] == 'NWRS42 RURD') {
			echo "<option selected='selected' value='NWRS42 RURD'>NWRS42 RURD  - Отмена предупреждения о СГЯ</option>";
		} else {
			echo "<option value='NWRS42 RURD'>NWRS42 RURD  - Отмена предупреждения о СГЯ</option>";
		}
		if ($f[type] == 'WWRS43 RURD') {
			echo "<option selected='selected' value='WWRS43 RURD'>WWRS43 RURD  - Оповещение о возникновении СГЯ, включая предупреждение (прогноз) о дальнейшем его развитии</option>";
		} else {
			echo "<option value='WWRS43 RURD'>WWRS43 RURD  - Оповещение о возникновении СГЯ, включая предупреждение (прогноз) о дальнейшем его развитии</option>";
		}
		if ($f[type] == 'NWRS44 RURD') {
			echo "<option selected='selected' value='NWRS44 RURD'>NWRS44 RURD  - Донесение об окончании СГЯ, включая информацию о предупредительных
	мерах по сниж. ущерба и нанесенном ущербе</option>";
		} else {
			echo "<option value='NWRS44 RURD'>NWRS44 RURD  - Донесение об окончании СГЯ, включая информацию о предупредительных
	мерах по сниж. ущерба и нанесенном ущербе</option>";
		}
		if ($f[type] == 'WWRS45 RURD') {
			echo "<option selected='selected' value='WWRS45 RURD'>WWRS45 RURD  - Донесение о развитии СГЯ и влиянии его на производственную деятельность (если СГЯ продолжается несколько суток)</option>";
		} else {
			echo "<option value='WWRS45 RURD'>WWRS45 RURD  - Донесение о развитии СГЯ и влиянии его на производственную деятельность (если СГЯ продолжается несколько суток)</option>";
		}
		if ($f[type] == 'WWRS46 RURD') {
			echo "<option selected='selected' value='WWRS46 RURD'>WWRS46 RURD  - Предупреждение (прогноз) о РИП</option>";
		} else {
			echo "<option value='WWRS46 RURD'>WWRS46 RURD  - Предупреждение (прогноз) о РИП</option>";
		}
		if ($f[type] == 'WWRS47 RURD') {
			echo "<option selected='selected' value='WWRS47 RURD'>WWRS47 RURD  - Оповещение о состоявщемся РИП</option>";
		} else {
			echo "<option value='WWRS47 RURD'>WWRS47 RURD  - Оповещение о состоявщемся РИП</option>";
		}
		if ($f[type] == 'WWRS48 RURD') {
			echo "<option selected='selected' value='WWRS48 RURD'>WWRS48 RURD  - Доклад о неблагоприятных гидромет. условиях сохраняющихся в течении длительного времени</option>";
		} else {
			echo "<option value='WWRS48 RURD'>WWRS48 RURD  - Доклад о неблагоприятных гидромет. условиях сохраняющихся в течении длительного времени</option>";
		}
		if ($f[type] == 'WORS50 RURD') {
			echo "<option selected='selected' value='WORS50 RURD'>WORS50 RURD  - Предупреждение (прогноз) о возникновении или оповещение о возникшем стихийном гелиогеофизическом явлении</option>";
		} else {
			echo "<option value='WORS50 RURD'>WORS50 RURD  - Предупреждение (прогноз) о возникновении или оповещение о возникшем стихийном гелиогеофизическом явлении</option>";
		}
		if ($f[type] == 'WORS51 RURD') {
			echo "<option selected='selected' value='WORS51 RURD'>WORS51 RURD  - Оповещение об экстримально высоком уровне загрязнения (ЭВЗ) окружающей среды</option>";
		} else {
			echo "<option value='WORS51 RURD'>WORS51 RURD  - Оповещение об экстримально высоком уровне загрязнения (ЭВЗ) окружающей среды</option>";
		}

		echo "</select></p> </H3></p>";

		echo "<p style= 'float:center;'><H3>Текст донесения: <p>Комбинация клавиш Cntrl+Shift+Z вставит символ ° <br> <textarea id='textareaid' name='text' cols='90' rows='8'>$f[text]</textarea></H3>";
		echo "<input type='hidden' name='id_edit' value=" . $f[id] . " />
<input type='hidden' name='text_old' value=$f[text] />
<input type='hidden' name='number_old' value=" . $f[number] . " />
<input type='hidden' name='user' value=$f[user] />
<input type='submit' class='btn-style2' name='updatepost' value='Сохранить'></form>";
		//echo $q[text];
	}
}
if (!empty($_POST['updatepost'])) {
	setlocale(LC_ALL, 'utf-8');

	$type = $_POST['type'];
	$date = $_POST['date'];
	$user = $_POST['user'];
	$text_old = $_POST['text_old'];
	//	echo $text_old;
	$text = $_POST['text'];
	$number = $_POST['number'];
	$number_old = $_POST['number_old'];
	$id = $_POST['id_edit'];


	include 'dbconn.php';
	$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
	$result = ("UPDATE `informations` SET `date`='$date', `text`='$text', `type`='$type', `number`='$number' WHERE `id` ='$id'");
	mysql_query($result);

	//$res_text=$result."_";
	//$res_text = mysql_real_escape_string($res_text);
	$res_text = "Изменена запись Донесения ID= " . $id . ". <br>Старый номер донесения: " . $number_old . ". <br>Новый номер донесения: " . $number . ".  <br>Старый текст донесения: " . $text_old . ". <br>Новый текст Донесения: " . $text;
	$ip = $_SERVER['REMOTE_ADDR'];
	$result_log = "INSERT INTO  `log` ( id_warning, text, user, ip, data) VALUES ('$id',  '$res_text', '{$_SESSION['login']}', '$ip', '$data_log')";
	mysql_query($result_log);

	$symbol = array('/', '\\');
	$number = str_replace($symbol, "-", $number);
	$number_old = str_replace($symbol, "-", $number_old);
	$number = mb_strtoupper($number);
	$number_old = mb_strtoupper($number_old);
	//echo $dir.'MOS/'.$number_old;
	//echo "<br>".$dir.'MOS/'.$number;
	if (file_exists($dir . $user . '/DONESENIE/' . $number_old)) {
		if ($number != $number_old) {
			rename($dir . $user . '/DONESENIE/' . $number_old, $dir . $user . '/DONESENIE/' . $number);
			echo $dir . $user . '/DONESENIE/' . $number;
		}
	} else {
		mkdir($dir . $user . '/DONESENIE/' . $number);
		echo $dir . $user . '/DONESENIE/' . $number;
	}


	echo "<meta http-equiv='refresh' content='3;URL=informations.php'><H2>Запись изменена в БД</H2><p>&nbsp;</p>";
}

if (!empty($_POST['delit']) and !empty($_POST['id_edit'])) {
	//$xml = simplexml_load_file('warning.xml');

	$id = $_POST['id_edit'];
	$user = $_POST['user'];

	$q = mysql_query("SELECT * FROM  `informations` WHERE `id`= '$id'");
	if (mysql_num_rows($q) > 0) {
		$rows = mysql_num_rows($q);
		$fields = mysql_num_fields($q);


		echo "<H3 align='center'>Подтвердите удаление записи </H3><table width='100%' align=center>";
		echo "<caption><tr><th>Дата составления</th><th>Номер</th><th>Тип</th><th width='35%'>Содержание</th><th>Автор</th></tr></caption>";

		for ($c = 0; $c < mysql_num_rows($q); $c++) {
			echo	"<tr>";
			$f = mysql_fetch_array($q);
			echo "<td>$f[date]</td><td>$f[number]</td> <td>$f[type]</td><td width='30%'>$f[text]</td><td>$f[user]</td></tr><tr>
<td><form action='informations_edit.php' method='POST'></td><td><input type='hidden' name='user' value=$user />
                  <input type='submit' class='btn-style3' name='drop' value='Удалить' /><input type='hidden' name='id_edit' value=" . $f[id] . " />
				  </form></td><td></td><td></td><td>
				<form action='informations.php' method='POST'>  <input type='submit' class='btn-style2' name='delit' value='Отмена'/>
				  </form></td> <br>";
			echo "\n";
			echo "</tr>";
		}
		echo "</table>";
	}
}

if (!empty($_POST['drop']) and !empty($_POST['id_edit'])) {
	//$xml = simplexml_load_file('warning.xml');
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

	include 'route.php';
	if (file_exists($dir . $user . '/DONESENIE/' . $number)) {
		foreach (glob($dir . $user . '/DONESENIE/' . $number . '/*') as $file) {
			unlink($file);
		}
		rmdir($dir . $user . '/DONESENIE/' . $number);
	}
	echo $dir . $user . '/DONESENIE/' . $number;
	echo "<meta http-equiv='refresh' content='1;URL=informations.php'>Запись удалена<p>&nbsp;</p>";
}

?>

</div>