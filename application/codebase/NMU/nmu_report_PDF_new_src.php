<?php
include("../NMU/nmu_PDF_template_new_src.php");
$html = mb_convert_encoding($html, 'UTF-8', 'CP1251');
$stylesheet = file_get_contents('../libraries/mpdf/style_pdf.css');
$mpdf_src->WriteHTML($stylesheet, 1);
$mpdf_src->list_indent_first_level = 0;
$mpdf_src->WriteHTML($html, 2);
