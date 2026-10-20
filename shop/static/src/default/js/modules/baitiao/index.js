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
        "sAjaxSource" : SYS.CONFIG.index_url + '?ctl=User_Baitiao&met=consumeRecord&typ=json',
        //服务器端，数据回调处理
        "fnServerData" : function(url, data, fnCallback) {
            $.ajax({
                "dataType" : 'json',
                "type" : "post",
                "url" : url,
                "data" : {aDataSet:data},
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
            {"data": "record_time"},
            {"data": "record_total"},
            {"data": "record_title"}

        ]
    });






    var tableObj2 = $('#J_balanceTable2').DataTable({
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
        "sAjaxSource" : SYS.CONFIG.index_url + '?ctl=User_Baitiao&met=baibillRecord&typ=json',
        //服务器端，数据回调处理
        "fnServerData" : function(url, data, fnCallback) {
            $.ajax({
                "dataType" : 'json',
                "type" : "post",
                "url" : url,
                "data" : {aDataSet:data},
                "success" : function(resp){
                    var o = {};
                    o['data'] = resp.data.items;
                    o['recordsTotal'] = resp.data.total;
                    o['recordsFiltered'] = resp.data.records;
                    fnCallback(o);
                    tableObj2.clear();
                }
            });
        },

        "columns": [
            {"data": "record_total"},
            {"data": "paytime"},
            {"data": "periods"},
            {"data": "rates"},
            {"data": "repaycash"},
            {"data": "repaystatuslabel"},
            {"data": "paydatetime"},
            {
                "data": "id",
                "render": function ( data, type, full, meta ) {
                    return '<a href="javascript:void(0);" editid="'+data+'" class=" gotobill badge badge-dark">详情</a>';
                }
            },


        ]
    });







    var tableObj3 = $('#J_balanceTable3').DataTable({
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
        "sAjaxSource" : SYS.CONFIG.index_url + '?ctl=User_Baitiao&met=repaysRecord&typ=json',
        //服务器端，数据回调处理
        "fnServerData" : function(url, data, fnCallback) {
            $.ajax({
                "dataType" : 'json',
                "type" : "post",
                "url" : url,
                "data" : {aDataSet:data},
                "success" : function(resp){
                    var o = {};
                    o['data'] = resp.data.items;
                    o['recordsTotal'] = resp.data.total;
                    o['recordsFiltered'] = resp.data.records;
                    fnCallback(o);
                    tableObj3.clear();
                }
            });
        },

        "columns": [
            {"data": "record_time"},
            {"data": "record_total"},
            {"data": "statuslabel"},
            {"data": "record_title"}

        ]
    });




    // 点击账单详情
    $(document).on("click",".gotobill",function(){
        var editid = $(this).attr("editid");
        var url =  SYS.CONFIG.index_url + '?ctl=User_Baitiao&met=billdetails&typ=e&editid=' + editid ;
        window.location = url;
    })



});
