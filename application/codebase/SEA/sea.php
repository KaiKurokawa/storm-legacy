<?php
session_start();
if ((!isset($_SESSION['login'])) and (($_SESSION['access'] != "sea") or ($_SESSION['access'] != "oper"))) {
	//if(!isset($_SESSION['login']) or ($_SESSION['access']=="regions") or ($_SESSION['access']=="sea") or ($_SESSION['access']=="envwaste")){
	header("Location: index.php");
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
	<title>Раздел оповещений Навтекс</title>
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
				echo "<a href='/SEA/sea.php'>Навтекс</a>";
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
				echo "<a href='/NMU/nmu2.php'>НМУ Новый</a>";
			}
			echo "<a href='/logout.php'>Выход</a>";
			?>

		</H4>


	</div>
	<?php
	echo "<H5>  <p align=right text-color:#ffffff> Выполнен вход под уч.записью: " . $_SESSION['login'] . "</p</H5>";
	?>



	<div id='content'>
		<a class="btn-style2" href='sea_add.php'>Сформировать оповещение Навтекс</a>

		<input type="button" class="btn-style2" value="Контакты для оповещения Навтекс" onclick="window.open('sea_contact_list.php')">

		<input type="button" class="btn-style2" value="Удаление файлов Навтекс" onclick="window.open('sea_drop_files.php')">
		<br>

		<?php
		include '../dbconn.php';
		include '../route.php';

		// 090422 temporary $q = mysql_query("SELECT * FROM `sea` WHERE `closed`!='y' ORDER BY `id` DESC");
		$q = mysql_query("SELECT * FROM `sea` ORDER BY `id` DESC");

		$query_last_warning = mysql_query("SELECT * FROM `sea` WHERE `type_number` like 'OB%' ORDER BY `id` DESC LIMIT 1");
		$result_last_warning = mysql_fetch_array($query_last_warning);
		$last_id_warning = $result_last_warning['id'];

		$query_last_info = mysql_query("SELECT * FROM `sea` WHERE `type_number` like 'OE%' ORDER BY `id` DESC LIMIT 1");
		$result_last_info = mysql_fetch_array($query_last_info);
		$last_id_info = $result_last_info['id'];


		echo "<br><br><br><table align=center style= 'width: 1024px;'>";
		echo "<tr><th width='4%'>Индекс</th><th width='6%'>Дата</th><th width='8%'>Номер</th><th width='46%'>Текст</th><th width='6%'>Дата отправки</th><th>Действия</th></tr>";

		for ($c = 0; $c < mysql_num_rows($q); $c++) {

			$f = mysql_fetch_array($q);



			//echo	"<tr background='./images/online2.png'>";
			echo	"<tr border=2>";

			$symbol = array('/', '|', '\\');
			$number = str_replace($symbol, "-", $f[number]);

			echo "<td border=0>$f[type_number]</td> <td border=0>$f[date_message]</td> <td width='30%'>$f[internal_number]</td> <td>$f[text_full]</td><td>$f[date_send]</td>
<td style='text-align:left'>";


			if ($f['id'] == $last_id_warning or $f['id'] == $last_id_info) {
				echo "		  
<form action='../SEA/sea_delete.php' method='POST'>
				  <input type='submit' class='btn-style3' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_delete' value=" . $f[id] . " /></form> 
				  <br>
					
				  ";
			}
			if ($f['id'] == $last_id_warning) {
				echo "		  
<form action='../SEA/mail_edit.php' method='POST'>
				  <input type='submit' class='btn-style3' name='cancel' value='Отправить отмену'/>
				  <input type='hidden' name='id_cancel' value=" . $f[id] . " /></form> 
				  <br>
					
				  ";
			}
			echo "\n";
			$date_array = explode(' ', $f['date_message']);
			$date_day = mb_substr($date_array[0], 0, 2);
			$date_year = '20' . $date_array[3];

			//$date_month=mb_substr($date_array[1], 2, 2);
			$date_month = date('m', strtotime($date_array[2]));
			$count_files = count(glob($dir . 'sea/NAVTEX/' . $date_year . '/' . $date_month . '/' . $date_day . '/' . $f['type_number'] . '/*'));
			echo "

				<form action='mail_edit.php' method='POST'>
					<input type='submit' $style_button name='report' value='Отправить сообщение' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				   <input type='hidden' name='chk_dir' value=" . $dir . 'sea/NAVTEX/' . $date_year . '/' . $date_month . '/' . $date_day . '/' . $f['type_number'] . '/' . " />
				  <input type='hidden' name='mail_edit' value='mail_edit' /></form>

</td>
<tr>
				  <td colspan='3'>				  

				  </td>
				  <td colspan='3'>				 
				 
<form action='sea_save_files.php' method='POST'>
<input type='submit' class='btn-style4' name='save_files' value='Сохранить файлы на локальный ПК из sea/NAVTEX/$date_year/$date_month/$date_day/$f[type_number] - $count_files шт')/>
				  <input type='hidden' name='area' value=" . $dir . 'sea/NAVTEX/' . $date_year . '/' . $date_month . '/' . $date_day . '/' . $f['type_number'] . '/' . " />
				  </form>

</td></tr>
<tr><td colspan='6' style='background-color:#B2D1CE' >
</td></tr>

";
		}
		echo "</table>";

		?>

	</div>