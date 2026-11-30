<?php

require_once __DIR__ . "/../common/storage/buffer_document.php";
require_once __DIR__ . "/../digest/helpers/messages.php";

$legend = bufferOpen('MapLegend');
$draft = bufferOpen('skfotest');
$ufoDraft = bufferOpen('ufotest');
$section = bufferOpen('xml/xml_parts/skfo_synoptic.xml');

if ((string) $legend->legend !== 'summer'
    || count($draft->warning->text) === 0
    || bufferMtime('xml/xml_parts/skfo_synoptic.xml') === false
    || count($section->warning->text) === 0
    || strlen(bufferJson($draft)) > 65535
    || strlen(bufferJson($ufoDraft)) > 65535) {
    throw new RuntimeException('Перенесённые буферы не читаются.');
}

$testKey = '__buffer_smoke_test';
$copyKey = '__buffer_smoke_copy';
$publicationId = null;
$messageId = null;
bufferStore()->delete($testKey);
bufferStore()->delete($copyKey);

try {
    bufferStore()->save($testKey, $section->data(), 'test');
    $copy = bufferOpen($testKey);
    $copy->warning->text[0] = 'Проверка буфера';
    bufferWrite($copy);
    $reloaded = bufferOpen($testKey);

    if ((string) $reloaded->warning->text[0] !== 'Проверка буфера'
        || (string) $section->warning->text[0] === 'Проверка буфера') {
        throw new RuntimeException('Разделы сохраняются некорректно.');
    }

    bufferCopy($testKey, $copyKey);

    if ((string) bufferOpen($copyKey)->warning->text[0]
        !== 'Проверка буфера') {
        throw new RuntimeException('Копирование буфера не работает.');
    }

    $publicationId = bufferStore()->publish(
        'test', '0', $copyKey, 'test'
    );

    if (!$publicationId) {
        throw new RuntimeException('Публикация буфера не работает.');
    }

    $_SESSION['login'] = 'test';
    $messageId = write_event('message', array(
        'source' => 'test',
        'message_type' => 'summary',
        'priority' => 'observation',
        'text' => 'Проверка сообщения',
    ));

    if (!$messageId) {
        throw new RuntimeException('Сообщение не сохранилось в БД.');
    }

} finally {
    bufferStore()->delete($testKey);
    bufferStore()->delete($copyKey);

    if ($publicationId !== null) {
        $database = databaseConnection();
        $statement = $database->prepare(
            'DELETE FROM bulletin_revision '
            . 'WHERE id = ? AND area = ? AND published_by = ?'
        );
        $statement->execute(array($publicationId, 'test', 'test'));
    }

    if ($messageId !== null) {
        if (!isset($database)) {
            $database = databaseConnection();
        }
        $statement = $database->prepare(
            'DELETE FROM bulletin_message WHERE id = ? AND created_by = ?'
        );
        $statement->execute(array($messageId, 'test'));
    }
}

echo "Буферы в БД: проверки пройдены.\n";
