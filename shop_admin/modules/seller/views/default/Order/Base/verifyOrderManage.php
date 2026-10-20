<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }

    .proffimg{
        width: 200px;
    }
</style>

<?php 
$order = $data["data"] ;
  ?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">

            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal">
                <input type="hidden" class="form-control" name="order_id" id="order_id" value="<?= @$order['order_id'] ?>" />
                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="paycomoney"><?=__('公司名称')?></label>
                    <div class="col-8">
                        <span class="tlabel"><?=@$order['offpay_info']["paycomoney"] ?></span>
                    </div>
                </div>
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="paybanks"><?=__('开户银行')?></label>
                    <div class="col-8">
                        <span class="tlabel"><?=@$order['offpay_info']["paybanks"] ?></span>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="paynumber"><?=__('收款账号')?></label>
                    <div class="col-8">
                        <span class="tlabel"><?=@$order['offpay_info']["paynumber"] ?></span>
                    </div>
                </div>
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="proof"><?=__('支付凭证')?></label>
                    <div class="col-8">
                        <img  class="proffimg"  src="<?=@$order['offpay_info']["proof"] ?>"  >
                    </div>
                </div>




                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="product_verify_id"><?=__('订单审核：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('审核通过')?>" for="product_verify_id_3001">
                            <input class="cbr cbr-success form-control" id="product_verify_id_3001" name="product_verify_id" value="3001" type="radio"  checked  ><?=__('审核通过')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('审核未通过')?>" for="product_verify_id_3000">
                            <input class="cbr cbr-success form-control" id="product_verify_id_3000" name="product_verify_id" value="3000" type="radio"  ><?=__('审核未通过')?>
                        </label>
                    </div>
                </div>
                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="review_note"><?=__('备注')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="review_note" id="review_note" value="<?= @$data['review_note'] ?>"  placeholder="<?=__('备注')?>" autocomplete="off" />
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    $(function() {
    
      

        var offline = {
            $form:$('#manage-form'),

            //manage+++++++++++++++++++++++++++++
            initPopBtns : function (api, validator_opt)
            {
                this.$api = api;
                var $handle = this;
                var oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;

                $_form = this.$form;

                var btn =  [__("确定"), __("取消")];


                if (api.config.ok)
                {
                   
                }
                else
                {
                    
                    api.button({
                        id: "confirm", name: btn[0], focus: !0, callback: function ()
                        {   
                            $handle.postData(validator_opt);
                            return $_form.trigger("submit"), !1;
                        }
                    }, {id: "cancel", name: btn[1]})
                }
            },

            postData : function (validator_opt)
            {
                var api = this.$api;
                var oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;

                var $grid = this.$grid;
                var $handle = this;
                var $_form = this.$form;

                var validator_opt = $.extend({
                    ignore: ':hidden',
                    submitHandler: function (form)
                    {
                        var me = this;
                        // 提交表单之前，hold住表单，防止重复提交
                        

                        $.dialog.confirm(__("修改立马生效,是否继续？"), function ()
                            {
                                var n = __("审核") ;


                                var  params = $_form.serializeJSON();

                                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=verifyOrderStatus&typ=json', params, function (resp)
                                {
                                    if (200 == resp.status)
                                    {
                                        resp.data['id'] = resp.data[$handle.$priKey];
                                        resp.data['operate'] = null;

                                        parent.parent.Public.tips({content: n + __("成功！")});
                                        //callback && "function" == typeof callback && callback(resp.data, oper, window)
                                        callback && "function" == typeof callback && callback(resp.data, oper, $handle, window)
                                    }
                                    else
                                    {
                                        parent.parent.Public.tips({type: 1, content: n + __("failure") + resp.msg})
                                    }

                                    // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                                    
                                })
                            },
                            function ()
                            {
                               
                            });
                    },
                }, validator_opt);

                $_form.validate(validator_opt);
                $_form.on("click", "a.submit-btn", function (e)
                {
                    $(e.delegateTarget).trigger("submit");
                });
            },
            cancleGridEdit : function ()
            {
            }
        };

        //manage
        if (frameElement && frameElement.api) {
            //var curRow, curCol, curArrears;
            var api = frameElement.api;
            offline.initPopBtns(api, {});
        }



    });

</script>
<script>
   
</script>