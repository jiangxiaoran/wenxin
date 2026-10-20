<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 活动-通过插件实现控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-24, Javi
 * @request int $activity_id 活动编号
 * @request int $store_id 店铺编号
 * @request int $store_id 用户编号
 * @request string $activity_name 活动名称
 * @request string $activity_title 活动标题
 * @request string $activity_remark 活动说明
 * @request int $activity_combo_id 套餐编号
 * @request int $activity_type_id 活动类型
 * @request string $activity_starttime 活动开始时间
 * @request string $activity_endtime 活动结束时间
 * @request int $activity_state 活动状态(ENUM):0-未开启;1-正常;2-已结束;3-管理员关闭
 * @request string $activity_rule 活动规则(json):不检索{rule_id:{}, rule_id:{}},统一解析规则{"requirement":{"buy":{"item":[1,2,3],"subtotal":"通过计算修正满足的条件"}},"rule":[{"total":100,"max_num":1,"item":{"1":1,"1200":3}},{"total":200,"max_num":1,"item":{"1":1,"1200":3}}]}
 */
class Api_Store_ActivityBuyItemCtl extends Api_Controller
{
    /* @var $storeActivityBaseModel Store_ActivityBaseModel */
    public $storeActivityBaseModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        //$this->storeActivityBaseModel = new Store_ActivityBaseModel();
        $this->storeActivityBaseModel = Store_ActivityBaseModel::getInstance();

