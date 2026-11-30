<?php
require_once __DIR__ . '/../../common/mail/outgoing.php';

/** Копия АСПД по дате создаётся до передачи выбранного RTF в SMTP. */
function sendAspdOutgoing($sourceDir, $filename, $archiveDir,
    $transport = null, $aspdDir = null)
{
    $recipient = (string) appConfig('aspd', 'outgoing_email');
    if (!smtpValidAddress($recipient)) {
        return array('failed', 'Не задан корректный адрес получателя АСПД');
    }
    if (!outgoingDocumentNameValid($filename)
        || !preg_match('/\.rtf$/iD', $filename)) {
        return array('failed', 'Допускается только имя RTF-файла');
    }
    $beforeSend = function ($contents) use ($aspdDir, $filename) {
        if ($aspdDir === null || $aspdDir === '') {
            throw new RuntimeException('Не задан каталог хранения АСПД');
        }
        $date = new DateTime(
            'now', new DateTimeZone(appConfig('timezones', 'local'))
        );
        $directory = rtrim($aspdDir, '/\\') . '/' . $date->format('Y/m/d');
        ensureStorageDirectory($directory);
        storeOutgoingSnapshot($directory . '/' . $filename, $contents);
    };
    return sendArchivedAttachment(
        rtrim($sourceDir, '/\\') . '/' . $filename,
        $filename, $recipient, $archiveDir, $transport,
        '.aspd-mail-', $beforeSend
    );
}

function completeAspdOutgoing($sourceDir, $filename, $archiveDir)
{
    try {
        completeOutgoingDocument(
            rtrim($sourceDir, '/\\') . '/' . $filename,
            array((string) appConfig('aspd', 'outgoing_email')),
            $archiveDir, '.aspd-mail-'
        );
    } catch (Exception $error) {
        stopOnOutgoingMailError(array('failed', $error->getMessage()));
    }
}
