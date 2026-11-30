<?php
require_once __DIR__ . "/../../common/bootstrap.php";

if (!isset($_SESSION['login']) or !isset($_SESSION['id'])) {
	header("Location: /common/pages/login.php");
	exit("Error, wrong way to file. <a href=\"/\">Go to main</a>.");
}
useAppTimezone('utc');
header('Content-type: text/html; charset=utf-8; link rel=stylesheet href=/data/static/styles/style.css');
echo "<html><head><title>ssi</title><link rel=stylesheet href=/data/static/styles/style.css></head></html>";
?>


<?php
require_once __DIR__ . "/../../common/paths.php";
echo "<p><H2 align=center>Выберите раздел по которому будет осуществлена рассылка</H2></p> <br>";


echo "<form style= 'font-size: 11px;
border-radius: 0px;
text-align: center; padding-left: 5%; padding-right: 5%;' action='/bulletins/pages/send_warning_mail.php' method=POST>";
echo "<table class='btn-style5' align=center style= 'alignment: center; 
	float: center;
	width: 400px;
font-size: 11px;
padding-left: 0.1%; padding-right: 0.4%;
border-radius: 0px;
border-spacing: 0;
text-align: center;'><caption>Разделы с файлами для рассылок<tr></tr></caption>";

echo "<label><tr><td><H3><label><input type='radio' name='chk_dir' value='UFO'>ЮФО</H3>";
$count_files = count(glob($dir . 'UFO' . "/*.pdf"));
echo "Количество файлов в каталоге /public/UFO: <b>" . $count_files . "</b>";
echo "</td></tr></label>
<tr><td><H3><label><input type='radio' name='chk_dir' value='SKFO'>СКФО </H3></label>";
$count_files = count(glob($dir . 'SKFO' . "/*.pdf"));
echo "Количество файлов в каталоге /public/SKFO: <b>" . $count_files . "</b>";
echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_dir' value='RO'>РО </H3></label>";
$count_files = count(glob($dir . 'RO' . "/*.pdf"));
echo "Количество файлов в каталоге /public/RO: <b>" . $count_files . "</b>";
echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_dir' value='CHR'>ЧР </H3></label>";
$count_files = count(glob($dir . 'CHR' . "/*.pdf"));
echo "Количество файлов в каталоге /public/CHR: <b>" . $count_files . "</b>";
echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_dir' value='ING'>Ингушетия</H3></label>";
$count_files = count(glob($dir . 'ING' . "/*.pdf"));
echo "Количество файлов в каталоге /public/ING: <b>" . $count_files . "</b>";
echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_dir' value='KALM'>Калмыкия</H3></label>";
$count_files = count(glob($dir . 'KALM' . "/*.pdf"));
echo "Количество файлов в каталоге /public/KALM: <b>" . $count_files . "</b>";
echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_dir' value='ZPR'>Запорожье</H3></label>";
$count_files = count(glob($dir . 'ZPR' . "/*.pdf"));
echo "Количество файлов в каталоге /public/ZPR: <b>" . $count_files . "</b>";
echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_dir' value='HRS'>Херсон</H3></label>";
$count_files = count(glob($dir . 'HRS' . "/*.pdf"));
echo "Количество файлов в каталоге /public/HRS: <b>" . $count_files . "</b>";
echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_dir' value='MOS'>МОС </H3></label>";
$count_files = count(glob($dir . 'MOS' . "/*.pdf"));
echo "Количество файлов в каталоге /public/MOS: <b>" . $count_files . "</b>";
echo "</td></tr>
<tr><td><H3><label><input type='radio' name='chk_dir' value='RSO'>РСО </H3></label>";
$count_files = count(glob($dir . 'RSO' . "/*.pdf"));
echo "Количество файлов в каталоге /public/RSO: <b>" . $count_files . "</b>";

echo "</td></tr></select>";

echo "</table>";

echo "<br><br><a align=center class='btn-style4' href='/bulletins/pages/warning.php'>Назад</a><input align=center type='Submit' class='btn-style2' name='mail_edit' value='Далее'></form>";

?>


