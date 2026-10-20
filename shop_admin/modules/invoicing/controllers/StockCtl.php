<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class StockCtl extends InvoicingAdminController
{
    /**
     * 首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }

    /**
     * 管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }




    public function in()
    {
        $this->render('default');
    }
    
    
    
    public function out()
    {
        $this->render('default');
    }
    
    public function detail()
    {
        $this->render('default');
    }

    public function inventory()
    {
        $this->render('default');

    }

    public function purchase()
    {

        $this->render('default');

    }
    
    public function poIndex()
    {
        $this->render('default');
    }
    
    public function poIn()
    {
        $this->render('default');
    }

}
?>