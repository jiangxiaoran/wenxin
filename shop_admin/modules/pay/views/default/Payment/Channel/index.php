<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

    <div class="page-container">
        <div class="main-content">
              <section class="content-header">
                <div class="row">
                   <div class="col-sm-4">
                     
                      <ol class="breadcrumb">
                          <li>
                              <a href="index.html"><?=__('资金')?></a>
                          </li>
                          <li>
                              <strong><?=__('支付渠道')?></strong>
                          </li>
                      </ol>
                  </div>
                    <div class="col-sm-8">
                        <div class="title-action pull-right">
                               
                          </div>
                      </div>
                </div>
                 
              </section>
              
              <div class="content-wrap">
                  <div class="panel panel-default panel-intro">
                    <div class="panel-body">
                        <div class="tab-content">
                              <div class="tab-pane active" style="display: block !important;">
                                <table id="table"></table>
                              </div>
                        </div>

                    </div>


                  </div>
              </div>
    
          
        </div>
    </div>



<script type="text/javascript" src="<?=$this->js('modules/pay/payment/payment_channel')?>" charset="utf-8"></script>
