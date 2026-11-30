<?php
require_once __DIR__ . '/../common/mail/outgoing.php';

/* ====================================================================== */
/* Частичная рассылка и сохранность документов                             */
/* ====================================================================== */
/* Все результаты SMTP задаются локально, соединения не открываются. */
function checkOutgoing($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}
function outgoingFixture($recipient, $filename, $contents)
{
    $GLOBALS['mailCalls'][] = $recipient;
    checkOutgoing(is_file($GLOBALS['mailArchive'] . '/' . $filename),
        'Копия должна существовать до SMTP');
    return array($GLOBALS['mailOutcome'], '');
}
$root = sys_get_temp_dir() . '/storm-doc-mail-' . uniqid('', true);
$source = $root . '/pending';
$archive = $root . '/archive';
ensureStorageDirectory($source);
$GLOBALS['mailCalls'] = array();
$GLOBALS['mailArchive'] = $archive;
$GLOBALS['mailOutcome'] = 'accepted';
$first = 'one@example.invalid';
$second = 'two@example.invalid';
$document = $source . '/selected.pdf';
try {
    file_put_contents($document, 'PDF document');
    file_put_contents($source . '/selected.rtf', 'RTF original');
    file_put_contents($source . '/other.pdf', 'Unselected document');
    $send = function ($recipient) use ($document, $archive) {
        return sendArchivedAttachment($document, 'selected.pdf', $recipient,
            $archive, 'outgoingFixture');
    };
    checkOutgoing($send($first)[0] === 'accepted', 'Первый адресат');
    $GLOBALS['mailOutcome'] = 'failed';
    checkOutgoing($send($second)[0] === 'failed', 'Отказ второго адресата');
    $blocked = false;
    try {
        completeOutgoingDocument($document, array($first, $second), $archive);
    } catch (Exception $error) { $blocked = true; }
    checkOutgoing($blocked && is_file($document) && is_file($archive . '/' . basename($document)),
        'Исходник и архивная копия сохраняются при частичной отправке');
    $calls = count($GLOBALS['mailCalls']);
    checkOutgoing($send($first)[0] === 'accepted'
        && count($GLOBALS['mailCalls']) === $calls, 'Принятый адресат не получает дубль');
    $GLOBALS['mailOutcome'] = 'accepted';
    checkOutgoing($send($second)[0] === 'accepted', 'Повтор после известного отказа');
    completeOutgoingDocument($document, array($first, $second), $archive);
    checkOutgoing(is_file($document) && is_file($archive . '/' . basename($document))
        && is_file($source . '/selected.rtf') && is_file($source . '/other.pdf'),
        'Исходники и архивная копия остаются после успешной отправки');
    $calls = count($GLOBALS['mailCalls']);
    checkOutgoing($send($first)[0] === 'accepted'
        && count($GLOBALS['mailCalls']) === $calls, 'Повтор POST с сохранённым исходником');

    foreach (array('unknown', 'sending', '') as $outcome) {
        $name = 'uncertain-' . strlen($outcome) . '.rtf';
        $path = $source . '/' . $name;
        file_put_contents($path, 'RTF uncertain');
        $GLOBALS['mailOutcome'] = 'unknown';
        if ($outcome !== 'unknown') {
            $state = outgoingMailStatePath($archive, $name, 'RTF uncertain', $first);
            file_put_contents($state, $outcome);
        }
        $result = sendArchivedAttachment($path, $name, $first, $archive, 'outgoingFixture');
        $calls = count($GLOBALS['mailCalls']);
        $retry = sendArchivedAttachment($path, $name, $first, $archive, 'outgoingFixture');
        checkOutgoing($result[0] === 'unknown' && $retry[0] === 'unknown'
            && count($GLOBALS['mailCalls']) === $calls && is_file($path),
            'Неизвестный исход и оборванная запись блокируют повтор');
    }

    $GLOBALS['mailOutcome'] = 'accepted';
    $name = 'changed.rtf';
    file_put_contents($source . '/' . $name, 'first version');
    sendArchivedAttachment($source . '/' . $name, $name, $first, $archive, 'outgoingFixture');
    file_put_contents($source . '/' . $name, 'second version');
    $blocked = false;
    try {
        completeOutgoingDocument($source . '/' . $name, array($first), $archive);
    } catch (Exception $error) { $blocked = true; }
    $calls = count($GLOBALS['mailCalls']);
    $result = sendArchivedAttachment($source . '/' . $name, $name, $first, $archive, 'outgoingFixture');
    checkOutgoing($blocked && $result[0] === 'failed'
        && count($GLOBALS['mailCalls']) === $calls
        && file_get_contents($archive . '/' . $name) === 'first version'
        && file_get_contents($source . '/' . $name) === 'second version',
        'Изменённый документ и архивная коллизия сохраняются');

    file_put_contents($root . '/unavailable', 'not a directory');
    $calls = count($GLOBALS['mailCalls']);
    $result = sendArchivedAttachment($source . '/other.pdf', 'other.pdf', $first,
        $root . '/unavailable', 'outgoingFixture');
    checkOutgoing($result[0] === 'failed' && count($GLOBALS['mailCalls']) === $calls
        && is_file($source . '/other.pdf'), 'Без архива отправки нет');
    symlink($source . '/other.pdf', $source . '/link.pdf');
    $result = sendArchivedAttachment($source . '/link.pdf', 'link.pdf', $first,
        $archive, 'outgoingFixture');
    checkOutgoing($result[0] === 'failed' && count($GLOBALS['mailCalls']) === $calls,
        'Ссылка не отправляется');
    checkOutgoing(!outgoingDocumentNameValid('../other.pdf')
        && !outgoingDocumentNameValid("file.pdf\n"), 'Проверка имени файла');
} finally {
    $items = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(
        $root, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($items as $item) {
        if ($item->isDir() && !$item->isLink()) rmdir($item->getPathname());
        else unlink($item->getPathname());
    }
    rmdir($root);
}
echo "Исходящие документы: частичная рассылка, повторы, архив и сохранение исходников проверены.\n";
