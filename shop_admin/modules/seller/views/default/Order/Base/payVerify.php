<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<style>
    #bigimg{
        width: 100%;
        height: 100%;
        position: fixed;
        background: rgba(0,0,0,.3);
        top: 0;
        display: none;
        z-index: 999;
    }

    #bigimg img{
        width: 90%;
        margin:auto;
        position: fixed;
        left:0;
        right:0;
        top: 80px;
        cursor: pointer;
    }
</style>
<div id="manage-wrap">

    <div class="manage-edit-box">
        <div class="box-main" style="padding: 0">
            <form role="form" class="box-main" method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                    <input type="hidden" class="form-control" name="order_id" id="order_id"  placeholder="<?=__('订单Id')?>" value="<?=$data['order_id']?>"  autocomplete="off" />
                
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="logistics_time">订单号：</label>
                        <div class="col-8" style="height:36px;line-height:36px;">
                            <?=$data['order_id']?>
                        </div>
                    </div>

                     <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="shipping_id">支付凭证：</label>
                        <div class="col-8">
                           <?php
                           $image_rows = explode(',',$data['payment_voucher_url']);
                           ?>

                            <?php foreach ($image_rows as $image ) { ?>
                                <image src="<?=$image?>" style="width:300px;height:auto;margin-right:20px;" />
                            <?php } ?>


                        </div>
                        
                    </div>
                
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="pay_verify_status"><?=__('审核状态：')?></label>
                        <div class="col-8">
                            <label class="col-form-label col-radio-label" title="<?=__('通过')?>" for="pay_verify_status_1"><input class="cbr cbr-success form-control" id="pay_verify_status_1" name="pay_verify_status" value="1" type="radio" checked ><?=__('通过')?></label>

                            <label class="col-form-label col-radio-label" title="<?=__('未通过')?>" for="pay_verify_status_0"><input class="cbr cbr-success form-control" id="pay_verify_status_0" name="pay_verify_status" value="0" type="radio"  ><?=__('未通过')?></label>
                        </div>
                    </div>

            </form>
        </div>
    </div>
</div>

<div id="bigimg" onclick="closeimg();"></div>

<script type="text/javascript">
    function closeimg() {
        $("#bigimg").css("display","none");
    }
</script>

<link rel="stylesheet" href="<?=$this->css('plugins/validator/jquery.validator', true)?>">
<script type="text/javascript" src="<?= $this->js('plugins/validator/jquery.validator', true) ?>" charset="utf-8"></script>
<script type="text/javascript" src="<?= $this->js('plugins/validator/local/zh_CN', true) ?>" charset="utf-8"></script>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script type="text/javascript">
    var curRow, curCol, curArrears, $grid = $("#grid"), $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;

    initPopBtns();
    initField();

    function initField()
    {
        //查看图片
        $_form.on('click', 'img', function (e)
        {
            var imgsrc = $(this).attr('src');
            $("#bigimg").html("<img src="+imgsrc+" />");
            $("#bigimg").css("display","block");
        });
                    
        if(rowData.id)
        {

        }
    }

    function initPopBtns()
    {
        var btn = "add" == oper ? ["保存", "关闭"] : ["确定", "取消"];
        $api.button({
            id: "confirm", name: btn[0], focus: !0, callback: function ()
            {
                postData(oper, rowData.id);
                return $_form.trigger("validate"), !1;
            }
        }, {id: "cancel", name: btn[1]})
    }

    function postData(oper, id)
    {
        $_form.validator({
            ignore: ':hidden',
            theme: 'yellow_bottom',
            timely: 1,
            stopOnError: true,
            fields: {
                'commission_rate_1': {
                    required : true,
                    number: true,//期望的是true,如果为false则展示提示信息
                    range:[1,100]
                },
                'commission_rate_2': 'required;'
            },
            valid: function (form)
            {
                var me = this;
                // 提交表单之前，hold住表单，防止重复提交
                me.holdSubmit();

                $.dialog.confirm('修改立马生效,是否继续？', function ()
                    {
                        var n = "add" == oper ? __("新增") : __("修改");

                        Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=seller&ctl=Order_Base&typ=json&met=doVerifyPay" , $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                resp.data['id'] = resp.data['id'];
                                parent.parent.Public.tips({content: n + "成功！"});
                                callback && "function" == typeof callback && callback(resp.data, oper, window);
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: n + "失败！" + resp.msg})
                            }

                            // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                            me.holdSubmit(false);
                        })
                    },
                    function ()
                    {
                        me.holdSubmit(false);
                    });
            },
        }).on("click", "a.submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("validate");
        });
    }


    function cancleGridEdit()
    {
        null !== curRow && null !== curCol && ($grid.jqGrid("saveCell", curRow, curCol), curRow = null, curCol = null)
    }

    //设置表单元素回车事件
    function bindEventForEnterKey()
    {
        Public.bindEnterSkip($_form, function()
        {
            $('#grid tr.jqgrow:eq(0) td:eq(0)').trigger('click');
        });
    }

    function resetForm(t)
    {
        $('#id').val('');

    }
</script>