$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter : function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '" data-w="700">' + __('编辑') + '</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },

        initDom: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#ss_id').val(rowData.ss_id);
                $('#ss_name').val(rowData.ss_name);
                $('#ss_mobile').val(rowData.ss_mobile);
                $('#ss_telephone').val(rowData.ss_telephone);
                $('#ss_contacter').val(rowData.ss_contacter);
                $('#ss_postalcode').val(rowData.ss_postalcode);
                $('#ss_province_id').val(rowData.ss_province_id);
                $('#ss_province').val(rowData.ss_province);
                $('#ss_city_id').val(rowData.ss_city_id);
                $('#ss_city').val(rowData.ss_city);
                $('#ss_county_id').val(rowData.ss_county_id);
                $('#ss_county').val(rowData.ss_county);
                $('#ss_address').val(rowData.ss_address);
                $('#ss_time').val(rowData.ss_time);
                $('#ss_is_default_' + rowData.ss_is_default).trigger('click');

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                var district_info = rowData.ss_province + "/" + rowData.ss_city + "/" + rowData.ss_county;

                $('#ss_district_info').val(district_info);
                $("#ss_district_info").citypicker();
                this.initState();
            } else {
                this.resetForm();
            }

            $('#ss_district_info').on("cp:updated", function () {

                var code = $(this).data('citypicker').getCode();
                var code_row = code.split('/');

                var name = $(this).data('citypicker').getVal();
                var name_row = name.split('/');

                $('#ss_province_id').val(code_row[0]);
                $('#ss_province').val(name_row[0]);
                $('#ss_city_id').val(code_row[1]);
                $('#ss_city').val(name_row[1]);
                $('#ss_county_id').val(code_row[2]);
                $('#ss_county').val(name_row[2]);

            });
            return this;
        },

        resetForm: function(t) {
            $('#ss_id').val('');
            $('#ss_name').val('');
            $('#ss_mobile').val('');
            $('#ss_telephone').val('');
            $('#ss_contacter').val('');
            $('#ss_postalcode').val('');
            $('#ss_province_id').val('');
            $('#ss_province').val('');
            $('#ss_city_id').val('');
            $('#ss_city').val('');
            $('#ss_county_id').val('');
            $('#ss_county').val('');
            $('#ss_address').val('');
            $('#ss_time').val('');
            $('#ss_is_default').val('');

            $("#ss_district_info").citypicker();
            this.initState();

            return this;
        }
    });

    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,      
    }, {
        field: "ss_id",
        title: __("地址Id"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "ss_name",
        title: __("联系人"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "ss_mobile",
        title: __("手机号码"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "ss_postalcode",
        title: __("邮政编码"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "ss_province",
        title: __("省份"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },  {
        field: "ss_city",
        title: __("市"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },  {
        field: "ss_county",
        title: __("县区"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "ss_address",
        title: __("详细地址"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "ss_is_default",
        title:__("默认地址"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "0": __("否"),
                "1": __("是"),
            };
            return r[val];
        }
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        width:120,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'ss_id', 'Store_ShippingAddress', 'seller');

    var $opt = {
         toolbar:'#toolbar',
        toolbarAlign:'right'
    };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {
                'ss_name': 'required;',
                'ss_mobile': 'required;mobile;',
                'ss_address': 'required;',
            }
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});