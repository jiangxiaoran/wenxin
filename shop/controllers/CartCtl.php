 <?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}

/**
 * 购物车-商品名称及价格是否需要冗余？控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-12-31, Javi
 * @request string $cart_id id
 * @request int $user_id 买家id
 * @request int $store_id 店铺id
 * @request string $item_id 商品id
 * @request int $cart_quantity 购买商品数量
 * @request int $cart_type 1:购买  2:积分兑换
 * @request int $activity_id 活动Id
 * @request int $cart_select 选中状态
 * @request int $cart_time   时间戳
 */
class CartCtl extends PlatformController
{
    /* @var $userCartModel User_CartModel */
    public $userCartModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     * @throws Exception
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        
        $this->name          = 'cart-page';
        $this->userCartModel = User_CartModel::getInstance();
        
        Zero_Plugin_Manager::getInstance()->init(array('Plugin_Activity' => array('name' => 'Plugin_Activity')));
        
    }
    
    /**
     * 购物车 我的购物车-显示购物车内商品，可以更改数量，加入推荐的商品，选择去结算checkout
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    
    /**
     * 选择送货地址
     *
     * @access public
     */
    public function checkDelivery()
    {
        $this->checkout();
        return;
        
        Zero_Perm::checkLogin(true);

        $user_id         = Zero_Perm::getUserId();
        $ud_id           = i('ud_id', -1);        //获取ud_id
        $cart_id         = s('cart_id', '');      //获取到的cart_id
        $ifcart          = i('ifcart', 0);        //是否是直接进行购物,0走购物车，1根据传入cart_id
        $activity_id     = i('activity_id', 0);   //是否走活动
        $msg             = __('操作失败');         //初始化默认提示消息
        $status          = 250;                   //初始化默认状态码
        $data            = array();               //初始化返回参数
        
        //@todo 频繁请求处理
        
        //权限判断
        $User_DeliveryAddressModel = User_DeliveryAddressModel::getInstance(); // @var $userDeliveryAddress User_DeliveryAddressCtl


        $delivery_address_row = $User_DeliveryAddressModel->getOne($ud_id);
        $permission           = Zero_Perm::checkDataRights($user_id, $delivery_address_row, 'user_id');
        
        if ($permission)
        {
            
            //$User_DeliveryAddressModel->sql->startTransactionDb();
            //$flag = $User_DeliveryAddressModel->setDefaultAddress($ud_id, $user_id);
            
            //$User_DeliveryAddressModel->sql->commit()
            if (true)
            {
                
                //检查地址信息是否完整
                $data['address']['need_edit'] = $User_DeliveryAddressModel->addressIsComplete($ud_id, $delivery_address_row) ? 0 : 1;
                $data['delivery_address_row'] = $delivery_address_row;
                
                
                if (!$ifcart && !empty($cart_id))
                {
                    if ($item_info = s('cart_id'))
                    {
                        $item_info_row = explode(',', $item_info);
                        $cart_rows     = array();
                        
                        foreach ($item_info_row as $k => $item)
                        {
                            $item_row = explode('|', $item);
                            
                            $product_item_row = Product_ItemModel::getInstance()->getOne($item_row[0]);
                            $product_row      = Product_BaseModel::getInstance()->getOne($product_item_row['product_id']);
                            
                            $cart_rows[$k]['user_id']       = $user_id;
                            $cart_rows[$k]['store_id']      = $product_row['store_id'];
                            $cart_rows[$k]['item_id']       = $item_row[0];
                            $cart_rows[$k]['cart_quantity'] = $item_row[1];
                            $cart_rows[$k]['activity_id']   = $activity_id;
                            $cart_rows[$k]['single_activity']   = User_CartModel::ifSingleActivity();
                            $cart_rows[$k]['cart_type']     = 1;
                            $cart_rows[$k]['cart_select']   = 1;
                            $cart_rows[$k]['cart_ttl']      = 100000;
                            $cart_rows[$k]['cart_time']     = time();
                        }
                        /* @var  $User_CartModel User_CartModel */
                        $User_CartModel = User_CartModel::getInstance();
                        $cart_rows = $User_CartModel->formatCartRows($cart_rows);
                    }
                }
                else
                {
                    //@是否在配送区域内
                    $column_row                = array();
                    $column_row['user_id']     = $user_id;
                    $column_row['cart_select'] = 1;
                    if(i('is_mp')==1){
                        $column_row['is_mp'] = 1;
                        $column_row['micro_store_id'] = i('micro_store_id');
                    }
                    $cart_rows                 = $this->userCartModel->getLists($column_row);//列出用户购物车的商品
                }
                
                
                $cart_rows['if_virtual'] = false;
                
                //判断是否为虚拟商品， 虚拟商品不经过购物车
                if (count($cart_rows['items'][0]['items']) == 1 && $cart_rows['items'][0]['items'][0]['is_virtual'])
                {
                    $cart_rows['if_virtual'] = true;
                    
                    //修正虚拟数据
                    $Product_ValidPeriodModel = Product_ValidPeriodModel::getInstance();
                    $virtvual_row             = $Product_ValidPeriodModel->getOne($product_item_row['product_id']);
                    
                    $cart_rows['items'][0]['items'][0] = $cart_rows['items'][0]['items'][0] + $virtvual_row;
                    
                    //判断是否需要上门服务，上门需要地址
                }
                else
                {
                
                }
                
                
                if ($district_id = i('district_id'))
                {
                
                }
                else if ($district_ids = s('district_ids'))
                {
                    $district_id_row = explode('/', $district_ids);
                    //用户所在区域
                    $district_id = @$district_id_row[1];
                    
                }
                else
                {
                    $address_row = $User_DeliveryAddressModel->getOne($ud_id);
                    $district_id = $address_row['ud_city_id'];
                }
        
                
                //@todo 邮费情况
                $cart_rows            = $this->userCartModel->calTransportFreight($cart_rows, $district_id);//配送检测
                
                $data['if_chain'] = 0;   //todo 商品支持门店自提
                $data['can_delivery'] = $cart_rows['can_delivery'];   //是否可以派送
                $data['has_stock']    = $data['can_delivery'];        //是否有货
    
                
        
    
                //代金券
                $cart_rows = $this->userCartModel->calUnUsedVoucher($cart_rows, $user_id);
    
    
                $data['items']        = $cart_rows;//是否有货['delivery_item_none_row']
               
                
                //@TODO
                $data['show_oos'] = false;
    
    
    
                
                $msg    = __('操作成功');
                $status = 200;
                
            }
            else
            {
                //$User_DeliveryAddressModel->sql->rollback();
                $msg    = __('操作失败');
                $status = 250;
            }
            
        }
        
        $this->render('default', $data, $msg, $status);

//        $msg    = __('操作成功');         //初始化默认提示消息
//        $status = 200;                   //初始化默认状态码
//        $data   = array();
//
//        $column_row                = array();
//        $column_row['user_id']     = 7;
//        $column_row['cart_select'] = 1;
//
//        $data['address']['need_edit'] = 0;
//        $data['can_delivery']      = 0;   //是否可以派送
//        $data['has_stock']         = 1;        //是否有货
//        $data['items']             = array();
//        $data['if_store']          = 1;
//        $data['show_oos']          = 0;      //该地区是否售罄
//        $items = array();
//
//        $item['store_id']     = 1;
//        $item['store_name'] = '店铺A';
//        $item['product_item_names'] = '货物A,货物B,';
//        $item['can_delivery']      = 0;   //是否可以派送
//        $item['has_stock']         = 1;        //是否有货
//        $item['show_oos']          = 0;
//        $item['freight']           = 300;
//        $item['post_free']         = true;
//        $data['items'][] = $item;
//        //@TODO
//        $data['show_oos'] = false;
//        $this->render('default', $data, $msg, $status);
    }
    
    
    /**
     * 结算  确认订单- - 收货地址 支付方式 配送方式  配送时间 发票  ， 可选优惠券，礼品卡等等从 虚拟商品不经过购物车
     *
     * @access public
     */
    public function checkout()
    {
        Zero_Perm::checkLogin(true);

        $user_id         = Zero_Perm::getUserId();
        $chain_id        = i('chain_id');
        $if_chain        = i('if_chain', 0);
        $activity_id     = i('activity_id', 0);
        $buytype         = s('buytype','buy');

          // 去结算
        $_POST["useract"] = "settle";

        //从购物车进来
        if (!s('cart_id') || i('ifcart'))
        {
            $column_row = array();
            
            //权限判断
            $column_row['user_id']     = $user_id;
            $column_row['cart_select'] = 1;
            if(i('is_mp')==1){
                $column_row['is_mp'] = 1;
                $column_row['micro_store_id'] = i('micro_store_id');
            }
            $data = $this->userCartModel->getLists($column_row);

        }
        else
        {       

             //直接购买，数据检测
            if ($item_info = s('cart_id'))
            {
                $item_info_row = explode(',', $item_info);
                $cart_rows     = array();
                     
                foreach ($item_info_row as $k => $item)
                {
                    $item_row = explode('|', $item);
                    
                    $product_item_row = Product_ItemModel::getInstance()->getOne($item_row[0]);
                    $product_row      = Product_BaseModel::getInstance()->getOne($product_item_row['product_id']);

//                    $product_info = Product_InfoModel::getInstance()->getOne($product_item_row['product_id']);
//                    $product_buy_limit = $product_info['product_buy_limit'];
                    $check_buylimit = $this->userCartModel->checkBuyLimit($item_row[0],$item_row[1]);
                    if( !$check_buylimit ){
                        throw new Exception(__('商品超出限购数量'));
                    }


                    // 传入chain_id
                    $if_chain && $cart_rows[$k]['chain_id']       = $chain_id;

                    $cart_rows[$k]['user_id']         = $user_id;
                    $cart_rows[$k]['store_id']        = $product_row['store_id'];
                    $cart_rows[$k]['item_id']         = $item_row[0];
                    $cart_rows[$k]['cart_quantity']   = $item_row[1];
                    $cart_rows[$k]['cart_type']       = 1;
                    $cart_rows[$k]['activity_id']     = $activity_id;
                    $cart_rows[$k]['single_activity'] = User_CartModel::ifSingleActivity();
                    $cart_rows[$k]['cart_select']     = 1;
                    $cart_rows[$k]['cart_ttl']        = 100000;
                    $cart_rows[$k]['cart_time']       = time();
                    $cart_rows[$k]['buytype']         = $buytype;

                }
              

                $data = $this->userCartModel->formatCartRows($cart_rows);
              
            }
        }
        
        $data['if_virtual'] = false;
        
        //判断是否为虚拟商品， 虚拟商品不经过购物车
        if (count($data['items'][0]['items']) == 1 && @$data['items'][0]['items'][0]['is_virtual'])
        {
            $data['if_virtual'] = true;
            
            //修正虚拟数据
            $Product_ValidPeriodModel = Product_ValidPeriodModel::getInstance();
            $virtvual_row             = $Product_ValidPeriodModel->getOne($product_item_row['product_id']);
            
            $data['items'][0]['items'][0] = $data['items'][0]['items'][0] + $virtvual_row;
            
            //判断是否需要上门服务，上门需要地址
        }
        else
        {
        
        }


        //代金券
        $data = $this->userCartModel->calUnUsedVoucher($data, $user_id);

//        file_put_contents("741.txt",json_encode($data));
        $data['redenvelopes_items'] = $this->userCartModel->calUnUsedRedenvelopes($data, $user_id);

        //
        $User_DeliveryAddressModel = User_DeliveryAddressModel::getInstance();
        
        //传入用户ID则获取其地址信息
        
        //默认选中地址
        $data['delivery_address_row'] = array();
        
        if ($ud_id = i('ud_id'))
        {
            $data['address_row'] = array_values($User_DeliveryAddressModel->get($ud_id));
        }
        else
        {
            $data['address_row'] = array_values($User_DeliveryAddressModel->find(array('user_id' => $user_id), array('ud_is_default' => 'DESC')));
        }
        

        
        //地址
        $data['address_row'] = User_DeliveryAddressModel::fixAddressData($data['address_row']);
    
    
        if (count($data['address_row']) == 1)
        {
            $data['delivery_address_row'] = $data['address_row'][0];
        }
        else
        {
            foreach ($data['address_row'] as $datum)
            {
                if ($datum['ud_is_default'])
                {
                    $data['delivery_address_row'] = $data['address_row'][0];
                    break;
                }
            }
        }

        //处理分销商品数据 必须要放在计算运费的前面
        if( Base_ConfigModel::ifSupplier() )
        {
            $data = $this->userCartModel->fixDistributorCartRows( $data );
        }
        
        if ($data['delivery_address_row'] && $district_id=$data['delivery_address_row']['ud_city_id'])
        {
            //@todo 邮费情况
            $data            = $this->userCartModel->calTransportFreight($data, $district_id);//配送检测
            $data['can_delivery'] = $data['can_delivery'];   //是否可以派送
            $data['has_stock']    = $data['can_delivery'];        //是否有货
        }
    
       
        $data['need_edit'] = $User_DeliveryAddressModel->addressIsComplete(null, $data['delivery_address_row']) ? 0 : 1;
    
    
        //发票
        $data['inv_info'] = array();


        // 自提
        $data['if_chain'] = $if_chain;

        //付款方式
        $data['address_api'] = array();
        
        $payment_type_rows = Payment_TypeModel::getInstance()->find(array('payment_type_enable' => 1), array('payment_type_order' => 'ASC'));
        
        foreach ($payment_type_rows as $payment_type_row)
        {
            if ('PAYMENT_TYPE_OFFLINE' == $payment_type_row['payment_type_code'])
            {
                $data['address_api']['allow_offpay'] = 1;
            }
        }

        $user_resource = User_ResourceModel::getInstance()->getOne($user_id);
        $data['user_points'] = $user_resource['user_points'];


        $this->render('default', $data);
    }
    
    public function checkout2(){
        Zero_Perm::checkLogin(true);

        $user_id         = Zero_Perm::getUserId();
        $chain_id        = i('chain_id');
        $if_chain        = i('if_chain', 0);
        $activity_id     = i('activity_id', 0);
        $buytype         = s('buytype','buy');



        //从购物车进来
        if (!s('cart_id') || i('ifcart'))
        {
            $column_row = array();
            
            //权限判断
            $column_row['user_id']     = $user_id;
            $column_row['cart_select'] = 1;
            
            $data = $this->userCartModel->getLists($column_row);


        }
        else
        {        //直接购买，数据检测
            if ($item_info = s('cart_id'))
            {
                $item_info_row = explode(',', $item_info);
                $cart_rows     = array();
                
                foreach ($item_info_row as $k => $item)
                {
                    $item_row = explode('|', $item);
                    
                    $product_item_row = Product_ItemModel::getInstance()->getOne($item_row[0]);
                    $product_row      = Product_BaseModel::getInstance()->getOne($product_item_row['product_id']);

                    // 传入chain_id
                    $if_chain && $cart_rows[$k]['chain_id']       = $chain_id;

                    $cart_rows[$k]['user_id']         = $user_id;
                    $cart_rows[$k]['store_id']        = $product_row['store_id'];
                    $cart_rows[$k]['item_id']         = $item_row[0];
                    $cart_rows[$k]['cart_quantity']   = $item_row[1];
                    $cart_rows[$k]['cart_type']       = 1;
                    $cart_rows[$k]['activity_id']     = $activity_id;
                    $cart_rows[$k]['single_activity'] = User_CartModel::ifSingleActivity();
                    $cart_rows[$k]['cart_select']     = 1;
                    $cart_rows[$k]['cart_ttl']        = 100000;
                    $cart_rows[$k]['cart_time']       = time();
                    $cart_rows[$k]['buytype']         = $buytype;
                }
                
                $data = $this->userCartModel->formatCartRows($cart_rows);
            }
        }
        
       
        $data['if_virtual'] = false;
        
        //判断是否为虚拟商品， 虚拟商品不经过购物车
        if (count($data['items'][0]['items']) == 1 && @$data['items'][0]['items'][0]['is_virtual'])
        {
            $data['if_virtual'] = true;
            
            //修正虚拟数据
            $Product_ValidPeriodModel = Product_ValidPeriodModel::getInstance();
            $virtvual_row             = $Product_ValidPeriodModel->getOne($product_item_row['product_id']);
            
            $data['items'][0]['items'][0] = $data['items'][0]['items'][0] + $virtvual_row;
            
            //判断是否需要上门服务，上门需要地址
        }
        else
        {
        
        }
        
        //代金券
        $data = $this->userCartModel->calUnUsedVoucher($data, $user_id);

        //红包
        $data['redenvelopes_items'] = $this->userCartModel->calUnUsedRedenvelopes($data, $user_id);

        $User_DeliveryAddressModel = User_DeliveryAddressModel::getInstance();
        
        //传入用户ID则获取其地址信息
        
        //默认选中地址
        $data['delivery_address_row'] = array();
        
        if ($ud_id = i('ud_id'))
        {
            $data['address_row'] = array_values($User_DeliveryAddressModel->get($ud_id));
        }
        else
        {
            $data['address_row'] = array_values($User_DeliveryAddressModel->find(array('user_id' => $user_id), array('ud_is_default' => 'DESC')));
        }
        
        //地址
        $data['address_row'] = User_DeliveryAddressModel::fixAddressData($data['address_row']);
    
    
        if (count($data['address_row']) == 1)
        {
            $data['delivery_address_row'] = $data['address_row'][0];
        }
        else
        {
            foreach ($data['address_row'] as $datum)
            {
                if ($datum['ud_is_default'])
                {
                    $data['delivery_address_row'] = $data['address_row'][0];
                    break;
                }
            }
        }

        //处理分销商品数据 必须要放在计算运费的前面
        if( Base_ConfigModel::ifSupplier() )
        {
            $data = $this->userCartModel->fixDistributorCartRows( $data );
        }
        
        if ($data['delivery_address_row'] && $district_id=$data['delivery_address_row']['ud_city_id'])
        {
            //@todo 邮费情况
            $data            = $this->userCartModel->calTransportFreight($data, $district_id);//配送检测
            $data['can_delivery'] = $data['can_delivery'];   //是否可以派送
            $data['has_stock']    = $data['can_delivery'];        //是否有货
        }
    
       
        $data['need_edit'] = $User_DeliveryAddressModel->addressIsComplete(null, $data['delivery_address_row']) ? 0 : 1;
    
    
        //发票
        $data['inv_info'] = array();


        // 自提
        $data['if_chain'] = $if_chain;

        //付款方式
        $data['address_api'] = array();
        
        $payment_type_rows = Payment_TypeModel::getInstance()->find(array('payment_type_enable' => 1), array('payment_type_order' => 'ASC'));
        
        foreach ($payment_type_rows as $payment_type_row)
        {
            if ('PAYMENT_TYPE_OFFLINE' == $payment_type_row['payment_type_code'])
            {
                $data['address_api']['allow_offpay'] = 1;
            }
        }

        $this->render('trade', $data);
    }
    /**
     * 结算  确认订单- - 收货地址 支付方式 配送方式  配送时间 发票  ， 可选优惠券，礼品卡等等
     *
     * @access public
     */
    public function getCookieCart()
    {
        Zero_Perm::checkLogin(true);
        $user_id = Zero_Perm::getUserId();
        
        $data = array();
        
        //直接购买，数据检测
        if ($item_info = s('cart_id'))
        {
            $item_info_row = explode('|', $item_info);
            $cart_rows     = array();
            
            $item_rows = array();
            
            foreach ($item_info_row as $k => $item)
            {
                $item_row                = explode(',', $item);
                $item_rows[$item_row[0]] = intval(@$item_rows[$item_row[0]] + $item_row[1]);
            }
            
            /*
            foreach ($item_info_row as $k=>$item)
            {
                $item_row = explode(',', $item);
            }
            */
            foreach ($item_rows as $k => $item)
            {
                $item_row = array(
                    $k,
                    $item
                );
                
                $product_item_row = Product_ItemModel::getInstance()->getOne($item_row[0]);
                $product_row      = Product_BaseModel::getInstance()->getOne($product_item_row['product_id']);
                
                $cart_rows[$k]['user_id']       = $user_id;
                $cart_rows[$k]['store_id']      = $product_row['store_id'];
                $cart_rows[$k]['item_id']       = $item_row[0];
                $cart_rows[$k]['cart_quantity'] = $item_row[1];
                $cart_rows[$k]['single_activity'] = User_CartModel::ifSingleActivity();
                $cart_rows[$k]['cart_type']     = 1;
                $cart_rows[$k]['activity_id']   = 0;
                $cart_rows[$k]['cart_select']   = 1;
                $cart_rows[$k]['cart_ttl']      = 100000;
                $cart_rows[$k]['cart_time']     = time();
                $cart_rows[$k]['cart_id']       = $k;  //修正cart_id  = item_id
            }
            
            $data = User_CartModel::getInstance()->formatCartRows($cart_rows);
        }
        
        
        $this->render('default', $data);
    }
    
    /**
     * 购物车-
     *
     * @access public
     */
    public function order()
    {
        $this->render('default');
    }
    

    /**
     * 购物车-
     *
     * @access public
     */
    public function order2()
    {
        $this->render('trade');
    }

    /**
     * 购物车-
     *
     * @access public
     */
    public function sel()
    {
        Zero_Perm::checkLogin(true);
        $user_id = Zero_Perm::getUserId();
        
        $data['cart_select'] = i('cart_select');
        
        
        $action = s('action');
        
        if ('all' == $action)
        {
            $cart_id = $this->userCartModel->findKey(array('user_id' => $user_id));
        }
        elseif ('store' == $action)
        {
            $store_id = i('store_id');
            $cart_id  = $this->userCartModel->findKey(array(
                                                          'store_id' => $store_id,
                                                          'user_id' => $user_id
                                                      ));
        }
        else
        {
            $cart_id = r('cart_id', i('item_key'));
            
            //如果有店铺，并且无$cart_id eq actin == store
            if (!$cart_id && $store_id = i('store_id'))
            {
                $cart_id = $this->userCartModel->findKey(array(
                                                             'store_id' => $store_id,
                                                             'user_id' => $user_id
                                                         ));
            }
            else
            {
                if(!is_array($cart_id))
                {
                 $cart_id=explode(",", $cart_id);
                }
            }
        }
        
        if (Zero_Perm::checkDataRights($user_id, $this->userCartModel->get($cart_id)))
        {
            $flag = $this->userCartModel->edit($cart_id, $data);
            
            if ($flag !== false)
            {
                $msg    = __('操作成功');
                $status = 200;
                
                
                $column_row = array();
                
                //权限判断
                $column_row['user_id'] = $user_id;
                
                $data = $this->userCartModel->getLists($column_row);
            }
            else
            {
                $msg    = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }
        
        
        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 购物车-商品名称及价格是否需要冗余？列表数据
     *
     * @access public
     */
    public function lists()
    {
        Zero_Perm::checkUserPerm(true);
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 100); //每页记录条数
        $sort = grid_sort();
        
        $column_row = array();
        
        //权限判断
        $user_id               = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;
        
        if ($store_id = i('store_id'))
        {
            $column_row['store_id'] = $store_id;
        }
        $column_row['is_mp'] = 0;
        if ($mp_id = i('is_mp'))
        {
            $column_row['is_mp'] = 1;
            $column_row['micro_store_id'] = i('micro_store_id');
        }
        
        $data = $this->userCartModel->getLists($column_row, $sort, $page, $rows);
        //计算满单免运费
        $data = $this->userCartModel->calFreeFreight($data);
        $this->render('default', $data);
    }
    
    /**
     * 购物车-商品名称及价格是否需要冗余？列表数据
     *
     * @access public
     */
    public function listsMini()
    {
        Zero_Perm::checkUserPerm(true);
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 100); //每页记录条数
        $sort = grid_sort();
        
        $column_row = array();
        
        //权限判断
        $user_id               = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;
        
        if ($store_id = i('store_id'))
        {
            $column_row['store_id'] = $store_id;
        }
        
        
        $data['items'] = $this->userCartModel->find($column_row, $sort, $page, $rows);
        
        
        $data['totalItem'] = array_sum(array_column($data['items'], 'cart_quantity'));
        
        $item_id_row = array_column_unique($data['items'], 'item_id');
        
        //获取所有商品信息
        /* @var $Product_BaseModel Product_BaseModel */
        $Product_BaseModel = Product_BaseModel::getInstance();
        //$item_rows         = $Product_BaseModel->getProductItem($item_id_row);
        $item_rows = Product_ItemModel::getInstance()->getItem($item_id_row, false);
        
        $data['totalPrice'] = 0;
        //格式化数据 店铺数据分组，商品仓库分组
        foreach ($data['items'] as $id => $row)
        {
            $row['product_url'] = url('Product', 'detail', null, '', array('item_id' => $row['item_id']));
            $data['items'][$id] = (array)$item_rows[$row['item_id']] + (array)$row;
            $data['totalPrice'] += $item_rows[$row['item_id']]['item_unit_price'] * $row['cart_quantity'];
            
        }
        
        $data['items'] = array_values($data['items']);
        $data['total'] = $data['totalItem'];
        
        // $data['totalPrice'] = array_sum(array_column($data['items'], 'item_unit_price'));
        
        $this->render('default', $data);
    }
    
    /**
     * 读取购物车-商品名称及价格是否需要冗余？
     *
     * @access public
     */
    public function get()
    {
        Zero_Perm::checkLogin(true);
        
        $cart_id_str = s('cart_id'); //id ","分割
        $cart_id_row = explode(',', $cart_id_str);
        $rows = $this->userCartModel->get($cart_id_row);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (!Zero_Perm::checkDataRights($user_id, $rows))
        {
            $rows = array();
        }
        
        $this->render('default', $rows);
    }
    
    /**
     * 添加购物车-商品名称及价格是否需要冗余？
     *
     * @access public
     */
    public function add()
    {
        if (!Zero_Perm::checkUserPerm(true))
        {
            $msg    = __('需要登录');
            $status = 250;
            return $this->redirect(url('Login', 'login'), $msg, $status);
        }

        $data['item_id'] = s('item_id'); // 商品id
        //$data['cart_quantity']    = max(1, i('cart_quantity', i('quantity'))); // 购买商品数量
        $data['cart_quantity']    = i('cart_quantity', i('quantity', 1)); // 购买商品数量
        $data['cart_type']        = i('cart_type', 1); // 1:购买  2:积分兑换
        $data['activity_id']      = i('activity_id', 0); // 活动id
        $data['activity_item_id'] = i('activity_item_id', 0); // 活动前置条件商品id
        $data['is_mp']      = i('is_mp',0);
        $data['micro_store_id'] = i('micro_store_id',0);

        if( $data['cart_quantity'] >=1){
        }else{
            $data['cart_quantity'] = 1 ;
        }
        // 权限判断
        $user_id = Zero_Perm::getUserId();

        $data['user_id'] = $user_id;

        $cart_id = false;
        //
      if ($data['item_id']) {

            $column_row['user_id'] = $user_id;
            $column_row['item_id'] = $data['item_id'];
            $cart_lists=$this->userCartModel->getLists($column_row);  
            foreach ($cart_lists['items'] as $k => $v) {
               foreach ($v['items'] as $key => $val) {
                  if($val['item_id']==$data['item_id'])
                  {
                    if($val['cart_quantity']>=$val['buy_limit'])
                    {
                        throw new Zero_Exception_Db(__('库存不足，无法加入购物车')); 
                    }
                  }
               }
            }
            $check_buylimit = $this->userCartModel->checkBuyLimit($data['item_id'],$data['cart_quantity']);
            if( !$check_buylimit ){
                throw new Zero_Exception_Db(__('超出限购数量!'));  
            }

            $item_rows = Product_ItemModel::getInstance()->getItem($data['item_id']);
            $item_row  = current($item_rows);
            // $CartLists=$this->userCartModel->getLists(['user_id'=>$user_id]);
            // if($CartLists['items'])
            // {
               
            //     if($CartLists['items'][0]['store_id']!=$item_row['store_id'])
            //     {
            //         throw new Zero_Exception_Db(__('购物车不能加入不同店铺的商品!')); 
            //     }
            // }
          if ($item_row) {
                $cart_id = $this->userCartModel->addCart($user_id, $data['item_id'], $data['cart_quantity'], $data['cart_type'], $data['activity_id'], $data['activity_item_id'],$data['is_mp'],$data['micro_store_id']);

            }

            $data = $data + $item_row;
        }

        if (false !== $cart_id) {
            $msg    = __('操作成功');
            $status = 200;
        } else {
            $msg    = __('操作失败');
            $status = 250;
        }

        $data['cart_id'] = $cart_id;
           

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 批量添加购物车
     * @access public
     */
    public function batchAdd(){
        if (!Zero_Perm::checkUserPerm(true))
        {
            $msg    = __('需要登录');
            $status = 250;
            return $this->redirect(url('Login', 'login'), $msg, $status);
        }
        //@todo
        $item_info = s('cart_id');
        $item_info_row = explode(',', $item_info);
        $user_id = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;

        $cart_lists = $this->userCartModel->getLists($column_row);
        $this->userCartModel->sql->startTransactionDb();
        $rs_row = [];
        foreach ($item_info_row as $k => $item) {
            $item_row = explode('|', $item);
            $item_id = $item_row[0];
            $cart_quantity = $item_row[1];
            foreach ($cart_lists['items'] as $k => $v) {
                foreach ($v['items'] as $key => $val) {
                    if($val['item_id']==$item_id)
                    {
                        if($val['cart_quantity']>=$val['buy_limit'])
                        {
                            throw new Zero_Exception_Db(__('库存不足，无法加入购物车'));
                        }
                    }
                }
            }
            $check_buylimit = $this->userCartModel->checkBuyLimit($item_id,$cart_quantity);
            if( !$check_buylimit ){
                throw new Zero_Exception_Db(__('超出限购数量!'));
            }
            $item_row = Product_ItemModel::getInstance()->getOne($item_id);
            if(!$item_row){
                throw new Zero_Exception_Db(__('商品不存在或者已删除'));
            }
            $cart_id = $this->userCartModel->addCart($user_id, $item_id, $cart_quantity);
            check_rs($cart_id,$rs_row);
        }

        if(is_ok($rs_row) && $this->userCartModel->sql->commitDb()){
            $msg    = __('success');
            $status = 200;
        }else{
            $this->userCartModel->sql->rollBackDb();
            $msg    = __('操作失败');
            $status = 250;
        }
        $this->render('default',[], $msg, $status);
    }

    /**
     * 删除购物车
     *
     * @access public
     */
    public function remove()
    {
        Zero_Perm::checkLogin(true);
        $cart_id_str = s('cart_id'); //id ","分割
        $cart_id_row = explode(',', $cart_id_str);
        //权限判断
        $user_id = Zero_Perm::getUserId();
        if($user_id){

        }else{
            $msg    = __('请先登陆');
            $status = 250;
            $data = array();
            $this->render('default', $data, $msg, $status);
            return false ;
        }

        $where = array();
        $where["user_id"] = $user_id ;
        $where["cart_id"] = $cart_id_row ;
        $cartList = $this->userCartModel->find($where);
        if($cartList){

        }else{
            $msg    = __('无权限操作');
            $status = 250;
            $data = array();
            $this->render('default', $data, $msg, $status);
            return false ;
        }
        $cart_id_row = array_column( $cartList,"cart_id");


        $flag = $this->userCartModel->remove($cart_id_row);
            
        if ($flag !== false)
        {
                $msg    = __('操作成功');
                $status = 200;
        }
        else
        {
                $msg    = __('操作失败');
                $status = 250;
        }

        $data['cart_id'] = $cart_id_row;
        
        $this->render('default', $data, $msg, $status);
    }
    
    /**
     * 修改购物车-商品名称及价格是否需要冗余？
     *
     * @access public
     */
    public function edit()
    {
        Zero_Perm::checkLogin(true);
        
        $data['cart_id']       = s('cart_id'); // id
        $data['user_id']       = i('user_id'); // 买家id
        $data['store_id']      = i('store_id'); // 店铺id
        $data['item_id']       = s('item_id'); // 商品id
        $data['cart_quantity'] = i('cart_quantity'); // 购买商品数量
        $data['cart_type']     = i('cart_type'); // 1:购买  2:积分兑换
        $data['suite_id']      = i('suite_id'); // 组合套装ID
        $data['exchange_id']   = i('exchange_id'); // 积分兑换ID
        
        
        $cart_id = $data['cart_id'];
        $data_rs = $data;
        unset($data['cart_id']);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Perm::checkDataRights($user_id, $this->userCartModel->get($cart_id)))
        {   
            $check_buylimit = $this->userCartModel->checkBuyLimit($data['item_id'],$data['cart_quantity']);
            if( !$check_buylimit ){
                throw new Zero_Exception_Db(__('超出限购数量!'));  
            }

            $flag = $this->userCartModel->edit($cart_id, $data);
            
            if ($flag !== false)
            {
                $msg    = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg    = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }
        
        $this->render('default', $data_rs, $msg, $status);
    }

    //返回当前的毫秒时间戳
    public function msectime() {
        list($msec, $sec) = explode(' ', microtime());
        $msectime = (float)sprintf('%.0f', (floatval($msec) + floatval($sec)) * 1000);
        return $msectime;
    }

    /**
     * 修改购物车数量
     *
     * @access public
     */
    public function editQuantity()
    {
        session_start();
        if($this->msectime() - $_SESSION['click_time'] <= 500)
            throw new Zero_Exception_Db(__('你的点击太快了!'));
        $_SESSION['click_time'] = $this->msectime();
        Zero_Perm::checkLogin(true);
        
        $data['cart_id']       = s('cart_id'); // id
        $data['cart_quantity'] = i('cart_quantity'); // 购买商品数量
        $quantity = i('cart_quantity'); 
        $cart_id = $data['cart_id'];
        $data_rs = $data;
        unset($data['cart_id']);
        
        $step = i('step', 0); //是否逐步递增、减, 为0，怎直接更新为cart_quantity
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Perm::checkDataRights($user_id, $this->userCartModel->get($cart_id))  )
        {
            $cart_row = $this->userCartModel->getOne( $cart_id );
            $check_buylimit = $this->userCartModel->checkBuyLimit($cart_row['item_id'],$data['cart_quantity']);
            if( !$check_buylimit ){
                throw new Zero_Exception_Db(__('超出限购数量!'));  
            }

            $item_row = Product_ItemModel::getInstance()->getOne($cart_row['item_id']);
            if($item_row['item_quantity'] < $cart_row['cart_quantity'] + $data['cart_quantity'])
            {
                throw new Zero_Exception_Db(__('商品库存不足，目前库存为:').$item_row['item_quantity']);
            }
            

            $flag = $this->userCartModel->edit($cart_id, $data, $step);
            
            if ($flag !== false)
            {
                $msg    = __('操作成功');
                $status = 200;
                
                
                $page = i('page', 1);  //当前页码
                $rows = i('rows', 10); //每页记录条数
                $sort = grid_sort();
                
                $column_row = array();
                
                //权限判断
                $user_id               = Zero_Perm::getUserId();
                $column_row['user_id'] = $user_id;
                //$column_row['user_id'] = 1;
                $is_mp = i('is_mp');
                if($is_mp==1){
                    $column_row['is_mp'] = 1;
                    $column_row['micro_store_id'] = i('micro_store_id');
                }
                
                $data = $this->userCartModel->getLists($column_row, $sort, $page, $rows);
                
                //计算满单免运费
                $data = $this->userCartModel->calFreeFreight($data);
            }
            else
            {
                $msg    = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }
        
        
        $this->render('default', $data, $msg, $status);
    }

     /**
     * 添加购物车-商品名称及价格是否需要冗余？
     *
     * @access public
     */
    public function addCart()
    {
        // if (!Zero_Perm::checkUserPerm(true))
        // {
        //     $msg    = __('需要登录');
        //     $status = 250;
        //     return $this->redirect(url('Login', 'login'), $msg, $status);
        // }

        $data['item_id'] = s('item_id'); // 商品id
        //$data['cart_quantity']    = max(1, i('cart_quantity', i('quantity'))); // 购买商品数量
        $data['cart_quantity']    = i('cart_quantity', i('quantity', 1)); // 购买商品数量
        $data['cart_type']        = i('cart_type', 1); // 1:购买  2:积分兑换
        $data['activity_id']      = i('activity_id', 0); // 活动id
        $data['activity_item_id'] = i('activity_item_id', 0); // 活动前置条件商品id

        unset($data['cart_id']);

        // 权限判断
        $user_id = Zero_Perm::getUserId();

        $data['user_id'] = $user_id;

        $cart_id = false;
        //
      if ($data['item_id']) {
            $check_buylimit = $this->userCartModel->checkBuyLimit($data['item_id'],$data['cart_quantity']);
            if( !$check_buylimit ){
                throw new Zero_Exception_Db(__('超出限购数量!'));  
            }

            $item_rows = Product_ItemModel::getInstance()->getItem($data['item_id']);
            $item_row  = current($item_rows);

            if ($item_row) {
                $cart_id = $this->userCartModel->addCart($user_id, $data['item_id'], $data['cart_quantity'], $data['cart_type'], $data['activity_id'], $data['activity_item_id']);
                // var_dump($cart_id);die;
            }

            $data = $data + $item_row;
        }

        if (false !== $cart_id) {
            $msg    = __('操作成功');
            $status = 200;
        } else {
            $msg    = __('操作失败');
            $status = 250;
        }
       
        
        $column_row = array();
        
        //权限判断
        $user_id               = Zero_Perm::getUserId();
        $user_id               = 10001;
        $column_row['user_id'] = $user_id;
        
        if ($store_id = i('store_id'))
        {
            $column_row['store_id'] = $store_id;
        }
        
        $data = $this->userCartModel->getLists($column_row, array(), 1, 100);
        //计算满单免运费
        $data = $this->userCartModel->calFreeFreight($data);

        $data_rs = current( $data['items'] );

        $this->render('default', $data, $msg, $status);
    }
    

    /**
     * 删除购物车
     *
     * @access public
     */
    public function removeCart()
    {
        Zero_Perm::checkLogin(true);
        
        $cart_id_str = s('cart_id'); //id ","分割
        $cart_id_row = explode(',', $cart_id_str);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        //var_dump($user_id);
        //var_dump($cart_id_row);
        //var_dump($this->userCartModel->get($cart_id_row));
        if (Zero_Perm::checkDataRights($user_id, $this->userCartModel->get($cart_id_row)))
        {
            $flag = $this->userCartModel->remove($cart_id_row);
            
            if ($flag !== false)
            {
                $msg    = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg    = __('操作失败1');
                $status = 250;
            }
        }
        else
        {
            $msg    = __('操作失败2');
            $status = 250;
        }
        
        $column_row = array();
        
        //权限判断
        $user_id               = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;
        
        if ($store_id = i('store_id'))
        {
            $column_row['store_id'] = $store_id;
        }
        
        $data = $this->userCartModel->getLists($column_row, array(), 1, 100);
        //计算满单免运费
        $data = $this->userCartModel->calFreeFreight($data);

        $data_rs = current( $data['items'] );

        $this->render('default', $data, $msg, $status);
    }
    
     /**
     * 修改购物车-商品名称及价格是否需要冗余？
     *
     * @access public
     */
    public function editCart()
    {
        Zero_Perm::checkLogin(true);
        
        $data['cart_id']       = s('cart_id'); // id
        //$data['user_id']       = i('user_id'); // 买家id
        //$data['store_id']      = i('store_id'); // 店铺id
        //$data['item_id']       = s('item_id'); // 商品id
        $data['cart_quantity'] = i('cart_quantity'); // 购买商品数量
        //$data['cart_type']     = i('cart_type'); // 1:购买  2:积分兑换
        //$data['suite_id']      = i('suite_id'); // 组合套装ID
        //$data['exchange_id']   = i('exchange_id'); // 积分兑换ID
        
        
        $cart_id = $data['cart_id'];
        $data_rs = $data;
        unset($data['cart_id']);
        
        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (Zero_Perm::checkDataRights($user_id, $this->userCartModel->get($cart_id)))
        {   
            $check_buylimit = $this->userCartModel->checkBuyLimit($data['item_id'],$data['cart_quantity']);
            if( !$check_buylimit ){
                throw new Zero_Exception_Db(__('超出限购数量!'));  
            }

            $flag = $this->userCartModel->edit($cart_id, $data);
            
            if ($flag !== false)
            {
                $msg    = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg    = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg    = __('操作失败');
            $status = 250;
        }
        
        $column_row = array();
        
        //权限判断
        $user_id               = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;
        
        if ($store_id = i('store_id'))
        {
            $column_row['store_id'] = $store_id;
        }
        
        $data = $this->userCartModel->getLists($column_row, array(), 1, 100);
        //计算满单免运费
        $data = $this->userCartModel->calFreeFreight($data);

        $data_rs = current( $data['items'] );
        $this->render('default', $data_rs, $msg, $status);
    }
    
}

