<?php if (!defined('ROOT_PATH')) {exit('No Permission');} ?>

<style>
    .form-section .wrapper div
    {
        padding-right: 0px;
    }
</style>

<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('交易')?></a>
                      </li>
                       <li>
                          <a href='javascript:;'><?=__('申报详情')?></a>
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
                    <div class="tab-content col-xs-12" style="padding: 0">
                    <div class="tab-pane active" id="tab-detail">

                        <div class="btn-group  pull-right">
                            <button type="button" class="btn btn-default" id="btn-print"><i class="fa fa-print"></i>&nbsp; <?=__('打印')?></button>
                            <button type="button" class="btn btn-default" id="btn-export"><i class="fa fa-file-excel-o"></i>&nbsp; <?=__('导出')?></button> 
                            <a class="btn btn-default btn-single" data-toggle="chat"><i class="fa-question"></i></a>
                        </div>

                        <div class="panel panel-default mb0">
                            <div class="panel-heading">
                                <div class="panel-title"><?=__('信息')?>
                                </div>
                            </div>
                            <div class="panel-body">
                                &nbsp;<?=__('联系人：')?><span v-text="declare.user_name"></span><i></i>
                                &nbsp;&nbsp;<?=__('联系电话：')?><span v-text="declare.phone"></span><i></i>
                                <?=__('预下单时间')?> ：<span v-text="declare.expected_date"></span>&nbsp;&nbsp;
                                <?=__('省市区')?> ：<span v-text="declare.address_info"></span>&nbsp;&nbsp;
                                <?=__('收货地址')?> : <span v-text="declare.address"></span>
                            </div>
                        </div>
                        
                        
                        
                        <div class="panel panel-default mb0">
                            <div class="panel-body pt0">

                                <?=__('申报状态：')?><span v-text="declare.status_name"></span><i></i>
                                <?=__('订单号：')?><span v-text="declare.id"></span><i></i>
                                &nbsp;

                                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal config-form" action="<?=$this->registry('url')?>?mdu=seller&ctl=Store_Base&met=edit&typ=json"  data-validator-option="{stopOnError:false, timely:false}">

                                    <div class="form-group">
                                        <div class="col-sm-12 text-inline">
                                        </div>
                                    </div>

                                    <div class="form-group col-sm-12 J_grid_box">
                                        <div class="wrapper" style="">
                                            <div class="grid-wrap grid-wrap-order-detail" style="">
                                                <table id="table"></table>
                                            </div>
                                        </div>
                                    </div>




                                </form>
                            </div>
                        </div>

                       
                       
                    </div>
                    
                </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>
<script src="<?=$this->js('controllers/order/order_declare_detail')?>"></script>
