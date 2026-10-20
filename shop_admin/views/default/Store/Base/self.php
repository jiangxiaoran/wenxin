<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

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
                          <strong><?=__('自营店管理')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-4">
                  <div class="title-action pull-right">
                  <a id="btn-add" data-w="700" data-h="400" href="javascript:;" class="btn btn-primary"><?=__('新增')?></a>
                    <a id="btn-refresh" href="javascript:;" class="btn btn-default"><?=__('刷新')?></a>
                  </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
                <div class="panel panel-default panel-intro">

                    <div class="panel-body pt-5">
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

<script type="text/javascript">
    var position = 'store_index';
</script>

<script src="<?=$this->js('controllers/store/store_self')?>"></script> 


