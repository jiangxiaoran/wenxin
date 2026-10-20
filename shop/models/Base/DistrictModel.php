<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 *
 *
 * @district   Framework
 * @package    Model
 * @author     Javi <javi@xunyou021.com>
 * @copyright  Copyright (c) 2010, 讯有公司
 * @version    1.0
 * @todo
 */
class Base_DistrictModel extends Zero_Model
{
	public $_cacheName       = 'base';
	public $_tableName       = 'base_district';
	public $_tablePrimaryKey = 'district_id';
	public $_useCache        = false;

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'base_district_cond'=>array(
			'district_parent_id'=>null,
			'district_name'=>null,
			'district_level'=>null,
			'district_id'=> null
		)
	);

	/**
	 * @param string $user  User Object
	 * @var   string $db_id 指定需要连接的数据库Id
	 * @return void
	 */
	public function __construct(&$db_id='shop_data', &$user=null)
	{
		$this->_useCache  = true;

		$this->_tabelPrefix  = TABLE_SHOP_DATA_PREFIX;
		parent::__construct($db_id, $user);
	}

	/**
	 * 读取分页列表
	 *
	 * @param  int $column_row where查询条件, 需要设置在multiCond中, 方便处理为group名字,用来通过组更新缓存
	 * @param  string $group 组名称
	 * @param  int $page 当前页码
	 * @param  int $rows 每页显示记录数
	 * @param  int $sort 排序方式
	 * @return array $rows 返回的查询内容
	 * @access public
	 */
	public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500, $group=null, $cache_flag=true, $array_flag=true)
	{
		//修改值 $column_row
		$data = $this->lists($column_row, $sort, $page, $rows, $group, $cache_flag, $array_flag);

		return $data;
	}

	public function getDistrictTree($district_parent_id=0, $level=1)
	{
		$cond_row = array('district_parent_id'=>$district_parent_id);
		$cache_key = sprintf('tree|district_parent_id|%d', $district_parent_id);

		//设置cache
		if ($district_rows = $this->getCache($cache_key, $this->_multiCondKey))
		{
		}
		else
		{
			$district_rows = array_values($this->find($cond_row, array('district_sort'=>'ASC')));
            

			//类似数据可以放到前端整理
			foreach ($district_rows as $key => $district_row)
			{
				$rs = $this->getDistrictTree($district_row['district_id'], $level+1);
                
                $district_rows[$key]['name'] = $district_rows[$key]['district_name'];
                
                unset($district_rows[$key]['district_id']);
                unset($district_rows[$key]['district_parent_id']);
                unset($district_rows[$key]['district_sort']);
                unset($district_rows[$key]['district_area']);
                unset($district_rows[$key]['district_is_leaf']);
                unset($district_rows[$key]['district_level']);
                unset($district_rows[$key]['area_id']);
                unset($district_rows[$key]['district_name']);
                
				
				if ($rs)
				{
                    if ($level == 1)
                    {
                        $district_rows[$key]['citys'] = $rs;
                    }
                    else if($level == 2)
                    {
                        $district_rows[$key]['districts'] = $rs;
                    }
                    else if($level == 3)
                    {
                        $district_rows[$key]['sub'] = $rs;
                    }
                    else
                    {
                        $district_rows[$key]['sub'] = $rs;
                    }
                    
                }
				
				
				unset($rs);
			}
   
			$this->setCache($district_rows, $cache_key, $this->_multiCondKey);
		}
        
        
        
        
        return $district_rows;
	}

	
	/**
	 * 读取子类id
	 *
	 * @param  int $district_parent_id 主键值
	 * @param  bools $recursive  是否递归查询
	 * @return array $rows 返回的查询内容
	 * @access public
	 */
	public function getDistrictIdByParentId($district_parent_id=0, $recursive=true)
	{
		$district_data = array();

		if (is_array($district_parent_id))
		{
			$cond_row = array('district_parent_id:in'=>$district_parent_id);
		}
		else
		{
			$cond_row = array('district_parent_id'=>$district_parent_id);
		}

		$district_id_row  = $this->findKey($cond_row);

		if ($recursive && $district_id_row)
		{
			//$rs = call_user_func_array(array($this, 'getDistrictIdByParentId'), array($district_id_row, $recursive));
			$rs = $this->getDistrictIdByParentId($district_id_row, $recursive);

			$district_id_row = $district_id_row + $rs;
		}

		return $district_id_row;
	}

	/**
	 * 读取分页列表, 自定义操作, 根据父类读取数据. 需要cache
	 *
	 * @param  int $district_parent_id 父主键值
	 * @param  bools $recursive 是否需要递归,地区太多,不允许如此使用!
	 * @param  int $level 层级深度
	 * @return array $rows 返回的查询内容
	 * @access public
	 */
	public function getDistrictByParentId($district_parent_id=0, $recursive=false, $level=0, $cache = true)
	{
		//
		$level++;

		//先禁止如此使用
		/*
		if (is_array($district_parent_id))
		{
			$cond_row = array('district_parent_id:in'=>$district_parent_id);
			$cache_key = 'district_parent_id|' . implode(':', sort($district_parent_id));
		}
		else
		{
			$cond_row = array('district_parent_id'=>$district_parent_id);
			$cache_key = 'district_parent_id|' . $district_parent_id;
		}
		*/

		$cond_row = array('district_parent_id'=>$district_parent_id);
		$cache_key = sprintf('district_parent_id|%d|recursive|%d', $district_parent_id, $recursive);

		//设置cache
		if ($cache && $district_rows = $this->getCache($cache_key, $this->_multiCondKey))
		{
		}
		else
		{
			$district_rows = array();
			$district_tmp_rows = $this->find($cond_row, array('district_sort'=>'ASC'));

			//类似数据可以放到前端整理
			foreach ($district_tmp_rows as $key => $district_row)
			{
				$district_row['parent_id']   = $district_row['district_parent_id'];
				$district_row['name']        = $district_row['district_name'];

				//for treegrid
				$district_row['district_level']   = $level;
				$district_row['district_icon']   = 'ui-icon-star';

				$district_row['district_expanded']     = false;
				$district_row['district_loaded']       = false;

				if ($recursive)
				{
					//$rs = call_user_func_array(array($this, 'getDistrictByParentId'), array($district_row['district_id'], $recursive, $level));
					$rs = $this->getDistrictByParentId($district_row['district_id'], $recursive, $level);

					if ($rs)
					{
						$district_row['district_is_leaf']       = false;
					}
					else
					{
						$district_row['district_is_leaf']       = true;
					}

					$district_rows[] = $district_row;

					$district_rows = array_merge($district_rows, $rs);
				}
				else
				{
					//判断是否有子节点
					$rs = $this->getDistrictIdByParentId($district_row['district_id'], $recursive);

					if ($rs)
					{
						$district_row['district_is_leaf']       = false;
						$district_row['district_is_leaf_rws']       = $rs;
					}
					else
					{
						$district_row['district_is_leaf']       = true;
					}

					$district_rows[] = $district_row;
				}
			}

			$this->setCache($district_rows, $cache_key, $this->_multiCondKey);
		}


		return $district_rows;
	}

	/**
	 * 删除操作
	 * @param int $district_id
	 * @return bool $del_flag 是否成功
	 * @access public
	 */
	public function removeDistrict($district_id)
	{
		//判断是否有子类, 如果有,不允许删除
		$data_rows = $this->getDistrictIdByParentId($district_id, false);

		if ($data_rows)
		{
			$this->msg->setMsg(__('有子分类,不允许删除'));
			return false;
		}

		$del_flag = $this->remove($district_id);

		return $del_flag;
	}

    /**
     * 读取父分类信息
     *
     * @param  int $district_parent_id 父主键值
     * @param  bools $recursive 是否需要递归,地区太多,不允许如此使用!
     * @param  int $level 层级深度
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getParentDistrict($district_id=0)
    {
        $i = 5;
        $cat_rows = array();
        
        while ($district_id && $i)
        {
            $cat_row = $this->getOne($district_id);
            
            array_unshift($cat_rows, $cat_row['district_name']);
            
            $district_id = $cat_row['district_parent_id'];
            $i--;
        }
		
        return $cat_rows;
    }
    
    /**
     * 根据区域名称读取id, 直辖市一样，但是这儿不影响结果。
     *
     * @param  int $district_name_row
     * @return array $rows 返回的查询内容
     * @access public
     */
    public function getDistrictByName($district_name_row)
    {
        $district_data = array();
    
        $cond_row = array('district_name'=>$district_name_row);
    
        $district_data  = $this->find($cond_row);
        

        return $district_data;
    }
    
    /**
     * 读取默认配送区域
     *
     * @return int $district_id 默认配送区域
     * @access public
     */
    public static function getDefaultDistrictId()
	{
        //判断是否有配送地区 transport district_id
        $district_id = Zero_Cookie::getInstance()->getCookie('td_id');
        
        if (!$district_id)
        {
            $area_row = Zero_Utils_Ip::find(get_ip());
            
            if ($area_row)
            {
                if ($area_row[2])
                {
                    $city_name = $area_row[2] . '市';
                    
                    $Base_DistrictModel = Base_DistrictModel::getInstance();
                    $district_row = $Base_DistrictModel->findOne(array('district_name'=>$city_name, 'district_level'=>2));
                    
                    if ($district_row)
                    {
                        $district_id = $district_row['district_id'];
                        
                        Zero_Cookie::getInstance()->setCookie('td_id', $district_id);
                    }
                }
                else
                {
                    $district_id = 310100;
                    Zero_Cookie::getInstance()->setCookie('td_id', $district_id);
                }
            }
        }
        
        return $district_id;
    }

    /**
     * 读取父分类信息
     *
     * @param  int $district_id 父主键值
     * @return int $level 返回的查询内容
     * @access public
     */
    public function getDistrictLevel($district_id=0)
    {
        $data = $this->getParentDistrict( $district_id );

        $level = count( $data );

        return $level;
    }

    public function getDistrictIdByIp(){
    	$district_id = $this->ipLocation();

    	$id = 0;
    	if( $district_id ){
    		$district_row = $this->findOne(['district_parent_id'=>$district_id]);
    		$id = $district_row['district_id'];
    	}

    	return $id;
    }

    //职能定位到市
    public function ipLocation(){
    	$address = $this->ipLbs();

    	$province = $address['province'];
    	$city = $address['city'];

    	$district_id = 0;
    	$district = $this->findOne(['district_name'=>$city,'district_level'=>2]);

    	if( $district ){
    		$district_id = $district['district_id'];
    	}
    	return $district_id;

    }

    // 根据IP获取地址
	public function ipLbs( $ip = null ){
		$ip = $ip ? $ip : get_ip();
		$params = array(
		    'ak' => 'Yi9XWlwa7sUGSuKGDiPBrS261bMeu6YF',
		    'ip' => $ip,
		    'coor' => 'bd09ll'//百度地图GPS坐标
		);
		$api = 'http://api.map.baidu.com/location/ip';

		$url = $api . '?' . http_build_query($params);

		$resp = file_get_contents($url);
		

		$data = json_decode($resp, true);

		  //有错误
		if ($data['status'] != 0)
		{
		   //throw new Exception($data['message']);
            //返回地址信息
            return array(
                'address' => "CN|上海|上海|None|CHINANET|0|0",
                'province' => '上海市',
                'city' => '上海市',
                'district' => '',
                'street' => '',
                'street_number' => '',
                'city_code' => 289,
                'lng' => '3642780.37',
                'lat' => '13524118.26'
            );
		}
		  //返回地址信息
	  	return array(
		    'address' => $data['content']['address'],
		    'province' => $data['content']['address_detail']['province'],
		    'city' => $data['content']['address_detail']['city'],
		    'district' => $data['content']['address_detail']['district'],
		    'street' => $data['content']['address_detail']['street'],
		    'street_number' => $data['content']['address_detail']['street_number'],
		    'city_code' => $data['content']['address_detail']['city_code'],
		    'lng' => $data['content']['point']['x'],
		    'lat' => $data['content']['point']['y']
	  	);

	}
}
?>
