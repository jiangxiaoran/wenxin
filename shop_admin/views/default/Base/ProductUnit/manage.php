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
                <input type="hidden" class="form-control" name="unit_id" id="unit_id"  placeholder="<?=__('商品计量单位Id')?>" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="parent_unit_id"><?=__('商品计量单位父Id')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="parent_unit_id" id="parent_unit_id"  placeholder="<?=__('商品计量单位父Id')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-section">
                    <label class="col-3 col-form-label" for="unit_name"><?=__('商品计量单位名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="unit_name" id="unit_name"  placeholder="<?=__('商品计量单位名称')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-section">
                    <label class="col-3 col-form-label" for="unit_remark"><?=__('商品计量单位注释')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="unit_remark" id="unit_remark"  placeholder="<?=__('商品计量单位注释')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-section">
                    <label class="col-3 col-form-label" for="unit_rate"><?=__('换算关系')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="unit_rate" id="unit_rate"  placeholder="<?=__('换算关系')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-section">
                    <label class="col-3 col-form-label" for="unit_guid"><?=__('guid')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="unit_guid" id="unit_guid"  placeholder="<?=__('guid')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-section">
                    <label class="col-3 col-form-label" for="unit_is_base"><?=__('基本单位')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="unit_is_base" id="unit_is_base"  placeholder="<?=__('基本单位')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-section">
                    <label class="col-3 col-form-label" for="unit_type_id"><?=__('商品计量单位分类Id')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="unit_type_id" id="unit_type_id"  placeholder="<?=__('商品计量单位分类Id')?>" autocomplete="off" />
                    </div>
                </div>
                <!--<div class="form-section radio-inline">
                    <label class="col-3 col-form-label" for="unit_is_buildin"><?/*=__('')*/?></label>
                    <div class="col-8">
                    <label title="非内置" for="unit_is_buildin_0"><input class="cbr cbr-success form-control" id="unit_is_buildin_0" name="unit_is_buildin" value="0" type="radio" checked >非内置</label>
                    <div class="col-8"><label title="系统内置" for="unit_is_buildin_1"><input class="cbr cbr-success form-control" id="unit_is_buildin_1" name="unit_is_buildin" value="1" type="radio"  >系统内置</label>
                    <div class="col-8">
                </div>-->

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('controllers/base/product/unit')?>"></script>