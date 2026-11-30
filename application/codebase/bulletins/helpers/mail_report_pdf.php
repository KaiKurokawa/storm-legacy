<?php
require_once __DIR__ . "/../../common/bootstrap.php";

//include __DIR__ . "/../templates/mail_report.php";
//$html = mb_convert_encoding($html, 'UTF-8', 'CP1251');
$mpdf->SetFooter(date("d.m.Y") . '|{PAGENO}/{nb}|' . $pdf_header . '');
$stylesheet = file_get_contents(__DIR__ . "/../../common/libraries/mpdf/style_pdf.css");
$mpdf->WriteHTML($stylesheet, 1);
$mpdf->list_indent_first_level = 0;
$mpdf->WriteHTML($html, 2);