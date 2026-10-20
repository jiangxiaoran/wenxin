<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class="row form-inline">
            <div class="col-sm-12">
                <div class="btn-group  pull-right">
                    <button type="button" class="btn btn-default" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('新增')?></button>
                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></a>
                    <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                </div>
            </div>
        </div>
        <div class="wrapper">
            <table id="table" class="text-nowrap"></table>
        </div>
    </div>
</div>

<script src="<?=$this->js('modules/seller/store/store_employee_department1111')?>"></script>
<script>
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

        operFormatter: function(val, row, index) {
            var cls = '';

            if(row.department_buildin == 1)
            {
                cls = 'disabled';
            }

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><span class="ui-icon btn-delone ' + cls + '" title="' + __('删除') + '"></span><span class="ui-icon ui-icon-plus" title="' + __('添加') + '"></span></div>';
            return html_con;
        },

        initField: function(rowData, oper) {
            if (rowData.id) {
                console.info(rowData)
                if (oper=='edit') {
                    $('#department_id').val(rowData.department_id);
                    $('#department_parent_id').val(rowData.department_parent_id);
                    $('#department_name').val(rowData.department_name);
                    $('#department_add_time').val(rowData.department_add_time);
                    $('#store_id').val(rowData.store_id);
                    $('#department_enable').bootstrapSwitch('state', rowData.department_enable);
                    $('#department_buildin').bootstrapSwitch('state', rowData.department_buildin);
                } else {
                    $('#department_parent_id').val(rowData.department_id);
                }

                $('#department_parent_id').attr("readonly", "readonly");
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#department_id').val('');
            $('#department_parent_id').val('');
            $('#department_name').val('');
            $('#department_add_time').val('');
            $('#store_id').val('');
            $('#department_enable').bootstrapSwitch('state', 0);
            $('#department_buildin').bootstrapSwitch('state', 0);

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
        field: "department_id",
        title: __("部门编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "department_parent_id",
        title: __("上级部门"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "department_name",
        title: __("权限组名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "department_add_time",
        title: __("创建时间"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "department_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "department_buildin",
        title: __("系统内置"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("非内置"),
                __("内置")
            ];
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'department_id', 'Store_EmployeeDepartment', 'seller');

    var $opt = {
        url: $handle.ctl + '&met=tree&typ=json',
        treeGrid: true,
        ExpandColumn: "department_name",
        treedatatype: "json",
        treeGridModel: "adjacency",
        loadonce: true,
        "treeReader": {
            "parent_id_field": "parent_id",
            "level_field": "store_deparement_cat_level",
            "leaf_field": "store_department_cat_is_leaf",
            "expanded_field": "department_expanded",
            "loaded": "department_loaded",
            "icon_field": "department_icon"
        },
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

        $handle.initField(api.data.rowData || {},api.data.oper).initState();
    }
});
</script>