 var $data_detail ={};

        $(function () {
            var t = Public.urlParam();
            {
                var $col_model = [ {
                    field: "item_name",
                    title: __("商品名称"),
                    classes: "",
                    align: "center",
                    visible: true,
                    formatter: function (val, row, index) {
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
                    field: "order_item_unit_price",
                    title: __("单价"),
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
                    field: "order_item_amount",
                    title: __("金额小计"),
                    classes: "",
                    align: "center",
                    visible: true,
                }];
            }



            orderDetail = {
                config: {
                    urlParam:Public.urlParam()
                },
                init: function () {
                    var t = this;
                    t.runMethod();
                },
                runMethod: function () {
                    var t = this;
                    t.initGrid();
                    t.initEvent();
                },

                initEvent: function () {

                },
                initGrid:function() {
                   var $grid = $('#table');

                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Order_Base&met=getOrderDetail&typ=json', {order_id:t.order_id}, function (res)
                    {
                        if (res && res.status == 200)
                        {   
                            $data_detail.delivery_row =  res.data.delivery;
                            $data_detail.order_base_row =  res.data;
                            $data_detail.state_log =  res.data.state_log_items;
    
                            $('#table').bootstrapTable({
                                pagination: true,
                                striped: true,  
                                pagination:false,
                                columns:$col_model,
                                data:res.data.items,
                            });

    
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: res.msg});
                        }
                    });
                },

            };

            $(function () {

                $data_detail = {
                    delivery_row: {},
                    order_base_row: {},
                    state_log:{}
                };

                var detailCallback = new Vue({
                    el: '#tab-detail',
                    data: $data_detail,
                });



                orderDetail.init();
            })
        });