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

	<script language="JavaScript" type="text/JavaScript">
		function selectall_MOS(source) {
  checkboxes = document.getElementsByName('contacts_MOS[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>




	<?php
	setlocale(LC_ALL, 'ru_RU.cp1251');
	date_default_timezone_set("UTC");
	include 'utf8_to_cp1251.php';
	include 'dbconn.php';
	include 'route.php';
	include 'file_name_funct.php';
	include 'report_rtf.php';
	include 'mpdf/mpdf.php';
	//include 'translit.php';
	$id_report = $_POST['id_report'];


	$simbol = array('\r\n', '\r', '\n', '<br>', '<BR />', '<br />');


	/////////////////////////////////////////////////////////////////////

	$search_report = mysql_query("SELECT * FROM report_mos_log WHERE id_report='$id_report' AND `table`='informationsDonesenie'");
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

		echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: left; padding-left: 5%; padding-right: 5%;' action='' method=POST>";

		$query0 = mysql_query("SELECT * FROM `contacts` WHERE `area`='MOS'");
		$result0 = mysql_fetch_array($query0);

		echo "<table align=left style= 'alignment: center; 
	float: center;
	width: 550px;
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

		/////////////

		/////////////

		$q = mysql_query("SELECT * FROM  `informations` WHERE `id`= '$id_report'");
		$f = mysql_fetch_array($q);


		//////////////////////////////////////////////////////////////////////////////////////
		//////////////////////////////////////////////////////////////////////////////////////
		if (empty($_POST['load_report_log'])) {

			$title = "Штормовое предупреждение";
			$signature_post = "Гимет";
			$type = $f['type'];
			$text = $f['text'];
		}

		$selected = "";
		$selected_editor_post = "";



		if (!empty($_POST['load_report_log'])) {


			$q_log = mysql_query("SELECT * FROM  `report_mos_log` WHERE `id_report`=$id_report AND `table`='informationsDonesenie'");
			$f_log = mysql_fetch_array($q_log);

			$title = $f_log['title'];
			$text = $f_log['text'];
			$signature_post = $f_log['signature_post_mos'];

			/////////////////////////////////////////////////////////////////////////////////////////////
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
			$type = $f_log['type'];
			//////////////////////////////////////////////////////////////////////////////////////////////////




			$signature_name = $f_log['signature_name'];
			$editor_post = $f_log['editor_post'];
			$editor_name = $f_log['editor_name'];
			$number = $f_log['number'];
			$text_end = $f_log['text_end'];
		}
		/////////////////////////////////////////////////////////////////////////////////////////
		///////////////////////////////////////////////////////////////////////////////////////////




		echo "<br><br><br><br> <div style='clear: left'></div>";
		echo "<br><p><H3>Признак донесения: ";
		echo "<select name='type_contacts' style='width: 200px;'>";
		echo "<option $selected_type_contacts1>ШТОРМ</option>";
		echo "<option $selected_type_contacts2>АВИА</option>";
		echo "</select></H3> ";
		echo "<br><H3>Исходящий номер: ";
		echo " <input type='hidden' name='number_report' value=" . $f['number'] . " />
<input type='hidden' name='user' value=" . $f['user'] . " />
<textarea name='number' cols='20' rows='1' disabled='disabled'>" . $f['number'] . "</textarea>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Тип донесения: <textarea name='type' cols='20' rows='1'>$type</textarea></H3><br>";

		$text = str_replace('line', '', $text);
		$title = str_replace('<BR />', '', $title);

		echo "<p><H3>Заголовок донесения: <br><textarea name='title' cols='100' rows='4'>$title</textarea></H3></p>";
		echo "<p><H3>Текст донесения: <br><textarea name='text' cols='100' rows='12'>$text</textarea></H3></p>";
		echo "<H3>Подпись: </H3><textarea name='signature_post' cols='22' rows='1'>$signature_post</textarea><br>";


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

		//echo $signature_name;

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
		echo "<H3>ФИО составителя:<br><textarea name='editor_name' cols='35' rows='1'>$editor_name</textarea></H3><br>";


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

			echo "<option $selected_telephone>" . $f['number'] . "</option>";
			echo $f['number'];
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





		echo "<input type='hidden' name='id_report' value=" . $_POST['id_report'] . " />
<br><br><a class='btn-style4' href='/informations.php'>Отмена </a>&#8195;&#8195;&#8195;&#8195;&#8195;&#8195;  <input type='Submit' class='btn-style2' name='run' value='Сформировать оповещения'></div></form>";
	}


	if (!empty($_POST['run'])) {
		$date_now = date('d.m.Y');
		$date_now_file = date('dmY');
		$date = mb_convert_encoding($date_now . "г.", 'CP1251');
		$name_mos = "";
		$number = $_POST['number_report'];
		$type = $_POST['type'];
		$text = $_POST['text'];
		$id_report = $_POST['id_report'];
		$text = nl2br($_POST['text']);
		$title = nl2br($_POST['title']);
		$contacts = $_POST['contacts_MOS'];
		$type_contacts = $_POST['type_contacts'];
		$editor_post = $_POST['editor_post'];
		$editor_name = $_POST['editor_name'];
		$signature_name = $_POST['signature_name'];
		$signature_post = $_POST['signature_post'];
		$login = $_SESSION['login'];
		$user = $_POST['user'];

		$signature_name = explode(".", $signature_name);
		$signature_name = end($signature_name);


		if ($editor_post !== "") {
			$editor_post = $editor_post . "\t \t";
		}

		$contacts_mos = "";
		$contacts_email_mos = "";

		$simbol0 = array('<br />', '<br>', '\LINE');
		$str_array = array('\r\n', '\n\r', '\r', '\n', '<br>');
		$symbol2 = array('/');

		$telephone = $_POST['telephone'];
		$editor_post_gidro = $_POST['editor_post_gidro'];
		$radio = $_POST['radio'];
		$telephone_gidro = $_POST['telephone_gidro'];
		$editor_name_gidro = $_POST['editor_name_gidro'];


		if ($radio == "gidro_off") {
			$editor_post_gidro = "";
			$editor_name_gidro = "";
			$telephone_gidro = "";
		}


		if (empty($contacts)) {
			echo ("<p><H2> Вы не выбрали контакты для оповещения из раздела MOS</H2></p> <br><br>");
		} else {
			$N = count($contacts);

			$rtf_mos = new RTF_Template('RTF_Template/Doc1.rtf');
			//$number=mb_strtoupper($number, "UTF-8");
			$text = mb_strtoupper($text, "UTF-8");
			$text = str_replace($simbol, '\line', $text);
			$title = mb_strtoupper($title, "UTF-8");
			$signature_name = mb_strtoupper($signature_name, "UTF-8");
			$signature_post = mb_strtoupper($signature_post, "UTF-8");
			$type_contacts = mb_strtoupper($type_contacts, "UTF-8");
			$editor_post = mb_strtoupper($editor_post, "UTF-8");
			$editor_name = mb_strtoupper($editor_name, "UTF-8");

			for ($i = 0; $i < $N; $i++) {
				$query1 = mysql_query("SELECT * FROM  `contacts` where `id`=$contacts[$i]");
				$result1 = mysql_fetch_array($query1);
				$name_mos = $name_mos . $type_contacts . '  ' . $result1['name'] . '\line';
			}
			$name_mos = mb_strtoupper($name_mos, "UTF-8");

			$editor_post_gidro = mb_strtoupper($editor_post_gidro);
			$editor_name_gidro = mb_strtoupper($editor_name_gidro);
			$telephone_gidro = mb_strtoupper($telephone_gidro);

			$rtf_mos->parse('date',  mb_convert_encoding($date_now . "г.", 'CP1251'));
			$rtf_mos->parse('number', mb_convert_encoding($number, 'CP1251'));
			$rtf_mos->parse('shtamp', mb_convert_encoding($type, 'CP1251'));
			$rtf_mos->parse('reciver_email', mb_convert_encoding(str_replace($simbol0, '\line', $contacts_email_mos), 'CP1251'));
			$rtf_mos->parse('text_mos', mb_convert_encoding($text, 'CP1251'));
			$rtf_mos->parse('title', mb_convert_encoding(str_replace($simbol, '\line', $title), 'CP1251'));
			$rtf_mos->parse('signature_name', mb_convert_encoding($signature_name, 'CP1251'));
			$rtf_mos->parse('signature_post', mb_convert_encoding($signature_post, 'CP1251'));
			$rtf_mos->parse('reciver_name', mb_convert_encoding(str_replace($simbol0, '\line', $name_mos), 'CP1251'));
			$rtf_mos->parse('editor_post', mb_convert_encoding($editor_post, 'CP1251'));
			$rtf_mos->parse('author', mb_convert_encoding($editor_name, 'CP1251'));
			$rtf_mos->parse('telephone', mb_convert_encoding($telephone, 'CP1251'));

			$rtf_mos->parse('editor_post_gidro', mb_convert_encoding($editor_post_gidro, 'CP1251'));
			$rtf_mos->parse('editor_name_gidro', mb_convert_encoding($editor_name_gidro, 'CP1251'));
			$rtf_mos->parse('telephone_gidro', mb_convert_encoding($telephone_gidro, 'CP1251'));


			$name = $result1['name'];
			$name = mb_convert_encoding($name, 'utf-8');
			$name = str_replace($str_array, "\r\n", $name);
			$pos = strpos($name, "\r\n");
			$name = substr($name, $pos);
			$name = trim($name);
			$name = file_name_funct($name);



			$number = str_replace($symbol2, "-", $number);
			$number = mb_strtoupper($number);
			if (file_exists($dir . $user . '/DONESENIE/' . $number)) {
				$rtf_mos->out_f($dir . $user . '/DONESENIE/' . $number . '/MOS__' . $number . '_' . $date_now_file . '.rtf');
			} else {
				mkdir($dir . $user . '/DONESENIE/' . $number);
				$rtf_mos->out_f($dir . $user . '/DONESENIE/' . $number . '/MOS__' . $number . '_' . $date_now_file . '.rtf');
			}
		}





		if ($N > 0) {
			echo "<p><H2> Сформировано оповещение по $N контактам из раздела MOS. Файл сохранен в папке /public/" . $user . "/DONESENIE/" . $number . " </H2></p>";
			$login_user = $_SESSION['login'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
			$res_text = "Под учетной записью " . $login_user . " 
				Сформировано оповещение по $N контактам из раздела MOS Файл сохранен в папке /public/" . $user . "/DONESENIE/" . $number . "/ <br> Текст оповещения: "
				. $text . " <br> Номер оповещения: " . $number . " Выбраны получатели: " . $name_mos;
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);



			////////////// Запись в report_log
			$search_report = mysql_query("SELECT * FROM report_mos_log WHERE id_report='$id_report' AND `table`='informationsDonesenie'");
			$myrow = mysql_fetch_array($search_report);
			if (empty($myrow['id'])) {


				$report_log = "INSERT INTO  `report_mos_log` (`date`, `table`, `id_report`, `type_contacts`, `type`, `number`, `title`, `text`, `text_end`, `signature_post_mos`, `signature_name`, `editor_post`, `editor_name`, `user`) VALUES ('$data_log', 'informationsDonesenie', '$id_report', '$type_contacts', '$type', '$number', '$title', '$text', '$text_end', '$signature_post', '$signature_name', '$editor_post', '$editor_name', '$login_user')";
				mysql_query($report_log) or die("error: " . mysql_error());
			} else {
				$result = ("UPDATE `report_mos_log` SET `date`='$data_log', `table`='informationsDonesenie', `id_report`='$id_report', `type_contacts`='$type_contacts', `type`='$type', `number`='$number', `title`='$title', `text`='$text', `text_end`='$text_end', `signature_post_mos`='$signature_post', `signature_name`='$signature_name', `editor_post`='$editor_post', `editor_name`='$editor_name', `user`='$login_user' WHERE id_report='$id_report' AND `table`='informationsDonesenie'");
				mysql_query($result);
			}
			//////////////



		}

		if ($N == 0) {
			echo "<br><p><H2>Файлы не сформированны, т.к. не выбраны контакты для оповещения</H2></p>";

			$login_user = $_SESSION['login'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
			$res_text = "Под учетной записью " . $login_user . " Предпринята безуспешная попытка сформировать документ донесения, т.к. не выбраны получатели <br> Текст оповещения: "
				. $text . " <br> Номер оповещения: " . $number;
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);
		}
		echo ("<br><br><a class='btn-style2' href='/informations.php'>Донесения</a>");
	}
	?>