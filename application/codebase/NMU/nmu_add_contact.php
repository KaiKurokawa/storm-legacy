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
echo "<caption><tr><th>Наименование <br> организации</th><th>Комментарий</th><th>Электронная <br> почта</th><th>Зона <br> оповещения</th><th>Шаблон</th></tr></caption>";
echo "<tr><p><H3><td><textarea name='name' cols='26' rows='8'></textarea></td></H3></p>";
echo "<p><H3><td><textarea name='phone' cols='10' rows='8'></textarea></td></H3></p>";
echo "<p><H3><td><textarea name='email' cols='20' rows='8'></textarea></td></H3></p>";
///////////////////////////////////////////////////////////////////////////////////
echo "<td>";
   
                $q = mysql_query("SELECT * FROM  `nmu_area` ORDER BY `name` desc");
                $result = mysql_fetch_array($q);
				
				 
                do
                {
	
                   $grupa .= "<label><input type='checkbox' name='area[]' value=".$result['id_nmu_area'].">".$result['name']."<br> </label>";
					
                }
                while($result = mysql_fetch_array($q));
$grupa .= "</select>";
echo $grupa;
echo "</td>";
/////////////////////////////////////////////////////////////
echo "<td><label><input type='radio' name='template' value='Территория'>На территории</label><br><label>	<input type='radio' name='template' value='Источник'>Для источника</label></td></tr>";

	echo "</tr></table>";
echo "<br><p align='center'><input type='submit' class='btn-style2' name='add_contact' value='Сохранить'></p></form>";
}  

if(empty($_POST['add_contact']) and !empty($_POST['edit'])){
	$id_edit=$_POST['id_edit'];
	$result="SELECT * FROM `nmu_contacts` WHERE `id_nmu_contacts`='$id_edit'";
	$res = mysql_query($result);
	$f = mysql_fetch_array($res);
	$name = strip_tags($f[name]);
	echo "<p><H2><b>Перед сохранением проверьте корректность заполненных полей 'Зона оповещения' и 'Шаблон документа'</b></H2></p>";
echo "<form action='' method=POST>";
echo "<table>";
echo "<caption><tr><th>Наименование <br> организации</th><th>Комментарий</th><th>Электронная <br> почта</th><th>Зона <br> оповещения</th><th>Шаблон документа</th></tr></caption>";

echo "<tr><input type='hidden' name='id_edit' value=".$f[id_nmu_contacts]." /><p><H3><td><textarea name='name' cols='30' rows='8'>".$name."</textarea></td></H3></p>";
echo "<p><H3><td><textarea name='phone' cols='15' rows='8'>".$f[phone]."</textarea></td></H3></p>";
echo "<p><H3><td><textarea name='email' cols='30' rows='8'>".$f[email]."</textarea></td></H3></p>";

///////////////////////////////////////////////////////
echo "<td>";
   
                $q = mysql_query("SELECT * FROM  `nmu_area` ORDER BY `name` desc");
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
			
                   $grupa .= "<label><input type='checkbox' $checked $checkedA name='area[]' value=".$result['id_nmu_area'].">".$result['name']."<br> </label>";
					
                }
                while($result = mysql_fetch_array($q));
$grupa .= "</select>";
echo $grupa;
echo "</td>";

if($f['template']=="Территория"){
echo "<td><label><input type='radio' checked name='template' value='Территория'>На территории</label>
<br><label>	<input type='radio' name='template' value='Источник'>Для источника</label></td></tr>";
}
if($f['template']=="Источник"){
echo "<td><label><input type='radio' name='template' value='Территория'>На территории</label>
<br><label>	<input type='radio' checked name='template' value='Источник'>Для источника</label></td></tr>";
}

////////////////////////////////////////////////////////
echo "</tr></table>";
echo "<br><p align='left'><input type='submit' class='btn-style2' name='edit_contact' value='Сохранить'></p></form>";
}  


if(!empty($_POST['add_contact'])){
setlocale(LC_ALL, 'utf-8');

	$name=$_POST['name'];
	$name = nl2br($name);
	$phone=$_POST['phone'];
	$email=nl2br($_POST['email']);
	$area=$_POST['area'];
	$template=$_POST['template'];
	$area_str="";
	$area_str = implode(",", $area);


$result="INSERT INTO  `nmu_contacts` ( name, phone, email, id_nmu_area, template) VALUES ('$name',  '$phone',  '$email', '$area_str', '$template')";
$res = mysql_query($result);
echo "<meta http-equiv='close' content='2;URL=nmu_contact_list.php'><p align='center'><H2>Запись внесена в БД<p>&nbsp;</H2></p>";
?>
<button type="button" class="btn-style2"
        onclick="window.open('', '_self', ''); window.close();">Закрыть</button>
<?php
}

if(!empty($_POST['edit_contact'])){
setlocale(LC_ALL, 'utf-8');
	$id=$_POST['id_edit'];
	$name=$_POST['name'];
	$name = nl2br($name);
	$phone=$_POST['phone'];
	$email=nl2br($_POST['email']);
	$area=$_POST['area'];
	$area_str="";
	$count = count($area);
	$template=$_POST['template'];
	

$area_str = implode(",", $area);


$result="UPDATE `nmu_contacts` SET `name`='$name', `phone`='$phone', `email`='$email', `id_nmu_area`='$area_str', `template`='$template' WHERE `id_nmu_contacts` ='$id'";
$res = mysql_query($result);
echo "<meta http-equiv='refresh' content='2;URL=nmu_contact_list.php'><p align='center'><H2>Запись обновлена в БД<p>&nbsp;</H2></p>";

}
?>

</div>
