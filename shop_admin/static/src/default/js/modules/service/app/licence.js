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
                $('#licence_id').val(rowData.licence_id);
                $('#licence_name').val(rowData.licence_name);
                $('#licence_domain').val(rowData.licence_domain);
                $('#licence_key').val(rowData.licence_key);
                $('#licence_price').val(rowData.licence_price);
                $('#licence_effective_startdate').val(rowData.licence_effective_startdate);
                $('#licence_effective_enddate').val(rowData.licence_effective_enddate);
                $('#app_id').val(rowData.app_id);
                $('#licence_admin').val(rowData.licence_admin);
                $('#licence_time').val(rowData.licence_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#licence_id').val('');
            $('#licence_name').val('');
            $('#licence_domain').val('');
            $('#licence_key').val('');
            $('#licence_price').val('');
            $('#licence_effective_startdate').val('');
            $('#licence_effective_enddate').val('');
            $('#app_id').val('');
            $('#licence_admin').val('');
            $('#licence_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "operate",
        title: "操作",
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }, {
        field: "licence_id",
        title: "授权id",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "licence_name",
        title: "授权名称",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "licence_domain",
        title: "允许的域名",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "licence_key",
        title: "授权码",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "licence_price",
        title: "费用",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "licence_effective_startdate",
        title: "有效期开始与结束",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "licence_effective_enddate",
        title: "有效期开始与结束1",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_id",
        title: "所属游戏id",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "licence_admin",
        title: "授权操作人员",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "licence_time",
        title: "",
        classes: "",
        align: "center",
        visible: true
    }];

    var $opt = {};

    $handle.init($grid, $form, 'licence_id', 'App_Licence', 'service');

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