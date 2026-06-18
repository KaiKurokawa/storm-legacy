<html>

<head>
	<title>НМУ неучтенные источники</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="../assets/styles/style_table.css" type="text/css">
</head>

<body style="font-family:Tahoma;">
	<div id="navigation" align="center" style=" background-color:#206080;">
		<img alt="" src="../assets/images/logo_ugms.png" height="70px" width="70px" border="0" align="center">
		<br>
		<H3>
			<p align="center" style="color:#FFF" ;>Федеральное государственное бюджетное учреждение <br>«Северо-Кавказское управление по гидрометеорологии и мониторингу окружающей среды»</p>
		</H3>
		<br>
		<H4>
			<?php
			include 'nmu_check_source.php';

			echo "<br><br><br><table align=left style= '		
width: 600px; align=center;
font-size: 12px;'>
<caption><b><i>Неучтенные источники</i></b></caption>
<tr><th>Источник</th><th>Предприятие</th>";
			for ($s = 0; $s < count($source_notUse_arr); $s++) {
				$sub_source_arr = explode("||", $source_notUse_arr[$s]);
				$result = "SELECT * FROM `nmu_contacts_new` WHERE `id_nmu_contacts`='$sub_source_arr[1]'";
				$res = mysql_query($result);
				$f = mysql_fetch_array($res);
				$name = strip_tags($f[name]);

				echo "<tr><td>$sub_source_arr[0]</td><td>$name</td>";
			}
			echo "</table>";

			?>