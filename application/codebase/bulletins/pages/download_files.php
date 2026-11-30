<?php
require_once __DIR__ . '/../../common/bootstrap.php';
require_once __DIR__ . '/../../common/helpers/document_files.php';
require_once __DIR__ . '/../helpers/document_labels.php';
if (!isset($_SESSION['login']) || !isset($_SESSION['id'])) {
    header('Location: /common/pages/login.php');
    exit;
}

useAppTimezone('utc');
foreach (array('filename', 'filenameMos') as $downloadField) {
    if (isset($_POST[$downloadField])) { documentDownload($_POST[$downloadField]); }
}
$utilityTitle = 'Документы для скачивания';
$utilityDescription = 'Подготовленные файлы и время их обновления.';
$utilitySection = 'Бюллетени';
$utilityBack = isset($_POST['info']) ? '/bulletins/pages/observation.php' : '/bulletins/pages/warning.php';
require __DIR__ . '/../../common/templates/utility_start.php';
$documentListTitle = 'Документы';
$documentLabel = 'bulletinDocumentLabel';
$documentFiles = documentDirectoryEntries(isset($_POST['area']) ? $_POST['area'] : '');
require __DIR__ . '/../../common/templates/document_list.php';
if (!isset($_POST['info']) && !empty($_POST['areaMOS'])) {
    $documentListTitle = 'Документы MOS';
    $documentFiles = documentDirectoryEntries($_POST['areaMOS']);
    require __DIR__ . '/../../common/templates/document_list.php';
}
require __DIR__ . '/../../common/templates/utility_end.php';
