<?php if (!defined('ROOT_PATH')) exit('No Permission');

/**
 * 产品详情模型
 *
 * @category   Framework
 * @package    Model
 * @author     Javi <i@Javi.me>
 * @copyright  Copyright (c) 2017-04-13, Javi
 * @version    1.0
 * @todo
 */
set_time_limit(0);//不限制程序执行时间
ini_set("memory_limit","1000M");
class Product_JingDongModel extends Zero_Model
{
    public $_cacheName = 'product_jingdong';
    public $_tableName = 'product_jingdong';
    public $_tablePrimaryKey = 'sku_id';
    public $_useCache = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_jingdong_cond' => array(
            'sku_id' => null,
            'name' => null,
            'jd_add_time' => null,
            'state' => null,
            'gross_margin' => null,
            'jdPrice' => null,
            'price' => null,
            'category' => null,
            'automatic_import' => null,
            'platform_state' => null,
            'imagePathOthers' => null
        )
    );

    public $_validateRules = array();

    public $_validateLabels = array();

    //主站 商品上下架状态
    const STATE_PUT = 1;
    const STATE_DOWN = 0;

    //平台 商品上下架状态
    const PLATFORM_STATE_PUT = 1001;
    const PLATFORM_STATE_DOWN = 1002;

    //是否是京东商品
    const JINGDONG_YES = 2;
    const JINGDONG_NO = 1;

    //查询推送信息类型
    const MESSAGE_TYPE_PRODUCT_PRICE = 2;   //商品价格变更消息
    const MESSAGE_TYPE_PRODUCT_STATE = 4;   //商品上下架变更消息


    /**
     * @param string $user User Object
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = CHE;

        $this->_tabelPrefix = TABLE_SHOP_DATA_PREFIX;
        parent::__construct($db_id, $user);
    }

    /**
     * 读取分页列表
     *
     * @param  array $column_row where查询条件
     * @param  array $sort 排序条件order by
     * @param  int $page 当前页码
     * @param  int $rows 每页显示记录数
     * @return array $data 返回的查询内容
     * @access public
     */
    public function getLists($column_row = array(), $sort = array(), $page = 1, $rows = 500)
    {
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        return $data;
    }


    /**
     * 查询商品池编号
     * 查询所有商品池编号，商品池编号将用于获取池内商品编号。
     * @return array
     */
    public function getCommodityPool()
    {
        $pool = array();

        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
        $header = JD::$REQUEST_HEADER;
        $url = JD::ProductUrl('/getPageNum');

        $param = array();
        $param['token'] = $Jingdong_ConfigModel->getAccessToken();
        $responseText = JD::curlMethodResponse($url, $param, $header, true);   // 请求
        $responseData = json_decode($responseText, true);

        //返回成功
        if ($responseData['success']) {
            //name 商品池名称  page_num 商品池编号
            $pool = $responseData['result'];
        }

        return $pool;
    }

    /*获取订单物流信息*/
    public function getOrderInfo($jdorder)
    {
        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
        $header = JD::$REQUEST_HEADER;
        $url = JD::OrderUrl('/selectJdOrder');      //商品价格URL
        $param = array();
        $param['token'] = $Jingdong_ConfigModel->getAccessToken();
        $param['jdOrderId'] = $jdorder;
        $param['queryExts'] = 'jdOrderState';

        $responseText = JD::curlMethodResponse($url, $param, $header, true);   // 请求
        $responseData = json_decode($responseText, true);
        return $responseData;

    }

    /*获取商品价格*/
    public function getPrice($sku)
    {
        $skuIDs = array();                             //商品编码
        $commodityPool = $this->getCommodityPool();           //商品池
        if ($commodityPool) {
            foreach ($sku as $val) {
                $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
                $header = JD::$REQUEST_HEADER;
                $url = JD::PriceUrl('/getSellPrice');      //商品价格URL
                $param = array();
                $param['token'] = $Jingdong_ConfigModel->getAccessToken();
                $param['sku'] = $val;

                $responseText = JD::curlMethodResponse($url, $param, $header, true);   // 请求
                $responseData = json_decode($responseText, true);

                //返回成功
                if ($responseData['success']) {
                    if (empty($responseData['result'])) {
                        $skuIDs[] = array("price" => 0, "skuId" => $val);
                    } else {
                        $skuIDs[] = $responseData['result'][0];
                    }
                }
            }


        }


        //根据请求结果，更新商品数据
        foreach ($skuIDs as $key => $val) {
            if ($val['price']) {
                $goods_base_row['jdPrice'] = $val['jdPrice'];
                $goods_base_row['price'] = $val['price'];
            } else {
                $goods_base_row['platform_state'] = 1002;
                $goods_base_row['state'] = 0;
            }
            $flag = $this->edit($val['skuId'], $goods_base_row);
        }

        return true;

    }


    /*获取商品价格--打印测试专用*/
    public function getPriceTest($sku)
    {


        $skuIDs = array();                             //商品编码
        $commodityPool = $this->getCommodityPool();           //商品池
        if ($commodityPool) {
            foreach ($sku as $val) {
                $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
                $header = JD::$REQUEST_HEADER;
                $url = JD::PriceUrl('/getSellPrice');      //商品价格URL
                $param = array();
                $param['token'] = $Jingdong_ConfigModel->getAccessToken();
                $param['sku'] = $val;

                $responseText = JD::curlMethodResponse($url, $param, $header, true);   // 请求
                $responseData = json_decode($responseText, true);
                var_dump($responseData);
                die;
                //返回成功
                if ($responseData['success']) {
                    if (empty($responseData['result'])) {
                        $skuIDs[] = array("price" => 0, "skuId" => $val);
                    } else {
                        $skuIDs[] = $responseData['result'][0];
                    }
                }
            }


        }


        //根据请求结果，更新商品数据
        foreach ($skuIDs as $key => $val) {
            if ($val['price']) {
                $goods_base_row['jdPrice'] = $val['jdPrice'];
                $goods_base_row['price'] = $val['price'];
            } else {
                $goods_base_row['platform_state'] = 1002;
                $goods_base_row['state'] = 0;
            }
            $flag = $this->edit($val['skuId'], $goods_base_row);
        }

        return true;

    }

    /*获取商品价格--价格变动*/
    public function getPriceChange($datas)
    {

        $flag = array();
        //$sku = array_column($datas,"result");
        $sku = array();//价格sku
        $sku_status = array();//状态sku;
        foreach ($datas as $key => $val) {

            //根据type类型判断
            switch ($val['type']) {
                case 2://价格发生了变动
                    $sku[] = $val['result']['skuId'];
                    break;
                case 4://上下架状态发生了变化
                    $sku_add = array();
                    $sku_add['skuId'] = $val['result']['skuId'];
                    $sku_add['state'] = $val['result']['state'];//状态
                    $sku_status[] = $sku_add;
            }

        }


        //根据请求结果，更新商品数据
        $ProductBaseModel = Product_BaseModel::getInstance();
        //$ProductInfoModel = Product_InfoModel::getInstance();
        $ProductIndexModel = Product_IndexModel::getInstance();
        $ProductItemModel = Product_ItemModel::getInstance();


        //更新商品上下架状态：
        if (!empty($sku_status)) {
            foreach ($sku_status as $key => $val) {
                switch ($val['state']) {
                    case 1:
                        $pub_data['product_state_id'] = 1001;
                        break;
                    case 0:
                        $pub_data['product_state_id'] = 1002;
                        break;
                }
                //更新base表

                $flag = $ProductBaseModel->editCond(array('sku_ids' => $val['skuId']), $pub_data);


                //获取product_id
                $productInfos = $ProductBaseModel->findOne(array('sku_ids' => $val['skuId']));

                $product_id = $productInfos['product_id'];
                //更新index表

                $flag = $ProductIndexModel->edit($product_id, $pub_data);

            }

        }


        $skuIDs = array();                             //商品编码
        $commodityPool = $this->getCommodityPool();           //商品池
        if ($commodityPool) {
            foreach ($sku as $val) {
                $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
                $header = JD::$REQUEST_HEADER;
                $url = JD::PriceUrl('/getSellPrice');      //商品价格URL
                $param = array();
                $param['token'] = $Jingdong_ConfigModel->getAccessToken();
                $param['sku'] = $val;

                $responseText = JD::curlMethodResponse($url, $param, $header, true);   // 请求
                $responseData = json_decode($responseText, true);

                //返回成功
                if ($responseData['success']) {
                    if (empty($responseData['result'])) {

                        $skuIDs[] = array("price" => 0, "skuId" => $val);
                    } else {

                        $skuIDs[] = $responseData['result'][0];
                    }
                }
            }


        }


        $addSku = array();

        foreach ($skuIDs as $key => $val) {
            if ($val['price']) {
                $goods_base_row['jdPrice'] = $val['jdPrice'];
                $goods_base_row['price'] = $val['price'];

                //判断，如果新的price 大于旧的price, 下架，并修改价格，重新计算平台指导价--出售价---批发价；
                /**----------获取旧的价格----*/
                //$res = $this->getOne($val['skuId']);
                       $baseData['product_state_id'] = 1002;
                        //重新计算价格；
                        // $newData = $this->count_jd_price_repeat($val);
                        //更新base表
//                        $baseData['plantform_store_price'] = $newData['plantform_store_price'];
//                        $baseData['plantform_guide_price'] = $newData['plantform_guide_price'];
//                        $baseData['product_unit_price'] = $newData['plantform_guide_price'];
                        $baseData['product_market_price'] = $val['jdPrice'];


                        //核查是否有店铺导入过该商品；如果有，则执行更新和下架
                        $check_store_goods = $ProductBaseModel->find(array('sku_ids' => $val['skuId']));

                        if (!empty($check_store_goods)) {

                            //更新base表
                            $flag = $ProductBaseModel->editCond(array('sku_ids' => $val['skuId']), $baseData);

                            if ($flag == false) {
                                $flaga['base'][] = $val['skuId'];
                            }

                            //获取product_id
                            $productInfos = $ProductBaseModel->findOne(array('sku_ids' => $val['skuId']));

                            $product_id = $productInfos['product_id'];
                            //更新index表

                            //$indexData['product_unit_price'] = $newData['plantform_guide_price'];
                            $indexData['product_state_id'] = 1002;
                            $flag = $ProductIndexModel->edit($product_id, $indexData);

                            if ($flag == false) {
                                $flaga['index'][] = $val['skuId'];
                            }

                            //更新item表
                            //$itemData['item_unit_price'] = $newData['plantform_guide_price'];
                            $itemData['item_market_price'] = $val['jdPrice'];
                            $itemData['item_enable'] = 1002;
                            $flag = $ProductItemModel->editCond(array('product_id' => $product_id), $itemData);

                            if ($flag == false) {
                                $flaga['item'][] = $val['skuId'];
                            }


                            // 通知管理员 京东商品价格变动，下架提醒 系统消息
                            $admin_id = 10001 ;
                            $message_content = "下架提醒：京东商品价格变动,下架，SKUID:".$val['skuId'];
                            User_MessageModel::getInstance()->noticeMsg($admin_id,0, $message_content);



                        }



                    //判断，如果新的price 小于旧的price, 只修改协议价格






            } else {
                $goods_base_row['platform_state'] = 1002;
                $goods_base_row['state'] = 0;
            }

            //判断是编辑还是更新
            $resut_jd_vop = $this->getOne($val['skuId']);
            if ($resut_jd_vop) {
                $flag = $this->edit($val['skuId'], $goods_base_row);

                if ($flag == false) {
                    $flaga['jdedit'][] = $val['skuId'];
                }


            } else {
                $addSku['skuIds'][] = $val['skuId'];
            }

        }
        $addSku[] = $addSku;
        if (count($addSku) != 0) {
            $flags = $this->operSkuDataDepositDatabase($addSku);
        }

        Zero_Log::log(json_encode($flaga), '9-11', Zero_Log::INFO);

        return true;

    }


    public function delJdmessage($datas)
    {
        $flag = array();
        $sku = array();

        foreach ($datas as $key => $val) {
            $sku[] = $val['id'];
        }

        foreach ($sku as $val) {
            $flag[] = JD::messageDel($val);//删除消息
        }

        return $flag;
    }

    public function count_jd_price_repeat($val)
    {
        $newData = array();
        $guide_price = Base_ConfigModel::getConfig('site_plantform_guide_price');
        $store_price = Base_ConfigModel::getConfig('site_plantform_store_price');
        $service_charge = Base_ConfigModel::getConfig('site_jd_service_charge');

        $plantform_store_price = (float)$val['price'] + ((float)$val['jdPrice'] - (float)$val['price']) * $store_price / 100;//平台给店铺的价格

        $plantform_guide_price = (float)$val['price'] + ((float)$val['jdPrice'] - (float)$val['price']) * $guide_price / 100;//平台指导价


        $newData['plantform_store_price'] = $plantform_store_price;
        $newData['plantform_guide_price'] = $plantform_guide_price;
        return $newData;
    }

    /**
     * 查询商品池下的商品列表。
     * 每次查询只能查询单个商品池下的商品
     * 默认返回全部的
     */
    public function getSkuByPage($page=0)
    {
        
        $skuIDs = array();                             //商品编码
        $commodityPool = $this->getCommodityPool();           //商品池

        $pullData = array();
        $pullData["edit"] = array() ;
        $pullData["add"] = array() ;

        $pullData["editsuccess"] = array() ;
        $pullData["addsuccess"] = array() ;

     
        if ($commodityPool) {
            $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
            $header = JD::$REQUEST_HEADER;
            $url = JD::ProductUrl('/getSkuByPage');
            $param = array();
            $param['token'] = $Jingdong_ConfigModel->getAccessToken();
        
            
            $pageNo = 1 ; // 页数
            $val = $commodityPool[$page];
            $key = 0 ;
            $param['pageNum'] = $val['page_num'];                          //商品池编码
            $param['pageNo'] = $pageNo ;    
            $responseText = JD::curlMethodResponse($url, $param, $header, true);   // 请求
            $responseData = json_decode($responseText, true);

                //返回成功
            if ($responseData['success']) {
                $skuIDs_list = $responseData['result']["skuIds"];
                foreach( $skuIDs_list as $k=>$v){
                   $skuIDs[$v] = $v ;
                }
                // 商品池商品的总页数
                $pageCount = $responseData['result']["pageCount"];
                if($pageCount >$pageNo){
                    // 查询下一页面
                    for($index = 2 ; $index <=$pageCount ; $index++){
                        $pageNo = $index ; // 页数
                        $val = $commodityPool[$page];
                        $key = 0 ;
                        $param['pageNum'] = $val['page_num'];                          //商品池编码
                        $param['pageNo'] = $pageNo ;    
                        $responseText = JD::curlMethodResponse($url, $param, $header, true);   // 请求
                        $responseData = json_decode($responseText, true);
                        if($responseData['success']){
                                    $skuIDs_list = $responseData['result']["skuIds"];
                                    foreach( $skuIDs_list as $k=>$v){
                                       $skuIDs[$v] = $v ;
                                    }
                        }
                    
                    }

                }

            }
        }
        
    
        //写入商品
       $pullData = $this->operSkuDataDepositDatabase($skuIDs);

        if ($pullData['edit']) {
            Zero_Log::log(json_encode($pullData['edit']), 'JD_SKU_EDIT_ERROR', Zero_Log::INFO);
        }

        if ($pullData['add']) {
            Zero_Log::log(json_encode($pullData['edit']), 'JD_SKU_ADD_ERROR', Zero_Log::INFO);
        }

        return $pullData;
    }


    /**
     * 将获取的商品sku 查询出详细信息存入本地平台商品池
     * @param array $skuIDs
     */
    public function operSkuDataDepositDatabase($skuIDs = array())
    {
        $flag = false;
        $time = time();
        $_thisDate = date('Y-m-d H:i:s', $time);
        $imgDomainName = 'https://img20.360buyimg.com/vc/';

        $error_add_skuids = array();
        $error_edit_skuids = array();

        $editsuccess = array(); // 编辑成功的
        $addsuccess = array(); // 添加成功的


       


        if ($skuIDs) {
            $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
            $Base_ProductBrandModel = Base_ProductBrandModel::getInstance();
            $header = JD::$REQUEST_HEADER;
            $detailUrl = JD::ProductUrl('/getDetail');      //商品详情URL
            $checkUrl = JD::ProductUrl('/getDetail');      //验证商品可售性URL
            $PriceUrl = JD::PriceUrl('/getSellPrice');      //商品价格URL
            $skuDetail = array();
            $token = $Jingdong_ConfigModel->getAccessToken();
            

            if ($skuIDs) {
                foreach ($skuIDs as $idKey => $idVal) {

                    $param = array();
                    $param['token'] = $token;
                    $param['sku'] = $idVal;
                    $detailText = JD::curlMethodResponse($detailUrl, $param, $header, true);
                    $detailData = json_decode($detailText, true);


                    if ($detailData['success']) {
                        $result = $detailData['result'];
                        //分类插入
                        $category = explode(';', $result['category']);
                        $category_one = $category[0];
                        $category_two = $category[1];
                        $category_three = $category[2];
                        if ($category) {
                            $this->insertCategory($category_one);
                            $this->insertCategory($category_two);
                            $this->insertCategory($category_three);
                        }

                      
                        //品牌插入
                        $brand_id = '';
                        if ($result['brandName']) {


                            $brand_row = array();
                            $brand_row['brand_name'] = $result['brandName'];
                            $exis_brand = $Base_ProductBrandModel->findOne($brand_row);
                            $brand_id = $exis_brand['brand_id'];
                            if (!$exis_brand) {
                                $add_brand_row = array();
                                $add_brand_row['brand_name'] = $result['brandName'];
                                $add_brand_row['brand_name_pinyin'] = Text_Pinyin::pinyin($result['brandName']);
                                $add_brand_row['brand_initial'] = $add_brand_row['brand_name_pinyin'][0];
                                $add_brand_row['brand_desc'] = $result['brandName'];
                                $add_brand_row['category_id'] = $category_one;
                                $add_brand_row['brand_show_type'] = 2;
                                $add_brand_row['brand_is_jd'] = 2;
                                $brand_id = $Base_ProductBrandModel->add($add_brand_row, true);
                            }
                        }

                        //商品插入
                        $isSkuData = $this->getOne($result['sku']);
                        $goods_base_row = array();
                        $goods_base_row['sku_id'] = $result['sku'];
                        $goods_base_row['name'] = $result['name'];
                        $goods_base_row['state'] = $result['state'];
                        $goods_base_row['imagePath'] = $imgDomainName . $result['imagePath'];

                        /*插入商品的多个主图*/
                        $goods_base_row['imagePathOthers'] = $this->get_jd_pic($result['sku']);
                     
                        $goods_base_row['category'] = $result['category'];
                        $goods_base_row['weight'] = $result['weight'];
                        $goods_base_row['saleUnit'] = $result['saleUnit'];
                        $goods_base_row['productArea'] = $result['productArea'];
                        $goods_base_row['brandName'] = $result['brandName'];
                        $goods_base_row['Brand'] = is_null($result['Brand']) ? '' : $result['Brand'];
                        $goods_base_row['upc'] = $result['upc'];
                        $goods_base_row['introduction'] = $result['introduction'];
                        $goods_base_row['jd_add_time'] = $_thisDate;
                        $goods_base_row['brand_id'] = $brand_id;
                        $goods_base_row['category_id'] = $category_three;

                        //查询商品价格信息
                        $priceParam = array();
                        $priceParam['token'] = $token;
                        $priceParam['sku'] = $idVal;
                        $priceText = JD::curlMethodResponse($PriceUrl, $priceParam, $header, true);

                        $priceData = json_decode($priceText, true);
                        if ($priceData['success']) {
                            $priceResult = $priceData['result'][0];
                            if($priceData['resultMessage'])
                            {
                                $goods_base_row['jdmsg'] = $priceData['resultMessage'];
                            }
                            $jdPrice = $priceResult['jdPrice'];      //销售价
                            $price = $priceResult['price'];        //京东的结算价
                            //毛利率 （商品面价-商品协议价)/商品面价） * 100%   商品协议价（京东的结算价），商品面价（商品在京东上的出售价格）
                            $grossMargin = (($jdPrice - $price) / $jdPrice);
                        }
                        $goods_base_row['jdPrice'] = $jdPrice ? $jdPrice : 0.00;
                        $goods_base_row['price'] = $price ? $price : 0.00;
                        $goods_base_row['gross_margin'] = $grossMargin ? round($grossMargin, 2) : 0.00;  //毛利率
                        

                        if ($isSkuData) {
                            unset($goods_base_row['sku_id']);
                            $flag = $this->edit($result['sku'], $goods_base_row);
                            if (!$flag) {
                                array_push($error_edit_skuids, $result['sku']);
                            }else{
                                array_push($editsuccess, $result['sku']);
                            }
                        } else {
                            
                           
                            $flag = $this->add($goods_base_row);

                            if (!$flag) {
                                array_push($error_add_skuids, $result['sku']);
                            }else{
                                 array_push($addsuccess, $result['sku']);
                            }
                        }
                    }
                }
            }
        }
        //返回插入或更改失败的的sku
        $data['edit'] = $error_edit_skuids;
        $data['add'] = $error_add_skuids;
        $data['editsuccess'] = $editsuccess;
        $data['addsuccess'] = $addsuccess;



        return $data;
    }


    /*获取商品的所有主图*/


    /**
     * 获取分类
     * @param string $cid
     * @return array
     */
    public function getCategory($cid = '')
    {
        $result = array();
        if ($cid) {
            $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
            $categoryUrl = JD::ProductUrl('/getCategory');      //验证商品可售性URL
            $token = $Jingdong_ConfigModel->getAccessToken();
            $header = JD::$REQUEST_HEADER;

            $param = array();
            $param['token'] = $token;
            $param['cid'] = $cid;
            $categoryText = JD::curlMethodResponse($categoryUrl, $param, $header, true);
            $categoryData = json_decode($categoryText, true);
            if ($categoryData['success']) {
                $result = $categoryData['result'];
            }
        }
        return $result;
    }


    /**
     * 插入分类到本地
     * @param string $cid
     * @return bool
     */
    public function insertCategory($cid = '')
    {
        $result = true;
        if ($cid) {
            $categoryData = $this->getCategory($cid);

            $category_id = $categoryData['catId'];                   //分类ID
            $category_level = $categoryData['catClass'];                //等级
            $category_parent_id = $categoryData['parentId'];                //上级ID
            $category_name = $categoryData['name'];                    //名称

            $Base_ProductCategoryModel = Base_ProductCategoryModel::getInstance();
            $Base_ProductCategory = $Base_ProductCategoryModel->getOne($category_id);

            $column_row = array();
            $column_row['category_id'] = $category_id;
            $column_row['category_level'] = $category_level;
            $column_row['category_parent_id'] = $category_parent_id;
            $column_row['category_name'] = $category_name;
            $column_row['category_is_jd'] = 2;

            if ($Base_ProductCategory) {
                unset($column_row['category_id']);
                $Base_ProductCategoryModel->edit($category_id, $column_row);
            } else {
                $Base_ProductCategoryModel->add($column_row);
            }
        }
        return $result;
    }


    /**
     *插入店铺分类
     */
    public function insertStoreCategory($cid = '', $store_id = 0)
    {

        $result = true;
        if ($cid) {
            $categoryData = $this->getCategory($cid);

            $category_id = $categoryData['catId'];                   //分类ID
            $category_level = $categoryData['catClass'];                //等级
            $category_parent_id = $categoryData['parentId'];                //上级ID
            $category_name = $categoryData['name'];                    //名称

            $Store_ProductCategoryModel = Store_ProductCategoryModel::getInstance();

            $edit_conf['store_product_cat_id'] = $category_id;
            $edit_conf['store_id'] = $store_id;

            $Base_ProductCategory = $Store_ProductCategoryModel->findOne($edit_conf);

            $column_row = array();
            $column_row['store_product_cat_id'] = $category_id;
            $column_row['store_product_cat_level'] = $category_level;
            $column_row['parent_id'] = $category_parent_id;
            $column_row['store_product_cat_name'] = $category_name;
            $column_row['category_is_jd'] = 2;
            $column_row['store_id'] = $store_id;


            if ($Base_ProductCategory) {
                unset($column_row['store_product_cat_id']);
                unset($column_row['store_id']);
                $Store_ProductCategoryModel->editCond($edit_conf, $column_row);
            } else {
                $res = $Store_ProductCategoryModel->add($column_row);

            }
        }
        return $result;
    }


    /*导入店铺分类信息*/
    public function ImportStoreCategroy($store_id, $category)
    {

        $category_one = $category[0];
        $category_two = $category[1];
        $category_three = $category[2];
        $flag = array();
        if ($category) {
            $flag[] = $this->insertStoreCategory($category_one, $store_id);
            $flag[] = $this->insertStoreCategory($category_two, $store_id);
            $flag[] = $this->insertStoreCategory($category_three, $store_id);
        }
        foreach ($flag as $val) {
            if ($val == false) {
                return false;
            }
        }
        return true;
    }


    /**
     * 导入分类
     */
    public function ImportCategroy()
    {
        $productData = $this->sqlProductAll();

        if ($productData) {
            foreach ($productData as $key => $val) {
                $category = explode(';', $val['category']);
                $category_one = $category[0];
                $category_two = $category[1];
                $category_three = $category[2];
                if ($category) {
                    $this->insertCategory($category_one);
                    $this->insertCategory($category_two);
                    $this->insertCategory($category_three);
                }
            }
        }
    }

    /**
     * 获取全部
     * @return array
     */
    public function sqlProductAll()
    {
        $Product_JingDongModel = Product_JingDongModel::getInstance();
        $data = array();
        $sql = "SELECT category FROM " . $this->_tableName;
        $data = $Product_JingDongModel->sql->getAll($sql);
        return $data;
    }


    /**
     * 查询商品的可售性 - 总
     */
    public function getAvailableForSale()
    {


    }

    /**
     * 商品上下架状态 - 修改状态
     * @param string $sku_ids 批量查询的话以逗号 ',' 分割
     * @return bool
     */
    public function getAlsoEditState($sku_ids = '', $token = '')
    {

        $rs_row = array();
        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
        $stateUrl = JD::ProductUrl('/skuState');      //
        if (!$token) {
            $token = $Jingdong_ConfigModel->getAccessToken();
        }
        $header = JD::$REQUEST_HEADER;

        $param = array();
        $param['token'] = $token;
        $param['sku'] = $sku_ids;
        $stateText = JD::curlMethodResponse($stateUrl, $param, $header, true);
        $stateData = json_decode($stateText, true);

        if ($stateData['success']) {
            $result = $stateData['result'];
            foreach ($result as $key => $val) {
                if ($val['state'] != 1) {
                    $state_row = array();
                    $state_row['platform_state'] = self::PLATFORM_STATE_DOWN;
                    $state_row['state'] = self::STATE_DOWN;
                    $flag = $this->edit($val['sku'], $state_row);
                    check_rs($flag, $rs_row);
                }
            }
        }
        return is_ok($rs_row) ? true : false;
    }


    /**
     * 商品上下架状态
     * @param string $sku_ids 批量查询的话以逗号 ',' 分割
     * @return bool
     */
    public function getProductState($sku_ids = '', $token = '')
    {

        $rs_row = array();
        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
        $stateUrl = JD::ProductUrl('/skuState');      //
        if (!$token) {
            $token = $Jingdong_ConfigModel->getAccessToken();
        }
        $header = JD::$REQUEST_HEADER;

        $param = array();
        $param['token'] = $token;
        $param['sku'] = $sku_ids;
        $stateText = JD::curlMethodResponse($stateUrl, $param, $header, true);
        $stateData = json_decode($stateText, true);

        if ($stateData['success']) {
            $result = $stateData['result'];
            foreach ($result as $key => $val) {
                if ($val['state'] != 1) {
                    $jd_row = $this->getOne($val['sku']);
                    $state_row = array();
                    $state_row['platform_state'] = self::PLATFORM_STATE_DOWN;
                    $state_row['state']          = self::STATE_DOWN;
                    $flag =  $this->edit($val['sku'], $state_row);
                    check_rs($flag, $rs_row);
//                    check_rs(false, $rs_row);
//                    throw new Zero_Exception_Db(__('商品') . $jd_row['name'] . __('已下架！'));
                }
            }

        }

        return is_ok($rs_row) ? true : false;
    }

    /**
     * 商品可售性查询
     * @param string $sku_ids 批量查询的话以逗号 ',' 分割
     * @param string $token
     * @return array
     */
    public function getProductCheck($sku_ids = '', $token = '')
    {

        $result = array();
        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
        $url = JD::ProductUrl('/check');      //
        if (!$token) {
            $token = $Jingdong_ConfigModel->getAccessToken();
        }
        $header = JD::$REQUEST_HEADER;

        $param = array();
        $param['token'] = $token;
        $param['sku'] = $sku_ids;
        $param['queryExts'] = 'noReasonToReturn;thwa;isSelf;isJDLogistics;taxInfo';
        $text = JD::curlMethodResponse($url, $param, $header, true);
        $data = json_decode($text, true);

        if ($data['success']) {
            $result = $data['result'];
        }

        return $result;
    }

    /**
     * 查询商品区域购买限制
     * @param string $address
     * @param string $sku_ids
     * @param string $token
     * @return array
     */
    public function getProductCheckArea($sku_ids = '', $JDProvinceid = null, $JDCityid = null, $JDCountyid = null, $JDTownid = null, $token = '')
    {
        $result = array();
        if ($sku_ids) {

            $result = array();
            $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
            $url = JD::ProductUrl('/checkAreaLimit');      //
            if (!$token) {
                $token = $Jingdong_ConfigModel->getAccessToken();
            }
            $header = JD::$REQUEST_HEADER;

            $param = array();
            $param['token'] = $token;
            $param['skuIds'] = $sku_ids;
            $param['province '] = $JDProvinceid;
            $param['city '] = $JDCityid;
            $param['county '] = $JDCountyid;
            $param['town '] = $JDTownid;
            $text = JD::curlMethodResponse($url, $param, $header, true);
            $data = json_decode($text, true);

            if ($data['success']) {
                $result = $data['result'];
                $checkAreaRuest = json_decode($result, true);
                foreach ($checkAreaRuest as $key => $val) {    //为ture则受限
                    if ($val['isAreaRestrict']) {
                        $jd_row = $this->getOne($val['skuId']);
                        throw new Zero_Exception_Db('京东商品' . $jd_row['name'] . '配送区域受限，请选择其它！');
                    }
                }
            }

        }
        return $result;
    }


    /**
     * 获取商品运费
     * @param array $JdSkuInfos
     * @param int $paymentType
     * @param null $JDProvinceid
     * @param null $JDCityid
     * @param null $JDCountyid
     * @param null $JDTownid
     */
    public function getProductOrderFreight($JdSkuInfos = array(), $paymentType = 101, $JDProvinceid = null, $JDCityid = null, $JDCountyid = null, $JDTownid = null, $token = '')
    {
        $freight = array();
        $freight['result'] = array();
        $freight['falg'] = false;
        if ($JdSkuInfos) {
            $JdSkuInfoStr = json_encode($JdSkuInfos);  //商品信息
            $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
            if (!$token) {
                $token = $Jingdong_ConfigModel->getAccessToken();
            }
            $url = JD::OrderUrl('/getFreight');
            $header = JD::$REQUEST_HEADER;

            $param = array();
            $param['token'] = $token;
            $param['sku'] = $JdSkuInfoStr;
            $param['province '] = $JDProvinceid;
            $param['city '] = $JDCityid;
            $param['county '] = $JDCountyid;
            $param['town '] = $JDTownid;
            $param['paymentType '] = $paymentType;
            $text = JD::curlMethodResponse($url, $param, $header, true);
            $data = json_decode($text, true);


            if ($data['success']) {
                $freight['falg'] = true;

                $result = $data['result'];
                $freight['result'] = $result;
            }
        }

        return $freight;
    }


    /**
     * 商品库存查询
     * @param array $skuStockInfo
     * @param null $JDProvinceid
     * @param null $JDCityid
     * @param null $JDCountyid
     * @param null $JDTownid
     * @param string $token
     * @return bool
     */
    public function getProductStock($skuStockInfo = array(), $JDProvinceid = null, $JDCityid = null, $JDCountyid = null, $JDTownid = null, $token = '')
    {
        $rs_row = array();
        if ($skuStockInfo) {
            $JdSkuInfoStr = json_encode($skuStockInfo);  //商品信息
            $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
            if (!$token) {
                $token = $Jingdong_ConfigModel->getAccessToken();
            }
            $url = JD::StockUrl('/getNewStockById');
            $header = JD::$REQUEST_HEADER;

            $param = array();
            $param['token'] = $token;
            $param['skuNums'] = $JdSkuInfoStr;
            if (is_null($JDTownid)) {
                $JDTownid = 0;
            }
            $param['area'] = $JDProvinceid . '_' . $JDCityid . '_' . $JDCountyid . '_' . $JDTownid;

            $text = JD::curlMethodResponse($url, $param, $header, true);
            $data = json_decode($text, true);

            if ($data['success']) {
                $result = $data['result'];
                if (!is_array($result)) {
                    $result = json_decode($result, true);
                }
                $stockOkNum = [33, 39, 40];     //有货
                $stockReserveNum = [36];             //预定
                $stockNoNum = [34];             //无货
                $stockNoReserveNum = [99];             //无货开预定

                foreach ($result as $key => $val) {
                    if (!in_array($val['stockStateId'], $stockOkNum)) {
                        $jd_row = $this->getOne($val['skuId']);
                        check_rs(false, $rs_row);
                        throw new Zero_Exception_Db(__('商品') . $jd_row['name'] . __('无货已下架！'));
                    }
                }
            }
        }
        return is_ok($rs_row) ? true : false;
    }


    /**
     * 商品价格变动信息
     */
    public function productMessagePrice()
    {

        $type = self::MESSAGE_TYPE_PRODUCT_PRICE;

        $data = JD::messageGet($type);

        return $data;

    }

    /** 服务单消息
     * @return array
     */
    public function productMessageReturn()
    {

        $type = 110;

        $data = JD::messageGet($type);

        return $data;

    }

    /**
     * 商品上下架变动信息
     *
     * @return array
     */
    public function productMessageState()
    {
        $type = self::MESSAGE_TYPE_PRODUCT_STATE;
        $data = JD::messageGet($type);
        if ($data) {
            $Product_BaseModel = Product_BaseModel::getInstance();
            $Product_IndexModel = Product_IndexModel::getInstance();
            $nonExistentSkuIds = array();

            foreach ($data as $key => $val) {
                $result = $val['result'];
                if ($result) {
                    //判断当前商品池中是否有此商品
                    $jd_goods = $this->getOne($result['skuId']);
                    if ($jd_goods) {
                        if ($jd_goods['state'] != $result['state']) {
                            $flag[] = $this->edit($result['skuId'], array('state' => $result['state']));

                            //如果是 下架商品 更新商家商品数据
                            if ($result['state'] == self::STATE_DOWN && $flag) {

                                $column_row = array();
                                $column_row['sku_ids'] = $result['state'];
                                $column_row['is_jd'] = StateCode::JD_ORDER_YES;
                                $product_base = $Product_BaseModel->find($column_row);
                                if ($product_base) {
                                    $edit_row = array();
                                    $edit_row['product_state_id'] = StateCode::PRODUCT_STATE_OFF_THE_SHELF;
                                    $edit_row['product_verify_id'] = StateCode::PRODUCT_VERIFY_REFUSED;
                                    foreach ($product_base as $productKey => $productVal) {
                                        $product_id = $productVal['product_id'];
                                        $flag[] = $Product_BaseModel->edit($product_id, $edit_row);
                                        $flag[] = $Product_IndexModel->edit($product_id, $edit_row);
                                    }
                                }
                            }
                        }
                    } else {
                        $nonExistentSkuIds[] = $result['skuId'];

                    }
                }
            }

            //如果有新增的商品 写入商品
            if ($nonExistentSkuIds) {
                $row = $this->operSkuDataDepositDatabase($nonExistentSkuIds);
                //记录导入失败的id
                //Zero_Log::log($row, 'failure_skuIds'.date('Ymd'));
            }

        }
        return $data;
    }

    public function jdproductadd()
    {
        $data = JD::messageGet(6);
        if ($data) {
            $Product_BaseModel = Product_BaseModel::getInstance();
            $nonExistentSkuIds = array();
            foreach ($data as $key => $val) {
                $result = $val['result'];
                if ($result['state'] == 1) {
                    $jd_goods = $this->getOne($result['skuId']);
                    if(!$jd_goods){
                        $nonExistentSkuIds[] = $result['skuId'];
                    }

                }
            }
        }
        //如果有新增的商品 写入商品
        if ($nonExistentSkuIds) {
            $row = $this->operSkuDataDepositDatabase($nonExistentSkuIds);
            //记录导入失败的id
            //Zero_Log::log($row, 'failure_skuIds'.date('Ymd'));
        }
        return $data;
    }




