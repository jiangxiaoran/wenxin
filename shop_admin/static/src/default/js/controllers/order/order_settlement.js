$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");

    var $query = Public.urlParam();

    var act_os_state = "";
    if(typeof $query.act_os_state !="undefined"){
         act_os_state = $query.act_os_state ;
    }
    $("#act_os_state").val(act_os_state);





    var $handle = $.extend(handle, {
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-detail" data-toggle="tooltip" title="详情" data-original-title="详情">详情</a></div>';
            return html_con;
        },
        initDom:function(){
            $('#start_datetime').datepicker();
            $('#end_datetime').datepicker();
            return this;
        },
        initGridEvent:function(){
            var e = this.$grid,
                t = this;
            //查看详情
            $grid.on('click', '.operating .btn-detail', function(e) {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var title = __(id + '-结算单详情');
                var url = SYS.CONFIG.index_url + '?ctl=Order_Settlement&met=detail&os_id=' + id;

                parent.tab.addTabItem({
                    tabid: 'Order_Settlement-detail',
                    text : title,
                    url  : url
                });

            });

            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#os_id').val(rowData.os_id);
                $('#os_start_time').val(rowData.os_start_time);
                $('#os_end_time').val(rowData.os_end_time);
                $('#os_order_amount').val(rowData.os_order_amount);
                $('#os_shipping_amount').val(rowData.os_shipping_amount);
                $('#os_order_return_amount').val(rowData.os_order_return_amount);
                $('#os_commission_amount').val(rowData.os_commission_amount);
                $('#os_commission_return_amount').val(rowData.os_commission_return_amount);
                $('#os_store_expense_amount').val(rowData.os_store_expense_amount);
                $('#os_amount').val(rowData.os_amount);
                $('#os_datetime').val(rowData.os_datetime);
                $('#os_date').val(rowData.os_date);
                $("input[name='os_state'][value='" + rowData.os_state + "']").click();
                $('#os_pay_date').val(rowData.os_pay_date);
                $('#os_pay_content').val(rowData.os_pay_content);
                $('#store_id').val(rowData.store_id);
                $('#store_name').val(rowData.store_name);
                $("input[name='kind_id'][value='" + rowData.kind_id + "']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#os_id').val('');
            $('#os_start_time').val('');
            $('#os_end_time').val('');
            $('#os_order_amount').val('');
            $('#os_shipping_amount').val('');
            $('#os_order_return_amount').val('');
            $('#os_commission_amount').val('');
            $('#os_commission_return_amount').val('');
            $('#os_store_expense_amount').val('');
            $('#os_amount').val('');
            $('#os_datetime').val('');
            $('#os_date').val('');
            $("input[name='os_state'][value='1']").click();
            $('#os_pay_date').val('');
            $('#os_pay_content').val('');
            $('#store_id').val('');
            $('#store_name').val('');
            $("input[name='kind_id'][value='1']").click();

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "os_id",
        title: __("结算单编号"),
        classes: "",
        align: "left",
        visible:true
    }, {
        field: "store_name",
        title: __("店铺名称"),
        classes: "",
        align: "center",
        visible:true
    },{
        field: "os_start_time",
        title: __("结算开始日期"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_end_time",
        title: __("结算结束日期"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_order_amount",
        title: __("订单金额"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_commission_amount",
        title: __("平台佣金金额"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_subsite_commission_amount",
        title: __("分站佣金金额"),
        classes: "",
        align: "center",
        visible:true
    },{
        field: "os_order_return_amount",
        title: __("退单金额"),
        classes: "",
        align: "center",
        visible:true
    },{
        field: "os_commission_return_amount",
        title: __("平台退还佣金"),
        classes: "",
        align: "center",
        visible:true
    },{
        field: "os_subsite_commission_return_amount",
        title: __("分站退还佣金"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_amount",
        title: __("应结金额"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_datetime",
        title: __("生成结算单日期"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_date",
        title: __("结算单年月份"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "os_state",
        title: __("状态"),
        classes: "",
        align: "center",
        visible:true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("默认已出账"),
                "2": __("店家已确认"),
                "3": __("平台已审核"),
                "4": __("结算完成")
            };
            return r[val];
        }
    }, {
        field: "os_datetime",
        title: __("出账日期"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "kindtypename",
        title: __("结算方式"),
        classes: "",
        align: "center",
        visible:true
    },{
        field: "operate",
        title: __("操作"),
        width: 100,
        align: "center",
        visible:true,
        formatter: $handle.operFormatter
    }, ];

    $handle.init($grid, $form, 'os_id', 'Order_Settlement', '');
    var $opt = {
        pageSize:10,
       // queryParams:$('#search-form').serializeJSON()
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