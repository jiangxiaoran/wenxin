$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
   
        initField: function(rowData) {
            if (rowData.id) {
                $('#user_id').val(rowData.user_id);
                // $('#user_money').val(rowData.user_money);
                // $('#user_money_frozen').val(rowData.user_money_frozen);
                // $('#user_recharge_card').val(rowData.user_recharge_card);
                // $('#user_recharge_card_frozen').val(rowData.user_recharge_card_frozen);
                // $('#user_points').val(rowData.user_points);
                // $('#user_points_frozen').val(rowData.user_points_frozen);
                // $('#user_credit').val(rowData.user_credit);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#user_id').val('');
            $('#user_money').val('');
            $('#user_money_frozen').val('');
            $('#user_recharge_card').val('');
            $('#user_recharge_card_frozen').val('');
            $('#user_points').val('');
            $('#user_points_frozen').val('');
            $('#user_credit').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "user_id",
        title: __("用户id"),
        classes: "",
        align: "left",
        visible:true
    }, {
        field: "user_info.user_account",
        title: __("用户帐号"),
        classes: "",
        align: "center",
        visible:true
    },{ 
        field: "consume_record_id",
        title: __("记录ID "),
        classes: "",
        align: "left",
        visible:true
    },{
        field: "record_money",
        title: __("变更金额"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "record_time",
        title: __("变更时间"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "record_desc",
        title: __("变更说明"),
        classes: "",
        align: "center",
        visible:true
    }];
    $handle.init($grid, $form, 'user_id', 'User_Info', 'pay');
    $handle.$url.lists =  $handle.ctl + '&met=listUserChange&typ=json';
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