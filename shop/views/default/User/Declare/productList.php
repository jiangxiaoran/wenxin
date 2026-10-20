

<style>
    .image_list .image_item{
        height: 50px;
        width: auto;
        margin: auto;
        display: block;
    }
    .shop_name {
        display: block;
        margin-bottom: 6px;
        font-size: 12px;
        color: #999;
        padding: 0 3px;
        line-height: 20px;
    }
    .input-serach{
        border: 1px solid #e13c41;
        width: 450px;
        height: 45px;
        margin-left: 30%;
        padding-left: 15px;
        display: inline-block;
        float: left
    }
    .btn-search {
        display: inline-block;
        width: 50px;

        height: 45px;
        background-color: #e13c41;
        float: left;
        background-image: url(<?=($this->img( 'header_search.png'));?>);
        background-position: center center;
        background-size: 50%;
        background-repeat: no-repeat;
        border-top-right-radius: 5px;
        border-bottom-right-radius: 5px;
    }
</style>



<div class="lists wrap clearfix">

    <div >
        <input type="text" class="input-serach" id="keywords" name="keywords" value="" style="border-right: none" placeholder="请输入关键词">
        <button  class="btn-search"></button>
    </div>
    <div class="right_goods" style="width: 100%;">


        <div class="center_column clearfix" id="center_column">
<!--            --><?php //if ($data['items']):?>
                <div id="view-product-list" class="view-product-list clearfix">
                    <ul class="goods_list">
<!--                        --><?php //foreach ($data['items'] as $item): ?>
<!--                            <li class="goods_item">-->
<!--                                <div class="goods_wrap">-->
<!--                                    <div class="p-img">-->
<!---->
<!--                                        <a  class="item_link"  href="--><?//= url('Product', 'detail', '',
//                                            'item_id=' . $item['item_id']) ?><!--">-->
<!--                                            <img class="img-responsive" data-original="--><?//=img($item['product_image'], 268, 268)?><!--"/>-->
<!--                                        </a>-->
<!--                                    </div>-->
<!--                                    <div class="p-name">-->
<!--                                        --><?//= @$item['product_name'] ?>
<!--                                    </div>-->
<!--                                    <div class="store-item">-->
<!--                                        --><?//=@$item['store_name'] ?>
<!--                                    </div>-->
<!---->
<!--                                    <div class="p-price">-->
<!--                                        <span class="now_price"><i>¥</i><span>--><?//=@$item['product_unit_price'] ?><!--</span></span>-->
<!--                                        <span class="cart add-to-cart"><a title="--><?//=__('选择')?><!--" href="#add" data-item_id="--><?//=$item['item_id']?><!--">--><?//=__('加入购物车')?><!--</a></span>-->
<!--                                    </div>-->
<!---->
<!---->
<!--                                </div>-->
<!--                            </li>-->
<!---->
<!--                        --><?php //endforeach; ?>
                    </ul>
                </div>

                <div class="sortPagiBar">
                    <div class="bottom-pagination" style="float: left;margin-left: 30%">
                        <nav class="page">
<!--                            --><?php
//                            $tmp = $_GET;
//                            $item=$_POST;
//                            if($item['keywords'])
//                            {
//                                $tmp['keywords']=$item['keywords'];
//                            }
//                            unset($tmp['page']);
//                            echo Zero_Page::multipage($data['total'], $data['page'], $tmp);
//                            ?>
                        </nav>
                    </div>
                </div>
            <div class="form-section text-center address col-xs-12" style="text-align: center" >
                <a class="btn btn-primary add"  id="productSelect"  title="<?=__('确认选择')?>" href="#" ><?=__('确认选择')?></a>
            </div>

<!--            --><?php //else:?>
                <div class="no_content" style="display: none"><p><?=__('对不起，对应商品分类或筛选组合下没有商品!')?></p></div>
<!--            --><?php //endif;?>
        </div>
    </div>
</div>


<?php $this->lazyJs('declare_product_list', true) ?>
