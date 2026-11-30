<?php
require_once __DIR__ . '/../../configuration.php';
require_once __DIR__ . '/../../common/helpers/filesystem.php';
require_once __DIR__ . '/../../common/helpers/presentation.php';

function digestDocumentDirectory()
{
    $date = new DateTime('now', new DateTimeZone(appConfig('timezones', 'local')));
    return appConfig('paths', 'artifacts') . appConfig('artifact_suffixes', 'digest') . $date->format('Y/m/d') . '/';
}

function digestDirectoryCanBeCreated($directory)
{
    $candidate = rtrim($directory, '/\\');
    while (!file_exists($candidate) && dirname($candidate) !== $candidate) {
        $candidate = dirname($candidate);
    }
    return is_dir($candidate) && is_writable($candidate);
}

// Проверка читает файлы и права; записи в БД и архив здесь нет.
function digestDocumentProblems($region, $archiveRoot, $outputDirectory)
{
    $regionLabel = $region === 'skfo' ? 'СКФО' : 'ЮФО';
    $map = rtrim($archiveRoot, '/\\') . '/map_' . $region . '.gif';
    $problems = array();
    if (!is_file($map) || !is_readable($map)) {
        $problems[] = 'Не найдена карта ' . $regionLabel . '. Загрузите карту GIF на странице подготовки выпуска.';
    } else {
        $contents = @file_get_contents($map);
        $image = $contents !== false ? @imagecreatefromstring($contents) : false;
        if ($image === false) {
            $problems[] = 'Не удалось прочитать карту ' . $regionLabel . '. Загрузите исправное изображение GIF.';
        } else { imagedestroy($image); }
    }
    if (!digestDirectoryCanBeCreated($archiveRoot) || !digestDirectoryCanBeCreated($outputDirectory)) {
        $problems[] = 'Архив документов недоступен для записи. Проверьте подключённый каталог и права пользователя PHP.';
    }
    $date = new DateTime('now', new DateTimeZone(appConfig('timezones', 'local')));
    $output = rtrim($outputDirectory, '/\\') . '/digest_' . $region . '_' . $date->format('Y-m-d') . '.rtf';
    if (file_exists($output) && (!is_file($output) || !is_writable($output))) {
        $problems[] = 'Файл готового бюллетеня недоступен для перезаписи. Проверьте права в архиве документов.';
    }
    return $problems;
}

function assertDigestDocumentReady($region)
{
    $problems = digestDocumentProblems($region, appConfig('paths', 'artifacts'), digestDocumentDirectory());
    if ($problems) { throw new RuntimeException(implode(' ', $problems)); }
}

function prepareDigestMap($source, $destination)
{
    $contents = is_file($source) && is_readable($source) ? @file_get_contents($source) : false;
    $image = $contents !== false ? @imagecreatefromstring($contents) : false;
    if ($image === false) { throw new RuntimeException('Карта выпуска отсутствует или повреждена. Загрузите её заново.'); }
    $temporary = $destination . '.tmp-' . uniqid('', true);
    try {
        ensureStorageParent($destination);
        if (!@imagepng($image, $temporary) || !@rename($temporary, $destination)) {
            throw new RuntimeException('Не удалось подготовить карту в архиве документов. Проверьте доступ на запись.');
        }
    } finally {
        imagedestroy($image);
        if (is_file($temporary)) { @unlink($temporary); }
    }
}

function renderDigestDocumentFailure(array $problems)
{
    echo '<section class="empty-state"><h2>Бюллетень не сформирован</h2><ul>';
    foreach ($problems as $problem) { echo '<li>' . uiText($problem) . '</li>'; }
    echo '</ul><p>После устранения причин повторите формирование.</p></section>';
}
