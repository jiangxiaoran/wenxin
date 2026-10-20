
<link rel="stylesheet" type="text/css" href="<?=$this->css('store_list')?>" />

<?php
//todo筛选链接调整
function cal_url($assist_id, $assist_item_id)
{
    $query_row = $_GET;

    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);
    $query_row['assist'][$assist_id] = $assist_item_id;


    return url('Store', 'get', null, '', $query_row);
}

function cal_remove_url($assist_id)
{
    $query_row = $_GET;

    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);

    unset($query_row['assist'][$assist_id]);



    return url('Store', 'get', null, '', $query_row);
}

function srot_url($sidx, $sord)
{
    $query_row = $_GET;

    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);

    unset($query_row['product_unit_price']);
    unset($query_row['product_evaluation_num']);
    unset($query_row['product_add_time']);
    unset($query_row['product_sale_num']);
    unset($query_row['product_favorite_num']);


    $query_row['sidx'] = $sidx;
    $query_row['sord'] = $sord;

    return url('Store', 'get', null, '', $query_row);
}

function multi_url($key, $val)
{
    $query_row = $_GET;

    unset($query_row['ctl']);
    unset($query_row['met']);
    unset($query_row['typ']);
    unset($query_row['_pjax']);



    if ($val)
    {
        if (is_array($val))
        {
            foreach ($val as $item)
            {
                $query_row[$key][] = $item;
            }
        }
        else
        {
            $query_row[$key] = $val;
        }
    }
    else
    {
        unset($query_row[$key]);
    }


    return url('Store', 'get', null, '', $query_row);
}

?>

<div>
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
                <span class="navigation-pipe">&nbsp;</span>
                <span class="navigation_page"><?=__('店铺')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>

