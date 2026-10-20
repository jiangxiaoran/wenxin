<?php
if (!defined('ROOT_PATH')) exit('No Permission');
ini_set('max_execution_time', '0');


/**
 * @author     yesai
 * 后期处理，将代码抽出，作为插件，不依赖程序框架
 */
class WY_WYSkuModel extends Zero_Model
{
    public $_cacheName       = 'wy';
    public $_tableName       = 'product_wy_sku';
    public $_tablePrimaryKey = 'skuId';
    public $_useCache        = false;


    public $fieldType = array('primaryPicUrl'=>'DOT','deliverRuleDTO' => 'JSON','detailHtml'=>'HTML');
    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'product_wy_sku_cond' => array(
            'itemName' => null,
            'spuId' => null,
            'skuId' => null,
            'brandId' => null,
            'brand_id' => null,
            'status' => null,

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
        //修改值 $column_row
        $data = $this->lists($column_row, $sort, $page, $rows);

        return $data;
    }




    //=======================商品信息查询==========================

    //=====================1.全量销售skuId查询接口（yicai.sale.sku.ids.query）========================
    /*
     * 查询商品池编号接口
     * */
    public function getGoodsSkuID()
    {
        $sku_count = 0;

        /*系统参数*/
        $post_param		    = WY_WY::createPubParameter('yicai.sale.sku.ids.query');
        $post_param['sign'] = WY_WY::getSign($post_param);
        $init_rs            = get_url(WY_WY::$router_url.'yicai.sale.sku.ids.query',$post_param);
       
        if($init_rs['code'] == 200)
        {
            $result = $init_rs['result'];

            if($result)
            {
               /* foreach($result as $row){
                    $field = array();
                    $field['skuId']       = $row;
                    $field['create_time'] = get_datetime();
                    $field['update_time'] = get_datetime();
                    WY_SkuIdModel::getInstance()->save($field);
                }*/

                $sku_str_row = array();
                $sku_chunk_rows	=	array_chunk($result,200,true);

                foreach($sku_chunk_rows as $key=>$sku_id_row)
                {
                    $sku_row = $this->getGoodsDetail($sku_id_row);
                }

            }
        }
    }

