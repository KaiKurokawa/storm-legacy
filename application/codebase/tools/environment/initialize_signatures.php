<?php
require_once __DIR__ . "/../../common/bootstrap.php";
require_once __DIR__ . "/../../common/legacy_database.php";

$sql = "
CREATE TABLE IF NOT EXISTS `signature_nmu` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `role` VARCHAR(50) DEFAULT 'user',
  `region` VARCHAR(10) DEFAULT 'RO',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
";

if (!mysql_query($sql)) {
    die("Ошибка создания таблицы: " . mysql_error());
}

$users = [
    array('О.Б. Божанова', 'admin', 'RO'),
    array('О.А. Грищенко', 'user', 'RO'),
    array('Н.А. Деревянко', 'user', 'RO'),
    array('Е.В. Царалунга', 'user', 'RO'),
    array('И.А. Горохова', 'user', 'RO'),
    array('О.Г. Чупрова', 'user', 'RO')
];

foreach ($users as $u) {
    $name = mysql_real_escape_string($u[0]);
    $role = mysql_real_escape_string($u[1]);
    $region = mysql_real_escape_string($u[2]);

    mysql_query("INSERT INTO signature_nmu (name, role, region)
                 VALUES ('$name', '$role', '$region')");
}

echo "OK: таблица signature_nmu создана и заполнена";
