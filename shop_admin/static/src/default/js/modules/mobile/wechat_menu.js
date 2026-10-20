$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            var verify_str = row.wm_is_buildin == 1 ? 'disabled' : '';
            var wm_parent_id_str = row.wm_parent_id == 0 ? '' : 'disabled';

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><span class="ui-icon ui-icon-trash ' + verify_str + '" title="' + __('删除') + '"></span><span class="ui-icon ui-icon-plus ' + wm_parent_id_str + '" title="' + __('添加') + '"></span></div>';
            return html_con;
        },

        initDom: function() {
            return this;
        },

        initEvent: function() {
            $('#btn-generate').on('click', function(e){
                e.preventDefault();

                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=mobile&ctl=Wechat_Menu&met=generate&typ=json', function ()
                {

                });
            });


            return this;
        },

        initField: function(rowData, oper) {

            if (rowData.id) {

                if (oper == 'edit')
                {
                    $('#wm_id').val(rowData.wm_id);
                    $('#wm_parent_id').val(rowData.wm_parent_id);
                    $('#wm_name').val(rowData.wm_name);
                    $("input[name='wm_type_id'][value='" + rowData.wm_type_id + "']").click();
                    $('#wm_target').val(rowData.wm_target);
                    $('#wm_enable').bootstrapSwitch('state', rowData.wm_enable);
                    $('#store_id').val(rowData.store_id);
                    $('#wm_sort').val(rowData.wm_sort);
                    $('#wm_is_buildin').bootstrapSwitch('state', rowData.wm_is_buildin);

                    //$('#' + this.$priKey).attr("readonly", "readonly");
                    //$('#' + this.$priKey).addClass('ui-input-dis');
                    this.initState();

                    if (rowData.wm_parent_id)
                    {
                        $('#wm_parent_id').attr('readonly', true);
                        //$('#wm_type_id').select2('readonly', true);

                    }
                }
                else
                {
                    this.resetForm();

                    if (rowData.id)
                    {
                        $('#wm_parent_id').val(rowData.id);

                        $('#wm_parent_id').attr('readonly', true);
                        //$('#wm_type_id').select2('readonly', true);

                    }
                }


                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }
            else
            {
                this.resetForm();

                if (rowData.wm_parent_id)
                {
                    $('#wm_parent_id').attr('readonly', true);
                }
            }


            return this;
        },

        resetForm: function(t) {
            $('#wm_id').val('');
            $('#wm_parent_id').val('');
            $('#wm_name').val('');
            $("input[name='wm_type_id'][value='1']").click();
            $('#wm_target').val('');
            $('#wm_enable').bootstrapSwitch('state', 1);
            $('#store_id').val('');
            $('#wm_sort').val('');
            $('#wm_is_buildin').bootstrapSwitch('state', 0);

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "wm_id",
        title: __("菜单Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "wm_parent_id",
        title: __("上级菜单"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "wm_name",
        title: __("菜单名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "wm_type_id",
        title: __("动作类型"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("链接"),
                "2": __("模拟关键字"),
                "3": __("扫码"),
                "4": __("扫码[等待信息]"),
                "5": __("系统拍照发图"),
                "6": __("拍照或者相册发图"),
                "7": __("微信相册发图"),
                "8": __("地理位置")
            };
            return r[val];
        }
    }, {
        field: "wm_target",
        title: __("动作操作"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "wm_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("禁用"),
                __("启用")
            ];
            return r[val];
        }
    }, {
        field: "store_id",
        title: __("商城id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "wm_sort",
        title: __("排序"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "wm_is_buildin",
        title: __("系统内置"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("否"),
                __("是")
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

    $handle.init($grid, $form, 'wm_id', 'Wechat_Menu', 'mobile');

    var $opt = {
        url: $handle.$url.lists,
        sortname: "wm_sort", //指定默认排序的列
        sortorder: "asc", //指定默认排序方式

        treeGrid: true,
        ExpandColumn: "wm_name",
        treedatatype: "json",
        treeGridModel: "adjacency",
        loadonce: false,
        "treeReader": {
            "parent_id_field": "wm_parent_id",
            "level_field": "wm_level",
            "leaf_field": "wm_is_leaf",
            "expanded_field": "wm_expanded",
            "loaded": "wm_loaded",
            "icon_field": "wm_icon"
        },

        jsonReader: {
            root: "data.items",
            records: "data.records",
            total: "data.total",
            repeatitems: false,
            id: "wm_id"
        }};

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