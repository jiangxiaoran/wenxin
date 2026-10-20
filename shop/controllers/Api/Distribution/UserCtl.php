<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 平台推广员控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2018-03-05, Javi
 * @request int $user_id 用户id
 * @request int $user_fans_num 粉丝数量:冗余
 * @request int $user_active 是否有效(BOOL):0-未生效;1-有效
 * @request int $user_time 注册时间
 */
class Api_Distribution_UserCtl extends Api_Controller
{
    /* @var $distributionUserModel Distribution_UserModel */
    public $distributionUserModel = null;

    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

        //$this->distributionUserModel = new Distribution_UserModel();
        $this->distributionUserModel = Distribution_UserModel::getInstance();

        $this->model = $this->distributionUserModel;
    }

    /**
     * 平台推广员列表数据
     *
     * @access public
     */
    public function lists()
    {
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();


        //权限判断
        if (Zero_Api_Controller::getPlantformRole())
        {

            $column_row = array();

            if ($user_id = i('user_id'))
            {
                $column_row['user_id'] = $user_id;
            }

           $user_nickname = s('user_nickname');


            if ($user_role_id = i('user_role_id'))
            {
                if (6 == $user_role_id)
                {
                    $column_row['user_is_sp'] = 1;
                }
                else if (21 == $user_role_id)
                {
                    $column_row['user_is_da:!='] = 0;
                }
                else if (20 == $user_role_id)
                {
                    $column_row['user_is_ca:!='] = 0;
                }
            }


            $user_parent_id = i('user_parent_id', 0);


            if ($user_parent_id) {
                $data = Distribution_PlantformUserModel::getInstance()->getLists(array('user_parent_id' => $user_parent_id));

                //$data['items'] = $this->distributionUserModel->get($data['items']);
            }
            else
            {
                $data = $this->distributionUserModel->getLists($column_row, $sort, $page, $rows);


                $district_das = array_column_unique($data['items'], 'user_is_da');
                $district_cas= array_column_unique($data['items'], 'user_is_ca');

                $district_ids = array_merge($district_das , $district_cas);

                $Base_DistrictModel = Base_DistrictModel::getInstance();
                $district_rows = $Base_DistrictModel->get($district_ids);

                foreach ($data['items'] as $key=>$row) {
                    if($user_nickname)
                    $data['items'][$key]['ca_name'] = @$district_rows[$row['user_is_ca']]['district_name'];
                    $data['items'][$key]['da_name'] = @$district_rows[$row['user_is_da']]['district_name'];
                }
            }


            $data['items'] = User_InfoModel::fixUserAvatar($data['items']);
            $data['items'] = Distribution_UserModel::fixCommission($data['items']);

            // foreach ($data['items'] as $key=>$row)
            // {
            //     if($user_nickname && $user_nickname!=$row['user_nickname'])
            //     {
            //       unset($data['items'][$key]);
            //     }
            //     array_values($data['items']);
            // }

        }

        $this->render('default', $data);
    }

    /**
     * 读取平台推广员
     *
     * @access public
     */
    public function get()
    {
        $user_id_row = id('user_id'); //用户id

        $rows = $this->distributionUserModel->get($user_id_row);

        //权限判断
        if (!Zero_Api_Controller::getPlantformRole())
        {
            $user_id = Zero_Perm::getUserId();

            if (!Zero_Perm::checkDataRights($user_id, $rows, 'user_id'))
            {
                $rows = array();
            }
        }


        $this->render('default', $rows);
    }

    /**
     * 修改平台推广员
     *
     * @access public
     */
    public function edit()
    {
        $data['user_id']                = i('user_id')                    ; // 用户id
        //$data['user_fans_num']          = i('user_fans_num')              ; // 粉丝数量:冗余
        //$data['user_active']            = i('user_active')                ; // 是否有效(BOOL):0-未生效;1-有效
        //$data['user_time']              = i('user_time')                  ; // 注册时间

        $user_id = $data['user_id'];
        $data_rs = $data;
        unset($data['user_id']);

        if (Zero_Api_Controller::getPlantformRole())
        {
            $flag_row = array();

            $this->distributionUserModel->sql->startTransactionDb();

            if ($user_is_da = i('user_is_da'))
            {
                $da_district_id_row = explode('/', s('da_district_id'));
                $data['user_is_da'] = $da_district_id_row[2];

                //获取金宝
                $chang_bp =  Base_ConfigModel::getConfig('reg_da_bp');
                $flag_row[] = User_ResourceModel::bp($user_id, $chang_bp, BpTypeModel::BP_TYPE_AGENT_GIFT);

                //赠送积分
                $order_points_add = Base_ConfigModel::getConfig('reg_da_fee');;
                $order_points_add =  $order_points_add * Base_ConfigModel::getConfig('points_gift_rate', 1);
                $flag_row[] = User_ResourceModel::points($user_id, $order_points_add, PointsTypeModel::POINTS_TYPE_UP_SP, sprintf(__('升级区代理赠送积分 %s'), $order_points_add));
            }

            if ($user_is_ca = i('user_is_ca'))
            {
                $ca_district_id_row = explode('/', s('ca_district_id'));
                $data['user_is_ca'] = $ca_district_id_row[1];

                //获取金宝
                $chang_bp =  Base_ConfigModel::getConfig('reg_ca_bp');
                $flag_row[] = User_ResourceModel::bp($user_id, $chang_bp, BpTypeModel::BP_TYPE_AGENT_GIFT);


                //赠送积分
                $order_points_add = Base_ConfigModel::getConfig('reg_ca_fee');;
                $order_points_add =  $order_points_add * Base_ConfigModel::getConfig('points_gift_rate', 1);
                $flag_row[] = User_ResourceModel::points($user_id, $order_points_add, PointsTypeModel::POINTS_TYPE_UP_SP, sprintf(__('升级市代理赠送积分 %s'), $order_points_add));
            }

            $flag_row[] = $this->distributionUserModel->edit($user_id, $data);

            if (is_ok($flag_row[]) && $this->distributionUserModel->sql->commitDb())
            {
                $msg    = __('操作成功');
                $status = 200;
            }
            else
            {
                $this->distributionUserModel->sql->rollBackDb();

                $msg    = __('操作失败');
                $status = 250;
            }
        }
        else
        {
            $msg = __('操作失败');
            $status = 250;
        }

        $this->render('default', $data_rs, $msg, $status);
    }
}
