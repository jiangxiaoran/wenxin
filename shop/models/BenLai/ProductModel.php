<?php
if (!defined('ROOT_PATH')) exit('No Permission');
ini_set('max_execution_time', '0');


/**
 * @author     yesai
 * 后期处理，将代码抽出，作为插件，不依赖程序框架
 */
class BenLai_ProductModel extends Zero_Model
{
    public $_cacheName       = 'benlai';
    public $_tableName       = 'product_benlai_product';
    public $_tablePrimaryKey = 'product_id';
    public $_useCache        = false;


    public $fieldType = array('features'=>'JSON','images' => 'JSON','buyers'=>'JSON','proposals'=>'JSON','stories'=>'JSON','steps'=>'JSON');
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_benlai_product_cond' => array(
            'product_id'          => null,
            'product_name'        => null,
            'c1_id'               => null,
            'c2_id'               => null,
            'c3_id'               => null,
            'brand'               => null,
            'price'               => null,
            'updownstatus'        => null,
            'return_policy_code'  => null,
        )
    );

    public $_validateRules = array();

    public $_validateLabels = array();


    /**
     * @param string $user User Object
     *
     * @var   string $db_id 指定需要连接的数据库Id
     * @return void
     */
    public function __construct(&$db_id = 'shop_data', &$user = null)
    {
        $this->_useCache = false;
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
        $data = $this->lists($column_row, $sort, $page, $rows);

        // 自动提取主图
        if (!empty($data['items'])) {
            foreach ($data['items'] as &$item) {
                $item['main_image'] = $this->getPrimaryImage($item['images']);
            }
        }

        return $data;
    }

    /*
     * 刷新sku库存
     * */
    public function freshSkuStock($product_id,$stock){

        $rs_row = array();

        if($product_id){
            $sku_stock_field                    = array();
            $sku_stock_field['stock_qty']       = $stock;
            $sku_stock_field['update_time']     = get_datetime();
            $save_flag = $this->edit($product_id,$sku_stock_field,false);
            check_rs($save_flag,$rs_row);

            $flag3 = Product_ItemModel::getInstance()->editCond(['external_sku_id'=>$product_id,'goods_source_id'=>2],['item_quantity'=>$stock],false);
            check_rs($flag3,$rs_row);
        }

        return is_ok($rs_row);

    }


    /*
     * 刷新价格
     * 商品表价格
     * 店铺上架的商品表价格
     * */
    public function freshSkuPrice($product_id,$price){

        $rs_row = array();

        if($product_id){
            $field                 = array();
            $field['price']        = $price;
            $field['update_time']  = get_datetime();
            $save_flag = $this->edit($product_id,$field,false);
            check_rs($save_flag,$rs_row);

            //这里的更新，应该根据针对黑卡，钻石卡，等会员等级进行设置，todo
            /*$flag3 = Product_ItemModel::getInstance()->editCond(['external_sku_id'=>$product_id,'goods_source_id'=>2],['item_quantity'=>$stock],false);
            check_rs($flag3,$rs_row);*/
        }

        return is_ok($rs_row);

    }

    /*
     * 刷新状态
     * 商品表状态
     * 店铺上架的商品表状态
     *
     * string  $updown_type_remark  UP：上架 DOWN：下架
     * */
    public function freshSkuState($product_id,$updown_type_remark){

        $rs_row = array();

        if($product_id){

            $product_id_row = Product_BaseModel::getInstance()->findKey(['external_sku_id'=>$product_id,'goods_source_id'=>2]);

            $productBaseModel = Product_BaseModel::getInstance();
            $productBaseModel->sql->startTransactionDb();

            $field                  = array();
            $field['updownstatus']  = $updown_type_remark;
            $field['update_time']   = get_datetime();
            $save_flag = $this->edit($product_id,$field,false);
            check_rs($save_flag,$rs_row);


            //底层框架兜底，$product_id_row一定是数组
            if (!empty($product_id_row)) {

                $product_state_remark = "本来生活供应方下架";

                foreach($product_id_row as $store_product_id){
                    $flag = $productBaseModel->editState($store_product_id, 1, StateCode::PRODUCT_STATE_ILLEGAL, $product_state_remark);
                    check_rs($flag,$rs_row);
                }

            }

            if (is_ok($rs_row) && $productBaseModel->sql->commitDb()){
                check_rs(true,$rs_row);
            }else{
                $productBaseModel->sql->rollBackDb();
                check_rs(false,$rs_row);
            }

        }

        return is_ok($rs_row);

    }

    /*
     * 更新商品池和商品
     * */
    public function freshProductIdAndProduct($product_id){

        $rs_row = array();

        if($product_id){

            $flag1 = BenLai_ProductIdModel::getInstance()->saveProductId($product_id);
            check_rs($flag1,$rs_row);

            $flag2 = $this->syncAllProduct($product_id);
            check_rs($flag2,$rs_row);
        }

        return is_ok($rs_row);

    }


    /*
     * 更新商品信息
     * */
    public function freshProductInfo($product_id){

        $rs_row = array();

        if($product_id){

            $flag1 = $this->syncAllProduct($product_id);
            check_rs($flag1,$rs_row);

            //店铺已经同步了该商品的数据是否要变更？？  通过版本号同步？
        }

        return is_ok($rs_row);

    }


    /**
     * 提取主图
     * @param array $images 框架自动转好的数组
     * @return string
     */
    private function getPrimaryImage($images)
    {
        // 如果不是数组，直接返回空
        if (!is_array($images) || count($images) == 0) {
            return '';
        }

        // 遍历找主图 is_primary = YES
        foreach ($images as $img) {
            if (isset($img['is_primary']) && $img['is_primary'] === 'YES') {
                return isset($img['img_url']) ? $img['img_url'] : '';
            }
        }

        // 没有主图，返回第一张
        return isset($images[0]['img_url']) ? $images[0]['img_url'] : '';
    }

    /**
     * 分离主图 和 副图
     * @param array $imageList 框架已自动json_decode后的数组
     * @return array ['primary' => 主图url, 'other' => 副图数组]
     */
    public static function splitPrimaryAndOther($imageList)
    {
        $primary = '';
        $other = [];

        // 如果不是数组直接返回
        if (!is_array($imageList) || empty($imageList)) {
            return compact('primary', 'other');
        }

        foreach ($imageList as $item) {
            // 字段不齐全则跳过
            if (!isset($item['img_url'])) {
                continue;
            }

            // 全部图片都放进 other
            $other[] = $item['img_url'];

            // 只标记主图
            if (isset($item['is_primary']) && $item['is_primary'] === 'YES') {
                $primary = $item['img_url'];
            }
        }

        return compact('primary', 'other');
    }


    /**
     * 从 features 提取所有图片并生成详情HTML
     * @param array $features 框架已json_decode的数组
     * @return string
     */
    public static function getDetailImagesHtml($features)
    {
        if (!is_array($features) || empty($features)) {
            return '';
        }

        $html = '';
        foreach ($features as $item) {
            if (!empty($item['img_url'])) {
                // 自动去掉转义 + 安全输出
                $url = htmlspecialchars($item['img_url']);

                $html .= '<div style="margin-bottom:10px;">';
                $html .= '<img src="'.$url.'" style="max-width:100%;height:auto;">';
                $html .= '</div>';
            }
        }

        return $html;
    }


    /**
     * 同步所有商品
     */
    public function syncAllProduct($product_id = '')
    {
        $api          = new BenLai_Api();
        $productIdMod = BenLai_ProductIdModel::getInstance();

        $Base_ProductBrandModel = Base_ProductBrandModel::getInstance();

        $column_row = array();

        if($product_id){
            $column_row['product_id'] = $product_id;
        }

        $page = 1;
        $rows = 1000;

        while (true) {
            $list = $productIdMod->getLists($column_row, array(), $page, $rows);
            if (empty($list['items'])) {
                break;
            }

            $allIds = array_column($list['items'], 'product_id');
            $chunkIds = array_chunk($allIds, 30);

            foreach ($chunkIds as $ids) {
                // 1. 商品基础信息
                $base = $api->request('/api/v2/product/item', array(
                    'product_ids' => json_encode($ids)
                ), 'GET');

                if (!$base || $base['code'] != 0 || empty($base['value']['product_list'])) {
                    continue;
                }

                // 2. 上下架状态
                $statusMap = $this->fetchProductUpdownStatusFromApi($ids);

                // 3. 商品价格接口
                $priceMap = $this->fetchProductPriceFromApi($ids);

                // 4. 商品库存接口
                $stockMap = $this->fetchProductStockFromApi($ids);

                foreach ($base['value']['product_list'] as $product) {
                    $pid = $product['product_id'];

                    // 5. 商品详情
                    $detail = $api->request('/api/v2/product/details', array(
                        'product_id' => $pid
                    ), 'GET');

                    // 6. 商品图片
                    $img = $api->request('/api/v2/product/images', array(
                        'product_id' => $pid
                    ), 'GET');

                    // 价格信息
                    $priceInfo = isset($priceMap[$pid]) ? $priceMap[$pid] : array();
                    $stockQty  = isset($stockMap[$pid]) ? $stockMap[$pid] : 0;

                    // 组装
                    $data = $this->buildData(
                        $product,
                        $detail ? $detail['value'] : array(),
                        $img ? $img['value'] : array(),
                        $priceInfo,
                        isset($statusMap[$pid]) ? $statusMap[$pid] : 'UP',
                        $stockQty
                    );

                    $brand_id = 0;
                    if($data['brand']) {
                        $brand_row = array();
                        $brand_row['brand_name'] = $data['brand'];
                        $exist_brand             = $Base_ProductBrandModel->findOne($brand_row);
                        $brand_id                = $exist_brand['brand_id'];
                        if (empty($exist_brand)) {
                            $add_brand_row = array();
                            $add_brand_row['brand_name']        = $data['brand'];
                            $add_brand_row['brand_name_pinyin'] = Text_Pinyin::pinyin($data['brand']);
                            $add_brand_row['brand_initial']     = $add_brand_row['brand_name_pinyin'][0];
                            $add_brand_row['brand_desc']        = $data['brand'];
                            $add_brand_row['category_id']       = 0;
                            $add_brand_row['brand_show_type']   = 2;
                            $add_brand_row['is_outer_brand']    = 1;
                            $brand_id = $Base_ProductBrandModel->add($add_brand_row, true);
                        }

                        $data['brand_id'] = $brand_id;
                    }

                    $this->save($data);
                }
            }

            $page++;
        }

        return true;
    }

    private function buildData($base, $detail, $img, $priceInfo, $status, $stockQty = 0)
    {
        $now = get_datetime();

        // 价格上浮比例
        $priceRatio = 1.0;

        // 原始价格
        $originPrice = isset($priceInfo['price']) ? floatval($priceInfo['price']) : floatval($base['price']);

        // 本店售价 = 原始价格上浮
        $shopPrice = $originPrice * $priceRatio;
        $shopPrice = number_format($shopPrice, 2, '.', '');

        return array(
            'product_id'          => $base['product_id'],
            'product_name'        => $base['product_name'],
            'c1_id'               => $base['c1_id'],
            'c1_name'             => $base['c1_name'],
            'c2_id'               => $base['c2_id'],
            'c2_name'             => $base['c2_name'],
            'c3_id'               => $base['c3_id'],
            'c3_name'             => $base['c3_name'],
            'vendor'              => $base['vendor'],

            'price'               => $originPrice,
            'shop_price'          => $shopPrice,
            'market_price'        => isset($priceInfo['market_Price']) ? $priceInfo['market_Price'] : 0.00,
            'basic_price'         => isset($priceInfo['basic_price']) ? $priceInfo['basic_price'] : 0.00,
            'operating_price'     => isset($priceInfo['operating_price']) ? $priceInfo['operating_price'] : '',

            'production_area'     => $base['production_area'],
            'brand'               => $base['brand'],
            'return_policy_code'  => $base['return_policy_code'],
            'return_policy_remark'=> $base['return_policy_remark'],
            'bar_codes'           => !empty($base['bar_codes']) ? json_encode($base['bar_codes']) : '[]',
            'sale_unit'           => $base['sale_unit'],
            'weight'              => $base['weight'],
            'product_mode'        => $base['product_mode'],
            'official_url'        => $base['official_url'],
            'tax_code'            => $base['tax_code'],
            'sale_tax_rate'       => $base['sale_tax_rate'],
            'tax'                 => isset($priceInfo['tax']) ? intval($priceInfo['tax']) : 0,
            'min_buy_num'         => isset($base['min_buy_num']) ? $base['min_buy_num'] : 1,

            'nick_name'           => isset($detail['nick_name']) ? $detail['nick_name'] : '',
            'model'               => isset($detail['model']) ? $detail['model'] : '',
            'size'                => isset($detail['size']) ? $detail['size'] : '',
            'production_date'     => isset($detail['production_date']) ? $detail['production_date'] : '',
            'storage'             => isset($detail['storage']) ? $detail['storage'] : '',
            'features'            => $detail['features'],
            'buyers'              => $detail['buyers'],
            'proposals'           => $detail['proposals'],
            'stories'             => $detail['stories'],
            'steps'               => $detail['steps'],

            'images'              => $img['images'],
            'updownstatus'        => $status,
            'stock_qty'           => $stockQty,

            'create_time'         => $now,
            'update_time'         => $now
        );
    }

    /**
     * 批量获取上下架状态
     * @param array $productIds
     * @return array
     */
    public function fetchProductUpdownStatusFromApi(array $productIds)
    {
        if (empty($productIds)) {
            return array();
        }

        $api = new BenLai_Api();
        $result = $api->request('/api/v2/product/updownstatus', array(
            'product_ids' => json_encode($productIds)
        ), 'GET');

        $statusMap = array();
        if ($result && $result['code'] == 0 && !empty($result['value']['details'])) {
            foreach ($result['value']['details'] as $item) {
                $statusMap[$item['product_id']] = $item['updownstatus'];
            }
        }

        return $statusMap;
    }


    /**
     * 批量获取商品价格
     * @param array $productIds
     * @return array
     */
    public function fetchProductPriceFromApi(array $productIds)
    {
        if (empty($productIds)) {
            return array();
        }

        $api = new BenLai_Api();
        $priceData = $api->request('/api/v2/product/getprice', array(
            'product_ids' => json_encode($productIds)
        ), 'GET');

        $priceMap = array();
        if ($priceData && $priceData['code'] == 0 && !empty($priceData['value']['price_list'])) {
            foreach ($priceData['value']['price_list'] as $item) {
                $priceMap[$item['product_id']] = $item;
            }
        }

        return $priceMap;
    }

    /**
     * 单独刷新商品价格
     * @return bool
     */
    public function refreshAllProductPrice()
    {
        // 上浮比例 1.10 = +10%
        $priceRatio = 1.0;

        $page = 1;
        $rows = 500;

        while (true) {
            $list = $this->getLists(array(), array(), $page, $rows);
            if (empty($list['items'])) {
                break;
            }

            $productIds = array_column($list['items'], 'product_id');
            $chunks     = array_chunk($productIds, 30);
            $now        = get_datetime();

            foreach ($chunks as $ids) {
                $priceMap = $this->fetchProductPriceFromApi($ids);
                if (empty($priceMap)) {
                    continue;
                }

                foreach ($priceMap as $pid => $p) {

                    $originPrice = isset($p['price']) ? floatval($p['price']) : 0.00;

                    $shopPrice = $originPrice * $priceRatio;
                    $shopPrice = number_format($shopPrice, 2, '.', '');

                    $updateData = array(
                        'price'           => $originPrice,
                        'shop_price'      => $shopPrice,
                        'market_price'    => isset($p['market_Price']) ? $p['market_Price'] : '0.00',
                        'basic_price'     => isset($p['basic_price']) ? $p['basic_price'] : '0.00',
                        'operating_price' => isset($p['operating_price']) ? $p['operating_price'] : '',
                        'tax'             => isset($p['tax']) ? intval($p['tax']) : 0,
                        'update_time'     => $now
                    );

                    $this->edit($pid, $updateData);
                }
            }

            $page++;
        }

        return true;
    }

    /**
     * 批量获取商品总库存
     * @param array $productIds
     * @return array
     */
    public function fetchProductStockFromApi(array $productIds)
    {
        if (empty($productIds)) {
            return array();
        }

        $api = new BenLai_Api();

        $params = array(
            'product_ids' => json_encode($productIds)
        );

        $result = $api->request('/api/v2/product/inventory', $params, 'GET');

        $stockMap = array();
        if ($result && $result['code'] == 0 && !empty($result['value']['product_list'])) {
            foreach ($result['value']['product_list'] as $item) {
                $stockMap[$item['product_id']] = intval($item['qty']);
            }
        }

        return $stockMap;
    }

    /**
     * 全量刷新商品库存
     * @return bool
     */
    public function refreshAllProductStock()
    {
        $page = 1;
        $rows = 500;

        while (true) {
            $list = $this->getLists(array(), array(), $page, $rows);
            if (empty($list['items'])) {
                break;
            }

            $productIds = array_column($list['items'], 'product_id');
            $chunks     = array_chunk($productIds, 30);
            $now        = get_datetime();

            foreach ($chunks as $ids) {
                $stockMap = $this->fetchProductStockFromApi($ids);
                if (empty($stockMap)) {
                    continue;
                }

                foreach ($stockMap as $pid => $qty) {
                    $updateData = array(
                        'stock_qty'   => $qty,
                        'update_time' => $now
                    );

                    $this->edit($pid, $updateData);
                }
            }

            $page++;
        }

        return true;
    }

    /**
     * 根据 商品ID + 省市区 获取【单个商品】的地区库存
     * @param string $productId 商品编号
     * @param string $province 省
     * @param string $city 市
     * @param string $county 区
     * @return int 可售库存数量
     */
    public function getProductInventoryByArea($productId, $province = '', $city = '', $county = '')
    {
        if (empty($productId)) {
            return 0;
        }

        $api = new BenLai_Api();

        $params = array(
            'product_ids' => json_encode(array($productId))
        );

        // 省市区非空才传
        if (!empty($province)) {
            $params['province'] = $province;
        }
        if (!empty($city)) {
            $params['city'] = $city;
        }
        if (!empty($county)) {
            $params['county'] = $county;
        }

        $result = $api->request('/api/v2/product/inventory', $params, 'GET');

        $qty = 0;
        if ($result && $result['code'] == 0 && !empty($result['value']['product_list'])) {
            foreach ($result['value']['product_list'] as $item) {
                if ($item['product_id'] == $productId) {
                    $qty = intval($item['qty']);
                    break;
                }
            }
        }

        return $qty;
    }



    /**
     * 根据 商品ID + 省市区 查询地区库存 / 总库存
     * @param array $productIds 商品ID数组
     * @param string $province 省
     * @param string $city 市
     * @param string $county 区
     * @return array [product_id => qty]
     */
    public function fetchProductInventoryByArea(array $productIds, $province = '', $city = '', $county = '')
    {
        if (empty($productIds)) {
            return array();
        }

        $api = new BenLai_Api();

        $params = array(
            'product_ids' => json_encode($productIds)
        );

        if ($province) {
            $params['province'] = $province;
        }
        if ($city) {
            $params['city'] = $city;
        }
        if ($county) {
            $params['county'] = $county;
        }

        $result = $api->request('/api/v2/product/inventory', $params, 'GET');

        $stockMap = array();
        if ($result && $result['code'] == 0 && !empty($result['value']['product_list'])) {
            foreach ($result['value']['product_list'] as $item) {
                $pid = isset($item['product_id']) ? $item['product_id'] : '';
                $qty = isset($item['qty']) ? intval($item['qty']) : 0;
                if ($pid) {
                    $stockMap[$pid] = $qty;
                }
            }
        }

        return $stockMap;
    }




}