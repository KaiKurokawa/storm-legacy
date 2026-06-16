<?php
include 'route.php';
if ($x == 1) {
	$xml = simplexml_load_file('xml/ufo_done.xml');
} else {
	$xml = simplexml_load_file($dir_public . 'ufo.xml');
}
$xml_table = simplexml_load_file('xml/table-ufo.xml');
require_once './lib/PHPRtfLite.php';

// registers PHPRtfLite autoloader (spl)
PHPRtfLite::registerAutoloader();
// rtf document instance
$rtf = new PHPRtfLite();
$rtf->setCharset('UTF-8');
$parGreyCenter = new PHPRtfLite_ParFormat(PHPRtfLite_ParFormat::TEXT_ALIGN_CENTER);
//$parGreyCenter->setShading(10);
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

//$sect->writeText('<br><br>');
/*
$table = $sect->addTable(PHPRtfLite_Table::ALIGN_CENTER);

$table->addRows(2, 0.5);
$table->addColumnsList(array(10, 10));
//$table->writeToCell(1, 1, '   ', new PHPRtfLite_Font(10), new PHPRtfLite_ParFormat());
//$table->writeToCell(2, 1, '', new PHPRtfLite_Font(13), new PHPRtfLite_ParFormat());
$table->writeToCell(2, 2, '<br><br>', $Font13, $Form0);
//////////////////////////////////////
*/
$sect->addImage('./img/logo.png', $parGreyCenter, 1.6);

// write text
$sect->writeText('<br> Росгидромет <br>', $Font12);
$sect->writeText('<b>ФГБУ «СЕВЕРО-КАВКАЗСКОЕ УГМС» </b><br>', $Font9);
$sect->writeText('<b>ЕЖЕДНЕВНЫЙ ГИДРОМЕТЕОРОЛОГИЧЕСКИЙ БЮЛЛЕТЕНЬ</b><br>', $Font13);
$sect->writeText('<b>ПО ЮЖНОМУ ФЕДЕРАЛЬНОМУ ОКРУГУ</b><br>', $Font12);

$sect->writeText('<b>№ ' . $xml->number . '                                                 ' . $xml->date . '</b>', $Font12);
//$sect->writeText('<b>'.$xml->number.'</b>', new PHPRtfLite_Font(10), new PHPRtfLite_ParFormat(PHPRtfLite_ParFormat::TEXT_ALIGN_LEFT));


if (file_exists('xml/map_ufo.png')) {
	unlink('xml/map_ufo.png');
}
imagepng(imagecreatefromstring(file_get_contents($dir_public . 'map_ufo.gif')), "xml/map_ufo.png");
chmod($dir_public . 'map_ufo.gif', 00666);

//$sect->addImage('xml/map.png', $parGreyCenter, 16.7);

///////////////////////////////////////////////////////////////////////////////////////////////
//$sect = $rtf->addSection();

///////////////////////////////////////////////////////////////////////////////////////////////////
$xml_mapLegend = simplexml_load_file('xml/MapLegend.xml');
$mapLegend = $xml_mapLegend->legend;
///////////////////////////////////////////////////////////////////////////////////////////////////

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
//$table->addImageToCell(1, 1, 'xml/map_ufo.png', $parGreyCenter, 15.62);
$table->addImageToCell(1, 1, 'xml/map_ufo.png', $parGreyCenter, 15.62);

// ///

$table->mergeCellRange(2, 1, 2, 6);
$table->writeToCell(2, 1, $xml->map->title, $Font11, $FormaC);
//----------
///

$table->mergeCellRange(3, 1, 3, 5);
$table->writeToCell(3, 1, '      Условные обозначения:', $Font11, $Form0);
//----------

