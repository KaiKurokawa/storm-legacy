<?php
require_once __DIR__ . "/../bootstrap.php";

/* ====================================================================== */
/* Дерево полей буфера                                                     */
/* ====================================================================== */
/*
 * Одинаковые поля образуют упорядоченный список. Это сохраняет смысл
 * индексов в старых формах, а содержимое хранится как JSON в MariaDB.
 */

require_once __DIR__ . "/buffer_store.php";

class BufferNode
{
    protected $node;

    public function __construct(array &$node)
    {
        $this->node =& $node;
    }

    public function __get($name)
    {
        return new BufferNodeList($this, $name);
    }

    public function __set($name, $value)
    {
        $list = new BufferNodeList($this, $name);
        $list[0] = $value;
    }

    public function __toString()
    {
        return isset($this->node['text'])
            ? (string) $this->node['text'] : '';
    }

    public function &children()
    {
        if (!isset($this->node['children'])) {
            $this->node['children'] = array();
        }

        return $this->node['children'];
    }

    public function setText($value)
    {
        $this->node['text'] = (string) $value;
        $this->node['children'] = array();
    }
}

class BufferNodeList implements ArrayAccess, IteratorAggregate, Countable
{
    private $parent;
    private $name;

    public function __construct(BufferNode $parent, $name)
    {
        $this->parent = $parent;
        $this->name = $name;
    }

    public function __get($name)
    {
        $first = $this[0];
        return $first->$name;
    }

    public function __set($name, $value)
    {
        $first = $this[0];
        $first->$name = $value;
    }

    public function __toString()
    {
        $first = $this[0];
        return (string) $first;
    }

    public function offsetExists($offset)
    {
        $children =& $this->parent->children();
        return isset($children[$this->name][$offset]);
    }

    public function offsetGet($offset)
    {
        $children =& $this->parent->children();

        if (!isset($children[$this->name])) {
            $children[$this->name] = array();
        }

        if (!isset($children[$this->name][$offset])) {
            $children[$this->name][$offset] = array(
                'text' => '',
                'children' => array(),
                'attributes' => array(),
            );
        }

        return new BufferNode($children[$this->name][$offset]);
    }

    public function offsetSet($offset, $value)
    {
        $children =& $this->parent->children();

        if (!isset($children[$this->name])) {
            $children[$this->name] = array();
        }

        if ($offset === null) {
            $offset = count($children[$this->name]);
        }

        $node = $this[$offset];
        $node->setText($value);
    }

    public function offsetUnset($offset)
    {
        $children =& $this->parent->children();
        unset($children[$this->name][$offset]);
        $children[$this->name] = array_values($children[$this->name]);
    }

    public function getIterator()
    {
        $children =& $this->parent->children();
        $items = isset($children[$this->name])
            ? $children[$this->name] : array();
        $nodes = array();

        foreach (array_keys($items) as $index) {
            $nodes[] = $this[$index];
        }

        return new ArrayIterator($nodes);
    }

    public function count()
    {
        $children =& $this->parent->children();
        return isset($children[$this->name])
            ? count($children[$this->name]) : 0;
    }

    public function clear()
    {
        $children =& $this->parent->children();
        $children[$this->name] = array();
    }
}

class BufferDocument extends BufferNode
{
    private $tree;
    private $key;
    private $revision;
    private $store;

    public function __construct(BufferStore $store, $key, array $tree,
        $revision)
    {
        $this->store = $store;
        $this->key = $key;
        $this->revision = $revision;
        $this->tree = $tree;
        parent::__construct($this->tree['node']);
    }

    public static function load(BufferStore $store, $key)
    {
        $row = $store->load($key);

        if ($row === null || !isset($row['data']['node'])) {
            throw new RuntimeException('Буфер не найден: ' . $key);
        }

        return new self($store, $key, $row['data'], $row['revision']);
    }

    public function save()
    {
        $this->revision = $this->store->save(
            $this->key,
            $this->tree,
            isset($_SESSION['login']) ? $_SESSION['login'] : 'unknown',
            $this->revision
        );
    }

    public function data()
    {
        return $this->tree;
    }

    public function revision()
    {
        return $this->revision;
    }
}

function bufferStore()
{
    static $store = null;

    if ($store === null) {
        $store = BufferStore::fromEnvironment();
    }

    return $store;
}

function bufferKey($path)
{
    $path = str_replace('\\', '/', $path);

    /* Ключи из bulletin_buffer уже не являются файловыми путями. */
    if (strpos($path, 'xml_parts/') === 0) {
        return $path;
    }

    $position = strrpos($path, '/xml/');

    if ($position !== false) {
        $path = substr($path, $position + 5);

    } elseif (strpos($path, 'xml/') === 0) {
        $path = substr($path, 4);

    } elseif (strpos($path, '/') !== false) {
        $path = basename($path);
    }

    if (substr($path, -4) === '.xml') {
        $path = substr($path, 0, -4);
    }

    return $path;
}

function bufferOpen($path)
{
    return BufferDocument::load(bufferStore(), bufferKey($path));
}

function bufferWrite(BufferDocument $document)
{
    $document->save();
}

function bufferJson(BufferDocument $document)
{
    $json = json_encode($document->data());

    if ($json === false) {
        throw new RuntimeException('Буфер содержит некорректный текст.');
    }

    return $json;
}

function bufferExists($path)
{
    return bufferStore()->load(bufferKey($path)) !== null;
}

function bufferMtime($path)
{
    $buffer = bufferStore()->load(bufferKey($path));

    if (!$buffer) {
        return false;
    }

    $date = DateTime::createFromFormat(
        'Y-m-d H:i:s', $buffer['updated_at'], new DateTimeZone(appConfig('timezones', 'utc'))
    );
    return $date ? $date->getTimestamp() : false;
}

function bufferCopy($source, $destination)
{
    $buffer = bufferStore()->load(bufferKey($source));

    if (!$buffer) {
        return false;
    }

    $target = bufferStore()->load(bufferKey($destination));
    bufferStore()->save(
        bufferKey($destination),
        $buffer['data'],
        isset($_SESSION['login']) ? $_SESSION['login'] : 'unknown',
        $target ? $target['revision'] : 0
    );
    return true;
}

function bufferDelete($path)
{
    return bufferStore()->delete(bufferKey($path));
}

