<section class="document-section">
<h2><?= uiText($documentListTitle) ?> <span class="section-count"><?= count($documentFiles) ?></span></h2>
<?php if (!$documentFiles): ?>
<div class="empty-state"><h3>Файлы не найдены</h3><p>Документы ещё не сформированы или больше недоступны.</p></div>
<?php else: ?>
<div class="table-frame"><table class="ui-table document-table"><colgroup><col><col><col class="col-date"><col class="col-size"><col class="col-actions"></colgroup>
<thead><tr><th scope="col">Имя файла</th><th scope="col">Документ / получатель</th><th scope="col">Обновлён</th><th scope="col">Размер</th><th scope="col">Действия</th></tr></thead><tbody>
<?php foreach ($documentFiles as $documentFile): ?>
<tr><td><?= uiText($documentFile['name']) ?></td><td><?= uiText(call_user_func($documentLabel, $documentFile['name'])) ?></td><td><?= uiTimestamp(date('Y-m-d H:i', $documentFile['mtime'])) ?></td><td><?= uiText(documentFileSize($documentFile['size'])) ?></td><td><?= uiPostAction('/common/actions/download.php', 'Скачать', array('filename' => $documentFile['path']), 'download') ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
</section>
