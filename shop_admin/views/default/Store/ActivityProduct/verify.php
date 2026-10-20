<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
    .flex-between {
        display: flex;
        justify-content: space-between;
    }
    #manage-form {
        width: 250px;
        margin: 0 auto;
    }
</style>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" name="activity_product_id" value="<?=i('activity_product_id')?>" />
                <div class="flex-between">
                    <label class="radio-inline">
                        <input type="radio" name="activity_product_verify" id="activity_product_verify_1" value="1"> 通过
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="activity_product_verify" id="activity_product_verify_2" value="2"> 不通过
                    </label>
                </div>
                <div style="margin-top: 10px">
                    <textarea name="activity_product_verify_message" style="width: 100%;height: 100px" placeholder="请填写不通过理由"></textarea>
                </div>               
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    var $_form = $("#manage-form"), $api = frameElement.api, callback = $api.data.callback;

    initPopBtns();

    function initPopBtns()
    {
        var btn = [__("确定"), __("取消")];
        $api.button({
            id: "confirm", name: btn[0], focus: !0, callback: function ()
            {
                postData();
                return $_form.trigger("submit"), !1;
            }
        }, {id: "cancel", name: btn[1]})
    }

    function postData()
    {
        $_form.validate({
            ignore: ':hidden',
            submitHandler: function (form)
            {

                Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Store_ActivityProduct&typ=json&met=doVerify", $_form.serialize(), function (resp)
                {
                    if (200 == resp.status)
                    {
                        resp.data.id = resp.data.activity_product_id;
                        parent.parent.Public.tips({content: __("审核成功！")});
                        callback && "function" == typeof callback && callback(resp.data, 'edit', window, window)
                    }
                    else
                    {
                        parent.parent.Public.tips({type: 1, content: __("审核失败！") + resp.msg})
                    }
                })
            },
        });

        $_form.on("click", "a.submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }


</script>
