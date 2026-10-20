<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 页面模块-用户获取最终的广告模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-05-23, Javi
 * @version    1.0
 * @todo
 */
class Page_AdvModel extends Zero_Model
{
	public $_cacheName       = 'base';
	public $_tableName       = 'page_adv';
	public $_tablePrimaryKey = 'adv_id';
	public $_useCache        = false;

    public $fieldType = array('adv_banner_json'=>'JSON','adv_goods_json'=>'JSON');

	/**
	 *  默认key = $this->_tableName . '_cond'
	 * @access public
	 */
	public $_multiCond = array(
		'page_adv_cond'=>array(
		)
	);

	public $_validateRules = array('integer'=>array('adv_id', 'adv_page_order', 'adv_page_enable', 'subsite_id'), 'date'=>array('adv_page_uptime'));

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

		//module_id == goods
        foreach ($data['items'] as $k=>$item)
        {
            if ($item['adv_goods_json'])
            {
                //获取所有商品信息
    
                /* @var $Product_BaseModel Product_BaseModel */
                $Product_BaseModel = Product_BaseModel::getInstance();
                $product_list = $Product_BaseModel->listProduct(array('product_id'=>$item['pm_json']));
                $data['items'][$k]['pm_json'] = $product_list['items'];
            }
        }
		
		return $data;
	}
    
    /**
     * 根据主键更新表内容
     * @param mix   $table_primary_key_value  主键
     * @param array $field_row   key=>value数组
     * @param bool $flag 是否增量更新
     * @param array $field_old_row key=>value数组
     * @return bool $update_flag 是否成功
     * @access public
     */
    public function editAdv($adv_id, $field_row, $flag=null, $field_old_row=null)
    {
        $flag = $this->edit($adv_id, $field_row, $flag, $field_old_row);

        return $flag;
    }

    //
    public function getPageAdvDetail($adv_id)
    {
        $data = array();
        $product_rows = array();
        $banners      = array();
        $page_adv_row = array();

        $page_adv_row = $this->getOne($adv_id);
        if($page_adv_row)
        {
            $banners = $page_adv_row['adv_banner_json'];

            $adv_goods_json  = $page_adv_row['adv_goods_json'];
            if($adv_goods_json)
            {
                $product_id_rows = array_column($adv_goods_json,'sort_id','product_id');
                asort($product_id_rows);
                $product_id_row  = array_keys($product_id_rows);

                //获取所有商品信息
                /* @var $Product_BaseModel Product_BaseModel */
                $Product_BaseModel = Product_BaseModel::getInstance();
                $product_list = $Product_BaseModel->listProduct(array('product_id'=>$product_id_row));
                $product_rows = $product_list['items'];
            }

        }

        $data['banners']        = $banners;
        $data['product_list']   = $product_rows;

        return $data;
    }


    public function getPageAdvProductList($adv_id,$page,$rows)
    {
        $data = array();
        $page_adv_row = array();
        $product_list = array();

        $page_adv_row = $this->getOne($adv_id);
        if($page_adv_row)
        {
            $adv_goods_json  = $page_adv_row['adv_goods_json'];
            if($adv_goods_json)
            {
                $product_id_rows = array_column($adv_goods_json,'sort_id','product_id');
                asort($product_id_rows);

                $offset = ($page - 1)*$rows;
                $product_id_row  = array_slice($product_id_rows,$offset,$rows);
                $product_id_row  = array_keys($product_id_row);

                //获取所有商品信息
                /* @var $Product_BaseModel Product_BaseModel */
                $Product_BaseModel = Product_BaseModel::getInstance();
                $product_list = $Product_BaseModel->listProduct(array('product_id'=>$product_id_row));

                if($product_list['items'])
                {
                    $product_rows = $product_list['items'];
                    foreach($product_rows as $key=>$value)
                    {
                        $product_rows[$key]['sort_id'] = $product_id_row[$value['product_id']];
                    }

                    array_multisort(array_column($product_rows,'sort_id'),SORT_ASC,$product_rows);

                    $temp_goods_list = array();
                    foreach($product_rows as $k=>$v)
                    {
                        $temp_goods_list[$v['product_id']] = $v;
                    }

                    $product_list['items'] = $temp_goods_list;
                }
            }
        }

        $data['product_list'] = $product_list;

        return $data;
    }

}