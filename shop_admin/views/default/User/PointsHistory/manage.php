<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="user_id" id="user_id"  placeholder="<?=__('')?>" autocomplete="off" />
               
               <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="user_account"><?=__('用户名：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="user_account" id="user_account"  placeholder="<?=__('用户名')?>" autocomplete="off" readonly />
                    </div>
                    
                </div>


                <div class="form-group flex-row hide">
                    <label class="col-3 col-form-label" for="points_kind_id"><?=__('操作类型：')?></label>
                    <div class="col-8">
                        <label title="<?=__('增加')?>" for="points_kind_id_1" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="points_kind_id_1" name="points_kind_id" value="1" type="radio" checked ><?=__('增加')?></label>
                        <label title="<?=__('减少')?>" for="points_kind_id_2" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="points_kind_id_2" name="points_kind_id" value="2" type="radio"  ><?=__('减少')?></label>
                    </div>
                    
                </div>

                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="points_log_points"><?=__('增加数值：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="points_log_points" id="points_log_points"  placeholder="<?=__('增加数值')?>" autocomplete="off" />

                    <p class="help-block"><?=__('正数表示增加，负数表示减少')?></p>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="points_log_desc"><?=__('操作说明：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="points_log_desc" id="points_log_desc"  placeholder="<?=__('操作说明')?>" autocomplete="off" />
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>


<script type="text/javascript">
    var curRow, curCol, curArrears, $grid = $("#grid"), $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;

    //console.log( rowData );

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
                       
                        var n = __("修改");

                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=User_PointsHistory&typ=json&met=add", $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                rowData['id'] = resp.data['points_log_id'];
                                rowData['points_log_desc'] = resp.data['points_log_desc'];
                                rowData['points_log_id'] = resp.data['points_log_id'];
                                rowData['points_log_points'] = resp.data['points_log_points'];
                                rowData['points_log_time'] = resp.data['points_log_time'];
                                rowData['user_points'] = resp.data['user_points'];
                                parent.parent.Public.tips({content: n + __("成功！")});
                                callback && "function" == typeof callback && callback(rowData, 'add', window)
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
            },
        });
        /*$_form.on("click", "a.submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("submit");
        });*/
    }

  

</script>