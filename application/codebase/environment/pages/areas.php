<?php
require_once __DIR__ . "/../../common/bootstrap.php";

if (!isset($_SESSION['login'])) {
	header("Location: /common/pages/login.php");
}
header('Content-type: text/html; charset=utf-8');

?>
<!DOCTYPE html>
<html>

<head>
	<title>Список н.п. для оповещений о НМУ</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="/data/static/styles/style.css" type="text/css">
</head>

<body class="app-shell ui-page directory-page directory-areas" style="font-family:Tahoma;">

	<?php require __DIR__ . "/../../common/templates/header.php"; ?>






	<div id='content'>
<div class="page-heading"><p class="page-heading__eyebrow">Справочники</p><h1>Населённые пункты</h1><p>Территории и районы оповещения о НМУ.</p></div>

		<input type="button" class="btn-style2" value="Добавить Н.П." onclick="window.open('/environment/pages/edit_area.php','Добавление населенного пункта','width=1080,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')">


		<br>
		<br>
		<?php

		require_once __DIR__ . "/../../common/legacy_database.php";
		$simbol = array('\r\n', '\r', '\n');

		if (empty($_POST['delit'])) {


			$q = mysql_query("SELECT * FROM  `nmu_area_new` ORDER BY id_nmu_area desc");

			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			echo "\n";
			echo "<div class='table-frame'><table class='ui-table directory-table directory-table--areas'><colgroup><col class='col-id'><col class='col-name'><col class='col-comment'><col class='col-actions'></colgroup>";
			echo "<thead><tr><th scope='col'>Системный номер</th><th scope='col'>Название Н.П.</th><th scope='col'>Район н.п.</th>
<th scope='col'>Действия</th></tr></thead>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				echo	"<tr>";
				$f = mysql_fetch_array($q);
				echo "<td>$f[id_nmu_area]</td><td>" . str_replace($simbol, '<br>', $f[name]) . "</td><td>" . str_replace($simbol, '<br>', $f[full_name]) . "</td>
<td><form action='/environment/pages/edit_area.php' method='POST'>
				 <input type='submit' class='ui-button ui-button--danger' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_edit' value=" . $f[id_nmu_area] . " /></form> <br>
				  <form action='/environment/pages/edit_area.php' method='POST'>
				   <input type='hidden' name='id_edit' value=" . $f[id_nmu_area] . " />
				 <input type='submit' class='btn-style4' name='edit' value='Изменить'/>
				 </form>
				  <br></td>";
				echo "\n";
				echo "</tr>";
			}
			echo "</table></div>";
		}

		?>

	</div>

</body>
</html>
