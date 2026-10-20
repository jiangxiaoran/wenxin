<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<style>

.content-header {
    background: #ffffff;
    margin-bottom: 10px;
    padding: 8px 10px;
}
.content-header .breadcrumb {
    font-size: 16px;
    margin-bottom: 0px;
}
.content-header .breadcrumb strong {
    color: #5264B3;
}
</style>
<div class="page-container">
    <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('店铺')?></a>
                      </li>
                      <li>
                          <a href="javascript:;"><?=__('店铺入驻')?></a>
                      </li>
                      <li>
                          <strong><?=__('入驻协议')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                      <a href="javascript:;" id="btn-add" class="btn btn-primary" data-toggle="<?=__('新增')?>" data-w="700"><?=__('新增')?></a>
                      <a href="javascript:;" id="btn-refresh" class="btn btn-default"><?=__('刷新')?></a>
                  </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
              <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
                    <div class="tab-content">
                          <div class="tab-pane active">
                            <table id="table" class="text-nowrap"></table>
                          </div>
                    </div>

                </div>
              </div>
          </div>
    </div>
</div>



<script src="<?=$this->js('controllers/store/store_help')?>"></script>

