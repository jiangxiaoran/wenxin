<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
class Zero_Lock_Eaccelerator
{
	private $name;
	private $eAccelerator = false;
	public function __construct($name, $path = 'lock')
	{
		$this->eAccelerator = function_exists('eaccelerator_lock');
		$this->name = $name;
	}
	public function lock()
	{
		return eaccelerator_lock($this->name);
	}
	public function unlock()
	{
		return eaccelerator_unlock($this->name);
	}
}
?>