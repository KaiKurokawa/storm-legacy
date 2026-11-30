<?php
$number = str_replace(array('/', '|', '\\'), '-', $f['number']);
$recordDate = explode('-', $f['date']);
$recordDay = explode(' ', $recordDate[2]);
$recordFolder = $dir . $artifact_suffixes['nmu'] . $recordDate[0] . '/' . $recordDate[1] . '/' . $recordDay[0] . '/' . $number . '/';
$count_files = count(glob($recordFolder . '*'));
$count_cont_arr = count(explode(';;', $f['contacts_id'])) - 1;
$levelLabels = array('no' => 'НМУ не ожидается', 'yesno' => 'Ограниченный интервал', 'yes1' => '1-я категория', 'yes2' => '2-я категория', 'yes3' => '3-я категория');
$levelLabel = isset($levelLabels[$f['level']]) ? $levelLabels[$f['level']] : $f['level'];
?>
<tbody class="record-group">
<tr class="record-row">
    <td><?= uiTimestamp($f['date']) ?></td>
    <td class="record-number"><?= uiText($f['number']) ?></td>
    <td class="record-content"><div class="record-text"><?= $f['text'] ?></div></td>
    <td><?= uiBadge($levelLabel, $f['level'] === 'no' ? 'success' : 'warm') ?><span class="record-meta"><?= uiText($f['status']) ?></span></td>
    <td class="record-author"><?= uiText($f['user']) ?></td>
    <td class="record-count"><?= $count_cont_arr ?></td>
    <td class="record-controls"><?= uiPostAction('/environment/pages/details.php', 'Подробности', array('id_report' => $f['id'], 'areaMOS' => isset($folderMOS) ? $folderMOS : '', 'chk_dir' => $recordFolder, 'detail' => 'detail')) ?></td>
</tr>
<tr class="record-detail"><td colspan="7">
    <details class="record-more">
        <summary>Файлы и действия <span>Файлов: <?= $count_files ?></span></summary>
        <div class="record-tools record-tools--compact">
            <section><h3>Документы НМУ</h3><div class="record-tools__buttons">
                <?= uiPostAction('/environment/pages/download_files.php', 'Скачать файлы (' . $count_files . ')', array('area' => $recordFolder), 'save_files') ?>
            </div></section>
            <section><h3>Запись</h3><div class="record-tools__buttons">
                <?= uiPostAction('/environment/actions/delete.php', 'Удалить запись', array('id_edit' => $f['id']), 'delit', 'danger') ?>
            </div></section>
        </div>
    </details>
</td></tr>
</tbody>
