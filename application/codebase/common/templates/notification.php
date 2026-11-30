<?php
require_once __DIR__ . "/../bootstrap.php";
$len_d = strlen($date);
$count_d = 12 - $len_d;
$len_n = strlen($number_pdf);
$count_n = 14 - $len_n;
$html = '
<table width="100%" height="600">
<tbody><tr><td align="center" width="40,8%"><img src="' . appConfig('paths', 'root') . '/common/libraries/mpdf/logo.jpg" width="54" height="54"><br><br>
<p style= "font-size: 10px;">����������� </p>
<p style= "font-size: 12px;">����������� ��������������� <br>
��������� ����������<br>
<b>�������-���������� ����������<br>
�� ����������������� � �����������<br>
���������� ������</b><br>
(���� �������-���������� ���ѻ)</p>
<p style= "font-size: 9px;">���������� ��., �. 1/7,  �. ������-��-����, 344025<br>
���. /���� (8 863)  251 48 09,  251 59 27<br>
����������� �����:  ����  <br>
E-mail: sk-gm�@yugmeteo.donpac.ru <br>
skugms@yugmeteo.donpac.ru<br>
���� 1126193008523<br>
��� 6167110026   ��� 616701001<br> <p style= "font-size: 6px;">&nbsp;</p>
<font class="border_bottom">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $date;
for ($ui = 1; $ui <= $count_d; $ui++) {
    $html = $html . '&nbsp;';
}
$html = $html . '
</font> <font style= "font-size: 12px;"> � </font><font class="border_bottom">&nbsp;&nbsp;&nbsp;' . $number_pdf;

for ($ui = 1; $ui <= $count_n; $ui++) {
    $html = $html . '&nbsp;';
}
$html = $html . '
</font><p style= "font-size: 7px;"> &nbsp; </p>

<p style= "font-size: 12px;">�� �&nbsp;&nbsp;_____________&nbsp;��_______________</p>
</td>
<td width="9,6%"></td>
<td align="left" width="49,5%"><p style= "font-size: 17px;">' . $receiver_pdf . '</p></td></tr>


</tbody></table>
<br>
<table align="center" width="88%" style= "padding:20;">
<tr><td width="14%"></td><td align="center" style= "font-size: 16.5px;">
<b>' . $title_pdf . '</b></td></tr>
</table>
<div style= "font-size: 17,5px; font-family: Times; text-align: justify">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $text_pdf . '</div>
<br><br><br>
<table align="center" width="100%">
<tr><td width="67%" style= "font-size: 17,5px; font-family: Times; text-align: left">' . $signature_post_pdf . '</td>
<td style= "font-size: 17,5px; font-family: Times; text-align: right">' . $signature_name_pdf . '</td></tr></table>';
if ($editor_post_pdf !== "") {
    $html = $html . '<br><br>
<div class="author">' . $editor_post_pdf . '	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $editor_name_pdf . '<br>      ' . $telephone . ' </div>
';
} else {
    $html = $html . '<br><br>
<div class="author">' . $editor_name_pdf . '<br>      ' . $telephone . ' </div>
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
