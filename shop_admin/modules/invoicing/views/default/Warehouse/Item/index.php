<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<?php
//    echo '<pre>';
//    print_r($data)

?>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class="row form-inline">
            <div class="col-sm-12">
                <div class="btn-group  pull-right">
                    <button type="button" class="btn btn-default" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa-refresh"></i> <?=__('刷新')?></a><a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                </div>
            </div>
        </div>
        <div>
            <select name="warehouse_info" id="warehouse_info">
                <?php foreach($data['warehouse_name'] as $key => $val){?>
                    <option value="<?=@$key?>"><?=@$val?></option>
                <?php }?>
            </select>
        </div>

        <div class="wrapper">
            <table id="table" class="text-nowrap"></table>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/invoicing/warehouse_item')?>"></script>
<script>
    $('#warehouse_info').bind('change',function(){

//        alert($(this).val());
        var warehouseId = $(this).val();

        Public.ajaxGet(SYS.CONFIG.index_url + "?mdu=invoicing&ctl=Warehouse_Item&met=lists&typ=json", {warehouse_id:warehouseId}, function(data){
            if(data.status === 200) {

            }
            else
            {
                Public.tips({type: 1, content : data.msg});
            }
        });

    });

</script>