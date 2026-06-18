<?php
session_start();
if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
date_default_timezone_set("UTC");
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=../assets/styles/style.css');
echo "<html><head><title>Удаление файлов</title><link rel=stylesheet href=../assets/styles/style.css></head></html>";
?>


<?php
$dateFormat = 'Y-m-d H:i';
include 'route.php';
$area = $_POST['area'];

if (isset($_POST['del_files'])) {
	$count_files = count(glob($area . "/*"));
	echo "<p><H2 align=center>Раздел $area содержит $count_files файл(ов)</H2></p> <br>";


	echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='' method=POST>";

	echo "<table align='center' style= 'width: 70%; align: left; color: white; font-size: 8pt; padding: 2px;'><br><H5>
<caption>Список файлов $area</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 60%; height: 10px;'>Имя файла</p></td><td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px;'>Размер</td></tr>";

	$f = scandir($area);
	foreach ($f as $file) {
		if (($file != ".") and ($file != "..")) {
			$id_array = explode("_", $file);
			$id = end($id_array);
			$id = explode(".", $id);
			$id = $id[0];
			$fl = $area . "/" . $file;
			$size_mb = intval(filesize($fl) / 1024);
			$grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'>" . $file . "</td><td style= 'background: #5D6D7E; height: 10px;'><i> " . date($dateFormat, filemtime($fl)) . "</td><td style= 'background: #5D6D7E; height: 10px;'>" . $size_mb . " КБ</td></tr>";
		}
	}

	$grupa .= "</td></tr></select>";
	echo $grupa;
	echo "</table>";

	echo "<br><br><a align=center class='btn-style4' href='/warning.php'>Назад</a><input align=center type='Submit' class='btn-style2' name='delite_files' value='Удалить все'><input type='hidden' name='area' value=" . $area . " /></form>";
}

if (isset($_POST['delite_files'])) {
	$files = "";
	$f = scandir($area);
	foreach ($f as $file) {
		if (($file != ".") and ($file != "..")) {
			$files = $files . $file . "; ";
			unlink($area . "/" . $file);
		}
	}
	include 'dbconn.php';
	$login_user = $_SESSION['login'];
	$ip = $_SERVER['REMOTE_ADDR'];
	$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
	$res_text = "Под учетной записью " . $login_user . " в каталоге " . $area . " <br> выполнено удаление файлов " . $files;
	$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
	mysql_query($result_log);

	echo "<meta http-equiv='refresh' content='2;URL=warning.php'><H1 align='center'>Файлы удалены</H1>";
}

?>


