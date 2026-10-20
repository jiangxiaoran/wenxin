<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class User_ResourceCtl extends UserCenterController
{
    public function signIn()
    {
        $data = array();
        
        $User_PointsHistoryModel = User_PointsHistoryModel::getInstance();
        
        $user_id = Zero_Perm::getUserId();
    
        $User_PointsHistoryModel->sql->startTransactionDb();
        
        $points_login = Base_ConfigModel::getConfig('points_login');
        
        $points_log_id = User_ResourceModel::points($user_id, $points_login, PointsTypeModel::POINTS_TYPE_LOGIN, sprintf(__('签到获取积分 %s'), $points_login));
        $exp_log_id = User_InfoModel::experience($user_id, Base_ConfigModel::getConfig('exp_login'), Base_UserLevelModel::EXP_TYPE_LOGIN);

        if ($points_log_id && $exp_log_id && $User_PointsHistoryModel->sql->commitDb())
        {
        
            $msg = __('签到成功！');
            $status = 200;
        
            $data['points_log_id'] = $points_log_id;
        
            $data['resource'] = User_ResourceModel::getInstance()->getOne($user_id);
        }
        else
        {
            $User_PointsHistoryModel->sql->rollBackDb();
        
            $msg = __('签到失败！');
            $status = 250;
        }
        /*
        $data['points_kind_id']         = 1                               ; // 类型(ENUM):1-获取积分;2-消费积分;
        $data['points_type_id']         = i('points_type_id')             ; // 积分类型(ENUM):1-会员注册;2-会员登录;3-商品评论;4-购买商品;5-管理员操作;7-积分换购商品;8-积分兑换优惠券
        $data['user_id']                = $user_id                        ; // 会员编号
        $data['points_log_points']      = i('points_log_points')          ; // 可用积分
        $data['points_log_desc']        = s('points_log_desc')             ; // 描述


//        权限判断
        $User_PointsHistoryModel->sql->startTransactionDb();
        $points_log_id = $User_PointsHistoryModel->addPoints($data, true);
        
        if ($points_log_id && $User_PointsHistoryModel->sql->commitDb())
        {
            
            $msg = __('操作成功');
            $status = 200;
            
            $cache_dir = DATA_PATH . '/cache/signin_cache/';
            
            if (!file_exists($cache_dir))
            {
                mkdir($cache_dir, 0777, true);
            }
            
            $Zero_Cache_File = new Zero_Cache_File(array(
                'cacheType' => 1,
                'cacheDir' => $cache_dir,
                'memoryCaching' => true,
                'automaticSerialization' => true,
                'hashedDirectoryLevel'      => 1,
                'lifeTime' => 86400 //默认为24小时，可以通过当天剩余描述来设置为0点重新开始
            ));
            
            
            $cache_id = Zero_Cache::getCacheId('singin-' . $user_id );
            
            $res = $Zero_Cache_File->save(1, $cache_id);
            
            $data['points_log_id'] = $points_log_id;
            
            $data['resource'] = User_ResourceModel::getInstance()->getOne($user_id);
            
            
        }
        else
        {
            $User_PointsHistoryModel->sql->rollBackDb();
            
            $msg = __('操作失败');
            $status = 250;
        }
        */
        
        
        $this->render('default', $data, $msg, $status);
    }
    
    public function signState()
    {
        $data = array();
    
        $user_id = Zero_Perm::getUserId();
        //登录，每天只可以触发一次
        if (User_PointsHistoryModel::getInstance()->findKey(array('user_id'=>$user_id, 'points_type_id'=>PointsTypeModel::POINTS_TYPE_LOGIN, 'points_log_date'=>get_date())))
        {
            //已经签到过
            $data['state'] = 250;
        }
        else
        {
            //可签到
            $data['state'] = 200;
        }
        
        /*
        $Zero_Cache_File = new Zero_Cache_File(array(
            'cacheType' => 1,
            'cacheDir' => DATA_PATH . '/cache/signin_cache/',
            'memoryCaching' => true,
            'automaticSerialization' => true,
            'hashedDirectoryLevel'      => 1,
            'lifeTime' => 86400 //默认为24小时，可以通过当天剩余描述来设置为0点重新开始
        ));
        
        $cache_id = Zero_Cache::getCacheId('singin-' . $user_id );
        
        if ($Zero_Cache_File->get($cache_id))
        {
            //已经签到过
            $data['state'] = 250;
        }
        else
        {
            //可签到
            $data['state'] = 200;
            
        }*/
        
        $this->render('default',$data);
    }
    
    public function pointsHistory()
    {
        Zero_Perm::checkLogin(true);
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 20); //每页记录条数
        
        $user_id = Zero_Perm::getUserId();
        
        $column_row = array();
        
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $column_row['user_id'] = $user_id;
            
        }
        $type = s('type','all');
        if($type == 'in')
        {
           $column_row['points_kind_id'] = 1;
        }
        if($type == 'out')
        {
           $column_row['points_kind_id'] = 2;
        }
        $column_row['points_log_points:<>'] = 0;
        $sort = array('points_log_id'=>'DESC');
        
        $data = User_PointsHistoryModel::getInstance()->getLists($column_row, $sort, $page, $rows);

        $resource = User_ResourceModel::getInstance()->getOne($user_id);
        
        // 统计几分数量
       
    
    // 当月的开始时间 和结束时间
        $beginThismonth=mktime(0,0,0,date('m'),1,date('Y'));
        $endThismonth=mktime(23,59,59,date('m'),date('t'),date('Y'));
        $beginThismonth = date("Y-m-d H:i:s",$beginThismonth);
        $endThismonth = date("Y-m-d H:i:s",$endThismonth);
 
       // 获取的积分
       $where = array();
       $where["points_kind_id"] =  1 ;
       $where['user_id'] = $user_id;
       $where["points_log_time:>="] =  $beginThismonth ;
       $where["points_log_time:<="] =  $endThismonth ;
       $pointsInfo = array_shift(User_PointsHistoryModel::getInstance()->getSum( 'points_log_points',$where ));
       $month_in =  $pointsInfo['points_log_points'] ? round($pointsInfo['points_log_points'],0) : 0;

       // 积分使用的
       $where = array();
       $where["points_kind_id"] =  2 ;
       $where['user_id'] = $user_id;
       $where["points_log_time:>="] =  $beginThismonth ;
       $where["points_log_time:<="] =  $endThismonth ;
       $pointsInfo = array_shift(User_PointsHistoryModel::getInstance()->getSum( 'points_log_points',$where ));
       $month_out =  $pointsInfo['points_log_points'] ? round($pointsInfo['points_log_points'],0) : 0;


        $data['user_points'] = round($resource['user_points'],2);
        $data['user_points_frozen'] = $resource['user_points_frozen'];
        $data['month_in'] = $month_in ;
        $data['month_out'] = abs($month_out);
        $this->render('default',$data);
        
    }

    public function listsChainCode()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 20); //每页记录条数

        $user_id = Zero_Perm::getUserId();

        $column_row = array();

        if (!Zero_Api_Controller::getPlantformRole())
        {
            $column_row['user_id'] = $user_id;
        }
        $column_row['chain_code:!=']  = '';

        if ($chain_code_status = i('chain_code_status'))
        {
            $column_row['chain_code_status'] = $chain_code_status;
        }


        $sort = array('virtual_service_time'=>'DESC');
        $data = Order_ChainCodeModel::getInstance()->getLists($column_row, $sort, $page, $rows);


        $this->render('default',$data);

    }

    public function listsExp()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 20); //每页记录条数

        $user_id = Zero_Perm::getUserId();

        $column_row = array();

        if (!Zero_Api_Controller::getPlantformRole())
        {
            $column_row['user_id'] = $user_id;

        }

        $sort = array('exp_log_id'=>'DESC');

        $data = User_ExpHistoryModel::getInstance()->getLists($column_row, $sort, $page, $rows);


        $this->render('default',$data);

    }

    public function listsExpRule()
    {


        $data['exp_reg'] = Base_ConfigModel::getConfig('exp_reg');
        $data['exp_evaluate_good'] = Base_ConfigModel::getConfig('exp_evaluate_good');
        $data['exp_login'] = Base_ConfigModel::getConfig('exp_login');
        $data['exp_consume_rate'] = Base_ConfigModel::getConfig('exp_consume_rate');
        $data['exp_consume_max'] = Base_ConfigModel::getConfig('exp_consume_max');


        $this->render('default',$data);

    }

    
    public function resource()
    {
        $resource = $this->getUrl('Index', 'resource', 'pay');

        $data = $resource['data'];

        $user_info = User_InfoModel::getInstance()->getOne(Zero_Perm::getUserId());

        $data['user_mobile'] = $user_info['user_mobile'];
        
        $this->render('default', $data);
    }
    
    public function cardHistory()
    {
        
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        
        $column_row = array();

        $user_id = Zero_Perm::getUserId();

        $column_row['user_id'] = $user_id;

        $resource = $this->getUrl('Index', 'resource', 'pay');

        $data = Card_HistoryModel::getInstance()->getLists($column_row, $sort, $page, $rows);
        
        $data['user_recharge_card'] = $resource['data']['user_recharge_card'];
        $data['user_recharge_card_frozen'] = $resource['data']['user_recharge_card_frozen'];

        $this->render('default', $data);
        
    }
    
    public function cardUse()
    {
    
    
    }
    
}
?>