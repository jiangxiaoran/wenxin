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
                <input type="hidden" class="form-control" name="warehouse_item_id" id="warehouse_item_id"  placeholder="<?=__('仓库商品id')?>" autocomplete="off" />
                    </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="warehouse_item_quantity_max"><?=__('库存上限')?>/label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="warehouse_item_quantity_max" id="warehouse_item_quantity_max"  placeholder="<?=__('')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="warehouse_item_quantity_min"><?=__('库存下限')?>/label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="warehouse_item_quantity_min" id="warehouse_item_quantity_min"  placeholder="<?=__('')?>" autocomplete="off" />
                    </div>
                </div>


            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/invoicing/warehouse_item')?>"></script>