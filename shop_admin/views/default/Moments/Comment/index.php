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
                        <strong><?=__('动态评论')?></strong>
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
                                          <label class='form-label' name='<?=__('评论标题')?>' for='comment_content'><?=__('评论内容')?>:</label>
                                          <input type='input' class='form-control input-text' name='comment_content' placeholder=''>
                                      </div>
                                      
                                      <div class='form-group'>
                                          <label class='form-label' ><?=__('时间筛选')?>:</label>
                                          <input type='text' class='form-control input-text' id="comment_time_start" name='comment_time_start' placeholder='' style="margin-right: 0">
                                          <span class="wavy-line">~</span>
                                          <input type='text' class='form-control input-text' id="comment_time_end" name='comment_time_end' placeholder=''>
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
                  </div>
              </div>
            </div>
        </div>
  </div>
  </div>
<script src="<?=$this->js('controllers/moments/comment')?>"></script>
