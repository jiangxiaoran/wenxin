<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 门店模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-18, Javi
 * @version    1.0
 * @todo
 */
class Chain_BaseModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'chain_base';
    public $_tablePrimaryKey = 'chain_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'chain_base_cond'=>array(
            'store_id' => null,
            'chain_id'=>null,
            'chain_name'=>null,
            'sc_settle_circle' =>null
        )
    );

    public $_validateRules = array('integer'=>array('chain_id', 'store_id'), 'date'=>array('chain_time'));

    public $_validateLabels= array();


    /**
     * @param string $user  User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id='shop_data', &$user=null)
    {
        $this->_useCache  = CHE;

        $this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }


    /**
     * 添加门店信息
     * 1.生成门店信息
     * 2.门店管理员绑定
     *
     * @param array $chain_base_row
     * @param int $chain_admin_id
     *
     * @return mixed $chain_id|false
     * @throws Exception
     * @access public
     */
    public function addChain($chain_base_row, $chain_admin_id)
    {
        $rs_row = array();

        // 读取要设置的门店管理员信息

        $user_base_row = User_BaseModel::getInstance()->getOne($chain_admin_id);
        if (!$chain_admin_id || !$user_base_row) {
            throw new Exception(__('管理员账号已有人注册，请更换名称'));
        }

        // 门店基础信息
        $chain_id = $this->add($chain_base_row, true);

        if (false === check_rs($chain_id, $rs_row)) {
            throw new Exception(__('添加门店数据失败'));
        }

        // 门店管理员设置，暂一个对一个进行管理
        $user_base_row['chain_ids'][] = $chain_id;
        $user_base_row['chain_ids'] = array_unique($user_base_row['chain_ids']);

        $flag = User_BaseModel::getInstance()->edit($chain_admin_id, array('chain_ids' => $user_base_row['chain_ids']));

        if (false === check_rs($flag, $rs_row)) {
            throw new Exception(__('管理员信息保存失败'));
        }

        // 门店关联信息
        $flag = Chain_UserModel::getInstance()->add(array('user_id' => $chain_admin_id, 'chain_id' => $chain_id, 'store_id' => $chain_base_row['store_id'] ));

        if (false === check_rs($flag, $rs_row)) {
            throw new Exception(__('门店关联信息保存失败'));
        }

        return is_ok($rs_row) && isset($chain_id) ? $chain_id : false;
    }


    /**
     * 添加门店信息
     * 1.生成门店信息
     * 2.门店管理员绑定
     *
     * @param array $chain_user
     *
     * @return boolean
     * @throws Exception
     * @access public
     */
    public function addChainAdmin($chain_user)
    {
        $rs_row = array();
        
        $chain_admin_id = $chain_user['user_id'];
        
        // 读取要设置的门店管理员信息
        $user_base_row = User_BaseModel::getInstance()->getOne($chain_admin_id);
        if (!$chain_admin_id || !$user_base_row) {
            throw new Exception(__('门店管理员ID错误'));
        }
        
        $flag = User_BaseModel::getInstance()->edit($chain_admin_id, array('chain_ids' => $chain_user['chain_id']));
    
        if (false === check_rs($flag, $rs_row)) {
            throw new Exception(__('管理员信息保存失败'));
        }
        
        // 门店关联信息
        $flag = Chain_UserModel::getInstance()->add($chain_user);
        
        if (false === check_rs($flag, $rs_row)) {
            throw new Exception(__('门店关联信息保存失败'));
        }
        
        //
        
        
        return is_ok($rs_row) ? $chain_admin_id : false;
    }


    /**
     * 修改门店信息
     * 1.修改门店信息
     * 2.取消原有管理员
     * 3.设置新的门店管理员
     *
     * @param int $chain_id
     * @param array $chain_base_row
     * @param array $user_info
     * @return boolean
     * @throws Exception
     * @access public
     */
    public function editChain($chain_id, $chain_base_row, $user_info=array())
    {
        $rs_row = array();
        $chain_admin_id = $user_info['chain_admin_id'];
    
    
        $User_BaseModel = User_BaseModel::getInstance();
        
        // 读取要设置的门店管理员信息
        $user_base_row = $User_BaseModel->getOne($chain_admin_id);
//        if (!$chain_admin_id || !$user_base_row|| false ) {
//            throw new Exception(__('门店管理员ID错误'));
//        }

        // 门店基础信息
        $flag = $this->edit($chain_id, $chain_base_row);

        if (false === check_rs($flag, $rs_row)) {
            throw new Exception(__('编辑门店数据失败'));
        }

        //修改过管理员密码
        if ($user_info['chain_admin_id'] && $user_info['chain_admin_password'] )
        {
            //
            $flag = User_InfoModel::getInstance()->editPasswrod($user_info['chain_admin_id'], $user_info['chain_admin_password']);
            
            if (false === check_rs($flag, $rs_row)) {
                throw new Exception(__('编辑门店数据失败'));
            }
        }
        
        
        return is_ok($rs_row) ? true : false;
    }


    /**
     * 1.读取门店关联的店铺的商品
     * 2.加入门店设置的商品的价格
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function listsStoreItem($column_row, $sort, $page, $rows)
    {
        $chain_id = $column_row['chain_id'];
        if ($chain_id) {
            $chain_base_row = $this->get($column_row['chain_id']);
        } else {
            $chain_base_row = $this->find($column_row);
        }
        $store_ids = array_column_unique($chain_base_row, 'store_id');
        unset($column_row['store_id']);
        unset($column_row['chain_id']);
        unset($column_row['user_id']);

        /* @var $Product_ItemModel Product_ItemModel */
        $Product_ItemModel = Product_ItemModel::getInstance();
        /* @var $Product_BaseModel Product_BaseModel */
        $Product_BaseModel = Product_BaseModel::getInstance();
         
        // 查询着门店下的店铺的商品西悉尼
        
        $where = array();
        $where["store_id"] = $store_ids ;
        if($column_row["product_id:IN"]){
          $where["product_id:IN"] = $column_row["product_id:IN"] ;
          unset($column_row['product_id:IN']);
        }
        $product_rows = $Product_BaseModel->find($where);
        $column_row['product_id'] = array_column_unique($product_rows, 'product_id');
        /*****
        if(!$column_row['product_id'])
        {
            $column_row['product_id'] = array_column_unique($product_rows, 'product_id');
        }
        *****/
        unset($sort['chain_item_id']);

        $data = $Product_ItemModel->lists($column_row, $sort, $page, $rows);

        $data['items'] = $Product_BaseModel->fixProductItemInfo($data['items']);
        $data['items1'] = $this->fixChainItem($data['items'], $chain_id);
        return $data;
    }
    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        $data['items'] = self::fixChainUser($data['items']);
        $data['items'] = User_InfoModel::fixUserAvatar($data['items'], 2, true);

        return $data;
    }
    
    
    /**
     * 取的附近的门店  单位米
     *
     * @param  float $lat
     * @param  float $lng
     * @param  int $distance 小于范围
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getNearChain($lat, $lng, $store_id=null, $distance=20000, $page = 1, $rows=10)
    {
        $offset = max(0, $rows * ($page-1));
        
        $sql = "
SELECT SQL_CALC_FOUND_ROWS * FROM
	(SELECT  *, (round(6378.138*2*asin(sqrt(pow(sin( (chain_lat*pi()/180-$lat*pi()/180)/2),2)+cos(chain_lat*pi()/180)*cos($lat*pi()/180)* pow(sin( (chain_lng*pi()/180-$lng*pi()/180)/2),2)))*1000)) as distance FROM " . $this->_tableName . "  WHERE 1
";
    
        if ($store_id)
        {
            $sql = $sql . " AND store_id=$store_id ";
        }
        
        $sql = $sql . " ORDER BY distance ASC limit {$rows}) as temp
WHERE
	distance < $distance
limit $offset, $rows
";
    
        
        $shop_rows = $this->sql->getAll($sql);
    
    
        $query = 'SELECT FOUND_ROWS() total';
        $row = $this->sql->getRow($query);
        $total = $row['total'];
    
        $data = array();
        $data['page'] = $page;
        $data['total'] = ceil_r($total / $rows);
        $data['records'] = $total;
        $data['items'] = array_values($shop_rows);
    
        
        return $data;
    }
    
    
    /**
     * 根据商品取的附近的门店  单位米
     *
     * @param  float $lat
     * @param  float $lng
     * @param  int $distance 小于范围
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getNearChainByItem($lat, $lng, $item_id=null, $distance=20000, $page = 1, $rows=10)
    {
        $chain_item_rows = Chain_ItemModel::getInstance()->find(array('item_id'=>$item_id));
        $chain_id_row = array_column_unique($chain_item_rows, 'chain_id');
        
        if ($chain_id_row)
        {
            $chain_ids = implode(',', $chain_id_row);
    
            $offset = max(0, $rows * ($page-1));
    
            $sql = "
SELECT SQL_CALC_FOUND_ROWS * FROM
	(SELECT  *, (round(6378.138*2*asin(sqrt(pow(sin( (chain_lat*pi()/180-$lat*pi()/180)/2),2)+cos(chain_lat*pi()/180)*cos($lat*pi()/180)* pow(sin( (chain_lng*pi()/180-$lng*pi()/180)/2),2)))*1000)) as distance FROM " . $this->_tableName . "  WHERE 1  AND chain_id IN ($chain_ids)
";
    
            $sql = $sql . " ORDER BY distance ASC limit {$rows}) as temp
WHERE
	distance < $distance
limit $offset, $rows
";
    
    
            $shop_rows = $this->sql->getAll($sql);
    
    
            $query = 'SELECT FOUND_ROWS() total';
            $row = $this->sql->getRow($query);
            $total = $row['total'];
    
            $data = array();
            $data['page'] = $page;
            $data['total'] = ceil_r($total / $rows);
            $data['records'] = $total;
            $data['items'] = array_values($shop_rows);
        }
        else
        {
            $total = 0;
    
            $data = array();
            $data['page'] = $page;
            $data['total'] = ceil_r($total / $rows);
            $data['records'] = $total;
            $data['items'] = array();
        }
        
        return $data;
    }
    
    /**
     * 取的附近的店铺  单位米
     *
     * @param  float $lat
     * @param  float $lng
     * @param  int $distance 小于范围
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getNearChainVoucher($lat, $lng, $distance=20000, $limit=10)
    {
        $voucher_temp = TABLE_PREFIX . 'voucher_temp';
        
        $sql = "
			SELECT * FROM
				(SELECT  s.userid, s.lng, s.lat,  (round(6378.138*2*asin(sqrt(pow(sin( (s.lat*pi()/180-$lat*pi()/180)/2),2)+cos(s.lat*pi()/180)*cos($lat*pi()/180)* pow(sin( (s.lng*pi()/180-$lng*pi()/180)/2),2)))*1000)) as distance, vt.id as temp_id, vt.shop_id  FROM " . $this->_tableName . " s LEFT JOIN $voucher_temp vt ON s.userid=vt.shop_id   WHERE 1 and s.shop_statu=1 and vt.status=1 and vt.points=0 and (vt.total-vt.giveout)>0 ORDER BY distance ASC limit 100) as temp
			WHERE
				distance < $distance
			ORDER BY rand() limit $limit
			";
        $shop_rows = $this->sql->getAll($sql);
        return $shop_rows;
    }


    /**
     * 读取门店详情
     * @param int $chain_id_row chain_id
     * @return array chain_row
     * @access public
     */
    public function getChainInfo($chain_id_row)
    {
        $rows = $this->getOne($chain_id_row);

        return $rows;
    }
    
    public static function fixChain(&$data =array())
    {
        $chain_ids = array_column($data, 'chain_id');
        $chain_rows = Chain_BaseModel::getInstance()->get($chain_ids);
        
        foreach ($data as $key=>$value)
        {

            $chaininfo = (array)$chain_rows[$value['chain_id']];
            // 转换一下经纬度给手机端使用
            if($chaininfo["chain_lat"] && $chaininfo["chain_lng"]){
                $mapinfo = self::bdMap_to_txMap($chaininfo["chain_lat"],$chaininfo["chain_lng"]);
                if($mapinfo){
                    $chaininfo["chain_lat"] = $mapinfo["lat"];
                    $chaininfo["chain_lng"] = $mapinfo["lng"];
                }
            }
            $data[$key] = $value + $chaininfo ;
        }
        
        return $data;
    }


    /**
     * 获取门店的管理员关联信息
     * @param array $data
     * @return array
     */
    public static function fixChainUser($data =array())
    {

        if ($data)
        {
            $chain_ids = array_column_unique($data, 'chain_id');

            $chain_user_rows = Chain_UserModel::getInstance()->find(array('chain_id' => $chain_ids));

            foreach ($data as $key=>$tmp_row) {
                foreach ($chain_user_rows as $k => $chain_user_row) {
                    if ($chain_user_row['chain_id'] == $tmp_row['chain_id']) {
                        $data[$key]['user_id'] = $chain_user_row['user_id'];
                    }
                }
            }
        }

        return $data;
    }

    /**
     * 获取门店的管理员关联信息
     * 
     * @param array $data
     * @return array
     */
    public static function fixChainItem($data =array(), $chain_id)
    {
        $tmp_rows = array();
        $isMultiple = Zero_Utils_Array::isMultiple($data);

        if ($data)
        {
            if (!$isMultiple) {
                $tmp_rows[] = $data;
            } else {
                $tmp_rows = $data;
            }


            $chain_item_rows = Chain_ItemModel::getInstance()->find(array('chain_id' => $chain_id));

            foreach ($tmp_rows as $key=>$tmp_row) {
                foreach ($chain_item_rows as $k => $chain_user_row) {
                    if ($chain_user_row['item_id'] == $tmp_row['item_id']) {
                        $tmp_rows[$key] = array_merge($tmp_row, $chain_user_row);
                    }
                }
            }
        }

        return $data = $isMultiple ? $tmp_rows : $tmp_rows[0];
    }

    /**
     * @param $lat
     * @param $lng
     * 百度经纬度转成腾讯的经纬度
     */
    public static function bdMap_to_txMap($lat,$lng){
        $x_pi = 3.14159265358979324 * 3000.0 / 180.0;
        $x = $lng - 0.0065;
        $y = $lat - 0.006;
        $z = sqrt($x * $x + $y * $y) - 0.00002 * sin($y * $x_pi);
        $theta = atan2($y, $x) - 0.000003 * cos($x * $x_pi);
        $lng = $z * cos($theta);
        $lat = $z * sin($theta);
        return array('lng'=>$lng,'lat'=>$lat);
    }

    /**
     * @param $lat
     * @param $lng
     * 腾讯的经纬度转成百度的
     */
    public static function txMap_to_bdMap($lat,$lng){
        $x_pi = 3.14159265358979324 * 3000.0 / 180.0;
        $x = $lng;
        $y = $lat;
        $z =sqrt($x * $x + $y * $y) + 0.00002 * sin($y * $x_pi);
        $theta = atan2($y, $x) + 0.000003 * cos($x * $x_pi);
        $lng = $z * cos($theta) + 0.0065;
        $lat = $z * sin($theta) + 0.006;
        return array('lng'=>$lng,'lat'=>$lat);
    }


}

