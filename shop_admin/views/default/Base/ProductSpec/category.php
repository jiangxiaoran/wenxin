<?php
$category_rows = array();

$spec_category_rows = array();
foreach ($data['spec_rows'] as $spec_id=>$spec_row)
{
    $spec_category_rows[$spec_row['spec_category_id']][] = $spec_row;
}
ksort($spec_category_rows);

$category_rows = $data['category_rows'];

$category_rows[0]['category_name'] = __('通用分类');

?>
<style type="text/css">
	body {
		background-color: #fff;
		min-width: 200px;
		min-height: 200px;
	}
</style>
<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<script src="<?=$this->js('plugins/icheck/icheck.min', true)?>"></script>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content" style="padding-top: 10px;">
        <div class="row">
			<form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal"   style="background-color: #fff;padding: 30px;">
            <?php
            foreach ($spec_category_rows as $category_id=>$spec_rows)
            {
            ?>
            <div class="row flex-row">
               <div class="col-2"></div>
               <div class="col-9 flex-row">
            <?php
                foreach ($spec_rows as $spec_row)
                {

           ?>       
                
                    <div class="col-4">
                        <div class="form-group">
                            <input type="checkbox" id="spec_<?=$spec_row['spec_id']?>"  name="spec_id[]" value="<?=$spec_row['spec_id']?>" data-text="<?=$spec_row['spec_name']?>">
                            <label for="spec_<?=$spec_row['spec_id']?>"><?=$spec_row['spec_name']?></label> &nbsp;&nbsp;
                        </div>
                    </div>
                
            <?php
                }
            ?>  
                </div>
                <div class="col-1"></div>
                </div>
           

            <?php
            }
            ?>
			</form>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(function() {
        // Styles
        $('input.icheck').iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass: 'iradio_square-yellow'
        });

        initPopBtns();

    });

    function callback()
    {
        var ids = "";
        var str = "";
        var dot = "";
        $("input[type='checkbox']:checked").each(function(){
                ids +=  dot + $(this).val();
                str +=  dot + $(this).data('text');
                dot = ",";
        })

        $api.data.callback(ids, str);
    }

    var $api = frameElement.api, rowData = $api.data.rowData , oper = $api.data.oper, callback = $api.data.callback;
    //console.log( $api );
    //console.log(rowData);

    var spec_id_row = rowData.type_spec_ids;
    console.log( spec_id_row );
    if(spec_id_row.length > 0)
    {
        $.each(spec_id_row, function(index, id){
            $('#spec_' + id).attr('checked', true);
        });
    }

    function initPopBtns(){
        var operName = [__("确定"), __("取消")];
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
        var type_id = rowData.id;
        var msg = __('绑定规格');
        var params = $("#manage-form").serialize();
        Public.ajaxPost( SYS.CONFIG.index_url + '?ctl=Base_ProductType&met=bindSpec&typ=json&type_id='+type_id, params, function(data){
            if (data.status == 200) {
                rowData = data.data;
                rowData.operate = oper;
                parent.parent.Public.tips({content : msg + __('成功！')});
                if(callback && typeof callback == 'function'){
                    callback(rowData, oper, window);
                    //$api.opener.location.reload();
                }
            } else {
                parent.parent.Public.tips({type:1, content : msg + __('失败！') + data.msg});
            }
        });
    }


</script>