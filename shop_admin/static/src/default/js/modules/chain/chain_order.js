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
                url =  SYS.CONFIG.index_url + '?mdu=chain&ctl=Chain_Order&met=detail&order_id=' + id;


                parent.tab.addTabItem({
                    tabid: 'Order_Base-detail',
                    text:title,
                    url: url
                });
                return 1;
            });

            $grid.on('click', '.operating .btn-pick:not(.disabled)', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');

                $handle.pickUp(id, e);
            });

            //添加收款记录
            $grid.on("click", '.operating .btn-detail', function(e)
            {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var title = __(id + '-订单详情');
                url =  SYS.CONFIG.index_url + '?mdu=chain&ctl=Chain_Order&met=detail&order_id=' + id;


                parent.tab.addTabItem({
                    tabid: 'Order_Base-detail',
                    text:title,
                    url: url
                });
            });
            // 提货码操作
            $(document).on('click', '#btn-pickup', function(e) {
                e.preventDefault();
                $handle.pickUpByCode();
            });





            // 点击发货
            $grid.on("click", '.operating .btn-send', function (e) {
                e.preventDefault();
                var obj = $(this);
                var order_id = obj.parent().data('id');
              
                if(order_id.length >0){
                }else{
                    parent.Public.tips({type: 1, content: "订单号不存在"});
                    return true ;
                }
                var param = {};
                param.order_id = order_id ;

                $.dialog({
                    title: __('发货确认'),
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=logisticsManage&typ=e',
                    data: {
                        'oper':'add', rowData:param,
                        callback : function(data, oper, $hl, dialogWin){
                            // 数据重新加载刷新
                            // 刷新一下页面信息
                            var rows = {};
                            rows.order_is_shipped = "3032" ;
                            rows.order_state_id = "2040" ;
                            // 由于这个犯法回刷新整个也买你，暂时不用
                            $grid.bootstrapTable("updateByUniqueId", {id:""+order_id+"", row:rows});
                            $grid.bootstrapTable("refresh");
                            $hl.$api.close();
                            
                        }
                    },
                    width: 600,
                    height: 400,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });



            });





            return this;
        },
        pickUpByCode: function () {
            var url =  SYS.CONFIG.index_url + '?mdu=chain&ctl=Chain_Order&met=checkPickUpCode';

            parent.tab.addTabItem({
                tabid: 'checkPickUpCode',
                text: __('提货核销'),
                url: url
            });
        },

        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            var cls = '';
            if (row.order_state_id != StateCode.ORDER_STATE_SELF_PICKUP) {
                cls = 'disabled';
            }
             
            var html_con = '<div class="operating" data-id="' + row.order_id + '">' ;
            // if(row.delivery_type_id == 10)
            //  {
                 html_con += '<a href="javascript:;" class="btn-detail" data-toggle="tooltip" title="详情" data-original-title="详情">详情</a>';      
            // }

           
            if(row.delivery_type_id == 5){

            }else{


            if(row.order_state_id == "2020" || row.order_state_id == "2030" ){
                html_con += '<a href="javascript:;"" class="btn-send" data-toggle="tooltip" title="' + __('发货') + '" data-original-title="' + __('发货') + '">' + __('发货') + '</a>';
            }


              }

            html_con +='</div>';



            return html_con;
        },

        pickUp:function (order_id, e)
        {
            var title = __('提货') + order_id;
            var data = {
                rowId: order_id,
                rowData: this.getRowData(order_id),
                callback: this.callback.bind(this)
            };
            var met = 'pickUp';
            url = SYS.CONFIG.index_url + '?mdu=chain&ctl=Chain_Order&met=' + met + '&typ=e';
            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: $(window).width() * 0.8,
                height: 250,
                max: false,
                min: false,
                cache: false,
                lock: true,
                ok: function () {   // 点击确定执行的回掉操作
                    var chain_code = this.content.chain_code;
                    var send_data = {order_id:order_id, chain_code:chain_code};
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=chain&ctl=Chain_Order&met=checkPickUpCode&typ=json', send_data, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            parent.Public.tips({content: __('提货成功！')});

                            parent.reload();
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('提货失败！') + data.msg});
                        }
                    });
                },
                cancel: function () {    //   点击取消执行的回掉操作
                    return !0
                }
            });
        },

        initField: function(rowData) {
            if (rowData.order_id) {
                $('#chain_id').val(rowData.chain_id);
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
            $('#chain_id').val('');
            $('#order_id').val('');

            this.initState();

            return this;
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
        field: "item_name",
        title: __("商品"),
        classes: "",
        align: "center",
        visible: true,
         formatter: function(val, row, index) {
            return "<a style='text-align:center;display: block;margin: 10px 0 10px 20px;white-space: normal;word-break: break-all;overflow:hidden;padding-left:14px;width: 313px;' class='show-product' data-item_id='" + row.item_id + "' href='javascript:void(0)' >" +val+ "</a>";
        }
    }, {
        field: "order_item_unit_price",
        title: __("成交价"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_item_quantity",
        title: __("数量"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_item_payment_amount",
        title: __("订单金额"),
        classes: "",
        align: "center",
        visible: true
    }/*, {
        field: "order_is_review",
        title: __("订单审核"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("未审核"),
                __("已审核")
            ];
            return r[val];
        }
    }, {
        field: "order_finance_review",
        title: __("财务状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("未审核"),
                __("已审核")
            ];
            return r[val];
        }
    }, {
        field: "order_is_out",
        "index": "order_is_out",
        title: "出库状态",
        classes: "",
        align: "center",
        visible: true,
        "width": 100,
        formatter: function(val, row, index) {
            var r = {
                "3020": "未出库",
                "3021": "部分出库",
                "3022": "已出库"
            };
            return r[val];
        }
    }*/, {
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

    var $opt = {
        sortname:'order_time',//指定默认排序的列
        sortorder:"DESC",//指定默认排序方式
        multiselect: true,
    };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //two AJAX获取数据方式(每次请求)
    $("#buyer_user_id").select2({
        ajax: {
            type:'GET',
            url: SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=lists&typ=json&isDelete=2&type_number=date_format',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    user_nickname: params.term, // search term 请求参数 ， 请求框中输入的参数
                    page: params.page
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                var rows = data.data.items;

                for (var i in rows) {
                    var row = rows[i];
                    row.id = row.id;
                    row.text = row['user_nickname'];
                }
                return {
                    results: rows,
                    pagination: {
                        more: (params.page * 30) < data.total
                    }
                };
            },
            cache: true
        },
        theme: "bootstrap",
        placeholder : __('请输入管理员昵称'), //默认文字提示
        language: "zh-CN",
        tags: false,//允许手动添加
        allowClear: true,//允许清空
        escapeMarkup: function (markup) { return markup; }, // 自定义格式化防止xss注入
        minimumInputLength: 1,//最少输入多少个字符后开始查询
        formatResult: function formatRepo(repo){return repo.user_nickname;}, // 函数用来渲染结果
        formatSelection: function formatRepoSelection(repo){return repo.user_nickname;} // 函数用于呈现当前的选择
    });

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