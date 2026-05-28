<?php
include("../NMU/nmu_PDF_template_new_total.php");
//$m_pdf = new mPDF('utf8', 'A4', '2', '', 20, 10, 20);
//$mpdf->charset_in = 'utf8';
$html = mb_convert_encoding($html, 'UTF-8', 'CP1251');
$stylesheet = file_get_contents('../mpdf/style_pdf.css');
$mpdf->WriteHTML($stylesheet, 1);
$mpdf->list_indent_first_level = 0;
$mpdf->WriteHTML($html, 2);
?>
