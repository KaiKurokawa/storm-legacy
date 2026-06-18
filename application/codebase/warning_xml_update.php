<?php
// Обновление xml файла
$xml = simplexml_load_file('xml/warning.xml');
$c = 0;
foreach ($xml->warning as $text) {
	$text[$c] = "";
	$c = $c + 1;
}
$q = mysql_query("SELECT * FROM  `warning_active` WHERE `public`='1'");
$rows = mysql_num_rows($q);
if ($rows > 0) {
	$fields = mysql_num_fields($q);
	for ($c = 0; $c < mysql_num_rows($q); $c++) {
		$f = mysql_fetch_array($q);
		$xml->warning->area[$c] = $f['area'] . "\n\r";
		$xml->warning->area[$c]->data = $f['datestamp'] . "\n\r";
		$xml->warning->area[$c]->text = $f['text'] . "\n\r";
	}
	$xml->asXML('xml/warning.xml');
	$xmldb = $xml->asXML();
}
if ($rows == 0) {
	$xml->warning->area[0] = "";
	$xml->warning->area[0]->data = "";
	$xml->warning->area[0]->text = "Опасных явлений не прогнозируется";


	$xml->asXML('xml/warning.xml');
	$xmldb = $xml->asXML();
}
