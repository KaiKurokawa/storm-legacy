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
	$date_now_sql = date('Y-m-d');

	//////// выбор номера НМУ

	if (empty($_POST['checkNumber']) and empty($_POST['run'])) {

		//<H1>STEP 1</H1>
		echo "	<br><br><p><H2 align=center>Выбор оповещения НМУ за сегодня</H2></p> <br>";


		echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center;' action='nmu_add_new_summ.php' method='POST'>";
		echo "<table class='btn-style4' align=center style= 'alignment: center; 
	float: center;
	width: 650px;
font-size: 11px;
padding-left: 0.1%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
text-align: center;'><caption><tr><H3><td style= 'background: grey;'>Номер НМУ</td></H3><H3><td style= 'background: grey;'>Текст НМУ</td></H3></tr></caption>";

		$query_nmu = mysql_query("SELECT * FROM `nmu2` WHERE `date` LIKE '$date_now_sql%' and `deleted`='0' GROUP BY `number`");

		for ($z = 0; $z < mysql_num_rows($query_nmu); $z++) {

			$result_nmu = mysql_fetch_array($query_nmu);

			$table_number = $result_nmu['number'];

			echo "
<tr><label><td width='15%'><H3><label><input type='radio' name='numberNMU' value=$table_number>$table_number</td><td>$result_nmu[text]</label></td></tr>";
		}

		echo "</table> <br><br>";


		echo "
<input type='submit' class='btn-style2' name='checkNumber' value='Далее'>
		</form>";
	}
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////





	//////////////////////////////////////////////////////////////////////////////////////////////////
	if (!empty($_POST['numberNMU'])) {
		$numberNMU = $_POST['numberNMU'];
		echo "<form onsubmit='return checkForm(this)' action='' method=POST>";
		/////////////////////////////////////////////////////////// Список контактов для формирования НМУ

		$query0 = mysql_query("SELECT * FROM `contacts` WHERE `comment` like 'nmu'");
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

			$grupa[$i] .= "<tr><td><label><input type='checkbox' name=" . $js_cont . " value=" . $result0['id'] . ">" . str_replace($simbol, '', substr_replace($result0['name'], '', 230)) . " </td>
                    			<td><label>" . $result0['comment'] . " </td>";
		} while ($result0 = mysql_fetch_array($query0));
		echo $grupa[$i];

		echo "</table>";





		$table_string = "";

		$query_table = mysql_query("SELECT * FROM `nmu2` WHERE `date` LIKE '$date_now_sql%' and `deleted`='0' and `number`='$numberNMU'");


		//if(mysql_num_rows($query_table)>0){

		echo "<br><table align=center style= '		
