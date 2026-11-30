<?php
$number = mb_strtoupper(str_replace('/', '-', $f['number']));
$folder = $dir . $f['user'] . '/' . $artifact_suffixes['donesenie'] . $number . '/';
$count_files = count(glob($folder . '*'));
$recordFields = array('id_report' => $f['id'], 'area' => 'info', 'info' => 'info');
?>
<tbody class="record-group">
<tr class="record-row">
    <td><?= uiTimestamp($f['date']) ?></td>
    <td class="record-number"><?= uiText($f['number']) ?></td>
    <td><?= uiBadge($f['type']) ?></td>
    <td class="record-content"><div class="record-text"><?= nl2br(uiText($f['text'])) ?></div></td>
    <td class="record-author"><?= uiText($f['user']) ?></td>
    <td class="record-controls"><?= uiPostAction('/bulletins/pages/edit_observation.php', 'Изменить', array('id_edit' => $f['id'], 'user' => $f['user']), 'edit') ?></td>
</tr>
<tr class="record-detail"><td colspan="6">
    <details class="record-more">
        <summary>Документы и действия <span>Телеграмма, email, файлы · <?= $count_files ?></span></summary>
        <div class="record-tools">
            <section><h3>Подготовить документы</h3><div class="record-tools__buttons">
                <?= uiPostAction('/bulletins/pages/observation_notification.php', 'Файл телеграммы', array('id_report' => $f['id'])) ?>
                <?= uiPostAction('/bulletins/pages/select_areas.php', 'Файлы для email', $recordFields) ?>
                <?= uiPostAction('/bulletins/pages/select_recipient_list_areas.php', 'Email списком', $recordFields) ?>
            </div></section>
            <section><h3>Электронная почта</h3><div class="record-tools__buttons">
                <?php $mailFields = array('id_report' => $f['id'], 'number' => $f['number'], 'folder' => $folder, 'mail_edit' => 'mail_edit'); ?>
                <?= uiPostAction('/bulletins/pages/send_observation_mail.php', 'Рассылка почты', $mailFields, 'report', 'secondary', $count_files == 0) ?>
                <?= uiPostAction('/bulletins/pages/send_observation_recipient_list.php', 'Почта списком', $mailFields, 'report', 'secondary', $count_files == 0) ?>
            </div><?php if ($count_files == 0): ?><p class="record-note">Для рассылки сначала сформируйте файлы.</p><?php endif; ?></section>
            <section><h3>Файлы</h3><div class="record-tools__buttons">
                <?= uiPostAction('/bulletins/pages/download_files.php', 'Скачать файлы', array('area' => $folder, 'info' => $folder), 'del_files') ?>
                <?= uiPostAction('/bulletins/actions/delete_files.php', 'Удалить файлы (' . $count_files . ')', array('area' => $folder), 'del_files', 'danger') ?>
            </div></section>
            <section><h3>Запись</h3><div class="record-tools__buttons">
                <?= uiPostAction('/bulletins/pages/edit_observation.php', 'Удалить запись', array('id_edit' => $f['id'], 'user' => $f['user']), 'delit', 'danger') ?>
            </div></section>
        </div>
    </details>
</td></tr>
</tbody>
