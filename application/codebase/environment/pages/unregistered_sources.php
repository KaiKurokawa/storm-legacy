<?php

/* ====================================================================== */
/* Источники без сформированного оповещения                                */
/* ====================================================================== */
/*
 * Общая проверка НМУ определяет пропущенные источники. Здесь выводится
 * только список: просмотр не формирует документы и не меняет данные.
 */

require_once __DIR__ . '/../../common/bootstrap.php';

if (!isset($_SESSION['login'])) {
    header('Location: /common/pages/login.php');
    exit;
}

header('Content-Type: text/html; charset=utf-8');
$source_notUse_arr = array();
require __DIR__ . '/../helpers/check_sources.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>НМУ — неучтённые источники</title>
    <link rel="stylesheet" href="/data/static/styles/style_table.css">
</head>
<body class="app-shell">
    <?php require __DIR__ . '/../../common/templates/header.php'; ?>
    <main id="content">
        <h2>Неучтённые источники</h2>
        <table>
            <thead><tr><th>Источник</th><th>Предприятие</th></tr></thead>
            <tbody>
                <?php foreach ($source_notUse_arr as $sourceItem) { ?>
                    <?php
                    $sourceFields = explode('||', $sourceItem);
                    $contactId = isset($sourceFields[1]) ? (int) $sourceFields[1] : 0;
                    $contactQuery = mysql_query(
                        'SELECT name FROM nmu_contacts_new WHERE id_nmu_contacts = '
                            . $contactId
                    );
                    $contact = mysql_fetch_assoc($contactQuery);
                    $contactName = $contact ? strip_tags($contact['name']) : '';
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($sourceFields[0], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($contactName, ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>
</body>
</html>
