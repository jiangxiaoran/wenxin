<?php if (!defined('ROOT_PATH')) {exit('No Permission');} ?>
<style>
    .form-section .wrapper div
    {
        padding-right: 0px;
    }
    .table {
        color: #666 !important;
        font-size: 12px !important;
    }
    .table>tbody>tr>td {
        vertical-align: middle;
    }
    .table-space {
        border:1px solid rgb(244, 246, 255);
        margin-bottom: 0;
        color: #666 !important;
        font-size: 14px;
    }
    .table-space>thead>tr>th,.table-space>tbody>tr>td, .table-space>tbody>tr>th, .table-space>tfoot>tr>td, .table-space>tfoot>tr>th {
        border-bottom: 0;
    }
    .table-space>tbody>tr>td {
       
        padding-top: 8px;
        padding-bottom: 8px;
        font-size: 12px;
        box-sizing: border-box;
        width: 50% !important;
        vertical-align: middle;
    }
    .table-space>tbody>tr:first-child>td{
        padding-top: 50px;
    }
    .table-space>tbody>tr:last-child>td{
        padding-bottom: 50px !important;
    }
    .table-space>tbody>tr>td:last-child {
        padding-left: 20%;
    }
    .table-space>tbody>tr>td:first-child {
        padding-left: 10%;
    }
    
    .text-strong {
        font-weight: 600;
        padding-bottom: 20px !important;
    }
