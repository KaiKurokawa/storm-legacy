<?php
header('Cache-Control: no cache'); //no cache
session_cache_limiter('private_no_expire'); // works
session_start();
if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
//date_default_timezone_set("UTC");
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');
echo "<html><head><title>Отправка email</title><link rel=stylesheet href=style.css></head></html>";
?>


<?php
$date = date('Y-m-d H:i');
include 'route.php';
include 'dbconn.php';
date_default_timezone_set('Europe/Moscow');

//$mail_list_ASPD="admin@rostugms.mecom.ru";
$mail_list_ASPD = "k.tolstor@yandex.ru";


$dateFormat = "Y-m-d H:i";
$chk_dir = $_POST['chk_dir'];
$areaMOS = $_POST['areaMOS'];


if (!empty($_POST['report'])) {
	$id_report = $_POST['id_report'];
	$mail_str = $_POST['mail_str'];
	$mail_strASPD = $_POST['mail_strASPD'];
	$mail_strMOS = $_POST['mail_strMOS'];
	echo "<table align='center' style= 'width: 80%; align: center; color: white; font-size: 7pt;'><br><H5>
<caption>Таблица сформированных писем</caption></H5><p>
<tr><td style= 'background: SteelBlue; '>Получатель</p></td><td style= 'background: SteelBlue; height: 10px;'>Время формирования рассылки</td><td style= 'background: SteelBlue; height: 10px;'>Отправленный файл</td>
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
			$fail_log = $fail_log . $mail_str[$c] . "; ";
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
				$fail_log = $fail_log . $mail_str[$c] . "; ";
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
		unlink($filepath_rtf);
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
			<td style= 'background: #5D6D7E;'><b>$mail_list_ASPD</b></td></tr>";

			$reciver_log = $reciver_log . "Дежурный АСПД; ";
			$fail_log = $fail_log . $mail_strASPD[$c] . "; ";
			$mail_log = $mail_log . $mail_list_ASPD . "; ";

			//	echo "Письмо будет отправлено получателю: ".$mail_list."  Во вложении файл: ".$mail_str[$c]."<br><br>";
			////вызов функции отправки письма
			$to = $mail_list_ASPD;
			$filename = $mail_strASPD[$c];
			$file = $chk_dir . "/" . $mail_strASPD[$c];
			//echo $file;
			include 'mail54.php';
			//	unlink($file);



			if (!copy($filepath, $dir . "archive/" . $mail_strASPD[$c])) {
				//if (!copy($chk_dir."/".$mail_str[$c], $dir."archive/".$mail_str[$c])) {
				echo "не удалось скопировать $mail_strASPD[$c]...\n";
			}
			//if(file_exists($dir."archive/".$mail_str[$c])) {
			//	unlink($file);
			//echo $file."<br>";
			unlink($filepath);
			$filepath_rtf = str_replace('.pdf', '.rtf', $filepath);
			unlink($filepath_rtf);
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
			<td style= 'background: #5D6D7E;'><b>$mail_list_ASPD</b></td></tr>";

			$reciver_log = $reciver_log . "Дежурный АСПД; ";
			$fail_log = $fail_log . $mail_strMOS[$c] . "; ";
			$mail_log = $mail_log . $mail_list_ASPD . "; ";

			//	echo "Письмо будет отправлено получателю: ".$mail_list."  Во вложении файл: ".$mail_str[$c]."<br><br>";
			////вызов функции отправки письма
			$to = $mail_list_ASPD;
			$filename = $mail_strMOS[$c];
			$file = $areaMOS . $mail_strMOS[$c];
			//echo $file;
			//				echo $filename;
			include 'mail54.php';
			//	unlink($file);



			if (!copy($filepath, $dir . "archive/" . $mail_strMOS[$c])) {
				//if (!copy($chk_dir."/".$mail_str[$c], $dir."archive/".$mail_str[$c])) {
				echo "не удалось скопировать $mail_strASPD[$c]...\n";
			}
			//if(file_exists($dir."archive/".$mail_str[$c])) {
			//	unlink($file);
			//echo $file."<br>";
			unlink($filepath);
			$filepath_rtf = str_replace('.pdf', '.rtf', $filepath);
			unlink($filepath_rtf);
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
	$res_text = "Под учетной записью " . $login_user . " Отправлена рассылка получателям " . $reciver_log . "<br>. Отправлены файлы " . $fail_log . "
				<br> По следующим почтовым адресам: " . $mail_log;
	$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
	mysql_query($result_log);
}
?>


