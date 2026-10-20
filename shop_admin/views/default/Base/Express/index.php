<?php if (!defined('ROOT_PATH')) exit('No Permission');?>


<div class='page-container'>
     <div class='main-content'>
          <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('设置')?></a>
                      </li>
                      <li>
                          <strong><?=__('快递公司')?></strong>
                      </li>
                      <li>
                          <strong><?=__('快递公司')?></strong>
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
                                              <div class="form-group">
                                                  <label class="form-label" for="express_name"><?=__('快递公司')?>:</label>
                                                  <input type="email" class="form-control input-text" name="express_name" placeholder="" autocomplete="off" >
                                              </div>

                                             
                                              <div class="btn-group">
                                                  <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>

                                              </div>
                                              <div class="btn-group pull-right">
                                                  <div class="toolbar">
                                                    <button type="button" class="btn btn-default" id="btn-init"><i class="fa fa-cloud-download" aria-hidden="true"></i> <?=__('初始化数据')?></button>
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



<script src="<?=$this->js('/controllers/base/base_express')?>"></script>


