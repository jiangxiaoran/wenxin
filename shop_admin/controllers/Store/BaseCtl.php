<?php if (!defined('ROOT_PATH')) exit('No Permission');
/**
 * @author     Javi <javi@xunyou021.com>
 */
class Store_BaseCtl extends AdminController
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


    /**
     * 自营店首页
     *
     * @access public
     */
    public function self()
    {
        $this->render('default');
    }

    /**
     * 管理界面
     *
     * @access public
     */
    public function manage()
    {
        $store_category = $this->getUrl('Base_StoreCategory', 'lists',null);

        $store_grade    = $this->getUrl('Base_StoreGrade', 'lists',null);

        $data['store_category'] = $store_category['data']['items'];
        $data['store_grade']   = $store_grade['data']['items'];


        // print_r($data);die;
        $this->render('manage',$data);
    }

    /**
     * 管理界面
     *
     * @access public
     */
    public function operate()
    {
        $store_category = $this->getUrl('Base_StoreCategory', 'lists',null);
        // print_r($data);die;
        $data['store_category'] = $store_category['data']['items'];
        $this->render('manage',$data);
    }


    public function detail()
    {
        $data = $this->getUrl('Store_Base', 'get', null);
      
        $this->render('manage', $data['data'], $data['msg'], $data['status']);
    }


    /**
     * 审核
     */
    public function verify()
    {

//        print_r($data);
        $this->render('default');
    }

    /**
     * 店铺Excel导出/打印页面
     */
    public function push(){

        $data = $this->getUrl('Store_Base', 'lists');
        file_put_contents("8888.txt",json_encode($data['data']));
        if (i('export',0) === 1){
            $filename = "店铺导出";
            header("Content-type: application/vnd.ms-excel; charset=utf-8");
            header("Content-Disposition: attachment; filename=$filename.xls");
        }

        $this->render('default', $data['data'], $data['msg'], $data['status']);
    }


    // 设置店铺的支付渠道
     public function setstorepay()
    {
        
       $store_id = s("store_id");
       if($store_id>0){

       }else{
        // 店铺信息有误
      
       }


       $data = array();
       $data["store_id"] = $store_id ;
       $this->render('default',$data);
    }


   


  







}
?>