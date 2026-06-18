<?php
date_default_timezone_set("UTC");

$dateFormat = "Y-m-d H:i";

$mtime = filemtime($f);

$dir = 'xml/xml_parts/';

$f = scandir($dir);



$fl = "xml/xml_parts/" . $file;
if ($file == "ufo_regions.xml") {
	$file = "ufo_ROSTOV.xml";
}
if (date('Y-m-d') !== date('Y-m-d', filemtime($fl))) {
	echo "<tr><td style= 'background: Crimson;'> Файл $file</td><td style= 'background: Crimson;'>Изменен: " . date($dateFormat, filemtime($fl)) . "</td></tr>";
}
if (date('Y-m-d') == date('Y-m-d', filemtime($fl))) {
	echo "<tr><td style= 'background: LimeGreen;'>Файл $file</td><td style= 'background: LimeGreen;'> Изменен: " . date($dateFormat, filemtime($fl)) . "</td></tr>";
}
