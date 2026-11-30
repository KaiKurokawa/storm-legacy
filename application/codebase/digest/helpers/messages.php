<?php
require_once __DIR__ . "/../../common/bootstrap.php";

/* ====================================================================== */
/* Сообщения разделов бюллетеня                                            */
/* ====================================================================== */
/*
 * Текст сообщения и его признаки записываются в отдельные поля MariaDB.
 * Текущий буфер раздела сохраняется через bufferWrite() независимо от них.
 */

require_once __DIR__ . "/../../common/storage/buffer_document.php";

function write_event($event_type, $payload)
{
    if (!is_array($payload)) {
        throw new InvalidArgumentException('Неверный формат сообщения.');
    }

    $fields = array('source', 'message_type', 'priority', 'text');
    foreach ($fields as $field) {
        if (!isset($payload[$field]) || !is_string($payload[$field])) {
            throw new InvalidArgumentException('Не заполнено поле ' . $field);
        }
    }

    $user = isset($_SESSION['login']) ? $_SESSION['login'] : 'unknown';
    $address = isset($_SERVER['REMOTE_ADDR'])
        ? $_SERVER['REMOTE_ADDR'] : null;

    return bufferStore()->recordMessage(
        $event_type,
        $payload['source'],
        $payload['message_type'],
        $payload['priority'],
        $payload['text'],
        $user,
        $address
    );
}