$table->addImageToCell(4, 1, './img/light_precipitation.png');
$cell  =  $table->getCell(4, 2);
//$cell -> setCellPaddings(0 , 0, 0, 0);
$table->writeToCell(4, 2, ' - небольшие осадки', $Font9, $Form0);
//-----------
//----------
$table->addImageToCell(5, 1, './img/moderate_precipitation.png');
$cell  =  $table->getCell(5, 2);
$table->writeToCell(5, 2, ' - умеренные осадки', $Font9, $Form0);
//-----------
//-----------
$table->addImageToCell(6, 1, './img/heavy_precipitation.png');
$cell  =  $table->getCell(6, 2);
$table->writeToCell(6, 2, ' - сильные осадки',  $Font9, $Form0);
//-----------
//-----------
$table->addImageToCell(7, 1, './img/heavyOY_precipitation.png');
$cell  =  $table->getCell(7, 2);
$table->writeToCell(7, 2, ' - осадки категории ОЯ',  $Font9, $Form0);
//-----------
/*
$table->addImageToCell(4, 1, './img/smogue.png');
$cell  =  $table -> getCell (4, 2);
//$cell -> setCellPaddings(0 , 0, 0, 0);
$table->writeToCell(4, 2, ' - туман', $Font9, $Form0);
//-----------
//----------
$table->addImageToCell(5, 1, './img/light.png');
$cell  =  $table -> getCell (5, 2);
$table->writeToCell(5, 2, ' - гроза', $Font9, $Form0);
//-----------
//-----------
$table->addImageToCell(6, 1, './img/duststorm.png');
$cell  =  $table -> getCell (6, 2);
$table->writeToCell(6, 2, ' - пыльная буря',  $Font9, $Form0);
//-----------

//----------
$table->addImageToCell(7, 1, './img/wind.png');
$cell  =  $table -> getCell (7, 2);
$table->writeToCell(7, 2, ' - скорость ветра 25 м/с и более', $Font9, $Form0);
//-----------
*/
/*
//----------
$table->addImageToCell(8, 1, './img/okkluzia.png');
$cell  =  $table -> getCell (8, 2);
$table->writeToCell(8, 2, ' - фронт окклюзии (слияние теплого и холодного фронтов)',  $Font9, $Form0);
//-----------
//----------
*/
if ($mapLegend == "winter") {
	$table->addImageToCell(8, 1, './img/wind.png');
	$cell  =  $table->getCell(8, 2);
	$table->writeToCell(8, 2, ' - скорость ветра 25 м/с и более',  $Font9, $Form0);
}
//-----------

//----------
$table->addImageToCell(4, 3, './img/temp_day.png');
$cell  =  $table->getCell(4, 4);
$table->writeToCell(4, 4, ' - температура воздуха днём', $Font9, $Form0);
//-----------
//----------
$table->addImageToCell(5, 3, './img/temp_night.png');
$cell  =  $table->getCell(5, 4);
$table->writeToCell(5, 4, ' - температура воздуха ночью', $Font9, $Form0);
//-----------
//----------
if ($mapLegend == "winter") {
	$table->addImageToCell(6, 3, './img/rainsnow.png');
	$cell  =  $table->getCell(6, 4);
	$table->writeToCell(6, 4, ' - дождь (снег)',  $Font9, $Form0);
} else {
	$table->addImageToCell(6, 3, './img/rain_powerrain.png');
	$cell  =  $table->getCell(6, 4);
	$table->writeToCell(6, 4, ' - дождь (сильный дождь)',  $Font9, $Form0);
}
//-----------
//----------
if ($mapLegend == "winter") {
	$table->addImageToCell(7, 3, './img/hrain.png');
	$cell  =  $table->getCell(7, 4);
	$table->writeToCell(7, 4, ' - сильный дождь (сильный снег)',  $Font9, $Form0);
}
/*
else{
$table->addImageToCell(7, 3, './img/powerrain.png');
$cell  =  $table -> getCell (7, 4);
$table->writeToCell(7, 4, ' - сильный дождь',  $Font9, $Form0);
}
*/
//-----------

//----------
if ($mapLegend == "winter") {
	$table->addImageToCell(8, 3, './img/rainwatersnow.png');
	$cell  =  $table->getCell(8, 4);
	$table->writeToCell(8, 4, ' - дождь с мокрым снегом',  $Font9, $Form0);
} else {
	$table->addImageToCell(7, 3, './img/grade.png');
	$cell  =  $table->getCell(7, 4);
	$table->writeToCell(7, 4, ' - град',  $Font9, $Form0);
}
//
//
//----------



