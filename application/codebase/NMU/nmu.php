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
					//    echo "<a href='/NMU/nmu2.php'>НМУ Новый</a>";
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
				echo "<a href='/NMU/nmu2.php'>НМУ Новый</a>";
			}
			if ($_SESSION['access'] == "regions") {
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
		<a class="btn-style2" href='nmu_add.php'>Сформировать НМУ</a>

		<input type="button" class="btn-style2" value="Контакты для оповещения о НМУ" onclick="window.open('nmu_contact_list.php')">
		<input type="button" class="btn-style2" value="Населенные пункты" onclick="window.open('nmu_area_list.php')">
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
		echo "</table>";

		if (isset($_POST['nmu_yes'])) {
			$date_start = $_POST['date_start'];
			$date_end = $_POST['date_end'];
			//	setcookie("area_search",$area_search);
			//$area_search=$_COOKIE["area_search"];

			$q = mysql_query("SELECT * FROM  `nmu` WHERE `confirm` like 'nmu_yes' and `date` between '$date_start' and '$date_end'");
		}
		if (isset($_POST['nmu_yes']) & empty($_POST['date_start']) & empty($_POST['date_end'])) {
			//	$q = mysql_query("SELECT * FROM  `nmu` WHERE `confirm` like 'nmu_yes' and `date` between '$date_start' and '$date_end'");
			$q = mysql_query("SELECT * FROM  `nmu` WHERE `status`='active' ORDER BY id desc");
		}
		if (!isset($_POST['nmu_yes'])) {

			$q = mysql_query("SELECT * FROM  `nmu` WHERE `status`='active' ORDER BY id desc");
		}
		/////////////////////////

		$rows = mysql_num_rows($q);
		$fields = mysql_num_fields($q);
		echo "\n";
		echo "<br><br><br><table align=center style= 'width: 1024px;'>";
		echo "<tr bordercolor='red' border=0><th width='10%'>Дата формирования</th><th width='8%'>Номер НМУ</th><th width='25%'>Содержание НМУ</th><th width='8%'>Статус НМУ</th><th width='10%'>Автор</th><th width='8%'>Статус рассылки</th><th width='10%'>Дата рассылки</th><th>Действия</th></tr>";

		for ($c = 0; $c < mysql_num_rows($q); $c++) {

			$f = mysql_fetch_array($q);



			//echo	"<tr background='./images/online2.png'>";
			echo	"<tr border=0>";

			$symbol = array('/', '|', '\\');
			$number = str_replace($symbol, "-", $f[number]);

			echo "<td border=0>$f[date]</td> <td border=0>$f[number]</td> <td width='30%'>$f[text]</td> <td>$f[confirm]</td><td>$f[user]</td><td>$f[send]</td><td>$f[send_time]</td>
<td style='text-align:left'>				  				  
		  
<form action='../NMU/nmu_edit.php' method='POST'>
				  <input type='submit' class='btn-style2' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_edit' value=" . $f[id] . " /></form> 
				  <br>
					
				  ";
			echo "\n";
			$date_array = explode('-', $f['date']);
			$date_Y = explode(' ', $date_array[2]);
			$count_files = count(glob($dir . 'NMU/' . $date_array[0] . '/' . $date_array[1] . '/' . $date_Y[0] . '/' . $number . '/*'));
			echo "

				<form action='nmu_mail_edit.php' method='POST'>
					<input type='submit' $style_button name='report' value='Рассылка почты' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  <input type='hidden' name='areaMOS' value=" . $folderMOS . " />
				   <input type='hidden' name='chk_dir' value=" . $dir . 'NMU/' . $date_array[0] . '/' . $date_array[1] . '/' . $date_Y[0] . '/' . $number . '/' . " />
				  <input type='hidden' name='mail_edit' value='mail_edit' /></form>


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