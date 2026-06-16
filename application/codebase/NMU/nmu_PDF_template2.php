<?php
$html = '
<table width="100%" height="600">
<tbody><tr><td align="center" colspan="3"><img src="../mpdf/logo.jpg" width="54" height="54"><br>
<p style= "font-size: 10px;">����������� </p>
<p style= "font-size: 12px;">����������� ��������������� ��������� ����������<br>
<b>�������-���������� ���������� �� ����������������� � ����������� ���������� ������</b></p>
<p style= "font-size: 11px;">
(���� �������-���������� ���ѻ)</p>
<p style= "font-size: 10px;">���������� ��., �. 1/7,  �. ������-��-����, 344025 ���. /���� (8 863)  251 48 09,  251 59 27<br>
����������� �����:  ����  E-mail: sk-gm�@yugmeteo.donpac.ru; skugms@yugmeteo.donpac.ru<br>
���� 1126193008523 ��� 6167110026   ��� 616701001</p>
</td></tr>
<tr><td>
<font class="border_bottom">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $date . '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font> � <font class="border_bottom">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </font><p style= "font-size: 7px;"> &nbsp; </p>
<p style= "font-size: 12px;">�� �&nbsp;&nbsp;_____________&nbsp;��_______________</p>
</td>
<td width="9,6%"></td>
<td align="left" width="49,5%"><p style= "font-size: 17px;"><br>' . $receiver_pdf . '</p></td></tr>


</tbody></table>
<br><br>
<table align="center" width="88%" style= "padding:20;">
<tr><td align="center" style= "font-size: 16.5px;">
' . $title_pdf . '</td></tr>
</table>
<div style= "font-size: 17,5px; font-family: Times; text-align: justify"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $text_pdf . '</div>
<br><br><br>
<table align="center" width="100%">
<tr><td width="75%" style= "font-size: 17,5px; font-family: Times; text-align: left">' . $signature_post_pdf . '</td>
<td style= "font-size: 17,5px; font-family: Times; text-align: right">' . $signature_name_pdf . '</td></tr></table>';
if ($editor_post_pdf !== "") {
    $html = $html . '<br><br>
<div class="author">' . $editor_post_pdf . '	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $editor_name_pdf . '<br>     ���. ��� ������� ' . $telephone . ' </div>
';
} else {
    $html = $html . '<br><br>
<div class="author">' . $editor_name_pdf . '<br>���. ��� ������� ' . $telephone . ' </div>
';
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
