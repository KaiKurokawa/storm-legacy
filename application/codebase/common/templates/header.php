<?php

/* ====================================================================== */
/* Общая шапка приложений                                                 */
/* ====================================================================== */
/*
 * Одинаковая разметка и размеры сохраняют положение меню при переходах.
 * Состав ссылок зависит от прежней роли, активный раздел отмечает общий
 * помощник навигации. Данные документов сюда не попадают.
 */

$headerAccess = isset($_SESSION['access']) ? $_SESSION['access'] : '';
$headerLogin = isset($_SESSION['login']) ? $_SESSION['login'] : '';
$headerItems = navigationItems($headerAccess);
?>
<header id="navigation" class="app-header">
    <div class="app-header__top">
        <div class="app-header__brand">
            <img class="app-header__logo" src="/data/static/images/logo_ugms.png"
                width="56" height="56" alt="">
            <div class="app-header__identity">
                <p class="app-header__organization">ФГБУ «Северо-Кавказское УГМС»</p>
                <p class="app-header__title">Шторм</p>
                <p class="app-header__caption">Гидрометеорологические бюллетени</p>
            </div>
        </div>
        <details class="user-menu">
            <summary><?php echo htmlspecialchars($headerLogin, ENT_QUOTES, 'UTF-8'); ?></summary>
            <a href="/common/actions/logout.php">Выход</a>
        </details>
    </div>
    <nav class="app-header__nav" aria-label="Основные разделы"
        data-items="<?php echo count($headerItems); ?>"
        style="--nav-items: <?php echo count($headerItems); ?>">
        <?php foreach ($headerItems as $headerItem) { ?>
            <?php echo navigationLink($headerItem[0], $headerItem[1]); ?>
        <?php } ?>
    </nav>
</header>
