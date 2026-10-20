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
                        <a href="javascript:;"><?=__('动态管理')?></a>
                    </li>
                    <li>
                        <strong><?=__('动态列表')?></strong>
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
                                          <label class='form-label' name='<?=__('动态标题')?>' for='moments_id'><?=__('动态标题')?>:</label>
                                          <input type='input' class='form-control input-text' name='moments_title' placeholder=''>
                                      </div>
                                      
                                      <div class='form-group'>
                                          <label class='form-label' ><?=__('时间筛选')?>:</label>
                                          <input type='text' class='form-control input-text' id="moments_datetime_start" name='moments_datetime_start' placeholder='' style="margin-right: 0">
                                          <span class="wavy-line">~</span>
                                          <input type='text' class='form-control input-text' id="moments_datetime_end" name='moments_datetime_end' placeholder=''>
                                      </div>
                                      <div class='btn-group'>
                                          <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                          <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                      </div>

                                  </div>
                              </div>
                            </form>
                      </div>
                      <div class='tab-pane active' style='display: block !important;'>
                          <table id='table' class="text-nowrap"></table>
                      </div>
                      <div class="tab-pane active" style="display: block !important;">
                          <table id="table" class="text-nowrap">
                              <div id="outerdiv" style="position:fixed;top:0;left:0;background:rgba(0,0,0,0.7);z-index:2;width:100%;height:100%;display:none;">
                                  <div id="innerdiv" style="position:absolute;"><img id="bigimg" style="border:5px solid #fff;" src="" /></div>
                              </div>
                          </table>
                      </div>
                  </div>
              </div>
            </div>
        </div>
  </div>
  </div>

<script src='<?=$this->js('bootstrap-editable',true)?>'></script>
<script src="<?=$this->js('controllers/moments/base')?>"></script>
