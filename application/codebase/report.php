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



	<script src="jquery.min.js" type="text/javascript"></script>



</head>

<body style="font-family:Tahoma;">




	<script language="JavaScript" type="text/JavaScript">
		function selectall_SKFO(source) {
  checkboxes = document.getElementsByName('contacts_SKFO[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
	<script language="JavaScript" type="text/JavaScript">
		function selectall_UFO(source) {
  checkboxes = document.getElementsByName('contacts_UFO[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
	<script language="JavaScript" type="text/JavaScript">
		function selectall_RO(source) {
  checkboxes = document.getElementsByName('contacts_RO[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
	<script language="JavaScript" type="text/JavaScript">
		function selectall_RSO(source) {
  checkboxes = document.getElementsByName('contacts_RSO[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
	<script language="JavaScript" type="text/JavaScript">
		function selectall_ZPR(source) {
  checkboxes = document.getElementsByName('contacts_ZPR[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
	<script language="JavaScript" type="text/JavaScript">
		function selectall_HRS(source) {
  checkboxes = document.getElementsByName('contacts_HRS[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
	<script language="JavaScript" type="text/JavaScript">
		function selectall_CHR(source) {
  checkboxes = document.getElementsByName('contacts_CHR[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
	<script language="JavaScript" type="text/JavaScript">
		function selectall_AZOV(source) {
  checkboxes = document.getElementsByName('contacts_AZOV[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
	<script language="JavaScript" type="text/JavaScript">
		function selectall_ING(source) {
  checkboxes = document.getElementsByName('contacts_ING[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
	<script language="JavaScript" type="text/JavaScript">
		function selectall_KALM(source) {
  checkboxes = document.getElementsByName('contacts_KALM[]');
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
	include 'mpdf/mpdf.php';
	//include 'translit.php';




	$info = $_POST['info'];
	$id_report = $_POST['id_report'];
	$area_post = $_POST['area'];

	$c = count($area_post);
	$log_reciver = "";
	//$simbol = array('\r\n', '\r', '\n', '<br>', '<br />, <br />, <BR />');
	$simbol = array('\r\n', '<br>', '<br />', '<br />', '<br />', '<br />', '<BR />');



	if ($info != "info") {
		$search_report = mysql_query("SELECT * FROM report_log WHERE id_report='$id_report' AND `table`='warning_active'");
	} else {
		$search_report = mysql_query("SELECT * FROM report_log WHERE id_report='$id_report' AND `table`='informations'");
	}
	$myrow = mysql_fetch_array($search_report);
	if (!empty($myrow['id']) and empty($_POST['run'])) {

		echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: left; padding-left: 5%; padding-right: 5%;' action='' method=POST>";
		for ($i = 0; $i < $c; $i++) {
			echo "<input type='hidden' name='area[]' value=" . $area_post[$i] . " />";
		}
		echo "
<input type='hidden' name='id_report' value=" . $_POST['id_report'] . " />

<input type='hidden' name='area_send' value=" . $_POST['area_send'] . " />
<input type='hidden' name='info' value=" . $_POST['info'] . " />
<br><br>
<input type='Submit' class='btn-style2' name='load_report_log' value='Загрузить данные из предыдущего формирования оповещения'></div><br>
<br><br>
</form>";
	}


	if (empty($_POST['run'])) {


		echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: left; padding-left: 5%; padding-right: 5%;' action='' method=POST>";


		for ($i = 0; $i < $c; $i++) {
			$query0 = mysql_query("SELECT * FROM `contacts` WHERE `area`='$area_post[$i]'");
			$result0 = mysql_fetch_array($query0);

			echo "<table align=left style= 'alignment: center; 
	float: center;
	width: 250px;
font-size: 11px;
padding-left: 0.1%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
text-align: center;'>";
			echo "<caption>" . $area_post[$i] . "</caption><tr><th width='40%'>Наименование <br> организаций</th><th width='25%'>Комментарий</th></tr>";
			$js_fnc = "selectall_" . $area_post[$i];
			$js_cont = "contacts_" . $area_post[$i] . "[]";
			$js_change = "change" . $area_post[$i];
			//Отметить группы получателей по типу события оповещения -->
			$js_change_test1 = "ВСЕГДА" . $area_post[$i];
			$js_change_test2 = "СПИСОК" . $area_post[$i];
			$js_change_test3 = "РОСТОВ" . $area_post[$i];
			$js_change_test4 = "ГИДРО" . $area_post[$i];
			$js_change_test5 = "МОРЕ" . $area_post[$i];
			$js_change_test6 = "Лавиноопасность" . $area_post[$i];
			$js_change_test7 = "Пожароопасность" . $area_post[$i];
			$js_change_test8 = "ЭВЗ" . $area_post[$i];
			//<--------------------------------------------------------

			echo "<tr><td colspan='2'><label><input type='checkbox' value ='1' onClick='" . $js_fnc . "(this)'/><b>ОТМЕТИТЬ всех </b></label></td></tr>";

			echo "<tr><td colspan='2'><label><input type='checkbox' value='" . $js_change_test1 . "' onClick='" . $js_change . "(this)'/><b>ОТМЕТИТЬ ВСЕГДА </b></label></td></tr>";
			echo "<tr><td colspan='2'><label><input type='checkbox' value='" . $js_change_test2 . "' onClick='" . $js_change . "(this)'/><b>ОТМЕТИТЬ СПИСОК  </b></label></td></tr>";
			echo "<tr><td colspan='2'><label><input type='checkbox' value='" . $js_change_test3 . "' onClick='" . $js_change . "(this)'/><b>ОТМЕТИТЬ РОСТОВ  </b></label></td></tr>";
			echo "<tr><td colspan='2'><label><input type='checkbox' value='" . $js_change_test4 . "' onClick='" . $js_change . "(this)'/><b>ОТМЕТИТЬ ГИДРО  </b></label></td></tr>";
			echo "<tr><td colspan='2'><label><input type='checkbox' value='" . $js_change_test5 . "' onClick='" . $js_change . "(this)'/><b>ОТМЕТИТЬ МОРЕ  </b></label></td></tr>";
			echo "<tr><td colspan='2'><label><input type='checkbox' value='" . $js_change_test6 . "' onClick='" . $js_change . "(this)'/><b>ОТМЕТИТЬ Лавиноопасность  </b></label></td></tr>";
			echo "<tr><td colspan='2'><label><input type='checkbox' value='" . $js_change_test7 . "' onClick='" . $js_change . "(this)'/><b>ОТМЕТИТЬ Пожароопасность  </b></label></td></tr>";
			echo "<tr><td colspan='2'><label><input type='checkbox' value='" . $js_change_test8 . "' onClick='" . $js_change . "(this)'/><b>ОТМЕТИТЬ ЭВЗ  </b></label></td></tr>";
			do {
				$comment = trim($result0['comment']);
				$comment = strtolower($comment);
				//	echo substr_count($comment,'|');
				if (substr_count($comment, '|') !== 0) {
					$id_chanche_arr = explode('|', $comment);
					$id_chanche = $id_chanche_arr[1];
					if (substr_count($id_chanche, '*') !== 0) {
						$id_chanche_arr = explode('*', $id_chanche);
						$id_chanche = $id_chanche_arr[0];
					}


					//echo $id_chanche;
				} else {
					$id_chanche = $comment;
					if (substr_count($id_chanche, '*') !== 0) {
						$id_chanche_arr = explode('*', $id_chanche);
						$id_chanche = $id_chanche_arr[0];
					}
				}
				$id_chanche = trim($id_chanche);


				$grupa[$i] .= "<tr><td><label><input type='checkbox' name=" . $js_cont . " id=" . $id_chanche . $area_post[$i] . " value=" . $result0['id'] . ">" . str_replace($simbol, '', substr_replace($result0['name'], '', 200)) . " </td><td width='30%'><i> " . $comment . "</i></label>";
				//$grupa[$i] .= "<tr><td><label><input type='checkbox' name=".$js_cont." value=".$result0['id'].">".str_replace($simbol, '', substr_replace($result0['name'],'',200))." </td><td width='30%'><i> ".$result0['comment']."</i></label>";



				//		$grupa[$i] .= "<tr><td><label><input type='checkbox' name=".$js_cont." id=".$id_chanche.$area_post[$i]." value=".$result0['id'].">".str_replace($simbol, '', substr_replace($result0['name'],'',200))." </td><td width='30%'><i> ".$comment."</i></label>";

			} while ($result0 = mysql_fetch_array($query0));
			//$grupa[$i] .= "</td></tr></select>";
			echo $grupa[$i];

			echo "</table>";
		}


		if (empty($_POST['load_report_log'])) {

			if ($info !== "info") {
				$q = mysql_query("SELECT * FROM  `warning_active` WHERE `id`=$id_report");
				$disabled = "readonly";
				$disabled_nbr = "";
				$ahref = "warning.php";
			}
			if ($info == 'info') {
				$q = mysql_query("SELECT * FROM  `informations` WHERE `id`=$id_report");
				$disabled = "";
				$disabled_nbr = 'readonly';
				$ahref = "informations.php";
			}
			$title = "Штормовое предупреждение";
			$f = mysql_fetch_array($q);
		}

		$selected = "";
		$selected_editor_post = "";
		$selected_telephone = "";


		if (!empty($_POST['load_report_log'])) {

			if ($info != "info") {
				$q_log = mysql_query("SELECT * FROM  `report_log` WHERE `id_report`=$id_report AND `table`='warning_active'");
				$disabled = "readonly";
				$disabled_nbr = "";
				$ahref = "warning.php";

				$q = mysql_query("SELECT * FROM  `warning_active` WHERE `id`=$id_report");
				$f = mysql_fetch_array($q);
			}
			if ($info == 'info') {
				$q_log = mysql_query("SELECT * FROM  `report_log` WHERE `id_report`=$id_report AND `table`='informations'");
				$disabled = "";
				$disabled_nbr = 'readonly';
				$ahref = "informations.php";

				$q = mysql_query("SELECT * FROM  `informations` WHERE `id`=$id_report");
				$f = mysql_fetch_array($q);
			}
			$f_log = mysql_fetch_array($q_log);
			$title = $f_log['title'];
			/////////////////////////////////////////////////////////////////////////////////////////////
			if ($f_log['signature_post'] == "Начальник Ростовского гидрометцентра") {
				$selected1 = "selected='selected'";
			}
			if ($f_log['signature_post'] == "Заместитель начальника Ростовского гидрометцентра") {
				$selected2 = "selected='selected'";
			}
			if ($f_log['signature_post'] == "И.о. начальника Ростовского гидрометцентра") {
				$selected3 = "selected='selected'";
			}
			if ($f_log['signature_post'] == "Начальник учреждения") {
				$selected4 = "selected='selected'";
			}
			if ($f_log['signature_post'] == "Заместитель начальника учреждения") {
				$selected5 = "selected='selected'";
			}
			if ($f_log['signature_post'] == "И.о. начальника учреждения") {
				$selected6 = "selected='selected'";
			}
			/////////////////////////////////////////////////////////////////////////////////////////////
			if ($f_log['editor_post'] == "Составил дежурный синоптик") {
				$selected_editor_post1 = "selected='selected'";
			}
			if ($f_log['editor_post'] == "Составил дежурный агрометеоролог") {
				$selected_editor_post2 = "selected='selected'";
			}
			if ($f_log['editor_post'] == "Составил дежурный гидролог") {
				$selected_editor_post3 = "selected='selected'";
			}
			if ($f_log['editor_post'] == "Составил дежурный океанолог") {
				$selected_editor_post4 = "selected='selected'";
			}
			if ($f_log['editor_post'] == " ") {
				$selected_editor_post5 = "selected='selected'";
			}
			/////////////////////////////////////////////////////////////////////////////////////////////////


			$signature_name = $f_log['signature_name'];
			$editor_post = $f_log['editor_post'];
			$editor_name = $f_log['editor_name'];
			$telephone = $f_log['telephone'];
		}






		echo "<br><br><br><br> <div style='clear: left'></div>";

		if (!empty($_POST['load_report_log'])) {
			echo "<H2  style='color: red;'>Загружены данные из предыдущего формирования оповещения</H2><br>";

			if ($info == 'info') {
				$text = strip_tags($f_log['text']);
				$number_report = $f['number'];
			}
			if ($info !== 'info') {
				$text = strip_tags($f['text']);
				$number_report = $f_log['number'];
			}
			echo "<input type='hidden' name='chk_user' value=" . $f_log['user'] . " />";
		} else {
			$text = strip_tags($f['text']);
			echo "<input type='hidden' name='chk_user' value=" . $f['user'] . " />";
			$number_report = $f['number'];
		}

		echo "<p><H3>Номер оповещения(Спец.доклада):<br><textarea name='number' cols='25' rows='1' $disabled_nbr>" . $number_report . "</textarea></H3></p><br>";

		$title = str_replace('<br />', '', $title);

		echo "<p><H3>Заголовок оповещения(Спец.доклада):<br><textarea name='title' cols='80' rows='4'>$title</textarea></H3></p>";
		$symb = array('<br>', '<br >', '<br />', '<br  />', '<BR />', '<BR  />');
		//$text=nl2br($f['text'], false);
		//$text=str_replace($symb, '', $text);


		//echo $f['user'];


		//$text=htmlspecialchars($text);
		//$text=strip_tags($text);
		//$title=str_replace("br", '', $title);
		//$text=nl2br($text); 

		$text = str_replace('line', "", $text);

		echo "<p><H3>Текст оповещения:<br><textarea name='text' cols='80' rows='10' $disabled>" . $text . "</textarea></H3></p>";
		//echo "<p><H3>Текст оповещения:<br><textarea name='text' wrap='hard' cols='80' rows='10' $disabled>".$text."</textarea></H3></p>";
		//if ($disabled=="disabled") {
		//echo "<input type='hidden' name='text' value=".$f['text']." />";
		//}
		echo "<p><H3>Должность ответственного: <br>";
		echo "<select name='signature_post'>";
		echo "<option $selected1>Начальник Ростовского гидрометцентра</option>";
		echo "<option $selected2>Заместитель начальника Ростовского гидрометцентра</option>";
		echo "<option $selected3>И.о. начальника Ростовского гидрометцентра</option>";
		echo "<option $selected4>Начальник учреждения</option>";
		echo "<option $selected5>Заместитель начальника учреждения</option>";
		echo "<option $selected6>И.о. начальника учреждения</option>";
		echo "</select>";

		$select = mysql_query("SELECT * FROM `signature`");
		echo "<br><select name='signature_name'>";
		$selected_signature = "";
		for ($c = 0; $c < mysql_num_rows($select); $c++) {
			$selected_signature = "";
			$f = mysql_fetch_array($select);
			if (isset($signature_name)) {
				if ($signature_name == $f['name']) {
					$selected_signature = "selected";
					//$selected_signature="selected='selected'";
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
		if (isset($editor_name)) {
			echo "<H3>ФИО составителя:<br><textarea name='editor_name' cols='35' rows='1'>$editor_name</textarea></H3>";
		} else {
			echo "<H3>ФИО составителя:<br><textarea name='editor_name' cols='35' rows='1'></textarea></H3>";
		}
		//echo "<H3>ФИО составителя:<br><textarea name='editor_name' cols='35' rows='1'></textarea></H3>";
		echo "<H3>Контактный телефон:"; //<textarea name='telephone' cols='35' rows='1'>253 69 77</textarea></H3><br>";

		//////////////////////////////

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
		/////////////////////////////


		echo "<input type='hidden' name='id_report' value=" . $_POST['id_report'] . " />
<input type='hidden' name='area' value=" . $area_post . " />

<input type='hidden' name='area_send' value=" . $_POST['area_send'] . " />
<br><br><a class='btn-style4' href=$ahref >Отмена </a>&#8195;&#8195;&#8195;&#8195;&#8195;&#8195;  <input type='Submit' class='btn-style2' name='run' value='Сформировать оповещения'></div></form>";
	}


	if (!empty($_POST['run'])) {
		$number = $_POST['number'];
		$user = $_POST['chk_user'];
		//	echo $user;
		$dir = $dir . $_POST['chk_user'] . "/";
		//	echo $dir;
		$disabled = $_POST['disabled'];
		$number = mb_strtoupper($number, "UTF-8");
		$number_rtf = mb_strtoupper($number, "UTF-8");
		$number_pdf = mb_convert_encoding($number, 'CP1251');

		$id_report = $_POST['id_report'];

		$symb_html = array('&lt;');
		$symb = array('<br>', '<br >', '<br />', '<br  />', '<BR />', '<BR  />', 'br&gt;');
		$text = $_POST['text'];



		//$text=htmlentities($text);
		//$text=strip_tags($text);
		//$text=nl2br($text, false);
		//$text=strip_tags($text);
		//$text=html_entity_decode($text);

		//$text=str_replace($symb_html, '', $text);
		//$text=str_replace($symb, '\line', $text);


		//	$text = nl2br($_POST['text']);
		//	$text = $_POST['text'];

		//	$(text).html($text);
		$title = $_POST['title'];
		$title = nl2br($_POST['title']);
		$text = nl2br($_POST['text']);
		$area_send = $_POST['area_send'];

		$contacts_UFO = $_POST['contacts_UFO'];
		$contacts_SKFO = $_POST['contacts_SKFO'];
		$contacts_RO = $_POST['contacts_RO'];
		$contacts_RSO = $_POST['contacts_RSO'];
		$contacts_CHR = $_POST['contacts_CHR'];
		$contacts_AZOV = $_POST['contacts_AZOV'];
		$contacts_ZPR = $_POST['contacts_ZPR'];
		$contacts_HRS = $_POST['contacts_HRS'];
		$contacts_ING = $_POST['contacts_ING'];
		$contacts_KALM = $_POST['contacts_KALM'];


		if ($contacts_UFO > 0) {
			$contacts =	$contacts_UFO;
		}
		if ($contacts_SKFO > 0) {
			if ($contacts > 0) {
				$contacts = array_merge($contacts, $contacts_SKFO);
			}
			if (empty($contacts)) {
				$contacts = $contacts_SKFO;
			}
		}
		if ($contacts_RO > 0) {
			if ($contacts > 0) {
				$contacts = array_merge($contacts, $contacts_RO);
			}
			if (empty($contacts)) {
				$contacts = $contacts_RO;
			}
		}
		if ($contacts_RSO > 0) {
			if ($contacts > 0) {
				$contacts = array_merge($contacts, $contacts_RSO);
			}
			if (empty($contacts)) {
				$contacts = $contacts_RSO;
			}
		}
		if ($contacts_CHR > 0) {
			if ($contacts > 0) {
				$contacts = array_merge($contacts, $contacts_CHR);
			}
			if (empty($contacts)) {
				$contacts = $contacts_CHR;
			}
		}
		if ($contacts_AZOV > 0) {
			if ($contacts > 0) {
				$contacts = array_merge($contacts, $contacts_AZOV);
			}
			if (empty($contacts)) {
				$contacts = $contacts_AZOV;
			}
		}
		if ($contacts_ZPR > 0) {
			if ($contacts > 0) {
				$contacts = array_merge($contacts, $contacts_ZPR);
			}
			if (empty($contacts)) {
				$contacts = $contacts_ZPR;
			}
		}
		if ($contacts_HRS > 0) {
			if ($contacts > 0) {
				$contacts = array_merge($contacts, $contacts_HRS);
			}
			if (empty($contacts)) {
				$contacts = $contacts_HRS;
			}
		}
		if ($contacts_ING > 0) {
			if ($contacts > 0) {
				$contacts = array_merge($contacts, $contacts_ING);
			}
			if (empty($contacts)) {
				$contacts = $contacts_ING;
			}
		}
		if ($contacts_KALM > 0) {
			if ($contacts > 0) {
				$contacts = array_merge($contacts, $contacts_KALM);
			}
			if (empty($contacts)) {
				$contacts = $contacts_KALM;
			}
		}

		$telephone = $_POST['telephone'];
		$signature_name = $_POST['signature_name'];
		echo $signature_name;
		$signature_post = $_POST['signature_post'];
		$editor_post = $_POST['editor_post'];
		$editor_name = $_POST['editor_name'];
		$login = $_SESSION['login'];
		$area = $_POST['area'];

		$editor_post_pdf = $_POST['editor_post'];
		$editor_name_pdf = $_POST['editor_name'];
		$aspd_count = 0;

		if ($editor_post !== "") {
			$editor_post = $editor_post . "\t \t";
		}

		if (empty($contacts)) {
			echo ("<p><H2> Вы не выбрали контакты для оповещения</H2></p> <br><br><a style= 'color: #000080; text-decoration:underline;' href='/warning.php'>Опасные явления</a>");
		} else {
			$N = count($contacts);
			//    echo("<p><H2> Сформировано оповещений: $N </H2></p> <br><br><a style= 'color: #000080; text-decoration:underline;' href='/warning.php'>Опасные явления</a>");
			$date_now = date('d.m.Y');
			$date_now_file = date('dmY');
			$date = mb_convert_encoding($date_now . "г", 'CP1251');

			$title_pdf = mb_convert_encoding($title, 'CP1251');

			$signature_post_pdf = mb_convert_encoding($signature_post, 'CP1251');
			$signature_name_pdf = mb_convert_encoding($signature_name, 'CP1251');

			$simbol_2 = array('<br />');
			// $simbol_2 = array('\r\n', '<br>', '<br />', '<br />', '<br />', '<br />', '<BR />');   
			$text_pdf = mb_convert_encoding($text, 'CP1251');

			$text_pdf = str_replace($simbol_2, '<br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;', $text_pdf);

			//$text_pdf0= htmlentities($text_pdf);
			//echo $text_pdf0;

			$editor_post_pdf = mb_convert_encoding($editor_post_pdf, 'CP1251');
			$editor_name_pdf = mb_convert_encoding($editor_name_pdf, 'CP1251');

			//  $text=str_replace($simbol, "\line\t", $text);
			////////////////////////////
			setlocale(LC_ALL, 'ru_RU.cp1251');
			$rtf = new RTF_Template('RTF_Template/form1.rtf');

			for ($i = 0; $i < $N; $i++) {
				//echo $contacts[$i]."__";
				setlocale(LC_ALL, 'ru_RU.cp1251');
				$rtf = new RTF_Template('RTF_Template/form1.rtf');
				$mpdf = new mPDF('', 'A4', '', '', 20, 10, 20);

				$query1 = mysql_query("SELECT * FROM  `contacts` where `id`=$contacts[$i]");
				$result1 = mysql_fetch_array($query1);

				if ($area_send !== 'info') {
					$q = mysql_query("SELECT * FROM  `warning_active` WHERE `id`=$id_report");
				}
				if ($area_send == 'info') {
					$q = mysql_query("SELECT * FROM  `informations` WHERE `id`=$id_report");
				}
				$f = mysql_fetch_array($q);

				$result3 = mysql_query("SELECT * FROM users WHERE login='$login'"); //извлекаем из базы все данные о пользователе с введенным логином
				$myrow = mysql_fetch_array($result3);
				$simbol0 = array('<br />', '<br>', '\LINE', '\line');
				//$title=iconv('UTF-8', 'CP1251', $title);
				//$text= mb_convert_encoding(str_replace($simbol, '\line', $f['text']),'CP1251');
				$receiver = $result1['name'];
				//		$receiver_pdf=$result1['name'];
				//$receiver= nl2br($receiver);
				//		$receiver = str_replace($simbol0, '\line', $receiver);

				$receiver = str_replace($simbol0, '\line', $receiver);
				//$text = str_replace('<br />', '\line', $text);
				$receiver = mb_convert_encoding($receiver, 'CP1251');

				//		$receiver_pdf = str_replace($simbol0, 'br', $receiver_pdf);
				$receiver_pdf = mb_convert_encoding($receiver, 'CP1251');
				$receiver_pdf = str_replace($simbol0, '<br>', $receiver);
				$author = mb_convert_encoding($myrow['name'], 'CP1251');

				$rtf->parse('date',  mb_convert_encoding($date_now . "г", 'CP1251'));
				$rtf->parse('number', mb_convert_encoding($number_rtf, 'CP1251'));
				$rtf->parse('receiver', $receiver);

				$log_reciver = $log_reciver . $result1['name'] . "; ";

				//				$rtf->parse('receiver', mb_convert_encoding(str_replace($simbol, '\line', $result1['name']), 'CP1251')); 
				//$rtf->parse('text', mb_convert_encoding($text,'CP1251'));
				//$rtf->parse('text', mb_convert_encoding($text,'CP1251'));



				////////////////////////////////////////////////////////////////////
				$text = str_replace($simbol, "\t\line\t", $text);
				////////////////////////////////////////////////////////////////////


				$rtf->parse('text', mb_convert_encoding($text, 'CP1251'));
				$rtf->parse('title', mb_convert_encoding(str_replace($simbol, '\line', $title), 'CP1251'));
				//	$rtf->parse('title', mb_convert_encoding($title,'CP1251'));

				//$title=mb_strtoupper($title, "UTF-8");
				//$title=str_replace($simbol0, '\line', $title);
				$rtf->parse('signature_post', mb_convert_encoding($signature_post, 'CP1251'));
				$rtf->parse('signature_name', mb_convert_encoding($signature_name, 'CP1251'));

				//		$rtf->parse('author', iconv('UTF-8', 'CP1251', $myrow['name']));
				$rtf->parse('editor_post', mb_convert_encoding($editor_post, 'CP1251'));
				$rtf->parse('author', mb_convert_encoding($editor_name, 'CP1251'));

				$rtf->parse('telephone', mb_convert_encoding($telephone, 'CP1251'));
				//$rtf->parse('author', utf8_to_cp1251($myrow['name']));
				//$string=htmlentities($myrow['name'], ENT_NOQUOTES, 'UTF-8');
				//$string=html_entity_decode($string, ENT_NOQUOTES, 'CP1251');
				//$rtf->parse('author', $string);

				$str_array = array('\r\n', '\n\r', '\r', '\n', '<br>');
				$name = $result1['name'];
				$name = mb_convert_encoding($name, 'utf-8');
				$name = str_replace($str_array, "\r\n", $name);
				$pos = strpos($name, "\r\n");
				//		echo $pos;
				//		$name=file_name_funct($name);

				$name = substr($name, $pos);
				$name = trim($name);
				$name = file_name_funct($name);
				$aspd = "";
				if (stristr($result1['comment'], 'aspd|') == FALSE) {
					include 'report_PDF.php';
					$aspd = "";

					$output = "Output";
				} else {
					$aspd = "_ASPD_";

					$output = "writehtml";
					$aspd_count = $aspd_count + 1;
				}

				//include 'report_PDF.php';


				$symbol_number = array('/', ' ');
				$number = str_replace($symbol_number, "-", $number);
				//		$rtf->out_f($dir.$area_send.$date_now_file.'_'.$name.'_'.$contacts[$i].'.rtf');
				if (!file_exists($dir . 'DONESENIE/' . $number)) {
					//	$rtf_mos->out_f($dir.'MOS/'.$number.'/MOS__'.$number.'_'.$date_now_file.'.rtf');
					//}
					//else {
					//	mkdir($dir.'INFORMATION/'.$number);
					//	$rtf_mos->out_f($dir.'MOS/'.$number.'/MOS__'.$number.'_'.$date_now_file.'.rtf');
				}

				//		$rtf->out_f($dir.$area_send.$date_now_file.'_'.$name.'_'.$contacts[$i].'.rtf');
				//		$mpdf->Output($dir.$area_send.$date_now_file.'_'.$name.'_'.$contacts[$i].'.pdf', 'F');

				if ($area_send == 'RO') {
					$rtf->out_f($dir . 'RO/' . $area_send . $aspd . $date_now_file . '_' . $number . '_' . $contacts[$i] . '.rtf');
					$mpdf->$output($dir . 'RO/' . $area_send . $date_now_file . '_' . $number . '_' . $contacts[$i] . '.pdf', 'F');
				}
				if ($area_send == 'UFO') {
					$rtf->out_f($dir . 'UFO/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.rtf');
					//		$mpdf->Output($dir.'UFO/'.$area.$date_now_file.'_'.$contacts[$i].'.pdf', 'F');
					$mpdf->$output($dir . 'UFO/' . $area_send . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.pdf', 'F');
				}
				if ($area_send == 'SKFO') {
					$rtf->out_f($dir . 'SKFO/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.rtf');
					$mpdf->$output($dir . 'SKFO/' . $area_send . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.pdf', 'F');
				}
				if ($area_send == 'CHR') {
					$rtf->out_f($dir . 'CHR/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.rtf');
					$mpdf->$output($dir . 'CHR/' . $area_send . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.pdf', 'F');
				}
				if ($area_send == 'AZOV') {
					$rtf->out_f($dir . 'AZOV/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.rtf');
					$mpdf->$output($dir . 'AZOV/' . $area_send . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.pdf', 'F');
				}
				if ($area_send == 'ZPR') {
					$rtf->out_f($dir . 'ZPR/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.rtf');
					$mpdf->$output($dir . 'ZPR/' . $area_send . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.pdf', 'F');
				}
				if ($area_send == 'HRS') {
					$rtf->out_f($dir . 'HRS/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.rtf');
					$mpdf->$output($dir . 'HRS/' . $area_send . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.pdf', 'F');
				}
				if ($area_send == 'RSO') {
					$rtf->out_f($dir . 'RSO/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.rtf');
					$mpdf->$output($dir . 'RSO/' . $area_send . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.pdf', 'F');
				}
				if ($area_send == 'ING') {
					$rtf->out_f($dir . 'ING/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.rtf');
					$mpdf->$output($dir . 'ING/' . $area_send . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.pdf', 'F');
				}
				if ($area_send == 'KALM') {
					$rtf->out_f($dir . 'KALM/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.rtf');
					$mpdf->$output($dir . 'KALM/' . $area_send . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.pdf', 'F');
				}



				if ($area_send == 'info') {
					$rtf->out_f($dir . 'DONESENIE/' . $number . '/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.rtf');
					//echo ($dir.'DONESENIE/'.$number.'/'.$area_send.$aspd.'_'.$number.'_'.$date_now_file.'_'.$contacts[$i].'.rtf')."<br>";
					chmod($dir . 'DONESENIE/' . $number . '/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.rtf', 00666);
					$mpdf->$output($dir . 'DONESENIE/' . $number . '/' . $area_send . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.pdf', 'F');
					if (file_exists($dir . 'DONESENIE/' . $number . '/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.pdf')) {
						chmod($dir . 'DONESENIE/' . $number . '/' . $area_send . $aspd . '_' . $number . '_' . $date_now_file . '_' . $contacts[$i] . '.pdf', 00666);
					}
				}

				/*

		if ($area_send=='RO'){
		$rtf->out_f($dir.'RO/'.$area_send.$date_now_file.'_'.$number.'_'.'_'.$name.'_'.$contacts[$i].'.rtf');
		$mpdf->Output($dir.'RO/'.$area_send.$date_now_file.'_'.$number.'_'.'_'.$name.'_'.$contacts[$i].'.pdf', 'F');
		}
		if ($area_send=='UFO'){
		$rtf->out_f($dir.'UFO/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.rtf');
//		$mpdf->Output($dir.'UFO/'.$area.$date_now_file.'_'.$contacts[$i].'.pdf', 'F');
		$mpdf->Output($dir.'UFO/'.$area_send.'_'.$number.'_'.$date_now.'_'.$name.'_'.$contacts[$i].'.pdf', 'F');
		}
		if ($area_send=='SKFO'){
		$rtf->out_f($dir.'SKFO/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.rtf');
		$mpdf->Output($dir.'SKFO/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.pdf', 'F');
		}
		if ($area_send=='CHR'){
		$rtf->out_f($dir.'CHR/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.rtf');
		$mpdf->Output($dir.'CHR/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.pdf', 'F');
		}
		if ($area_send=='AZOV'){
		$rtf->out_f($dir.'AZOV/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.rtf');
		$mpdf->Output($dir.'AZOV/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.pdf', 'F');
		}
		if ($area_send=='KBR'){
		$rtf->out_f($dir.'KBR/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.rtf');
		$mpdf->Output($dir.'KBR/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.pdf', 'F');
		}
		if ($area_send=='RSO'){
		$rtf->out_f($dir.'RSO/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.rtf');
		$mpdf->Output($dir.'RSO/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.pdf', 'F');
		}
		if ($area_send=='ING'){
		$rtf->out_f($dir.'ING/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.rtf');
		$mpdf->Output($dir.'ING/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.pdf', 'F');
		}
		if ($area_send=='KALM'){
		$rtf->out_f($dir.'KALM/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.rtf');
		$mpdf->Output($dir.'KALM/'.$area_send.'_'.$number.'_'.$date_now_file.'_'.$name.'_'.$contacts[$i].'.pdf', 'F');
		}

*/
			}
			if ($area_send == 'info') {
				$area_send = 'DONESENIE/';
				$open = $dir_files . $area_send . $number;
				echo ("<p><H2> Сформировано оповещений: $N. Файлы сохранены в директории " . $dir . $area_send . $number . " <br>
Сформировано файлов *.RTF для оповещение через АСПД: " . $aspd_count . " </H2> 
</p> <br><br><a class='btn-style2' href='/warning.php'>Опасные явления</a><br>
<br><a  class='btn-style2' href='/informations.php'>Донесения</a>
");


				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " Сформировано оповещений: $N. Файлы сохранены в директории " . $dir . "/" . $area_send . $number . " <br> Сформировано файлов *.RTF для оповещение через АСПД: " . $aspd_count . " <br> Выбраны получатели: " . $log_reciver . " <br> Текст оповещения: "
					. $text . " <br> Номер оповещения: " . $number;
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);

				////////////// Запись в report_log
				$search_report = mysql_query("SELECT * FROM report_log WHERE id_report='$id_report' AND `table`='informations'");
				$myrow = mysql_fetch_array($search_report);
				if (empty($myrow['id'])) {


					$report_log = "INSERT INTO  `report_log` (`date`, `table`, `id_report`, `number`, `title`, `text`, `signature_post`, `signature_name`, `editor_post`, `editor_name`, `telephone`, `user`) VALUES ('$data_log', 'informations', '$id_report','$number_pdf', '$title', '$text', '$signature_post', '$signature_name', '$editor_post', '$editor_name', '$telephone', '$user')";
					mysql_query($report_log) or die("error: " . mysql_error());
				} else {
					//$result_log="UPDATE `report_log` SET `date`='$data_log', `table`='informations', `id_report`='$id_report', `number`='$number_pdf', `title`='$title' WHERE `id_report`='$id_report' AND `table`='informations'";
					$result_log = "UPDATE `report_log` SET `date`='$data_log', `table`='informations', `id_report`='$id_report', `number`='$number_pdf', `title`='$title', `text`='$text', `signature_post`='$signature_post', `signature_name`='$signature_name', `editor_post`='$editor_post', `editor_name`='$editor_name', `telephone`='$telephone', `user`='$user' WHERE `id_report`='$id_report' AND `table`='informations'";
					mysql_query($result_log);
				}
				//echo $id_report;
				//echo $signature_name;
				//////////////

			} else {
				$area_send = $area_send . '/';
				$open = $dir_files . $area_send;
				echo ("<p><H2> Сформировано оповещений: $N. Файлы сохранены в директории " . $dir . $area_send . "<br>
Сформировано файлов *.RTF для оповещение через АСПД: " . $aspd_count . " </H2> 
</p> <br><br><a class='btn-style2' href='/warning.php'>Опасные явления</a><br>
<br><a  class='btn-style2' href='/informations.php'>Донесения</a>
");

				$login_user = $_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log = (new DateTime('now', new DateTimeZone('Europe/Moscow')))->format('Y-m-d\TH:i:sP');
				$res_text = "Под учетной записью " . $login_user . " Сформировано оповещений: $N. Файлы сохранены в директории " . $dir . "/" . $area_send . " <br> Сформировано файлов *.RTF для оповещение через АСПД: " . $aspd_count . " <br> Текст оповещения: "
					. $text . " <br> Номер оповещения: " . $number . " Выбраны получатели: " . $log_reciver;
				$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);

				////////////// Запись в report_log
				$search_report = mysql_query("SELECT * FROM report_log WHERE id_report='$id_report' AND `table`='warning_active'");
				$myrow = mysql_fetch_array($search_report);
				if (empty($myrow['id'])) {
					$report_log = "INSERT INTO  `report_log` (`date`, `table`, `id_report`, `number`, `title`, `text`, `signature_post`, `signature_name`, `editor_post`, `editor_name`, `telephone`, `user`) VALUES ('$data_log', 'warning_active', '$id_report','$number_pdf', 
				'$title', '$text', '$signature_post', '$signature_name', '$editor_post', '$editor_name', '$telephone', '$user')";
					mysql_query($report_log) or die("error: " . mysql_error());
				} else {
					$result = ("UPDATE `report_log` SET `date`='$data_log', `table`='warning_active', `id_report`='$id_report', `number`='$number_pdf', `title`='$title', `text`='$text', `signature_post`='$signature_post', `signature_name`='$signature_name', `editor_post`='$editor_post', `editor_name`='$editor_name', `telephone`='$telephone', `user`='$user' WHERE id_report='$id_report' AND `table`='warning_active'");
					mysql_query($result);
				}
				//////////////

			}

			//$open='C:\WebServers\home\skgmc.ru\www\xml\public\\'.$area_send.$number;
			//echo $open=$dir_files.$area_send.$number;
			/*
echo "<form action='open_folder.php' method='POST'>
<input type='hidden' name='retutn_report' value='1' />
<input type='hidden' name='open_folder' value=$open />";
*/
		}
	}

	?>


	<script type="text/javascript">
		$("input[type='checkbox']").change(function() {
			$("input[id='" + $(this).val() + "'][type='checkbox']").prop("checked", $(this).prop("checked"));
		});
	</script>

	<script type="text/javascript">
		$("input[value='<?PHP $js_change_test5 ?>'][type='checkbox']").<?PHP $js_change ?>(function() {
			$("input[id='test5'][type='checkbox']").prop("checked", $(this).prop("checked"));
		});
	</script>