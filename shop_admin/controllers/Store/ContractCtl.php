<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Store_ContractCtl extends AdminController
{

    /**
     * 消费者保障服务店铺关联首页
     * 
     * @access public
     */
    public function index()
    {
        //$data = $this->getUrl('Store_Contract', 'getStoreInfo');

        $this->render('default');

    }
    
    /**
     * 消费者保障服务店铺关联管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
