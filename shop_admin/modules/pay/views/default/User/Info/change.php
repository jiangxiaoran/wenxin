<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('资金')?></a>
                      </li>
                      <li>
                          <strong><?=__('用户余额变更记录')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-8">
                  <div class="title-action pull-right">
                      
                  </div>
              </div>
            </div>
             
          </section>
          
          <div class="content-wrap">
              <div class="panel panel-default panel-intro pt-0">
                
                <div class="panel-body">
                    <div class="tab-content">
                          <div class="tab-pane active">
                              <form class="form-inline title-form">
                                <div class="row mt-10">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label class="form-label" for="user_id"><?=__('用户ID')?>:</label>
                                            <input type="text" class="form-control input-text" name="user_id" placeholder="" autocomplete="off" >
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label" for="user_account"><?=__('用户账号')?>:</label>
                                            <input type="text" class="form-control input-text" name="user_account" placeholder="" autocomplete="off" >
                                        </div>

                                        <div class="btn-group">
                                            <a class="btn btn-default btn-primary btn-defined" id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" id="btn-refresh" ><?=__('刷新')?></a>
                                        </div>
                                      
                                    </div>
                                </div>

                              </form>
                          </div>


                          <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-nowrap"></table>
                          </div>
                    </div>

                </div>


              </div>
          </div>
      
    </div>
</div>
<script type="text/javascript">
    var money_recharge_enable = <?=Base_ConfigModel::getConfig('money_recharge_enable');?>
</script>


<script src="<?=$this->js('modules/pay/user_change')?>"></script>


