<?php
session_start();
if (!isset($_SESSION['login'])) {
	header("Location: index.php; Content-Type: text/html; charset=utf-8");
}
header("Content-Type: text/html; charset=utf-8");
?>
<!DOCTYPE html>
<html>

<head>
	<title>ЮФО заполнение данных</title>
	<meta http-equiv="Content-Type" content="text/html; charset=windows-1251" />
	<meta charset="windows-1251>
<link rel=" stylesheet" href="style1.css">

	<link rel="stylesheet" href="./ugms/bootstrap.min.css" type="text/css">
	<link rel="stylesheet" href="./ugms/style.css" type="text/css">
	<link rel="stylesheet" href="./ugms/page.css">




</head>

<body style="font-family:Tahoma;">


	<div id="header" style="min-width: 550px; background-color:#206080;">
		<div id="deplogo">
			<img alt="" src="./ugms/ugms.png" height="84px" width="86px" border="0">
		</div>
		<div id="deptitle">Федеральное государственное бюджетное учреждение <br>«Северо-Кавказское управление по гидрометеорологии и мониторингу окружающей среды»</div>
		<div id="map"><img alt="" src="./ugms/little_bl.gif" border="0"></div>
		<div id="headerclean"></div>
	</div>
	<div id="menu" style="min-width: 550px; ">
		<div class="nav">
			<br>

			<H4>
				<a href="/main.php">Текущий опубликованный отчет по ЮФО и СКФО</a>
				<a href="/ufo.php">Новый выпуск по ЮФО</a>
				<a href="/skfo.php">Новый выпуск по СКФО</a>
				<a href="/warning.php">Опасные явления</a>

			</H4>


		</div>

	</div>
	<?php
	echo "<H5>  <p align=right text-color:#ffffff> Выполнен вход под уч.записью: " . $_SESSION['login'] . "</p</H5>";
	?>





	<div id='content2'>

		<?php
		//header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');
		//header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');
		//echo "<html><head><title>ssi</title><link rel=stylesheet href=style.css></head></html>";

		//Файл ufodaily.xml содержит XML-документ с корневым элементом 
		//и, по крайней мере, элемент /[root]/title.

		setlocale(LC_ALL, 'ru_RU.windows-1251');
		echo "<br><br>";
		include 'dbconn.php';


		$xml = simplexml_load_file('xml/ufo.xml');
		//	$weather = new SimpleXMLElement($xml);
		//echo $xml->map->title;
		//echo $xml->number;
		//echo $xml->weather->asXML();
		//echo $xml->asXML();
		//print_r($xml);
		$d = (string) $xml;
		//echo $xml->asXML();
		//echo $d;

		$monthes = array(
			'01' => 'Января',
			'02' => 'Февраля',
			'03' => 'Марта',
			'04' => 'Апреля',
			'05' => 'Мая',
			'06' => 'Июня',
			'07' => 'Июля',
			'08' => 'Августа',
			'09' => 'Сентября',
			'10' => 'Октября',
			'11' => 'Ноября',
			'12' => 'Декабря'
		);



		$date_now = date('Y-m-d');
		$date_array_now = explode("-", $date_now);
		$m_now = $date_array_now[1];
		$date_v4era = $date_array_now[0] - 1;
		$date_zavtra = $date_array_now[0] + 1;
		$date_posle = $date_array_now[0] + 3;
		$segodnya = $date_array_now[0] . " " . $monthes[$m_now] . " " . $date_array_now[2] . " г.";
		$zavtra = $date_zavtra . " " . $monthes[$m_now] . " " . $date_array_now[2] . " г.";


		echo "<form action='str.php' method='POST'> 
