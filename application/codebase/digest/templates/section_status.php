<?php
require_once __DIR__ . "/../../common/bootstrap.php";

// Отметка одного раздела после сохранения его буфера.
require_once __DIR__ . "/../../common/storage/buffer_document.php";
useAppTimezone('utc');

$key = bufferKey('xml/xml_parts/' . $file);
$labels = array(
    'agro' => 'Раздел обзора агрометеорологических условий',
    'envwaste' => 'Раздел информации по мониторингу загрязнения окружающей среды',
    'regions' => 'Раздел обзора погоды',
    'rivers' => 'Раздел гидрологической обстановки на реках и водохранилищах',
    'sea' => 'Раздел обзора состояния морей',
    'synoptic' => 'Раздел прогноза погоды',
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

echo "<tr class='parts-status-row $statusClass'><td>$safeLabel</td>"
    . "<td>Изменён: $updated</td></tr>";
