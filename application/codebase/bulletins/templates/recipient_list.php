<?php
require_once __DIR__ . "/../../common/bootstrap.php";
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
<font class="border_bottom">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $date . '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</font> � <font class="border_bottom">&nbsp;&nbsp;&nbsp;' . $number_pdf . '&nbsp;&nbsp;&nbsp; </font><p style= "font-size: 7px;"> &nbsp; </p>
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


if ($contacts_person_arr[$i] == 'list') {
	$html .= "<pagebreak />";

	$html = $html . '<div style= "font-size: 17,5px; font-family: Times; text-align: justify">
������ �������� ���������� ����������<br>
����������� ������������� ���� �������-���������� ���ѻ<br>
��   ' . $date . '&nbsp;  � ' . $number_pdf . '&nbsp;</div>';

	$html = $html . '
<br>
<table align="center" width="90%">';

	for ($w = 0; $w < count($contacts_list_arr); $w++) {
		$query_contacts_list = mysql_query("SELECT * FROM  `contacts` where `id`=$contacts_list_arr[$w]");
		$myrow_list = mysql_fetch_array($query_contacts_list);
		$myrow_list_name = mb_convert_encoding($myrow_list['name'], 'CP1251');
		$myrow_list_name = str_replace(array("\r\n", "\r", "\n"), ' ',  strip_tags($myrow_list_name));
		$n = $w + 1;
		$html = $html . '
<tr><td width="75%" style= "font-size: 17,5px; font-family: Times; text-align: left">' . $n . '.&nbsp;&nbsp;' . $myrow_list_name . '</td>
</tr>';
	}

	$html = $html . '</table><br><br>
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
	$mpdf->SetFooter(date("d.m.Y") . '|{PAGENO}/{nb}|' . $pdf_header . '');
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
