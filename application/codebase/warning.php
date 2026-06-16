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
	<title>Раздел Опасные явления</title>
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
		<H4>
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
		<a class="btn-style2" href='/addwarning.php'>Добавить инф. об ОЯ</a>

		<input type="button" class="btn-style2" value="Контакты для оповещения" onclick="window.open('contact_list.php','Добавление сведений об опасных явлениях')">



		<?php
		include 'dbconn.php';
		include 'route.php';

		//$count_files=count(glob($dir."MOS/*.rtf"))+count(glob($dir."MOS/*.pdf"));
		//echo "<br><br><form align=right margin-right=50px action='del_files_MOS.php' method='POST'>
		//<input margin-right=50px type='submit' class='btn-style2' name='del_files' value='Удалить файлы в каталоге /MOS - $count_files' 
		//				  onclick=window.open('del_files.php','Создать оповещение','width=900,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')/>
		//				  <input type='hidden' name='area' value=".$f[area]." /></form><br><br>";


		include 'dbconn.php';
		include 'route.php';

		if (($_SESSION[login] == 'synoptic') or ($_SESSION['login'] == 'operator') or ($_SESSION['login'] == 'region') or ($_SESSION[login] == 'admin')) {
			//if(($_SESSION[login]=='synoptic') or ($_SESSION['login']=='operator') or ($_SESSION[login]=='admin')){
			$q = mysql_query("SELECT * FROM  `warning_active` ORDER BY id desc");
		} else {
			$q = mysql_query("SELECT * FROM  `warning_active` WHERE `user`='$_SESSION[login]' ORDER BY id desc");
		}
		$rows = mysql_num_rows($q);
		$fields = mysql_num_fields($q);
		echo "\n";
		echo "<br><br><br><table align=center style= 'width: 1100px;'>";
		echo "<tr bordercolor='red' border=0><th width='10%'>Дата начала</th><th width='13%'>Дата и время завершения</th><th width='35%'>Содержание ОЯ</th><th width='5%'>Округ</th><th width='10%'>Автор</th><th>Действия</th><th width='10%'>Статус публикации</th></tr>";

		for ($c = 0; $c < mysql_num_rows($q); $c++) {

			$f = mysql_fetch_array($q);

			if ($f['public'] == '1') {
				$bgcolor = "background='./images/online2.png'";
			}
			if ($f['public'] == '0') {
				$bgcolor = "bgcolor=#d6d6c2";
			}

			//echo	"<tr background='./images/online2.png'>";
			echo	"<tr border=0 $bgcolor>";
			$folder = $dir . $f['user'] . "/" . $f['area'] . "/";
			$folderMOS = $dir . $f['user'] . "/MOS/";
			//$count_files=count(glob($dir.$f[area]."/*"));
			$count_files = count(glob($folder . "/*"));
			$count_files_mos = count(glob($folderMOS . "*.rtf")) + count(glob($folder . "MOS/*.pdf"));

			echo "<td border=0>$f[date_start]</td> <td border=0>$f[date_end]</td> <td width='30%'>$f[text]</td> <td>$f[area]</td><td>$f[user]</td>
<td style='text-align:left'>				  				  
		  
<form action='warning_edit.php' method='POST'>
					<input type='submit' class='btn-style2' name='edit' value='Изменить' 
				  onclick=window.open('addwarning.php','Добавление сведений об опасных явлениях','width=800,height=400,location=no,status=0,titlebar=no,toolbar=0,left=0')/>
				  <br><br>
				  <input type='submit' class='btn-style2' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_edit' value=" . $f[id] . " /></form> 
				  <br>
					<form action='public_site.php' method='POST'>
					<input type='submit' class='btn-style3' style='width: 10em; white-space: pre-line;' name='public_site' value='Опубликовать на сайте' 
				 onclick=window.open('add_contact.php','Опубликовать на сайте','width=1080,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')/>
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  <input type='hidden' name='area' value=" . $f[area] . " /></form>
				  </td>";
			echo "\n";
			if ($f['public'] == '1') {
				echo "<td><img alt='' src='./images/online.png' height='40px' width='40px' align='center'><br>Опубликовано</td></tr>";
			}
			if ($f['public'] == '0') {
				echo "<td><img alt='' src='./images/offline.png' height='40px' width='40px' align='center'><br>Не опубликовано</td></tr>";
			}


			echo "<tr $bgcolor><td colspan='2'>
					<form action='check_area.php' method='POST'>
					<input type='submit' class='btn-style2' name='report' value='Оповещение ВСЕ' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  <input type='hidden' name='area' value=" . $f[area] . " /></form>
				  <br>
				  	<form action='check_area_4list.php' method='POST'>
					<input type='submit' class='button-74' name='report' value='Оповещение ВСЕ списком' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  <input type='hidden' name='area' value=" . $f[area] . " /></form>
				  </td>
				  <td colspan='2'>
				  	<form action='report_mos.php' method='POST'>
					<input type='submit' class='btn-style2' name='report' value='Оповещение MOS' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  <input type='hidden' name='area' value=" . $f[area] . " /></form>
				  
				  </td>
				  <td colspan='3'>

				<form action='mail_edit.php' method='POST'>
					<input type='submit' name='report' value='Рассылка почты' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  <input type='hidden' name='areaMOS' value=" . $folderMOS . " />
				   <input type='hidden' name='chk_dir' value=$folder />
				  <input type='hidden' name='mail_edit' value='mail_edit' /></form>
				  <br>
				  	<form action='mail_edit_4list.php' method='POST'>
					<input type='submit' class='button-32' name='report' value='Рассылка почты списком' />
				  <input type='hidden' name='id_report' value=" . $f[id] . " />
				  <input type='hidden' name='areaMOS' value=" . $folderMOS . " />
				   <input type='hidden' name='chk_dir' value=$folder />
				  <input type='hidden' name='mail_edit' value='mail_edit' /></form>
				  
</td></tr>

<tr $bgcolor><td colspan='2'>
<form action='del_files_ALL.php' method='POST'>
<input type='submit' class='button-24' name='del_files' value='Удалить файлы в каталоге $f[user]/$f[area] - $count_files' 
				  onclick=window.open('del_files.php','Создать оповещение','width=900,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')/>
				  <input type='hidden' name='area' value=" . $folder . " /></form>
				  </td>
				  <td colspan='2'>				  
<form action='del_files_MOS.php' method='POST'>
<input type='submit' class='button-24' name='del_files' value='Удалить файлы в каталоге $f[user]/MOS - $count_files_mos' 
				  onclick=window.open('del_files.php','Создать оповещение','width=900,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')/>
				  <input type='hidden' name='area' value=" . $folderMOS . " /></form>
				  </td>
				  <td colspan='3'>				 
				 
<form action='save_files_ALL.php' method='POST'>
<input type='submit' class='btn-style4' name='del_files' value='Сохранить файлы на локальный ПК- $f[user]/$f[area] - $count_files' 
				  onclick=window.open('save_files.php','Создать оповещение','width=900,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')/>
				  <input type='hidden' name='area' value=" . $folder . " />
				  <input type='hidden' name='areaMOS' value=" . $folderMOS . " /></form>

</td></tr>
<tr><td colspan='7'></td></tr>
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