<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 活动-通过插件实现模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-02-09, Javi
 * @version    1.0
 * @todo
 */
class Store_PackageRedenvelopesModel extends Zero_Model
{
    public $_cacheName       = 'store';
    public $_tableName       = 'store_package_redenvelopes';
    public $_useCache        = false;
 public $_tablePrimaryKey = 'package_id';
    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'store_package_redenvelopes_cond'=>array(
            'package_id' => null
            
            )
    );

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


    //注册送新人礼包（红包）
    public function regGiveRedPackge($user_id = null){
        $rs_row = array();
        $falg   = false;

        if($user_id){
            $package_row['is_start']       = 1;
            $package_row['activity_type']  = 1;
    
            $activity_row = array();
            $packages = Store_ActivityPackageModel::getInstance()->find($package_row);
    
            if($packages)
            {
    
                //根据礼包id获取礼包内的红包id
                $package_ids  = array_column($packages, 'activity_id');
                $resenvelopes = Store_PackageRedenvelopesModel::getInstance()->get($package_ids);
                foreach ($resenvelopes as $key => $value) {
    
                    $resenvelopes[$value['package_id']]['redenvelopes_id'] = explode(",",$resenvelopes[$value['package_id']]['redenvelopes_id']);
    
                }
    
                $resenvelopes_ids = array_column($resenvelopes, 'redenvelopes_id');
    
                foreach($resenvelopes_ids as $k=>$v){
                    foreach($v as $key=>$val){
                        $activity_row['activity_id'][]=$val;
                    }
                }
    
                if(!empty($activity_row))
                {
                    //获取红包的活动id           
                    $Store_ActivityBaseModel = Store_ActivityBaseModel::getInstance();
                    $User_RedenvelopesModel  = User_RedenvelopesModel::getInstance();

                    $activity_row['activity_state']   = StateCode::ACTIVITY_STATE_NORMAL;  //正常
                    $activity_row['activity_type_id'] = array(1132,1133);  //是店铺红包/优惠卷
                    $store_activity = $Store_ActivityBaseModel->find($activity_row);

                    // 红包存入用户红包中
                    if($store_activity){
                        foreach ($store_activity as $key=>$val){
                             //如果还有领取数量
                            if($val['activity_rule']['redenvelopes_quantity'] - $val['activity_rule']['redenvelopes_quantity_use'] > 0  ){
    
                                $add_user_redenvelopes = array();
                                $add_user_redenvelopes['activity_id']            = $val['activity_id'];
                                $add_user_redenvelopes['redenvelopes_state_id']  = StateCode::VOUCHER_STATE_UNUSED;
                                $add_user_redenvelopes['user_redenvelopes_time'] = get_datetime();
                                $add_user_redenvelopes['user_id']                = $user_id;
                                $flag = $User_RedenvelopesModel->addRedenvelopes($add_user_redenvelopes);
                                array_push($rs_row, $flag);
                            }
    
                        }
                    }
                            
                    //写入用户领取礼包表记录
                    if($package_ids)
                    {
    
                        $user_package_row['user_id']      = $user_id;
                        $user_package_row['package_id']   = $package_ids;
                        $user_package_row['user_state']   = 2;//用户已经领取
                        $user_package_row['user_message'] = 0;//是否为用户发送过领取信息
                        $flag = User_PackageModel::getInstance()->add($user_package_row);
                        array_push($rs_row, $flag);
                    }
                }
            }
        }
             
        return  is_ok($rs_row) ? true : false;
    }
    


}