    //=========================2.商品信息查询接口(yanxuan.item.batch.get)=========================
    /*
     * 获取渠道能售卖商品的详细信息
     *
     * */
    public function getGoodsDetail($sku_id)
    {
        /*系统参数*/
        $post_param		        = WY_WY::createPubParameter('yicai.sale.sku.detail.query');

        /*业务参数*/
        if(is_array($sku_id)){
            $post_param['skuIds']   = implode(',',$sku_id);
        }else{
            $post_param['skuIds'] = $sku_id;
        }

        $post_param['sign']     = WY_WY::getSign($post_param);
        $init_rs_goods_detail   = get_url(WY_WY::$router_url.'yicai.sale.sku.detail.query',$post_param);

        $rs_row = array();
        $sku_row = array();

        //print_r($init_rs_goods_detail);die;

        if($init_rs_goods_detail['code'] == 200)
        {
            $result_rows  = $init_rs_goods_detail['result'];

            if($result_rows)
            {

                foreach($result_rows as $kk=>$result)
                {

                    //配送区域规则
                    $deliverRuleDTO = is_array($result['deliverRuleDTO'])?$result['deliverRuleDTO']:array();// array() productType:商品类型。1：严选品 2：易采品;ruleType 1: 限制不可配送 2： 限制可配送;spuId 商品id;productName 商品名称
                    $comparePrice   = $result['comparePrice'];
                    $productArear   = $result['productArear']?$result['productArear']:'';//产地

                    //array(),售后政策,policyName 	政策名称 支持7天无理由退换货（使用后不支持）;policyType 售后政策类型，1-支持X天无理由退换货，2-不支持无理由退换货，3-支持X天无理由退换货（拆封后不支持）4-支持X天无理由退换货（使用后不支持）、5-支持X天无理由退换货（激活后不支持），6-支持X天无理由退换货（安装后不支持）;policyTimeInDay X天无理由的X，单位：天
                    $returnPolicy           = $result['returnPolicy'];
                    $policyName             = $returnPolicy['policyName'];//售后政策名称
                    $weight                 = $result['weight'];//重量
                    $standardPrice          = $result['standardPrice'];//基准价
                    $tobSettlementPrice     = $result['tobSettlementPrice'];//tob结算价
                    $status                 = $result['status']; //	上下架状态：0上架，1下架
                    $platformStatus         = $result['platformStatus']; //	平台商品状态 0-默认、1-未上架、2-已上架、3-不存在
                    $platformImportResult   = $result['platformImportResult']; //	平台商品导入状态 0-未导入，1-导入中，2-失败，3-成功
                    $specifications         = $result['specifications']; //	array() sku规格 spuSpecId-spu规格ID；specName-规格名称；value-规格值；viewOrder-显示顺序；frontDesc 前端描述；picUrl-规格值图片
                    $spec_name              = !empty($specifications)?implode(',',array_column($specifications,'frontDesc')):'';
                    $saleUnit               = $result['saleUnit'];//销售单位
                    $taxRate                = $result['taxRate'];//销项税率
                    $itemName               = $result['itemName'];//商品名称
                    $brandId                = $result['brandId'];//品牌ID
                    $brand                  = $result['brand'];//品牌
                    $spuId                  = $result['spuId'];
                    $skuId                  = $result['skuId'];
                    $taxNum                 = $result['taxNum'];//销项税编
                    $barcode                = $result['barcode'];//条形码
                    $categoryTO             = $result['categoryTO'];//商品类目

                    $productMultimediaTO    = $result['productMultimediaTO'];//商品图片信息
                    $listPicUrl    = $productMultimediaTO['listPicUrl'];//主图
                    $primaryPicUrl = !empty($productMultimediaTO['primaryPicUrl'])?implode(',',$productMultimediaTO['primaryPicUrl']):'';
                    $detailHtml    = $productMultimediaTO['detailHtml'];//商品详情

                    $brand_id = 0;
                    if($brand) {
                        $brand_row = array();
                        $brand_row['brand_name'] = $brand;
                        $exist_brand              = Base_ProductBrandModel::getInstance()->findOne($brand_row);
                        $brand_id                = $exist_brand['brand_id'];
                        if (!$exist_brand) {
                            $add_brand_row = array();
                            $add_brand_row['brand_name']        = $brand;
                            $add_brand_row['brand_name_pinyin'] = Text_Pinyin::pinyin($brand);
                            $add_brand_row['brand_initial']     = $add_brand_row['brand_name_pinyin'][0];
                            $add_brand_row['brand_desc']        = $brand;
                            $add_brand_row['category_id']       = 0;
                            $add_brand_row['brand_show_type']   = 2;
                            $add_brand_row['is_outer_brand']    = 1;
                            $add_brand_row['outer_brand_id']    = $brandId;
                            $brand_id = Base_ProductBrandModel::getInstance()->add($add_brand_row, true);
                        }else{
                            $add_brand_row = array();
                            $add_brand_row['is_outer_brand']      = 1;
                            $add_brand_row['outer_brand_id']      = $brandId;
                            Base_ProductBrandModel::getInstance()->edit($brand_id,$add_brand_row, false);
                        }
                    }

                    $sku_field = array();
                    $sku_field['skuId']                 = $skuId;
                    $sku_field['spuId']                 = $spuId;
                    $sku_field['itemName']              = $itemName;
                    $sku_field['brand']                 = $brand;
                    $sku_field['brandId']               = $brandId;
                    $sku_field['brand_id']              = $brand_id;
                    $sku_field['policyName']            = $policyName;//售后政策
                    $sku_field['productArear']          = $productArear;//产地
                    $sku_field['deliverRuleDTO']        = json_encode($deliverRuleDTO,JSON_UNESCAPED_UNICODE);//销售地策略
                    $sku_field['weight']                = $weight;                       //重量
                    $sku_field['standardPrice']         = $standardPrice;                       //基准价
                    $sku_field['tobSettlementPrice']    = $tobSettlementPrice;                       //tob结算价格
                    $sku_field['status']                = $status;//商品状态：0、已上架1、已下架
                    $sku_field['platformStatus']        = $platformStatus;//	平台商品状态 0-默认、1-未上架、2-已上架、3-不存在
                    $sku_field['platformImportResult']  = $platformImportResult;//	平台商品导入状态 0-未导入，1-导入中，2-失败，3-成功
                    $sku_field['saleUnit']              = $saleUnit;//	销售单位
                    $sku_field['taxRate']               = $taxRate;//	销项税率
                    $sku_field['specName']              = $spec_name;                 //商品规格
                    $sku_field['detailHtml']            = $detailHtml;                //详情
                    $sku_field['listPicUrl']            = $listPicUrl;                //主图
                    $sku_field['primaryPicUrl']         = $primaryPicUrl;             //主图

                    $stock_row = $this->getSkuStock($skuId);
                    $stock = $stock_row['flag']?$stock_row['data'][$skuId]:0;
                    $sku_field['stock']                 = $stock;             //库存
                    $sku_field['create_time']           = get_datetime();
                    $sku_field['update_time']           = get_datetime();
                    $save_flag = $this->save($sku_field,true);
                    check_rs($save_flag,$rs_row);

                }

            }
        }

        return $sku_row;
    }


