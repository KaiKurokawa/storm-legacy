<?php
$creating = isset($creationSections);
$observationTypes = array(
    'WWRS40 RURD' => 'WWRS40 RURD  - Предупреждение Прогноз возникновения СГЯ (включая прогнозы 1-2,3 сутки, содержащие прогноз ОЯ и СГЯ) ',
    'WWRS41 RURD' => 'WWRS41 RURD  - Уточнение к предупреждению о возникновении СГЯ',
    'NWRS42 RURD' => 'NWRS42 RURD  - Отмена предупреждения о СГЯ',
    'WWRS43 RURD' => 'WWRS43 RURD  - Оповещение о возникновении СГЯ, включая предупреждение (прогноз) о дальнейшем его развитии',
    'NWRS44 RURD' => 'NWRS44 RURD  - Донесение об окончании СГЯ, включая информацию о предупредительных
	мерах по сниж. ущерба и нанесенном ущербе',
    'WWRS45 RURD' => 'WWRS45 RURD  - Донесение о развитии СГЯ и влиянии его на производственную деятельность (если СГЯ продолжается несколько суток)',
    'WWRS46 RURD' => 'WWRS46 RURD  - Предупреждение (прогноз) о РИП',
    'WWRS47 RURD' => 'WWRS47 RURD  - Оповещение о состоявщемся РИП',
    'WWRS48 RURD' => 'WWRS48 RURD  - Доклад о неблагоприятных гидромет. условиях сохраняющихся в течении длительного времени',
    'WORS50 RURD' => 'WORS50 RURD  - Предупреждение (прогноз) о возникновении или оповещение о возникшем стихийном гелиогеофизическом явлении',
    'WORS51 RURD' => 'WORS51 RURD  - Оповещение об экстримально высоком уровне загрязнения (ЭВЗ) окружающей среды',
); ?>
<form class="form-card" method="POST">
<?php if ($creating) require __DIR__ . '/creation_section.php'; ?>
<input type="hidden" name="date" value="<?= uiText($date_now) ?>">
<label class="ui-field">Исходящий номер<input type="text" name="number" value="<?= uiText($f['number']) ?>"></label>
<label class="ui-field">Тип донесения<select name="type"<?= $creating ? ' required' : '' ?>><?php if ($creating): ?><option value="">Выберите тип донесения</option><?php endif; ?><?php foreach ($observationTypes as $value => $label): ?><option value="<?= uiText($value) ?>"<?= $f['type'] === $value ? ' selected' : '' ?>><?= uiText($label) ?></option><?php endforeach; ?></select></label>
<label class="ui-field">Текст донесения<span class="field-description">Ctrl + Shift + Z — вставить символ °</span><textarea id="textareaid" name="text" rows="12"><?= uiText($f['text']) ?></textarea></label>
<?php if (!$creating): ?>
<input type="hidden" name="id_edit" value="<?= uiText($f['id']) ?>"><input type="hidden" name="text_old" value="<?= uiText($f['text']) ?>"><input type="hidden" name="number_old" value="<?= uiText($f['number']) ?>"><input type="hidden" name="user" value="<?= uiText($f['user']) ?>">
<?php endif; ?>
<div class="form-actions"><a class="ui-button" href="/bulletins/pages/observation.php">Отмена</a><button type="submit" class="ui-button ui-button--primary" name="<?= $creating ? 'inf_add' : 'updatepost' ?>" value="Сохранить"><?= $creating ? 'Сохранить' : 'Сохранить изменения' ?></button></div>
</form>
