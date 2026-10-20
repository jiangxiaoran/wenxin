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
                          <a href='javascript:;'><?=__('交易')?></a>
                      </li>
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
                                            <a class='btn btn-defined  btn-primary' id= 'btn-exportlist' ><?=__('导出')?></a>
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


<script src="<?=$this->js('controllers/order/order_return')?>"></script>

<script>
  $('body').on('click','#btn-exportlist',function () {
      var order_id      = $('#order_id').val();
      var return_id   = $('#return_id').val();
      var return_state_id   = $('#return_state_id').val();
      var start_datetime   = $('#start_datetime').val();
      var end_datetime   = $('#end_datetime').val();
      window.open(SYS.CONFIG.index_url+'?mdu=&ctl=Order_Return&met=push&export=1&order_id='+order_id+'&return_id='+return_id+'&return_state_id='+return_state_id+'&start_datetime='+start_datetime+'&end_datetime='+end_datetime);
  });
</script>