    //==========================3.商品SKU库存查询接口===============
    /*
     * 获取渠道能售卖的商品SKU的库存信息
     * @param  array $skuIds 商品sku_id Json序列化的skuId列表。示例："10019005,10038001"，一次最多请求200个
     * "result": [
    {
      "spuId": "1000016",
      "inventory": 994,
      "skuId": "1000037"
    },
    {
      "spuId": "1000006",
      "inventory": 390,
      "skuId": "1000018"
    }
  ]
    */
    public function getSkuStock($skuIds,$userAddressInfo = '')
    {
        $post_param		        = WY_WY::createPubParameter('yicai.sale.sku.inventory.query');
        if(is_array($skuIds)){
            $post_param['skuIds']   = implode(',',$skuIds);
        }else{
            $post_param['skuIds'] = $skuIds;
        }

        $post_param['sign']     = WY_WY::getSign($post_param);
        $init_rs_goods_stock    = get_url(WY_WY::$router_url.'yicai.sale.sku.inventory.query',$post_param);

        $return_data = array();

        if($init_rs_goods_stock['code'] == 200)
        {
            $stock_result = $init_rs_goods_stock['result'];
            $return_data['data'] = array_column($stock_result,'inventory','skuId');
            $return_data['flag'] = true;
            $return_data['msg']  = "";
        }
        else
        {
            $return_data['data'] = array();
            $return_data['flag'] = false;
            $return_data['msg']  = "";
        }

        return $return_data ;
    }

    /*
     * 商品属性查询
     * 功能描述
     * 功能描述：开通了商品属性配置的渠道，可以通过接口查询到sku纬度配置的商品属性信息 使用场景：用于渠道侧展示
     * {
  "code": 200,
  "result": {
    "1000018": [
      {
        "skuId": "1000018",
        "attributeName": "颜色",
        "attributeId": "1",
        "attributeValue": "白色"
      },
      {
        "skuId": "1000018",
        "attributeName": "尺寸",
        "attributeId": "2",
        "attributeValue": "L"
      }
    ],
    "1000037": [
      {
        "skuId": "1000037",
        "attributeName": "形状",
        "attributeId": "3",
        "attributeValue": "心形"
      },
      {
        "skuId": "1000037",
        "attributeName": "重量",
        "attributeId": "4",
        "attributeValue": "200g"
      }
    ]
  }
}
    */
    public function getSkuAttribute($skuIds)
    {
        $post_param		        = WY_WY::createPubParameter('yicai.channel.sku.attribute');
        if(is_array($skuIds)){
            $post_param['skuIds']   = implode(',',$skuIds);
        }else{
            $post_param['skuIds'] = $skuIds;
        }

        $post_param['sign']     = WY_WY::getSign($post_param);
        $init_rs_goods_attribute    = get_url(WY_WY::$router_url.'yicai.channel.sku.attribute',$post_param);

        $return_data = array();

        if($init_rs_goods_attribute['code'] == 200)
        {
            $stock_result        = $init_rs_goods_attribute['result'];
            $return_data['data'] = $stock_result;
            $return_data['flag'] = true;
            $return_data['msg']  = "";
        }
        else
        {
            $return_data['data'] = array();
            $return_data['flag'] = false;
            $return_data['msg']  = "";
        }

        return $return_data ;
    }

    /*
        * tob结算价格查询接口
    */
    public function getSkuDiscount($skuIds)
    {
        $post_param		        = WY_WY::createPubParameter('yicai.sku.discount.query');
        if(is_array($skuIds)){
            $post_param['skuIds']   = implode(',',$skuIds);
        }else{
            $post_param['skuIds'] = $skuIds;
        }

        $post_param['sign']         = WY_WY::getSign($post_param);
        $init_rs_price    = get_url(WY_WY::$router_url.'yicai.sku.discount.query',$post_param);

        $return_data = array();

        if($init_rs_price['code'] == 200)
        {
            $price_result        = $init_rs_price['result'];
            $return_data['data'] = $price_result;
            $return_data['flag'] = true;
            $return_data['msg']  = "";
        }
        else
        {
            $return_data['data'] = array();
            $return_data['flag'] = false;
            $return_data['msg']  = "";
        }

        return $return_data ;
    }



