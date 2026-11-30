<?php
require_once __DIR__ . "/../../common/bootstrap.php";
require_once __DIR__ . "/../../common/helpers/presentation.php";

if (!isset($_SESSION['login'])) {
	header("Location: /common/pages/login.php");
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
	<title>Раздел неблагоприятных метео условий</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="/data/static/styles/nmu_style.css" type="text/css">
</head>

<body class="app-shell ui-page records-page records-environment" style="font-family:Tahoma;">

	<?php require __DIR__ . "/../../common/templates/header.php"; ?>
	<div id='content'>
<div class="page-heading"><p class="page-heading__eyebrow">Окружающая среда</p><h1>НМУ</h1><p>Выпуски, условия оповещения и подготовленные документы.</p></div>
<div class="page-toolbar">
		<a class="btn-style2" href='/environment/pages/create.php'>Сформировать НМУ</a>

		<input type="button" class="ui-button" value="Контакты для оповещения о НМУ" onclick="window.open('/environment/pages/contacts.php')">
		<input type="button" class="ui-button" value="Населенные пункты" onclick="window.open('/environment/pages/areas.php')">
		<input type="button" class="ui-button" value="Источники НМУ" onclick="window.open('/environment/pages/sources.php')">
		<input type="button" class="ui-button" value="Удаление файлов НМУ" onclick="window.open('/environment/actions/delete_files.php')">
		</div>
<?php
		require_once __DIR__ . "/../../common/legacy_database.php";
		require_once __DIR__ . "/../../common/paths.php";


		// Просмотр истории подтвержденных НМУ

		?>
<form class="filter-bar" action="" method="POST"><div class="filter-bar__heading">История подтверждённых НМУ</div><label>С даты<input type="date" name="date_start" value="<?= uiText(isset($_POST['date_start']) ? $_POST['date_start'] : date('Y-m-d')) ?>"></label><label>По дату<input type="date" name="date_end" value="<?= uiText(isset($_POST['date_end']) ? $_POST['date_end'] : date('Y-m-d')) ?>"></label><button type="submit" name="nmu_yes" value="Поиск подтвержденных НМУ" class="ui-button">Найти</button></form>
<?php
useAppTimezone('local');
		$date_now = date('Y-m-d');
		$query_allSource = mysql_query("SELECT * FROM `nmu_source`");
		$count_source_all = mysql_num_rows($query_allSource);


		//таблица контроля выбранных элементов
		$query_table = mysql_query("SELECT * FROM `nmu2` WHERE `date` LIKE '$date_now%' and `deleted`='0' ORDER BY `number`");
		if (mysql_num_rows($query_table) > 0) {


			echo "<details class='monitor-panel'><summary>Контроль источников <span>$date_now</span></summary><div class='monitor-panel__body'><table class='ui-table summary-table'><thead><tr><th scope='col'>Статус сформированных НМУ</th></tr></thead>";




			for ($c = 0; $c < mysql_num_rows($query_table); $c++) {

				$f_result = mysql_fetch_array($query_table);

				if (($c == 0)) {
					$table_number = $f_result['number'];
					echo "<tr><td style= 'background: #FFCB80;' ><H4>Номер НМУ: $table_number</H4></td></tr>";
					if (isset($f_result['level'])) {
						if ($f_result['level'] == "no") {
							$statusNMU = "НМУ не ожидается";
							$colorStatus = "style= 'background: lime;'";
						}
						if ($f_result['level'] == "yesno") {
							$statusNMU = "Ожидается НМУ на ограниченный интервал времени";
							$colorStatus = "style= 'background: lime;'";
						}
						if ($f_result['level'] == "yes1") {
							$statusNMU = "Ожидается НМУ 1-ой категории";
							$colorStatus = "style= 'background: LightCoral;'";
						}
						if ($f_result['level'] == "yes2") {
							$statusNMU = "Ожидается НМУ 2-ой категории";
							$colorStatus = "style= 'background: FireBrick; color: LightYellow'";
						}
						if ($f_result['level'] == "yes3") {
							$statusNMU = "Ожидается НМУ 3-ой категории";
							$colorStatus = "style= 'background: DarkRed; color: LightYellow'";
						}
						echo "<tr><td $colorStatus ><H4>$statusNMU</H4></td></tr>";
					}
					if ($f_result['status'] == "Уровень Н.П.") {

						$cont_arr = explode(";;", $f_result['contacts_id']);
						array_pop($cont_arr);
						for ($s = 0; $s < count($cont_arr); $s++) {
							$cont_arr_cell = explode("||", $cont_arr[$s]);
							$city_arr[$s] = $cont_arr_cell[1];
						}
						$city_arr_uniq = array_unique($city_arr);
						for ($s = 0; $s <= count($city_arr_uniq); $s++) {
							if ($city_arr_uniq[$s] != "") {
								$city_arr_uniq_cell = $city_arr_uniq[$s];
								$query_city_name = mysql_query("SELECT * FROM `nmu_area_new` WHERE `name` LIKE '$city_arr_uniq_cell'");
								$f_city_name = mysql_fetch_array($query_city_name);
								$id_nmu_area = $f_city_name['id_nmu_area'];
								$query_source_byCity = mysql_query("SELECT * FROM `nmu_source` WHERE `id_nmu_area`='$id_nmu_area'");
								$count_source_byCity = mysql_num_rows($query_source_byCity);
								$count_source = $count_source_byCity + $count_source;
							}
						}
						echo "<tr><td><H4>Источников по Н.П. - $count_source</H4></td></tr>";
					}
					if ($f_result['status'] == "Уровень Источников") {
						$cont_arr = explode(";;", $f_result['contacts_id']);
						array_pop($cont_arr);
						$sours_count = count($cont_arr);
						echo "<tr><td><H4>Источников отдельно - $sours_count</H4></td></tr>";
					}
				} else {
					if ($f_result['number'] == $table_number) {
						if ($f_result['status'] == "Уровень Н.П.") {

							$cont_arr = explode(";;", $f_result['contacts_id']);
							array_pop($cont_arr);
							for ($s = 0; $s < count($cont_arr); $s++) {
								$cont_arr_cell = explode("||", $cont_arr[$s]);
								$city_arr[$s] = $cont_arr_cell[1];
							}
							$city_arr_uniq = array_unique($city_arr);
							for ($s = 0; $s <= count($city_arr_uniq); $s++) {
								if ($city_arr_uniq[$s] != "") {
									$city_arr_uniq_cell = $city_arr_uniq[$s];
									$query_city_name = mysql_query("SELECT * FROM `nmu_area_new` WHERE `name` LIKE '$city_arr_uniq_cell'");
									$f_city_name = mysql_fetch_array($query_city_name);
									$id_nmu_area = $f_city_name['id_nmu_area'];
									$query_source_byCity = mysql_query("SELECT * FROM `nmu_source` WHERE `id_nmu_area`='$id_nmu_area'");
									$count_source_byCity = mysql_num_rows($query_source_byCity);
									$count_source = $count_source_byCity + $count_source;
								}
							}
							echo "<tr><td><H4>" . count($city_arr_uniq) . "</H4></td></tr>";
							echo "<tr><td><H4>Источников по Н.П. - $count_source</H4></td></tr>";
						}
						if ($f_result['status'] == "Уровень Источников") {
							$source_arr = explode(";;", $f_result['contacts_id']);
							array_pop($source_arr);
							$sours_count = count($source_arr);
							echo "<tr><td><H4>Источников отдельно - $sours_count</H4></td></tr>";
						}
					}

					if ($f_result['number'] != $table_number) {
						$soutce_sum = "";
						$soutce_sum = $count_source + $sours_count;

						$color = "style= 'background: yellow;'";

						echo "<tr><td $color><H4>Всего учтено источников: $soutce_sum из $count_source_all</H4></td></tr>";

						echo "<tr><td style= 'background: grey;'><H4></H4></td></tr>";

						$sours_count = "";
						$count_source = "";
						$table_number = $f_result['number'];
						echo "<tr><td style= 'background: #FFCB80;' ><H4>Номер НМУ: $table_number</H4></td></tr>";
						if (isset($f_result['level'])) {
							if ($f_result['level'] == "no") {
								$statusNMU = "МНУ не ожидается";
								$colorStatus = "style= 'background: lime;'";
							}
							if ($f_result['level'] == "yes1") {
								$statusNMU = "Ожидается НМУ 1-ой категории";
								$colorStatus = "style= 'background: LightCoral;'";
							}
							if ($f_result['level'] == "yes2") {
								$statusNMU = "Ожидается НМУ 2-ой категории";
								$colorStatus = "style= 'background: FireBrick; color: LightYellow'";
							}
							if ($f_result['level'] == "yes3") {
								$statusNMU = "Ожидается НМУ 3-ой категории";
								$colorStatus = "style= 'background: DarkRed; color: LightYellow'";
							}
							echo "<tr><td $colorStatus ><H4>$statusNMU</H4></td></tr>";
						}
						if ($f_result['status'] == "Уровень Н.П.") {

							$cont_arr = explode(";;", $f_result['contacts_id']);
							array_pop($cont_arr);
							for ($s = 0; $s < count($cont_arr); $s++) {
								$cont_arr_cell = explode("||", $cont_arr[$s]);
								$city_arr[$s] = $cont_arr_cell[1];
							}
							$city_arr_uniq = array_unique($city_arr);
							for ($s = 0; $s <= count($city_arr_uniq); $s++) {
								if ($city_arr_uniq[$s] != "") {
									$city_arr_uniq_cell = $city_arr_uniq[$s];
									$query_city_name = mysql_query("SELECT * FROM `nmu_area_new` WHERE `name` LIKE '$city_arr_uniq_cell'");
									$f_city_name = mysql_fetch_array($query_city_name);
									$id_nmu_area = $f_city_name['id_nmu_area'];
									$query_source_byCity = mysql_query("SELECT * FROM `nmu_source` WHERE `id_nmu_area`='$id_nmu_area'");
									$count_source_byCity = mysql_num_rows($query_source_byCity);
									$count_source = $count_source_byCity + $count_source;
								}
							}
							echo "<tr><td><H4>Источников по Н.П. - $count_source</H4></td></tr>";
						}
						if ($f_result['status'] == "Уровень Источников") {
							$cont_arr = explode(";;", $f_result['contacts_id']);
							array_pop($cont_arr);
							$sours_count = count($cont_arr);
							echo "<tr><td><H4>Источников отдельно - $sours_count</H4></td></tr>";
						}
					}
				}
			}

			$soutce_sum = "";
			$soutce_sum = $count_source + $sours_count;

			$color = "style= 'background: yellow;'";

			echo "<tr><td $color><H4>Всего учтено источников: $soutce_sum из $count_source_all</H4></td></tr>";

			include __DIR__ . "/../helpers/check_sources.php";
			if ($source_notUse > 0) {
				echo "<tr><td style= 'background: DarkRed; color: LightYellow'>
	<input type='button' class='button button3' value='Неучтенные источники: $source_notUse' onclick='myFunction()'>	
	</td></tr>";
			} else {
				echo "<tr><td style= 'background: lime;'><H4>Неучтенные источники: $source_notUse</H4></td></tr>";
			}



			echo "<tr><td><form action='/environment/pages/create_summary.php' method='POST'>
				  <input type='submit' class='btn-style2' name='delit' value='Сформировать суточный отчет'/>
				  </form> </td></tr>";


			echo "</table></div></details>";
		}

		if (isset($_POST['nmu_yes'])) {
			$date_start = $_POST['date_start'];
			$date_end = $_POST['date_end'];
			$q = mysql_query("SELECT * FROM  `nmu2` WHERE `level` like 'yes%' and `date` between '$date_start' and '$date_end'");
		}
		if (isset($_POST['nmu_yes']) & empty($_POST['date_start']) & empty($_POST['date_end'])) {
			$q = mysql_query("SELECT * FROM  `nmu2` WHERE `deleted`='0' ORDER BY id desc");
		}
		if (!isset($_POST['nmu_yes'])) {

			$q = mysql_query("SELECT * FROM  `nmu2` WHERE `deleted`='0' ORDER BY id desc LIMIT 45");
		}
		$rows = mysql_num_rows($q);
        echo "<div class='table-frame'><table class='ui-table records-table records-table--environment'><caption>Записей: " . $rows . "</caption><colgroup><col class='col-date'><col class='col-number'><col class='col-content'><col class='col-level'><col class='col-author'><col class='col-count'><col class='col-actions'></colgroup><thead><tr><th scope='col'>Сформировано</th><th scope='col'>Номер НМУ</th><th scope='col'>Содержание</th><th scope='col'>Условия и оповещение</th><th scope='col'>Автор</th><th scope='col'>Объекты</th><th scope='col'>Действия</th></tr></thead>";
        while ($f = mysql_fetch_array($q)) {
            require __DIR__ . '/../templates/record.php';
        }
        if ($rows === 0) {
            echo "<tbody><tr><td class='table-empty' colspan='7'>Записей пока нет.</td></tr></tbody>";
        }
        echo '</table></div>';
?>

		<script type="text/javascript">
			function myFunction() {
				var myWindow = window.open('/environment/pages/unregistered_sources.php', 'Неучтенные источники',
					'toolbar=no',
					'location=no',
					'status=no',
					'menubar=no',
					'scrollbars=yes',
					'resizable=yes',
					'width=600px',
					'height=500px');
			}
		</script>

</div>
</body>
</html>
