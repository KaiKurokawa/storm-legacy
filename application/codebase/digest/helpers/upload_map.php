<?php
require_once __DIR__ . '/../../common/bootstrap.php';
require_once __DIR__ . '/document_requirements.php';
if (!isset($_SESSION['login'])) { header('Location: /common/pages/login.php'); exit; }

function respondToMapUpload($success, $message)
{
    header('Content-Type: text/html; charset=utf-8');
    $response = json_encode(array('success' => $success, 'message' => $message), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    echo '<script>window.parent.onResponse(' . $response . ');</script>';
    exit;
}
if (!isset($_FILES['loadfile']) || $_FILES['loadfile']['error'] !== UPLOAD_ERR_OK) {
    respondToMapUpload(false, 'Выберите изображение карты GIF. Файл не загружен.');
}
$temporaryMap = $_FILES['loadfile']['tmp_name'];
$imageInfo = @getimagesize($temporaryMap);
if (!$imageInfo || $imageInfo[2] !== IMAGETYPE_GIF) {
    respondToMapUpload(false, 'Для карты нужен исправный файл GIF.');
}
$destination = appConfig('paths', 'artifacts') . 'map_' . $digestRegion . '.gif';
try {
    ensureStorageParent($destination);
    if (!@move_uploaded_file($temporaryMap, $destination)) {
        respondToMapUpload(false, 'Не удалось сохранить карту. Проверьте доступ на запись в архив документов.');
    }
} catch (RuntimeException $exception) {
    respondToMapUpload(false, 'Каталог документов недоступен для записи. Карту не удалось сохранить.');
}
require_once __DIR__ . '/../../common/storage/buffer_document.php';
$legend = BufferDocument::load(BufferStore::fromEnvironment(), 'MapLegend');
$legend->legend = isset($_POST['mapLegend']) && $_POST['mapLegend'] === 'winter' ? 'winter' : 'summer';
$legend->save();
respondToMapUpload(true, 'Карта загружена. Можно формировать бюллетень.');
