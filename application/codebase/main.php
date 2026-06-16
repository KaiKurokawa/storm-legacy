<?php
session_start();
if (!isset($_SESSION['login']) or ($_SESSION['access'] == "agro") or ($_SESSION['access'] == "regions") or ($_SESSION['access'] == "rivers") or ($_SESSION['access'] == "sea") or ($_SESSION['access'] == "envwaste") or ($_SESSION['access'] == "synop")) {
	header("Location: index.php");
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
	<title>СК УГМС Отчет ЮФО</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="style.css" type="text/css">
</head>

<body style="font-family:Tahoma;">


	<div id="navigation" align="center" style=" background-color:#206080;">

		<img alt="" src="./ugms/ugms.png" height="70px" width="70px" border="0" align="center">
		<br>
		<H3>
			<p align="center" style="color:#FFF" ;>Федеральное государственное бюджетное учреждение <br>«Северо-Кавказское управление по гидрометеорологии и мониторингу окружающей среды»</p>
		</H3>
		<br>
		<H4>
			<a href="/ufo.php">Новый выпуск по ЮФО</a>
			<a href="/skfo.php">Новый выпуск по СКФО</a>
			<a href="/warning.php">Опасные явления</a>
			<a href='/informations.php'>Донесения</a>
			<a href="/logout.php">Выход</a>
		</H4>

	</div>
	<?php
	echo "<H5>  <p align=right text-color:#ffffff> Выполнен вход под уч.записью: " . $_SESSION['login'] . "</p</H5>";
	?>




	<div id="content">

		<?php
		date_default_timezone_set("UTC");
		//header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');
		//header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');
		//echo "<html><head><title>ssi</title><link rel=stylesheet href=style.css></head></html>";

		//Файл ufodaily.xml содержит XML-документ с корневым элементом 
		//и, по крайней мере, элемент /[root]/title.

		setlocale(LC_ALL, 'ru_RU.utf-8');







		if (empty($_POST['public_all']) and empty($_POST['publicrtf'])) {

			echo "<br><br><H1><p align=center >Отчет для публикации</p></H1>";
			include 'dbconn.php';
			include 'route.php';


			//UFO
			if (file_exists('xml/ufo_done.xml')) {
				$xml = simplexml_load_file('xml/ufotest.xml');

				echo "<br><br><H2><p align=center >ЮФО</p></H2>";
				echo "<table align=center text-align=center bgcolor='afffaa'><p align=left >
<H3><tr align=left ><td align=center>Номер выпуска: {$xml->number}</H3> </p></td></tr>";
				echo "<p><H3><tr><td>Дата составления выпуска:  {$xml->date} {$xml->time}</H3></caption></p></td></tr></table>";

				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел предупреждения об опасных явлениях и неблагоприятных условиях </caption></H3><p>
<H5><tr><td>{$xml->warning->title}</p></td></tr>";
				echo "<p align=center><H5><tr><td>{$xml->warning->text}</p></p></td></tr></table>";


				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел фактической погоды за период</caption></H3><p>
<H5><tr><td> {$xml->real->title}  </p></td></tr>";
				//echo "<p><H5><tr><td>Значения фактической погоды <br>{$xml->real->data}</p></td></tr></table>";

				//--------------чтение xml

				$xml_t_ufo = simplexml_load_file('xml/table-ufo.xml');
				$date_M = date('F');

				//------------------------------------------


				$monthes = array(
					'01' => 'Январь',
					'02' => 'Февраль',
					'03' => 'Март',
					'04' => 'Апрель',
					'05' => 'Май',
					'06' => 'Июнь',
					'07' => 'Июль',
					'08' => 'Август',
					'09' => 'Сентябрь',
					'10' => 'Октябрь',
					'11' => 'Ноябрь',
					'12' => 'Декабрь'
				);



				$date_now = date('j-m-Y');
				$date_array_now = explode("-", $date_now);
				$m_now = $date_array_now[1];
				$date_v4era = $date_array_now[0] - 1;
				$date_zavtra = $date_array_now[0] + 1;
				$date_posle = $date_array_now[0] + 3;
				$segodnya = $date_array_now[0] . " " . $monthes[$m_now] . " " . $date_array_now[2] . " г.";
				$zavtra = $date_zavtra . " " . $monthes[$m_now] . " " . $date_array_now[2] . " г.";



				//--------------формирование таблицы по городам
				echo "<table align='center' border='0' cellspacing='0' cellpdding='0' width='100%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<tr style='background-color: rgb(242,253,255);'>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)' rowspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Пункт наблюдения</div>
</td>
<td width='24%' style='border: 1px solid; border-color: rgb(37,43,78)' colspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Температура воздуха,С</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)' rowspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Макс. скорость ветра, м/с</div></td>
<td width='24%' style='border: 1px solid; border-color: rgb(37,43,78)' colspan='3'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Атмосферные осадки, мм</div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)' rowspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Явления погоды</div></td></tr>
<tr style='background-color: rgb(242,253,255);'>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Макс. вчерашнего дня</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Мин. прошедшей ночи</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>За сутки</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>С  начала месяца</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Норма (" . $monthes[$m_now] . ") </div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Волгоград->v0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Волгоград->v1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Волгоград->v2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Волгоград->v3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Волгоград->v4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Волгоград->v5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Волгоград->vn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Волгоград->v6}</td></tr>

