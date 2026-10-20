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

                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {


            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "alh_id",
        title: __("ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_id",
        title:__("用户ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "activity_id",
        title: __("活动ID"),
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
        field: "awards_name",
        title: __("奖品名称"),
        classes: "",
        align: "center",
        visible: true
    },  {
        field: "awards_image",
        title: __("奖品图片"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.imageFormatter
    }, {
        field: "alh_is_send",
        title: __("是否已发送"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "user_name",
        title: __("收货人"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_phone",
        title: __("电话"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_address",
        title: __("地址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "alh_datetime",
        title: __("中奖时间"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'alh_id', 'Activity_LotteryHistory', 'seller');

    var $opt = {
        autowidth: true,
        shrinkToFit: false,
        forceFit: false,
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