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
<td align="left" width="49,5%"><p style= "font-size: 17px;">Навтекс</p></td></tr>


</tbody></table>
<table align="center" width="88%" style= "padding:20;">
<tr><td align="center" style= "font-size: 16.5px;">
'.$title.'</td></tr>
</table>';

if($radio=="warning"){
$html = $html.'<br><br>
<div style= "font-size: 17,5px; font-family: Times; text-align: justify"> 
'.$commentRus.' <br><br><br>
'.$text_full.'
	</div>';
}
if($radio=="info"){
$html = $html.'<br><br>
<div style= "font-size: 17,5px; font-family: Times; text-align: justify"> 
'.$commentRus.' <br><br><br>
'.$text_full.'
	</div>';

}

/*
if($radio=="warning"){
$html = $html.'<br><br>
<div style= "font-size: 17,5px; font-family: Times; text-align: justify"> 
'.$commentRus.' <br><br><br>
ZCZC '.$type_number.'<br>
	'.$date_create.'<br>
	'.$org_number.'<br>
	'.$text_wrn_area.'<br>
	'.$text_wrn_main.'<br>
	NNNN
	</div>';
}
if($radio=="info"){
$html = $html.'<br><br>
<div style= "font-size: 17,5px; font-family: Times; text-align: justify"> 
'.$commentRus.' <br><br><br>
ZCZC '.$type_number.'<br>
	'.$date_create.' <br>
	'.$org_name.'<br>
	'.$org_number.'<br>
	'.$text_part1.'<br>
	'.$text_part2.'<br>
	'.$text_part3.'<br>
	NNNN
	</div>';

}
*/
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
