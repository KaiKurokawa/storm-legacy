<?php 
/*
require_once "SendMailSmtpClass.php"; // подключаем класс ('kostyan_76@rambler.ru', 'KosTyan_76', 'ssl://smtp.yandex.ru', 'k.tolstor', 465);
$mailSMTP = new SendMailSmtpClass('kostyan_76@rambler.ru', 'KosTyan_76', 'smtp.rambler.ru', 'k.tolstor', 465); // создаем экземпляр класса
// $mailSMTP = new SendMailSmtpClass('логин', 'пароль', 'хост', 'имя отправителя');
// заголовок письма
$headers= "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=utf-8\r\n"; // кодировка письма
$headers .= "From: Evgeniy <kostyan_76@rambler.ru>\r\n"; // от кого письмо
$result = $mailSMTP->send('k.tolstor@yandex.ru', 'Тема письма', 'Текст письма', $headers); // отправляем письмо
// $result = $mailSMTP->send('Кому письмо', 'Тема письма', 'Текст письма', 'Заголовки письма');
if($result === true){
echo "Письмо успешно отправлено";
}else{
echo "Письмо не отправлено. Ошибка: " . $result;
}
*/
?>
<?php 

  $localhost="10.104.2.89";
  $smtp_user="kostyan_76@rambler.ru";
  $smtp_pass="KosTyan_76";
  $to="kostyan_76@rambler.ru";
  $data="test";
  $smtp_host="smtp.rambler.ru";
  $smtp_port="465";
// соединяемся с сервером $smtp_host на порт $smtp_port 
$smtp_socket = fsockopen($smtp_host, $smtp_port) or die ('Не могу соединиться');   
while ($line = fgets($smtp_socket, 515)) { 
$smtp_msg .= $line; 
  if (substr($line, 3, 1) == " ") break; 
} 
// приняли ответ сервера, если он начинается на 220 - значит всё ок, сервер работает 
$answer = substr($smtp_msg, 0, 3); 
if($answer != '220') die ();  
// посылаем серверу приветствие и свой адрес 
$answer = smtp_send_cmd($smtp_socket, 'HELO '.$localhost);   
if($answer != '250') die ();  
// если всё ок, скажем серверу что хотим авторизоваться 
$answer = smtp_send_cmd($smtp_socket, 'AUTH LOGIN');  
if($answer != '334') die (); 
// если сервер работает через smtp авторизацию на исходящие, посылаем ему логин от ящика $smtp_user 
$answer = smtp_send_cmd($smtp_socket, base64_encode($smtp_user));  
if($answer != '334') die (); 
// и пароль $smtp_pass 
$answer = smtp_send_cmd($smtp_socket, base64_encode($smtp_pass));  
if($answer != '235') die (); 
// говорим от кого 
$answer = smtp_send_cmd($smtp_socket, 'MAIL FROM:'.$from);  
if($answer != '250') die (); 
// и кому посылаем 
$answer = smtp_send_cmd($smtp_socket, 'RCPT TO:'.$to);  
if($answer != '250') die (); 
// сообщаем, что начинаем вводить данные: 
$answer = smtp_send_cmd($smtp_socket, "DATA"); 
if($answer != '354') die (); 
// собственно сам процесс введения данных: 
fputs($smtp_socket, $data."\r\n");  
// говорим, что закончили посылать данные: 
$answer = smtp_send_cmd($smtp_socket, "."); 
if($answer != '250') die (); 
// если всё ок, закрываем соединение с севером 
$answer = smtp_send_cmd($smtp_socket, "QUIT"); 
if($answer != '221') die (); 
fclose($smtp_socket); 
?>

