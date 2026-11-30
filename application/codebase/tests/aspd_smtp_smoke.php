<?php
// Каждый сценарий запускается в новом процессе с локальным SMTP.
if (!isset($argv[1])) {
    $root = sys_get_temp_dir() . '/storm-smtp-tls-' . uniqid('', true);
    if (!mkdir($root, 0700)) throw new RuntimeException('Cannot prepare TLS fixture');
    $config = $root . '/openssl.cnf';
    file_put_contents($config, "[req]\ndistinguished_name=dn\n[dn]\n[v3]\nsubjectAltName=DNS:localhost,IP:127.0.0.1\nbasicConstraints=CA:TRUE\n");
    $options = array('config' => $config, 'digest_alg' => 'sha256', 'private_key_bits' => 2048);
    $key = openssl_pkey_new($options);
    $csr = openssl_csr_new(array('commonName' => 'localhost'), $key, $options);
    $cert = openssl_csr_sign($csr, null, $key, 1, array_merge($options, array('x509_extensions' => 'v3')));
    if (!$cert || !openssl_x509_export_to_file($cert, $root . '/cert.pem')
        || !openssl_pkey_export_to_file($key, $root . '/key.pem')) throw new RuntimeException('Cannot generate TLS fixture');
    putenv('STORM_SMTP_TEST_CERT=' . $root . '/cert.pem');
    putenv('STORM_SMTP_TEST_KEY=' . $root . '/key.pem');
    $failed = false;
    try {
        foreach (array('accepted', 'rejected', 'unknown', 'rcpt-rejected', 'auth', 'auth-rejected', 'starttls', 'ssl', 'starttls-rejected', 'invalid-sender', 'invalid-tls') as $case) {
            passthru(escapeshellarg(PHP_BINARY) . ' -d ' . escapeshellarg('openssl.cafile=' . $root . '/cert.pem')
                . ' ' . escapeshellarg(__FILE__) . ' --case ' . escapeshellarg($case), $status);
            if ($status !== 0) { $failed = true; break; }
        }
    } finally {
        foreach (array('openssl.cnf', 'cert.pem', 'key.pem') as $file) unlink($root . '/' . $file);
        rmdir($root);
    }
    if ($failed) exit(1);
    echo "SMTP: acceptance/rejection/unknown/AUTH/verified STARTTLS and TLS/validation OK\n";
    exit;
}
$case = $argv[2];
if ($argv[1] === '--server') {
    $context = stream_context_create(array('ssl' => array(
        'local_cert' => getenv('STORM_SMTP_TEST_CERT'),
        'local_pk' => getenv('STORM_SMTP_TEST_KEY'),
    )));
    $server = stream_socket_server('tcp://127.0.0.1:0', $errno, $error, STREAM_SERVER_BIND | STREAM_SERVER_LISTEN, $context);
    if (!$server) exit(1);
    echo stream_socket_get_name($server, false) . "\n";
    flush();
    $client = stream_socket_accept($server, 10);
    if (!$client) exit(2);
    stream_set_timeout($client, 5);
    if ($case === 'ssl' && !stream_socket_enable_crypto($client, true, STREAM_CRYPTO_METHOD_TLSv1_2_SERVER)) exit(11);
    fwrite($client, "220 mock ready\r\n");
    $authenticated = false;
    while (($line = fgets($client)) !== false) {
        if (strpos($line, 'EHLO ') === 0) {
            fwrite($client, "250-mock\r\n250-AUTH LOGIN\r\n250 STARTTLS\r\n");
        } elseif (trim($line) === 'AUTH LOGIN') {
            fwrite($client, "334 VXNlcm5hbWU6\r\n");
            if (trim(fgets($client)) !== base64_encode('test-user')) exit(3);
            fwrite($client, "334 UGFzc3dvcmQ6\r\n");
            if (trim(fgets($client)) !== base64_encode('test-password')) exit(4);
            $authenticated = $case === 'auth';
            fwrite($client, $authenticated ? "235 authenticated\r\n" : "535 rejected\r\n");
        } elseif (trim($line) === 'STARTTLS') {
            if ($case === 'starttls') {
                fwrite($client, "220 begin TLS\r\n");
                if (!stream_socket_enable_crypto($client, true, STREAM_CRYPTO_METHOD_TLSv1_2_SERVER)) exit(12);
            } else {
                fwrite($client, "454 TLS unavailable\r\n");
            }
        } elseif (strpos($line, 'MAIL FROM:') === 0) {
            if (in_array($case, array('starttls-rejected', 'auth-rejected'))
                || ($case === 'auth' && !$authenticated)) exit(5);
            if (trim($line) !== 'MAIL FROM:<sender@skgmc>') exit(6);
            fwrite($client, "250 ok\r\n");
        } elseif (strpos($line, 'RCPT TO:') === 0) {
            if (trim($line) !== 'RCPT TO:<operator@skgmc>') exit(7);
            fwrite($client, $case === 'rcpt-rejected' ? "550 rejected\r\n" : "250 ok\r\n");
        } elseif (trim($line) === 'DATA') {
            if ($case === 'rcpt-rejected') exit(8);
            fwrite($client, "354 send\r\n");
            $message = '';
            while (($line = fgets($client)) !== false && $line !== ".\r\n") $message .= $line;
            if (strpos($message, base64_encode('{\\rtf1 test}')) === false
                || strpos($message, 'Content-Disposition: attachment;') === false) exit(9);
            if ($case === 'unknown') break;
            fwrite($client, $case === 'rejected' ? "554 rejected\r\n" : "250 accepted\r\n");
        } elseif (trim($line) === 'QUIT') {
            fwrite($client, "221 bye\r\n");
            break;
        } else {
            exit(10);
        }
    }
    fclose($client);
    fclose($server);
    exit(0);
}
putenv('MAIL_SERVER__INTERFACE__HOSTNAME=127.0.0.1');
putenv('MAIL_SERVER__INTERFACE__CONNECTION__TLS__ENABLED=' . (in_array($case, array('starttls', 'starttls-rejected', 'invalid-tls')) ? 'True' : 'False'));
putenv('MAIL_SERVER__INTERFACE__CONNECTION__SSL__ENABLED=' . (in_array($case, array('ssl', 'invalid-tls')) ? 'True' : 'False'));
putenv('MAIL_SERVER__INTERFACE__CREDENTIALS__USERNAME=' . (strpos($case, 'auth') === 0 ? 'test-user' : ''));
putenv('MAIL_SERVER__INTERFACE__CREDENTIALS__PASSWORD=test-password');
putenv('MAIL_SERVER__IDENTITY__DEFAULT_SENDER=' . ($case === 'invalid-sender' ? "sender@skgmc\r\nRCPT TO:<other@skgmc>" : 'sender@skgmc'));
putenv('MAIL_SERVER__CONNECTION__TIMEOUT=2');
if (strpos($case, 'invalid-') === 0) {
    require_once __DIR__ . '/../common/mail/smtp.php';
    $result = smtpSendAttachment('operator@skgmc', 'test.rtf', '{\\rtf1 test}');
    if ($result[0] !== 'failed') throw new RuntimeException('Invalid settings accepted');
    exit;
}
$pipes = array();
$process = proc_open(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' --server ' . escapeshellarg($case),
    array(0 => array('pipe', 'r'), 1 => array('pipe', 'w'), 2 => array('pipe', 'w')), $pipes);
