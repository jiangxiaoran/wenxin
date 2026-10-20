<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户银行卡模型
 *
 * @category   Framework
 * @package    Model
 * @author     Xinze <i@xinze.me>
 * @copyright  Copyright (c) 2018-06-25, Xinze
 * @version    1.0
 * @todo
 */
class Separate_BaseModel extends Zero_Model
{
    public $_cacheName       = 'sepeartaccount_base';
    public $_tableName       = 'sepeartaccount_base';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'sepeartaccount_base_cond'=>array(
           "code" => null
        )
    );

    public $_validateRules = array();

    public $_validateLabels= array();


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
     * 保存信息
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function addBase($column_row=array(), $flag=true)
    {
         $accounttype = $column_row["accounttype"] ;
        if($accounttype){
        }else{
            $accounttype = 0 ;
        }

        $Base_ConfigModel = new Base_ConfigModel();
        $where = [] ;
        $where["config_key"] = "unipay_status" ;
        $unipay_status = $Base_ConfigModel->getOne( $where);
        if($unipay_status){
            $filed_rows = array();
            $filed_rows["config_value"] = $accounttype ;
            $Base_ConfigModel ->edit("unipay_status",$filed_rows);
        }else{
            $filed_rows = array();
            $filed_rows["config_value"] = $accounttype ;
            $filed_rows["config_type"] = "plantform" ;
            $filed_rows["config_key"] = "unipay_status" ;
            $Base_ConfigModel ->add($filed_rows);
        }

        //修改值 $column_row
        $data = $this->add($column_row,$flag);

        return $data;
    }

    /**
     * 编辑信息信息
     *
     * @param  array $column_row where查询条件
     * @param  array $sort  排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function editBase($editid,$column_row=array())
    {
        
        $accounttype = $column_row["accounttype"] ;
        if($accounttype){
        }else{
            $accounttype = 0 ;
        }
       
        $Base_ConfigModel = new Base_ConfigModel();
        $where = [] ;
        $where["config_key"] = "unipay_status" ;
        $unipay_status = $Base_ConfigModel->getOne( $where);
        if($unipay_status){
            $filed_rows = array();
            $filed_rows["config_value"] = $accounttype ;
            $Base_ConfigModel ->edit("unipay_status",$filed_rows);
        }else{
            $filed_rows = array();
            $filed_rows["config_value"] = $accounttype ;
            $filed_rows["config_type"] = "plantform" ;
            $filed_rows["config_key"] = "unipay_status" ;
            $Base_ConfigModel ->add($filed_rows);
        }


        //修改值 $column_row
        $data = $this->edit($editid,$column_row);
        return $data;
    }




}