<?php
session_start();
if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
date_default_timezone_set("UTC");
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');
echo "<html><head><title>Удаление НМУ</title><link rel=stylesheet href=../NMU/nmu_style.css></head></html>";
?>


<?php
$data_log = date('Y-m-d H:i:s');
include '../dbconn.php';
include '../route.php';
$date_now = date('Y-m-d');

if (!empty($_POST['delit']) and !empty($_POST['id_edit'])) {
	//$xml = simplexml_load_file('warning.xml');

	$id = $_POST['id_edit'];


	$q = mysql_query("SELECT * FROM  `nmu2` WHERE `id`= '$id'");
	if (mysql_num_rows($q) > 0) {
		$rows = mysql_num_rows($q);
		$fields = mysql_num_fields($q);


		echo "<H3 align='center'>Подтвердите удаление записи </H3><table class='btn-style4' align=center style= 'alignment: center; 
	float: center;
	width: 800px;
font-size: 13px;
border-radius: 0px;
border-spacing: 0;
border: 0;
text-align: left;'>";
		echo "<tr><th>Дата добавления</th><th>Номер НМУ</th><th>Уровень оповещения</th><th width='35%'>Содержание НМУ	</th><th>Уровень НМУ</th><th>Автор</th></tr>";

		for ($c = 0; $c < mysql_num_rows($q); $c++) {
			echo	"<tr>";
			$f = mysql_fetch_array($q);
			echo "<td>$f[date]</td> <td>$f[number]</td> <td>$f[status]</td> <td>$f[text]</td> <td>$f[level]</td><td>$f[user]</td></tr><tr>
<form action='../NMU/nmu_edit_new.php' method='POST'>

<td colspan='3'><input type='submit' class='btn-style3' name='drop' value='Удалить' /><input type='hidden' name='id_edit' value=" . $f[id] . " />
				  </form></td>
				  <td colspan='3'><form action='../NMU/nmu2.php' method='POST'>  <input type='submit' class='btn-style2' name='delit' value='Отмена'/>
				  </form></td> <br>";
			echo "\n";
			echo "</tr>";
		}
		echo "</table>";
	}
}

if (!empty($_POST['drop']) and !empty($_POST['id_edit'])) {
	//$xml = simplexml_load_file('warning.xml');

	$id = $_POST['id_edit'];
	$q = mysql_query("SELECT * FROM  `nmu2` WHERE `id`= '$id'");
	//$z = mysql_query("INSERT INTO warning_arhcive SELECT * FROM warning_active WHERE id = '$id'");
	//mysql_query($z);
	$f = mysql_fetch_array($q);

	$symbol = array('/', '|', '\\');
	$number = str_replace($symbol, "-", $f[number]);

	$date_array = explode('.', $f['date']);
	$date_Y = explode(' ', $date_array[2]);

	//$del = mysql_query("DELETE FROM `nmu` WHERE `id`= '$id'");
	$del = ("UPDATE `nmu2` SET `deleted`='1', `status_time`='$data_log' WHERE `id`= '$id'");
	$res = mysql_query($del);

	$res_text = "Под учетной записью " . $login_user . "<br> Удалена запись НМУ id=" . $id . "  Текст НМУ: " . $f[text] . "<br>
		Дата формирования НМУ: " . $f['date'];

	$ip = $_SERVER['REMOTE_ADDR'];
	$login_user = $_SESSION['login'];
	$result_log = "INSERT INTO  `log` ( id_warning, text, user, ip, data) VALUES ('$id',  '$res_text', '{$_SESSION['login']}', '$ip', '$data_log')";
	mysql_query($result_log);


	if (file_exists($dir . 'NMU/' . $date_Y[0] . '/' . $date_array[1] . '/' . $date_array[0] . '/' . $number)) {
		foreach (glob($dir . 'NMU/' . $date_Y[0] . '/' . $date_array[1] . '/' . $date_array[0] . '/' . $number . '/*') as $file) {
			unlink($file);
		}
		rmdir($dir . 'NMU/' . $date_Y[0] . '/' . $date_array[1] . '/' . $date_array[0] . '/' . $number);
	}


	echo "<meta http-equiv='refresh' content='1;URL=../NMU/nmu2.php'>Запись удалена<p>&nbsp;</p>";
}

?>

</div>