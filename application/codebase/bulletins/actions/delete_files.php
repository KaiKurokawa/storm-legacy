<?php
require_once __DIR__ . '/../../common/bootstrap.php';
require_once __DIR__ . '/../../common/helpers/document_files.php';
if (!isset($_SESSION['login']) || !isset($_SESSION['id'])) {
    header('Location: /common/pages/login.php');
    exit;
}

useAppTimezone('utc');
$area = isset($_POST['area']) && is_string($_POST['area']) ? $_POST['area'] : '';
$utilityTitle = 'Файлы раздела';
$utilityDescription = 'Выберите подготовленные документы для удаления.';
$utilityBack = '/bulletins/pages/observation.php';
require __DIR__ . '/../../common/templates/utility_start.php';
if (!isset($_POST['delite_files'])) {
    $documentFiles = documentDirectoryEntries($area);
    $documentFiles = array_values(array_filter($documentFiles, function ($entry) { return in_array(strtolower(pathinfo($entry['name'], PATHINFO_EXTENSION)), array('rtf', 'pdf'), true); }));
    require __DIR__ . '/../../common/templates/document_selection.php';
}
if (isset($_POST['delite_files'])) {
	$file = isset($_POST['file']) && is_array($_POST['file']) ? $_POST['file'] : array();
    $files = '';
	for ($c = 0; $c < count($file); $c++) {


		$f = rtrim($area, '/\\') . '/' . basename($file[$c]);

		$files = $files . $file[$c] . "; ";
		if (is_file($f)) { unlink($f); }
	}
	require_once __DIR__ . "/../../common/legacy_database.php";
	$login_user = $_SESSION['login'];
	$ip = $_SERVER['REMOTE_ADDR'];
	$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
	$res_text = "Под учетной записью " . $login_user . " в каталоге " . $area . " <br> выполнено удаление файлов " . $files;
	$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
	mysql_query($result_log);

	echo "<meta http-equiv='refresh' content='4;URL=/bulletins/pages/observation.php'><H1 align='center'>Файлы $files удалены</H1>";
}


require __DIR__ . '/../../common/templates/utility_end.php';
