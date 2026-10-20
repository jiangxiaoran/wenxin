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

   
<style type="text/css">
    .store-collect .iconfont {  display:none; }
    .store-collect .fa-fw{  display:none; }
    .favorite .fa-star-o{ display:none !important; }
    .favorite  .fa-fw{  display:inline-block !important; }
    .filter_list dd {
        float: left;
        width: 1098px;
        padding-right:0px;
        position: relative;
        overflow: hidden;
        position: relative;
    }

    .filter_list .active{
        background-color: #FFA500;
        border:dotted 1px #FFA500;
        border-radius: 4px;
        color:#fff;

    }

    .section .cancel-btn{color: #fff;display: block;float: left;height: 23px;padding: 0 10px;background: #f32613;line-height: 23px;
        cursor: pointer;
        -webkit-border-radius: 2px;
        -webkit-background-clip: padding-box;
        -moz-border-radius: 2px;
        -moz-background-clip: padding;
        border-radius: 2px;
        background-clip: padding-box;
    }
    .store-info-o .chat_online, .store-info-o .chat_offline{vertical-align: initial;}
    .no-results { color: #AAA; padding: 200px 0; text-align: center;}
</style>


<style>
    body, td, input, textarea, select, button {
        color: #666;
        font-size: 12px ;
    }
    .shop-info {
       position: relative;
        background-color: #F9F9F9;
        margin-right: 10px;
        width: 100%;
        height: 220px;
        overflow: hidden;
    }
    .shop-info .shop-tit {
        position: relative;
        width: 100%;
        height: 160px;
        overflow: hidden;
        float: left;
        background-color: #ebebeb;
        padding: 20px;
    }
    .img-center {
        position: relative;
        width: 35px;
        height: 35px;
    }
    .shop-info .shop-tit .shop-logo {
        position: absolute;
        top: 40%;
        left: 50%;
        max-width: 35px;
        max-height: 35px;
        overflow: hidden;

    }
    .shop-info .shop-tit .shop-name {
        font-size: 14px;
        font-weight: bold;
        color: #333;
        max-width: 172px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
        margin-top: 10px;
        padding-left:45px;
    }
    .shop-info .shop-tit .detail {
        margin-left:2px;
        width: 100%;
        position: relative;
        margin-top: 15px;
    }
    .shop-info .shop-tit .shop-extend {
        margin-top: 15px;
    }
    .shop-info .shop-tit .shop-extend label {
        float: left;
    }
    .btn-link {
        color: #0579c6;
    }
    .shop-info .shop-tit .evaluate {
        margin-top: 5px;
    }
    .shop-info .shop-tit .evaluate label {
        position: relative;
        color: #999;
    }
    .shop-info .shop-tit .evaluate span {
        position: relative;
        width: 250px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .shop-info .shop-tit .like {
        margin-top: 5px;
        color: #999;
        width: 200px;
        overflow: hidden;
    }
    .shop-info .shop-tit .like {
        width: 300px;
    }

    .shop-info .shop-tit .like .num {
        color: #666;
        margin-left: 4px;
    }
    .shop-info .assess {
        float: left;
        overflow: hidden;
        margin: 13px 10px 0px;
        display: inline-block;
    }
    .shop-info .assess li {
        float: left;
        width: 99px;
        text-align: center;
        border-right: 1px #ccc dotted;
    }
    .shop-info .assess li .assess-score {
        margin-top: 4px;
        color: #d90311;
    }
    .shop-info .assess li .assess-score span {
        margin-right: 5px;
    }
    .search-store ul .store-list .store-left .fav-store {
        position: absolute;
        top: 20px;
        right: 10px;
        text-align: center;
        z-index: 999;
    }
</style>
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


<?php  if($data['cateLists']): ?>
<div class="wrap clearfix">
    <div class="filter_con">
        <div class="filter_con_wrap">
            <dl class="filter_list clearfix">
                <dt>店铺类目：</dt>
                <dd>
                    <?php  foreach($data['cateLists'] as $k=>$v): ?>
                    <a data-pjax="#page-container" class="<?=s('store_category_id') == $v['store_category_id']?'active':''?>"
                       href="<?=url('Store', 'lists', '', array('store_category_id'=>$v["store_category_id"]))?>"><?=$v["store_category_name"]?></a>
                    <?php endforeach; ?>

                </dd>
            </dl>
        </div>
    </div>
</div>
<?php endif; ?>


<div class="container">
    <div class="store-index">

        <div class="store-layout">
            <div class="store-sort-bar ">
                <div class="store-sort-wrap ">
                    <div class="store-sort-array">
                        <ul class="sort-list">
                            <li  <?php  if(s("sord") == 'default' || empty(s("sord"))): ?>  class="selected"  <?php endif;?> >
                                <a  data-pjax="#page-container"   href="<?=url('Store', 'lists', '', array('sord'=>'default','sidx'=>'asc'))?>"  title="默认排序">默认排序</a>
                            </li>
                            <li  <?php  if(s("sord") == 'sales'): ?>  class="selected"  <?php endif;?> >
                                <a data-pjax="#page-container"   href="<?=url('Store', 'lists', '', array('sord'=>'sales','sidx'=>'DESC'))?>" title="点击按成交量从高到低排序">成交量</a>
                            </li>
                            <li  <?php  if(s("sord") == 'collect'): ?>  class="selected"  <?php endif;?> >
                                <a data-pjax="#page-container"   href="<?=url('Store', 'lists', '', array('sord'=>'collect','sidx'=>'DESC'))?>" title="收藏量成交量从高到低排序">收藏量</a>
                            </li>
                        </ul>
                    </div>
                    <div class="store-sort-filter" style="display: none;" >
                        <div class="widget-label"> <span class="widget-label-txt" style="width:48px; text-align:right">所在地</span><i class="widget-label-arrow"></i> </div>
                        <div class="widget-location">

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
                <div class="search-store"  id="page-container">

                    <ul>
                        <?php foreach($data['items'] as $store_item):?>
                            <li class="store-list">
                                <div class="store-left">

                                    <div class="shop-info">
                                        <div class="shop-tit">
                                            <a class="img-center" href="<?=url('Store', 'get', '', array('store_id'=>$store_item['store_id']))?>" target="_blank" title="<?=$store_item['store_name']?>">
                                                <img src="<?=$store_item['store_logo']?>"  alt="<?=$store_item['store_name']?>"  class="shop-logo">
                                            </a>
                                            <a href="<?=url('Store', 'get', '', array('store_id'=>$store_item['store_id']))?>" target="_blank" title="<?=$store_item['store_name']?>">
                                                <p class="shop-name"><?=$store_item['store_name']?></p>
                                            </a>
                                            <div class="detail">
                                                <div class="evaluate">
                                                    <label>所在地：</label>
                                                    <span><?=$store_item['store_area']?></span>
                                                </div>
                                                <div class="evaluate">
                                                    <label>主营：</label>
                                                    <span><?=$store_item['store_category_name']?></span>
                                                </div>
                                                <p class="like">
                                                    <span>销量： <span class="num"><?=$store_item['store_sales_num']?></span>
                                                    <span>共 <span class="num"><?=$store_item['store_product_num']?></span>件宝贝 </span>
                                                </p>
                                                <div class="evaluate">
                                                    <label>好评率：</label>
                                                    <span><?=$store_item['store_evaluation_rate']?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <ul class="assess">
                                            <li>
                                                <p class="assess-name">描述相符</p>
                                                <p class="assess-score ">
                                                    <span class="average"><?=$store_item['store_desccredit']?></span>
                                                </p>
                                            </li>
                                            <li>
                                                <p class="assess-name">服务态度</p>
                                                <p class="assess-score ">
                                                    <span class="average"><?=$store_item['store_servicecredit']?></span>
                                                </p>
                                            </li>
                                            <li>
                                                <p class="assess-name">发货速度</p>
                                                <p class="assess-score ">
                                                    <span class="average"><?=$store_item['store_deliverycredit']?></span>
                                                </p>
                                            </li>
                                        </ul>

                                        <?php
                                        if($store_item['store_is_favorite']) {
                                            ?>
                                            <div class="fav-store">
                                                <a class="store-collect  favorite" href="javascript:void(0)" data-store_id="<?= $store_item['store_id'] ?>"><i class="fa fa-heart fa-fw"></i>已关注</a>
                                            </div>
                                            <?php
                                        }
                                        else {
                                            ?>

                                            <div class="fav-store"><a class="store-collect" href="javascript:void(0)"
                                                                      data-store_id="<?= $store_item['store_id'] ?>"> <i
                                                            class="icon fa fa-star-o"></i>关注店铺 </a></div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                  

                                </div>
                                <div class="store-right">
                                    <div class="warp">
                                        <div class="store-goods-container">
                                            <ul>
                                                <?php foreach($store_item['products'] as $product): ?>
                                                    <li class="store-goods"> <a class="goods" href="<?=url('Product', 'detail', 'item_id', array('item_id'=>$product['item_id']))?>" title="<?=$product['product_name']?>" target="_blank"><img src="<?=img($product['product_image'], 268, 320)?>" alt="<?=$product['product_name']?>"></a>
                                                        <div class="goods-info">
                                                            <p class="goods-name m-t-5"><a href="<?=url('Product', 'detail', 'item_id', array('item_id'=>$product['item_id']))?>" title="<?=$product['product_name']?>" target="_blank"><?=$product['product_name']?></a></p>
                                                            <p class="goods-price m-t-5"> <?php if($product['product_unit_price']):?><em>&yen;<?=$product['product_unit_price']?> </em><?php endif;?>  <span>售出<em><?=$product['product_sale_num']?></em>件</span> </p>
<!--                                                            --><?php //print_r($data['product_rows'] );echo "12312432342352525525";?>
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
        
        
        $.ajax({
                url:  ApiUrl + '/index.php?ctl=Store&met=staticstore&typ=json',
                method: 'POST',
                dataType: 'json',
                data: {  },
                success: function (resp)
                {
                    
                }
            });
        
        
        
    });
    $('body').removeClass("Store");
JS_STRING;
?>
<?php $this->lazyJsString($str) ?>
