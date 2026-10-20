$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#message_id').val(rowData.message_id);
                $('#message_parent_id').val(rowData.message_parent_id);
                $('#user_id').val(rowData.user_id);
                $('#user_nickname').val(rowData.user_nickname);
                $('#user_other_id').val(rowData.user_other_id);
                $('#user_other_nickname').val(rowData.user_other_nickname);
                $('#message_title').val(rowData.message_title);
                $('#message_content').val(rowData.message_content);
                $('#message_time').val(rowData.message_time);
                $('#message_is_read').bootstrapSwitch('state', rowData.message_is_read);
                $('#message_is_delete').bootstrapSwitch('state', rowData.message_is_delete);
                $("input[name='message_type'][value='" + rowData.message_type + "']").click();
                $("input[name='message_kind'][value='" + rowData.message_kind + "']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#message_id').val('');
            $('#message_parent_id').val('');
            $('#user_id').val('');
            $('#user_nickname').val('');
            $('#user_other_id').val('');
            $('#user_other_nickname').val('');
            $('#message_title').val('');
            $('#message_content').val('');
            $('#message_time').val('');
            $('#message_is_read').bootstrapSwitch('state', 0);
            $('#message_is_delete').bootstrapSwitch('state', 0);
            $("input[name='message_type'][value='2']").click();
            $("input[name='message_kind'][value='1']").click();

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true
    }, {
        field: "message_id",
        title: __("消息编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "message_parent_id",
        title: __("回复短消息message_id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_id",
        title: __("发送用户"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_nickname",
        title: __("接收用户"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_other_id",
        title: __("短消相关用户"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_other_nickname",
        title: __("短消相关用户"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "message_title",
        title: __("消息标题"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "message_content",
        title: __("短消息内容"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "message_time",
        title: __("短消息发送时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "message_is_read",
        title: __("是否读取"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("未读"),
                __("已读")
            ];
            return r[val];
        }
    }, {
        field: "message_is_delete",
        title: __("短消息状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("正常状态"),
                __("删除状态")
            ];
            return r[val];
        }
    }, {
        field: "message_type",
        title: __("消息类型"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("系统消息"),
                "2": __("用户消息"),
                "3": __("私信")
            };
            return r[val];
        }
    }, {
        field: "message_kind",
        title: __("消息种类"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("发送消息"),
                "2": __("接收消息")
            };
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'message_id', 'User_Message', 'sns');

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