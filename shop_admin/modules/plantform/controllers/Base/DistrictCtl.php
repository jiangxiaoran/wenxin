<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Base_DistrictCtl extends PlantformAdminController
{
	function index()
	{
		$this->render();
	}

	public function manage()
	{
		$this->render('manage');
	}
}
?>