<?php
require_once __DIR__ . "/../../common/bootstrap.php";



require_once __DIR__ . "/../../common/legacy_database.php";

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
