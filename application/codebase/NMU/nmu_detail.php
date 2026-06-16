<?php
header('Cache-Control: no cache'); //no cache
session_cache_limiter('private_no_expire'); // works
session_start();
if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
date_default_timezone_set('Europe/Moscow');
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');
echo "<html><head><title>Отправка email</title><link rel=stylesheet href=../style.css></head></html>";
?>

<script language="JavaScript" type="text/JavaScript">
	function selectall(source) {
  checkboxes = document.getElementsByName('file[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>



<?php
$date = date('d-m-Y H:i');
include '../route.php';
include '../dbconn.php';
//date_default_timezone_set("UTC");

//SE $dateFormat = "d-m-Y H:m";
$dateFormat = "d-m-Y H:i";
$chk_dir = $_POST['chk_dir'];
$areaMOS = $_POST['areaMOS'];

if (!empty($_POST['detail'])) {
	$mtime = filemtime($f);

	$chk_dir = $_POST['chk_dir'];
	$id_report = $_POST['id_report'];

	$q = mysql_query("SELECT * FROM  `nmu2` WHERE id='$id_report'");
	$f = mysql_fetch_array($q);

	if ($f['level'] == "no") {
		$nmu_contacts = "nmu*%";
		$color = "black";
	} else {
		$nmu_contacts = "nmu%";
		$color = "red";
	}

	echo "\n";
	echo "<br><table align=center style= 'width: 800px;'>
<tr><th width='20%'>Номер НМУ</th>
<td width='80%' colspan=2>$f[number]</td>
</tr>

<tr><th width='20%'>Дата формирования</th>
<td width='80%' colspan=2>$f[date]</td>
</tr>

<tr><th width='20%'>Уровень НМУ</th>
<td width='80%' colspan=2>$f[level]</td>
</tr>

<tr><th width='20%'>Текст</th>
<td width='80%' colspan=2>$f[text]</td>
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
	$email = implode(", ", $email_arr);


	$quer_nmu = mysql_query("SELECT * FROM  `contacts` WHERE comment like '$nmu_contacts'");
	for ($w = 0; $w < mysql_num_rows($quer_nmu); $w++) {
		$fetch_nmu = mysql_fetch_array($quer_nmu);
		$email_nmu = $fetch_nmu['email'] . ";" . $email_nmu;
	}
	$eemail_nmu_arr = explode(";", $email_nmu);
	$eemail_nmu_arr = array_unique($eemail_nmu_arr);
	$eemail_nmu_arr = implode(", ", $eemail_nmu_arr);

	echo "</tr>
<tr><th width='20%'>Email получателей</th>
<td width='80%' colspan=2>$email <b>
<br>
<font color=$color>
$eemail_nmu_arr
</font>
</b></td>
</tr>";

	if ($f['level'] != "no") {
		echo "<tr><th width='20%'>В Н И М А Н И Е</th>
<td width='80%' colspan=2> Если зона влияния НМУ распространяется на побережье Таганрогского залива, то необходимо дополнительно оповестить 
«Черноморо-Азовский росприроднадзор» <b> cmu23@rpn.gov.ru </b>
</td>
</tr>";
	}
	echo "
</table>";
}
?>
<br>
<div align=center>
	<a class="btn-style2" href='nmu2.php'>Обратно в раздел НМУ new</a>