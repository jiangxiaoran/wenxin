$(function () {
   var tableObj = $('#J_balanceTable').DataTable({
        "language": {
            "lengthMenu": "每页 _MENU_ 条记录",
            "zeroRecords": "没有找到记录",
            "info": "第 _PAGE_ 页 ( 总共 _PAGES_ 页 )",
            "infoEmpty": "无记录",
            "infoFiltered": "(从 _MAX_ 条记录过滤)",
            "search": "搜索",

            /**
             * Pagination string used by DataTables for the built-in pagination
             * control types.
             *  @namespace
             *  @name DataTable.defaults.language.paginate
             */
            "paginate": {
                "first": "第一页",
                "last": "最后一页",
                "next": "下一页",
                "previous": "上一页"
            }

        },
        "bFilter" : false,
        "bSort" : false,
        "bLengthChange": false,

        "processing": true,
        "serverSide": true,

        //请求url
        "sAjaxSource" : SYS.CONFIG.index_url + '?mdu=pay&ctl=Index&met=consumeRecord&typ=json',
        //服务器端，数据回调处理
        "fnServerData" : function(url, data, fnCallback) {
            $.ajax({
                "dataType" : 'json',
                "type" : "post",
                "url" : url,
                "data" : {aDataSet:data, 'trade_type_id':window.get_trade_type_id},
                "success" : function(resp){
                    var o = {};
                    o['data'] = resp.data.items;
                    o['recordsTotal'] = resp.data.total;
                    o['recordsFiltered'] = resp.data.records;
                    fnCallback(o);
                     tableObj.clear();
                 }
            });
        },

        "columns": [
            //{"data": "consume_trade_id"},
            //{"data": "trade_title"},
            {"data": "record_money"},
            {
                "data": "trade_type_id",
                "render": function ( data, type, full, meta ) {
                    var r = {
                        "1201": "购物",
                        "1202": "转账",
                        "1203": "充值",
                        "1204": "提现",
                        "1205": "销售",
                        "1206": "佣金",
                        "1207": "退款",
                        "1208": "退货",
                        "1209": "转账收款",
                        "1210": "佣金",
                        "1211": "分红",
                        "1212": "购买SP",
                        "1213": "销售SP"
                    };

                    var d = typeof r[data] == 'undefined' ? '' : r[data];

                    return '<span class="badge badge-dark">' + d + '</span>';
                }
            },
            {"data": "record_time"},
            {"data": "record_title"}
            //{"data": "trade_pay_time"}
        ]
    });
});