//
//----------
if ($mapLegend == "winter") {
	$table->addImageToCell(4, 5, './img/gololed.png');
	$cell  =  $table->getCell(4, 6);
	$table->writeToCell(4, 6, ' - гололёд', $Font9, $Form0);
} else {
	$table->addImageToCell(4, 5, './img/wind.png');
	$cell  =  $table->getCell(4, 6);
	$table->writeToCell(4, 6, ' - скорость ветра 25 м/с и более', $Font9, $Form0);
}
//
//----------
if ($mapLegend == "winter") {
	$table->addImageToCell(5, 5, './img/metel.png');
	$cell  =  $table->getCell(5, 6);
	$table->writeToCell(5, 6, ' - метель',  $Font9, $Form0);
} else {
	$table->addImageToCell(5, 5, './img/duststorm.png');
	$cell  =  $table->getCell(5, 6);
	$table->writeToCell(5, 6, ' - пыльная буря',  $Font9, $Form0);
}
//
//----------
$table->addImageToCell(6, 5, './img/smogue.png');
$cell  =  $table->getCell(6, 6);
$table->writeToCell(6, 6, ' - туман', $Font9, $Form0);
//
//----------
$table->addImageToCell(7, 5, './img/light.png');
$cell  =  $table->getCell(7, 6);
$table->writeToCell(7, 6, ' - гроза', $Font9, $Form0);
//
if ($mapLegend == "winter") {
	$table->addImageToCell(8, 5, './img/hrainwatersnow.png');
	$cell  =  $table->getCell(8, 6);
	$table->writeToCell(8, 6, ' - сильный дождь с мокрым снегом', $Font9, $Form0);
}
/*
//----------
$table->addImageToCell(8, 5, './img/smogue.png');
$cell  =  $table -> getCell (8, 6);
$table->writeToCell(8, 6, ' - туман', $Font9, $Form0);
//
//----------
$table->addImageToCell(9, 5, './img/light.png');
$cell  =  $table -> getCell (9, 6);
$table->writeToCell(9, 6, ' - гроза', $Font9, $Form0);
//
*/
//$table->mergeCellRange(8, 1, 8, 6);
//$table->addImageToCell(8, 1, 'xml/map.png', $parGreyCenter, 16.7);
///////////////////////////////////////////////////////////////////////////////////////////////

$sect->writeText('<b>ПРЕДУПРЕЖДЕНИЯ ОБ ОПАСНЫХ ЯВЛЕНИЯХ И НЕБЛАГОПРИЯТНЫХ ГИДРОМЕТЕОРОЛОГИЧЕСКИХ УСЛОВИЯХ</b><br>', $Font12, $FormaC);

$sect->writeText('<i><b>' . $xml->warning->text[0] . '</b></i>', $Font12, $Forma);
$sect->writeText('<i><b>' . $xml->warning->text[1] . '</b></i>', $Font12, $Forma);
$sect->writeText('<i><b>' . $xml->warning->text[2] . '</b></i>', $Font12, $Forma);
$sect->writeText('<i><b>' . $xml->warning->text[3] . '</b></i>', $Font12, $Forma);
$sect->writeText('', $Font12, $Forma);
////////////////////////////////////////////////////////////////////////////////////////////////////

