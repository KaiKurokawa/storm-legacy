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
	<title>Раздел Донесения</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="../NMU/nmu_style.css" type="text/css">
</head>

<body style="font-family:Tahoma;">

	<div id="navigation" align="center" style=" background-color:#206080;">

		<img alt="" src="./ugms/ugms.png" height="70px" width="70px" border="0" align="center">
		<br>
		<H3>
			<p align="center" style="color:#FFF" ;>Федеральное государственное бюджетное учреждение <br>«Северо-Кавказское управление по гидрометеорологии и мониторингу окружающей среды»</p>
		</H3>
		<br>
		<H5>
			<?php
			if (($_SESSION['access'] == "agro") or ($_SESSION['access'] == "synop") or ($_SESSION['access'] == "rivers") or ($_SESSION['access'] == "sea")
				or ($_SESSION['access'] == "envwaste") or ($_SESSION['access'] == "regions")
			) {
				echo "<a href='/ufo_parts.php'>Раздел ЮФО</a>";
				if (($_SESSION['access'] !== "regions")) {
					echo "<a href='/skfo_parts.php'>Раздел СКФО</a>";
				} else {
					echo "<a href='/NMU/nmu.php'>НМУ</a>";
				}
				echo "<a href='/warning.php'>Опасные явления</a>";
				echo "<a href='/informations.php'>Донесения</a>";
			}
			if (($_SESSION['access'] !== "agro") and ($_SESSION['access'] !== "synop") and ($_SESSION['access'] !== "rivers") and ($_SESSION['access'] !== "sea")
				and ($_SESSION['access'] !== "envwaste") and ($_SESSION['access'] !== "regions") and ($_SESSION['access'] !== "rostov")
			) {
				echo "<a href='/main.php'>Согласование отчетов ЮФО и СКФО</a>";
				echo "<a href='/ufo.php'>Новый выпуск по ЮФО</a>";
				echo "<a href='/skfo.php'>Новый выпуск по СКФО</a>";
				echo "<a href='/warning.php'>Опасные явления</a>";
				echo "<a href='/informations.php'>Донесения</a>";
				//echo "<a href='/informations.php'>Донесения</a>";
				echo "<a href='/NMU/nmu.php'>НМУ</a>";
			}

			echo "<a href='/logout.php'>Выход</a>";
			?>

		</H5>


	</div>
	<?php
	echo "<H5>  <p align=right text-color:#ffffff> Выполнен вход под уч.записью: " . $_SESSION['login'] . "</p</H5>";
	?>





	<div id='content'>

		<a class='btn-style2' href='/informations_add.php'>Добавить донесение</a>
		<input type="button" class="btn-style2" value="Контакты" onclick="window.open('contact_list.php','Работа с контактами')">
		<br>
		<br>
		<?php

		include 'dbconn.php';
		include 'route.php';

		/////////////////////
		if (($_SESSION['login'] == 'synoptic') or ($_SESSION['login'] == 'operator') or ($_SESSION['login'] == 'region') or ($_SESSION['login'] == 'admin')) {
			$q = mysql_query("SELECT * FROM `informations` ORDER BY id desc limit 40");
		} else {
			$q = mysql_query("SELECT * FROM  `informations` WHERE `user`='$_SESSION[login]' ORDER BY id desc limit 40");
		}
		$rows = mysql_num_rows($q);
		$fields = mysql_num_fields($q);
		echo "\n";
		echo "<table align=center style= 'width: 1100px;'>";
		echo "<tr><th width='9%'>Дата составления/изменения</th><th width='7%'>Номер</th><th>Тип</th><th width='45%'>Содержание</th><th>Автор</th><th width='20%'>Действия</th></tr></caption>";
		$symbol = array('/');

		for ($c = 0; $c < mysql_num_rows($q); $c++) {

			echo	"<tr>";
			$f = mysql_fetch_array($q);
			$number = str_replace($symbol, '-', $f[number]);
			$number = mb_strtoupper($number);
			$folder = $dir . $f['user'] . "/DONESENIE/" . $number . "/";
			$count_files = count(glob($folder . "*"));
			if ($count_files == 0) {
				$style_button_old = "disabled class='button-4'";
				$style_button = "disabled class='button-32'";
			} else {
				$style_button_old = "class='button-4'";
				$style_button = "class='button-32'";
			}
			echo "<td>$f[date]</td><td>$f[number]</td> <td>$f[type]</td><td width='30%'>$f[text]</td><td>$f[user]</td>
<td>				  				  
				  
<form action='informations_edit.php' method='POST'>
					<input type='submit' class='btn-style2' name='edit' value='Изменить' 
	
			 <p>  </p>	 <p>  </p> <input type='submit' class='btn-style2' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_edit' value=" . $f[id] . " />
				  <input type='hidden' name='user' value=" . $f[user] . " /></form>
				  

				  </td>";
			echo "<tr><td colspan='3'>
<form action='informations_report.php' method='POST'>
					<input type='submit' class='btn-style2' name='report' value='Сформировать файл телеграммы' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  </form>
				  <td colspan='2'>
				  <form action='check_area.php' method='POST'>
					<input type='submit' class='btn-style2' name='report' value='Сформировать фыйлы для email' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  <input type='hidden' name='area' value='info' />
				  <input type='hidden' name='info' value='info' /></form>
				  <br>
				  <form action='check_area_4list.php' method='POST'>
					<input type='submit' class='button-74' name='report' value='Сформировать фыйлы для email списком' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  <input type='hidden' name='area' value='info' />
				  <input type='hidden' name='info' value='info' /></form>
				  <td>
				  <form action='informations_send_mail.php' method='POST'>
					<input type='submit' $style_button_old name='report' value='Рассылка почты' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  <input type='hidden' name='number' value='$f[number]' />
				   <input type='hidden' name='folder' value=$folder />
				  <input type='hidden' name='mail_edit' value='mail_edit' /></form>
				  <br>
				  <form action='informations_send_mail_4list.php' method='POST'>
					<input type='submit' $style_button name='report' value='Рассылка почты' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  <input type='hidden' name='number' value='$f[number]' />
				   <input type='hidden' name='folder' value=$folder />
				  <input type='hidden' name='mail_edit' value='mail_edit' /></form>
</td</tr>

<tr><td colspan='3'>
<form action='del_files.php' method='POST'>
<input type='submit' class='button-24' name='del_files' value='Удалить файлы в каталоге $f[user]/DONESENIE/" . $number . " - $count_files' 
				  onclick=window.open('del_files.php','Создать оповещение','width=900,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')/>
				  <input type='hidden' name='area' value=$folder /></form>
	<td colspan='2'>			  
				  <form action='save_files_ALL.php' method='POST'>
<input type='submit' class='btn-style4' name='del_files' value='Сохранить файлы на локальный ПК- /" . $number . "/ - $count_files' 
				  onclick=window.open('save_files.php','Создать оповещение','width=900,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')/>
				  <input type='hidden' name='area' value=$folder />
				   <input type='hidden' name='info' value=$folder /></form>
</td>
<td></td>
</tr>

<tr bgcolor=#d6d6c2><td colspan='6'><br>
</td</tr>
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