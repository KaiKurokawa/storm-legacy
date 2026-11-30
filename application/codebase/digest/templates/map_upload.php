<?php
require_once __DIR__ . '/../helpers/document_requirements.php';
// $digestRegion задаётся страницей; имена полей и обработчики прежние.
$mapRegionName = $digestRegion === 'skfo' ? 'СКФО' : 'ЮФО';
$mapUploadAction = $digestRegion === 'skfo'
    ? '/digest/actions/upload_skfo_map.php' : '/digest/actions/upload_ufo_map.php';
$mapProblems = digestDocumentProblems($digestRegion, appConfig('paths', 'artifacts'), digestDocumentDirectory());
?>
<section class="digest-card map-upload" aria-labelledby="map-upload-title">
    <h2 id="map-upload-title">Карта по <?= $mapRegionName ?></h2>
    <div id="map-upload-status" class="map-upload__status" role="status">
    <?php if ($mapProblems): ?><div class="detail-notice"><strong>Для формирования бюллетеня</strong><ul><?php foreach ($mapProblems as $mapProblem): ?><li><?= uiText($mapProblem) ?></li><?php endforeach; ?></ul><p>Данные выпуска можно заполнять и сохранять.</p></div><?php else: ?><p class="map-upload__ready">Карта загружена. Архив доступен для записи.</p><?php endif; ?>
    </div>
    <form action="<?= $mapUploadAction ?>" target="rFrame" method="POST" enctype="multipart/form-data">
        <label class="field-label" for="map-file">Изображение карты <span class="field-hint">GIF</span></label>
        <input id="map-file" type="file" name="loadfile" accept="image/gif">
        <fieldset class="map-upload__legend">
            <legend>Условные обозначения</legend>
            <label><input type="radio" name="mapLegend" value="summer" <?= $mapLegend_summer ?>> Летние</label>
            <label><input type="radio" name="mapLegend" value="winter" <?= $mapLegend_winter ?>> Зимние</label>
        </fieldset>
        <div class="form-actions"><input type="submit" class="ui-button ui-button--secondary" value="Загрузить карту"></div>
    </form>
</section>
