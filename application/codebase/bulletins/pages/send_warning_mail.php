<?php
require_once __DIR__ . "/../../common/bootstrap.php";
 // works

if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /common/pages/login.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
useAppTimezone('local');
require_once __DIR__ . '/../../common/helpers/document_files.php';
$utilityTitle = 'Подготовка рассылки';
$utilityBack = '/bulletins/pages/warning.php';
$utilityDescription = 'Выберите документы для отправки. Файлы не отмечаются автоматически.';
require __DIR__ . '/../../common/templates/utility_start.php';
if (empty($_POST) || (!empty($_POST['mail_edit']) && !documentDirectoryEntries(isset($_POST['chk_dir']) ? $_POST['chk_dir'] : '') && !documentDirectoryEntries(isset($_POST['areaMOS']) ? $_POST['areaMOS'] : ''))) {
    echo '<section class="empty-state"><h2>Файлы не найдены</h2><p>Сначала сформируйте документы в разделе, затем откройте подготовку рассылки.</p></section>';
    require __DIR__ . '/../../common/templates/utility_end.php';
    exit;
}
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
require_once __DIR__ . "/../../common/paths.php";
require_once __DIR__ . "/../../common/legacy_database.php";

$mail_list_ASPD = appConfig('aspd', 'outgoing_email');
require_once __DIR__ . "/../helpers/outgoing_mail.php";
validateOutgoingMailRequest($_POST, $dir);



$dateFormat = "Y-m-d H:i";
$chk_dir = $_POST['chk_dir'];
$areaMOS = $_POST['areaMOS'];

if (!empty($_POST['mail_edit'])) {



	$chk_dir = $_POST['chk_dir'];
	echo "<p><H2 align=center>Выберите файлы для отправки</H2></p> <br>";


	echo "<form style= 'font-size: 11px; border-radius: 0px; text-align: center; padding-left: 5%; padding-right: 5%;' action='/bulletins/pages/send_warning_mail.php' method=POST>";


	if ((count(glob($chk_dir . "/*"))) > 0) {
		echo "<table align='center' style= 'width: 70%; align: left; color: white; font-size: 8pt; padding: 2px;'><br><H5>
<caption>Список файлов $chk_dir</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 60%; height: 10px;'>Имя файла</p></td><td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px;'>Размер</td></tr>";
		echo "<tr><td colspan='3' style= 'background: #5D6D7E;'><label><input type='checkbox' onClick='selectall(this)'/><b>ОТМЕТИТЬ ВСЕ </b></label></td></tr>";
		$f = documentFileNames($chk_dir);
		foreach ($f as $file) {
			// 17032025 в регулярное выражение жестко закреплены получатели для отправки RTF фалойв if(preg_match('/\.(pdf)/', $file)){

			if (preg_match('/^(?!.*_(281|282|283|284|list)\.pdf$).*\.pdf$|.*_(281|282|283|284)\.rtf$/', $file)) {
				$id_array = explode("_", $file);
				$id = end($id_array);
				$id = explode(".", $id);
				$id = $id[0];
				$fl = $chk_dir . "/" . $file;
				$size_mb = intval(documentFileBytes($fl) / 1024);
				$grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'><label><input type='checkbox' name='file[]' value=" . $file . ">" . $file . "</td><td style= 'background: #5D6D7E; height: 10px;'><i> " . date($dateFormat, documentFileMtime($fl)) . "</td><td style= 'background: #5D6D7E; height: 10px;'>" . $size_mb . " КБ</td></tr>";

			}
		}

		$grupa .= "</td></tr></select>";
		echo $grupa;
		echo "</table>";
	}
	if ((count(glob($chk_dir . "/*"))) > 0) {
		echo "<table align='center' style= 'width: 70%; align: left; color: white; font-size: 8pt; padding: 2px;'><br><H5>
<caption>Список файлов для оповещения контактов с помощью АСПД</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 60%; height: 10px;'>Имя файла</p></td><td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px;'>Размер</td></tr>";
		echo "<tr><td colspan='3' style= 'background: #2E8D7E;'><label><input type='checkbox' onClick='selectallASPD(this)'/><b>ОТМЕТИТЬ ВСЕ </b></label></td></tr>";
		$fASPD = documentFileNames($chk_dir);
		foreach ($fASPD as $fileASPD) {
			if (preg_match('/(_ASPD_)/', $fileASPD) && preg_match('/\.rtf$/i', $fileASPD)) {
				$id_array = explode("_", $fileASPD);
				$id = end($id_array);
				$id = explode(".", $id);
				$id = $id[0];
				$fl = $chk_dir . "/" . $fileASPD;
				$size_mb = intval(documentFileBytes($fl) / 1024);
				$grupaASPD .= "<tr><td style= 'background: #2E8D7E; height: 10px;'><label><input type='checkbox' name='fileASPD[]' value=" . $fileASPD . ">" . $fileASPD . "</td><td style= 'background: #2E8D7E; height: 10px;'><i> " . date($dateFormat, documentFileMtime($fl)) . "</td><td style= 'background: #2E8D7E; height: 10px;'>" . $size_mb . " КБ</td></tr>";
			}
		}

		$grupaASPD .= "</td></tr></select>";
		echo $grupaASPD;
		echo "</table>";
	}
	if ((count(glob($areaMOS . "/*"))) > 0) {
		echo "<table align='center' style= 'width: 70%; align: left; color: white; font-size: 8pt; padding: 2px;'>
<caption style= ' align: left; font-size: 10pt; padding: 2px;'>Список файлов для оповещения МОС</caption>
<tr><td style= 'background: SteelBlue; width: 60%; height: 10px;'>Имя файла</td><td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px;'>Размер</td></tr>";
		echo "<tr><td colspan='3' style= 'background: #7E8E7E;'><label><input type='checkbox' onClick='selectallMOS(this)'/><b>ОТМЕТИТЬ ВСЕ </b></label></td></tr>";
		$fMOS = documentFileNames($areaMOS);
		foreach ($fMOS as $fileMOS) {
			if (preg_match('/(MOS_)/', $fileMOS) && preg_match('/\.rtf$/i', $fileMOS)) {
				$id_array = explode("_", $fileMOS);
				$id = end($id_array);
				$id = explode(".", $id);
				$id = $id[0];
				$fl = $areaMOS . "/" . $fileMOS;
				$size_mb = intval(documentFileBytes($fl) / 1024);
				$grupaMOS .= "<tr><td style= 'background: #8E8D7E; height: 10px;'><label>
						<input type='checkbox' name='fileMOS[]' value=" . $fileMOS . ">" . $fileMOS . "</td>
						<td style= 'background: #8E8D7E; height: 10px;'><i> " . date($dateFormat, documentFileMtime($fl)) . "</td>
						<td style= 'background: #8E8D7E; height: 10px;'>" . $size_mb . " КБ</td></tr>";
			}
		}

		$grupaMOS .= "</td></tr></select>";
		echo $grupaMOS;
		echo "</table>";
	}

	echo "<br><br><a align=center class='btn-style4' href='/bulletins/pages/warning.php'>Назад</a>
<input type='hidden' name='chk_dir' value=" . $chk_dir . " />
<input type='hidden' name='areaMOS' value=" . $areaMOS . " />

<input align=center type='Submit' class='btn-style2' name='mail_ack' value='Далее'></form>";
}


