<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 用户信息控制器
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2016-11-15, Javi
 * @request int $user_id 用户id
 * @request string $user_realname 真实姓名
 * @request string $user_nickname 用户昵称
 * @request string $user_mobile 手机号码
 * @request string $user_email 用户Email
 * @request int $user_type_id 用户类别
 * @request int $user_level_id 用户等级
 * @request string $user_active_time 激活时间
 * @request string $user_remark 备注消息
 */
class User_InfoCtl extends PayAdminController
{
    /**
     * 用户信息首页
     * 
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 用户信息管理界面
     * 
     * @access public
     */
    public function manage()
    {
        $this->render('manage');
    }

    /**
     * 导出excel
     * @throws Exception
     */
    public function push()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 99999999); //每页记录条数
        $sort = grid_sort();

        $column_data = array();

        if ($user_account = s('user_account'))
        {
            $column_data['user_account:LIKE'] =  '%' . $user_account . '%';
            //$column_data['user_account'] =  $user_account;
        }

        if ($user_nickname = s('user_nickname'))
        {
            $column_data['user_nickname:LIKE'] =  '%' . $user_nickname . '%';
        }


        if ($user_id = s('user_id'))
        {
            $column_data['user_id'] = $user_id;
        }

        if ($user_is_admin= i('user_is_admin'))
        {
            $column_data['user_is_admin'] =  $user_is_admin;
        }

        $userModel = new User_InfoModel();
        $data = $userModel->getLists($column_data, $sort, $page, $rows);

        if(s('user_account') == "" || true )
        {
            unset($column_data['user_account:LIKE']);
            $column_data['user_id'] = array_column($data['items'],'user_id');
        }

        //file_put_contents("66.txt",json_encode($column_data));
        $resource_rows = User_ResourceModel::getInstance()->find($column_data, $sort, 1, $rows);

        $data['items'] = Zero_Utils_Array::leftjoin($data['items'], $resource_rows, 'user_id');
        /*if (!Zero_Api_Controller::getPlantformRole()) {
            $data['page'] = 0;
            $data['total'] = 0;
            $data['records'] = 0;
            $data['items'] = array();
        }*/

        if (i('export',0) === 1){
            /*$filename = "Order export";
            header("Content-type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=$filename.xls");*/

            $doc[] = ['用户id', '用户帐号', '用户余额','冻结金额','充值卡余额','冻结充值卡'];
            foreach ($data['items'] as $one) {
                $doc[] = [
                    $one['user_id'],
                    $one['user_account'],
                    $one['user_money'],
                    $one['user_money_frozen'],
                    $one['user_recharge_card'],
                    $one['user_recharge_card_frozen']
                ];
            }

            Tool_Excel::header_file($doc, '支付会员信息.xls', '支付会员信息');
            exit();
        }

        $this->render('user', $data);
    }
}
