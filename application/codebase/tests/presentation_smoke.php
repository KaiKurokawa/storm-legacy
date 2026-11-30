<?php
// Проверяет представление и POST-параметры на фиктивных записях, без БД.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once dirname(__DIR__) . '/common/helpers/presentation.php';

function presentationAssert($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function recordMarkup($template, array $f)
{
    $dir = sys_get_temp_dir() . '/missing-record-preview/';
    $artifact_suffixes = array('donesenie' => 'DONESENIE/', 'nmu' => 'nmu/');
    ob_start();
    require $template;
    return '<table>' . ob_get_clean() . '</table>';
}

function recordDocument($markup)
{
    $document = new DOMDocument();
    @$document->loadHTML('<?xml encoding="UTF-8">' . $markup);
    return new DOMXPath($document);
}

function actionFields(DOMXPath $xpath, $action, $submitName)
{
    $form = $xpath->query('//form[@action="' . $action . '"][button[@name="' . $submitName . '"]]');
    presentationAssert($form->length === 1, 'Нет единственной формы: ' . $action . '/' . $submitName);
    $fields = array();
    foreach ($xpath->query('.//input[@type="hidden"]', $form->item(0)) as $input) {
        $fields[$input->getAttribute('name')] = $input->getAttribute('value');
    }
    return $fields;
}

$fixture = array(
    'id' => 42, 'date_start' => '2026-06-17', 'date_end' => '2026-06-19 23:59',
    'date' => '2026-06-17 11:22:33', 'text' => 'Текст <b>предупреждения</b>',
    'user' => 'синоптик "А"', 'area' => 'UFO', 'public' => '1',
    'number' => '12/А', 'type' => 'Донесение', 'level' => 'yes1',
    'status' => 'Уровень Н.П.', 'contacts_id' => '12||Город;;13||Город;;',
);

$warning = recordDocument(recordMarkup(dirname(__DIR__) . '/bulletins/templates/warning_record.php', $fixture));
presentationAssert($warning->query('//form')->length === 10, 'Потеряны действия ОЯ');
presentationAssert(actionFields($warning, '/bulletins/pages/edit_warning.php', 'edit') === array('id_edit' => '42'), 'Изменены параметры редактирования ОЯ');
presentationAssert(actionFields($warning, '/bulletins/pages/edit_warning.php', 'delit') === array('id_edit' => '42'), 'Изменены параметры удаления ОЯ');
presentationAssert(actionFields($warning, '/bulletins/pages/select_areas.php', 'report') === array('id_report' => '42', 'area' => 'UFO'), 'Изменены параметры оповещения ОЯ');
$warningMail = actionFields($warning, '/bulletins/pages/send_warning_mail.php', 'report');
presentationAssert($warningMail['id_report'] === '42' && $warningMail['mail_edit'] === 'mail_edit'
    && strpos($warningMail['chk_dir'], $fixture['user']) !== false, 'Повреждён путь рассылки с кавычками');

$observation = recordDocument(recordMarkup(dirname(__DIR__) . '/bulletins/templates/observation_record.php', $fixture));
presentationAssert($observation->query('//form')->length === 9, 'Потеряны действия донесения');
presentationAssert(actionFields($observation, '/bulletins/pages/select_areas.php', 'report') === array('id_report' => '42', 'area' => 'info', 'info' => 'info'), 'Потерян признак донесения');
presentationAssert(actionFields($observation, '/bulletins/pages/edit_observation.php', 'edit') === array('id_edit' => '42', 'user' => $fixture['user']), 'Повреждены параметры редактирования донесения');
presentationAssert($observation->query('//form[contains(@action,"send_observation")]//button[@disabled]')->length === 2, 'Рассылка доступна без подготовленных файлов');

$environment = recordDocument(recordMarkup(dirname(__DIR__) . '/environment/templates/record.php', $fixture));
presentationAssert($environment->query('//form')->length === 3, 'Потеряны действия НМУ');
$details = actionFields($environment, '/environment/pages/details.php', 'report');
presentationAssert($details['id_report'] === '42' && $details['detail'] === 'detail'
    && strpos($details['chk_dir'], '/2026/06/17/12-А/') !== false, 'Изменён путь документов НМУ');
presentationAssert(actionFields($environment, '/environment/actions/delete.php', 'delit') === array('id_edit' => '42'), 'Изменены параметры удаления НМУ');

foreach (array($warning, $observation, $environment) as $xpath) {
    presentationAssert($xpath->query('//form//form')->length === 0, 'Вложенные формы');
    presentationAssert($xpath->query('//button[@type="submit" and not(ancestor::form)]')->length === 0, 'Кнопка вне формы');
    presentationAssert($xpath->query('//details/summary')->length === 1, 'Нет раскрываемых действий');
}
presentationAssert(strpos(uiTimestamp('2026-06-17 11:22:33'), '17.06.2026') !== false, 'Некорректная дата');
presentationAssert(strpos(uiTimestamp('<неизвестно>'), '&lt;неизвестно&gt;') !== false, 'Не экранирована произвольная дата');
echo "Представление: 22 действия ОЯ, донесений и НМУ, параметры форм и пути проверены без БД.\n";
