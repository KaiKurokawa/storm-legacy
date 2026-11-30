<?php
require_once __DIR__ . "/../../common/bootstrap.php";
useAppTimezone('local');

require_once __DIR__ . "/../../common/legacy_database.php";
$date_now = date('Y-m-d H:i');
$date_ = date('Y-m-d');
echo $date_now;
$q = mysql_query("SELECT * FROM `warning_active` WHERE `date_end` < '" . $date_now . "' ORDER BY date_end desc");

$sf = mysql_fetch_array($q);
echo $sf['date_end'] . "<br>";

if (mysql_num_rows($q) > 0) {
	$rows = mysql_num_rows($q);

	echo $rows;
	$fields = mysql_num_fields($q);

	for ($c = 0; $c < mysql_num_rows($q); $c++) {
		$q2 = mysql_query("SELECT * FROM  `warning_active` WHERE `date_end`< '" . $date_now . "' ORDER BY date_end desc");
		$sf = mysql_fetch_array($q2);
		$id = $sf['id'];
		echo "<br>" . $id;
		$z = mysql_query("INSERT INTO warning_arhcive SELECT * FROM warning_active WHERE id = '" . $id . "' ORDER BY date_end desc");
		mysql_query($z);
		$z2 = mysql_query("DELETE FROM `warning_active` WHERE `id` = '" . $id . "'");
		mysql_query($z2);
	}

	include __DIR__ . "/update_warning_buffer.php";
}
