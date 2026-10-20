$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            //to do 判断状态<span class="ui-icon ui-icon-check" title="审核"></span>
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '" data-w="500" data-h="300">' + __('编辑') + '</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },

        initDom: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {

                $('#distributor_level_id').val(rowData.distributor_level_id);
                $('#distributor_level_name').val(rowData.distributor_level_name);
                $('#distributor_level_discount_rate').val(rowData.distributor_level_discount_rate);
                $('#distributor_level_order').val(rowData.distributor_level_order);
               
                this.initState();
            } else {
                this.resetForm();
            }
            return this;
        },
        resetForm: function(t) {
            $('#distributor_level_id').val('');
            $('#distributor_level_name').val('');
            $('#distributor_level_discount_rate').val('');
            $('#distributor_level_order').val('');
            this.initState();
            return this;
        }
    });

    {
        var $col_model = [{
            checkbox: true,
            class:'',
            width:60,      
        },{
            field: "distributor_level_name",
            title: __("等级名称"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "distributor_level_discount_rate",
            title: __("等级折扣"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "distributor_level_order",
            title: __("排序"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            visible: true,
            width:120,
            formatter: $handle.operFormatter
        }];
    }

    $handle.init($grid, $form, 'distributor_level_id', 'Supplier_Grade', 'seller');
    var $opt = {
        toolbar:'#toolbar',
        toolbarAlign:'right',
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
        console.log( api.data.rowData );
        $handle.initField(api.data.rowData || {}).initState();
    }
});