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
                            <a href='javascript:;'><?=__('订单')?></a>
                        </li>
                        <li>
                            <strong><?=__('订单详情')?></strong>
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


                                <a class="btn btn-default btn-single" id="J_post" :data-order_state_id="order_base_row.order_state_id"   v-if="(order_base_row.order_state_id == StateCode.ORDER_STATE_PICKING || order_base_row.order_state_id == StateCode.ORDER_STATE_WAIT_SHIPPING)  && order_base_row.if_action == true && order_base_row.can_picking == true">
                                    <i class="fa fa-check-square"></i>&nbsp; <?=__('发货')?>
                                </a>

                                <!--                                <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>-->

                                <button type="button" class="btn btn-default"
                                        v-if="order_base_row.order_state_id  == StateCode.ORDER_STATE_WAIT_REVIEW" id="btn-verify-order"><i class="fa fa-check-square"></i>&nbsp; <?=__('审核订单')?></button>




                            </div>

                            <div class="row">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-8">
                                    <table class="table table-space">
                                        <thead>
                                        <tr>
                                            <th colspan="2" class="text-center"><?=__('订单状态')?></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td><?=__('订单号')?>：<span v-text="order_base_row.order_id"></span></td>
                                            <td><?=__('订单状态')?>：<span class="order_state text-red" :data-state_id="order_base_row.order_state_id" v-text="order_base_row.order_state_name"></span></td>
                                        </tr>

                                        <tr v-if="order_base_row.order_source_flag==2">
                                            <td>易采订单号：<span v-text="order_base_row.wy_order_id"></span></td>
                                            <td v-if="order_base_row.wy_status==1">下单状态：<span class="order_state text-red">下单成功</span></td>
                                            <td v-else>易采订单下单状态：<span class="order_state text-red">下单失败</span></td>
                                        </tr>
                                        <tr v-if="order_base_row.order_source_flag==2 && order_base_row.wy_status==0">
                                            <td>下单失败原因：：<span  class="order_state text-red"></span>{{order_base_row.api_result}}</td>
                                            <td></td>
                                        </tr>


                                        <tr v-if="order_base_row.order_source_flag==2&&order_base_row.wy_status==1">
                                            <td v-if="order_base_row.confirmSuccess==1">易采订单确认状态：<span class="order_state text-red">确认成功</span></td>
                                            <td v-else>易采订单确认状态：<span class="order_state text-red">确认失败</span></td>
                                            <td></td>
                                        </tr>
                                        <tr v-if="order_base_row.order_source_flag==2 && order_base_row.wy_status==1 && order_base_row.confirmSuccess==0">
                                            <td colspan="2">订单确认失败原因：<span  class="order_state text-red">{{order_base_row.confirm_failInfo}}</span></td>
                                        </tr>


                                        <!--本来生活-->

                                        <tr v-if="order_base_row.order_source_flag==4">
                                            <td>本来生活订单号：<span v-text="order_base_row.bl_order_id"></span></td>
                                            <td v-if="order_base_row.bl_create_code===0">下单状态：<span class="order_state text-red">下单成功</span></td>
                                            <td v-else>本来生活订单下单状态：<span class="order_state text-red">下单失败</span></td>
                                        </tr>
                                        <tr v-if="order_base_row.order_source_flag==4 && order_base_row.bl_create_code==-1">
                                            <td>下单失败原因：<span  class="order_state text-red">{{order_base_row.bl_create_msg}}</span></td>
                                            <td></td>
                                        </tr>


                                        <tr v-if="order_base_row.order_source_flag==4&&order_base_row.bl_create_code===0&&order_base_row.bl_confirm_code===0">
                                            <td v-if="order_base_row.bl_confirm_code===0">本来生活订单确认状态：<span class="order_state text-red">确认成功</span></td>
                                            <td v-else>本来生活订单确认状态：<span class="order_state text-red">确认失败</span></td>
                                            <td></td>
                                        </tr>
                                        <tr v-if="order_base_row.order_source_flag==4 && order_base_row.bl_create_code===0 && order_base_row.bl_confirm_code==-1">
                                            <td colspan="2">订单确认失败原因：<span  class="order_state text-red">{{order_base_row.bl_confirm_msg}}</span></td>
                                        </tr>

                                        <tr v-if="order_base_row.order_source_flag==4">
                                            <td><?=__('订单总成本价')?>：<span class="text-red" id="bl_order_price" v-text="order_base_row.bl_order_price"></span><?=__('元')?></td>
                                            <td><?=__('本来生活运费')?>：<span id="bl_fee" v-text="order_base_row.bl_ship_price">0</span><?=__('元')?></td>
                                        </tr>


                                        <tr>
                                            <td><?=__('订单总额')?>：<span class="text-red" id="order_total_amount" v-text="order_base_row.order_payment_amount"></span><?=__('元')?></td>
                                            <td><?=__('运费')?>：<span id="fee" v-text="order_base_row.order_shipping_fee">0</span><?=__('元')?></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-space">
                                        <thead>
                                        <tr>
                                            <th colspan="2" class="text-center"><?=__('订单详情')?></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td colspan="2" class="text-strong"><?=__('订单信息')?></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('买家')?>：<span v-text="order_base_row.buyer_user_name"></span></td>
                                            <td><?=__('店铺')?>：<span v-text="order_base_row.store_name"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('支付方式')?>：<span v-text="order_base_row.order_payment_name"></span></td>
                                            <td><?=__('下单时间')?>：<span v-text="order_base_row.order_time"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('完成时间')?>：<span v-text="order_base_row.order_finished_time"></span></td>
                                            <td><?=__('买家留言')?>：<span v-text="order_base_row.order_message"></span></td>

                                        </tr>

                                        </tbody>

                                        <tbody>
                                        <tr>
                                            <td colspan="2" class="text-strong"><?=__('收货及发货信息')?></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('收货人姓名')?>：<span v-text="delivery_row.da_name"></span></td>
                                            <td><?=__('收货人电话')?>：<span v-text="delivery_row.da_mobile"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('收货人地址')?>：<span v-text="delivery_row.da_province"></span>/<span v-text="delivery_row.da_city"></span>/<span v-text="delivery_row.da_county"></span>&nbsp;&nbsp;<span v-text="delivery_row.da_address"></span></td>
                                            <td><?=__('收货人邮编')?>：<span v-text="delivery_row.da_postalcode"></span></td>
                                        </tr>

                                        <tr>
                                            <td><?=__('发货人姓名')?>：<span v-text="shipping_row.sa_name"></span></td>
                                            <td><?=__('发货人电话')?>：<span v-text="shipping_row.sa_mobile"></span></td>
                                        </tr>

                                        <tr>
                                            <td colspan="2"><?=__('发货人地址')?>：<span v-text="shipping_row.sa_province"></span>/<span v-text="shipping_row.sa_city"></span>/<span v-text="shipping_row.sa_county"></span>&nbsp;&nbsp;<span v-text="shipping_row.sa_address"></span></td>
                                        </tr>

                                        <tr>

                                            <td><?=__('发货人邮编')?>：<span v-text="shipping_row.sa_postalcode"></span></td>

                                        </tr>
                                        </tbody>

                                        <tbody style="display:none;">
                                        <tr>
                                            <td colspan="2" class="text-strong"><?=__('发票信息')?></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('发票抬头')?>：<span v-text="order_invoice.order_invoice_title"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('纳税人识别号')?>：<span v-text="order_invoice.invoice_company_code"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('地址')?>：<span v-text="order_invoice.invoice_company_address"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('电话')?>：<span v-text="order_invoice.invoice_company_phone"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('开户银行')?>：<span v-text="order_invoice.invoice_company_bank"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('开户银行账号')?>：<span v-text="order_invoice.invoice_company_bank_account"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('发票收件地址')?>：<span v-text="order_invoice.invoice_delivery_address"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('联系人')?>：<span v-text="order_invoice.invoice_delivery_contacter"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('电话')?>：<span v-text="order_invoice.invoice_delivery_mobile"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('邮箱')?>：<span v-text="order_invoice.invoice_receive_email"></span></td>
                                        </tr>
                                        </tbody>


                                    </table>

                                    <table class="table table-hover">
                                        <thead>
                                        <tr>
                                            <th class="text-center"><?=__('商品名称')?></th>
                                            <th class="text-center"><?=__('图片')?></th>
                                            <th class="text-center"><?=__('商品类型')?></th>
                                            <th class="text-center"><?=__('规格')?></th>
                                            <th class="text-center"><?=__('单价')?></th>
                                            <th class="text-center"><?=__('积分')?></th>
                                            <th class="text-center"><?=__('数量')?></th>
                                            <th class="text-center"><?=__('金额小计')?></th>
                                            <th class="text-center"><?=__('是否有退款')?></th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        <tr v-for="item in order_base_row.items">
                                            <td class="text-center" v-text="item.item_name"></td>
                                            <td class="text-center">
                                                <img :src="item.order_item_image" width="35" />
                                            </td>
                                            <td class="text-center" v-text="item.product_distribution"></td>
                                            <td class="text-center" v-text="item.spec_info"></td>
                                            <td class="text-center" v-text="item.order_item_unit_price"></td>
                                            <td class="text-center" v-text="item.item_unit_points"></td>
                                            <td class="text-center" v-text="item.order_item_quantity"></td>
                                            <td class="text-center" v-text="item.order_item_payment_amount"></td>
                                            <td style="text-align: center;"  v-if="(item.return_state_id)" ><em v-text="item.return_state_name" ></em></td><td style="text-align: center;" v-if="(!item.return_state_id)" ><em >否</em></td>
                                        </tr>

                                        </tbody>
                                    </table>

                                </div>
                                <div class="col-sm-2"></div>
                            </div>

                            <div v-if="logistics.length>0">
                                <div class="row">
                                    <div class="col-sm-2"></div>
                                    <div class="col-sm-8">
                                        <div colspan="2" class="text-strong"><?=__('物流发货信息')?></div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-2"></div>
                                    <div class="col-sm-8" v-for="item in logistics" style="display:flex;align-items: center;justify-content: space-between;padding-left:10%;flex-direction: row;">
                                        <div style="height:30px;padding-top:0 !important;padding-bottom:0 !important;width:30% !important;"><?=__('快递公司名称')?>：<span v-text="item.logistics_name"></span></div>
                                        <div style="height:30px;padding-top:0 !important;padding-bottom:0 !important;width:30% !important;"><?=__('快递单号')?>：<span v-text="item.order_tracking_number"></span></div>
                                        <div style="height:30px;padding-top:0 !important;padding-bottom:0 !important;width:30% !important;"><?=__('发货备注')?>：<span v-text="item.logistics_explain"></span></div>
                                    </div>
                                    <div class="col-sm-2"></div>
                                </div>
                            </div>

                        </div>

                        <div class="tab-pane" id="tab-stock">
                            <div class="row">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-8">
                                    <table class="table table-space">
                                        <thead>
                                        <tr>
                                            <th colspan="2" class="text-center"><?=__('订单状态')?></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td><?=__('订单号')?>：<span v-text="stock_base_row.order_id"></span></td>
                                            <td><?=__('订单状态')?>：<span class="stock_base_row text-red" :data-state_id="stock_base_row.order_state_id" v-text="stock_base_row.order_state_name"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('订单总额')?>：<span class="text-red" id="order_total_amount" v-text="stock_base_row.order_payment_amount"></span><?=__('元')?></td>
                                            <td><?=__('运费')?>：<span id="fee" v-text="stock_base_row.order_shipping_fee">0</span><?=__('元')?></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-space">
                                        <thead>
                                        <tr>
                                            <th colspan="2" class="text-center"><?=__('订单详情')?></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td colspan="2" class="text-strong"><?=__('订单信息')?></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('买家')?>：<span v-text="stock_base_row.buyer_user_name"></span></td>
                                            <td><?=__('店铺')?>：<span v-text="stock_base_row.store_name"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('支付方式')?>：<span v-text="stock_base_row.order_payment_name"></span></td>
                                            <td><?=__('下单时间')?>：<span v-text="stock_base_row.order_time"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('完成时间')?>：<span v-text="stock_base_row.order_finished_time"></span></td>
                                            <td><?=__('订单备注')?>：<span v-text="stock_base_row.order_message"></span></td>
                                        </tr>

                                        <?php if(Base_ConfigModel::ifIm()):?>
                                            <tr>
                                                <td>

                                                    &nbsp;&nbsp;<a type="button" class="dropdown-toggle im-collect J_imChat" href="javascript:void(0)" :data-store_id="stock_base_row.store_id" :data-user_id="stock_base_row.imuid"   :data-user_avatar="stock_base_row.user_avatar"   :data-user_nickname="stock_base_row.user_nickname" ><i class="fa fa-comment fa-fw"></i>IM联系</a>


                                                </td>
                                                <td> </td>
                                            </tr>

                                        <?php endif;?>

                                        </tbody>

                                        <tbody>
                                        <tr>
                                            <td colspan="2" class="text-strong"><?=__('收货及收货人信息')?></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('收货人姓名')?>：<span v-text="delivery_row.da_name"></span></td>
                                            <td><?=__('收货人电话')?>：<span v-text="delivery_row.da_mobile"></span></td>
                                        </tr>

                                        <tr>
                                            <td colspan="2"><?=__('收货人地址')?>：<span v-text="delivery_row.da_province"></span>/<span v-text="delivery_row.da_city"></span>/<span v-text="delivery_row.da_county"></span>&nbsp;&nbsp;<span v-text="delivery_row.da_address"></span></td>

                                        </tr>
                                        </tbody>


                                    </table>

                                    <table class="table table-striped table-hover">

                                        <caption v-if="(stock_base_row.order_state_id == StateCode.ORDER_STATE_PICKING || stock_base_row.order_state_id == StateCode.ORDER_STATE_WAIT_SHIPPING) && stock_base_row.if_action == true">

                                            <div class="form-group pull-left">
                                                <span  class="hide">
                                                <?=__('出库仓库')?>：
                                                <span id="warehouse_id"></span>
                                                </span>
                                                <input class="icheck" type="checkbox" name="showGtZeroStock" id="J_showGtZeroStock" data-type-all="">
                                                <label for=""><?=__('仅显示库存大于0的商品')?></label>

                                            </div>

                                            <div class="pull-right"><?=__('本次出库数设为0表示此商品暂不出库')?>
                                                <button class="btn btn-primary btn-sm" data-color="blue" data-style="slide-left" id="J_outOfStock">出库</button>
                                            </div>
                                        </caption>
                                        <thead>
                                        <tr>
                                            <th class="text-center"></th>
                                            <th class="text-center"><?=__('主图')?>  </th>
                                            <th class="text-center"><?=__('商品名称')?></th>
                                            <th class="text-center"><?=__('库存数量（默认仓库）')?></th>
                                            <th class="text-center"><?=__('订购数')?></th>
                                            <th class="text-center"><?=__('已出库数')?></th>
                                            <th class="text-center" style="display: none"><?=__('本次出库数')?></th>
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

                                            <td  style="display: none" class="text-center" v-else>
                                                <input min="0" type="number" :data-order_item_id="item.order_item_id" :data-order_item_quantity1="item.order_item_quantity" :data-order_item_return_num1="item.order_item_return_num" :data-item_id="item.item_id"  :data-if_return="item.if_return" :data-order_item_unit_price="item.order_item_unit_price" :max="item.order_item_quantity-item.out_of_warehouse_num" class="out_warehouse form-control" autocomplete="off" :value="item.order_item_quantity-item.out_of_warehouse_num">
                                            </td>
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
                                                <th colspan="2" class="text-center" v-if="stock_row.logistics.order_logistics_id && stock_row.logistics.logistics_enable == 0"><?=__('已作废记录')?></th>
                                                <th colspan="2" class="text-center" v-if="stock_row.logistics.logistics_enable == 1"><?=__('发货记录')?></th>
                                                <th colspan="2" class="text-center" v-else><?=__('出库记录')?></th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            <tr>
                                                <td colspan="2" class="text-strong"><?=__('出库信息')?></td>
                                            </tr>
                                            <tr>
                                                <td><?=__('出库编号')?>：<span v-text="stock_row.stock_bill_id"></span></td>
                                                <td><?=__('出库时间')?>：<span v-text="stock_row.stock_bill_time"></span></td>
                                            </tr>
                                            <tr>
                                                <td><?=__('出库数量')?>：<span v-text="stock_row.item_quantity"></span></td>
                                                <td><?=__('出库仓库')?>：<span v-text="stock_row.warehouse_name"></span></td>
                                            </tr>

                                            </tbody>

                                            <tbody>
                                            <tr>
                                                <td colspan="2" class="text-strong"><?=__('物流信息')?></td>
                                            </tr>
                                            <tr>
                                                <td><?=__('发货日期')?>：<span v-text="stock_row.logistics.logistics_time"></td>
                                                <td><?=__('物流公司')?>：<span v-text="stock_row.logistics.logistics_name"></span></td>
                                            </tr>
                                            <tr>
                                                <td><?=__('物流单号')?>：<span v-text="stock_row.logistics.order_tracking_number"></span></td>
                                                <td><?=__('物流备注')?>：<span v-text="stock_row.logistics.logistics_explain"></span></td>
                                            </tr>

                                            </tbody>

                                        </table>

                                        <table class="table table-striped table-hover" :data-stock_bill_id="stock_row.stock_bill_id">
                                            <thead>
                                            <tr>
                                                <th class="text-center"></th>
                                                <th class="text-center"><?=__('主图')?>  </th>
                                                <th><?=__('商品名称')?></th>

                                                <th class="text-center"><?=__('单位')?></th>
                                                <th class="text-center"><?=__('本次出库数')?></th>
                                                <th class="text-center"><?=__('出库小计')?></th>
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
                                            <th colspan="2" class="text-center"><?=__('订单信息')?></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td><?=__('订单金额')?>：<span v-html="formatMoney(fund.order_payment_amount)"></span></td>
                                            <td><?=__('已付款')?>：<span v-text="formatMoney(fund.trade_payment_money+fund.trade_payment_recharge_card+fund.trade_payment_points+fund.trade_payment_credit+fund.trade_payment_redpack)"></span></td>
                                        </tr>
                                        <tr>
                                            <td><?=__('待确认')?>：<span v-text="formatMoney(fund.payment_waiting_review)"></span></td>
                                            <td><?=__('待支付')?>：<span v-text="formatMoney(fund.trade_payment_amount)"></span></td>
                                        </tr>
                                        </tbody>
                                    </table>

                                    <table class="table table-striped text-center">
                                        <thead>
                                        <tr>
                                            <th><?=__('支付流水号')?></th>
                                            <th><?=__('时间')?></th>
                                            <th><?=__('付款金额')?></th>
                                            <th><?=__('支付方式')?></th>
                                            <th><?=__('收款账户')?></th>
                                            <th><?=__('状态')?></th>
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
                <h4 class="modal-title"><?=__('修改邮费')?></h4>
            </div>
            <div class="modal-body">
                <form class="form-inline" role="form">
                    <div class="form-group">
                        <label class="form-label"><?=__('运费金额')?> :</label>
                        <input type="text" class="form-control" name="fee" id="modal_fee" placeholder="<?=__('运费金额')?>" >
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?=__('取消')?></button>
                <button type="button" class="btn btn-primary" id="J_confirmEditFee"><?=__('确定修改')?></button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>
