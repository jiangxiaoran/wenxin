<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Base_CrontabCtl extends AdminController
{
	function index()
	{
		$this->render();
	}

	public function manage()
	{
	    //
        //$this->getUrl();
		$this->render('manage');
	}
}
?>