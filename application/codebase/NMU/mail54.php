<?php
session_start();
if(!isset($_SESSION['login'])){
	header("Location: index.php");
}
//header('Content-type: text/html; charset=utf-8');
?>
<?php

//$config['smtp_searcher'] = 'yandex.ru';
//$config['smtp_searcher'] = '10.168.10.254';
//$config['smtp_searcher'] = 'localhost';
//$config['smtp_username'] = 'k.tolstor@yandex.ru';  //Смените на адрес своего почтового ящика.
$config['smtp_username'] = 'oper-ugms@skgmc';
//$config['smtp_port'] = '465'; // Порт работы.
$config['smtp_port'] = '925';
//$config['smtp_host'] =  'ssl://smtp.yandex.ru';  //сервер для отправки почты
$config['smtp_host'] =  '10.168.10.254';
//$config['smtp_password'] = '293600';  //Измените пароль
$config['smtp_password'] = '';
$config['smtp_debug'] = true;  //Если Вы хотите видеть сообщения ошибок, укажите true вместо false
//$config['smtp_debug'] = true;  
$config['smtp_charset'] = 'utf-8';	//кодировка сообщений. (windows-1251 или utf-8, итд)
//$config['smtp_charset'] = 'utf-8';	
//$config['smtp_from'] = 'k.tolstor'; //Ваше имя - или имя Вашего сайта. Будет показывать при прочтении в поле "От кого"
$config['smtp_from'] = 'oper-ugms@skgmc';
//$config['smtp_from'] = 'synoptic@skgmc';
//$config['smtp_email'] = 'k.tolstor@yandex.ru'; 
$config['smtp_email'] = 'oper-ugms@skgmc'; 
//$user_email='synoptic@skgmc'; 
//$config['email_to']= "k.tolstor@yandex.ru, a.tsvetov93@gmail.com"; 

//$config['email_to']= 'a.tsvetov93@gmail.com';

//$config['email_to']= 'kostyan_76@rambler.ru';
$config['email_to']= $to;
//$config['email_to']= 'k.tolstor@yandex.ru kostyan_76@rambler.ru';


$subject = "Донесение о неблагоприятных метео условиях"; 

$message ="Подтвердите получение.

Ростовский гидрометцентр "." 
ФГБУ Северо-Кавказское УГМС";//.$mail_array[$x]; 
// текст сообщения, здесь вы можете вставлять таблицы, рисунки, заголовки, оформление цветом и т.п.

//$filename = $file_str[$c];
//$filename = "file.doc";
// название файла
//echo $filename;

//$filepath = "./xml/map.png";
$filepath = $file;
// месторасположение файла


//исьмо с вложением состоит из нескольких частей, которые разделяются разделителем

$boundary = "--".md5(uniqid(time())); 
// генерируем разделитель

$mailheaders = "MIME-Version: 1.0;\r\n"; 
$mailheaders .="Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n"; 
// разделитель указывается в заголовке в параметре boundary 

$mailheaders .= "From: $user_email <".$config['smtp_email'].">\r\n"; 
//$mailheaders .= "To: ".$config['email_to']; 
$mailheaders .= "To: ".$config['email_to']."\r\n"; 
//$mailheaders .= "Cc: ".$config['email_to2']."\r\n";
//$mailheaders .="Subject: =?utf-8?Q?".str_replace("+","_",str_replace("%","=",urlencode(''.$subject.'')));
$mailheaders .="Subject: =?utf-8?Q?".str_replace("+","_",str_replace("%","=",urlencode(''.$subject.'')))."?=\r\n";
$multipart = "--$boundary\r\n"; 
$multipart .= "Content-Type: text/plain; charset=utf-8\r\n";
$multipart .= "Content-Transfer-Encoding: base64\r\n";    
$multipart .= "\r\n";
$multipart .= chunk_split(base64_encode($message));

// первая часть само сообщение
 
// Закачиваем файл 
	$fp = fopen($filepath,"r"); 
		if (!$fp) 
		{ 
			print "Не удается открыть файл $filepath"; 
			exit(); 
		} 
