<?php
date_default_timezone_set("UTC");
//SE $dateFormat = "d-m-Y H:m";
$dateFormat = "d-m-Y H:i";

$mtime = filemtime($f);

$dir = 'xml/xml_parts/';

$f = scandir($dir);

echo "<table align='right' style= 'width: 19%; align: left; color: white; font-size: 8pt; padding: 2px;'><br><H5>
<caption>Таблица изменения файлов разделов</caption></H5><p>
<H5><tr><td style= 'background: DarkSlateGrey; height: 10px;' colspan='2'>Для загрузки доступны только актуальные данные(зеленая заливка)</td></tr>
<tr><td style= 'background: SteelBlue; height: 10px;'>Имя файла</p></td><td style= 'background: SteelBlue; height: 10px;'>Дата редактирования</td></tr>";

foreach ($f as $file) {
	if (preg_match('/\.(xml)/', $file)) {

		$fl = "xml/xml_parts/" . $file;
		if ($file == "ufo_regions.xml") {
			$file = "ufo_ROSTOV.xml";
		}
		if (date('d-m-Y') !== date('d-m-Y', filemtime($fl))) {
			echo "<tr><td style= 'background: Crimson; height: 10px;'>$file</td><td style= 'background: Crimson; height: 10px;'>" . date($dateFormat, filemtime($fl)) . "</td></tr>";
		}
		if (date('d-m-Y') == date('d-m-Y', filemtime($fl))) {
			echo "<tr><td style= 'background: LimeGreen; height: 10px;'>$file</td><td style= 'background: LimeGreen; height: 10px;'>" . date($dateFormat, filemtime($fl)) . "</td></tr>";
		}
	}
}