if (!is_resource($process)) throw new RuntimeException('Cannot start fake SMTP');
fclose($pipes[0]);
$address = trim(fgets($pipes[1]));
putenv('MAIL_SERVER__INTERFACE__PORT__CONTAINER=' . substr(strrchr($address, ':'), 1));
require_once __DIR__ . '/../common/mail/smtp.php';
$expected = in_array($case, array('accepted', 'auth', 'starttls', 'ssl')) ? 'accepted' : ($case === 'unknown' ? 'unknown' : 'failed');
if ($case === 'accepted') {
    // Проверяем адаптер существующих рассылок по списку адресатов.
    $to = 'operator@skgmc';
    $filename = 'test.rtf';
    $dir = sys_get_temp_dir() . '/storm-mail-' . uniqid('', true) . '/';
    mkdir($dir);
    $artifact_suffixes = array('archive' => 'archive/');
    $file = $dir . $filename;
    file_put_contents($file, '{\\rtf1 test}');
    $adapterCompleted = false;
    register_shutdown_function(function () use (&$adapterCompleted) {
        if (!$adapterCompleted) {
            fwrite(STDERR, "Attachment adapter terminated early\n");
            exit(1);
        }
    });
    include __DIR__ . '/../bulletins/helpers/mail_attachment.php';
    $adapterCompleted = true;
    $result = $mailResult;
    if ($filepath !== $file || file_get_contents($file) !== '{\\rtf1 test}') throw new RuntimeException('Attachment changed');
    unlink($file);
    foreach (new DirectoryIterator($dir . 'archive') as $entry) {
        if (!$entry->isDot()) unlink($entry->getPathname());
    }
    rmdir($dir . 'archive');
    rmdir($dir);
} else {
    $result = smtpSendAttachment('operator@skgmc', 'test.rtf', '{\\rtf1 test}');
}
fclose($pipes[1]);
$error = stream_get_contents($pipes[2]);
fclose($pipes[2]);
$status = proc_close($process);
if ($result[0] !== $expected || $status !== 0) {
    throw new RuntimeException($case . ': ' . implode(' ', $result) . '; fixture=' . $status . ' ' . $error);
}
