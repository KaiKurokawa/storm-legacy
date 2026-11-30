<?php
require_once __DIR__ . '/../../common/bootstrap.php';

if (!isset($_SESSION['login'])) {
    header('Location: /common/pages/login.php');
    exit;
}

require_once __DIR__ . '/../helpers/creation_sections.php';
useAppTimezone('local');

$login = $_SESSION['login'];
$creationSections = bulletinCreationSections($login);
$utilityTitle = 'Новое опасное явление';
$utilityBack = '/bulletins/pages/warning.php';

if (!$creationSections) {
    http_response_code(403);
    require __DIR__ . '/../../common/templates/utility_start.php';
    echo '<p class="detail-notice">Для вашей учётной записи нет доступных разделов.</p>';
    require __DIR__ . '/../../common/templates/utility_end.php';
    exit;
}

require __DIR__ . '/../../common/templates/utility_start.php';

$chk_user = count($creationSections) === 1
    ? key($creationSections)
    : (isset($_POST['chk_user']) && is_string($_POST['chk_user'])
        ? $_POST['chk_user']
        : ($login === 'rostov' ? $login : ''));
$error = '';
$dateStart = date('Y-m-d');
$dateEnd = date('Y-m-d', strtotime('+1 day'));
$timeEnd = '00:00';
$f = array('date_start' => $dateStart, 'date_end' => $dateEnd . ' ' . $timeEnd, 'area' => '', 'text' => '');

if (!empty($_POST['updatepost'])) {
    $dateStart = isset($_POST['date_start']) ? $_POST['date_start'] : '';
    $dateEnd = isset($_POST['date_end']) ? $_POST['date_end'] : '';
    $timeEnd = isset($_POST['time_end']) ? $_POST['time_end'] : '';
    $area = isset($_POST['area']) ? $_POST['area'] : '';
    $warning = isset($_POST['warning']) ? $_POST['warning'] : '';

    if (is_string($dateStart) && is_string($dateEnd) && is_string($timeEnd)
        && is_string($area) && is_string($warning)) {
        $dateEndWithTime = $dateEnd . ' ' . $timeEnd;
        $f = array('date_start' => $dateStart, 'date_end' => $dateEndWithTime, 'area' => $area, 'text' => $warning);

        if (!isset($creationSections[$chk_user])) {
            $error = 'Выберите доступный раздел.';
        } elseif ($dateEnd === '' || $area === '') {
            $error = 'Укажите дату окончания и зону действия.';
        } else {
            require_once __DIR__ . '/../../common/helpers/operation_log.php';
            $operation = 'warning.create';
            $context = array('section' => $chk_user);
            logAppOperation($operation, 'save_record', 'started', $context);

            useAppLocale('plain');
            require_once __DIR__ . '/../../common/legacy_database.php';

            $data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
            $data_stamp = date('Y.m.d [H:i]');
            list($escapedStamp, $escapedStart, $escapedEnd, $escapedWarning, $escapedArea, $escapedUser) =
                array_map('mysql_real_escape_string', array($data_stamp, $dateStart, $dateEndWithTime, $warning, $area, $chk_user));
            $result = "INSERT INTO warning_active (datestamp, date_start, date_end, text, area, user, public)
                VALUES ('$escapedStamp', '$escapedStart', '$escapedEnd', '$escapedWarning', '$escapedArea', '$escapedUser', '0')";

            if (mysql_query($result)) {
                $context['record_id'] = mysql_insert_id();
                logAppOperation($operation, 'save_record', 'succeeded', $context);
                $res_text = "Добавлена новое ОЯ. Дата начала=" . $dateStart . "Дата завершения: " . $dateEndWithTime
                    . " Текст ОЯ: " . uiText($warning) . "Зона влияния: " . $area . "<br>Выбран пользовательский раздел: " . $chk_user;
                list($escapedLogText, $escapedLogin, $escapedIp, $escapedLogDate) =
                    array_map('mysql_real_escape_string', array($res_text, $login, $_SERVER['REMOTE_ADDR'], $data_log));
                if (!mysql_query("INSERT INTO log (id_warning, text, user, ip, data)
                    VALUES ('0000', '$escapedLogText', '$escapedLogin', '$escapedIp', '$escapedLogDate')")) {
                    logAppOperation($operation, 'write_audit_log', 'failed', $context + array('mysql_errno' => mysql_errno()));
                }

                echo '<section class="form-card"><p>Предупреждение сохранено.</p>'
                    . '<div class="form-actions"><a class="ui-button ui-button--primary" href="/bulletins/pages/warning.php">Вернуться к предупреждениям</a></div></section>';
                echo '<meta http-equiv="refresh" content="2;URL=/bulletins/pages/warning.php">';
                require __DIR__ . '/../../common/templates/utility_end.php';
                exit;
            }

            logAppOperation($operation, 'save_record', 'failed', $context + array('mysql_errno' => mysql_errno()));
            $error = 'Не удалось сохранить предупреждение. Код операции: ' . appOperationId();
        }
    } else {
        $error = 'Проверьте введённые данные.';
    }
}

if ($error !== '') {
    echo '<p class="detail-notice" role="alert">' . uiText($error) . '</p>';
}
$creationForm = 'warning_form.php';
require __DIR__ . '/../templates/creation_workspace.php';
require __DIR__ . '/../templates/creation_shortcut.php';
require __DIR__ . '/../../common/templates/utility_end.php';
