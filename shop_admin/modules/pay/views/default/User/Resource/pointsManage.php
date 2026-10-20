<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="input-text form-control" name="user_id" id="user_id" />
                <div class="form-section">
                    <label class="input-label" for="user_id"><?=__('用户编号')?></label>
                    <input type="text" class="input-text form-control" name="user_id" id="user_id"  placeholder="<?=__('用户编号')?>" autocomplete="off" <?php if( s('user_id') ) { ?>readonly<?php } ?> value="<?=s('user_id')?>"/>
                </div>
                <div class="form-section">
                    <label class="input-label" for="user_points"><?=__('积分变更数值')?></label>
                    <input type="text" class="input-text form-control" name="user_points" id="user_points"  placeholder="<?=__('积分变更数值')?>" autocomplete="off" />
                    <p class="help-block"><?=__('正数表示增加积分，负数表示减少积分')?></p>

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
                return cancleGridEdit(), $_form.trigger("validate"), !1;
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
                //'keyword_find': 'required;'
            },
            valid: function (form)
            {
                var me = this;
                // 提交表单之前，hold住表单，防止重复提交
                me.holdSubmit();

                $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        /*
                         var keyword_find = $.trim($("#keyword_find").val());

                         var params = {keyword_find: keyword_find, keyword_replace: keyword_replace};
                         */
                        var n = __("修改");

                        Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=pay&ctl=User_Resource&typ=json&met=setPoints", $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                rowData['id'] = resp.data['user_id'];
                                rowData['user_points'] += resp.data['user_points'];
                                parent.parent.Public.tips({content: n + __("成功！")});
                                callback && "function" == typeof callback && callback(rowData, oper, window)
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: n + __("失败！") + resp.msg})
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

</script>