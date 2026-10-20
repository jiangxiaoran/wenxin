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

            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="district_id"><?=__('地区id')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="district_id" id="district_id"  placeholder="<?=__('地区id')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="district_name"><?=__('地区名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="district_name" id="district_name"  placeholder="<?=__('地区名称')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="district_parent_id"><?=__('父id')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="district_parent_id" id="district_parent_id"  placeholder="<?=__('父id')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="district_sort"><?=__('排序')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="district_sort" id="district_sort"  placeholder="<?=__('排序,数字越小越靠前')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="district_area"><?=__('区域名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="district_area" id="district_area"  placeholder="<?=__('区域名称 - 华北、东北、华东、华南、华中、西南、西北、港澳台、海外')?>" autocomplete="off" />
                        <p class="help-block"><?=__('华北、东北、华东、华南、华中、西南、西北、港澳台、海外')?></p>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="district_is_leaf"><?=__('无子类')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="district_is_leaf" id="district_is_leaf"  placeholder="<?=__('无子类')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="district_level"><?=__('等级')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="district_level" id="district_level"  placeholder="<?=__('等级')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="area_id"><?=__('区域id')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="area_id" id="area_id"  placeholder="<?=__('区域id')?>" autocomplete="off" />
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
            $('#district_id').val(rowData.district_id);
            $('#district_name').val(rowData.district_name);
            $('#district_parent_id').val(rowData.district_parent_id);
            $('#district_sort').val(rowData.district_sort);
            $('#district_area').val(rowData.district_area);
            $('#district_is_leaf').val(rowData.district_is_leaf);
            $('#district_level').val(rowData.district_level);
            $('#area_id').val(rowData.area_id);


            //$('#keyword_find').attr("readonly", "readonly");
            //$('#keyword_find').addClass('ui-input-dis');
        }
    }

    function initPopBtns()
    {
        var btn = "add" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];
        api.button({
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
                        var n = "add" == oper ? __("新增") : __("修改");

                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Base_District&typ=json&met=" + ("add" == oper ? "add" : "edit"), $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                resp.data['id'] = resp.data['district_id'];
                                parent.parent.Public.tips({content: n + __("成功！")});
                                callback && "function" == typeof callback && callback(resp.data, oper, window)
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
       
    }

    //设置表单元素回车事件
    function bindEventForEnterKey()
    {
       
    }

    function resetForm(t)
    {
        $('#district_id').val('');
        $('#district_name').val('');
        $('#district_parent_id').val('');
        $('#district_sort').val('');
        $('#district_area').val('');
        $('#district_is_leaf').val('');
        $('#district_level').val('');
        $('#area_id').val('');

    }

    $(".box-main .form-group flex-row:has(label)").each(function(i, el)
    {
        var $this = $(el),
            $label = $this.find('label'),
            $input = $this.find('.form-control');

        $input.on('focus', function()
        {
            $this.addClass('form-group flex-row-active');
            $this.addClass('form-group flex-row-focus');
        });

        $input.on('keydown', function()
        {
            $this.addClass('form-group flex-row-active');
            $this.addClass('form-group flex-row-focus');
        });

        $input.on('blur', function()
        {
            $this.removeClass('form-group flex-row-focus');

            if(!$.trim($input.val()))
            {
                $this.removeClass('form-group flex-row-active');
            }
        });

        $label.on('click', function()
        {
            $input.focus();
        });

        if($.trim($input.val()))
        {
            $this.addClass('form-group flex-row-active');
        }
    });
</script>