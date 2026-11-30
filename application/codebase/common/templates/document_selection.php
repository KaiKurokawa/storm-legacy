<?php if (!$documentFiles): ?>
<section class="empty-state"><h2>Файлы не найдены</h2><p>Документы ещё не сформированы или больше недоступны.</p></section>
<?php else: ?>
<form class="document-selection" method="POST">
<input type="hidden" name="area" value="<?= uiText($area) ?>">
<div class="table-frame"><table class="ui-table document-table"><colgroup><col><col class="col-date"><col class="col-size"></colgroup><thead><tr><th scope="col"><label><input type="checkbox" checked onchange="var checked=this.checked;this.form.querySelectorAll('input[type=checkbox]').forEach(function(item){item.checked=checked;})"> Все файлы</label></th><th scope="col">Обновлён</th><th scope="col">Размер</th></tr></thead><tbody>
<?php foreach ($documentFiles as $documentFile): ?>
<tr><td><label><input type="checkbox" checked name="file[]" value="<?= uiText($documentFile['name']) ?>"> <?= uiText($documentFile['name']) ?></label></td><td><?= uiTimestamp(date('Y-m-d H:i', $documentFile['mtime'])) ?></td><td><?= uiText(documentFileSize($documentFile['size'])) ?></td></tr>
<?php endforeach; ?>
</tbody></table></div><div class="form-actions"><button type="submit" class="ui-button ui-button--danger" name="delite_files" value="Удалить">Удалить выбранные файлы</button></div>
</form>
<?php endif; ?>