/*
//----------- Фактическая погода
$sect = $rtf->addSection();

$sect->writeText('<i><b>'.$xml->real->title.'</b></i>', new PHPRtfLite_Font(11), new PHPRtfLite_ParFormat(PHPRtfLite_ParFormat::TEXT_ALIGN_CENTER));
//-----------таблица фактической погоды


$par = new PHPRtfLite_ParFormat('center');
$par->setBackgroundColor('#192');



$table = $sect->addTable();


$table->addRows(11, 0.4);
$table->addColumnsList(array(3.1, 1.6, 1.6, 1.6, 1.6, 1.6, 1.6, 4.7));
$table->setTextAlignmentForCellRange(center,1,1,11,8);

for ($columnIndex = 1; $columnIndex <= 8; $columnIndex++) {
$cell = $table->getCell(1, $columnIndex);
$cell->setTextAlignment(PHPRtfLite_Table_Cell::TEXT_ALIGN_RIGHT);
$cell->setVerticalAlignment(PHPRtfLite_Table_Cell::VERTICAL_ALIGN_CENTER);

$cell = $table->getCell(2, $columnIndex);
$cell->setTextAlignment(PHPRtfLite_Table_Cell::TEXT_ALIGN_CENTER);
$cell->setVerticalAlignment(PHPRtfLite_Table_Cell::VERTICAL_ALIGN_CENTER);
}




$borderTop = new PHPRtfLite_Border($rtf);
$borderTop->setBorderTop(new PHPRtfLite_Border_Format(2.5, '#FFF'));
$table->setBorderForCellRange($borderTop, 1, 1, 11, 8);
$borderBottom = new PHPRtfLite_Border($rtf);
$borderBottom->setBorderBottom(new PHPRtfLite_Border_Format(2.5, '#FFF'));
$table->setBorderForCellRange($borderBottom, 11, 1, 1, 8);

$borderLeft = new PHPRtfLite_Border($rtf);
$borderLeft->setBorderLeft(new PHPRtfLite_Border_Format(2.5, '#FFF'));
$table->setBorderForCellRange($borderLeft, 1, 1, 11, 8);

$borderRight = new PHPRtfLite_Border($rtf);
$borderRight->setBorderRight(new PHPRtfLite_Border_Format(2.5, '#FFF'));
$table->setBorderForCellRange($borderRight, 1, 8, 11, 8);

$table->mergeCellRange(1, 1, 2, 1);
$table->writeToCell(1, 1, '<b>Пункт наблюдения</b>', new PHPRtfLite_Font(9), new PHPRtfLite_ParFormat(PHPRtfLite_ParFormat::TEXT_ALIGN_CENTER));

$table->mergeCellRange(1, 2, 1, 3);
$table->writeToCell(1, 2, '<b>Температура
воздуха,ºС</b>', new PHPRtfLite_Font(9), new PHPRtfLite_ParFormat('#ff0000'));

$table->writeToCell(2, 2, '<b>Макс.
вче-
рашнего
дня</b>', new PHPRtfLite_Font(9), new PHPRtfLite_ParFormat());

$table->writeToCell(2, 3, '<b>Мин. 
про-
шедшей
ночи</b>', new PHPRtfLite_Font(9), new PHPRtfLite_ParFormat());

$table->mergeCellRange(1, 4, 2, 4);
$table->writeToCell(1, 4, '<b>Макс.
скорость
ветра,
м/с</b>', new PHPRtfLite_Font(9), new PHPRtfLite_ParFormat());

$table->mergeCellRange(1, 5, 1, 7);
$table->writeToCell(1, 5, '<b>Атмосферные
осадки, мм</b>', new PHPRtfLite_Font(9), new PHPRtfLite_ParFormat());

$table->writeToCell(2, 5, '<b>За
сутки</b>', new PHPRtfLite_Font(9), new PHPRtfLite_ParFormat());

$table->writeToCell(2, 6, '<b>С 
начала
месяца</b>', new PHPRtfLite_Font(9), new PHPRtfLite_ParFormat());

$table->writeToCell(2, 7, '<b>Норма </b>', new PHPRtfLite_Font(9), new PHPRtfLite_ParFormat());

$table->mergeCellRange(1, 8, 2, 8);
$table->writeToCell(1, 8, '<b>Явления
погоды</b>', new PHPRtfLite_Font(9), new PHPRtfLite_ParFormat());

$cell = $table->getCell(1, 8);
$cell->setTextAlignment(TEXT_ALIGN_RIGHT);


$table->writeToCell(3, 1, '<b>'.$xml_table->Волгоград->v0.'</b>', new PHPRtfLite_Font(9));
$table->writeToCell(3, 2, $xml_table->Волгоград->v1, new PHPRtfLite_Font(10));
$table->writeToCell(3, 3, $xml_table->Волгоград->v2, new PHPRtfLite_Font(10));
$table->writeToCell(3, 4, $xml_table->Волгоград->v3, new PHPRtfLite_Font(10));
$table->writeToCell(3, 5, $xml_table->Волгоград->v4, new PHPRtfLite_Font(10));
$table->writeToCell(3, 6, $xml_table->Волгоград->v5, new PHPRtfLite_Font(10));
$table->writeToCell(3, 7, $xml_table->Волгоград->vn, new PHPRtfLite_Font(10));
$table->writeToCell(3, 8, $xml_table->Волгоград->v6, new PHPRtfLite_Font(10));

$table->writeToCell(4, 1, '<b>'.$xml_table->Ростов->r0.'</b>', new PHPRtfLite_Font(10));
$table->writeToCell(4, 2, $xml_table->Ростов->r1, new PHPRtfLite_Font(10));
$table->writeToCell(4, 3, $xml_table->Ростов->r2, new PHPRtfLite_Font(10));
$table->writeToCell(4, 4, $xml_table->Ростов->r3, new PHPRtfLite_Font(10));
$table->writeToCell(4, 5, $xml_table->Ростов->r4, new PHPRtfLite_Font(10));
$table->writeToCell(4, 6, $xml_table->Ростов->r5, new PHPRtfLite_Font(10));
$table->writeToCell(4, 7, $xml_table->Ростов->rn, new PHPRtfLite_Font(10));
$table->writeToCell(4, 8, $xml_table->Ростов->r6, new PHPRtfLite_Font(10));

$table->writeToCell(5, 1, '<b>'.$xml_table->Элиста->e0.'</b>', new PHPRtfLite_Font(10));
$table->writeToCell(5, 2, $xml_table->Элиста->e1, new PHPRtfLite_Font(10));
$table->writeToCell(5, 3, $xml_table->Элиста->e2, new PHPRtfLite_Font(10));
$table->writeToCell(5, 4, $xml_table->Элиста->e3, new PHPRtfLite_Font(10));
$table->writeToCell(5, 5, $xml_table->Элиста->e4, new PHPRtfLite_Font(10));
$table->writeToCell(5, 6, $xml_table->Элиста->e5, new PHPRtfLite_Font(10));
$table->writeToCell(5, 7, $xml_table->Элиста->en, new PHPRtfLite_Font(10));
$table->writeToCell(5, 8, $xml_table->Элиста->e6, new PHPRtfLite_Font(10));

$table->writeToCell(6, 1, '<b>'.$xml_table->Астрахань->a0.'</b>', new PHPRtfLite_Font(10));
$table->writeToCell(6, 2, $xml_table->Астрахань->a1, new PHPRtfLite_Font(10));
$table->writeToCell(6, 3, $xml_table->Астрахань->a2, new PHPRtfLite_Font(10));
$table->writeToCell(6, 4, $xml_table->Астрахань->a3, new PHPRtfLite_Font(10));
$table->writeToCell(6, 5, $xml_table->Астрахань->a4, new PHPRtfLite_Font(10));
$table->writeToCell(6, 6, $xml_table->Астрахань->a5, new PHPRtfLite_Font(10));
$table->writeToCell(6, 7, $xml_table->Астрахань->an, new PHPRtfLite_Font(10));
$table->writeToCell(6, 8, $xml_table->Астрахань->a6, new PHPRtfLite_Font(10));

$table->writeToCell(7, 1, '<b>'.$xml_table->Краснодар->k0.'</b>', new PHPRtfLite_Font(10));
$table->writeToCell(7, 2, $xml_table->Краснодар->k1, new PHPRtfLite_Font(10));
$table->writeToCell(7, 3, $xml_table->Краснодар->k2, new PHPRtfLite_Font(10));
$table->writeToCell(7, 4, $xml_table->Краснодар->k3, new PHPRtfLite_Font(10));
$table->writeToCell(7, 5, $xml_table->Краснодар->k4, new PHPRtfLite_Font(10));
$table->writeToCell(7, 6, $xml_table->Краснодар->k5, new PHPRtfLite_Font(10));
$table->writeToCell(7, 7, $xml_table->Краснодар->kn, new PHPRtfLite_Font(10));
$table->writeToCell(7, 8, $xml_table->Краснодар->k6, new PHPRtfLite_Font(10));

$table->writeToCell(8, 1, '<b>'.$xml_table->Майкоп->m0.'</b>', new PHPRtfLite_Font(10));
$table->writeToCell(8, 2, $xml_table->Майкоп->m1, new PHPRtfLite_Font(10));
$table->writeToCell(8, 3, $xml_table->Майкоп->m2, new PHPRtfLite_Font(10));
$table->writeToCell(8, 4, $xml_table->Майкоп->m3, new PHPRtfLite_Font(10));
$table->writeToCell(8, 5, $xml_table->Майкоп->m4, new PHPRtfLite_Font(10));
$table->writeToCell(8, 6, $xml_table->Майкоп->m5, new PHPRtfLite_Font(10));
$table->writeToCell(8, 7, $xml_table->Майкоп->mn, new PHPRtfLite_Font(10));
$table->writeToCell(8, 8, $xml_table->Майкоп->m6, new PHPRtfLite_Font(10));

$table->writeToCell(9, 1, '<b>'.$xml_table->Цимлянск->c0.'</b>', new PHPRtfLite_Font(10));
$table->writeToCell(9, 2, $xml_table->Цимлянск->c1, new PHPRtfLite_Font(10));
$table->writeToCell(9, 3, $xml_table->Цимлянск->c2, new PHPRtfLite_Font(10));
$table->writeToCell(9, 4, $xml_table->Цимлянск->c3, new PHPRtfLite_Font(10));
$table->writeToCell(9, 5, $xml_table->Цимлянск->c4, new PHPRtfLite_Font(10));
$table->writeToCell(9, 6, $xml_table->Цимлянск->c5, new PHPRtfLite_Font(10));
$table->writeToCell(9, 7, $xml_table->Цимлянск->cn, new PHPRtfLite_Font(10));
$table->writeToCell(9, 8, $xml_table->Цимлянск->c6, new PHPRtfLite_Font(10));

$table->writeToCell(10, 1, '<b>'.$xml_table->Новороссийск->n0.'</b>', new PHPRtfLite_Font(10));
$table->writeToCell(10, 2, $xml_table->Новороссийск->n1, new PHPRtfLite_Font(10));
$table->writeToCell(10, 3, $xml_table->Новороссийск->n2, new PHPRtfLite_Font(10));
$table->writeToCell(10, 4, $xml_table->Новороссийск->n3, new PHPRtfLite_Font(10));
$table->writeToCell(10, 5, $xml_table->Новороссийск->n4, new PHPRtfLite_Font(10));
$table->writeToCell(10, 6, $xml_table->Новороссийск->n5, new PHPRtfLite_Font(10));
$table->writeToCell(10, 7, $xml_table->Новороссийск->nn, new PHPRtfLite_Font(10));
$table->writeToCell(10, 8, $xml_table->Новороссийск->n6, new PHPRtfLite_Font(10));

$table->writeToCell(11, 1, '<b>'.$xml_table->Сочи->s0.'</b>', new PHPRtfLite_Font(10));
$table->writeToCell(11, 2, $xml_table->Сочи->s1, new PHPRtfLite_Font(10));
$table->writeToCell(11, 3, $xml_table->Сочи->s2, new PHPRtfLite_Font(10));
$table->writeToCell(11, 4, $xml_table->Сочи->s3, new PHPRtfLite_Font(10));
$table->writeToCell(11, 5, $xml_table->Сочи->s4, new PHPRtfLite_Font(10));
$table->writeToCell(11, 6, $xml_table->Сочи->s5, new PHPRtfLite_Font(10));
$table->writeToCell(11, 7, $xml_table->Сочи->sn, new PHPRtfLite_Font(10));
$table->writeToCell(11, 8, $xml_table->Сочи->s6, new PHPRtfLite_Font(10));


$table->setBackgroundForCellRange('#cccccc', 1, 1, 1, 8);
$table->setBackgroundForCellRange('#cccccc', 2, 1, 2, 8);
$table->setBackgroundForCellRange('#e8e8e8', 3, 1, 3, 8);
$table->setBackgroundForCellRange('#cccccc', 4, 1, 4, 8);
$table->setBackgroundForCellRange('#e8e8e8', 5, 1, 5, 8);
$table->setBackgroundForCellRange('#cccccc', 6, 1, 6, 8);
$table->setBackgroundForCellRange('#e8e8e8', 7, 1, 7, 8);
$table->setBackgroundForCellRange('#cccccc', 8, 1, 8, 8);
$table->setBackgroundForCellRange('#e8e8e8', 9, 1, 9, 8);
$table->setBackgroundForCellRange('#cccccc', 10, 1, 10, 8);
$table->setBackgroundForCellRange('#e8e8e8', 11, 1, 11, 8);


*/
////////////////////////////////////////////////////////////////////////////////////ОБЗОР  ПОГОДЫ ПРОШЕДШИХ СУТОК
$sect = $rtf->addSection();
$report = mb_convert_case($xml->report->title, MB_CASE_UPPER, "UTF-8");
$sect->writeText('<i><b>' . $report . '</b></i>', $Font12, $FormaC);
$sect->writeText($xml->report->text, $Font14, $Forma);


