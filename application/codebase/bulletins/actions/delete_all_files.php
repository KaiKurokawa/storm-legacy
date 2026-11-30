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
$utilityBack = '/bulletins/pages/warning.php';
require __DIR__ . '/../../common/templates/utility_start.php';
if (!isset($_POST['delite_files'])) {
    $documentFiles = documentDirectoryEntries($area);

    require __DIR__ . '/../../common/templates/document_selection.php';
}
if (isset($_POST['delite_files'])) {
	$selected = isset($_POST['file']) ? $_POST['file'] : array();
	$files = "";

	foreach ($selected as $file) {
		$full_path = $area . "/" . basename($file);   // защита от path traversal

		if (is_file($full_path)) {
			unlink($full_path);
			$files .= $file . "; ";
		}
	}

	require_once __DIR__ . "/../../common/legacy_database.php";

	$login_user = $_SESSION['login'];
	$ip = $_SERVER['REMOTE_ADDR'];
	$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');

	$res_text = "Под учетной записью " . $login_user . " в каталоге " . $area . " <br> выполнено удаление файлов " . $files;

	$result_log = "INSERT INTO `log` (id_warning, text, user, ip, data) VALUES ('2222', '$res_text', '$login_user', '$ip', '$data_log')";
	mysql_query($result_log);

	echo "<meta http-equiv='refresh' content='2;URL=/bulletins/pages/warning.php'><H1 align='center'>Файлы удалены</H1>";
}

require __DIR__ . '/../../common/templates/utility_end.php';
