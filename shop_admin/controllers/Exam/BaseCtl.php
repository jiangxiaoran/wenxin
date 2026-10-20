<?php if (!defined('ROOT_PATH')) exit('No Permission');

class Exam_BaseCtl extends AdminController
{
    /**
     * 退款退货-未发货退款，发货退货,卖家也可以决定不退货退款，买家申请退款不支持。卖家可以主动退款。首页
     *
     * @access public
     */
    public function index()
    {
        $data = array();

        $this->render('default', $data);
    }

    /**
     * 编辑
     *
     * @access public
     */
    public function manage()
    {
        $data = array();

        $this->render('manage', $data);
    }


    /**
     * 考题设置
     *
     * @access public
     */
    public function rule()
    {
        $data = array();

        $storeActivityBaseModel = Store_ActivityBaseModel::getInstance();
        $column_row = [] ;
        $column_row["activity_type_id"] = "1132" ;
        $column_row["activity_starttime:<="] = date("Y-m-d H:i:s") ;
        $column_row["activity_endtime:>"] = date("Y-m-d H:i:s") ;
        $list =  $storeActivityBaseModel ->find($column_row,['activity_id'=>'desc']);
        $couponplaylist = [] ;
        $couponsignlist = [] ;
        foreach ($list as $k=>$v){
            $activity_starttime = $v["activity_starttime"];
            $activity_endtime = $v["activity_endtime"];
           if($v["store_category_ids"]){
               $couponsignlist[] = $v;
           }else{
               $couponplaylist[] = $v;
           }
        }

        $data["couponplaylist"] = $couponplaylist;
        $data["couponsignlist"] = $couponsignlist;

        $this->render('default', $data);
    }



}
