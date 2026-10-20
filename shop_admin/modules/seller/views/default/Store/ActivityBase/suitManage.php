
<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
         <div class='content-wrap'>
            <div class="view-full pt-5">
                <div class="row">
                    <div class="btn-group  pull-right" id="toolbar">
                        <button type="button" class="btn btn-default btn-single" id="btn-chooser-item"><i class="fa-plus-circle"></i><?=__('新增')?></button>
                        <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a>
                    </div>
                    <table id="grid_suit_item" class="text-nowrap"></table>
                </div>
            </div>
            
        </div>

    </div>
</div>

<script src="<?=$this->js('modules/seller/store_activity_suit_item')?>"></script>