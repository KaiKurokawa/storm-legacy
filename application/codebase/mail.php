 <?php
    $server = "127.0.0.1";
    $to = "k.tolstor@yandex.ru";
    $from = "synoptic@skgmc";
    $subject = "test_test5";
    $message = "test";
    $text = "
--qwerty11
Content-Transfer-Encoding: 8bit
Content-Type: text/plain; charset=utf-8

сообщение
--qwerty11
Content-Disposition: attachment;
	filename=$file
Content-Transfer-Encoding: base64
Content-Type: image/gif;
	name=$file
--qwerty11--
";

    $smtp_port = getenv('SMTP_PORT') ?: '925';
    $connect = fsockopen($server, $smtp_port, $errno, $errstr, 30);
    fputs($connect, "HELO localhost\r\n");
    fputs($connect, "MAIL FROM: $from\n");
    fputs($connect, "RCPT TO: $to\n");
    fputs($connect, "DATA\r\n");
    fputs($connect, "To: $to\n");
    fputs($connect, "Content-Type: multipart/mixed; boundary=\"--qwerty11\"\n");
    fputs($connect, "Subject: $subject\n");
    fputs($connect, "\n\n");
    //    fputs($connect, stripslashes($text)." \r\n");
    fputs($connect, stripslashes($text) . " \r\n");
    fputs($connect, ".\r\n");
    fputs($connect, "RSET\r\n");


    if (!$connect) {
        echo "$errstr ($errno)<br />\n";
    }
    ?>