//获取条数
public
function getRows($sql)
{
    return $this->sql->getRow($sql);
}


//获取所有
public
function getAll($sql)
{
    return $this->sql->getAll($sql);
}

//获取京东商品的主图
public
function get_jd_pic($skuIDs)
{


    $skuIDs['sku_id'] = $skuIDs;
    $flag = false;
    $time = time();
    $_thisDate = date('Y-m-d H:i:s', $time);
    $imgDomainName = 'http://img20.360buyimg.com/vc/';

    $error_add_skuids = array();
    $error_edit_skuids = array();


    $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
    $Product_Base = Product_BaseModel::getInstance();//商品基本信息
    $header = JD::$REQUEST_HEADER;
    $detailUrl = JD::ProductUrl('/skuImage');      //商品详情URL
    $token = $Jingdong_ConfigModel->getAccessToken();

    //有商品
    $param = array();
    $param['token'] = $token;
    $param['sku'] = $skuIDs;

    $detailText = JD::curlMethodResponse($detailUrl, $param, $header, true);
    $detailData = json_decode($detailText, true);


    if ($detailData['success']) {
        $result = $detailData['result'];
        $img_str = '';
        foreach ($result as $keys => $vals) {
            foreach ($vals as $ks => $vs) {
                $img_str .= $imgDomainName . $vs['path'] . ',';
            }

        }
        $img_str = rtrim($img_str, ',');
        return $img_str;//返回组装好的商品主图
    }
    return false;
}

