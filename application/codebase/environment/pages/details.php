<?php
require_once __DIR__ . '/../../common/bootstrap.php';
if (!isset($_SESSION['login']) || !isset($_SESSION['id'])) {
    header('Location: /common/pages/login.php');
    exit;
}
useAppTimezone('local');
$utilityTitle = 'Подробности НМУ';
$utilityDescription = 'Содержание выпуска, получатели и адреса оповещения.';
$utilitySection = 'НМУ';
$utilityBack = '/environment/pages/index.php';
require __DIR__ . '/../../common/templates/utility_start.php';

$record = false;
if (!empty($_POST['detail']) && !empty($_POST['id_report'])) {
    require_once __DIR__ . '/../../common/legacy_database.php';
    $recordId = (int) $_POST['id_report'];
    $query = mysql_query("SELECT * FROM nmu2 WHERE id='$recordId'");
    $record = mysql_fetch_assoc($query);
}
if (!$record) {
    echo '<section class="empty-state"><h2>Запись не выбрана или не найдена</h2><p>Откройте нужный выпуск кнопкой «Подробности» в разделе НМУ.</p></section>';
    require __DIR__ . '/../../common/templates/utility_end.php';
    exit;
}

$levelLabels = array('no' => 'НМУ не ожидается', 'yesno' => 'Ограниченный интервал', 'yes1' => '1-я категория', 'yes2' => '2-я категория', 'yes3' => '3-я категория');
$levelLabel = isset($levelLabels[$record['level']]) ? $levelLabels[$record['level']] : $record['level'];
$recipients = array();
$addresses = array();
$automaticAddresses = array();
$serializedRecipients = explode(';;', $record['contacts_id']);
sort($serializedRecipients);
foreach ($serializedRecipients as $recipient) {
    $parts = explode('||', $recipient);
    if (empty($parts[0])) { continue; }
    $recipients[] = array('name' => isset($parts[1]) ? $parts[1] : '', 'recipient' => $parts[0]);
    $contactId = isset($parts[2]) ? (int) $parts[2] : 0;
    $query = mysql_query("SELECT * FROM nmu_contacts_new WHERE id_nmu_contacts='$contactId'");
    $contact = mysql_fetch_assoc($query);
    if ($contact) { $addresses = array_merge($addresses, explode(';', $contact['email'])); }
}
$contactFilter = $record['level'] === 'no' ? 'nmu*%' : 'nmu%';
$query = mysql_query("SELECT * FROM contacts WHERE comment LIKE '$contactFilter'");
while ($contact = mysql_fetch_assoc($query)) {
    $automaticAddresses = array_merge($automaticAddresses, explode(';', $contact['email']));
}
$addresses = array_unique(array_filter(array_map('trim', $addresses)));
$automaticAddresses = array_unique(array_filter(array_map('trim', $automaticAddresses)));
?>
<section class="form-card">
<h2>Выпуск <?= uiText($record['number']) ?></h2>
<dl class="detail-meta">
<div><dt>Сформирован</dt><dd><?= uiTimestamp($record['date']) ?></dd></div>
<div><dt>Условия</dt><dd><?= uiBadge($levelLabel, $record['level'] === 'no' ? 'success' : 'warm') ?></dd></div>
<div><dt>Уровень оповещения</dt><dd><?= uiText($record['status']) ?></dd></div>
<div><dt>Автор</dt><dd><?= uiText($record['user']) ?></dd></div>
</dl>
<h3 class="detail-subheading">Содержание</h3><div class="detail-text"><?= $record['text'] ?></div>
</section>
<section class="document-section"><h2>Получатели <span class="section-count"><?= count($recipients) ?></span></h2>
<?php if (!$recipients): ?>
<div class="empty-state"><p>Сведения о получателях не указаны.</p></div>
<?php else: ?>
<div class="table-frame"><table class="ui-table recipient-table"><colgroup><col style="width:60%"><col></colgroup><thead><tr><th scope="col">Организация / территория</th><th scope="col">Получатель</th></tr></thead><tbody>
<?php foreach ($recipients as $recipient): ?><tr><td><?= uiText($recipient['name']) ?></td><td><?= uiText($recipient['recipient']) ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
</section>
<section class="form-card"><h2>Адреса оповещения</h2>
<h3 class="detail-subheading">Получатели выпуска</h3><div class="address-list"><?php foreach ($addresses as $address): ?><?= uiBadge($address) ?><?php endforeach; ?><?php if (!$addresses): ?><p class="record-note">Адреса не указаны.</p><?php endif; ?></div>
<h3 class="detail-subheading">Автоматически добавляемые получатели</h3><div class="address-list"><?php foreach ($automaticAddresses as $address): ?><?= uiBadge($address) ?><?php endforeach; ?><?php if (!$automaticAddresses): ?><p class="record-note">Дополнительные адреса не указаны.</p><?php endif; ?></div>
<?php if ($record['level'] !== 'no'): ?><p class="detail-notice">Если зона влияния НМУ распространяется на побережье Таганрогского залива, дополнительно оповестите «Черноморо-Азовский росприроднадзор»: <strong>cmu23@rpn.gov.ru</strong>.</p><?php endif; ?>
</section>
<?php require __DIR__ . '/../../common/templates/utility_end.php'; ?>
