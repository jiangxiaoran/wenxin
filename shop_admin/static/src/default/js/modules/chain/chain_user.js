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
                $('#chain_user_id').val(rowData.chain_user_id);
                $('#user_id').val(rowData.user_id);
                $('#chain_id').val(rowData.chain_id);
                $('#store_id').val(rowData.store_id);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#chain_user_id').val('');
            $('#user_id').val('');
            $('#chain_id').val('');
            $('#store_id').val('');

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
        field: "chain_user_id",
        title: __("门店用户id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_id",
        title: __("会员ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "chain_id",
        title: __("所属门店"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "store_id",
        title: __("店铺ID"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'chain_user_id', 'Chain_User', 'chain');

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