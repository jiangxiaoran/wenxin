<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户地址控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-06-12, Javi
 * @request string $ud_id 订单Id
 * @request string $ud_name 地址简称
 * @request string $ud_mobile 手机号码
 * @request string $ud_telephone 联系电话
 * @request string $ud_contacter 联系人
 * @request string $ud_im 联系Im、MSN/QQ
 * @request int $ud_province_id 省id
 * @request string $ud_province 省份
 * @request int $ud_city_id 市id
 * @request string $ud_city 市
 * @request int $ud_county_id 县
 * @request string $ud_county 县区
 * @request string $ud_address 详细地址
 * @request string $ud_postalcode 邮政编码
 * @request string $ud_tag_name 地址标签：家里、公司等等
 * @request string $ud_time 添加时间
 * @request int $ud_is_default 是否默认
 */
class User_DeliveryAddressCtl extends UserCenterController
{
    /* @var $userDeliveryAddressModel User_DeliveryAddressModel */
    public $userDeliveryAddressModel = null;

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
        Zero_Perm::checkLogin(true);
        //$this->userDeliveryAddressModel = new User_DeliveryAddressModel();
        $this->userDeliveryAddressModel = User_DeliveryAddressModel::getInstance();
        
        $this->model = $this->userDeliveryAddressModel;
    }

    /**
     * 用户地址首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 用户地址管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $data = array();

        if($ud_id = i('ud_id'))
        {

            $data = $this->userDeliveryAddressModel->getOne($ud_id);
            $data = $this->userDeliveryAddressModel->fixAddressData($data);

        }

        $this->render('manage', $data);
    }

    /**
     * 用户地址列表数据
     * 
     * @access public
     */
    public function lists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $sort = array("ud_is_default"=>"DESC","ud_time"=>"DESC");

        $column_row = array();

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;

        $data = $this->userDeliveryAddressModel->getLists($column_row, $sort, $page, $rows);


        $this->render('default', $data);
    }

    /**
     * 读取用户地址
     * 
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();

        $ud_id_str = s('ud_id'); //订单Id ","分割
        $ud_id_row = explode(',', $ud_id_str);

        if ($ud_id_str) {
            $row = $this->userDeliveryAddressModel->getOne($ud_id_row);
        } else {
            $row = $this->userDeliveryAddressModel->findOne(array('ud_is_default' => 'DESC'));
        }

        //权限判断
        $user_id = Zero_Perm::getUserId();
        
        if (!Zero_Perm::checkDataRights($user_id, $row))
        {
            $row = array();
        }
    
        $row = User_DeliveryAddressModel::fixAddressData($row);
        $this->render('default', $row);
    }

    /**
     * 删除用户地址
     *
     * @access public
     */
    public function remove()
    {
        $ud_id_str = s('ud_id'); //订单Id ","分割
        $ud_id_row = explode(',', $ud_id_str);

        //权限判断
        $user_id = Zero_Perm::getUserId();

        if (Zero_Perm::checkDataRights($user_id, $rows=$this->userDeliveryAddressModel->get($ud_id_row)))
        {
            $flag = $this->userDeliveryAddressModel->remove($ud_id_row);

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

        $data['ud_id'] = $ud_id_row;

        $this->render('default', $data, $msg, $status);
    }


    /**
     * 用于检验微信地址
     *
     * 如果数据库里面存在则返回对应的记录
     * 如果不存在则保存到数据库后返回改记录
     *
     *
     */
    public function checkWeChatAddress()
    {
        $data['ud_county']                  = s('ud_county');
        $data['ud_city']                    = s('ud_city');
        $data['ud_province']                = s('ud_province');
        $data['ud_address']                 = s('ud_address');
        $data['ud_name']                    = s('ud_name');
        $data['ud_postalcode']              = s('ud_postalcode');
        $data['ud_mobile']                  = s('ud_mobile');
        $data['user_id']                    = s('user_id');

        $address_row = $this->userDeliveryAddressModel->findOne($data);

        if ($address_row) {
            $data['ud_id'] = $address_row['ud_id'];
        } else {
            $data['ud_id'] = $this->userDeliveryAddressModel->add($data, true);
        }

        if ($data['ud_id']) {
            $msg = __('操作成功');
            $status = 200;
        } else {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改用户地址
     *
     * @access public
     */
      public function save()
    {
        $data['ud_id']                  = i('ud_id')                      ; // 订单Id
        $data['ud_name']                = s('ud_name')                    ; // 地址简称        
        $data['ud_mobile']              = s('ud_mobile')                  ; // 手机号码        
        $data['ud_telephone']           = s('ud_telephone')               ; // 联系电话        
        $data['ud_contacter']           = s('ud_contacter')               ; // 联系人          
        $data['ud_im']                  = s('ud_im')                      ; // 联系Im、MSN/QQ

        // 地址ID 以‘/’拼接的方式传递
        $district_ids = s('district_ids');
        if ($district_ids) {
            $district_id_row = explode('/', $district_ids);
            $data['ud_province_id']         = $district_id_row[0]             ; // 省id
            $data['ud_city_id']             = $district_id_row[1]                  ; // 市id
            $data['ud_county_id']           = $district_id_row[2]                ; // 县
        }

        // 地址ID直接传递
        if (s('ud_province_id')) {
            $data['ud_province_id'] = s('ud_province_id');
        }

        if (s('ud_city_id')) {
            $data['ud_city_id'] = s('ud_city_id');
        }

        if (s('ud_county_id')) {
            $data['ud_county_id'] = s('ud_county_id');
        }




        $data['ud_address']             = s('ud_address')                 ; // 详细地址        
        $data['ud_postalcode']          = s('ud_postalcode')              ; // 邮政编码        
        $data['ud_tag_name']            = s('ud_tag_name')                ; // 地址标签：家里、公司等等
        $data['ud_time']                = get_datetime()                    ; // 添加时间
        $ud_is_default          = i('ud_is_default')              ; // 是否默认
    
        $data['ud_is_default'] = $ud_is_default;


        $district_info = s('district_info');
        // 地址信息以‘/’或者‘ ’拼接的当时传递
        if ($district_info) {
            $district_info_row = explode('/', $district_info);
            if (count($district_info_row) <= 1)
            {
                $district_info_row = explode(' ', $district_info);
            }

            foreach ($district_info_row as $k=>$item)
            {
                if (!trim($item))
                {
                    unset($district_info_row[$k]);
                }
            }

            $data['ud_province']            = $district_info_row[0]                ; // 省份
            $data['ud_city']                = $district_info_row[1]                   ; // 市
            $data['ud_county']              = $district_info_row[2]                  ; // 县区
        } else {
            // 地址信息直接传递
            if (s('ud_province')) {
                $data['ud_province']            = s('ud_province')                ; // 省份
            }
            if (s('ud_city')) {
                $data['ud_city']                = s('ud_city')                    ; // 市
            }
            if (s('ud_county')) {
                $data['ud_county']              = s('ud_county')                  ; // 县区
            }
        }


        $ud_id = $data['ud_id'];

        //权限判断
        $user_id = Zero_Perm::getUserId();
        if ($ud_id > 0)
        {
            if (!Zero_Perm::checkDataRights($user_id, $rows=$this->userDeliveryAddressModel->get($ud_id))) {
                throw new Exception(__('不可修改他人的地址'));
            }
        }
        else
        {
            unset($data['ud_id']);
        }
        $data['user_id']              = $user_id;


        $Qqlbs = new Qqlbs();
        $address   = $data['ud_city'].$data['ud_county'].$data['ud_address'];
        $region    = str_replace("市","",$data['ud_city']);
        $location  = $Qqlbs->geocoder($address,$region);
        if($location){
            $data['ud_lng'] = $location['lng'];      // 经度
            $data['ud_lat'] = $location['lat'];      // 纬度
        }


//        //获取地址经纬度
//        $address = $data['ud_province'] . $data['ud_city'] . $data['ud_county'] . $data['ud_address'];
//        $url = "http://apis.map.qq.com/ws/geocoder/v1/?address=$address&key=D7ABZ-QT6C6-N3OSG-MDWPA-PHHIT-6LBZB";
//        $ch = curl_init();
//        curl_setopt($ch, CURLOPT_URL, $url);
//        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//        $data_map = curl_exec($ch);
//        $map = json_decode($data_map);
//
//        //$data['map'] = $map;
//
//        $location = $map->result->location;
//
//
//        $data['ud_lng'] = $location->lng;      // 经度
//        $data['ud_lat'] = $location->lat;      // 纬度



        $rs_row = array();

        $this->userDeliveryAddressModel->sql->startTransaction();
    
    
        if ($ud_is_default) {
            $flag = $this->userDeliveryAddressModel->setDefaultAddress($ud_id, $user_id);
            check_rs($flag, $rs_row);
        }


//        print_r($data);die;
        $ud_id = $this->userDeliveryAddressModel->save($data, true);
        check_rs($ud_id, $rs_row);


        if (is_ok($rs_row)  && $this->userDeliveryAddressModel->sql->commit())
        {
            $data['ud_id'] = $ud_id;
            $msg = __('操作成功');
            $status = 200;
        }
        else
        {
            $this->userDeliveryAddressModel->sql->rollBack();
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data, $msg, $status);
    }
}
