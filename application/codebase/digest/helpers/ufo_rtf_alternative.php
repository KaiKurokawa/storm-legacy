<?php
require_once __DIR__ . "/../../common/bootstrap.php";
require_once __DIR__ . "/../../common/storage/buffer_document.php";
require_once __DIR__ . "/../../common/paths.php";
if ($x == 1) {
	$xml = bufferOpen('xml/ufo_done.xml');
} else {
	$xml = bufferOpen($dir_public . 'ufo.xml');
}
$xml_table = bufferOpen('xml/table-ufo.xml');
require_once __DIR__ . "/../../common/libraries/rtf_lite/PHPRtfLite.php";

PHPRtfLite::registerAutoloader();
// rtf document instance
$rtf = new PHPRtfLite();
$rtf->setCharset('UTF-8');
$parGreyCenter = new PHPRtfLite_ParFormat(PHPRtfLite_ParFormat::TEXT_ALIGN_CENTER);
$FormaC = new PHPRtfLite_ParFormat(PHPRtfLite_ParFormat::TEXT_ALIGN_CENTER);
$Form0 = new PHPRtfLite_ParFormat();
$Forma = new PHPRtfLite_ParFormat();
$Forma->setIndentFirstLine(1.25);
$Font14 = new PHPRtfLite_Font(14);
$Font13 = new PHPRtfLite_Font(13);
$Font12 = new PHPRtfLite_Font(12);
$Font11 = new PHPRtfLite_Font(11);
$Font9 = new PHPRtfLite_Font(9);
$Font8 = new PHPRtfLite_Font(8);

$sect = $rtf->addSection();

$sect->addImage(__DIR__ . "/../../data/static/images/logo.png", $parGreyCenter, 1.6);

// write text
$sect->writeText('<br> Росгидромет <br>', $Font12);
$sect->writeText('<b>ФГБУ «СЕВЕРО-КАВКАЗСКОЕ УГМС» </b><br>', $Font9);
$sect->writeText('<b>ЕЖЕДНЕВНЫЙ ГИДРОМЕТЕОРОЛОГИЧЕСКИЙ БЮЛЛЕТЕНЬ</b><br>', $Font13);
$sect->writeText('<b>ПО ЮЖНОМУ ФЕДЕРАЛЬНОМУ ОКРУГУ</b><br>', $Font12);

$sect->writeText('<b>№ ' . $xml->number . '                                                 ' . $xml->date . '</b>', $Font12);


if (file_exists($dir_public . 'map_ufo.png')) {
	unlink($dir_public . 'map_ufo.png');
}
ensureStorageParent($dir_public . 'map_ufo.png');
imagepng(imagecreatefromstring(file_get_contents($dir_public . 'map_ufo.gif')), $dir_public . 'map_ufo.png');
chmod($dir_public . 'map_ufo.gif', 00666);

$xml_mapLegend = bufferOpen('xml/MapLegend.xml');
$mapLegend = $xml_mapLegend->legend;

$table = $sect->addTable(PHPRtfLite_Table::ALIGN_CENTER);

if ($mapLegend == "winter") {
	$table->addRows(8, 0.5);
} else {
	$table->addRows(7, 0.5);
}

$table->addColumnsList(array(1, 4.5, 2, 4.7, 1, 2.4));

$borderTop = new PHPRtfLite_Border($rtf);
$FormBord = new PHPRtfLite_Border_Format(1, '#060606');
$borderTop->setBorderTop($FormBord);
$table->setBorderForCellRange($borderTop, 1, 1, 1, 6);
$borderBottom = new PHPRtfLite_Border($rtf);
$borderBottom->setBorderBottom($FormBord);
$table->setBorderForCellRange($borderBottom, 9, 1, 9, 6);

$borderLeft = new PHPRtfLite_Border($rtf);
$borderLeft->setBorderLeft($FormBord);
$table->setBorderForCellRange($borderLeft, 1, 1, 9, 1);

$borderRight = new PHPRtfLite_Border($rtf);
$borderRight->setBorderRight($FormBord);
$table->setBorderForCellRange($borderRight, 1, 6, 9, 6);

