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

<script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>
<script>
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

                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Base_Outer&met=returnDetail&typ=json', {return_id:$.getUrlParam('return_id')}, function (res)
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


</script>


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