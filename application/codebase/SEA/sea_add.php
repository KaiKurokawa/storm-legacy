<?php
header('Cache-Control: no cache'); //no cache
//session_cache_limiter('private_no_expire'); // works
session_start();
if (!isset($_SESSION['login'])) {
	header("Location: index.php");
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
	<title>Формирование оповещения</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="nmu_style.css" type="text/css">



	<script src="jquery.min.js" type="text/javascript"></script>



</head>

<body style="font-family:Tahoma;">



	<?php
	date_default_timezone_set("UTC");
	include '../SEA/sea_dbconn.php';
	include '../route.php';
	//include '../report_rtf.php';
	include '../mpdf/mpdf.php';


	$simbol = array('\r\n', '<br>', '<br />', '<br />', '<br />', '<br />', '<BR />');
	$symb = array('<br>', '<br >', '<br />', '<br  />', '<BR />', '<BR  />');

	date_default_timezone_set("UTC");

	$date_now_1 = date('dHi');
	$date_now_2 = date('M y');
	$date_now = mb_strtoupper($date_now_1 . " UTC " . $date_now_2);

	$date_now_db = date('Y-m-d H:i:s');
	$time_1 = strtotime("-1 day");
	$time1 = strtotime("+1 day");
	$date1 = date("d.m.Y", $time1);






	if (empty($_POST['run']) and empty($_POST['run_check']) and empty($_POST['run_report'])) {

		//Вычисление нового номера Навтекса для предупреждений
		$query_warning = mysql_query("SELECT SQL_NO_CACHE * FROM `sea` WHERE `type_number` like 'OB%' ORDER BY `id` DESC LIMIT 1");

		$result_warning = mysql_fetch_array($query_warning);
		$internal_number = $result_warning['internal_number'];
		if ((substr($result_warning['type_number'], 2) == '99') or !$result_warning) {
			$type_number_warning_count_new = '01';
		} else {
			$type_number_warning_count_new = sprintf('%02d', substr($result_warning['type_number'], 2) + 2);
		}
		$type_number_warning_new = "OB" . $type_number_warning_count_new;

		///////////////////////////////////////////////

		//Вычисление нового номера Навтекса для прогноза
		$query_info = mysql_query("SELECT SQL_NO_CACHE * FROM `sea` WHERE `type_number` like 'OE%' ORDER BY `id` DESC LIMIT 1");

		$result_info = mysql_fetch_array($query_info);
		if ((substr($result_info['type_number'], 2) == '99') or ($result_info == false)) {
			$type_number_info_count_new = '01';
		} else {
			$type_number_info_count_new = sprintf('%02d', substr($result_info['type_number'], 2) + 2);
		}
		$type_number_info_new = "OE" . $type_number_info_count_new;

		/////////////////////////////////////////////////

		echo "<form onsubmit='return checkForm(this)' action='' method=POST>";



		echo "<table align=center style= 'width: 900px;'><caption>Формирование оповещения Навтекс</caption>";

		//$text=nl2br($f['text'], false);
		//$text=str_replace($symb, '', $text);
		//$text=htmlspecialchars($text);
		//$text=strip_tags($text);
		//$title=str_replace("br", '', $title);
		//$text=nl2br($text); 


		////////////////////////////



		echo "<tr><td colspan='2'><label>
<input type='radio' name='radio' id='radio_info' value='info' onclick='hideFields_info(false);hideFields_warning(true);'> <b>Прогноз</b></label>
</td>	<td colspan='2'><label>	
<input type='radio' name='radio' id='radio_warning' value='warning' onclick='hideFields_info(true);hideFields_warning(false);'> <b>Предупреждение</b></label></td></tr>";


		echo "

<tr align='left'><td colspan='4' align='left'><div id='warning'>


<br>
<br>
<label>
<input type='radio' name='radio_cancel' value='cancel_last_no' onclick='hideFields_cancel(true);' checked>
<font size='4' color='#000080' face='Calibri'> <b>Без отмены предыдущего </b></font></label>


<label>
<input type='radio' name='radio_cancel' value='cancel_last' onclick='hideFields_cancel(false)'> 
<font size='4' color='#FF0000' face='Calibri'><b>Отмена предыдущего</b></font></label>
<div id='cancel_last'>
<br><font size='4' color='#FF0000' face='Calibri'> Номер предыдущего предупреждения<input type=text style= 'background-color: #8B0000; color: #FFFFE0;' name='org_number_warning_cancel' size=20 value='$internal_number' readonly></font>
</div>
<br>
<br><br>
<br>

<H4><i>Пояснение к оповещению (русский язык)
<br><textarea name='commentRus_warning' cols='60' rows='6'></textarea></i></H4>

<br><H5>Тип/Номер оповещения <input type=text name='type_number_warning' value='$type_number_warning_new' readonly></H5>

<br><H5>Дата/Время оповещения <input type=text name='date_create' value='$date_now' readonly></H5>
<H6> *при передачи сообщения время будет скорректировано на текущее </H6>

<br><H5>Название прогностической организации <input type=text name='org_name_warning' id='org_name_warning' size=52 value='ISSUED BY ROSHYDROMET ROSTOV-ON-DON MET OFFICE' ></H5>




<br>
<br><H5>Внутренний номер <input type=text name='org_number_warning' id='org_number_warning' size=20 value='WARNING NR ' ></H5>
<p id='err_org_number_warning' style=color:red;></p>


<br><H5>Период действия предупреждения</H3>
<input type=text name='infoperiod_warning1' size=8 readonly value='VALID FM '>
<input type=text name='infoperiod_warning2' id='infoperiod_warning2' size=5 value='000000'>
<input type=text name='infoperiod_warning3' size=1 readonly value=' TO '>
<input type=text name='infoperiod_warning4' id='infoperiod_warning4' size=5 value='000000'>
<input type=text name='infoperiod_warning5' size=3 readonly value=' UTC'>
<p id='err_infoperiod_warning' style=color:red;></p>



<br><H5>Описание явления</H5><textarea name='text_wrn_main' id='text_wrn_main' cols='60' rows='4'></textarea>
<p id='err_text_wrn_main' style=color:red;></p>

	</div> 
	
	<div id='info'>
<H4><i>Пояснение к оповещению (русский язык)<br><textarea name='commentRus_info' cols='60' rows='6'></textarea></i></H4>
<br><H5>Тип/Номер оповещения <input type=text name='type_number_info' value=$type_number_info_new readonly ></H3>

<br><H5>Дата/Время оповещения <input type=text name='date_create' value='$date_now' readonly ></H3>
<H6> *при передачи сообщения будет скорректировано на текущее </H6>

<br><H5>Название прогностической организации <input type=text name='org_name' id='org_name' size=52 value='ISSUED BY ROSHYDROMET ROSTOV-ON-DON MET OFFICE' ></H5>
<p id='err_org_name' style=color:red;></p>";

		//<br><H3>Наличие предупреждения <input type=text name='org_number_info' size=20 value='WARNING NR ' id='org_number_info'></H3>
		//<p id='err_org_number_info' style=color:red;></p>

		echo "
<br><H5>Наличие предупреждения </H3><textarea name='infowarning' id='infowarning' cols='60' rows='2'></textarea>
<p id='err_infowarning' style=color:red;></p>

<br><H5>Часть 1 - синоптическая ситуация </H3><textarea name='text_part1' id='text_part1' cols='60' rows='4'>SYNOPSIS:</textarea>
<p id='err_text_part1' style=color:red;></p>

<br><H5>Часть 2 - период действия прогноза</H3>
<input type=text name='infoperiod1' size=26 readonly value='WEATHER FORECAST VALID FM '>
<input type=text name='infoperiod2' id='infoperiod2' size=5 value='000000'>
<input type=text name='infoperiod3' size=1 readonly value=' TO '>
<input type=text name='infoperiod4' id='infoperiod4' size=5 value='000000'>
<input type=text name='infoperiod5' size=30 readonly value=' UTC EASTERN PART OF AZOV SEA'>
<p id='err_infoperiod' style=color:red;></p>

<br><H5>Часть 3 - прогноз </H3><textarea name='text_part3' cols='60' id='text_part3' rows='4'></textarea>
<p id='err_text_part3' style=color:red;></p>

	</div></td></tr>";


		////////////
		////////////////////////


		echo "<tr><td colspan='2'><a class='btn-style4' href='../SEA/sea.php' > Отмена </a></td><td colspan='2'><input type='Submit' class='btn-style2' name='run_check' value='Далее'>
</td></tr>
</form></table>";
	}

	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	function cleanSpace($str)
	{
		$iq = 0;
		while ($str[strlen($str) - $iq] == ' ') {
			$str = substr($str, 0, -$iq);
			$iq++;
		}
		return $str;
	}


	if (!empty($_POST['run_check'])) {
		$radio = $_POST['radio'];
		$radio_cancel = $_POST['radio_cancel'];

		$cancel_text = "";
		$date_create = $_POST['date_create'];
		if ($radio == "warning") {
			if ($radio_cancel == 'cancel_last') {
				$org_number_warning_cancel = $_POST['org_number_warning_cancel'];
				$cancel_text = " ОТМЕНОЙ ПРЕДЫДУЩЕГО ПРЕДУПРЕЖДЕНИЯ";
			}
			$org_name_warning = $_POST['org_name_warning'];
			$org_name_warning = cleanSpace($org_name_warning);
			$type_number = $_POST['type_number_warning'];
			$commentRus = nl2br($_POST['commentRus_warning']);
			$org_number = $_POST['org_number_warning'];

			$org_number = cleanSpace($org_number);

			$infoperiod_warning1 = $_POST['infoperiod_warning1'];

			$infoperiod_warning2 = $_POST['infoperiod_warning2'];

			$infoperiod_warning3 = $_POST['infoperiod_warning3'];

			$infoperiod_warning4 = $_POST['infoperiod_warning4'];

			$infoperiod_warning5 = $_POST['infoperiod_warning5'];


			$infoperiod_warning = $infoperiod_warning1 . $infoperiod_warning2 . $infoperiod_warning3 . $infoperiod_warning4 . $infoperiod_warning5;


			$text_part2 = nl2br($_POST['text_wrn_main']);
			$text_part2 = cleanSpace($text_part2);

			$text_part3 = "";
		}
		if ($radio == "info") {
			$type_number = $_POST['type_number_info'];
			$commentRus = nl2br($_POST['commentRus_info']);
			$org_name = $_POST['org_name'];
			$org_name = cleanSpace($org_name);

			//	$org_number=$_POST['org_number_info'];
			//	$org_number=cleanSpace ($org_number);

			$text_part1 = nl2br($_POST['text_part1']);
			$text_part1 = cleanSpace($text_part1);

			$infoperiod1 = $_POST['infoperiod1'];

			$infoperiod2 = $_POST['infoperiod2'];

			$infoperiod3 = $_POST['infoperiod3'];

			$infoperiod4 = $_POST['infoperiod4'];

			$infoperiod5 = $_POST['infoperiod5'];


			$infoperiod = $infoperiod1 . $infoperiod2 . $infoperiod3 . $infoperiod4 . $infoperiod5;

			$text_part3 = nl2br($_POST['text_part3']);
			$text_part3 = cleanSpace($text_part3);
		}
		echo "<form onsubmit='return checkForm(this)' action='' method=POST>";
		echo "<table align=center style= 'width: 900px;'><caption>Формирование оповещения Навтекс</caption>";
		echo "<tr><td colspan='3'>
<H4>Будет сформировано оповещение $cancel_text:</H4>
</td></tr>
<tr><td colspan='3'> Пояснение: <br> $commentRus <br><br><br>
<input type='hidden' name='radio' value=" . $radio . " />
<input type='hidden' name='date_create' value='$date_create' />
<input type='hidden' name='org_number' value='$org_number' />
<input type='hidden' name='type_number' value='$type_number' />
<input type='hidden' name='commentRus' value='$commentRus' />
<input type='hidden' name='text_part1' value='$text_part1' />
<input type='hidden' name='text_part2' value='$text_part2' />
<input type='hidden' name='org_name' value='$org_name' />
<input type='hidden' name='org_name_warning' value='$org_name_warning' />
<input type='hidden' name='infoperiod' value='$infoperiod' />
<input type='hidden' name='org_number_warning_cancel' value='$org_number_warning_cancel' />
<input type='hidden' name='infoperiod_warning' value='$infoperiod_warning' />

<input type='hidden' name='text_part3' value='$text_part3' />
";

		if ($radio == "warning" and $radio_cancel == "cancel_last") {
			echo $text_full = "ZCZC $type_number<br>
$date_create<br>
$org_name_warning<br>
$org_number_warning_cancel IS CANCELLED<br>
$org_number<br>
$infoperiod_warning<br>
$text_part2<br>
NNNN";
		}
		if ($radio == "warning" and $radio_cancel == "cancel_last_no") {
			echo $text_full = "ZCZC $type_number<br>
$date_create<br>
$org_name_warning<br>
$org_number<br>
$infoperiod_warning<br>
$text_part2<br>
NNNN";
		}
		if ($radio == "info") {
			echo $text_full = "ZCZC $type_number<br>
$date_create <br>
$org_name<br>
$text_part1<br>
$infoperiod<br>
$text_part3<br>
NNNN";
		}
		echo "</td></tr>
<input type='hidden' name='text_full' value='$text_full' />
<tr><td colspan='2'><a class='btn-style4' href='../SEA/sea.php' > Отмена </a></td><td colspan='2'><input type='Submit' class='btn-style2' name='run_report' value='Сформировать оповещение'>
</td></tr>
</form></table>";
	}
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	if (!empty($_POST['run_report'])) {
		$time1 = strtotime("+1 day");
		$date1 = date('d M', $time1);
		$symb_html = array('&lt;');
		$symb = array('<br>', '<br >', '<br />', '<br  />', '<BR />', '<BR  />', 'br&gt;');


		$org_number_warning_cancel = $_POST['org_number_warning_cancel'];
		$text_full = $_POST['text_full'];
		$commentRus = $_POST['commentRus'];
		$org_number = $_POST['org_number'];
		$radio = $_POST['radio'];
		$date_create = $_POST['date_create'];
		$type_number = $_POST['type_number'];
		$org_name = $_POST['org_name'];
		$org_name_warning = $_POST['org_name_warning'];
		$infoperiod = $_POST['infoperiod'];

		$text_part1 = ($_POST['text_part1']);

		$text_part2 = ($_POST['text_part2']);

		$text_part3 = ($_POST['text_part3']);

		if ($radio == "warning") {
			$title = "Предупреждение <br>
	по восточной половине Азовского моря <br>
	(20441, 20442, 20445 подрайоны) <br>
	от 21:00 " . date('d M') . " до 21:00 " . $date1;
		}
		if ($radio == "info") {
			$title = "Прогноз погоды и состояния моря <br>
	по восточной половине Азовского моря <br>
	(20441, 20442, 20445 подрайоны) <br>
	от 21:00 " . date('d M') . " до 21:00 " . $date1;
		}

		$commentRus = mb_convert_encoding($commentRus, 'CP1251');
		$number_pdf = mb_convert_encoding($org_number, 'CP1251');
		$title = mb_convert_encoding($title, 'CP1251');
		//echo $number_pdf;

		$login = $_SESSION['login'];



		if (empty($radio)) {
			echo ("<p><H2> Вы не заполнили информацию</H2></p> <br><br><a style= 'color: #000080; text-decoration:underline;' href='../SEA/sea_add.php'>Назад</a>");
		} else {

			$date_now_file = date('dmY');
			$date = mb_convert_encoding($date_now_file, 'CP1251');


			$simbol_2 = array('<br />');
			// $simbol_2 = array('\r\n', '<br>', '<br />', '<br />', '<br />', '<br />', '<BR />');   


			//$text_pdf0= htmlentities($text_pdf);
			//echo $text_pdf0;

			$editor_post_pdf = mb_convert_encoding($editor_post_pdf, 'CP1251');
			$editor_name_pdf = mb_convert_encoding($editor_name_pdf, 'CP1251');

			//  $text=str_replace($simbol, "\line\t", $text);
			////////////////////////////
			setlocale(LC_ALL, 'ru_RU.cp1251');

			$simbol0 = array('<br />', '<br>', '\LINE', '\line', '\r\n', '\r', '\n');

			/*
$text_full=str_replace('<br /><br />', '<br>', $text_full);
	

 bin2hex($text_full)."  ";
 substr_count($text_full, "\xc2\xa0");
 $text_full=preg_replace('!\s++!u', ' ', $text_full);
	
$text_full = str_replace('&amp;', '&', $text_full);
$text_full = str_replace('&nbsp;', ' ', $text_full);

$text_full = preg_replace('/\s+/', ' ', $text_full);
$text_full=trim($text_full);

$text_full = str_replace("	", " ", $text_full);
while( strpos($text_full,"  ")!==false){
	$text_full = str_replace("  ", " ", $text_full);
}
	//$text_wrn_area=cleanSpace ($text_wrn_area);
	
 $text_full=preg_replace('/^ +| +$|( ) +/m', '$1', $text_full);
 strlen($text_full)."<br>";
	*/






			///////////////////////////////////////////////////// DB insert
			$login_user = $_SESSION['login'];
			if (empty($org_number_warning_cancel)) {
				$result_insert = "INSERT INTO  `sea` (`type_number`, `date_message`, `internal_number`, `org_name`, `text_user`, `text1`, `text2`, `text3`, `text_full`, `closed`, `date_send`, `previous_message`)
 VALUES ('$type_number', '$date_create', '$org_number', '$org_name', '$comment', '$text_part1', '$text_part2', '$text_part3', '$text_full', '0', '0', '0')";
			} else {
				$result_insert = "INSERT INTO  `sea` (`type_number`, `date_message`, `internal_number`, `org_name`, `text_user`, `text1`, `text2`, `text3`, `text_full`, `closed`, `date_send`, `previous_message`)
 VALUES ('$type_number', '$date_create', '$org_number', '$org_name', '$comment', '$text_part1', '$text_part2', '$text_part3', '$text_full', '0', '0', 'org_number_warning_cancel')";
			}
			mysql_query($result_insert);
			$id_last = mysql_insert_id($link_sea);

			///////////////////////////////////////////////////////

			$mpdf = new mPDF('', 'A4', '', '', 20, 10, 20);




			$receiver_pdf = mb_convert_encoding($receiver, 'CP1251');
			$receiver_pdf = str_replace($simbol0, '<br>', $receiver);


			$str_array = array('\r\n', '\n\r', '\r', '\n', '<br>');

			$name = str_replace($str_array, "\r\n", $name);

			$pos = strpos($name, "\r\n");
			//		echo $pos;
			//		$name=file_name_funct($name);

			$name = substr($name, $pos);
			$name = trim($name);

			$symbol = array('/', '|', '\\', ' ');
			$type_number = str_replace($symbol, "-", $type_number);


			if (!file_exists($dir . 'sea/NAVTEX/' . date('Y'))) {
				mkdir($dir . 'sea/NAVTEX/' . date('Y'));
			}
			if (!file_exists($dir . 'sea/NAVTEX/' . date('Y') . '/' . date('m'))) {
				mkdir($dir . 'sea/NAVTEX/' . date('Y') . '/' . date('m'));
			}
			if (!file_exists($dir . 'sea/NAVTEX/' . date('Y') . '/' . date('m') . '/' . date('d'))) {
				mkdir($dir . 'sea/NAVTEX/' . date('Y') . '/' . date('m') . '/' . date('d'));
			}
			if (!file_exists($dir . 'sea/NAVTEX/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $type_number)) {
				mkdir($dir . 'sea/NAVTEX/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $type_number);
			}

			/* 09.04.22 temporary
include '../SEA/sea_report_PDF.php';
$output="Output";
	
$mpdf->$output($dir.'sea/NAVTEX/'.date('Y').'/'.date('m').'/'.date('d').'/'.$type_number.'/'.$type_number.'_'.$id_last.'_'.date('Y-m-d').'.pdf', 'F');
*/
			echo '<H3> Сформирован документ Навтекс</H3><br>
' . $dir . 'sea/NAVTEX/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $type_number . '/' . $type_number . '_' . $id_last . '_' . date('Y-m-d') . '.pdf <br><br>';
			//}



			//$login_user=$_SESSION['login'];	 
			//	$result_insert="INSERT INTO  `nmu` (date,  text, confirm, user, number, send, send_time, status, status_time) VALUES ('$date_now_db','$text_end', '$radio', '$login_user', '$number_rtf', '0', 'Empty', 'active', '$date_now_db')";
			//	mysql_query($result_insert);

			echo (" <br><br><a class='btn-style2' href='../SEA/sea.php'>Раздел Навтекс</a>");
		}

		////////////// Запись в report_log
		$login_user = $_SESSION['login'];
		$ip = $_SERVER['REMOTE_ADDR'];
		$data_log = date('Y-m-d H:i:s');
		$res_text = 'Под учетной записью ' . $login_user . ' Сформировано оповещение Навтекс. Файл сохранен в директории ' . $dir . 'sea/NAVTEX/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $type_number . '/' . $type_number . '_' . $id_last . '_' . date('Y-m-d') . '.pdf. <br> Текст оповещения: '
			. $text_full . ' <br> Номер оповещения: ' . $org_number;
		$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('$id_last','$res_text', '$login_user', '$ip', '$data_log')";
		mysql_query($result_log);
	}

	?>

	<script type='text/javascript'>
		document.getElementById('warning').style.display = 'none';

		function hideFields_warning(hide) {
			document.getElementById('warning').style.display = hide ? 'none' : 'block';
		}

		document.getElementById('info').style.display = 'none';

		function hideFields_info(hide) {
			document.getElementById('info').style.display = hide ? 'none' : 'block';
		}

		document.getElementById('cancel_last').style.display = 'none';

		function hideFields_cancel(hide) {
			document.getElementById('cancel_last').style.display = hide ? 'none' : 'block';
		}
		document.getElementById('cancel_last_no').style.display = 'none';

		function hideFields_cancel_no(hide) {
			document.getElementById('cancel_last_no').style.display = hide ? 'none' : 'block';
		}
	</script>


	<script type="text/javascript">
		$("input[type='checkbox']").change(function() {
			$("input[id='" + $(this).val() + "'][type='checkbox']").prop("checked", $(this).prop("checked"));
		});
	</script>

	<script type="text/javascript">
		$("input[value='<?PHP $js_change_test5 ?>'][type='checkbox']").<?PHP $js_change ?>(function() {
			$("input[id='test5'][type='checkbox']").prop("checked", $(this).prop("checked"));
		});
	</script>



	<script type='text/javascript'>
		document.getElementById('confirm_frue').style.display = 'none';

		function confirm_frue(hide) {
			document.getElementById('confirm_frue').style.display = hide ? 'none' : 'block';
		}
	</script>

	<script type='text/javascript'>
		document.getElementById('confirm_false').style.display = 'none';

		function confirm_false(hide) {
			document.getElementById('confirm_false').style.display = hide ? 'none' : 'block';
		}
	</script>

	<script language="JavaScript" type="text/JavaScript">
		function selectall(source) {
  checkboxes = document.getElementsByName('contacts[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>



	<script type="text/javascript">
		function checkForm(form) {
			let regexp = /[а-яА-ЯЁё]/;

			var org_number_warning = document.getElementById('org_number_warning').value;
			//	var text_wrn_area=document.getElementById('text_wrn_area').value;
			var text_wrn_main = document.getElementById('text_wrn_main').value;

			var org_name = document.getElementById('org_name').value;
			//	var org_number_info=document.getElementById('org_number_info').value;
			var text_part1 = document.getElementById('text_part1').value;
			//	var text_part2=document.getElementById('text_part2').value;
			var text_part3 = document.getElementById('text_part3').value;

			var radio_info = document.getElementById('radio_info').checked;
			var radio_warning = document.getElementById('radio_warning').checked;

			if (radio_info == true) {
				var infoperiod2 = document.getElementById('infoperiod2').value;
				if (isNaN(infoperiod2) || infoperiod2.length != 6 || infoperiod2 == 000000) {
					document.getElementById('err_infoperiod').innerHTML = 'Некорректный период начала';
					window.alert("Обнаружен некорректный символ");
					return false;
				};
				var infoperiod4 = document.getElementById('infoperiod4').value;
				if (isNaN(infoperiod4) || infoperiod4.length != 6 || infoperiod4 == 000000) {
					document.getElementById('err_infoperiod').innerHTML = 'Некорректный период окончания';
					window.alert("Обнаружен некорректный символ");
					return false;
				};
			};

			if (radio_warning == true) {
				var infoperiod_warning2 = document.getElementById('infoperiod_warning2').value;
				if (isNaN(infoperiod_warning2) || infoperiod_warning2.length != 6 || infoperiod_warning2 == 000000) {
					document.getElementById('err_infoperiod_warning').innerHTML = 'Некорректный период начала';
					window.alert("Обнаружен некорректный символ");
					return false;
				};
				var infoperiod_warning4 = document.getElementById('infoperiod_warning4').value;
				if (isNaN(infoperiod_warning4) || infoperiod_warning4.length != 6 || infoperiod_warning4 == 000000) {
					document.getElementById('err_infoperiod_warning').innerHTML = 'Некорректный период окончания';
					window.alert("Обнаружен некорректный символ");
					return false;
				};
			};

			if (org_number_warning.match(regexp)) {
				document.getElementById('err_org_number_warning').innerHTML = 'введен символ кириллицы';
				window.alert("Обнаружен некорректный символ");
				document.getElementById('org_number_warning').focus();
				return false;
			};
			/*	if(text_wrn_area.match(regexp)) {
        document.getElementById('err_text_wrn_area').innerHTML='введен символ кириллицы';
		window.alert("Обнаружен некорректный символ");
		 document.getElementById('text_wrn_area').focus();
        return false;
    };*/
			if (text_wrn_main.match(regexp)) {
				document.getElementById('err_text_wrn_main').innerHTML = 'введен символ кириллицы';
				window.alert("Обнаружен некорректный символ");
				document.getElementById('text_wrn_main').focus();
				return false;
			};
			if (org_name.match(regexp)) {
				document.getElementById('err_org_name').innerHTML = 'введен символ кириллицы';
				window.alert("Обнаружен некорректный символ");
				document.getElementById('org_name').focus();
				return false;
			};
			/*	if(org_number_info.match(regexp)) {
        document.getElementById('err_org_number_info').innerHTML='введен символ кириллицы';
		window.alert("Обнаружен некорректный символ");
		 document.getElementById('org_number_info').focus();
        return false;
    };*/
			if (text_part1.match(regexp)) {
				document.getElementById('err_text_part1').innerHTML = 'введен символ кириллицы';
				window.alert("Обнаружен некорректный символ");
				document.getElementById('text_part1').focus();
				return false;
			};
			/*		if(text_part2.match(regexp)) {
        document.getElementById('err_text_part2').innerHTML='введен символ кириллицы';
		window.alert("Обнаружен некорректный символ");
		 document.getElementById('text_part2').focus();
        return false;
    };*/
			if (text_part3.match(regexp)) {
				document.getElementById('err_text_part3').innerHTML = 'введен символ кириллицы';
				window.alert("Обнаружен некорректный символ");
				document.getElementById('text_part3').focus();
				return false;
			};


			return true;
		};
	</script>