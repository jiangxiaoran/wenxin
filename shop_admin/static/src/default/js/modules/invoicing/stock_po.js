$(function() {
    $(document).on('click', '.ui-chooser-item', function (e)
    {
        e.preventDefault();

        var row_id = $(e.currentTarget).data('id');


        var $grid = $("#grid_po");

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

        operFormatter : function (val, row, index)
        {
            var cls = '';

            if(row.po_checked == 1){

                cls = 'disabled';
            }

            if(position == 'verify')
            {

                var html_con = '<div class="operating" data-id="' + row.id + '"><span class="ui-icon ui-icon-circle-arrow-s ' + cls + '" title="入库">';

            }
            else
            {
                var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone ' + cls + '" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a><span class="ui-icon ui-icon-trash ' + cls + '" title="删除"></span></div>';
            }
            return html_con;
        },

        initDom: function() {
            return this;
        },

        initEvent: function() {

            var $grid = this.$grid;

            var $handle = this;

            $grid.on('click', '.operating .ui-icon-circle-arrow-s', function(e) {
                e.preventDefault();
                //
                var id = $(this).parent().data('id');

                handle.operate('storage_in', id);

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

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    var title = __('入库');

                    var url = SYS.CONFIG.index_url + '?mdu=invoicing&ctl=Stock_Po&met=manage&typ=e&editable=1&po_id=' + this.getRowData(row_id)['po_id'];

                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

            }
            else if(oper == 'add')
            {
                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    var title = __('入库');

                    var url = SYS.CONFIG.index_url + '?mdu=invoicing&ctl=Stock_Po&met=manage&typ=e&editable=2&po_id=' + this.getRowData(row_id)['po_id'];

                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }
            }
            else if(oper == 'storage_in')
            {

                var title = __('入库');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                var url = SYS.CONFIG.index_url + '?mdu=invoicing&ctl=Stock_Po&met=manage&typ=e&editable=3&po_checked=1&po_id=' + this.getRowData(row_id)['po_id'];
            }
            else
            {
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                var url = SYS.CONFIG.index_url + '?mdu=invoicing&ctl=Stock_Po&met=manage&typ=e&editable=2&po_id=' + this.getRowData(row_id)['po_id'];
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


        callback: function (data, oper, $handle, dialogWin)
        {
            var gridData = this.$grid.data('gridData');
            if (!gridData)
            {
                gridData = {};
                this.$grid.data('gridData', gridData);
            }

            //计算期初余额字段difMoney
            //data.difMoney = data.amount - data.periodMoney;

            var key = data[this.$priKey];
            gridData[key] = data;

            if (oper == "edit" || oper == 'storage_in')
            {
                this.$grid.jqGrid('setRowData', key, data);
                $handle && $handle.$api.close();
            }
            else
            {
                this.$grid.jqGrid('addRowData', key, data, 'first');
                $handle && $handle.resetForm(data);
            }
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#po_id').val(rowData.po_id);
                $('#po_number').val(rowData.po_number);
                $('#po_checked').val(rowData.po_checked);
                $('#po_date').val(rowData.po_date);
                $('#po_modify_time').val(rowData.po_modify_time);
                $('#pol_time').val(rowData.pol_time);
                $('#store_id').val(rowData.store_id);
                $('#supplier_id').val(rowData.supplier_id);
                $('#po_remark').val(rowData.po_remark);
                $('#employee_id').val(rowData.employee_id);
                $('#admin_id').val(rowData.admin_id);
                $('#po_other_money').val(rowData.po_other_money);
                $('#po_amount').val(rowData.po_amount);
                $('#po_items').val(rowData.po_items);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#po_id').val('');
            $('#po_number').val('');
            $('#po_checked').val('');
            $('#po_date').val('');
            $('#po_modify_time').val('');
            $('#pol_time').val('');
            $('#store_id').val('');
            $('#supplier_id').val('');
            $('#po_remark').val('');
            $('#employee_id').val('');
            $('#admin_id').val('');
            $('#po_other_money').val('');
            $('#po_amount').val('');
            $('#po_items').val('');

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
    },  {
        field: "po_number",
        title: __("购货编号"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "po_checked",
        title: __("是否审核"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "0": __("未审核"),
                "1": __("已审核"),
            };
            return r[val];
        }
    }, {
        field: "po_date",
        title: __("单据日期"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "supplier_name",
        title: __("供应商"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "employee_id",
        title: __("采购员"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "admin_account",
        title: __("制单人"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "po_amount",
        title: __("应付金额"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "detail",
        title: __("详情"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function (val, row, index)
        {
            var html_con = '<div class="operating"  data-id="' + row.id + '" ><a href="javascript:;"" class="btn-detailone" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('详情') + '">' + __('详情') + '</a></div>';
            return html_con;
        }
    }];

    $handle.init($grid, $form, 'po_id', 'Stock_Po', 'invoicing');

    var t = Public.urlParam()

    var $opt = {
        postData : {
            'po_id' : t['po_id'],
            'po_checked' : t['po_checked'],
        },

    };


    if ($('#supplier_id').length > 0)
    {

        var supplierCombo = Business.categoryCombo($('#supplier_id'), {
            editable: false,
            extraListHtml: '',
            addOptions: {
                value: 0,
                text: __('选择供应商')
            },
            defaultSelected: 0,
            trigger: true
        }, 'supplier_id');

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

        var t = Public.urlParam();
        $handle.$dialogData['po_id'] = t['po_id'];
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();


        if (typeof supplierCombo != 'undefined')
        {

            if (typeof api.data.rowData != 'undefined' && typeof api.data.rowData['supplier_id'] != 'undefined')
            {
                supplierCombo.selectByValue(api.data.rowData['supplier_id']);
                if(t['editable'] == 1 ||t['editable'] == 3 )
                {
                    supplierCombo.disable()
                }

            }

        }
    }


    function init_grid_item()
    {
        var $grid = $("#grid_po");

        if ($grid.length > 0)
        {

            var $handle_item = $.extend(handle, {

            });

            $handle_item.init($('#grid_po'), $form, 'po_id','Stock_Po', 'invoicing');

            var w = $('.form-section.col-sm-12').width();

            if ($grid.length > 0) {

                if (frameElement && frameElement.api) {
                    //var curRow, curCol, curArrears;
                    var api = frameElement.api;

                        //grid bill item
                        var $col_item_model = [{
                            field: "operate",
                            title: __("操作"),
                            align: "center",
                            visible: true,
                            formatter: $handle_item.operNewFormatter
                        }, {
                            field: "item_id",
                            title: __("商品编码"),
                            classes: "",
                            align: "center",
                            visible: true,
                        }, {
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
                            editable: true
                        }, {
                            field: "bill_item_unit_price",
                            title: __("采购单价"),
                            classes: "",
                            align: "center",
                            visible: true,
                            editable: true
                        }, {
                            field: "bill_item_subtotal",
                            title: __("小计"),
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

                    var t = Public.urlParam();

                    if(api.data.oper == 'storage_in')$('#po_checked').val(1);
                    var $opt = [];

                        if(api.data.oper == 'add')
                        {

                            $opt = {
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
                        else if(api.data.oper == 'edit')
                        {
                            $opt = {
                                url:null,
                                data: api.data.rowData.po_items,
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
                                },
                                postData : {
                                    'po_checked' : t['po_checked']
                                }
                            };
                        }
                        else
                        {

                            $opt = {
                                url:null,
                                data: api.data.rowData.po_items,
                                datatype: 'local',
                                colModel: $col_item_model,
                                cellEdit: false,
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
                                },
                                postData : {
                                    'po_checked' : t['po_checked']
                                }
                            };

                        }




                }

                $handle_item.initDom().initGrid($col_model, $opt).initGridEvent();

                if(api.data.oper != 'add')
                {
                    var t = Public.urlParam();

                    $handle_item.$dialogData['po_id'] = t['po_id'];
                    $handle_item.$dialogData['po_checked'] = t['po_checked'];
                }


            }
        }
    }

    setTimeout(init_grid_item, 200);
});