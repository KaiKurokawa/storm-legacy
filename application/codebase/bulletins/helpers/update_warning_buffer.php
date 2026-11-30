<?php
require_once __DIR__ . "/../../common/bootstrap.php";
// Опубликованные предупреждения хранятся в общей записи буфера.
require_once __DIR__ . "/../../common/storage/buffer_document.php";
$xml = bufferOpen('warning');
$xml->warning->area->clear();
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
	bufferWrite($xml);
}
if ($rows == 0) {
	$xml->warning->area[0] = "";
	$xml->warning->area[0]->data = "";
	$xml->warning->area[0]->text = "Опасных явлений не прогнозируется";


	bufferWrite($xml);
}
