<?php if (!$documentFiles): ?>
<section class="empty-state"><h2>Файлы не найдены</h2><p>Документы ещё не сформированы или больше недоступны.</p></section>
<?php else: ?>
<div class="table-frame"><table class="ui-table document-table"><colgroup><col><col><col class="col-date"><col class="col-actions"></colgroup><thead><tr><th scope="col">Имя</th><th scope="col">Документ</th><th scope="col">Обновлён</th><th scope="col">Действия</th></tr></thead><tbody>
<?php foreach ($documentFiles as $documentFile): ?>
<tr><td><?= uiText($documentFile['name']) ?></td><td><?= $documentFile['directory'] ? uiBadge('Каталог') : uiText(nmuDocumentLabel($documentFile['name'])) ?></td><td><?= uiTimestamp(date('Y-m-d H:i', $documentFile['mtime'])) ?></td><td>
<?php if ($documentFile['directory']): ?>
<?= uiPostAction('', 'Открыть', array('areazone' => $documentFile['path']), 'open') ?>
<form class="record-action" method="POST" onsubmit="return confirm('Удалить каталог и все вложенные файлы?')"><input type="hidden" name="areazone" value="<?= uiText($documentFile['path']) ?>"><button type="submit" class="ui-button ui-button--danger" name="delite_files" value="Удалить папку">Удалить каталог</button></form>
<?php else: ?>
<?= uiPostAction('/common/actions/download.php', 'Скачать', array('filename' => $documentFile['path']), 'download') ?>
<?php endif; ?>
</td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
