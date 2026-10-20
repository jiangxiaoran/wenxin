
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        setting: function(e, t, i) {
            var r = __('编辑');
           
            var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
            };
            n = SYS.CONFIG.index_url + '?ctl=Separate_Assount&met=manageRecord';
         

            var a = 1200 ,
                s = 600 ;

            o.dialogData = this.$dialogData;

            $.dialog({
                title: r,
                content: 'url:' + n,
                data: o,
                width: a,
                height: s,
                max: !0,
                min: !1,
                cache: !1,
                lock: !0
            });


        },
        infoDetail: function(e, t, i) {
            var r = __('详情');
           
            var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
            };
            n = SYS.CONFIG.index_url + '?ctl=Separate_Assount&met=manageRecorddetail';
         

            var a = 1200 ,
                s = 600 ;

            o.dialogData = this.$dialogData;

            $.dialog({
                title: r,
                content: 'url:' + n,
                data: o,
                width: a,
                height: s,
                max: !0,
                min: !1,
                cache: !1,
                lock: !0
            });


        },
        operFormatter: function(val, row, index) {
           
            var html_con = '' ;
            html_con += '<div class="operating" data-id="' + row.id + '">';
          //  html_con += '<a href="javascript:;" class="btn-editone" data-w="700" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a>' ;
          //  html_con += '<a href="javascript:;" class="btn-work" data-toggle="tooltip" title="人工分账" data-original-title="人工分账">人工分账</a>' ;
            html_con += '<a href="javascript:;" class="btn-check" data-w="700" data-toggle="tooltip" title="' + __('查看') + '" data-original-title="' + __('查看') + '">' + __('查看') + '</a>' ;
           // html_con += '<a href="javascript:;" class="btn-work" data-toggle="tooltip" title="人工分账" data-original-title="人工分账">分账</a>' ;
           // html_con += '<a href="javascript:;" class="btn-workpan" data-toggle="tooltip" title="人工回盘" data-original-title="人工回盘">回盘</a>' ;

            html_con += '</div>' ;

            return html_con;
        },
        initGridEvent:function(){
            var e = this.$grid,
                t = this;

            
            
            // 编辑信息
            e.on('click', '.operating .btn-editone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');

                t.$w  = 1200 ;
                t.$h = 600 ;
                var i = $(this).parent().data('id');
                t.setting('edit', i, e);

            });
            // 查看详情信息
            e.on('click', '.operating .btn-check', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');

                t.$w  = 1200 ;
                t.$h = 600 ;
                var i = $(this).parent().data('id');
                t.infoDetail('edit', i, e);
            });

            
            // 删除记录
            e.on('click', '.operating .btn-delone', function(e) {
               
                    e.preventDefault();
                    var id = $(this).parent().data('id');
                    $.dialog.confirm(__('确定要删除吗？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Separate_Assount&typ=json&met=delRerods",{id:id}, function (resp)
                        {
                            if (200 == resp.status)
                            {
                                t.$grid.bootstrapTable("updateByUniqueId", {id:resp.data.id, row:resp.data});
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: __("操作失败！") + resp.msg})
                            }
                        })
                    });


            });

            // 人工处理
            e.on('click', '.operating .btn-work', function(e) {
                    e.preventDefault();

                    var id = $(this).parent().data('id');

                    var params= {};
                    params.id = id ; 


                    $.dialog.confirm(__('确定要人工分账吗？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Separate_Assount&typ=json&met=workset",params, function (resp)
                        {
                            if (200 == resp.status)
                            {
                                t.$grid.bootstrapTable("updateByUniqueId", {id:resp.data.id, row:resp.data});
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: __("操作失败！") + resp.msg})
                            }
                        })
                    });
            });
            

            // 人工回盘处理
            e.on('click', '.operating .btn-workpan', function(e) {
                    e.preventDefault();

                    var id = $(this).parent().data('id');

                    var params= {};
                    params.id = id ; 


                    $.dialog.confirm(__('确定要人工回盘吗？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Separate_Assount&typ=json&met=worksetHuiPan",params, function (resp)
                        {
                            if (200 == resp.status)
                            {
                                t.$grid.bootstrapTable("updateByUniqueId", {id:resp.data.id, row:resp.data});
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: __("操作失败！") + resp.msg})
                            }
                        })
                    });
            });








            // 批量人工分账
            
            $("#handleBtnSep").click(function(e){
                    e.preventDefault();
                    var params= {};
                    $.dialog.confirm(__('确定要人工分账吗？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Separate_Assount&typ=json&met=handleSeparate",params, function (resp)
                        {
                            if (200 == resp.status)
                            {
                                 parent.parent.Public.tips({content: __("操作完成！") + resp.msg}) ;
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: __("操作失败！") + resp.msg})
                            }
                        })
                    });
            });

            // 回盘处理
            $("#handleBtnPan").click(function(e){
                    e.preventDefault();
                    var params= {};
                    $.dialog.confirm(__('确定要人工回盘处理吗？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Separate_Assount&typ=json&met=handleCounteroffer",params, function (resp)
                        {
                            if (200 == resp.status)
                            {
                                 parent.parent.Public.tips({content: __("操作完成！") + resp.msg}) ;
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: __("操作失败！") + resp.msg})
                            }
                        })
                    });
            });
           







             //搜索
             // 根据条件搜索
                $('a[data-id="btn-search"]').click(function( e ){
                    e.preventDefault();
                    var form = $(this).parents('form');
                    var queryConditions = form.serializeJSON();
                    var param = {query:queryConditions};
                    t.refreshGrid(param);
                });


            // 统计数据信息
            
           params = {};
           Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Separate_Assount&typ=json&met=staticHandleNums",params, function (resp)
            {
                    if (200 == resp.status)
                    {
                        var  data = resp.data ;
                        var  numsFile = data.numsFile ;
                        var  numsOrder = data.numsOrder ;
                        var  numsRocord = data.numsRocord ;
                        $("#numsOrder").html(numsOrder);
                        $("#numsRocord").html(numsRocord);
                        $("#numsFile").html(numsFile);

                    }
                            
            });
        
            return this;
        },
        initField: function(rowData) {


            if (rowData.id) {
               $('#id').val(rowData.id);
                $('#strServer').val(rowData.strServer);
                $('#strServerPort').val(rowData.strServerPort);
                $('#strServerUsername').val(rowData.strServerUsername);
                $('#strServerPassword').val(rowData.strServerPassword);

                
                
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
                $('#id').val(rowData.id);
                $('#strServer').val(rowData.strServer);
                $('#strServerPort').val(rowData.strServerPort);
                $('#strServerUsername').val(rowData.strServerUsername);
                $('#strServerPassword').val(rowData.strServerPassword);

                
            return this;
        }
    });


     var $col_model = [
        {
            field: "id",
            title: __("ID号"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:100,
        },
        {
            field: "user_id",
            title: __("用户ID"),
            align: 'center',
            width: 200,
            fixed:true
        },
        {
            field: "useraccouynt",
            title: __("用户名"),
            align: 'center',
            width: 200,
            fixed:true
        },
        {
            field: "order_id",
            title: __("单号[订单/结算单/分销提现/分销订单]"),
            align: 'center',
            width: 200,
            fixed:true
        },
        {
            field: "mid",
            title: __("商家商户号"),
            align: 'center',
            visible:true,
             width: 200,
            fixed:true
        },
        {
            field: "storecompanycode",
            title: __("商家企业号"),
            align: 'center',
            visible:true,
             width: 200,
            fixed:true
        },
        {
            field: "platMid",
            title: __("平台商户号"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 200,
        },
        {
            field: "companycode",
            title: __("平台企业号"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 200,
        },
         {
            field: "amount",
            title: __("分账/划付/代付金额(￥)"),
            align: 'center',
            width:  200,
        },
        {
            field: "createtimestr",
            title: __("创建时间"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:200,
        },
        {
            field: "uptimestr",
            title: __("时间"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 200,
        },
        {
            field: "unipaytypestr",
            title: __("支付方式(银联)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 200,
        },
        {
            field: "billNo",
            title: __("交易流水号(银联)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 250,
        },
        {
            field: "order_amount",
            title: __("订单金额(￥)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 100,
        },
        {
            field: "order_return_amount",
            title: __("退款金额(￥)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 100,
        },
        {
            field: "store_id",
            title: __("店铺ID"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 100,
        }, 
        {
            field: "storename",
            title: __("店铺"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 200,
        },
        {
            field: "statusstr",
            title: __("状态(分账/化付)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 150,
        },
        {
            field: "groupid",
            title: __("集团号(银联)"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 100,
        },
        {
            field: "banknum",
            title: __("银行卡号"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 200,
        },
        {
            field: "bankusername",
            title: __("收款人姓名"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 200,
        },
        {
            field: "accounttypestr",
            title: __("分账方式"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width: 150,
        },
        {
            field: "recordtypestr",
            title: __("记录类型"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:150,
        },
         {
             field: "datatypename",
             title: __("数据源"),
             align: 'center',
             sortable:false,
             order:'asc',
             visible:true,
             width:150,
         },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operFormatter,//按钮
            width: 250,
            sortable:false,
            order:'asc',
            visible:true
        }

    ];



    $handle.init($grid, $form, 'recordLists', 'Separate_Assount',"");

    //$handle.$url.lists += '&activity_type_id=' + Public.urlParam()['activity_type_id'];
    // 列表信息
    $handle.$url.lists =  $handle.ctl + '&met=recordLists&typ=json';
    // 编辑页面信息
    $handle.$url.edit =  $handle.ctl + '&met=editTradeRecord&typ=json';

    var $opt = {
        sortName: "id", //指定默认排序的列
        sortOrder: "desc", //指定默认排序方式
        toolbar:'#toolbar',
        toolbarAlign:'right',
        /****
        queryParams:{
        }
        ****/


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
