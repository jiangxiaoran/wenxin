
<?php if (!defined('ROOT_PATH')) exit('No Permission');?>


<div class='page-container'>
     <div class='main-content'>
          <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('社交')?></a>
                      </li>
                      <li>
                          <strong><?=__('发现管理')?></strong>
                      </li>
                      <li>
                          <strong><?=__('敏感词')?></strong>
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
              <div class='panel panel-default panel-intro' style="padding-top: 10px">
                    <div class='panel-body pt-0'>
                        <div class='tab-content'>
                              <div class='tab-pane active' style='display: block !important;'>

                                    <form class="form-inline title-form mt-0">
                                      <div class="row">
                                          <div class="col-sm-12">
                                              <div class="btn-group pull-right">
                                                  <div class="toolbar">
                                                   
                                                    <button type="button" class="btn btn-default" id="btn-add" data-w="500" data-h="400"><i class="fa fa-plus-circle" aria-hidden="true" data-w="500" data-h="400"></i> <?=__('新增')?></button>
                                                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></a>
                                                    <a class="btn btn-default btn-single hide" data-toggle="chat"><i class="fa-question"></i></a>
                                                </div>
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



<script src="<?=$this->js('/controllers/base/base_filter_keyword')?>"></script>


