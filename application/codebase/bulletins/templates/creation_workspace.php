<div class="creation-workspace">
    <?php require __DIR__ . '/' . $creationForm; ?>
    <section class="form-card creation-aspd" aria-labelledby="creation-aspd-title"
        data-api-url="<?= uiText(appConfig('aspd', 'api_url')) ?>">
        <h2 id="creation-aspd-title">Сообщения АСПД</h2>
        <form class="creation-aspd-filter" data-aspd-period>
            <label class="ui-field">С <input type="date" name="start_date" required></label>
            <label class="ui-field">По <input type="date" name="end_date" required></label>
            <button type="submit" class="ui-button">Показать</button>
        </form>
        <form class="creation-aspd-filter" data-aspd-search role="search" aria-label="Поиск сообщений АСПД">
            <label class="ui-field">Поиск по всему архиву <input type="search" name="query" minlength="3"></label>
            <button type="submit" class="ui-button">Найти</button>
        </form>
        <p class="field-description" data-aspd-status role="status"></p>
        <div class="creation-aspd-update" data-aspd-update hidden>
            <span role="status">Список сообщений обновился.</span>
            <button type="button" class="ui-button">Обновить список</button>
        </div>
        <p class="field-description" data-aspd-draft-status role="status"></p>
        <div class="creation-aspd-list"></div>
        <noscript>Для просмотра сообщений АСПД включите JavaScript.</noscript>
    </section>
</div>
<template id="creation-aspd-message">
    <details class="record-more" name="creation-aspd-message">
        <summary>
            <strong data-aspd-index></strong><span data-aspd-time></span>
            <span class="creation-aspd-sender" data-aspd-sender></span>
        </summary>
        <div class="creation-aspd-detail">
            <div class="creation-aspd-controls">
                <button type="button" class="ui-button" data-aspd-prev aria-label="Предыдущее сообщение" title="Предыдущее сообщение">↑</button>
                <button type="button" class="ui-button" data-aspd-next aria-label="Следующее сообщение" title="Следующее сообщение">↓</button>
                <label><input type="checkbox" data-aspd-normalized> Нормализованный вид</label>
            </div>
            <dl class="creation-aspd-meta">
                <dt>Заголовок</dt><dd data-aspd-header></dd>
                <dt>Маршрут</dt><dd data-aspd-routing></dd>
            </dl>
            <div class="creation-aspd-lines" data-aspd-lines></div>
            <p class="creation-aspd-signature"><strong>Подпись</strong> <span data-aspd-signature></span></p>
        </div>
    </details>
</template>
<template id="creation-aspd-line">
    <div class="creation-aspd-line">
        <button type="button" class="ui-button" aria-label="Добавить строку в черновик" title="Добавить строку в черновик">+</button>
        <span></span>
    </div>
</template>
<script src="/data/static/scripts/creation-aspd.js" defer></script>
