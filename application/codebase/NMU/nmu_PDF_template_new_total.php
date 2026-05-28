<?php
$html = '
<table width="100%" height="600">
<tbody><tr><td align="center" width="40,8%"><img src="../mpdf/logo.jpg" width="54" height="54"><br><br>
<p style= "font-size: 10px;">РОСГИДРОМЕТ </p>
<p style= "font-size: 12px;">Федеральное государственное <br>
бюджетное учреждение<br>
<b>«Северо-Кавказское управление<br>
по гидрометеорологии и мониторингу<br>
окружающей среды»</b><br>
(ФГБУ «Северо-Кавказское УГМС»)</p>
<p style= "font-size: 9px;">Ереванская ул., д. 1/7,  г. Ростов-на-Дону, 344025<br>
Тел. /факс (8 863)  251 48 09,  251 59 27<br>
Телеграфный адрес:  УГМС  <br>
E-mail: sk-gmс@yugmeteo.donpac.ru <br>
skugms@yugmeteo.donpac.ru<br>
ОГРН 1126193008523<br>
ИНН 6167110026   КПП 616701001<br> <p style= "font-size: 6px;">&nbsp;</p>
<font class="border_bottom">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$date.'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font> № <font class="border_bottom">&nbsp;&nbsp;&nbsp;'.$number_pdf.'&nbsp;&nbsp;&nbsp; </font><p style= "font-size: 7px;"> &nbsp; </p>
<p style= "font-size: 12px;">На №&nbsp;&nbsp;_____________&nbsp;от_______________</p>
</td>
<td width="9,6%"></td>
<td align="left" width="49,5%"><p style= "font-size: 17px;">'.$receiver_pdf.'</p></td></tr>


</tbody></table>
О представлении прогноза НМУ <br><br>
<table align="center" width="88%" style= "padding:20;">
<tr><td align="center" style= "font-size: 16.5px;">
'.$title_pdf.'</td></tr>
</table>
<div style= "font-size: 17,5px; font-family: Times; text-align: justify"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$text_pdf.'</div>
<br>
<div style= "font-size: 17,5px; font-family: Times; text-align: justify">Информация о НМУ предназначена следующим предприятиям:</div>
<table border="1" align="center" width="88%" style= "padding:15;" style= "font-size: 14px; font-family: Times; solid black;
  border-collapse: collapse; text-align: justify">
 <tr><td>Ближайший населённый пункт (район)</td> <td>Предприятие</td></tr>';
 
 
 $table_arr_string1 = explode(";;",$table_arr_string);	
sort($table_arr_string1);
$table_arr_string1 = array_unique($table_arr_string1);
			for ($s1=0; $s1<count($table_arr_string1); $s1++)
			{

			if($table_arr_string1[$s1]==""){
				unset($table_arr_string1[$s1]);
				sort($table_arr_string1);
			}
				$table_arr_string2 = explode("||",$table_arr_string1[$s1]);
			if($table_arr_string2[0]!=="" and $table_arr_string2[1]!==""){
					if($s1==13 or $s1==53 or $s1==93 or $s1==133 or $s1==173 or $s1==213 or $s1==253 or $s1==293 or $s1==333){
					
					$html = $html.'</table><br><br><br><br><br><br><br><br>
					<table border="1" align="center" width="88%" style= "padding:15;" style= "font-size: 14px; font-family: Times; solid black;
  border-collapse: collapse; text-align: justify">
					 <tr><td>Ближайший населённый пункт (район)</td> <td>Предприятие</td></tr>';
					
				}
$html = $html.'<tr>
<td >'.mb_convert_encoding($table_arr_string2[0], 'CP1251').'</td>
<td >'.mb_convert_encoding($table_arr_string2[1], 'CP1251').' '.mb_convert_encoding($table_arr_string2[2], 'CP1251').'</td></tr>';
	//echo "<tr><td colspan='2'><H4>$table_arr_string2[0]</H4></td><td colspan='2'><H4>$table_arr_string2[1] $table_arr_string2[2]</H4></td></tr>";
			}
			}
 
 /*
 $cont_arr = explode(";;",$source_string);
 sort($cont_arr);
for ($c=0; $c<count($cont_arr); $c++)
{
	$cont_arr_cell = explode("||",$cont_arr[$c]);
if($cont_arr_cell[0]!=""){
$html = $html.'<tr>
<td >'.mb_convert_encoding($cont_arr_cell[1], 'CP1251').'</td>
<td >'.mb_convert_encoding($cont_arr_cell[0], 'CP1251').'</td></tr>';
}
}
  */

$html = $html.'</table>

<br><br>
<table align="center" width="100%">
<tr><td width="75%" style= "font-size: 17,5px; font-family: Times; text-align: left">'.$signature_post_pdf.'</td>
<td style= "font-size: 17,5px; font-family: Times; text-align: right">'.$signature_name_pdf.'</td></tr></table>';
if ($editor_post_pdf!==""){
$html = $html.'
'.$editor_post_pdf.'	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$editor_name_pdf.'<br>     тел. для справок '.$telephone.' 
';
}
else {
$html = $html.'<br><br>
'.$editor_name_pdf.'<br>тел. для справок '.$telephone.' 
';
//<div class="author">'.$editor_name_pdf.'<br>тел. для справок '.$telephone.' </div>
}

/*
$html = '
<table align="center" width="88%" style= "padding:20;">
<tr><td width="14%"></td><td align="center" style= "font-size: 16.5px;">
<b>'.$title.'</b></td></tr>
</table>
<div style= "font-size: 17,5px; font-family: Times; text-align: justify"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$text.'</div>
<br><br><br><br><br>
<table align="center" width="100%">
<tr><td width="59,4%" style= "font-size: 17,5px; font-family: Times; text-align: justify">'.$signature_post.'</td>
<td style= "font-size: 17,5px; font-family: Times; text-align: right">'.$signature_name.'</td></tr></table>
';*/
?>
