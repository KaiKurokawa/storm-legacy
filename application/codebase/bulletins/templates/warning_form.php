<?php
$warningEnd = explode(' ', $f['date_end']);
$creating = isset($creationSections);
$warningAreas = array('RO' => 'Ростовская область', 'UFO' => 'ЮФО', 'SKFO' => 'СКФО', 'CHR' => 'Чечня', 'AZOV' => 'Азовское море', 'ZPR' => 'Запорожье', 'HRS' => 'Херсон', 'RSO' => 'РСО', 'ING' => 'Ингушетия', 'KALM' => 'Калмыкия', 'MOS' => 'МОС');
?>
<form class="form-card" method="POST">
<?php if ($creating) require __DIR__ . '/creation_section.php'; ?>
<div class="field-grid">
<label class="ui-field">Дата начала<input type="date" name="date_start" value="<?= uiText($f['date_start']) ?>"></label>
<label class="ui-field">Дата окончания<input type="date" name="date_end" value="<?= uiText($warningEnd[0]) ?>"<?= $creating ? ' required' : '' ?>></label>
<label class="ui-field">Время окончания<input type="time" name="time_end" value="<?= uiText(isset($warningEnd[1]) ? $warningEnd[1] : '') ?>"></label>
</div>
<label class="ui-field">Зона действия<select name="area"<?= $creating ? ' required' : '' ?>><?php if ($creating): ?><option value="">Выберите зону действия</option><?php endif; ?><?php foreach ($warningAreas as $value => $label): ?><option value="<?= uiText($value) ?>"<?= $f['area'] === $value ? ' selected' : '' ?>><?= uiText($label) ?></option><?php endforeach; ?></select></label>
<label class="ui-field">Текст опасного явления<span class="field-description">Ctrl + Shift + Z — вставить символ °</span><textarea id="textareaid" name="warning" rows="12"><?= uiText($f['text']) ?></textarea></label>
<?php if (!$creating): ?><input type="hidden" name="id_edit" value="<?= uiText($f['id']) ?>"><?php endif; ?>
<div class="form-actions"><a class="ui-button" href="/bulletins/pages/warning.php">Отмена</a><button class="ui-button ui-button--primary" name="updatepost" value="Сохранить" type="submit"><?= $creating ? 'Сохранить' : 'Сохранить изменения' ?></button></div>
</form>
