<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
               
                <div class="form-group flex-row hide">
                    <label class="col-3 col-form-label" for="exp_kind_id"><?=__('类型：')?></label>
                    <div class="col-8">
                        <label title="<?=__('增加')?>" class="col-form-label col-radio-label" for="exp_kind_id_1"><input class="cbr cbr-success form-control" id="exp_kind_id_1" name="exp_kind_id" value="1" type="radio" checked ><?=__('增加')?></label>
                        <label class="col-form-label col-radio-label" title="<?=__('减少')?>" for="exp_kind_id_2"><input class="cbr cbr-success form-control" id="exp_kind_id_2" name="exp_kind_id" value="2" type="radio"  ><?=__('减少')?></label>
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_id"><?=__('会员编号：')?></label>
                    
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_id" id="user_id"  placeholder="<?=__('会员编号')?>" autocomplete="off" <?php if( s('user_id')){?> readonly <?php } ?> value="<?=s('user_id')?>"/>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="exp_log_value"><?=__('经验值：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="exp_log_value" id="exp_log_value"  placeholder="<?=__('经验值')?>" autocomplete="off" />
                        <p class="help-block"><?=__('正数表示增加余额，负数表示减少余额')?></p>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="exp_log_desc"><?=__('描述：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="exp_log_desc" id="exp_log_desc"  placeholder="<?=__('描述')?>" autocomplete="off" />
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
          
        }
    }

    function initPopBtns()
    {
        var btn = "add" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];
        $api.button({
            id: "confirm", name: btn[0], focus: !0, callback: function ()
            {
                postData(oper, rowData.id);
                return cancleGridEdit(), $_form.trigger("submit"), !1;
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
                        /*
                         var keyword_find = $.trim($("#keyword_find").val());

                         var params = {keyword_find: keyword_find, keyword_replace: keyword_replace};
                         */
                        var n = __("修改");

                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=User_ExpHistory&typ=json&met=add", $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                rowData['id'] = resp.data['user_id'];
                                rowData['user_exp_total'] += resp.data['exp_log_value'];
                                parent.parent.Public.tips({content: n + __("成功！")});
                                callback && "function" == typeof callback && callback(rowData, oper, window)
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
        /*$_form.on("click", "a.submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("validate");
        });*/
    }

    function cancleGridEdit()
    {
        null !== curRow && null !== curCol && ($grid.jqGrid("saveCell", curRow, curCol), curRow = null, curCol = null)
    }

</script>