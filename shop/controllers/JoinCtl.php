<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017/11/24
 * Time: 16:15
 */
class JoinCtl extends JoinController
{
    /**
     * Constructor
     *
     * @global string $themes 视图风格
     * @param  string $ctl 控制器目录
     * @param  string $met 控制器方法
     * @param  string $typ 返回数据类型
     * @access public
     * @throws Exception
     */
    public function __construct(&$ctl, $met, $typ)
    {
        parent::__construct($ctl, $met, $typ);
        $this->name = 'joinIn';
    }


    /**
     * 首页
     *
     * @access public
     */
    public function index()
    {  
        if(!Zero_Perm::checkLogin()){
            throw new Exception(__('无访问权限, 请先登录系统'));
        }
        $user_id = Zero_Perm::getUserId();
        $Store_BaseModel = new Store_BaseModel();
        $store_base = $Store_BaseModel->findOne(array('user_id'=>$user_id));
        //如果已经开店 重定向到商家中心
        if( Zero_Perm::getStoreId() ){
            if( $store_base['store_is_pay']==1){
                location_to( Zero_Registry::get('base_url').'/center');
            }else{
                //没支付跳转到店铺去支付页面
                location_to( Zero_Registry::get('base_url').'/index.php?ctl=Join&met=step&typ=e&op=1');
            }
        }
        $data = array();
        $help_rows = Store_HelpModel::getInstance()->lists(['page_show'=>1],['help_sort'=>'asc']);
        $data['help_rows'] = $help_rows;
        $base_config = new Base_ConfigModel();
        $data['joinin_slide'] = $base_config::getConfig('joinin_slide');
        $this->setTitle('商家入驻');
        $this->render('join', $data);
    }


    /**
     * 入驻协议
     *
     * @access public
     */
    public function step()
    {
        $article_id = 1008;

        $Article_BaseModel = Article_BaseModel::getInstance();
        $row['items'] = Article_CategoryModel::getInstance()->get($article_id);
        $row['items'] = $Article_BaseModel->fixArticle($row['items']);
        //$article_rows = $Article_BaseModel->find(array('category_id' => $article_id));
        $user_id = Zero_Perm::getUserId();
        $user_row = User_BaseModel::getInstance()->getOne($user_id);

        $row['user'] = $user_row;


        $store_id = Store_BaseModel::getStoreId($user_id);

        $row['store']['store_id'] = $store_id;


        $msg = __('操作成功!');
        $status = 200;

        if ($store_id) {
            $store_row = Store_BaseModel::getInstance()->getOne($store_id);
            $row['store'] = $store_row;
            if ($store_row) {
                // 如果店铺信息存在，读取等级信息和店铺产品种类信息
                $store_grade_row = Base_StoreGradeModel::getInstance()->getOne($store_row['store_grade_id']);
                $row['store'] = $row['store'] + $store_grade_row;
                $category_rows = Base_StoreCategoryModel::getInstance()->getOne($store_row['store_category_id']);
                $row['store']['category_rows'] = $category_rows;
                $base_category_rows = Base_ProductCategoryModel::getInstance()->get($store_row['product_category_ids']);
                $res = array();
                foreach ($base_category_rows as $key=>$val) {
                    $res[] =$val['category_name'];
                }
                $row['store']['category_rows']['base_product_category_name'] =implode($res,",");
            }

            $company_row = Store_CompanyModel::getInstance()->findOne(array('user_id' => $user_row['user_id']));
            // 营业执照
            if($company_row["business_license_electronic"]){      
                $business_license_electronic_arr = json_decode($company_row["business_license_electronic"]);
                if($business_license_electronic_arr && is_array($business_license_electronic_arr)){
                    foreach($business_license_electronic_arr as $kk=>$vv){
                        $business_license_electronic = "business_license_electronic".($kk > 0 ? $kk:"");
                        $company_row["$business_license_electronic"] = $vv;
                    }
                }
            }
            $row['company'] = $company_row;
        }
        else
        {
            $need_user_money        = Base_ConfigModel::getConfig('reg_seller_fee');
            $waiting_payment_amount = $need_user_money;

            if ($waiting_payment_amount) {
                $user_resource_row = User_ResourceModel::getInstance()->getOne($user_id);
                $user_money        = $user_resource_row['user_money'];
                //余额支付
                if ($user_money >= $waiting_payment_amount && $waiting_payment_amount > 0) {
                }
                else
                {
                    $msg = sprintf(__('余额不足 %s 元，请先充值后再申请开通店铺!'), $waiting_payment_amount);
                    $status = 250;
                }
            }
        }
        $row['store_category_rows'] = Base_StoreCategoryModel::getInstance()->find();
        if ('e' == $this->typ && 250==$status)
        {
           // $this->redirect(urlh('account.php', 'Index', 'rechargeManage', 'pay'));
        }
        else
        {
        }
        $this->render('join', $row, $msg, $status);
    }


    /**
     * 入驻资料填写
     * @access public
     */
    public function stepTwo()
    {
        $data = array();
        $this->render('join', $data);
    }

    /**
     * 入驻帮助
     *
     * @access public
     */
    public function help()
    {
        $data = array();
        $this->render('join', $data);
    }

    /**
     * 选择身份
     *
     * @access public
     */
    public function select()
    {
        $data = array();
        $this->render('join', $data);
    }
}