</style>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class='content-header'>
            <div class='row'>
               <div class='col-sm-4'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'>订单</a>
                      </li>
                      <li>
                          <strong>订单详情</strong>
                      </li>
                  </ol>
              </div>
              <div class='col-sm-8'>
                    <div class='title-action pull-right'>
                        
                    </div>
              </div>
            </div>
             
        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-heading">   
                    <div class="panel-lead"></div>    
                    <ul class="nav nav-tabs">
                        
                        <li class="<?= s('tab', 'detail') == 'detail' ? 'active' : '' ?>"><a href="#tab-detail" data-toggle="tab" data-url="<?=url('Order_Base', 'getOrderDetail', 'seller', sprintf('order_id=%s', s('order_id')))?>"><?=__('订单详情')?></a></li>
                       
                    </ul>
                </div>

                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane" id="tab-detail">
                            <div class="btn-group  pull-right" style="position: absolute;top:10px;right: 10px;">
                                <button type="button" class="btn btn-default" id="btn-print"><i class="fa fa-print"></i>&nbsp; <?=__('打印')?></button>
                                <button type="button" class="btn btn-default" id="btn-export"><i class="fa fa-file-excel-o"></i>&nbsp; <?=__('导出')?></button>
                                <!--<button type="button" class="btn btn-default" id="btn-undo"><i class="fa fa-undo"></i>&nbsp; <?/*=__('退回')*/?></button>-->
 
                                   <a class="btn btn-default btn-single" id="J_post" :data-order_state_id="order_base_row.order_state_id"   v-if="(order_base_row.order_state_id == StateCode.ORDER_STATE_PICKING || order_base_row.order_state_id == StateCode.ORDER_STATE_WAIT_SHIPPING)  && order_base_row.if_action == true && order_base_row.can_picking == true">
                                    <i class="fa fa-check-square"></i>&nbsp; <?=__('发货')?>
                                </a>
                                
                             <!--    <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a> -->
                            </div>

                            <div class="row">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-8">
                                    <table class="table table-space">
                                        <thead>
                                            <tr>
                                                <th colspan="2" class="text-center">订单状态</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>订单号：<span v-text="order_base_row.order_id"></span></td>
                                                <td>订单状态：<span class="order_state text-red" :data-state_id="order_base_row.order_state_id" v-text="order_base_row.order_state_name"></span></td>
                                            </tr>
                                            <tr>
                                                <td>订单总额：<span class="text-red" id="order_total_amount" v-text="order_base_row.order_payment_amount"></span>元</td>
                                                <td>运费：<span id="fee" v-text="order_base_row.order_shipping_fee">0</span>元</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-space">
                                        <thead>
                                            <tr>
                                                <th colspan="2" class="text-center">订单详情</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="2" class="text-strong">订单信息</td>
                                            </tr>
                                            <tr>
                                                <td>买家：<span v-text="order_base_row.buyer_user_name"></span></td>
                                                <td>店铺：<span v-text="order_base_row.store_name"></span></td>
                                            </tr>
                                            <tr>
                                                <td>支付方式：<span v-text="order_base_row.order_payment_name"></span></td>
                                                <td>下单时间：<span v-text="order_base_row.order_time"></span></td>
                                            </tr>
                                            <tr>
                                                <td>完成时间：<span v-text="order_base_row.order_finished_time"></span></td>
                                                
                                            </tr>

                                        </tbody>
    
                                        <tbody>
                                            <tr>
                                                <td colspan="2" class="text-strong">收货及发货信息</td>
                                            </tr>
                                            <tr>
                                                <td>收货人姓名：<span v-text="delivery_row.da_name"></span></td>
                                                <td>收货人电话：<span v-text="delivery_row.da_mobile"></span></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">收货人地址：<span v-text="delivery_row.da_province"></span>/<span v-text="delivery_row.da_city"></span>/<span v-text="delivery_row.da_county"></span>&nbsp;&nbsp;<span v-text="delivery_row.da_address"></span></td>
                                                
                                            </tr>

                                            <tr>
                                                <td>发货人姓名：<span v-text="shipping_row.sa_name"></span></td>
                                                <td>发货人电话：<span v-text="shipping_row.sa_mobile"></span></td>
                                                
                                            </tr>
                                            
                                            <tr>
                                                <td colspan="2">发货人地址：<span v-text="shipping_row.sa_province"></span>/<span v-text="shipping_row.sa_city"></span>/<span v-text="shipping_row.sa_county"></span>&nbsp;&nbsp;<span v-text="shipping_row.sa_address"></span></td>
                                                
                                            </tr>


                                        </tbody>


                                        <tbody>
                                            <tr>
                                                <td colspan="2" class="text-strong">发票信息</td>
                                            </tr>
                                            
                                        </tbody>


                                    </table>

                                     <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th class="text-center">商品名称</th>
                                                <th class="text-center">图片</th>
                                                <th class="text-center">单价</th>
                                                <th class="text-center">数量</th>
                                                <th class="text-center">金额小计</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr v-for="item in order_base_row.items">
                                                <td class="text-center" v-text="item.item_name"></td>
                                                <td class="text-center">
                                                    <img :src="item.order_item_image" width="35" />
                                                </td>
                                                <td class="text-center" v-text="item.order_item_unit_price"></td>
                                                <td class="text-center" v-text="item.order_item_quantity"></td>
                                                <td class="text-center" v-text="item.order_item_payment_amount"></td>
                                            </tr>
                                            
                                        </tbody>
                                    </table>

                                </div>
                                <div class="col-sm-2"></div>
                            </div>
                           
                        </div>

                        <div class="tab-pane" id="tab-stock">
                            <div class="row">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-8">
                                    <table class="table table-space">
                                        <thead>
                                            <tr>
                                                <th colspan="2" class="text-center">订单状态</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>订单号：<span v-text="stock_base_row.order_id"></span></td>
                                                <td>订单状态：<span class="stock_base_row text-red" :data-state_id="stock_base_row.order_state_id" v-text="stock_base_row.order_state_name"></span></td>
                                            </tr>
                                            <tr>
                                                <td>订单总额：<span class="text-red" id="order_total_amount" v-text="stock_base_row.order_payment_amount"></span>元</td>
                                                <td>运费：<span id="fee" v-text="stock_base_row.order_shipping_fee">0</span>元</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-space">
                                        <thead>
                                            <tr>
                                                <th colspan="2" class="text-center">订单详情</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="2" class="text-strong">订单信息</td>
                                            </tr>
                                            <tr>
                                                <td>买家：<span v-text="stock_base_row.buyer_user_name"></span></td>
                                                <td>店铺：<span v-text="stock_base_row.store_name"></span></td>
                                            </tr>
                                            <tr>
                                                <td>支付方式：<span v-text="stock_base_row.order_payment_name"></span></td>
                                                <td>下单时间：<span v-text="stock_base_row.order_time"></span></td>
                                            </tr>
                                            <tr>
                                                <td>完成时间：<span v-text="stock_base_row.order_finished_time"></span></td>
                                                
                                            </tr>

                                        </tbody>

                                        <tbody>
                                            <tr>
                                                <td colspan="2" class="text-strong">收货及收货人信息</td>
                                            </tr>
                                            <tr>
                                                <td>收货人姓名：<span v-text="delivery_row.da_name"></span></td>
                                                <td>收货人电话：<span v-text="delivery_row.da_mobile"></span></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">收货人地址：<span v-text="delivery_row.da_province"></span>/<span v-text="delivery_row.da_city"></span>/<span v-text="delivery_row.da_county"></span>&nbsp;&nbsp;<span v-text="delivery_row.da_address"></span></td>
                                                
                                            </tr>
                                        </tbody>


                                    </table>

                                    <table class="table table-striped table-hover">
                                        
                                        <caption v-if="(stock_base_row.order_state_id == StateCode.ORDER_STATE_PICKING || stock_base_row.order_state_id == StateCode.ORDER_STATE_WAIT_SHIPPING) && stock_base_row.if_action == true">

                                            <div class="form-group pull-left">
                                                <span  class="hide">
                                                出库仓库：
                                                <span id="warehouse_id"></span>
                                                </span>
                                                <input class="icheck" type="checkbox" name="showGtZeroStock" id="J_showGtZeroStock" data-type-all="">
                                                <label for="">仅显示库存大于0的商品</label>

                                            </div>

                                            <div class="pull-right">本次出库数设为0表示此商品暂不出库
                                                <button class="btn btn-primary btn-sm" data-color="blue" data-style="slide-left" id="J_outOfStock">出库</button>
                                            </div>
                                        </caption>
                                        <thead>
                                            <tr>
                                                <th class="text-center"></th>
                                                <th class="text-center">主图  </th>
                                                <th class="text-center">商品名称</th>
                                                <th class="text-center">库存数量（默认仓库）</th>
                                                <th class="text-center">订购数</th>
                                                <th class="text-center">已出库数</th>
                                                <th class="text-center" style="display: none">本次出库数</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="item_list" v-for="(item,index) in stock_base_row.items">
                                                <td class="text-center" v-text="index+1"></td>
                                                <td class="text-center"><img :src="item.order_item_image" height="40" width="40" /></td>
                                                <td class="text-center" v-text="item.item_name"></td>
                                                <td class="text-center sell_out" v-text="item.warehouse_item_quantity" v-if="item.warehouse_item_quantity <= 0"></td>
                                                <td class="text-center" v-text="item.warehouse_item_quantity" v-else></td>
                                                <td class="text-center" v-text="item.order_item_quantity"></td>
                                                <td class="text-center" v-text="item.out_of_warehouse_num"></td>
                                                <td  style="display: none"  class="text-center" v-if="item.order_item_quantity == item.out_of_warehouse_num || item.warehouse_item_quantity <= 0">0</td>
                                                <td  style="display: none" class="text-center" v-else><input min="0" type="number" :data-order_item_id="item.order_item_id" :data-item_id="item.item_id" :data-order_item_unit_price="item.order_item_unit_price" :max="item.order_item_quantity-item.out_of_warehouse_num" class="out_warehouse form-control" autocomplete="off" :value="item.order_item_quantity-item.out_of_warehouse_num"></td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <div class="" v-for="stock_row in stock_bill">

                                        <table class="table table-hover table-space">
                                            <caption>
                                                <div class="pull-right" v-if="stock_row.logistics.order_logistics_id && stock_row.logistics.logistics_enable == 0">
                                                    <button type="button" :data-order_id="stock_row.order_id" :data-stock_bill_id="stock_row.stock_bill_id" class="btn btn-default btn-blue J_deleteLogistics" :data-order_logistics_id="stock_row.logistics.order_logistics_id">&nbsp; <?=__('删除')?></button>
                                                </div>


                                                <div class="pull-right" v-else
                                                     :data-logistics_id="stock_row.logistics.logistics_id"
                                                     :data-logistics_name="stock_row.logistics.logistics_name"
                                                     :data-logistics_time="stock_row.logistics.logistics_time"
                                                     :data-logistics_number="stock_row.logistics.logistics_number"
                                                     :data-logistics_explain="stock_row.logistics.logistics_explain"
                                                     :data-order_logistics_id="stock_row.logistics.order_logistics_id"
                                                     :data-order_id="stock_row.order_id" 
                                                     :data-stock_bill_id="stock_row.stock_bill_id"
                                                     :data-logistics_eorder_id="stock_row.logistics.logistics_eorder_id">
                                                    <button type="button" class="btn btn-default J_editDelivery" v-if="stock_row.logistics.order_logistics_id && stock_row.logistics.logistics_enable"><i class="fa fa-edit"></i>&nbsp; <?=__('修改物流')?></button>
                                                    <button type="button" class="btn btn-default J_print"><i class="fa fa-print"></i>&nbsp; <?=__('打印')?></button>
                                                    <button type="button" class="btn btn-default J_export"><i class="fa fa-file-excel-o"></i>&nbsp; <?=__('导出')?></button>
                                                    
                                                    <button type="button" class="btn btn-default J_post" v-if="stock_base_row.can_shipping && !(stock_row.logistics.order_logistics_id && stock_row.logistics.logistics_enable)">&nbsp; <?=__('发货')?></button>
                                                </div>


                                                <div class="form-group row E_print" v-if="stock_row.logistics.logistics_enable && stock_row.logistics.logistics_eorder_id" :data-logistics_eorder_id="stock_row.logistics.logistics_eorder_id" style="text-align: right;color: red;cursor: pointer;">
                                                    <i class="fa fa-print"></i>&nbsp; <?=__('打印电子面单')?>
                                                </div>

                                            </caption>

                                            <thead>
                                                <tr>
                                                    <th colspan="2" class="text-center" v-if="stock_row.logistics.order_logistics_id && stock_row.logistics.logistics_enable == 0">已作废记录</th>
                                                    <th colspan="2" class="text-center" v-if="stock_row.logistics.logistics_enable == 1">发货记录</th>
                                                    <th colspan="2" class="text-center" v-else>出库记录</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr>
                                                    <td colspan="2" class="text-strong">出库信息</td>
                                                </tr>
                                                <tr>
                                                    <td>出库编号：<span v-text="stock_row.stock_bill_id"></span></td>
                                                    <td>出库时间：<span v-text="stock_row.stock_bill_time"></span></td>
                                                </tr>
                                                <tr>
                                                    <td>出库数量：<span v-text="stock_row.item_quantity"></span></td>
                                                    <td>出库仓库：<span v-text="stock_row.warehouse_name"></span></td>
                                                </tr>

                                            </tbody>

                                            <tbody>
                                                <tr>
                                                    <td colspan="2" class="text-strong">物流信息</td>
                                                </tr>
                                                <tr>
                                                    <td>发货日期：<span v-text="stock_row.logistics.logistics_time"></td>
                                                    <td>物流公司：<span v-text="stock_row.logistics.logistics_name"></span></td>
                                                </tr>
                                                <tr>
                                                    <td>物流单号：<span v-text="stock_row.logistics.order_tracking_number"></span></td>
                                                    <td>物流备注：<span v-text="stock_row.logistics.logistics_explain"></span></td>
                                                </tr>

                                            </tbody>

                                        </table>

                                        <table class="table table-striped table-hover" :data-stock_bill_id="stock_row.stock_bill_id">
                                            <thead>
                                            <tr>
                                                <th class="text-center"></th>
                                                <th class="text-center">主图  </th>
                                                <th>商品名称</th>
                                                
                                                <th class="text-center">单位</th>
                                                <th class="text-center">本次出库数</th>
                                                <th class="text-center">出库小计</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(stock_item_row,index) in stock_row.items">
                                                    <td class="text-center" v-text="index+1"></td>
                                                    <td class="text-center" ><img :src="stock_item_row.order_item_image" height="40" width="40" /></td>
                                                    <td class="text-center" v-text="stock_item_row.item_name"></td>
                                                    
                                                    <td class="text-center" v-text="stock_item_row.unit_name"></td>
                                                    <td class="text-center" v-text="stock_item_row.bill_item_quantity"></td>
                                                    <td class="text-center" v-text="stock_item_row.bill_item_quantity"></td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                    
                                  

                                </div>
                                <div class="col-sm-2"></div>
                            </div>
                        </div>

                        <div class="tab-pane" id="tab-fund">
                            <div class="row">
                                <div class="col-sm-2"></div>

                                <div class="col-sm-8">
                                    <table class="table table-space">
                                        <thead>
                                            <tr>
                                                <th colspan="2" class="text-center">订单信息</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>订单金额：<span v-html="formatMoney(fund.order_payment_amount)"></span></td>
                                                <td>已付款：<span v-text="formatMoney(fund.trade_payment_money+fund.trade_payment_recharge_card+fund.trade_payment_points+fund.trade_payment_credit+fund.trade_payment_redpack)"></span></td>
                                            </tr>
                                            <tr>
                                                <td>待确认：<span v-text="formatMoney(fund.payment_waiting_review)"></span></td>
                                                <td>待支付：<span v-text="formatMoney(fund.trade_payment_amount)"></span></td>
                                            </tr>
                                        </tbody>
                                    </table>                      

                                    <table class="table table-striped text-center">
                                        <thead>
                                            <tr>
                                                <th>支付流水号</th>
                                                <th>时间</th>
                                                <th>付款金额</th>
                                                <th>支付方式</th>
                                                <th>收款账户</th>
                                                <th>状态</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="item in fund.items">
                                                <td v-text="item.consume_record_id"></td>
                                                <td v-text="item.record_time"></td>
                                                <td v-text="formatMoney(Math.abs(item.record_money))"></td>
                                                <td v-text="payment_met_id(item.payment_met_id)"></td>
                                                <td v-text="item.payment_channel_name"></td>
                                                <td v-text="item.record_enable"></td>
                                                <td></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-sm-2"></div>
                            </div>
                        </div>

                    </div>
                </div>


            </div>
        </div>

    </div>
