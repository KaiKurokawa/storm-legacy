<?php
header('Cache-Control: no cache'); //no cache
session_cache_limiter('private_no_expire'); // works
session_start();
if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
date_default_timezone_set("UTC");
//header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');


if (isset($_POST['filename'])) {
	$file_name = $_POST['filename'];
	//$file_name=$myrow['file'];
	header("Content-Length: " . filesize($file_name));
	header("Content-Disposition: attachment; filename=" . $file_name);
	header("Content-Type: application/x-force-download; name=\"" . $file_name . "\"");
	readfile($file_name);
}
if (isset($_POST['filenameMos'])) {
	$file_nameMos = $_POST['filenameMos'];
	//$file_name=$myrow['file'];
	header("Content-Length: " . filesize($file_nameMos));
	header("Content-Disposition: attachment; filename=" . $file_nameMos);
	header("Content-Type: application/x-force-download; name=\"" . $file_nameMos . "\"");
	readfile($file_nameMos);
}
echo "<html><head><title>Удаление файлов</title><link rel=stylesheet href=../style.css></head></html>";
?>


<?php
$dateFormat = 'Y-m-d H:i';
include '../route.php';
include '../dbconn.php';



if (isset($_POST['areazone'])) {
	$area = $_POST["areazone"];
} else {
	$area = $dir . "NMU";
}
$count_files = count(glob($area . "/*"));

if (!isset($_POST['delite_files'])) {
	echo "<H2 align=center>Раздел $area содержит $count_files файла(ов)</H2>";


	echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='' method=POST>";

	echo "<table align='center' style= 'width: 70%; align: left; color: white; font-size: 8pt; padding: 2px;'><H5>
<caption>Список файлов $area</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 20%; height: 10px;'>Имя файла</p></td>
<td style= 'background: SteelBlue; width: 30%; height: 10px;'>Имя получателя</p></td>
<td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px;'>Размер</td>
<td style= 'background: SteelBlue; height: 20px;'></td></tr>";

	$f = scandir($area);
	foreach ($f as $file) {
		if (($file != ".") and ($file != "..")) {
			$id_array = explode("_", $file);
			$id = $id_array[0];
			$query1 = mysql_query("SELECT * FROM  `nmu_contacts` where `id_nmu_contacts`='$id'");
			$result1 = mysql_fetch_array($query1);
			$name_reciver = $result1['name'];
			$fl = $area . "/" . $file;
			$size_mb = intval(filesize($fl) / 1024);
			if (is_dir($fl) and $file != "..") {
				$grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'><H2><b>" . $file . "<b></H2></td>
						<td style= 'background: #5D6D7E; height: 10px;'></td>
						<td style= 'background: #5D6D7E; height: 10px;'><i> " . date($dateFormat, filemtime($fl)) . "</td>
						<td style= 'background: #5D6D7E; height: 10px;'>" . $size_mb . " КБ</td>
						<td style= 'background: #5D6D7E; height: 10px;'>
						<p>
<form action='' method=POST>
<input align=center type='Submit' class='btn-style2' name='open' value='Открыть'>
<input type='hidden' name='areazone' value='$fl' /></form></p>
<form onsubmit='return checkForm()' action='' method=POST>
<input align=center type='Submit' class='btn-style2' name='delite_files' value='Удалить папку'>
<input type='hidden' name='areazone' value='$fl' /></form>";
			}
			////////////////////////////////////////////////////////////////////////////////////////////////
			if (!is_dir($fl)) {
				$grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'><b>" . $file . "</b></td>
						<td style= 'background: #5D6D7E; height: 10px;'>" . $name_reciver . "</td>
						<td style= 'background: #5D6D7E; height: 10px;'><i> " . date($dateFormat, filemtime($fl)) . "</td>
						<td style= 'background: #5D6D7E; height: 10px;'>" . $size_mb . " КБ</td>
						<td style= 'background: #5D6D7E; height: 10px;'>
<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='../savefile_function.php' method=POST><input align=center type='Submit' class='btn-style2' name='download' value='Скачать'>
<input type='hidden' name='filename' value=" . $area . '/' . $file . " /></form>";
			}

			echo "</td></tr>";
		}
	}

	$grupa .= "</td></tr></select>";
	echo $grupa;
	echo "</table>";
}

if (isset($_POST['delite_files'])) {
	$areazone = $_POST['areazone'];
	//$files="";

	//$file_ls="";

	function delDir($dirRM)
	{
		$files = array_diff(scandir($dirRM), ['.', '..']);
		foreach ($files as $file) {
			global $file_ls;
			$file_ls = $file_ls . $file . ", ";
			(is_dir($dirRM . '/' . $file)) ? delDir($dirRM . '/' . $file) : unlink($dirRM . '/' . $file);
		}
		return rmdir($dirRM);
	}

	delDir($areazone);

	echo "<H2>Директория <b> $areazone </b>удалена</H2> $files
<meta http-equiv='Refresh' content='3; URL=" . $_SERVER['HTTP_REFERER'] . "'>";




	$login_user = $_SESSION['login'];
	$ip = $_SERVER['REMOTE_ADDR'];
	$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
	$res_text = "Под учетной записью " . $login_user . " в каталоге " . $area . " <br> выполнено удаление файлов $file_ls";
	$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
	mysql_query($result_log);
}


echo "<br><br><a align=center class='btn-style4' href=" . $_SERVER['HTTP_REFERER'] . ">На главную NMU</a> ";
echo "<a align=center class='btn-style4' href='javascript:history.back()'>Назад</a> ";
echo "<a align=center class='btn-style4' href='../NMU/nmu.php'>Раздел НМУ</a> ";




?>


<script type="text/javascript">
	function checkForm(form) {
		var promt = confirm("Подтвердите удаление директории и всех вложенных файлов и директорий");
		if (promt == true) {
			return true;
		} else {
			return false;
		}


		alert(isAdmin);
	};
</script>