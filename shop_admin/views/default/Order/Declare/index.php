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
                          <a href='javascript:;'><?=__('交易')?></a>
                      </li>
                      <li>
                          <strong><?=__('商品申报')?></strong>
                      </li>
                  </ol>
              </div>
              <div class='col-sm-4'>
                    <div class='title-action pull-right'>
<!--                        <a  href="javascript:;" class="btn btn-default"  data-toggle="tooltip" >--><?//=__('商品申报')?><!-- </a>-->
<!--                        <a id="btn-add" href="javascript:;" class="btn btn-default" data-w="800" data-h="500">--><?//=__('商品申报')?><!-- </a>-->
                        <a id="addProduct" href="javascript:;" class="btn btn-default" data-w="800" data-h="500"><?=__('商品申报')?> </a>
                        <a id="btn-refresh" href="javascript:;" class="btn btn-default"><?=__('刷新')?></a>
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
                                 
                                 <input type="hidden" name="act_order_state_id"  value=""  id="act_order_state_id">

                                <div class='row'>
                                    <div class='col-sm-12'>


<!--                                        <div class='form-group '>-->
<!--                                            <label class='form-label' for='order_state_id'>--><?//=__('订单状态')?><!--:</label>-->
<!--                                            <select class='selectpicker select-text'  name="order_state_id" id="order_state_id">-->
<!--                                                <option value='0' selected>--><?//=__('全部状态')?><!--</option>-->
<!--                                                <option value='2010'>--><?//=__('等待买家付款')?><!--</option>-->
<!--                                                <option value='2011'>--><?//=__('待订单审核')?><!--</option>-->
<!--                                                <option value='2013'>--><?//=__('待财务审核')?><!--</option>-->
<!--                                                <option value='2020'>--><?//=__('等待卖家配货')?><!--</option>-->
<!--                                                <option value='2030'>--><?//=__('等待卖家发货')?><!--</option>-->
<!--                                                <option value='2040'>--><?//=__('等待买家确认收货')?><!--</option>-->
<!--                                                <option value='2060'>--><?//=__('交易成功')?><!--</option>-->
<!--                                                <option value='2070'>--><?//=__('交易关闭')?><!--</option>-->
<!--                                            </select>-->
<!--                                        </div>-->
<!--                                        -->
                                        

                                    </div>
                                </div>

                                <div class='row form-inline pt-10'>
<!--                                    <div class='col-sm-12 '  >-->
<!---->
<!--                                        <div class='form-group'>-->
<!--                                            <label class='form-label' for='buyer_user_name'>--><?//=__('买家账号')?><!--:</label>-->
<!--                                            <input type='email' class='form-control input-text' name='buyer_user_name' id="buyer_user_name" placeholder='' autocomplete="off"  >-->
<!--                                        </div>-->
<!---->
<!--                                        <div class='form-group'>-->
<!--                                            <label class='form-label' for='store_name'>--><?//=__('店铺名称')?><!--:</label>-->
<!--                                            <input type='email' class='form-control input-text' name='store_name' id="store_name" placeholder='' autocomplete="off"  >-->
<!--                                        </div>-->
<!---->
<!---->
<!--                                        <div class='form-group form-group-xy'>-->
<!--                                            <label class='form-label' >--><?//=__('时间筛选')?><!--:</label>-->
<!--                                            <input type='email' class='form-control input-text' id="start_datetime" name='start_datetime' placeholder='' style="margin-right: 0" autocomplete="off"  >-->
<!--                                            <span class="wavy-line">~</span>-->
<!--                                            <input type='email' class='form-control input-text' id="end_datetime" name='end_datetime' placeholder='' autocomplete="off"  >-->
<!--                                        </div>-->
<!---->
<!--                                        <div class='btn-group form-group-xy'>-->
<!--                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'>--><?//=__('查询')?><!--</a>-->
<!--                                            <a class='btn btn-default btn-defined' id='btn-reset' >--><?//=__('重置')?><!--</a>-->
<!--                                            <a class='btn btn-default btn-defined' id='btn-exportlist' >--><?//=__('导出')?><!--</a>-->
<!--                                        </div>-->
<!--                                      -->
<!--                                    </div>-->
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


<script src='<?=$this->js('controllers/order/order_declare')?>'></script>