/*
/////////////////////////////////////////////////////////////////////////////////////Агро
if($xml->agro->text!=''){
	$sect = $rtf->addSection();
	$agro = mb_convert_case($xml->agro->title, MB_CASE_UPPER, "UTF-8");
	$sect->writeText('<i><b>'.$agro.'</b></i>', new PHPRtfLite_Font(11), new PHPRtfLite_ParFormat(PHPRtfLite_ParFormat::TEXT_ALIGN_CENTER));
	$sect->writeText($xml->agro->text, new PHPRtfLite_Font(14), new PHPRtfLite_ParFormat());
}
*/
/////////////////////////////////////////////////////////////////////////////////////раздел снежного покрова
if ($xml->montain->text != '') {
	$montain = mb_convert_case($xml->montain->title, MB_CASE_UPPER, "UTF-8");
	$sect->writeText('<br><i><b>' . $montain . '</b></i>', $Font12, $FormaC);
	$sect->writeText($xml->montain->text, $Font14, $Forma);
}

/////////////////////////////////////////////////////////////////////////////////////ПРОГНОЗ  ПОГОДЫ 
//$sect = $rtf->addSection();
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

/////////////////////////////////////////////////////////////////////////////////////ГИДРОЛОГИЧЕСКАЯ ОБСТАНОВКА
$sect = $rtf->addSection();
$rivers = mb_convert_case($xml->rivers->title, MB_CASE_UPPER, "UTF-8");
$sect->writeText('<i><b><br><br>' . $rivers . '</b></i>', $Font12, $FormaC);

