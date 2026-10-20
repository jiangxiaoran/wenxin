<?php
if (!defined('ROOT_PATH')) exit('No Permission');

set_time_limit(0);//不限制程序执行时间
ini_set("memory_limit","1000M");


/**
 * @author     yesai
 * 后期处理，将代码抽出，作为插件，不依赖程序框架
 */
class WY_WYSpuModel extends Zero_Model
{
    public $_cacheName       = 'wy';
    public $_tableName       = 'product_wy_spu';
    public $_tablePrimaryKey = 'spu_id';
    public $_useCache        = false;

    public $fieldType = array();

    /**
     *  默认key = $this->_tableName . '_cond'
     * @access public
     */
    public $_multiCond = array(
        'wy_spu_cond' => array(
            'spuId' => null,
            'name' => null,
            'create_time' => null,
            'update_time' => null,
            'status' => null,
            'brand_id' => null,
            'brandName' => null,
            'category_id' => null,
            'platform_state' => null

        )
    );

    public $_validateRules = array();

    public $_validateLabels = array();


    //主站 商品上下架状态
    const STATUS_UP   = 0;
    const STATUS_DOWN = 1;


    //主站 商品上下架状态
    const STATE_PUT = 1;
    const STATE_DOWN = 0;

    //平台 商品上下架状态
    const PLATFORM_STATE_PUT = 1001;
    const PLATFORM_STATE_DOWN = 1002;

    //查询推送信息类型
    const MESSAGE_TYPE_PRODUCT_PRICE = 2;   //商品价格变更消息
    const MESSAGE_TYPE_PRODUCT_STATE = 4;   //商品上下架变更消息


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
    public function getGoodsSpuID()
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

                $sku_str_row = array();
                $spu_chunk_rows	=	array_chunk($result,30,true);

