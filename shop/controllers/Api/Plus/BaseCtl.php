<?php if (!defined('ROOT_PATH')) exit('No Permission');
/*
 * plus会员接口
 */
class Api_Plus_BaseCtl extends Api_Controller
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


    /*
     * 图片详情
     */
    public function detail(){
        $Plus_CardModel = new Plus_CardModel();

        $where = [];
        $where["card_type:IN"] = array(1,2,3);
        $list =  $Plus_CardModel -> find($where);

        $mothcost = [];
        $reasoncost = [];
        $yearcost = [];

        foreach($list as $k=>$v){
            if($v["card_type"] == 1){
                $mothcost["card_name"] = $v["card_name"];
                $mothcost["card_price"] = $v["card_price"];
                $mothcost["card_subtitle"] = $v["card_subtitle"];
            }
            if($v["card_type"] == 2){
                $reasoncost["card_name"] = $v["card_name"];
                $reasoncost["card_price"] = $v["card_price"];
                $reasoncost["card_subtitle"] = $v["card_subtitle"];
            }
            if($v["card_type"] == 3){
                $yearcost["card_name"] = $v["card_name"];
                $yearcost["card_price"] = $v["card_price"];
                $yearcost["card_subtitle"] = $v["card_subtitle"];
            }
        }

        $data = [];
        $data["mothcost"] = $mothcost ;
        $data["reasoncost"] = $reasoncost ;
        $data["yearcost"] = $yearcost ;
        $msg = "Plus卡详情";
        $status = 200;
        $this->render('default', $data, $msg, $status);

    }
    /*
     * 保存平台设置的会员卡信息
     */
    public function  save(){
        $mothcash = i("mothcash");
        $resoncash = i("resoncash");
        $yearcash = i("yearcash");



        if($mothcash >=0){

        }else{
            $data = [];
            $msg = "请输入整数";
            $status = 250;
            $this->render('default', $data, $msg, $status);
            return true ;
        }
        if($resoncash >=0){

        }else{
            $data = [];
            $msg = "请输入整数";
            $status = 250;
            $this->render('default', $data, $msg, $status);
            return true ;
        }
        if($yearcash >=0){

        }else{
            $data = [];
            $msg = "请输入整数";
            $status = 250;
            $this->render('default', $data, $msg, $status);
            return true ;
        }


        $Plus_CardModel = new Plus_CardModel();
        $where = [];
        $where["card_type"] =1 ;
        $info = $Plus_CardModel ->findOne($where);
        if($info){
           $fildrow = array();
           $fildrow["card_price"] = $mothcash;
           $Plus_CardModel ->edit( $info["id"], $fildrow);
        }else if($mothcash >=0){
            $firow = array();
            $firow["card_name"] = "月卡";
            $firow["card_subtitle"] = "月卡";
            $firow["card_type"] = "1";
            $firow["card_price"] = $mothcash;
            $firow["card_note"] = "月卡";
            $firow["card_time"] = date("Y-m-d H:i:s");
            $firow["status"] = "1";
            $Plus_CardModel ->add( $firow);
        }



        $where = [];
        $where["card_type"] =2 ;
        $info = $Plus_CardModel ->findOne($where);
        if($info){
            $fildrow = array();
            $fildrow["card_price"] = $resoncash;
            $Plus_CardModel ->edit( $info["id"], $fildrow);
        }else if($resoncash >=0){
            $firow = array();
            $firow["card_name"] = "季卡";
            $firow["card_subtitle"] = "季卡";
            $firow["card_type"] = "2";
            $firow["card_price"] = $resoncash;
            $firow["card_note"] = "月卡";
            $firow["card_time"] = date("Y-m-d H:i:s");
            $firow["status"] = "1";
            $Plus_CardModel ->add( $firow);
        }

        $where = [];
        $where["card_type"] =3 ;
        $info = $Plus_CardModel ->findOne($where);
        if($info){
            $fildrow = array();
            $fildrow["card_price"] = $yearcash;
            $Plus_CardModel ->edit( $info["id"], $fildrow);
        }else if($yearcash >=0){
            $firow = array();
            $firow["card_name"] = "年卡";
            $firow["card_subtitle"] = "年卡";
            $firow["card_type"] = "3";
            $firow["card_price"] = $yearcash;
            $firow["card_note"] = "年卡";
            $firow["card_time"] = date("Y-m-d H:i:s");
            $firow["status"] = "1";
            $Plus_CardModel ->add( $firow);
        }

        $data = [];
        $msg = "success";
        $status = 200;
        $this->render('default', $data, $msg, $status);
        


    }

    /**
     * 会员卡列表数据
     *
     * @access public
     */

    public function recordLists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $Plus_UserCardModel= Plus_UserCardModel::getInstance();
        $Plus_CartModel=new Plus_CardModel();
        $column_row = array();


        if ($card_name = s('card_name'))
        {
            $column_row['card_name:LIKE'] =  '%' . $card_name . '%';
        }

        if ($id = s('id'))
        {
            $column_row['id:LIKE'] = '%'. $id.'%';
        }


        if( $user_account = s('user_account') ){


            $user = User_BaseModel::getInstance()->find(['user_account:LIKE'=>'%' . $user_account . '%']);

            $column_row['user_id'] = array_column($user,'user_id');
        }


        if( $status = s('status') ){
            $column_row['status'] = $status;

        }


        if($start_datetime = s('start_datetime')){
            $column_row['pay_time:>='] = strtotime($start_datetime);
        }

        if($end_datetime = s('end_datetime')){
            $column_row['pay_time:<='] = strtotime($end_datetime);
        }

        $data = $Plus_UserCardModel->getLists($column_row, $sort, $page, $rows);
        foreach ($data['items']as $key=>$val )
        {
            $plus_user=$Plus_CartModel->getOne($val['card_id']);
            $data['items'][$key]['card_name']=$plus_user['card_name'];
            $data['items'][$key]['card_duration']=$plus_user['card_duration'];
            $user_base=User_BaseModel::getInstance()->getOne($val['user_id']);
            $data['items'][$key]['user_account']=$user_base['user_account'];
        }
        $this->render('default', $data);
    }
    /**
     * 用户购买会员卡历史记录列表数据
     *
     * @access public
     */

    public function historyLists()
    {

        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $Plus_UserCardRecordModel= Plus_UserCardRecordModel::getInstance();
        $Plus_CartModel=new Plus_CardModel();
        $column_row = array();

        if ($user_id = s('user_id'))
        {
            $column_row['user_id'] =  $user_id ;
        }

        $data = $Plus_UserCardRecordModel->getLists($column_row, $sort, $page, $rows);
        foreach ($data['items']as $key=>$val )
        {
            $plus_user=$Plus_CartModel->getOne($val['card_id']);
            $data['items'][$key]['card_name']=$plus_user['card_name'];
            $data['items'][$key]['card_duration']=$plus_user['card_duration'];
            $user_base=User_BaseModel::getInstance()->getOne($val['user_id']);
            $data['items'][$key]['user_account']=$user_base['user_account'];
        }
        $this->render('default', $data);
    }


    /*
     * 店铺列表
     */
    public function  storeList(){
        $Store_BaseModel = new Store_BaseModel();
        $where = [];
        $where["store_is_open"]  = 1;
        $where["store_type"]  = "1001";
        $list = $Store_BaseModel ->find($where);
        $data = [];
        $data["list"] = $list ;
        $this->render('default', $data);

    }
    /*
     * plus会员设置情况
     */

    public function  plusSetInfos(){

        $platFreeVoucherNum = 0 ;
        $platDiscountVoucherNum = 0 ;
        $platFreeVoucherList = [];
        $platDiscountVoucherList = [] ;
        $soreVoucherList = [] ;


        $Store_BaseModel = new Store_BaseModel();
        $where = [];
        $where["store_is_open"]  = 1;
        $where["store_type"]  = "1001";
        $list = $Store_BaseModel ->find($where);
        $storeList = [] ;
        foreach($list as $k=>$v){
             $item = [];
             $item["store_id"] = $v["store_id"];
             $item["store_name"] = $v["store_name"];
             $storeList[] = $item ;
        }

        $Plus_PlatsetModel = new Plus_PlatsetModel();
        $Plus_ConponItemModel = new Plus_ConponItemModel();
        $editplusid = 1 ;

        $where = [] ;
        $where["id"] =  $editplusid ;
        $plussetInfo =  $Plus_PlatsetModel ->findOne($where);
        if($plussetInfo){
            $config = $plussetInfo["config"];
            $soreVoucherList = $config["soreVoucherList"] ;
        }else{
            // plus的设置信息表
            $config = [];
            $config["platFreeVoucherNum"] = 0 ;
            $config["platDiscountVoucherNum"] = 0 ;
            $config["platFreeVoucherList"] = [] ;
            $config["platDiscountVoucherList"] = [] ;
            $config["soreVoucherList"] = [] ;
            $row = array();
            $row["id"] = $editplusid  ;
            $row["config"] = $config ;
            $row["uptime_time"] = date("Y-m-d H:i:s") ;
            $row["create_time"] = date("Y-m-d H:i:s") ;
            $row["note"] = "plus会员设置" ;
            $Plus_PlatsetModel ->add( $row);
        }

        $where = array();

        $list = $Plus_ConponItemModel -> find($where);
        foreach($list as $key=>$val){


            $type = $val["type"] ;
            if($type == 1){
                $item = [] ;
                $item["id"] = $val["id"] ;
                $item["title"] = "无门槛优惠券" ;
                $item["subtitle"] = "无门槛优惠券" ;
                $item["price"] = $val["amount"] ;
                $item["act"] = "1" ;
                $item["limitmax"] =  $val["costrule"]  ;
                $item["type"] = $val["type"] ;
                $item["store_id"] = $val["store_id"] ;
                $platFreeVoucherList[] =  $item ;
            }
            if($type == 2){
                $item = [] ;
                $item["id"] = $val["id"] ;
                $item["title"] = "满减优惠券" ;
                $item["subtitle"] = "满减优惠券" ;
                $item["price"] = $val["amount"] ;
                $item["act"] = "1" ;
                $item["limitmax"] =  $val["costrule"]  ;
                $item["type"] = $val["type"] ;
                $item["store_id"] = $val["store_id"] ;
                $platDiscountVoucherList[] =  $item ;
            }
            if($type == 3){
                $item = [] ;
                $item["id"] = $val["id"] ;
                $item["title"] = "满减优惠券" ;
                $item["subtitle"] = "满减优惠券" ;
                $item["price"] = $val["amount"] ;
                $item["act"] = "1" ;
                $item["limitmax"] =  $val["costrule"]  ;
                $item["type"] = $val["type"] ;
                $item["store_id"] = $val["store_id"] ;
                $voucherlist[$item["store_id"]][] =  $item ;
            }

        }
        // 店铺优惠券信息
        foreach($soreVoucherList as $k=>$v){
            $store_id = $v["store_id"];
            $soreVoucherList[$k]["voucherlist"] = $voucherlist[$store_id] ;
            $soreVoucherList[$k]["vouchernum"] = count($soreVoucherList[$k]["voucherlist"]);

        }

        $platFreeVoucherNum = count($platFreeVoucherList);
        $platDiscountVoucherNum = count($platDiscountVoucherList);

        //跟新一下plus会员设置信息



        $data = [];
        $data["storeList"] = $storeList ;
        $data["platFreeVoucherNum"] = $platFreeVoucherNum ;
        $data["platDiscountVoucherNum"] = $platDiscountVoucherNum ;
        $data["platFreeVoucherList"] = $platFreeVoucherList ;
        $data["platDiscountVoucherList"] = $platDiscountVoucherList ;
        $data["soreVoucherList"] = $soreVoucherList ;


        $config = [];
        $config["platFreeVoucherNum"] = $platFreeVoucherNum ;
        $config["platDiscountVoucherNum"] = $platDiscountVoucherNum ;
        $config["platFreeVoucherList"] = $platFreeVoucherList ;
        $config["platDiscountVoucherList"] = $platDiscountVoucherList ;
        $config["soreVoucherList"] = $soreVoucherList ;
        $row = array();
        $row["config"] = $config ;
        $row["uptime_time"] = date("Y-m-d H:i:s") ;
        $Plus_PlatsetModel ->edit($editplusid,$row);



        $this->render('default', $data);
    }
    /*
     * 设置plug会员设置情况
     */
    public function  plusSetSave(){
        $platFreeVoucherNum = s("platFreeVoucherNum");
        $platDiscountVoucherNum = s("platDiscountVoucherNum");
        $platFreeVoucherList = r("platFreeVoucherList");
        $platDiscountVoucherList = r("platDiscountVoucherList");
        $soreVoucherList = r("soreVoucherList");

        $Plus_PlatsetModel = new Plus_PlatsetModel();
        $Plus_ConponItemModel = new Plus_ConponItemModel();
        $editplusid = 1 ;
        $where = [];
        $where["id"] =  $editplusid  ;
        $plussetInfo = $Plus_PlatsetModel ->findOne($where);
        if($plussetInfo){
            // plus的设置信息表
            $config = [];
            $config["platFreeVoucherNum"] = $platFreeVoucherNum ;
            $config["platDiscountVoucherNum"] = $platDiscountVoucherNum ;
            $config["platFreeVoucherList"] = $platFreeVoucherList ;
            $config["platDiscountVoucherList"] = $platDiscountVoucherList ;
            $config["soreVoucherList"] = $soreVoucherList ;
            $row = array();
            $row["config"] = $config ;
            $row["uptime_time"] = date("Y-m-d H:i:s") ;
            $Plus_PlatsetModel ->edit($editplusid,$row);

        }else{
            // plus的设置信息表
            $config = [];
            $config["platFreeVoucherNum"] = $platFreeVoucherNum ;
            $config["platDiscountVoucherNum"] = $platDiscountVoucherNum ;
            $config["platFreeVoucherList"] = $platFreeVoucherList ;
            $config["platDiscountVoucherList"] = $platDiscountVoucherList ;
            $config["soreVoucherList"] = $soreVoucherList ;

            $row = array();
            $row["id"] = $editplusid  ;
            $row["config"] = $config ;
            $row["uptime_time"] = date("Y-m-d H:i:s") ;
            $row["create_time"] = date("Y-m-d H:i:s") ;
            $row["note"] = "plus会员设置" ;
            $Plus_PlatsetModel ->add( $row);
        }

        // 当前现有的优惠券信息
        $curVoucherIDs = [];

        // 平台无门槛优惠券
        foreach ($platFreeVoucherList as $key=>$val){

            $row = [] ;
            $row["type"] = 1 ;
            $row["store_id"] = 0 ;
            $row["amount"] = $val["price"] ;
            $row["costrule"] = 0 ;
            $row["freeprice"] = $val["price"]  ;
            $row["create_time"] = date("Y-m-d H:i:s")  ;
            $row["note"] = $val["title"]  ;

            $id = $val["id"];
            if($id >0){
                $Plus_ConponItemModel ->edit( $id,$row);
                $curVoucherIDs[] = $id ;
            }else{
                $id = $Plus_ConponItemModel ->add($row);
                $curVoucherIDs[] = $id ;
            }
        }
        // 平台满减优惠券
        foreach ($platDiscountVoucherList as $key=>$val){

            $row = [] ;
            $row["type"] = 2 ;
            $row["store_id"] = 0 ;
            $row["amount"] = $val["price"] ;
            $row["costrule"] = $val["limitmax"]  ;
            $row["freeprice"] = $val["price"]  ;
            $row["create_time"] = date("Y-m-d H:i:s")  ;
            $row["note"] = $val["title"]  ;
            $id = $val["id"];
            if($id >0){
                $Plus_ConponItemModel ->edit( $id,$row);
                $curVoucherIDs[] = $id ;
            }else{
                $id = $Plus_ConponItemModel ->add($row);
                $curVoucherIDs[] = $id ;
            }
        }
        // 店铺满减优惠券
        foreach ($soreVoucherList as $key=>$val){

            $store_id = $val["store_id"] ;
            $vouchernum = $val["vouchernum"] ;
            $voucherlist = $val["voucherlist"] ;
            foreach ($voucherlist as $skey=>$sval){
                $row = [] ;
                $row["type"] = 3 ;
                $row["store_id"] = $store_id  ;
                $row["amount"] = $sval["price"] ;
                $row["costrule"] = $sval["limitmax"]  ;
                $row["freeprice"] = $sval["price"]  ;
                $row["create_time"] = date("Y-m-d H:i:s")  ;
                $row["note"] = $sval["title"]  ;
                $id = $sval["id"];
                if($id >0){
                    $Plus_ConponItemModel ->edit( $id,$row);
                    $curVoucherIDs[] = $id ;
                }else{
                    $id=$Plus_ConponItemModel ->add($row);
                    $curVoucherIDs[] = $id ;
                }
            }

        }

        // 删除无效的产品新消息
        $where = [] ;
        $where["id:NOT IN"] =  $curVoucherIDs ;
        $where["type:IN"] = [1,2] ;
        $listcur = $Plus_ConponItemModel -> find($where);
        if($listcur){
             $delets_ids = array_column($listcur,"id");
             $Plus_ConponItemModel ->remove($delets_ids);
        }


        $data = [];
        $data["listcur"] = $listcur ;

        $this->render('default', $data);
    }

    /*
     * 平添加的商家优惠券
     */
    public function  sconponList(){
        $Plus_PlatsetModel = new Plus_PlatsetModel();
        $Plus_ConponItemModel = new Plus_ConponItemModel();
        $Plus_ConponItemModel = new Plus_ConponItemModel();
        $type = $Plus_ConponItemModel->type;
        $Store_BaseModel = new Store_BaseModel();

        $column_row = [];
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $column_row['type']=3;

        if( $store_name = s('store_name') ){


            $store = Store_BaseModel::getInstance()->find(['store_name:LIKE'=>'%' . $store_name . '%']);

            $column_row['store_id'] = array_column($store,'store_id');
        }
        if($start_datetime = s('start_datetime')){
            $column_row['create_time:>='] =$start_datetime;
        }

        if($end_datetime = s('end_datetime')){
            $column_row['create_time:<='] = $end_datetime;
        }
        $data=$Plus_ConponItemModel ->getLists($column_row, $sort, $page, $rows);

        $store_ids = array_column($data["items"],"store_id") ;

        $where = array();
        $where["store_id"] = $store_ids ;
        $liststore = $Store_BaseModel ->find($where);

        foreach($data["items"] as $key=>$val){
             $type_name = "";
             if(isset($type[$val["type"]])){
                 $type_name = $type[$val["type"]] ;
             }
             $data["items"][$key]["type_name"] = $type_name ;
             $store_name = "";
             if(isset($liststore[$val["store_id"]])){
                 $store_name = $liststore[$val["store_id"]]["store_name"];
             }
             if($val["store_id"] == 0){
                 $store_name = "平台券";
             }
             $data["items"][$key]["store_name"] = $store_name ;

        }

        $this->render('default', $data);
    }
    /*
     * 添加商家的优惠券
     */

    public function  sconponAdd(){
        $Plus_PlatsetModel = new Plus_PlatsetModel();
        $Plus_ConponItemModel = new Plus_ConponItemModel();

        $store_ids = s("store_id");
        $num = s("num");
        $price = s("price");
        $limit = s("limit");
        $store_ids = explode(",",$store_ids);
        $curVoucherIDs = [] ;
        foreach($store_ids as $k=>$v){
            $row = [] ;
            $row["type"] = 3 ;
            $row["store_id"] = $v  ;
            $row["amount"] = $price ;
            $row["costrule"] = $limit  ;
            $row["freeprice"] = $price ;
            $row["create_time"] = date("Y-m-d H:i:s")  ;
            $row["note"] = "商家券"  ;
            // $row['num'] =$num;
            $id=$Plus_ConponItemModel ->add($row);
            $curVoucherIDs[] = $id ;

        }

        $data = [];
        $data["curVoucherIDs"] = $curVoucherIDs ;

        $this->render('default', $data);
    }
    /*
     * 删除商家优惠券
     */
    public function deleStorecon(){
        $Plus_PlatsetModel = new Plus_PlatsetModel();
        $Plus_ConponItemModel = new Plus_ConponItemModel();

        $vounch_id = s("vounch_id");
        $vounch_id = explode(",",$vounch_id);
        $Plus_ConponItemModel ->remove($vounch_id);
        $data = [];
        $this->render('default', $data);
    }
    /*
     * 编辑
     */
    public function editStoreConm(){
        $vouch_id = s("vouch_id");

        $price = s("price");
        $limit = s("limit");
        $vouch_id = explode(",",$vouch_id);

        $Plus_ConponItemModel = new Plus_ConponItemModel();

        $row = [] ;
        $row["amount"] = $price ;
        $row["costrule"] = $limit ;
        $row["freeprice"] = $price ;
        $Plus_ConponItemModel ->edit($vouch_id,$row);

        $data = [];
        $this->render('default', $data);

    }

    //plus商品列表
    public function productLists(){
        $Plus_ProductModel = new Plus_ProductModel();
        $Product_BaseModel = new Product_BaseModel();
        $Store_BaseModel = new Store_BaseModel();
        $column_row = [];
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $data=$Plus_ProductModel ->getLists($column_row, $sort, $page, $rows);
        foreach ($data['items'] as $key => $value) {
            $product_base = $Product_BaseModel->getOne($value['product_id']);
            $store_base = $Store_BaseModel->getOne($value['store_id']);
            $data['items'][$key]['product_name'] = $product_base['product_name'];
            $data['items'][$key]['store_name'] = $store_base['store_name'];
        }
        $this->render('default', $data);
    }

    //设置plus会员活动价
    public function setPrice(){
        
        $Plus_ProductItemModel = new Plus_ProductItemModel();
        $Product_ItemModel = new Product_ItemModel();
        $Product_IndexModel = new Product_IndexModel();
        $Base_ProductCategoryModel = new Base_ProductCategoryModel();
        $id = i('item_id');
        $plus_item_price = s('plus_item_price');
        $row = array();
        $plus_item_row = $Plus_ProductItemModel->getOne($id);
        $item_row = $Product_ItemModel->getOne($plus_item_row['item_id']);
        $index_row = $Product_IndexModel->getOne($item_row['product_id']);
        $category_row = $Base_ProductCategoryModel->getOne($index_row['category_id']);
        $category_commission_rate = $category_row['category_commission_rate'];
        $commission_price = $item_row['item_unit_price']*($category_commission_rate/100);
        $plus_start_price = $item_row['item_unit_price']-$commission_price;
        if($plus_item_price>=$plus_start_price&&$plus_item_price<=$item_row['item_unit_price']){
            $row['plus_item_price'] = $plus_item_price;
        }else{
            throw new Exception(__('此plus商品价格必须在'.$plus_start_price.'~'.$item_row['item_unit_price'].'之间'));
        }
        
        $flag = $Plus_ProductItemModel ->edit($id,$row);
        $data = array();
        if($flag){
            $status = 200;
            $msg = '操作成功';
        }else{
            $status = 250;
            $msg = '操作失败';
        }
        $this->render('default', $data,$msg,$status);
    }

    //下架
    public function close(){
        $Plus_ProductModel = new Plus_ProductModel();
        $Plus_ProductItemModel = new Plus_ProductItemModel();
        $id = i('plus_id');
        $plus_product_state_remark = s('plus_product_state_remark');
        $row = array();
        $row['plusy_product_state'] = 2;
        $row['plus_product_state_remark'] = $plus_product_state_remark;
        $flag = $Plus_ProductModel ->edit($id,$row);
        $plus_product_row = $Plus_ProductModel->getOne($id);
        $item_row = $Plus_ProductItemModel->find(array('product_id'=>$plus_product_row['product_id']));
        $item_ids = array_column($item_row, 'id');
        $edit_row['plusy_product_state'] = 2;
        $Plus_ProductItemModel->edit($item_ids,$edit_row);
        $data = array();
        if($flag){
            $status = 200;
            $msg = '操作成功';
        }else{
            $status = 250;
            $msg = '操作失败';
        }
        $this->render('default', $data,$msg,$status);
    }

    //审核
    public function verify(){
        $Plus_ProductModel = new Plus_ProductModel();
        $Plus_ProductItemModel = new Plus_ProductItemModel();
        $id = i('id');
        $verify_id = i('verify_id');
        $row = array();
       
        if($verify_id==1){
            $row['plusy_product_state'] = 1;
        }else{
            $row['plusy_product_state'] = 2;
        }
        $plus_product = $Plus_ProductModel->getOne($id);
        $flag = $Plus_ProductModel ->edit($id,$row);
        $item_row = $Plus_ProductItemModel->find(array('product_id'=>$plus_product['product_id']));
        $item_ids = array_column($item_row, 'id');
        $Plus_ProductItemModel->edit($item_ids,$row);
        $data = array();
        if($flag){
            $status = 200;
            $msg = '操作成功';
        }else{
            $status = 250;
            $msg = '操作失败';
        }
        $this->render('default', $data,$msg,$status);
    }

    public function listItem(){
        $id = i('id');
        $Plus_ProductItemModel = new Plus_ProductItemModel();
        $Plus_ProductModel = new Plus_ProductModel();
        $Product_BaseModel = new Product_BaseModel();
        $Store_BaseModel = new Store_BaseModel();
        $page = i('page', 1);  //当前页码
        $rows = i('rows', 10); //每页记录条数
        $sort = grid_sort();
        $product_row = $Plus_ProductModel->getOne($id);
        $data = $Plus_ProductItemModel->getLists(array('product_id'=>$product_row['product_id']),$sort,$page,$rows);

        foreach ($data['items'] as $key => $value) {
            $product_base = $Product_BaseModel->getOne($value['product_id']);
            $store_base = $Store_BaseModel->getOne($value['store_id']);
            $data['items'][$key]['product_name'] = $product_base['product_name'];
            $data['items'][$key]['store_name'] = $store_base['store_name'];
        }
        $this->render('default', $data);
    }

}
