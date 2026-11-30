<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../libraries/phpmailer/src/Exception.php';
require_once __DIR__ . '/../libraries/phpmailer/src/SMTP.php';
require_once __DIR__ . '/../libraries/phpmailer/src/PHPMailer.php';

/* ====================================================================== */
/* Общая отправка почты                                                   */
/* ====================================================================== */
/*
 * Сервер может принять письмо и потерять соединение до подтверждения.
 * Такой исход отличается от отказа: автоматический повтор создаст дубль.
 */
class ApplicationSmtp extends \PHPMailer\PHPMailer\SMTP
{
    public $deliveryStatus = 'failed';

    protected function sendCommand($command, $commandstring, $expect)
    {
        $ok = parent::sendCommand($command, $commandstring, $expect);
        if ($command === 'DATA' && $ok) {
            $this->deliveryStatus = 'unknown';
        }
        if ($command === 'DATA END') {
            $error = $this->getError();
            $code = (int) $error['smtp_code'];
            $this->deliveryStatus = $ok ? 'accepted'
                : ($code >= 400 && $code <= 599 ? 'failed' : 'unknown');
        }
        return $ok;
    }
}

function smtpValidAddress($address)
{
    $localAddress = preg_match(
        '/\A[a-z0-9_+\-]+(?:\.[a-z0-9_+\-]+)*@'
            . '[a-z0-9]+(?:[a-z0-9-]*[a-z0-9])?\z/iD',
        $address
    );
    return !preg_match('/[\r\n]/', $address)
        && (filter_var($address, FILTER_VALIDATE_EMAIL) || $localAddress);
}

/** Возвращает accepted, failed или unknown по результату SMTP-сеанса. */
function smtpSendAttachment($recipient, $filename, $contents)
{
    $settings = appConfig('mail');
    if (!smtpValidAddress($recipient) || !smtpValidAddress($settings['sender'])) {
        return array('failed', 'Некорректный адрес отправителя или получателя');
    }
    if ($filename === '' || preg_match('/[\r\n\x00]/', $filename)) {
        return array('failed', 'Некорректное имя вложения');
    }
    if ($settings['tls'] === null || $settings['ssl'] === null
        || ($settings['tls'] && $settings['ssl'])
        || $settings['port'] < 1 || $settings['port'] > 65535
        || $settings['timeout'] < 1
        || preg_match('/[\s;\/]/', $settings['host'])) {
        return array('failed', 'Некорректные настройки SMTP: проверьте адрес, порт, тайм-аут и режим TLS/SSL');
    }
    $smtp = new ApplicationSmtp();
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    // Сохраняем поддержку старых адресов без доменной зоны.
    $validator = \PHPMailer\PHPMailer\PHPMailer::$validator;
    \PHPMailer\PHPMailer\PHPMailer::$validator = function ($address) {
        return smtpValidAddress($address);
    };
    try {
        $mail->isSMTP();
        $mail->setSMTPInstance($smtp);
        $mail->Host = $settings['host'];
        $mail->Port = $settings['port'];
        $mail->Timeout = $settings['timeout'];
        $smtp->Timelimit = $settings['timeout'];
        $mail->SMTPAuth = $settings['username'] !== '';
        $mail->Username = $settings['username'];
        $mail->Password = $settings['password'];
        $mail->SMTPSecure = $settings['tls'] ? 'tls'
            : ($settings['ssl'] ? 'ssl' : '');
        $mail->SMTPAutoTLS = false;
        $mail->CharSet = 'UTF-8';
        $mail->setFrom($settings['sender']);
        $mail->addAddress($recipient);
        $mail->Subject = 'Экстренное информирование';
        $mail->Body = 'Подтвердите получение. Ростовский гидрометцентр, ФГБУ Северо-Кавказское УГМС';
        $type = preg_match('/\.rtf$/i', $filename)
            ? 'application/rtf' : 'application/octet-stream';
        $mail->addStringAttachment($contents, $filename, 'base64', $type);
        $mail->send();
        return array('accepted', '');
    } catch (Exception $error) {
        return array($smtp->deliveryStatus, 'Ошибка SMTP: ' . $error->getMessage());
    } finally {
        $mail->smtpClose();
        \PHPMailer\PHPMailer\PHPMailer::$validator = $validator;
    }
}
