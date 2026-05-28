<?php
header('Cache-Control: no cache'); //no cache
session_cache_limiter('private_no_expire'); // works
session_start();
if(!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /index.php");
		exit ( "Error, wrong way to file. <a href=\"/\">Go to main</a>." );
}
date_default_timezone_set("UTC");
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=style.css');
echo "<html><head><title>Удаление файлов</title><link rel=stylesheet href=style.css></head></html>";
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
$dateFormat='d-m-Y  H:i';
include 'route.php';
$area = $_POST['area'];
//$area=$area."MOS/";

if (isset($_POST['del_files'])) {
$count_files=count(glob($area."*.{rtf,pdf}", GLOB_BRACE));
echo "<p><H2 align=center>Раздел /$area содержит $count_files файл(ов)</H2></p> <br>";


echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='' method=POST>";

echo "<table align='center' style= 'width: 70%; align: left; color: white; font-size: 8pt; padding: 2px;'><br><H5>
<caption>Список файлов $area</caption></H5><p>
<tr><td style= 'background: SteelBlue; width: 60%; height: 10px;'>Имя файла</p></td><td style= 'background: SteelBlue; height: 10px;'>Дата создания/редактирования</td><td style= 'background: SteelBlue; height: 10px;'>Размер</td></tr>";
//echo $dir.$area;

echo "<tr><td colspan='3' style= 'background: #5D6D7E;'><label><input type='checkbox' checked='checked' onClick='selectall(this)'/><b>ОТМЕТИТЬ ВСЕ </b></label></td></tr>"; 

$f = preg_grep('~\.(rtf|pdf)$~', scandir($area));; 
          
                foreach ($f as $file)
                {
						if(($file!=".") and ($file!="..")){
						$id_array=explode("_", $file);
						$id=end($id_array);
						$id=explode(".",$id);
						$id=$id[0];
						$fl=$area."/".$file;
						$size_mb=intval(filesize($fl)/1024);
						$grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'><label><input type='checkbox' 
						checked='checked' name='file[]' value='$file'>".$file."</td>
						<td style= 'background: #5D6D7E; height: 10px;'><i> ".date($dateFormat, filemtime($fl))."</td>
						<td style= 'background: #5D6D7E; height: 10px;'>".$size_mb." КБ</td></tr>";
                      //  $grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'><label><input type='checkbox' checked='checked' name='id[]' value=".$id.">".$file."</td><td style= 'background: #5D6D7E; height: 10px;'><i> ".date($dateFormat, filemtime($fl))."</td><td style= 'background: #5D6D7E; height: 10px;'>".$size_mb." КБ</td></tr>";

                }
				}

		  
				/*
				foreach ($f as $file)
                {
						if(($file!=".") and ($file!="..")){
						$id_array=explode("_", $file);
						$id=end($id_array);
						$id=explode(".",$id);
						$id=$id[0];
						$fl=$dir.$area.$file;
						$size_mb=intval(filesize($fl)/1024);
                        $grupa .= "<tr><td style= 'background: #5D6D7E; height: 10px;'>".$file."</td><td style= 'background: #5D6D7E; height: 10px;'><i> ".date('d-m-Y  H:i', filemtime($fl))."</td><td style= 'background: #5D6D7E; height: 10px;'>".$size_mb." КБ</td></tr>";

                }
				}
*/
$grupa .= "</td></tr></select>";
echo $grupa;
echo "</table>";

echo "<br><br><input type='hidden' name='area' value=".$area." />
<a align=center class='btn-style4' href='/warning.php'>Назад</a><input align=center type='Submit' class='btn-style2' name='delite_files' value='Удалить'></form>";
}

if (isset($_POST['delite_files'])) {
		$file = $_POST['file'];
	for ($c=0; $c<count($file); $c++){
		
		
	$f = $area.$file[$c]; 

						$files=$files.$file[$c]."; ";
						unlink($f);
						
	}
				include 'dbconn.php';	
				$login_user=$_SESSION['login'];
				$ip = $_SERVER['REMOTE_ADDR'];
				$data_log=date('Y-m-d-H-i-s');
				$res_text="Под учетной записью ".$login_user." в каталоге ".$area." <br> выполнено удаление файлов ".$files;
				$result_log="INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
				mysql_query($result_log);
				
							echo "<meta http-equiv='refresh' content='4;URL=informations.php'><H1 align='center'>Файлы $files удалены</H1>";


}

?>