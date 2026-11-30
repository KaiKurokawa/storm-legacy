<?php
require_once __DIR__ . "/../../common/bootstrap.php";
require_once __DIR__ . "/../../common/storage/buffer_document.php";

if (!isset($_SESSION['login']) or ($_SESSION['access'] == "agro") or ($_SESSION['access'] == "regions") or ($_SESSION['access'] == "rivers") or ($_SESSION['access'] == "sea") or ($_SESSION['access'] == "envwaste") or ($_SESSION['access'] == "synop")) {
	header("Location: /common/pages/login.php");
    exit;
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
    <title>СКФО — предварительный просмотр</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta charset="utf-8">
    <link rel="stylesheet" href="/data/static/styles/style.css" type="text/css">
</head>

<body class="app-shell ui-page digest-page digest-preview" style="font-family:Tahoma;">

    <?php require __DIR__ . "/../../common/templates/header.php"; ?>




    <div id='content'>
<div class="page-heading"><p class="page-heading__eyebrow">Дайджест · СКФО</p><h1>Предварительный просмотр</h1><p>Проверьте текст и параметры перед публикацией.</p></div><div class="page-toolbar"><a class="ui-button" href="/digest/pages/skfo.php">Вернуться к редактированию</a></div>


        <?php
require_once __DIR__ . '/../helpers/document_requirements.php';
if (isset($_POST['publicrtf']) || isset($_POST['sk_rtf']) || isset($_POST['rtfskfo'])) {
    $problems = digestDocumentProblems('skfo', appConfig('paths', 'artifacts'), digestDocumentDirectory());
    if ($problems) {
        renderDigestDocumentFailure($problems);
        echo '</div></body></html>';
        exit;
    }
}


		require_once __DIR__ . "/../../common/legacy_database.php";
		require_once __DIR__ . "/../../common/paths.php";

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
			$res_text = "SKFO. Под учетной записью " . $login_user . " сохранен предварительный отчет раздела SKFO";
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('4444','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);

			//<------------------------- заполнение xml данными из таблицы для формирования бюллетеня

			$xml_table_skfo = bufferOpen('xml/table-skfo.xml');
			$xml_table_skfo->Ставрополь->s0 = $_POST['s0'];
			$xml_table_skfo->Ставрополь->s1 = $_POST['s1'];
			$xml_table_skfo->Ставрополь->s2 = $_POST['s2'];
			$xml_table_skfo->Ставрополь->s3 = $_POST['s3'];
			$xml_table_skfo->Ставрополь->s4 = $_POST['s4'];
			$xml_table_skfo->Ставрополь->s5 = $_POST['s5'];
			$xml_table_skfo->Ставрополь->sn = $_POST['sn'];
			$xml_table_skfo->Ставрополь->s6 = $_POST['s6'];

			$xml_table_skfo->Черкесск->ch0 = $_POST['ch0'];
			$xml_table_skfo->Черкесск->ch1 = $_POST['ch1'];
			$xml_table_skfo->Черкесск->ch2 = $_POST['ch2'];
			$xml_table_skfo->Черкесск->ch3 = $_POST['ch3'];
			$xml_table_skfo->Черкесск->ch4 = $_POST['ch4'];
			$xml_table_skfo->Черкесск->ch5 = $_POST['ch5'];
			$xml_table_skfo->Черкесск->chn = $_POST['chn'];
			$xml_table_skfo->Черкесск->ch6 = $_POST['ch6'];

			$xml_table_skfo->Нальчик->nl0 = $_POST['nl0'];
			$xml_table_skfo->Нальчик->nl1 = $_POST['nl1'];
			$xml_table_skfo->Нальчик->nl2 = $_POST['nl2'];
			$xml_table_skfo->Нальчик->nl3 = $_POST['nl3'];
			$xml_table_skfo->Нальчик->nl4 = $_POST['nl4'];
			$xml_table_skfo->Нальчик->nl5 = $_POST['nl5'];
			$xml_table_skfo->Нальчик->nln = $_POST['nln'];
			$xml_table_skfo->Нальчик->nl6 = $_POST['nl6'];

			$xml_table_skfo->Владикавказ->v0 = $_POST['v0'];
			$xml_table_skfo->Владикавказ->v1 = $_POST['v1'];
			$xml_table_skfo->Владикавказ->v2 = $_POST['v2'];
			$xml_table_skfo->Владикавказ->v3 = $_POST['v3'];
			$xml_table_skfo->Владикавказ->v4 = $_POST['v4'];
			$xml_table_skfo->Владикавказ->v5 = $_POST['v5'];
			$xml_table_skfo->Владикавказ->vn = $_POST['vn'];
			$xml_table_skfo->Владикавказ->v6 = $_POST['v6'];

			$xml_table_skfo->Назрань->nz0 = $_POST['nz0'];
			$xml_table_skfo->Назрань->nz1 = $_POST['nz1'];
			$xml_table_skfo->Назрань->nz2 = $_POST['nz2'];
			$xml_table_skfo->Назрань->nz3 = $_POST['nz3'];
			$xml_table_skfo->Назрань->nz4 = $_POST['nz4'];
			$xml_table_skfo->Назрань->nz5 = $_POST['nz5'];
			$xml_table_skfo->Назрань->nzn = $_POST['nzn'];
			$xml_table_skfo->Назрань->nz6 = $_POST['nz6'];

			$xml_table_skfo->Грозный->g0 = $_POST['g0'];
			$xml_table_skfo->Грозный->g1 = $_POST['g1'];
			$xml_table_skfo->Грозный->g2 = $_POST['g2'];
			$xml_table_skfo->Грозный->g3 = $_POST['g3'];
			$xml_table_skfo->Грозный->g4 = $_POST['g4'];
			$xml_table_skfo->Грозный->g5 = $_POST['g5'];
			$xml_table_skfo->Грозный->gn = $_POST['gn'];
			$xml_table_skfo->Грозный->g6 = $_POST['g6'];

			$xml_table_skfo->Махачкала->m0 = $_POST['m0'];
			$xml_table_skfo->Махачкала->m1 = $_POST['m1'];
			$xml_table_skfo->Махачкала->m2 = $_POST['m2'];
			$xml_table_skfo->Махачкала->m3 = $_POST['m3'];
			$xml_table_skfo->Махачкала->m4 = $_POST['m4'];
			$xml_table_skfo->Махачкала->m5 = $_POST['m5'];
			$xml_table_skfo->Махачкала->mn = $_POST['mn'];
			$xml_table_skfo->Махачкала->m6 = $_POST['m6'];

			$date_M = date('F');
			$xml_norma_skfo = bufferOpen('xml/norma-skfo.xml');
			$xml_norma_skfo->$date_M->Ставрополь = $_POST['sn'];
			$xml_norma_skfo->$date_M->Черкесск = $_POST['chn'];
			$xml_norma_skfo->$date_M->Нальчик = $_POST['nln'];
			$xml_norma_skfo->$date_M->Владикавказ = $_POST['vn'];
			$xml_norma_skfo->$date_M->Назрань = $_POST['nzn'];
			$xml_norma_skfo->$date_M->Грозный = $_POST['gn'];
			$xml_norma_skfo->$date_M->Махачкала = $_POST['mn'];

			bufferWrite($xml_norma_skfo);
			$xmldb2 = bufferJson($xml_norma_skfo);


			bufferWrite($xml_table_skfo);
			$xmldb2 = bufferJson($xml_table_skfo);



			$xml = bufferOpen('xml/skfotest.xml');

			$str = $_POST['s0'] . "\t" . $_POST['s1'] . "\t" . $_POST['s2'] . "\t" . $_POST['s3'] . "\t" . $_POST['s4'] . "\t" . $_POST['s5'] . "\t\t" . $_POST['s6'] . "\n" .
				$_POST['ch0'] . "\t" . $_POST['ch1'] . "\t" . $_POST['ch2'] . "\t" . $_POST['ch3'] . "\t" . $_POST['ch4'] . "\t" . $_POST['ch5'] . "\t\t" . $_POST['ch6'] . "\n" .
				$_POST['nl0'] . "\t" . $_POST['nl1'] . "\t" . $_POST['nl2'] . "\t" . $_POST['nl3'] . "\t" . $_POST['nl4'] . "\t" . $_POST['nl5'] . "\t\t" . $_POST['nl6'] . "\n" .
				$_POST['v0'] . "\t" . $_POST['v1'] . "\t" . $_POST['v2'] . "\t" . $_POST['v3'] . "\t" . $_POST['v4'] . "\t" . $_POST['v5'] . "\t\t" . $_POST['v6'] . "\n" .
				$_POST['nz0'] . "\t" . $_POST['nz1'] . "\t" . $_POST['nz2'] . "\t" . $_POST['nz3'] . "\t" . $_POST['nz4'] . "\t" . $_POST['nz5'] . "\t\t" . $_POST['nz6'] . "\n" .
				$_POST['g0'] . "\t" . $_POST['g1'] . "\t" . $_POST['g2'] . "\t" . $_POST['g3'] . "\t" . $_POST['g4'] . "\t" . $_POST['g5'] . "\t\t" . $_POST['g6'] . "\n" .
				$_POST['m0'] . "\t" . $_POST['m1'] . "\t" . $_POST['m2'] . "\t" . $_POST['m3'] . "\t" . $_POST['m4'] . "\t" . $_POST['m5'] . "\t\t" . $_POST['m6'];

			$map = $_POST['map'];
			$release = $_POST['release'];
			$date = $_POST['date'];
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
			$envwaste_title = str_replace("СКФО. ", "", $envwaste_title);
			$envwaste_title = "СКФО. " . $envwaste_title;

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
			$regions_text0 = $_POST['regions_text0'];
			$regions_text0 = str_replace("\r\n", "", $regions_text0);
			$regions_text0 = $regions_text0 . PHP_EOL;

			$regions_text1 = $_POST['regions_text1'];
			$regions_text1 = str_replace("\r\n", "", $regions_text1);
			$regions_text1 = $regions_text1 . PHP_EOL;

			$regions_text2 = $_POST['regions_text2'];
			$regions_text2 = str_replace("\r\n", "", $regions_text2);
			$regions_text2 = $regions_text2 . PHP_EOL;


			$seaforecast_title = $_POST['seaforecast_title'];
			$sevkaspii_text = $_POST['sevkaspii_text'];
			$sevkaspii_text = str_replace("\r\n", "", $sevkaspii_text);
			$sevkaspii_text = $sevkaspii_text . PHP_EOL;



			$date_array = explode("-", $date);
			$m = $date_array[1];
			$str_date = $date_array[2] . " " . $monthes[$m] . " " . $date_array[0] . "";

			$date_prognoz = $date_array[2] + 1;

			$xml->number = $release;
			$xml->date = $str_date;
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
			$xml->regions->text[0] = $regions_text0;
			$xml->regions->title[1] = $regions_title2;
			$xml->regions->text[1] = $regions_text1;
			$xml->regions->text[2] = $regions_text2;


			$xml->rivers->title = $rivers_title;
			$xml->rivers->text[0] = $rivers_text;

			$xml->seareport->title = $seareport_title;
			$xml->seareport->text[0] = $seareport_text;

			$xml->seaforecast->title = $seaforecast_title;
			$xml->seaforecast->sea[0]->text[0] = $sevkaspii_text;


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




			$xml = bufferOpen('xml/skfotest.xml');


			echo "<table align=center text-align=center bgcolor='afffaa'><caption><h2>Погода по СКФО</h2></caption><tr align=left ><td align=center>Номер выпуска: {$xml->number} </td></tr>";
			echo "<tr><td>Дата составления выпуска:  {$xml->date} {$xml->time}</td></tr></table>";

			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Опасные явления и неблагоприятные условия</h2></caption><tr><td>{$xml->warning->title}</td></tr>";
			echo "<tr><td>{$xml->warning->text[0]}</td></tr>";
			echo "<tr><td>{$xml->warning->text[1]}</td></tr>";
			echo "<tr><td>{$xml->warning->text[2]}</td></tr>
<tr><td>{$xml->warning->text[3]}</td></tr>
</table>";


			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Фактическая погода</h2></caption><tr><td> {$xml->real->title}  </td></tr>";



			//--------------чтение xml для нормы осадков

			$xml_t_skfo = bufferOpen('xml/table-skfo.xml');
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
</table></div>";


			if (!empty($_POST['montain_title'])) {
				echo "<table align='center' bgcolor='ffcc55'><br><tr><td>Высота снежного покрова в горных районах по СКФО</td></tr><tr><td> {$xml->montain->title}  </td></tr>";
				echo "<tr><td><br>{$xml->montain->text}</td></tr></table>";
			}
			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Обзор погоды</h2></caption><tr><td> {$xml->report->title} </td></tr>";
			echo "<tr><td>Текстовый абзац раздела <br>{$xml->report->text[0]}</td></tr></table>";

			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Агрометеорологические условия</h2></caption><tr><td>{$xml->agro->title}</td></tr>";
			echo "<tr><td>Текстовый абзац раздела <br>{$xml->agro->text[0]}</td></tr></table>";

			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Прогноз погоды</h2></caption><tr><td> {$xml->regions->title[0]} </td></tr>";
			echo "<tr><td>{$xml->regions->text[0]}</td></tr>";
			echo "<tr><td> {$xml->regions->title[1]} </td></tr>
<tr><td>{$xml->regions->text[1]}</td></tr>";
			echo "<tr><td>{$xml->regions->text[2]}</td></tr></table>";

			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Реки и водохранилища</h2></caption><tr><td>{$xml->rivers->title}</td></tr>";
			echo "<tr><td>{$xml->rivers->text[0]}</td></tr></table>";


			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Состояние морей</h2></caption><tr><td>{$xml->seareport->title}</td></tr>";
			echo "<tr><td>{$xml->seareport->text[0]}</td></tr></table>";


			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Прогноз погоды и состояния морей</h2></caption>
<tr><td align=center> {$xml->seaforecast->title} </td></tr>";
			echo "<tr><td>{$xml->seaforecast->sea[0]->name}{$xml->seaforecast->sea[0]->text[0]}</td></tr>";


			echo "<table align='center' bgcolor='ffcc55'><caption><h2>Мониторинг загрязнения среды</h2></caption>
<tr><td align=center>{$xml->envwaste->title}</td></tr>";
			echo "<tr><td>{$xml->envwaste->text[0]}</td></tr>";
			echo "<tr><td>{$xml->envwaste->text[1]}</td></tr>";
			echo "</table>";



			$login = $_SESSION['login'];
			$result = mysql_query("SELECT * FROM users WHERE login='$login'"); //извлекаем из базы все данные о пользователе с введенным логином
			$myrow = mysql_fetch_array($result);

			if ($myrow['access'] == 'gl_syn' or $myrow['access'] == 'root') {
				$signature = isset($_POST['signature']) ? $_POST['signature'] : (string) $xml->signature->sub;
				$release = isset($_POST['release']) ? $_POST['release'] : (string) $xml->number;
				echo "<form action='/digest/actions/save_skfo.php' method=POST>
<input type='hidden' name='release' value='$release' />
<input type='hidden' name='signature' value='$signature' />";
				echo "<p align='center'><input type='Submit' name='public' class='btn-style2' value='Отправить на публикацию'></p></form><br><br>";
				echo "<form action='/digest/actions/save_skfo.php' method=POST>
<input type='hidden' name='release' value='$release' />
<input type='hidden' name='signature' value='$signature' />";
				echo "<p align='center'><input type='Submit' name='publicrtf' class='btn-style2' value='Отправить на публикацию и сформировать бюллетень'></p></form><br><br>";
			}


			if ($myrow['access'] == 'oper') {
				$signature = isset($_POST['signature']) ? $_POST['signature'] : (string) $xml->signature->sub;
				$release = isset($_POST['release']) ? $_POST['release'] : (string) $xml->number;
				echo "<form action='/digest/actions/save_skfo.php' method=POST>
<input type='hidden' name='release' value='$release' />
<input type='hidden' name='signature' value='$signature' />";
				echo "<p align='center'><input type='Submit' name='rtfskfo' class='btn-style2' value='Отправить на согласование публикацию и сформировать бюллетень'></p></form><br><br>";
			}
		}
		if (isset($_POST['public'])) {
			$signature = $_POST['signature'];
			$release = $_POST['release'];
			echo "<p class='ui-notice'>Данные отправлены на публикацию </p>";

			echo "<br><br><form action='/digest/actions/save_skfo.php' method=POST>
<input type='hidden' name='release' value='$release' />
<input type='hidden' name='signature' value='$signature' />";
			echo "<p align='center'><input type='Submit' name='sk_rtf' class='btn-style2' value='Сформировать бюллетень'></p></form><br><br>";



			$release = $_POST['release'];
			$release_ex = explode("-", $release);

			if (!is_numeric($release_ex[0]) or $release_ex == 0) {
				echo "<script type='text/javascript'>
		window.alert('Некорректно заполнено поле: Номер выпуска');
		</script>";
				echo "<meta http-equiv='refresh' content='0; url=/digest/pages/skfo.php'>";
				exit;
			}

			$date = date('Y-m-d');
			$file = 'xml/skfotest.xml';
			$newfile = $dir_public . 'skfo.xml';

			if (!bufferCopy($file, $newfile)) {
				echo "не удалось скопировать $file...\n";
			}

			if (!bufferCopy('xml/skfotest.xml', 'xml/skfo_done.xml')) {
				echo "не удалось скопировать ufotest";
			}
			bufferDelete('xml/skfo_done.xml');

			$xmlE = bufferOpen($dir_public . 'skfo.xml');
			$xmldb = mysql_real_escape_string(bufferJson($xmlE));

			mysql_query("SET NAMES cp1251");

			$result = "INSERT INTO  `skfo` ( number, TEXT, data, user, COMMENT ) VALUES ('$release_ex[0]',  '$xmldb',  '$date',  '{$_SESSION['login']}',  '')";
			$res = mysql_query($result);
			if (!$res) {
				throw new RuntimeException('Не удалось сохранить выпуск СКФО.');
			}
			bufferStore()->publish('skfo', $release_ex[0], 'skfotest',
				$_SESSION['login']);

			mysql_query("SET NAMES utf8");
			$q = mysql_query("SELECT * FROM  `skfo` WHERE `number`='$release_ex[0]'");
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
			$res_text = "SKFO. Под учетной записью " . $login_user . " раздел SKFO отправлен на публикацию без формирования бюллетеня. Номер публикации: " . $release;
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('4444','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);
		}


		if (isset($_POST['sk_rtf'])) {
			try { include __DIR__ . "/../helpers/skfo_rtf.php"; }
            catch (Exception $exception) {
                renderDigestDocumentFailure(array('Не удалось сформировать документ. Проверьте карту и доступ к архиву. Если публикация уже выполнена, повторно отправлять её не нужно.'));
                echo '</div></body></html>';
                exit;
            }
			echo "<p class='ui-notice'>Бюллетень сформирован</p>";

			$login_user = $_SESSION['login'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
			$res_text = "SKFO. Под учетной записью " . $login_user . " сформирован бюллетень";
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('4444','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);
		}


		if (isset($_POST['publicrtf'])) {

			echo "<p class='ui-notice'>Данные отправлены на публикацию </p>";




			$release = $_POST['release'];
			$release_ex = explode("-", $release);

			if (!is_numeric($release_ex[0]) or $release_ex == 0) {
				echo "<script type='text/javascript'>
		window.alert('Некорректно заполнено поле: Номер выпуска');
		</script>";
				echo "<meta http-equiv='refresh' content='0; url=/digest/pages/skfo.php'>";
				exit;
			}

			$date = date('Y-m-d');
			$file = 'xml/skfotest.xml';
			$newfile = $dir_public . 'skfo.xml';
			if (!bufferCopy('xml/skfotest.xml', 'xml/skfo_done.xml')) {
				echo "не удалось скопировать ufotest";
			}

			if (!bufferCopy($file, $newfile)) {
				echo "не удалось скопировать $file...\n";
			}


			bufferDelete('xml/skfo_done.xml');


			$xmlE = bufferOpen($dir_public . 'skfo.xml');
			$xmldb = mysql_real_escape_string(bufferJson($xmlE));

			mysql_query("SET NAMES cp1251");

			$result = "INSERT INTO  `skfo` ( number, TEXT, data, user, COMMENT ) VALUES ('$release_ex[0]',  '$xmldb',  '$date',  '{$_SESSION['login']}',  '')";
			$res = mysql_query($result);
			if (!$res) {
				throw new RuntimeException('Не удалось сохранить выпуск СКФО.');
			}
			bufferStore()->publish('skfo', $release_ex[0], 'skfotest',
				$_SESSION['login']);

			mysql_query("SET NAMES utf8");
			$q = mysql_query("SELECT * FROM  `skfo` WHERE `number`='$release_ex[0]'");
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
				$x = 0;
				try { include __DIR__ . "/../helpers/skfo_rtf.php"; }
            catch (Exception $exception) {
                renderDigestDocumentFailure(array('Не удалось сформировать документ. Проверьте карту и доступ к архиву. Если публикация уже выполнена, повторно отправлять её не нужно.'));
                echo '</div></body></html>';
                exit;
            }
			}
			echo "</table>";

			$login_user = $_SESSION['login'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
			$res_text = "SKFO. Под учетной записью " . $login_user . " раздел SKFO отправлен на публикацию с формированием бюллетеня. Номер публикации: " . $release;
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('4444','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);
		}






		if (isset($_POST['rtfskfo'])) {
			$file = 'xml/skfotest.xml';
			$newfile = 'xml/skfo_done.xml';
			if (!bufferCopy($file, $newfile)) {
				echo "не удалось скопировать $file...\n";
			}
			$x = 1;
			try { include __DIR__ . "/../helpers/skfo_rtf.php"; }
            catch (Exception $exception) {
                renderDigestDocumentFailure(array('Не удалось сформировать документ. Проверьте карту и доступ к архиву. Если публикация уже выполнена, повторно отправлять её не нужно.'));
                echo '</div></body></html>';
                exit;
            }
			echo "<p class='ui-notice'> Бюллетень сформирован и сохранен в сетевой папке<br><br><br> Публикация готова к согласованию</p>";

			$login_user = $_SESSION['login'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
			$res_text = "SKFO. Под учетной записью " . $login_user . " Бюллетень сформирован и сохранен в сетевой папке<br> Публикация готова к согласованию";
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('4444','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);
		}

		?>

    </div>

</body>
</html>