if (!empty($_POST['mail_ack'])) {
	$file = $_POST['file'];
	$fileASPD = $_POST['fileASPD'];
	$fileMOS = $_POST['fileMOS'];
	for ($c = 0; $c < count($file); $c++) {
		$id_array = explode("_", $file[$c]);
		$id = end($id_array);
		$id = explode(".", $id);
		$id_arr[$c] = $id[0];

		$query1 = mysql_query("SELECT * FROM  `contacts` where `id`=" . $id_arr[$c] . "");
		$result1 = mysql_fetch_array($query1);
		$mail_list[] = $result1['email'] . "==" . $file[$c];
	}

	$id_post = $id_arr;
	$chk_dir = $_POST['chk_dir'];


	echo "<form onsubmit='return checkForm(this)' style= 'font-size: 11px; border-radius: 0px; text-align: center; padding-left: 5%; padding-right: 5%;' action='/bulletins/pages/send_warning_mail.php' method=POST>";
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

	for ($c = 0; $c < count($fileMOS); $c++) {
		$mail_strMOS = $fileMOS[$c];
		echo "<tr><td style= 'background: #2E8D7E;'>$mail_list_ASPD</td><td style= 'background: #2E8D7E;'>$mail_strMOS</td></tr>
	<input type='hidden' name='mail_strMOS[]' value=$mail_strMOS />";
	}


	echo "</table>";
	$string = serialize($mail_list);


	echo "<br><br> <a href='#' class='btn-style2' onclick='history.go(-2);return false;'>Назад</a>
<input type='hidden' name='chk_dir' value=" . $chk_dir . " />
<input type='hidden' name='areaMOS' value=" . $areaMOS . " />
<input type='hidden' name='id_post[]' value=" . $id_post . " />
<input align=center type='Submit' class='btn-style3' name='mail_send' value='Отправить'></form>";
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
				$filel_log = $filel_log . $mail_str[$c] . "; ";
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
			$filel_log .= $aspdFilename . '; ';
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
			$filel_log .= $aspdFilename . '; ';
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

<?php require __DIR__ . '/../../common/templates/utility_end.php'; ?>
