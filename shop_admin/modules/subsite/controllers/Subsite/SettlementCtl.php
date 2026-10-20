<?php if (!defined('ROOT_PATH')) exit('No Permission');
class Subsite_SettlementCtl extends SubsiteAdminController
{
    /**
     * 敏感词过滤-启用api首页
     *
     * @access public
     */
    public function index()
    {
        $this->render('default');
    }
    
    /**
     * 敏感词过滤-启用api管理界面
     *
     * @access public
     */
    public function manage()
    {
        
        $data = [];
        $this->render('manage',$data);
    }

     /**
     * @access public
     */
    public function get()
    {   
        $data = [];
        $this->render('default',$data);
    }

    public function push(){
        $user_id = Zero_Perm::getUserId();

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 500); //每页记录条数
        $sort = grid_sort();

        $column_row = array();

        if( $os_state = i('os_state') ){
            $column_row['os_state'] = $os_state;
        }

        if( $start_datetime = s('start_datetime') ){

            $column_row['os_start_time:>='] = strtotime($start_datetime);

        }

        if( $end_datetime = s('end_datetime') ){
            $column_row['os_end_time:<='] = strtotime($end_datetime);
        }

        if( $subsite_name = s('subsite_name') ){
            $column_row['subsite_name:LIKE'] = '%'.$subsite_name.'%';
        }
        if( $os_id = s('os_id') ){
            $column_row['os_id:LIKE'] ='%'. $os_id.'%';
        }
        file_put_contents('settlement.txt',json_encode($column_row),FILE_APPEND);


        //权限判断
        
        $subsite_id = Zero_Perm::getSubsiteId();
        if($subsite_id){
            $column_row['subsite_id'] = $subsite_id;
        }

        $Subsite_OrderSettlementModel = new Subsite_OrderSettlementModel();
        $data = $Subsite_OrderSettlementModel->getLists($column_row, $sort, $page, $rows);
        foreach ($data['items'] as $key => $val ) {
            $data['items'][$key]['os_start_time'] = get_datetime($val['os_start_time']);
            $data['items'][$key]['os_end_time'] = get_datetime($val['os_end_time']);
            if($val['os_state']==1){
                $data['items'][$key]['os_state'] = '默认已出账';
            }
            if($val['os_state']==2){
                $data['items'][$key]['os_state'] = '分站已确认';
            }
            if($val['os_state']==3){
                $data['items'][$key]['os_state'] = '平台已审核';
            }
            if($val['os_state']==4){
                $data['items'][$key]['os_state'] = '结算完成';
            }
        }
        if (i('export',0) === 1){
            /*$filename = "Order export";
            header("Content-type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=$filename.xls");*/

            $doc[] = ['结算单号', '分站名称', '结算开始日期','结算结束日期','订单金额','佣金金额','退单金额','退还佣金','应结金额','生成结算单日期','状态','出账日期'];
            foreach ($data['items'] as $one) {
                $doc[] = [
                    $one['os_id'],
                    $one['subsite_name'],
                    $one['os_start_time'],
                    $one['os_end_time'],
                    $one['os_order_amount'],
                    $one['os_commission_amount'],
                    $one['os_order_return_amount'],
                    $one['os_commission_return_amount'],
                    $one['os_amount'],
                    $one['os_datetime'],
                    $one['os_state'],
                    $one['os_datetime']
                ];
            }

            Tool_Excel::header_file($doc, '分站结算信息.xls', '分站结算信息');
            exit();
        }    
        $this->render('default', $data);
    }
}