$file = fread($fp, filesize($filepath)); 
fclose($fp); 
// чтение файла


$message_part = "\r\n--$boundary\r\n"; 
$message_part .= "Content-Type: application/octet-stream; name=\"$filename\"\r\n";  
$message_part .= "Content-Transfer-Encoding: base64\r\n"; 
$message_part .= "Content-Disposition: attachment; filename=\"$filename\"\r\n"; 
$message_part .= "\r\n";
$message_part .= chunk_split(base64_encode($file));
$message_part .= "\r\n--$boundary--\r\n";
// второй частью прикрепляем файл, можно прикрепить два и более файла

$multipart .= $message_part;

//mail($to,$subject,$multipart,$mailheaders);
// отправляем письмо 



if (!function_exists('get_data')) {
   function get_data($smtp_conn)
	{
		$data="";
		while($str = fgets($smtp_conn,515))
			{
				$data .= $str;
				if(substr($str,3,1) == " ") { break; }
			}
		return $data;
	}
} 


$smtp_conn = fsockopen($config['smtp_host'], 925, $errno, $errstr, 30);
//$smtp_conn = fsockopen($config['smtp_host'],"127.0.0.1", 925, $errno, $errstr, 30);
	if(!$smtp_conn) {print "соединение с серверов не прошло"; fclose($smtp_conn); exit;}
	$data = get_data($smtp_conn);
	
//	fputs($smtp_conn,"EHLO localhost\r\n");
	fputs($smtp_conn,"HELO localhost\r\n");
usleep(200000);
//	$code = substr(get_data($smtp_conn),0,3000);
//	if($code != 250) {print "ошибка приветсвия EHLO"; fclose($smtp_conn); exit;}
	
/*	fputs($smtp_conn,"AUTH LOGIN\r\n");
	$code = substr(get_data($smtp_conn),0,3000);
	if($code != 334) {print "сервер не разрешил начать авторизацию"; fclose($smtp_conn); exit;}

	fputs($smtp_conn,base64_encode("".$config['smtp_username']."")."\r\n");
	$code = substr(get_data($smtp_conn),0,3000);
	if($code != 334) {print "ошибка доступа к такому юзеру"; fclose($smtp_conn); exit;}

*/
//	fputs($smtp_conn,base64_encode("".$config['smtp_password']."")."\r\n");
//	$code = substr(get_data($smtp_conn),0,3000);
//	if($code != 235) {print "не правильный пароль"; fclose($smtp_conn); exit;}

	fputs($smtp_conn,"MAIL FROM: ".$config['smtp_username']."\r\n");
usleep(200000);
//	$code = substr(get_data($smtp_conn),0,3000);
//	if($code != 250) {print "сервер отказал в команде MAIL FROM"; fclose($smtp_conn); exit;}

//	fputs($smtp_conn,"RCPT TO:".$config['email_to']);
	fputs($smtp_conn,"RCPT TO:".$config['email_to']."\r\n");
usleep(200000);
//	$code = substr(get_data($smtp_conn),0,3000);
//	if($code != 250 AND $code != 251) {print "Сервер не принял команду RCPT TO"; fclose($smtp_conn); exit;}

	fputs($smtp_conn,"DATA\r\n");
usleep(200000);
//	$code = substr(get_data($smtp_conn),0,3000);
//	if($code != 354) {print "сервер не принял DATA"; fclose($smtp_conn); exit;}

//	fputs($smtp_conn,$mailheaders."\r\n".$multipart."\r\n"."\r\n");
	fputs($smtp_conn,$mailheaders."\r\n".$multipart."\r\n.\r\n");
usleep(200000);
//	$code = substr(get_data($smtp_conn),0,3000);
	
//	if($code != 250) {print "ошибка отправки письма"; fclose($smtp_conn); exit;}

	fputs($smtp_conn,"QUIT\r\n");
usleep(200000);
	fclose($smtp_conn);
usleep(200000);

//sleep(3);


//удаляем файлы через 60 сек.
//if (time_nanosleep(5, 0)) {
//copy($filepath, $dir."archive/".$filepath);
//		unlink($filepath);
//}
// удаление файла
?>