<?php
$category_rows = array();

$brand_category_rows = array();
foreach ($data['brand_rows'] as $brand_id=>$brand_row)
{
    $brand_category_rows[$brand_row['category_id']][] = $brand_row;
}
ksort($brand_category_rows);

$category_rows = $data['category_rows'];

$category_rows[0]['category_name'] = __('未分类');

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
            foreach ($brand_category_rows as $category_id=>$brand_rows)
            {
            ?>
            <div class="form-group">
                <label class="col-sm-2"><?=$category_rows[$category_id]['category_name']?></label>
                <div class="col-sm-10">
            <?php
                foreach ($brand_rows as $brand_row)
                {
           ?>
                    <input type="checkbox" class="icheck" id="brand_<?=$brand_row['brand_id']?>"  name="brand_id[]" value="<?=$brand_row['brand_id']?>" data-text="<?=$brand_row['brand_name']?>">
                    <label for="brand_<?=$brand_row['brand_id']?>"><?=$brand_row['brand_name']?></label> &nbsp;&nbsp;
            <?php
                }
            ?>
                </div>
            </div>

			<div class="form-group-separator"></div>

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
    console.log( $api );

    var brand_id_row = rowData.type_brand_ids;
    console.log( brand_id_row );

    $.each(brand_id_row, function(index, id){
        $('#brand_' + id).attr('checked', true);
    });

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
        var msg = __('绑定品牌');
        var params = $("#manage-form").serialize();
        Public.ajaxPost( SYS.CONFIG.index_url + '?ctl=Base_ProductType&met=bindBrand&typ=json&type_id='+type_id, params, function(data){
            if (data.status == 200) {
                rowData = data.data;
                rowData.operate = oper;
                parent.parent.Public.tips({content : msg + __('成功！')});
                if(callback && typeof callback == 'function'){
                    callback(rowData, oper, window);
                }
            } else {
                parent.parent.Public.tips({type:1, content : msg + __('失败！') + data.msg});
            }
        });
    }


</script>