width: 700px;
font-size: 11px;'>
<caption>Формирование отчетного НМУ</caption>";


		//echo mysql_num_rows($query_table);

		for ($y = 0; $y < mysql_num_rows($query_table); $y++) {

			$f_result = mysql_fetch_array($query_table);

			if (($c == 0)) {
				$table_number = $f_result['number'];
				echo "<tr><td colspan='4' style= 'background: #FFCB80;' ><H4>Номер НМУ: $table_number</H4></td></tr>";
			}
			if ($f_result['status'] == "Уровень Н.П.") {

				$cont_arr = explode(";;", $f_result['contacts_id']);
				array_pop($cont_arr);
				for ($s = 0; $s < count($cont_arr); $s++) {
					$cont_arr_cell = explode("||", $cont_arr[$s]);
					$contacts_arr[$s] = $cont_arr_cell[2];
					$area_arr[$s] = $cont_arr_cell[3];

					$query_contact_name = mysql_query("SELECT * FROM `nmu_contacts_new` WHERE `id_nmu_contacts`='$cont_arr_cell[2]'");
					$f_contact_name = mysql_fetch_array($query_contact_name);
					$contact_name = $f_contact_name['name'];

					$query_area_name = mysql_query("SELECT * FROM `nmu_area_new` WHERE `id_nmu_area`='$cont_arr_cell[3]'");
					$f_area_name = mysql_fetch_array($query_area_name);
					$area_name = $f_area_name['name'];


					$query_source = mysql_query("SELECT DISTINCT * FROM `nmu_source` WHERE `id_nmu_contacts`='$cont_arr_cell[2]' AND `id_nmu_area`='$cont_arr_cell[3]'");

					for ($c = 0; $c < mysql_num_rows($query_source); $c++) {
						$f_source_name = mysql_fetch_array($query_source);
						$source_name = $f_source_name['name'];
						$source_id = $f_source_name['id_nmu_source'];
						//	echo $source_name."<br>";
						//$table_string2= $cont_arr_cell[3]."||".$cont_arr_cell[2]."||".$source_id.";;".$table_string2;



						$table_string_area = $area_name . "||" . $contact_name . "||" . $source_name . ";;" . $table_string_area;
					}
				}
			}

			if ($f_result['status'] == "Уровень Источников") {

				$cont_arr_srs = explode(";;", $f_result['contacts_id']);
				//array_pop($cont_arr_srs);

				for ($s = 0; $s < count($cont_arr_srs); $s++) {
					$cont_arr_cell = explode("||", $cont_arr_srs[$s]);
					$source_name = $cont_arr_cell[1];
					$contacts_name = $cont_arr_cell[0];

					$query_area_name = mysql_query("SELECT * FROM `nmu_area_new` WHERE `id_nmu_area`='$cont_arr_cell[3]'");
					$f_area_name = mysql_fetch_array($query_area_name);
					$area_name = $f_area_name['name'];

					$table_string_src = $area_name . "||" . $contacts_name . "||" . $source_name . ";;" . $table_string_src;
				}
			}


			//}

		}
		//}


		$table_string = explode(";;", $table_string_area);
		$table_string = array_unique($table_string);
		sort($table_string);


		for ($s = 0; $s < count($table_string); $s++) {
			if ($table_string[$s] == "") {
				unset($table_string[$s]);
				sort($table_string);
			}
			//echo $table_string[$s]."<br>";
		}




		$table_string_source = explode(";;", $table_string_src);
		$table_string_source = array_unique($table_string_source);
		//sort($table_string_source);


		for ($s = 0; $s < count($table_string_source); $s++) {
			if ($table_string_source[$s] == "||||") {
				unset($table_string_source[$s]);
				sort($table_string_source);
			}
			if ($table_string_source[$s] == "") {
				unset($table_string_source[$s]);
				sort($table_string_source);
			}
			//echo $table_string_source[$s]."<br>";
		}

		$table_arr_string = $table_string_area . $table_string_src;

		/*
if(empty($table_string_area) and !empty($table_string_src)){
$table_arr_string = $table_string_src;
echo "2222222222";
}
if(!empty($table_string_area) and empty($table_string_src)){
$table_arr_string = $table_string_area;
echo "33333333";
}
*/
		///////////////////////////////////////////////////////////
		//echo "</table>";

		////////////

		//echo count(explode(";;",$table_arr_string));
		echo "<tr><td colspan='4'>	<H3>Заголовок оповещения<br><textarea name='title' cols='90' rows='3'>Информация о неблагоприятных метеорологических условиях 
(НМУ) для источников выбросов вредных (загрязняющих) веществ Ростовской области
</textarea></H3></td></tr>";
		echo "<tr><td colspan='4'><H4><textarea name='text' cols='90' rows='3'>$f_result[text]</textarea></H4></td></tr>";
		echo "<tr><td colspan='4'><H4>Информация о НМУ предназначена следующим предприятиям:</H4></td></tr>";

		$table_arr_string1 = explode(";;", $table_arr_string);
		sort($table_arr_string1);
		$table_arr_string1 = array_unique($table_arr_string1);
		for ($s1 = 0; $s1 < count($table_arr_string1); $s1++) {

			if ($table_arr_string1[$s1] == "") {
				unset($table_arr_string1[$s1]);
				sort($table_arr_string1);
			}
			$table_arr_string2 = explode("||", $table_arr_string1[$s1]);
			if ($table_arr_string2[0] !== "" and $table_arr_string2[1] !== "") {

				echo "<tr><td colspan='2'><H4>$table_arr_string2[0]</H4></td><td colspan='2'><H4>$table_arr_string2[1] $table_arr_string2[2]</H4></td></tr>";
			}
		}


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

		echo "<input type='hidden' name='table_arr_string' value='$table_arr_string' />";
		echo "<input type='hidden' name='number' value=" . $table_number . " />";
		echo "<tr><td colspan='2'><a class='btn-style4' href='../NMU/nmu2.php' > Отмена </a></td><td colspan='2'><input type='Submit' class='btn-style2' name='run' value='Сформировать оповещения'>
