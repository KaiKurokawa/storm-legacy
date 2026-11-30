<section class="form-card">
<h2>Донесение сохранено</h2>
<p>Изменения записаны в базу данных.</p>
<?php if ($archiveStatus === 'unavailable'): ?>
<p class="detail-notice">Каталог документов сейчас недоступен для записи. Текст донесения сохранён, но для подготовки файлов нужно восстановить доступ к архиву.</p>
<?php if (isset($operation)): ?><p class="field-description">Код операции: <?= uiText(appOperationId()) ?></p><?php endif; ?>
<?php elseif ($archiveStatus === 'rename_failed'): ?>
<p class="detail-notice">Номер и текст донесения сохранены. Каталог документов не удалось переименовать; прежние файлы остались на месте.</p>
<?php endif; ?>
<div class="form-actions"><a class="ui-button ui-button--primary" href="/bulletins/pages/observation.php">Вернуться к донесениям</a></div>
</section>
<?php if ($archiveStatus === 'ready'): ?><meta http-equiv="refresh" content="3;URL=/bulletins/pages/observation.php"><?php endif; ?>
