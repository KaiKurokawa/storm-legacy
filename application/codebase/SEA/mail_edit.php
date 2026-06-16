<?php
header('Cache-Control: no cache'); //no cache
session_cache_limiter('private_no_expire'); // works
session_start();
if ((!isset($_SESSION['login'])) and (($_SESSION['access'] != "sea") or ($_SESSION['access'] != "oper"))) {
	//if(!isset($_SESSION['login']) or ($_SESSION['access']=="regions") or ($_SESSION['access']=="sea") or ($_SESSION['access']=="envwaste")){
	header("Location: index.php");
}
date_default_timezone_set('Europe/Moscow');
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=../SEA/nmu_style.css');
echo "<html><head><title>Отправка email</title><link rel=stylesheet href=../SEA/nmu_style.css type=text/css>";
?>

<script language="JavaScript" type="text/JavaScript">
	function selectall(source) {
  checkboxes = document.getElementsByName('file[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>

<?php
$date = date('d-m-Y H:i');
include '../SEA/sea_dbconn.php';
include '../route.php';

//date_default_timezone_set("UTC");

//$mail_list_ASPD="Копирование по сети";
//$mail_list_ASPD="admin@rostugms.mecom.ru";
$mail_list_ASPD = "k.tolstor@yandex.ru";


//SE $dateFormat = "d-m-Y H:m";
$dateFormat = "d-m-Y H:i";
$chk_dir = $_POST['chk_dir'];
$id_report = $_POST['id_report'];

$date_now_1 = date('dHi');
$date_now_2 = date('M y');
$date_now = mb_strtoupper($date_now_1 . " UTC " . $date_now_2);

// Отправка почтового сообщения
if (!empty($_POST['report'])) {
	$q = mysql_query("SELECT * FROM `sea` WHERE `id`='$id_report'");
	$f = mysql_fetch_array($q);

	$text_full = str_replace($f['date_message'], $date_now, $f[text_full]);


	echo "<table align=center style= 'width: 900px; border: 2px solid white; border-bottom: 1px solid #ddd;'>";
	echo "<tr border-bottom: 1px solid #ccc;><td colspan=3 bgcolor='#B71C1C' border-bottom: 1px solid #ddd;><H2>Проверка корректности отправляемых данных </H2></td></tr>
<tr border-bottom: 1px solid #ccc;>
<td width='20%' bgcolor='#4C787E' border-bottom: 1px solid #ddd;><b>Комментарий</td><td bgcolor='#4C787E' colspan=2 border=0>$f[text_user]</td></tr>
<tr><td bgcolor='#4C787E' width='20%'><b>Тип/Номер</td><td bgcolor='#4C787E' border=0 colspan=2>$f[type_number]</td></tr>
<tr><td bgcolor='#4C787E' width='20%'><b>Номер внутренний </td><td bgcolor='#4C787E' border=0 colspan=2>$f[number]</td></tr>

<tr border-bottom: 1px solid white;><td width='20%'bgcolor='#4C787E'><b>Дата формирования</td><td bgcolor='#4C787E' colspan=2 border=0>$f[date_message]</td></tr>
<tr border-bottom: 1px solid white;><td bgcolor='#4C787E' width='20%'><b>Дата отправки</td><td border=0 bgcolor='#4C787E' colspan=2>$date_now</td></tr>

<tr><td width='20%'><b>Итоговый текст</td><td border=0 colspan=2>$text_full</td></tr>";
	////////////////////////////////////////////////////////////
	$contacts_sql = mysql_query("SELECT * FROM  `sea_contacts`");

	echo "<tr><td colspan=3 bgcolor='#B71C1C'><H2>Получатели</H2></td></tr>";
	echo "<caption><tr><th width='28%'>Наименование</th><th width='28%'>Электронная почта</th><th>Комментарий</th></tr></caption>";

	for ($z = 0; $z < mysql_num_rows($contacts_sql); $z++) {
		$contacts_res = mysql_fetch_array($contacts_sql);
		echo	"<tr>";

		echo "<td>$contacts_res[name]</td> <td>$contacts_res[email]</td><td>$contacts_res[comment]</td>";
		echo "</tr>";
	}
	echo "<form onsubmit='return checkForm(this)' style= 'font-size: 11px; border-radius: 0px; text-align: center; padding-left: 5%; padding-right: 5%;' action='mail_edit.php' method=POST>

<input type='hidden' name='text_full' value='$text_full' />
<input type='hidden' name='id_report' value='$id_report' />
<input type='hidden' name='number' value='$f[number]' />
";

	echo "<tr><td>
<a align=center class='btn-style4' href='../SEA/sea.php'> Отмена </a> 
</td>
<td colspan=2>
<input align=center type='Submit' class='btn-style2' name='mail_ack' value='Далее'></form>
</td>
</tr>
</table>";
}


// отправка отмены
if (!empty($_POST['cancel'])) {
	$id_cancel = $_POST['id_cancel'];
	$q = mysql_query("SELECT * FROM `sea` WHERE `id`='$id_cancel'");
	$f = mysql_fetch_array($q);

	$text_full = "ZCZC " . $f['type_number'] . "<br>" .
		$date_now . "<br>" .
		$f['internal_number'] . " IS CANCELLED <br>NNNN";


	echo "<table align=center style= 'width: 900px; border: 2px solid white; border-bottom: 1px solid #ddd;'>";
	echo "<tr border-bottom: 1px solid #ccc;><td colspan=3 bgcolor='#B71C1C' border-bottom: 1px solid #ddd;><H2>Проверка корректности отправляемых данных </H2></td></tr>
<tr border-bottom: 1px solid #ccc;>
<td width='20%' bgcolor='#4C787E' border-bottom: 1px solid #ddd;><b>Комментарий</td><td bgcolor='#4C787E' colspan=2 border=0>$f[text_user]</td></tr>
<tr><td bgcolor='#4C787E' width='20%'><b>Тип/Номер</td><td bgcolor='#4C787E' border=0 colspan=2>$f[type_number]</td></tr>
<tr><td bgcolor='#4C787E' width='20%'><b>Номер внутренний </td><td bgcolor='#4C787E' border=0 colspan=2>$f[number]</td></tr>

<tr border-bottom: 1px solid white;><td width='20%'bgcolor='#4C787E'><b>Дата формирования</td><td bgcolor='#4C787E' colspan=2 border=0>$f[date_message]</td></tr>
<tr border-bottom: 1px solid white;><td bgcolor='#4C787E' width='20%'><b>Дата отправки</td><td border=0 bgcolor='#4C787E' colspan=2>$date_now</td></tr>

<tr><td width='20%'><b>Итоговый текст</td><td border=0 colspan=2>$text_full</td></tr>";
	////////////////////////////////////////////////////////////
	$contacts_sql = mysql_query("SELECT * FROM  `sea_contacts`");

	echo "<tr><td colspan=3 bgcolor='#B71C1C'><H2>Получатели</H2></td></tr>";
	echo "<caption><tr><th width='28%'>Наименование</th><th width='28%'>Электронная почта</th><th>Комментарий</th></tr></caption>";

	for ($z = 0; $z < mysql_num_rows($contacts_sql); $z++) {
		$contacts_res = mysql_fetch_array($contacts_sql);
		echo	"<tr>";

		echo "<td>$contacts_res[name]</td> <td>$contacts_res[email]</td><td>$contacts_res[comment]</td>";
		echo "</tr>";
	}
	echo "<form onsubmit='return checkForm(this)' style= 'font-size: 11px; border-radius: 0px; text-align: center; padding-left: 5%; padding-right: 5%;' action='mail_edit.php' method=POST>

<input type='hidden' name='text_full' value='$text_full' />
<input type='hidden' name='id_cancel' value='$id_cancel' />
<input type='hidden' name='number' value='$f[number]' />
";

	echo "<tr><td>
<a align=center class='btn-style4' href='../SEA/sea.php'> Отмена </a> 
</td>
<td colspan=2>
<input align=center type='Submit' class='btn-style2' name='mail_ack' value='Далее'></form>
</td>
</tr>
</table>";
}





if (!empty($_POST['mail_ack'])) {
	//$mail_list[]="";
	if (!empty($_POST['id_cancel'])) {
		$id_report = $_POST['id_cancel'];
	} else {
		$id_report = $_POST['id_report'];
	}

	$text_full = $_POST['text_full'];
	$number = $_POST['number'];


	echo "<table><H5>
<caption>Оповещение Навтекс отправлено</caption></H5><p>
<tr><td style= 'background: SteelBlue; '>Получатель</p></td><td style= 'background: SteelBlue; height: 10px;'>Время формирования рассылки</td><td style= 'background: SteelBlue; height: 10px;'>Сообщение</td>
<td style= 'background: SteelBlue; height: 10px;'>Внутренний номер</td>
</tr>";

	$symbol = array('<br>', '<br />', '\r\n', '\r', '\n', '\n\r', '\LINE', '\line');
	//echo $text_full;

	$text_full = str_replace($symbol, '', $text_full);
	$message = $text_full;

	$contacts_sql = mysql_query("SELECT * FROM  `sea_contacts`");
	for ($z = 0; $z < mysql_num_rows($contacts_sql); $z++) {
		$contacts_res = mysql_fetch_array($contacts_sql);
		$to = $contacts_res['email'];
		include 'mail54.php';
		echo "<tr>
<td>$to</td>
<td>$date_now</td>
<td>$text_full</td>
<td>$number</td>
</tr>";
	}
	echo "</table><br>";
	echo "<table align='center' style= 'width: 40%; align: center; background: #f5f5f5'><tr><td><a align=center class='btn-style4' href='../SEA/sea.php' style= 'float: center;'>Опасные явления</a></td><td>
<form style= 'float: center;'><input type='button' class='btn-style4' value='Печать страницы' onClick='window.print()' style= 'float: center;'></form></td></tr></table>";

	/*
				$login_user=$_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log=date('Y-m-d-H-i-s');
				$res_text="Под учетной записью ".$login_user." Отправлена рассылка Navtex ID:$id_report <br>. Текст: ".$text_full."
				<br> По следующим почтовым адресам: ".$mail_log;
				$result_log="INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
*/
}
?>

<script type="text/javascript">
	function checkForm(form) {
		var promt = confirm("Рассылка будет произведена после нажатия на кнопку 'OK' \n Не нажимайте повторно 'Отправить', дождитесь отчетной таблицы по выполненной рассылке.");
		if (promt == true) {
			return true;
		} else {
			return false;
		}


		alert(isAdmin);
	};
</script>