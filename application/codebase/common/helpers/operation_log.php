<?php

function appOperationId()
{
    static $id;
    if ($id === null) {
        $id = uniqid('storm-', true);
    }
    return $id;
}

function logAppOperation($operation, $step, $status, array $details = array())
{
    $event = array(
        'operation_id' => appOperationId(),
        'operation' => $operation,
        'step' => $step,
        'status' => $status,
        'actor' => isset($_SESSION['login']) ? $_SESSION['login'] : null,
    );
    error_log('storm_operation ' . json_encode($event + $details, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR));
}
