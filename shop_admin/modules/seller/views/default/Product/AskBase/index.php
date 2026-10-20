<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<div class='page-container'>
     <div class='main-content'>
          <section class='content-header'>
            <div class='row'>
               <div class='col-sm-4'>
                 
                  <ol class='breadcrumb'>
                      <li>
                          <a href='javascript:;'>售后</a>
                      </li>
                      <li>
                          <strong>咨询管理</strong>
                      </li>
                  </ol>
              </div>
              <div class='col-sm-8'>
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
                                            <label class='form-label' for='product_name'>商品名称:</label>
                                            <input type='input' class='form-control input-text' name='product_name'  id='product_name' placeholder=''>
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='user_nickname'>咨询人:</label>
                                            <input type='input' class='form-control input-text' name='user_nickname' id='user_nickname' placeholder=''>
                                        </div>
                                          <div class='form-group'>
                                            <label class='form-label' for='product_id'>产品ID:</label>
                                            <input type='input' class='form-control input-text' name='product_id' id='product_id' placeholder=''>
                                        </div>
                                      
                                    </div>
                                </div>


                                <div class='row pt-10'>
                                    <div class='col-sm-12'>

                                        <div class="form-group">
                                            <label class='form-label' for='ask_question'>咨询内容:</label>
                                            <input type='input' class='form-control input-text'name='ask_question' id='ask_question' placeholder=''>
                                        </div>

                                        <div class='form-group'>
                                            <label class='form-label' for='ask_time'>咨询时间:</label>
                                            <input type='input' class='form-control input-text' name="start_datetime" id='start_datetime' placeholder='' style="margin-right: 0">
                                            <span class="wavy-line">~</span>
                                            <input type='input' class='form-control input-text' name="end_datetime" id='end_datetime' placeholder=''>
                                        </div>


                                        <div class='btn-group form-group-xy'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-refresh' ><?=__('刷新')?></a>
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



 <script src="<?=$this->js('modules/seller/product/product_ask_base')?>"></script>

