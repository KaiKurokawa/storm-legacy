<?php
session_start();
if(!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
		exit ( "Error, wrong way to file. <a href=\"/\">Go to main</a>." );
}
date_default_timezone_set("UTC");
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=./assets/styles/style.css');
echo "<html><head><title>ssi</title><link rel=stylesheet href=./assets/styles/style.css></head></html>";
?>


<?php
include 'dbconn.php';


if(!empty($_POST['public_site'])){
		$id=$_POST['id_report'];
		$q = mysql_query("SELECT * FROM  `warning_active` WHERE `id`= '$id'");
		if (mysql_num_rows($q)>0) {
			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			$f = mysql_fetch_array($q);
			$textWarning=$f['text'];
			echo "<table width='100%' align=center><tr><td width='100%' colspan='2'><H3 align='center'><b>На сайте будет опубликованно ОЯ: <br></H3></td></tr><tr><td width='100%' colspan='2'><H2 align='justify' style='color:Red'>".$textWarning."</H2></td></tr>";
			echo "<tr><td width='50%'>
			<form action='warning.php' method=POST>
			<input type='submit' class='btn-style2'  value='НЕТ'/>
			</form>	</td>
			<td width='50%'>
			<form action='' method=POST>
			<input type='submit' class='btn-style2' name='public_yes' value='Опубликовать на сайте' />
			<input type='hidden' name='id_report' value=".$f[id]." />
			<input type='hidden' name='textWarning' value='$textWarning' />
			</form></td></tr></table>";
		}


}
$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
if(!empty($_POST['public_yes'])){
		$id=$_POST['id_report'];
		echo $textWarning=$_POST['textWarning'];
		$result=("UPDATE `warning_active` SET `public`='1' WHERE `id` ='$id'");\
		mysql_query($result);

$login_user=$_SESSION['login'];
$ip = $_SERVER['REMOTE_ADDR'];

$res_text="Под учетной записью ".$login_user." отправлено на публикацию ОЯ с номером  ID: ".$id." Текст оповещения: ".$textWarning;
$res_text=mysql_escape_string($res_text);
$result_log="INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('$id','$res_text', '$login_user', '$ip', '$data_log')";
mysql_query($result_log);
		
include 'warning_xml_update.php';

		echo "<meta http-equiv='refresh' content='2;URL=warning.php'><H1 align='center'>Оповещение об ОЯ будет опубликованно на сайте в течении нескольких минут</H1>";

}
?>
</div>