/**
 * 将获取的商品sku 查询出详细信息存入本地平台商品池
 * @param array $skuIDs
 */
public
function up_jd_price($skuIDs)
{


    $flag = false;
    $time = time();
    $_thisDate = date('Y-m-d H:i:s', $time);
    $imgDomainName = 'http://img20.360buyimg.com/vc/';

    $error_add_skuids = array();
    $error_edit_skuids = array();

    if ($skuIDs) {
        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
        $Product_Base = Product_BaseModel::getInstance();//商品基本信息
        $header = JD::$REQUEST_HEADER;
        $detailUrl = JD::ProductUrl('/skuImage');      //商品详情URL
        $token = $Jingdong_ConfigModel->getAccessToken();

        //有商品
        $param = array();
        $param['token'] = $token;
        $param['sku'] = $skuIDs['sku_id'];

        $detailText = JD::curlMethodResponse($detailUrl, $param, $header, true);
        $detailData = json_decode($detailText, true);
        if ($detailData['success']) {
            $result = $detailData['result'];
            $img_str = '';
            foreach ($result as $keys => $vals) {
                foreach ($vals as $ks => $vs) {
                    $img_str .= $imgDomainName . $vs['path'] . ',';
                }

            }
            $img_str = rtrim($img_str, ',');
            //更新商品的图片
            $goods['product_image_other'] = $img_str;
            $goods['is_up_pic'] = 1;
            $Product_Base->editCond(array("sku_ids" => $skuIDs), $goods);

            //更新京东表
            $jdconf['is_up_pic'] = 1;
            $resjd = $this->edit($skuIDs['sku_id'], $jdconf);
            return true;
        }


    }

    return false;
}


