<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品咨询模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-08-21, Javi
 * @version    1.0
 * @todo
 */
class Product_AskBaseModel extends Zero_Model
{
    public $_cacheName       = 'product';
    public $_tableName       = 'product_ask_base';
    public $_tablePrimaryKey = 'ask_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_ask_base_cond'=>array(
            'store_id'=>null,
            'user_id'=>null,
            'product_id'=>null,
            'ask_question'=>null,
            'ask_enable'=>null,
            'ask_status'=>null,
            'ask_time' => null,
            'product_name' => null,
            'store_name' => null,
            'user_nickname' => null,
            'ask_answer_time' => null 
        )
    );

    public $_validateRules = array('integer'=>array('ask_id', 'ask_type_id', 'product_id', 'store_id', 'user_id', 'ask_answer_user_id', 'ask_status', 'ask_enable'), 'date'=>array('ask_time', 'ask_answer_time'));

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

        return $data;
    }

    /**
     * 插入 - 可以传入二维数据一次添加多条记录插入多条记录 实现批量插入数据
     * @param array $field_row 信息
     * @param bool $return_insert_id 是否返回自增主键
     * @param bool $replace 是否数据覆盖
     * @return bool 是否成功
     * @access public
     */
    public function addAskBase($field_row, $return_insert_id=false, $replace=false)
    {
        //修改值 $column_row
        $rs_row = array();
        $ask_id = $this->add($field_row, $return_insert_id, $replace);
        $product_id = $field_row['product_id'];
        check_rs($ask_id, $rs_row);

        if ($ask_id && $field_row['ask_enable'])
        {
            $flag = Product_AnalyticsModel::getInstance()->save(array('product_id'=>$product_id, 'product_ask_num' => 1), true, true);
            check_rs($flag, $rs_row);
        }
        else
        {
        }
    
        return is_ok($rs_row) ? $ask_id : false;
    }

    public function removeAskBase($ask_id, $ask_row)
    {
        $rs_row = array();
        $ask_id = $this->remove($ask_id);
        $product_id = $ask_row['product_id'];
        check_rs($ask_id, $rs_row);

        if ($ask_row['ask_enable']) {
            $flag = Product_AnalyticsModel::getInstance()->edit($product_id, array('product_ask_num' => -1), true);
            check_rs($flag, $rs_row);
        }

        return is_ok($rs_row) ? $ask_id : false;
    }

    /***
         统计一下待回复的记录数据信息
    **/

    public  function  countNumsByWhere($w=[]){
     
        $w["ask_answer_time"] = "0000-00-00 00:00:00" ;
        $num = $this -> getNum($w);
       
        return $num  ;

    }



}

