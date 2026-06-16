<?php
session_start();
if (!isset($_SESSION['login'])) {
	//if(!isset($_SESSION['login']) or ($_SESSION['access']=="regions") or ($_SESSION['access']=="sea") or ($_SESSION['access']=="envwaste")){
	header("Location: index.php");
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
	<title>Раздел неблагоприятных метео условий</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="../styleTabl.css" type="text/css">
</head>

<body style="font-family:Tahoma;">

	<div id="navigation" align="center" style=" background-color:#206080;">

		<img alt="" src="../ugms/ugms.png" height="70px" width="70px" border="0" align="center">
		<br>
		<H3>
			<p align="center" style="color:#FFF" ;>Федеральное государственное бюджетное учреждение <br>«Северо-Кавказское управление по гидрометеорологии и мониторингу окружающей среды»</p>
		</H3>
		<br>
		<H4>
			<?php
			if (($_SESSION['access'] == "agro") or ($_SESSION['access'] == "synop") or ($_SESSION['access'] == "rivers") or ($_SESSION['access'] == "sea")
				or ($_SESSION['access'] == "envwaste") or ($_SESSION['access'] == "regions")
			) {
				echo "<a href='/ufo_parts.php'>Раздел ЮФО</a>";
				if (($_SESSION['access'] !== "regions")) {
					echo "<a href='/skfo_parts.php'>Раздел СКФО</a>";
				}
				echo "<a href='/warning.php'>Опасные явления</a>";
				echo "<a href='/informations.php'>Донесения</a>";
			}
			if (($_SESSION['access'] !== "agro") and ($_SESSION['access'] !== "synop") and ($_SESSION['access'] !== "rivers") and ($_SESSION['access'] !== "sea")
				and ($_SESSION['access'] !== "envwaste") and ($_SESSION['access'] !== "regions")
			) {
				echo "<a href='/main.php'>Согласование отчетов ЮФО и СКФО</a>";
				echo "<a href='/ufo.php'>Новый выпуск по ЮФО</a>";
				echo "<a href='/skfo.php'>Новый выпуск по СКФО</a>";
				echo "<a href='/warning.php'>Опасные явления</a>";
				echo "<a href='/informations.php'>Донесения</a>";
				echo "<a href='/NMU/nmu.php'>НМУ</a>";
			}
			echo "<a href='/logout.php'>Выход</a>";
			?>

		</H4>


	</div>
	<?php
	echo "<H5>  <p align=right text-color:#ffffff> Выполнен вход под уч.записью: " . $_SESSION['login'] . "</p</H5>";
	?>



	<div id='content'>
		<a class="btn-style2" href='nmu_add_new.php'>Сформировать НМУ new</a>

		<input type="button" class="btn-style2" value="Контакты для оповещения о НМУ" onclick="window.open('nmu_contact_list_new.php')">
		<input type="button" class="btn-style2" value="Населенные пункты" onclick="window.open('nmu_area_list.php')">
		<input type="button" class="btn-style2" value="Источники НМУ" onclick="window.open('nmu_source_list_new.php')">
		<input type="button" class="btn-style2" value="Удаление файлов НМУ" onclick="window.open('nmu_drop_files.php')">
		<br>

		<?php
		include '../dbconn.php';
		include '../route.php';

		//$count_files=count(glob($dir."MOS/*.rtf"))+count(glob($dir."MOS/*.pdf"));
		//echo "<br><br><form align=right margin-right=50px action='del_files_MOS.php' method='POST'>
		//<input margin-right=50px type='submit' class='btn-style2' name='del_files' value='Удалить файлы в каталоге /MOS - $count_files' 
		//				  onclick=window.open('del_files.php','Создать оповещение','width=900,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')/>
		//				  <input type='hidden' name='area' value=".$f[area]." /></form><br><br>";

		///////////////////////// Просмотр истории подтвержденных НМУ

		echo "<table align=right style= '		
width: 500px;
font-size: 10px;'>";
		echo "<form action='' method=POST>";
		//echo "<caption><H3>Поиск: </H3></caption>";

		echo "<tr><td>
 <input type='date' class='btn-style4' name='date_start' value=" . date('d.F.Y H:i:s') . ">
 </td>
 <td>
 <input type='date' class='btn-style4' name='date_end' value=" . date('d.F.Y H:i:s') . ">
 </td>";

		echo "<td><input type='Submit' class='btn-style2' name='nmu_yes' value='Поиск подтвержденных НМУ'></td></tr></form>";
		echo "</table><br>";


		$date_now = date('Y-m-d');
		$query_allSource = mysql_query("SELECT * FROM `nmu_source`");
		$count_source_all = mysql_num_rows($query_allSource);
		/////////////////таблица контроля выбранных элементов
		echo "<br><table align=left style= '		
width: 230px;
font-size: 10px;'>
<caption>Статус сформированного НМУ за сегодня</caption>";


		$query_table = mysql_query("SELECT * FROM `nmu2` WHERE `date` LIKE '$date_now%' ORDER BY `number`");

		for ($c = 0; $c < mysql_num_rows($query_table); $c++) {

			$f_result = mysql_fetch_array($query_table);

			if (($c == 0)) {
				$table_number = $f_result['number'];
				echo "<tr><td style= 'background: lime;' ><H4>Номер НМУ: $table_number</H4></td></tr>";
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
							$query_city_name = mysql_query("SELECT * FROM `nmu_area` WHERE `name` LIKE '$city_arr_uniq_cell'");
							$f_city_name = mysql_fetch_array($query_city_name);
							$id_nmu_area = $f_city_name['id_nmu_area'];
							$query_source_byCity = mysql_query("SELECT * FROM `nmu_source` WHERE `id_nmu_area`='$id_nmu_area'");
							$count_source_byCity = mysql_num_rows($query_source_byCity);
							$count_source = $count_source_byCity + $count_source;
						}
					}
					//echo "<tr><td><H4>".count($city_arr_uniq)."</H4></td></tr>";
					echo "<tr><td><H4>Источников по Н.П. - $count_source</H4></td></tr>";
				}
				if ($f_result['status'] == "Уровень Источников") {
					$cont_arr = explode(";;", $f_result['contacts_id']);
					array_pop($cont_arr);
					echo "<tr><td><H4>Источников отдельно - $count($cont_arr)</H4></td></tr>";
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
								$query_city_name = mysql_query("SELECT * FROM `nmu_area` WHERE `name` LIKE '$city_arr_uniq_cell'");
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
					$soutce_sum = $count_source + $sours_count;

					if ($soutce_sum == $count_source_all) {
						$color = "style= 'background: lime;'";
					} else {
						$color = "style= 'background: yellow;'";
					}

					echo "<tr><td $color><H4>Всего учтено источников: $soutce_sum из $count_source_all</H4></td></tr>";
				}
			}
		}
		$soutce_sum = $count_source + $sours_count;

		if ($soutce_sum == $count_source_all) {
			$color = "style= 'background: lime;'";
		} else {
			$color = "style= 'background: yellow;'";
		}

		echo "<tr><td $color><H4>Всего учтено источников: $soutce_sum из $count_source_all</H4></td></tr>";

		if (isset($_POST['areaNMU']) or isset($_POST['areaNMU2']) or isset($_POST['areaNMU_total'])) {
			$query_count_area = mysql_query("SELECT * FROM `nmu_area`");
			if (count($_POST['areaNMU']) == mysql_num_rows($query_count_area) or count($_POST['areaNMU2']) == mysql_num_rows($query_count_area)) {
				$color = "style= 'background: lime;'";
			} else {
				$color = "style= 'background: yellow;'";
			}
			if (isset($_POST['areaNMU']) and !empty($_POST['areaNMU']) and empty($_POST['areaNMU2'])) {
				echo "<tr><td $color>Выбрано Н.П. для оповещения по источникам: " . count($_POST['areaNMU']) . " из " . mysql_num_rows($query_count_area) . "</td></tr>";
			}
			if (isset($_POST['areaNMU2']) and !empty($_POST['areaNMU2'])) {
				echo "<tr><td $color>Выбрано Н.П. для оповещения по источникам: " . count($_POST['areaNMU2']) . " из " . mysql_num_rows($query_count_area) . "</td></tr>";
			}
		}

		if (isset($_POST['areaNMU_total'])) {
			$areaNMU_total = $_POST['areaNMU_total'];

			/*
echo count($areaNMU_total);
$a=0;		
$query2 = mysql_query("SELECT * FROM `nmu_source`");
for ($c=0; $c<mysql_num_rows($query2); $c++) {
	
$fg = mysql_fetch_array($query2);
for ($b=0; $b<count($areaNMU_total); $b++) {
//	echo "<br>".$areaNMU_total[$b]."==".$fg['id_nmu_area']."<br>";
	if($areaNMU_total[$b]==$fg['id_nmu_area']) {
		$areaNMU_total_arr[$a]=$fg['id_nmu_source'];
		$a++;
	}
}
}
*/
			echo "<tr><td $color>Выбрано Н.П. для оповещения без источников: " . count($areaNMU_total) . " из " . mysql_num_rows($query_count_area) . "</td></tr>";

			if (isset($_POST['areaNMU']) and !empty($_POST['areaNMU'])) {
				$countNP = count($areaNMU_total) + count($_POST['areaNMU']);
			}
			if (isset($_POST['areaNMU2']) and !empty($_POST['areaNMU2'])) {
				$countNP = count($areaNMU_total) + count($_POST['areaNMU2']);
			}
			if (empty($_POST['areaNMU']) and empty($_POST['areaNMU2'])) {
				$countNP = count($areaNMU_total);
			}
			//$countNP=count($areaNMU_total)+count($_POST['areaNMU2']);

			if ($countNP == mysql_num_rows($query_count_area)) {
				$color = "style= 'background: lime;'";
			} else {
				$color = "style= 'background: yellow;'";
			}
			echo "<tr><td $color><H4>Всего выбрано Н.П.: <i>" . $countNP . " из " . mysql_num_rows($query_count_area) . "</i></H4></td></tr>";
		}
		if (isset($_POST['sourceNMU_select']) or isset($_POST['contactsNMUgo'])) {
			$query_count_contacts = mysql_query("SELECT * FROM `nmu_source`");
			if (count($_POST['sourceNMU_select']) == mysql_num_rows($query_count_contacts)) {
				$color = "style= 'background: lime;'";
			} else {
				$color = "style= 'background: yellow;'";
			}
			echo "<tr><td $color><H4>Выбрано источников: <i>" . count($_POST['sourceNMU_select']) . " из " . mysql_num_rows($query_count_contacts) . "</i></H4></td></tr>";


			////
			$aw = 0;
			$query2 = mysql_query("SELECT * FROM `nmu_source`");
			for ($c = 0; $c < mysql_num_rows($query2); $c++) {

				$fg = mysql_fetch_array($query2);
				for ($b = 0; $b < count($areaNMU_total); $b++) {
					//	echo "<br>".$areaNMU_total[$b]."==".$fg['id_nmu_area']."<br>";
					if ($areaNMU_total[$b] == $fg['id_nmu_area']) {
						$areaNMU_total_arr[$aw] = $fg['id_nmu_source'];
						$aw++;
					}
				}
			}
			////
			if (isset($areaNMU_total)) {

				$countSR = count($areaNMU_total_arr) + count($_POST['sourceNMU_select']);

				if ($countSR == mysql_num_rows($query_count_contacts)) {
					$color = "style= 'background: lime;'";
				} else {
					$color = "style= 'background: yellow;'";
				}
				echo "<tr><td $color><H4>Всего учтено источников: " . $countSR . " из " . mysql_num_rows($query_count_contacts) . "</i></H4></td></tr>";
			}
		}
		/*
if (isset($_POST['contactsNMUgo']) and empty($sourceNMU_select)) {
$countSR=count($areaNMU_total_arr);
	
	if($countSR==mysql_num_rows($query_count_contacts)){
		$color="style= 'background: lime;'";
	}
	else {
		$color="style= 'background: yellow;'";
	}
echo "<tr><td $color><H4>Всего учтено источников: ".$countSR." из ".mysql_num_rows($query_count_contacts)."</i></H4></td></tr>";	
}
	  
*/
		echo "</td></tr></table>";



		////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

		if (isset($_POST['nmu_yes'])) {
			$date_start = $_POST['date_start'];
			$date_end = $_POST['date_end'];
			//	setcookie("area_search",$area_search);
			//$area_search=$_COOKIE["area_search"];

			$q = mysql_query("SELECT * FROM  `nmu2` WHERE `level` like 'yes%' and `date` between '$date_start' and '$date_end'");
		}
		if (isset($_POST['nmu_yes']) & empty($_POST['date_start']) & empty($_POST['date_end'])) {
			//	$q = mysql_query("SELECT * FROM  `nmu` WHERE `confirm` like 'nmu_yes' and `date` between '$date_start' and '$date_end'");
			$q = mysql_query("SELECT * FROM  `nmu2` WHERE `deleted`='0' ORDER BY id desc");
		}
		if (!isset($_POST['nmu_yes'])) {

			$q = mysql_query("SELECT * FROM  `nmu2` WHERE `deleted`='0' ORDER BY id desc");
		}
		/////////////////////////

		$rows = mysql_num_rows($q);
		$fields = mysql_num_fields($q);
		echo "\n";
		echo "<br><br><br><table align=center style= 'width: 1024px;'>";
		echo "<tr bordercolor='red' border=0><th width='10%'>Дата формирования</th><th width='8%'>Номер НМУ</th><th width='25%'>Содержание НМУ</th><th width='8%'>Статус НМУ</th><th width='10%'>Автор</th><th width='10%'>Уровень оповещения</th><th width='10%'>Количество Н.П./Источников</th><th>Действия</th></tr>";

		for ($c = 0; $c < mysql_num_rows($q); $c++) {

			$f = mysql_fetch_array($q);

			$cont_arr = explode(";;", $f['contacts_id']);
			$count_cont_arr = count($cont_arr) - 1;


			//echo	"<tr background='./images/online2.png'>";
			echo	"<tr border=0>";

			$symbol = array('/', '|', '\\');
			$number = str_replace($symbol, "-", $f[number]);

			echo "<td border=0>$f[date]</td> <td border=0>$f[number]</td> <td width='30%'>$f[text]</td> <td>$f[level]</td><td>$f[user]</td><td>$f[status]</td><td>$count_cont_arr</td>
<td style='text-align:left'>				  				  
		  
<form action='../NMU/nmu_edit_new.php' method='POST'>
				  <input type='submit' class='btn-style2' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_edit' value=" . $f[id] . " /></form> 
				  <br>
					
				  ";
			echo "\n";
			$date_array = explode('-', $f['date']);
			$date_Y = explode(' ', $date_array[2]);
			$count_files = count(glob($dir . 'NMU/' . $date_array[0] . '/' . $date_array[1] . '/' . $date_Y[0] . '/' . $number . '/*'));
			echo "

				<form action='nmu_detail.php' method='POST'>
					<input type='submit' $style_button name='report' value='Подробности' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  <input type='hidden' name='areaMOS' value=" . $folderMOS . " />
				   <input type='hidden' name='chk_dir' value=" . $dir . 'NMU/' . $date_array[0] . '/' . $date_array[1] . '/' . $date_Y[0] . '/' . $number . '/' . " />
				  <input type='hidden' name='detail' value='detail' /></form>


<tr>
				  <td colspan='4'>				  

				  </td>
				  <td colspan='4'>				 
				 
<form action='nmu_save_files.php' method='POST'>
<input type='submit' class='btn-style4' name='save_files' value='Сохранить файлы на локальный ПК из nmu/$date_Y[0]/$date_array[1]/$date_array[0] - $count_files шт')/>
				  <input type='hidden' name='area' value=" . $dir . 'NMU/' . $date_array[0] . '/' . $date_array[1] . '/' . $date_Y[0] . '/' . $number . '/' . " />
				  </form>

</td></tr>

";
		}
		echo "</table>";
		/////////////////////////


		//	echo $warning;


		//$xml = new SimpleXMLElement($pass);
		//$xml = new SimpleXMLElement('<xml/>');


		//$xml->asXML('test2.xml');

		?>

	</div>