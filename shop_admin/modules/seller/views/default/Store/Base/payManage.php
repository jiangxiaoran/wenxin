<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>


<link rel="stylesheet" href="<?=$this->css('plugins/citypicker/css/city-picker', true)?>">

<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
       

        <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal">
        <div class="panel panel-default">
            <h3>需支付<span id="price"></span>元</h3>
            <input type="hidden" value="" id="input-price" name="price">
            <input type="hidden" value="" id="type" name="type">
            <div class="panel-body">
                <div style="float: left;"><img width="150" height="150" src="<?=$this->img('alipay.png')?>" /><p>请使用支付宝扫码支付</p></div>
                <div style="margin-left:200px; float: left;"><img width="150" height="150" src="<?=$this->img('wxpay.png')?>" /><p>请使用微信扫码支付</p></div>
            </div>
        </div>
        </form>
    </div>
</div>

<script type="text/javascript">
    
    var curRow, curCol, curArrears, $grid = $("#grid"), $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;

    initPopBtns();
    initField();

    function initField()
    {
        
            $('#price').text($api.data.price);
            $('#input-price').val($api.data.price);
            $('#type').val($api.data.type);
        
    }

    function initPopBtns()
    {
        var btn = "add" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];
        $api.button({
            id: "confirm", name: btn[0], focus: !0, callback: function ()
            {
                postData(oper, rowData.id);
                return $_form.trigger("submit"), !1;
            }
        }, {id: "cancel", name: btn[1]})
    }


    function postData(oper, id)
    {
        $_form.validate({
            ignore: ':hidden',
            submitHandler: function (form)
            {
                var me = this;
                // 提交表单之前，hold住表单，防止重复提交
                

                $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                    
                        var n =  __("修改");

                        Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=seller&ctl=Store_Base&typ=json&met=addPay", $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                resp.data['id'] = resp.data['id'];
                                parent.parent.Public.tips({content: n + __("成功！")});
                                callback && "function" == typeof callback && callback(resp.data, 'edit', window, window)
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: n + __("失败！") + resp.msg})
                            }

                            // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                            
                        })
                    },
                    function ()
                    {
                        
                    });
            },
        });

        $_form.on("click", "a.submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });
    }


</script>

<script src="<?=$this->js('plugins/citypicker/js/city-picker.data', true)?>"></script>
<script src="<?=$this->js('plugins/citypicker/js/city-picker', true)?>"></script>


