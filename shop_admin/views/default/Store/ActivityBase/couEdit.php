<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="activity_id" id="activity_id"  placeholder="<?=__('活动编号')?>"  autocomplete="off" />
                   
                <input type="hidden" class="form-control" name="activity_type_id" id="activity_type_id"  placeholder="<?=__('活动类型')?>"  autocomplete="off" />
                   

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_name"><?=__('活动名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_name" id="activity_name"  placeholder="<?=__('活动名称')?>"  autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_starttime"><?=__('活动开始时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_starttime" id="activity_starttime" readonly placeholder="<?=__('活动开始时间')?>"  autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_endtime"><?=__('活动结束时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_endtime" id="activity_endtime" readonly placeholder="<?=__('活动结束时间')?>"  autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_rule"><?=__('活动规则')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_rule" id="activity_rule"  placeholder="<?=__('不检索{rule_id')?>"  autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row clearfix" style="margin:15px 0 0">

                    <label class="col-3 col-form-label" for="photos_area"><?=__('活动商品')?></label>
                    <div class="col-8">

                        <div id="photos_area" class="photos_area" style="position: relative;width:100%">
                                    <span id="append">

                                                <span class="item" id="" style="">
                                                        <a class="picture_delete">×</a>
    <!--                                                    <input type="hidden" name="item_ids_recommend[--><?//=$k?><!--][item_id]" value="--><?//=$item['item_id']?><!--">-->
    <!--                                                    <input type="hidden" name="item_ids_recommend[--><?//=$k?><!--][item_name]" value="--><?//=$item['item_name']?><!--">-->
    <!--                                                    <input type="hidden" name="item_ids_recommend[--><?//=$k?><!--][product_image]" value="--><?//=$item['product_image']?><!--">-->
    <!--                                                    <input type="hidden" name="item_ids_recommend[--><?//=$k?><!--][item_unit_price]" value="--><?//=$item['item_unit_price']?><!--">-->

                                                        <img src="" alt="1500538796909050.jpg">
                                                        <span></span>
                                                    </span>

                                    </span>

                            <a class="cover_btn  product-item-search" id="product-item-search" style="z-index: 1;"><span>+</span></a>
                        </div>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_type"><?=__('参与类型')?></label>
                    <div class="col-8">
                        <label title="<?=__('免费参与')?>" for="activity_type_1" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="activity_type_1" name="activity_type" value="1" type="radio"  ><?=__('免费参与')?></label>
                        <label title="<?=__('积分参与')?>" for="activity_type_2" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="activity_type_2" name="activity_type" value="2" type="radio"  ><?=__('积分参与')?></label>
                        <label title="<?=__('购买参与')?>" for="activity_type_3" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="activity_type_3" name="activity_type" value="3" type="radio"  ><?=__('购买参与')?></label>
                    </div>
                </div>


            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('controllers/store/store_activity_base')?>"></script>
<script>
    $(document).on('click', '.product-item-search', function(e){
        e.preventDefault();
        filterProductItem(function (ids, obj)
        {
//            console.log(obj);
            var html = '';
            for(var i=0; i<ids.length; i++)
            {
                var item = obj[ids[i]];

                var tmp =  '<span class="item" id=""><a class="picture_delete">×</a>'
                    + '<input type="hidden" name="activity_item_id['+ item.item_id +'][item_id]" value="' + item.item_id + '">'
                    + '<input type="hidden" name="activity_item_id['+ item.item_id +'][item_name]" value="' + item.item_name + '">'
                    + '<input type="hidden" name="activity_item_id['+ item.item_id +'][product_image]" value="' + item.product_image + '">'
                    + '<input type="hidden" name="activity_item_id['+ item.item_id +'][item_unit_price]" value="' + item.item_unit_price + '">'
                    + '<img src="'+ item.product_image +'" alt="1500538796909050.jpg"> '
                    + ' <span>' + item.item_name + '</span></span>';

                html += tmp ;

            }

            $('#append').append(html);

        }, [], 'seller')
    });


    $(document).on('click', '.picture_delete', function(){

        var that = $(this);
        that.parent().remove();

    });

</script>