<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Ростов->r0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Ростов->r1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Ростов->r2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Ростов->r3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Ростов->r4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Ростов->r5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Ростов->rn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Ростов->r6}</td></tr>

<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Элиста->e0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Элиста->e1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Элиста->e2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Элиста->e3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Элиста->e4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Элиста->e5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Элиста->en}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Элиста->e6}</td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Астрахань->a0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Астрахань->a1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Астрахань->a2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Астрахань->a3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Астрахань->a4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Астрахань->a5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Астрахань->an}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Астрахань->a6}</td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Краснодар->k0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Краснодар->k1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Краснодар->k2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Краснодар->k3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Краснодар->k4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Краснодар->k5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Краснодар->kn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Краснодар->k6}</td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Майкоп->m0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Майкоп->m1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Майкоп->m2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Майкоп->m3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Майкоп->m4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Майкоп->m5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Майкоп->mn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Майкоп->m6}</td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Цимлянск->c0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Цимлянск->c1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Цимлянск->c2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Цимлянск->c3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Цимлянск->c4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Цимлянск->c5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Цимлянск->cn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Цимлянск->c6}</td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Новороссийск->n0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Новороссийск->n1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Новороссийск->n2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Новороссийск->n3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Новороссийск->n4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Новороссийск->n5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Новороссийск->nn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Новороссийск->n6}</td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Сочи->s0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Сочи->s1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Сочи->s2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Сочи->s3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Сочи->s4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Сочи->s5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Сочи->sn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Сочи->s6}</td></tr></table>";


				//--------------



				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел обзора погоды</caption></H3><p>
<H5><tr><td> {$xml->report->title} </p></td></tr>";
				echo "<p><H5><tr><td>Текстовый абзац раздела <br>{$xml->report->text[0]}</p></td></tr></table>";

				echo "<table align='center' text-align=center bgcolor='ffcc55'><br><H3><caption>Раздел обзора агрометеорологических условий</caption></H3><p>
<H5><tr><td>{$xml->agro->title}</p></td></tr>";
				echo "<p><H5><tr><td>Текстовый абзац раздела <br>{$xml->agro->text[0]}</p></td></tr></table>";

				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел прогноза погоды</caption></H3><p>
<H5><tr><td> {$xml->regions->title} </p></td></tr>";
				echo "<p><H5><tr><td>{$xml->regions->text[0]}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->regions->text[1]}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->regions->text[2]}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->regions->text[3]}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->regions->text[4]}</p></td></tr></table>";

				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел гидрологической обстановки на реках и водохранилищах</caption></H3><p>
<H5><tr><td>{$xml->rivers->title}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->rivers->text[0]}</p></td></tr></table>";


				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел обзора состояния морей</caption></H3><p>
<H5><tr><td>{$xml->seareport->title}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->seareport->text[0]}</p></td></tr></table>";


				echo "<table align='center' bgcolor='ffcc55'><br><H4><caption>Раздел прогноза погоды и состояния морей</caption></H4>
<tr><td align=center> {$xml->seaforecast->title} </td></tr>";
				echo "<p><H5><tr><td>{$xml->seaforecast->sea[0]->name}</H5>{$xml->seaforecast->sea[0]->text[0]}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->seaforecast->sea[1]->name}</H5>{$xml->seaforecast->sea[1]->text[0]}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->seaforecast->sea[2]->name}</H5>{$xml->seaforecast->sea[2]->text[0]}</p></td></tr>";

				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел информации по мониторингу загрязнения окружающей среды</caption></H3>
