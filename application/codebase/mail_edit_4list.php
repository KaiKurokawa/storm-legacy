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
$id_report = $_POST['id_report'];

if (!empty($_POST['mail_edit'])) {
	$mtime = filemtime($f);


	$chk_dir = $_POST['chk_dir'];
	echo "<p><H2 align=center>Выберите файлы для отправки</H2></p> <br>";


	echo "<form style= 'font-size: 11px; border-radius: 0px; text-align: center; padding-left: 5%; padding-right: 5%;' action='mail_edit_4list.php' method=POST>";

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
	$query = mysql_query("SELECT * FROM  `report` where `id_signal`=$id_report");
	//$result = mysql_fetch_array($query);
	//if(!empty($result['file_name'])){
	for ($ce = 0; $ce < mysql_num_rows($query); $ce++) {
		$result = mysql_fetch_array($query);

		//////////////////////////////////////////////////////////
		$f = scandir($chk_dir);
		foreach ($f as $file) {
			if (preg_match('/\.(pdf)/', $file) and !preg_match('/(_ASPD_)/', $file)) {
				//$id_array=explode("_", $file);
				//$id=end($id_array);
				//$id=explode(".",$id);
				//$id=$id[0];
				$fl = $chk_dir . "/" . $file;
				$size_mb = intval(filesize($fl) / 1024);
				//$query = mysql_query("SELECT * FROM  `report` where `id_signal`=$id_report");
				//$result = mysql_fetch_array($query);
				//if(!empty($result['file_name'])){
				//	echo "<br>f= ".$result['file_name']."<br>";
				//	echo "file_name= ".$file;

				if ($result['file_name'] == $file) {

					$id_contacts = $result['id_contacts'];

					$id_contacts_array = explode(";", $id_contacts);
					for ($v = 0; $v < count($id_contacts_array); $v++) {


						$query_contacts = mysql_query("SELECT * FROM  `contacts` where `id`=$id_contacts_array[$v]");
						$result_contacts = mysql_fetch_array($query_contacts);
						$grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'><label><input type='checkbox' checked='checked' name='file[]' value=" . $file . "***" . $id_contacts_array[$v] . ">" . $file . "</td><td style= 'background: #5D6D7E; height: 10px;'><i> " . date($dateFormat, filemtime($fl)) . "</td><td style= 'background: #5D6D7E; height: 10px;'>" . $size_mb . " КБ</td><td style= 'background: #5D6D7E; height: 10px;'>" . $result_contacts['name'] . "</td>
							<td style= 'background: #5D6D7E; height: 10px;'>" . $result_contacts['email'] . "</td>
							</tr>";
					}
				}
			}
			//	$grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'><label><input type='checkbox' checked='checked' name='file[]' value=".$file.">".$file."</td><td style= 'background: #5D6D7E; height: 10px;'><i> ".date($dateFormat, filemtime($fl))."</td><td style= 'background: #5D6D7E; height: 10px;'>".$size_mb." КБ</td></tr>";

		}
	}
	$number_signal = $result['number_signal'];

	//}


	if ((count(glob($chk_dir . "/*"))) > 0) {
		echo "<table align='center' style= 'width: 100%; align: left; color: white; font-size: 8pt; padding: 2px;'><br><H5>
<caption>Список файлов $chk_dir</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 15%; height: 10px;'>Имя файла</p></td><td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px; width: 5%;'>Размер</td>
<td style= 'background: SteelBlue; height: 10px; width: 35%;'>Имя получателя</td>
<td style= 'background: SteelBlue; height: 10px; width: 15%;'>Email получателя</td></tr>";
		echo "<tr><td colspan='5' style= 'background: #5D6D7E;'><label><input type='checkbox' checked='checked' onClick='selectall(this)'/><b>ОТМЕТИТЬ ВСЕ </b></label></td></tr>";
		$f = scandir($chk_dir);
		foreach ($f as $file) {
			if (preg_match('/\.(pdf)/', $file)) {
				$id_array = explode("_", $file);
				$id = end($id_array);
				$id = explode(".", $id);
				$id = $id[0];
				$fl = $chk_dir . "/" . $file;
				$size_mb = intval(filesize($fl) / 1024);
				$query = mysql_query("SELECT * FROM  `report` where `id_signal`=$id_report");
				$result = mysql_fetch_array($query);

				//$grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'><label><input type='checkbox' checked='checked' name='file[]' value=".$file.">".$file."</td><td style= 'background: #5D6D7E; height: 10px;'><i> ".date($dateFormat, filemtime($fl))."</td><td style= 'background: #5D6D7E; height: 10px;'>".$size_mb." КБ</td></tr>";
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

		$grupaMOS .= "</td></tr></select></table>";
		echo $grupaMOS;
	}
	///////////////////////////////////////////////////////////////////////////////////////	

	echo "<table align='center' style= 'width: 70%; align: left; background: #93F763; font-size: 14pt; padding: 2px;'>
<tr></tr>
<tr>
<td>
   
      <input type='checkbox' id='otherContacts' name='otherContacts' checked>
      <label for='otherContacts'>Добавить в отчет контакты оповещаемые только с помощью телефонных звонков</label>
  
</td></tr>
</table>";

	echo "<br>


	
<br><a align=center class='btn-style4' href='/warning.php'>Отмена</a>
<input type='hidden' name='chk_dir' value=" . $chk_dir . " />
<input type='hidden' name='areaMOS' value=" . $areaMOS . " />



<input type='hidden' name='number_signal' value=" . $number_signal . " />
<input align=center type='Submit' class='btn-style2' name='mail_ack' value='Далее'></form>";
}


if (!empty($_POST['mail_ack'])) {
	//$mail_list[]="";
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
		//		echo $id_arr[$c];

		$query1 = mysql_query("SELECT * FROM  `contacts` where `id`=" . $id_arr[$c] . "");
		$result1 = mysql_fetch_array($query1);
		$mail_list[] = $result1['email'] . "==" . $id_array[0] . "==" . $result1['name'];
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
	echo "<form onsubmit='return checkForm(this)' style= 'font-size: 11px; border-radius: 0px; text-align: center; padding-left: 5%; padding-right: 5%;' action='mail_edit_4list.php' method=POST>";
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
		//<input type='hidden' name='mail_list_4send[]' value=$mail_list[$c]/>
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

		//	$id_array=explode("***", $mail_list_4send[$c]);
		//	$id=end($id_array);
		//	$id=explode(".",$id);
		//	$id_arr[$c]=$id[0];
		//	echo $id_arr[$c];

		//	$query1 = mysql_query("SELECT * FROM  `contacts` where `id`=".$id_arr[$c]."");
		//	$result1 = mysql_fetch_array($query1);
		//	$mail_list_4send[]=$result1['email']."==".$id_array[0]."==".$result1['name'];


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
		//$id=explode(".",$id);
		//$id=$id[0];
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
			////вызов функции отправки письма
			$to = $mail_list;
			$filename = $id_array[0];
			$file = $chk_dir . $id_array[0];
			////////////////////////////////////////////////////////////////$file=$chk_dir."/".$id_array[0];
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
				////вызов функции отправки письма
				$to = $mail_array[$x];
				$filename = $id_array[0];
				$file = $chk_dir . $id_array[0];
				/////////////////////////////////////////////////////////////////////$file=$chk_dir."/".$id_array[0];
				include 'mail54.php';
				//unlink($file);
			}
			//unlink($file);
		}
		//if (!copy($filepath, $dir."archive/".$mail_str[$c])) {
		if (!copy($file, $dir . "archive/" . $mail_str[$c])) {
			if (!copy($chk_dir . "/" . $mail_str[$c], $dir . "archive/" . $mail_str[$c])) {
				echo "не удалось скопировать $mail_str[$c]...\n";
			}
		}


		if (!in_array($mail_str[$c], $file_array)) {
			$file_array[] = $mail_str[$c];
		}
	}

	$fl = scandir($chk_dir);
	foreach ($fl as $files) {

		if (in_array($files, $file_array)) {
			$files_rtf = str_replace('.pdf', '.rtf', $files);
			unlink($chk_dir . $files);
			unlink($chk_dir . $files_rtf);
		}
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

			$html = $html . '
		<tr><td>Дежурный АСПД</td>
			<td>' . $date . '</td>
			<td>' . $mail_strASPD[$c] . '</td>
			<td>---</td>
			<td>' . $mail_list_ASPD . '</td>
			<td></td></tr>';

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

			$html = $html . '
			<tr><td>Дежурный АСПД</td>
			<td>' . $date . '</td>
			<td>' . $mail_strMOS[$c] . '</td>
			<td>---</td>
			<td>Копирование по сети</td>
			<td></td></tr>
			';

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


	$login_user = $_SESSION['login'];
	$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
	$html = $html . '</tbody></table>';
	$output = "Output";
	include 'mpdf/mpdf.php';
	$mpdf = new mPDF('', 'A4', '', '', 20, 10, 20);
	include  'report_PDF_mail_report.php';

	$mpdf->$output($dir . 'mail_report/' . $login_user . '_' . $data_log . '_' . $number_signal . '.pdf', 'F');
	echo '<H3>Отчет сформированных писем сохранен в: <b>' . $dir . 'mail_report/' . $login_user . '_' . $data_log . '_' . $number_signal . '.pdf </b></H3>';


	echo "<table align='center' style= 'width: 40%; align: center; background: #f5f5f5'><tr><td><a align=center class='btn-style4' href='/warning.php' style= 'float: center;'>Опасные явления</a></td><td>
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