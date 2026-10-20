<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 平台推广员产生佣金汇总模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-03, Javi
 * @version    1.0
 * @todo
 */
class Distribution_PlantformUserGeneratedCommissionModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'distribution_plantform_user_generated_commission';
    public $_tablePrimaryKey = 'ugc_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'distribution_plantform_user_generated_commission_cond'=>array(
            'user_id'=>null,
            'user_parent_id'=>null,
            'ugc_level'=>null,
//            'ugc_num_wait'=>null
        )
    );

    public $_validateRules = array('integer'=>array('directseller_id', 'directseller_parent_id', 'ugc_level'), 'numeric'=>array('ugc_amount'));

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
        if($data['items']){
            foreach ($data['items'] as $key => $value) {
                $data['items'][$key]['user_date_time'] = get_datetime($value['user_time']);
            }
        }
    
        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);
        return $data;
    }
}

