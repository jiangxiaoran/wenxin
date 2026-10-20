$(function () {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {


        selfLoadComplete : function (data)
        {

            if ($('#title_order_id').length > 0)
            {
                $('#title_warehouse_name').html(data.items["0"].warehouse_name);
                $('#title_order_id').html(data.stock_bill.order_id);
                $('#title_stock_bill_time').html(data.stock_bill.stock_bill_time);
                $('#title_admin_name').html(data.stock_bill.admin_name);
                $('#title_stock_bill_remark').html(data.stock_bill.stock_bill_remark);
                $('#title_supplier_name').html(data.stock_bill.supplier_name);
                $('#title_stock_bill_checked').html(data.stock_bill.stock_bill_checked);
                $('#title_stock_bill_amount').html(data.stock_bill.stock_bill_amount);
            }

            return this;

        },

        //修改、新增
        operate: function (oper, row_id, e)
        {
            if (oper == 'detail')
            {
                var title = __('出入库');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    switch (data['rowData']['stock_transport_type_id'])
                    {
                        case StateCode.STOCK_IN_PURCHASE:
                            title = __('采购入库');
                            break;
                        case StateCode.STOCK_IN_RETURN:
                            title = __('退货入库');
                            break;
                        case StateCode.STOCK_IN_ALLOCATE:
                            title = __('调库入库');
                            break;
                        case StateCode.STOCK_IN_INVENTORY_P:
                            title = __('盘盈入库');
                            break;
                        case StateCode.STOCK_IN_INIT:
                            title = __('期初入库');
                            break;
                        case StateCode.STOCK_IN_OTHER:
                            title = __('手工入库');
                            break;
                        case StateCode.STOCK_OUT_SALE:
                            title = __('销售出库');
                            break;
                        case StateCode.STOCK_OUT_DAMAGED:
                            title = __('损坏出库');
                            break;
                        case StateCode.STOCK_OUT_ALLOCATE:
                            title = __('调库出库');
                            break;
                        case StateCode.STOCK_OUT_LOSSES:
                            title = __('盘亏出库');
                            break;
                        case StateCode.STOCK_IN_OTHER:
                            title = 'STOCK_OUT_OTHER';
                            break;
                        default:
                            title = __('未知');
                            break;
                    }

                    title = title + __('记录')
                }

                var url = SYS.CONFIG.index_url + '?mdu=invoicing&ctl=Stock_Bill&met=get&typ=e&stock_bill_id=' + this.getRowData(row_id)['stock_bill_id'];


                var w = this.$w;
                var h = this.$h;
                data.dialogData = this.$dialogData;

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

                /*
                parent.tab.addTabItem({
                    text:title,
                    url: url
                });
                */

            }
        },


        operFormatter: function (val, row, index) {

            $('#item_id').val(row.item_id);

        },

        initDom: function () {
            return this;
        },

        initEvent: function () {
            return this;
        },

        initField: function (rowData) {
            
            if (rowData.id) {
                
                $('#stock_bill_item_id').val(rowData.stock_bill_item_id);
                $('#stock_bill_id').val(rowData.stock_bill_id);
                $('#product_id').val(rowData.product_id);
                $('#product_name').val(rowData.product_name);
                $('#item_id').val(rowData.item_id);
                $('#item_name').val(rowData.item_name);
                $('#bill_item_quantity').val(rowData.bill_item_quantity);
                $('#bill_item_unit_price').val(rowData.bill_item_unit_price);
                $('#unit_type_id').val(rowData.unit_type_id);
                $('#warehouse_item_quantity').val(rowData.warehouse_item_quantity);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function (t) {
            $('#stock_bill_item_id').val('');
            $('#stock_bill_id').val('');
            $('#product_id').val('');
            $('#product_name').val('');
            $('#item_id').val('');
            $('#item_name').val('');
            $('#bill_item_quantity').val('');
            $('#bill_item_unit_price').val('');
            $('#unit_type_id').val('');
            $('#warehouse_item_quantity').val('');

            this.initState();

            return this;
        }
    });


    //console.log(position);

    var $col_model = [];
    if (position == 'stock_detail') {

        $col_model = [{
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
            field: "unit_name",
            title: __("单位"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "warehouse_name",
            title: __("所属仓库"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "stock_transport_type_id",
            title: __("库存类型"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function (val, row, index) {
                var r = {
                    "2701": __("采购入库",)
                    "2702": __("退货入库"),
                    "2703": __("调库入库"),
                    "2704": __("盘盈入库"),
                    "2705": __("期出入库"),
                    "2706": __("手工入库"),
                    "2751": __("销售出库"),
                    "2752": __("损坏出库",
                    "2753": __("调库出库"),
                    "2754": __("盘亏出库"),
                    "2755": __("手工出库")
                };


                return r[val] || __('未知');
            }
        }, {
            field: "stock_bill_id",
            title: __("单号"),
            classes: "",
            align: "center",
            visible: true,
        }, {
            field: "stock_bill_time",
            title: __"出入库日期"),
            classes: "",
            align: "center",
            visible: true,
        }, {
            field: "bill_item_quantity",
            title: __("出入库数量"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "warehouse_item_quantity",
            title: __("库存量"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "detail",
            title: __("详情"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function (val, row, index) {
                var html_con = '<div class="operating"  data-id="' + row.id + '" ><a href="javascript:;"" class="btn-detailone" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('详情') + '">' + __('详情') + '</a></div>';
                return html_con;
            }
        }];

    }

    $handle.init($grid, $form, 'stock_bill_item_id', 'Stock_BillItem', 'invoicing');

    var $opt = {
        postData: {
        }
    };



    var warehouseCombo = Business.categoryCombo($('#warehouse_id'), {
        editable: false,
        extraListHtml: '',
        addOptions: {
            value: 0,
            text: __('选择仓库')
        },
        defaultSelected: 0,
        trigger: true
    }, 'warehouse_id');

    var param = Public.urlParam()

    if (param['stock_bill_id'])
    {
        $opt.postData['stock_bill_id'] = param['stock_bill_id'];
    }

    if (param['item_id'])
    {
        $opt.postData['item_id'] = param['item_id'];
    }

    if (param['warehouse_id'])
    {
        $opt.postData['warehouse_id'] = param['warehouse_id'];

        warehouseCombo.selectByValue(parseInt(param['warehouse_id']));
    }


    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;
        $opt.postData['item_id'] = api.data.rowData.item_id;
        $opt.postData['warehouse_id'] = api.data.rowData.warehouse_id;
        $opt.postData['stock_bill_id'] = api.data.rowData.stock_bill_id;
    } else {

    }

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