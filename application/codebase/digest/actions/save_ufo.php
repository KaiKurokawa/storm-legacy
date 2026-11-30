<?php
require_once __DIR__ . "/../../common/bootstrap.php";
require_once __DIR__ . "/../../common/storage/buffer_document.php";

if ((!isset($_SESSION['login']) or ($_SESSION['access'] == "agro") or ($_SESSION['access'] == "regions") or ($_SESSION['access'] == "rivers") or ($_SESSION['access'] == "sea") or ($_SESSION['access'] == "envwaste")) or ($_SESSION['access'] == "synop")) {
	header("Location: /common/pages/login.php");
    exit;
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
	<title>ЮФО — предварительный просмотр</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="/data/static/styles/style.css" type="text/css">
</head>

<body class="app-shell ui-page digest-page digest-preview" style="font-family:Tahoma;">

	<?php require __DIR__ . "/../../common/templates/header.php"; ?>




	<div id='content'>
<div class="page-heading"><p class="page-heading__eyebrow">Дайджест · ЮФО</p><h1>Предварительный просмотр</h1><p>Проверьте текст и параметры перед публикацией.</p></div><div class="page-toolbar"><a class="ui-button" href="/digest/pages/ufo.php">Вернуться к редактированию</a></div>


		<?php
require_once __DIR__ . '/../helpers/document_requirements.php';
if (isset($_POST['publicrtf']) || isset($_POST['u_rtf']) || isset($_POST['rtfufo'])) {
    $problems = digestDocumentProblems('ufo', appConfig('paths', 'artifacts'), digestDocumentDirectory());
    if ($problems) {
        renderDigestDocumentFailure($problems);
        echo '</div></body></html>';
        exit;
    }
}


		require_once __DIR__ . "/../../common/legacy_database.php";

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


		useAppTimezone('utc');
		$date_now = date('Y-m-d');
		$date_array_now = explode("-", $date_now);
		$m_now = $date_array_now[1];

		if (!empty($_POST['updatepost'])) {


			$login_user = $_SESSION['login'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
			$res_text = "UFO. Под учетной записью " . $login_user . " сохранен предварительный отчет раздела UFO";
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('4444','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);

			//<------------------------- заполнение xml данными из таблицы для формирования бюллетеня

			$xml_table_ufo = bufferOpen('xml/table-ufo.xml');
			$xml_table_ufo->Волгоград->v0 = $_POST['v0'];
			$xml_table_ufo->Волгоград->v1 = $_POST['v1'];
			$xml_table_ufo->Волгоград->v2 = $_POST['v2'];
			$xml_table_ufo->Волгоград->v3 = $_POST['v3'];
			$xml_table_ufo->Волгоград->v4 = $_POST['v4'];
			$xml_table_ufo->Волгоград->v5 = $_POST['v5'];
			$xml_table_ufo->Волгоград->vn = $_POST['vn'];
			$xml_table_ufo->Волгоград->v6 = $_POST['v6'];

			$xml_table_ufo->Ростов->r0 = $_POST['r0'];
			$xml_table_ufo->Ростов->r1 = $_POST['r1'];
			$xml_table_ufo->Ростов->r2 = $_POST['r2'];
			$xml_table_ufo->Ростов->r3 = $_POST['r3'];
			$xml_table_ufo->Ростов->r4 = $_POST['r4'];
			$xml_table_ufo->Ростов->r5 = $_POST['r5'];
			$xml_table_ufo->Ростов->rn = $_POST['rn'];
			$xml_table_ufo->Ростов->r6 = $_POST['r6'];

			$xml_table_ufo->Элиста->e0 = $_POST['e0'];
			$xml_table_ufo->Элиста->e1 = $_POST['e1'];
			$xml_table_ufo->Элиста->e2 = $_POST['e2'];
			$xml_table_ufo->Элиста->e3 = $_POST['e3'];
			$xml_table_ufo->Элиста->e4 = $_POST['e4'];
			$xml_table_ufo->Элиста->e5 = $_POST['e5'];
			$xml_table_ufo->Элиста->en = $_POST['en'];
			$xml_table_ufo->Элиста->e6 = $_POST['e6'];

			$xml_table_ufo->Астрахань->a0 = $_POST['a0'];
			$xml_table_ufo->Астрахань->a1 = $_POST['a1'];
			$xml_table_ufo->Астрахань->a2 = $_POST['a2'];
			$xml_table_ufo->Астрахань->a3 = $_POST['a3'];
			$xml_table_ufo->Астрахань->a4 = $_POST['a4'];
			$xml_table_ufo->Астрахань->a5 = $_POST['a5'];
			$xml_table_ufo->Астрахань->an = $_POST['an'];
			$xml_table_ufo->Астрахань->a6 = $_POST['a6'];

			$xml_table_ufo->Краснодар->k0 = $_POST['k0'];
			$xml_table_ufo->Краснодар->k1 = $_POST['k1'];
			$xml_table_ufo->Краснодар->k2 = $_POST['k2'];
			$xml_table_ufo->Краснодар->k3 = $_POST['k3'];
			$xml_table_ufo->Краснодар->k4 = $_POST['k4'];
			$xml_table_ufo->Краснодар->k5 = $_POST['k5'];
			$xml_table_ufo->Краснодар->kn = $_POST['kn'];
			$xml_table_ufo->Краснодар->k6 = $_POST['k6'];

			$xml_table_ufo->Майкоп->m0 = $_POST['m0'];
			$xml_table_ufo->Майкоп->m1 = $_POST['m1'];
			$xml_table_ufo->Майкоп->m2 = $_POST['m2'];
			$xml_table_ufo->Майкоп->m3 = $_POST['m3'];
			$xml_table_ufo->Майкоп->m4 = $_POST['m4'];
			$xml_table_ufo->Майкоп->m5 = $_POST['m5'];
			$xml_table_ufo->Майкоп->mn = $_POST['mn'];
			$xml_table_ufo->Майкоп->m6 = $_POST['m6'];

			$xml_table_ufo->Цимлянск->c0 = $_POST['c0'];
			$xml_table_ufo->Цимлянск->c1 = $_POST['c1'];
			$xml_table_ufo->Цимлянск->c2 = $_POST['c2'];
			$xml_table_ufo->Цимлянск->c3 = $_POST['c3'];
			$xml_table_ufo->Цимлянск->c4 = $_POST['c4'];
			$xml_table_ufo->Цимлянск->c5 = $_POST['c5'];
			$xml_table_ufo->Цимлянск->cn = $_POST['cn'];
			$xml_table_ufo->Цимлянск->c6 = $_POST['c6'];

			$xml_table_ufo->Новороссийск->n0 = $_POST['n0'];
			$xml_table_ufo->Новороссийск->n1 = $_POST['n1'];
			$xml_table_ufo->Новороссийск->n2 = $_POST['n2'];
			$xml_table_ufo->Новороссийск->n3 = $_POST['n3'];
			$xml_table_ufo->Новороссийск->n4 = $_POST['n4'];
			$xml_table_ufo->Новороссийск->n5 = $_POST['n5'];
			$xml_table_ufo->Новороссийск->nn = $_POST['nn'];
			$xml_table_ufo->Новороссийск->n6 = $_POST['n6'];

			$xml_table_ufo->Сочи->s0 = $_POST['s0'];
			$xml_table_ufo->Сочи->s1 = $_POST['s1'];
			$xml_table_ufo->Сочи->s2 = $_POST['s2'];
			$xml_table_ufo->Сочи->s3 = $_POST['s3'];
			$xml_table_ufo->Сочи->s4 = $_POST['s4'];
			$xml_table_ufo->Сочи->s5 = $_POST['s5'];
			$xml_table_ufo->Сочи->sn = $_POST['sn'];
			$xml_table_ufo->Сочи->s6 = $_POST['s6'];


			$date_M = date('F');
			$xml_norma_ufo = bufferOpen('xml/norma-ufo.xml');
			$xml_norma_ufo->$date_M->Волгоград = $_POST['vn'];
			$xml_norma_ufo->$date_M->Ростов = $_POST['rn'];
			$xml_norma_ufo->$date_M->Элиста = $_POST['en'];
			$xml_norma_ufo->$date_M->Астрахань = $_POST['an'];
			$xml_norma_ufo->$date_M->Краснодар = $_POST['kn'];
			$xml_norma_ufo->$date_M->Майкоп = $_POST['mn'];
			$xml_norma_ufo->$date_M->Цимлянск = $_POST['cn'];
			$xml_norma_ufo->$date_M->Новороссийск = $_POST['nn'];
			$xml_norma_ufo->$date_M->Сочи = $_POST['sn'];


			bufferWrite($xml_table_ufo);
			$xmldb2 = bufferJson($xml_table_ufo);

			bufferWrite($xml_norma_ufo);
			$xmldb2 = bufferJson($xml_norma_ufo);



			$xml = bufferOpen('xml/ufotest.xml');
			$str = $_POST['v0'] . "\t" . $_POST['v1'] . "\t" . $_POST['v2'] . "\t" . $_POST['v3'] . "\t" . $_POST['v4'] . "\t" . $_POST['v5'] . "\t\t" . $_POST['v6'] . "\n" .
				$_POST['r0'] . "\t" . $_POST['r1'] . "\t" . $_POST['r2'] . "\t" . $_POST['r3'] . "\t" . $_POST['r4'] . "\t" . $_POST['r5'] . "\t\t" . $_POST['r6'] . "\n" .
				$_POST['e0'] . "\t" . $_POST['e1'] . "\t" . $_POST['e2'] . "\t" . $_POST['e3'] . "\t" . $_POST['e4'] . "\t" . $_POST['e5'] . "\t\t" . $_POST['e6'] . "\n" .
				$_POST['a0'] . "\t" . $_POST['a1'] . "\t" . $_POST['a2'] . "\t" . $_POST['a3'] . "\t" . $_POST['a4'] . "\t" . $_POST['a5'] . "\t\t" . $_POST['a6'] . "\n" .
				$_POST['k0'] . "\t" . $_POST['k1'] . "\t" . $_POST['k2'] . "\t" . $_POST['k3'] . "\t" . $_POST['k4'] . "\t" . $_POST['k5'] . "\t\t" . $_POST['k6'] . "\n" .
				$_POST['m0'] . "\t" . $_POST['m1'] . "\t" . $_POST['m2'] . "\t" . $_POST['m3'] . "\t" . $_POST['m4'] . "\t" . $_POST['m5'] . "\t\t" . $_POST['m6'] . "\n" .
				$_POST['c0'] . "\t" . $_POST['c1'] . "\t" . $_POST['c2'] . "\t" . $_POST['c3'] . "\t" . $_POST['c4'] . "\t" . $_POST['c5'] . "\t\t" . $_POST['c6'] . "\n" .
				$_POST['n0'] . "\t" . $_POST['n1'] . "\t" . $_POST['n2'] . "\t" . $_POST['n3'] . "\t" . $_POST['n4'] . "\t" . $_POST['n5'] . "\t\t" . $_POST['n6'] . "\n" .
				$_POST['s0'] . "\t" . $_POST['s1'] . "\t" . $_POST['s2'] . "\t" . $_POST['s3'] . "\t" . $_POST['s4'] . "\t" . $_POST['s5'] . "\t\t" . $_POST['s6'];

			$release = $_POST['release'];
			$date = $_POST['date'];
			$map = $_POST['map'];
			$warning_title = $_POST['warning_title'];
			$warning_text0 = $_POST['warning_text0'];
			$warning_text0 = str_replace("\r\n", "", $warning_text0);
			$warning_text1 = $_POST['warning_text1'];
			$warning_text1 = str_replace("\r\n", "", $warning_text1);
			$warning_text2 = $_POST['warning_text2'];
			$warning_text2 = str_replace("\r\n", "", $warning_text2);
			$warning_text3 = $_POST['warning_text3'];
			$warning_text3 = str_replace("\r\n", "", $warning_text3);
			$fact_pogoda = $_POST['fact_pogoda'];
			$fact_data = $_POST['fact_data'];

			$obzor_title = $_POST['obzor_title'];
			$obzor_text = $_POST['obzor_text'];
			$obzor_text = str_replace("\r\n", "", $obzor_text);
			$obzor_text = $obzor_text . PHP_EOL;

			$agro_title = $_POST['agro_title'];
			$agro_text = $_POST['agro_text'];
			$agro_text = str_replace("\r\n", "", $agro_text);
			$agro_text = $agro_text . PHP_EOL;


			$forecast_title = $_POST['forecast_title'];
			$forecast_text = $_POST['forecast_text'];
			$forecast_text = str_replace("\r\n", "", $forecast_text);
			$forecast_text = $forecast_text . PHP_EOL;

			$forecast_text_2 = $_POST['forecast_text_2'];
			$forecast_text_2 = str_replace("\r\n", "", $forecast_text_2);
			$forecast_text_2 = $forecast_text_2 . PHP_EOL;

			$rivers_title = $_POST['rivers_title'];
			$rivers_text = $_POST['rivers_text'];
			$rivers_text = str_replace("\r\n", "", $rivers_text);
			$rivers_text = $rivers_text . PHP_EOL;

			$seareport_title = $_POST['seareport_title'];
			$seareport_text = $_POST['seareport_text'];
			$seareport_text = str_replace("\r\n", "", $seareport_text);
			$seareport_text = $seareport_text . PHP_EOL;

			$envwaste_title = $_POST['envwaste_title'];
			$envwaste_title = str_replace("ЮФО. ", "", $envwaste_title);
			$envwaste_title = "ЮФО. " . $envwaste_title;

			$envwaste_text0 = $_POST['envwaste_text0'];
			$envwaste_text0 = str_replace("\r\n", "", $envwaste_text0);
			$envwaste_text0 = $envwaste_text0 . PHP_EOL;

			$envwaste_text1 = $_POST['envwaste_text1'];
			$envwaste_text1 = str_replace("\r\n", "", $envwaste_text1);
			$envwaste_text1 = $envwaste_text1 . PHP_EOL;

			$envwaste_text2 = $_POST['envwaste_text2'];
			$envwaste_text2 = str_replace("\r\n", "", $envwaste_text2);
			$envwaste_text2 = $envwaste_text2 . PHP_EOL;


			$montain_title = $_POST['montain_title'];
			$montain_text = $_POST['montain_text'];
			$montain_text = str_replace("\r\n", "", $montain_text);
			$montain_text = $montain_text . PHP_EOL;

			$regions_title = $_POST['regions_title'];
			$regions_title2 = $_POST['regions_title2'];
			$regions_text = $_POST['regions_text'];
			$regions_text = str_replace("\r\n", "", $regions_text);
			$regions_text = $regions_text . PHP_EOL;

			$regions_text1 = $_POST['regions_text1'];
			$regions_text1 = str_replace("\r\n", "", $regions_text1);
			$regions_text1 = $regions_text1 . PHP_EOL;

			$regions_text2 = $_POST['regions_text2'];
			$regions_text2 = str_replace("\r\n", "", $regions_text2);
			$regions_text2 = $regions_text2 . PHP_EOL;

			$regions_text3 = $_POST['regions_text3'];
			$regions_text3 = str_replace("\r\n", "", $regions_text3);
			$regions_text3 = $regions_text3 . PHP_EOL;

			$regions_text4 = $_POST['regions_text4'];
			$regions_text4 = str_replace("\r\n", "", $regions_text4);
			$regions_text4 = $regions_text4 . PHP_EOL;


			$seaforecast_title = $_POST['seaforecast_title'];
			$azovskoe_text = $_POST['azovskoe_text'];
			$azovskoe_text = str_replace("\r\n", "", $azovskoe_text);
			$azovskoe_text = $azovskoe_text . PHP_EOL;

			$black_text = $_POST['black_text'];
			$black_text = str_replace("\r\n", "", $black_text);
			$black_text = $black_text . PHP_EOL;

			$kaspii_text = $_POST['kaspii_text'];
			$kaspii_text = str_replace("\r\n", "", $kaspii_text);
			$kaspii_text = $kaspii_text . PHP_EOL;





			$date_array = explode("-", $date);
			$m = $date_array[1];
			$str_date = $date_array[2] . " " . $monthes[$m] . " " . $date_array[0] . " г.";

			$date_prognoz = $date_array[2] + 1;

			$xml->number = $release;
			$xml->date = $date;
			$xml->warning->title = $warning_title;
			$xml->warning->text[0] = $warning_text0;
			$xml->warning->text[1] = $warning_text1;
			$xml->warning->text[2] = $warning_text2;
			$xml->warning->text[3] = $warning_text3;
			$xml->map->title = $map;
			$xml->real->title = $fact_pogoda;
			$xml->real->data = $str;
			$xml->report->title = $obzor_title;
			$xml->report->text[0] = $obzor_text;
			$xml->agro->title = $agro_title;
			$xml->agro->text[0] = $agro_text;

			$xml->regions->title[0] = $regions_title;
			$xml->regions->text[0] = $regions_text;
			$xml->regions->title[1] = $regions_title2;
			$xml->regions->text[1] = $regions_text1;
			$xml->regions->text[2] = $regions_text2;
			$xml->regions->text[3] = $regions_text3;
			$xml->regions->text[4] = $regions_text4;

			$xml->rivers->title = $rivers_title;
			$xml->rivers->text[0] = $rivers_text;

			$xml->seareport->title = $seareport_title;
			$xml->seareport->text[0] = $seareport_text;

			$xml->seaforecast->title = $seaforecast_title;
			$xml->seaforecast->sea[0]->text = $azovskoe_text;
			$xml->seaforecast->sea[1]->text = $black_text;
			$xml->seaforecast->sea[2]->text = $kaspii_text;


			$xml->envwaste->title = $envwaste_title;
			$xml->envwaste->text[0] = $envwaste_text0;
			$xml->envwaste->text[1] = $envwaste_text1;

			if (!empty($_POST['montain_title'])) {
				$xml->montain->title = $montain_title;
				$xml->montain->text[0] = $montain_text;
			}
			if (empty($_POST['montain_title'])) {
				$xml->montain = "";
			}

			$xml->signature->sub = $_POST['signature'];

			bufferWrite($xml);
			$xmldb = bufferJson($xml);
        }

        // GET показывает уже сохранённый буфер и ничего не записывает.
        if (!empty($_POST['updatepost']) || $_SERVER['REQUEST_METHOD'] === 'GET') {
            if (!empty($_POST['updatepost'])) {
                echo "<p class='ui-notice'>Данные сохранены. Проверьте выпуск перед публикацией.</p>";
            }


			$xml = bufferOpen('xml/ufotest.xml');

			echo "<table align=center text-align=center bgcolor='afffaa'><caption><h2>Погода по ЮФО</h2></caption><tr align=left ><td align=center>Номер выпуска: {$xml->number} </td></tr>";
			echo "<tr><td>Дата составления выпуска:  {$xml->date} {$xml->time}</td></tr></table>";

			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Опасные явления и неблагоприятные условия</h2></caption><tr><td>{$xml->warning->title}</td></tr>";
			echo "<tr><td>{$xml->warning->text[0]}</td></tr>";
			echo "<tr><td>{$xml->warning->text[1]}</td></tr>";
			echo "<tr><td>{$xml->warning->text[2]}</td></tr>
<tr><td>{$xml->warning->text[3]}</td></tr>
</table>";


			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Фактическая погода</h2></caption><tr><td> {$xml->real->title}  </td></tr>";
			//--------------чтение xml

			$xml_t_ufo = bufferOpen('xml/table-ufo.xml');
			$date_M = date('F');


			//--------------формирование таблицы по городам
			echo "</table><div class='table-scroll' role='region' aria-label='Наблюдения на станциях' tabindex='0'><table class='observation-grid' align='center' border='0' cellspacing='0' cellpdding='0' width='100%' style='border: 1px solid; border-color: rgb(37,43,78)'>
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
<td width='34%' style='border: 1px solid; border-color: rgb(37,43,78)'>{$xml_t_ufo->Сочи->s6}</td></tr></table></div>";



			if (!empty($_POST['montain_title'])) {
				echo "<table align='center' bgcolor='ffcc55'><br><tr><td>Высота снежного покрова в горных районах по ЮФО</td></tr><tr><td> {$xml->montain->title}  </td></tr>";
				echo "<tr><td><br>{$xml->montain->text}</td></tr></table>";
			}

			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Обзор погоды</h2></caption><tr><td> {$xml->report->title} </td></tr>";
			echo "<tr><td><br>{$xml->report->text[0]}</td></tr></table>";

			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Агрометеорологические условия</h2></caption><tr><td>{$xml->agro->title}</td></tr>";
			echo "<tr><td><br>{$xml->agro->text[0]}</td></tr></table>";

			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Прогноз погоды</h2></caption><tr><td> {$xml->regions->title[0]} </td></tr>";
			echo "<tr><td>{$xml->regions->text[0]}</td></tr>";
			echo "<tr><td> {$xml->regions->title[1]} </td></tr>
<tr><td>{$xml->regions->text[1]}</td></tr>";
			echo "<tr><td>{$xml->regions->text[2]}</td></tr>";
			echo "<tr><td>{$xml->regions->text[3]}</td></tr>";
			echo "<tr><td>{$xml->regions->text[4]}</td></tr></table>";

			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Реки и водохранилища</h2></caption><tr><td>{$xml->rivers->title}</td></tr>";
			echo "<tr><td>{$xml->rivers->text[0]}</td></tr></table>";


			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Состояние морей</h2></caption><tr><td>{$xml->seareport->title}</td></tr>";
			echo "<tr><td>{$xml->seareport->text[0]}</td></tr></table>";


			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Прогноз погоды и состояния морей</h2></caption>
<tr><td align=center> {$xml->seaforecast->title} </td></tr>";
			echo "<tr><td>{$xml->seaforecast->sea[0]->name}{$xml->seaforecast->sea[0]->text[0]}</td></tr>";
			echo "<tr><td>{$xml->seaforecast->sea[1]->name}{$xml->seaforecast->sea[1]->text[0]}</td></tr>";
			echo "<tr><td>{$xml->seaforecast->sea[2]->name}{$xml->seaforecast->sea[2]->text[0]}</td></tr>";

			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Мониторинг загрязнения среды</h2></caption>
<tr><td align=center>{$xml->envwaste->title}</td></tr>";
			echo "<tr><td>{$xml->envwaste->text[0]}</td></tr>";
			echo "<tr><td>{$xml->envwaste->text[1]}</td></tr>";
			echo "<tr><td>{$xml->envwaste->text[2]}</td></tr></table>";




			$login = $_SESSION['login'];
			$result = mysql_query("SELECT * FROM users WHERE login='$login'"); //извлекаем из базы все данные о пользователе с введенным логином
			$myrow = mysql_fetch_array($result);

			if ($myrow['access'] == 'gl_syn' or $myrow['access'] == 'root') {
				$signature = isset($_POST['signature']) ? $_POST['signature'] : (string) $xml->signature->sub;
				$release = isset($_POST['release']) ? $_POST['release'] : (string) $xml->number;
				echo "<form action='/digest/actions/save_ufo.php' method=POST>
<input type='hidden' name='release' value='$release' />
<input type='hidden' name='signature' value='$signature' />";
				echo "<p align='center'><input type='Submit' name='public' class='btn-style2' value='Отправить на публикацию'></p></form><br><br>";
				echo "<form action='/digest/actions/save_ufo.php' method=POST>
<input type='hidden' name='release' value='$release' />
<input type='hidden' name='signature' value='$signature' />";
				echo "<p align='center'><input type='Submit' name='publicrtf' class='btn-style2' value='Отправить на публикацию и сформировать бюллетень'></p></form><br><br>";
			}


			if ($myrow['access'] == 'oper') {
				$signature = isset($_POST['signature']) ? $_POST['signature'] : (string) $xml->signature->sub;
				$release = isset($_POST['release']) ? $_POST['release'] : (string) $xml->number;
				echo "<form action='/digest/actions/save_ufo.php' method=POST>
<input type='hidden' name='release' value='$release' />
<input type='hidden' name='signature' value='$signature' />";
				echo "<p align='center'><input type='Submit' name='rtfufo' class='btn-style2' value='Отправить на согласование публикацию и сформировать бюллетень'></p></form><br><br>";
			}
		}
		if (isset($_POST['public'])) {
			require_once __DIR__ . "/../../common/paths.php";
			$release = $_POST['release'];
			$signature = $_POST['signature'];
			$date = date('Y-m-d');
			$file = 'xml/ufotest.xml';
			$newfile = $dir_public . 'ufo.xml';
			$release_ex = explode("-", $release);

			if (!is_numeric($release_ex[0]) or $release_ex == 0) {
				echo "<script type='text/javascript'>
	window.alert('Некорректно заполнено поле: Номер выпуска');
	</script>";
				echo "<meta http-equiv='refresh' content='0; url=/digest/pages/ufo.php'>";
				exit;
			}
			if (!bufferCopy('xml/ufotest.xml', 'xml/ufo_done.xml')) {
				echo "не удалось скопировать ufotest";
			}

			if (!bufferCopy($file, $newfile)) {
				echo "не удалось скопировать $file...\n";
			}


			$xmlE = bufferOpen('xml/ufotest.xml');

			$xmldb = mysql_real_escape_string(bufferJson($xmlE));

			mysql_query("SET NAMES cp1251");

			$result = "INSERT INTO  `ufo` ( number, TEXT, data, user, COMMENT ) VALUES ('$release_ex[0]',  '$xmldb',  '$date',  '{$_SESSION['login']}',  '')";
			$res = mysql_query($result);
			if (!$res) {
				throw new RuntimeException('Не удалось сохранить выпуск ЮФО.');
			}
			bufferStore()->publish('ufo', $release_ex[0], 'ufotest',
				$_SESSION['login']);



			echo "<p class='ui-notice'>Данные отправлены на публикацию</p>";

			bufferDelete('xml/ufo_done.xml');

			echo "<br><br><form action='/digest/actions/save_ufo.php' method=POST>
<input type='hidden' name='release' value='$release' />
<input type='hidden' name='signature' value='$signature' />";
			echo "<p align='center'><input type='Submit' name='u_rtf' class='btn-style2' value='Сформировать бюллетень'></p></form><br><br>";

			mysql_query("SET NAMES utf8");
			$q = mysql_query("SELECT * FROM  `ufo` WHERE `number`='$release_ex[0]'");
			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			echo "\n";
			echo "<table align='center' border='2'>";
			echo "<tr><th>Номер выпуска</th><th style='width: 600px;'>Содержание</th><th>Дата составления</th><th>Пользователь</th></tr>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				echo	"<tr>";
				$f = mysql_fetch_array($q);
				echo "<td>$f[number]</td> <td>$f[text]</td> <td>$f[data]</td> <td>$f[user]</td>";
				echo "\n";
				echo "</tr>";
			}
			echo "</table>";

			$login_user = $_SESSION['login'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
			$res_text = "UFO. Под учетной записью " . $login_user . " раздел UFO отправлен на публикацию без формирования бюллетеня. Номер публикации: " . $release;
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('4444','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);
		}

		if (isset($_POST['u_rtf'])) {
			try { include __DIR__ . "/../helpers/ufo_rtf.php"; }
            catch (Exception $exception) {
                renderDigestDocumentFailure(array('Не удалось сформировать документ. Проверьте карту и доступ к архиву. Если публикация уже выполнена, повторно отправлять её не нужно.'));
                echo '</div></body></html>';
                exit;
            }
			echo "<p class='ui-notice'>Бюллетень сформирован</p>";

			$login_user = $_SESSION['login'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
			$res_text = "UFO. Под учетной записью " . $login_user . " сформирован бюллетень";
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('4444','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);
		}

		if (isset($_POST['publicrtf'])) {
			require_once __DIR__ . "/../../common/paths.php";
			$release = $_POST['release'];
			$date = date('Y-m-d');
			$file = 'xml/ufotest.xml';
			$newfile = $dir_public . 'ufo.xml';
			$release_ex = explode("-", $release);

			if (!is_numeric($release_ex[0]) or $release_ex == 0) {
				echo "<script type='text/javascript'>
	window.alert('Некорректно заполнено поле: Номер выпуска');
	</script>";
				echo "<meta http-equiv='refresh' content='0; url=/digest/pages/ufo.php'>";
				exit;
			}
			if (!bufferCopy('xml/ufotest.xml', 'xml/ufo_done.xml')) {
				echo "не удалось скопировать ufotest";
			}
			if (!bufferCopy($file, $newfile)) {
				echo "не удалось скопировать $file...\n";
			}


			$xmlE = bufferOpen('xml/ufotest.xml');
			$xmldb = mysql_real_escape_string(bufferJson($xmlE));

			mysql_query("SET NAMES cp1251");

			$result = "INSERT INTO  `ufo` ( number, TEXT, data, user, COMMENT ) VALUES ('$release_ex[0]',  '$xmldb',  '$date',  '{$_SESSION['login']}',  '')";
			$res = mysql_query($result);
			if (!$res) {
				throw new RuntimeException('Не удалось сохранить выпуск ЮФО.');
			}
			bufferStore()->publish('ufo', $release_ex[0], 'ufotest',
				$_SESSION['login']);



			echo "<p class='ui-notice'>Данные отправлены на публикацию</p>";

			bufferDelete('xml/ufo_done.xml');

			mysql_query("SET NAMES utf8");
			$q = mysql_query("SELECT * FROM  `ufo` WHERE `number`='$release_ex[0]'");
			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			echo "\n";
			echo "<table align='center' border='2'>";
			echo "<tr><th>Номер выпуска</th><th style='width: 600px;'>Содержание</th><th>Дата составления</th><th>Пользователь</th></tr>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				echo	"<tr>";
				$f = mysql_fetch_array($q);
				echo "<td>$f[number]</td> <td>$f[text]</td> <td>$f[data]</td> <td>$f[user]</td>";
				echo "\n";
				echo "</tr>";
			}
			echo "</table>";
			$x = 0;
			try { include __DIR__ . "/../helpers/ufo_rtf.php"; }
            catch (Exception $exception) {
                renderDigestDocumentFailure(array('Не удалось сформировать документ. Проверьте карту и доступ к архиву. Если публикация уже выполнена, повторно отправлять её не нужно.'));
                echo '</div></body></html>';
                exit;
            }


			$login_user = $_SESSION['login'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
			$res_text = "UFO. Под учетной записью " . $login_user . " раздел UFO отправлен на публикацию с формированием бюллетеня. Номер публикации: " . $release;
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('4444','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);
		}

		if (isset($_POST['rtfufo'])) {
			$file = 'xml/ufotest.xml';
			$newfile = 'xml/ufo_done.xml';
			if (!bufferCopy($file, $newfile)) {
				echo "не удалось скопировать $file...\n";
			}
			$x = 1;
			try { include __DIR__ . "/../helpers/ufo_rtf.php"; }
            catch (Exception $exception) {
                renderDigestDocumentFailure(array('Не удалось сформировать документ. Проверьте карту и доступ к архиву. Если публикация уже выполнена, повторно отправлять её не нужно.'));
                echo '</div></body></html>';
                exit;
            }
			echo "<p class='ui-notice'> Бюллетень сформирован и сохранен в сетевой папке<br><br><br> Публикация готова к согласованию</p>";

			$login_user = $_SESSION['login'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
			$res_text = "UFO. Под учетной записью " . $login_user . " Бюллетень сформирован и сохранен в сетевой папке<br> Публикация готова к согласованию";
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('4444','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);
		}







		?>

	</div>

</body>
</html>
