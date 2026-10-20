<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
    .ui_c{
        width: 655px;
}
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="chain_item_id" id="chain_item_id"  placeholder="<?=__('')?>" autocomplete="off" />
                   
                <input type="hidden" class="form-control" name="chain_id" id="chain_id"  placeholder="<?=__('门店id')?>" autocomplete="off" />
                    
                <input type="hidden" class="form-control" name="store_id" id="store_id"  placeholder="<?=__('商店id')?>" autocomplete="off" />
                    
                <input type="hidden" class="form-control" name="item_id" id="item_id"  placeholder="<?=__('商品id')?>" autocomplete="off" />
                    
                <input type="hidden" class="form-control" name="product_id" id="product_id"  placeholder="<?=__('商品common_id')?>" autocomplete="off" />
                    
                <input type="hidden" class="form-control" name="product_image" autocomplete="off" />

               <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="product_name"><?=__('商品名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="product_name" id="product_name"  placeholder="<?=__('商品名称')?>" autocomplete="off"  readonly />
                    </div>
                </div>

               <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_img"><?=__('商品图片')?></label>
                    <div class="col-8">
                        <div class="inline">
                            <img id="product_image" data-placeholder="" width="100" height="100" data-toggle="tooltip" /></a>
                        </div>
                    </div>
                </div>
               <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="item_spec_name"><?=__('商品规格')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="item_spec_name" id="item_spec_name"  placeholder="<?=__('商品规格')?>" autocomplete="off"  readonly />
                    </div>
                </div>
                  <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="item_unit_price"><?=__('店铺售价')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="item_unit_price" id="item_unit_price"  placeholder="<?=__('店铺售价')?>" autocomplete="off"  readonly />
                    </div>
                </div>

                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_item_quantity"><?=__('门店库存')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_item_quantity" id="chain_item_quantity"  placeholder="<?=__('门店库存')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="chain_item_unit_price"><?=__('门店售价')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="chain_item_unit_price" id="chain_item_unit_price"  placeholder="<?=__('请设置商品门店售价')?>" autocomplete="off" />
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('modules/chain/chain_item')?>"></script>