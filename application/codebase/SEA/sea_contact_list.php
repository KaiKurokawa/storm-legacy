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
	<title>Список контактов для оповещений Навтекс</title>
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

		<input type="button" class="btn-style2" value="Добавить контакт для оповещения" onclick="window.open('sea_add_contact.php','Добавление контакта для оповещения','width=1080,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')">


		<br>
		<br>
		<?php

		include '../SEA/sea_dbconn.php';
		$simbol = array('\r\n', '\r', '\n');

		/////////////////////
		if (empty($_POST['delit']) and !isset($_POST['pre_delit']) or !empty($_POST['cancel'])) {


			$q = mysql_query("SELECT * FROM  `sea_contacts`");

			echo "\n";
			echo "<table align=center style='width: 1000px;'>";
			echo "<caption><tr><th width='28%'>Наименование</th><th width='28%'>Электронная почта</th><th>Комментарий</th><th>Действия</th></tr></caption>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				$f = mysql_fetch_array($q);
				echo	"<tr>";

				echo "<td>$f[name]</td> <td>$f[email]</td><td>$f[comment]</td>
<td><form action='../SEA/sea_contact_list.php' method='POST'>
				 <input type='submit' class='btn-style4' name='pre_delit' value='Удалить'/>
				  <input type='hidden' name='id_del' value=" . $f[id] . " /></form> <br>
				  <form action='sea_add_contact.php' method='POST'>
				   <input type='hidden' name='id_edit' value=" . $f[id] . " />
				 <input type='submit' class='btn-style4' name='edit' value='Изменить'/>
				 </form>
				  <br></td>";
				echo "\n";
				echo "</tr>";
			}
			echo "</table>";
		}
		//////////////////////////////


		if (!empty($_POST['pre_delit'])) {
			$id_del = $_POST['id_del'];
			$q = mysql_query("SELECT * FROM  `sea_contacts` WHERE `id`= '$id_del'");
			$f = mysql_fetch_array($q);
			echo "<H2><b>Подтвердите удаление контакта</H2>";
			echo "<table align=center style='width: 1000px;'>";
			echo "<caption><tr><th width='28%'>Наименование</th><th width='28%'>Электронная почта</th><th>Комментарий</th></tr></caption>";
			echo "<tr><td>$f[name]</td> <td>$f[email]</td><td>$f[comment]</td></tr>
	<tr>
				  <td colspan=2>
	<form action='../SEA/sea_contact_list.php' method='POST'>
				 <input type='submit' class='btn-style4' name='cancel' value='Отмена'/>
				  </form> </td>
				  <td>
	<form action='../SEA/sea_contact_list.php' method='POST'>
				 <input type='submit' class='btn-style4' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_del' value=" . $id_del . " /></form> </td>
				  </tr>
	
	</table>";
		}

		if (!empty($_POST['delit'])) {
			$id_del = $_POST['id_del'];
			$result = "DELETE FROM `sea_contacts` WHERE `id`= '$id_del'";
			$res = mysql_query($result);
			echo "<meta http-equiv='refresh' content='1;URL=../SEA/sea_contact_list.php'><p align='center'><H2><b>Запись удалена<p>&nbsp;</H2></p>";
		}

		?>

	</div>