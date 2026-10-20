<?php if (!defined('ROOT_PATH')){exit('No Permission');} ?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-switch', true)?>">
<script type="text/javascript" src="<?= $this->js('plugins/formwizard/jquery.bootstrap.wizard', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('plugins/jquery-validate/jquery.validate', true) ?>"></script>
<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">


<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">

        <section class="content-header">
            <div class="row">
               <div class="col-sm-4">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javascript:;"><?=__('资金')?></a>
                      </li>
                      <li>
                          <a href="javascript:;"><?=__('提现管理')?></a>
                      </li>
                      <li>
                          <strong><?=__('提现设置')?></strong>
                      </li>
                  </ol>
              </div>
             
            </div>
             
          </section>

        <div class="row">
            <div class="col-md-12">
                <div class="panel" id="process">
                    <div class="panel-body">
                        <div id="manage-wrap">
                            <div class="manage-edit-box">
                                <div class="">
                                    <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                                        <input type="hidden" name="config_type[]" value="withdraw" />
                                        <div class="form-group">
                                            <div class="col-sm-2"></div>
                                            <label class="col-sm-2 control-label" for="withdraw_min_amount"  title="<?=__('提现最低金额')?>" data-toggle="tooltip"><?=__('提现最低金额')?></label>
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control" name="withdraw[withdraw_min_amount]" id="withdraw_min_amount" value="<?= Base_ConfigModel::getConfig('withdraw_min_amount') ?>"  placeholder="<?=__('提现最低金额')?>" autocomplete="off" />
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="col-sm-2"></div>
                                            <label class="col-sm-2 control-label" for="withdraw_weekday"  title="<?=__('佣金提现日期，填写\'1,2\'代表只有周一周二可以申请提现')?>" data-toggle="tooltip"><?=__('佣金提现日期')?></label>
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control" name="withdraw[withdraw_weekday]" id="withdraw_weekday" value="<?= Base_ConfigModel::getConfig('withdraw_weekday') ?>"  placeholder="<?=__('佣金提现日期，填写\'1,2\'代表只有周一周二可以申请提现')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                       
                                        <div class="form-group">
                                            <div class="col-sm-2"></div>
                                            <label class="col-sm-2 control-label" for="withdraw_fee_rate"  title="<?=__('提现佣金比例，请填写百分比符号%前面的数字')?>" data-toggle="tooltip"><?=__('提现佣金比例')?></label>
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control" name="withdraw[withdraw_fee_rate]" id="withdraw_fee_rate" value="<?= Base_ConfigModel::getConfig('withdraw_fee_rate') ?>"  placeholder="<?=__('提现佣金比例，请填写百分比符号%前面的数字')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="form-group">
                                            <div class="col-sm-4"></div>
                                            <div class="col-sm-4">
                                                <a type="submit" class="btn btn-primary btn-single btn-block" id="submit-btn">
                                    
                                                    <span><?=__('确认')?></span>
                                                </a>
                                            </div>
                                            
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
<script src="<?=$this->js('bootstrap-switch', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