<tr><td align=center>{$xml->envwaste->title}</td></tr>";
				echo "<p><H5><tr><td>{$xml->envwaste->text[0]}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->envwaste->text[1]}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->envwaste->text[2]}</p></td></tr></table>";
			} else {
				echo "<H1 align='center' style='color:red'>Данные для публикации раздела ЮФО отсутствуют</H1>";
			}



			//SKFO
			if (file_exists('xml/skfo_done.xml')) {
				$xml = simplexml_load_file('xml/skfotest.xml');

				echo "<br><br><H2><p align=center>СКФО</p></H2>";
				echo "<table align='center' text-align=center bgcolor='afffaa'><H2><p align=left >
<H3><tr align=left ><td align=center>Номер выпуска: {$xml->number}</H3> </p></td></tr>";
				echo "<p><H3><tr><td>Дата составления выпуска:  {$xml->date} {$xml->time}</H3></caption></p></td></tr></table>";

				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел предупреждения об опасных явлениях и неблагоприятных условиях </caption></H3><p>
<H5><tr><td>{$xml->warning->title}</p></td></tr>";
				echo "<p align=center><H5><tr><td>{$xml->warning->text}</p></p></td></tr></table>";


				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел фактической погоды за период</caption></H3><p>
<H5><tr><td> {$xml->real->title}  </p></td></tr>";
				//echo "<p><H5><tr><td>Значения фактической погоды <br>{$xml->real->data}</p></td></tr></table>";



				//--------------чтение xml для нормы осадков

				$xml_t_skfo = simplexml_load_file('xml/table-skfo.xml');
				$date_M = date('F');

				//------------------------------------------

				//--------------формирование таблицы по городам
				echo "<table align='center' border='0' cellspacing='0' cellpdding='0' width='100%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<tr style='background-color: rgb(242,253,255);'>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)' rowspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Пункт наблюдения</div>
</td>
<td width='24%' style='border: 1px solid; border-color: rgb(37,43,78)' colspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Температура воздуха,С</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)' rowspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Макс. скорость ветра, м/с</div></td>
<td width='24%' style='border: 1px solid; border-color: rgb(37,43,78)' colspan='3'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Атмосферные осадки, мм</div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)' rowspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Явления погоды</div></td></tr>
<tr style='background-color: rgb(242,253,255);'>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Макс. вчерашнего дня</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Мин. прошедшей ночи</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>За сутки</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>С  начала месяца</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Норма (" . $monthes[$m_now] . ") </div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Ставрополь->s0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Ставрополь->s1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Ставрополь->s2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Ставрополь->s3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Ставрополь->s4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Ставрополь->s5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Ставрополь->sn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Ставрополь->s6}</td></tr>

<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Черкесск->ch0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Черкесск->ch1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Черкесск->ch2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Черкесск->ch3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Черкесск->ch4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Черкесск->ch5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Черкесск->chn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Черкесск->ch6}</td></tr>

<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Нальчик->nl0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Нальчик->nl1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Нальчик->nl2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Нальчик->nl3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Нальчик->nl4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Нальчик->nl5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Нальчик->nln}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Нальчик->nl6}</td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Владикавказ->v0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Владикавказ->v1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Владикавказ->v2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Владикавказ->v3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Владикавказ->v4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Владикавказ->v5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Владикавказ->vn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Владикавказ->v6}</td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Назрань->nz0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Назрань->nz1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Назрань->nz2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Назрань->nz3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Назрань->nz4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Назрань->nz5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Назрань->nzn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Назрань->nz6}</td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Грозный->g0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Грозный->g1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Грозный->g2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Грозный->g3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Грозный->g4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Грозный->g5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Грозный->gn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Грозный->g6}</td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Махачкала->m0}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Махачкала->m1}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Махачкала->m2}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Махачкала->m3}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Махачкала->m4}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Махачкала->m5}</td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Махачкала->mn}</td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_skfo->Махачкала->m6}</td></tr>
</table>";


				//--------------




				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел обзора погоды</caption></H3><p>
<H5><tr><td> {$xml->report->title} </p></td></tr>";
				echo "<p><H5><tr><td>Текстовый абзац раздела <br>{$xml->report->text[0]}</p></td></tr></table>";

				echo "<table align='center' text-align=center bgcolor='ffcc55'><br><H3><caption>Раздел обзора агрометеорологических условий</caption></H3><p>
