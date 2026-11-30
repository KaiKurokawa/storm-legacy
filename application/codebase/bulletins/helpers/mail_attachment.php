<?php
require_once __DIR__ . '/../../common/mail/outgoing.php';
// Обработчики включают адаптер для каждого адресата выбранного документа.
$filepath = $file;
$mailResult = sendArchivedAttachment(
    $filepath, $filename, $to, $dir . $artifact_suffixes['archive']
);
stopOnOutgoingMailError($mailResult);
if (!isset($mailCompletedRecipients)) $mailCompletedRecipients = array();
$mailCompletedRecipients[$filepath][] = $to;
