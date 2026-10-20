<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Api_Base_DistrictCtl extends Api_Controller
{
    public $baseDistrictModel = null;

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

        $this->baseDistrictModel = new Base_DistrictModel();
    }

    /**
     * 首页
     * 
     * @access public
     */
    public function index()
    {
         $this->render('default');
    }
    
    /**
     * 管理界面
     * 
     * @access public
     */
    public function manage()
    {
         $this->render('default');
    }

    /**
     * 列表数据
     * 
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

		$page = i('page', 1);
		$rows = i('rows', 500);
		$sort = grid_sort();

		$district_parent_id = i('nodeid', 0);
		$district_level = i('n_level', 0);


        //$data           = $this->baseDistrictModel->lists([],['district_parent_id'=>'ASC'],$page,$rows);

		$data['items']           = $this->baseDistrictModel->getDistrictByParentId($district_parent_id, false, $district_level, false);
        //$data['items'] = [$data['items'][0]];
        //$data = $this->baseDistrictModel->getLists(['district_id'=>['110000','110100']], $sort, $page, $rows);
		// $data = $this->baseDistrictModel->getLists(array(), $sort, $page, $rows);

		$this->render('default', $data);
    }

    /**
     * 读取
     * 
     * @access public
     */
    public function get()
    {
        $user_id = Zero_Perm::getUserId();

		$district_id_str = s('district_id');
		$district_id_row = explode(',', $district_id_str);
		$rows = $this->baseDistrictModel->get($district_id_row);

		$data = array();

		if ($rows)
		{
			$data = array_pop($rows);
		}

		$this->render('default', $data);
    }

    /**
     * 添加
     *
     * @access public
     */
    public function add()
    {
       
        // 不可进行新增操作
        $data['district_name']          = s('district_name')              ; // 地区名          
        $data['district_parent_id']     = i('district_parent_id')         ; // 父类ID          
        $data['district_sort']          = i('district_sort')              ; // 排序            
        $data['district_is_leaf']       = i('district_is_leaf',1)           ; // 是否也节点-无子类
        
        if( $district_parent_id = $data['district_parent_id'] ){
            $district_parent = $this->baseDistrictModel->getOne( $district_parent_id );
            $data['district_level'] = $district_parent['district_level'] - 1;
        }

        $district_id = $this->baseDistrictModel->add($data, true);
        if ($district_id)
        {
			$msg = __('操作成功');
            $status = 200;
        }
        else
        {
			$msg = __('操作失败');
            $status = 250;
        }

        $data['district_id'] = $district_id;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 删除操作
     *
     * @access public
     */
    public function remove()
    {
        // 不可进行删除操作
        $district_id_str = s('district_id');
		$district_id_row = explode(',', $district_id_str);

        $flag = $this->baseDistrictModel->remove($district_id_row);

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

        $data['district_id'] = $district_id_row;

        $this->render('default', $data, $msg, $status);
    }

    /**
     * 修改
     *
     * @access public
     */
    public function edit()
    {
        
        // 不可进行修改操作
        $data['district_id']            = i('district_id')                ; // 地区id
        $data['district_name']          = s('district_name')              ; // 地区名
        $data['district_parent_id']     = i('district_parent_id')         ; // 父类ID
        $data['district_sort']          = i('district_sort')              ; // 排序
        $data['district_is_leaf']       = i('district_is_leaf')           ; // 是否也节点-无子类
        $data['district_level']      = i('district_level')          ; // 等级


		$district_id = i('district_id');
		
		$data_rs = $data;

        unset($data['district_id']);

        $flag = $this->baseDistrictModel->edit($district_id, $data);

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

        $this->render('default', $data_rs, $msg, $status);
    }

    /**
     * 微信程序的地址数据
     *
     * @access public
     */
    public function weChatAppCityJson()
    {
        $data = array();
        $page = i('page', 1);
        $rows = i('rows', 6000);

        // 省级
        $column_data = array();
        $column_data['district_level'] = 1;
        $province_rows = $this->baseDistrictModel->find($column_data, array(), $page, $rows);
        $tmp_data = array();
        foreach ($province_rows as $key=>$province_row) {
            $tmp_data[$key]['ProvinceID'] = $province_row['district_id'];
            $tmp_data[$key]['ProvinceName'] = $province_row['district_name'];
        }
        $data['PList'] = array_values($tmp_data);


        // 市级
        $column_data = array();
        $column_data['district_level'] = 2;
        $city_rows = $this->baseDistrictModel->find($column_data, array(), $page, $rows);
        $tmp_data = array();
        foreach ($city_rows as $key=>$city_row) {
            $tmp_data[$key]['CityID'] = $city_row['district_id'];
            $tmp_data[$key]['ProvinceID'] = $city_row['district_parent_id'];
            $tmp_data[$key]['CityName'] = $city_row['district_name'];
        }
        $data['CList'] = array_values($tmp_data);


        // 区级
        $column_data = array();
        $column_data['district_level'] = 3;
        $county_rows = $this->baseDistrictModel->find($column_data, array(), $page, $rows);
        $tmp_data = array();
        foreach ($county_rows as $key=>$county_row) {
            $tmp_data[$key]['DistrictID'] = $county_row['district_id'];
            $tmp_data[$key]['CityID'] = $county_row['district_parent_id'];
            $tmp_data[$key]['DistrictName'] = $county_row['district_name'];
        }
        $data['DList'] = array_values($tmp_data);


        $this->render('default', $data);
    }
    
    //从服务器初始化国家标准地区设置
    public function initFromCloud()
    {
        $ctl = 'Base_DistrictCtl';
        $met = 'lists';
        $typ = 'json';
        
        $_POST['rows'] = 99999;
        
        $Zero_Api_AdminController = new Zero_Api_AdminController($ctl, $met, $typ);
        $rs = $Zero_Api_AdminController->getServiceData($ctl, $met);
        
        //读取当前所有数据, 覆盖当前数据
        //$process_rows = $this->baseDistrictModel->find(array(), array(), 1, 99999);
        
        //todo循环入库
        $process_new_rows = array();
        
        foreach ($rs['data']['items'] as $item)
        {
            /*if (!isset($process_rows[$item['district_id']]))
            {
                unset($item['id']);
                $process_new_rows[] = $item;
            }*/
    
    
            unset($item['id']);
            $process_new_rows[] = $item;
        }
        
        if ($process_new_rows)
        {
            //todo 是否清空当前表数据?
    
            $district_id = $this->baseDistrictModel->add($process_new_rows, true);
        }
        
        $this->render('default', array());
    }
    
}
?>