<table border='0' cellspacing='0' cellpdding='0' width='100%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<tr style='background-color: rgb(242,253,255);'>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)' rowspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Пункт наблюдения</div>
</td>
<td width='24%' style='border: 1px solid; border-color: rgb(37,43,78)' colspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Температура воздуха,С</div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)' rowspan='2'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>Макс. скорость ветра, м/с</div></td>
<td width='24%' style='border: 1px solid; border-color: rgb(37,43,78)' colspan='2'>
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
<div class='bluetitle' style='text-align: center;font-size: 8pt;'>С  начала месяца</div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='v0'  size='15' value='Волгоград'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='v1'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='v2'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='v3'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='v4'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='v5'  size='2'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='v6'  size='35'/></div></td></tr>
<tr><td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='r0'  size='15' value='Ростов'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='r1'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='r2'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='r3'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='r4'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='r5'  size='2'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='r6'  size='35'/></div></td></tr>
<tr><td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='e0'  size='15' value='Элиста'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='e1'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='e2'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='e3'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='e4'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='e5'  size='2'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='e6'  size='35'/></div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='a0'  size='15' value='Астрахань'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='a1'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='a2'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='a3'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='a4'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='a5'  size='2'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='a6'  size='35'/></div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='k0'  size='15' value='Краснодар'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='k1'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='k2'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='k3'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='k4'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='k5'  size='2'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='k6'  size='35'/></div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='m0'  size='15' value='Майкоп'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='m1'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='m2'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='m3'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='m4'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='m5'  size='2'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='m6'  size='35'/></div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='c0'  size='15' value='Цимлянск'/></div>
</td><td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='c1'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='c2'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='c3'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='c4'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='c5'  size='2'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='c6'  size='35'/></div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='n0'  size='15' value='Новороссийск'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='n1'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='n2'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='n3'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='n4'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='n5'  size='2'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='n6'  size='35'/></div></td></tr>
<tr>
<td width='16%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='s0'  size='15' value='Сочи'/></div>
</td><td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='s1'  size='2'/> </div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='s2'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='s3'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='s4'  size='2'/></div></td>
<td width='12%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: center;font-size: 8pt;'><input type=text name='s5'  size='2'/></div></td>
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>
<div class='bluetitle' style='text-align: left;font-size: 8pt;'><input type=text name='s6'  size='35'/></div></td></tr></table> 
<br><input type='Submit' class='btn-style2' name='str' value='Сохранить'>
</form>";


		if (!empty($_POST['str'])) {
			setlocale(LC_ALL, 'utf-8');

			$str = $_POST['v0'] . "\t" . $_POST['v1'] . "\t" . $_POST['v2'] . "\t" . $_POST['v3'] . "\t" . $_POST['v4'] . "\t" . $_POST['v5'] . "\t\t" . $_POST['v6'] . "\n" .
				$_POST['r0'] . "\t" . $_POST['r1'] . "\t" . $_POST['r2'] . "\t" . $_POST['r3'] . "\t" . $_POST['r4'] . "\t" . $_POST['r5'] . "\t\t" . $_POST['r6'] . "\n" .
				$_POST['e0'] . "\t" . $_POST['e1'] . "\t" . $_POST['e2'] . "\t" . $_POST['e3'] . "\t" . $_POST['e4'] . "\t" . $_POST['e5'] . "\t\t" . $_POST['e6'] . "\n" .
				$_POST['a0'] . "\t" . $_POST['a1'] . "\t" . $_POST['a2'] . "\t" . $_POST['a3'] . "\t" . $_POST['a4'] . "\t" . $_POST['a5'] . "\t\t" . $_POST['a6'] . "\n" .
				$_POST['k0'] . "\t" . $_POST['k1'] . "\t" . $_POST['k2'] . "\t" . $_POST['k3'] . "\t" . $_POST['k4'] . "\t" . $_POST['k5'] . "\t\t" . $_POST['k6'] . "\n" .
				$_POST['m0'] . "\t" . $_POST['m1'] . "\t" . $_POST['m2'] . "\t" . $_POST['m3'] . "\t" . $_POST['m4'] . "\t" . $_POST['m5'] . "\t\t" . $_POST['m6'] . "\n" .
				$_POST['c0'] . "\t" . $_POST['c1'] . "\t" . $_POST['c2'] . "\t" . $_POST['c3'] . "\t" . $_POST['c4'] . "\t" . $_POST['c5'] . "\t\t" . $_POST['c6'] . "\n" .
				$_POST['n0'] . "\t" . $_POST['n1'] . "\t" . $_POST['n2'] . "\t" . $_POST['n3'] . "\t" . $_POST['n4'] . "\t" . $_POST['n5'] . "\t\t" . $_POST['n6'] . "\n" .
				$_POST['s0'] . "\t" . $_POST['s1'] . "\t" . $_POST['s2'] . "\t" . $_POST['s3'] . "\t" . $_POST['s4'] . "\t" . $_POST['s5'] . "\t\t" . $_POST['s6'];

			echo $str;

			echo "<textarea name='envwaste_text0' cols='90' rows='7'>" . $str . "</textarea>";
		}


		?>

	</div>