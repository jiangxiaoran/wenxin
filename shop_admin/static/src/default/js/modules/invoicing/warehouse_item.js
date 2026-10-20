$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");

    var $handle = $.extend(handle, {


        //修改、新增
        operate: function (oper, row_id, e)
        {
            var url = this.$url.manage + '&id=' + row_id;

            if (oper == 'edit')
            {
                var title = __('修改库存信息');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.manage;
            }
            else if (oper == 'detail')
            {
                var title = __('出入库明细');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.detail;

                parent.tab.addTabItem({
                    text:title,
                    url: url + '&item_id=' + this.getRowData(row_id)['item_id'] + '&warehouse_id=' + this.getRowData(row_id)['warehouse_id']
                });

                return;
            }

            var w = this.$w;
            var h = this.$h;
            data.dialogData = $handle.$dialogData;

            if ($(e.target).data('title'))
            {
                title = $(e.target).data('title');
            }

            if ($(e.target).data('w'))
            {
                w = $(e.target).data('w');
            }

            if ($(e.target).data('h'))
            {
                h = $(e.target).data('h');
            }

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: w,
                height: h,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },

        operFormatter : function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-detail" data-toggle="tooltip" title="详情" data-original-title="详情">详情</a><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a></div>';
            return html_con;
        },

        initDom: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {

                $('#warehouse_item_id').val(rowData.warehouse_item_id);
                $('#product_id').val(rowData.product_id);
                $('#unit_id').val(rowData.unit_id);
                $('#item_id').val(rowData.item_id);
                $('#category_id').val(rowData.category_id);
                $('#warehouse_id').val(rowData.warehouse_id);
                $('#warehouse_item_cost').val(rowData.warehouse_item_cost);
                $('#warehouse_item_quantity').val(rowData.warehouse_item_quantity);
                $('#warehouse_item_quantity_min').val(rowData.warehouse_item_quantity_min);
                $('#warehouse_item_quantity_max').val(rowData.warehouse_item_quantity_max);

                this.initState();

            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#warehouse_item_id').val('');
            $('#product_id').val('');
            $('#unit_id').val('');
            $('#item_id').val('');
            $('#category_id').val('');
            $('#warehouse_id').val('');
            $('#warehouse_item_cost').val('');
            $('#warehouse_item_quantity').val('');
            $('#warehouse_item_quantity_min').val('');
            $('#warehouse_item_quantity_max').val('');


            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "product_name",
        title: __("商品名称"),
        classes: "",
        align: "left",
        visible: true,
        formatter:function( val,row, index ){
            return '<div class="ellipsis">' + val + '</div>';
        }
    }, {
        field: "item_name",
        title: __("规格"),
        classes: "",
        align: "center",
        visible: true,
        formatter:function( val,row, index ){
            return '<div class="ellipsis">' + val + '</div>';
        }
    },  {
        field: "unit_name",
        title: __("单位"),
        classes: "",
        align: "center",
        visible: true
    },  {
        field: "warehouse_name",
        title: __("所属仓库"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "warehouse_item_cost",
        title: __("成本"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "warehouse_item_quantity",
        title: __("数量"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "warehouse_item_quantity_max",
        title: __("库存上限"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "warehouse_item_quantity_min",
        title: __("库存下限"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];


    $handle.init($grid, $form, 'warehouse_item_id', 'Stock', 'invoicing');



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