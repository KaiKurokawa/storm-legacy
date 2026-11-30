<?php

/* ====================================================================== */
/* Проверка основных экранов через Apache                                 */
/* ====================================================================== */
/*
 * Создаёт временные сессии и выполняет только GET к экранам просмотра.
 * Авторизация через форму не используется: она пишет в журнал БД.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/common/database.php';
ini_set('session.use_cookies', '0');
session_cache_limiter('');

$host = 'http://127.0.0.1';
$sessionIds = array();
$errors = array();
$documentDirectory = null;

function requestScreen($host, $path, $sessionId = null, $post = null)
{
    $headers = $sessionId === null ? ''
        : 'Cookie: ' . session_name() . '=' . $sessionId . "\r\n";
    if ($post !== null) {
        $headers .= "Content-Type: application/x-www-form-urlencoded\r\n";
    }

    $context = stream_context_create(array(
        'http' => array(
            'method' => $post === null ? 'GET' : 'POST',
            'header' => $headers,
            'ignore_errors' => true,
            'follow_location' => 0,
            'timeout' => 15,
            'content' => $post === null ? '' : http_build_query($post),
        ),
    ));
    $body = file_get_contents($host . $path, false, $context);
    $status = isset($http_response_header[0])
        ? $http_response_header[0] : '';

    return array($status, $body, $http_response_header);
}

function previewDatabaseState()
{
    $database = databaseConnection();
    $state = $database->query(
        'SELECT buffer_key, data_json, revision, updated_at, updated_by '
        . 'FROM bulletin_buffer ORDER BY buffer_key'
    )->fetchAll(PDO::FETCH_ASSOC);
    foreach (array('log', 'ufo', 'skfo') as $table) {
        $state[$table] = $database->query('SELECT COUNT(*) FROM `' . $table . '`')->fetchColumn();
    }
    return sha1(serialize($state));
}

try {
    $user = databaseConnection()->query(
        'SELECT id, login FROM users ORDER BY id LIMIT 1'
    )->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        throw new RuntimeException('Нет пользователя для проверки экранов.');
    }

    foreach (array('root', 'operator', 'agro', 'synop', 'regions', 'rivers', 'sea', 'envwaste') as $role) {
        $id = 'layout' . md5(uniqid('', true));
        session_id($id);
        session_start();
        $_SESSION = array(
            'id' => $user['id'],
            'login' => $user['login'],
            'access' => $role,
        );
        session_write_close();
        $sessionIds[$role] = $id;
    }

    $pages = array(
        '/common/pages/login.php',
        '/digest/pages/publication.php',
        '/digest/pages/ufo.php',
        '/digest/pages/skfo.php',
        '/digest/actions/save_ufo.php',
        '/digest/actions/save_skfo.php',
        '/bulletins/pages/warning.php',
        '/bulletins/pages/observation.php',
        '/bulletins/pages/create_observation.php',
        '/bulletins/pages/create_warning.php',
        '/bulletins/pages/edit_warning.php',
        '/bulletins/pages/edit_observation.php',
        '/bulletins/pages/download_files.php',
        '/common/actions/download.php',
        '/bulletins/actions/delete_files.php',
        '/bulletins/actions/delete_all_files.php',
        '/bulletins/actions/delete_mos_files.php',
        '/environment/pages/download_files.php',
        '/environment/actions/delete_files.php',
        '/bulletins/pages/send_warning_mail.php',
        '/bulletins/pages/send_warning_mail_alternative.php',
        '/bulletins/pages/send_warning_recipient_list.php',
        '/bulletins/pages/send_observation_mail.php',
        '/bulletins/pages/send_observation_recipient_list.php',
        '/bulletins/pages/contacts.php',
        '/environment/pages/index.php',
        '/environment/pages/details.php',
        '/environment/pages/create.php',
        '/environment/pages/create_summary.php',
        '/environment/pages/areas.php',
        '/environment/pages/contacts.php',
        '/environment/pages/edit_contact.php',
        '/environment/pages/sources.php',
        '/environment/pages/unregistered_sources.php',
        '/environment/pages/phone_numbers.php',
        '/environment/pages/signatures.php',
        '/bulletins/pages/aspd.php',
        '/ufo.php', '/warning.php', '/NMU/nmu2.php', '/index.php',
        '/NMU/nmu.php', '/NMU/nmu_add_new.php',
        '/environment/pages/nmu_new.php',
        '/bulletins/pages/information.php',
        '/common/pages/aspd.php',
        '/environment/pages/nmu.php',
    );

    $resources = array(
        '/data/static/styles/style.css',
        '/data/static/scripts/jquery.min.js',
        '/data/static/images/logo_ugms.png',
        '/assets/styles/style.css',
        '/favicon.ico',
    );
    $activeSections = array(
        '/digest/pages/ufo.php' => '/digest/pages/ufo.php',
        '/digest/pages/skfo.php' => '/digest/pages/skfo.php',
        '/bulletins/pages/warning.php' => '/bulletins/pages/warning.php',
        '/bulletins/pages/observation.php' => '/bulletins/pages/observation.php',
        '/bulletins/pages/aspd.php' => '/bulletins/pages/aspd.php',
        '/environment/pages/index.php' => '/environment/pages/index.php',
        '/ufo.php' => '/digest/pages/ufo.php',
        '/warning.php' => '/bulletins/pages/warning.php',
        '/NMU/nmu2.php' => '/environment/pages/index.php',
        '/NMU/nmu.php' => '/environment/pages/index.php',
        '/environment/pages/nmu_new.php' => '/environment/pages/index.php',
        '/environment/pages/nmu.php' => '/environment/pages/index.php',
        '/bulletins/pages/information.php' => '/bulletins/pages/observation.php',
        '/common/pages/aspd.php' => '/bulletins/pages/aspd.php',
    );

    $headerReference = null;
    $previewPages = array('/digest/actions/save_ufo.php', '/digest/actions/save_skfo.php');
    $headerPages = array(
        '/digest/pages/ufo.php', '/digest/pages/skfo.php',
        '/bulletins/pages/warning.php', '/bulletins/pages/observation.php',
        '/bulletins/pages/aspd.php', '/environment/pages/index.php',
    );

    foreach (array_merge($pages, $resources) as $path) {
        $previewBefore = in_array($path, $previewPages, true) ? previewDatabaseState() : null;
        list($status, $body) = requestScreen(
            $host, $path, $sessionIds['operator']
        );

        if ($previewBefore !== null) {
            if ($previewBefore !== previewDatabaseState()) {
                $errors[] = $path . ': GET изменил буферы, журнал или публикации';
            }
            $previewDocument = new DOMDocument();
            @$previewDocument->loadHTML($body);
            $previewXpath = new DOMXPath($previewDocument);
            if ($previewXpath->query('//h1')->length !== 1
                || $previewXpath->query('//table/caption/h2')->length < 5
                || strpos($body, 'Данные сохранены.') !== false) {
                $errors[] = $path . ': некорректен предварительный просмотр';
            }
        }

        if ($path === '/bulletins/pages/contacts.php') {
            $contactDocument = new DOMDocument();
            @$contactDocument->loadHTML($body);
            $contactXpath = new DOMXPath($contactDocument);
            if ($contactXpath->query('//form[@class="filter-bar"]//select[@name="area_search"]')->length !== 1
                || $contactXpath->query('//form[@class="filter-bar"]//button[@name="run"]')->length !== 1) {
                $errors[] = $path . ': элементы фильтра находятся вне формы';
            }
        }

        if (strpos($status, ' 200 ') === false
            || preg_match(
                '/(?:Fatal error|Warning:|Parse error|failed to open stream)/i',
                $body
            )) {
            $errors[] = $path . ': ' . $status . ' ' . substr(
                strip_tags($body), -600
            );
        }

        if (preg_match('~<nav\b[^>]*>(.*?)</nav>~is', $body, $navigation)) {
            $count = substr_count($navigation[1], '/environment/pages/index.php');

            if ($count > 1
                || strpos($navigation[1], 'НМУ (новый)') !== false) {
                $errors[] = $path . ': в меню осталось два варианта НМУ';
            }
        }

        if (isset($activeSections[$path])) {
            $document = new DOMDocument();
            @$document->loadHTML($body);
            $xpath = new DOMXPath($document);
            $active = $xpath->query(
                '//*[@id="navigation" or @id="header" or @id="menu"]'
                    . '//*[self::nav or self::h4]//a[@aria-current="page"]'
            );

            if ($active->length !== 1
                || $active->item(0)->getAttribute('href') !== $activeSections[$path]) {
                $errors[] = $path . ': неверно выделен текущий раздел';
            }

            if (in_array($path, $headerPages, true)) {
                $header = $xpath->query('//*[@id="navigation"]')->item(0);
                $normalized = $header->cloneNode(true);

                foreach ($normalized->getElementsByTagName('a') as $link) {
                    $link->removeAttribute('aria-current');

                    if ($link->getAttribute('class') === 'is-current') {
                        $link->removeAttribute('class');
                    }
                }

                $markup = $document->saveHTML($normalized);

                if ($headerReference === null) {
                    $headerReference = $markup;

                } elseif ($headerReference !== $markup) {
                    $errors[] = $path . ': отличается общая разметка шапки';
                }

                if (preg_match('/<input\b[^>]*\bautofocus\b/i', $body)) {
                    $errors[] = $path . ': автофокус прокручивает страницу';
                }
            }
        }
    }

    // Раньше неверная вложенность таблицы отделяла кнопку карты от формы.
    foreach (array('ufo', 'skfo') as $region) {
        if (!is_file(appConfig('paths', 'artifacts') . 'map_' . $region . '.gif')) {
            $before = previewDatabaseState();
            list($status, $body) = requestScreen($host, '/digest/actions/save_' . $region . '.php', $sessionIds['operator'], array('publicrtf' => '1', 'release' => 'invalid-release', 'signature' => '0'));
            if (strpos($status, ' 200 ') === false || $before !== previewDatabaseState()
                || strpos($body, 'Бюллетень не сформирован') === false
                || strpos($body, 'Не найдена карта') === false
                || strpos($body, 'Данные отправлены на публикацию') !== false
                || preg_match('/(?:Fatal error|Warning:|Parse error)/i', $body)) {
                $errors[] = $region . ': формирование без карты не остановлено до публикации';
            }
        }
        $before = previewDatabaseState();
        list($status, $body) = requestScreen($host, '/digest/actions/upload_' . $region . '_map.php', $sessionIds['operator'], array());
        if (strpos($status, ' 200 ') === false || $before !== previewDatabaseState()
            || strpos($body, '"success":false') === false
            || preg_match('/(?:Fatal error|Warning:|Parse error)/i', $body)) {
            $errors[] = $region . ': пустая загрузка карты меняет буфер или вызывает ошибку';
        }
        list($status, $body) = requestScreen(
            $host, '/digest/pages/' . $region . '.php', $sessionIds['operator']
        );
        $document = new DOMDocument();
        @$document->loadHTML($body);
        $xpath = new DOMXPath($document);
        $mapForm = '//form[@action="/digest/actions/upload_' . $region . '_map.php"]';
        if ($xpath->query($mapForm . '//input[@type="file" and @name="loadfile"]')->length !== 1
            || $xpath->query($mapForm . '//input[@type="radio" and @name="mapLegend"]')->length !== 2
            || $xpath->query($mapForm . '//input[@type="submit"]')->length !== 1
            || $xpath->query('//ul[@class="parts-status"]/li')->length !== 6) {
            $errors[] = $region . ': нарушена форма карты или панель разделов';
        }

        foreach (array('agro', 'synop', 'regions', 'rivers', 'sea', 'envwaste') as $role) {
            list($status, $body) = requestScreen(
                $host, '/digest/pages/' . $region . '_sections.php', $sessionIds[$role]
            );
            $document = new DOMDocument();
            @$document->loadHTML($body);
            $xpath = new DOMXPath($document);
            $editorForm = '//form[@action="/digest/pages/' . $region . '_sections.php"]';
            if (strpos($status, ' 200 ') === false
                || preg_match('/(?:Fatal error|Warning:|Parse error)/i', $body)
                || $xpath->query($editorForm . '//textarea')->length === 0
                || $xpath->query($editorForm . '//input[@name="update_parts"]')->length !== 1
                || $xpath->query('//textarea[not(ancestor::form)]')->length !== 0
                || $xpath->query('//h1')->length !== 1) {
                $errors[] = $region . '/' . $role . ': нарушена форма раздела';
            }
        }
    }

    foreach ($previewPages as $path) {
        foreach (array(null, $sessionIds['agro']) as $sessionId) {
            list($status, $body) = requestScreen($host, $path, $sessionId);
            if (strpos($status, ' 302 ') === false || trim($body) !== '') {
                $errors[] = $path . ': предварительный просмотр доступен без разрешённой роли';
            }
        }
    }

    $retired = array(
        '/NMU/' . 'nmu_add.php',
        '/NMU/' . 'nmu_edit.php',
        '/NMU/' . 'nmu_mail_edit.php',
        '/environment/pages/' . 'send_mail.php',
        '/environment/legacy/pages/' . 'create_warning.php',
    );

    foreach ($retired as $path) {
        list($status) = requestScreen($host, $path, $sessionIds['operator']);

        if (strpos($status, ' 404 ') === false) {
            $errors[] = $path . ': доступен удалённый сценарий';
        }
    }

    list($status, $body) = requestScreen(
        $host, '/environment/pages/create.php', $sessionIds['operator'],
        array('statusNMU' => 'no', 'checkUser' => 'Далее')
    );

    if (strpos($status, ' 200 ') === false
        || strpos($body, 'areaNMU_total') === false
        || preg_match('/(?:Fatal error|Warning:|Parse error)/i', $body)) {
        $errors[] = 'Не открывается выбор территорий действующей НМУ';
    }

    $documentDirectory = sys_get_temp_dir() . '/nmu-http-' . uniqid('', true);
    mkdir($documentDirectory);

    foreach (array('src_example.pdf', 'ar_example.pdf', 'nmu_daily_1.pdf', 'имя с пробелом.pdf') as $file) {
        file_put_contents($documentDirectory . '/' . $file, 'example');
    }

    $lists = array(
        '/environment/pages/download_files.php' => array(
            'area' => $documentDirectory,
        ),
        '/environment/actions/delete_files.php' => array(
            'areazone' => $documentDirectory,
        ),
    );

    foreach ($lists as $path => $post) {
        list($status, $body) = requestScreen(
            $host, $path, $sessionIds['operator'], $post
        );

        if (strpos($status, ' 200 ') === false
            || strpos($body, 'Оповещение по источникам') === false
            || strpos($body, 'Суточный отчёт') === false
            || preg_match('/(?:Fatal error|Warning:|Parse error)/i', $body)) {
            $errors[] = $path . ': не открывается список документов НМУ';
        }
    }

    $missingDirectory = $documentDirectory . '/missing';
    $missingFiles = array(
        '/bulletins/pages/download_files.php' => array('del_files' => '1', 'area' => $missingDirectory, 'areaMOS' => $missingDirectory),
        '/environment/pages/download_files.php' => array('area' => $missingDirectory),
        '/common/actions/download.php' => array('filename' => $missingDirectory . '/missing.pdf'),
        '/bulletins/actions/delete_files.php' => array('del_files' => '1', 'area' => $missingDirectory),
        '/bulletins/actions/delete_all_files.php' => array('del_files' => '1', 'area' => $missingDirectory),
        '/bulletins/actions/delete_mos_files.php' => array('del_files' => '1', 'area' => $missingDirectory),
        '/environment/actions/delete_files.php' => array('areazone' => $missingDirectory),
    );
    foreach (array('send_warning_mail', 'send_warning_mail_alternative', 'send_warning_recipient_list', 'send_observation_mail', 'send_observation_recipient_list') as $mailPage) {
        $missingFiles['/bulletins/pages/' . $mailPage . '.php'] = array('mail_edit' => '1', 'chk_dir' => $missingDirectory, 'folder' => $missingDirectory, 'areaMOS' => $missingDirectory);
    }
    foreach ($missingFiles as $path => $post) {
        list($status, $body) = requestScreen($host, $path, $sessionIds['operator'], $post);
        if (strpos($status, ' 200 ') === false || strpos($body, 'не найден') === false
            || preg_match('/(?:Fatal error|Warning:|Notice:|Parse error|scandir\(|stat failed)/i', $body)) {
            $errors[] = $path . ': нет спокойного сообщения об отсутствующих файлах';
        }
    }
    list($status, $body, $downloadHeaders) = requestScreen(
        $host, '/common/actions/download.php', $sessionIds['operator'],
        array('filename' => $documentDirectory . '/имя с пробелом.pdf')
    );
    if (strpos($status, ' 200 ') === false || $body !== 'example'
        || strpos(implode("\n", $downloadHeaders), "filename*=UTF-8''") === false) {
        $errors[] = 'Скачивание файла с пробелами и кириллицей повреждено';
    }

    foreach (array('warning' => 'warning_active', 'observation' => 'informations') as $kind => $table) {
        $record = databaseConnection()->query('SELECT * FROM `' . $table . '` ORDER BY id DESC LIMIT 1')->fetch(PDO::FETCH_ASSOC);
        if (!$record) { continue; }
        $before = previewDatabaseState();
        list($status, $body) = requestScreen($host, '/bulletins/pages/edit_' . $kind . '.php', $sessionIds['operator'], array('edit' => '1', 'id_edit' => $record['id'], 'user' => $record['user']));
        $editorDocument = new DOMDocument();
        @$editorDocument->loadHTML($body);
        $editorXpath = new DOMXPath($editorDocument);
        if (strpos($status, ' 200 ') === false || $before !== previewDatabaseState()
            || $editorXpath->query('//form[@class="form-card"]//textarea')->length !== 1
            || $editorXpath->query('//form[@class="form-card"]//button[@name="updatepost"]')->length !== 1) {
            $errors[] = $kind . ': просмотр формы повреждён или записывает буфер';
        }
    }

    $nmuRecord = databaseConnection()->query('SELECT id FROM nmu2 ORDER BY id DESC LIMIT 1')->fetch(PDO::FETCH_ASSOC);
    if ($nmuRecord) {
        $before = previewDatabaseState();
        list($status, $body) = requestScreen($host, '/environment/pages/details.php', $sessionIds['operator'], array('detail' => 'detail', 'id_report' => $nmuRecord['id']));
        if (strpos($status, ' 200 ') === false || $before !== previewDatabaseState()
            || strpos($body, 'detail-meta') === false || strpos($body, 'Адреса оповещения') === false
            || preg_match('/(?:Fatal error|Warning:|Parse error)/i', $body)) {
            $errors[] = 'Не открываются подробности НМУ без изменения данных';
        }
    }

    $destinations = array(
        'root' => '/common/pages/activity_log.php',
        'operator' => '/digest/pages/publication.php',
        'agro' => '/digest/pages/ufo_sections.php',
    );

    foreach ($destinations as $role => $destination) {
        list($status, $body, $headers) = requestScreen(
            $host, '/main.php', $sessionIds[$role]
        );

        if (strpos($status, ' 302 ') === false
            || !in_array('Location: ' . $destination, $headers, true)) {
            $locations = preg_grep('/^Location:/i', $headers);
            $errors[] = 'Не выбран начальный экран для роли ' . $role
                . ': ' . $status . ' ' . implode(', ', $locations)
                . ' ' . substr(strip_tags($body), 0, 100);
        }
    }

    list($status, $body, $headers) = requestScreen($host, '/');

    if (!in_array('Location: /common/pages/login.php', $headers, true)) {
        $errors[] = 'Корневой URL не ведёт на вход';
    }

    if ($errors) {
        throw new RuntimeException(implode("\n", $errors));
    }

    echo 'HTTP: ' . count($pages)
        . ' экранов, ' . count($resources)
        . " ресурсов, старые URL и переходы ролей проверены.\n";

} finally {
    if ($documentDirectory !== null && is_dir($documentDirectory)) {
        foreach (glob($documentDirectory . '/*') as $file) {
            unlink($file);
        }

        rmdir($documentDirectory);
    }

    foreach ($sessionIds as $id) {
        session_id($id);
        session_start();
        $_SESSION = array();
        session_destroy();
    }
}
