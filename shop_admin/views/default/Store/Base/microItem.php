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
            <form method="post" enctype="multipart/form-data" id="manage-form"  class="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="mp_id" id="mp_id" autocomplete="off" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="micro_product_vip_price"><?=__('微店分销人员底价：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="micro_product_vip_price" id="micro_product_vip_price"  placeholder="<?=__('微店分销人员底价')?>" autocomplete="off" />
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>

<script>
    var   $_form = $("#manage-form"), api = frameElement.api, oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;
    window.$api = api

    function initField(rowData) {

        if (rowData.mp_id) {
            $('#mp_id').val(rowData.mp_id);
            $('#micro_product_vip_price').val(rowData.micro_product_vip_price);
        } else {
           resetForm();
        }
        return this;
    }

    function resetForm(t) {
        $('#mp_id').val('0');

    }


    function initPopBtns()
    {
        var t = "add" == oper ? ["保存", "关闭"] : ["确定", "取消"];
        api.button({
            id: "confirm", name: t[0], focus: !0, callback: function ()
            {
                postData();
                return $("#manage-form").trigger("validate"), !1;
            }
        }, {id: "cancel", name: t[1]})
    }
    function postData()
    {

        var obj = this;
        var $handle = this;
        var  params = $_form.serializeJSON();
        var  url = SYS.CONFIG.index_url + '?ctl=Store_Base&met=editMicroItem&typ=json' ;
        Public.ajaxPost(url, params, function (resp)
        {
            if (200 == resp.status)
            {
                parent.parent.Public.tips({content:resp.msg});
                callback && "function" == typeof callback && callback(resp.data, oper, window, window)

            }
            else
            {
                parent.parent.Public.tips({type: 1, content:resp.msg});
            }

        })

        return false;
    }

    initPopBtns();
    initField(api.data.rowData || {});

</script>




