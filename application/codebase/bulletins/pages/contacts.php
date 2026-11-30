<?php
require_once __DIR__ . "/../../common/bootstrap.php";
require_once __DIR__ . "/../../common/helpers/presentation.php";

if (!isset($_SESSION['login'])) {
	header("Location: /common/actions/logout.php");
}

header('Content-type: text/html; charset=utf-8');

?>
<!DOCTYPE html>
<html>

<head>
	<title>Список контактов для оповещений</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="/data/static/styles/style.css" type="text/css">
</head>

<body class="app-shell ui-page directory-page directory-recipients" style="font-family:Tahoma;">

	<?php require __DIR__ . "/../../common/templates/header.php"; ?>






	<div id='content'>
<div class="page-heading"><p class="page-heading__eyebrow">Справочники</p><h1>Получатели оповещений</h1><p>Контакты и зоны оповещения для бюллетеней.</p></div>

		<?php
		if (($_SESSION['access'] == "root")) {
			echo "<a  class='btn-style2' href='/bulletins/pages/edit_contact.php'>Добавить контакт для оповещения</a>";
		}
		?>
		<br>
		<br>
		<?php

		require_once __DIR__ . "/../../common/legacy_database.php";
		$simbol = array('\r\n', '\r', '\n');

		if (empty($_POST['delit'])) {
			echo '<details class="directory-help"><summary>Правила заполнения контактов</summary><div>';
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
			echo '</div></details>';
echo "<form class='filter-bar' action='/bulletins/pages/contacts.php' method='POST'><div class='filter-bar__heading'>Зона оповещения</div><label>Округ / зона<select name='area_search'><option value='%'>Все зоны</option>";
            $select = mysql_query("SELECT DISTINCT `area` FROM `contacts` ORDER BY `area` desc");
            while ($contactArea = mysql_fetch_array($select)) {
                $selected = isset($_POST['area_search']) && $_POST['area_search'] === $contactArea['area'] ? ' selected' : '';
                echo '<option value="' . uiText($contactArea['area']) . '"' . $selected . '>' . uiText($contactArea['area']) . '</option>';
            }
            echo "</select></label><button type='submit' class='ui-button' name='run' value='Показать'>Показать</button></form>";




			if (isset($_POST['run'])) {
				$area_search = $_POST['area_search'];
				$q = mysql_query("SELECT * FROM  `contacts` WHERE `area` like '$area_search'");
			}
			if (!isset($_POST['run'])) {

				$q = mysql_query("SELECT * FROM  `contacts` ORDER BY area desc");
			}
			$rows = mysql_num_rows($q);
			$fields = mysql_num_fields($q);
			echo "\n";
			echo "<div class='table-frame'><table class='ui-table directory-table directory-table--recipients'><colgroup><col class='col-id'><col class='col-name'><col class='col-phone'><col class='col-phone'><col class='col-email'><col class='col-area'><col class='col-comment'><col class='col-actions'></colgroup>";
			echo "<thead><tr><th scope='col'>Системный номер</th><th scope='col'>Наименование организаций</th><th scope='col'>Телефон</th><th scope='col'>Факс</th><th scope='col'>Электронная почта</th><th scope='col'>Зона оповещения</th><th scope='col'>Комментарий</th><th scope='col'>Действия</th></tr></thead>";

			for ($c = 0; $c < mysql_num_rows($q); $c++) {
				echo	"<tr>";
				$f = mysql_fetch_array($q);
				echo "<td>$f[id]</td><td>" . str_replace($simbol, '<br>', $f[name]) . "</td> <td>$f[phone]</td> <td>$f[faks]</td> <td>$f[email]</td><td>$f[area]</td><td>$f[comment]</td>
<td>";
				if (($_SESSION['access'] == "root")) {
					echo "<form action='/bulletins/pages/contacts.php' method='POST'>
				 <input type='submit' class='ui-button ui-button--danger' name='delit' value='Удалить'/>
				  <input type='hidden' name='id_edit' value=" . $f[id] . " /></form> <br>
				  <form action='/bulletins/pages/edit_contact.php' method='POST'>
				   <input type='hidden' name='id_edit' value=" . $f[id] . " />
				 <input type='submit' class='btn-style4' name='edit' value='Изменить'/>
				 </form>
<br>";
				}
				echo "</td>";
				echo "\n";
				echo "</tr>";
			}
			echo "</table></div>";
		}

		if (!empty($_POST['delit'])) {
			$id_edit = $_POST['id_edit'];
			$result = "DELETE FROM `contacts` WHERE `id`= '$id_edit'";
			$res = mysql_query($result);
			echo "<meta http-equiv='refresh' content='1;URL=/bulletins/pages/contacts.php'><p align='center'><H2>Запись удалена<p>&nbsp;</H2></p>";
		}

		?>

	</div>

</body>
</html>
