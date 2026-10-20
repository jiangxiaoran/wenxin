<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<style type="text/css">
    .bootstrap-table .fixed-table-container .fixed-table-body {
        height: auto;
    }
</style>
<div class='content-wrap'>
    <div class='panel panel-default panel-intro'>
        <div class='panel-body pt-0'>
            <table id='table' class="text-nowrap"></table>
        </div>
    </div>
</div>

    <script type="text/javascript">
        var type_id = <?=i('type_id',0)?>;
    </script>
    
    <script src="<?=$this->js('controllers/base/product/assist_list')?>"></script>
    