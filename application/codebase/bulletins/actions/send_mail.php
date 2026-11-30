<?php
require_once __DIR__ . "/../../common/bootstrap.php";
 // works

if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /common/pages/login.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=/data/static/styles/style.css');
echo "<html><head><title>Отправка email</title><link rel=stylesheet href=/data/static/styles/style.css></head></html>";
?>


<?php
$date = date('Y-m-d H:i');
require_once __DIR__ . "/../../common/paths.php";
require_once __DIR__ . "/../../common/legacy_database.php";
useAppTimezone('local');

$mail_list_ASPD = appConfig('aspd', 'outgoing_email');
require_once __DIR__ . "/../helpers/outgoing_mail.php";
validateOutgoingMailRequest($_POST, $dir);



$dateFormat = "Y-m-d H:i";
$chk_dir = $_POST['chk_dir'];
$areaMOS = $_POST['areaMOS'];


if (!empty($_POST['mail_send'])) {
	$chk_dir = $_POST['chk_dir'];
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
			//вызов функции отправки письма
			$to = $mail_list;
			$filename = $mail_str[$c];
			$file = rtrim($chk_dir, '/\\') . '/' . $mail_str[$c];
			include __DIR__ . "/../helpers/mail_attachment.php";

		} else {
			$mail_array = explode(";", $mail_list);
			for ($x = 0; $x < count($mail_array); $x++) {
				$mail_array[$x] = str_replace($symbol, '', $mail_array[$x]);
				$mail_array[$x] = trim($mail_array[$x]);
                if ($mail_array[$x] === '') continue;
				echo "<tr><td style= 'background: #5D6D7E;'><b>$result1[name]</b></td>
			<td style= 'background: #5D6D7E;'><b>$date</b></td>
			<td style= 'background: #5D6D7E;'><b>$mail_str[$c]</b></td>
			<td style= 'background: #5D6D7E;'><b>$result1[phone]</b></td>
			<td style= 'background: #5D6D7E;'><b>$mail_array[$x]</b></td></tr>";

				$reciver_log = $reciver_log . $result1[name] . "; ";
				$fail_log = $fail_log . $mail_str[$c] . "; ";
				$mail_log = $mail_log . $mail_array[$x] . "; ";

				//echo "Письмо будет отправлено получателю: ".$mail_array[$x]."  Во вложении файл: ".$mail_str[$c]."<br><br>";
				//вызов функции отправки письма
				$to = $mail_array[$x];
				$filename = $mail_str[$c];
				$file = rtrim($chk_dir, '/\\') . '/' . $mail_str[$c];
				include __DIR__ . "/../helpers/mail_attachment.php";
			}
		}
	}

    $protectedMailSources = array();
    foreach ((array) $mail_strASPD as $name) {
        $protectedMailSources[] = rtrim($chk_dir, '/\\') . '/' . $name;
    }
    foreach ((array) $mail_strMOS as $name) {
        $protectedMailSources[] = rtrim($areaMOS, '/\\') . '/' . $name;
    }
    completeOutgoingMailBatch(
        isset($mailCompletedRecipients) ? $mailCompletedRecipients : array(),
        $dir . $artifact_suffixes['archive'], $protectedMailSources
    );

	// АСПД и МОС используют общий SMTP-клиент и проверенный архив.
	foreach ((array) $mail_strASPD as $aspdFilename) {
		$aspdResult = sendAspdOutgoing($chk_dir, $aspdFilename, $dir . $artifact_suffixes['archive'], null, $dir_public . $artifact_suffixes['aspd']);
		$aspdStatus = $aspdResult[0] === 'accepted' ? 'Принято SMTP' : ($aspdResult[0] === 'unknown' ? 'Результат неизвестен; проверьте SMTP перед повтором' : 'Ошибка отправки');
		$aspdDisplay = htmlspecialchars($aspdFilename, ENT_QUOTES, 'UTF-8');
		$aspdDetail = htmlspecialchars($aspdStatus . ($aspdResult[1] !== '' ? ': ' . $aspdResult[1] : ''), ENT_QUOTES, 'UTF-8');
		echo "<tr><td>Дежурный АСПД</td><td>$date</td><td>$aspdDisplay</td><td>$aspdDetail</td><td>" . htmlspecialchars($mail_list_ASPD, ENT_QUOTES, 'UTF-8') . "</td></tr>";
		if ($aspdResult[0] === 'accepted') {
            completeAspdOutgoing($chk_dir, $aspdFilename,
                $dir . $artifact_suffixes['archive']);
			$reciver_log .= 'Дежурный АСПД; ';
			$fail_log .= $aspdFilename . '; ';
			$mail_log .= $mail_list_ASPD . '; ';
		} else {
			error_log('ASPD outgoing: ' . $aspdFilename . ': ' . $aspdStatus . ' ' . $aspdResult[1]);
		}
	}
	foreach ((array) $mail_strMOS as $aspdFilename) {
		$aspdResult = sendAspdOutgoing($areaMOS, $aspdFilename, $dir . $artifact_suffixes['archive'], null, $dir_public . $artifact_suffixes['aspd']);
		$aspdStatus = $aspdResult[0] === 'accepted' ? 'Принято SMTP' : ($aspdResult[0] === 'unknown' ? 'Результат неизвестен; проверьте SMTP перед повтором' : 'Ошибка отправки');
		$aspdDisplay = htmlspecialchars($aspdFilename, ENT_QUOTES, 'UTF-8');
		$aspdDetail = htmlspecialchars($aspdStatus . ($aspdResult[1] !== '' ? ': ' . $aspdResult[1] : ''), ENT_QUOTES, 'UTF-8');
		echo "<tr><td>Дежурный АСПД</td><td>$date</td><td>$aspdDisplay</td><td>$aspdDetail</td><td>" . htmlspecialchars($mail_list_ASPD, ENT_QUOTES, 'UTF-8') . "</td></tr>";
		if ($aspdResult[0] === 'accepted') {
            completeAspdOutgoing($areaMOS, $aspdFilename,
                $dir . $artifact_suffixes['archive']);
			$reciver_log .= 'Дежурный АСПД; ';
			$fail_log .= $aspdFilename . '; ';
			$mail_log .= $mail_list_ASPD . '; ';
		} else {
			error_log('ASPD outgoing: ' . $aspdFilename . ': ' . $aspdStatus . ' ' . $aspdResult[1]);
		}
	}


	echo "</table><br>";
	echo "<table align='center' style= 'width: 40%; align: center; background: #f5f5f5'><tr><td><a align=center class='btn-style4' href='/bulletins/pages/warning.php' style= 'float: center;'>Опасные явления</a></td><td>
<form style= 'float: center;'><input type='button' class='btn-style4' value='Печать страницы' onClick='window.print()' style= 'float: center;'></form></td></tr></table>";

	$login_user = $_SESSION['login'];
	$ip = $_SERVER['REMOTE_ADDR'];
	$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
	$res_text = "Под учетной записью " . $login_user . " Отправлена рассылка получателям " . $reciver_log . "<br>. Отправлены файлы " . $fail_log . "
				<br> По следующим почтовым адресам: " . $mail_log;
	$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
	mysql_query($result_log);
}
?>


