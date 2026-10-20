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

        operFormatter : function (val, row, index)
        {
            var cls = '';

            if(row.unit_is_buildin == 1){

                cls = 'disabled';
            }
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><span class="ui-icon ui-icon-trash ' + cls + '" title="' + __('删除') + '"></span></div>';
            return html_con;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#unit_id').val(rowData.unit_id);
                $('#parent_unit_id').val(rowData.parent_unit_id);
                $('#unit_name').val(rowData.unit_name);
                $('#unit_remark').val(rowData.unit_remark);
                $('#unit_rate').val(rowData.unit_rate);
                $('#unit_guid').val(rowData.unit_guid);
                $('#unit_is_base').val(rowData.unit_is_base);
                $('#unit_type_id').val(rowData.unit_type_id);
                $("input[name='unit_is_buildin'][value='" + rowData.unit_is_buildin + "']").click();

                $('#parent_unit_id').attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#unit_id').val('');
            $('#parent_unit_id').val('');
            $('#unit_name').val('');
            $('#unit_remark').val('');
            $('#unit_rate').val('');
            $('#unit_guid').val('');
            $('#unit_is_base').val('');
            $('#unit_type_id').val('');
            $("input[name='unit_is_buildin'][value='0']").click();

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "parent_unit_name",
        title: __("父级商品计量单位"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "unit_name",
        title: __("商品计量单位名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "unit_remark",
        title: __("商品计量单位注释"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "unit_rate",
        title: __("换算关系"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "unit_guid",
        title: "guid",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "unit_is_base",
        title: __("基本单位"),
        classes: "",
        align: "center",
        visible: true
        formatter: function(val, row, index) {
            var r = [
                __('否'),
                __("是")
            ];
            return r[val];
        }
    }, {
        field: "unit_type_remark",
        title: __("商品计量单位分类"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "unit_is_buildin",
        title: __("系统内置"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("非内置"),
                __("系统内置")
            ];
            return r[val];
        }
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'unit_id', 'Base_ProductUnit', '');

    var $opt = {
        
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