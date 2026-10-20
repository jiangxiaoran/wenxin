$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            var verify_str = row.wk_is_buildin == 1 ? 'disabled' : '';
            var wk_parent_id_str = row.wk_parent_id == 0 ? '' : 'disabled';

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><span class="ui-icon ui-icon-trash ' + verify_str + '" title="删除"></span><span class="ui-icon ui-icon-plus ' + wk_parent_id_str + '" title="' + __('添加') + '"></span></div>';
            return html_con;
        },


        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData, oper) {
            if (rowData.id) {

                if (oper == 'edit')
                {
                    $('#wk_id').val(rowData.wk_id);
                    $('#wk_parent_id').val(rowData.wk_parent_id);
                    $('#wk_name').val(rowData.wk_name);
                    $('#wk_type_id').val(rowData.wk_type_id);
                    $('#wk_url').val(rowData.wk_url);
                    $('#wk_desc').val(rowData.wk_desc);
                    $('#wk_title').val(rowData.wk_title);
                    $('#wk_image').val(rowData.wk_image);
                    $('#wk_enable').bootstrapSwitch('state', rowData.wk_enable);
                    $('#wk_is_buildin').bootstrapSwitch('state', rowData.wk_is_buildin);
                    $('#wk_remark').val(rowData.wk_remark);
                    $('#store_id').val(rowData.store_id);
                    $('#wk_sort').val(rowData.wk_sort);



                    if (rowData.wk_parent_id)
                    {
                        $('#wk_name').attr('readonly', true);
                        //$('#wk_type_id').select2('readonly', true);

                    }
                }
                else
                {
                    this.resetForm();

                    if (rowData.id)
                    {
                        $('#wk_parent_id').val(rowData.id);

                        $('#wk_name').attr('readonly', true);
                        //$('#wk_type_id').select2('readonly', true);

                    }
                }


                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }
            else
            {
                this.resetForm();

                if (rowData.wk_parent_id)
                {
                    $('#wk_name').attr('readonly', true);
                    $('#wk_type_id').attr('readonly', true);
                    $('#wk_title').attr('readonly', true);
                    $('#wk_image').attr('readonly', true);
                }
            }

            return this;
        },

        resetForm: function(t) {
            $('#wk_id').val('');
            $('#wk_parent_id').val('');
            $('#wk_name').val('');
            $('#wk_type_id').val('');
            $('#wk_url').val('');
            $('#wk_desc').val('');
            $('#wk_title').val('');
            $('#wk_image').val('');
            $('#wk_enable').bootstrapSwitch('state', 1);
            $('#wk_is_buildin').bootstrapSwitch('state', 0);
            $('#wk_remark').val('');
            $('#store_id').val('');
            $('#wk_sort').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "wk_name",
        title: __("触发关键字"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "wk_type_id",
        title: __("触发类型"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("纯文本"),
                "2": __("图文")
            };
            return r[val];
        }
    }, {
        field: "wk_url",
        title: __("链接"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "wk_desc",
        title: __("关键词描述"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "wk_title",
        title: __("标题[图文有效]"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "wk_image",
        title: __("封面[图文有效]"),
        classes: "",
        align: "center",
        visible: true,
        formatter : $handle.imageOperFatter
    }, {
        field: "wk_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "wk_remark",
        title: __("备注"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "wk_is_buildin",
        title: __("系统内置"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("否"),
                __("是")
            ];

            return row.wk_parent_id != 0 ? '' : r[val];
        }
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'wk_id', 'Wechat_Keyword', 'mobile');

    var $opt = {
        url: $handle.$url.lists,
        sortname: "wk_sort", //指定默认排序的列
        sortorder: "asc", //指定默认排序方式

        treeGrid: true,
        ExpandColumn: "wk_title",
        treedatatype: "json",
        treeGridModel: "adjacency",
        loadonce: false,
        "treeReader": {
            "parent_id_field": "wk_parent_id",
            "level_field": "wk_level",
            "leaf_field": "wk_is_leaf",
            "expanded_field": "wk_expanded",
            "loaded": "wk_loaded",
            "icon_field": "wk_icon"
        },

        jsonReader: {
            root: "data.items",
            records: "data.records",
            total: "data.total",
            repeatitems: false,
            id: "wk_id"
        }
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

        $handle.initField(api.data.rowData || {}, api.data.oper).initState();
    }
});