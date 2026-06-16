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
	<link rel="stylesheet" href="nmu_style.css" type="text/css">



	<script src="jquery.min.js" type="text/javascript"></script>



</head>

<body style="font-family:Tahoma;">



	<?php
	date_default_timezone_set("UTC");
	include '../NMU/nmu_dbconn.php';
	include '../route.php';
	include '../report_rtf.php';
	include '../mpdf/mpdf.php';


	$simbol = array('\r\n', '<br>', '<br />', '<br />', '<br />', '<br />', '<BR />');
	$symb = array('<br>', '<br >', '<br />', '<br  />', '<BR />', '<BR  />');

	date_default_timezone_set("UTC");

	$date_now = date('d.m.Y');
	$date_now_db = date('Y-m-d H:i:s');
	$time_1 = strtotime("-1 day");
	$time1 = strtotime("+1 day");
	$date1 = date("d.m.Y", $time1);






	if (empty($_POST['run'])) {
		echo "<form onsubmit='return checkForm(this)' action='' method=POST>";
		/////////////////////////////////////////////////////////// Список контактов для формирования НМУ

		$query0 = mysql_query("SELECT * FROM `nmu_contacts`");
		$result0 = mysql_fetch_array($query0);

		echo "<table align=left style= 'alignment: center; 
	float: center;
	width: 280px;
font-size: 11px;
padding-left: 0.1%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
text-align: center;'>";
		echo "<caption>" . $area_post[$i] . "</caption><tr><th>Наименование организаций</th><th>Комментарий</th></tr>";
		$js_fnc = "selectall";
		$js_cont = "contacts[]";
		$js_change = "change" . $area_post[$i];

		echo "<tr><td colspan='2'><label><input type='checkbox' value ='1' onClick='" . $js_fnc . "(this)'/><b>ОТМЕТИТЬ всех </b></label></td></tr>";

		do {

			$grupa[$i] .= "<tr><td><label><input type='checkbox' name=" . $js_cont . " value=" . $result0['id_nmu_contacts'] . ">" . str_replace($simbol, '', substr_replace($result0['name'], '', 230)) . " </td>
                    			<td><label>" . $result0['phone'] . " </td>";
		} while ($result0 = mysql_fetch_array($query0));
		echo $grupa[$i];

		echo "</table>";

		///////////////////////////////////////////////////////////
		$title_territory = "Информация о неблагоприятных метеорологических условиях
 (НМУ) для areazone";
		$title_source = "Информация о неблагоприятных метеорологических условиях
 (НМУ) для источников выбросов вредных
 (загрязняющих) веществ";

		$text_nmu_yes1 = "С 18 часов " . $date_now . " до 18 часов " . $date1;
		$text_nmu_yes2 = "ожидаются метеорологические условия, неблагоприятные для рассеивания вредных примесей в атмосферном воздухе. Объявляются НМУ 1 степени опасности.";
		$text_nmu_no1 = "метеорологические условия будут способствовать рассеиванию вредных примесей в приземном слое. Ожидается пониженный уровень загрязнения атмосферного воздуха.";
		//$text_nmu_no1="метеорологические условия, неблагоприятные для рассеивания вредных примесей в атмосферном воздухе не ожидаются.";
		$areazone = " areazone ";

		$text_nmu_yes = $text_nmu_yes1 . " на территории" . $areazone . $text_nmu_yes2;

		$text_source_yes = $text_nmu_yes1 . " для источников выбросов" . $areazone . " объявляются НМУ первой степени опасности. ";

		$text_nmu_no = $text_nmu_yes1 . " на территории" . $areazone . $text_nmu_no1;

		$text_source_no = $text_nmu_yes1 . " для источников выбросов" . $areazone . $text_nmu_no1;

		echo "<table align=center style= 'width: 900px;'><caption>Заполнение данных о НМУ</caption>";

		//$text=nl2br($f['text'], false);
		//$text=str_replace($symb, '', $text);
		//$text=htmlspecialchars($text);
		//$text=strip_tags($text);
		//$title=str_replace("br", '', $title);
		//$text=nl2br($text); 


		////////////////////////////


		echo "<tr><td colspan='2'><label><input type='radio' name='radio' value='nmu_no' onclick='hideFields_nmu_yes(true);hideFields_nmu_no(false);'>	Неблагоприятных метеорологических условий <b>не ожидается</b></label></td>	<td colspan='2'><label>	<input type='radio' name='radio' value='nmu_yes' onclick='hideFields_nmu_yes(false);hideFields_nmu_no(true);'>	Неблагоприятные метеорологические условия <b>ожидаются</b></label></td></tr>";


		echo "

<tr><td colspan='4'><div id='nmu_yes'>

<H3>Заголовок оповещения <br><textarea name='title_yes' cols='80' rows='3'>Информация о неблагоприятных метеорологических условиях
 (НМУ) для areazone</textarea></H3>
<H3>Заголовок оповещения для источника<br><textarea name='title_source_yes' cols='80' rows='3'>" . $title_source . "</textarea></H3>

    <H3>Текст оповещения на территории</H3></b>Слово <b>areazone</b> будет заменено на название населенного пункта <br><textarea name='text_yes' cols='80' rows='5'>" . $text_nmu_yes . "</textarea>
	<H3>Текст оповещения для источника</H3></b>Слово <b>areazone</b> будет заменено на название населенного пункта <br><textarea name='text_source_yes' cols='80' rows='5'>" . $text_source_yes . "</textarea>
	</div> 
	
	<div id='nmu_no'>
	
	<H3>Заголовок оповещения на территории<br><textarea name='title_no' cols='80' rows='3'>Информация о неблагоприятных метеорологических условиях
 (НМУ) для areazone
</textarea></H3>
<H3>Заголовок оповещения для источника<br><textarea name='title_source_no' cols='80' rows='3'>" . $title_source . "</textarea></H3>

	<H3>Текст оповещения на территории</H3></b>Слово <b>areazone</b> будет заменено на название населенного пункта <br><textarea name='text_no' cols='80' rows='5'>" . $text_nmu_no . "</textarea>
	<H3>Текст оповещения для источника</H3></b>Слово <b>areazone</b> будет заменено на название населенного пункта <br><textarea name='text_source_no' cols='80' rows='5'>" . $text_source_no . "</textarea>
	</div></td></tr>";


		////////////
		echo "<tr><td colspan='4'><H3>Исходящий номер  <input type=text name='number' id='number'><p id='err_release' class='error'></p></H3></td></tr>";
		echo "<tr><td><H3>Ответственный ";
		echo "</td><td><select name='signature_post'>";
		echo "<option $selected1>Дежурный синоптик</option>";
		echo "</select></td><td>";

		$select = mysql_query("SELECT * FROM `signature`");
		echo "<select name='signature_name'>";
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
		echo "</select></td><td> ";
	?>
		<input type="button" class="btn-style4" value="Редактировать список" onclick="window.open('../edit_name_signature.php','Редактировать список','width=400,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')">
		<?php
		echo "</td><tr>";

		echo "<tr><td><H3>Составил</td>";
		echo "<td colspan='2'><select name='editor_post'>";
		echo "<option $selected_editor_post5> </option>";
		echo "<option $selected_editor_post1>Составил дежурный синоптик</option>";
		echo "<option $selected_editor_post2>Составил дежурный агрометеоролог</option>";
		echo "<option $selected_editor_post3>Составил дежурный гидролог</option>";
		echo "<option $selected_editor_post4>Составил дежурный океанолог</option>";
		echo "</select></td>";
		echo "<H3><td><textarea name='editor_name' cols='35' rows='1' placeholder='ФИО'></textarea></H3></td></tr>";
		echo "<tr><td colspan='2'><H3>Контактный телефон </td>";
		//////////////////////////////
		$select = mysql_query("SELECT * FROM `phoneNumber`");
		echo "<td><select name='telephone'>";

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
		echo "</select></td><td> ";
		?>
		<input type="button" class="btn-style4" value="Редактировать список номеров"
			onclick="window.open('../edit_phone_number.php','Редактировать список','width=400,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')">
	<?php
		echo "</td></tr>";
		/////////////////////////////


		echo "<tr><td colspan='2'><a class='btn-style4' href='../NMU/nmu.php' > Отмена </a></td><td colspan='2'><input type='Submit' class='btn-style2' name='run' value='Сформировать оповещения'>
</td></tr>
</form></table>";
	}

	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	if (!empty($_POST['run'])) {

		$symb_html = array('&lt;');
		$symb = array('<br>', '<br >', '<br />', '<br  />', '<BR />', '<BR  />', 'br&gt;');

		$radio = $_POST['radio'];
		if ($radio == "nmu_yes") {
			$text = $_POST['text_yes'];
			$text_source = $_POST['text_source_yes'];
			$title = $_POST['title_yes'];
			$title_source = $_POST['title_source_yes'];
		}
		if ($radio == "nmu_no") {
			$text = $_POST['text_no'];
			$text_source = $_POST['text_source_no'];
			$title = $_POST['title_no'];
			$title_source = $_POST['title_source_no'];
		}




		$text = nl2br($text);
		$title = nl2br($title);
		$text_source = nl2br($text_source);
		$title_source = nl2br($title_source);

		$signature_post = $_POST['signature_post'];
		$signature_name = $_POST['signature_name'];
		$editor_post = $_POST['editor_post'];
		$editor_name = $_POST['editor_name'];
		$telephone = $_POST['telephone'];
		$number = $_POST['number'];

		$contacts = $_POST['contacts'];


		if (empty($contacts)) {
			echo ("<p><H2> Вы не выбрали контакты для оповещения</H2></p> <br><br><a style= 'color: #000080; text-decoration:underline;' href='/NMU/nmu.php'>НМУ</a>");
		} else {
			$N = count($contacts);

			$number_rtf = mb_strtoupper($number);

			$number_pdf = mb_convert_encoding($number, 'CP1251');



			$login = $_SESSION['login'];

			$editor_post_pdf = $_POST['editor_post'];
			$editor_name_pdf = $_POST['editor_name'];


			if ($editor_post !== "") {
				$editor_post = $editor_post . "\t \t";
			}

			if (empty($radio)) {
				echo ("<p><H2> Вы не заполнили информация о НМУ</H2></p> <br><br><a style= 'color: #000080; text-decoration:underline;' href='../NMU/nmu_add.php'>Назад</a>");
			} else {

				$date_now_file = date('dmY');
				$date = mb_convert_encoding($date_now, 'CP1251');



				$signature_post_pdf = mb_convert_encoding($signature_post, 'CP1251');
				$signature_name_pdf = mb_convert_encoding($signature_name, 'CP1251');

				$simbol_2 = array('<br />');
				// $simbol_2 = array('\r\n', '<br>', '<br />', '<br />', '<br />', '<br />', '<BR />');   


				//$text_pdf0= htmlentities($text_pdf);
				//echo $text_pdf0;

				$editor_post_pdf = mb_convert_encoding($editor_post_pdf, 'CP1251');
				$editor_name_pdf = mb_convert_encoding($editor_name_pdf, 'CP1251');

				//  $text=str_replace($simbol, "\line\t", $text);
				////////////////////////////
				setlocale(LC_ALL, 'ru_RU.cp1251');

				setlocale(LC_ALL, 'ru_RU.cp1251');




				echo "<H3> Сформировано документы НМУ по $N получателям: </H3><br><br>";

				///////////////////////////////////////////////////// DB insert
				$login_user = $_SESSION['login'];
				$result_insert = "INSERT INTO  `nmu` (date,  text, confirm, user, number, send, send_time, status, status_time) VALUES ('$date_now_db','$text', '$radio', '$login_user', '$number_rtf', '0', 'Empty', 'active', '$date_now_db')";
				mysql_query($result_insert);
				$id_last = mysql_insert_id($link_nmu);
				//	echo "ID: ".$id_last;
				///////////////////////////////////////////////////////



				for ($i = 0; $i < $N; $i++) {
					//echo $contacts[$i];
					$query1 = mysql_query("SELECT * FROM  `nmu_contacts` where `id_nmu_contacts`=$contacts[$i]");
					$result1 = mysql_fetch_array($query1);
					//$query1 = mysql_query("SELECT * FROM  `nmu_contacts`");
					//$result1 = mysql_fetch_array($query1);


					$id_nmu_area = $result1['id_nmu_area'];

					$id_nmu_area_array = explode(',', $id_nmu_area);

					for ($l = 0; $l < count($id_nmu_area_array); $l++) {
						$rtf = new RTF_Template('../RTF_Template/form_nmu.rtf');
						$mpdf = new mPDF('', 'A4', '', '', 20, 10, 20);
						$result3 = mysql_query("SELECT * FROM nmu_area WHERE id_nmu_area='$id_nmu_area_array[$l]'");
						$nmu_area = mysql_fetch_array($result3);

						$template = $result1['template'];

						if ($result1['template'] == 'Источник') {
							$title_templ = $title_source;
							$text_templ = $text_source;
						}
						if ($result1['template'] == 'Территория') {
							$title_templ = $title;
							$text_templ = $text;
						}


						$text_end = str_replace("areazone", $nmu_area['full_name'], $text_templ);
						$title_end = str_replace("areazone", $nmu_area['full_name'], $title_templ);
						$title_pdf = mb_convert_encoding($title_end, 'CP1251');

						$text_pdf = mb_convert_encoding($text_end, 'CP1251');
						$text_pdf = str_replace($simbol_2, '<br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;', $text_pdf);

						$simbol0 = array('<br />', '<br>', '\LINE', '\line');
						$receiver = $result1['name'];

						//echo $receiver."!!!!!!!!!!!!<br>";

						echo str_replace($simbol0, ' ', $receiver);
						$receiver = str_replace($simbol0, '\line', $receiver);
						$receiver = mb_convert_encoding($receiver, 'CP1251');

						$receiver_pdf = mb_convert_encoding($receiver, 'CP1251');
						$receiver_pdf = str_replace($simbol0, '<br>', $receiver);

						$rtf->parse('date',  mb_convert_encoding($date_now, 'CP1251'));
						$rtf->parse('number', mb_convert_encoding($number_rtf, 'CP1251'));
						$rtf->parse('receiver', $receiver);

						$log_reciver = $log_reciver . $result1['name'] . "; ";

						////////////////////////////////////////////////////////////////////
						$text_end = str_replace($simbol, "\t\line\t", $text_end);
						////////////////////////////////////////////////////////////////////

						$rtf->parse('text', mb_convert_encoding($text_end, 'CP1251'));
						$rtf->parse('title', mb_convert_encoding(str_replace($simbol, '\line', $title_end), 'CP1251'));
						$rtf->parse('signature_post', mb_convert_encoding($signature_post, 'CP1251'));
						$rtf->parse('signature_name', mb_convert_encoding($signature_name, 'CP1251'));
						$rtf->parse('editor_post', mb_convert_encoding($editor_post, 'CP1251'));
						$rtf->parse('author', mb_convert_encoding($editor_name, 'CP1251'));
						$rtf->parse('telephone', mb_convert_encoding($telephone, 'CP1251'));

						$str_array = array('\r\n', '\n\r', '\r', '\n', '<br>');
						$name = $nmu_area['name'];
						$name_for_echo = $nmu_area['name'];
						$name_for_echo = str_replace(" ", '_', $name_for_echo);
						$name = mb_convert_encoding($name, 'CP1251');
						$name = str_replace($str_array, "\r\n", $name);
						$pos = strpos($name, "\r\n");
						//		echo $pos;
						//		$name=file_name_funct($name);

						$name = substr($name, $pos);
						$name = trim($name);

						$symbol = array('/', '|', '\\');
						$number = str_replace($symbol, "-", $number);


						if (!file_exists($dir . 'NMU/' . date('Y'))) {
							mkdir($dir . 'NMU/' . date('Y'));
						}
						if (!file_exists($dir . 'NMU/' . date('Y') . '/' . date('m'))) {
							mkdir($dir . 'NMU/' . date('Y') . '/' . date('m'));
						}
						if (!file_exists($dir . 'NMU/' . date('Y') . '/' . date('m') . '/' . date('d'))) {
							mkdir($dir . 'NMU/' . date('Y') . '/' . date('m') . '/' . date('d'));
						}
						if (!file_exists($dir . 'NMU/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $number)) {
							mkdir($dir . 'NMU/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $number);
						}


						$id_nmu_contacts = $result1['id_nmu_contacts'];


						//if ($area_send=='RO'){
						$rtf->out_f($dir . 'NMU/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $number . '/' . $id_nmu_contacts . "_" . $id_nmu_area_array[$l] . "_" . $id_last . "_" . date('d-m-Y') . "_" . $name_for_echo . '.rtf');

						//		if($template=="wide"){
						//			include '../NMU/nmu_report_PDF2.php';
						//		}
						//		else{
						include '../NMU/nmu_report_PDF.php';
						//		}
						$output = "Output";

						$mpdf->$output($dir . 'NMU/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $number . '/' . $id_nmu_contacts . "_" . $id_nmu_area_array[$l] . "_" . $id_last . "_" . date('d-m-Y') . "_" . $name_for_echo . '.pdf', 'F');

						echo ' сформирован файл: ' . $dir . 'NMU/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $number . '/' . $id_nmu_contacts . "_" . $id_nmu_area_array[$l] . "_" . $id_last . "_" . date('d-m-Y') . "_" . $name_for_echo . '.rtf/.pdf <br><br>';
						//}
					}
				}
				//$login_user=$_SESSION['login'];	 
				//	$result_insert="INSERT INTO  `nmu` (date,  text, confirm, user, number, send, send_time, status, status_time) VALUES ('$date_now_db','$text_end', '$radio', '$login_user', '$number_rtf', '0', 'Empty', 'active', '$date_now_db')";
				//	mysql_query($result_insert);

				echo (" <br><br><a class='btn-style2' href='../NMU/nmu.php'>Раздел НМУ</a>");
			}

			////////////// Запись в report_log
			$login_user = $_SESSION['login'];
			$ip = $_SERVER['REMOTE_ADDR'];
			$data_log = date('Y-m-d H:i:s');
			$res_text = "Под учетной записью " . $login_user . " Сформировано оповещений НМУ: $N. Файлы сохранены в директории " . $dir . 'nmu/' . date('Y') . '/' . date('F') . '/' . date('d') . '/' . $number . " <br> Выбраны получатели: " . $log_reciver . " <br> Текст оповещения: "
				. $text . " <br> Номер оповещения: " . $number;
			$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
			mysql_query($result_log);
		}
	}

	?>

	<script type='text/javascript'>
		document.getElementById('nmu_yes').style.display = 'none';

		function hideFields_nmu_yes(hide) {
			document.getElementById('nmu_yes').style.display = hide ? 'none' : 'block';
		}

		document.getElementById('nmu_no').style.display = 'none';

		function hideFields_nmu_no(hide) {
			document.getElementById('nmu_no').style.display = hide ? 'none' : 'block';
		}
	</script>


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



	<script type='text/javascript'>
		document.getElementById('confirm_frue').style.display = 'none';

		function confirm_frue(hide) {
			document.getElementById('confirm_frue').style.display = hide ? 'none' : 'block';
		}
	</script>

	<script type='text/javascript'>
		document.getElementById('confirm_false').style.display = 'none';

		function confirm_false(hide) {
			document.getElementById('confirm_false').style.display = hide ? 'none' : 'block';
		}
	</script>

	<script language="JavaScript" type="text/JavaScript">
		function selectall(source) {
  checkboxes = document.getElementsByName('contacts[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>

	<script type="text/javascript">
		function checkForm(form) {
			var rel = document.getElementById('number').value;
			if (rel == '') {

				document.getElementById('err_release').innerHTML = 'Не заполнено полне "Исходящий номер"';

				window.scrollTo(0, 0);
				//window.alert("Некорректно заполнено поле: Номер выпуска");
				number.focus();
				//	 document.getElementById("input").focus();

				return false;
			};
			return true;
		};
	</script>