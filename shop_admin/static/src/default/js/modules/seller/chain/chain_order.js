$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },
        initGridEvent: function() {

            var $grid = this.$grid;
            var $handle = this;

            $grid.on("click", '.operating .btn-detail', function(e)
            {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var title = __(id + '-订单详情');
                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Chain_Order&met=detail&order_id=' + id;


                parent.tab.addTabItem({
                    tabid: 'Order_Base-detail',
                    text:title,
                    url: url
                });
                return 1;
            });
            return this;
        },
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.order_id + '">' ;
            if(row.delivery_type_id == 10)
            {
                html_con += '<a href="javascript:;" class="btn-detail" data-toggle="tooltip" title="详情" data-original-title="详情">详情</a>';
            }
            html_con +='</div>';
            return html_con;
        }
    });

    var $col_model = [{
        field: "order_id",
        title: __("订单号"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function (val, row, index) {
            return sprintf('<span  data-id="%s"><a href="javascript:void(0)" class="ui-icon-info">%s</a></span>', row.id, val);
        }
    }, {
        field: "order_time",
        title: __("下单时间"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "buyer_user_name",
        title: __("客户名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_is_shipped",
        title: __("发货状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            if (row.delivery_type_id == 5) {
                if(row.order_state_id==2070)
                {
                    var r = {
                        "3030": '<span class="badge badge-danger">已取消</span>',
                        "3031": '<span class="badge badge-success">已提货</span>',
                        "3032": '<span class="badge badge-info">已完成</span>',
                    };

                }else
                {
                    var r = {
                        "3030": '<span class="badge badge-danger">待提货</span>',
                        "3031": '<span class="badge badge-success">已提货</span>',
                        "3032": '<span class="badge badge-info">已完成</span>',
                    };
                }

            } else {
                var r = {
                    "3030": '<span class="badge badge-danger">未发货</span>',
                    "3031": '<span class="badge badge-success">部分发货</span>',
                    "3032": '<span class="badge badge-info">已发货</span>',
                };
            }
            return r[val];
        }
    }, {
        field: "order_state_id",
        title: __("订单状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            if (row.delivery_type_id == 5) {
                var r = {
                    "2010": __("待付款"),
                    "2011": __("待订单审核"),
                    "2013": __("待财务审核"),
                    "2020": __("待配货/待出库审核"),
                    "2030": __("待发货"),
                    "2040": __("已发货/待自提中"),
                    "2060": __("已完成/已签收"),
                    "2070": __("已取消/已作废")
                };

            }else{
                var r = {
                    "2010": __("待付款"),
                    "2011": __("待订单审核"),
                    "2013": __("待财务审核"),
                    "2020": __("待配货/待出库审核"),
                    "2030": __("待发货"),
                    "2040": __("已发货/待收货确认"),
                    "2060": __("已完成/已签收"),
                    "2070": __("已取消/已作废")
                };

            }

            return r[val];
        }
    }, {
        field: "order_is_paid",
        title: __("付款状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "3010": __("未付款"),
                "3011": __("付款待审核"),
                "3012": __("部分付款"),
                "3013": __("已付款")
            };
            return r[val];
        }
    }, {
        field: "order_is_received",
        title: __("收货状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("未收货"),
                __("已收货")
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

    $handle.init($grid, $form, 'order_id', 'Chain_Order', 'chain');
    $handle.$url.lists += '&chain_id=' + Public.urlParam()['chain_id'];
    var $opt = {
        sortname:'order_time',//指定默认排序的列
        sortorder:"DESC",//指定默认排序方式
        multiselect: true,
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