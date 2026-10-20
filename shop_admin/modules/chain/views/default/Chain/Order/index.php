<?php if (!defined('ROOT_PATH')) {
    exit('No Permission');
} ?>

<div class="page-container">
    <div class="main-content">
        <section class="content-header">
          <div class="row">
            <div class="col-sm-4">
              <ol class="breadcrumb">
                  <li>
                      <a href="index.html"><?=__('门店订单')?></a>
                  </li>
                  <li>
                      <strong><?=__('订单列表')?></strong>
                  </li>
              </ol>
            </div>
          </div>
        </section>
        <div class='content-wrap'>
              <div class='panel panel-default panel-intro' style="padding-top: 10px">
                    <div class='panel-body pt-0'>
                        <div class='tab-content'>
                              <div class='tab-pane active' style='display: block !important;'>

                                    <form class="form-inline title-form mt-0">
                                      <div class="row">
                                           <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class='form-label' for='order_state_id'>订单状态:</label>
                                                    <select name="order_state_id" id="grid-search-form" class="input_txt form-inline title-form form-control select2" style="width:150px;">
                                                        <option value="0" selected ><?=__('全部状态')?></option>
                                                        <option value="2010"><?=__('等待买家付款')?></option>
                                                    <!--     <option value="2011"><?=__('待订单审核')?></option>
                                                        <option value="2013"><?=__('待财务审核')?></option> -->
                                                        <option value="2020"><?=__('等待卖家配货')?></option>
                                                        <option value="2030" ><?=__('等待卖家发货')?></option>
                                                        <option value="2040"><?=__('等待买家确认收货')?></option>
                                                        <!-- <option value="2050"><?=__('买家已签收')?></option> -->
                                                        <option value="2060"><?=__('交易成功')?></option>
                                                        <option value="2070"><?=__('交易关闭')?></option>
                                                    </select>
                                                </div>
                                         <div class='form-group'>
                                    <label class='form-label' for='buyer_user_name'>订单编号:</label>
                                         <input type="text" id="order_id" name="order_id" class="ui-input form-control ui-input-ph" placeholder="<?=__('请输入订单编号')?>" autocomplete="off" >
                                </div>
                                          
<!-- 
                                                <div class="form-group">
                                                    <select class="input_txt form-inline title-form form-control select2" style="width: 120px;" id="buyer_user_id" name="buyer_user_id" placeholder="<?=__('请输入买家用户昵称')?>">
                                                    </select>
                                                </div> -->
                                                <div class='form-group form-group-xy'>
                                    <label class='form-label'>订单日期:</label>
                                    <input type="text" id="order_date" name="order_date" class="ui-input form-control ui-input-ph datepicker" data-format="Y-m-d" data-timepicker="false" placeholder="<?=__('请选择订单日期')?>" autocomplete="off">
                                             </div>
                                                <a class="btn btn-default btn-single" data-color="blue" data-style="slide-left" id="search"><i class="fa fa-search" aria-hidden="true"></i> <?=__('查询')?></a>

                                                <div class="btn-group  pull-right">
                                                    <button type="button" class="btn btn-default" id="btn-pickup"><i class="fa fa-barcode" aria-hidden="true"></i> <?= __('提货核销') ?></button>
                                                    <!-- <button type="button" class="btn btn-default" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?= __('新增') ?></button> -->
                                                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?= __('刷新') ?></a>
                                                   <!--  <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a> -->
                                                </div>
                                            </div>
                                      </div>

                                    </form>

                                    
                                    <table id='table' class="text-nowrap"></table>
                                
                              </div>
                        </div>
                    </div>
              </div>
        </div>
    </div>
</div>


<script src="<?= $this->js('modules/chain/chain_order') ?>"></script>