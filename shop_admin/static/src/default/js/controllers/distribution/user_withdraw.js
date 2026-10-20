$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initGridEvent: function() {
            //设置状态
            $grid.on('click', '.set-state.label-success', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var id = $(this).data('id');
                $handle.doWithdraw(id);
            });
            return this;
        },
        doWithdraw: function (id) {
            Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Distribution_UserWithdraw&met=dealWithdraw&typ=json', {"duw_id":id}, function (data)
            {
                if (data && data.status == 200)
                {
                    parent.Public.tips({content: __('审核通过！')});
                    window.location.reload();
                    /*
                    //涉及到操作，全部重绘
                    var gridData = $handle.$grid.data('gridData');
                    if (!gridData) {
                        gridData = {};
                        $handle.$grid.data("gridData", gridData);
                    }

                    var rowData = gridData[id];
                    rowData["duw_state"] = 1;
                    $handle.$grid.jqGrid("setRowData", id, rowData);
                    */

                }
                else
                {
                    parent.Public.tips({type: 1, content: __('审核失败！') + data.msg});
                }
            });
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#duw_id').val(rowData.duw_id);
                $('#user_id').val(rowData.user_id);
                $('#duw_amount').val(rowData.duw_amount);
                $('#duw_state').bootstrapSwitch('state', rowData.duw_state);
                $('#duw_user_id').val(rowData.duw_user_id);
                $('#duw_time').val(rowData.duw_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#duw_id').val('');
            $('#user_id').val('');
            $('#duw_amount').val('');
            $('#duw_state').bootstrapSwitch('state', 0);
            $('#duw_user_id').val('');
            $('#duw_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "duw_id",
        title: "ID",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_id",
        title: __("用户ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_nickname",
        title: __("用户昵称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "duw_amount",
        title: __("提现额度"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "duw_state",
        title: __("是否通过审核"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function (val, row, index)
        {
            var str = val ? __('已审核') : __('审核');
            var cls = val ? 'label-default' : 'label-success';
            return '<span data-id="' + row.duw_id + '" class="set-state label  ' + cls + '">' + str + '</span>';
        }
    }, {
        field: "duw_user_id",
        title: __("操作管理员"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "duw_time",
        title: __("创建时间"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'duw_id', 'Distribution_UserWithdraw', '');

    var $opt = {};

    if ($grid.length > 0) {
        $handle.initDom().initGrid($col_model, $opt).initGridEvent();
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