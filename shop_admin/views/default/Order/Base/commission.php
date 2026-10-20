<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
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
                          <strong><?=__('佣金管理')?></strong>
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
                                            <label class='form-label' name='<?=__('订单编号')?>' for='order_id'><?=__('订单编号')?>:</label>
                                            <input type='input' class='form-control input-text' name='order_id' placeholder=''>
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='store_name'><?=__('店铺名称')?>:</label>
                                            <input type='email' class='form-control input-text' name='store_name' placeholder=''>
                                        </div>

                                        <div class='btn-group form-group-xy'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                            
                                        </div>

                                    </div>
                                </div>
                              </form>
                        </div>


                        <div class='tab-pane active'>
                            <table id='table' class="text-nowrap"></table>
                        </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
    </div>

<script src='<?=$this->js('controllers/order/order_commission')?>'></script>

