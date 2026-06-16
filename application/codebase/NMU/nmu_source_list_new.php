<?php
//header('Cache-Control: no cache'); //no cache
//session_cache_limiter('private_no_expire'); // works
session_start();
if (!isset($_SESSION['login'])) {
	header("Location: index.php");
}
//if(!empty($_POST['area_search'])){
//	setcookie("area_search","");
//	setcookie("area_search",$_POST['area_search'],time()+3000);
//}
header('Content-type: text/html; charset=utf-8');

?>
<!DOCTYPE html>
<html>

<head>
	<title>Список контактов для оповещений о НМУ</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="../style.css" type="text/css">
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
			if (($_SESSION['access'] == "agro") or ($_SESSION['access'] == "synop") or ($_SESSION['access'] == "rivers")) {
				echo "<a href='/ufo_parts.php'>Раздел ЮФО</a>";
				echo "<a href='/skfo_parts.php'>Раздел СКФО</a>";
			}
			if (($_SESSION['access'] !== "agro") and ($_SESSION['access'] !== "synop") and ($_SESSION['access'] !== "rivers")) {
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

		<a class="btn-style2" href='nmu_add_source.php'>Добавить источник для оповещения</a>


		<br>
		<br>
		<?php

		include '../dbconn.php';
		$simbol = array('\r\n', '\r', '\n');

		/////////////////////
		if (empty($_POST['delit'])) {



			$q = mysql_query("SELECT `nmu_source`.`id_nmu_source`,`nmu_source`.`name` AS 'name_source', `nmu_contacts_new`.`name` AS 'name_contacts', `nmu_area_new`.`name` AS 'name_area', `nmu_contacts_new`.`phone` AS 'phone', `nmu_contacts_new`.`email` AS 'email', `nmu_source`.`comment` AS 'comment'
FROM `nmu_source` left join `nmu_contacts_new` on `nmu_source`.`id_nmu_contacts` = `nmu_contacts_new`.`id_nmu_contacts` left join `nmu_area_new` on 
`nmu_source`.`id_nmu_area` = `nmu_area_new`.`id_nmu_area` ");

			//$q = mysql_query("SELECT `nmu_source`.`id_nmu_source`,`nmu_source`.`name` AS 'name_source', `nmu_contacts_new`.`name` AS 'name_contacts', `nmu_area_new`.`name` AS 'name_area', `nmu_contacts_new`.`phone` AS 'phone', `nmu_contacts_new`.`email` AS 'email', `nmu_source`.`comment` AS 'comment'
			//FROM `nmu_source` , `nmu_contacts_new` , `nmu_area_new`
			//WHERE `nmu_source`.`id_nmu_contacts` = `nmu_contacts_new`.`id_nmu_contacts`
			//AND `nmu_source`.`id_nmu_area` = `nmu_area_new`.`id_nmu_area`");

			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			echo "\n";
			echo "<table align=center style='width: 1100px;'>";
			echo "<caption><tr><th width='20%'>Источник</th><th width='20%'>Предприятие</th><th width='20%'>Населенный пункт</th><th>Телефон</th><th>Электронная почта </th><th>Комментарий</th><th>Действия</th></tr></caption>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				echo	"<tr>";
				$f = mysql_fetch_array($q);
				/*
$name_area="";
/////////////////////////////////////////
$area=explode(",", $f['id_nmu_area']);
$count=count($area);
for($i=0; $i<$count; $i++){
	$w = mysql_query("SELECT * FROM  `nmu_area` WHERE id_nmu_area=$area[$i]");
	$z = mysql_fetch_array($w);
	$name_area=$name_area."<br>".$z['name'];
}

////////////////////////////////////////
*/


				echo "<td>$f[name_source]</td><td>" . str_replace($simbol, '<br>', $f[name_contacts]) . "</td> <td>$f[name_area]</td><td>$f[phone]</td><td>$f[email]</td><td>$f[comment]</td>
<td><form action='' method='POST'>
				 <input type='submit' class='btn-style4' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_edit' value=" . $f[id_nmu_source] . " /></form> <br>
				  <form action='nmu_add_source.php' method='POST'>
				   <input type='hidden' name='id_edit' value=" . $f[id_nmu_source] . " />
				 <input type='submit' class='btn-style4' name='edit' value='Изменить'/>
				 </form>
				  <br></td>";
				echo "\n";
				echo "</tr>";
			}
			echo "</table>";
		}
		//////////////////////////////


		if (!empty($_POST['delit'])) {
			$id_edit = $_POST['id_edit'];
			$result = "DELETE FROM `nmu_source` WHERE `id_nmu_source`= '$id_edit'";
			$res = mysql_query($result);
			echo "<meta http-equiv='refresh' content='1;URL=../NMU/nmu_source_list_new.php'><p align='center'><H2>Запись удалена<p>&nbsp;</H2></p>";
		}

		?>

	</div>