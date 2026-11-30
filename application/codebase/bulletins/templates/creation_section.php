<?php if (count($creationSections) === 1): ?>
<p class="ui-field">Раздел <strong><?= uiText(reset($creationSections)) ?></strong></p>
<?php else: ?>
<label class="ui-field">Раздел
    <select name="chk_user" required>
        <option value="">Выберите раздел</option>
        <?php foreach ($creationSections as $value => $label): ?>
        <option value="<?= uiText($value) ?>"<?= $chk_user === $value ? ' selected' : '' ?>><?= uiText($label) ?></option>
        <?php endforeach; ?>
    </select>
</label>
<?php endif; ?>
