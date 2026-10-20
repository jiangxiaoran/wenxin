 var $data_detail ={};

        $(function () {
            var t = Public.urlParam();
            {
                var $col_model = [ {
                    field: "item_id",
                    title: __("商品id"),
                    classes: "",
                    align: "center",
                    visible: true
                },{
                    field: "product_name",
                    title: __("商品名称"),
                    classes: "",
                    align: "center",
                    visible: true
                }, {
                    field: "num",
                    title: __("数量"),
                    classes: "",
                    align: "center",
                    visible: true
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
                    console.log(t)
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Order_Declare&met=declareList&typ=json', {declare_id:t.declare_id}, function (res)
                    {
                        if (res && res.status == 200)
                        {   
                            $data_detail.declare =  res.data.declare;
                            // $data_detail.order_base_row =  res.data.delivery;
                            // $data_detail.state_log =  res.data.state_log_items;
    
                            $('#table').bootstrapTable({
                                pagination: true,
                                striped: true,  
                                pagination:false,
                                columns:$col_model,
                                data:res.data.declare_product,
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
                    state_log:{},
                    declare:{}
                };

                var detailCallback = new Vue({
                    el: '#tab-detail',
                    data: $data_detail,
                });



                orderDetail.init();
            })
        });