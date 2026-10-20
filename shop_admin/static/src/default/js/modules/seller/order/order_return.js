$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var return_act = t.return_act ;
    $("#return_act").val(return_act);


    
    var $handle = $.extend(handle, {


        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            console.log(11);
            console.log(row);
            //to do 判断状态<span class="ui-icon ui-icon-check" title="审核"></span>
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-detail" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看订单详情') + '">' + __('详情') + '</a></div>';
            return html_con;
        },

        initDom: function() {
            $("#start_datetime").datetimepicker();
            $("#end_datetime").datetimepicker();

            return this;
        },

        initGridEvent: function() {

            $grid.on("click", '.operating .btn-detail', function(e)
            {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var title = __(id + '-退货单详情');
                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Return&met=detail&return_id=' + id;


                parent.tab.addTabItem({
                    tabid: 'Order_Return-detail',
                    text:title,
                    url: url
                });

                /*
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
                */

                return 1;
            });

            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#return_id').val(rowData.return_id);
                $("input[name='service_type_id'][value='" + rowData.service_type_id + "']").click();
                $('#order_id').val(rowData.order_id);
                $('#return_refund_amount').val(rowData.return_refund_amount);
                $('#store_id').val(rowData.store_id);
                $('#buyer_user_id').val(rowData.buyer_user_id);
                $('#return_add_time').val(rowData.return_add_time);
                $('#return_reason_id').val(rowData.return_reason_id);
                $('#return_reason').val(rowData.return_reason);
                $('#return_buyer_message').val(rowData.return_buyer_message);
                $('#return_addr_contacter').val(rowData.return_addr_contacter);
                $('#return_tel').val(rowData.return_tel);
                $('#return_addr').val(rowData.return_addr);
                $('#return_post_code').val(rowData.return_post_code);
                $('#express_id').val(rowData.express_id);
                $('#return_tracking_number').val(rowData.return_tracking_number);
                $("input[name='plantform_return_state_id'][value='" + rowData.plantform_return_state_id + "']").click();
                $("input[name='return_state_id'][value='" + rowData.return_state_id + "']").click();
                $('#return_flag').bootstrapSwitch('state', rowData.return_flag);
                $("input[name='return_type'][value='" + rowData.return_type + "']").click();
                $('#return_order_lock').bootstrapSwitch('state', rowData.return_order_lock);
                $('#return_item_state_id').val(rowData.return_item_state_id);
                $('#return_store_time').val(rowData.return_store_time);
                $('#return_store_message').val(rowData.return_store_message);
                $('#return_commision_fee').val(rowData.return_commision_fee);
                $('#return_finish_time').val(rowData.return_finish_time);
                $('#return_platform_message').val(rowData.return_platform_message);
                $("#return_store_time").val(rowData.return_store_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#return_id').val('');
            $("input[name='service_type_id'][value='2']").click();
            $('#order_id').val('');
            $('#return_refund_amount').val('');
            $('#store_id').val('');
            $('#buyer_user_id').val('');
            $('#return_add_time').val('');
            $('#return_reason_id').val('');
            $('#return_reason').val('');
            $('#return_buyer_message').val('');
            $('#return_addr_contacter').val('');
            $('#return_tel').val('');
            $('#return_addr').val('');
            $('#return_post_code').val('');
            $('#express_id').val('');
            $('#return_tracking_number').val('');
            $("input[name='plantform_return_state_id'][value='3180']").click();
            $("input[name='return_state_id'][value='3190']").click();
            $('#return_flag').bootstrapSwitch('state', 2);
            $("input[name='return_type'][value='1']").click();
            $('#return_order_lock').bootstrapSwitch('state', 1);
            $('#return_item_state_id').val('');
            $('#return_store_time').val('');
            $('#return_store_message').val('');
            $('#return_commision_fee').val('');
            $('#return_finish_time').val('');
            $('#return_platform_message').val('');
            $("#return_store_time").val();

            this.initState();

            return this;
        }
    });

    {
        var $col_model = [{
            field: "return_id",
            title: __("退单号"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function (val, row, index) {
                return sprintf('<span  data-id="%s"><a href="javascript:void(0)" class="ui-icon-info">%s</a></span>', row.id, val);
            }
        }, {
            field: "order_id",
            title: __("订单号"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "service_type_id",
            title: __("服务类型"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("换货"),
                    "2": __("退货"),
                    "3": __("维修")
                };
                return r[val];
            }
        },{
            field: "return_refund_amount",
            title: __("退款总金额"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function (val, row, index) {
                return formatMoney(val);
            }
        },{
            field: "buyer_user_id",
            title: __("买家ID"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "buyer_user_nickname",
            title: __("客户名称"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "return_tracking_number",
            title: __("物流单号"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "return_add_time",
            title: __("添加时间"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "return_reason_name",
            title: __("退款理由"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "return_buyer_message",
            title: __("买家退货备注"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "return_buyer_message",
            title: __("买家退款凭证"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function (val, row, index) {
                if( row['items'][0] ){
                    var imgs = row['items'][0]['return_item_image'];
                    var img_str = "";
                    for(var i=0;i< imgs.length;i++) {
                        if (imgs[i]) {
                            img_str += '<a onclick="showimg(this.href);return false;" href="' + imgs[i] + '"><img width="35px" height="35px" src="' + imgs[i] + '"></a>';
                        }
                    }
                    return img_str;
                }
                
            }
        }, {
            field: "return_state_id",
            title: __("卖家处理状态"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "3100": __("提交退单"),
                    "3105": __("退单审核"),
                    "3110": __("收货确认"),
                    "3115": __("退款确认"),
                    "3120": __("收款确认"),
                    "3125": __("完成"),
                    "3130": __("已拒绝退款"),
                    "3135": __("已取消"),
                };
                return r[val];
            }
        }, {
            field: "return_flag",
            title: __("退货类型"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "0": __("不用退货"),
                    "1": __("需要退货")
                };
                return r[val];
            }
        }, {
            field: "return_type",
            title: __("申请类型"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("退款申请"),
                    "2": __("退货申请"),
                    "3": __("虚拟退款")
                };
                return r[val];
            }
        }/*, {
            field: "return_item_state_id",
            title: __("物流状态"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "2030": __("待发货"),
                    "2040": __("已发货/待收货确认"),
                    "2060": __("已完成/已签收"),
                    "2070": __("已取消/已作废")
                };
                return r[val];
            }
        }*/,{
            field: "return_store_time",
            title: __("退款完成时间"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                if(val=="0000-00-00 00:00:00")
                {
                    return  "";
                }else
                {
                    return  val;
                }

            }

        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            width:200,
            visible: true,
            formatter: $handle.operFormatter
        }];
    }

    $handle.init($grid, $form, 'return_id', 'Order_Return', 'seller');

    var $opt = {
        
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