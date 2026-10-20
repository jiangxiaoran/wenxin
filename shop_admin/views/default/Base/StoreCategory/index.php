<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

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
                          <strong><?=__('店铺分类')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                      <a href="javascript:;" id="btn-add" class="btn btn-primary" data-w="500" data-h="300"><?=__('新增')?></a>
                        <a href="javascript:;" id="btn-refresh" class="btn btn-default"><?=__('刷新')?></a>
                  </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
              <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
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



<script src="<?=$this->js('controllers/base/base_store_category')?>"></script>
