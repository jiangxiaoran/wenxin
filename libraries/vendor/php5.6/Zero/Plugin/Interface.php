<?php
if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}
interface Zero_Plugin_Interface
{
	static public function desc();
	static public function isBuildIn();
	static public function isAllowDisabled();
}
?>