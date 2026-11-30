<section class="form-card">
<h2>Подтвердите удаление записи</h2>
<dl class="record-summary"><dt>Автор</dt><dd><?= uiText($f['user']) ?></dd><dt><?= $editingObservation ? 'Номер' : 'Округ' ?></dt><dd><?= uiText($editingObservation ? $f['number'] : $f['area']) ?></dd></dl>
<div class="confirmation-text"><?= uiText($f['text']) ?></div>
<div class="form-actions"><a class="ui-button" href="<?= uiText($utilityBack) ?>">Отмена</a><?= uiPostAction('', 'Удалить запись', $editingObservation ? array('id_edit' => $f['id'], 'user' => $f['user']) : array('id_edit' => $f['id']), 'drop', 'danger') ?></div>
</section>
