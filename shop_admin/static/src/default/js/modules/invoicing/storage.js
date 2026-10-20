$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {


        initField: function(rowData) {

            if (rowData.id) {
                $('#stock_bill_id').val(rowData.stock_bill_id);
                $('#stock_bill_number').val(rowData.stock_bill_number);
                $('#stock_bill_checked').val(rowData.stock_bill_checked);
                $('#stock_bill_date').val(rowData.stock_bill_date);
                $('#stock_bill_modify_time').val(rowData.stock_bill_modify_time);
                $('#stock_bill_time').val(rowData.stock_bill_time);
                $("input[name='bill_type_id'][value='" + rowData.bill_type_id + "']").click();
                $("input[name='stock_transport_type_id'][value='" + rowData.stock_transport_type_id + "']").click();
                $('#order_id').val(rowData.order_id);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#stock_bill_id').val('');
            $('#stock_bill_number').val('');
            $('#stock_bill_checked').val('');
            $('#stock_bill_date').val('');
            $('#stock_bill_modify_time').val('');
            $('#stock_bill_time').val('');
            $("input[name='bill_type_id'][value='']").click();
            $("input[name='stock_transport_type_id'][value='0']").click();
            $('#order_id').val('');

            this.initState();

            return this;
        }
    });

    $handle.init($grid, $form, 'stock_bill_id','Stock_Bill', 'invoicing');

    var t = Public.urlParam()

    var $opt = {
        postData : {
            'stock_bill_id' : t['stock_bill_id'],

        },
    };

    var warehouseCombo = Business.categoryCombo($('#warehouse_id'), {
        editable: false,
        extraListHtml: '',
        addOptions: {
            value: 0,
            text: __('入库仓')
        },
        defaultSelected: 0,
        trigger: true
    }, 'warehouse_id');

    function init_grid_item()
    {
        var $grid = $("#grid_bill_item");

        if ($grid.length > 0)
        {

            var $handle_item = $.extend(handle, {

            });

            var $col_item_model = [];

            $col_item_model = [{
                field: "stock_bill_item_id",
                title: ""
            }, {
                field: "Merger",
                title: __("操作")
            }, {
                field: "item_id",
                title: __("商品编码"),
                classes: "",
                align: "center",
                visible: true
            }, {
                field: "product_name",
                title: __("商品名称"),
                classes: "",
                align: "center",
                visible: true
            }, {
                field: "item_name",
                title: __("规格"),
                classes: "",
                align: "center",
                visible: true
            }, {
                field: "bill_item_quantity",
                title: __("采购数"),
                classes: "",
                align: "center",
                visible: true,
                editable:true
            }, {
                field: "bill_item_unit_price",
                title: __("采购单价"),
                classes: "",
                align: "center",
                visible: true,
                editable:true
            }, {
                field: "bill_item_subtotal",
                title: __("小计"),
                classes: "",
                align: "center",
                visible: true,
                editable:true
            }, {
                field: "bill_item_remark",
                title: __("备注"),
                classes: "",
                align: "center",
                visible: true
            }];


            $handle_item.init($('#grid_bill_item'), $form, 'stock_bill_id','Stock_Bill', 'invoicing');

            var t = Public.urlParam()
            var $opt = {

                url: SYS.CONFIG.index_url + '?mdu=invoicing&ctl=Stock_Bill&met=get&typ=json',
                data:{stock_bill_checked:1},
                colModel: $col_item_model,
                cellEdit: true,
                width: w,
                height: 200,
                loadComplete: function (response)
                {

                    $('#stock_bill_id').val(response.data.stock_bill_id);
                    $('#stock_bill_remark').val(response.data.stock_bill_remark);
                    $('#admin_name').val(response.data.user_name);
                    $('#admin_id').val(response.data.admin_id);
                    $('#order_id').val(response.data.order_id);

                },
                gridComplete: function() {
                    //②在gridComplete调用合并方法
                    var gridName = "item_id";
                    //Merger(gridName, 'item_id');
                    //Merger(gridName, 'product_name');
                },
                postData : {
                    'stock_bill_id' : t['stock_bill_id'],

                },
            };

            var w = $('.form-section.col-sm-12').width();

            if ($grid.length > 0) {

                if (frameElement && frameElement.api) {
                    //var curRow, curCol, curArrears;
                    var api = frameElement.api;


                }
                $handle_item.initDom().initGrid($col_item_model, $opt).initGridEvent();
            }
        }
    }

    setTimeout(init_grid_item, 200);
});