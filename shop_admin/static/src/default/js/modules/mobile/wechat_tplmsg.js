$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        operFormatter : function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a></div>';
            return html_con;
        },


        initDom: function() {
            return this;
        },

        initEvent: function() {

            //
            $('#btn-init').on('click', function (e)
            {
                e.preventDefault();

                $.dialog.confirm(__('请确认更新数据？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=mobile&ctl=Wechat_Tplmsg&met=initMp&typ=json', {}, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            parent.Public.tips({content: __('数据更新成功！')});

                            $grid.trigger("reloadGrid");
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('数据更新失败！') + data.msg});
                        }
                    });
                });


            });

            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#tplmsg_id').val(rowData.tplmsg_id);
                $('#tplmsg_title').val(rowData.tplmsg_title);
                $('#tplmsg_type_id').val(rowData.tplmsg_type_id);
                $('#tplmsg_number').val(rowData.tplmsg_number);
                $('#tplmsg_enable').bootstrapSwitch('state', rowData.tplmsg_enable);
                $('#tplmsg_is_buildin').bootstrapSwitch('state', rowData.tplmsg_is_buildin);
                $('#tplmsg_remark').val(rowData.tplmsg_remark);
                $('#tplmsg_sort').val(rowData.tplmsg_sort);
                $('#store_id').val(rowData.store_id);
                $('#message_id').val(rowData.message_id);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#tplmsg_id').val('');
            $('#tplmsg_title').val('');
            $('#tplmsg_type_id').val('');
            $('#tplmsg_number').val('');
            $('#tplmsg_enable').bootstrapSwitch('state', 1);
            $('#tplmsg_is_buildin').bootstrapSwitch('state', 0);
            $('#tplmsg_remark').val('');
            $('#tplmsg_sort').val('');
            $('#store_id').val('');
            $('#message_id').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "tplmsg_id",
        title: __("模板ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "tplmsg_tpl_id",
        title: __("模版编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "tplmsg_title",
        title: __("模版标题"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "tplmsg_type_id",
        title: __("模版类型"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("订单提醒"),
                "2": __("支付提醒"),
                "3": __("发货提醒")
            };
            return r[val];
        }
    }, {
        field: "tplmsg_number",
        title: __("模版库编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "tplmsg_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("禁用"),
                __("启用")
            ];
            return r[val];
        }
    }, {
        field: "tplmsg_is_buildin",
        title: __("系统内置"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("否"),
                __("是")
            ];
            return r[val];
        }
    }, {
        field: "tplmsg_remark",
        title: __("备注"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "tplmsg_sort",
        title: __("排序"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_id",
        title: __("商城id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "message_id",
        title: __("消息模板id"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'tplmsg_id', 'Wechat_Tplmsg', 'mobile');

    var $opt = {};

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});