<div class="container">
    <div class="store-index">

        <div class="store-layout">
            <div class="store-sort-bar ">
                <div class="store-sort-wrap hide">
                    <div class="store-sort-array">
                        <ul class="sort-list">
                            <li class="selected">
                                <a href="<?=url('Store', 'lists', '', array('keyword'=>s('keyword')))?>" title="<?=$store_item['store_name']?>" title="默认排序">默认排序</a>
                            </li>
                            <li >
                                <a href="<?=url('Store', 'lists', '', array('keyword'=>s('keyword')))?>" title="点击按成交量从高到低排序">成交量</a>
                            </li>
                            <li >
                                <a href="<?=url('Store', 'lists', '', array('keyword'=>s('keyword')))?>" title="收藏量成交量从高到低排序">收藏量</a>
                            </li>
                        </ul>
                    </div>
                    <div class="store-sort-filter">
                        <div class="widget-label"> <span class="widget-label-txt" style="width:48px; text-align:right">所在地</span><i class="widget-label-arrow"></i> </div>
                        <div class="widget-location">
                            <style type="text/css">
                                .section .cancel-btn{
                                    color: #fff;
                                    display: block;
                                    float: left;
                                    height: 23px;
                                    padding: 0 10px;
                                    background: #f32613;
                                    line-height: 23px;
                                    cursor: pointer;
                                    -webkit-border-radius: 2px;
                                    -webkit-background-clip: padding-box;
                                    -moz-border-radius: 2px;
                                    -moz-background-clip: padding;
                                    border-radius: 2px;
                                    background-clip: padding-box;
                                }
                            </style>
                            <div class="section">
                                <div class="region">华北:</div>
                                <ul>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=1">北京</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=2">天津</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=3">河北</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=4">山西</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=5">内蒙古</a></li>
                                </ul>
                            </div>
                            <div class="section">
                                <div class="region">东北:</div>
                                <ul>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=6">辽宁</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=7">吉林</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=8">黑龙江</a></li>
                                </ul>
                            </div>
                            <div class="section">
                                <div class="region">华东:</div>
                                <ul>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=9">上海</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=10">江苏</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=11">浙江</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=12">安徽</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=14">江西</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=15">山东</a></li>
                                </ul>
                            </div>
                            <div class="section">
                                <div class="region">华南:</div>
                                <ul>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=13">福建</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=19">广东</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=20">广西</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=21">海南</a></li>
                                </ul>
                            </div>
                            <div class="section">
                                <div class="region">华中:</div>
                                <ul>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=16">河南</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=17">湖北</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=18">湖南</a></li>
                                </ul>
                            </div>
                            <div class="section">
                                <div class="region">西南:</div>
                                <ul>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=22">重庆</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=23">四川</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=24">贵州</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=25">云南</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=26">西藏</a></li>
                                </ul>
                            </div>
                            <div class="section">
                                <div class="region">西北:</div>
                                <ul>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=27">陕西</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=28">甘肃</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=29">青海</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=30">宁夏</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=31">新疆</a></li>
                                </ul>
                            </div>
                            <div class="section">
                                <div class="region">港澳台:</div>
                                <ul>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=32">台湾</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=33">香港</a></li>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=34">澳门</a></li>
                                </ul>
                            </div>
                            <div class="section">
                                <div class="region">海外:</div>
                                <ul>
                                    <li><a href="/index.php?act=search&op=store&keyword=&area_id=35">海外</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="search-store">
                    <style type="text/css">
                        .store-info-o .chat_online, .store-info-o .chat_offline{vertical-align: initial;}
                        .no-results { color: #AAA; padding: 200px 0; text-align: center;}
                    </style>
                    <ul>
                        <?php foreach($data['items'] as $store_item):?>
                            <li class="store-list">
                                <div class="store-left">
                                    <div class="store-info">
                                        <div class="store-img"><a href="<?=url('Store', 'get', '', array('store_id'=>$store_item['store_id']))?>" title="<?=$store_item['store_name']?>" target="_blank"><img src="<?=$store_item['store_logo']?>" alt="<?=$store_item['store_name']?>"></a></div>
                                        <div class="store-info-o">
                                            <p> <a class="store-name m-r-5" href="<?=url('Store', 'get', '', array('store_id'=>$store_item['store_id']))?>" title="<?=$store_item['store_name']?>" target="_blank"><?=$store_item['store_name']?></a>
                                                <span c_name="hou" member_id=""></span>
                                            </p>
                                            <p>所在地：<span><?=$store_item['store_area']?></span></p>
                                            <p>主营商品：<span class="store-major" title=""><?=$store_item['store_category_name']?></span></p>
                                        </div>
                                    </div>
                                    <div class="store-sever">
                                        <div class="store-volume hide">
                                            <span>销量<em>&nbsp;<?=$store_item['store_sales_num']?></em></span>
                                            <span>共有<em>&nbsp;<?=$store_item['store_product_num']?>&nbsp;</em>件商品</span>
                                        </div>
                                        <div class="store-privilege"> <em class="pf"></em>
                                            <div class="popup-storeinfo">
                                                <div class="popup-storeinfo-arrow"></div>
                                                <div class="popup-wrap">
                                                    <div class="ncs-detail-rate">
                                                        <dl>
                                                            <dt>店铺评分 </dt>
                                                            <dd>描述相符：5.0分</dd>
                                                            <dd>服务态度：5.0分</dd>
                                                            <dd>物流服务：5.0分</dd>
                                                        </dl>
                                                        <dl>
                                                            <dt>同类对比</dt>
                                                            <dd>
                                                                <div class="high"><span><i></i>高于</span>6%</div>
                                                            </dd>
                                                            <dd>
                                                                <div class="high"><span><i></i>高于</span>6%</div>
                                                            </dd>
                                                            <dd>
                                                                <div class="high"><span><i></i>高于</span>6%</div>
                                                            </dd>
                                                        </dl>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="fav-store"> <a class="store-collect" href="javascript:void(0)" data-store_id="<?=$store_item['store_id']?>"> <i class="icon fa fa-star-o"></i>收藏店铺 </a> </div>
                                </div>
                                <div class="store-right">
                                    <div class="warp">
                                        <div class="store-goods-container">
                                            <ul>
                                                <?php foreach($store_item['products'] as $product): ?>
                                                    <li class="store-goods"> <a class="goods" href="<?=url('Product', 'detail', 'item_id', array('item_id'=>$product['item_id']))?>" title="<?=$product['product_name']?>" target="_blank"><img src="<?=$product['product_image']?>" alt="<?=$product['product_name']?>"></a>
                                                        <div class="goods-info">
                                                            <p class="goods-name m-t-5"><a href="<?=url('Product', 'detail', 'item_id', array('item_id'=>$product['item_id']))?>" title="<?=$product['product_name']?>" target="_blank"><?=$product['product_name']?></a></p>
                                                            <p class="goods-price m-t-5"> <?php if($product['product_unit_price']):?><em>&yen;<?=$product['product_unit_price']?> </em><?php endif;?>   <?php if($product['product_unit_points']):?><em><?=$product['product_unit_points']?> 积分 </em> <?php endif;?><span>售出<em><?=$product['product_sale_num']?></em>件</span> </p>
                                                        </div>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach;?>
                    </ul>

                </div>

                <!-- ./view-product-list-->
                <div class="sortPagiBar">
                    <div class="bottom-pagination">
                        <nav>
                            <?php
                            $tmp = $_GET;
                            unset($tmp['page']);
                            echo Zero_Page::multipage($data['total'], $data['page'], $tmp);
                            ?>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$str = <<<JS_STRING
    $(function(){
        $(".store-privilege").hover(function(){
            $(this).find(".popup-storeinfo").show();
        },function(){
            $(this).find(".popup-storeinfo").hide();
        });
        $(".av-store a").click(function(){
            var store_id = $(this).attr('nc_data');
        });
    });
JS_STRING;
?>
<?php $this->lazyJsString($str) ?>
