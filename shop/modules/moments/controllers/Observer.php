<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author Luo
 */

//观察者接口
interface Observer
{
	public function add();

	public function remove();
}
?>