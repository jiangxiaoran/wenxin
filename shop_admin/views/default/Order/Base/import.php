<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="col-lg-1 col-md-1 col-sm-1"></div>
<!--            <div class="col-lg-10 col-md-10 col-sm-10">-->
<!--                <a href="--><?//= Zero_Registry::get('base_url')?><!--/base_template.xls" class="btn btn-default">-->
<!--                    点击下载模板样式-->
<!--                </a>-->
<!--            </div>-->
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="col-lg-1 col-md-1 col-sm-1"></div>
            <div class="col-lg-10 col-md-10 col-sm-10">
                <input id="file-upload" class="projectfile" type="file" name="filedata"><input type="hidden" name="immediate" value="1" class="btn btn-primary" />
            </div>
        </div>
    </div>
</div>
<script>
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
        var t = $('input[name="filedata"]').val();
        if(!t)
        {
            alertError(__('请先上传文件！'));//失败
            return false;
        }
        var formData = new FormData();
        formData.append('filedata', $('#file-upload')[0].files[0]);
        console.info(formData);
        $.ajax({
            url: SYS.CONFIG.index_url + '?ctl=Order_Base&met=importOrder&typ=json',
            data: formData,
            type: "POST",
            processData : false,
            contentType : false,
            async: false,
            dataType: 'json',
            success:function(e)
            {
                if(e.status == 200)
                {
                    parent.parent.Public.tips({content:e.msg});
                    api.close();
                    api.reload();
                }else{
                    parent.parent.Public.tips({type: 1, content:e.msg});
                }
            }
        });

        return false;

    }

    var $grid = $("#grid"),  $_form = $("#manage-form"), api = frameElement.api, oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;
    initPopBtns();

</script>