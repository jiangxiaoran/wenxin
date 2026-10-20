<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<style type="text/css">
    .show-orders,
    .show-referrals {
      cursor: pointer;
    }

</style>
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
                          <strong><?=__('我的粉丝')?></strong>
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

                                <div class='row' style='margin-top: 10px;'>
                                    <div class='col-sm-12'>

                                        <div class='form-group'>
                                            <label class='form-label' for='user_id'><?=__('用户id')?>:</label>

                                            <input type='email' class='form-control input-text' name="user_id" id='user_id' placeholder='' autocomplete="off"  >

                                        </div>

                                        <div class='btn-group'>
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

<script src='<?=$this->js('bootstrap-select', true)?>'></script>


<script src="<?=$this->js('controllers/distribution/user')?>"></script>
