<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>

<div>

</div>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="input-text form-control" name="warehouse_item_id" id="warehouse_item_id"  placeholder="<?=__('仓库商品id')?>" autocomplete="off" />
                <div class="form-section">
                    <label class="input-label" for="product_id"><?=__('商品id（冗余）')?></label>
                    <input type="text" class="input-text form-control" name="product_id" id="product_id"  placeholder="<?=__('商品id（冗余）')?>" autocomplete="off" />
                </div>
                <div class="form-section">
                    <label class="input-label" for="unit_id"><?=__('商品单位id（冗余）')?></label>
                    <input type="text" class="input-text form-control" name="unit_id" id="unit_id"  placeholder="<?=__('商品单位id（冗余）')?>" autocomplete="off" />
                </div>
                <div class="form-section">
                    <label class="input-label" for="item_id"><?=__('goods_info_id')?></label>
                    <input type="text" class="input-text form-control" name="item_id" id="item_id"  placeholder="<?=__('goods_info_id')?>" autocomplete="off" />
                </div>
                <div class="form-section">
                    <label class="input-label" for="category_id"><?=__('')?></label>
                    <input type="text" class="input-text form-control" name="category_id" id="category_id"  placeholder="<?=__('')?>" autocomplete="off" />
                </div>
                <div class="form-section">
                    <label class="input-label" for="warehouse_id"><?=__('仓库id')?></label>
                    <input type="text" class="input-text form-control" name="warehouse_id" id="warehouse_id"  placeholder="<?=__('仓库id')?>" autocomplete="off" />
                </div>
                <div class="form-section">
                    <label class="input-label" for="warehouse_item_cost"><?=__('成本')?></label>
                    <input type="text" class="input-text form-control" name="warehouse_item_cost" id="warehouse_item_cost"  placeholder="<?=__('成本')?>" autocomplete="off" />
                </div>
                <div class="form-section">
                    <label class="input-label" for="warehouse_item_quantity"><?=__('数量')?></label>
                    <input type="text" class="input-text form-control" name="warehouse_item_quantity" id="warehouse_item_quantity"  placeholder="<?=__('数量')?>" autocomplete="off" />
                </div>
                <div class="form-section">
                    <label class="input-label" for="warehouse_item_quantity_min"><?=__('')?></label>
                    <input type="text" class="input-text form-control" name="warehouse_item_quantity_min" id="warehouse_item_quantity_min"  placeholder="<?=__('')?>" autocomplete="off" />
                </div>
                <div class="form-section">
                    <label class="input-label" for="warehouse_item_quantity_max"><?=__('')?></label>
                    <input type="text" class="input-text form-control" name="warehouse_item_quantity_max" id="warehouse_item_quantity_max"  placeholder="<?=__('')?>" autocomplete="off" />
                </div>

            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/invoicing/warehouse_item')?>"></script>