$table->mergeCellRange(1, 1, 1, 6);
$table->addImageToCell(1, 1, $dir_public . 'map_ufo.png', $parGreyCenter, 15.62);

$table->mergeCellRange(2, 1, 2, 6);
$table->writeToCell(2, 1, $xml->map->title, $Font11, $FormaC);


$table->mergeCellRange(3, 1, 3, 5);
$table->writeToCell(3, 1, '      Условные обозначения:', $Font11, $Form0);

$table->addImageToCell(4, 1, __DIR__ . "/../resources/images/weather_symbols/light_precipitation.png");
$cell  =  $table->getCell(4, 2);
$table->writeToCell(4, 2, ' - небольшие осадки', $Font9, $Form0);
$table->addImageToCell(5, 1, __DIR__ . "/../resources/images/weather_symbols/moderate_precipitation.png");
$cell  =  $table->getCell(5, 2);
$table->writeToCell(5, 2, ' - умеренные осадки', $Font9, $Form0);
$table->addImageToCell(6, 1, __DIR__ . "/../resources/images/weather_symbols/heavy_precipitation.png");
$cell  =  $table->getCell(6, 2);
$table->writeToCell(6, 2, ' - сильные осадки',  $Font9, $Form0);
$table->addImageToCell(7, 1, __DIR__ . "/../resources/images/weather_symbols/heavyOY_precipitation.png");
$cell  =  $table->getCell(7, 2);
$table->writeToCell(7, 2, ' - осадки категории ОЯ',  $Font9, $Form0);

if ($mapLegend == "winter") {
	$table->addImageToCell(8, 1, __DIR__ . "/../resources/images/weather_symbols/wind.png");
	$cell  =  $table->getCell(8, 2);
	$table->writeToCell(8, 2, ' - скорость ветра 25 м/с и более',  $Font9, $Form0);
}
$table->addImageToCell(4, 3, __DIR__ . "/../resources/images/weather_symbols/temp_day.png");
$cell  =  $table->getCell(4, 4);
$table->writeToCell(4, 4, ' - температура воздуха днём', $Font9, $Form0);
$table->addImageToCell(5, 3, __DIR__ . "/../resources/images/weather_symbols/temp_night.png");
$cell  =  $table->getCell(5, 4);
$table->writeToCell(5, 4, ' - температура воздуха ночью', $Font9, $Form0);
if ($mapLegend == "winter") {
	$table->addImageToCell(6, 3, __DIR__ . "/../resources/images/weather_symbols/rainsnow.png");
	$cell  =  $table->getCell(6, 4);
	$table->writeToCell(6, 4, ' - дождь (снег)',  $Font9, $Form0);
} else {
	$table->addImageToCell(6, 3, __DIR__ . "/../resources/images/weather_symbols/rain_powerrain.png");
	$cell  =  $table->getCell(6, 4);
	$table->writeToCell(6, 4, ' - дождь (сильный дождь)',  $Font9, $Form0);
}
if ($mapLegend == "winter") {
	$table->addImageToCell(7, 3, __DIR__ . "/../resources/images/weather_symbols/hrain.png");
	$cell  =  $table->getCell(7, 4);
	$table->writeToCell(7, 4, ' - сильный дождь (сильный снег)',  $Font9, $Form0);
}
if ($mapLegend == "winter") {
	$table->addImageToCell(8, 3, __DIR__ . "/../resources/images/weather_symbols/rainwatersnow.png");
	$cell  =  $table->getCell(8, 4);
	$table->writeToCell(8, 4, ' - дождь с мокрым снегом',  $Font9, $Form0);
} else {
	$table->addImageToCell(7, 3, __DIR__ . "/../resources/images/weather_symbols/grade.png");
	$cell  =  $table->getCell(7, 4);
	$table->writeToCell(7, 4, ' - град',  $Font9, $Form0);
}
if ($mapLegend == "winter") {
	$table->addImageToCell(4, 5, __DIR__ . "/../resources/images/weather_symbols/gololed.png");
	$cell  =  $table->getCell(4, 6);
	$table->writeToCell(4, 6, ' - гололёд', $Font9, $Form0);
} else {
	$table->addImageToCell(4, 5, __DIR__ . "/../resources/images/weather_symbols/wind.png");
	$cell  =  $table->getCell(4, 6);
	$table->writeToCell(4, 6, ' - скорость ветра 25 м/с и более', $Font9, $Form0);
}
if ($mapLegend == "winter") {
	$table->addImageToCell(5, 5, __DIR__ . "/../resources/images/weather_symbols/metel.png");
	$cell  =  $table->getCell(5, 6);
	$table->writeToCell(5, 6, ' - метель',  $Font9, $Form0);
} else {
	$table->addImageToCell(5, 5, __DIR__ . "/../resources/images/weather_symbols/duststorm.png");
	$cell  =  $table->getCell(5, 6);
	$table->writeToCell(5, 6, ' - пыльная буря',  $Font9, $Form0);
}
$table->addImageToCell(6, 5, __DIR__ . "/../resources/images/weather_symbols/smogue.png");
$cell  =  $table->getCell(6, 6);
$table->writeToCell(6, 6, ' - туман', $Font9, $Form0);
$table->addImageToCell(7, 5, __DIR__ . "/../resources/images/weather_symbols/light.png");
$cell  =  $table->getCell(7, 6);
$table->writeToCell(7, 6, ' - гроза', $Font9, $Form0);

