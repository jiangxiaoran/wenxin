function  changePrice(id,price)
{
    $.post(SYS.CONFIG.index_url + '?ctl=Order_Base&met=changePirce',{id:id,price:price},function(result){
        parent.Public.tips({content: __('修改成功！')});

    });
}
function  changeNotes(id,shop_notes)
{
    $.post(SYS.CONFIG.index_url + '?ctl=Order_Base&met=changeShopNotes',{id:id,shop_notes:shop_notes},function(result){
        parent.Public.tips({content: __('备注成功！')});

    });
}
// 需要统计的信息
var  static_act = "";
$(function() {

    var $grid = $("#table");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    static_act = t.static_act ;
  

    var $handle = $.extend(handle, {

        //$w : $(window).width() * 1,
        $h : $(window).height() * 0.8,
        //修改、新增
        operate: function(oper, row_id) {
            var url = SYS.CONFIG.base_url + '/administrator.php?mdu=&ctl=Order_Base&met=fahuo&typ=e';

            if (oper == 'edit'){
                if (row_id)
                {
                    var title = __('批量发货');
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    parent.tab.addTabItem({
                        tabid: 'Order_Base-fahuo',
                        text:title,
                        url: url + '&order_ids=' + row_id
                    });

                    return;
                }
            }

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: $(window).width() * 0.95,
                height: $(window).height() * 0.95,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            //to do 判断状态<span class="ui-icon ui-icon-check" title="审核"></span>
            var html_con ="";
            if(row.chain_id!=0)
            {
                var html_con ="";
                return "";
            }

            var html_con ="";
           
            html_con += '<div class="operating" data-id="' + row.id + '">';
            html_con +='<a href="javascript:;"" class="btn-detail" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看订单详情') + '">' + __('详情') + '</a>';
           if(row.kind_id==1202)
           {
               html_con += '<a href="javascript:;"" class="btn-hexiao" data-toggle="tooltip" title="' + __('核销') + '" data-original-title="' + __('核销') + '">' + __('核销') + '</a>';


           }else{
               if( row.canShipping ){
                   html_con += '<a href="javascript:;"" class="btn-send" data-toggle="tooltip" title="' + __('发货') + '" data-original-title="' + __('发货') + '">' + __('发货') + '</a>';
               }

               // 查看物流信息

               html_con += '<a href="javascript:;"" class="btn-wulu" data-toggle="tooltip" title="' + __('查看物流') + '" data-original-title="' + __('查看物流') + '">' + __('查看物流') + '</a>';
           }

            if(row.order_is_review == 3){
                html_con += '<a href="javascript:;"" class="configpays" data-toggle="tooltip" title="' + __('确认付款') + '" data-original-title="' + __('确认付款') + '">' + __('确认付款') + '</a>';
            }


            if(row.iacaneditwuinfo == 1){
                // 修改物流信息
                html_con += '<a href="javascript:;"" class="edit-send" data-toggle="tooltip" title="' + __('修改发货信息') + '" data-original-title="' + __('修改发货信息') + '">' + __('修改物流') + '</a>';
            }
            
            if(row.payment_type_id == 1305 && row.order_is_paid == 3010 && row.payment_voucher_is_upload == 1){
                // 修改物流信息
                html_con += '<a href="javascript:;"" class="verifyPaymentVoucher" data-toggle="tooltip" title="' + __('线下付款审核') + '" data-original-title="' + __('线下付款审核') + '">' + __('线下付款审核') + '</a>';
            }
            
            if(row.order_state_id == 2060 && row.invoice_is_write == 1){
                // 修改物流信息
                html_con += '<a href="javascript:;"" class="writeInvoice" data-toggle="tooltip" title="' + __('开票') + '" data-original-title="' + __('开具发票') + '">' + __('开具发票') + '</a>';
            }




            html_con +='</div>';
            return html_con;
        },

        initDom: function() {
            $("#start_datetime").datetimepicker();
            $("#end_datetime").datetimepicker();

            return this;
        },
        initEvent: function() {

            var t = this;

            $('a[data-id="btn-search"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                console.log( param );
                t.refreshGrid(param);
                //t.$grid.bootstrapTable('refresh', {query:queryConditions});

                // handle.refreshGrid(queryConditions);
            });
           $('a[id="btn-refresh"]').click(function( e ){
                e.preventDefault();
                t.refreshGrid({});
            });
            return this;
        },
        statusFormatter: function(val, row, index) {
            var text = val == 0 ? __('否') : __('是');
            var cls = val == 0 ? 'label-default' : 'label-success';
            return '<span class="set-status-store label ' + cls + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';
        },
        initGridEvent: function() {
            var egrid = this.$grid,
              t = this; 
            // 进入订单详情
            $grid.on("click", '.operating .btn-detail', function (e) {

                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var title = __(id + '-订单详情');
                var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=detail&order_id=' + id;

                parent.tab.addTabItem({
                    tabid: 'Order_Base-detail',
                    text : title,
                    url  : url
                });
                return true;
            });
           
            $grid.on('click',".set-status-store",function(id,is_enable){
            Public.ajaxPost(SYS.URL.user.overview + '&typ=json', {}, function (data) {
                console.log(data.data.is_rider);
                if(data.data.is_rider)
                {
                 
                }else
                {
                parent.Public.tips({type: 1, content: __('平台已关闭骑手，无法开启此功能') });
                }
                
                });
            });

            //添加收款记录
            $grid.on("click", '.operating .btn-plusthick', function (e) {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var title = __(id + '-订单详情');
                var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=detail&tab=fund&order_id=' + id;

                parent.tab.addTabItem({
                    tabid: 'Order_Base-detail',
                    text : title,
                    url  : url
                });
            });

            // 提货码操作
            $(document).on('click', '#btn-pickup', function (e) {
                e.preventDefault();
                $handle.pickUpByCode();
            });

            // 点击发货
            $grid.on("click", '.operating .btn-send', function (e) {
                e.preventDefault();
                var obj = $(this);
                var order_id = obj.parent().data('id');

                // var i = $(this).parent().data('id');
                // t.operate('edit', i, e);
              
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
                            egrid.bootstrapTable("updateByUniqueId", {id:""+order_id+"", row:rows});
                            egrid.bootstrapTable("refresh");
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

            $('#btn-fahuo').click(function (e) {

                o = $handle.getSelectionsData();
                i = $handle.getIdSelections();
                if (i.length == 0) {
                    parent.Public.tips({type: 1, content: __('至少选择一个订单！')});
                    return;
                } else {

                    e.preventDefault();

                    var id = JSON.stringify(i) ;
                    $handle.operate('edit', id,e);
                    // window.open( SYS.CONFIG.base_url + '?mdu=&ctl=Order_Base&met=fahuo&typ=e&order_ids=' + JSON.stringify(i) );

                }

            });



            // 查看物流
            $grid.on("click", '.operating .btn-wulu', function (e) {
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
                param.actiondo = "admin" ;

                $.dialog({
                    title: __('查看物流'),
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=orderDelivery&&order_id=' + order_id ,
                    data: {
                        order_id:order_id,
                        'oper':'add', 
                        rowData:param,
                        callback : function(data, oper, $hl, dialogWin){
                           
                            $hl.$api.close();
                            
                        }
                    },
                    width: 600,
                    height: 800,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });



            });
            // 点击核销
            $grid.on("click", '.operating .btn-hexiao', function (e) {
                e.preventDefault();
                var obj = $(this);
                var order_id = obj.parent().data('id');

                var param = {};
                param.order_id = order_id ;

                $.dialog({
                    title: __('核销确认'),
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=heXiao&typ=e',
                    data: {
                        'oper':'add', rowData:param,
                        callback : function(data, oper, $hl, dialogWin){

                            egrid.bootstrapTable("refresh");
                            $hl.$api.close();

                        }
                    },
                    width: 400,
                    height: 200,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });



            });





            // 确认付款

            $grid.on("click", '.operating .configpays', function (e) {
                e.preventDefault();
                var obj = $(this);
                var order_id = obj.parent().data('id');
                if(order_id.length >0){
                }else{
                    parent.Public.tips({type: 1, content: "订单号不存在"});
                    return true ;
                }

                var $handle = this;
                $.dialog.confirm(__('确认买家已经付款了吗？确认以后，订单付款状态变成已支付'), function ()
                {
                    var param =  {}
                    param.order_id= order_id;
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=confirmPayManage&typ=json', param, function (data)
                    {
                        if (data && data.status == 200)
                        {

                            var rows = {};
                            rows.order_is_paidlabel = data.data.order_is_paidlabel  ;
                            egrid.bootstrapTable("updateByUniqueId", {id:""+order_id+"", row:rows});
                            egrid.bootstrapTable("refresh");

                            parent.Public.tips({content: __('成功！')});
                            // history.go(0)
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('失败！') + data.msg});
                        }
                    });
                });




            });


            // 修改物流信息

            // 点击发货
            $grid.on("click", '.operating .edit-send', function (e) {
                e.preventDefault();
                var obj = $(this);
                var order_id = obj.parent().data('id');

                // var i = $(this).parent().data('id');
                // t.operate('edit', i, e);

                if(order_id.length >0){
                }else{
                    parent.Public.tips({type: 1, content: "订单号不存在"});
                    return true ;
                }
                var param = {};
                param.order_id = order_id ;

                $.dialog({
                    title: __('发货确认'),
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=editLogistics&typ=e&order_id='+order_id,
                    data: {
                        'oper':'add', rowData:param,
                        callback : function(data, oper, $hl, dialogWin){
                            // 数据重新加载刷新
                            // 刷新一下页面信息
                            var rows = {};

                            // 由于这个犯法回刷新整个也买你，暂时不用
                            egrid.bootstrapTable("updateByUniqueId", {id:""+order_id+"", row:rows});
                            egrid.bootstrapTable("refresh");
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
            
            
            // 付款审核
            $grid.on("click", '.operating .verifyPaymentVoucher', function (e) {
                e.preventDefault();
                var obj = $(this);
                var order_id = obj.parent().data('id');

                // var i = $(this).parent().data('id');
                // t.operate('edit', i, e);

                if(order_id.length >0){
                }else{
                    parent.Public.tips({type: 1, content: "订单号不存在"});
                    return true ;
                }
                var param = {};
                param.order_id = order_id ;

                $.dialog({
                    title: __('线下付款审核'),
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=payVerify&typ=e&order_id='+order_id,
                    data: {
                        'oper':'add', rowData:param,
                        callback : function(data, oper, $hl, dialogWin){
                            // 数据重新加载刷新
                            // 刷新一下页面信息
                            var rows = {};
                            // 由于这个犯法回刷新整个也买你，暂时不用
                            egrid.bootstrapTable("updateByUniqueId", {id:""+order_id+"", row:rows});
                            egrid.bootstrapTable("refresh");
                            $hl.$api.close();

                        }
                    },
                    width: 1000,
                    height: 600,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
				
			});
                
                
                // 开具发票
            $grid.on("click", '.operating .writeInvoice', function (e) {
                e.preventDefault();
                var obj = $(this);
                var order_id = obj.parent().data('id');

                // var i = $(this).parent().data('id');
                // t.operate('edit', i, e);

                if(order_id.length >0){
                }else{
                    parent.Public.tips({type: 1, content: "订单号不存在"});
                    return true ;
                }
                var param = {};
                param.order_id = order_id ;

                $.dialog({
                    title: __('开具发票'),
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=writeInvoice&typ=e&order_id='+order_id,
                    data: {
                        'oper':'add', rowData:param,
                        callback : function(data, oper, $hl, dialogWin){
                            // 数据重新加载刷新
                            // 刷新一下页面信息
                            var rows = {};
                            // 由于这个犯法回刷新整个也买你，暂时不用
                            egrid.bootstrapTable("updateByUniqueId", {id:""+order_id+"", row:rows});
                            egrid.bootstrapTable("refresh");
                            $hl.$api.close();

                        }
                    },
                    width: 900,
                    height: 600,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });



            });

            return this;
        },
        pickUpByCode: function () {
            var url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=checkPickUpCode';

            parent.tab.addTabItem({
                tabid: 'checkPickUpCode',
                text: __('提货核销'),
                url: url
            });
        },

        initField: function (rowData) {
            if (rowData.id) {
                $('#order_id').val(rowData.order_id);
                $('#order_number').val(rowData.order_number);
                $('#order_state_id').val(rowData.order_state_id);
                $('#order_payment_amount').val(rowData.order_payment_amount);
                $('#order_time').val(rowData.order_time);
                $('#order_message').val(rowData.order_message);
                $('#store_id').val(rowData.store_id);
                $('#store_name').val(rowData.store_name);
                $('#buyer_user_id').val(rowData.buyer_user_id);
                $('#buyer_user_name').val(rowData.buyer_user_name);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#order_id').val('');
            $('#order_number').val('');
            $('#order_state_id').val('');
            $('#order_payment_amount').val('');
            $('#order_time').val('');
            $('#store_id').val('');
            $('#store_name').val('');
            $('#buyer_user_id').val('');
            $('#buyer_user_name').val('');
            $('#order_message').val('');
            this.initState();

            return this;
        },

        //修改状态
        setStatus: function (id, name, is_enable)
        {
            if (!id)
            {
                return;
            }

            var $handle = this;
            var send_data =  {}
            send_data[$handle.$priKey] = id;
            send_data[name]         = Number(is_enable);

            //通用设置
            send_data['enable_name']       = name;
            send_data['enable_id']         = $handle.$priKey;


            $.dialog.confirm(__('请确认是否更改状态？'), function ()
            {
                Public.ajaxPost($handle.$url.enable, send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                        parent.Public.tips({content: __('状态修改成功！')});

                        var rowData = gridData[id];
                        rowData['operate'] = null;
                        rowData[name] = send_data[name];
                        this.$grid.bootstrapTable("updateByUniqueId", {id:id, row:rowData});

                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('状态修改失败！') + data.msg});
                    }
                });
            });


        },

    });

    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,
    },
    {
        field: "order_id",
        title: __("订单编号"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function (val, row, index) {
            var html ='<span  data-id="'+row.id+'"><a href="javascript:void(0)" class="ui-icon-info">'+val+'</a></span>';
            if(row.third_order_id && row.is_jd_order ==2){
               html +='<div class="third-item"><span class="item-i">京东订单:'+ row.third_order_id +'</span></div>'
            }
            return html ;
           // return sprintf('<span  data-id="%s"><a href="javascript:void(0)" class="ui-icon-info">%s</a></span>', row.id, val);
        }
    },{
        field: "order_img",
        title: __("商品图片"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var val_row = val.split(",");
            var str = '';
            $.each(val_row,function(index,value){
                 str += "<div style='margin-top:2px;'><img width='30' height='30' src=" + value + " /></div>";
            });
            return str;
        }
    },{
        field: "order_title",
        title: __("订单标题"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var val_row = String(val).split(",");
            var str = '';
            $.each(val_row,function(index,value){
                 str += "<div style='margin-top:2px;' class='ellipsis'>" + value + "</div>";
            });
            return str;
        }
    },{
        field: "order_message",
        title: __("订单类型"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            if(val=="积分换购")
            {
                return "积分订单";
            }else {
                if(row.gph)
                {
                    return "拼团订单";
                }else
                {
                    if(row.chain_id==0)
                    {
                        if(row.cart_type_id==2)
                        {
                            return "积分订单";

                        }else{
                            if(row.kind_id==1202)
                            {
                                return "虚拟订单";
                            }else{
                                return "普通订单";
                            }

                        }

                    }else
                    {
                       return "门店订单";
                    }
                }

            }
        }
    },{
        field: "gphstatus",
        title:__("拼团状态"),
        classes: "",
        align: "center",
        visible: true,
    },{
        field: "order_time",
        title: __("下单时间"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "buyer_user_name",
        title: __("用户名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "order_payment_amount",
        title: __("应付金额"),
        classes: "",
        align: "center",
        visible: true/*,
        formatter: function(val, row, index) {
           if(row.order_state_id == 2010)
           {
               var html = '<input style="text-align: center" type="text" name="amount" value="'+val+'" onchange="changePrice(\''+row.id+'\',this.value)">';
               return html;
           }
           else
               return val;
        }*/
    }, {
        field: "shop_notes",
        title: __("备注"),
        classes: "",
        align: "center",
        visible: true,
            formatter: function(val, row, index) {
                var html = '<input style="text-align: center" type="text" name="notes" value="'+val+'" onchange="changeNotes(\''+row.id+'\',this.value)" >';
                return html;
            }
    }, {
        field: "order_is_shipped",
        title: __("发货状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "3030": __("未发货"),
                "3031": __("部分发货"),
                "3032": __("已发货"),
            };
            return r[val];
        }
    },{
        field: "payment_type_id",
        title: __("支付方式"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1032": __("在线支付"),
                "1035": __("线下支付")
            };
            return r[val];
        }
    }, {
        field: "statuslabel",
        title: __("订单状态"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "order_is_paidlabel",
        title: __("付款状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            return val;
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
        width:120,
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'order_id', 'Order_Base', 'seller');

    var t = Public.urlParam();

    var $opt = {
        sortName:'order_time',//指定默认排序的列
        sortOrder:"DESC",//指定默认排序方式
        toolbar:'#toolbar',
        toolbarAlign:'right',
        queryParams: function(params) {
            return $.extend({},
            {
                kind_id:t['kind_id'],
                order_is_offline:t['order_is_offline'],
                order_state_id:$("#order_state_id").val(),
                rows:params.pageSize,
                page:params.pageNumber,
                sidx:params.sortName,
                sord:params.sortOrder,
                "static_act":static_act,
            },$('.title-form').serializeJSON());
        },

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