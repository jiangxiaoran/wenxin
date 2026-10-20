<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 商品基础-SPU模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-04-13, Javi
 * @version    1.0
 * @todo
 */
class Product_StepSalepriceModel extends Zero_Model
{
    public $_cacheName       = 'product_step_saleprice';
    public $_tableName       = 'product_step_saleprice';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;

    public $fieldType = array();

    // 查询条件
    public $column = [];

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_step_saleprice_cond'=>array(
        'product_id'=>null,
        'product_name' => null,
        'mininums' => null,
        'product_sales_price'=>null,
        ),
    );

    public $_validateRules = array();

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
        $order = array();
        $order["mininums"] = "ASC" ;
        $order = (array)$order  + (array)$sort ;
        $data = $this->lists($column_row, $order, $page, $rows);
        return $data;
    }

    // 获取产品当前的阶梯价格信息
    public function getStepPriceOne($column_row)
    {
        $order = array();
        $order["mininums"] = "DESC" ;
        $stepprice = Product_StepSalepriceModel::getInstance()->findOne($column_row, $order);
        return  $stepprice;
    }
    // 查询一个商品的起订量

    public function  getProductNinmums($column_row){
        $order = array();
        $order["mininums"] = "ASC" ;
        $stepprice = Product_StepSalepriceModel::getInstance()->findOne($column_row, $order);
        $mininums = 1 ;
        if($stepprice){
            $mininums = $stepprice["mininums"] ;
        }
        return  $mininums;

    }

    // 查询阶梯价格
    public function getStepPriceList($column_row)
    {

        $order = array();
        $order["mininums"] = "ASC" ;
        $stepprice = Product_StepSalepriceModel::getInstance()->find($column_row, $order);
        return  $stepprice;

    }

    // 查询阶梯价格信息
    public  function  getLabelStepPRiceList($column_row,$params=[]){

        $order = array();
        $order["mininums"] = "ASC" ;
        $stepprice = Product_StepSalepriceModel::getInstance()->find($column_row, $order);
        $stepprice = array_values($stepprice);


        $firststep = [] ;
        $firststep["mininums"] = 1;
        $firststep["product_sales_price"] = $params["item_sale_price"];
        $firststep["labels"] = "";

        $list = [] ;
        //$list[] = $firststep ;

        $unitname = "";
        $firstnums = 1;
        foreach($stepprice  as $k=>$v){
            $mininums = $v["mininums"] ;

            $unitname =  $v["unitname"] ;
            if($k ==0){
                $firstnums = $mininums ;
            }
            $labels = "";
            if(isset($stepprice[$k+1])){
                $mininums_next = $stepprice[$k+1]["mininums"];
                $mininums_next = $mininums_next - 1 ;
                $labels  = $mininums."-".$mininums_next ;
            }else{
                $labels  = "≥".$mininums ;
            }
            $stepprice[$k]["labels"] = $labels.$unitname;

            $list[] =  $stepprice[$k] ;
        }

        //$list[0]["labels"] = "<".$firstnums.$unitname ;



        return  $list;

    }



    // 删除阶梯价格
    public function removeSetPrice($id=0){
       $flag = $this ->remove($id);
       return $flag;
    }

}
