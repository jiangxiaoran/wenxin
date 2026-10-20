<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
final class Zero_Lock
{
    static public $cache = array();
    static public function create($name, $path = NULL)
    {
        self::$cache[$name] = new Zero_Lock_File($name, $path);
        return self::$cache[$name];
    }
}
?>