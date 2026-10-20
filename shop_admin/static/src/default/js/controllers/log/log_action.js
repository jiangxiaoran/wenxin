$(function() {
    var userCombo = Business.categoryCombo($('#user_id'), {
        text: "user_nickname",
        value: "user_id",

        formatText: function(data){
            return data.user_nickname + ' ' + data.user_id;
        },

        editable: false,
        extraListHtml: '',
        addOptions: {
            value: -1,
            text: __('选择用户')
        },
        defaultSelected: 0,
        trigger: true,
        width: 120
    }, 'user');

    //客户
    $('#filter-customer .ui-icon-ellipsis').on('click', function(){
        var $input = $(this).prev('input');
        $.dialog({
            width: 570,
            height: 500,
            title: __('选择客户'),
            content: 'url:/settings/customer-batch.jsp',
            data:{isDelete:2},
            lock: true,
            ok: function(){
                Business.setFilterData(this.content, $input);
            },
            cancel: function(){
                return true;
            }
        });
    });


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
                $('#log_id').val(rowData.log_id);
                $('#user_id').val(rowData.user_id);
                $('#user_account').val(rowData.user_account);
                $('#user_name').val(rowData.user_name);
                $('#action_id').val(rowData.action_id);
                $('#action_type_id').val(rowData.action_type_id);
                $('#log_param').val(rowData.log_param);
                $('#log_ip').val(rowData.log_ip);
                $('#log_date').val(rowData.log_date);
                $('#log_time').val(rowData.log_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#log_id').val('');
            $('#user_id').val('');
            $('#user_account').val('');
            $('#user_name').val('');
            $('#action_id').val('');
            $('#action_type_id').val('');
            $('#log_param').val('');
            $('#log_ip').val('');
            $('#log_date').val('');
            $('#log_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [
        {
            field: "log_id",
            title: __("日志id"),
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "user_id",
            title: __("玩家id"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "user_account",
            title: __("角色账户"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "user_name",
            title: __("角色名称"),
            align: 'center',
            ortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "action_id",
            title: __("行为id"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true
        },

        {
            field: "action_type_id",
            title: __("操作类型id"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true
        },
        {
            field: "log_param",
            title: __("请求的参数"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true
        },
        {
            field: "log_ip",
            title: __("日志IP"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true
        },
        {
            field: "log_date",
            title: __("日志日期"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true
        },
        {
            field: "log_time",
            title: __("记录时间"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true
        },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operFormatter,//按钮
            width: 150,
            sortable:false,
            order:'asc',
            visible:true
        }

    ];

    $handle.init($grid, $form, 'log_id', 'Log_Action', '');
    var $opt = {navStatus:false};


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