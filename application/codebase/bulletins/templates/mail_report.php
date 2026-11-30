<?php
require_once __DIR__ . "/../../common/bootstrap.php";
$html = '
<table width="100%" height="600">
<tbody>
<tr><td>������� �������������� �����</td></tr>
<tr><td>����������</td>
<td>����� ������������ ��������</td>
<td>������������ ����</td>
<td>�������</td>
<td>Email</td></tr>
</tbody>
</table>';









$mpdf->SetFooter(date("d.m.Y") . '|{PAGENO}/{nb}|' . $pdf_header . '');

