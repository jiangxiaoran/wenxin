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
        field: "amh_id",
        title: __("ID"),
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
        field: "activity_id",
        title: __("活动ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_name",
        title: __("参与人"),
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
        field: "user_company",
        title: __("公司"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_position",
        title: __("职位"),
        classes: "",
        align: "center",
        visible: true
    },  {
        field: "amh_datetime",
        title: __("时间"),
        classes: "",
        align: "center",
        visible: true
    }];

    $handle.init($grid, $form, 'amh_id', 'Activity_MarketingHistory', 'seller');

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