<?php if (!defined('ROOT_PATH')) {exit('No Permission');} ?>

<style>
    .form-section .wrapper div
    {
        padding-right: 0px;
    }
</style>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('订单')?></a>
                      </li>
                      <li>
                          <strong><?=__('订单详情')?></strong>
                      </li>
                  </ol>
              </div>
              <div class='col-sm-4'>
                  <div class='title-action pull-right'>
                      
                  </div>
              </div>
            </div>
             
        </section>

        <div class='content-wrap'>
            <div class='panel panel-default panel-intro'>
                <div class='panel-body pt-0'>
                    <div class="tab-content col-xs-12" style="padding: 0">
                    <div class="tab-pane active" id="tab-detail">

                        <div class="btn-group  pull-right">
                            <button type="button" class="btn btn-default" id="btn-print"><i class="fa fa-print"></i>&nbsp; <?=__('打印')?></button>
                            <button type="button" class="btn btn-default" id="btn-export"><i class="fa fa-file-excel-o"></i>&nbsp; <?=__('导出')?></button> 
                            <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                        </div>

                        <div class="panel panel-default mb0">
                            <div class="panel-body pt0">
                                <h4 class="order_state red" v-text="order_base_row.order_status_name"></h4>
                                <?=__('订单号：')?><span v-text="order_base_row.order_id"></span><i></i>
                               &nbsp;
                                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal config-form" action="<?=$this->registry('url')?>?mdu=seller&ctl=Store_Base&met=edit&typ=json"  data-validator-option="{stopOnError:false, timely:false}">

                                    <div class="form-group">
                                        <div class="col-sm-12 text-inline">
                                        </div>
                                    </div>

                                    <div class="form-group col-sm-12 J_grid_box">
                                        <div class="wrapper" style="">
                                            <div class="grid-wrap grid-wrap-order-detail" style="">
                                                <table id="table"></table>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <div class="text-right col-sm-10 col-md-11">
                                                <div><?=__('活动优惠：')?></div>

                                                <div><?=__('运费：')?></div>

                                                <div><?=__('应付金额：')?></div>
                                            </div>
                                            <div class="text-right col-md-1 col-sm-2">
                                                <div>-<span v-text="order_base_row.order_discount_amount">0</span><?=__('元')?></div>

                                                <div><span id="fee" v-text="order_base_row.freight">0</span><?=__('元')?></div>
                                                <div><span class="text-red" id="order_total_amount" v-text="order_base_row.order_payment_amount"></span><?=__('元')?></div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="panel panel-default mb0">
                            <div class="panel-heading">
                                <div class="panel-title"><?=__('收货信息')?>
                                </div>
                            </div>
                            <div class="panel-body">

                                <?=__('客户名称')?> ：<span v-text="delivery_row.da_name"></span>&nbsp;&nbsp;
                                <?=__('收货人')?> ：<span v-text="delivery_row.da_name"></span>&nbsp;&nbsp;
                                <?=__('联系方式')?> ：<span v-text="delivery_row.da_mobile"></span>&nbsp;&nbsp;
                                <?=__('收货地址')?> : <span v-text="delivery_row.da_province"></span>/<span v-text="delivery_row.da_city"></span>/<span v-text="delivery_row.da_county"></span>&nbsp;&nbsp;<span v-text="delivery_row.da_address"></span>
                            </div>
                        </div>
                       
                    </div>
                    
                </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>
<script>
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
                field: "item_price",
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

                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=catering&ctl=Order_Base&met=info&typ=json', {order_id:t.order_id}, function (res)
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
</script>