</td></tr>
</form></table>";
	}

	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	if (!empty($_POST['run'])) {

		$symb_html = array('&lt;');
		$symb = array('<br>', '<br >', '<br />', '<br  />', '<BR />', '<BR  />', 'br&gt;');

		$number = $_POST['number'];
		$text = $_POST['text'];
		$title = $_POST['title'];
		$table_arr_string = $_POST['table_arr_string'];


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


			$number_pdf = mb_convert_encoding($number, 'CP1251');



			$login = $_SESSION['login'];

			$editor_post_pdf = $_POST['editor_post'];
			$editor_name_pdf = $_POST['editor_name'];


			if ($editor_post !== "") {
				$editor_post = $editor_post . "\t \t";
			}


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

				$query1 = mysql_query("SELECT * FROM  `contacts` where `id`=$contacts[$i]");
				$result1 = mysql_fetch_array($query1);
				//$query1 = mysql_query("SELECT * FROM  `nmu_contacts`");
				//$result1 = mysql_fetch_array($query1);


				//				$id_nmu_area=$result1['id_nmu_area'];

				//				$id_nmu_area_array=explode(',', $id_nmu_area);

				//		for($l=0; $l < count($id_nmu_area_array); $l++){

				$mpdf = new mPDF('', 'A4', '', '', 20, 10, 20);
				$result3 = mysql_query("SELECT * FROM nmu_area_new WHERE id_nmu_area='$id_nmu_area_array[$l]'");
				$nmu_area = mysql_fetch_array($result3);


				$title_pdf = mb_convert_encoding($title, 'CP1251');

				$text_pdf = mb_convert_encoding($text, 'CP1251');
				$text_pdf = str_replace($simbol_2, '<br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;', $text_pdf);

				$simbol0 = array('<br />', '<br>', '\LINE', '\line');
				$receiver = $result1['name'];



				str_replace($simbol0, ' ', $receiver);
				$receiver = str_replace($simbol0, '\line', $receiver);
				$receiver = mb_convert_encoding($receiver, 'CP1251');

				$receiver_pdf = mb_convert_encoding($receiver, 'CP1251');
				$receiver_pdf = str_replace($simbol0, '<br>', $receiver);



				$log_reciver = $log_reciver . $result1['name'] . "; ";

				////////////////////////////////////////////////////////////////////
				$text_end = str_replace($simbol, "\t\line\t", $text_end);
				////////////////////////////////////////////////////////////////////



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

				$id_nmu_contacts = $result1['id'];

				//include '../NMU/nmu_report_PDF.php';
				include '../NMU/nmu_report_PDF_new_total.php';
				$output = "Output";

				$mpdf->$output($dir . 'NMU/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $number . '/nmu_daily_' . $id_nmu_contacts . "_" . $number . "_" . date('d-m-Y') . "_" . $name_for_echo . '.pdf', 'F');

				echo ' сформирован файл: ' . $dir . 'NMU/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $number . '/nmu_daily_' . $id_nmu_contacts . "_" . $id_nmu_area_array[$l] . "_" . date('d-m-Y') . "_" . $name_for_echo . '.pdf <br><br>';
				//}
				//}

			}
			//$login_user=$_SESSION['login'];	 
			//	$result_insert="INSERT INTO  `nmu` (date,  text, confirm, user, number, send, send_time, status, status_time) VALUES ('$date_now_db','$text_end', '$radio', '$login_user', '$number_rtf', '0', 'Empty', 'active', '$date_now_db')";
			//	mysql_query($result_insert);

			echo (" <br><br><a class='btn-style2' href='../NMU/nmu2.php'>Раздел НМУ</a>");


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