<?php
date_default_timezone_set("Europe/Moscow");
//setlocale(LC_ALL, 'ru_RU.utf-8');
//header('Content-type: text/html; charset=utf-8');

include 'dbconn.php';
$date_now = date('Y-m-d H:i');
$date_ = date('Y-m-d');
echo $date_now;
$q = mysql_query("SELECT * FROM `warning_active` WHERE `date_end` < '" . $date_now . "' ORDER BY date_end desc");

$sf = mysql_fetch_array($q);
echo $sf['date_end'] . "<br>";

if (mysql_num_rows($q) > 0) {
	$rows = mysql_num_rows($q);

	echo $rows;
	$fields = mysql_num_fields($q);

	for ($c = 0; $c < mysql_num_rows($q); $c++) {
		$q2 = mysql_query("SELECT * FROM  `warning_active` WHERE `date_end`< '" . $date_now . "' ORDER BY date_end desc");
		$sf = mysql_fetch_array($q2);
		$id = $sf['id'];
		echo "<br>" . $id;
		$z = mysql_query("INSERT INTO warning_arhcive SELECT * FROM warning_active WHERE id = '" . $id . "' ORDER BY date_end desc");
		mysql_query($z);
		$z2 = mysql_query("DELETE FROM `warning_active` WHERE `id` = '" . $id . "'");
		mysql_query($z2);
	}
	////////////////////---------------- Edit 09.12.2019 исправление ситуации с самопроизвольной публикацией на сайте
	/*
$xml = simplexml_load_file('xml/warning.xml');
$c=0;
foreach ($xml->warning as $text) {
	$text[$c]="";
	$c=$c+1;
	}
$q = mysql_query("SELECT * FROM  `warning_active` WHERE `date_start`<='$date_' ORDER BY date_end desc");
$rows = mysql_num_rows($q);
if ($rows==0){
	$xml-> warning->area[0] = "";
	$xml-> warning->area[0]->text = "Опасных явлений не прогнозируется";
}
elseif($rows!=0){
for ($c=0; $c<mysql_num_rows($q); $c++)
{
$f = mysql_fetch_array($q);
$xml-> warning->area[$c] = $f['area']."\n\r";
$xml-> warning->area[$c]->data = $f['datestamp']."\n\r";
$xml-> warning->area[$c]->text = $f['text']."\n\r";
}
}
	$xml->asXML('xml/warning.xml');
	$xmldb=$xml->asXML();
*/
	include 'warning_xml_update.php';
}
