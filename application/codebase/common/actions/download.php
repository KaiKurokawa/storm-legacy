<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../helpers/document_files.php';
if (!isset($_SESSION['login']) || !isset($_SESSION['id'])) {
    header('Location: /common/pages/login.php');
    exit;
}

foreach (array('filename', 'filenameMos') as $downloadField) {
    if (isset($_POST[$downloadField])) { documentDownload($_POST[$downloadField]); }
}
$utilityTitle = 'Документ недоступен';
$utilityBack = '/bulletins/pages/warning.php';
require __DIR__ . '/../templates/utility_start.php';
echo '<section class="empty-state"><h2>Файл не найден</h2><p>Документ больше недоступен. Вернитесь в раздел и обновите список файлов.</p></section>';
require __DIR__ . '/../templates/utility_end.php';