</div>
<div class="modal fade" id="modal_fee_amount">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span
                            class="sr-only">Close</span></button>
                <h4 class="modal-title">修改邮费</h4>
            </div>
            <div class="modal-body">
                <form class="form-inline" role="form">
                    <div class="form-group">
                        <label class="form-label">运费金额 :</label>
                        <input type="text" class="form-control" name="fee" id="modal_fee" placeholder="<?=__('运费金额')?>" >
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">取消</button>
                <button type="button" class="btn btn-primary" id="J_confirmEditFee">确定修改</button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>

<script type="text/javascript">
    var $data_detail ={},$data_stock={};$data_payment={fund:{}};

$(function () {
    var t = Public.urlParam();
    var warehouse_default_id = null;
    var warehouseCombo = null;
    {
        var $col_model = [{
            field: "item_name",
            title: "商品名称",
            classes: "",
            align: "center",
            visible: true,
            formatter: function (val, row, index) {
                var r = {
                    "0": "无",
                    "1101": "加价购",
                    "1102": "店铺满赠",
                    "1103": "限时折扣",
                    "1104": "优惠套装",
                    "1105": "店铺优惠券",
                    "1106": "拼团",
                    "1107": "满减"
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
            field: "unit_name",
            title: "单位",
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "order_item_unit_price",
            title: "单价",
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "order_item_quantity",
            title: "数量",
            classes: "",
            align: "center",
            visible: true
        },{
            field: "order_item_amount",
            title: "金额小计",
            classes: "",
            align: "center",
            visible: true
        }];
    }


    {
        var $col_model_stock =[];
    }
    {
        var $col_model_fund = [];
    }


    orderDetail = {
        loadOrderDetail:function (url,  data) {
            data = $.extend({'typ':'json'}, data);

            Public.ajaxPost(url, data, function (res)
            {
                if (res && res.status == 200)
                {
                    $data_detail.delivery_row =  res.data.delivery;
                    $data_detail.shipping_row =  res.data.shipping;
                    $data_detail.order_base_row =  res.data;
                    $data_detail.state_log =  res.data.state_log_items;

                      console.log( $data_detail.order_base_row.shipping );
                }
                else
                {
                    parent.Public.tips({type: 1, content: res.msg});
                }
            });


        },

        loadStockDetail:function (url, data) {

            data = $.extend({'typ':'json'}, data);
            Public.ajaxPost(url, data, function (res)
            {
                if (res && res.status == 200)
                {
                    $data_stock.stock_base_row = res.data.order_detail;
                    $data_stock.delivery_row = res.data.order_detail.delivery;
                    $data_stock.shipping_row = res.data.order_detail.shipping;

                    $data_stock.stock_bill = res.data.stock_bill;
                    warehouse_default_id = res.data.warehouse_id;
                  

                    if (null === warehouseCombo)
                    {
                        setTimeout(function ()
                        {
                            warehouseCombo = Business.categoryCombo($('#warehouse_id'), {
                                editable: false,
                                extraListHtml: '',
                                addOptions: {
                                    value: 0,
                                    text: '选择仓库'
                                },
                                defaultSelected: warehouse_default_id,
                                trigger: true,
                                callback: {
                                    onFocus : null,
                                    onBlur: null,
                                    beforeChange: null,
                                    onChange: function (t)
                                    {   
                                        if ( t !== undefined && warehouse_default_id !==  t.id)
                                        {
                                            warehouse_default_id = t.id;
                                            orderDetail.loadStockDetail($('a[href="#tab-stock"]').data('url'), {warehouse_id: t.id});

                                        }
                                    },
                                    onExpand: null,
                                    onCollapse: null,
                                    onEnter:null,
                                    onListClick:null
                                }
                            }, 'warehouse_id');


                            //warehouseCombo.selectByValue(warehouse_default_id+"");
                        }, 200)

                    }


                }
                else
                {
                    parent.Public.tips({type: 1, content: res.msg});
                }
            });

        },

        loadFundDetail:function (url, data) {

            data = $.extend({'typ':'json'}, data);

            Public.ajaxPost(url, data, function (res)
            {
                if (res && res.status == 200)
                {
                    $data_payment.fund = res.data;
                }
                else
                {
                    parent.Public.tips({type: 1, content: res.msg});
                }
            });
        },

        config: {
            urlParam:Public.urlParam()
        },
        init: function () {
            var t = this;
            t.runMethod();
        },
        runMethod: function () {
            var t = this;

            t.initEvent();
        },

        initEvent: function () {

            $('body').on('click', '#J_showDetail', function () {
                if ($('#J_OrderStateLog').hasClass('hide')){
                    $('#J_OrderStateLog').removeClass('hide').slideDown('slow');
                } else {
                    $('#J_OrderStateLog').slideUp('slow').addClass('hide');
                }
            });
            $('body').on('click', '#J_confirmEditFee',function () {

                $.dialog.confirm(__('确定修改邮费？'), function () {

                    Public.ajax({
                        url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=editFee&typ=json', // 请求的URL
                        dataType: 'json',
                        cache: false,
                        data: {fee_amount: $('#modal_fee').val(), order_id: orderDetail.config.urlParam['order_id']},
                        success: function (response) {
                            if (response.status == 200) {
                                $data_detail.order_base_row.order_shipping_fee += response.data.order_shipping_fee_diff;
                                $data_detail.order_base_row.order_payment_amount += response.data.order_shipping_fee_diff;
                                $('#modal_fee_amount').modal('hide');
                                parent.Public.tips({content: __('邮费修改成功！')});
                                orderDetail.loadOrderDetail($('a[href="#tab-detail"]').data('url'));
                            }else
                            {
                                parent.Public.tips({type: 1, content: __(response.msg)});
                            }
                        }
                    });
                });
            });
            //订单审核，财务审核等
            $('body').on('click', '#btn-review', function () {
                var order_state_id = $data_detail.order_base_row.order_state_id;
                var order_id = [];
                order_id[0]=orderDetail.config.urlParam['order_id'];

                if (order_state_id == StateCode.ORDER_STATE_WAIT_PAY){
                    $('a[data-toggle="tab"][href="#tab-fund"]').trigger('click');
                    return;
                }

                if (order_state_id == StateCode.ORDER_STATE_PICKING || order_state_id == StateCode.ORDER_STATE_WAIT_SHIPPING){
                    $('a[data-toggle="tab"][href="#tab-stock"]').trigger('click');
                    return;
                }
                var url = '';
                if (order_state_id == StateCode.ORDER_STATE_WAIT_REVIEW || order_state_id ==StateCode.ORDER_STATE_WAIT_PAY){
                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=review&typ=json';
                } else if(order_state_id == StateCode.ORDER_STATE_WAIT_FINANCE_REVIEW) {
                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=reviewFinance&typ=json';
                }
                Public.ajax({
                    url: url, // 请求的URL
                    dataType: 'json',
                    cache: false,
                    data: {'order_id': order_id,'order_state_id': order_state_id},
                    success: function (response) {
                        if (response.status == 200) {
                            $('#modal_fee_amount').modal('hide');
                            parent.Public.tips({content: __('审核成功！')});
                            orderDetail.loadOrderDetail($('a[href="#tab-detail"]').data('url'));
                            $('.nav-tabs a[href="#tab-stock"]').data('loaded', false);
                        }else
                        {
                            parent.Public.tips({type: 1, content: __(response.msg)});
                        }
                    }
                });

            });

           




            //删除无效的物流信息
            $('body').on('click', '.J_deleteLogistics', function () {
                var data = {
                    'order_id' : orderDetail.config.urlParam['order_id'],
                    'order_logistics_id':$(this).data('order_logistics_id')
                };
                var url= SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=removeOrderLogistics&typ=json';// 请求的URL
                Public.ajaxPost(url, data, function (res)
                {
                    if (res && res.status == 200)
                    {
                        parent.Public.tips({content: __('删除成功！')});
                        orderDetail.loadStockDetail($('a[href="#tab-stock"]').data('url'));
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: res.msg});
                    }
                });
            });

          



            $('body').on('click', '#J_editFeeAmount', function () {
                $('#modal_fee').val($('#fee').html());
                $('#modal_fee_amount').modal('show');
            });


            $('body').on('click', '.J_post', function () {
                

                var that = $(this);
                var  order_id = "";
                try{

                    var  order_id = $data_detail.order_base_row.order_id ;
                    if(order_id.length >0){

                    }else{
                        parent.Public.tips({type: 1, content: "订单号不存在"});
                        return true ;
                    }

                }catch(err){
                    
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
                        callback : function(data, oper, $handle, dialogWin){
                            $handle.$api.close();
                            // 数据重新加载刷新
                            var url = SYS.CONFIG.index_url + "?mdu=seller&ctl=Order_Base&met=getOrderDetail&order_id="+order_id;
                            orderDetail.loadStockDetail(url);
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

            $('body').on('click', '.J_editDelivery', function () {

                var that = $(this);

                var row_data = {
                    'stock_bill_id':that.parent('div').data('stock_bill_id'),
                    'order_id':that.parent('div').data('order_id'),
                    'order_logistics_id':that.parent('div').data('order_logistics_id'),
                    'logistics_explain':that.parent('div').data('logistics_explain'),
                    'logistics_number':that.parent('div').data('logistics_number'),
                    'logistics_time':that.parent('div').data('logistics_time'),
                    'logistics_name':that.parent('div').data('logistics_name'),
                    'logistics_id':that.parent('div').data('logistics_id')
                };

                $.dialog({
                    title: __('发货确认'),
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=logisticsManage&typ=e',
                    data: {'oper':'edit', rowData:row_data,

                        callback : function(data, oper, $handle, dialogWin){
                            $handle.$api.close();

                            orderDetail.loadStockDetail($('a[href="#tab-stock"]').data('url'));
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

            $('body').on('click', '#payment_btn', function () {
                var user_id = $(this).data('user_id');
                var url = SYS.CONFIG.index_url + '?mdu=pay&ctl=Consume_Trade&met=offlinePay&typ=e&user_id=' + user_id;
                var data = {
                    order_id:orderDetail.config.urlParam['order_id'],
                    payment:$data_payment.fund,
                    callback : function(data, oper, $handle, dialogWin){
                        $handle.$api.close();
                        orderDetail.loadFundDetail($('a[href="#tab-fund"]').data('url'));
                        $('.nav-tabs a[href="#tab-stock"]').data('loaded', false);
                        $('.nav-tabs a[href="#tab-detail"]').data('loaded', false);
                        //
                    }}

                $.dialog({
                    title: __('添加收款记录'),
                    content: 'url:' + url,
                    data: data,
                    width: $(window).width() * 0.90,
                    height: 450,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true,
                    ok11: function(){
                        var dialogCtn = this.content;
                        orderDetail.loadFundDetail($('a[href="#tab-fund"]').data('url'));
                        $('.nav-tabs a[href="#tab-stock"]').data('loaded', false);
                        $('.nav-tabs a[href="#tab-detail"]').data('loaded', false);
                    },
                    cancel11: function(){
                        return true;
                    }
                });
            });

            $('body').on("change", '#J_showGtZeroStock' ,function () {
                if ($(this).is(':checked')) {
                    $('.sell_out').parent('tr.item_list').addClass('hide');
                } else {
                    $('.sell_out').parent('tr.item_list').removeClass('hide');
                }
            });

            //打印订单
            $('body').on('click','#btn-print',function () {
                window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=push&typ=e&export=0&order_id=' + orderDetail.config.urlParam['order_id']);
            });
            //订单EXCEL导出
            $('body').on('click','#btn-export',function () {
                window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=push&typ=e&export=1&order_id=' + orderDetail.config.urlParam['order_id']);
            });

            //打印发货单/出库单
            $('body').on('click','.J_print',function () {
                if ($(this).parent('div').data('order_logistics_id') == undefined){
                    window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=outStock&typ=e&export=0&stock_bill_id=' + $(this).parent('div').data('stock_bill_id'));
                } else {
                    window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=outLogistics&typ=e&export=0&stock_bill_id=' + $(this).parent('div').data('stock_bill_id'));
                }
            });
            //发货单/出库单EXCEL导出
            $('body').on('click','.J_export',function () {
                if ($(this).parent('div').data('order_logistics_id') == undefined) {
                    window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=outStock&typ=e&export=1&stock_bill_id=' + $(this).parent('div').data('stock_bill_id'));
                } else {
                    window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=outLogistics&typ=e&export=1&stock_bill_id=' + $(this).parent('div').data('stock_bill_id'));
                }
            });

            //打印发货单/出库单
            $('body').on('click','.E_print',function () {
                if( $(this).data('logistics_eorder_id') ){
                    window.open(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=eorderPrint&typ=e&order_id=' + orderDetail.config.urlParam['order_id'] + '&logistics_code=' + $(this).data('logistics_eorder_id'));
                }
                
            });
            //发货单/出库

        }

    };

    $(function () {

        $data_stock = {
            delivery_row: {},
            stock_base_row: {items:[]},
            stock_bill: {},
            warehouse_rows: {}
        };


        $data_detail = {
            delivery_row: {},
            shipping_row: {},
            order_base_row: {},
            state_log:{}
        };

        var detailCallback = new Vue({
            el: '#tab-detail',
            data: $data_detail,
        });

        var vueCallback = new Vue({
            el: '#tab-stock',
            data: $data_stock
        });
    

        var fundCallback = new Vue({
            el: '#tab-fund',
            data: $data_payment,
            methods:{
            }
        });

        orderDetail.init();
        $('a[data-toggle="tab"]').on('show.bs.tab', function (e) {
            $(e.target).parent().addClass('active') // 激活的标签页
            $(e.relatedTarget).parent().removeClass('active') // 前一个激活的标签页

            if ($(e.target).attr('href') == "#tab-detail" && !$(e.target).data('loaded'))
            {
                orderDetail.loadOrderDetail($(e.target).data('url'));

                $(e.target).data('loaded', true);
            }


            if ($(e.target).attr('href') == "#tab-stock" && !$(e.target).data('loaded'))
            {
                orderDetail.loadStockDetail($(e.target).data('url'));

                $(e.target).data('loaded', true);
            }


            if ($(e.target).attr('href') == "#tab-fund" && !$(e.target).data('loaded'))
            {
                orderDetail.loadFundDetail($(e.target).data('url'));

                $(e.target).data('loaded', true);
                if (orderDetail.config.urlParam['tab'] == 'fund'){
                    $('#payment_btn').trigger('click');
                }
            }


            $($(e.target).attr('href')).addClass('active');
        })

        $('.nav-tabs li.active').find('a').trigger('show.bs.tab');

    })
});

</script>

<script type="text/x-template" id="note_text">
<div class="chat-group">
    <strong>订单审核后，需要修改/作废怎么办？</strong>
    <a><span class="user-status is-online"></span><em>在财务审核、出库审核、发货审核环节需要修改订单，相应审核人员可点击【退回】，并在备注中填写退回原因。可将订单退回给订单审核员修改/作废。；</em></a>
    <a><span class="user-status is-online"></span><em>订单在“待收货确认”状态下，不可修改/作废。</em></a>
    <a><span class="user-status is-online"></span><em>如有订单完成后，还需修改的需求，可开启“订单核准功能”。</em></a>
</div>
</script>

<script>
    $(function () {
        var defaultPage = Public.getDefaultPage();
        defaultPage.$('#chat_title').html('<?=@$layout_data['menu_name']?>');
        defaultPage.$('.chat-group').remove();
        defaultPage.$('.chat-header').after($('#note_text').html());
    });
</script>