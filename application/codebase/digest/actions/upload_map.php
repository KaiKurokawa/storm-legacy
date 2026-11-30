<?php
require_once __DIR__ . "/../../common/bootstrap.php";
require_once __DIR__ . "/../../common/paths.php";
function jsOnResponse($obj)
{
	echo '
 <script type="text/javascript">
 window.parent.onResponse("' . $obj . '");
 </script>
 ';
}

$name = 'map.gif';
$file = $dir_public . $name;

ensureStorageParent($file);
$success = move_uploaded_file($_FILES['loadfile']['tmp_name'], $file);
jsOnResponse("{'filename':'" . $name . "', 'success':'" . $success . "'}");



require_once __DIR__ . "/../../common/storage/buffer_document.php";
$legend = BufferDocument::load(BufferStore::fromEnvironment(), 'MapLegend');
$legend->legend = $_POST['mapLegend'];
$legend->save();
