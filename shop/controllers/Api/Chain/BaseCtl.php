<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 门店控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-18, Javi
 * @request int $chain_id 门店Id
 * @request int $store_id 所属店铺
 * @request string $chain_name 门店名称
 * @request string $chain_mobile 手机号码
 * @request string $chain_telephone 联系电话
 * @request string $chain_contacter 联系人
 * @request string $chain_lng 经度
 * @request string $chain_lat 纬度
 * @request string $chain_district_info 地区
 * @request string $chain_address 实体店铺详细地址
 * @request string $chain_opening_hours 营业时间
 * @request string $chain_close_hours 营业时间
 * @request string $chain_traffic_line 交通路线
 * @request string $chain_img 门店图片
 * @request string $chain_time 添加时间
 */
class Api_Chain_BaseCtl extends Api_Controller
{
    /* @var $chainBaseModel Chain_BaseModel */
    public $chainBaseModel = null;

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

        //$this->chainBaseModel = new Chain_BaseModel();
        $this->chainBaseModel = Chain_BaseModel::getInstance();
        
        $this->model = $this->chainBaseModel;
    }

    /**
     * 门店首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 门店管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 门店列表数据
     * 
     * @access public
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

//        $chain_name = s('chain_name', '');
//        $chain_id = i('chain_id', 0);


//        if ($chain_name) {
//            $column_row['chain_name:like'] = '%' .  trim($chain_name) . '%';
//        }
        $column_row = array();
        if ($chain_name=s("chain_name")) {
            $column_row['chain_name:like'] = '%' . $chain_name. '%';
        }

        if ($chain_id=i("chain_id")) {
            $column_row['chain_id'] = $chain_id;
        }


        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
            $column_row['store_id'] = $store_id;
        }
    

        $data = $this->chainBaseModel->getLists($column_row, $sort, $page, $rows);
        $data['items'] = Store_BaseModel::getInstance()->fixStoreData($data['items']);

        $this->render('default', $data);
    }

    /**
     * 读取门店
     * 
     * @access public
     */
    public function get()
    {
        $chain_id_row = id('chain_id'); //门店Id

        $rows = $this->chainBaseModel->get($chain_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $store_id = Zero_Perm::getStoreId();
    
            if (!Zero_Perm::checkDataRights($store_id, $rows, 'store_id'))
            {
                $rows = array();
            }
        }
        

        $this->render('default', $rows);
    }

    /**
     * 添加门店
     *
     * @access public
     */
    public function add()
    {
        $store_id = Zero_Perm::getStoreId();

        $data['chain_id']               = i('chain_id')                   ; // 门店Id
        $data['store_id']               = $store_id                   ; // 所属店铺
        $data['chain_name']             = s('chain_name')                 ; // 门店名称
        $data['chain_mobile']           = s('chain_mobile')               ; // 手机号码
        $data['chain_telephone']        = s('chain_telephone')            ; // 联系电话        
        $data['chain_contacter']        = s('chain_contacter')            ; // 联系人          
        $data['chain_lng']              = s('chain_lng')                  ; // 经度            
        $data['chain_lat']              = s('chain_lat')                  ; // 纬度            
        $data['chain_district_id']    = s('chain_district_id')        ; // 地区
        $data['chain_district_info']    = s('chain_district_info')        ; // 地区
        $data['chain_address']          = s('chain_address')              ; // 实体店铺详细地址
        $data['chain_opening_hours']    = s('chain_opening_hours')        ; // 营业时间        
        $data['chain_close_hours']      = s('chain_close_hours')        ; // 营业时间
        $data['chain_traffic_line']     = s('chain_traffic_line')         ; // 交通路线
        $data['chain_img']              = s('chain_img')                  ; // 门店图片        
        $data['chain_time']             = get_datetime()                 ; // 添加时间

        $user_nickname               = s('user_account')                   ; // 门店Id
        $user_password               = s('user_password')                   ; // 门店Id
       

        $chain_admin_id              = s('chain_admin_id')                  ;

        unset($data['chain_id']);
        
        //权限判断
        $data['store_id'] = $store_id;
        if ($store_id) {
            //开启事务
            $this->chainBaseModel->sql->startTransactionDb();

            if ($user_password==" ")
            {
                throw new Exception(__('密码必须填写！'));
            }
            
            $user_row = User_InfoModel::getInstance()->register($user_nickname, $user_password);

        
            // if (!$user_row) {
            //     throw new Exception(__('新建用户失败！'));
            // }

            $chain_id = $this->chainBaseModel->addChain($data, $user_row['user_id']);

            if ($chain_id && $this->chainBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->chainBaseModel->sql->rollBackDb();
                $msg = __('操作失败');
                $status = 250;
            }
        } else {
            $msg = __('操作失败');
            $status = 250;
        }


        $data['chain_id'] = isset($chain_id) ? $chain_id : 0;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 设置门店管理员
     *
     * @access public
     */
    public function setAdmin()
    {
        $data['chain_id']               = i('chain_id')                   ; // 门店Id
        $data['user_nickname']               = s('user_nickname')                   ; // 门店Id
        $data['user_password']               = s('user_password')                   ; // 门店Id

        $store_id = Zero_Perm::getStoreId();

        if (Zero_Perm::checkDataRights($store_id, $rows=$this->chainBaseModel->get($data['chain_id']), 'store_id')) {
            //开启事务
            $this->chainBaseModel->sql->startTransactionDb();

            if (!$data['user_password'])
            {
                throw new Exception(__('密码必须填写！'));
            }
            
            $user_row = User_InfoModel::getInstance()->register($data['user_nickname'], $data['user_password']);


            if (!$user_row) {
                throw new Exception(__('新建用户失败！'));
            }

            $flag = $this->chainBaseModel->addChainAdmin(array('chain_id' => $data['chain_id'], 'user_id' => $user_row['user_id'], 'store_id' => $store_id));

            if ($flag && $this->chainBaseModel->sql->commitDb())
            {
                $msg = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->chainBaseModel->sql->rollBackDb();
                $msg = __('failure1');
                $status = 250;
            }
        } else {
            $msg = __('failure2');
            $status = 250;
        }


        $this->render('default', $data, $msg, $status);

    }

    /**
     * 删除门店
     *
     * @access public
     */
    public function remove()
    {
        $chain_id_row = id('chain_id'); //门店Id

        //权限判断
        $store_id = Zero_Perm::getStoreId();

        $user_base_row=Chain_UserModel::getInstance()->findOne(array("chain_id"=>$chain_id_row));
       

        if (Zero_Api_Controller::getPlantformRole() || Zero_Perm::checkDataRights($store_id, $rows=$this->chainBaseModel->get($chain_id_row), 'store_id'))
        {
            $flag = $this->chainBaseModel->remove($chain_id_row);

            if ($flag !== false)
            {
               $flag1= User_BaseModel::getInstance()->remove($user_base_row['user_id']);
               if($flag1 !== false)
               {
                  $flag1= Chain_UserModel::getInstance()->remove($user_base_row['chain_user_id']);
                  if($flag1 !== false)
                  {
                      $chain_item=Chain_ItemModel::getInstance()->lists(['chain_id'=>$chain_id_row]);
                      $chain_item_id=array_column($chain_item['items'],'chain_item_id');
                       $flag1= Chain_ItemModel::getInstance()->remove($chain_item_id);
                       if($flag1 !== false)
                       {
                           $msg = __('操作成功');
                           $status = 200;
                       }


                  }

               }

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

        $data['chain_id'] = $chain_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改门店
     *
     * @access public
     */
    public function edit()
    {
        $store_id = Zero_Perm::getStoreId();

        $data['chain_id']               = i('chain_id')                   ; // 门店Id          
        $data['store_id']               = $store_id                   ; // 所属店铺
        $data['chain_name']             = s('chain_name')                 ; // 门店名称        
        $data['chain_mobile']           = s('chain_mobile')               ; // 手机号码        
        $data['chain_telephone']        = s('chain_telephone')            ; // 联系电话        
        $data['chain_contacter']        = s('chain_contacter')            ; // 联系人          
        $data['chain_lng']              = s('chain_lng')                  ; // 经度            
        $data['chain_lat']              = s('chain_lat')                  ; // 纬度
        //
        $data['chain_district_id']    = s('chain_district_id')        ; // 地区
        $data['chain_district_info']    = s('chain_district_info')        ; // 地区            
        $data['chain_address']          = s('chain_address')              ; // 实体店铺详细地址
        $data['chain_opening_hours']    = s('chain_opening_hours')        ; // 营业时间        
        $data['chain_close_hours']      = s('chain_close_hours')        ; // 营业时间
        $data['chain_traffic_line']     = s('chain_traffic_line')         ; // 交通路线
        $data['chain_img']              = s('chain_img')                  ; // 门店图片
        
        
        $user_info['chain_admin_id']              = i('chain_admin_id')                  ;
        $user_info['chain_admin_password']               = s('user_password')                  ;


        $chain_id = $data['chain_id'];
        $data_rs = $data;
        unset($data['chain_id']);

        //权限判断
        $store_id = Zero_Perm::getStoreId();
        
        if (Zero_Perm::checkDataRights($store_id, $rows=$this->chainBaseModel->get($chain_id), 'store_id'))
        {
            $flag = $this->chainBaseModel->editChain($chain_id, $data, $user_info);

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

        $this->render('default', $data_rs, $msg, $status);
    }
    

}
