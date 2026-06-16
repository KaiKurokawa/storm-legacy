<?php
include '../dbconn.php';
date_default_timezone_set("Europe/Moscow");
$date_now = date('Y-m-d');
$query_allSource = mysql_query("SELECT * FROM `nmu_source`");
$count_source_all = mysql_num_rows($query_allSource);
$date_now_like = $date_now . "%";

/////////////////проверка пропущенных предприятий и источников
$source_notUse = 0;
$query_table = mysql_query("SELECT * FROM `nmu2` WHERE `date` LIKE '$date_now_like' and `deleted`='0' ORDER BY `number`");
//$query_table = mysql_query("SELECT * FROM `nmu2` WHERE `date` LIKE '2021-09-27%' and `deleted`='0' and `id`=773 ORDER BY `number`");
if (mysql_num_rows($query_table) > 0) {
	$contacts_id = "";
	for ($c = 0; $c < mysql_num_rows($query_table); $c++) {
		$f_result = mysql_fetch_array($query_table);
		$contacts_id = $f_result['contacts_id'] . $contacts_id;
	}
	$cont_arr = explode(";;", $contacts_id);
	array_pop($cont_arr);
	$query_source = mysql_query("SELECT * FROM `nmu_source`");
	for ($t = 0; $t < mysql_num_rows($query_source); $t++) {
		$f_result_sorce = mysql_fetch_array($query_source);
		$search = "0";
		for ($s = 0; $s < count($cont_arr); $s++) {
			$sub_arr = explode("||", $cont_arr[$s]);
			if (($f_result_sorce['name'] == $sub_arr[1]) and ($f_result_sorce['id_nmu_contacts'] == $sub_arr[2]) and ($f_result_sorce['id_nmu_area'] == $sub_arr[3])) {
				$search = "1";
				//break;
			}
		}
		if ($search == "0") {
			$source_notUse_arr[$source_notUse] = $f_result_sorce['name'] . "||" . $f_result_sorce['id_nmu_contacts'];
			$source_notUse = $source_notUse + 1;
			//echo "не найден - ".$f_result_sorce['name']."<br>";
		}
	}
	//echo "<br>".$source_notUse."<br>";
}