        $this->model = $this->storeActivityBaseModel;
    }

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
     * 活动-通过插件实现管理界面
     *
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 活动-通过插件实现列表数据
     *
     * @access public
     */
    public function lists()
    {
        $data = array();
        $data['items'] = array();
        $item_price_row = array();
        $activity_item_min_quantity=array();
        $activity_num_quantity=array();
        $item_id_row = array();

        $activity_id = i('activity_id');

        $total_id = i('total_id');

        $action = s('action');

        $activity_row = $this->storeActivityBaseModel->getOne($activity_id);

        if($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN || $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_POINT_SHOPPING)
        {
            $item_id_row =  $activity_row['activity_rule']['requirement']['buy']['item'];

        }
        elseif($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT || $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE)
        {

            $item_id_row = array_column($activity_row['activity_rule']['discount'], 'item_id');
            $item_price_row = array_column($activity_row['activity_rule']['discount'], 'price');
        }elseif ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE)
        {
            $item_id_row = array_column($activity_row['activity_rule']['discount'], 'item_id');
            $item_price_row = array_column($activity_row['activity_rule']['discount'], 'price');
            $activity_item_min_quantity=array_column($activity_row['activity_rule']['discount'], 'activity_item_min_quantity');
            $activity_num_quantity=array_column($activity_row['activity_rule']['discount'], 'activity_num_quantity');
        }
        elseif($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT && $action == 'item')
        {

            $item_id_row = $activity_row['activity_rule']['rule'][$total_id]['item'];
        }

        $item_row = Product_ItemModel::getInstance()->getItem($item_id_row);
        $item_row = array_values($item_row);
        // 赠品活动数据读取
        if(($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT && $action != 'item'))
        {

            foreach($activity_row['activity_rule']['rule'] as $k => $val)
            {
                $data['items'][$k]['activity_id'] = $activity_id;
                $data['items'][$k]['total'] = $val['total'];
                $data['items'][$k]['item'] =Product_ItemModel::getInstance()->getItem( $val['item'] , false);
                $data['items'][$k]['total_id'] = $k;
                $data['items'][$k]['id'] = $k;
                if($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN)
                {
                    $data['items'][$k]['max_num'] = $val['max_num'];
                }

            }

        }
        else if ($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_POINT_SHOPPING)
        {
            // 积分购物数据修正
            $activity_item_row = Store_ActivityItemModel::getInstance()->find(array('activity_id' => $activity_id));
            $activity_item_row = array_reset(array('item_id'), $activity_item_row);
            foreach($item_row as $key=>$val)
            {
                $data['items'][$key]['activity_id'] = $activity_id;
                $data['items'][$key]['item_id'] = $val['item_id'];
                $data['items'][$key]['product_name'] = $val['product_item_name'];
                $data['items'][$key]['product_image'] = $val['product_image'];
                $data['items'][$key]['item_unit_price'] = $val['item_unit_price'];
                $data['items'][$key]['activity_item_price']   = $activity_item_row[$val['item_id']]['activity_item_price'];//用限时折扣的价格当积分兑换的价格
                $data['items'][$key]['activity_points_num'] = $activity_item_row[$val['item_id']]['activity_points_num'] ? $activity_item_row[$val['item_id']]['activity_points_num'] : __("未设置");
                $data['items'][$key]['activity_level_limits']   = $activity_item_row[$val['item_id']]['activity_level_limits'];
                $data['items'][$key]['activity_points_product_num']   = $activity_item_row[$val['item_id']]['activity_points_product_num'];
            }

        }
        else if($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE)
        {
            foreach($item_row as $key=>$val)
            {
                $data['items'][$key]['activity_id'] = $activity_id;
                $data['items'][$key]['item_id'] = $val['item_id'];
                $data['items'][$key]['product_name'] = $val['product_item_name'];
                $data['items'][$key]['item_quantity'] = $val['item_quantity'];
                $data['items'][$key]['product_image'] = $val['product_image'];
                $data['items'][$key]['item_unit_price'] = $val['item_unit_price'];
                if($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE || $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE)
                {
                    $data['items'][$key]['item_discount_price'] = $item_price_row[$key];
                    $data['items'][$key]['activity_item_min_quantity'] = $activity_item_min_quantity[$key];
                    $data['items'][$key]['activity_num_quantity'] = $activity_num_quantity[$key];
                }

                $data['items'][$key]['item'] = $this->storeActivityBaseModel->getActivityAllItem($activity_row);
            }
        }
        else {

            foreach($item_row as $key=>$val)
            {
                $data['items'][$key]['activity_id'] = $activity_id;
                $data['items'][$key]['item_id'] = $val['item_id'];
                $data['items'][$key]['product_name'] = $val['product_item_name'];
                $data['items'][$key]['product_image'] = $val['product_image'];
                $data['items'][$key]['item_unit_price'] = $val['item_unit_price'];
                if($activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT)
                {

                    $item_id =  $val['item_id'];
                    $item_discount_price = 0 ;
                    foreach ($item_id_row as $kk=>$vv){
                        if($vv == $item_id ){
                            $item_discount_price = $item_price_row[$kk];
                            break ;
                        }
                    }

                    $data['items'][$key]['item_discount_price'] =  $item_discount_price ;
                }
                if( $activity_row['activity_type_id'] == StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE)
                {
                    $data['items'][$key]['item_discount_price'] = $item_price_row[$key];
                }


                $data['items'][$key]['item'] = $this->storeActivityBaseModel->getActivityAllItem($activity_row);
            }

        }

        $data['records']=  count(  $data['items']);;
        $this->render('default', $data);
    }

    public function listItem()
    {
        $activity_id = i('activity_id');

        $activity_row = $this->storeActivityBaseModel->getOne($activity_id);

        $item_id_row =  $activity_row['activity_rule']['requirement']['buy']['item'];

        $item_row = Product_ItemModel::getInstance()->getItem($item_id_row);
        $item_row = array_values($item_row);

        $data = array('items'=>array());

        foreach($item_row as $key=>$val)
        {
            $data['items'][$key]['activity_id']           = $activity_id;
            $data['items'][$key]['item_id']               = $val['item_id'];
            $data['items'][$key]['id']                    = $val['item_id'];
            $data['items'][$key]['product_item_name']     = $val['product_item_name'];
            $data['items'][$key]['product_image']         = $val['product_image'];
            $data['items'][$key]['item_unit_price']       = $val['item_unit_price'];
            $data['items'][$key]['activity_level_limits'] = $val['activity_level_limits'];
            $data['items'][$key]['activity_points_num']   = $val['activity_points_num'];
            $data['items'][$key]['activity_points_product_num']   = $val['activity_points_product_num'];
            $data['records']=$key+1;
        }

        $this->render('default', $data);


    }

    public function listBarginRule()
    {
        $activity_id = i('activity_id');

        $activity_row = $this->storeActivityBaseModel->getOne($activity_id);

        $data = array();
        foreach($activity_row['activity_rule']['rule'] as $k => $val)
        {
            $data['items'][$k]['activity_id'] = $activity_id;
            $data['items'][$k]['total'] = $val['total'];

            $data['items'][$k]['total_id'] = $k;
            $data['items'][$k]['id'] = $k;
            $data['items'][$k]['max_num'] = $val['max_num'];


            if($val['item'])
            {
                $item_id_row = [];
                foreach($val['item'] as $key => $item )
                {
                    $item_id_row[] = $key;
                }

                $data['items'][$k]['item'] = Product_ItemModel::getInstance()->getItem($item_id_row, false);

            }
            else
            {
                $data['items'][$k]['item'] = [];
            }

        }
        $res=count($data['items']);
        $data['records']=$res;

        $this->render('default', $data);

    }


    public function listBarginItem()
    {

        $activity_id = i('activity_id');

        $total_id = i('total_id');

        $activity_row = $this->storeActivityBaseModel->getOne($activity_id);

        $item_id_row = array_keys($activity_row['activity_rule']['rule'][$total_id]['item']);

        $item_replace_row = array_values($activity_row['activity_rule']['rule'][$total_id]['item']);

        $item_row = Product_ItemModel::getInstance()->getItem($item_id_row);
        $item_row = array_values($item_row);

        foreach($item_row as $key=>$val)
        {
            $data['items'][$key]['activity_id'] = $activity_id;
            $data['items'][$key]['item_id'] = $val['item_id'];
            $data['items'][$key]['product_item_name'] = $val['product_item_name'];
            $data['items'][$key]['product_image'] = $val['product_image'];
            $data['items'][$key]['item_unit_price'] = $val['item_unit_price'];

            $data['items'][$key]['item_replace_price'] = $item_replace_row[$key] ? $item_replace_row[$key] : '0.00';


        }
        $res=count($data['items']);
        $data['records']=$res;

        $this->render('default', $data);

    }


    public function listReductionRule()
    {

        $activity_id = i('activity_id');

        $activity_row = $this->storeActivityBaseModel->getOne($activity_id);
        foreach($activity_row['activity_rule']['rule'] as $k => $val)
        {
            $data['items'][$k]['activity_id'] = $activity_id;
            $data['items'][$k]['total'] = $val['total'];
            $data['items'][$k]['total_id'] = $k;
            $data['items'][$k]['id'] = $k;
            $data['records']=$k+1;
            $data['items'][$k]['max_num'] = $val['max_num'];

            $data['items'][$k]['item'] = Product_ItemModel::getInstance()->getItem($val['item'], false);

        }

        $this->render('default', $data);


    }

    /**
     * 添加活动-通过插件实现
     *
     * @access public
     */
    public function add()
    {

        $activity_id  = i('activity_id')   ;
        $item_id = r('item_id');

        $store_id = Zero_Perm::getStoreId();

        $item_id_row = false;

        if (Zero_Perm::checkDataRights($store_id, $rows=$this->storeActivityBaseModel->get($activity_id), 'store_id'))
        {
            $row = $this->storeActivityBaseModel->getOne($activity_id);

            $this->storeActivityBaseModel->sql->startTransactionDb();

            if($row['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT || $row['activity_type_id'] == StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE)
            {

                $item_id_row = $this->storeActivityBaseModel->addDiscountItem($activity_id, $item_id, $store_id, $row);

            }
            elseif($row['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN)
            {
                $total_id = i('total_id');

                $item_id_row = $this->storeActivityBaseModel->addBarginRuleItem($activity_id, $item_id, $total_id, $store_id, $row);

            }
            elseif($row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT)
            {
                $total_id = i('total_id');

                $item_id_row = $this->storeActivityBaseModel->addGiftItem($activity_id, $item_id, $total_id, $store_id, $row);
                // Zero_Log::log(json_decode($item_id_row), '$item_id_row');
            }elseif ($row['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE)
            {

                $item_id_row = $this->storeActivityBaseModel->addFlashItem($activity_id, $item_id, $store_id, $row);

            }
            else
            {

                $item_id_row = $this->storeActivityBaseModel->addBuyItem($activity_id, $item_id, $store_id ,$row);
            }


            if ($item_id_row !== false  && $this->storeActivityBaseModel->sql->commitDb())
            {

                $msg = $this->storeActivityBaseModel->msg->getMsg();

                if(!$msg)
                {
                    $msg = __('操作成功');
                }

                $status = 200;

            } else {

                $this->storeActivityBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;

            }
        }
        else
        {

            $msg = __('操作失败');
            $status = 250;
        }

        $data['activity_id'] = $activity_id;
        $data['item_id_row'] = $item_id_row;
        $data['item_id'] = $item_id;

        $this->render('default', $data, $msg, $status);
    }

    public function addItem2()
    {
        $item_id = r('item_id');
        if(!is_array($item_id))
        {
$item_id=explode(',', $item_id);
        }
        $this->storeActivityBaseModel->checkItem($item_id);
    }

    public function addItem()
    {
        $activity_id  = i('activity_id') ;
        $item_id = r('item_id');

        $store_id = Zero_Perm::getStoreId();

        $item_id_row = false;

        if (Zero_Perm::checkDataRights($store_id, $row=$this->storeActivityBaseModel->getOne($activity_id), 'store_id'))
        {
            $this->storeActivityBaseModel->sql->startTransactionDb();

            $item_id_row = $this->storeActivityBaseModel->addBuyItem($activity_id, $item_id, $store_id ,$row);

            if ($item_id_row !== false  && $this->storeActivityBaseModel->sql->commitDb())
            {

                $msg = $this->storeActivityBaseModel->msg->getMsg();

                if(!$msg)
                {
                    $msg = __('操作成功');
                }

                $status = 200;

            } else {

                $this->storeActivityBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;

            }

        }
        else
        {


            $msg = __('操作失败');
            $status = 250;

        }

        $data['activity_id'] = $activity_id;
        $data['item_id_row'] = $item_id_row;


        $this->render('default', $data, $msg, $status);


    }
    /**
     * 删除活动-通过插件实现
     *
     * @access public
     */
    public function remove()
    {
        $activity_id = i('activity_id'); //活动编号 ","分割

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        $action = s('action');

        if (Zero_Perm::checkDataRights($store_id, $rows=$this->storeActivityBaseModel->get($activity_id), 'store_id'))
        {
            $row = $this->storeActivityBaseModel->getOne($activity_id);

            $item_id = i('item_id');

            $this->storeActivityBaseModel->sql->startTransactionDb();

            if($row['activity_type_id'] == StateCode::ACTIVITY_TYPE_LIMITED_DISCOUNT || $row['activity_type_id'] == StateCode::ACTIVITY_TYPE_DISCOUNT_PACKAGE)
            {
                $flag = $this->storeActivityBaseModel->removeDiscountItem($activity_id, $item_id, $row);
            }
            elseif ($row['activity_type_id'] == StateCode::ACTIVITY_TYPE_FLASHSALE )
            {
                $flag = $this->storeActivityBaseModel->removeFlashItem($activity_id, $item_id, $row);
            }
            elseif($row['activity_type_id'] == StateCode::ACTIVITY_TYPE_BARGAIN && $action == 'item')
            {

                $total_id = i('total_id');

                $flag = $this->storeActivityBaseModel->removeBarginRuleItem($activity_id, $item_id,$total_id, $row);

            }
            elseif(($row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT && $action == 'item') )
            {
                $total_id = i('total_id');

                $flag = $this->storeActivityBaseModel->removeGiftItem($activity_id, $item_id, $total_id, $row);
            }
            else
            {
                $flag = $this->storeActivityBaseModel->removeBuyItem($activity_id, $item_id, $row);

            }

            if ($flag !== false  && $this->storeActivityBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeActivityBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }

            $data['item_id'][] = $item_id;


        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }



        $this->render('default', $data, $msg, $status);
    }


    public function removeItem()
    {

        $activity_id = i('activity_id'); //活动编号 ","分割
        //权限判断
        $store_id = Zero_Perm::getStoreId();
        $item_id = i('item_id');
        // 检查一下权限
        
        $rows=$this->storeActivityBaseModel->getOne($activity_id);
        if($rows){

        }else{
            $msg = __('活动不存在');
            $status = 250;
            $data = array();
            $this->render('default', $data, $msg, $status);
        }

        $flag = $this->storeActivityBaseModel->removeBuyItem($activity_id, $item_id, $row);
        if($flag !== false)
        {
                $msg = __('操作成功');
                $status = 200;
        }
        else
        {
            $msg = __('操作失败！');
            $status = 250;
        }


        $data['item_id'][] = $item_id;

        $this->render('default', $data, $msg, $status);

    }


    public function removeRule()
    {

        $activity_id = i('activity_id'); //活动编号 ","分割
        $store_id = Zero_Perm::getStoreId();

        $total_id = i('total_id');

        if (Zero_Perm::checkDataRights($store_id, $rows=$this->storeActivityBaseModel->get($activity_id), 'store_id')) {

            $row = $this->storeActivityBaseModel->getOne($activity_id);

            $flag = $this->storeActivityBaseModel->removeRule($activity_id, $total_id, $row);

            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;

            }
            else
            {

                $msg = __('操作失败');
                $status = 250;
            }

        }
        else
        {

            $msg = __('操作失败');
            $status = 250;

        }

        $data['total_id'][] = $total_id;

        $this->render('default', $data, $msg, $status);

    }

    public function editPointShoppingCell()
    {
        $activity_id = i('activity_id');

         $data['activity_level_limits'] = i('activity_level_limits');
         
         if(isset($_POST["activity_points_num"])){
            $data['activity_points_num'] = i('activity_points_num');
         }
         if(isset($_POST["activity_points_product_num"])){
            $data['activity_points_product_num'] = i('activity_points_product_num');
         }
         
         if(isset($_POST["activity_item_price"])){
            $data['activity_item_price'] = f('activity_item_price');
         }
         
        

        $item_id = i('id');

        $store_id = Zero_Perm::getStoreId();

        $row = $this->storeActivityBaseModel->getOne($activity_id);
        if (Zero_Perm::checkDataRights($store_id, $row, 'store_id') && isset($data))
        {
            if($data['activity_level_limits']==0)
            {
                $data['activity_level_limits'] ="0";
            }
             // 验证一下数据信息
            
            $where = array();
            $where["activity_id"] = $activity_id;
            $where["item_id"] = $item_id ;
            $item_cur = Store_ActivityItemModel::getInstance() ->find($where);
            if($item_cur){

            }else{
                throw new Exception('数据信息不完整，请删除重新添加');
                return false ;
            }


            $flag = Store_ActivityItemModel::getInstance()->editCond(array('activity_id' => $activity_id, 'item_id' => $item_id), $data);

            if ($flag !== false) {

                $msg    = __('操作成功');
                $status = 200;
            } else {

                $msg    = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['activity_id'] = $activity_id;
        $data['item_id'] = $item_id;

        $this->render('default', $data, $msg, $status);
    }
    public function editFlashCell()
    {
        $rs_row = array();
        $data=array();


         $activity_item_min_quantity= i('activity_item_min_quantity');
          $item_discount_price= s('item_discount_price');
        $activity_num_quantity= i('activity_num_quantity');
        $activity_id = i('activity_id');
        $item_id = i('id');
        $activity_row = Store_ActivityBaseModel::getInstance()->getOne($activity_id);
        unset($activity_row['id']);

        $data['activity_rule'] = $activity_row['activity_rule'];

        $item_id_row = array_column_unique($data['activity_rule']['discount'], 'item_id');
        if($activity_item_min_quantity=="" )
        {
            $activity_item_min_quantity=  $data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['activity_item_min_quantity'];
             $item_ids=$data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['item_id'];
        }
        if($item_discount_price=="")
        {
            $item_discount_price= $data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['price'];
            $item_ids=$data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['item_id'];
        }
        if($activity_num_quantity=="")
        {
            $activity_num_quantity= $data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['activity_num_quantity'];
            $item_ids=$data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['item_id'];
        }
        $data['activity_rule']['requirement']['buy']['subtotal'] = $data['activity_rule']['requirement']['buy']['subtotal'] - $data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['price'] + $item_discount_price;
        $data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['item_id'] = $item_ids;
        $data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['price'] = $item_discount_price;
        $data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['activity_item_min_quantity'] = $activity_item_min_quantity;
        $data['activity_rule']['discount'][array_search($item_id, $item_id_row)]['activity_num_quantity'] = $activity_num_quantity;

       $flag = Store_ActivityBaseModel::getInstance()->edit($activity_id, $data);

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('更新活动内容失败!'));
        }


        $flag = Store_ActivityItemModel::getInstance()->editCond(array('activity_id' => $activity_id, 'item_id' => i('id')), array('activity_item_price' => i('item_discount_price')));

        if (false === check_rs($flag, $rs_row))
        {
            throw new Zero_Exception_Db(__('修改限时折扣商品信息失败!'));
        }

        return is_ok($rs_row);
    }



    public function cellEdit()
    {

        $activity_id = i('activity_id');
        $item_discount_price = s('item_discount_price');
        $item_id = i('id');

        $store_id = Zero_Perm::getStoreId();

        $flag = false;

        if (Zero_Perm::checkDataRights($store_id, $rows=$this->storeActivityBaseModel->get($activity_id), 'store_id'))
        {
            $flag = $this->storeActivityBaseModel->editCell($activity_id, $item_discount_price, $item_id );
            $this->storeActivityBaseModel->sql->startTransactionDb();

            if ($flag !== false  && $this->storeActivityBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeActivityBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['activity_id'] = $activity_id;
        $data['item_id'] = $item_id;
        $data['item_discount_price'] = s('item_discount_price');
        $data['activity_rule']['requirement']['buy']['subtotal'] = $flag;

        $this->render('default', $data, $msg, $status);
    }


    public function cellEditRule()
    {
        $activity_id = i('activity_id');
        $id = i('id');

        $post_cell = array_keys($_POST);

        $store_id = Zero_Perm::getStoreId();

        if (Zero_Perm::checkDataRights($store_id, $rows=$this->storeActivityBaseModel->get($activity_id), 'store_id'))
        {

            $row = $this->storeActivityBaseModel->getOne($activity_id);
            $data['activity_rule'] = $row['activity_rule'];

            if(in_array('total', $post_cell))
            {
                $data['activity_rule']['rule'][$id]['total'] = i('total');

            }

            if(in_array('max_num', $post_cell))
            {
                $data['activity_rule']['rule'][$id]['max_num'] = i('max_num');

            }

            $flag = $this->storeActivityBaseModel->edit($activity_id, $data);


            if ($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->storeActivityBaseModel->sql->rollBackDb();

                $msg = __('操作失败');
                $status = 250;
            }

        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }


        $data['activity_id'] = $activity_id;
        $data['total_id'] = $id;
        $this->render('default', $data, $msg, $status);

    }

    public function addRule()
    {
        $activity_id = i('activity_id');

        $store_id = Zero_Perm::getStoreId();

        $total = i('total',0);

        $max_num = i('max_num',0);

        $item = r('item',[]);

        $data = array();

        $data_rs['total'] = $total;
        $data_rs['max_num'] = $max_num;
        $data_rs['item'] = $item;



        if (Zero_Perm::checkDataRights($store_id, $row=$this->storeActivityBaseModel->getOne($activity_id), 'store_id'))
        {

            $data['activity_rule'] = $row['activity_rule'];

            $rule = array('total'=>$total,'max_num'=>$max_num, 'item'=>$item);

            if ($row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT)
            {
                $rule['max_num'] = 1;
            }

            array_push($data['activity_rule']['rule'], $rule);


            $data['activity_rule']['rule'] = array_values($data['activity_rule']['rule']);

            $flag = $this->storeActivityBaseModel->edit($activity_id, $data);

            $data_rs['id'] = count( $data['activity_rule']['rule'] ) - 1;

            if($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;

            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;

        }

        $this->render('default', $data_rs, $msg, $status);
    }

    public function editRule()
    {
        $activity_id = i('activity_id');

        $store_id = Zero_Perm::getStoreId();

        $id = i('id');

        $total = i('total',0);

        $max_num = i('max_num',0);

        $item = r('item',[]);

        $data = array();

        $data_rs['total'] = $total;
        $data_rs['max_num'] = $max_num;
        $data_rs['id'] = $id;
        $data_rs['item'] = [];

        if (Zero_Perm::checkDataRights($store_id, $row=$this->storeActivityBaseModel->getOne($activity_id), 'store_id'))
        {
            $data['activity_rule'] = $row['activity_rule'];

            $rule = array('total'=>$total,'max_num'=>$max_num);

            if ($row['activity_type_id'] == StateCode::ACTIVITY_TYPE_GIFT)
            {
                $rule['max_num'] = $max_num ? $max_num : 1;
            }


            $data['activity_rule']['rule'][$id] = $rule;

            $data['activity_rule']['rule'] = array_values($data['activity_rule']['rule']);

            $flag = $this->storeActivityBaseModel->edit($activity_id, $data);


            if($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;

            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;

        }


        $this->render('default', $data_rs, $msg, $status);
    }

    public function cellEditReplace()
    {
        $activity_id = i('activity_id');
        $total_id = i('total_id');
        $item_id = i('id');
        $item_replace_price = i('item_replace_price');

        $store_id = Zero_Perm::getStoreId();

        $row = $this->storeActivityBaseModel->getOne($activity_id);

        if (Zero_Perm::checkDataRights($store_id, $row, 'store_id'))
        {

            $data['activity_rule'] = $row['activity_rule'];
            $data['activity_rule']['rule'][$total_id]['item'][$item_id] = $item_replace_price;
            $data['activity_rule']['rule'] = array_values($data['activity_rule']['rule']);

            $flag = $this->storeActivityBaseModel->edit($activity_id, $data);

            if($flag !== false)
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $msg = __('操作失败');
                $status = 250;
            }

        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $data['item_id'] = $item_id;
        $data['item_replace_price'] = $item_replace_price;
        $this->render('default', $data, $msg, $status);

    }


}
