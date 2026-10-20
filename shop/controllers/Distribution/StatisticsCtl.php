<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * 数据统计信息表
 *
 * @package    Controller
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-12-03, Javi
 * @request int $user_id 用户id
 * @request int $user_parent_id 上级用户id - 注册决定，不可更改，推广公平性考虑
 */
class Distribution_StatisticsCtl extends UserCenterController
{
   
    /**
     * Constructor
     *
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @throws Exception
     * @access public
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);

    }

    /**
     * 统计提现记录表信息
     *
     * @access public
     */
    public function withdrawRecord()
    {
        $user_id = Zero_Perm::getUserId();

        if($user_id){

        }else{

            $msg    = __('请先登录');
            $status = 250;
            return $this->render('default', $data, $msg, $status);

        }

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        
        $Distribution_UserWithdrawModel = new Distribution_UserWithdrawModel();
        
        $column_row = array();
        $column_row["user_id"] = $user_id  ;
        $data = $Distribution_UserWithdrawModel ->getWithdrawLists($column_row, $sort, $page, $rows);

        $this->render('default', $data);
    }


    /**
     *  预估收入记录
     *
     * @access public
     */
    public function estimateRecord()
    {
        $user_id = Zero_Perm::getUserId();

        if($user_id){

        }else{

            $msg    = __('请先登录');
            $status = 250;
            return $this->render('default', [], $msg, $status);

        }

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        $Distribution_UserOrderModel = new Distribution_UserOrderModel();

        $column_row = array();
        $column_row["user_id"] = $user_id  ;
        $column_row["uo_active"] = 0  ; // 未生效
        $column_row['uo_level'] = 1;
        $data = $Distribution_UserOrderModel ->lists($column_row, $sort, $page, $rows);
        $data['items'] = User_InfoModel::fixUserAvatar($data['items']);
        $this->render('default', $data);
    }


    /**
     *  预估收入详情
     *
     * @access public
     */
    public function estimateDetail()
    {
        $user_id = Zero_Perm::getUserId();

        if($user_id){

        }else{

            $msg    = __('请先登录');
            $status = 250;
            return $this->render('default', [], $msg, $status);

        }

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();

        
        $Distribution_UserWithdrawModel = new Distribution_UserOrderItemModel();
        
        $column_row = array();
        $column_row["user_id"] = $user_id;
        $column_row["order_id"] = s('order_id');
        $column_row["uoi_level"] = 1;
        $data = $Distribution_UserWithdrawModel ->lists($column_row, $sort, $page, $rows);
        $data['items'] = Order_BaseModel::fixOrderBase($data['items']);
        foreach ($data['items'] as $k=>$v)
        {
            foreach ($data['items'][$k]['item'] as $k1=>$v1)
            {
                if($v1['item_id'] != $v['item_id'])
                {
                    unset($data['items'][$k]['item'][$k1]);
                }
            }
            $order_return=Order_ReturnModel::getInstance()->findOne(['order_id'=>$v['order_id']]);
            if($order_return  && $order_return['return_state_id']==3125 )
            {
                $data['items'][$k]['is_cancel']=true;
            }else{
                $data['items'][$k]['is_cancel']=false;
            }
        }
        $order_id=s("order_id");


        $this->render('default', $data);
    }




 
    

}
