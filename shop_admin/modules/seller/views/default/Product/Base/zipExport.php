<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
    .rtTips {
    color: rgb(68, 68, 68);
    margin-top: 20px;
}
    .rtTips p {
    color: rgb(68, 68, 68);
    margin: 8px 0px;
}
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="col-lg-12 col-md-12 col-sm-12" style="height: 80px;line-height: 80px;padding: 0 20px;">
            <div class="col-lg-1 col-md-1 col-sm-1"></div>
            <div class="col-lg-10 col-md-10 col-sm-10">
                <label for="">选择zip文件前，请确保导入的数据与模板的数据项一致</label>
                <a href="<?= Zero_Registry::get('base_url')?>/shop/data/zip.zip" class="btn btn-default" style="margin-left: 70px;color: #3bb0ff;">
                    下载模板样式
                </a>
           </div> 
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12" style="padding: 0 20px;height: 25px;color: #666;">
            <div class="col-lg-1 col-md-1 col-sm-1"></div>
            <div class="col-lg-10 col-md-10 col-sm-10">
                <input id="file-upload" class="projectfile" type="file" name="filedata"><input type="hidden" name="immediate" value="1" class="btn btn-primary" />
            </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12" style="padding: 20px 20px;border-top: 1px solid #eee;margin-top: 10px;">
       
        </div>


    </div>
</div>
<script>

    var   $_form = $("#manage-form"), api = frameElement.api, oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;
    window.$api = api ;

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
        // console.info(formData);
        $.ajax({
            url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=zipProduct&typ=json',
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

    initPopBtns();

</script>