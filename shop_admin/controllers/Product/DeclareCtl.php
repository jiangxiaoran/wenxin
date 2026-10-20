<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Product_DeclareCtl extends AdminController
{
    /**
     * 首页
     * 
     * @access public
     */
    public function index()
    {
		$this->render('default');
    }
    
    public function  lists(){
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $status = i('status');
        $product_name = s('product_name');
        $user_name = s('user_name');
        $sort = array();
        $sort['id'] = "DESC";

//        $sort = array("ud_is_default"=>"DESC","ud_time"=>"DESC");
        $column_row = array();
        $column_row['product_name:LIKE'] =  '%' . $product_name . '%';
        $column_row['user_name:LIKE'] =  '%' . $user_name . '%';
        if($status >= 0){
            $column_row['status'] = $status;
        }
        $declareModel =  User_DeclareModel::getInstance();
        //权限判断
        $user_id = Zero_Perm::getUserId();
        $data = $declareModel->getLists($column_row, $sort, $page, $rows);
        $this->render('default', $data);
    }


    public function verifyManage(){
        $this->render('default');
    }

    public function  verify(){
        $id = i('id');
        $vstatus          = i('status');
        $reason           = s('product_verify_remark');
        $effective_date   = s('effective_date');
        $declareModel     = User_DeclareModel::getInstance();
        $param['status']  = $vstatus;
       
        
        if($vstatus == 1)
        {
            if($effective_date == "")
            {
                throw new Exception(__('请填写有效时间'));
            }
            $param['effective_date']  = $effective_date;
            
        }
        
        if($vstatus == 2)
        {
            if($reason == "")
            {
                throw new Exception(__('请填写拒绝原因'));
            }
            
             $param['reason']  = $reason;
        }
        
        $param['update_time']     = date("Y-m-d H:i:s");
        $flag =  $declareModel->edit($id,$param);
        if ($flag === false)
        {
            $msg = __('操作失败');
            $status = 250;
        }
        else
        {
            $msg = __('操作成功');
            $status = 200;
        }
        $this->render('default', [],$msg,$status);
    }
    
    
    public function pushlist()
    {
        $status       = i('status');
        $product_name = s('product_name');
        $user_name    = s('user_name');

        $column_row = array();
        $column_row['product_name:LIKE'] =  '%' . $product_name . '%';
        $column_row['user_name:LIKE']    =  '%' . $user_name . '%';
        if($status >= 0){
            $column_row['status'] = $status;
        }
        $declareModel =  User_DeclareModel::getInstance();
        $data = $declareModel->getLists($column_row, array('id'=>'DESC'), 1, 5000);
        $data = array_values($data['items']);
        foreach ($data as $k=>$v){
            //状态 0-申请 1-同意 2-拒绝
            if($v['status'] == 0){
                $data[$k]['status_label'] = "待审核";
            }else if($v['status'] == 1){
                $data[$k]['status_label'] = "同意";
            }else if($v['status'] == 2){
                $data[$k]['status_label'] = "拒绝";
            }

            $data[$k]['address'] = $v['province_name'] . $v['city_name'] . $v['county_name'] . $v['address'];
        }
        
        //print_r($data);die;

        if (true){

            $doc[] = ['报备单号','报备商全称','申报人', '项目名称', '平台名称','商品名称','联系方式','预计下单时间','收货地址','状态'];
            foreach ($data as $one) {
                $doc[] = [
                    $one['id'],
                    $one['title'],
                    $one['user_name'],
                    $one['project_name'],
                    $one['platform_name'],
                    $one['product_name'],
                    $one['phone'],
                    $one['expected_date'],
                    $one['address'],
                    $one['status_label']
                ];
            }
            Tool_Excel::header_file($doc, '报备信息.xls', '报备信息');
            exit();
        }
    }
        
        
}
?>