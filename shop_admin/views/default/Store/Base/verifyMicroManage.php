<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">

            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal">
                <input type="hidden" class="form-control" name="mp_id" id="mp_id" autocomplete="off" />

                <select class="select2" id="micro_product_veify" name="micro_product_veify">
                    <option value="0"><?=__('选择审核状态')?></option>
                    <option value="1001"><?=__('等待审核')?></option>
                    <option value="1002"><?=__('审核不通过')?></option>
                    <option value="1003"><?=__('审核通过')?></option>
                </select>

            </form>
        </div>
    </div>
</div>


<script>
    var   $_form = $("#manage-form"), api = frameElement.api, oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;
    window.$api = api

    function initField(rowData) {

        if (rowData.mp_id) {
            $('#mp_id').val(rowData.mp_id);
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
        var  url = SYS.CONFIG.index_url + '?ctl=Store_Base&met=verifyMicroItem&typ=json' ;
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
