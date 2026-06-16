<?php
session_start();
if (!isset($_SESSION['login'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}

date_default_timezone_set('Etc/GMT-3');

header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style2.css');
//header('Content-type: text/html; charset=cp1251; link rel=stylesheet href=style.css');
echo "<html><head><title>Добавление ОЯ</title><link rel=stylesheet href=style2.css></head></html>";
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

if ((empty($_POST['chk_user'])) and (($_SESSION[login] == 'synoptic') or ($_SESSION['login'] == 'operator') or ($_SESSION['login'] == 'rostov') or ($_SESSION['login'] == 'region') or ($_SESSION[login] == 'admin'))) {
	echo "<p><H2 align=center>Вход в систему осуществлен под учетной записью: $_SESSION[login]. <br><br>
Необходимо выбрать для какой учетной записи будет добавляться запись об ОЯ	</H2></p> <br>";


	echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='addwarning.php' method='POST'>";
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


	echo "
<input type='submit' class='btn-style4' name='checkUser' value='Выбрать раздел'>
		</form>";
}
if ((!empty($_POST['chk_user'])) or (($_SESSION[login] == 'agro') or ($_SESSION['login'] == 'rostov') or ($_SESSION['login'] == 'rivers') or ($_SESSION[login] == 'sea') or ($_SESSION['login'] == 'envwaste'))) {

	$chk_user = $_POST['chk_user'];

	$date_now = date('Y-m-d');
	$date_ = date('Y-m-d');
	$date_zavtra = date('Y-m-d', strtotime("+1 day"));
	if (empty($_POST['updatepost'])) {
		echo "<H2><p style= 'text-align: left; padding-left: 1%; padding-right: 1%;'>Добавление предупреждения об ОЯ</p></H2>";
		echo "<form onsubmit='return checkForm(this)'
style= 'font-size: 11px;
border-radius: 0px;
text-align: left; padding-left: 1%; padding-right: 1%;' action='' method=POST>";
		echo "<p align=center > <H3>Дата начала <input type=text name='date_start' value=" . $date_ . " /> ";


		echo "<br><br>Дата окончания  <input type=text name='date_end' id='date_end' value=" . $date_zavtra . " autofocus/>  Время окончания <input type=time name='time_end' value='00:00' /><p id='err_release' class='error'></p>";
		//echo "<p><H3><tr><td><textarea name='warning' cols='90' rows='5'>".$xml->warning->text."</textarea></H3></p>";



		echo "</p> </H3><br><br> <table><tr><td><H3>Зона действия </td><td><H3> Текст ОЯ: <br> <h4>Комбинация клавиш Cntrl+Shift+Z вставит символ °</h4></td>
 </tr><tr><td><select size='10'  name='area' id='area'>
	<option value='RO'>РО</option>
    <option value='UFO'>ЮФО</option>
    <option value='SKFO'>СКФО</option>
	<option value='CHR'>Чечня</option>
	<option value='AZOV'>Азовское море</option>
	<option value='ZPR'>Запорожье</option>
	<option value='HRS'>Херсон</option>
	<option value='RSO'>РСО</option>
	<option value='ING'>Ингушетия</option>
	<option value='KALM'>Калмыкия</option>
	<option value='MOS'>МОС</option>
   </select>
   <p id='err_releaseArea' class='errorArea'></p>
   </td>";
		echo "  <td> <textarea id='textareaid' name='warning' cols='65' rows='10'></textarea></td></tr></H3>";

		if (!empty($_POST['chk_user'])) {
			$chk_user = $_POST['chk_user'];
		} else {
			$chk_user = $_SESSION['login'];
		}
		echo "<input type='hidden' name='chk_user' value=$chk_user />";

		echo "<tr><td colspan=2><input type='submit' class='btn-style2' name='updatepost' value='Сохранить'></td></tr></table>

</form>";
	}
}
if (!empty($_POST['updatepost'])) {
	setlocale(LC_ALL, 'utf-8');

	$date_start = $_POST['date_start'];
	$date_end = $_POST['date_end'];
	$time_end = $_POST['time_end'];
	$warning = $_POST['warning'];
	$area = $_POST['area'];

	$chk_user = $_POST['chk_user'];

	$date_end = $date_end . ' ' . $time_end;

	include 'dbconn.php';
	$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
	$data_stamp = date('Y.m.d [H:i]');
	$result = "INSERT INTO  `warning_active` ( datestamp, date_start, date_end, text, area, user, public) VALUES ('$data_stamp', '$date_start',  '$date_end',  '$warning', '$area', '$chk_user', '0')";
	$res = mysql_query($result);

	//$res_text=$result."_";
	//$res_text = mysql_real_escape_string($res_text);
	$ip = $_SERVER['REMOTE_ADDR'];
	$res_text = "Добавлена новое ОЯ. Дата начала=" . $date_start . "Дата завершения: " . $date_end . " Текст ОЯ: " . $warning . "Зона влияния: " . $area .
		"<br>Выбран пользовательский раздел: " . $chk_user;
	$result_log = "INSERT INTO  `log` ( id_warning, text, user, ip, data) VALUES ('0000',  '$res_text', '{$_SESSION['login']}', '$ip', '$data_log')";
	mysql_query($result_log);

	echo "Запись внесена в БД";
	echo "<meta http-equiv='refresh' content='2;URL=warning.php'>";
	//-------------------------------------------------------------------

	//$xml = simplexml_load_file('warning.xml');

	/* Обновление xml файла
$xml = simplexml_load_file('xml/warning.xml');


$c=0;
foreach ($xml->warning as $text) {
  
	
	$text[$c]="";
	$c=$c+1;
	}
	
 

$q = mysql_query("SELECT * FROM  `warning_active` WHERE `date_start`<='$date_' ORDER BY date_end desc");
$rows = mysql_num_rows($q);
echo $rows;
if ($rows>0) {
$fields = mysql_num_fields($q);
for ($c=0; $c<mysql_num_rows($q); $c++)
{
$f = mysql_fetch_array($q);
$xml-> warning->area[$c] = $f[area]."\n\r";
$xml-> warning->area[$c]->text = $f[text]."\n\r";


				  
}
	$xml->asXML('xml/warning.xml');
	$xmldb=$xml->asXML();
}



//$xml = new SimpleXMLElement($pass);
//$xml = new SimpleXMLElement('<xml/>');


//$xml->asXML('test2.xml');
//$xmldb=$xml->asXML();

*/
}
?>

</div>



<script type="text/javascript">
	function checkForm(form) {
		var rel = document.getElementById('date_end').value;
		if (rel == '') {

			document.getElementById('err_release').innerHTML = 'Укажите дату завершения ОЯ';

			window.scrollTo(0, 0);
			window.alert("Не указана дата окончания ОЯ");
			date_end.focus();
			//	 document.getElementById("input").focus();

			return false;
		};


		return true;
	};
</script>


<script type="text/javascript">
	function checkForm(form) {
		var rel = document.getElementById('area').value;
		if (rel == '') {

			document.getElementById('err_releaseArea').innerHTML = 'Укажите зону оповещения ОЯ';

			window.scrollTo(0, 0);
			window.alert("Не указана зона влияния ОЯ");
			date_end.focus();
			//	 document.getElementById("input").focus();

			return false;
		};


		return true;
	};
</script>