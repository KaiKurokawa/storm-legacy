<?php
require_once __DIR__ . "/../bootstrap.php";
// Инициализируем сессию.
// Если вы используете session_name("something"), не забудьте добавить это перед session_start()!


// Удаляем все переменные сессии.
$_SESSION = array();

// Если требуется уничтожить сессию, также необходимо удалить сессионные cookie.
// Замечание: Это уничтожит сессию, а не только данные сессии!
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Наконец, уничтожаем сессию.
unset($_SESSION['login']);
session_destroy();
$redirect_url = "/common/pages/login.php";

header('HTTP/1.1 200 OK');
header('Location: http://' . $_SERVER['HTTP_HOST'] . $redirect_url);
exit();
