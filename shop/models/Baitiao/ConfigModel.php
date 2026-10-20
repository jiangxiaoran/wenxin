<?php
if (!defined('ROOT_PATH')) exit('No Permission');


/**
 * Class Baitiao_ConfigModel
 * 白条配置
 */

class Baitiao_ConfigModel extends Zero_Model
{

    public $_cacheName       = 'baitiao_config';
    public $_tableName       = 'baitiao_config';
    public $_tablePrimaryKey = 'id';
    public $_useCache        = false;
    public $_useListCache    = false;
    public $fieldType = array();
    public $_multiCond = array(
        'baitiao_config_cond' => array(
            'code' =>null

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

  public function getLists($column_row=array(), $sort=array(), $page=1, $rows=500)
  {
      $data = $this->lists($column_row, $sort, $page, $rows);
      return $data;
  }


  public function addBase($tip_data)
  {
    $data = $this->add($tip_data, true);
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

    // 获取白条分期列表
    public static function getPriodList(){

        $Baitiao_ConfigModel = new Baitiao_ConfigModel();
        $where = [] ;
        $where["code"] = "baitao";
        $baitiaoconfig = $Baitiao_ConfigModel ->findOne($where);
        $priodlist = [] ;
        if($baitiaoconfig && $baitiaoconfig["priodtotal"]){
            $priodlist = explode(",",$baitiaoconfig["priodtotal"]);
        }
        return $priodlist ;
    }




}
