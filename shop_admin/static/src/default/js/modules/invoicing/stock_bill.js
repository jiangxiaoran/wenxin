$(function() {


    $(document).on('click', '.ui-chooser-item', function (e)
    {
        e.preventDefault();

        var row_id = $(e.currentTarget).data('id');


        var $grid = $("#grid_bill_item");

        filterProductItem(function (ids, obj)
        {


            var item_id = [];

            for(var i=0; i<ids.length; i++)
            {
                var item = obj[ids[i]];

                item_id.push(ids[i]);

                item.item_label = item.item_id + ' ' + item.item_name;
                var su = $grid.jqGrid('setRowData', row_id, item);

                console.log(ids[i]);
                console.log(item);
                /*
                if (su)
                {
                    $(this).parents('td').removeAttr('class');
                    $(this).parents('tr').removeClass('selected-row ui-state-hover');
                    $grid.jqGrid('resetSelection');
                    $handle._self.newId--;
                }
                */
            }
        }, [], 'seller')

    });

    var $grid = $("#table");


    var $form = $("#manage-form");
    var $handle = $.extend(handle, {



        operFormatter: function (val, row, index) {

            var cls = '';

            if( row.stock_bill_checked == 1)
            {
                cls = 'disabled';
            }

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone ' + cls + '" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a><a href="javascript:;"" class="btn-delone ' + cls + '" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a><a href="javascript:;"" class="stock-in ' + cls + '" data-toggle="tooltip" title="入库" data-original-title="入库">入库</a></div>';

            return html_con;
        },


        initGridEvent: function() {
            var $handle = this;

            this.$grid.on('click', '.operating .stock-in:not(.disabled)', function(e) {
                e.preventDefault();
                //
                var id = $(this).parent().data('id');

                handle.operate('storage_in', id);

            });

            this.$grid.on('click', '.operating .btn-detail:not(.disabled)', function(e) {
                e.preventDefault();
                //
                var id = $(this).parent().data('id');

                handle.operate('detail', id,e);

            });

            return this;

        },

        //修改、新增
        operate: function (oper, row_id, e)
        {

            var url = this.$url.manage

            if (oper == 'detail')
            {
                //根据单据类型修正名称
                var title = __('出入库');
                console.info(this.$grid);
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
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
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

                return ;
                /*
                 parent.tab.addTabItem({
                 text:title,
                 url: url
                 });
                 */
            }
            else if(oper == 'storage_in')
            {
                var url = SYS.CONFIG.index_url + '?mdu=invoicing&ctl=Stock_Bill&met=storage&typ=e';

                var title = __('入库');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

            }
            else if(oper == 'add')
            {
                var t = Public.urlParam()
                url = url + '&bill_type_id=' + t['bill_type_id'];

                var title = __('新增');

                var data = {oper: oper, callback: this.callback.bind(this)};

            }
            else
            {
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
            }

            var w = this.$w;
            var h = this.$h;
            data.dialogData = this.$dialogData;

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


            return;
        },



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


                $('#stock_bill_id').attr("readonly", "readonly");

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

            $('#stock_bill_id').attr("readonly", "readonly");

            return this;
        }
    });

    var $col_model = [];
    {
        $col_model = [{
            field: "stock_bill_number",
            title: __("单号"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "stock_bill_date",
            title: __("单据日期"),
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
            formatter: function(val, row, index) {
                var r = {
                    "2701": __("采购入库"),
                    "2702": __("退货入库"),
                    "2703": __("调库入库"),
                    "2704": __("盘盈入库"),
                    "2705": __("期出入库"),
                    "2706": __("手工入库"),
                    "2751": __("销售出库"),
                    "2752": __("损坏出库"),
                    "2753": __("调库出库"),
                    "2754": __("盘亏出库"),
                    "2755": __("手工出库")
                };
                return r[val] || __('未知');
            }
        }, {
            field: "stock_bill_checked",
            title: __("是否审核"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("是"),
                    "0": __("否")
                };
                return r[val];
            }
        },  {
            field: "bill_type_id",
            title: __("业务类别"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "2750": __("入库"),
                    "2700": __("出库")
                };
                return r[val];
            }
        }, {
            field: "order_id",
            title: __("源单号码"),
            classes: "",
            align: "center",
            visible: true,
        }, {
            field: "detail",
            title: __("详情"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function (val, row, index)
            {
                var html_con = '<div class="operating"  data-id="' + row.id + '" ><a href="javascript:;"" class="btn-detail" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看订单详情') + '">' + __('详情') + '</a></div>';
                return html_con;
            }
        }];
    }


    $handle.init($grid, $form, 'stock_bill_id','Stock_Bill', 'invoicing');

    var t = Public.urlParam()

    var $opt = {
        postData : {
            'bill_type_id' : t['bill_type_id'],
            'stock_transport_type_id' : t['stock_transport_type_id'],
            'stock_bill_checked' : t['stock_bill_checked'],
        },
    };

    var bill_type = 'bill_type_all';

    if (t['bill_type_id'] == StateCode.BILL_TYPE_OUT )
    {
        bill_type = 'bill_type_out';
    }
    else if (t['bill_type_id'] == StateCode.BILL_TYPE_IN)
    {
        bill_type = 'bill_type_in';
    }
    else
    {
        bill_type = 'bill_type_all';
    }

    if ($('#stock_transport_type_id').length > 0)
    {
        var billTypeCombo = Business.categoryCombo($('#stock_transport_type_id'), {
            editable: false,
            extraListHtml: '',
            addOptions: {
                value: 0,
                text: __('选择类型')
            },
            defaultSelected: 0,
            trigger: true
        }, bill_type);

    }


    if ($('#warehouse_id').length > 0)
    {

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

    }


    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }



    var t = Public.urlParam();
    $handle.$dialogData['bill_type_id'] = t['bill_type_id'];
    $handle.$dialogData['stock_transport_type_id'] = t['stock_transport_type_id'];
    $handle.$url.manage = $handle.$url.manage + '&bill_type_id=' +  t['bill_type_id'] + '&stock_transport_type_id=' + t['stock_transport_type_id'] ;

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();

        if (typeof warehouseCombo != 'undefined')
        {

            if (typeof api.data.rowData != 'undefined' && typeof api.data.rowData['warehouse_id'] != 'undefined')
            {
                warehouseCombo.selectByValue(api.data.rowData['warehouse_id']);
                warehouseCombo.disable()
            }

        }
    }




    function init_grid_item()
    {
        var $bill_item_grid = $("#grid_bill_item");

        if ($bill_item_grid.length > 0)
        {

            var $handle_item = $.extend(handle, {

            });



            $handle_item.init($('#grid_bill_item'), $form, 'stock_bill_id','Stock_Bill', 'invoicing');
            var w = $('.form-section.col-sm-12').width();

            var t = Public.urlParam();

            if ($bill_item_grid.length > 0) {

                if (frameElement && frameElement.api) {
                    //var curRow, curCol, curArrears;
                    var api = frameElement.api;

                    if(api.data.oper == 'add')
                    {
                        //grid bill item
                        var $col_item_model = [{
                            field: "operate",
                            title: __("操作"),
                            formatter: $handle_item.operNewFormatter
                        },  {
                            field: "item_label",
                            title: __("商品SKU"),
                            classes: "",
                            align: "center",
                            visible: true,
                            editable: false,
                            formatter:function (val, row, index){

                                var rowId = opt.rowId;

                                if(row.invNumber) {
                                    //商品名称
                                }
                                else
                                {

                                }

                                var name = ''

                                if (val)
                                {
                                    name = val;
                                }
                                else
                                {
                                }
                                return '<div class="select_item" style="position: relative">' + name + '<span class="ui-icon-ellipsis pull-right ui-chooser-item" data-id="' + rowId + '"></span></div>'
                            }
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
                            title: __("数量"),
                            classes: "",
                            align: "center",
                            visible: true
                        }, {
                            field: "bill_item_remark",
                            title: __("备注"),
                            classes: "",
                            align: "center",
                            visible: true,
                            editable: !0
                        }];

                        var $opt = {
                            url:null,
                            data: [[]],
                            datatype: 'local',
                            colModel: $col_item_model,
                            cellEdit: true,
                            width: w,
                            height: 200,
                            loadComplete: function (response)
                            {
                            },
                            gridComplete: function() {
                                //②在gridComplete调用合并方法
                                var gridName = "item_id";
                                //Merger(gridName, 'item_id');
                                //Merger(gridName, 'product_name');
                            }
                        };
                    }

                    if(api.data.oper == 'detail')
                    {
                        var $col_item_model = [{
                            field: "item_id",
                            title: __("商品编码"),
                            classes: "",
                            align: "center",
                            visible: true,
                             editable: !0,
                        }, {
                            field: "product_name",
                            title: __("商品名称"),
                            classes: "",
                            align: "center",
                            visible: true
                        },{
                            field: "item_name",
                            title: __("规格"),
                            classes: "",
                            align: "center",
                            visible: true
                        }, {
                            field: "bill_item_quantity",
                            title: __("数量"),
                            classes: "",
                            align: "center",
                            visible: true,
                            editable:true
                        },  {
                            field: "bill_item_remark",
                            title: __("备注"),
                            classes: "",
                            align: "center",
                            visible: true,
                            editable: !0
                        }];


                        var $opt = {
                            url: SYS.CONFIG.index_url + '?mdu=invoicing&ctl=Stock_Bill&met=get&typ=json',
                            data:{},
                            colModel: $col_item_model,
                            cellEdit: false,
                            width: w,
                            height: 200,
                            postData : {
                                'stock_bill_id' : t['stock_bill_id']
                            },
                        };

                        //api.button({
                        //    id: "confirm", name: '修改', focus: !0,
                        //})
                        //
                        var btn = [__("确定"), __("取消")];
                        api.button({
                            id: "confirm", name: btn[0], focus: !0, callback: function ()
                            {
                            }
                        }, {id: "cancel", name: btn[1]})
                    }
                }

                $handle_item.initDom().initGrid($col_model, $opt).initGridEvent();

                $handle_item.$dialogData['bill_type_id'] = t['bill_type_id'];
                $handle_item.$dialogData['stock_transport_type_id'] = t['stock_transport_type_id'];


                /*
                if(position == 'stock_bill_storage')
                {
                    $handle_item.$dialogData['stock_bill_checked'] = 1;
                }
                else if(position == 'waitting')
                {
                    $handle_item.$dialogData['stock_bill_checked'] = 0;
                }
                */
            }
        }
    }

    setTimeout(init_grid_item, 200);
});