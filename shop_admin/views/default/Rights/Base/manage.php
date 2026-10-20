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
                <input type="hidden" class="form-control" name="rights_id" id="rights_id"  placeholder="<?=__('权限Id')?>" autocomplete="off" />
                   
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="rights_name"><?=__('权限名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="rights_name" id="rights_name"  placeholder="<?=__('权限名称')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="rights_parent_id"><?=__('权限父Id')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="rights_parent_id" id="rights_parent_id"  placeholder="<?=__('权限父Id')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="rights_remark"><?=__('备注')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="rights_remark" id="rights_remark"  placeholder="<?=__('备注')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="rights_order"><?=__('排序')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="rights_order" id="rights_order"  placeholder="<?=__('排序,数字越小越靠前')?>" autocomplete="off" />
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('controllers/rights/rights_base')?>"></script>