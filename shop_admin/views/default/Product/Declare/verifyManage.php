<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">

            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal">
                <input type="hidden" class="form-control" name="id" id="id" value="<?= @$data['id'] ?>"  placeholder="id" autocomplete="off" />


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="title"><?=__('报备商全称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="title" id="title" value="<?= @$data['title'] ?>"  readonly="readonly" autocomplete="off" />
                    </div>
                </div>
                
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_name"><?=__('申报人：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_name" id="user_name" value="<?= @$data['user_name'] ?>"  readonly="readonly" autocomplete="off" />
                    </div>
                </div>
                
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="phone"><?=__('联系电话：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="phone" id="phone" value="<?= @$data['phone'] ?>"  readonly="readonly" autocomplete="off" />
                    </div>
                </div>
                
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="platform_name"><?=__('平台名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="platform_name" id="platform_name" value="<?= @$data['platform_name'] ?>"  readonly="readonly" autocomplete="off" />
                    </div>
                </div>
                
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="project_name"><?=__('项目名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="project_name" id="project_name" value="<?= @$data['project_name'] ?>"  readonly="readonly" autocomplete="off" />
                    </div>
                </div>
                
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="expected_date"><?=__('预计下单日期：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="expected_date" id="expected_date" value="<?= @$data['expected_date'] ?>"  readonly="readonly" autocomplete="off" />
                    </div>
                </div>
                
                
                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="product_verify_id"><?=__('申报审核：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('审核通过')?>" for="product_verify_id_1">
                            <input class="cbr cbr-success form-control" id="product_verify_id_1" name="status" value="1" type="radio"  checked  ><?=__('审核通过')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('审核未通过')?>" for="product_verify_id_2">
                            <input class="cbr cbr-success form-control" id="product_verify_id_2" name="status" value="2" type="radio"  ><?=__('审核未通过')?>
                        </label>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="product_verify_remark"><?=__('审核失败原因：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="product_verify_remark" id="reason" value="<?= @$data['product_verify_remark'] ?>"  placeholder="<?=__('审核失败原因')?>" autocomplete="off" />
                    </div>
                </div>

                <div class='form-group flex-row'>
                    <label class='col-3 col-form-label form-label-required' >有效时间:</label>
                    <div class="col-8">
                        <input type='text' class='form-control input-text' id="effective_date" name='effective_date' placeholder='' style="margin-right:0;width:306px !important;">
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
        
        $('#effective_date').datepicker({
            format: 'Y-m-d',
            timepicker: false
        });
                
                
        if (rowData.id)
        {
            console.log(rowData);
            
            $('#id').val(rowData.id);
            $('#title').val(rowData.title);
            $('#user_name').val(rowData.user_name);
            $('#platform_name').val(rowData.platform_name);
            $('#project_name').val(rowData.project_name);
            $('#phone').val(rowData.phone);
            $('#expected_date').val(rowData.expected_date);
            
            
            $('#product_state_remark').val(rowData.product_state_remark);

            $("input[name='product_verify_id'][value='" + rowData.product_verify_id + "']").click();
            $('#product_verify_remark').val(rowData.product_verify_remark);


            //$('#keyword_find').attr("readonly", "readonly");
            //$('#keyword_find').addClass('ui-input-dis');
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
                // 提交表单之前，hold住表单，防止重复提交


                $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        /*
                         var keyword_find = $.trim($("#keyword_find").val());

                         var params = {keyword_find: keyword_find, keyword_replace: keyword_replace};
                         */
                        var n =  __("修改");

                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Product_Declare&typ=json&met=verify", $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                resp.data['id'] = resp.data['product_id'];
                                parent.parent.Public.tips({content:__("审核成功！")});
                                callback && "function" == typeof callback && callback(resp.data, 'edit', window, window)
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content:__("审核失败！") + resp.msg})
                            }

                            // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单

                        })
                    },
                    function ()
                    {

                    });
            },
        });$_form.on("click", "a.submit-btn", function (e)
    {
        $(e.delegateTarget).trigger("submit");
    });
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
        $('#product_id').val('');

        $('#product_verify_id').val('');
        $('#product_verify_remark').val('');

    }
</script>