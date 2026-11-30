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
	<title>Список контактов для оповещений о НМУ</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="/data/static/styles/style.css" type="text/css">
</head>

<body class="app-shell ui-page directory-page directory-sources" style="font-family:Tahoma;">

	<?php require __DIR__ . "/../../common/templates/header.php"; ?>






	<div id='content'>
<div class="page-heading"><p class="page-heading__eyebrow">Справочники</p><h1>Источники НМУ</h1><p>Источники, предприятия и ответственные контакты.</p></div>

		<a class="btn-style2" href='/environment/pages/edit_source.php'>Добавить источник для оповещения</a>


		<br>
		<br>
		<?php

		require_once __DIR__ . "/../../common/legacy_database.php";
		$simbol = array('\r\n', '\r', '\n');

		if (empty($_POST['delit'])) {



			$q = mysql_query("SELECT `nmu_source`.`id_nmu_source`,`nmu_source`.`name` AS 'name_source', `nmu_contacts_new`.`name` AS 'name_contacts', `nmu_area_new`.`name` AS 'name_area', `nmu_contacts_new`.`phone` AS 'phone', `nmu_contacts_new`.`email` AS 'email', `nmu_source`.`comment` AS 'comment'
FROM `nmu_source` left join `nmu_contacts_new` on `nmu_source`.`id_nmu_contacts` = `nmu_contacts_new`.`id_nmu_contacts` left join `nmu_area_new` on
`nmu_source`.`id_nmu_area` = `nmu_area_new`.`id_nmu_area` ");

			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			echo "\n";
			echo "<div class='table-frame'><table class='ui-table directory-table directory-table--sources'><colgroup><col class='col-name'><col class='col-name'><col class='col-town'><col class='col-phone'><col class='col-email'><col class='col-comment'><col class='col-actions'></colgroup>";
			echo "<thead><tr><th scope='col'>Источник</th><th scope='col'>Предприятие</th><th scope='col'>Населенный пункт</th><th scope='col'>Телефон</th><th scope='col'>Электронная почта </th><th scope='col'>Комментарий</th><th scope='col'>Действия</th></tr></thead>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				echo	"<tr>";
				$f = mysql_fetch_array($q);

				echo "<td>$f[name_source]</td><td>" . str_replace($simbol, '<br>', $f[name_contacts]) . "</td> <td>$f[name_area]</td><td>$f[phone]</td><td>$f[email]</td><td>$f[comment]</td>
<td><form action='' method='POST'>
				 <input type='submit' class='ui-button ui-button--danger' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_edit' value=" . $f[id_nmu_source] . " /></form> <br>
				  <form action='/environment/pages/edit_source.php' method='POST'>
				   <input type='hidden' name='id_edit' value=" . $f[id_nmu_source] . " />
				 <input type='submit' class='btn-style4' name='edit' value='Изменить'/>
				 </form>
				  <br></td>";
				echo "\n";
				echo "</tr>";
			}
			echo "</table></div>";
		}


		if (!empty($_POST['delit'])) {
			$id_edit = $_POST['id_edit'];
			$result = "DELETE FROM `nmu_source` WHERE `id_nmu_source`= '$id_edit'";
			$res = mysql_query($result);
			echo "<meta http-equiv='refresh' content='1;URL=/environment/pages/sources.php'><p align='center'><H2>Запись удалена<p>&nbsp;</H2></p>";
		}

		?>

	</div>

</body>
</html>
