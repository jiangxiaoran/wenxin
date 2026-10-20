<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('会员')?></a>
                      </li>
                       <li>
                          <strong><?=__('会员分类')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                      <a class="btn btn-default btn-primary btn-defined" id="btn-add"><?=__('新增')?></a>
                      <a class="btn btn-default btn-primary btn-defined" id="btn-message"><?=__('批量发消息')?></a>
                      <a class="btn btn-default btn-primary btn-defined" id="btn-coupon"><?=__('批量发优惠券')?></a>
                     
                  </div>
              </div>
            </div>
             
          </section>
          

          <div class="content-wrap">
              <div class="panel panel-default panel-intro">
                
                <div class="panel-body pt-0">
                    <div class="tab-content">
                         
                          <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                          </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
    </div>
<script src="<?=$this->js('controllers/user/user_class')?>"></script>