/**
 * 更改商品池的图片
 * @param array $skuIDs
 */
public
function up_jd_price_label($skuIDs)
{


    $flag = false;
    $time = time();
    $_thisDate = date('Y-m-d H:i:s', $time);
    $imgDomainName = 'http://img20.360buyimg.com/vc/';

    $error_add_skuids = array();
    $error_edit_skuids = array();

    if ($skuIDs) {
        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
        $Product_Base = Product_BaseModel::getInstance();//商品基本信息
        $header = JD::$REQUEST_HEADER;
        $detailUrl = JD::ProductUrl('/skuImage');      //商品详情URL
        $token = $Jingdong_ConfigModel->getAccessToken();

        //有商品
        $param = array();
        $param['token'] = $token;
        $param['sku'] = $skuIDs['sku_id'];

        $detailText = JD::curlMethodResponse($detailUrl, $param, $header, true);
        $detailData = json_decode($detailText, true);
        if ($detailData['success']) {
            $result = $detailData['result'];
            $img_str = '';
            foreach ($result as $keys => $vals) {
                foreach ($vals as $ks => $vs) {
                    $img_str .= $imgDomainName . $vs['path'] . ',';
                }

            }
            $img_str = rtrim($img_str, ',');
            //更新京东表更新商品的图片
            $goods['imagePathOthers'] = $img_str;
            $goods['is_up_pic'] = 1;

            $resjd = $this->edit($skuIDs['sku_id'], $goods);

            return true;
        }


    }

    return false;
}

    public function returnOrderAmount($result)
    {
        $this->orderBaseModel   = Order_BaseModel::getInstance();
        $this->orderReturnModel = Order_ReturnModel::getInstance();
        $order_base_row = $this->orderBaseModel->findOne(['jd_order_id'=>$result['orderId']]);
        if($order_base_row)
        {
            $order_return_row = $this->orderReturnModel->findOne(['order_id'=>$order_base_row['order_id'],'return_is_paid'=>0]);
            $return_id = $order_return_row['return_id'];
            $row = $this->orderReturnModel->getOne($return_id);
            $rs_row = array();
            $this->orderReturnModel->sql->startTransactionDb();
            //订单审核
            $flag = $this->orderReturnModel->review($return_id, $row, StateCode::RETURN_PROCESS_REFUND);

            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('确认收款失败!'));
            }

            $flag = $this->orderReturnModel->synRefundReturn($return_id);
            if (false === check_rs($flag, $rs_row))
            {
                throw new Zero_Exception_Db(__('同步确认收款失败!'));
            }

            if (is_ok($rs_row) && $this->orderReturnModel->sql->commitDb())
            {
                return true;
            }
            else
            {
                $this->orderReturnModel->sql->rollBackDb();
                return true;
            }
        }
    }

    
    public  static  $totken ;

    public function getProductDetails($skuid=""){

         
            $jdoProInfo = array();
        
            if($skuid){

            }else{
                return false ;
            }
            $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
            $totken = Product_JingDongModel::$totken;
            if($totken){
            }else{
                  $token = $Jingdong_ConfigModel->getAccessToken();
                  Product_JingDongModel::$totken =  $token;
            } 
            $header = JD::$REQUEST_HEADER;
            $detailUrl = JD::ProductUrl('/getDetail');      //商品详情URL
            $checkUrl = JD::ProductUrl('/check');      //验证商品可售性URL
            $PriceUrl = JD::PriceUrl('/getSellPrice');      //商品价格URL
            $skuDetail = array();
            $param = array();
            $param['token'] = $token;
            $param['sku'] = $skuid;
            //$param['queryExts'] = $skuid;
            $detailText = JD::curlMethodResponse($detailUrl, $param, $header, true);
            $detailData = json_decode($detailText, true);
            
            $result = array();
            if($detailData["success"]){
               $result = $detailData["result"];
            }else{
                // 失败
                $jdoProInfo["success"] = $detailData["success"];
                $jdoProInfo["resultCode"] = $detailData["resultCode"];
                $jdoProInfo["resultMessage"] = $detailData["resultMessage"];
                $jdoProInfo["result"] = $detailData["result"];
                 return  $jdoProInfo ;
            }

            $header = JD::$REQUEST_HEADER;
            $param = array();
            $param['token'] = $token;
            $param['skuIds'] = $skuid;
            $text = JD::curlMethodResponse($checkUrl, $param, $header, true);
            $checkdata = json_decode($text, true);
            if($checkdata['success']) {
               $result_check = $checkdata['result'];
               $result["checkPro"] = $result_check[0];
            }else{
                $jdoProInfo["success"] = $checkdata["success"];
                $jdoProInfo["resultCode"] = $checkdata["resultCode"];
                $jdoProInfo["resultMessage"] = $checkdata["resultMessage"];
                $jdoProInfo["result"] = $checkdata["result"];
                return  $jdoProInfo ;
            }
            
            $jdoProInfo["success"] = 1;
            $jdoProInfo["resultCode"] = "0000";
            $jdoProInfo["resultMessage"] = "";
            $jdoProInfo["result"] = $result;
            return  $jdoProInfo ;


    }

    /*
     * 结构获取京东商品的价格
     */
    public function getJdPriceInfos($skuId,$product_id=0,$paramoption=array()){


        $Jingdong_ConfigModel = Jingdong_ConfigModel::getInstance();
         $header = JD::$REQUEST_HEADER;

        $url    =   JD::PriceUrl('/getSellPrice');      //商品价格URL
        $param = array();
        $param['token'] = $Jingdong_ConfigModel->getAccessToken();
        $param['sku'] = $skuId;

        $responseText = JD::curlMethodResponse($url, $param, $header, true);   // 请求
        $responseData = json_decode($responseText, true);


        //返回成功
        $skuIDList = array();
        if ($responseData['success']) {
            if($responseData['result']){
                $skuIDList = $responseData['result'][0];
            }else{
                return false ;
            }
        }else{
            return false ;
        }
        if($skuIDList){

        }else{
            return false ;
        }

        $price = $skuIDList["price"];
        $jdPrice = $skuIDList["jdPrice"];
        $grossMargin = (($jdPrice - $price) / $jdPrice) ;
        $grossMargin  =  $grossMargin ? round($grossMargin, 2) : 0.00;  //毛利率

        if($price>0){
        }else{
            //价格格式不符合
            return false ;
        }
        $result = array();
        $result["price"] = $price ;
        $result["jdPrice"] = $jdPrice ;
        $result["grossMargin"] = $grossMargin ;

        // 更新一下代码信息
        $goods_base_row = array();
        $goods_base_row["price"] =  $result["price"] ;
        $goods_base_row["jdPrice"] =  $result["jdPrice"] ;
        $goods_base_row["gross_margin"] =  $result["grossMargin"] ;
        $flag = $this->edit($skuId, $goods_base_row);

        // sql 跟新商品的价格信息
        if($product_id>0){
            // 跟新市场价
            $ProductBaseModel = Product_BaseModel::getInstance();
            $ProductIndexModel = Product_IndexModel::getInstance();
            $ProductItemModel = Product_ItemModel::getInstance();
            $fieldrow = array();
            $fieldrow["product_market_price"] = $goods_base_row["jdPrice"] ;

            if($paramoption && $paramoption["item_unit_price"]>=0 && $paramoption["item_unit_price"] < $price){
                // 下架
                $fieldrow["product_state_id"] = StateCode::PRODUCT_STATE_OFF_THE_SHELF ;
            }

            $ProductBaseModel ->edit($product_id,$fieldrow);

            $upfield = "item_market_price='".$goods_base_row["jdPrice"]."'";
            if($paramoption  && $paramoption["item_unit_price"]>=0 && $paramoption["item_unit_price"] < $price){
                // 下架
                $upfield .= " , item_enable=".StateCode::PRODUCT_STATE_OFF_THE_SHELF;
            }
            $sql="update `shop_product_item`  set ". $upfield ."  where product_id='".$product_id."' " ;
            $this ->sql->exec($sql);
        }

        return $result ;
    }


}

