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
                          <a href='#'><?=__('订单')?></a>
                      </li>
                      <li>
                          <a href='#'><?=__('退货单')?></a>
                      </li>
                      <li>
                          <strong><?=__('退单详情')?></strong>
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
                <div class="panel-body">
                    <div class="tab-content" id="tab-detail">
                         <div class="btn-group  pull-right" style="position: absolute;top:10px;right: 10px;z-index: 2;">
                            <button type="button" class="btn btn-default hide" id="btn-print"><i class="fa fa-print"></i>&nbsp; <?=__('打印(需要写退单模板)')?></button>
                            <button type="button" class="btn btn-default hide" id="btn-export"><i class="fa fa-file-excel-o"></i>&nbsp; <?=__('导出(需要写退单模板)')?></button>
                            <!--<button type="button" class="btn btn-default" id="btn-undo"><i class="fa fa-undo"></i>&nbsp; <?/*=__('退回')*/?></button>-->
                            <a class="btn btn-default btn-single" id="un-review" :data-order_state_id="return_row.return_state_id" v-if="return_row.return_state_id == StateCode.RETURN_PROCESS_CHECK && return_row.can_review">
                                <i class="fa fa-check-square"></i>&nbsp; <?=__('不通过')?>
                            </a>
                            <a class="btn btn-default btn-single" id="btn-review" :data-order_state_id="return_row.return_state_id" v-if="return_row.return_state_id == StateCode.RETURN_PROCESS_CHECK && return_row.can_review">
                                <i class="fa fa-check-square"></i>&nbsp; <?=__('通过审核')?>
                            </a>
                            <a class="btn btn-default btn-single" id="btn-review" :data-order_state_id="return_row.return_state_id" v-else-if="return_row.return_state_id == StateCode.RETURN_PROCESS_RECEIVED && return_row.can_received">
                                <i class="fa fa-check-square"></i>&nbsp; <?=__('确认收货')?>
                            </a>
                            <a class="btn btn-default btn-single" id="btn-review" :data-order_state_id="return_row.return_state_id" v-else-if="return_row.return_state_id == StateCode.RETURN_PROCESS_REFUND && return_row.can_refund">
                                <i class="fa fa-check-square"></i>&nbsp; <?=__('确认付款')?>
                            </a>
                        </div>


                        <div class="row mt-10">
                            <div class="col-sm-2"></div>
                            <div class="col-sm-8">
                                <table class="table table-space">
                                    <thead>
                                        <tr>
                                            <th colspan="2" class="text-center"><?=__('退单状态')?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?=__('订单号')?>：<span v-text="return_row.order_id"></span></td>
                                            <td><?=__('退单状态')?>：<span class="order_state text-red" :data-state_id="return_row.return_state_id" v-text="return_row.return_state_name"></span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2"><?=__('退单总额')?>：<span class="text-red" id="order_total_amount" v-text="return_row.return_refund_amount"></span><?=__('元')?></td>
                                            
                                        </tr>
                                    </tbody>
                                </table>

                                <div v-if="return_row.order_source_flag == 4 && return_row.return_type == 2">
                                    <div  style="padding: 10px 5px;">
                                        <div style="font-size: 13px; font-weight: 500; margin-top:20px;margin-bottom: 20px;text-align:center;color:#000;">本来生活售后进度</div>
                                        <div style="display: flex; align-items: center; width: 100%; text-align: center;">
                                            <div style="flex: 1;">
                                                <div :style="{
                                                    width: '28px',
                                                    height: '28px',
                                                    lineHeight: '28px',
                                                    borderRadius: '50%',
                                                    margin: '0 auto',
                                                    background: '#409eff',
                                                    color: '#fff',
                                                    fontSize: '13px'
                                                }">1</div>
                                                <div style="font-size: 12px; color: #666; margin-top: 4px;">待审核</div>
                                                </div>

                                                <div :style="{
                                                    flex: 1,
                                                    height: '2px',
                                                    background: (return_row.rma_status === 'RMA_STATUS_CONFIRM' || return_row.rma_status === 'RMA_STATUS_COMPLETE') ? '#409eff' : '#e4e7ed'
                                                }"></div>

                                            <div style="flex: 1;">
                                                <div :style="{
                                                width: '28px',
                                                height: '28px',
                                                lineHeight: '28px',
                                                borderRadius: '50%',
                                                margin: '0 auto',
                                                background: (return_row.rma_status === 'RMA_STATUS_CONFIRM' || return_row.rma_status === 'RMA_STATUS_COMPLETE') ? '#409eff' : '#f5f7fa',
                                                color: (return_row.rma_status === 'RMA_STATUS_CONFIRM' || return_row.rma_status === 'RMA_STATUS_COMPLETE') ? '#fff' : '#909399',
                                                fontSize: '13px'
                                                }">2</div>
                                                <div style="font-size: 12px; color: #666; margin-top: 4px;">已审核</div>
                                            </div>

                                            <div :style="{
                                                flex: 1,
                                                height: '2px',
                                                background: return_row.rma_status === 'RMA_STATUS_COMPLETE' ? '#409eff' : '#e4e7ed'
                                            }"></div>

                                            <div style="flex: 1;">
                                                <div :style="{
                                                width: '28px',
                                                height: '28px',
                                                lineHeight: '28px',
                                                borderRadius: '50%',
                                                margin: '0 auto',
                                                background: return_row.rma_status === 'RMA_STATUS_COMPLETE' ? '#67c23a' : '#f5f7fa',
                                                color: return_row.rma_status === 'RMA_STATUS_COMPLETE' ? '#fff' : '#909399',
                                                fontSize: '13px'
                                            }">3</div>
                                                <div style="font-size: 12px; color: #666; margin-top: 4px;">已处理</div>
                                            </div>

                                            <div style="flex: 1; height: 2px; background: #e4e7ed;"></div>

                                            <div style="flex: 1;">
                                                <div :style="{
                                                    width: '28px',
                                                    height: '28px',
                                                    lineHeight: '28px',
                                                    borderRadius: '50%',
                                                    margin: '0 auto',
                                                    background: return_row.rma_status === 'RMA_STATUS_ABOLISH' ? '#909399' : '#f5f7fa',
                                                    color: return_row.rma_status === 'RMA_STATUS_ABOLISH' ? '#fff' : '#909399',
                                                    fontSize: '13px'
                                                }">4</div>
                                                <div style="font-size: 12px; color: #666; margin-top: 4px;">作废</div>
                                            </div>
                                        </div>

                                        <div style="margin: 15px 0; padding: 10px 10px; background: #f7f8fa; border-radius: 4px; font-size: 13px;">
                                            当前状态：
                                            <span v-if="return_row.rma_status === 'RMA_STATUS_INITIAL'" style="color:#409eff; font-weight: 500;">待审核</span>
                                            <span v-else-if="return_row.rma_status === 'RMA_STATUS_CONFIRM'" style="color:#409eff; font-weight: 500;">已审核</span>
                                            <span v-else-if="return_row.rma_status === 'RMA_STATUS_COMPLETE'" style="color:#67c23a; font-weight: 500;">已处理</span>
                                            <span v-else-if="return_row.rma_status === 'RMA_STATUS_ABOLISH'" style="color:#909399; font-weight: 500;">作废</span>
                                        </div>
                                    </div>
                                </div>

                                <div v-if="return_row.order_source_flag === 2" style="margin: 15px 0; padding: 10px 0; border-radius: 4px; font-size: 13px;">
                                    <div style="font-size: 13px; font-weight: 500; padding:10px 0;margin-top:20px;margin-bottom: 20px;text-align:center;color:#000;background-color: #F4F6FF;">退货物流信息</div>
                                    <div style="padding:10px 0 10px 10%;">
                                        <span  style="font-weight: 500;">卖家收货联系人：{{return_row.return_addr_contacter}}</span>
                                    </div>
                                    <div style="padding:10px 0 10px 10%;">
                                        <span  style="font-weight: 500;padding:10px 0;">联系电话：{{return_row.return_tel}}</span>
                                    </div>
                                    <div style="padding:10px 0 10px 10%;">
                                        <span  style="font-weight: 500;">卖家收货地址：{{return_row.return_addr}}</span>
                                    </div>

                                </div>

                                <table class="table table-space">
                                    <thead>
                                        <tr>
                                            <th colspan="2" class="text-center"><?=__('退单详情')?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="2" class="text-strong"><?=__('退单信息')?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2"><?=__('买家')?>：<span v-text="return_row.buyer_user_name"></span></td>
                                        </tr>
                                        <tr>    
                                            <td><?=__('申请时间')?>：<span v-text="return_row.return_add_time"></span></td>
                                            <td><?=__('完成时间')?>：<span v-text="return_row.return_store_time"></span></td>
                                        </tr>
                                        
                                        <tr>    
                                            <td colspan="2"><?=__('退款说明')?>：<span v-text="return_row.return_buyer_message"></span></td>
                                           
                                        </tr>


                                    </tbody>

                                  



                                </table>

                                 <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center"><?=__('商品名称')?></th>
                                            <th class="text-center"><?=__('图片')?></th>
                                            <th class="text-center"><?=__('单价')?></th>
                                            <th class="text-center"><?=__('订单数量')?></th>
                                            <th class="text-center"><?=__('退单数量')?></th>
                                            <th class="text-center"><?=__('退单金额')?></th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr v-for="item in return_row.items">
                                            <td class="text-center" v-text="item.item_name"></td>
                                            <td class="text-center">
                                                <img :src="item.order_item_image" width="35" />
                                            </td>
                                            <td class="text-center" v-text="item.order_item_unit_price"></td>
                                            <td class="text-center" v-text="item.order_item_quantity"></td>
                                            
                                            <td class="text-center" v-text="item.return_item_num"></td>
                                            <td class="text-center" v-text="item.return_item_subtotal"></td>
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
<div class="modal fade" id="modal_refund_amount">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span
                            class="sr-only">Close</span></button>
                <h4 class="modal-title"><?=__('修改退款金额')?></h4>
            </div>
            <div class="modal-body">
                <form class="form-inline" role="form">
                    <div class="form-group">
                        <label class="form-label"><?=__('退款金额')?> :</label>
                        <input type="text" class="form-control" name="return_refund_amount" id="return_refund_amount" placeholder="<?=__('请输入退款金额')?>" >
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?=__('取消')?></button>
                <button type="button" class="btn btn-primary" id="J_confirmEditRefund"><?=__('确定修改')?></button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>
<script src="<?= $this->js('modules/seller/order/order_return_detail') ?>"></script> 


<script type="text/x-template" id="note_text">
    <div class="chat-group">
        <strong><?=__('退单审核后，需要修改/作废怎么办？')?></strong>
        <a><span class="user-status is-online"></span><em><?=__('在财务审核、出库审核、发货审核环节需要修改退单，相应审核人员可点击【退回】，并在备注中填写退回原因。可将退单退回给退单审核员修改/作废。；')?></em></a>
        <a><span class="user-status is-online"></span><em><?=__('退单在“待收货确认”状态下，不可修改/作废。')?></em></a>
        <a><span class="user-status is-online"></span><em><?=__('如有退单完成后，还需修改的需求，可开启“退单核准功能”。')?></em></a>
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