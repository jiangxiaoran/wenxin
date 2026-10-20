<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form"  data-validator-option="{stopOnError:false, timely:false}">
                <input type="hidden" class="form-control" name="activity_id" id="activity_id" value="<?=i('activity_id')?>"  placeholder="<?=__('活动编号')?>" autocomplete="off" />
                    
                <?php if(@i('activity_type_id')):?>
                    <input type="hidden" name="activity_type_id" value="<?=i('activity_type_id')?>">
                <?php endif;?>
                <input type="hidden" name="id" id="id" value="<?=i('id')?>">

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="total" title="<?=__('购买同一加价购活动商品消费满足金额')?>" data-toggle="tooltip"  ><?=__('购买同一加价购活动商品消费满足金额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="total" id="total"  placeholder="<?=__('单笔订单需满足金额')?>" autocomplete="off"  data-rule="<?=__('单笔订单需满足金额')?>:required" required autocomplete="off" />
                    </div>
                 
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="max_num" title="<?=__('可换购商品件数')?>" data-toggle="tooltip" ><?=__('可换购商品件数')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="max_num" id="max_num" placeholder="<?=__('可换购商品件数')?>" data-rule="<?=__('可换购商品件数')?>:required" required autocomplete="off" />
                    </div>                   
                </div>



            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    var curRow, curCol, curArrears, $grid = $("#grid"), $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;

    initPopBtns();
    initField();

    function initField()
    {

        if (rowData.id)
        {
            $('#user_id').val(rowData.user_id);
            $('#user_account').val(rowData.user_account);
        }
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

                $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        var n = "add" == oper ? __("新增") : __("修改");

                        Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=seller&ctl=Store_ActivityBuyItem&typ=json&met="  + ("add" == oper ? "addRule" : "editRule") , $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                resp.data['id'] = resp.data['id'];
                                parent.parent.Public.tips({content: n + __("成功！")});
                                callback && "function" == typeof callback && callback(resp.data, oper, window)
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: n + __("失败！") + resp.msg})
                            }
                        })
                    },
                    function ()
                    {
                    });
            }
        });
    }

    

    function resetForm(t)
    {   
        $('#id').val('');
        $('#total').val('');
        $('#max_num').val('');
    }

</script>