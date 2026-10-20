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
                <input type="hidden" class="form-control" name="store_id" id="store_id" autocomplete="off" />
                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_category_id"><?=__('店铺分类：')?></label>
                    <div class="col-8">
                       
                        <select name="store_category_id" id="store_category_id" class="selectpicker form-control" style="width: 100%">
                           <?php foreach ($data['store_category'] as $key => $row ) { ?>
                               <option value="<?=$row['store_category_id']?>"><?=$row['store_category_name']?></option>
                           <?php } ?>
                        </select>

                    </div>  
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="sc_settle_circle"><?=__('结算周期：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="sc_settle_circle" id="sc_settle_circle"  placeholder="<?=__('结算周期')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="sc_settle_circle"><?=__('店铺排序：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="sc_store_order" id="sc_store_order"  placeholder="1" value="1" autocomplete="off" />
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_end_time"><?=__('店铺有效期：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_end_time" id="store_end_time"  placeholder="<?=__('店铺有效期')?>" autocomplete="off" />
                    </div>
                </div>

<!--                <div class="form-group flex-row">-->
<!--                    <label class="col-3 col-form-label" for="store_domain">--><?//=__('店铺二级域名：')?><!--</label>-->
<!--                    <div class="col-8">-->
<!--                        <input type="text" class="form-control" name="store_domain" id="store_domain"  placeholder="--><?//=__('店铺二级域名')?><!--" autocomplete="off" />-->
<!--                    </div>-->
<!--                </div>-->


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
        console.log(rowData)
        $('#store_id').val(rowData.store_id);
        $('#store_category_id').val(rowData.store_category_id);
        $('#store_domain').val(rowData.store_domain);
        $('#store_end_time').val(new Date(parseInt(rowData.store_end_time) * 1000).format("yyyy-MM-dd"));
        $('#sc_settle_circle').val(rowData.sc_settle_circle);

         $('#store_end_time').datetimepicker({
            format: 'Y-m-d',
            timepicker: false,
            minDate:new Date()
        });
         $('#sc_store_order').val(rowData.store_order);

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
    Public.ajaxPost( SYS.CONFIG.index_url + '?ctl=Store_Base&typ=json&met=setting', params, function(data){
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