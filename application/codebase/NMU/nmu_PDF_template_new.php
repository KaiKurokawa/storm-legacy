<?php

$html = '
<table width="100%" height="600">
<tbody><tr><td align="center" width="40,8%"><img src="../mpdf/logo.jpg" width="54" height="54"><br><br>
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
<table align="center" width="88%" style= "padding:20;">
<tr><td align="center" style= "font-size: 16.5px;">
' . $title_source_pdf . '</td></tr>
</table>
<div style= "font-size: 17,5px; font-family: Times; text-align: justify"> <p style="text-indent: 25px;">' . $text_source_pdf . '</p></div>
<br>
<div style= "font-size: 17,5px; font-family: Times; text-align: justify">���������� � ��� ������������� ��� ��������� ���������� �������� �/��� �� ������������ (����� ����������) ������������ ������� � ����������� ������:</div>
<table border="1" align="center" width="100%" style= "padding:5;" style= "font-size: 13px; font-family: Times; solid black;
  border-collapse: collapse; text-align: justify">
 <tr><td width="60%">������� �����, ���������������</td> <td width="40%">��������� �������� (��), ��������������� ��</td></tr>';

$cont_arr = explode(";;", $area_string);
sort($cont_arr);
for ($c = 0; $c < count($cont_arr); $c++) {
	$cont_arr_cell = explode("||", $cont_arr[$c]);
	if ($cont_arr_cell[0] != "") {

		if ($statusNMU != "no" and $statusNMU != "yesno") {
			if ($c == 7 or $c == 53 or $c == 90 or $c == 130 or $c == 170 or $c == 210 or $c == 250 or $c == 290 or $c == 330) {

				$html = $html . '</table><br><br><br><br><br><br>
					<table border="1" align="center" width="100%" style= "padding:5;" style= "font-size: 13px; font-family: Times; solid black;
  border-collapse: collapse; text-align: justify">
				 <tr><td width="60%">������� �����, ���������������</td> <td width="40%">��������� �������� (��), ��������������� ��</td></tr>';
			}
		}

		if ($statusNMU == "no") {
			if ($c == 7 or $c == 53 or $c == 91 or $c == 131 or $c == 171 or $c == 211 or $c == 251 or $c == 291 or $c == 331) {

				$html = $html . '</table><br><br><br><br><br><br>
					<table border="1" align="center" width="100%" style= "padding:5;" style= "font-size: 13px; font-family: Times; solid black;
  border-collapse: collapse; text-align: justify">
				 <tr><td width="60%">������� �����, ���������������</td> <td width="40%">��������� �������� (��), ��������������� ��</td></tr>';
			}
		}


		if ($statusNMU == "yesno") {
			if ($c == 4 or $c == 46 or $c == 86 or $c == 126 or $c == 166 or $c == 206 or $c == 246 or $c == 286 or $c == 326) {

				$html = $html . '</table><br><br><br><br><br><br>
					<table border="1" align="center" width="100%" style= "padding:5;" style= "font-size: 13px; font-family: Times; solid black;
  border-collapse: collapse; text-align: justify">
				 <tr><td width="60%">������� �����, ���������������</td> <td width="40%">��������� �������� (��), ��������������� ��</td></tr>';
			}
		}

		$html = $html . '<tr>
<td >' . mb_convert_encoding($cont_arr_cell[0], 'CP1251') . '</td>
<td >' . mb_convert_encoding($cont_arr_cell[1], 'CP1251') . '</td></tr>';
	}
}



$html = $html . '</table>

<br>
<table align="center" width="100%">
<tr><td width="75%" style= "font-size: 17,5px; font-family: Times; text-align: left">' . $signature_post_pdf . '</td>
<td style= "font-size: 17,5px; font-family: Times; text-align: right">' . $signature_name_pdf . '</td></tr></table>';
if ($editor_post_pdf !== "") {
	$html = $html . '
' . $editor_post_pdf . '	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $editor_name_pdf . '<br>     ���. ��� ������� ' . $telephone . ' 
';
} else {
	$html = $html . '<br><br>
' . $editor_name_pdf . '<br>���. ��� ������� ' . $telephone . ' 
';
	//<div class="author">'.$editor_name_pdf.'<br>���. ��� ������� '.$telephone.' </div>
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
