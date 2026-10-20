<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * @author     Javi <javi@xunyou021.com>
 */
class User_DeclareCtl extends UserCenterController
{
    /* @var $userBaseModel User_BaseModel */
    public $userDeclareModel = null;
    public $productBaseModel = null;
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
        Zero_Perm::checkLogin(true);
        $this->userDeclareModel = User_DeclareModel::getInstance();
        $this->productBaseModel = Product_BaseModel::getInstance();
    }

    /**
     * 用户基本信息首页
     *
     * @access public
     */
    public function index()
    {
        $user_id = Zero_Perm::getUserId();

        $data['pay'] = Order_BaseModel::getInstance()->getWaitPayNum($user_id);
        $data['confirm'] = Order_BaseModel::getInstance()->getShippedNum($user_id);
        $data['comment'] = Order_BaseModel::getInstance()->getEvaNum($user_id);

        $data['favorites_item'] = User_FavoritesItemModel::getInstance()->getNum(array('user_id' => $user_id));

        $data['user_account'] = (array)User_BaseModel::getInstance()->getOne(Zero_Perm::getUserId()) + (array)User_InfoModel::getInstance()->getOne($user_id);

        $this->render('default1', $data);
    }

    public function lists()
    {
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = array();
        $sort['id'] = "DESC";
//        $sort = array("ud_is_default"=>"DESC","ud_time"=>"DESC");
        $column_row = array();

        //权限判断
        $user_id = Zero_Perm::getUserId();
        $column_row['user_id'] = $user_id;
        $data = $this->userDeclareModel->getLists($column_row, $sort, $page, $rows);
        $this->render('default', $data);
    }

    public function manage()
    {
        //查询商品
        $productModel = Product_BaseModel::getInstance();
        $category_id = i('category_id');
        $declareProjectModel = User_DeclareProjectModel::getInstance();
        $declarePlatformModel = User_DeclarePlatformModel::getInstance();
        $project_data = $declareProjectModel->getLists();
        $platform_data = $declarePlatformModel->getLists();
        $data = [];
        $data['project'] = $project_data['items'];
        $data['platform'] = $platform_data['items'];
        $this->render('default', $data);
    }



    /**
     * 商品分类
     * @throws Exception
     *
     */
    public function getCategoryList(){
        $column_row = array();
        $id = i('category_id',0);
        $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();

        $column_row['category_parent_id'] = $id; //一级分类

        $category_data = $Base_ProductCategoryModel->find($column_row);
        $data['item'] = array_values($category_data);
        $this->render('default',$data);;
    }

    /**
     * 添加商品申报
     * @throws Exception
     */
    public function add()
    {
        $productModel = Product_BaseModel::getInstance();

        $user_name = s('user_name');
        $note = s('note');
        
        if(!$user_name){
            $this->render('default',[],'联系人不能为空',250);
        }
        $phone = s('phone');
        if(!$phone){
            $this->render('default',[],'联系人手机不能为空',250);
        }
        
        // 正则表达式，匹配常见的国内手机号段
        $pattern = '/^1[3-9]\d{9}$/';
        if(!preg_match($pattern, $phone))
        {
            $this->render('default',[],'手机号格式有误',250);
        }


        $project_id  = i('project_id');
        $platform_id = i('platform_id');

        if(!$project_id){
            throw new Exception("请选择报备项目");
        }

        if(!$platform_id){
            throw new Exception("请选择报备的平台");
        }

        $project_row  = User_DeclareProjectModel::getInstance()->getOne($project_id);
        $platform_row = User_DeclarePlatformModel::getInstance()->getOne($platform_id);

        $project_name  = $project_row['name'];
        $platform_name  = $platform_row['name'];


        $title          = s('title');
        $expected_date  = s('expected_date');
        $district_info  = s('district_info');
        $address_info   = s('address_info');
        $product_arr    = s('product_id');
        if(is_string($product_arr)){
            $product_arr = json_decode(stripcslashes(html_entity_decode($product_arr)),true);

        }
        $address        = explode('/',$district_info);

        $product_name = array_column($product_arr,'product_name');
        $product_ids  = array_column($product_arr,'item_id');

        $param = array();
        $param['user_id'] = Zero_Perm::getUserId();
        $param['title']             = $title;
        $param['expected_date']     = $expected_date;
        $param['address']           = $address_info;
        $param['province_name']     = $address[0] ?:'';
        $param['city_name']         = $address[1] ?:'';
        $param['county_name']       = $address[2] ?:'';
        $param['product_name']      = implode(',',$product_name);
        $param['product_id']        = implode(',',$product_ids);
        $param['user_name']         = $user_name;
        $param['note']              = $note;
        $param['phone']             = $phone;
        $param['project_id']        = $project_id;
        $param['project_name']      = $project_name;
        $param['platform_id']       = $platform_id;
        $param['platform_name']     = $platform_name;
        $product_data = [];
        $declareModel = User_DeclareModel::getInstance();
        $declareModel->sql->startTransactionDb();
        $declare_id = $declareModel->save($param, true);
        $rs = [];
        array_push($rs,$declare_id);
        $declareProductModel =  User_DeclareProductModel::getInstance();
        foreach ($product_arr as $k=>$v){
            $data = array();
            $data['user_id']        = Zero_Perm::getUserId();;
            $data['item_id']        = $v['item_id'];
            $data['product_name']   = $v['product_name'];
            $data['num']            = $v['num'];
            $data['declare_id']     = $declare_id;

            $flag =  $declareProductModel->save($data);
            array_push($rs,$flag);
        }

        array_push($rs,$flag);
        if (!is_ok($rs)) {
            $declareModel->sql->rollbackDb();
            $msg = __('操作失败');
            $status = 250;
        } else {
            $declareModel->sql->commitDb();
            $msg = __('操作成功');
            $status = 200;
        }
        $this->render('default', [], $msg, $status);
    }


    /**
     * 添加购物车
     * @return mixed
     * @throws Zero_Exception_Db
     */
    public function addCart()
    {

        if (!Zero_Perm::checkUserPerm(true)) {
            $msg = __('需要登录');
            $status = 250;
            return $this->redirect(url('Login', 'login'), $msg, $status);
        }
        $declare_id = i('declare_id');
        $declareModel = User_DeclareModel::getInstance();
        $declare_data = $declareModel->findOne(['id' => $declare_id]);

        $declareProductModel = User_DeclareProductModel::getInstance();
        $product_data = $declareProductModel->getLists(['declare_id'=>$declare_id]);
        $userCartModel = User_CartModel::getInstance();
        $product_items = $product_data['items'];
        $rs_row = [];
        foreach ($product_items as $k => $item) {
            $data['item_id'] = $item['item_id']; // 商品id
            //$data['cart_quantity']    = max(1, i('cart_quantity', i('quantity'))); // 购买商品数量
            $data['cart_quantity'] = $item['num']; // 购买商品数量
            $data['cart_type'] = 1; // 1:购买  2:积分兑换
            $data['activity_id'] = 0; // 活动id
            $data['activity_item_id'] = 0; // 活动前置条件商品id
            $data['is_mp'] = 0;
            $data['micro_store_id'] = 0;
            $data['declare_id'] = $declare_id;
            // 权限判断
            $user_id = Zero_Perm::getUserId();

            $data['user_id'] = $user_id;

            $cart_id = false;
            //
            if ($data['item_id']) {

                $item_rows = Product_ItemModel::getInstance()->getItem($data['item_id']);
                $item_row = current($item_rows);
                if ($item_row) {
                    $cart_id = $userCartModel->addDeclareCart($user_id, $data['item_id'], $data['cart_quantity'], $data['cart_type'], $data['activity_id'], $data['activity_item_id'], $data['is_mp'], $data['micro_store_id'], $declare_id);
                }

                $data = $data + $item_row;
            }

            array_push($rs_row, $cart_id);
//            $data['cart_id'] = $cart_id;
        }
        if(check_rs(false,$rs_row)){
            $msg = "添加失败";
            $status = 250;
        }else{
            $msg = "添加成功";
            $status = 200;
        }



        $this->render('default', $data, $msg, $status);
    }

    /**
     * 商品弹窗页面
     * @throws Exception
     */
    public function productList(){
        $this->render('default');
    }

    /**
     * 商品请求接口
     * @throws Exception
     */
    public function productLists(){

        $data = array();
        $page = i('page');
        $column_row = array();

        //商品分类
        if ($category_id = i('category_id', 0))
        {
        }

        if ($store_id = i('store_id'))
        {
        }

        if ($brand_id = i('brand_id', 0))
        {
        }


        //进入商品分类页面
        if (true || $column_row)
        {

            $show_type = Base_ConfigModel::getProductShowType();
            $column = array();
            $column["product_verify_id"] =  StateCode::PRODUCT_VERIFY_PASSED;
            $column["product_state_id"] =  StateCode::PRODUCT_STATE_NORMAL;

            $coordinate = r('coordinate');
            if($coordinate){
                $lng = $coordinate['lng'];
                $lat = $coordinate['lat'];
                $column["lng"] =  $lng;
                $column["lat"] =   $lat;
            }

            $this->productBaseModel ->setColumns($column);
            $data = $this->productBaseModel->getSearchProduct($store_id, $show_type);



            $data['show_type'] = $show_type;

            //基于分类读取辅助属性， 如果没有分类，则搜索分类关键字的第一个分类作为category_id
            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
            $data['assist'] = $Base_ProductCategoryModel->getAssistByCategoryId($category_id, $store_id);










        }
        else
        {
            $this->setMet('category');
        }

        //增加热卖商品

        $column_row = array();
        $column_row['category_id']  = $category_id;
        $column_row['product_type'] = StateCode::PRODUCT_TYPE_GENERAL;
        $column_row['product_state_id'] ="1001";
        $column_row['product_verify_id'] = StateCode::PRODUCT_VERIFY_PASSED; //前台展示的商品必须是审核通过的
        //城市分站


        $column_row['store_is_open'] = "1";

        //查询使否申报的数据
        $declareProductModel = User_DeclareProductModel::getInstance();
        $user_id = Zero_Perm::getUserId();
        $declare_data = $declareProductModel->getLists(['user_id'=>$user_id]);
        $product_ids = array_column($declare_data['items'],'item_id');
        foreach ($data['items'] as $key => $value) {
            if(in_array($value['item_id'],$product_ids)){
                $data['items'][$key]['declare_status'] = 1;
            }else{
                $data['items'][$key]['declare_status'] = 0;
            }
            $data['items'][$key]['activity']=Product_BaseModel::getInstance()->getProductItemOne($value['item_id']);
            //计算利润率
            $product_retail_min_rate = sprintf('%.2f',(intval($value['product_min_retail_price']) / $value['product_unit_price'] - 1)*100);
            $product_retail_max_rate = sprintf('%.2f',(intval($value['product_max_retail_price']) / $value['product_unit_price'] - 1)*100);
            $data['items'][$key]['rate'] = $product_retail_min_rate."% ~ ".$product_retail_max_rate."%";
        }

        if($data['total'] > 0){
            $data['page'] =  $this->page($data['total'],$page);
            $data['html'] = $this->getProductHtml($data);
        }else{
            $data['page'] = '';
        }


        $this->render('default', $data);
    }


    public function getProductHtml($data){
        $str = '';
        foreach($data['items'] as $item){
            $str .= '<li class="goods_item">';
            $str .= ' <div class="goods_wrap">';
            $str .= '     <div class="p-img"> ';
            $str .= '     <a  class="item_link"  href="#">';
            $str .= '<img class="img-responsive" width="268" height="268" src="'.$item['product_image']. '"/>';
            $str .= '  </a></div>';
            $str .= ' <div class="p-name">' .$item['product_name'].'</div>';
            $str .= ' <div class="store-item"> ';
            $str .= $item['store_name'];
            $str .="</div>";
            $str .= '  <div class="p-price">';
            $str .= ' <span class="now_price"><i>¥</i><span>';
            $str .= $item['product_unit_price'];
            $str .= '</span></span>';
            
                $str .= '<span  class="cart">
<label for="checkbox'.$item['item_id'].'">选择</label>
<input onchange="productCheckbox(this,'.$item['item_id'].',\''.$item['product_name'].'\')" type="checkbox" id="checkbox'.$item['item_id'].'"></span>';
            


            $str .= "</div></div> </li>";
        }


        return $str;



    }

    public function  page($total,$page){
        $pages = array();
        $show = 10;

        if ($total <= $show) {
            for ($i = 1; $i <= $total; $i++) {
                $pages[] = $i;
            }
        } else {
            $numAdjacents = (int) floor(($show - 3) / 2);
            if ($page + $numAdjacents > $total) {
                $slidingStart = $total - $show + 2;
            } else {
                $slidingStart = $page - $numAdjacents;
            }
            if ($slidingStart < 2) $slidingStart = 2;
            $slidingEnd = $slidingStart + $show - 3;
            if ($slidingEnd >= $total) $slidingEnd = $total - 1;
            // Build the list of pages.
            $pages[] = 1;
            if ($slidingStart > 2) {
                $pages[] = '...';
            }
            for ($i = $slidingStart; $i <= $slidingEnd; $i++) {
                $pages[] = $i;
            }
            if ($slidingEnd < $total - 1) {
                $pages[] = '...';
            }
            $pages[] = $total;
        }

        $html = '';

        if($page >  1)
        {
            //$html .= '<li><a href="' . url($ctl, $met, $mdu, 'page=1', $tmp).'">1</a></li><li><a href="'. url($ctl, $met, $mdu, 'page=' . ($page - 1), $tmp) . '">«</a></li>';
        }

        foreach ($pages as $i)
        {
            if($i==$page)
            {
                $html .= '<li class="active" onclick="pageClick('.$i.')"><a href="#" >'. $i . '</a></li>';
            }
            else
            {
                $html .= '<li><a href="#"   onclick="pageClick('.$i.')">'. $i . '</a></li>';
            }

        }

        if($page < $total)
        {
            //$html .= '<li><a href="' . url($ctl, $met, $mdu, 'page=' . ($page + 1), $tmp) . '">»</a></li><li><a href="' . url($ctl, $met, $mdu, 'page=' . $total, $tmp) . '" class="last" >...' . $total . '</a></li>';
        }

        if($total > $show)
        {
//            $html .= ' <li><a href="#" ><input type="text" size="3"  onkeydown="if(event.keyCode==13) {self.window.location=\'?page=\'+this.value+\'&' . http_build_query($tmp) . '\'; return false;}" ></a></li>';
        }

        $html = '<ul class="pagination">' . $html . '</ul>';
        return $html;
    }
    /**
     * 申报详情
     * @throws Exception
     */
    public function declareList(){
        $declare_id = i('declare_id');
        $declareModel = User_DeclareModel::getInstance();
        $declareProductModel = User_DeclareProductModel::getInstance();
        $declare = $declareModel->findOne(['id'=>$declare_id]);
        $declare['address_info'] = $declare['province_name'].'/'.$declare['city_name'].'/'.$declare['county_name'];
        $data['declare'] = $declare;
        $product_data = $declareProductModel->getLists(['declare_id'=>$declare_id]);
        $data['declare_product']  = $product_data['items'];
        $this->render('default',$data);
    }
}

?>
