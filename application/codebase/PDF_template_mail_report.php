<?php
$html = '
<table width="100%" height="600">
<tbody>
<tr><td>Таблица сформированных писем</td></tr>
<tr><td>Получатель</td>
<td>Время формирования рассылки</td>
<td>Отправленный файл</td>
<td>Телефон</td>
<td>Email</td></tr>
</tbody>
</table>';


//$html = '<table width="100%" height="600"><tbody><tr><td align="center" width="40,8%"></td></tr><td style= "font-size: 17,5px; font-family: Times; text-align: right">fgggggggffffffff</td></tr></table>';




			


$mpdf->SetFooter(date("d.m.Y") . '|{PAGENO}/{nb}|' . $pdf_header . '');
	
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
