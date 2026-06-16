<?php
if (isset($_POST['filename'])) {
  $file_name = $_POST['filename'];
  //$file_name=$myrow['file'];
  header("Content-Length: " . filesize($file_name));
  header("Content-Disposition: attachment; filename=" . $file_name);
  header("Content-Type: application/x-force-download; name=\"" . $file_name . "\"");
  readfile($file_name);
  //echo $filename;
  echo "<meta http-equiv='refresh' content='1;URL=save_files_ALL.php'>";
}
if (isset($_POST['filenameMos'])) {
  $file_nameMos = $_POST['filenameMos'];
  //$file_name=$myrow['file'];
  header("Content-Length: " . filesize($file_nameMos));
  header("Content-Disposition: attachment; filename=" . $file_nameMos);
  header("Content-Type: application/x-force-download; name=\"" . $file_nameMos . "\"");
  readfile($file_nameMos);
  echo "<meta http-equiv='refresh' content='1;URL=save_files_ALL.php'>";
}
