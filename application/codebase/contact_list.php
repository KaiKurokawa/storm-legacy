<?php
header('Cache-Control: no cache'); //no cache
//session_cache_limiter('private_no_expire'); // works
session_start();
if (!isset($_SESSION['login'])) {
	header("Location: logout.php");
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
	<title>Список контактов для оповещений</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="style.css" type="text/css">
</head>

<body style="font-family:Tahoma;">

	<div id="navigation" align="center" style=" background-color:#206080;">

		<img alt="" src="./ugms/ugms.png" height="70px" width="70px" border="0" align="center">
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
			}
			echo "<a href='/logout.php'>Выход</a>";
			?>

		</H4>


	</div>
	<?php
	echo "<H5>  <p align=right text-color:#ffffff> Выполнен вход под уч.записью: " . $_SESSION['login'] . "</p</H5>";
	?>





	<div id='content'>

		<?php
		if (($_SESSION['access'] == "root")) {
			echo "<a  class='btn-style2' href='add_contact.php'>Добавить контакт для оповещения</a>";
		}
		?>
		<br>
		<br>
		<?php

		include 'dbconn.php';
		$simbol = array('\r\n', '\r', '\n');

		/////////////////////
		if (empty($_POST['delit'])) {
			echo "<H3>Контакт, комментарий которого содержит  \"nmu*\", добавляется автоматически в список получателей всех рассылок НМУ<b>;</b></H3> ";
			echo "<H3>Контакт, комментарий которого содержит  \"nmu123*\", добавляется автоматически в список получателей рассылок подтвержденных НМУ<b>;</b></H3> ";
			echo "<H3>Контакт с комментарием \"person\" оповещается персональным бланком<b>;</b></H3> ";
			echo "<H4>Если у одного контакта почтовых адресов два и более, то данные адреса должны разделяться между собой символом <b>;</b></H4> ";
			echo "<H4>Контакты в разделе MOS будут оповещаться только с помощью АСПД</H4> ";
			echo "<H4>ASPD| - заносится в комментарий для формирования телеграммы АСПД для контактов из зоны оповещения отличной от MOS</H4> ";
			echo "<H4>Структурная схема комментария состоит из: <br>
			1. Признак способа оповещения - посредством АСПД(заносится \"ASPD|\") или с помощью электронной почты (по умолчанию)<br>
			2. Класификация для быстрого выбора списка контактов(Лавиноопасность, Пожароопасность и т.п.)<br>
			3. Комментарий в свободной форме разделаяется символом *<br>
			Пример комментария для контаткта оповещаемого по email: \"лавиноопасность *далее любой комментарий\". 
			Пример комментария для контаткта оповещаемого по АСПД: \"ASPD|лавиноопасность *далее любой комментарий\".
			</H4> ";
			echo "<table class='btn-style82' align=right style= '		
width: 550px;
font-size: 11px;
padding-left: 0%; padding-right: 12%;'>";
			echo "<form action='contact_list.php' method=POST>";
			//echo "<caption><H3>Поиск: </H3></caption>";


			$select = mysql_query("SELECT DISTINCT `area` FROM  `contacts` ORDER BY `area` desc");
			echo "<tr><td width='20%'>" . $_POST['area_search'] . "</td><td><select name='area_search' style='width: 120px;'>";
			echo "<option value = '%'>ВСЕ</option>";
			for ($c = 0; $c < mysql_num_rows($select); $c++) {

				$f = mysql_fetch_array($select);
				echo "<option>" . $f['area'] . "</option>";
				echo $f['area'];
			}
			echo "</select></td>";

			echo "<td><input type='Submit' class='btn-style2' name='run' value='Показать'></td></tr></form>";
			echo "</table>";

			//$q = mysql_query("SELECT * FROM  `contacts` ORDER BY area desc");

			//$area_search=$_COOKIE["area_search"];	


			if (isset($_POST['run'])) {
				$area_search = $_POST['area_search'];
				//	setcookie("area_search",$area_search);
				//$area_search=$_COOKIE["area_search"];

				$q = mysql_query("SELECT * FROM  `contacts` WHERE `area` like '$area_search'");
			}
			if (!isset($_POST['run'])) {

				$q = mysql_query("SELECT * FROM  `contacts` ORDER BY area desc");
			}
			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			echo "\n";
			echo "<table align=center style='width: 1100px;'>";
			echo "<caption><tr><th width='6%'>Системный номер</th><th width='30%'>Наименование организаций</th><th>Телефон</th><th>Факс</th><th>Электронная почта</th><th>Зона оповещения</th><th>Комментарий</th><th>Действия</th></tr></caption>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				echo	"<tr>";
				$f = mysql_fetch_array($q);
				echo "<td>$f[id]</td><td>" . str_replace($simbol, '<br>', $f[name]) . "</td> <td>$f[phone]</td> <td>$f[faks]</td> <td>$f[email]</td><td>$f[area]</td><td>$f[comment]</td>
<td>";
				if (($_SESSION['access'] == "root")) {
					echo "<form action='contact_list.php' method='POST'>
				 <input type='submit' class='btn-style4' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_edit' value=" . $f[id] . " /></form> <br>
				  <form action='add_contact.php' method='POST'>
				   <input type='hidden' name='id_edit' value=" . $f[id] . " />
				 <input type='submit' class='btn-style4' name='edit' value='Изменить'/>
				 </form>
<br>";
				}
				echo "</td>";
				echo "\n";
				echo "</tr>";
			}
			echo "</table>";
		}
		//////////////////////////////


		if (!empty($_POST['delit'])) {
			$id_edit = $_POST['id_edit'];
			$result = "DELETE FROM `contacts` WHERE `id`= '$id_edit'";
			$res = mysql_query($result);
			echo "<meta http-equiv='refresh' content='1;URL=contact_list.php'><p align='center'><H2>Запись удалена<p>&nbsp;</H2></p>";
		}

		?>

	</div>