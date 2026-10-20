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
class Separate_AccountModel extends Zero_Model
{
    public $_cacheName       = 'store_sepeartaccount';
    public $_tableName       = 'store_sepeartaccount';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_sepeartaccount_cond'=>array(
           "id" =>null,
           'store_id' => null,
           'type' => null  ,
           'status' => null ,
           'user_id' => null ,
           'username' => null ,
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

        

        foreach($data["items"] as $k=>$v){

           $typename = "";
           if($v["type"] == "1"){
             $typename = "银联商务";
           }

            $actype = $v["actype"] ;
            $actypename = "";
            if($actype == "1"){
               $actypename = "普通账号";
            }elseif($actype == "2"){
              $actypename = "店铺账号";
            }elseif($actype == "3"){
              $actypename = "供应商账号";
            }
            
            $statutxt = "";
            $sarr = array();
            $sarr[1] = "启用";
            $sarr[2] = "禁用";
            $sarr[3] = "待审核";

            $statutxt = $sarr[$v["status"]] ;
            $data["items"][$k]["statutxt"] = $statutxt ;
            $data["items"][$k]["actypename"] = $actypename ;
            $data["items"][$k]["typename"] = $typename ;


            if($v["yinliancirmstatus"] == 2){
                $data["items"][$k]["yinliancirmstatuslabel"] = "校验通过" ;
            }else{
                $data["items"][$k]["yinliancirmstatuslabel"] = "待校验" ;
            }


        }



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
        
        //修改值 $column_row
        $data = $this->edit($editid,$column_row);
        return $data;
    }





}