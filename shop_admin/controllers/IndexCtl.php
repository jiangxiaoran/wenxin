<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class IndexCtl extends AdminController
{
    public function __construct(&$ctl, $met, $typ)
    {

        //本地读取远程信息
        $this->key = Base_ConfigModel::getConfig('shop_app_key');;
        $this->url = Base_ConfigModel::getConfig('shop_app_url');
        $this->appId = Base_ConfigModel::getConfig('shop_app_id');


        parent::__construct($ctl, $met, $typ);

        if (Zero_Perm::checkLogin())
        {

            $user_row = Zero_Perm::getUserRow();

            if ($user_row['user_is_admin'])
            {
                $this->isPlantformRole = true;
            }
            else
            {
                $this->isPlantformRole = false;
            }


            if (!$user_row['user_is_admin'] && !$user_row['store_ids'] && !$user_row['chain_ids'] && !Zero_Perm::getSubsiteId() && !$user_row['admin_channel_id'] )
            {
                throw new Exception(__('无管理中心访问权限'));
            }
            else
            {
                if (!Zero_Perm::checkUserRights())
                {
                    throw new Exception(__('无操作权限'));
                }
            }

        }
        else
        {

            throw new Exception(__('无访问权限, 请先登录系统'));
        }
    }

    public function index()
    {

        if (Zero_Perm::checkLogin())
        {

        }

        $Base_MenuModel = Base_MenuModel::getInstance();

        $user_row = Zero_Perm::getUserRow();
        if($user_row["user_id"]){
            // 如果已经登陆，需要重新登陆，刷新一下数据信息
            $user_id = $user_row["user_id"];
            LoginModel::autoLoginByUid($user_id);
            $user_row = Zero_Perm::getUserRow();

        }

        $menu_role = array();

        if ($user_row['user_is_admin'])
        {
            $menu_role[] = 1;
        }

        $rows['employee_rights_group_rows'] = array();


        if (array_filter($user_row['store_ids']))
        {
            $menu_role[] = 2;

            $employee_rights_rows = $this->getUrl('Store_EmployeeRightsGroup', 'lists');
            $rows['employee_rights_group_rows'] = $employee_rights_rows['data']['items'];

            //读取店铺信息，不应该直接读取
            $store_id = Zero_Perm::getStoreId();
            $_POST['store_id'] = $store_id;
            $store_data = $this->getUrl('Store_Base', 'get', null);
            $rows['store'] = $store_data['data'];
        }
        else
        {

        }

        if (array_filter($user_row['chain_ids']))
        {
            $menu_role[] = 3;

            //读取门店信息，不应该直接读取
            $chain_id = Zero_Perm::getChainId();

            $_POST['chain_id'] = $chain_id;
            $chain_data = $this->getUrl('Chain_Base', 'get',null);
            $rows['chain'] = $chain_data['data'];
        }
        else
        {

        }

        if ($subsite_id = Zero_Perm::getSubsiteId())
        {
            $menu_role[] = 4;

            //读取门店信息，不应该直接读取
            $_POST['subsite_id'] = $subsite_id;
            $subsite_data = $this->getUrl('Subsite_Base', 'get',null);
            $subsite_enable = $subsite_data['data'][$subsite_id]["subsite_enable"] ;

            if($subsite_enable !=1){
                throw new Exception(__('关闭站点'));
                return true ;
            }


            $rows['subsite'] = $subsite_data['data'];

        }
        else
        {

        }

        if ($user_row['admin_channel_id'] > 0)
        {
            $menu_role[] = 5;

            //发券机构管理员
        }
        else
        {

        }


        $menu_rows = $Base_MenuModel->find(array('menu_enable'=>1, 'menu_role'=>$menu_role), array('menu_order'=>'ASC'));
        //var_dump($menu_rows);die;
        $menu_rows = $this->filterRightsMenus( $menu_rows );

        foreach ($menu_rows as $key=>$menu_row)
        {
            if ($menu_row['menu_func'])
            {
                if (Base_ConfigModel::getConfig($menu_row['menu_func']))
                {

                }
                else
                {
                    //unset($menu_rows[$key]);
                }
            }
        }

        //$key_row = array('menu_parent_id', 'menu_id');
        //$rows = array_reset($key_row, $menu_rows);

        if( !Base_ConfigModel::ifSupplier() ){
            unset($menu_rows[2010]);
            unset($menu_rows[904]);
        }



        if(Base_ConfigModel::SeparateStatus() && Base_ConfigModel::SeparateStatus() == "2"){

        }else{
            // 其他情况下屏蔽掉
            unset($menu_rows[40050220]);
            unset($menu_rows[40050221]);
            unset($menu_rows[40050222]);
            unset($menu_rows[40050223]);
            unset($menu_rows[40050224]);
            unset($menu_rows[40050225]);
        }


        if( !Base_ConfigModel::ifSubsite() ){
            unset($menu_rows[108]);
        }

        if(!Base_ConfigModel::getConfig('jd_product_status')){
            unset($menu_rows[207]); // 京东商品池
            unset($menu_rows[20020108]); // 平台京东商品
            unset($menu_rows[808]); //京东VOP余额记录
        }

        if ($this->isPlantformRole)
        {
            $rows['menu_rows'] = Zero_Utils_Array::arr2tree($menu_rows, 0, 'children', 'menu_');

            //unset( $rows['menu_rows'][0]['children'][4]);

        }
        else
        {

            if (Zero_Perm::getStoreId())
            {
                $rows['menu_rows'] = Zero_Utils_Array::arr2tree($menu_rows, 20, 'children', 'menu_');


                if($rows['store']['goods_source_id'] == 0){
                    //自己店铺的商品   去掉网易+本来生活选品库
                    self::deleteMenuById($rows['menu_rows'],20020110);
                    self::deleteMenuById($rows['menu_rows'],20020111);
                }else{
                    self::deleteMenuById($rows['menu_rows'],20020105);

                    if($rows['store']['goods_source_id'] == 1){
                        //网易自营店  删除本来生活选品库
                        self::deleteMenuById($rows['menu_rows'],20020111);
                    }elseif($rows['store']['goods_source_id'] == 2){
                        //本来生活自营店  删除网易选品库
                        self::deleteMenuById($rows['menu_rows'],20020110);
                    }
                }


                if( Base_ConfigModel::ifSupplier() ){
                    $store_base = Store_BaseModel::getInstance()->getOne( Zero_Perm::getStoreId() );
                    $store_type = $store_base['store_type'] ? $store_base['store_type'] : StateCode::PRODUCT_TYPE_GENERAL;

                    if($store_type == StateCode::PRODUCT_TYPE_SUPPLIER ){
                        unset($rows['menu_rows'][6]['children'][0]);
                        unset($rows['menu_rows'][7]['children'][3]);
                        unset($rows['menu_rows'][7]['children'][2]);
                        unset($rows['menu_rows'][2]);
                    } else {
                        unset($rows['menu_rows'][6]['children'][2]);
                        unset($rows['menu_rows'][6]['children'][3]);
                        unset($rows['menu_rows'][7]['children'][0]);
                        unset($rows['menu_rows'][7]['children'][1]);
                    }
                } else {
                    unset( $rows['menu_rows'][7]);
                    unset( $rows['menu_rows'][7]);
                }

            }

            //门店
            if (Zero_Perm::getChainId())
            {
                $rows['menu_rows'] = Zero_Utils_Array::arr2tree($menu_rows, 30, 'children', 'menu_');
            }

            //分站
            if(Zero_Perm::getSubsiteId()){
                $rows['menu_rows'] = Zero_Utils_Array::arr2tree($menu_rows, 40, 'children', 'menu_');

            }



            if ($user_row['admin_channel_id'] > 0)
            {
                $rows['menu_rows'] = Zero_Utils_Array::arr2tree($menu_rows, 0, 'children', 'menu_');
            }




        }


        // 过滤没有子类的菜单 
        //     TO DO

        $Rights_GroupModel = Rights_GroupModel::getInstance();

        $rows['rights_group_rows'] = $Rights_GroupModel->find(array());

        $rows['user_row'] = User_InfoModel::getInstance()->getOne($user_row['user_id']);
        $rows['language_id'] = get_locale();
        $rows['language_settings'] = Base_ConfigModel::getConfig('language_settings');

        $this->render('index', $rows);
    }

    private static function deleteMenuById(&$menuRows, $delId)
    {
        //最外层是 menu_rows 索引数组，先循环它
        foreach ($menuRows as $key => $item) {
            // 如果当前项就是要删的，删掉
            if ($item['menu_id'] == $delId) {
                unset($menuRows[$key]);
                continue;
            }

            // 递归处理 children
            if (!empty($item['children'])) {
                self::deleteMenuById($item['children'], $delId);
            }

            // 把修改后的子节点放回原数组
            $menuRows[$key] = $item;
        }

        // 重置索引
        $menuRows = array_values($menuRows);
    }

    public function dashboard()
    {
        $data = $this->getUrl('Analytics', 'dashboardPlantform');
        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }

    public function dashboardChannel()
    {
        //$data = $this->getUrl('Analytics', 'dashboardChannel');

        $user_row   = Zero_Perm::getUserRow();
        $channel_id = $user_row['admin_channel_id'];

        $data = array();
        $Order_BaseModel = Order_BaseModel::getInstance();
        $Order_ReturnModel = new Order_ReturnModel();

        //1.运营数据 全平台 今日

        $where = [] ;
        $where["channel_id"]     = $channel_id;
        $where["order_time:>="]  = get_date() ;
        $orderstatuslist = [] ;
        $orderstatuslist[] = StateCode::ORDER_STATE_WAIT_PAID ;
        $orderstatuslist[] = StateCode::ORDER_STATE_WAIT_REVIEW ;
        $orderstatuslist[] = StateCode::ORDER_STATE_WAIT_FINANCE_REVIEW ;
        $orderstatuslist[] = StateCode::ORDER_STATE_PICKING ;
        $orderstatuslist[] = StateCode::ORDER_STATE_WAIT_SHIPPING ;
        $orderstatuslist[] = StateCode::ORDER_STATE_SHIPPED ;
        $orderstatuslist[] = StateCode::ORDER_STATE_RECEIVED ;
        $orderstatuslist[] = StateCode::ORDER_STATE_FINISH ;
        $where["order_state_id"] =  $orderstatuslist;

        $order_amount = $Order_BaseModel->find($where);
        $data['statistics']['order_amount'] = array_sum(array_column($order_amount,'order_payment_amount'));


        $data['statistics']['order_return'] = $Order_ReturnModel->getNum(['return_add_time:>='=>get_date(),'channel_id'=>$channel_id]);
        $return_order_amount = $Order_ReturnModel->find(['return_add_time:>='=>get_date(),'return_state_id'=>StateCode::RETURN_PROCESS_FINISH,'channel_id'=>$channel_id]);
        $data['statistics']['return_order_amount'] = array_sum(array_column($return_order_amount,'return_refund_amount'));


        $data['statistics']['trade_sum'] = $Order_BaseModel->getFieldSum('order_payment_amount',['order_time:>='=>get_date(),'channel_id'=>$channel_id]);

        $data['statistics']['order_num']    = Order_InfoModel::getInstance()->getNum(['order_time:>='=>strtotime(date('Y-m-d'))]);


        //交易总额
        $order_payment_amount_rows = Order_BaseModel::getInstance()->getInfoBySql(array('order_state_id:>'=>2010,'order_state_id:<'=>2070,'channel_id'=>$channel_id));
        $data['zong']['order_payment_amount_sum'] = array_sum(array_column($order_payment_amount_rows,'order_payment_amount'));

        //退款总额
        $return_order_payment_amount_rows = Order_ReturnModel::getInstance()->getInfoBySql(array('return_state_id'=>3125,'channel_id'=>$channel_id));
        $data['zong']['return_order_payment_amount_sum'] = array_sum(array_column($return_order_payment_amount_rows,'return_refund_amount'));


        //总会员数
        $User_BaseModel = new User_BaseModel();
        $data['zong']['user_num'] = $User_BaseModel->getNum(array('channel_id'=>$channel_id));

        $data['channel_id'] = $channel_id;

        //总订单数
        $data['zong']['order_num'] = Order_InfoModel::getInstance()->getNum(array('channel_id'=>$channel_id));

        //总退单数
        $data['zong']['return_order_num'] = Order_ReturnModel::getInstance()->getNum(array('channel_id'=>$channel_id));


        //print_r($data);die;

        $this->render('default', $data);
    }

    public function main()
    {
        $this->render();
    }


    public function test(){
        $this->render('test');
    }

}
?>