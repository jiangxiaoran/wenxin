<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Store_ActivityProductCtl extends AdminController
{
    /**
     * 活动-通过插件实现首页
     *
     * @access public
     */
    public function index()
    {

        $this->render('default');
    }

    public function detail(){

        $data = $this->getUrl('Store_ActivityProduct', 'info', null);

        $this->render('default', $data['data']);
    }


     /**
     * 活动数据
     *
     * @access public
     */
    public function data()
    {
        $activity_type_id = s("activity_type_id"); // 活动类型
        $activity_product_id = s("activity_product_id"); // 活动商品ID
    
        $Store_ActivityDataModel = new Store_ActivityDataModel();
        $activity_data = $Store_ActivityDataModel->find(array('activity_type_id' => $activity_type_id));
        $data['activity_data'] = array_values($activity_data);

        
        switch ( $activity_type_id ) {
            case StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT:
                // 限时折扣数据信息
                $this->setMet('discountData');
                break;
              case StateCode::ACTIVITY_TYPE_FLASHSALE:
                // 秒杀
                $this->setMet('skillData');
                break;
             case StateCode::ACTIVITY_TYPE_GROUPBOOKING:
            default:
                break;
        }
     




        $this->render('manage');
    }
}
