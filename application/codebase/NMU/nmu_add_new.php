<?php
header('Cache-Control: no cache'); //no cache
session_cache_limiter('private_no_expire'); // works
session_start();
if (!isset($_SESSION['login'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}

date_default_timezone_set('Etc/GMT-3');

header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=../NMU/nmu_style.css');
echo "<html><head><title>Добавление НМУ</title><link rel=stylesheet href=../NMU/nmu_style.css></head></html>";
?>



<?php
include '../NMU/nmu_dbconn.php';
include '../report_rtf.php';
include '../mpdf/mpdf.php';
include '../route.php';

$simbol = array('\r\n', '<br>', '<br />', '<br />', '<br />', '<br />', '<BR />');
$symb = array('<br>', '<br >', '<br />', '<br  />', '<BR />', '<BR  />');

//date_default_timezone_set("UTC");

$date_now = date('d.m.Y');
$date_now_db = date('Y-m-d H:i:s');
$date_now_find = date('Y-m-d');
$time_1 = strtotime("-1 day");
$time1 = strtotime("+1 day");
$date1 = date("d.m.Y", $time1);



/////////////////таблица контроля выбранных элементов
echo "<table class='btn-style4' align=right style= 'alignment: right; 
	float: right;
	width: 250px;
font-size: 11px;
padding-left: 0.4%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
text-align: center;'><caption>Статус формирования НМУ</caption>";

if (isset($_POST['statusNMU'])) {
	if ($_POST['statusNMU'] == "no") {
		$statusNMU = "МНУ не ожидается";
		$colorStatus = "style= 'background: lime;'";
	}
	if ($_POST['statusNMU'] == "yesno") {
		$statusNMU = "Ожидается НМУ в ограниченный интервал времени";
		$colorStatus = "style= 'background: LightCoral;'";
	}
	if ($_POST['statusNMU'] == "yes1") {
		$statusNMU = "Ожидается НМУ 1-ой категории";
		$colorStatus = "style= 'background: LightCoral;'";
	}
	if ($_POST['statusNMU'] == "yes2") {
		$statusNMU = "Ожидается НМУ 2-ой категории";
		$colorStatus = "style= 'background: FireBrick; color: LightYellow'";
	}
	if ($_POST['statusNMU'] == "yes3") {
		$statusNMU = "Ожидается НМУ 3-ой категории";
		$colorStatus = "style= 'background: DarkRed; color: LightYellow'";
	}
	echo "<tr><td $colorStatus ><H4>$statusNMU</H4></td></tr>";
}

if (isset($_POST['areaNMU']) or isset($_POST['areaNMU2']) or isset($_POST['areaNMU_total'])) {
	$query_count_area = mysql_query("SELECT * FROM `nmu_area_new`");
	if (count($_POST['areaNMU']) == mysql_num_rows($query_count_area) or count($_POST['areaNMU2']) == mysql_num_rows($query_count_area)) {
		$color = "style= 'background: lime;'";
	} else {
		$color = "style= 'background: yellow;'";
	}
	if (isset($_POST['areaNMU']) and !empty($_POST['areaNMU']) and empty($_POST['areaNMU2'])) {
		echo "<tr><td $color>Выбрано Н.П. для оповещения по источникам: " . count($_POST['areaNMU']) . " из " . mysql_num_rows($query_count_area) . "</td></tr>";
	}
	if (isset($_POST['areaNMU2']) and !empty($_POST['areaNMU2'])) {
		echo "<tr><td $color>Выбрано Н.П. для оповещения по источникам: " . count($_POST['areaNMU2']) . " из " . mysql_num_rows($query_count_area) . "</td></tr>";
	}
}

if (isset($_POST['areaNMU_total'])) {
	$areaNMU_total = $_POST['areaNMU_total'];

	/*
echo count($areaNMU_total);
$a=0;		
$query2 = mysql_query("SELECT * FROM `nmu_source`");
for ($c=0; $c<mysql_num_rows($query2); $c++) {
	
$fg = mysql_fetch_array($query2);
for ($b=0; $b<count($areaNMU_total); $b++) {
//	echo "<br>".$areaNMU_total[$b]."==".$fg['id_nmu_area']."<br>";
	if($areaNMU_total[$b]==$fg['id_nmu_area']) {
		$areaNMU_total_arr[$a]=$fg['id_nmu_source'];
		$a++;
	}
}
}
*/
	echo "<tr><td $color>Выбрано Н.П. для оповещения без источников: " . count($areaNMU_total) . " из " . mysql_num_rows($query_count_area) . "</td></tr>";

	if (isset($_POST['areaNMU']) and !empty($_POST['areaNMU'])) {
		$countNP = count($areaNMU_total) + count($_POST['areaNMU']);
	}
	if (isset($_POST['areaNMU2']) and !empty($_POST['areaNMU2'])) {
		$countNP = count($areaNMU_total) + count($_POST['areaNMU2']);
	}
	if (empty($_POST['areaNMU']) and empty($_POST['areaNMU2'])) {
		$countNP = count($areaNMU_total);
	}
	//$countNP=count($areaNMU_total)+count($_POST['areaNMU2']);

	if ($countNP == mysql_num_rows($query_count_area)) {
		$color = "style= 'background: lime;'";
	} else {
		$color = "style= 'background: yellow;'";
	}
	echo "<tr><td $color><H4>Всего выбрано Н.П.: <i>" . $countNP . " из " . mysql_num_rows($query_count_area) . "</i></H4></td></tr>";
}
if (isset($_POST['sourceNMU_select']) or isset($_POST['contactsNMUgo'])) {
	$query_count_contacts = mysql_query("SELECT * FROM `nmu_source`");
	if (count($_POST['sourceNMU_select']) == mysql_num_rows($query_count_contacts)) {
		$color = "style= 'background: lime;'";
	} else {
		$color = "style= 'background: yellow;'";
	}
	echo "<tr><td $color><H4>Выбрано источников: <i>" . count($_POST['sourceNMU_select']) . " из " . mysql_num_rows($query_count_contacts) . "</i></H4></td></tr>";


	////
	$aw = 0;
	$query2 = mysql_query("SELECT * FROM `nmu_source`");
	for ($c = 0; $c < mysql_num_rows($query2); $c++) {

		$fg = mysql_fetch_array($query2);
		for ($b = 0; $b < count($areaNMU_total); $b++) {
			//	echo "<br>".$areaNMU_total[$b]."==".$fg['id_nmu_area']."<br>";
			if ($areaNMU_total[$b] == $fg['id_nmu_area']) {
				$areaNMU_total_arr[$aw] = $fg['id_nmu_source'];
				$aw++;
			}
		}
	}
	////
	if (isset($areaNMU_total)) {

		$countSR = count($areaNMU_total_arr) + count($_POST['sourceNMU_select']);

		if ($countSR == mysql_num_rows($query_count_contacts)) {
			$color = "style= 'background: lime;'";
		} else {
			$color = "style= 'background: yellow;'";
		}
		echo "<tr><td $color><H4>Всего учтено источников: " . $countSR . " из " . mysql_num_rows($query_count_contacts) . "</i></H4></td></tr>";
	}
}
/*
if (isset($_POST['contactsNMUgo']) and empty($sourceNMU_select)) {
$countSR=count($areaNMU_total_arr);
	
	if($countSR==mysql_num_rows($query_count_contacts)){
		$color="style= 'background: lime;'";
	}
	else {
		$color="style= 'background: yellow;'";
	}
echo "<tr><td $color><H4>Всего учтено источников: ".$countSR." из ".mysql_num_rows($query_count_contacts)."</i></H4></td></tr>";	
}
	  
*/
echo "</td></tr></table>";


//////Начало. Выбор уровня НМУ
if ((empty($_POST['statusNMU']))) {

	//<H1>STEP 1</H1>
	echo "	<br><br><p><H2 align=center>Статус НМУ</H2></p> <br>";


	echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='nmu_add_new.php' method='POST' onsubmit='return checkFormStatusNMU(this)'>";
	echo "<table class='btn-style4' align=center style= 'alignment: center; 
	float: center;
	width: 250px;
font-size: 11px;
padding-left: 0.1%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
text-align: center;'><caption><tr></tr></caption>";

	echo "<label><tr><td><H3><label><input type='radio' name='statusNMU' value='no'>Не ожидается</H3>";
	echo "</td></tr></label>
<tr><td><H3><label><input type='radio' name='statusNMU' value='yes1'>Ожидается степень 1</H3></label>";
	echo "</td></tr></label>
<tr><td><H3><label><input type='radio' name='statusNMU' value='yes2'>Ожидается степень 2</H3></label>";
	echo "</td></tr></label>
<tr><td><H3><label><input type='radio' name='statusNMU' value='yes3'>Ожидается степень 3</H3></label>";

	echo "</td></tr></label>
<tr><td><H3><label><input type='radio' name='statusNMU' value='yesno'>Ожидается в интервал времени</H3></label>";


	echo "</td></tr>";

	echo "</table> <br><br>";


	echo "
<input type='submit' class='btn-style2' name='checkUser' value='Далее'>
		</form>";
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////

/////////// Выбор населенных пунктов
if ((isset($_POST['checkUser']))) {
	$statusNMU = $_POST['statusNMU'];
	//<H1>STEP 2</H1>
	echo "
	<br><br><p><H2 style= 'alignment: center; 
font-size: 15px;
padding-left: 42%;
border-radius: 0px;
border-spacing: 0;'>Выбор населенных пунктов</H2></p> <br>";

	echo "<form onsubmit='return checkForm(this)' style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='nmu_add_new.php' method='POST'>";
	/////////////////////////////////////////////////////////// Список контактов для формирования НМУ

	$query0 = mysql_query("SELECT * FROM `nmu_area_new`");
	$result0 = mysql_fetch_array($query0);
	$countNMU = mysql_num_rows($query0);
	echo "<table class='btn-style4' align=center style= 'alignment: center; 
	float: center;
	width: 350px;
font-size: 12px;
padding-left: 0.4%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 1;
text-align: left;'>";
	echo "<caption>" . $area_post[$i] . "</caption><tr><th colspan='2' style= 'text-align: center;'>Наименование Н.П.</th><th></th></tr>";
	$js_fnc = "selectall";
	$js_fncNoSource = "selectallNoSource";
	$js_change = "change" . $area_post[$i];

	echo "<tr style= 'text-align: center;'>
			<td colspan='2'><label><input type='checkbox' value ='1' onClick='" . $js_fnc . "(this)'/><b>Отметить всё </b><p>Для источников </p></label></td>
			<td><label><input type='checkbox' value ='1' onClick='" . $js_fncNoSource . "(this)'/><b>Отметить всё </b><p>Без источников</p></label></td>
			</tr>";
	$x = 1;
	do {
		$idname = "source";
		$grupa[$i] .= "<tr><td td colspan='2' style= 'text-align: left;'><label><input type='checkbox' id='source" . $x . "' name=areaNMU[] value=" . $result0['id_nmu_area'] . "> " . $result0['full_name'] . "</label> </td><td><input type='checkbox' id='area" . $x . "' name=areaNMU_total[] value=" . $result0['id_nmu_area'] . "></td>";
		$x++;
	} while ($result0 = mysql_fetch_array($query0));
	echo $grupa[$i];

	echo "</table>";

	///////////////////////////////////////////////////////////


	echo "<input type='hidden' name='statusNMU' value=" . $statusNMU . " />
<br><br><input type='submit' class='btn-style2' name='areaNMUgo' id='rcheck11' value='Далее'>
		</form>";
	echo $countNMU;
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


//////////////////// Выбор источников (предприятий)
if ((isset($_POST['areaNMUgo']))) {

	$areaNMU = $_POST['areaNMU'];
	$areaNMU_total = $_POST['areaNMU_total'];
	$statusNMU = $_POST['statusNMU'];



	if (!empty($areaNMU_total)) {

		echo "<table class='btn-style4' align=left style= 'alignment: left; 
	float: left;
	width: 250px;
font-size: 12px;
padding-left: 0.1%; padding-right: 0.1%;
border-radius: 0px;
border-spacing: 1;
border: 1;
text-align: left;'>";

		echo "<tr><td><i><b>По выбранному списку населенных пунктов будет сформирован отдельный документ об МНУ </b></i></td></tr>";
		for ($c = 0; $c < count($areaNMU_total); $c++) {
			$query2 = mysql_query("SELECT * FROM `nmu_area_new` WHERE `id_nmu_area`=$areaNMU_total[$c]");
			$fg = mysql_fetch_array($query2);
			echo "<tr><td>" . $fg['name'] . "</td></tr>";
		}
		echo "</table>";
	}



	/////////// показать сегодняшние НМУ
	$date_now_find = $date_now_find . "%";

	$q2 = mysql_query("SELECT * FROM `nmu2` WHERE `date` like '$date_now_find' and `deleted`='0'");
	if (mysql_num_rows($q2) != 0) {


		echo "<p><div><table class='btn-style4' style= 'alignment: left; 
	float: left;
	width: 250px;
font-size: 11px;

text-align: left;'>";

		for ($bz = 0; $bz < mysql_num_rows($q2); $bz++) {
			$f = mysql_fetch_array($q2);

			echo "
		<tr><th width='20%'>Номер НМУ</th>
		<td width='80%' colspan=2>$f[number]</td>
		</tr>

		<tr><th width='20%'>Дата формирования</th>
		<td width='80%' colspan=2>$f[date]</td>
		</tr>

		<tr><th width='20%'>Уровень НМУ</th>
		<td width='80%' colspan=2>$f[level]</td>
		</tr>


		<tr><th width='20%'>Уровень оповещения</th>
		<td width='80%' colspan=2>$f[status]</td>
		</tr>
		<tr><th width='20%'>Автор</th>
		<td width='80%' colspan=2>$f[user]</td>
		</tr>";

			$cont_arr = explode(";;", $f['contacts_id']);
			sort($cont_arr);
			$count_cont_arr = count($cont_arr);
			echo "<tr style= 'text-align: left;' ><th width='20%' rowspan=$count_cont_arr>Информация о получателях</th>";

			for ($c = 0; $c < count($cont_arr); $c++) {
				$cont_arr_cell = explode("||", $cont_arr[$c]);
				if ($cont_arr_cell[0] != "") {
					echo "<tr><td>$cont_arr_cell[1]</td>
		<td>$cont_arr_cell[0] </td></tr>";

					$id_nmu_contacts = $cont_arr_cell[2];

					$quer = mysql_query("SELECT * FROM  `nmu_contacts_new` WHERE id_nmu_contacts='$id_nmu_contacts'");
					$fetch = mysql_fetch_array($quer);
					$email = $fetch['email'] . ";" . $email;
				}
			}

			$email_arr = explode(";", $email);
			$email_arr = array_unique($email_arr);
			$email = implode("; ", $email_arr);

			echo "</tr>";
		}
		echo "<tr></tr>
		
		</table>";
	}



	////////////////////////////////////////


	$query0 = mysql_query("SELECT * FROM `nmu_source`");
	$j = 0;
	for ($c = 0; $c < mysql_num_rows($query0); $c++) {
		$f = mysql_fetch_array($query0);

		for ($cl = 0; $cl < count($areaNMU); $cl++) {
			if ($areaNMU[$cl] == $f['id_nmu_area']) {
				$nmu_contacts_arr[$j] = $f['id_nmu_contacts'];
				$nmu_source_arr[$j] = $f['id_nmu_source'];
				$j++;
			}
		}
	}
	//<H1>STEP 3</H1>
	echo "
<form style= 'font-size: 12px;
border-radius: 0px;
text-align: center; padding-left: 1%; padding-right: 1%;' action='nmu_add_new.php' method='POST'>";
	echo "<table class='btn-style4' align=center style= 'alignment: center; 
	float: center;
	width: 550px;
font-size: 12px;
padding-left: 0.1%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
border: 1;
text-align: left;'>";

	echo "<tr style= 'text-align: center;'><th>Наименование источников</th><th></th><th></th></tr>";
	$js_fnc = "selectall_contacts";

	echo "<tr style= 'text-align: center;'><td colspan='3'><label><input type='checkbox' value ='1' onClick='" . $js_fnc . "(this)'/><b>Отметить все </b></label></td></tr>";

	$query0 = mysql_query("SELECT `nmu_source`.`id_nmu_contacts`, `nmu_source`.`id_nmu_source`, `nmu_area_new`.`id_nmu_area`, `nmu_source`.`name` AS 'name_source', `nmu_contacts_new`.`name` AS 'name_contacts', `nmu_source`.`comment`  FROM `nmu_source`, `nmu_contacts_new`,`nmu_area_new` WHERE `nmu_source`.`id_nmu_contacts`= `nmu_contacts_new`.`id_nmu_contacts` and `nmu_source`.`id_nmu_area`= `nmu_area_new`.`id_nmu_area` ORDER BY `nmu_contacts_new`.`name`");
	$j = 0;
	for ($c = 0; $c < mysql_num_rows($query0); $c++) {
		$f = mysql_fetch_array($query0);

		for ($cl = 0; $cl < count($areaNMU); $cl++) {
			if ($areaNMU[$cl] == $f['id_nmu_area']) {
				$nmu_contacts_arr[$j] = $f['id_nmu_contacts'];
				$nmu_source_arr[$j] = $f['id_nmu_source'];
				$j++;


				$grupa[$il] = "<tr><td><label><input type='checkbox' name=sourceNMU_select[] value=" . $f['id_nmu_source'] . ">" . $f['name_source'] . " </td>
   <td>" . $f['name_contacts'] . "</td><td><i>" . $f['comment'] . " </i></td></tr>";

				echo $grupa[$il];
			}
		}
	}
	echo "</table>";


	for ($cd = 0; $cd < count($areaNMU); $cd++) {
		echo "<input type='hidden' name='areaNMU2[$cd]' value=" . $areaNMU[$cd] . " />";
	}

	for ($ce = 0; $ce < count($areaNMU_total); $ce++) {
		echo "<input type='hidden' name='areaNMU_total[$ce]' value=" . $areaNMU_total[$ce] . " />";
	}


	echo "<input type='hidden' name='statusNMU' value=" . $statusNMU . " />
<br><br>
<input type='hidden' name='areaNMU' value='$areaNMU'>
<input type='submit' align=center class='btn-style2' name='contactsNMUgo' value='Далее'>
		</form>";
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//////////////////// Заполнение формы НМУ  //////////////////////////////////////////////////////////////////////////
if ((isset($_POST['contactsNMUgo']))) {

	//echo "<H1>STEP 4</H1>";

	$areaNMU_total = $_POST['areaNMU_total'];
	//echo "count ".count($areaNMU_total);
	$areaNMU2 = $_POST['areaNMU2'];
	$sourceNMU_select = $_POST['sourceNMU_select'];
	$statusNMU = $_POST['statusNMU'];

	if ($statusNMU == "yes1" or $statusNMU == "yesno") {
		$level = "ожидаются НМУ 1 степени.";
	} else if ($statusNMU == "yes2") {
		$level = "ожидаются НМУ 2 степени.";
	} else if ($statusNMU == "yes3") {
		$level = "ожидаются НМУ 3 степени.";
	}

	/////////////////// Заполнение информации об НМУ
	echo "<form onsubmit='return checkForm(this)' action='' method=POST>";

	if (!empty($areaNMU_total)) {
		$title = "Информация о неблагоприятных метеорологических условиях 
(НМУ) для населённых пунктов Ростовской области";
	}
	$title_source = "Специализированный прогноз (первичный) неблагоприятных
метеорологических условий (НМУ) для отдельных источников
выбросов и/или их совокупности (группа источников) по 
Ростовской области";

	$text_nmu_yes1 = "С 18 часов " . $date_now . " до 18 часов " . $date1;
	$text_nmu_yes2 = " в отдельных пунктах Ростовской области ожидаются метеорологические условия, неблагоприятные для рассеивания вредных примесей в атмосферном воздухе. " . $level;
	$text_nmu_no1 = " в отдельных пунктах Ростовской области метеорологические условия будут способствовать рассеиванию вредных примесей в приземном слое. Ожидается пониженный уровень загрязнения атмосферного воздуха.";

	$text_nmu_yes2_source = " для источников выбросов вредных (загрязняющих) веществ в атмосферный воздух " . $level;
	$text_nmu_no1_source = "  метеорологические условия, способствующие накоплению вредных (загрязняющих) веществ в атмосферный воздух, не ожидаются.";


	if ($statusNMU == "no") {
		$text_nmu = $text_nmu_yes1 . $text_nmu_no1;
		$text_nmu_source = $text_nmu_yes1 . $text_nmu_no1_source;
	}
	if ($statusNMU == "yes1" or $statusNMU == "yes2" or $statusNMU == "yes3") {
		$text_nmu = $text_nmu_yes1 . $text_nmu_yes2;
		$text_nmu_source = $text_nmu_yes1 . $text_nmu_yes2_source;
	}

	if ($statusNMU == "yesno") {
		$text_nmu = "\n" . $text_nmu_yes1 . $text_nmu_yes2 . "\n" . $text_nmu_yes1 . $text_nmu_no1;
		$text_nmu_source = "\n" . $text_nmu_yes1 . $text_nmu_yes2_source . "\n" . $text_nmu_yes1 . $text_nmu_no1_source;
	}

	echo "<table align=center style= 'width: 900px;'><caption>Заполнение данных о НМУ</caption>";

	echo "<tr><td colspan='4'><H3>Исходящий номер  <input type=text name='number' id='number'><p id='err_release' class='error'></p></H3></td></tr>";
	echo "

<tr><td colspan='4'>";

	if (!empty($areaNMU_total)) {
		echo "<H3>Заголовок оповещения<br><textarea name='title' cols='80' rows='3'>" . $title . "</textarea></H3>";
	}

	echo "<H3>Заголовок оповещения по источникам<br><textarea name='title_source' cols='80' rows='3'>" . $title_source . "</textarea></H3>";

	if (!empty($areaNMU_total)) {
		echo "<H3>Текст оповещения<br><textarea name='text_nmu' cols='80' rows='10'>" . $text_nmu . "</textarea></H3>";
	}
	echo "<H3>Текст оповещения по источникам<br><textarea name='text_nmu_source' cols='80' rows='10'>" . $text_nmu_source . "</textarea></H3>
</td></tr>";


	////////////

	echo "<tr><td><H3>Ответственный ";
	echo "</td><td><select name='signature_post'>";
	echo "<option $selected1>Дежурный синоптик</option>";
	echo "</select></td><td>";

	$select = mysql_query("SELECT * FROM `signature_nmu`");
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
	<input type="button" class="btn-style4" value="Редактировать список (только НМУ)" onclick="window.open('nmu_edit_name_signature.php','Редактировать список НМУ','width=400,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')">
	<?php
	echo "</td><tr>";

	// echo "<tr><td><H3>Составил</td>";
	// echo "<td colspan='2'><select name='editor_post'>";
	// echo "<option $selected_editor_post5> </option>";
	// echo "<option $selected_editor_post1>Составил дежурный синоптик</option>";
	// echo "<option $selected_editor_post2>Составил дежурный агрометеоролог</option>";
	// echo "<option $selected_editor_post3>Составил дежурный гидролог</option>";
	// echo "<option $selected_editor_post4>Составил дежурный океанолог</option>";
	// echo "</select></td>";
	// echo "<H3><td><textarea name='editor_name' cols='35' rows='1' placeholder='ФИО'></textarea></H3></td></tr>";	
	echo "<tr><td colspan='2'><H3>Контактный телефон </td>";
	//////////////////////////////
	$select = mysql_query("SELECT * FROM `phonenumber_nmu`");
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
	<input type="button" class="btn-style4" value="Редактировать список номеров (только НМУ)"
		onclick="window.open('nmu_edit_phone_number.php','Редактировать список (только НМУ)','width=400,height=600,location=no,status=0,titlebar=no,toolbar=0,left=0')">
<?php
	echo "</td></tr>";
	/////////////////////////////
	$source_string = "";
	$area_string = "";
	/*
for ($c=0; $c<count($contactsNMU_select); $c++)
{
	                $query4 = mysql_query("SELECT * FROM `nmu_contacts` WHERE `id_nmu_contacts`=$contactsNMU_select[$c]");
					$result4 = mysql_fetch_array($query4);
					$id_nmu_area=$result4['id_nmu_area'];     
					$query5 = mysql_query("SELECT * FROM `nmu_area` WHERE `id_nmu_area`=$id_nmu_area");
					$result5 = mysql_fetch_array($query5);
					$contact_string= $result5['name']."||".$result4['name'].";;".$contact_string;
echo "<tr>
<td colspan='2'>$result5[name]</td>
<td colspan='2'>$result4[name]</td></tr>";
}
*/
	if (!empty($areaNMU_total)) {
		echo "<tr><td colspan='4'>НМУ по населенным пунктам</td></tr>";
		for ($c = 0; $c < count($areaNMU_total); $c++) {
			//	echo $sourceNMU_select[$c]."<br>";
			$query4 = mysql_query("SELECT `nmu_contacts_new`.`name` AS 'contacts_name', `nmu_contacts_new`.`id_nmu_contacts`, `nmu_area_new`.`name` AS 'area_name', `nmu_area_new`.`id_nmu_area` FROM `nmu_source`, `nmu_contacts_new`,`nmu_area_new` WHERE `nmu_source`.`id_nmu_contacts`= `nmu_contacts_new`.`id_nmu_contacts` and `nmu_source`.`id_nmu_area`= `nmu_area_new`.`id_nmu_area` and `nmu_area_new`.`id_nmu_area` =$areaNMU_total[$c]");


			for ($cb = 0; $cb < mysql_num_rows($query4); $cb++) {

				$result4 = mysql_fetch_array($query4);
				$id_nmu_area = $result4['id_nmu_area'];

				//echo "<input type='hidden' name='areaNMU_total[$ce]' value=".$result4['id_nmu_contacts']." />";

				//$query5 = mysql_query("SELECT * FROM `nmu_area` WHERE `id_nmu_area`=$id_nmu_area");
				//$result5 = mysql_fetch_array($query5);
				$source_string = $result4['contacts_name'] . "||" . $result4['area_name'] . "||" . $result4['id_nmu_contacts'] . "||" . $result4['id_nmu_area'] . ";;" . $source_string;
				echo "<tr>
<td colspan='2'>$result4[contacts_name]</td>
<td colspan='2'>$result4[area_name]</td></tr>";
			}
		}
	}
	if (!empty($sourceNMU_select)) {
		echo "<tr><td colspan='4'>НМУ по источникам</td></tr>";
		for ($c = 0; $c < count($sourceNMU_select); $c++) {

			//	echo $sourceNMU_select[$c]."<br>";
			$query4 = mysql_query("SELECT `nmu_source`.`id_nmu_source`, `nmu_contacts_new`.`id_nmu_contacts`, `nmu_contacts_new`.`name` AS 'contacts_name', `nmu_source`.`name` AS 'source_name', `nmu_source`.`id_nmu_area` FROM `nmu_source`, `nmu_contacts_new`,`nmu_area_new` WHERE `nmu_source`.`id_nmu_contacts`= `nmu_contacts_new`.`id_nmu_contacts` and `nmu_source`.`id_nmu_area`= `nmu_area_new`.`id_nmu_area` AND `id_nmu_source`=$sourceNMU_select[$c]");
			$result4 = mysql_fetch_array($query4);
			$id_nmu_area = $result4['id_nmu_area'];
			//$query5 = mysql_query("SELECT * FROM `nmu_area` WHERE `id_nmu_area`=$id_nmu_area");
			//$result5 = mysql_fetch_array($query5);
			$area_string = $result4['contacts_name'] . "||" . $result4['source_name'] . "||" . $result4['id_nmu_contacts'] . "||" . $result4['id_nmu_area'] . ";;" . $area_string;
			//echo "<tr><td colspan='2 '>$result4[contacts_name]</td><td colspan='2'>$result4[source_name]</td></tr>";
		}
		$cont_arr = explode(";;", $area_string);
		sort($cont_arr);
		for ($c = 0; $c < count($cont_arr); $c++) {
			$cont_arr_cell = explode("||", $cont_arr[$c]);

			echo "<tr>
<td colspan='2'>$cont_arr_cell[0]</td>
<td colspan='2'>$cont_arr_cell[1]</td></tr>";
		}
	}

	$areaNMU2 = $_POST['areaNMU2'];
	$areaNMU_total = $_POST['areaNMU_total'];

	for ($cd = 0; $cd < count($areaNMU2); $cd++) {
		echo "<input type='hidden' name='areaNMU2[$cd]' value=" . $areaNMU2[$cd] . " />";
	}

	for ($ce = 0; $ce < count($areaNMU_total); $ce++) {
		echo "<input type='hidden' name='areaNMU_total[$ce]' value=" . $areaNMU_total[$ce] . " />";
	}


	for ($ce = 0; $ce < count($sourceNMU_select); $ce++) {
		echo "<input type='hidden' name='sourceNMU_select[$ce]' value=" . $sourceNMU_select[$ce] . " />";
	}

	echo "<input type='hidden' name='statusNMU' value=" . $statusNMU . " />";
	echo "<input type='hidden' name='source_string' value='$source_string' />";
	echo "<input type='hidden' name='area_string' value='$area_string' />";
	echo "<tr><td colspan='2'><a class='btn-style4' href='../NMU/nmu.php' > Отмена </a></td><td colspan='2'><input type='Submit' class='btn-style2' name='run' value='Сформировать оповещения'>
</td></tr>
</form></table>";
	/////////////////////////////////////////////////////////////////////////////////////////

}


/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

if (!empty($_POST['run'])) {

	$symb_html = array('&lt;');
	$symb = array('<br>', '<br >', '<br />', '<br  />', '<BR />', '<BR  />', 'br&gt;');

	//$contact_string=$_POST['contact_string'];
	$source_string = $_POST['source_string'];
	$area_string = $_POST['area_string'];
	$statusNMU = $_POST['statusNMU'];

	$title = $_POST['title'];
	$title_source = $_POST['title_source'];

	$text_nmu = $_POST['text_nmu'];
	$text_nmu = nl2br($text_nmu);

	$text_nmu_source = $_POST['text_nmu_source'];
	$text_nmu_source = nl2br($text_nmu_source);

	$title = nl2br($title);
	$title_source = nl2br($title_source);

	$signature_post = $_POST['signature_post'];
	$signature_name = $_POST['signature_name'];
	$editor_post = $_POST['editor_post'];
	$editor_name = $_POST['editor_name'];
	$telephone = $_POST['telephone'];
	$number = $_POST['number'];



	if (empty($source_string) and empty($area_string)) {
		echo ("<p><H2> Вы не выбрали Н.П. и источники для оповещения</H2></p> <br><br><a style= 'color: #000080; text-decoration:underline;' href='/NMU/nmu.php'>НМУ</a>");
	} else {

		$source_contacts = explode(";;", $source_string);
		$N = count($source_contacts);

		$number_rtf = mb_strtoupper($number);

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




		//echo "<H3> Сформирован документы НМУ по $N источникам: </H3><br><br>";

		///////////////////////////////////////////////////// DB insert
		//$login_user=$_SESSION['login'];	 
		//	$result_insert="INSERT INTO  `nmu2` (date,  text, confirm, user, number, send, send_time, status, status_time, contacts_id) VALUES ('$date_now_db','$text', '$statusNMU', '$login_user', '$number_rtf', '0', 'Empty', 'active', '$date_now_db', '$contact_string')";
		//	mysql_query($result_insert);
		$id_last = mysql_insert_id($link_nmu);
		//	echo "ID: ".$id_last;
		///////////////////////////////////////////////////////



		//echo $contacts[$i];
		$query1 = mysql_query("SELECT * FROM  `nmu_contacts_new` where `id_nmu_contacts`=$contacts[$i]");
		$result1 = mysql_fetch_array($query1);
		//$query1 = mysql_query("SELECT * FROM  `nmu_contacts`");
		//$result1 = mysql_fetch_array($query1);


		$id_nmu_area = $result1['id_nmu_area'];

		$id_nmu_area_array = explode(',', $id_nmu_area);

		//	for($l=0; $l < count($id_nmu_area_array); $l++){
		//$rtf = new RTF_Template('../RTF_Template/form_nmu.rtf');
		$mpdf_ar = new mPDF('', 'A4', '', '', 20, 10, 20);
		$mpdf_src = new mPDF('', 'A4', '', '', 20, 10, 20);
		$result3 = mysql_query("SELECT * FROM nmu_area_new WHERE id_nmu_area='$id_nmu_area_array[$l]'");
		$nmu_area = mysql_fetch_array($result3);


		//	$text_end=str_replace("areazone", $nmu_area['full_name'], $text_templ);	
		//	$title_end=str_replace("areazone", $nmu_area['full_name'], $title_templ);
		$title_pdf = mb_convert_encoding($title, 'CP1251');

		$text_pdf = mb_convert_encoding($text_nmu, 'CP1251');
		//		$text_pdf=str_replace($simbol_2, '<br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;', $text_pdf);
		$text_pdf = str_replace($simbol_2, '<p style="text-indent: 25px;">', $text_pdf);
		$title_source_pdf = mb_convert_encoding($title_source, 'CP1251');

		$text_source_pdf = mb_convert_encoding($text_nmu_source, 'CP1251');
		//		$text_source_pdf=str_replace($simbol_2, '<br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;', $text_source_pdf);
		$text_source_pdf = str_replace($simbol_2, '<p style="text-indent: 25px;">', $text_source_pdf);

		$simbol0 = array('<br />', '<br>', '\LINE', '\line');
		//$receiver=$result1['name'];

		$receiver = mb_convert_encoding("Органам государственного
экологического контроля,
заинтересованным лицам", 'CP1251');
		//echo $receiver."!!!!!!!!!!!!<br>";

		//echo str_replace($simbol0, ' ', $receiver);
		//$receiver = str_replace($simbol0, '\line', $receiver);
		//$receiver= mb_convert_encoding($receiver, 'CP1251');

		$receiver_pdf = mb_convert_encoding($receiver, 'CP1251');
		$receiver_pdf = str_replace($simbol0, '<br>', $receiver);

		//$rtf->parse('date',  mb_convert_encoding($date_now, 'CP1251'));	
		//$rtf->parse('number', mb_convert_encoding($number_rtf, 'CP1251'));		
		//$rtf->parse('receiver', $receiver); 

		$log_reciver = $log_reciver . $result1['name'] . "; ";

		////////////////////////////////////////////////////////////////////
		//$text_end=str_replace($simbol, "\t\line\t", $text_end);
		////////////////////////////////////////////////////////////////////

		/*$rtf->parse('text', mb_convert_encoding($text_end,'CP1251'));
		$rtf->parse('title', mb_convert_encoding(str_replace($simbol, '\line', $title_end),'CP1251'));
		$rtf->parse('signature_post', mb_convert_encoding($signature_post, 'CP1251'));
		$rtf->parse('signature_name', mb_convert_encoding($signature_name, 'CP1251'));
		$rtf->parse('editor_post', mb_convert_encoding($editor_post, 'CP1251'));
		$rtf->parse('author', mb_convert_encoding($editor_name, 'CP1251'));
		$rtf->parse('telephone', mb_convert_encoding($telephone, 'CP1251'));

		$str_array=array('\r\n', '\n\r', '\r', '\n', '<br>');
		$name=$nmu_area['name'];
		$name_for_echo=$nmu_area['name'];
		$name_for_echo=str_replace(" ", '_', $name_for_echo);
		$name=mb_convert_encoding($name, 'CP1251');
		$name=str_replace($str_array, "\r\n", $name);
		$pos=strpos($name, "\r\n");
//		echo $pos;
//		$name=file_name_funct($name);

		$name=substr($name, $pos);
		$name=trim($name);
*/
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

		//	include '../NMU/nmu_rtf.php';


		$id_nmu_contacts = $result1['id_nmu_contacts'];


		//if ($area_send=='RO'){
		//	$rtf->out_f($dir.'NMU/'.date('Y').'/'.date('m').'/'.date('d').'/'.$number.'/'.$id_nmu_contacts."_".$id_nmu_area_array[$l]."_".$id_last."_".date('Y-m-d')."_".$name_for_echo.'.rtf');

		//		if($template=="wide"){
		//			include '../NMU/nmu_report_PDF2.php';
		//		}
		//		else{
		//	include '../NMU/nmu_report_PDF_new.php';
		//		}
		$output = "Output";

		if (!empty($source_string)) {
			$mpdf_src->SetFooter(date("d.m.Y") . '|{PAGENO}/{nb}|' . $pdf_header . '');
			include '../NMU/nmu_report_PDF_new_src.php';
			$mpdf_src->$output($dir . 'NMU/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $number . '/src_' . date('Y-m-d') . "_" . $number . '.pdf', 'F');
		}
		if (!empty($area_string)) {
			$mpdf_ar->SetFooter(date("d.m.Y") . '|{PAGENO}/{nb}|' . $pdf_header . '');
			include '../NMU/nmu_report_PDF_new.php';
			$mpdf_ar->$output($dir . 'NMU/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $number . '/ar_' . date('Y-m-d') . "_" . $number . '.pdf', 'F');
		}

		//$mpdf->$output($dir.'NMU/'.date('Y').'/'.date('m').'/'.date('d').'/'.$number.'/'.date('Y-m-d')."_".'.pdf', 'F');

		echo '<br><br><br><br><H3> Сохранено в ' . $dir . 'NMU/' . date('Y') . '/' . date('m') . '/' . date('d') . '/' . $number . '/ </H3><br><br>';


		//}
		//			}


		//	 echo "area_string: ".$area_string;

		$login_user = $_SESSION['login'];
		if (!empty($source_string)) {

			$result_insert = "INSERT INTO  `nmu2` (date,  text, level, user, number, send, send_time, status, status_time, contacts_id) VALUES ('$date_now_db','$text_nmu', '$statusNMU', '$login_user', '$number_pdf', '0', 'Empty', 'Уровень Н.П.', '$date_now_db', '$source_string')";
			mysql_query($result_insert);
		}
		if (!empty($area_string)) {

			$result_insert = "INSERT INTO  `nmu2` (date,  text, level, user, number, send, send_time, status, status_time, contacts_id) VALUES ('$date_now_db','$text_nmu_source', '$statusNMU', '$login_user', '$number_pdf', '0', 'Empty', 'Уровень Источников', '$date_now_db', '$area_string')";
			mysql_query($result_insert);
		}

		echo (" <br><br><a class='btn-style2' href='../NMU/nmu2.php'>Раздел НМУ</a>");


		////////////// Запись в report_log
		$login_user = $_SESSION['login'];
		$ip = $_SERVER['REMOTE_ADDR'];
		$data_log = date('Y-m-d H:i:s');
		$res_text = "Под учетной записью " . $login_user . " Сформировано оповещений НМУ: $N. Файлы сохранены в директории " . $dir . 'nmu/' . date('Y') . '/' . date('F') . '/' . date('d') . '/' . $number . " <br> Выбраны получатели: " . $log_reciver . " <br> Текст оповещения: "
			. $text . " <br> Номер оповещения: " . $number;
		$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
		//mysql_query($result_log);

	}
}

?>

</div>

<script type="text/javascript">
	function checkFormStatusNMU(form) {
		var inp = document.getElementsByName('statusNMU');
		var val = 0;
		for (var i = 0; i < inp.length; i++) {
			if (inp[i].type == "radio" && inp[i].checked) {
				val = val + 1;
			}
		}
		if (val == 0) {
			window.alert("Не выбран уровень НМУ");
			return false;
		}
	}
</script>


<script language="JavaScript" type="text/JavaScript">
	function selectall(source) {
  checkboxes = document.getElementsByName('areaNMU[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
<script language="JavaScript" type="text/JavaScript">
	function selectallNoSource(source) {
  checkboxes = document.getElementsByName('areaNMU_total[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>
<script language="JavaScript" type="text/JavaScript">
	function selectall_contacts(source) {
  checkboxes = document.getElementsByName('sourceNMU_select[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>


<script type="text/javascript">
	document.getElementById("rcheck11").onclick = function checkForm(form) {
		var checked = [];
		var count = '<?php echo $countNMU; ?>';
		var i = 0;
		while (++i <= count) {
			if (document.getElementById("source" + i).checked && document.getElementById("area" + i).checked) {
				window.alert("Одновременный выбор по источнику и по н.п. недопустим");
				return false;
			}
			if ((document.getElementById("source" + i).checked) || (document.getElementById("area" + i).checked)) {
				checked.push(i);
			}
		}
		if (checked.length == 0) {
			window.alert("Не выбраны населенные пункты");
			return false;
		}

	};
</script>