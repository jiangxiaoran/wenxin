<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Base_ModuleCtl extends PlantformAdminController
{
    public function lists()
    {
        $rs = $this->getServiceData('Base_Module', 'lists', array('module_type'=>2));
        
        $this->render('default', $rs['data'], $rs['msg'], $rs['status']);
    }
}
