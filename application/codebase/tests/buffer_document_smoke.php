<?php

require_once __DIR__ . "/../common/storage/buffer_document.php";

class MemoryBufferStore extends BufferStore
{
    public $saved;

    public function __construct()
    {
    }

    public function load($key)
    {
        return null;
    }

    public function save($key, array $data, $user, $revision = null)
    {
        $this->saved = $data;
        return $revision + 1;
    }
}

function check($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$store = new MemoryBufferStore();
$tree = array(
    'root' => 'weather',
    'node' => array(
        'text' => '',
        'children' => array(
            'warning' => array(
                array(
                    'text' => '',
                    'children' => array(
                        'text' => array(
                            array('text' => 'old', 'children' => array()),
                            array('text' => 'second', 'children' => array()),
                        ),
                    ),
                ),
            ),
        ),
    ),
);

$document = new BufferDocument($store, 'test', $tree, 2);
check((string) $document->warning->text[0] === 'old', 'Чтение поля');
check($document->warning->text[0] == 'old', 'Сравнение со строкой');
check(count($document->warning->text) === 2, 'Повторяющиеся поля');
$document->warning->text[1] = 'updated';
$document->number = '123';
$document->save();
check($store->saved['node']['children']['warning'][0]
    ['children']['text'][1]['text'] === 'updated', 'Запись по индексу');
check($store->saved['node']['children']['number'][0]['text'] === '123',
    'Запись поля');
check($document->revision() === 3, 'Номер ревизии');
echo "Буфер: проверки пройдены.\n";
