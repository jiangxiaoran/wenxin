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
                    <label class="col-3 col-form-label" for="custom_service"><?=__('用户名：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="custom_service" id="custom_service"  placeholder="<?=__('用户名')?>" autocomplete="off" />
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

function formData(){
   return $('#manage-form').serializeJSON();
}


</script>