<?php
function bulletinDocumentLabel($file)
{
    $name = pathinfo($file, PATHINFO_FILENAME);
    $parts = explode('_', $name);
    $id = end($parts);
    if (!ctype_digit((string) $id)) {
        return 'Документ бюллетеня';
    }
    require_once __DIR__ . '/../../common/legacy_database.php';
    $query = mysql_query("SELECT name FROM contacts WHERE id='" . (int) $id . "'");
    $contact = $query ? mysql_fetch_assoc($query) : false;
    return $contact ? $contact['name'] : 'Документ бюллетеня';
}