    /*刷新sku价格*/
    public function freshSkuSalePrice($sku_id){
        $rows   = $this->getSkuSalePrice(array($sku_id));
        $rs_row = array();

        if($rows){

            foreach ($rows as $sku_row){

                $skuId                = $sku_row['skuId'];
                $officialDistriPrice  = $sku_row['officialDistriPrice'];//市场价
                $channelPrice         = $sku_row['channelPrice'];//分销价格
                $retailPrice          = $sku_row['retailPrice'];//建议零售价格
                $status               = $sku_row['status'];//商品状态:1:销售中，2：仓库中，3： 已失效

                //平台设置的价格上浮比例，统一设置
                $priceIncreaseRatio = Base_ConfigModel::getConfig('price_increase_ratio');
                $priceIncreaseRatio = $priceIncreaseRatio?$priceIncreaseRatio:6;
                $plantformPrice     = $channelPrice*((100+$priceIncreaseRatio)/100); //平台价格

                $sku_field = array();
                $sku_field['officialDistriPrice']   = $officialDistriPrice;//市场价
                $sku_field['basePrice']             = $channelPrice;       //分销价
                $sku_field['suggestPrice']          = $retailPrice;        //建议零售价
                $sku_field['plantformPrice']        = $plantformPrice;     //平台设置的成本价
                $sku_field['update_time']           = get_datetime();
                $save_flag = WY_WYSkuModel::getInstance()->edit($skuId,$sku_field,false);
                check_rs($save_flag,$rs_row);


                //更新平台商品表里面这个商品的价格
                $p_i_sql   = "select item_id,product_id,item_original_cost_price,item_cost_price,item_unit_price,item_market_price from shop_product_item  where sku_ids = '$skuId' ";
                $item_rows = Product_ItemModel::getInstance()->sql->getAll($p_i_sql);
                if($item_rows){
                    foreach ($item_rows as $item_row)
                    {
                        //计算价格上浮比例
                        $rate               = number_format($item_row['item_unit_price']/$item_row['item_cost_price'],2);
                        $formatted_result   = sprintf("%.2f", $plantformPrice*$rate);
                        Product_ItemModel::getInstance()->edit($item_row['item_id'],array('item_unit_price'=>$formatted_result),false);
                        Product_BaseModel::getInstance()->edit($item_row['product_id'],array('product_unit_price'=>$formatted_result,'product_market_price'=>$officialDistriPrice),false);
                        Product_IndexModel::getInstance()->edit($item_row['product_id'],array('product_unit_price'=>$formatted_result),false);
                    }
                }

                //step1 更新怡亚通的供货价，平台的成本价，这两项是可以批量更新的
                $p_b_sql  = "update shop_product_item set item_original_cost_price = $channelPrice,item_cost_price = $plantformPrice,item_market_price = $$officialDistriPrice where sku_ids = '$skuId' ";
                $flag3    = Product_ItemModel::getInstance()->sql->exec($p_b_sql);
                check_rs($flag3,$rs_row);

            }

        }

        return is_ok($rs_row);

    }



    /*
     * 刷新sku库存
     * */
    public function freshSkuStock($sku_stock_rows){

        if($sku_stock_rows){

            foreach ($sku_stock_rows as $sku_row){

                $skuId                = $sku_row['skuId'];
                $inventory            = $sku_row['inventory'];

                $sku_stock_field                    = array();
                $sku_stock_field['stock']           = $inventory;
                $sku_stock_field['update_time']     = get_datetime();
                $save_flag = WY_WYSkuModel::getInstance()->edit($skuId,$sku_stock_field,false);
                check_rs($save_flag,$rs_row);


                $flag3 = Product_ItemModel::getInstance()->editCond(['external_sku_id'=>$skuId,'goods_source_id'=>1],['item_quantity'=>$inventory],false);
                check_rs($flag3,$rs_row);

            }

        }

        return is_ok($rs_row);

    }


    /**
     * 递归解析分类
     * @param array $item
     * @return array
     */
    private function parseItem($item)
    {
        if (empty($item)) {
            return array();
        }

        // 当前分类
        $current = array(
            'level'    => isset($item['level']) ? $item['level'] : 0,
            'name'     => isset($item['name']) ? $item['name'] : '',
            'id'       => isset($item['id']) ? $item['id'] : 0,
            'parentId' => isset($item['parentId']) ? $item['parentId'] : 0,
            'enable'   => isset($item['enable']) ? $item['enable'] : 0
        );

        $result = array($current);

        // 子分类
        $subList = isset($item['subCategoryList']) ? $item['subCategoryList'] : array();

        if (!empty($subList)) {
            foreach ($subList as $sub) {
                $childItems = $this->parseItem($sub);
                $result     = array_merge($result, $childItems);
            }
        }

        return $result;
    }



}