$sect->writeText($xml->rivers->text[0], $Font14, $Forma);

/////////////////////////////////////////////////////////////////////////////////////СОСТОЯНИЯ МОРЕЙ
$seareport = mb_convert_case($xml->seareport->title, MB_CASE_UPPER, "UTF-8");
$sect->writeText('<i><b>' . $seareport . '</b></i>', $Font12, $FormaC);

$sect->writeText($xml->seareport->text[0], $Font14, $Forma);

$sect->writeText('<br><br>');

/////////////////////////////////////////////////////////////////////////////////////Прогноз погоды и состояния морей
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


/////////////////////////////////////////////////////////////////////////////////////Агро
if ($xml->agro->text != '') {
	//	$sect = $rtf->addSection();
	$agro = mb_convert_case($xml->agro->title, MB_CASE_UPPER, "UTF-8");
	$sect->writeText('<i><b>' . $agro . '</b></i>', $Font12, $FormaC);
	$sect->writeText($xml->agro->text, $Font14, $Forma);
}


/////////////////////////////////////////////////////////////////////////////////////ЗАГРЯЗНЕНИЯ ОКРУЖАЮЩЕЙ СРЕДЫ
$envwaste = mb_convert_case($xml->envwaste->title, MB_CASE_UPPER, "UTF-8");
$sect->writeText('<i><b><br><br>' . $envwaste . '</b></i>', $Font12, $FormaC);
$sect->writeText($xml->envwaste->text[0], $Font14, $Forma);
$sect->writeText($xml->envwaste->text[1], $Font14, $Forma);
$sect->writeText('<br>');


if (isset($_POST['signature'])) {
	$signature = $_POST['signature'];
	$xml_signature = simplexml_load_file('xml/signature.xml');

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

$date_now = date('Y-m-d');
$rtf->save($dir_public . 'bulletins/today/' . 'UFO-' . $date_now . '.rtf');
