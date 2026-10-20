$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter : function (val, row, index)
        {
            var verify_str = row.filter_buildin == 1 ? 'disabled' : '';

            var html_con = '<div class="operating" data-id="' + row.id + '"><span class="ui-icon ui-icon-pencil ' + verify_str + '" title="' + __('修改') + '"></span><span class="ui-icon ui-icon-trash ' + verify_str + '" title="' + __('删除') + '"></span></div>';
            return html_con;
        },

        
        initDom: function() {
            return this;
        },

        initEvent: function() {
            //新增
            $('#btn-init').on('click', function (e)
            {
                e.preventDefault();

                $.dialog.confirm(__('请确认更新数据？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=sns&ctl=Base_FilterKeyword&met=initFromCloud&typ=json', {}, function (data)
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
                $('#filter_id').val(rowData.filter_id);
                $('#filter_find').val(rowData.filter_find);
                $('#filter_replace').val(rowData.filter_replace);
                $("input[name='filter_type'][value='" + rowData.filter_type + "']").click();
                $('#filter_time').val(rowData.filter_time);
                $("input[name='filter_buildin'][value='" + rowData.filter_buildin + "']").click();
                $('#user_id').val(rowData.user_id);
                $("input[name='filter_enable'][value='" + rowData.filter_enable + "']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#filter_id').val('');
            $('#filter_find').val('');
            $('#filter_replace').val('');
            $("input[name='filter_type'][value='1']").click();
            $('#filter_time').val('');
            $("input[name='filter_buildin'][value='0']").click();
            $('#user_id').val('');
            $("input[name='filter_enable'][value='1']").click();

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }, {
        field: "filter_id",
        title: __("敏感词id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "filter_find",
        title: __("查找敏感词"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "filter_replace",
        title: __("替换内容"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "filter_type",
        title: __("过滤类型"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("banned禁止"),
                "2": __("替换replace")
            };
            return r[val];
        }
    }, {
        field: "filter_time",
        title: __("添加时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "filter_buildin",
        title: __("系统内置"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {


            var name = opt['colModel']['name'];

            var text = val == 0 ? __('非') : __('内置');
            var cls = val == 0 ? 'label-default' : 'label-success';

            return '<span class="label ' + cls + '">' + text + '</span>';

/*            var r = [
                "非内置",
                "系统内置"
            ];
            return r[val];*/
        }
    }, {
        field: "user_id",
        title: __("用户id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "filter_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }];

    $handle.init($grid, $form, 'filter_id', 'Base_FilterKeyword', 'sns');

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