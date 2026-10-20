<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
    .ui-combo-wrap {
        width: 100% !important;
    }
    .input-txt {
        width: 96%;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main row">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" name="log_id" id="log_id" value="<?= $_REQUEST['log_id']?>">
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="item_name"><?=__('抽检商品：')?></label>
                        <select name="item_id" id="item_id" class="col-8">
                        <?php foreach ($data as $key => $value) { ?>
                            <option  class="form-control" value="<?= $value['item_id']  ?>"> <?= $value['item_name']  ?></option>
                        <?php } ?>
                       
                        </select>
                   

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="check_quantity"><?=__('抽检数量：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="check_quantity" id="check_quantity"  placeholder="抽检数量"  autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="verify_status"><?=__('抽检状态：')?></label>
                     <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('合格')?>" for="verify_status_1"><input class="cbr cbr-success" id="verify_status_1" name="verify_status" value="1" type="radio"  ><?=__('合格')?></label>
                        <label class="col-form-label col-radio-label" title="<?=__('不合格')?>" for="verify_status_2"><input class="cbr cbr-success" id="verify_status_2" name="verify_status" value="2" type="radio"  ><?=__('未合格')?></label>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="oper_name"><?=__('抽检人员姓名：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="oper_name" id="oper_name"  placeholder="<?=__('抽检人员姓名')?>" autocomplete="off" />
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>

<script type="text/javascript">
var $api = frameElement.api;
var oper = $api.data.oper;
var rowData = $api.data.rowData || {};
var callback = $api.data.callback;

initPopBtns();
initField();
initEvent();


function initField(){
    if(rowData.id){
        $('#item_name').val(rowData.item_name);
        $('#store_name').val(rowData.store_name);
        $('#store_domain').val(rowData.store_domain);
        $('#oper_name').val(rowData.oper_name);
    }
}

function initEvent(){
    
}

function initPopBtns(){
    var operName = oper == "add" ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];
    $api.button({
        id: 'confirm',
        name: operName[0],
        focus: true,
        callback: function() {
            postData(oper, rowData.id);
            return false;
        }
    },{
        id: 'cancel',
        name: operName[1]
    });
}


function postData(oper, id){
    var params = $("#manage-form").serialize();
    Public.ajaxPost( SYS.CONFIG.index_url + '?ctl=Product_Base&typ=json&met=addCheck', params, function(data){
        if (data.status == 200) {
            rowData = data.data;
            rowData.oper = oper;
            parent.parent.Public.tips({content : 'success！'});
            if(callback && typeof callback == 'function'){
                callback(rowData, 'edit',  window, window);
            }
        } else {
            parent.parent.Public.tips({type:1, content : 'failure！' + data.msg});
        }
    });
}


</script>