<script src="<?= $this->js('modules/seller/order/order_item_detail') ?>"></script>


<script type="text/x-template" id="note_text">
    <div class="chat-group">
        <strong><?=__('订单审核后，需要修改/作废怎么办？')?></strong>
        <a><span class="user-status is-online"></span><em><?=__('在财务审核、出库审核、发货审核环节需要修改订单，相应审核人员可点击【退回】，并在备注中填写退回原因。可将订单退回给订单审核员修改/作废。')?>；</em></a>
        <a><span class="user-status is-online"></span><em><?=__('订单在“待收货确认”状态下，不可修改/作废。')?></em></a>
        <a><span class="user-status is-online"></span><em><?=__('如有订单完成后，还需修改的需求，可开启“订单核准功能”。')?></em></a>
    </div>
</script>
<script>
    $.getScript(SYS.CONFIG.base_url + '/account/static/src/default/js/modules/sns/im.js', function(){}, true);
</script>

<script>
    $(function () {
        var defaultPage = Public.getDefaultPage();
        defaultPage.$('#chat_title').html('<?=@$layout_data['menu_name']?>');
        defaultPage.$('.chat-group').remove();
        defaultPage.$('.chat-header').after($('#note_text').html());

        $(document).on("click", ".J_imChat", function() {
            var a = $(this);
            layui.layim.chat({
                name: a.data("user_nickname"),
                type: "friend",
                avatar: a.data("user_avatar"),
                id: a.data("user_id")
            })
        });
    });
</script>