if ($mapLegend == "winter") {
	$table->addImageToCell(8, 5, __DIR__ . "/../resources/images/weather_symbols/hrainwatersnow.png");
	$cell  =  $table->getCell(8, 6);
	$table->writeToCell(8, 6, ' - сильный дождь с мокрым снегом', $Font9, $Form0);
}

$sect->writeText('<b>ПРЕДУПРЕЖДЕНИЯ ОБ ОПАСНЫХ ЯВЛЕНИЯХ И НЕБЛАГОПРИЯТНЫХ ГИДРОМЕТЕОРОЛОГИЧЕСКИХ УСЛОВИЯХ</b><br>', $Font12, $FormaC);

$sect->writeText('<i><b>' . $xml->warning->text[0] . '</b></i>', $Font12, $Forma);
$sect->writeText('<i><b>' . $xml->warning->text[1] . '</b></i>', $Font12, $Forma);
$sect->writeText('<i><b>' . $xml->warning->text[2] . '</b></i>', $Font12, $Forma);
$sect->writeText('<i><b>' . $xml->warning->text[3] . '</b></i>', $Font12, $Forma);
$sect->writeText('', $Font12, $Forma);

//ОБЗОР  ПОГОДЫ ПРОШЕДШИХ СУТОК
$sect = $rtf->addSection();
$report = mb_convert_case($xml->report->title, MB_CASE_UPPER, "UTF-8");
$sect->writeText('<i><b>' . $report . '</b></i>', $Font12, $FormaC);
$sect->writeText($xml->report->text, $Font14, $Forma);


//раздел снежного покрова
if ($xml->montain->text != '') {
	$montain = mb_convert_case($xml->montain->title, MB_CASE_UPPER, "UTF-8");
	$sect->writeText('<br><i><b>' . $montain . '</b></i>', $Font12, $FormaC);
	$sect->writeText($xml->montain->text, $Font14, $Forma);
}

//ПРОГНОЗ  ПОГОДЫ 
$regions = mb_convert_case($xml->regions->title[0], MB_CASE_UPPER, "UTF-8");
$sect->writeText('<br><i><b>' . $regions . '</b></i>', $Font12, $FormaC);

$regions2 = mb_convert_case($xml->regions->title[1], MB_CASE_UPPER, "UTF-8");

$sect->writeText($xml->regions->text[0], $Font14, $Forma);

$sect->writeText('<br><i><b>' . $regions2 . '</b></i>', $Font12, $FormaC);

$sect->writeText($xml->regions->text[1], $Font14, $Forma);
$sect->writeText($xml->regions->text[2], $Font14, $Forma);
$sect->writeText($xml->regions->text[3], $Font14, $Forma);
$sect->writeText($xml->regions->text[4], $Font14, $Forma);
$sect->writeText('', $Font12, $Forma);

