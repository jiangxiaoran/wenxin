<?php if (!defined('ROOT_PATH')) exit('No Permission');

// 限时折扣的活动
class Store_ActivityHDiscountCtl extends AdminController
{
    /**
     * 活动-通过插件实现首页
     *
     * @access public
     */
    public function index()
    {
        
        // 活动的ID号
        $activity_type_id = s("activity_type_id") ;

        $this->render('default');
    }

  
    /**
     * 活动-通过插件实现管理界面
     *
     * @access public
     */
    public function manage()
    {
        $data    = $this->getUrl('Store_ActivityData', 'get',null);
        $this->render('default',$data['data']);

    }

    /**
     * 限时折扣
     *
     * @access public
     */
    public function discountManage()
    {

        $this->render('default');
    }


}
