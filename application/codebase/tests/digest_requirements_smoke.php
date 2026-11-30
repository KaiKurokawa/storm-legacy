<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/digest/helpers/document_requirements.php';
$root = sys_get_temp_dir() . '/digest-requirements-' . uniqid('', true);
mkdir($root);
function digestAssert($condition, $message)
{
    if (!$condition) { throw new RuntimeException($message); }
}
try {
    $output = $root . '/digest/2026/12/02';
    $missing = digestDocumentProblems('skfo', $root, $output);
    digestAssert(count($missing) === 1 && strpos($missing[0], 'Не найдена карта СКФО') !== false, 'Пустой архив не распознан');
    digestAssert(!file_exists($root . '/digest'), 'Проверка создала каталог');
    file_put_contents($root . '/map_skfo.gif', 'invalid');
    digestAssert(strpos(implode(' ', digestDocumentProblems('skfo', $root, $output)), 'исправное изображение') !== false, 'Повреждённая карта не распознана');
    $image = imagecreatetruecolor(4, 4);
    imagegif($image, $root . '/map_skfo.gif');
    imagedestroy($image);
    digestAssert(digestDocumentProblems('skfo', $root, $output) === array(), 'Неверная ошибка готовности');
    prepareDigestMap($root . '/map_skfo.gif', $root . '/map_skfo.png');
    $info = getimagesize($root . '/map_skfo.png');
    digestAssert($info[2] === IMAGETYPE_PNG, 'Не подготовлена PNG-карта');
    $previous = file_get_contents($root . '/map_skfo.png');
    try { prepareDigestMap($root . '/missing.gif', $root . '/map_skfo.png'); throw new Exception('Нет ошибки отсутствующей карты'); }
    catch (RuntimeException $expected) {}
    digestAssert(file_get_contents($root . '/map_skfo.png') === $previous, 'Предыдущая карта повреждена');
    file_put_contents($root . '/blocked', 'file');
    digestAssert(strpos(implode(' ', digestDocumentProblems('skfo', $root, $root . '/blocked/digest')), 'недоступен для записи') !== false, 'Недоступное вложение не распознано');
    echo "Дайджест: пустой архив, отсутствующая/повреждённая карта, конвертация и недоступное вложение проверены без БД.\n";
} finally {
    foreach (array('map_skfo.gif','map_skfo.png','blocked') as $name) { if (is_file($root.'/'.$name)) unlink($root.'/'.$name); }
    rmdir($root);
}
