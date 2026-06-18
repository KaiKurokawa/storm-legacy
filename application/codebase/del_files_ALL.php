<?php
session_start();

if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}

date_default_timezone_set("UTC");
header('Content-type: text/html; charset=utf-8');

echo "<html><head><title>Удаление файлов</title><link rel=stylesheet href=./assets/styles/style.css></head></html>";
?>

<script language="JavaScript" type="text/JavaScript">

	function selectall(source) {
		checkboxes = document.getElementsByName('file[]');

		for(var i=0, n=checkboxes.length; i<n; i++) {
			checkboxes[i].checked = source.checked;
		}
	}

</script>

<?php
$dateFormat = 'Y-m-d H:i';
include 'route.php';

$area = isset($_POST['area']) ? $_POST['area'] : '';

if (isset($_POST['del_files'])) {

	if (!is_dir($area)) {
		echo "<p><H2 align=center style='color:red;'>Ошибка: Папка $area не найдена!</H2></p>";
		echo "<br><a align=center class='btn-style4' href='/warning.php'>Назад</a>";
		exit;
	}

	$count_files = count(glob($area . "/*"));

	echo "<p><H2 align=center>Раздел $area содержит $count_files файл(ов)</H2></p> <br>";

	echo "<form style='font-size: 11px; border-radius: 0px; text-align: center; padding-left: 5%; padding-right: 5%;' action='' method=POST>";

	echo "<table align='center' style='width: 70%; color: white; font-size: 8pt; padding: 2px;'><br><H5>
		<caption>Список файлов $area</caption></H5><p>
		<tr>
			<td style='background: SteelBlue; width: 60%; height: 10px;'>Имя файла</td>
			<td style='background: SteelBlue; height: 10px;'>Дата создания/редактирования</td>
			<td style='background: SteelBlue; height: 10px;'>Размер</td>
		</tr>";

	echo "<tr><td colspan='3' style='background: #5D6D7E;'>
				<label><input type='checkbox' checked='checked' onClick='selectall(this)'/><b>ОТМЕТИТЬ ВСЕ </b></label>
			</td></tr>";

	$grupa = "";
	$f = scandir($area);

	foreach ($f as $file) {
		if ($file != "." && $file != "..") {
			$fl = $area . "/" . $file;

			if (!is_file($fl)) continue;

			$size_mb = intval(filesize($fl) / 1024);

			$grupa .= "<tr>
					<td style='background: #5D6D7E; height: 10px;'>
						<label><input type='checkbox' checked='checked' name='file[]' value='" . htmlspecialchars($file) . "'>" . $file . "</label>
					</td>
					<td style='background: #5D6D7E; height: 10px;'><i>" . date($dateFormat, filemtime($fl)) . "</i></td>
					<td style='background: #5D6D7E; height: 10px;'>" . $size_mb . " КБ</td>
				</tr>";
		}
	}

	$grupa .= "</td></tr></select>";

	echo $grupa;
	echo "</table>";

	echo "<br><br>
			<a align=center class='btn-style4' href='/warning.php'>Назад</a>
			<input align=center type='submit' class='btn-style2' name='delite_files' value='Удалить все'>
			<input type='hidden' name='area' value=" . htmlspecialchars($area) . " /></form>";
}

if (isset($_POST['delite_files'])) {
	$selected = isset($_POST['file']) ? $_POST['file'] : array();
	$files = "";

	foreach ($selected as $file) {
		$full_path = $area . "/" . basename($file);   // защита от path traversal

		if (is_file($full_path)) {
			unlink($full_path);
			$files .= $file . "; ";
		}
	}

	include 'dbconn.php';

	$login_user = $_SESSION['login'];
	$ip = $_SERVER['REMOTE_ADDR'];
	$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');

	$res_text = "Под учетной записью " . $login_user . " в каталоге " . $area . " <br> выполнено удаление файлов " . $files;

	$result_log = "INSERT INTO `log` (id_warning, text, user, ip, data) VALUES ('2222', '$res_text', '$login_user', '$ip', '$data_log')";
	mysql_query($result_log);

	echo "<meta http-equiv='refresh' content='2;URL=warning.php'><H1 align='center'>Файлы удалены</H1>";
}
?>