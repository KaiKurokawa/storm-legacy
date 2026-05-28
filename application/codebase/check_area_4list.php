<?php
header('Cache-Control: no cache'); //no cache
session_cache_limiter('private_no_expire'); // works
//session_cache_limiter('public'); // works too
session_start();
if(!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
		exit ( "Error, wrong way to file. <a href=\"/\">Go to main</a>." );
}
date_default_timezone_set("UTC");
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');
echo "<html><head><title>Выбор группы контактов для формирования документов оповещения</title><link rel=stylesheet href=style.css></head></html>";
?>

<script language="JavaScript" type="text/JavaScript">
function selectall(source) {
  checkboxes = document.getElementsByName('area[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
</script>

<?php
include 'dbconn.php';
echo "<p><H2 align=center>Выберете разделы контактов для оповещения</H2></p> <br>";


echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='report_4list.php' method=POST>";
echo "<table class='btn-style5' align=center style= 'alignment: center; 
	float: center;
	width: 250px;
font-size: 11px;
padding-left: 0.1%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
text-align: center;'><caption>Зоны оповещения<tr></tr></caption>";
   
                $q = mysql_query("SELECT DISTINCT `area` FROM  `contacts` WHERE `area`<>'MOS' ORDER BY `area` desc");
                $result = mysql_fetch_array($q);
				
				echo "<tr><td><label><input type='checkbox' onClick='selectall(this)'/><b>ОТМЕТИТЬ ВСЕ</b></label></td></tr>";  
                do
                {
					if($_POST['area']==$result['area']) {
						$checked="checked='checked'";
					}
					if($_POST['area']!==$result['area']) {
						$checked="";
					}
                   $grupa .= "<tr><td><label><input type='checkbox' $checked name='area[]' value=".$result['area'].">".$result['area']." </td></tr></label>";
					
                }
                while($result = mysql_fetch_array($q));
$grupa .= "</td></tr></select>";
echo $grupa;
echo "</table>";
$info=$_POST['info'];
echo "<input type='hidden' name='area_send' value=".$_POST['area']." /><input type='hidden' name='info' value='$info' /><input type='hidden' name='id_report' value=".$_POST['id_report']." />

<br><br><input align=center type='Submit' class='btn-style2' name='report' value='Далее'></form>";


?>

