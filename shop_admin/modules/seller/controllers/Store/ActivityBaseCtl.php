<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Store_ActivityBaseCtl extends SellerAdminController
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

    /**
     * 活动-通过插件实现首页
     *
     * @access public
     */
    public function show()
    {   
        
        $this->render('default');
    }

    /**
     * 活动-通过插件实现管理界面
     *
     * @access public
     */
    public function manage()
    {
        $activity_type_id = i('activity_type_id');

        $Store_ActivityDataModel = new Store_ActivityDataModel();
        $activity_data = $Store_ActivityDataModel->find(array('activity_type_id' => $activity_type_id,'activity_state' => [0,1]));
        $data['activity_data'] = array_values($activity_data);

        //商品分类
        $storeBusinessCategoryModel = new Store_BusinessCategoryModel();
        $where = array();
        $where['store_id'] = Zero_Perm::getStoreId();
        $where['store_business_category_enable'] = 1;  // 启用
        $where['store_business_category_state_id'] = 1020; // 审核通过
        $store_product_cate = $storeBusinessCategoryModel->find($where);

        $Base_ProductCategoryModel = new Base_ProductCategoryModel();
        $category = $Base_ProductCategoryModel->get(array_column_unique($store_product_cate,'category_id'));
        $data['category'] = array_values($category);

        
        // 获取秒杀时间段
        $Store_ActivityBaseModel = new Store_ActivityBaseModel();
        $data['specTime'] = $Store_ActivityBaseModel ->skillTimeSpace();

        $data['period'] = Store_ActivityBaseModel::period();


        switch ( $activity_type_id ) {
            case StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT:
                $this->setMet('discountManage');
                break;
            case StateCode::ACTIVITY_TYPE_GROUPBOOKING:
                $this->setMet('groupManage');
                break;
            case StateCode::ACTIVITY_TYPE_FLASHSALE:
                // 秒杀
                $this->setMet('seckillManage');
                break;
            case StateCode::ACTIVITY_TYPE_PRE:
                // 预售
                $this->setMet('preManage');
                break;    
            default:
                break;
        }
     
        $this->render('default', $data);

    }


    public function buyManage()
    {
        $this->render('default');
    }

    public function ruleManage()
    {


        $this->render('default');
    }

    public function barginRule(){
        $this->render('default');
    }

    public function barginRuleManage(){
        $this->render('manage');
    }

    public function vouManage()
    {
        $this->render('manage');
    }

    public function discountManage()
    {

        $this->render('default');
    }

    public function fullRuleManage()
    {

        $this->render('default');

    }

    public function fullItemManage()
    {

        $this->render('default');
    }

    public function barginItemManage()
    {

        $this->render('default');
    }

    public function barginManage()
    {

        $this->render('default');
    }

    public function suitManage()
    {
        $this->render('default');
    }

    public function reductionRule()
    {
        $this->render('default');
    }


    public function reductionRuleManage()
    {
        $this->render('manage');
    }

    public function reductionItem()
    {
        $this->render('default');
    }

    public function reductionItemManage()
    {
        $this->render('default');
    }

    public function pointShopping()
    {
        $this->render('default');
    }


    public function pointShoppingManage()
    {
        $this->render('default');
    }

    public function fullBuyItem()
    {
        $this->render('default');
    }

    public function fullBuyItemManage()
    {
        $this->render('default');
    }

    public function marketingManage()
    {
        $this->render('default');
    }

    public function lotteryManage()
    {
        $this->render('default');
    }

    public function lotteryItemManage()
    {
        $this->render('default');
    }

    public function groupManage()
    {   
        $this->render('default');
    }

    public function addLotteryItemManage()
    {
        $this->render('default');
    }

    public function cutPriceManage()
    {
        $this->render('default');
    }
   
    // 现时秒杀
    public function seckillIndex()
    {
        $this->render('default');
    }
}
