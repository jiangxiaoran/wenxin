<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style>
        .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
            background-color: #F4F6FF !important;
            color: #000;
        }

/*       #table tr td{
              text-align: center;
    white-space: normal;
    word-wrap: break-word;
    word-break: break-all;
        }*/
        #btn-refresh{ margin-right: 20px;}
</style>
<div class='page-container'>
     <div class='main-content'>
        <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                  <ol class='breadcrumb'>
                      <li>
                          <strong><?=__('售后订单')?></strong>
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
                              <form class='form-inline title-form'>

                                <div class='row'>
                                    <div class='col-sm-12'>
                                        <div class='form-group'>
                                            <label class='form-label' for='order_id'><?=__('订单号')?>:</label>
                                            <input type='input' class='form-control input-text' name='order_id' placeholder='' autocomplete="off"   >
                                        </div>

                                         <div class='form-group'>
                                            <label class='form-label' for='return_id'><?=__('退单号')?>:</label>
                                            <input type='input' class='form-control input-text' name='return_id' placeholder='' autocomplete="off"  >
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='return_state_id'><?=__('服务状态')?>:</label>
                        
                                            <select name="return_state_id" class='selectpicker select-text'>
                                                <option value="0" selected><?=__('全部状态')?></option>
                                                <option value="3100"><?=__('提交退单')?></option>
                                                <option value="3105"><?=__('退单审核')?></option>
                                                <option value="3110"><?=__('收货确认')?></option>
                                                <option value="3115"><?=__('退款确认')?></option>
                                                <option value="3120"><?=__('收款确认')?></option>
                                                <option value="3125"><?=__('完成')?></option>
                                                <option value="3130"><?=__('已拒绝退款')?></option>
                                                <option value="3135"><?=__('已取消')?></option>
                                            </select>

                                        </div>
                                        
                                    </div>
                                </div>


                                <div class='row pt-10'>
                                    <div class='col-sm-12'>
                                        <!--
                                         <div class='form-group'>
                                            <label class='form-label' for='buyer_user_name'>客户用户名:</label>
                                            <input type='input' class='form-control input-text' name='buyer_user_name' placeholder='' autocomplete="off"  >
                                        </div>

                                         <div class='form-group'>
                                            <label class='form-label' for='store_name'>店铺名称:</label>
                                            <input type='input' class='form-control input-text' name='store_name' placeholder='' autocomplete="off"  >
                                        </div>
                                        -->

                                        <div class='form-group form-group-xy'>
                                            <label class='form-label' ><?=__('时间筛选')?>:</label>
                                            <input type='email' class='form-control input-text' id="start_datetime" name='start_datetime' placeholder='' style="margin-right: 0">
                                            <span class="wavy-line">~</span>
                                            <input type='email' class='form-control input-text' id="end_datetime" name='end_datetime' placeholder=''>
                                        </div>


                                        <div class='btn-group form-group-xy'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                            <a id='btn-refresh' href='javascript:;' class='btn btn-default'><?=__('刷新')?></a>
                                           <!-- <a class='btn btn-defined  btn-primary' id= 'btn-exportlist' ><?php /*=__('导出')*/?></a>-->
                                        </div>
                                      
                                    </div>
                                </div>


                              </form>
                          </div>


                          <div class='tab-pane active' style='display: block !important;'>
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
        var $grid = $("#table");
        var $form = $("#manage-form");
        var $handle = $.extend(handle, {


            //操作项格式化，适用于有“修改、删除”操作的表格
            operFormatter : function (val, row, index)
            {
                var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-detail" data-toggle="tooltip" title="详情" data-original-title="详情">详情</a></div>';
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
                    var title = __('退单详情');
                    url =  SYS.CONFIG.index_url + '?ctl=Base_Outer&met=channelReturnDetail&return_id=' + id;


                    parent.tab.addTabItem({
                        tabid: 'Base_Outer-detail',
                        text:title,
                        url: url
                    });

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

                this.initState();

                return this;
            }
        });

        {
            var $col_model = [{
                field: "order_id",
                title: __("订单号"),
                classes: "",
                align: "center",
                visible: true
            },{
                field: "return_id",
                title: __("退单号"),
                classes: "",
                align: "center",
                visible: true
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
            },{
                field: "return_refund_amount",
                title: __("退款金额"),
                classes: "",
                align: "center",
                visible: true,
                formatter: function (val, row, index) {
                    return formatMoney(val);
                }
            },{
                field: "buyer_user_nickname",
                title: __("客户名称"),
                classes: "",
                align: "center",
                visible: true
            }, {
                field: "return_add_time",
                title: __("申请时间"),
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
                field: "return_items",
                title: __("退货商品"),
                classes: "",
                align: "center",
                formatter: function(val, row, index) {
                    if(row.items)
                    {
                        return row.items.item_name
                    }
                    console.log(row.items);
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
            },  {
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
                        return  val ;
                    }
                }
            },{
                field: "operate",
                title: __("操作"),
                width: 80,
                align: "center",
                visible: true,
                formatter: $handle.operFormatter
            }];
        }

        $handle.init($grid, $form, 'return_id', 'Base_Outer', '');

        var $opt = {
            url: SYS.CONFIG.index_url + '?ctl=Base_Outer&met=getReturnList&typ=json',
            autowidth: true,
            shrinkToFit: false,
            forceFit: false,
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
</script>

<script>
  $('body').on('click','#btn-exportlist',function () {
      var order_id      = $('#order_id').val();
      var return_id   = $('#return_id').val();
      var return_state_id   = $('#return_state_id').val();
      var start_datetime   = $('#start_datetime').val();
      var end_datetime   = $('#end_datetime').val();
      window.open(SYS.CONFIG.index_url+'?mdu=&ctl=Base_Outer&met=push&export=1&order_id='+order_id+'&return_id='+return_id+'&return_state_id='+return_state_id+'&start_datetime='+start_datetime+'&end_datetime='+end_datetime);
  });
</script>