$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        message_type:"",
        operFormatter : function (val, row, index){
            console.log(row);
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-w="700" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a></div>';
            return html_con;
        },

        initEvent: function() {
            var t = this;
            $('#btn-right-bus').click(function(e){
                e.preventDefault();
                t.message_type=2;
                t.refreshGrid({query: {'message_type':2}});
            });

            $('#btn-right-user').click(function(e){
                e.preventDefault();
                t.message_type=1;
                t.refreshGrid({query: {'message_type':1}});
            });


            $('#btn-right-plantform').click(function(e){
                e.preventDefault();
                t.message_type=3;
                t.refreshGrid({query: {'message_type':3}});
            });
            $('#btn-refresh').on('click', function(e) {
                e.preventDefault();
                t.refreshGrid({});
            });
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('input[name="message_id"]').val(rowData.message_id);
                $('input[name="message_name"]').val(rowData.message_name);

                $('#message_code').val(rowData.message_code);
                $('#message_email_title').val(rowData.message_email_title);
                $('#message_email_content').val(rowData.message_email_content);
                $('#message_content').val(rowData.message_content);
                $('#message_sms').val(rowData.message_sms);
                $("input[name='message_type'][value='" + rowData.message_type + "']").click();
                $('#message_enable').bootstrapSwitch('state', rowData.message_enable);
                $('#message_sms_enable').bootstrapSwitch('state', rowData.message_sms_enable);
                $('#message_email_enable').bootstrapSwitch('state', rowData.message_email_enable);
                $('#message_wechat_enable').bootstrapSwitch('state', rowData.message_wechat_enable);
                $('#message_sms_force').bootstrapSwitch('state', rowData.message_sms_force);
                $('#message_email_force').bootstrapSwitch('state', rowData.message_email_force);
                $('#message_force').bootstrapSwitch('state', rowData.message_force);
                $('#message_category').val(rowData.message_category);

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
            $('#message_code').val('');
            $('#message_name').val('');
            $('#message_email_title').val('');
            $('#message_email_content').val('');
            $('#message_content').val('');
            $('#message_sms').val('');
            $("input[name='message_type'][value='1']").click();
            $('#message_enable').bootstrapSwitch('state', 0);
            $('#message_sms_enable').bootstrapSwitch('state', 0);
            $('#message_email_enable').bootstrapSwitch('state', 0);
            $('#message_wechat_enable').bootstrapSwitch('state', 0);
            $('#message_sms_force').bootstrapSwitch('state', 0);
            $('#message_email_force').bootstrapSwitch('state', 0);
            $('#message_force').bootstrapSwitch('state', 0);
            $('#message_category').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "message_name",
        title: __("消息模板名称"),
        classes: "",
        align: "left",
        visible: true
    },{
        field: "message_enable",
        title: __("站内通知"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "message_sms_enable",
        title: __("短息通知"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "message_email_enable",
        title: __("邮件通知"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "message_wechat_enable",
        title: __("微信通知"),
        classes: "",
        align: "center",
        visible: false,
        formatter: $handle.statusFormatter
    },{
        field: "message_sms_force",
        title: __("强制接收手机短信"),
        classes: "",
        align: "center",
        visible: false,
        formatter: $handle.statusFormatter
    }, {
        field: "message_email_force",
        title: __("强制接收邮件"),
        classes: "",
        align: "center",
        visible: false,
        formatter: $handle.statusFormatter
    }, {
        field: "message_force",
        title: __("强制接收站内信"),
        classes: "",
        align: "center",
        visible: false,
        formatter: $handle.statusFormatter
    },{
        field: "operate",
        title: __("操作"),
        width: 100,
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'message_id', 'Message_Template', '');


    var $opt = {
            toolbar : "#toolbar",
            toolbarAlign: 'right',
            queryParams: function(params) {
            return $.extend({},{
                rows:params.pageSize,
                page:params.pageNumber,
                sidx:params.sortName,
                sord:params.sortOrder,
                'message_type' : $handle.message_type
            } );
        },
        };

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