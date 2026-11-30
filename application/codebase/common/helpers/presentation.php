<?php

// Только представление: общие реквизиты, отметки и прежние POST-действия.
function uiText($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function uiTimestamp($value)
{
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}:\d{2}(?::\d{2})?))?$/', trim($value), $date)) {
        return uiText($value);
    }
    return '<time class="record-date" datetime="' . uiText(str_replace(' ', 'T', $value)) . '">'
        . $date[3] . '.' . $date[2] . '.' . $date[1]
        . (isset($date[4]) ? '<span>' . $date[4] . '</span>' : '') . '</time>';
}

function uiBadge($label, $variant = 'neutral')
{
    return '<span class="ui-badge ui-badge--' . uiText($variant) . '">' . uiText($label) . '</span>';
}

function uiPostAction($action, $label, array $fields, $name = 'report', $variant = 'secondary', $disabled = false)
{
    $html = '<form class="record-action" action="' . uiText($action) . '" method="POST">';
    foreach ($fields as $field => $value) {
        $html .= '<input type="hidden" name="' . uiText($field) . '" value="' . uiText($value) . '">';
    }
    return $html . '<button class="ui-button ui-button--' . uiText($variant) . '" type="submit" name="'
        . uiText($name) . '" value="' . uiText($label) . '"' . ($disabled ? ' disabled' : '') . '>'
        . uiText($label) . '</button></form>';
}
