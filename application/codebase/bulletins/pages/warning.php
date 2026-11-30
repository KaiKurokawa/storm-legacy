<?php
require_once __DIR__ . "/../../common/bootstrap.php";
require_once __DIR__ . "/../../common/helpers/presentation.php";

if (!isset($_SESSION['login'])) {
	header("Location: /common/pages/login.php");
	exit;
}
require_once __DIR__ . '/../../common/helpers/operation_log.php';
require_once __DIR__ . '/../../common/legacy_database.php';

$login = $_SESSION['login'];
$allSections = in_array($login, array('synoptic', 'operator', 'region', 'admin'), true);
$where = $allSections ? '' : " WHERE user='" . mysql_real_escape_string($login) . "'";
$q = mysql_query("SELECT * FROM `warning_active`" . $where . " ORDER BY id DESC");
if ($q === false) {
    logAppOperation('warning.list', 'query', 'failed', array('mysql_errno' => mysql_errno()));
    http_response_code(503);
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
	<title>Раздел Опасные явления</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta charset="utf-8">

	<link rel="stylesheet" href="/data/static/styles/nmu_style.css" type="text/css">
</head>

<body class="app-shell ui-page records-page records-warning" style="font-family:Tahoma;">

	<?php require __DIR__ . "/../../common/templates/header.php"; ?>
<div id='content'>
<div class="page-heading"><p class="page-heading__eyebrow">Бюллетени</p><h1>Опасные явления</h1><p>Действующие предупреждения, документы и оповещения.</p></div>
<div class="page-toolbar"><a class="ui-button ui-button--primary" href="/bulletins/pages/create_warning.php">Добавить ОЯ</a><button type="button" class="ui-button" onclick="window.open('/bulletins/pages/contacts.php')">Контакты для оповещения</button></div>
<?php
        if ($q === false) {
            echo '<p class="detail-notice">Не удалось загрузить список опасных явлений. Код операции: '
                . uiText(appOperationId()) . '</p></div></body></html>';
            exit;
        }
        $rows = mysql_num_rows($q);
        echo "<div class='table-frame'><table class='ui-table records-table records-table--warning'><caption>Записей: " . $rows . "</caption><colgroup><col class='col-date'><col class='col-date'><col class='col-content'><col class='col-area'><col class='col-author'><col class='col-actions'><col class='col-status'></colgroup><thead><tr><th scope='col'>Дата начала</th><th scope='col'>Завершение</th><th scope='col'>Содержание ОЯ</th><th scope='col'>Округ</th><th scope='col'>Автор</th><th scope='col'>Действия</th><th scope='col'>Публикация</th></tr></thead>";
        while ($f = mysql_fetch_array($q)) {
            require __DIR__ . '/../templates/warning_record.php';
        }
        if ($rows === 0) {
            echo "<tbody><tr><td class='table-empty' colspan='7'>Записей пока нет.</td></tr></tbody>";
        }
        echo '</table></div>';

?>

	</div>

</body>
</html>
