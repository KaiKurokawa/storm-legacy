<?php
session_start();
if(!isset($_SESSION['login'])){
	header("Location: /index.php");
		exit ( "Error, wrong way to file. <a href=\"/\">Go to main</a>." );
}
date_default_timezone_set("UTC");
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=nmu_style.css');
echo "<html><head><title>Добавление нового контакта для оповещений</title><link rel=stylesheet href=nmu_style.css></head></html>";
include '../dbconn.php';

if(empty($_POST['add_contact']) and empty($_POST['edit']) and empty($_POST['edit_contact'])){



echo "<form action='' method=POST>";
echo "<table>";
echo "<caption><tr><th>Наименование источника</th><th>Комментарий</th><th>Расположение</th><th>Предприятие</th></tr></caption>";
echo "<tr><p><H3><td><textarea name='name' cols='26' rows='8'></textarea></td></H3></p>";
echo "<p><H3><td><textarea name='comment' cols='14' rows='8'></textarea></td></H3></p>";

///////////////////////////////////////////////////////////////////////////////////
echo "<td style='text-align: left;'>";
   
                $q = mysql_query("SELECT * FROM  `nmu_area_new` ORDER BY `name` desc");
                $result = mysql_fetch_array($q);
				
				 
                do
                {
	
                   $grupa .= "<label><input type='radio' name='area' value=".$result['id_nmu_area'].">".$result['name']."<br> </label>";
					
                }
                while($result = mysql_fetch_array($q));
$grupa .= "</select>";
echo $grupa;
echo "</td>";
/////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////
echo "<td style='text-align: left;'>";
   
                $q2 = mysql_query("SELECT * FROM  `nmu_contacts_new` ORDER BY `name` desc");
                $result2 = mysql_fetch_array($q2);
				
				 
                do
                {
	
                   $grupa2 .= "<label><input type='radio' name='contacts' value=".$result2['id_nmu_contacts'].">".$result2['name']."<br> </label>";
					
                }
                while($result2 = mysql_fetch_array($q2));
$grupa2 .= "</select>";
echo $grupa2;
echo "</td>";
/////////////////////////////////////////////////////////////
echo "</tr>";

	echo "</tr></table>";
echo "<br><p align='center'><input type='submit' class='btn-style2' name='add_contact' value='Сохранить'></p></form>";
}  

if(empty($_POST['add_contact']) and !empty($_POST['edit'])){
	$id_edit=$_POST['id_edit'];
	$result="SELECT * FROM `nmu_source` WHERE `id_nmu_source`='$id_edit'";
	$res = mysql_query($result);
	$f = mysql_fetch_array($res);
	$name = strip_tags($f[name]);

echo "<form action='' method=POST>";
echo "<table>";
echo "<caption><tr><th>Наименование <br> организации</th><th>Комментарий</th><th>Расположение</th><th>Предприятие</th></tr></caption>";

echo "<tr><input type='hidden' name='id_edit' value=".$f[id_nmu_source]." /><p><H3><td><textarea name='name' cols='30' rows='8'>".$name."</textarea></td></H3></p>";
echo "<p><H3><td><textarea name='comment' cols='15' rows='8'>".$f[comment]."</textarea></td></H3></p>";


///////////////////////////////////////////////////////
echo "<td style='text-align: left;'>";
   
                $q = mysql_query("SELECT * FROM  `nmu_area_new` ORDER BY `name` desc");
                $result = mysql_fetch_array($q);
				
				 
                do
                {
					$serch = strpos($f['id_nmu_area'], ",");
					if ($serch==true){
			$area_array=explode(",",$f['id_nmu_area']);
			for ($x=0; $x<count($area_array); $x++){
						
					if($result['id_nmu_area']==$area_array[$x]) {
						$checkedA="checked='checked'";
					}
					if($result['id_nmu_area']!==$area_array[$x]) {
						$checkedA="";
					}
			}
					}
				else{
					if($result['id_nmu_area']==$f['id_nmu_area']) {
						$checked="checked='checked'";
					}
					if($result['id_nmu_area']!==$f['id_nmu_area']) {
						$checked="";
					}
				}
			
                   $grupa .= "<label><input type='radio' $checked $checkedA name='area' value=".$result['id_nmu_area'].">".$result['name']."<br> </label>";
					
                }
                while($result = mysql_fetch_array($q));
$grupa .= "</select>";
echo $grupa;
echo "</td>";

///////////////////////////////////////////////////////
echo "<td style='text-align: left;'>";
   
                $q = mysql_query("SELECT * FROM  `nmu_contacts_new` ORDER BY `name` desc");
                $result = mysql_fetch_array($q);
				
				 
                do
                {
					$serch = strpos($f['id_nmu_contacts'], ",");
					if ($serch==true){
			$area_array=explode(",",$f['id_nmu_contacts']);
			for ($x=0; $x<count($area_array); $x++){
						
					if($result['id_nmu_contacts']==$area_array[$x]) {
						$checkedA="checked='checked'";
					}
					if($result['id_nmu_contacts']!==$area_array[$x]) {
						$checkedA="";
					}
			}
					}
				else{
					if($result['id_nmu_contacts']==$f['id_nmu_contacts']) {
						$checked="checked='checked'";
					}
					if($result['id_nmu_contacts']!==$f['id_nmu_contacts']) {
						$checked="";
					}
				}
			
                   $grupa2 .= "<label><input type='radio' $checked $checkedA name='contacts' value=".$result['id_nmu_contacts'].">".$result['name']."<br> </label>";
					
                }
                while($result = mysql_fetch_array($q));
$grupa2 .= "</select>";
echo $grupa2;
echo "</td>";

////////////////////////////////////////////////////////
echo "</tr></table>";
	echo "<p><H2><b>Перед сохранением проверьте корректность заполненных полей</b></H2></p>";
echo "<br><p align='left'><input type='submit' class='btn-style2' name='edit_contact' value='Сохранить'></p></form>";
}  


if(!empty($_POST['add_contact'])){
setlocale(LC_ALL, 'utf-8');

	$name=$_POST['name'];
	$name = nl2br($name);
	$comment=$_POST['comment'];
	$area=$_POST['area'];
	$contacts=$_POST['contacts'];



$result="INSERT INTO  `nmu_source` ( name, comment, id_nmu_area, id_nmu_contacts) VALUES ('$name',  '$comment',  '$area', '$contacts')";
$res = mysql_query($result);
echo "<meta http-equiv='refresh' content='2;URL=nmu_source_list_new.php'><p align='center'><H2>Запись внесена в БД<p>&nbsp;</H2></p>";

}

if(!empty($_POST['edit_contact'])){
setlocale(LC_ALL, 'utf-8');
	$id=$_POST['id_edit'];
	$name=$_POST['name'];
	$name = nl2br($name);
	$comment=$_POST['comment'];
	$area=$_POST['area'];
	$contacts=$_POST['contacts'];
	


$result="UPDATE `nmu_source` SET `name`='$name', `comment`='$comment', `id_nmu_contacts`='$contacts', `id_nmu_area`='$area' WHERE `id_nmu_source` ='$id'";
$res = mysql_query($result);
echo "<meta http-equiv='refresh' content='2;URL=nmu_source_list_new.php'><p align='center'><H2>Запись обновлена в БД<p>&nbsp;</H2></p>";

}
?>

</div>
