<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class="row form-inline">
            <div class="col-sm-12">
                <div class="btn-group  pull-right">

                    <button type="button" class="btn btn-default" id="btn-sync"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('同步到相同SPU下的所有商品')?></button>
                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></a>
                    <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                </div>
            </div>
        </div>
        <div class="wrapper">
            <table id="table" class="text-nowrap"></table>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/seller/product/product_pricing_policy_wholesale')?>"></script>