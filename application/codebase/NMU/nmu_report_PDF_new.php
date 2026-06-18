<?php
include("../NMU/nmu_PDF_template_new.php");
$html = mb_convert_encoding($html, 'UTF-8', 'CP1251');
$stylesheet = file_get_contents('../libraries/mpdf/style_pdf.css');
$mpdf_ar->WriteHTML($stylesheet, 1);
$mpdf_ar->list_indent_first_level = 0;
$mpdf_ar->WriteHTML($html, 2);
