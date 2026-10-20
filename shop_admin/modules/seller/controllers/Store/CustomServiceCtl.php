<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Store_CustomServiceCtl extends SellerAdminController
{

    /**
     * 店铺客服
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 店铺客服
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
}
