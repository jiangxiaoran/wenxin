<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户基础信息-用户来源关系记录，此记录不可以改变，平台推广员模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-03, Javi
 * @version    1.0
 * @todo
 */
class Distribution_PlantformUserModel extends Zero_Model
{
    public $_cacheName       = 'user';
    public $_tableName       = 'distribution_plantform_user';
    public $_tablePrimaryKey = 'user_id';
    public $_useCache        = false;
    public $_useListCache    = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'distribution_plantform_user_cond'=>array(
            'user_parent_id'=>null,
            'user_time'=>null
        )
    );

    public $_validateRules = array('integer'=>array('user_id', 'user_parent_id', 'user_time'));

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
    
        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);

        return $data;
    }
    
    //添加用户关系
    public function addPlantformUser($fx_row)
    {
        $usr_id = $this->add($fx_row);
        
        if ($usr_id)
        {
            //初始化推销员记录
            if (!Distribution_UserModel::getInstance()->getOne($fx_row['user_parent_id']))
            {
                Distribution_UserModel::getInstance()->add(array('user_id'=>$fx_row['user_parent_id'], 'user_time'=>time()));
            }
            
            //一级
            $user_row = array();
            $user_row['ugc_id'] = sprintf('%s-%s-%s', $fx_row['user_id'], $fx_row['user_parent_id'], 1);
            $user_row['user_id'] = $fx_row['user_id'];
            $user_row['user_parent_id'] = $fx_row['user_parent_id'];
            $user_row['ugc_level'] = 1;
            $user_row['user_time'] = $fx_row['user_time'];
            Distribution_PlantformUserGeneratedCommissionModel::getInstance()->add($user_row);
    
            //二级
            $plantform_row = $this->getOne(array('user_id'=>$fx_row['user_parent_id']));
            if ($plantform_row)
            {
                $user_row = array();
                $user_row['ugc_id'] = sprintf('%s-%s-%s', $fx_row['user_id'], $plantform_row['user_parent_id'], 2);
                $user_row['user_id'] = $fx_row['user_id'];
                $user_row['user_parent_id'] = $plantform_row['user_parent_id'];
                $user_row['ugc_level'] = 2;
                $user_row['user_time'] = $fx_row['user_time'];
                Distribution_PlantformUserGeneratedCommissionModel::getInstance()->add($user_row);
        
        
                //三级
                $plantform_row = $this->getOne(array('user_id'=>$plantform_row['user_parent_id']));
                if ($plantform_row)
                {
                    $user_row = array();
                    $user_row['ugc_id'] = sprintf('%s-%s-%s', $fx_row['user_id'], $plantform_row['user_parent_id'], 3);
                    $user_row['user_id'] = $fx_row['user_id'];
                    $user_row['user_parent_id'] = $plantform_row['user_parent_id'];
                    $user_row['ugc_level'] = 3;
                    $user_row['user_time'] = $fx_row['user_time'];
                    Distribution_PlantformUserGeneratedCommissionModel::getInstance()->add($user_row);
                }
            }
        
        }
    
    }
    
    
    
    
    /**
     * 下级用户数量
     *
     * @param  int $user_id 用户编号
     * @param  int $day_flag
     *
     * @access public
     * @return int
     */
    public function getChildNum($user_id = null, $day_flag=null)
    {
        $where = array();
        
        if (null !== $user_id)
        {
            $where['user_parent_id'] = $user_id;
        }
        

        if (null !== $day_flag)
        {
            $where['user_time:>']  = strtotime(date('Y-m')); // 订单年份-索引查询;
        }
        
        return $this->getNum($where);
    }
    
    
}

