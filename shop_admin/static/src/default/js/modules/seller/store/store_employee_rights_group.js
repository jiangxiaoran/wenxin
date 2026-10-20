$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        operFormatter: function(val, row, index) {

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '"> '+ __('编辑') +'</a><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '"> '+ __('删除') +'</a></div>';
            return html_con;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#rights_group_id').val(rowData.rights_group_id);
                $('#rights_group_name').val(rowData.rights_group_name);
                $('#rights_group_rights_ids').val(rowData.rights_group_rights_ids);
                $('#rights_group_rights_data').val(rowData.rights_group_rights_data);
                $('#rights_group_add_time').val(rowData.rights_group_add_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#rights_group_id').val('');
            $('#rights_group_name').val('');
            $('#rights_group_rights_ids').val('');
            $('#rights_group_rights_data').val('');
            $('#rights_group_add_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "rights_group_name",
        title: __("权限组名称"),
        classes: "",
        align: "left",
        visible: true
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        width:100,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'rights_group_id', 'Store_EmployeeRightsGroup', 'seller');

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
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});
