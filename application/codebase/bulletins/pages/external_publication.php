<?php
require_once __DIR__ . "/../../common/bootstrap.php";

if (!isset($_SESSION['login']) || !isset($_SESSION['id'])) {
    header('Location: /common/pages/login.php');
    exit('Error, wrong way to file. <a href="/">Go to main</a>.');
}

// TODO: восстановить публикацию после определения интерфейса внешнего сайта.
http_response_code(403);
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Публикация отключена</title>
    <link rel="stylesheet" href="/data/static/styles/style.css">
</head>
<body>
    <h1>Публикация на внешний сайт отключена</h1>
    <p><?php echo navigationLink('/bulletins/pages/warning.php', 'Вернуться к предупреждениям'); ?></p>
</body>
</html>
