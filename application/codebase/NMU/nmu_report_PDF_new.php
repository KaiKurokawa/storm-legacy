<?php
include("../NMU/nmu_PDF_template_new.php");
//$m_pdf = new mPDF('utf8', 'A4', '2', '', 20, 10, 20);
//$mpdf->charset_in = 'utf8';
$html = mb_convert_encoding($html, 'UTF-8', 'CP1251');
$stylesheet = file_get_contents('../mpdf/style_pdf.css');
$mpdf_ar->WriteHTML($stylesheet, 1);
$mpdf_ar->list_indent_first_level = 0;
$mpdf_ar->WriteHTML($html, 2);
?>
