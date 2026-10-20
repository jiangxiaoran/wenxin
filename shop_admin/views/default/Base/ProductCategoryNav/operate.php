<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<?php

if (isset($data['nav_row']['category_ids_recommend']) && $data['nav_row']['category_ids_recommend']) {
    $ids = array_column($data['nav_row']['category_ids_recommend'], 'category_id');

    foreach ($data['nav_row']['category_ids_recommend'] as $datum)
    {
        $ids_temp = array_column($datum['sub'], 'category_id');

        $ids = array_merge($ids, $ids_temp);

    }
}
?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
        min-height: 200px;
    }
</style>
<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<script src="<?=$this->js('plugins/icheck/icheck.min', true)?>"></script>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content" style="padding-top: 10px;">
        <div class="row">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal"   style="background-color: #fff;padding: 30px;">
                <input type="hidden" name="action" value="<?=s('action')?>">

                <div class="form-section">
                    <input type="hidden" name="category_id" value="<?=i('category_id')?>">
                    <input type="hidden" name="temp_type" value="<?=i('temp_type')?>">
                    
                   <input type="hidden" name="category_type" value="<?=i('category_type')?>">
                    <?php if($data['nav_row']['temp_type'] == 1){?>
                        <?php foreach($data['cat_row']  as  $v):?>

                            <div class="form-group">
                                <label class="col-sm-2"><input type="hidden" name="category_ids_recommend[]" value="<?=$v['category_id']?>" id="" class="select_all" data-type="" ><?=$v['category_name']?></label>
                                <div class="col-sm-10">
    
                                    <?php foreach($v['sub'] as $category):?>

                                        <input class="icheck" type="checkbox" id="category_ids_recommend[<?=$category['category_id']?>]"  name="category_ids_recommend[]" value="<?=$category['category_id']?>" <?= @in_array($category['category_id'], $ids)?'checked':''?> >
                                        <label for="category_ids_recommend[<?=$category['category_id']?>]"><?= $category['category_name'] ?></label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="form-group-separator"></div>
                            
            
                        <?php endforeach;?>
                    <?php }else{ ?>

                        <div class="form-section clearfix" style="margin:15px 0 0">

                            <div id="photos_area" class="photos_area" style="position: relative;width:100%">
                                <span id="append">
                                    <?php if($data['nav_row']['item_ids_recommend']):?>
                                        <?php foreach($data['nav_row']['item_ids_recommend'] as $k => $item):?>
                                            <div class="item" id="" style="">
                                                <a class="picture_delete">×</a>
                                                <input type="hidden" name="item_ids_recommend[<?=$k?>][item_id]" value="<?=$item['item_id']?>">
                                                <input type="hidden" name="item_ids_recommend[<?=$k?>][item_name]" value="<?=$item['item_name']?>">
                                                <input type="hidden" name="item_ids_recommend[<?=$k?>][product_image]" value="<?=$item['product_image']?>">
                                                <input type="hidden" name="item_ids_recommend[<?=$k?>][item_unit_price]" value="<?=$item['item_unit_price']?>">

                                                <img class="img img-responsive" src="<?=$item['product_image']?>" title="<?=$item['item_name']?>" alt="<?=$item['item_name']?>">
                                                <div  title="<?=$item['item_name']?>" style="overflow:hidden;white-space:nowrap;text-overflow:ellipsis;"><?=$item['item_name']?></div>
                                            </div>
                                        <?php endforeach;?>
                                    <?php endif;?>
                                </span>

                                <a class="cover_btn  product-item-search" id="product-item-search" style="z-index: 1;"><span>+</span></a>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= $this->js('img-upload')?>"></script>
<script src="<?=$this->js('controllers/base/base_product_category_nav')?>"></script>
<script>
    $(document).on('click', '.product-item-search', function(e){
        e.preventDefault();
        filterProductItem(function (ids, obj)
        {
//            console.log(obj);
            // var html = '';
            // for(var i=0; i<ids.length; i++)
            // {
            //     var item = obj[ids[i]];

            //     var tmp =  '<span class="item" id=""><a class="picture_delete">×</a>'
            //              + '<input type="hidden" name="item_ids_recommend['+ item.item_id +'][item_id]" value="' + item.item_id + '">'
            //              + '<input type="hidden" name="item_ids_recommend['+ item.item_id +'][item_name]" value="' + item.item_name + '">'
            //              + '<input type="hidden" name="item_ids_recommend['+ item.item_id +'][product_image]" value="' + item.product_image + '">'
            //              + '<input type="hidden" name="item_ids_recommend['+ item.item_id +'][item_unit_price]" value="' + item.item_unit_price + '">'
            //              + '<img src="'+ item.product_image +'" alt="'+item.item_name +'"> '
            //              + ' <span>' + item.item_name + '</span></span>';

            //     html += tmp ;

            // }

            // $('#append').append(html);

        })
    });


    $(document).on('click', '.picture_delete', function(){

        var that = $(this);
        that.parent().remove();

    });


</script>
<script>
    $(function(){

        $('#category_image_src').attr('src',$('#category_image').val());

    })
</script>


