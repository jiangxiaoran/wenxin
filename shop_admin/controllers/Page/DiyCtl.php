<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 页面控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-23, Javi
 * @request int $id 
 * @request string $page_name 模块名称
 * @request int $store_id 所属店铺
 * @request int $user_id 所属用户
 * @request int $subsite_id 所属分站Id:0-总站
 */
class Page_DiyCtl extends AdminController
{
    /**
     * 页面首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 页面管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }
    
    /**
     * 页面管理界面
     *
     * @access public
     */
    public function operate()
    {
        $this->render('page');
    }

    public function diy(){
        $id = i("id");
        $pageDiyModel = new Page_DiyModel();
        $data = $pageDiyModel->getOne($id);
        $this->render('diy',$data);
    }
}
