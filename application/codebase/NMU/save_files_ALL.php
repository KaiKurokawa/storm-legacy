<?php
session_start();
if(!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
		exit ( "Error, wrong way to file. <a href=\"/\">Go to main</a>." );
}
date_default_timezone_set("UTC");
//header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');


if(isset($_POST['filename'])) {
$file_name = $_POST['filename'];
//$file_name=$myrow['file'];
  header("Content-Length: ".filesize($file_name));
  header("Content-Disposition: attachment; filename=".$file_name); 
  header("Content-Type: application/x-force-download; name=\"".$file_name."\"");
 readfile($file_name);
}
if(isset($_POST['filenameMos'])) {
$file_nameMos = $_POST['filenameMos'];
//$file_name=$myrow['file'];
  header("Content-Length: ".filesize($file_nameMos));
  header("Content-Disposition: attachment; filename=".$file_nameMos); 
  header("Content-Type: application/x-force-download; name=\"".$file_nameMos."\"");
 readfile($file_nameMos);
}
echo "<html><head><title>Сохранение файлов на локальный ПК</title><link rel=stylesheet href=style.css></head></html>";
?>


<?php
$dateFormat='d-m-Y  H:i';
include 'route.php';
include 'dbconn.php';
$area=$_POST['area'];
$areaMOS=$_POST['areaMOS'];

if (isset($_POST['del_files'])) {
$count_files=count(glob($area."/*"));
$count_filesMOS=count(glob($areaMOS."*"));

echo "<H2 align=center>Раздел $area содержит $count_files файла(ов)</H2>";


echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='' method=POST>";

echo "<table align='center' style= 'width: 70%; align: left; color: white; font-size: 8pt; padding: 2px;'><H5>
<caption>Список файлов $area</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 20%; height: 10px;'>Имя файла</p></td>
<td style= 'background: SteelBlue; width: 30%; height: 10px;'>Имя получателя</p></td>
<td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px;'>Размер</td>
<td style= 'background: SteelBlue; height: 45px;'>Комментарий</td>
<td style= 'background: SteelBlue; height: 20px;'></td></tr>";

$f = scandir($area); 
                foreach ($f as $file)
                {
						if(($file!=".") and ($file!="..")){
						$id_array=explode("_", $file);
						$id=end($id_array);
						$id=explode(".",$id);
						$id=$id[0];
						
						$query1 = mysql_query("SELECT * FROM  `contacts` where `id`='$id'");
						$result1 = mysql_fetch_array($query1);
						$name_reciver=$result1['name'];
						$comment=$result1['comment'];
						$fl=$area."/".$file;
						$size_mb=intval(filesize($fl)/1024);
                        $grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'>".$file."</td>
						<td style= 'background: #5D6D7E; height: 10px;'>".$name_reciver."</td>
						<td style= 'background: #5D6D7E; height: 10px;'><i> ".date($dateFormat, filemtime($fl))."</td>
						<td style= 'background: #5D6D7E; height: 10px;'>".$size_mb." КБ</td>
						<td style= 'background: #5D6D7E; height: 10px;'>".$comment."</td>
						<td style= 'background: #5D6D7E; height: 10px;'>
						<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='savefile_function.php' method=POST><input align=center type='Submit' class='btn-style2' name='download' value='Скачать'>
<input type='hidden' name='filename' value=".$area.'/'.$file." /></form>
						</td></tr>";

                }
				}

$grupa .= "</td></tr></select>";
echo $grupa;
echo "</table>";


///////////////////////////////////////////////////////////////////////////////////////////////////////////////
if (!isset($_POST['info'])) {
echo "<br><br><br><br><H2 align=center>Раздел MOS содержит $count_filesMOS файла(ов)</H2>";


echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='' method=POST>";

echo "<table align='center' style= 'width: 70%; align: left; color: white; font-size: 8pt; padding: 2px;'><H5>
<caption>Список файлов $areaMOS</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 25%; height: 10px;'>Имя файла</p></td>
<td style= 'background: SteelBlue; width: 38%; height: 10px;'>Имя получателя</p></td>
<td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px;'>Размер</td><td style= 'background: SteelBlue; height: 20px;'></td></tr>";

$fMos = scandir($areaMOS); 
                foreach ($fMos as $fileMos)
                {
						if(($fileMos!=".") and ($fileMos!="..")){
						$id_array=explode("_", $fileMos);
						$id=end($id_array);
						$id=explode(".",$id);
						$id=$id[0];
						
						$query1 = mysql_query("SELECT * FROM  `contacts` where `id`='$id'");
						$result1 = mysql_fetch_array($query1);
						$name_reciver=$result1['name'];
						
						$flMos=$areaMOS."/".$fileMos;
						$size_mb=intval(filesize($flMos)/1024);
                        $grupaMos .= "<tr><td style= 'background: #5D6D7E; height: 10px;'>".$fileMos."</td>
						<td style= 'background: #5D6D7E; height: 10px;'>".$name_reciver."</td>
						<td style= 'background: #5D6D7E; height: 10px;'>
                        <i> ".date($dateFormat, filemtime($flMos))."</td>
						<td style= 'background: #5D6D7E; height: 10px;'>".$size_mb." КБ</td>
						<td style= 'background: #5D6D7E; height: 10px;'>
						<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='savefile_function.php' method=POST>
<input align=center type='Submit' class='btn-style2' name='download' value='Скачать'>
<input type='hidden' name='filenameMos' value=".$areaMOS.$fileMos." /></form>
						</td></tr>";
                }
				}

$grupaMos .= "</td></tr></select>";
echo $grupaMos;
echo "</table>";
}
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////






echo "<br><br><a align=center class='btn-style4' href='/warning.php'>Опасные явления</a> &#8195;&#8195;&#8195;&#8195;&#8195;&#8195; <a align=center class='btn-style4' href='/informations.php'>Донесения</a>";

}



?>


