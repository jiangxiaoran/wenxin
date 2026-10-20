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
                $('#app_id').val(rowData.app_id);
                $('#app_name').val(rowData.app_name);
                $('#app_label').val(rowData.app_label);
                $('#app_type').val(rowData.app_type);
                $('#app_seq').val(rowData.app_seq);
                $('#app_key').val(rowData.app_key);
                $('#app_ip').val(rowData.app_ip);
                $('#app_url_site').val(rowData.app_url_site);
                $('#app_url_admin').val(rowData.app_url_admin);
                $('#app_url_login').val(rowData.app_url_login);
                $('#app_url_logout').val(rowData.app_url_logout);
                $('#app_url_reg').val(rowData.app_url_reg);
                $('#app_url_recharge').val(rowData.app_url_recharge);
                $('#app_url_order').val(rowData.app_url_order);
                $('#app_logo').val(rowData.app_logo);
                $('#app_hosts').val(rowData.app_hosts);
                $('#app_return_fields').val(rowData.app_return_fields);
                $("input[name='app_enable'][value='" + rowData.app_enable + "']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#app_id').val('');
            $('#app_name').val('');
            $('#app_label').val('');
            $('#app_type').val('');
            $('#app_seq').val('');
            $('#app_key').val('');
            $('#app_ip').val('');
            $('#app_url_site').val('');
            $('#app_url_admin').val('');
            $('#app_url_login').val('');
            $('#app_url_logout').val('');
            $('#app_url_reg').val('');
            $('#app_url_recharge').val('');
            $('#app_url_order').val('');
            $('#app_logo').val('');
            $('#app_hosts').val('');
            $('#app_return_fields').val('');
            $("input[name='app_enable'][value='0']").click();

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
        field: "app_id",
        title: __("应用ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_name",
        title: __("应用名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_label",
        title: __("应用标签"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_type",
        title: __("应用类型"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_seq",
        title: __("应用序号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_key",
        title: __("应用密钥"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_ip",
        title: __("IP列表"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_url_site",
        title: __("服务网址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_url_admin",
        title: __("后台网址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_url_login",
        title: __("登录URL"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_url_logout",
        title: __("登出网址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_url_reg",
        title: __("注册网址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_url_recharge",
        title: __("兑换网址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_url_order",
        title: __("检查订单是否存在的url地址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_logo",
        title: __("图片地址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_hosts",
        title: __("域名列表"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_return_fields",
        title: __("返回字段"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "app_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        "width": 60,
        formatter: function(val, row, index) {
            var r = [
                __("禁用"),
                __("启用")
            ];
            return r[val];
        }
    }];

    var $opt = {
        autowidth: true,
        shrinkToFit: false,
        forceFit: false
    };

    $handle.init($grid, $form, 'app_id', 'Base_App', 'service');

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