<H5><tr><td>{$xml->agro->title}</p></td></tr>";
				echo "<p><H5><tr><td>Текстовый абзац раздела <br>{$xml->agro->text[0]}</p></td></tr></table>";

				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел прогноза погоды</caption></H3><p>
<H5><tr><td> {$xml->regions->title} </p></td></tr>";
				echo "<p><H5><tr><td>{$xml->regions->text[0]}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->regions->text[1]}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->regions->text[2]}</p></td></tr></table>";

				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел гидрологической обстановки на реках и водохранилищах</caption></H3><p>
<H5><tr><td>{$xml->rivers->title}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->rivers->text[0]}</p></td></tr></table>";


				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел обзора состояния морей</caption></H3><p>
<H5><tr><td>{$xml->seareport->title}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->seareport->text[0]}</p></td></tr></table>";


				echo "<table align='center' bgcolor='ffcc55'><br><H4><caption>Раздел прогноза погоды и состояния морей</caption></H4>
<tr><td align=center> {$xml->seaforecast->title} </td></tr>";
				echo "<p><H5><tr><td>{$xml->seaforecast->sea[0]->name}</H5>{$xml->seaforecast->sea[0]->text[0]}</p></td></tr>";


				echo "<table align='center' bgcolor='ffcc55'><br><H3><caption>Раздел информации по мониторингу загрязнения окружающей среды</caption></H3>
