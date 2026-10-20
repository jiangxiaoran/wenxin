<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style>
        .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
            background-color: #F4F6FF !important;
            color: #000;
        }

        .third-item{
           margin-top: 5px;
        }
         .third-item .item-i{
            font-size: 9px;
        }

        
</style>
    <div class='page-container'>
     <div class='main-content'>
          <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <strong><?=__('订单管理')?></strong>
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
                    <div class='tab-content'>
                        <div class='tab-pane active'>
                              <form class='form-inline title-form' id="manage-form">
                                 
                                 <input type="hidden" name="act_order_state_id"  value=""  id="act_order_state_id">

                                <div class='row'>
                                    <div class='col-sm-12'>
                                        <div class='form-group'>
                                            <label class='form-label' name='<?=__('订单编号')?>' for='order_id'><?=__('订单编号')?>:</label>
                                            <input type='input' class='form-control input-text' name='order_id' id="order_id" placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='form-group '>
                                            <label class='form-label' for='order_state_id'><?=__('订单状态')?>:</label>
                                            <select class='selectpicker select-text' name="order_state_id" id="order_state_id">
                                                <option value='0' selected><?=__('全部状态')?></option>
                                                <option value='2010'><?=__('等待买家付款')?></option>
                                                <option value='2011'><?=__('待订单审核')?></option>
                                                <option value='2013'><?=__('待财务审核')?></option>
                                                <option value='2020'><?=__('等待卖家配货')?></option>
                                                <option value='2030'><?=__('等待卖家发货')?></option>
                                                <option value='2040'><?=__('等待买家确认收货')?></option>
                                                <option value='2060'><?=__('交易成功')?></option>
                                                <option value='2070'><?=__('交易关闭')?></option>
                                            </select>
                                        </div>


                                    </div>
                                </div>

                                <div class='row form-inline pt-10'>
                                    <div class='col-sm-12 '  >

                                        <div class='form-group'>
                                            <label class='form-label' for='buyer_user_name'><?=__('买家账号')?>:</label>
                                            <input type='email' class='form-control input-text' name='buyer_user_name' id="buyer_user_name" placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='store_name'><?=__('店铺名称')?>:</label>
                                            <input type='email' class='form-control input-text' name='store_name' id="store_name" placeholder='' autocomplete="off"  >
                                        </div>


                                        <div class='form-group form-group-xy'>
                                            <label class='form-label' ><?=__('时间筛选')?>:</label>
                                            <input type='email' class='form-control input-text' id="start_datetime" name='start_datetime' placeholder='' style="margin-right: 0" autocomplete="off"  >
                                            <span class="wavy-line">~</span>
                                            <input type='email' class='form-control input-text' id="end_datetime" name='end_datetime' placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='btn-group form-group-xy'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                            <!--<a class='btn btn-default btn-defined' id='btn-exportlist' ><?/*=__('导出')*/?></a>-->
                                        </div>

                                        <div class="pull-right" style="display:flex;align-items: center;justify-content: flex-end;">
                                            <div style="margin-right:50px;">订单总金额：<span id="order_total_amount">0.00</span></div>
                                            <div>退款总金额：<span id="order_refund_total_amount">0.00</span></div>
                                        </div>
                                      
                                    </div>
                                </div>

                              </form>
                        </div>


                        <div class='tab-pane active' style='display: block !important; overflow: scroll !important;  ' >
                            <table id='table' class="text-nowrap"></table>
                        </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
    </div>

<script src='<?=$this->js('bootstrap-select', true)?>'></script>


<script>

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
                var html_con = '<div class="operating" data-kind="' + row.kind_id + '" data-id="' + row.id + '"  data-order_id="'+row.order_id+'" >' +
                    '<a href="javascript:;"" class="btn-detail" data-toggle="tooltip" title="' + __('详情') + '" data-original-title="' + __('查看订单详情') + '">' + __('详情') + '</a>';
                if(row.order_state_id>=2040 && row.order_state_id < 2070)
                {
                    html_con += '<a href="javascript:;"" class="btn-wulu" data-toggle="tooltip" title="' + __('查看物流') + '" data-original-title="' + __('查看物流') + '">' + __('查看物流') + '</a>';
                }

                html_con +='</div>';
                return html_con;
            },
            selfLoadComplete: function() {

                //$('#order_total_amount').html(data.data.order_total_amount);

                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Base_Outer&met=orderCal&typ=json', $('#manage-form').serialize(), function (data)
                {
                    if (data.status == 200)
                    {
                        $('#order_total_amount').html(data.data.order_total_amount);
                        $('#order_refund_total_amount').html(data.data.order_refund_total_amount);
                    }
                    else
                    {

                    }
                });

                return true;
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
            initEvent: function() {
                var e = this.$grid,
                    t = this;
                $('#btn-search').click(function( e ){
                    e.preventDefault();
                    var form = $(this).parents('form');
                    var queryConditions = form.serializeJSON();
                    var param = {query:queryConditions};
                    console.log( param );
                    t.refreshGrid(param);
                    t.selfLoadComplete();
                });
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
                    var url = SYS.CONFIG.index_url + '?ctl=Base_Outer&met=channelOrderDetail&order_id=' + id+'&kind_id='+kind_id;

                    parent.tab.addTabItem({
                        tabid: 'Base_Outer-detail',
                        text : title,
                        url  : url
                    });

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
                        content: 'url:' + SYS.CONFIG.index_url + '?ctl=Base_Outer&met=orderDelivery&&order_id=' + order_id ,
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
                field: 'order_item_amount',
                title: __('订单金额(￥)'),
                align: 'center',
                visible:true
            },{
                field: 'order_state_id',
                title: __('订单状态'),
                align: 'center',
                visible:true,
                formatter: function(val, row, index) {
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
                field: 'operate',
                title: __('操作'),
                align: 'center',
                formatter:$handle.operFormatter,//按钮
                width: 100,
                sortable:false,
                order:'asc',
                visible:true
            }];


        $handle.init($grid, $form, 'order_id', 'Base_Outer', '');

        var $opt = {
            url: SYS.CONFIG.index_url + '?ctl=Base_Outer&met=getChannelOrderList&typ=json',
            // queryParams:{
            //     // kind_id:1202
            // },
            pageSize:10,
            fixedColumns: true,
            fixedNumber: 1 //固定列数
        };



        if ($grid.length > 0) {
            $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent().selfLoadComplete();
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
    
</script>
<script>
  $('body').on('click','#btn-exportlist',function () {
      var order_id      = $('#order_id').val();
    var order_state_id   = $('#order_state_id').val();
    var buyer_user_name = $('#buyer_user_name').val();
     var store_name = $('#store_name').val();
    var start_datetime   = $('#start_datetime').val();
    var end_datetime   = $('#end_datetime').val();
      window.open(SYS.CONFIG.index_url+'?mdu=&ctl=Base_Outer&met=export&typ=e&export=1&order_state_id='+order_state_id+'&buyer_user_name='+buyer_user_name+'&store_name='+store_name+'&start_datetime='+start_datetime+'&end_datetime='+end_datetime+'&order_id='+order_id);
  });
</script>