//ГИДРОЛОГИЧЕСКАЯ ОБСТАНОВКА
$sect = $rtf->addSection();
$rivers = mb_convert_case($xml->rivers->title, MB_CASE_UPPER, "UTF-8");
$sect->writeText('<i><b><br><br>' . $rivers . '</b></i>', $Font12, $FormaC);

$sect->writeText($xml->rivers->text[0], $Font14, $Forma);

//СОСТОЯНИЯ МОРЕЙ
$seareport = mb_convert_case($xml->seareport->title, MB_CASE_UPPER, "UTF-8");
$sect->writeText('<i><b>' . $seareport . '</b></i>', $Font12, $FormaC);

$sect->writeText($xml->seareport->text[0], $Font14, $Forma);

$sect->writeText('<br><br>');

//Прогноз погоды и состояния морей
$seaforecast = mb_convert_case($xml->seaforecast->title, MB_CASE_UPPER, "UTF-8");
$sect->writeText('<i><b>' . $seaforecast . '</b></i><br>', $Font12, $FormaC);

$table = $sect->addTable();

$table->addRows(3, 0.7);
$table->addColumnsList(array(5, 14));
$table->writeToCell(1, 1, $xml->seaforecast->sea[0]->name, $Font12, $FormaC);
$table->writeToCell(1, 2, $xml->seaforecast->sea[0]->text, $Font14);

$table->writeToCell(2, 1, $xml->seaforecast->sea[1]->name, $Font12, $FormaC);
$table->writeToCell(2, 2, $xml->seaforecast->sea[1]->text, $Font14);

$table->writeToCell(3, 1, $xml->seaforecast->sea[2]->name, $Font12, $FormaC);
$table->writeToCell(3, 2, $xml->seaforecast->sea[2]->text, $Font14);


//Агро
if ($xml->agro->text != '') {
	$agro = mb_convert_case($xml->agro->title, MB_CASE_UPPER, "UTF-8");
	$sect->writeText('<i><b>' . $agro . '</b></i>', $Font12, $FormaC);
	$sect->writeText($xml->agro->text, $Font14, $Forma);
}


//ЗАГРЯЗНЕНИЯ ОКРУЖАЮЩЕЙ СРЕДЫ
$envwaste = mb_convert_case($xml->envwaste->title, MB_CASE_UPPER, "UTF-8");
$sect->writeText('<i><b><br><br>' . $envwaste . '</b></i>', $Font12, $FormaC);
$sect->writeText($xml->envwaste->text[0], $Font14, $Forma);
$sect->writeText($xml->envwaste->text[1], $Font14, $Forma);
$sect->writeText('<br>');


if (isset($_POST['signature'])) {
	$signature = $_POST['signature'];
	$xml_signature = bufferOpen('xml/signature.xml');

	if ($signature == 0) {
		$sect->writeText($xml_signature->sub[0], $Font14, $FormaC);
	}
	if ($signature == 1) {
		$sect->writeText($xml_signature->sub[1], $Font14, $FormaC);
	}
	if ($signature == 2) {
		$sect->writeText($xml_signature->sub[2], $Font14, $FormaC);
	}
	if ($signature == 3) {
		$sect->writeText($xml_signature->sub[3], $Font14, $FormaC);
	}
	if ($signature == 4) {
		$sect->writeText($xml_signature->sub[4], $Font14, $FormaC);
	}
}

if (isset($signature_ufo)) {
	$sect->writeText($signature_ufo, $Font14, $FormaC);
}


$login = $_SESSION['login'];
$result = mysql_query("SELECT * FROM users WHERE login='$login'"); //извлекаем из базы все данные о пользователе с введенным логином
$myrow = mysql_fetch_array($result);
if (!empty($myrow['name'])) {
	$sect->writeText('<br><br><br><br><br> Исполнитель:  ' . $myrow['name'], $Font8, $Forma);
}

$digest_date = new DateTime('now', new DateTimeZone(appConfig('timezones', 'local')));
$digest_dir = $dir_public . $artifact_suffixes['digest'] . $digest_date->format('Y/m/d') . '/';
ensureStorageDirectory($digest_dir);
$rtf->save($digest_dir . 'digest_ufo_test_' . $digest_date->format('Y-m-d') . '.rtf');