                foreach($spu_chunk_rows as $key=>$spu_row)
                {
                    $sku_row = $this->getGoodsDetail($spu_row);
                }


            }
        }

    }

    //=========================2.商品信息查询接口(yanxuan.item.batch.get)=========================
    /*
     * 获取渠道能售卖商品的详细信息
     * */
    public function getGoodsDetail($spu_row,$category = 0)
    {
        /*系统参数*/
        $post_param		        = WY_WY::createPubParameter('yanxuan.item.batch.get');

        /*业务参数*/
        $post_param['itemIds']  = implode(',',$spu_row);
        $post_param['sign']     = WY_WY::getSign($post_param);
        $init_rs_goods_detail   = get_url(WY_WY::$router_url,$post_param);

        $rs_row = array();
        $sku_row = array();

       /* if($init_rs_goods_detail['code'] == 200)
        {
            $result_rows  = $init_rs_goods_detail['result'];

            if($result_rows)
            {
                $goodsCommonModel 		= new Goods_CommonModel();
                $goodsCommonDetailModel = new Goods_CommonDetailModel();
                $goodsBaseModel			= new Goods_BaseModel();

                foreach($result_rows as $kk=>$result)
                {

                    $wy_cat_name_first = '';
                    $wy_cat_name_sec   = '';
                    //网易的商品分类需要与商城分类进行匹配处理
                    $categoryPathList   = $result['categoryPathList'];
                    if($categoryPathList)
                    {
                        $wy_cat_name_first = $categoryPathList[0][0]['name'];
                        $wy_cat_name_sec   = $categoryPathList[0][1]['name'];
                    }

                    $cat_id     = 0;
                    $cat_name   = '';
                    $cat_row    = $this->getPlatGoodsCat($wy_cat_name_sec);
                    if($cat_row)
                    {
                        $cat_id   = $cat_row['cat_id'];
                        $cat_name = $cat_row['cat_name'];
                    }
                    //将商品无分类的更新至其他
                    if ($cat_id == 0)
                    {
                        $cat_id =3635;
                        $cat_name ='其他';
                    }
                    $attrList = $result['attrList'];
                    $attr_row = array_column($attrList,'attrValue','attrName');

                    $field_row_common 						    = array();
                    $field_row_common['shop_self_support'] 	    = 1;									     //是否为自营店，需要根据店铺ID判断
                    $field_row_common['goods_source']           = 1;			     //商品sku来源，0:自营；1：网易；2:晨光；3:土猫；4:网易严选
                    $field_row_common['common_is_recommend']    = 1;					     //商品是否推荐

                    $condition_row 							= array();
                    $condition_row['goods_source'] 			= 1;
                    $condition_row['third_spu_id'] 			= $result['id'];
                    $goods_common 							= $goodsCommonModel->getOneByWhere($condition_row);

                    //该商品已存在，更新商品信息
                    if($goods_common)
                    {
                        $field_row_common['third_spu_id'] 	        = $result['id'];                          //网易商品spu
                        $field_row_common['common_name'] 	        = '[网易严选]'.$result['name'];            //商品名称
                        $field_row_common['common_promotion_tips'] 	= $result['simpleDesc'];                  //商品描述
                        $field_row_common['common_state'] 	        = 1;  //商品状态，正常
                        $field_row_common['common_image'] 	        = $result['listPicUrl'];                  //主图地址
                        $field_row_common['cat_id'] 		        = $cat_id;                                //商品分类id
                        $field_row_common['cat_name'] 		        = $cat_name;                              //商品分类名称
                        $field_row_common['wy_cat_name_first'] 		= $wy_cat_name_first;                     //网易一级分类名称
                        $field_row_common['wy_cat_name_sec'] 		= $wy_cat_name_sec;                       //网易二级分类名称
                        $field_row_common['yx_goods_attr'] 		    = $attr_row;                              //网易商品属性
                        $field_row_common['common_order_by'] 	    = '101';                                  //排序101
                        $common_flag = $goodsCommonModel->editCommon($goods_common['common_id'], $field_row_common, false);
                        check_rs($common_flag, $rs_row);
                    }
                    else
                    {
                        //插入goods_common表
                        $field_row_common['third_spu_id'] 		    = $result['id'];						    //网易商品spu
                        $field_row_common['common_name'] 		    = '[网易严选]'.$result['name'];              //商品名称
                        $field_row_common['common_promotion_tips'] 	= $result['simpleDesc'];                    //商品描述
                        $field_row_common['common_state'] 		    = 1;    //商品状态，正常
                        $field_row_common['common_verify'] 		    = 1;	//商品审核状态，通过  周雨同 2018.9.4
                        $field_row_common['common_image'] 		    = $result['listPicUrl'];        	        //主图地址
                        $field_row_common['cat_id'] 			    = $cat_id;								    //商品分类id
                        $field_row_common['cat_name'] 			    = $cat_name;							    //商品分类名称
                        $field_row_common['wy_cat_name_first'] 		= $wy_cat_name_first;                       //网易商品一级分类名称
                        $field_row_common['wy_cat_name_sec'] 		= $wy_cat_name_sec;                         //网易二级分类名称
                        $field_row_common['yx_goods_attr'] 	        = $attr_row;							    //网易商品属性
                        $field_row_common['common_add_time'] 	    = get_date_time();						    //商品发布时间
                        $field_row_common['common_sell_time'] 	    = get_date_time();						    //商品上架时间
                        $field_row_common['common_order_by'] 	    = '101';                                    //排序101
                        $common_flag = $this->add($field_row_common,true);
                      
                        check_rs($common_flag,$rs_row);
                    }

                    $common_id = $goods_common?$goods_common['common_id']:$common_flag;

                    //common_detail
                    $condition_common_detail 					 = array();
                    $condition_common_detail['common_id'] 		 = $common_id;
                    $goods_common_detail = $goodsCommonDetailModel->getOneByWhere($condition_common_detail);

                    $itemDetail = $result['itemDetail'];
                    $field_row_common_detail 				 = array();
                    $field_row_common_detail['common_body']  = $itemDetail['detailHtml'];


                    $goodsImage = array();
                    $goodsImage[] = $itemDetail['picUrl1'];
                    $goodsImage[] = $itemDetail['picUrl2'];
                    $goodsImage[] = $itemDetail['picUrl3'];
                    $goodsImage[] = $itemDetail['picUrl4'];
                    $goodsImage   = array_filter($goodsImage);

                    if($goods_common_detail)
                    {
                        $common_detail_flag = $goodsCommonDetailModel->editCommonDetail($common_id,$field_row_common_detail);
                        check_rs($common_detail_flag,$rs_row);
                    }
                    else
                    {
                        $common_detail_flag = $goodsCommonDetailModel->addCommonDetail($field_row_common_detail,true);
                        check_rs($common_detail_flag,$rs_row);
                    }

                    $goodsImagesModel = new Goods_ImagesModel();

                    //删除原先的商品图片
                    $condition_goods_image 					= array();
                    $condition_goods_image['common_id'] 	= $common_id;
                    $goods_image_rows 						= $goodsImagesModel->getByWhere($condition_goods_image);
                    $images_id 								= array_keys($goods_image_rows);
                    $del_flag = $goodsImagesModel->removeImages($images_id);
                    check_rs($del_flag, $rs_row);

                    foreach($goodsImage as $k=>$val)
                    {
                        //平台目前只支持五张图片
                        if($k == 5)
                        {
                            break;
                        }

                        $image_data = array();
                        $image_data['shop_id']              = WY_WY::$shop_id;
                        $image_data['common_id']            = $common_id;
                        $image_data['images_image']         = $val;
                        $add_image_flag = $goodsImagesModel->addImages($image_data, true);
                        check_rs($add_image_flag,$rs_row);
                    }


                    $skuList = $result['skuList'];

                    $sku_row[$result['id']] = implode(',',array_column($skuList,'id'));

                    $common_spec_name   		= array();
                    $sku_spec_row               = array();
                    $common_spec_value  		= array();
                    $sku_price_row      		= array();


                    $itemSkuSpecValueList 	= array_column($skuList,'itemSkuSpecValueList','id');
                    $current_sku 			= current($itemSkuSpecValueList);
                    $sku_spec 				= array_column($current_sku,'skuSpec');
                    $sku_spec_name 			= array_column($sku_spec,'name');

                    if($sku_spec_name)
                    {
                        //取出规格名称，并为其赋值
                        $m = 163;
                        foreach($sku_spec_name as $sk=>$sn)
                        {
                            $common_spec_name[$m] = $sn;
                            $m++;
                        }
                        $common_spec_name_flip = array_flip($common_spec_name);

                        $skuSpecValue = array();
                        foreach($itemSkuSpecValueList as $sp=>$sv)
                        {
                            //先取出素有的规格值 、、所有
                            foreach($sv as $kk=>$vv)
                            {
                                $spec_name 	  = $vv['skuSpec']['name'];
                                $spec_id      = $common_spec_name_flip[$spec_name];

                                $skuSpecValue[$spec_id][] = $vv['skuSpecValue']['value'];
                            }
                        }

                        foreach($skuSpecValue as $kkk=>$vvv)
                        {
                            $skuSpecValue[$kkk] = array_unique($vvv);
                        }

                        $n = 163;
                        foreach($skuSpecValue as $kkkk=>$vvvv)
                        {
                            foreach($vvvv as $kkkkk=>$vvvvv)
                            {
                                unset($skuSpecValue[$kkkk][$kkkkk]);
                                $skuSpecValue[$kkkk][$n] = $vvvvv;
                                $n++;
                            }
                        }

                        //重构itemSkuSpecValueList
                        foreach($itemSkuSpecValueList as $rk=>$rv)
                        {
                            $item_goods_spec = array();

                            $spec_value_key = '';
                            foreach($rv as $dv)
                            {
                                $sku_spec_id = $common_spec_name_flip[$dv['skuSpec']['name']];

                                $specValName  	= $dv['skuSpecValue']['value'];
                                $specValRow  	= $skuSpecValue[$sku_spec_id];
                                $specValRowFlip = array_flip($specValRow);
                                $specValueId    = $specValRowFlip[$specValName];

                                $spec_value_key.=$specValueId;
                                $item_goods_spec[$specValueId] = $specValName;
                            }
                            $spec_value_key = "i_".$spec_value_key;


                            $sku_spec_row[$rk][$spec_value_key] = $item_goods_spec;
                        }

                        $common_spec_value = $skuSpecValue;
                    }


                    foreach($skuList as $k=>$v)
                    {
                        $condition_row 							= array();
                        $condition_row['goods_source'] 			= 1;
                        $condition_row['third_sku_id'] 			= $v['id'];

                        //goods_base
                        $goods_base = $goodsBaseModel->findOne($condition_row);

                        $field_row_base 						    = array();
                        $field_row_base['goods_price'] 		        = $v['channelPrice'];
                        $field_row_base['goods_market_price']       = $v['channelPrice'];
                        $field_row_base['goods_cost_price']         = $v['channelPrice']*0.8;
                        $field_row_base['common_id'] 			    = $common_id;
                        $field_row_base['third_spu_id'] 		    = $result['id'];        //网易商品spu
                        $field_row_base['goods_name'] 			    = $result['name'].$v['displayString'];
                        $field_row_base['cat_id']     			    = $cat_id;
                        $field_row_base['liruirtio']     		    = 20;
                        $field_row_base['goods_image']     		    = $result['listPicUrl']; //商品主图
                        $field_row_base['goods_spec']               = $sku_spec_row[$v['id']];

                        $sku_price_row[] = $v['channelPrice'];  //记录每个sku价格

                        if($goods_base)
                        {
                            $base_flag = $goodsBaseModel->edit($goods_base['goods_id'], $field_row_base, false);
                            //设置默认sku
                            $goodsBaseModel->getDefaultSku($goods_base['goods_id']);
                            check_rs($base_flag,$rs_row);
                        }
                        else
                        {
                            $field_row_base['goods_source'] 		= Api_GoodsInterface::WYGOODS;
                            $field_row_base['third_sku_id'] 		= $v['id'];
                            $field_row_base['goods_is_recommend']   = 1; 								        //商品是否推荐
                            $field_row_base['goods_is_shelves']     = Goods_CommonModel::GOODS_STATE_NORMAL;	//商品是否上架，上架

                            $base_flag = $goodsBaseModel->addBase($field_row_base,true);
                            //设置默认sku
                            $goodsBaseModel->getDefaultSku($base_flag);
                            check_rs($base_flag,$rs_row);
                        }
                    }

                    //更新sku库存
                    $skus = array_column($skuList,'id');
                    $common_stock = $this->getGoodsStock($skus);   //获取商品库存信息
                    

                    //更新商品spu表中商品价格
                    $spu_price = max($sku_price_row);
                    $field_row_common = array();
                    $field_row_common['common_price']       = $spu_price;
                    $field_row_common['common_stock']       = $common_stock;
                    $field_row_common['common_spec_name']   = $common_spec_name;
                    $field_row_common['common_spec_value']  = $common_spec_value;
                    $spu_price_flag = $goodsCommonModel->editCommon($common_id,$field_row_common,false);
                    check_rs($spu_price_flag,$rs_row);


                }

            }
        }*/

        return $sku_row;
    }


    //==========================3.商品SKU库存查询接口===============
    /*
     * 获取渠道能售卖的商品SKU的库存信息
     * @param  array $skuIds 商品sku_id Json序列化的skuId列表。示例："[\"10019005\",\"10038001\"]"，一次最多请求100个
    */
    /*public function getGoodsStock($skuIds = array())
    {
        $post_param		        = WY_WY::createPubParameter('yanxuan.inventory.count.get');

        $post_param['skuIds']   = json_encode($skuIds);
        $post_param['sign']     = WY_WY::getSign($post_param);
        $init_rs_goods_stock    = get_url(WY_WY::$router_url,$post_param);

        $common_stock = 0;

        if($init_rs_goods_stock['code'] == 200)
        {
            $stock_result = $init_rs_goods_stock['result'];
            $stock_result = json_decode($stock_result,true);

            if($stock_result)
            {
                $goods_stock = array_column($stock_result, 'inventory', 'skuId');

                $common_stock = array_sum($goods_stock);
                //更新库存信息

                //根据第三方商品sku_id 获取商城系统sku_id
                //更新goods_base表库存信息
                $goodsBaseModel = new Goods_BaseModel();
                $cond_row_sku                       = array();
                $cond_row_sku['third_sku_id:IN']    = array_keys($goods_stock);
                $goods_base_row                     = $goodsBaseModel->getByWhere($cond_row_sku);
                $goods_id_row                       = array_column($goods_base_row,'third_sku_id','goods_id');

                if($goods_id_row)
                {
                    foreach($goods_id_row as $key=>$value)
                    {
                        $field_row = array();
                        $field_row['goods_stock'] = $goods_stock[$value];

                        $flag = $this->edit($key,$field_row,false);
                    }
                }
            }
        }

        return $common_stock ;
    }*/




    //判断网易商品分类，获取平台对应的分类ID
    //网易严选商品二级分类
    public function getPlatGoodsCat($wy_third_cat_name)
    {
        $cond_row = array();
        $cond_row['wy_cat_name'] = $wy_third_cat_name;

        $goods_cat_row  = Base_ProductCategoryModel::getInstance()->findOne($cond_row);

        return $goods_cat_row;
    }


    /* 过滤数组，保留值为1的元素
     * 1，在PHP类中通过array_map函数回调内部方法时，类名称可以使用__CLASS__常量。推荐使用此常量，因为不论你类如何修改，这能保证最终结果都是正确的。
     * 2，无论回调方法是静态方法还是非静态方法，都可以通过__CLASS__常量指定。
     * 3，如果回调的方法是非静态类型，亦可通过$this伪变量指定。
     * 4，在PHP类中的array_map函数总是不能识别self伪变量。
     * WY_WY,self 皆可访问父类的常量成员？？
    */

    private static function showValueOne($value)
    {
        return $value == 1;
    }

    //过滤数组，保留值为0的元素
    private function showValueZero($value)
    {
        return $value == 0;
    }


}