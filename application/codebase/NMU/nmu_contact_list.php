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
			}
			echo "<a href='/logout.php'>Выход</a>";
			?>

		</H4>


	</div>
	<?php
	echo "<H5>  <p align=right text-color:#ffffff> Выполнен вход под уч.записью: " . $_SESSION['login'] . "</p</H5>";
	?>





	<div id='content'>

		<input type="button" class="btn-style2" value="Добавить контакт для оповещения" onclick="window.open('nmu_add_contact.php','Добавление контакта для оповещения','width=1080,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')">


		<br>
		<br>
		<?php

		include '../dbconn.php';
		$simbol = array('\r\n', '\r', '\n');

		/////////////////////
		if (empty($_POST['delit'])) {


			$q = mysql_query("SELECT * FROM  `nmu_contacts` ORDER BY id_nmu_contacts desc");

			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			echo "\n";
			echo "<table align=center style='width: 1100px;'>";
			echo "<caption><tr><th width='6%'>Системный номер</th><th width='28%'>Наименование организаций</th><th>Комментарий</th><th width='28%'>Электронная почта</th><th>Зона оповещения</th><th>Шаблон</th><th>Действия</th></tr></caption>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				echo	"<tr>";
				$f = mysql_fetch_array($q);
				$name_area = "";
				/////////////////////////////////////////
				$area = explode(",", $f['id_nmu_area']);
				$count = count($area);
				for ($i = 0; $i < $count; $i++) {
					$w = mysql_query("SELECT * FROM  `nmu_area` WHERE id_nmu_area=$area[$i]");
					$z = mysql_fetch_array($w);
					$name_area = $name_area . "<br>" . $z['name'];
				}

				////////////////////////////////////////



				echo "<td>$f[id_nmu_contacts]</td><td>" . str_replace($simbol, '<br>', $f[name]) . "</td> <td>$f[phone]</td><td>$f[email]</td><td>$name_area</td>
<td>" . $f[template] . "</td>
<td><form action='../NMU/nmu_contact_list.php' method='POST'>
				 <input type='submit' class='btn-style4' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_edit' value=" . $f[id_nmu_contacts] . " /></form> <br>
				  <form action='nmu_add_contact.php' method='POST'>
				   <input type='hidden' name='id_edit' value=" . $f[id_nmu_contacts] . " />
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
			$result = "DELETE FROM `nmu_contacts` WHERE `id_nmu_contacts`= '$id_edit'";
			$res = mysql_query($result);
			echo "<meta http-equiv='refresh' content='1;URL=../NMU/nmu_contact_list.php'><p align='center'><H2>Запись удалена<p>&nbsp;</H2></p>";
		}

		?>

	</div>