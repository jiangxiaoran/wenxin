<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
interface Zero_Cache_Interface
{
	public function get($key, $group = NULL);

	public function save($var, $key = NULL, $group = NULL, $compress = 0, $expire = NULL);

	public function remove($key, $group = NULL, $timeout = 0);

	public function clean($group = NULL, $timeout = 0);

	public function flush();

	public function start($id, $group = NULL, $doNotTestCacheValidity = false);

	public function end($id, $group = NULL);

	public function getMulti(array $a, array &$b = NULL, $group = NULL);

	public function setMulti(array $a, $group = NULL, $expire = 0);

	public function deleteMulti(array $a, $group = NULL, $Uq4qa = 0);

	public function increment($key, $value = 1, $domain = 0, $expire = 0);

	public function decrement($key, $value = 1, $domain = 0, $expire = 0);
}


?>
