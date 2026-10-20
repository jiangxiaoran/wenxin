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
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="default_search_words"><?=__('搜索词：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="default_search_words" id="default_search_words"  placeholder="<?=__('搜索词')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="default_search_label"><?=__('显示搜索词：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="default_search_label" id="default_search_label"  placeholder="<?=__('显示搜索词')?>" autocomplete="off" />
                    </div>
                    
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
var $api = frameElement.api;
var oper = $api.data.oper;
var rowId = $api.data.rowId;
var rowData = $api.data.rowData || {};

initField();


function initField(){
    if( 'edit' == oper ){
        $('#default_search_words').val(rowData.default_search_words);
        $('#default_search_label').val(rowData.default_search_label);
    } 
}


function formData(){
   return $('#manage-form').serializeJSON();
}


</script>