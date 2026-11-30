<?php
$folder = $dir . $f['user'] . '/' . $f['area'] . '/';
$folderMOS = $dir . $f['user'] . '/MOS/';
$count_files = count(glob($folder . '/*'));
$count_files_mos = count(glob($folderMOS . '*.rtf')) + count(glob($folder . 'MOS/*.pdf'));
$recordFields = array('id_report' => $f['id'], 'area' => $f['area']);
?>
<tbody class="record-group">
<tr class="record-row">
    <td><?= uiTimestamp($f['date_start']) ?></td>
    <td><?= uiTimestamp($f['date_end']) ?></td>
    <td class="record-content"><div class="record-text"><?= nl2br(uiText($f['text'])) ?></div></td>
    <td><?= uiBadge($f['area']) ?></td>
    <td class="record-author"><?= uiText($f['user']) ?></td>
    <td class="record-controls"><?= uiPostAction('/bulletins/pages/edit_warning.php', 'Изменить', array('id_edit' => $f['id']), 'edit') ?></td>
    <td><?= uiBadge($f['public'] == '1' ? 'Опубликовано' : 'Не опубликовано', $f['public'] == '1' ? 'success' : 'neutral') ?></td>
</tr>
<tr class="record-detail"><td colspan="7">
    <details class="record-more">
        <summary>Документы и действия <span>Оповещения, рассылка, файлы</span></summary>
        <div class="record-tools">
            <section><h3>Подготовить оповещение</h3><div class="record-tools__buttons">
                <?= uiPostAction('/bulletins/pages/select_areas.php', 'Оповещение ВСЕ', $recordFields) ?>
                <?= uiPostAction('/bulletins/pages/select_recipient_list_areas.php', 'ВСЕ списком', $recordFields) ?>
                <?= uiPostAction('/bulletins/pages/mos_notification.php', 'Оповещение MOS', $recordFields) ?>
            </div></section>
            <section><h3>Электронная почта</h3><div class="record-tools__buttons">
                <?php $mailFields = array('id_report' => $f['id'], 'areaMOS' => $folderMOS, 'chk_dir' => $folder, 'mail_edit' => 'mail_edit'); ?>
                <?= uiPostAction('/bulletins/pages/send_warning_mail.php', 'Рассылка почты', $mailFields) ?>
                <?= uiPostAction('/bulletins/pages/send_warning_recipient_list.php', 'Почта списком', $mailFields) ?>
            </div></section>
            <section><h3>Файлы <span class="field-hint"><?= $count_files ?></span></h3><div class="record-tools__buttons">
                <?= uiPostAction('/bulletins/pages/download_files.php', 'Скачать файлы', array('area' => $folder, 'areaMOS' => $folderMOS), 'del_files') ?>
                <?= uiPostAction('/bulletins/actions/delete_all_files.php', 'Удалить файлы (' . $count_files . ')', array('area' => $folder), 'del_files', 'danger') ?>
                <?= uiPostAction('/bulletins/actions/delete_mos_files.php', 'Удалить MOS (' . $count_files_mos . ')', array('area' => $folderMOS), 'del_files', 'danger') ?>
            </div></section>
            <section><h3>Запись</h3><div class="record-tools__buttons">
                <?= uiPostAction('/bulletins/pages/edit_warning.php', 'Удалить запись', array('id_edit' => $f['id']), 'delit', 'danger') ?>
            </div><p class="record-note">Публикация на внешний сайт отключена.</p></section>
        </div>
    </details>
</td></tr>
</tbody>
