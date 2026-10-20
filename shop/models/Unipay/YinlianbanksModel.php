<?php if (!defined('ROOT_PATH'))
{
    exit('No Permission');
}


class Unipay_YinlianbanksModel extends Zero_Model
{
    public $_cacheName       = 'yinlian_banks';
    public $_tableName       = 'yinlian_banks';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    
    public $fieldType = array();


    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'yinlian_banks_settlement_cond' => array(
            'id' => null,
            'bankname' => null,
            'bankcode' => null,
        )
    );


    /**
     * @param string $user User Object
     *
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
   

    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = false;
        $this->_tabelPrefix = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500,$group = NULL)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows,$group);
        foreach ($data["items"] as $k=>$v){
          $status = $v["status"];
          $statuslabel = "";
          if($status == "1"){
              $statuslabel = "启用";
          }else{
              $statuslabel = "禁用";
          }
          $data["items"][$k]["statuslabel"] = $statuslabel;
          $uptime = date("Y-m-d H:i:s",$v["uptime"]);
          $data["items"][$k]["uptime"] = $uptime;


        }

        return $data;
    }

    /**
     * 编辑信息
     * @param  [type] $id      [description]
     * @param  [type] $filerow [description]
     * @return [type]          [description]
     */
    public function   editBase($id,$filerow){
      return  $this -> edit($id,$filerow);
    }
    public function addBase($column_row=array(), $flag=true)
    {
        //修改值 $column_row
        $data = $this->add($column_row,$flag);
        return $data;
    }

    // 获取银行卡的信息

    public static function bankLists(){
        $where = [] ;
        $where["status"] = 1;
        $order = [] ;
        $order["sortnum"] = "asc" ;
        $list = Unipay_YinlianbanksModel::getInstance() ->find($where,$order);
        $banklist = [] ;
        foreach($list as $k=>$v){
            $item = [] ;
            $item["bankname"] = $v["bankname"] ;
            $item["bankcode"] = $v["bankcode"] ;
            $banklist[] = $item ;
        }
        return $banklist ;
    }


}

