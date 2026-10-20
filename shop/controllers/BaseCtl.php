<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class BaseCtl extends UserCenterController
{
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
        
    }
    
    /**
     * 用户基本信息首页
     *
     * @access public
     *
     */
    //10天未收货自动确认收货
    public function index()
    {
           $res=Order_BaseModel::getInstance()->lists(array('order_state_id'=>StateCode::ORDER_STATE_SHIPPED));
       
       for($i=0;$i<=count($res['items']);$i++)
       {
        if(floor((strtotime(date("Y-m-d H:i:s"))-strtotime($res['items'][$i]['order_time']))/86400)>=10)
        {
            $a[]=$res['items'][$i]['order_id'];
        }
       }
       // print_r($a);die;

         foreach ($a as $key => $value) {
         if(empty($value))
         {
           continue;
         }
         $arr[]=$value;
       }

        $rows=Order_BaseModel::getInstance()->get($arr);

       $flag=Order_BaseModel::getInstance()->receive($arr, $rows);

    }
    //半小时未付款自动确认取消订单
    // public function cancel()
    // {
    //      $res=Order_BaseModel::getInstance()->lists(array('order_state_id'=>StateCode::ORDER_STATE_WAIT_PAY));
    
    //      //获取30分钟未付款订单id
    //      for($i=0;$i<=count($res['items']);$i++)
    //      {
    //        if(strtotime($res['items'][$i]['order_time'])+ 30*60 < time())
    //        {
    //         $a[]=$res['items'][$i]['order_id'];
    //        }
    //      }
    //     foreach ($a as $key => $value) {
    //      if(empty($value))
    //      {
    //        continue;
    //      }
    //      $arr[]=$value;
    //    }

    //     $rows=Order_BaseModel::getInstance()->get($arr);

    //    $flag=Order_BaseModel::getInstance()->cancel($arr, $rows);
    
       
    // }
}
?>