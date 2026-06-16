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
include '../SEA/sea_dbconn.php';
include '../route.php';

$date_now = date('j-m-y');


if (!empty($_POST['id_delete'])) {

	$id_delete = $_POST['id_delete'];


	$q = mysql_query("SELECT * FROM  `sea` WHERE `id`= '$id_delete'");
	if (mysql_num_rows($q) > 0) {
		$rows = mysql_num_rows($q);
		$fields = mysql_num_fields($q);


		echo "<H3 align='center'>Подтвердите удаление записи </H3><table class='btn-style2' align=center style= 'alignment: center; 
	float: center;
	width: 800px;
font-size: 13px;
border-radius: 0px;
border-spacing: 0;
border: 0;
text-align: left;'>";
		echo "<tr><th>Пояснение к оповещению</th><th>Текст оповещения</th></tr>";


		$f = mysql_fetch_array($q);
		$text_full = $f[text_full];
		echo "<tr><td>$f[text_user]</td> <td>$f[text_full]</td></tr>
<tr><td>
<form action='../SEA/sea_delete.php' method='POST'>
 <input type='hidden' name='text_full' value='$text_full' />
<input type='submit' class='btn-style3' name='drop' value='Удалить' /><input type='hidden' name='id_delete_confirm' value=" . $id_delete . " />

 <input type='hidden' name='text_user' value=" . $f[text_user] . " />
				  </form></td>
				  <td><form action='../SEA/sea.php' method='POST'>  <input type='submit' class='btn-style2' name='cancel' value='Отмена'/>
				  </form></td></tr>

</table>";
	}
}

if (!empty($_POST['id_delete_confirm'])) {


	$id = $_POST['id_delete_confirm'];
	$text_full = $_POST['text_full'];
	$text_user = $_POST['text_user'];

	$del = mysql_query("DELETE FROM `sea` WHERE `id`= '$id'");
	//$del=("UPDATE `nmu2` SET `deleted`='1', `status_time`='$data_log' WHERE `id`= '$id'");
	$res = mysql_query($del);
	$ip = $_SERVER['REMOTE_ADDR'];
	$login_user = $_SESSION['login'];
	$res_text = "Под учетной записью " . $login_user . "<br> Удалена запись Navtex id=" . $id . "  Текст предупреждения Навтекс: " . $text_full . "<br>
		Пояснение к предупреждению: " . $text_user;


	$result_log = "INSERT INTO  `log` ( id_warning, text, user, ip, data) VALUES ('$id',  '$res_text', '{$_SESSION['login']}', '$ip', '$data_log')";
	mysql_query($result_log);


	/*			if(file_exists($dir.'NMU/'.$date_Y[0].'/'.$date_array[1].'/'.$date_array[0].'/'.$number)) {
					foreach(glob($dir.'NMU/'.$date_Y[0].'/'.$date_array[1].'/'.$date_array[0].'/'.$number.'/*') as $file){ unlink($file); }
			rmdir($dir.'NMU/'.$date_Y[0].'/'.$date_array[1].'/'.$date_array[0].'/'.$number);
		}
		*/

	echo "<meta http-equiv='refresh' content='1;URL=../SEA/sea.php'>Запись удалена<p>&nbsp;</p>";
}

?>

</div>