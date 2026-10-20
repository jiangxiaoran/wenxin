<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * @author     Javi <javi@xunyou021.com>
 */
class ConfigCtl extends AdminController
{
    public function __construct(&$ctl, $met, $typ)
    {

        parent::__construct($ctl, $met, $typ);
    }

    

    public function dev(){
        $data = Catering_Store_ConfigModel::getInstance()->getOne(Zero_Perm::getStoreId());
        $this->render('default', $data);
    }

}

?>