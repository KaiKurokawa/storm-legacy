<?php
require_once __DIR__ . "/../../common/bootstrap.php";

// Показываем время изменения буферов разделов перед сборкой выпуска.
require_once __DIR__ . "/../../common/storage/buffer_document.php";
useAppTimezone('utc');

$partsRegion = isset($digestRegion) && $digestRegion === 'skfo' ? 'skfo' : 'ufo';
echo '<h2 class="parts-panel__title">Готовность разделов</h2>'
    . '<p class="parts-panel__hint"><span class="status-dot status-dot--current" aria-hidden="true"></span>'
    . ' Зелёная отметка — обновлено сегодня</p>'
    . '<ul class="parts-status" aria-label="Время обновления разделов">';

foreach (bufferStore()->listKeys('xml_parts/') as $row) {
    $key = $row['buffer_key'];
    if (strpos($key, 'xml_parts/' . $partsRegion . '_') !== 0) {
        continue;
    }
    $labels = array(
        'agro' => 'Агрометеорология',
        'envwaste' => 'Загрязнение среды',
        'regions' => 'Обзор погоды',
        'rivers' => 'Реки и водохранилища',
        'sea' => 'Состояние морей',
        'synoptic' => 'Прогноз погоды',
    );
    $suffix = substr($key, strpos($key, '/') + 1);
    $suffix = preg_replace('/^(ufo|skfo)_/', '', $suffix);
    $label = isset($labels[$suffix]) ? $labels[$suffix] : $suffix;

    $mtime = bufferMtime($key);
    $statusClass = date('Y-m-d', $mtime) === date('Y-m-d')
        ? 'parts-current' : 'parts-old';
    $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
    $day = date('Y-m-d', $mtime);
    if ($day === date('Y-m-d')) {
        $updated = 'Сегодня, ' . date('H:i', $mtime);
    } elseif ($day === date('Y-m-d', strtotime('-1 day'))) {
        $updated = 'Вчера, ' . date('H:i', $mtime);
    } else {
        $updated = date('d.m.Y H:i', $mtime);
    }

    $statusLabel = $statusClass === 'parts-current'
        ? 'Обновлено сегодня' : 'Данные за предыдущую дату';
    echo "<li class='$statusClass'><span class='status-dot' role='img' aria-label='$statusLabel'></span>"
        . "<div><span class='parts-status__label'>$safeLabel</span>"
        . '<time datetime="' . date('c', $mtime) . '">' . $updated . '</time></div></li>';
}

echo '</ul>';