<tr><td align=center>{$xml->envwaste->title}</td></tr>";
				echo "<p><H5><tr><td>{$xml->envwaste->text[0]}</p></td></tr>";
				echo "<p><H5><tr><td>{$xml->envwaste->text[1]}</p></td></tr>";
				echo "</table>";
			} else {
				echo "<H1 align='center' style='color:red'>Данные для публикации раздела СКФО отсутствуют</H1>";
			}

			////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

			$login = $_SESSION['login'];
			$result = mysql_query("SELECT * FROM users WHERE login='$login'"); //извлекаем из базы все данные о пользователе с введенным логином
			$myrow = mysql_fetch_array($result);

			if ($myrow['access'] == 'gl_syn' or $myrow['access'] == 'root') {

				if (file_exists('xml/ufo_done.xml') and file_exists('xml/skfo_done.xml')) {
					$signature = $_POST['signature'];
					echo "<form action='main.php' method=POST>";
					echo "<p align='center'><input type='Submit' name='public_all' class='btn-style2' value='Отправить на публикацию'></p></form><br><br>";
					echo "<form action='main.php' method=POST>";
					echo "<p align='center'><input type='Submit' name='publicrtf' class='btn-style2' value='Отправить на публикацию и сформировать бюллетень'></p></form><br><br>";
				}
			}
		}



		if (isset($_POST['public_all'])) {
			include 'route.php';
			include 'dbconn.php';

			$date = date('j-m-Y');
			$file_ufo = 'xml/ufo_done.xml';
			$newfile = $dir_public . 'ufo.xml';

			$xml_ufotest = simplexml_load_file('xml/ufo_done.xml');
			$xml_skfotest = simplexml_load_file('xml/skfo_done.xml');
			$release_ufotest = $xml_ufotest->number;
			$release_skfotest = $xml_skfotest->number;

			$release_ex_ufotest = explode("-", $release_ufotest);
			$release_ex_skfotest = explode("-", $release_skfotest);

			//	if(!ctype_digit($release_ex_ufotest[0]) or $release_ex_ufotest==0){
			if (!is_numeric($release_ex_ufotest[0]) or $release_ex_ufotest == 0) {
				echo "<script type='text/javascript'> 
	window.alert('Некорректно заполнено поле: Номер выпуска'); 
	</script>";
				//echo "header('Location: ufo.php')";
				echo "<meta http-equiv='refresh' content='0; url=ufo.php'>";
				exit;
			}

			if (!copy($file_ufo, $newfile)) {
				echo "не удалось скопировать $file...\n";
			}

			chmod($newfile, 00666);



			$xmlE = simplexml_load_file('xml/ufo_done.xml');
			//	 $xmlE->asXML('xml/public/ufo.xml');
			$xmldb = $xmlE->asXML();

			mysql_query("SET NAMES cp1251");

			$result = "INSERT INTO  `ufo` ( number, TEXT, data, user, COMMENT ) VALUES ('$release_ex_ufotest[0]',  '$xmldb',  '$date',  '{$_SESSION['login']}',  '')";
			$res = mysql_query($result);



			echo "<H1 align='center'>Данные отправлены на публикацию</H1>";

			mysql_query("SET NAMES utf8");
			$q = mysql_query("SELECT * FROM  `ufo` WHERE `number`='$release_ex_ufotest[0]' and `data`='$date'");
			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			echo "\n";
			echo "<H2 align='center'>Информация внесена в БД ЮФО</H2><table align='center' border='2'>";
			echo "<tr><th>Номер выпуска</th><th style='width: 600px;'>Содержание</th><th>Дата составления</th><th>Пользователь</th></tr>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				echo	"<tr>";
				$f = mysql_fetch_array($q);
				echo "<td>$f[number]</td> <td>$f[text]</td> <td>$f[data]</td> <td>$f[user]</td>";
				echo "\n";
				echo "</tr>";
			}
			echo "</table>";

			unlink($file_ufo);
			//	include 'ufortf.php';
			//echo $_POST['signature'];



			$file_skfo = 'xml/skfo_done.xml';
			$newfile = $dir_public . 'skfo.xml';

			if (!copy($file_skfo, $newfile)) {
				echo "не удалось скопировать $file...\n";
			}

			chmod($newfile, 00666);


			$xmlE = simplexml_load_file('xml/skfo_done.xml');
			//	 $xmlE->asXML('xml/public/skfo.xml');
			$xmldb = $xmlE->asXML();

			mysql_query("SET NAMES cp1251");

			$result = "INSERT INTO  `skfo` ( number, TEXT, data, user, COMMENT ) VALUES ('$release_ex_skfotest[0]',  '$xmldb',  '$date',  '{$_SESSION['login']}',  '')";
			$res = mysql_query($result);

			mysql_query("SET NAMES utf8");
			$q = mysql_query("SELECT * FROM  `skfo` WHERE `number`='$release_ex_skfotest[0]' and `data`='$date'");
			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			echo "\n";
			echo "<H2 align='center'>Информация внесена в БД СКФО</H2><table align='center' border='2'>";
			echo "<tr><th>Номер выпуска</th><th style='width: 600px;'>Содержание</th><th>Дата составления</th><th>Пользователь</th></tr>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				echo	"<tr>";
				$f = mysql_fetch_array($q);
				echo "<td>$f[number]</td> <td>$f[text]</td> <td>$f[data]</td> <td>$f[user]</td>";
				echo "\n";
				echo "</tr>";
				//include 'skfortf.php';
			}
			echo "</table>";
			unlink($file_skfo);
		}
		if (isset($_POST['publicrtf'])) {
			include 'route.php';
			include 'dbconn.php';

			$date = date('j-m-Y');
			$file_ufo = 'xml/ufo_done.xml';
			$newfile = $dir_public . 'ufo.xml';

			$xml_ufotest = simplexml_load_file('xml/ufo_done.xml');
			$xml_skfotest = simplexml_load_file('xml/skfo_done.xml');



			$release_ufotest = $xml_ufotest->number;
			$release_skfotest = $xml_skfotest->number;

			//

			$xml_ufotest = simplexml_load_file('xml/ufotest.xml');
			$xml_signature = simplexml_load_file('xml/signature.xml');
			$signature_nbr = $xml_ufotest->signature->sub;
			if ($signature_nbr == 0) {
				$signature_ufo = $xml_signature->sub[0];
			}
			if ($signature_nbr == 1) {
				$signature_ufo = $xml_signature->sub[1];
			}
			if ($signature_nbr == 2) {
				$signature_ufo = $xml_signature->sub[2];
			}
			if ($signature_nbr == 3) {
				$signature_ufo = $xml_signature->sub[3];
			}
			if ($signature_nbr == 4) {
				$signature_ufo = $xml_signature->sub[4];
			}
			if ($signature_nbr == 5) {
				$signature_ufo = $xml_signature->sub[5];
			}
			//	echo $signature_ufo;

			//
			//

			$xml_skfotest = simplexml_load_file('xml/skfotest.xml');
			$xml_signature = simplexml_load_file('xml/signature.xml');
			$signature_nbr = $xml_skfotest->signature->sub;
			if ($signature_nbr == 0) {
				$signature_skfo = $xml_signature->sub[0];
			}
			if ($signature_nbr == 1) {
				$signature_skfo = $xml_signature->sub[1];
			}
			if ($signature_nbr == 2) {
				$signature_skfo = $xml_signature->sub[2];
			}
			if ($signature_nbr == 3) {
				$signature_skfo = $xml_signature->sub[3];
			}
			if ($signature_nbr == 4) {
				$signature_skfo = $xml_signature->sub[4];
			}
			if ($signature_nbr == 5) {
				$signature_skfo = $xml_signature->sub[5];
			}
			//	echo $signature_skfo;

			//

			$release_ex_ufotest = explode("-", $release_ufotest);
			$release_ex_skfotest = explode("-", $release_skfotest);

			//	if(!ctype_digit($release_ex_ufotest[0]) or $release_ex_ufotest==0){
			if (!is_numeric($release_ex_ufotest[0]) or $release_ex_ufotest == 0) {
				echo "<script type='text/javascript'> 
	window.alert('Некорректно заполнено поле: Номер выпуска'); 
	</script>";
				//echo "header('Location: ufo.php')";
				echo "<meta http-equiv='refresh' content='0; url=ufo.php'>";
				exit;
			}

			if (!copy($file_ufo, $newfile)) {
				echo "не удалось скопировать $file...\n";
			}

			chmod($newfile, 00666);



			$xmlE = simplexml_load_file('xml/ufo_done.xml');
			//	 $xmlE->asXML('xml/public/ufo.xml');
			$xmldb = $xmlE->asXML();

			mysql_query("SET NAMES cp1251");

			$result = "INSERT INTO  `ufo` ( number, TEXT, data, user, COMMENT ) VALUES ('$release_ex_ufotest[0]',  '$xmldb',  '$date',  '{$_SESSION['login']}',  '')";
			$res = mysql_query($result);



			echo "<H1 align='center'>Данные отправлены на публикацию</H1>";

			mysql_query("SET NAMES utf8");
			$q = mysql_query("SELECT * FROM  `ufo` WHERE `number`='$release_ex_ufotest[0]' and `data`='$date'");
			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			echo "\n";
			echo "<H2 align='center'>Информация внесена в БД ЮФО</H2><table align='center' border='2'>";
			echo "<tr><th>Номер выпуска</th><th style='width: 600px;'>Содержание</th><th>Дата составления</th><th>Пользователь</th></tr>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				echo	"<tr>";
				$f = mysql_fetch_array($q);
				echo "<td>$f[number]</td> <td>$f[text]</td> <td>$f[data]</td> <td>$f[user]</td>";
				echo "\n";
				echo "</tr>";
			}
			echo "</table>";
			include 'ufortf.php';
			unlink($file_ufo);
			//	
			//echo $_POST['signature'];



			$file_skfo = 'xml/skfo_done.xml';
			$newfile = $dir_public . 'skfo.xml';

			if (!copy($file_skfo, $newfile)) {
				echo "не удалось скопировать $file...\n";
			}

			chmod($newfile, 00666);


			$xmlE = simplexml_load_file('xml/skfo_done.xml');
			//	 $xmlE->asXML('xml/public/skfo.xml');
			$xmldb = $xmlE->asXML();

			mysql_query("SET NAMES cp1251");

			$result = "INSERT INTO  `skfo` ( number, TEXT, data, user, COMMENT ) VALUES ('$release_ex_skfotest[0]',  '$xmldb',  '$date',  '{$_SESSION['login']}',  '')";
			$res = mysql_query($result);

			mysql_query("SET NAMES utf8");
			$q = mysql_query("SELECT * FROM  `skfo` WHERE `number`='$release_ex_skfotest[0]' and `data`='$date'");
			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			echo "\n";
			echo "<H2 align='center'>Информация внесена в БД СКФО</H2><table align='center' border='2'>";
			echo "<tr><th>Номер выпуска</th><th style='width: 600px;'>Содержание</th><th>Дата составления</th><th>Пользователь</th></tr>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				echo	"<tr>";
				$f = mysql_fetch_array($q);
				echo "<td>$f[number]</td> <td>$f[text]</td> <td>$f[data]</td> <td>$f[user]</td>";
				echo "\n";
				echo "</tr>";
				//include 'skfortf.php';
			}
			echo "</table>";
			include 'skfortf.php';
			unlink($file_skfo);
		}
		////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


		?>
	</div>