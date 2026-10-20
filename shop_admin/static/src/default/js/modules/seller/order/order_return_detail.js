var $data_detail ={},$data_stock={};$data_payment={fund:{}};

    $(function () {
        var t = Public.urlParam();
        var warehouse_default_id = null;
        var warehouseCombo = null;
        {
            var $col_model = [ {
                "name": "item_name",
                "index": "item_name",
                "label": __("商品名称"),
                "classes": "ui-ellipsis",
                "align": "center",
                "title": false,
                "width": 100,
                "formatter": function (val, opt, row) {
                    var r = {
                        "0": __("无"),
                        "1101": __("加价购"),
                        "1102": __("店铺满赠"),
                        "1103": __("限时折扣"),
                        "1104": __("优惠套装"),
                        "1105": __("店铺优惠券"),
                        "1106": __("拼团"),
                        "1107": __("满减")
                    };

                    if (row.activity_type_id)
                    {
                        return sprintf('%s <span class="label label_success">%s</span>', val, r[row.activity_type_id]);
                    }
                    else
                    {
                        return val;
                    }
                }
            },{
                "name": "unit_id",
                "index": "unit_id",
                "label": __("单位"),
                "classes": "ui-ellipsis",
                "align": "center",
                "title": false,
                "hidden": true,
                "width": 80
            },{
                "name": "unit_name",
                "index": "unit_name",
                "label": __("单位"),
                "classes": "ui-ellipsis",
                "align": "center",
                "title": false,
                "width": 100
            }, {
                "name": "order_item_unit_price",
                "index": "order_item_unit_price",
                "label": __("单价"),
                "classes": "ui-ellipsis",
                "align": "center",
                "title": false,
                "width": 100
            }, {
                "name": "order_item_quantity",
                "index": "order_item_quantity",
                "label": __("数量"),
                "classes": "ui-ellipsis",
                "align": "center",
                "title": false,
                "fixed": true,
                "width": 100
            }, {
                "name": "order_item_weight_total",
                "index": "order_item_weight_total",
                "label": "重量小计",
                "classes": "ui-ellipsis",
                "align": "center",
                "title": false,
                "hidden": true,
                "width": 100
            }, {
                "name": "return_item_subtotal",
                "index": "return_item_subtotal",
                "label": "金额小计",
                "classes": "ui-ellipsis",
                "align": "center",
                "title": false,
                "width": 100
            }, {
                "name": "order_item_note",
                "index": "order_item_note",
                "label": "备注",
                "classes": "ui-ellipsis",
                "align": "center",
                "title": false,
                "hidden": true,
                "width": 100,
                "formatter": function (val, opt, row) {
                }
            }];
        }



        returnDetail = {
            loadOrderDetail:function () {
                var $grid = $('#grid_order_detail');

                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Return&met=get&typ=json', {return_id:$.getUrlParam('return_id')}, function (res)
                {
                    if (res && res.status == 200)
                    {
                        //$data_detail.delivery_row =  res.data.delivery;
                        $data_detail.return_row =  res.data;
                        //$data_detail.state_log =  res.data.state_log_items;

                        $('#grid_order_detail').jqGrid({
                            data: res.data.items,
                            datatype: 'local',
                            autowidth: true,
                            shrinkToFit: true,
                            forceFit: true,
                            width: $('.J_grid_box').width(),
                            height: 200,
                            altRows: true,
                            gridview: true,
                            onselectrow: false,
                            multiselect: false, //多选
                            colModel: $col_model,
                            //pager: '#grid-pager',
                            viewrecords: false,

                            resizeStop: function (newwidth, index)
                            {

                            },
                            userData: { item_name: "申请总额：", order_item_amount:0 },

                            footerrow: true,
                            userDataOnFooter: true,
                            gridComplete: function (data) {
                                var return_item_subtotal = $(this).getCol("return_item_subtotal", false, "sum");
                                var order_item_quantity = $(this).getCol("order_item_quantity", false, "sum");
                                $grid.footerData("set", {
                                    "item_name": '申请总额',
                                    "return_item_subtotal": return_item_subtotal,
                                    "order_item_quantity": order_item_quantity
                                });

                            }
                        });
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: 'error' + res.msg});
                    }
                });
            },

            config: {
                urlParam:Public.urlParam()
            },
            init: function () {
                var t = this;
                t.initEvent();
            },

            initEvent: function () {

                // 查看操作详情
                $('body').on('click', '#J_showDetail', function () {
                    if ($('#J_OrderStateLog').hasClass('hide')){
                        $('#J_OrderStateLog').removeClass('hide').slideDown('slow');
                    } else {
                        $('#J_OrderStateLog').slideUp('slow').addClass('hide');
                    }
                });

                // 确定修改退款金额
                $('body').on('click', '#J_confirmEditRefund',function () {

                    $.dialog.confirm(__('确定修改退款金额？'), function () {

                        Public.ajax({
                            url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Return&met=editRefund&typ=json', // 请求的URL
                            dataType: 'json',
                            cache: false,
                            data: {return_refund_amount: $('#return_refund_amount').val(), return_id: returnDetail.config.urlParam['return_id']},
                            success: function (response) {
                                if (response.status == 200) {
                                     $data_detail.return_row.return_refund_amount += response.data.diff_refund;
                                    // $data_detail.return_row.order_payment_amount += response.data.order_shipping_fee_diff;
                                    $('#modal_refund_amount').modal('hide');
                                    parent.Public.tips({content: __('修改成功！')});
                                }
                                else
                                {
                                    parent.Public.tips({type: 1, content: __('修改失败！')});
                                }
                            }
                        });
                    });
                });

                // 弹出修改退款金额框
                $('body').on('click', '#J_editRefundAmount', function () {
                    $('#return_refund_amount').val($('#return_total_amount').html());
                    $('#modal_refund_amount').modal('show');
                });

                // 不通过审核
                $('body').on('click', '#un-review', function () {
                    var that=this;
                    $.dialog({
                        title: __($data_detail.return_row.return_id + '-不通过审核'),
                        content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Return&met=reviewManage&typ=e&',
                        data: {
                            'return_id':$data_detail.return_row.return_id,
                            'met': 'refused',
                            callback : function(data, oper, $handle, dialogWin){
                                $handle.$api.close();

                                Public.ajaxPost(url, data, function (res)
                                {
                                    if (res && res.status == 200)
                                    {
                                        parent.Public.tips({content: res.msg});
                                        returnDetail.loadOrderDetail();
                                    }
                                    else
                                    {
                                        parent.Public.tips({type: 1, content: 'error' + res.msg});
                                    }
                                });
                            }
                        },
                        width: 600,
                        height: 200,
                        max: true,
                        min: false,
                        cache: false,
                        lock: true
                    });
                });

                // 退款单审核
                $('body').on('click', '#btn-review', function () {
                    var obj = $(this),that = this,met='';
                    var data = $('form').serializeArray();
                    data.return_state_id = $data_detail.return_row.return_state_id;
                    data.return_id = $data_detail.return_row.return_id;
                    switch ($data_detail.return_row.return_state_id) {
                        case StateCode.RETURN_PROCESS_CHECK:
                            met = 'review';
                            break;
                        case StateCode.RETURN_PROCESS_RECEIVED:
                            met = 'receive';
                            break;
                        case StateCode.RETURN_PROCESS_REFUND:
                            met = 'refund';
                            break;
                        default:
                            parent.Public.tips({type: 1, content: 'return_state_id error'});
                            break;
                            return;
                    }
                    var url = sprintf("%s?mdu=seller&ctl=%s&met=%s&typ=json", SYS.CONFIG.index_url, 'Order_Return', met);

                    if ('review' == met)
                    {
                        $.dialog({
                            title: __('退货确认'),
                            content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Return&met=reviewManage&typ=e&return_id=' + $data_detail.return_row.return_id,
                            data: {
                                'return_id':$data_detail.return_row.return_id,
                                'met': 'review',
                                callback : function(data, oper, $handle, dialogWin){
                                    $handle.$api.close();
                                    returnDetail.loadOrderDetail();
                                }
                            },
                            width: 600,
                            height: 200,
                            max: true,
                            min: false,
                            cache: false,
                            lock: true
                        });
                    }
                    else
                    {
                        var data = {};
                        data.return_state_id = $data_detail.return_row.return_state_id;
                        data.return_id = $data_detail.return_row.return_id;
                        Public.ajaxPost(url, data, function (res) {
                            if (res && res.status == 200) {
                                parent.Public.tips({content: res.msg});
                                returnDetail.loadOrderDetail();
                            }
                            else {
                                parent.Public.tips({type: 1, content: 'error' + res.msg});
                            }
                        });
                    }

                });

                ///打印订单
                $('body').on('click','#btn-print',function () {
                    window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=push&typ=e&export=0&return_id=' + returnDetail.config.urlParam['return_id']);
                });
                //订单EXCEL导出
                $('body').on('click','#btn-export',function () {
                    window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=push&typ=e&export=1&return_id=' + returnDetail.config.urlParam['return_id']);
                });

            }

        };

        $(function () {
            $data_detail = {
                delivery_row: {},
                return_row: {},
                state_log:{}
            };

            var detailCallback = new Vue({
                el: '#tab-detail',
                data: $data_detail,
            });

            returnDetail.init();
            returnDetail.loadOrderDetail();
        })
    });