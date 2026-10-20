
function  changeNotes(id,platform_notes)
{
    // alert(1);
    $.post(SYS.CONFIG.index_url + '?ctl=Order_Base&met=changePlatformNotes',{id:id,platform_notes:platform_notes},function(result){
        parent.Public.tips({content: __('备注成功！')});

    });
}

$(function() {


    var $grid = $('#table');
    var $form = $('#manage-form');

    var $query = Public.urlParam();
    var act_order_state_id = "";
    if(typeof $query.act_order_state_id !="undefined"){
         act_order_state_id = $query.act_order_state_id ;
    }
    $("#act_order_state_id").val(act_order_state_id);





    var $handle = $.extend(handle, {
        operFormatter: function( val, row, index ){
            // var html_con = '<div class="operating" data-kind="' + row.kind_id + '" data-id="' + row.id + '"  data-order_id="'+row.order_id+'" ><a href="javascript:;" class="btn-fukuan" data-toggle="tooltip" title="' + __('确认付款') + '">' + __('确认付款') + '</a><a href="javascript:;"" class="btn-detail" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看订单详情') + '">' + __('详情') + '</a><a href="javascript:;"" class="btn-guanbi" data-toggle="tooltip" title="' + __('关闭') + '" data-original-title="' + __('关闭订单') + '">' + __('关闭') + '</a></div>';
            var html_con = '<div class="operating" data-kind="' + row.kind_id + '" data-id="' + row.id + '"  data-order_id="'+row.order_id+'" ><a href="javascript:;"" class="btn-detail" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看订单详情') + '">' + __('详情') + '</a><a href="javascript:;"" class="btn-guanbi" data-toggle="tooltip" title="' + __('关闭') + '" data-original-title="' + __('关闭订单') + '">' + __('关闭') + '</a>';
            if(row.order_state_id>=2040)
            {
                html_con += '<a href="javascript:;"" class="btn-wulu" data-toggle="tooltip" title="' + __('查看物流') + '" data-original-title="' + __('查看物流') + '">' + __('查看物流') + '</a>';

            }
            html_con +='</div>';
            return html_con;
        },
        initDom:function(){
            $("#start_datetime").datetimepicker();
            $("#end_datetime").datetimepicker();

            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#order_id').val(rowData.order_id);
                $('#order_number').val(rowData.order_number);
                $('#order_time').val(rowData.order_time);
                $('#order_payment_amount').val(rowData.order_payment_amount);
                $('#store_id').val(rowData.store_id);
                $('#store_name').val(rowData.store_name);
                $('#buyer_user_id').val(rowData.buyer_user_id);
                $('#buyer_user_name').val(rowData.buyer_user_name);
                $('#order_state_id').val(rowData.order_state_id);


                //$('#' + this.$priKey).attr('readonly', 'readonly');
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#order_id').val('');
            $('#order_number').val('');
            $('#order_time').val('');
            $('#order_payment_amount').val('');
            $('#store_id').val('');
            $('#store_name').val('');
            $('#buyer_user_id').val('');
            $('#buyer_user_name').val('');
            $('#order_state_id').val('');

            this.initState();

            return this;
        },
        initGridEvent: function() {
            var e = this.$grid,
                t = this;
            //查看详情
            $grid.on('click', '.operating .btn-detail', function(e) {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var kind_id = obj.parent().data('kind');
                //var title = __(id + '-订单详情');
                var title = __('订单详情');
                var url = SYS.CONFIG.index_url + '?ctl=Order_Base&met=detail&order_id=' + id+'&kind_id='+kind_id;

                parent.tab.addTabItem({
                    tabid: 'Order_Base-detail',
                    text : title,
                    url  : url
                });

            });
             $grid.on('click', '.operating .btn-guanbi', function(e) {
                var obj = $(this);
                 var order_id = obj.parent().data('order_id');
                 $.dialog.confirm(__('确定关闭此订单吗?'),function(){
                    Public.ajax({
                        url: SYS.CONFIG.index_url + '?ctl=Order_Base&met=save&typ=json', // 审核
                        dataType: 'json',
                        cache: false,
                        data: {'order_id': order_id},
                        success: function (response) {
                            if (response.status == 200) {
                                // $('#btn-review').remove();
                                //$detail.os_state = 3;
                                parent.Public.tips({content: __('操作成功')});
                                window.location.reload()
                            }else
                            {
                                parent.Public.tips({type: 1, content: __(response.msg)});
                            }
                        }
                    });
                })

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
                    width: 900,
                    height: 700,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });



            });
            $grid.on('click', '.operating .btn-fukuan', function(e) {
                var obj = $(this);
                var order_id = obj.parent().data('order_id');
                $.dialog.confirm(__('确定该订单已经付款?'),function(){
                    Public.ajax({
                        url: SYS.CONFIG.index_url + '?ctl=Order_Base&met=saveFukuan&typ=json', // 审核
                        dataType: 'json',
                        cache: false,
                        data: {'order_id': order_id},
                        success: function (response) {
                            if (response.status == 200) {
                                // $('#btn-review').remove();
                                //$detail.os_state = 3;
                                parent.Public.tips({content: __('操作成功')});
                                window.location.reload()
                            }else
                            {
                                parent.Public.tips({type: 1, content: __(response.msg)});
                            }
                        }
                    });
                })

            });
            return this;
        },
    });


    var $col_model = [
        {
            field: 'order_id',
            title: __('订单编号'),
            align: 'left',
            visible:true,
            formatter: function (val, row, index) {
                var html ='<span  data-id="'+row.id+'"><a href="javascript:void(0)" class="ui-icon-info">'+val+'</a></span>';
                if(row.third_order_id && row.is_jd_order ==2){
                   html +='<div class="third-item"><span class="item-i">京东订单:'+ row.third_order_id +'</span></div>'
                }
                return html ;
            }
        },{
            field: 'buyer_user_name',
            title: __('买家账号'),
            align: 'center',
            visible:true
        },{
            field: 'store_name',
            title: __('店铺名称'),
            align: 'center',
            visible:true
        },{
            //field: 'order_payment_amount',
            //field: 'order_item_payment_amount',
            field: 'order_item_amount',
            title: __('订单金额(￥)'),
            align: 'center',
            visible:true
        }, {
            field: "platform_notes",
            title: __("备注"),
            classes: "",
            align: "center",
            visible: true,
                formatter: function(val, row, index) {
                //    if(row.order_state_id == 2010)
                //    {
                       var html = '<input style="text-align: center" type="text" name="notes" value="'+val+'" onchange="changeNotes(\''+row.id+'\',this.value)" >';
                       return html;
                //    }
                //    else
                //        return val;
                }
        },{
            field: 'order_state_id',
            title: __('订单状态'),
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                console.log(val);
                var r = {
                    '2010': __('待付款'),
                    '2011': __('待订单审核'),
                    '2013': __('待财务审核'),
                    '2020': __('待配货/待出库审核'),
                    '2030': __('待发货'),
                    '2040': __('已发货/待收货确认'),
                    '2060': __('已完成/已签收'),
                    '2070': __('已取消/已作废'),
                    '2080': __('退款已完成'),
                };
                return r[val];
            }
        }, {
            field: "channel_name",
            title: __("渠道名称"),
            align: "center",
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: 'order_time',
            title: __('下单时间'),
            align: 'center',
            visible:true
        },{
            field: 'payment_time',
            title: __('付款时间'),
            align: 'center',
            visible:true
        },{
            field: 'payment_channel_name',
            title: __('支付渠道'),
            align: 'center',
            visible:true
        },{
            field: 'declare_id',
            title: __('关联报备单号'),
            align: 'center',
            visible:true
        },{
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operFormatter,//按钮
            width: 100,
            sortable:false,
            order:'asc',
            visible:true
        }];


    $handle.init($grid, $form, 'order_id', 'Order_Base', '');

    var $opt = {
         // queryParams:{
         //     // kind_id:1202
         // },
        pageSize:10,
        fixedColumns: true,
        fixedNumber: 1 //固定列数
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