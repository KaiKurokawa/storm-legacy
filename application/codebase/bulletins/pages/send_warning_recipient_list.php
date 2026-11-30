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
$id_report = $_POST['id_report'];

if (!empty($_POST['mail_edit'])) {



	$chk_dir = $_POST['chk_dir'];
	echo "<p><H2 align=center>Выберите файлы для отправки</H2></p> <br>";


	echo "<form style= 'font-size: 11px; border-radius: 0px; text-align: center; padding-left: 5%; padding-right: 5%;' action='/bulletins/pages/send_warning_recipient_list.php' method=POST>";


	$query = mysql_query("SELECT * FROM  `report` where `id_signal`=$id_report");
	for ($ce = 0; $ce < mysql_num_rows($query); $ce++) {
		$result = mysql_fetch_array($query);

		$f = documentFileNames($chk_dir);
		foreach ($f as $file) {
			if (preg_match('/\.(pdf)/', $file) and !preg_match('/(_ASPD_)/', $file)) {
				$fl = $chk_dir . "/" . $file;
				$size_mb = intval(documentFileBytes($fl) / 1024);
				if ($result['file_name'] == $file) {

					$id_contacts = $result['id_contacts'];

					$id_contacts_array = explode(";", $id_contacts);
					for ($v = 0; $v < count($id_contacts_array); $v++) {


						$query_contacts = mysql_query("SELECT * FROM  `contacts` where `id`=$id_contacts_array[$v]");
						$result_contacts = mysql_fetch_array($query_contacts);
						$grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'><label><input type='checkbox' name='file[]' value=" . $file . "***" . $id_contacts_array[$v] . ">" . $file . "</td><td style= 'background: #5D6D7E; height: 10px;'><i> " . date($dateFormat, documentFileMtime($fl)) . "</td><td style= 'background: #5D6D7E; height: 10px;'>" . $size_mb . " КБ</td><td style= 'background: #5D6D7E; height: 10px;'>" . $result_contacts['name'] . "</td>
							<td style= 'background: #5D6D7E; height: 10px;'>" . $result_contacts['email'] . "</td>
							</tr>";
					}
				}
			}
		}
	}
	$number_signal = $result['number_signal'];


	if ((count(glob($chk_dir . "/*"))) > 0) {
		echo "<table align='center' style= 'width: 100%; align: left; color: white; font-size: 8pt; padding: 2px;'><br><H5>
<caption>Список файлов $chk_dir</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 15%; height: 10px;'>Имя файла</p></td><td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px; width: 5%;'>Размер</td>
<td style= 'background: SteelBlue; height: 10px; width: 35%;'>Имя получателя</td>
<td style= 'background: SteelBlue; height: 10px; width: 15%;'>Email получателя</td></tr>";
		echo "<tr><td colspan='5' style= 'background: #5D6D7E;'><label><input type='checkbox' onClick='selectall(this)'/><b>ОТМЕТИТЬ ВСЕ </b></label></td></tr>";
		$f = documentFileNames($chk_dir);
		foreach ($f as $file) {
			if (preg_match('/\.(pdf)/', $file)) {
				$id_array = explode("_", $file);
				$id = end($id_array);
				$id = explode(".", $id);
				$id = $id[0];
				$fl = $chk_dir . "/" . $file;
				$size_mb = intval(documentFileBytes($fl) / 1024);
				$query = mysql_query("SELECT * FROM  `report` where `id_signal`=$id_report");
				$result = mysql_fetch_array($query);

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

		$grupaMOS .= "</td></tr></select></table>";
		echo $grupaMOS;
	}

	echo "<table align='center' style= 'width: 70%; align: left; background: #93F763; font-size: 14pt; padding: 2px;'>
<tr></tr>
<tr>
<td>

      <input type='checkbox' id='otherContacts' name='otherContacts' checked>
      <label for='otherContacts'>Добавить в отчет контакты оповещаемые только с помощью телефонных звонков</label>

</td></tr>
</table>";

	echo "<br>



<br><a align=center class='btn-style4' href='/bulletins/pages/warning.php'>Отмена</a>
<input type='hidden' name='chk_dir' value=" . $chk_dir . " />
<input type='hidden' name='areaMOS' value=" . $areaMOS . " />



<input type='hidden' name='number_signal' value=" . $number_signal . " />
<input align=center type='Submit' class='btn-style2' name='mail_ack' value='Далее'></form>";
}


if (!empty($_POST['mail_ack'])) {
	$file = $_POST['file'];
	$fileASPD = $_POST['fileASPD'];
	$fileMOS = $_POST['fileMOS'];
	$number_signal = $_POST['number_signal'];
	$otherContacts = $_POST['otherContacts'];
	for ($c = 0; $c < count($file); $c++) {

		$id_array = explode("***", $file[$c]);
		$id = end($id_array);
		$id = explode(".", $id);
		$id_arr[$c] = $id[0];

		$query1 = mysql_query("SELECT * FROM  `contacts` where `id`=" . $id_arr[$c] . "");
		$result1 = mysql_fetch_array($query1);
		$mail_list[] = $result1['email'] . "==" . $id_array[0] . "==" . $result1['name'];
	}


	$id_post = $id_arr;
	$chk_dir = $_POST['chk_dir'];


	echo "<form onsubmit='return checkForm(this)' style= 'font-size: 11px; border-radius: 0px; text-align: center; padding-left: 5%; padding-right: 5%;' action='/bulletins/pages/send_warning_recipient_list.php' method=POST>";
	echo "<table align='center' style= 'width: 60%; align: left; color: white; font-size: 8pt; padding: 2px;'><br><H5>
<caption>Будет произведена рассылка следующим получателям:</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 35%; height: 10px;'>Адрес эл.почты</p></td>
<td style= 'background: SteelBlue; height: 10px;'>Имя файла</td>
<td style= 'background: SteelBlue; height: 10px;'>Получатель</td>
</tr>";


	for ($c = 0; $c < count($mail_list); $c++) {

		$mail_str = $mail_list[$c];
		$mail_str = explode("==", $mail_str);

		echo "<tr>
	<td style= 'background: #5D6D7E;'>$mail_str[0]</td>
	<td style= 'background: #5D6D7E;'>$mail_str[1]</td>
	<td style= 'background: #5D6D7E;'>$mail_str[2]</td>
	</tr>
	<input type='hidden' name='mail_str[]' value=$mail_str[1]>
	";
	}

	for ($c = 0; $c < count($file); $c++) {
		echo "<input type='hidden' name='file_send[]' value=$file[$c] />";
	}


	for ($c = 0; $c < count($fileASPD); $c++) {
		$fileASPD_expl = explode("_", $fileASPD[$c]);
		$fileASPD_expl = end($fileASPD_expl);
		$fileASPD_expl = explode(".", $fileASPD_expl);
		$id_contacts = $fileASPD_expl[0];
		$query2 = mysql_query("SELECT * FROM  `contacts` where `id`=" . $id_contacts . "");
		$result2 = mysql_fetch_array($query2);


		$mail_strASPD = $fileASPD[$c];

		echo "<tr>
	<td style= 'background: #2E8D7E;'>$mail_list_ASPD</td>
	<td style= 'background: #2E8D7E;'>$mail_strASPD</td>
	<td style= 'background: #2E8D7E;'>" . $result2['name'] . "</td>
	</tr>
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
<input type='hidden' name='mail_list[]' value=$mail_list />
<input type='hidden' name='otherContacts' value=" . $otherContacts . " />

<input type='hidden' name='number_signal' value=" . $number_signal . " />
<input align=center type='Submit' class='btn-style3' name='mail_send' value='Отправить'></form>";
}

if (!empty($_POST['mail_send'])) {
	$otherContacts = $_POST['otherContacts'];
	$chk_dir = $_POST['chk_dir'];
	$mail_str = $_POST['mail_str'];
	$mail_strASPD = $_POST['mail_strASPD'];
	$mail_strMOS = $_POST['mail_strMOS'];
	$number_signal = $_POST['number_signal'];
	$file_send = $_POST['file_send'];
	for ($c = 0; $c < count($file_send); $c++) {

	}
	$html = '<p style= "text-align: justify;"><H2>Таблица сформированных писем по ОЯ №' . $number_signal . '</H2></p>
<table align="center" border="1" style= "width: 100%; align: center; color: black; font-size: 12pt; border-style: solid; text-align: center;">
<tbody>
<tr><td style= "background: #F0F8FF; width: 35%;">Получатель</p></td>
<td style= "background: #F0F8FF; height: 14px; width: 5%;">Время формирования рассылки</td>
<td style= "background: #F0F8FF; height: 14px; width: 10%;">Отправленный файл</td>
<td style= "background: #F0F8FF; height: 14px; width: 15%;">Телефон</td>
<td style= "background: #F0F8FF; height: 14px; width: 10%;">Email</td>
<td style= "background: #F0F8FF; height: 14px; width: 30%;">Подтверждение получения</td></tr>
';


	if ($otherContacts == 'on') {
		$query_otherContacts = mysql_query("SELECT * FROM  `contacts` where `comment` like '%call%'");
		for ($e = 0; $e < mysql_num_rows($query_otherContacts); $e++) {
			$featch_otherContacts = mysql_fetch_array($query_otherContacts);
			$html = $html . "<tr> <td>$featch_otherContacts[name]</td>
								<td>---</td>
								<td>---</td>
								<td>$featch_otherContacts[phone]</td>
								<td>---</td>
								<td></td></tr>";
		}
	}





	echo "<table align='center' style= 'width: 80%; align: center; color: white; font-size: 7pt;'><br><H5>
<caption>Таблица сформированных писем</caption></H5><p>
<tr><td style= 'background: SteelBlue; '>Получатель</p></td><td style= 'background: SteelBlue; height: 10px;'>Время формирования рассылки МСК</td><td style= 'background: SteelBlue; height: 10px;'>Отправленный файл</td>
<td style= 'background: SteelBlue; height: 10px;'>Телефон</td>
<td style= 'background: SteelBlue; height: 10px;'>Email</td></tr>";

	$symbol = array('<br>', '<br />', '\r\n', '\r', '\n', ' ', '<br /><br />');

	for ($c = 0; $c < count($file_send); $c++) {
		$id_array = explode("***", $file_send[$c]);
		$id = end($id_array);
		$query1 = mysql_query("SELECT * FROM  `contacts` where `id`=" . $id . "");
		$result1 = mysql_fetch_array($query1);
		$mail_list = $result1['email'];
		$mail_list = str_replace($symbol, '', $mail_list);
		$mail_list = trim($mail_list);
		$pos = strpos($mail_list, ";");
		if ($pos === false) {

			echo "<tr><td style= 'background: #5D6D7E;'><b>$result1[name]</b></td>
			<td style= 'background: #5D6D7E;'><b>$date</b></td>
			<td style= 'background: #5D6D7E;'><b>$id_array[0]</b></td>
			<td style= 'background: #5D6D7E;'><b>$result1[phone]</b></td>
			<td style= 'background: #5D6D7E;'><b>$mail_list</b></td></tr>";

			$html = $html . '
		<tr><td>' . $result1[name] . '</td>
		<td>' . $date . '</td>
		<td>' . $id_array[0] . '</td>
		<td>' . $result1[phone] . '</td>
		<td>' . $mail_list . '</td>
		<td></td></tr>
		';

			$reciver_log = $reciver_log . $result1[name] . "; ";
			$filel_log = $filel_log . $file_send[$c] . "; ";
			$mail_log = $mail_log . $mail_list . "; ";

			//	echo "Письмо будет отправлено получателю: ".$mail_list."  Во вложении файл: ".$mail_str[$c]."<br><br>";
			//вызов функции отправки письма
			$to = $mail_list;
			$filename = $id_array[0];
			$file = rtrim($chk_dir, '/\\') . '/' . $id_array[0];
			include __DIR__ . "/../helpers/mail_attachment.php";

		} else {
			$mail_array = explode(";", $mail_list);
			for ($x = 0; $x < count($mail_array); $x++) {
				$mail_array[$x] = str_replace($symbol, '', $mail_array[$x]);
				$mail_array[$x] = trim($mail_array[$x]);
                if ($mail_array[$x] === '') continue;
				echo "<tr><td style= 'background: #5D6D7E;'><b>$result1[name]</b></td>
			<td style= 'background: #5D6D7E;'><b>$date</b></td>
			<td style= 'background: #5D6D7E;'><b>$id_array[0]</b></td>
			<td style= 'background: #5D6D7E;'><b>$result1[phone]</b></td>
			<td style= 'background: #5D6D7E;'><b>$mail_array[$x]</b></td></tr>";

				$html = $html . '
	<tr><td>' . $result1[name] . '</td>
		<td>' . $date . '</td>
		<td>' . $id_array[0] . '</td>
		<td>' . $result1[phone] . '</td>
		<td>' . $mail_array[$x] . '</td>
		<td></td>
		</tr>';

				$reciver_log = $reciver_log . $result1[name] . "; ";
				$filel_log = $filel_log . $mail_str[$c] . "; ";
				$mail_log = $mail_log . $mail_array[$x] . "; ";

				//echo "Письмо будет отправлено получателю: ".$mail_array[$x]."  Во вложении файл: ".$mail_str[$c]."<br><br>";
				//вызов функции отправки письма
				$to = $mail_array[$x];
				$filename = $id_array[0];
				$file = rtrim($chk_dir, '/\\') . '/' . $id_array[0];
				include __DIR__ . "/../helpers/mail_attachment.php";
			}
		}
	}

    $protectedMailSources = array();
    foreach ((array) $mail_strASPD as $name) {
        $protectedMailSources[] = rtrim($chk_dir, '/\\') . '/' . $name;
    }
    foreach ((array) $mail_strMOS as $name) {
        $protectedMailSources[] = rtrim(isset($areaMOS) ? $areaMOS : $chk_dir, '/\\') . '/' . $name;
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
		$html .= '<tr><td>Дежурный АСПД</td><td>' . $date . '</td><td>' . $aspdDisplay . '</td><td>' . $aspdDetail . '</td><td>' . htmlspecialchars($mail_list_ASPD, ENT_QUOTES, 'UTF-8') . '</td><td></td></tr>';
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
		$html .= '<tr><td>Дежурный АСПД</td><td>' . $date . '</td><td>' . $aspdDisplay . '</td><td>' . $aspdDetail . '</td><td>' . htmlspecialchars($mail_list_ASPD, ENT_QUOTES, 'UTF-8') . '</td><td></td></tr>';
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


	$login_user = $_SESSION['login'];
	$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
	$html = $html . '</tbody></table>';
	$output = "Output";
	include __DIR__ . "/../../common/libraries/mpdf/mpdf.php";
	$mpdf = new mPDF('', 'A4', '', '', 20, 10, 20);
	include __DIR__ . "/../helpers/mail_report_pdf.php";

	ensureStorageDirectory($dir . $artifact_suffixes['mail_report']);
	$mpdf->$output($dir . $artifact_suffixes['mail_report'] . $login_user . '_' . $data_log . '_' . $number_signal . '.pdf', 'F');
	echo '<H3>Отчет сформированных писем сохранен в: <b>' . $dir . $artifact_suffixes['mail_report'] . $login_user . '_' . $data_log . '_' . $number_signal . '.pdf </b></H3>';


	echo "<table align='center' style= 'width: 40%; align: center; background: #f5f5f5'><tr><td><a align=center class='btn-style4' href='/bulletins/pages/warning.php' style= 'float: center;'>Опасные явления</a></td><td>
<form style= 'float: center;'><input type='button' class='btn-style4' value='Печать страницы' onClick='window.print()' style= 'float: center;'></form></td></tr></table>";


	$ip = $_SERVER['REMOTE_ADDR'];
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
