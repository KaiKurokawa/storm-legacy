<?php
require_once __DIR__ . '/../../common/bootstrap.php';

if (!isset($_SESSION['login'])) {
    header('Location: /common/pages/login.php');
    exit;
}

require_once __DIR__ . '/../helpers/creation_sections.php';
useAppTimezone('utc');

$login = $_SESSION['login'];
$creationSections = bulletinCreationSections($login);
$utilityTitle = 'Новое донесение';
$utilityBack = '/bulletins/pages/observation.php';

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
$date_now = date('Y-m-d');
$f = array('number' => '', 'type' => '', 'text' => '');

if (!empty($_POST['inf_add'])) {
    $date = isset($_POST['date']) ? $_POST['date'] : $date_now;
    $number = isset($_POST['number']) ? $_POST['number'] : '';
    $type = isset($_POST['type']) ? $_POST['type'] : '';
    $text = isset($_POST['text']) ? $_POST['text'] : '';

    if (is_string($date) && is_string($number) && is_string($type) && is_string($text)) {
        $date_now = $date;
        $f = array('number' => $number, 'type' => $type, 'text' => $text);

        if (!isset($creationSections[$chk_user])) {
            $error = 'Выберите доступный раздел.';
        } elseif ($type === '') {
            $error = 'Выберите тип донесения.';
        } else {
            require_once __DIR__ . '/../../common/helpers/operation_log.php';
            $operation = 'observation.create';
            $context = array('section' => $chk_user);
            logAppOperation($operation, 'save_record', 'started', $context);

            useAppLocale('plain');
            require_once __DIR__ . '/../../common/legacy_database.php';

            $data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
            list($escapedDate, $escapedNumber, $escapedType, $escapedText, $escapedUser) =
                array_map('mysql_real_escape_string', array($date, $number, $type, $text, $chk_user));
            $result = "INSERT INTO informations (date, number, type, text, user)
                VALUES ('$escapedDate', '$escapedNumber', '$escapedType', '$escapedText', '$escapedUser')";

            if (mysql_query($result)) {
                $context['record_id'] = mysql_insert_id();
                logAppOperation($operation, 'save_record', 'succeeded', $context);
                $res_text = "Добавлено Донесение. Дата =" . $date . "_Номер=" . $number . "_Текст:" . uiText($text)
                    . "<br> Выбран пользовательский раздел: " . $chk_user;
                list($escapedLogText, $escapedLogin, $escapedIp, $escapedLogDate) =
                    array_map('mysql_real_escape_string', array($res_text, $login, $_SERVER['REMOTE_ADDR'], $data_log));
                if (!mysql_query("INSERT INTO log (id_warning, text, user, ip, data)
                    VALUES ('0002', '$escapedLogText', '$escapedLogin', '$escapedIp', '$escapedLogDate')")) {
                    logAppOperation($operation, 'write_audit_log', 'failed', $context + array('mysql_errno' => mysql_errno()));
                }

                require_once __DIR__ . '/../../common/paths.php';
                require_once __DIR__ . '/../helpers/observation_archive.php';
                logAppOperation($operation, 'prepare_archive', 'started', $context);
                $archiveStatus = prepareObservationArchive($dir . $chk_user . '/' . $artifact_suffixes['donesenie'], $number);
                logAppOperation($operation, 'prepare_archive', $archiveStatus === 'ready' ? 'succeeded' : 'failed',
                    $context + array('archive_status' => $archiveStatus));
                require __DIR__ . '/../templates/observation_saved.php';
                require __DIR__ . '/../../common/templates/utility_end.php';
                exit;
            }

            logAppOperation($operation, 'save_record', 'failed', $context + array('mysql_errno' => mysql_errno()));
            $error = 'Не удалось сохранить донесение. Код операции: ' . appOperationId();
        }
    } else {
        $error = 'Проверьте введённые данные.';
    }
}

if ($error !== '') {
    echo '<p class="detail-notice" role="alert">' . uiText($error) . '</p>';
}
$creationForm = 'observation_form.php';
require __DIR__ . '/../templates/creation_workspace.php';
require __DIR__ . '/../templates/creation_shortcut.php';
require __DIR__ . '/../../common/templates/utility_end.php';
