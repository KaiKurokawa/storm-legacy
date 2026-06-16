<?php
session_start();
if (!isset($_SESSION['login'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}

date_default_timezone_set("UTC");

header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style2.css');
//header('Content-type: text/html; charset=cp1251; link rel=stylesheet href=style.css');
echo "<html><head><title>Донесение</title><link rel=stylesheet href=style2.css></head></html>";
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
include 'route.php';


if ((!isset($_POST['chk_user'])) and (($_SESSION[login] == 'synoptic') or ($_SESSION['login'] == 'operator') or ($_SESSION['login'] == 'rostov')
	or ($_SESSION[login] == 'admin') or ($_SESSION[login] == 'region'))) {
	echo "<p><H2 align=center>Вход в систему осуществлен под учетной записью: $_SESSION[login]. <br><br>
Необходимо выбрать для какой учетной записи будет добавляться запись об ОЯ	</H2></p> <br>";


	echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='informations_add.php' method='POST'>";
	echo "<table class='btn-style4' align=center style= 'alignment: center; 
	float: center;
	width: 250px;
font-size: 11px;
padding-left: 0.1%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
text-align: center;'><caption><tr></tr></caption>";

	echo "<label><tr><td><H3><label><input type='radio' name='chk_user' value='agro'>АГРО</H3>";
	echo "</td></tr></label>
<tr><td><H3><label><input type='radio' name='chk_user' value='rostov'>Ростов</H3></label>";

	echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_user' value='rivers'>Гидрология</H3></label>";

	echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_user' value='sea'>Море</H3></label>";

	echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_user' value='envwaste'>ОМОС</H3></label>";

	echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_user' value='synoptic'>Деж. синоптик</H3></label>";

	echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_user' value='region'>Регион</H3></label>";

	echo "</td></tr></select>";

	echo "</table> <br><br>";

	echo "<input type='submit' class='btn-style4' name='checkUser' value='Выбрать раздел'>
		</form>";
}
if ((!empty($_POST['chk_user'])) or (($_SESSION[login] == 'agro') or ($_SESSION['login'] == 'rostov') or ($_SESSION['login'] == 'rivers') or ($_SESSION[login] == 'sea') or ($_SESSION['login'] == 'envwaste'))) {


	$date_now = date('Y-m-d');
	$date_ = date('Y-m-d');
	if (empty($_POST['inf_add'])) {
		echo "<H2><p style= 'text-align: left; padding-left: 5%; padding-right: 5%;'>Добавление донесения</p></H2>";
		echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: left; padding-left: 5%; padding-right: 5%;' action='' method=POST>";
		echo "<input type='hidden' name='date' value=" . $date_now . " />";
		echo "<p style= 'float:center;'><H3>Исходящий номер: <br><textarea name='number' cols='15' rows='1'></textarea></H3>";
		echo "<H3> <p style= 'float:center;'> Тип донесения<p><select size='11'  name='type'>
	<option value='WWRS40 RURD'>WWRS40 RURD  - Предупреждение Прогноз возникновения СГЯ (включая прогнозы 1-2,3 сутки, содержащие прогноз ОЯ и СГЯ) </option>
    <option value='WWRS41 RURD'>WWRS41 RURD  - Уточнение к предупреждению о возникновении СГЯ</option>
    <option value='NWRS42 RURD'>NWRS42 RURD  - Отмена предупреждения о СГЯ</option>
	<option value='WWRS43 RURD'>WWRS43 RURD  - Оповещение о возникновении СГЯ, включая предупреждение (прогноз) о дальнейшем его развитии</option>
	<option value='NWRS44 RURD'>NWRS44 RURD  - Донесение об окончании СГЯ, включая информацию о предупредительных
	мерах по сниж. ущерба и нанесенном ущербе</option>
	<option value='WWRS45 RURD'>WWRS45 RURD  - Донесение о развитии СГЯ и влиянии его на производственную деятельность (если СГЯ продолжается несколько суток)</option>
	<option value='WWRS46 RURD'>WWRS46 RURD  - Предупреждение (прогноз) о РИП</option>
	<option value='WWRS47 RURD'>WWRS47 RURD  - Оповещение о состоявщемся РИП</option>
	<option value='WWRS48 RURD'>WWRS48 RURD  - Доклад о неблагоприятных гидромет. условиях сохраняющихся в течении длительного времени</option>
	<option value='WORS50 RURD'>WORS50 RURD  - Предупреждение (прогноз) о возникновении или оповещение о возникшем стихийном гелиогеофизическом явлении</option>
	<option value='WORS51 RURD'>WORS51 RURD  - Оповещение об экстримально высоком уровне загрязнения (ЭВЗ) окружающей среды</option>
   </select></p> </H3></p>";

		echo "<p style= 'float:center;'><H3>Текст донесения: <p>Комбинация клавиш Cntrl+Shift+Z вставит символ ° <br><textarea id='textareaid' name='text' cols='90' rows='8'></textarea></H3>";

		if (!empty($_POST['chk_user'])) {
			$chk_user = $_POST['chk_user'];
		} else {
			$chk_user = $_SESSION['login'];
		}
		echo "<input type='hidden' name='chk_user' value=$chk_user />";


		echo "<input type='submit' class='btn-style2' name='inf_add' value='Сохранить'></form>";
	}
}

if (!empty($_POST['inf_add'])) {
	setlocale(LC_ALL, 'utf-8');

	$date = $_POST['date'];
	$number = $_POST['number'];
	$type = $_POST['type'];
	$text = $_POST['text'];
	$chk_user = $_POST['chk_user'];

	include 'dbconn.php';
	$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
	$result = "INSERT INTO  `informations` ( date, number, type, text, user) VALUES ('$date',  '$number',  '$type', '$text', '$chk_user')";
	$res = mysql_query($result);

	//$res_text=$result."_";
	//$res_text = mysql_real_escape_string($res_text);
	$ip = $_SERVER['REMOTE_ADDR'];
	$res_text = "Добавлено Донесение. Дата =" . $date . "_Номер=" . $number . "_Текст:" . $text . "<br> Выбран пользовательский раздел: " . $chk_user;
	$result_log = "INSERT INTO  `log` ( id_warning, text, user, ip, data) VALUES ('0002',  '$res_text', '{$_SESSION['login']}', '$ip', '$data_log')";
	mysql_query($result_log);

	echo "Запись внесена в БД";
	$symbol = array('/');
	$number = str_replace($symbol, "-", $number);
	$number = mb_strtoupper($number);
	if (!file_exists($dir . $chk_user . '/DONESENIE/' . $number)) {
		mkdir($dir . $chk_user . '/DONESENIE/' . $number);
	}
	//echo ($dir.$chk_user.'/DONESENIE/'.$number);
	echo "<meta http-equiv='refresh' content='2;URL=informations.php'>";
}
?>


</div>