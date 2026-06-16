<?php
header('Cache-Control: no cache'); //no cache
session_cache_limiter('private_no_expire'); // works
session_start();
if (!isset($_SESSION['login'])) {
	header("Location: index.php");
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
	<title>Формирование оповещения</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">
	<link rel="stylesheet" href="style.css" type="text/css">
</head>

<body style="font-family:Tahoma;">

	</script>
	<script language="JavaScript" type="text/JavaScript">
		function selectall_MOS(source) {
  checkboxes = document.getElementsByName('contacts_MOS[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>

	<?php
	date_default_timezone_set("UTC");
	include 'utf8_to_cp1251.php';
	include 'dbconn.php';
	include 'route.php';
	include 'file_name_funct.php';
	include 'report_rtf.php';

	$id_report = $_POST['id_report'];


	$simbol = array('\r\n', '\r', '\n', '<br>', '<br />', '<BR />');


	/////////////////////////////////////////////////////////////////////

	$search_report = mysql_query("SELECT * FROM report_mos_log WHERE id_report='$id_report' AND `table`='warning_active'");
	$myrow = mysql_fetch_array($search_report);
	if (!empty($myrow['id']) and empty($_POST['run'])) {

		echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: left; padding-left: 5%; padding-right: 5%;' action='' method=POST>";

		echo "
<input type='hidden' name='id_report' value=" . $_POST['id_report'] . " />

<input type='hidden' name='area' value=" . $_POST['area'] . " />

<br><br>
<input type='Submit' class='btn-style2' name='load_report_log' value='Загрузить данные из предыдущего формирования оповещения'></div><br>
<br><br>
</form>";
	}
	/////////////////////////////////////////////////////////////////////






	if (empty($_POST['run'])) {
		$area = $_POST['area'];
		echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: left; padding-left: 5%; padding-right: 5%;' action='' method=POST>";


		//M O S -->
		$query0 = mysql_query("SELECT * FROM `contacts` WHERE `area`='MOS'");
		$result0 = mysql_fetch_array($query0);

		echo "<table align=left style= 'alignment: center; 
	float: center;
	width: 450px;
font-size: 11px;
padding-left: 0.1%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
text-align: center;'>";
		echo "<caption>Таблица контактов МОС</caption><tr><th width='60%'>Наименование <br> организаций</th><th width='40%'>Комментарий</th></tr>";
		$js_fnc = "selectall_MOS";
		$js_cont = "contacts_MOS[]";

		echo "<tr><td colspan='2'><label><input type='checkbox' onClick='" . $js_fnc . "(this)'/><b>ОТМЕТИТЬ ВСЕ </b></label></td></tr>";
		do {

			$grupa[$i] .= "<tr><td><label><input type='checkbox' name=" . $js_cont . " value=" . $result0['id'] . ">" . str_replace($simbol, '', substr_replace($result0['name'], '', 200)) . " </td><td width='30%'><i> " . $result0['comment'] . "</i></label>";
		} while ($result0 = mysql_fetch_array($query0));
		//$grupa[$i] .= "</td></tr></select>";
		echo $grupa[$i];
		echo "</table>";
		//////// <-- M O S

		//////////////////////////////////////////////////////////////////////////////////////
		//////////////////////////////////////////////////////////////////////////////////////
		if (empty($_POST['load_report_log'])) {


			$q = mysql_query("SELECT * FROM  `warning_active` WHERE `id`=$id_report");

			$title = "Штормовое предупреждение";
			$f = mysql_fetch_array($q);

			$signature_post_mos = "ГИМЕТ";
			$text_end = "Доведено органам власти, МЧС и другим заинтересованным организациям ";
		}

		$selected = "";
		$selected_editor_post = "";



		if (!empty($_POST['load_report_log'])) {


			$q_log = mysql_query("SELECT * FROM  `report_mos_log` WHERE `id_report`=$id_report AND `table`='warning_active'");
			$f_log = mysql_fetch_array($q_log);

			$title = $f_log['title'];
			$signature_post_mos = $f_log['signature_post_mos'];

			/////////////////////////////////////////////////////////////////////////////////////////////
			$selected_editor_post1 = "";
			$selected_editor_post2 = "";
			$selected_editor_post3 = "";
			$selected_editor_post4 = "";
			$selected_editor_post5 = "";


			if ($f_log['editor_post'] == "СОСТАВИЛ ДЕЖУРНЫЙ СИНОПТИК") {
				$selected_editor_post1 = "selected='selected'";
			}
			if ($f_log['editor_post'] == "СОСТАВИЛ ДЕЖУРНЫЙ АГРОМЕТЕОРОЛОГ") {
				$selected_editor_post2 = "selected='selected'";
			}
			if ($f_log['editor_post'] == "СОСТАВИЛ ДЕЖУРНЫЙ ГИДРОЛОГ") {
				$selected_editor_post3 = "selected='selected'";
			}
			if ($f_log['editor_post'] == "СОСТАВИЛ ДЕЖУРНЫЙ ОКЕАНОЛОГ") {
				$selected_editor_post4 = "selected='selected'";
			}
			if ($f_log['editor_post'] == " ") {
				$selected_editor_post5 = "selected='selected'";
			}
			/////////////////////////////////////////////////////////////////////////////////////////////////
			if ($f_log['type_contacts'] == "ШТОРМ") {
				$selected_type_contacts1 = "selected='selected'";
			}
			if ($f_log['type_contacts'] == "АВИА") {
				$selected_type_contacts2 = "selected='selected'";
			}
			//////////////////////////////////////////////////////////////////////////////////////////////////
			if ($f_log['type'] == "WWRS40 RURD") {
				$selected_type1 = "selected='selected'";
			}
			if ($f_log['type'] == "WWRS41 RURD") {
				$selected_type2 = "selected='selected'";
			}
			if ($f_log['type'] == "NWRS44 RURD") {
				$selected_type3 = "selected='selected'";
			}

			//////////////////////////////////////////////////////////////////////////////////////////////////




			$signature_name = $f_log['signature_name'];
			$editor_post = $f_log['editor_post'];
			$editor_name = $f_log['editor_name'];
			$number = $f_log['number'];
			$text_end = $f_log['text_end'];
			$telephone = $f_log['telephone'];
		}
		/////////////////////////////////////////////////////////////////////////////////////////
		///////////////////////////////////////////////////////////////////////////////////////////
		//echo $signature_name;

		echo "<br><br><br><br> <div style='clear: left'></div>";

		if (!empty($_POST['load_report_log'])) {
			echo "<H2 style='color: red;'>Загружены данные из предыдущего формирования оповещения</H2><br>";
		}

		echo "<br><p><H3>Признак донесения: <br>";
		echo "<select name='type_contacts' style='width: 140px;'>";
		echo "<option $selected_type_contacts1>ШТОРМ</option>";
		echo "<option $selected_type_contacts2>АВИА</option>";
		echo "</select></H3> ";

		echo "<H3> <p style= 'float:center;'> Тип донесения <br><select size='1'  name='type'>
	<option value=''></option>
	<option value='WWRS40 RURD' $selected_type1>WWRS40 RURD  - Предупреждение Прогноз возникновения СГЯ (включая прогнозы 1-2,3 сутки, содержащие прогноз ОЯ и СГЯ) </option>
    <option value='WWRS41 RURD' $selected_type2>WWRS41 RURD  - Уточнение к предупреждению о возникновении СГЯ</option>
	<option value='NWRS44 RURD' $selected_type3>NWRS44 RURD  - Донесение об окончании СГЯ, включая информацию о предупредительных
	мерах по сниж. ущерба и нанесенном ущербе</option>
    </select></p> </H3></p>";

		echo "<p><H3>Номер оповещения:<br><textarea name='number' cols='15' rows='1'>$number</textarea></H3></p><br>";

		$title = str_replace('line', '', $title);
		$text_end = str_replace('<br />', '', $text_end);

		echo "<p><H3>Заголовок оповещения:<br><textarea name='title' cols='80' rows='4'>$title</textarea></H3></p>";
		$q = mysql_query("SELECT * FROM  `warning_active` WHERE `id`=$id_report");
		$f = mysql_fetch_array($q);
		echo "<p><H3>Текст оповещения:<br><textarea name='text' cols='80' rows='10' readonly>" . $f['text'] . "</textarea></H3></p>";
		echo "<p><H3>Дополнительная информация:<br><textarea name='text_end' cols='80' rows='5' >$text_end</textarea></H3></p>";
		echo "<input type='hidden' name='chk_user' value=" . $f['user'] . " />";
		echo "<H3>Должность ответственного в телеграмме: <br> <textarea name='signature_post_mos' cols='22' rows='1'>$signature_post_mos</textarea><br>";
		$select = mysql_query("SELECT * FROM `signature`");
		echo "<br><select name='signature_name'>";

		for ($c = 0; $c < mysql_num_rows($select); $c++) {
			$selected_signature = "";
			$f = mysql_fetch_array($select);
			if (isset($signature_name)) {
				$signature_name_log = mb_strtoupper($f['name']);
				if ($signature_name == $signature_name_log) {
					$selected_signature = "selected='selected'";
				}
			}

			echo "<option $selected_signature>" . $f['name'] . "</option>";
			echo $f['name'];
		}
		echo "</select> ";
	?>
		<input type="button" class="btn-style4" value="Редактировать список" onclick="window.open('edit_name_signature.php','Редактировать список','width=400,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')">
		<?php
		echo " <br>";

		echo "<p><H3>Составил:<br>";


		echo "<select name='editor_post'>";
		echo "<option $selected_editor_post5> </option>";
		echo "<option $selected_editor_post1>Составил дежурный синоптик</option>";
		echo "<option $selected_editor_post2>Составил дежурный агрометеоролог</option>";
		echo "<option $selected_editor_post3>Составил дежурный гидролог</option>";
		echo "<option $selected_editor_post4>Составил дежурный океанолог</option>";
		echo "</select>";
		echo "<H3>ФИО составителя:<br><textarea name='editor_name' cols='35' rows='1'>$editor_name</textarea></H3>";



		////////////////////////////
		echo "<H3>Контактный телефон:";
		$select = mysql_query("SELECT * FROM `phoneNumber`");
		echo "<br><select name='telephone'>";

		for ($c = 0; $c < mysql_num_rows($select); $c++) {
			$selected_telephone = "";
			$f = mysql_fetch_array($select);

			if (isset($telephone)) {
				if ($telephone == $f['number']) {
					$selected_telephone = "selected='selected'";
				}
			}

			echo "<option $selected_telephone>" . $f['number'] . "</option>";
			echo $f['number'];
		}
		echo "</select> ";
		?>
		<input type="button" class="btn-style4" value="Редактировать список номеров"
			onclick="window.open('edit_phone_number.php','Редактировать список','width=400,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')">
		<?php
		////////////////////////////
		////////////////////////////
		echo "<br><br><br><label><input type='radio' name='radio' value='gidro_off' onclick='hideFields(true)' checked> Не заполнять раздел гидролога</p></label>
<label><input type='radio' name='radio' value='gidro_on' onclick='hideFields(false)'> Заполнить раздел гидролога</p></label>";
		echo "<div id='hidden_fields'>
        <p >Должность: <input type=text name='editor_post_gidro' size='30' value='ДЕЖУРНЫЙ ГИДРОЛОГ'/></p>
        <p>ФИО: <input type=text name='editor_name_gidro' size='30' value='Волкова Людмила Константиновна'></p> ";


		////////////
		echo "<H3>Контактный телефон:";
		$select = mysql_query("SELECT * FROM `phoneNumber`");
		echo "<br><select name='telephone_gidro'>";

		for ($c = 0; $c < mysql_num_rows($select); $c++) {
			$selected_telephone = "";
			$f = mysql_fetch_array($select);

			if (isset($telephone)) {
				if ($telephone == $f['number']) {
					$selected_telephone = "selected='selected'";
				}
			}
			echo $f['number'];
			echo "<option $selected_telephone>" . $f['number'] . "</option>";
			//echo $f['number'];

		}
		echo "</select> ";
		?>
		<input type="button" class="btn-style4" value="Редактировать список номеров"
			onclick="window.open('edit_phone_number.php','Редактировать список','width=400,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')">
	<?php
		///////////
		echo "
</div>
<script type='text/javascript'>
        document.getElementById('hidden_fields').style.display = 'none';
function hideFields(hide){
        document.getElementById('hidden_fields').style.display = hide ? 'none' : 'block';
}
</script>";



		////////////////////////////


		echo "<input type='hidden' name='area' value=$area />";
		echo "<input type='hidden' name='id_report' value=" . $_POST['id_report'] . " />
<br><br><a class='btn-style4' href='/warning.php'>Отмена </a>&#8195;&#8195;&#8195;&#8195;&#8195;&#8195;  <input type='Submit' class='btn-style2' name='run' value='Сформировать оповещение'></div></form>";
	}


	if (!empty($_POST['run'])) {
		$number = $_POST['number'];
		$area = $_POST['area'];
		$id_report = $_POST['id_report'];
		$title = nl2br($_POST['title']);
		$text_end = nl2br($_POST['text_end']);
		$contacts_MOS = $_POST['contacts_MOS'];
		$type_contacts = $_POST['type_contacts'];
		$signature_post_mos = $_POST['signature_post_mos'];
		$type = $_POST['type'];
		$dir = $dir . $_POST['chk_user'] . "/";
		$telephone = $_POST['telephone'];
		$count_mos = count($contacts_MOS);

		$editor_post_gidro = $_POST['editor_post_gidro'];
		$radio = $_POST['radio'];
		$telephone_gidro = $_POST['telephone_gidro'];
		$editor_name_gidro = $_POST['editor_name_gidro'];


		if ($radio == "gidro_off") {
			$editor_post_gidro = "";
			$editor_name_gidro = "";
			$telephone_gidro = "";
		}


		if ($count_mos > 0) {

			$symbol2 = array('/', ' ');

			for ($i = 0; $i < $count_mos; $i++) {
				$query1 = mysql_query("SELECT * FROM  `contacts` where `id`=$contacts_MOS[$i]");
				$result1 = mysql_fetch_array($query1);
				$name_mos = $name_mos . $type_contacts . '  ' . $result1['name'] . '\line';
			}


			$signature_name = $_POST['signature_name'];

			$signature_name = explode(".", $signature_name);
			$signature_name = end($signature_name);

			$editor_post = $_POST['editor_post'];
			$editor_name = $_POST['editor_name'];
			$login = $_SESSION['login'];
			$area = $_POST['area'];

			if ($editor_post !== "") {
				$editor_post = $editor_post . "\t \t";
			}


			$date_now = date('d.m.Y');
			$date_now_file = date('dmY');
			$date = mb_convert_encoding($date_now . "г.", 'CP1251');


			////////////////////////////
			setlocale(LC_ALL, 'ru_RU.cp1251');
			$rtf_mos = new RTF_Template('RTF_Template/Doc1.rtf');

			$q = mysql_query("SELECT * FROM  `warning_active` WHERE `id`=$id_report");
			$f = mysql_fetch_array($q);

			$result3 = mysql_query("SELECT * FROM users WHERE login='$login'"); //извлекаем из базы все данные о пользователе с введенным логином
			$myrow = mysql_fetch_array($result3);
			$text = $f['text'];
			$text_mos = $f['text'] . " " . $text_end;
			$text_mos = nl2br($text_mos);
			$author = mb_convert_encoding($myrow['name'], 'CP1251');
			$simbol0 = array('<br />', '<br>', '<BR />', '\LINE');
			$rtf_mos->parse('date',  mb_convert_encoding($date_now . "г.", 'CP1251'));
			$number_mos = mb_strtoupper($number, "UTF-8");
			$rtf_mos->parse('number', mb_convert_encoding($number_mos, 'CP1251'));
			$type = mb_convert_encoding($type, 'CP1251');
			$rtf_mos->parse('shtamp', mb_strtoupper($type));
			$name_mos = mb_strtoupper($name_mos, "UTF-8");
			$name_mos = str_replace($simbol0, '\line', $name_mos);
			$rtf_mos->parse('reciver_name', mb_convert_encoding($name_mos, 'CP1251'));
			$rtf_mos->parse('reciver_email', mb_convert_encoding(str_replace($simbol0, '\line', $contacts_email_mos), 'CP1251'));
			$text_mos = mb_strtoupper($text_mos, "UTF-8");
			$text_mos = str_replace($simbol0, "\line", $text_mos);
			$rtf_mos->parse('text_mos', mb_convert_encoding($text_mos, 'CP1251'));
			$title = mb_strtoupper($title, "UTF-8");
			$title = str_replace($simbol0, '\line', $title);
			$rtf_mos->parse('title', mb_convert_encoding(str_replace($simbol, '\line', $title), 'CP1251'));
			$signature_post_mos = mb_strtoupper($signature_post_mos);
			$signature_name = mb_strtoupper($signature_name);
			$editor_post = mb_strtoupper($editor_post);
			$editor_name = mb_strtoupper($editor_name);

			$editor_post_gidro = mb_strtoupper($editor_post_gidro);
			$editor_name_gidro = mb_strtoupper($editor_name_gidro);
			$telephone_gidro = mb_strtoupper($telephone_gidro);

			$rtf_mos->parse('signature_post', mb_convert_encoding($signature_post_mos, 'CP1251'));
			$rtf_mos->parse('signature_name', mb_convert_encoding($signature_name, 'CP1251'));
			$rtf_mos->parse('editor_post', mb_convert_encoding($editor_post, 'CP1251'));
			$rtf_mos->parse('author', mb_convert_encoding($editor_name, 'CP1251'));
			$rtf_mos->parse('telephone', mb_convert_encoding($telephone, 'CP1251'));

			$rtf_mos->parse('editor_post_gidro', mb_convert_encoding($editor_post_gidro, 'CP1251'));
			$rtf_mos->parse('editor_name_gidro', mb_convert_encoding($editor_name_gidro, 'CP1251'));
			$rtf_mos->parse('telephone_gidro', mb_convert_encoding($telephone_gidro, 'CP1251'));

			$number_replace = str_replace($symbol2, "-", $number);
			$rtf_mos->out_f($dir . "MOS/MOS_" . $area . '_' . $number_replace . '_' . $date_now_file . '.rtf');







			echo "<p><H2> Сформировано оповещение под номером " . $number . ", по $count_mos контактам из раздела MOS. Файл сохранен в папке $dir MOS/ </H2></p>";

			$login_user = $_SESSION['login'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
			$res_text = "Под учетной записью " . $login_user . " Сформировано оповещение под номером " . $number . ", по $count_mos контактам из раздела MOS. Файл сохранен в папке /public/" . $_SESSION['login'] . "/MOS/<br> 
				Текст оповещения: " . $text_mos . " <br> Выбраны получатели: " . $name_mos;
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);


			////////////// Запись в report_log
			$search_report = mysql_query("SELECT * FROM report_mos_log WHERE id_report='$id_report' AND `table`='warning_active'");
			$myrow = mysql_fetch_array($search_report);
			if (empty($myrow['id'])) {


				$report_log = "INSERT INTO  `report_mos_log` (`date`, `table`, `id_report`, `type_contacts`, `type`, `number`, `title`, `text`, `text_end`, `signature_post_mos`, `signature_name`, `editor_post`, `editor_name`, `user`) VALUES ('$data_log', 'warning_active', '$id_report', '$type_contacts', '$type', '$number', '$title', '$text', '$text_end', '$signature_post_mos', '$signature_name', '$editor_post', '$editor_name', '$login_user')";
				mysql_query($report_log) or die("error: " . mysql_error());
			} else {
				$result = ("UPDATE `report_mos_log` SET `date`='$data_log', `table`='warning_active', `id_report`='$id_report', `type_contacts`='$type_contacts', `type`='$type', `number`='$number', `title`='$title', `text`='$text', `text_end`='$text_end', `signature_post_mos`='$signature_post_mos', `signature_name`='$signature_name', `editor_post`='$editor_post', `editor_name`='$editor_name', `user`='$login_user' WHERE id_report='$id_report' AND `table`='warning_active'");
				mysql_query($result);
			}
			//////////////




		}

		if ($count_mos == 0) {
			echo "<br><p><H2>Файлы не сформированны, т.к. не выбраны контакты для оповещения</H2></p>";
		}

		echo ("<br><br><a class='btn-style2' href='/warning.php'>Опасные явления</a>");
	}
	?>