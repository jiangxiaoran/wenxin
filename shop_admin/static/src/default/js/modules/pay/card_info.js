$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },
        operFormatter: function( val, row, index ){
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';

            return html_con;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#card_code').val(rowData.card_code);
                $('#card_password').val(rowData.card_password);
                $('#card_type_id').val(rowData.card_type_id);
                $('#card_fetch_time').val(rowData.card_fetch_time);
                $('#card_media_id').val(rowData.card_media_id);
                $('#server_id').val(rowData.server_id);
                $('#user_id').val(rowData.user_id);
                $('#user_account').val(rowData.user_account);
                $('#card_time').val(rowData.card_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#card_code').val('');
            $('#card_password').val('');
            $('#card_type_id').val('');
            $('#card_fetch_time').val('');
            $('#card_media_id').val('');
            $('#server_id').val('');
            $('#user_id').val('');
            $('#user_account').val('');
            $('#card_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [ {
        field: "card_code",
        title: __("卡片激活码"),
        classes: "",
        align: "left",
        visible: true
    }, {
        field: "card_password",
        title: __("卡片密码"),
        classes: "",
        align: "center",
        visible: false
    }, {
        field: "card_type_name",
        title: __("卡片名"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "card_fetch_time",
        title: __("使用时间"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "user_account",
        title: __("使用人账号"),
        classes: "",
        align: "center",
        visible: false
    }, {
        field: "card_time",
        title: __("卡牌生成时间"),
        classes: "",
        width:200,
        align: "center"
    },{
        field: 'operate',
        title: __('操作'),
        align: 'center',
        formatter:$handle.operFormatter,//按钮
        width: 100,
        sortable:false,
        order:'asc',
        visible:true
    }];

    $handle.init($grid, $form, 'card_code', 'Card_Info', 'pay');


    var $opt = {
        queryParams: {
        }
    };


    var param = Public.urlParam()

    if (param['card_type_id'])
    {
        $opt.queryParams['card_type_id'] = param['card_type_id'];
    }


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