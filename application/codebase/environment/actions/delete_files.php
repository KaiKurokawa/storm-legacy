<?php
require_once __DIR__ . '/../../common/bootstrap.php';
require_once __DIR__ . '/../../common/helpers/document_files.php';
require_once __DIR__ . '/../helpers/document_labels.php';
require_once __DIR__ . '/../../common/paths.php';
if (!isset($_SESSION['login']) || !isset($_SESSION['id'])) { header('Location: /common/pages/login.php'); exit; }
useAppTimezone('utc');
foreach (array('filename', 'filenameMos') as $downloadField) {
    if (isset($_POST[$downloadField])) { documentDownload($_POST[$downloadField]); }
}
$utilityTitle = 'Файлы НМУ';
$utilityDescription = 'Каталоги выпусков и подготовленные документы.';
$utilitySection = 'НМУ';
$utilityBack = '/environment/pages/index.php';
require __DIR__ . '/../../common/templates/utility_start.php';
$area = isset($_POST['areazone']) && is_string($_POST['areazone']) ? $_POST['areazone'] : $dir . $artifact_suffixes['nmu'];
if (!isset($_POST['delite_files'])) {
    $documentFiles = documentDirectoryEntries($area, true);
    require __DIR__ . '/../templates/file_manager.php';
}
if (isset($_POST['delite_files'])) {
	$areazone = isset($_POST['areazone']) ? $_POST['areazone'] : '';
    if (!is_string($areazone) || !is_dir($areazone)) {
        echo '<section class="empty-state"><h2>Файлы не найдены</h2><p>Каталог больше недоступен.</p></section>';
        require __DIR__ . '/../../common/templates/utility_end.php';
        exit;
    }
    $file_ls = '';
	function delDir($dirRM)
	{
		$files = array_diff(scandir($dirRM), ['.', '..']);
		foreach ($files as $file) {
			global $file_ls;
			$file_ls = $file_ls . $file . ", ";
			(is_dir($dirRM . '/' . $file)) ? delDir($dirRM . '/' . $file) : unlink($dirRM . '/' . $file);
		}
		return rmdir($dirRM);
	}

	delDir($areazone);

	echo "<H2>Директория <b> $areazone </b>удалена</H2> $files
<meta http-equiv='Refresh' content='3; URL=" . '/environment/pages/index.php' . "'>";




	$login_user = $_SESSION['login'];
	$ip = $_SERVER['REMOTE_ADDR'];
	$data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
	$res_text = "Под учетной записью " . $login_user . " в каталоге " . $area . " <br> выполнено удаление файлов $file_ls";
	$result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('2222','$res_text', '$login_user', '$ip', '$data_log')";
	mysql_query($result_log);
}



require __DIR__ . '/../../common/templates/utility_end.php';
