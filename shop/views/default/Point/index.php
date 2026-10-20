<?php if (!defined('ROOT_PATH')) exit('No Permission');
include_once TPL_DEFAULT_PATH . '/Page/index.php';
?>

<?php
$activity_state = i('activity_state');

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

    return url('Point', 'index', null, '', $query_row);
}
?>

    <style>
        .content {
            padding: 0px 0 0px;
            background: white;
        }

        .page-heading{margin-bottom:15px;}
        .product-list.list li .product-container{border:1px solid #eaeaea;width: 328px;}
        .filter-list a{display: inline-block;height:30px;}
        .filter-list a.active{border-bottom:3px solid #ff6700;}
    </style>

    <div class="content"><!--content-->
        <div class="container">
            <div class="filter-box">
                <?php if ($data['items']):?>
                    <!-- view-product-list-->
                    <div  id="view-product-list" class="view-product-list">
                        <h2 class="page-heading">
                            <span class="page-heading-title"><?=__('热门优惠券')?></span>
                        </h2>
                        <ul class="display-product-option">
                            <li>
                                <a href="<?= url('Point', 'voucher')?>"><?=__('更多')?>>></a>
                            </li>
                        </ul>

                        <ul class="row product-list list" id="voucher-list">
                            <?php foreach ($data['items'] as $voucher): ?>
                                <?php if ($voucher['activity_state']) : ?>
                                    <li class="col-xs-12 col-sm-6 col-md-4 product-item">
                                        <div class="product-container">
                                            <div class="left-block figure-img" style="width: 45%; padding: 10px;">
                                                <p class="store"  style="text-align: center;margin: 0px 0 6px 0;line-height:30px;">&nbsp;<?=$voucher['activity_name']?></p>
                                                <img class="img-responsive" src="<?=img($voucher['activity_rule']['voucher_image'], 120, 100)?>"/>
                                            </div>
                                            <div class="right-block"  style="width: 55%;margin-top: 0px;position: relative;">
                                                <div class="info-orther point-voucher">
                                                    <dl class="value">
                                                        <dt>&yen;<em><?= $voucher['activity_rule']['voucher_price'] ?></em></dt>
                                                        <dd class="time"><?=__('购物满')?> <?= $voucher['activity_rule']['requirement']['buy']['subtotal'] ?> <?=__('元')?><?=__('可用')?></dd>
                                                        <dd class="time"><?=__('有效期至')?> <?= date('Y-m-d H:i:s', strtotime($voucher['activity_endtime'])) ?></dd>
                                                    </dl>
                                                    <div class="point">
                                                        <p class="required">
                                                            <?php if($voucher['activity_rule']['requirement']['points']['needed']==0){ ?>
                                                                <?=('免费兑换')?>
                                                            <?php } ?>
                                                            <?php if($voucher['activity_rule']['requirement']['points']['needed']!=0){ ?>
                                                                <?=__('需')?> <em><?= $voucher['activity_type'] == StateCode::GET_VOUCHER_BY_POINT ? $voucher['activity_rule']['requirement']['points']['needed'] : 0 ?></em> <?=__('积分')?>

                                                            <?php } ?>

                                                        </p>
                                                        <p><em><?= isset($voucher['activity_rule']['voucher_quantity_use']) ? $voucher['activity_rule']['voucher_quantity_use'] : 0?></em> <?=__('人')?><?=__('已兑换')?></p>
                                                    </div>
                                                    <?php if($voucher['if_gain']==1){ ?>
                                                        <div data-activity_id='<?= $voucher['activity_id'] ?>' class="btn btn-primary btn-xs J_getVoucher" style="position: absolute; right: 10px;bottom:10px;">
                                                            <?= __('立即领取') ?>
                                                        </div>
                                                    <?php } ?>
                                                    <?php if ($voucher['if_gain']==2) { ?>
                                                        <div data-activity_id='<?= $voucher['activity_id'] ?>' class="btn btn-primary btn-xs J_getVoucher disabled" style="position: absolute; right: 10px;bottom:10px;">
                                                            <?= __('已经领取') ?>
                                                        </div>
                                                    <?php } ?>
                                                    <?php if ($voucher['if_gain']==3) { ?>
                                                        <div data-activity_id='<?= $voucher['activity_id'] ?>' class="btn btn-primary btn-xs J_getVoucher disabled" style="position: absolute; right: 10px;bottom:10px;">
                                                            <?= __('已经领光啦') ?>
                                                        </div>
                                                    <?php } ?>

                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                        <!-- ./PRODUCT LIST -->
                    </div>
                <?php endif;?>
            </div>
        </div>
    </div>

    <link rel="stylesheet" type="text/css" href="<?=$this->css('voucher')?>" />
    <link rel="stylesheet" type="text/css" href="<?=$this->css('point')?>" />

    <div class="container">
        <div class="filter-box">
            <?php
            $category_id = i('category_id', 0);
            if (isset($data['category']) && $data['category']):?>
                <div class="filter-list-wrap">
                    <dl class="filter-list clearfix">
                        <dd>
                            <a class="<?= $category_id ? '' : 'active' ?>"
                               data-pjax="#page-container"
                               href="<?=multi_url('category_id', 0)?>">
                                <?=__('全部商品')?>
                            </a>
                        </dd>
                        <?php foreach ($data['category'] as $category_row):?>
                            <dd>
                                <a class="<?= $category_id==$category_row['category_id']? 'active' : '' ?>"
                                   data-pjax="#page-container"
                                   href="<?=multi_url('category_id', $category_row['category_id'])?>">
                                    <?=$category_row['category_name']?>
                                </a>
                            </dd>
                        <?php endforeach; ?>
                    </dl>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div style="display: none">
        <div class="container columns">
            <!-- breadcrumb -->
            <div class="breadcrumb clearfix">
                <?php if (isset($data['cat']) && $data['cat']):?>
                    <?php foreach ($data['cat'] as $cat_row):?>
                        <span class="navigation-pipe">&nbsp;</span>
                        <span class="navigation_page"><a class="home" href="<?=multi_url('category_id', $cat_row['category_id'])?>" data-pjax="#page-container" title="<?=$cat_row['category_name']?>"><?=$cat_row['category_name']?></a></span>
                    <?php endforeach;?>
                <?php else:?>
                <?php endif;?>
                <h2 class="page-heading">
                    <span class="page-heading-title"><?=__('全部商品')?></span>
                </h2>
            </div>
            <!-- ./breadcrumb -->
        </div>
    </div>

    <div class="content">
        <div class="container">
            <div class="cat-filter-list-box clearfix hide">
                <ul class="type-list">
                    <style>
                        .type-list li a:hover div.icheckbox_square-red {
                            background-position: -24px 0
                        }
                    </style>
                    <li>
                        <a data-pjax="#page-container"  href="<?=multi_url('activity_state', i('activity_state')==1 ? 0 : 1)?>"><div class="icheckbox_square-red <?=(i('activity_state')==1 ? 'checked' : '')?>" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div>&nbsp;&nbsp;仅显示可兑换商品</a>
                    </li>
                </ul>
            </div>
            <div class="jmys-exchange-list">
                <div class="box_bd clearfix"><div class="J_ss_list_wrapper ss_list_wrapper">
                        <!--                    --><?php //echo "<pre>";print_r($data); ?>
                        <ul class="J_ss_list ss_list clearfix">

                            <?php if ($data['product_rows']) :?>
                                <?php foreach ($data['product_rows'] as $k=>$item) :?>

                                    <li class="J_ss_item ss_item ss_item_16">
                                        <div class="ss_item_pic">
                                            <a href="<?= url('Point', 'detail', '', array('product_id'=> $item['product_id'], 'item_id'=> $item['item_id'])) ?>" target="_blank" class="ss_item_pic_lk" clstag="h|keycount|2016|13b016">
                                    <span class="goodsSldImgcenter">
                                        <img  data-original="<?=img($item['product_image'], 268, 268)?>" alt="<?= $item['item_name']?>" title="<?= $item['item_name']?>" class="ss_item_img" >
                                    </span>
                                            </a></div>
                                        <p class="ss_item_name"><?= $item['item_name']?></p>
                                        <p class="ss_item_price">
                                            <span class="mod_price ss_item_price_new"><span style="color:#f10214!important"><?=__('积分')?><?= $item['activity_points_num'] ?></span></span>
                                            <span class="mod_price ss_item_price_origin"> + ¥<?= $item['activity_item_price'] ?>元</span>
                                        <span class="mod_price ss_item_price_origin"><del>¥<?= $item['item_sale_price'] ?></del></span></p>

                                        <p class="exchangeSldNum"><?=__('剩余')?> <?=$item['activity_points_product_num']?></p>
                                        <div class="more_find"><div class="more_find_btn"><a href="<?= url('Point', 'detail', '', array('product_id'=> $item['product_id'], 'item_id'=> $item['item_id'])) ?>"><?=__('立即兑换')?></a></div></div>
                                    </li>
                                <?php endforeach;?>
                            <?php endif;?>
                        </ul>
                    </div>

                    <div class="sortPagiBar">
                        <div class="bottom-pagination">
                            <nav>
                                <?php
                                $tmp = $_GET;
                                $item=$_POST;
                                if($item['keywords'])
                                {
                                    $tmp['keywords']=$item['keywords'];
                                }
                                //echo "<pre>";print_r($tmp);die;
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

    <script type="text/javascript">
        // 定义高度的方法
        
        function   setHeight(){
            var height = 45 ;
            var length = $(".filter-list-wrap-toggled dl.filter-list").find("dd").length;
            if(length >0){
                var  num =  Math.ceil(length / 6) ;
                var height = num * 45 ;

            }else{

            }
            $("dl.filter-list").css({"height":height+"px"});
        }


        setTimeout(function () {

            function filterThumbList(a)
            {
                var i, o, s = a;
                return 0 === s.length ? s : s.length > 1 ? (s.each(function ()
                {
                    filterThumbList($(this))
                }),
                    s) : (s.addClass("filter-list-row-" + Math.ceil(s.find("dd").length / 6)),
                    i = s.closest(".filter-list-wrap"),
                    o = $('<a class="more J_filterToggle" href="javascript: void(0);"><?=__("更多")?><i class="fa fa fa-chevron-down"></i></a>').appendTo(i),
                    void o.on("click", function ()
                    {
                        i.toggleClass("filter-list-wrap-toggled");
                         setHeight();
                    }))
            }

            var $filter_list = $(".filter-list");

            filterThumbList($filter_list.filter(function ()
            {
                return $(this).find("> dd").length > 6
            }));

        }, 1000);
    </script>
<?php $this->lazyJs('list_voucher') ?>