<?php

/* ====================================================================== */
/* Длительный вход и некэшируемые страницы                                 */
/* ====================================================================== */
/*
 * Срок cookie продлевается при обращении к приложению. Сессии находятся
 * в постоянном каталоге данных, поэтому перезапуск PHP их не теряет.
 * Авторизованные страницы и перенаправления на вход не сохраняются
 * браузером: старый ответ 302 не должен подменять новый переход.
 */

function appSessionUnavailable($path)
{
    error_log('Не удалось открыть хранилище сессий: ' . $path);
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Не удалось открыть пользовательскую сессию. '
        . 'Обратитесь к администратору.');
}

function initializeAppSession()
{
    $settings = appConfig('session');

    if ($settings['lifetime'] <= 0) {
        throw new RuntimeException('Срок хранения сессии должен быть больше нуля.');
    }

    if (session_status() !== PHP_SESSION_ACTIVE) {
        try {
            ensureStorageDirectory($settings['storage_path']);
        } catch (Exception $error) {
            if (PHP_SAPI === 'cli') throw $error;
            appSessionUnavailable($settings['storage_path']);
        }
        session_save_path($settings['storage_path']);
        ini_set('session.gc_maxlifetime', (string) $settings['lifetime']);
        $secure = isset($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';
        session_set_cookie_params(
            $settings['lifetime'], '/', '', $secure, true
        );
        session_cache_limiter('nocache');

        if (PHP_SAPI !== 'cli') {
            if (!is_readable($settings['storage_path'])
                || !is_writable($settings['storage_path'])) {
                appSessionUnavailable($settings['storage_path']);
            }
            // PHP 5.6 может вернуть true даже после ошибки открытия файла.
            $sessionWarning = false;
            set_error_handler(function () use (&$sessionWarning) {
                $sessionWarning = true;
                return true;
            }, E_WARNING);
            try {
                $started = session_start();
                if ((!$started || $sessionWarning)
                    && session_status() === PHP_SESSION_ACTIVE) {
                    session_abort();
                }
            } finally {
                restore_error_handler();
            }
            if (!$started || $sessionWarning) {
                appSessionUnavailable($settings['storage_path']);
            }
        }
    }

    if (PHP_SAPI === 'cli') {
        return;
    }

    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');

    if (isset($_SESSION['login'])) {
        $cookie = session_get_cookie_params();
        setcookie(
            session_name(),
            session_id(),
            time() + $settings['lifetime'],
            $cookie['path'],
            $cookie['domain'],
            $cookie['secure'],
            $cookie['httponly']
        );
    }
}
