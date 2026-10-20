<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<div class='page-container'>
     <div class='main-content'>
          <section class='content-header'>
            <div class='row'>
               <div class='col-sm-8'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'><?=__('运营')?></a>
                      </li>
                      <li>
                          <strong><?=__('粉丝订单')?></strong>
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
                          <div class='tab-pane active' style='display: block !important;'>
                              <form class='form-inline title-form'>
                                  <div class='form-group'>
                                      <label class='form-label' name='<?=__('用户名')?>' for='user_nickname'><?=__('用户名')?>:</label>
                                      <input type='input' class='form-control input-text' name='user_nickname' id="user_nickname" placeholder='' autocomplete="off"  >
                                  </div>

                                  <div class='form-group'>
                                    <label class='form-label' name='<?=__('订单编号')?>' for='order_id'><?=__('订单编号')?>:</label>
                                    <input type='input' class='form-control input-text' name='order_id' id="order_id" placeholder='' autocomplete="off"  >
                                  </div>

                                  <div class='btn-group'>
                                     <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                     <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                     <a class='btn btn-default btn-defined' id='btn-import' ><?=__('导出')?></a>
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
<script src="<?=$this->js('controllers/distribution/user_order')?>"></script>

