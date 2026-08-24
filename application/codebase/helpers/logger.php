<?php

/**
 * Writes an atomic event to a file-based event store.
 *
 * This is a temporary storage layer used instead of a database.
 * The goal is to validate message structure, event flow,
 * and document aggregation logic before introducing a real backend.
 *
 * Each event is written as a standalone JSON file.
 * Later this structure can be replaced with a database table
 * without changing the higher-level aggregation logic.
 */
function write_event($event_type, $payload)
{
    /*
     * Directory layout (temporary, DB substitute):
     *
     * logs/
     *   events/
     *     2026-04-30/
     *       $event_type/
     *         063012_abcd1234.json
     *         071455_efgh5678.json
     *
     * The date-based partition allows simple filtering by reporting period.
     * In the database version, this will become a timestamp range query.
     */

    $basePath = '/var/log/stormcast/synoptic/events';

    $datePart = date('Y-m-d');       // reporting day
    $timePart = date('His');         // sortable within the day

    $eventPath = $basePath . '/' . $datePart . '/' . $event_type;

    if (!is_dir($eventPath)) {
        mkdir($eventPath, 0755, true);
    }

    $fileName = sprintf(
        '%s_%s.json',
        $timePart,
        uniqid('', true)
    );

    $event = [
        // Transport layer
        'timestamp'       => date(DATE_ATOM),
        'event_type'      => $event_type,
        'user'            => isset($_SESSION['login']) ? $_SESSION['login'] : 'unknown',
        'remote_address'  => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : null,

        // Domain layer
        'payload'         => $payload,
    ];

    file_put_contents(
        $eventPath . '/' . $fileName,
        json_encode($event, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
    );
}
