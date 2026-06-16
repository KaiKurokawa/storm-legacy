<?php
// Это тестовый файл для редактирования базы за отсутстивем пароля от нее
// include 'dbconn.php';

// $sql = "
// CREATE TABLE IF NOT EXISTS `signature_nmu` (
//   `id` INT NOT NULL AUTO_INCREMENT,
//   `name` VARCHAR(255) NOT NULL,
//   `role` VARCHAR(50) DEFAULT 'user',
//   `region` VARCHAR(10) DEFAULT 'RO',
//   PRIMARY KEY (`id`)
// ) ENGINE=MyISAM DEFAULT CHARSET=utf8;
// ";

// if (!mysql_query($sql)) {
//     die("Ошибка создания таблицы: " . mysql_error());
// }

// $users = [
//     array('О.Б. Божанова','admin','RO'),
//     array('О.А. Грищенко','user','RO'),
//     array('Н.А. Деревянко','user','RO'),
//     array('Е.В. Царалунга','user','RO'),
//     array('И.А. Горохова','user','RO'),
//     array('О.Г. Чупрова','user','RO')
// ];

// foreach ($users as $u) {
//     $name = mysql_real_escape_string($u[0]);
//     $role = mysql_real_escape_string($u[1]);
//     $region = mysql_real_escape_string($u[2]);

//     mysql_query("INSERT INTO signature_nmu (name, role, region)
//                  VALUES ('$name', '$role', '$region')");
// }

// echo "OK: таблица signature_nmu создана и заполнена";

session_start();
include 'dbconn.php';

if (!isset($_SESSION['login'])) {
    die("No access");
}

// 1. Создаём таблицу только если её нет
$sql = "
CREATE TABLE IF NOT EXISTS `phonenumber_nmu` (
  `id` int(3) NOT NULL AUTO_INCREMENT,
  `number` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci
";

if (!mysql_query($sql)) {
    die("Ошибка создания таблицы: " . mysql_error());
}

// 2. Проверяем, есть ли уже данные (чтобы не дублировать)
$check = mysql_query("SELECT COUNT(*) as cnt FROM `phonenumber_nmu`");
$row = mysql_fetch_assoc($check);

if ($row['cnt'] == 0) {

    $insert = "
    INSERT INTO `phonenumber_nmu` (`id`, `number`) VALUES
    (21,'253-69-77'),
    (22,'251-09-01'),
    (23,'251-09-29'),
    (26,'251 09 44'),
    (28,'293-00-02'),
    (29,'8 991 085 39 88')
    ";

    if (!mysql_query($insert)) {
        die("Ошибка вставки данных: " . mysql_error());
    }

    echo "OK: таблица создана и заполнена";
} else {
    echo "OK: таблица уже содержит данные, вставка пропущена";
}
