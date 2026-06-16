<?php
header('Cache-Control: no cache'); //no cache
session_cache_limiter('private_no_expire'); // works
session_start();
if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
date_default_timezone_set('Europe/Moscow');
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');
echo "<html><head><title>Отправка email</title><link rel=stylesheet href=style.css></head></html>";
?>

<script language="JavaScript" type="text/JavaScript">
	function selectall(source) {
  checkboxes = document.getElementsByName('file[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>

<script language="JavaScript" type="text/JavaScript">
	function selectallASPD(source) {
  checkboxes = document.getElementsByName('fileASPD[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
<script language="JavaScript" type="text/JavaScript">
	function selectallMOS(source) {
  checkboxes = document.getElementsByName('fileMOS[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>


<?php
$date = date('Y-m-d H:i');
include 'route.php';
include 'dbconn.php';
//date_default_timezone_set("UTC");

$mail_list_ASPD = "Копирование по сети";
//$mail_list_ASPD="admin@rostugms.mecom.ru";
//$mail_list_ASPD="k.tolstor@yandex.ru";



$dateFormat = "Y-m-d H:i";
$chk_dir = $_POST['chk_dir'];
$areaMOS = $_POST['areaMOS'];

if (!empty($_POST['mail_edit'])) {
	$mtime = filemtime($f);


	$chk_dir = $_POST['chk_dir'];
	echo "<p><H2 align=center>Выберите файлы для отправки</H2></p> <br>";


	echo "<form style= 'font-size: 11px; border-radius: 0px; text-align: center; padding-left: 5%; padding-right: 5%;' action='mail_edit.php' method=POST>";

	/*
$f = scandir($dir.$chk_dir);
$count_files=count(scandir($dir.$chk_dir)) - 2; 
echo "<table align='center' style= 'width: 70%; align: left; color: white; font-size: 8pt; padding: 2px;'><br><H5>
<caption>Список файлов $chk_dir</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 60%; height: 10px;'>Имя файла</p></td><td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px;'>Размер</td></tr>";
echo "<tr><td colspan='3' style= 'background: #5D6D7E;'><label><input type='checkbox' onClick='selectall(this)'/><b>ОТМЕТИТЬ ВСЕ </b></label></td></tr>"; 
foreach ($f as $file){

    if(preg_match('/\.(pdf)/', $file)){
 $id_array=explode("_", $file);
 $id=end($id_array);
 $id=explode(".",$id);
 $id=$id[0];
		$fl=$dir.$chk_dir."/".$file;
		$size_mb=intval(filesize($fl)/1024);
		echo "<tr><td style= 'background: #5D6D7E; height: 10px;'><input type='checkbox' name='id[]' value=".$id."><label>$file.$id</label></td><td style= 'background: #5D6D7E; height: 10px;'>".date($dateFormat, filemtime($fl))."</td><td style= 'background: #5D6D7E; height: 10px;'>".$size_mb." КБ</td></tr>";
		

}


    }
	
echo "</table>";	
*/
	//////////////////////////////////////////////////////////////////////////////////////
	if ((count(glob($chk_dir . "/*"))) > 0) {
		echo "<table align='center' style= 'width: 70%; align: left; color: white; font-size: 8pt; padding: 2px;'><br><H5>
<caption>Список файлов $chk_dir</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 60%; height: 10px;'>Имя файла</p></td><td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px;'>Размер</td></tr>";
		echo "<tr><td colspan='3' style= 'background: #5D6D7E;'><label><input type='checkbox' checked='checked' onClick='selectall(this)'/><b>ОТМЕТИТЬ ВСЕ </b></label></td></tr>";
		$f = scandir($chk_dir);
		foreach ($f as $file) {
			// 17032025 в регулярное выражение жестко закреплены получатели для отправки RTF фалойв if(preg_match('/\.(pdf)/', $file)){

			if (preg_match('/^(?!.*_(281|282|283|284|list)\.pdf$).*\.pdf$|.*_(281|282|283|284)\.rtf$/', $file)) {
				$id_array = explode("_", $file);
				$id = end($id_array);
				$id = explode(".", $id);
				$id = $id[0];
				$fl = $chk_dir . "/" . $file;
				$size_mb = intval(filesize($fl) / 1024);
				$grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'><label><input type='checkbox' checked='checked' name='file[]' value=" . $file . ">" . $file . "</td><td style= 'background: #5D6D7E; height: 10px;'><i> " . date($dateFormat, filemtime($fl)) . "</td><td style= 'background: #5D6D7E; height: 10px;'>" . $size_mb . " КБ</td></tr>";
				//  $grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'><label><input type='checkbox' checked='checked' name='id[]' value=".$id.">".$file."</td><td style= 'background: #5D6D7E; height: 10px;'><i> ".date($dateFormat, filemtime($fl))."</td><td style= 'background: #5D6D7E; height: 10px;'>".$size_mb." КБ</td></tr>";

			}
		}

		$grupa .= "</td></tr></select>";
		echo $grupa;
		echo "</table>";
	}
	///////////////////////////////////////////////////////////////////////////////////////	
	//////////////////////////////////////////////////////////////////////////////////////
	if ((count(glob($chk_dir . "/*"))) > 0) {
		echo "<table align='center' style= 'width: 70%; align: left; color: white; font-size: 8pt; padding: 2px;'><br><H5>
<caption>Список файлов для оповещения контактов с помощью АСПД</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 60%; height: 10px;'>Имя файла</p></td><td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px;'>Размер</td></tr>";
		echo "<tr><td colspan='3' style= 'background: #2E8D7E;'><label><input type='checkbox' checked='checked' onClick='selectallASPD(this)'/><b>ОТМЕТИТЬ ВСЕ </b></label></td></tr>";
		$fASPD = scandir($chk_dir);
		foreach ($fASPD as $fileASPD) {
			if (preg_match('/(_ASPD_)/', $fileASPD)) {
				$id_array = explode("_", $fileASPD);
				$id = end($id_array);
				$id = explode(".", $id);
				$id = $id[0];
				$fl = $chk_dir . "/" . $fileASPD;
				$size_mb = intval(filesize($fl) / 1024);
				$grupaASPD .= "<tr><td style= 'background: #2E8D7E; height: 10px;'><label><input type='checkbox' checked='checked' name='fileASPD[]' value=" . $fileASPD . ">" . $fileASPD . "</td><td style= 'background: #2E8D7E; height: 10px;'><i> " . date($dateFormat, filemtime($fl)) . "</td><td style= 'background: #2E8D7E; height: 10px;'>" . $size_mb . " КБ</td></tr>";
			}
		}

		$grupaASPD .= "</td></tr></select>";
		echo $grupaASPD;
		echo "</table>";
	}
	///////////////////////////////////////////////////////////////////////////////////////	
	//////////////////////////////////////////////////////////////////////////////////////
	if ((count(glob($areaMOS . "/*"))) > 0) {
		echo "<table align='center' style= 'width: 70%; align: left; color: white; font-size: 8pt; padding: 2px;'>
<caption style= ' align: left; font-size: 10pt; padding: 2px;'>Список файлов для оповещения МОС</caption>
<tr><td style= 'background: SteelBlue; width: 60%; height: 10px;'>Имя файла</td><td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px;'>Размер</td></tr>";
		echo "<tr><td colspan='3' style= 'background: #7E8E7E;'><label><input type='checkbox' checked='checked' onClick='selectallMOS(this)'/><b>ОТМЕТИТЬ ВСЕ </b></label></td></tr>";
		$fMOS = scandir($areaMOS);
		foreach ($fMOS as $fileMOS) {
			if (preg_match('/(MOS_)/', $fileMOS)) {
				$id_array = explode("_", $fileMOS);
				$id = end($id_array);
				$id = explode(".", $id);
				$id = $id[0];
				$fl = $areaMOS . "/" . $fileMOS;
				$size_mb = intval(filesize($fl) / 1024);
				$grupaMOS .= "<tr><td style= 'background: #8E8D7E; height: 10px;'><label>
						<input type='checkbox' checked='checked' name='fileMOS[]' value=" . $fileMOS . ">" . $fileMOS . "</td>
						<td style= 'background: #8E8D7E; height: 10px;'><i> " . date($dateFormat, filemtime($fl)) . "</td>
						<td style= 'background: #8E8D7E; height: 10px;'>" . $size_mb . " КБ</td></tr>";
			}
		}

		$grupaMOS .= "</td></tr></select>";
		echo $grupaMOS;
		echo "</table>";
	}
	///////////////////////////////////////////////////////////////////////////////////////	

	echo "<br><br><a align=center class='btn-style4' href='/warning.php'>Назад</a>
<input type='hidden' name='chk_dir' value=" . $chk_dir . " />
<input type='hidden' name='areaMOS' value=" . $areaMOS . " />

<input align=center type='Submit' class='btn-style2' name='mail_ack' value='Далее'></form>";
}


if (!empty($_POST['mail_ack'])) {
	//$mail_list[]="";
	$file = $_POST['file'];
	$fileASPD = $_POST['fileASPD'];
	$fileMOS = $_POST['fileMOS'];
	//echo $fileASPD[0];
	for ($c = 0; $c < count($file); $c++) {
		//		echo $file[$c];
		$id_array = explode("_", $file[$c]);
		$id = end($id_array);
		$id = explode(".", $id);
		$id_arr[$c] = $id[0];
		//		echo $id_arr[$c];

		$query1 = mysql_query("SELECT * FROM  `contacts` where `id`=" . $id_arr[$c] . "");
		$result1 = mysql_fetch_array($query1);
		$mail_list[] = $result1['email'] . "==" . $file[$c];
	}

	$id_post = $id_arr;
	$chk_dir = $_POST['chk_dir'];
	//$id_post = $_POST['id'];



	/*
	$f = scandir($dir.$chk_dir);
	                foreach ($f as $file)
                {
						if(preg_match('/\.(pdf)/', $file)){
						$id_array=explode("_", $file);
						$id=end($id_array);
						$id=explode(".",$id);
						$id=$id[0];
						if ($id=$id_post){

						}
	
	for ($c=0; $c<count($mail_list); $c++){
	echo $mail_list[$c];
	}
}
				}
				*/
	echo "<form onsubmit='return checkForm(this)' style= 'font-size: 11px; border-radius: 0px; text-align: center; padding-left: 5%; padding-right: 5%;' action='mail_edit.php' method=POST>";
	echo "<table align='center' style= 'width: 60%; align: left; color: white; font-size: 8pt; padding: 2px;'><br><H5>
<caption>Будет произведена рассылка следующим получателям:</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 35%; height: 10px;'>Адрес эл.почты</p></td><td style= 'background: SteelBlue; height: 10px;'>Имя файла</td></tr>";


	for ($c = 0; $c < count($mail_list); $c++) {

		$mail_str = $mail_list[$c];
		$mail_str = explode("==", $mail_str);

		echo "<tr><td style= 'background: #5D6D7E;'>$mail_str[0]</td><td style= 'background: #5D6D7E;'>$mail_str[1]</td></tr>
	<input type='hidden' name='mail_str[]' value=$mail_str[1] />";
	}


	for ($c = 0; $c < count($fileASPD); $c++) {

		$mail_strASPD = $fileASPD[$c];

		echo "<tr><td style= 'background: #2E8D7E;'>$mail_list_ASPD</td><td style= 'background: #2E8D7E;'>$mail_strASPD</td></tr>
	<input type='hidden' name='mail_strASPD[]' value=$mail_strASPD />";
	}

	//////////////////////////////
	for ($c = 0; $c < count($fileMOS); $c++) {
		$mail_strMOS = $fileMOS[$c];
		echo "<tr><td style= 'background: #2E8D7E;'>$mail_list_ASPD</td><td style= 'background: #2E8D7E;'>$mail_strMOS</td></tr>
	<input type='hidden' name='mail_strMOS[]' value=$mail_strMOS />";
	}
	//////////////////////////////


	echo "</table>";
	$string = serialize($mail_list);


	echo "<br><br> <a href='#' class='btn-style2' onclick='history.go(-2);return false;'>Назад</a>
<input type='hidden' name='chk_dir' value=" . $chk_dir . " />
<input type='hidden' name='areaMOS' value=" . $areaMOS . " />
<input type='hidden' name='id_post[]' value=" . $id_post . " />
<input align=center type='Submit' class='btn-style3' name='mail_send' value='Отправить'></form>";
	echo "";
}

if (!empty($_POST['mail_send'])) {
	$chk_dir = $_POST['chk_dir'];
	$mail_str = $_POST['mail_str'];
	$mail_strASPD = $_POST['mail_strASPD'];
	$mail_strMOS = $_POST['mail_strMOS'];
	echo "<table align='center' style= 'width: 80%; align: center; color: white; font-size: 7pt;'><br><H5>
<caption>Таблица сформированных писем</caption></H5><p>
<tr><td style= 'background: SteelBlue; '>Получатель</p></td><td style= 'background: SteelBlue; height: 10px;'>Время формирования рассылки МСК</td><td style= 'background: SteelBlue; height: 10px;'>Отправленный файл</td>
<td style= 'background: SteelBlue; height: 10px;'>Телефон</td>
<td style= 'background: SteelBlue; height: 10px;'>Email</td></tr>";

	$symbol = array('<br>', '<br />', '\r\n', '\r', '\n', ' ', '<br /><br />');

	for ($c = 0; $c < count($mail_str); $c++) {
		$id_array = explode("_", $mail_str[$c]);
		$id = end($id_array);
		$id = explode(".", $id);
		$id = $id[0];
		$query1 = mysql_query("SELECT * FROM  `contacts` where `id`=" . $id . "");
		$result1 = mysql_fetch_array($query1);
		$mail_list = $result1['email'];
		$mail_list = str_replace($symbol, '', $mail_list);
		$mail_list = trim($mail_list);
		//echo $mail_list;
		$pos = strpos($mail_list, ";");
		if ($pos === false) {

			echo "<tr><td style= 'background: #5D6D7E;'><b>$result1[name]</b></td>
			<td style= 'background: #5D6D7E;'><b>$date</b></td>
			<td style= 'background: #5D6D7E;'><b>$mail_str[$c]</b></td>
			<td style= 'background: #5D6D7E;'><b>$result1[phone]</b></td>
			<td style= 'background: #5D6D7E;'><b>$mail_list</b></td></tr>";

			$reciver_log = $reciver_log . $result1[name] . "; ";
			$filel_log = $filel_log . $mail_str[$c] . "; ";
			$mail_log = $mail_log . $mail_list . "; ";

			//	echo "Письмо будет отправлено получателю: ".$mail_list."  Во вложении файл: ".$mail_str[$c]."<br><br>";
			////вызов функции отправки письма
			$to = $mail_list;
			$filename = $mail_str[$c];
			$file = $chk_dir . "/" . $mail_str[$c];
			//echo $file;
			include 'mail54.php';
			//	unlink($file);

		} else {
			$mail_array = explode(";", $mail_list);
			for ($x = 0; $x < count($mail_array); $x++) {
				$mail_array[$x] = str_replace($symbol, '', $mail_array[$x]);
				$mail_array[$x] = trim($mail_array[$x]);
				echo "<tr><td style= 'background: #5D6D7E;'><b>$result1[name]</b></td>
			<td style= 'background: #5D6D7E;'><b>$date</b></td>
			<td style= 'background: #5D6D7E;'><b>$mail_str[$c]</b></td>
			<td style= 'background: #5D6D7E;'><b>$result1[phone]</b></td>
			<td style= 'background: #5D6D7E;'><b>$mail_array[$x]</b></td></tr>";

				$reciver_log = $reciver_log . $result1[name] . "; ";
				$filel_log = $filel_log . $mail_str[$c] . "; ";
				$mail_log = $mail_log . $mail_array[$x] . "; ";

				//echo "Письмо будет отправлено получателю: ".$mail_array[$x]."  Во вложении файл: ".$mail_str[$c]."<br><br>";
				////вызов функции отправки письма
				$to = $mail_array[$x];
				$filename = $mail_str[$c];
				$file = $chk_dir . "/" . $mail_str[$c];
				include 'mail54.php';
				//unlink($file);
			}
			//unlink($file);
		}
		if (!copy($filepath, $dir . "archive/" . $mail_str[$c])) {
			//if (!copy($chk_dir."/".$mail_str[$c], $dir."archive/".$mail_str[$c])) {
			echo "не удалось скопировать $mail_str[$c]...\n";
		}
		//if(file_exists($dir."archive/".$mail_str[$c])) {
		//	unlink($file);
		//echo $file."<br>";
		unlink($filepath);
		$filepath_rtf = str_replace('.pdf', '.rtf', $filepath);
		$filepath_pdf = str_replace('.rtf', '.pdf', $filepath);
		unlink($filepath_rtf);
		unlink($filepath_pdf);
		//}
		/*			
echo "<table align='center' style= 'width: 80%; align: center; color: white; font-size: 7pt;'>
<tr><td>";

ob_implicit_flush(true);
for($i=1; $i<=5; $i++){
echo "[".$i."]";
for($k = 0; $k < 40000; $k++) echo ' ';
sleep(10);
}
//		sleep(15);
echo "</td></tr></table>";
*/
	}

	///////////////////////////////////////////
	//ASPD
	if (count($mail_strASPD) > 0) {
		for ($c = 0; $c < count($mail_strASPD); $c++) {


			echo "<tr><td style= 'background: #5D6D7E;'><b>Дежурный АСПД</b></td>
			<td style= 'background: #5D6D7E;'><b>$date</b></td>
			<td style= 'background: #5D6D7E;'><b>$mail_strASPD[$c]</b></td>
			<td style= 'background: #5D6D7E;'><b>---</b></td>
			<td style= 'background: #5D6D7E;'><b>Копирование по сети</b></td></tr>";

			$reciver_log = $reciver_log . "Дежурный АСПД; ";
			$filel_log = $filel_log . $mail_strASPD[$c] . "; ";
			$mail_log = $mail_log . $mail_list_ASPD . "; ";

			//	echo "Письмо будет отправлено получателю: ".$mail_list."  Во вложении файл: ".$mail_str[$c]."<br><br>";
			////вызов функции отправки письма
			//	$to=$mail_list_ASPD;
			$filename = $mail_strASPD[$c];
			$file = $chk_dir . "/" . $mail_strASPD[$c];
			//echo $file;
			//	include 'mail54.php';
			//	unlink($file);


			$fileMove = $dir_public . 'aspd/today/' . $mail_strASPD[$c];
			if (!copy($file, $fileMove)) {
				//if (!copy($chk_dir."/".$mail_str[$c], $dir."archive/".$mail_str[$c])) {
				echo "не удалось скопировать $mail_strASPD[$c]...\n";
			}
			chmod($fileMove, 00777);
			chgrp($fileMove, "tc_upr");
			if (!copy($file, $dir . "archive/" . $mail_strASPD[$c])) {
				//if (!copy($chk_dir."/".$mail_str[$c], $dir."archive/".$mail_str[$c])) {
				echo "не удалось скопировать $mail_strASPD[$c]...\n";
			}
			//if(file_exists($dir."archive/".$mail_str[$c])) {
			//	unlink($file);
			//echo $file."<br>";
			unlink($file);
			//$filepath_rtf=str_replace('.pdf', '.rtf', $file);
			//unlink ( $filepath_rtf);
			//}

		}
	}
	//ASPD

	//MOS
	if (count($mail_strMOS) > 0) {
		for ($c = 0; $c < count($mail_strMOS); $c++) {


			echo "<tr><td style= 'background: #5D6D7E;'><b>Дежурный АСПД</b></td>
			<td style= 'background: #5D6D7E;'><b>$date</b></td>
			<td style= 'background: #5D6D7E;'><b>$mail_strMOS[$c]</b></td>
			<td style= 'background: #5D6D7E;'><b>---</b></td>
			<td style= 'background: #5D6D7E;'><b>Копирование по сети</b></td></tr>";

			$reciver_log = $reciver_log . "Дежурный АСПД; ";
			$filel_log = $filel_log . $mail_strMOS[$c] . "; ";
			$mail_log = $mail_log . $mail_list_ASPD . "; ";

			//	echo "Письмо будет отправлено получателю: ".$mail_list."  Во вложении файл: ".$mail_str[$c]."<br><br>";
			////вызов функции отправки письма
			//$to=$mail_list_ASPD;
			$filename = $mail_strMOS[$c];
			$file = $areaMOS . $mail_strMOS[$c];
			//	echo $file."<br>";
			//				echo $filename;
			//include 'mail54.php';
			//	unlink($file);

			$fileMove = $dir_public . 'aspd/today/' . $mail_strMOS[$c];


			if (!copy($file, $fileMove)) {
				//if (!copy($chk_dir."/".$mail_str[$c], $dir."archive/".$mail_str[$c])) {
				echo "не удалось скопировать " . $mail_strMOS[$c] . "...\n";
			}
			//echo $fileMove;			
			chmod($fileMove, 00777);
			chgrp($fileMove, "tc_upr");
			if (!copy($file, $dir . "archive/" . $mail_strMOS[$c])) {
				//if (!copy($chk_dir."/".$mail_str[$c], $dir."archive/".$mail_str[$c])) {
				echo "не удалось скопировать $mail_strMOS[$c]...\n";
			}
			//if(file_exists($dir."archive/".$mail_str[$c])) {
			//	unlink($file);
			//echo $file."<br>";
			unlink($file);
			//$filepath_rtf=str_replace('.pdf', '.rtf', $file);
			//unlink ( $filepath_rtf);
			//}

		}
	}
	//MOS

	////////////////////////////////////////////	


	echo "</table><br>";
	echo "<table align='center' style= 'width: 40%; align: center; background: #f5f5f5'><tr><td><a align=center class='btn-style4' href='/warning.php' style= 'float: center;'>Опасные явления</a></td><td>
<form style= 'float: center;'><input type='button' class='btn-style4' value='Печать страницы' onClick='window.print()' style= 'float: center;'></form></td></tr></table>";

	$login_user = $_SESSION['login'];
	$ip = $_SERVER['REMOTE_ADDR'];
	$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
	$res_text = "Под учетной записью " . $login_user . " Отправлена рассылка получателям " . $reciver_log . "<br>. Отправлены файлы " . $filel_log . "
				<br> По следующим почтовым адресам: " . $mail_log;
	$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
	mysql_query($result_log);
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