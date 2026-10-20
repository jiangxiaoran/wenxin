<?php if (!defined('ROOT_PATH')){exit('No Permission');} ?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-switch', true)?>">
<script type="text/javascript" src="<?= $this->js('plugins/formwizard/jquery.bootstrap.wizard', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('plugins/jquery-validate/jquery.validate', true) ?>"></script>
<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<style>
    .box-main{
        padding: 0px !important;
    }
</style>

<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('运营')?></a>
                        </li>
                        <li>
                            <strong><?=__('设置')?></strong>
                        </li>
                    </ol>
                </div>

                <div class="col-sm-8">
                    <div class="title-action pull-right">
                    </div>
                </div>
            </div>
        </section>



        <div class="row">
            <div class="col-md-6">
                <div class="panel" id="process">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?=__('平台推广设置')?></h3>
                        <p class="panel-options"></p>
                    </div>
                    <div class="panel-body">
                        <div id="manage-wrap">
                            <div class="manage-edit-box">
                                <div class="box-main">
                                    <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                                        <input type="hidden" name="config_type[]" value="distribution" />
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_withdraw_min_amount"  title="<?=__('提现最低金额')?>" data-toggle="tooltip"><?=__('提现最低金额')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="distribution[plantform_fx_withdraw_min_amount]" id="plantform_fx_withdraw_min_amount" value="<?= Base_ConfigModel::getConfig('plantform_fx_withdraw_min_amount') ?>"  placeholder="<?=__('提现最低金额')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_auto_withdraw"  title="<?=__('佣金提现审核')?>" data-toggle="tooltip"><?=__('佣金提现审核')?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="plantform_fx_auto_withdraw" name="distribution[plantform_fx_auto_withdraw]" type="checkbox" value="1" <?php if(Base_ConfigModel::getConfig('plantform_fx_auto_withdraw') == 1){?> checked="checked"  <?php }?> data-on-text="<?=__('开启')?>" data-off-text="<?=__('关闭')?>">
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        <div class="form-group  hide">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_directseller_customer_exptime"  title="<?=__('销售员带来的客户（成为店铺的消费者开始计算时间）超过一定期限后，则不再享受分佣。 消费者在店铺消费第一单时间后，在某个期限内消费才可以产生佣金')?>" data-toggle="tooltip"><?=__('客户关系期限')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="distribution[plantform_fx_directseller_customer_exptime]" id="plantform_fx_directseller_customer_exptime" value="<?= Base_ConfigModel::getConfig('plantform_fx_directseller_customer_exptime') ?>"  placeholder="<?=__('客户关系 期限， 销售员带来的客户（成为店铺的消费者开始计算时间）超过一定期限后，则不再享受分佣。 消费者在店铺消费第一单时间后，在某个期限内消费才可以产生佣金。 ')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator  hide"></div>

                                        <div class="form-group  hide">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_directseller_exptime_type"  title="<?=__('永久：建立客户关系,客户以后在店铺的购买都分佣；短期：只根据链接购买获取佣金， 且一定期限后，链接失效。 不需要建立客户关系')?>" data-toggle="tooltip"><?=__('客户有效期')?></label>
                                            <div class="col-sm-9 radio-inline">
                                                <label title="<?=__('永久，建立客户关系,客户以后在店铺的购买都分佣')?>" for="plantform_fx_directseller_exptime_type_1">
                                                    <input class="cbr cbr-success form-control" id="plantform_fx_directseller_exptime_type_1" name="distribution[plantform_fx_directseller_exptime_type]" value="1" type="radio" <?= Base_ConfigModel::getConfig('plantform_fx_directseller_exptime_type') == 1 ? "checked" : ""?>  >
                                                    <?=__('永久')?> </label>
                                                <label title="<?=__('短期，只根据链接购买获取佣金， 且一定期限后，链接失效。 不需要建立客户关系')?>" for="plantform_fx_directseller_exptime_type_2">
                                                    <input class="cbr cbr-success form-control" id="plantform_fx_directseller_exptime_type_2" name="distribution[plantform_fx_directseller_exptime_type]" value="2" type="radio" <?= Base_ConfigModel::getConfig('plantform_fx_directseller_exptime_type') == 2 ? "checked" : ""?> >
                                                    <?=__('短期')?></label>
                                            </div>
                                        </div>
                                        <div class="form-group-separator  hide"></div>

                                        <div class="form-group  hide">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_directseller_rel_exptime"  title="<?=__('带来的客户关系在一定期限内不给抢走， 其它销售可以通过购买链接生效，但是在保护期内部更改关系')?>" data-toggle="tooltip"><?=__('客户关系保护期')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="distribution[plantform_fx_directseller_rel_exptime]" id="plantform_fx_directseller_rel_exptime" value="<?= Base_ConfigModel::getConfig('plantform_fx_directseller_rel_exptime') ?>"  placeholder="<?=__('客户关系保护期')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator  hide"></div>

                                        <div class="form-group hide">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_is_verify"  title="销售员审核" data-toggle="tooltip"><?=__('销售员审核')?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="plantform_fx_is_verify" name="distribution[plantform_fx_is_verify]" type="checkbox" value="1" <?php if(Base_ConfigModel::getConfig('plantform_fx_is_verify') == 1){?> checked="checked"  <?php }?> data-on-text="<?=__('需要审核')?>" data-off-text="<?=__('不需要审核')?>">
                                            </div>
                                        </div>
                                        <div class="form-group-separator hide"></div>
                                        <div class="form-group hide">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_settle_time_type"  title="<?=__('结算时间')?>" data-toggle="tooltip"><?=__('结算时间')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="distribution[plantform_fx_settle_time_type]" id="plantform_fx_settle_time_type" value="<?= Base_ConfigModel::getConfig('plantform_fx_settle_time_type') ?>"  placeholder="<?=__('结算时间')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <!--<div class="form-group-separator"></div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_expenditure"  title="分销申请消费额" data-toggle="tooltip"><?=__('分销申请消费额')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="distribution[plantform_fx_expenditure]" id="plantform_fx_expenditure" value="<?= Base_ConfigModel::getConfig('plantform_fx_expenditure') ?>"  placeholder="<?=__('分销申请消费额')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_is_enabled_share"  title="启用客户商品分享" data-toggle="tooltip"><?/*=__('启用客户商品分享')*/?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="plantform_fx_is_enabled_share" name="distribution[plantform_fx_is_enabled_share]" type="checkbox" value="1" <?php /*if(Base_ConfigModel::getConfig('plantform_fx_is_enabled_share') == 1){*/?> checked="checked"  <?php /*}*/?> data-on-text="启用" data-off-text="禁用">
                                            </div>
                                        </div>-->
                                        <!--  <div class="form-group">
                                             <a type="submit" class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone" id="submit-btn">
                                                 <i class="fa-pencil"></i>
                                                 <span>修改</span>
                                             </a>
                                         </div> -->

                                        <div class="form-group">
                                            <label class="col-sm-3 control-label"></label>

                                            <div class="col-sm-4">
                                                <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>


            <div class="col-md-6">
                <div class="panel" id="process">
                    <div class="panel-heading">
                        <h3 class="panel-title"><?=__('三级分销佣金设置')?></h3>
                        <p class="panel-options"><?=__('推广的粉丝，在平台消费的时候，推广者获取消费奖。')?></p>
                    </div>
                    <div class="panel-body">
                        <div id="manage-wrap">
                            <div class="manage-edit-box">
                                <div class="box-main">
                                    <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                                        <input type="hidden" name="config_type[]" value="distribution" />

                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_cps_enable"  title="<?=__('是否开启')?>" data-toggle="tooltip"><?=__('是否开启')?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="plantform_fx_cps_enable" name="distribution[plantform_fx_cps_enable]" type="checkbox" value="1" <?php if(Base_ConfigModel::getConfig('plantform_fx_cps_enable') == 1){?> checked="checked"  <?php }?> data-on-text="<?=__('开启')?>" data-off-text="<?=__('关闭')?>">
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        <!--<div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_allow_seller_buy" title="购买权限开启状态下，销售员自己购买的订单将会算入业绩" data-toggle="tooltip"><?/*=__('销售员购买权限')*/?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="plantform_fx_allow_seller_buy" name="distribution[plantform_fx_allow_seller_buy]" type="checkbox" value="1" <?php /*if(@Base_ConfigModel::getConfig('plantform_fx_allow_seller_buy') == 1){*/?> checked="checked"  <?php /*}*/?> data-on-text="开启" data-off-text="关闭">
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>-->
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_cps_rate_1"  title="<?=__('一级消费奖比例')?>" data-toggle="tooltip"><?=__('一级消费奖比例')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="distribution[plantform_fx_cps_rate_1]" id="plantform_fx_cps_rate_1" value="<?= Base_ConfigModel::getConfig('plantform_fx_cps_rate_1') ?>"  placeholder="<?=__('一级消费奖比例，请填写百分比符号%前面的数字')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator hide"></div>
                                        <div class="form-group hide">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_cps_rate_2_enable"  title="<?=__('二级分销')?>" data-toggle="tooltip"><?=__('二级分销')?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="plantform_fx_cps_rate_2_enable" name="distribution[plantform_fx_cps_rate_2_enable]" type="checkbox" value="1" <?php if(Base_ConfigModel::getConfig('plantform_fx_cps_rate_2_enable') == 1){?> checked="checked"  <?php }?> data-on-text="<?=__('开启')?>" data-off-text="<?=__('关闭')?>">
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_cps_rate_2"  title="<?=__('二级消费奖比例')?>" data-toggle="tooltip"><?=__('二级消费奖比例')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="distribution[plantform_fx_cps_rate_2]" id="plantform_fx_cps_rate_2" value="<?= Base_ConfigModel::getConfig('plantform_fx_cps_rate_2') ?>"  placeholder="<?=__('二级消费奖比例，请填写百分比符号%前面的数字')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator hide"></div>
                                        <div class="form-group hide">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_cps_rate_3_enable"  title="<?=__('三级分销')?>" data-toggle="tooltip"><?=__('三级分销')?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="plantform_fx_cps_rate_3_enable" name="distribution[plantform_fx_cps_rate_3_enable]" type="checkbox" value="1" <?php if(Base_ConfigModel::getConfig('plantform_fx_cps_rate_3_enable') == 1){?> checked="checked"  <?php }?> data-on-text="<?=__('开启')?>" data-off-text="<?=__('关闭')?>">
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_cps_rate_3"  title="<?=__('三级消费奖比例')?>" data-toggle="tooltip"><?=__('三级消费奖比例')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="distribution[plantform_fx_cps_rate_3]" id="plantform_fx_cps_rate_3" value="<?= Base_ConfigModel::getConfig('plantform_fx_cps_rate_3') ?>"  placeholder="<?=__('三级消费奖比例，请填写百分比符号%前面的数字')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 control-label"></label>

                                            <div class="col-sm-4">
                                                <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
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
       <!--  <div class="col-md-6">
            <div class="panel" id="process">
                <div class="panel-heading">
                    <h3 class="panel-title"><?=__('未接单倒计时设置')?></h3>
                    <p class="panel-options"><?=__('未接单默认多少分钟后自动取消订单设置，请输入纯数字，单位(分钟)')?></p>
                </div>
                <div class="panel-body">
                    <div id="manage-wrap">
                        <div class="manage-edit-box">
                            <div class="box-main">
                                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                                    <input type="hidden" name="config_type[]" value="distribution" />




                                    <div class="form-group">
                                        <label class="col-sm-3 col-sm-3 control-label" for="surplus_time"  title="<?=__('未接单倒计时设置')?>" data-toggle="tooltip"><?=__('未接单倒计时设置')?></label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="distribution[surplus_time]" id="surplus_time" value="<?= (Base_ConfigModel::getConfig('surplus_time')) ?>"  placeholder="<?=__('请填写数字，单位小时')?>" autocomplete="off" />
                                        </div>
                                    </div>
                                    <div class="form-group-separator hide"></div>

                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-3 control-label"></label>

                                        <div class="col-sm-4">
                                            <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div> -->

<!-- 
        <div class="col-md-6">
            <div class="panel" id="process">
                <div class="panel-heading">
                    <h3 class="panel-title"><?=__('骑手自动审核时间')?></h3>
                    <p class="panel-options"><?=__('骑手自动审核时间默认申请多少小时后自动审核，请输入纯数字，单位(小时)')?></p>
                </div>
                <div class="panel-body">
                    <div id="manage-wrap">
                        <div class="manage-edit-box">
                            <div class="box-main">
                                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                                    <input type="hidden" name="config_type[]" value="distribution" />


                                    <div class="form-group">
                                        <label class="col-sm-3 col-sm-3 control-label" for="plantform_fx_cps_enable"  title="<?=__('是否开启')?>" data-toggle="tooltip"><?=__('是否通过')?></label>
                                        <div class="col-sm-9 switch">
                                            <input id="runner_apply_state" name="distribution[runner_apply_state]" type="checkbox" value="1" <?php if(Base_ConfigModel::getConfig('runner_apply_state') == 1){?> checked="checked"  <?php }?> data-on-text="<?=__('通过')?>" data-off-text="<?=__('不通过')?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-3 col-sm-3 control-label" for="surplus_time"  title="<?=__('骑手自动审核时间设置')?>" data-toggle="tooltip"><?=__('骑手自动审核时间设置')?></label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="distribution[runner_apply_state_time]" id="surplus_time" value="<?= (Base_ConfigModel::getConfig('runner_apply_state_time')) ?>"  placeholder="<?=__('请填写数字，单位小时')?>" autocomplete="off" />
                                        </div>
                                    </div>
                                    <div class="form-group-separator hide"></div>

                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-3 control-label"></label>

                                        <div class="col-sm-4">
                                            <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="panel" id="process">
                <div class="panel-heading">
                    <h3 class="panel-title"><?=__('店铺显示距离')?></h3>
                    <p class="panel-options"><?=__('店铺显示距离，请输入纯数字，单位(千米)')?></p>
                </div>
                <div class="panel-body">
                    <div id="manage-wrap">
                        <div class="manage-edit-box">
                            <div class="box-main">
                                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                                    <input type="hidden" name="config_type[]" value="distribution" />

                                    <div class="form-group">
                                        <label class="col-sm-3 col-sm-3 control-label" for="surplus_time"  title="<?=__('店铺显示距离设置')?>" data-toggle="tooltip"><?=__('店铺显示距离设置')?></label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="distribution[store_distance]" id="surplus_time" value="<?= (Base_ConfigModel::getConfig('store_distance')) ?>"  placeholder="<?=__('请填写数字，单位千米')?>" autocomplete="off" />
                                        </div>
                                    </div>
                                    <div class="form-group-separator hide"></div>

                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-3 control-label"></label>

                                        <div class="col-sm-4">
                                            <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div> -->

    </div>
    <div class="row">

        <!-- <div class="col-md-6">
                <div class="panel" id="process">
                    <div class="panel-heading">
                        <h3 class="panel-title">会员招商分销佣金设置</h3>
                        <p class="panel-options">推广的粉丝在平台开店销售产品的时候，推广者获取销售奖。</p>
                    </div>
                    <div class="panel-body">
                        <div id="manage-wrap">
                            <div class="manage-edit-box">
                                <div class="box-main">
                                    <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                                        <input type="hidden" name="config_type[]" value="distribution" />
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="sale_prize_sp_enable"  title="是否开启" data-toggle="tooltip"><?=__('是否开启')?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="sale_prize_sp_enable" name="distribution[sale_prize_sp_enable]" type="checkbox" value="1" <?php if(Base_ConfigModel::getConfig('sale_prize_sp_enable') == 1){?> checked="checked"  <?php }?> data-on-text="开启" data-off-text="关闭">
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>
                                        
                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="sale_prize_sp_rate_1"  title="一级销售奖比例" data-toggle="tooltip"><?=__('一级销售奖比例')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="distribution[sale_prize_sp_rate_1]" id="sale_prize_sp_rate_1" value="<?= Base_ConfigModel::getConfig('sale_prize_sp_rate_1') ?>"  placeholder="<?=__('一级销售奖比例，请填写百分比符号%前面的数字')?>" autocomplete="off" />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        <div class="form-group hide">
                                            <label class="col-sm-3 col-sm-3 control-label" for="sale_prize_sp_rate_2_enable"  title="二级分销" data-toggle="tooltip"><?=__('二级分销')?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="sale_prize_sp_rate_2_enable" name="distribution[sale_prize_sp_rate_2_enable]" type="checkbox" value="1" <?php if(Base_ConfigModel::getConfig('sale_prize_sp_rate_2_enable') == 1){?> checked="checked"  <?php }?> data-on-text="开启" data-off-text="关闭">
                                            </div>
                                        </div>
                                        <div class="form-group-separator hide"></div>

                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="sale_prize_sp_rate_2"  title="二级销售奖比例" data-toggle="tooltip"><?=__('二级销售奖比例')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="distribution[sale_prize_sp_rate_2]" id="sale_prize_sp_rate_2" value="<?= Base_ConfigModel::getConfig('sale_prize_sp_rate_2') ?>"  placeholder="<?=__('二级销售奖比例，请填写百分比符号%前面的数字')?>" autocomplete="off" readonly />
                                            </div>
                                        </div>
                                        <div class="form-group-separator"></div>

                                        <div class="form-group hide">
                                            <label class="col-sm-3 col-sm-3 control-label" for="sale_prize_sp_rate_3_enable"  title="三级分销" data-toggle="tooltip"><?=__('三级分销')?></label>
                                            <div class="col-sm-9 switch">
                                                <input id="sale_prize_sp_rate_3_enable" name="distribution[sale_prize_sp_rate_3_enable]" type="checkbox" value="1" <?php if(Base_ConfigModel::getConfig('sale_prize_sp_rate_3_enable') == 1){?> checked="checked"  <?php }?> data-on-text="开启" data-off-text="关闭">
                                            </div>
                                        </div>
                                        <div class="form-group-separator hide"></div>

                                        <div class="form-group">
                                            <label class="col-sm-3 col-sm-3 control-label" for="sale_prize_sp_rate_3"  title="三级销售奖比例" data-toggle="tooltip"><?=__('三级销售奖比例')?></label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="distribution[sale_prize_sp_rate_3]" id="sale_prize_sp_rate_3" value="<?= Base_ConfigModel::getConfig('sale_prize_sp_rate_3') ?>"  placeholder="<?=__('三级销售奖比例，请填写百分比符号%前面的数字')?>" autocomplete="off" readonly />
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <a type="submit" class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone" id="submit-btn">
                                                <i class="fa-pencil"></i>
                                                <span>修改</span>
                                            </a>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div> -->
    </div>


    <!-- <div class="row">
            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title">加盟店消费奖比例</div>
                    </div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" id="site-distribution-setting-form" name="site-distribution-setting-form" class="form-horizontal setting-form">
                            <input type="hidden" name="config_type[]" value="distribution"/>

                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="plantform_fx_cps_rate_1">用户消费奖</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[plantform_fx_cps_rate_1]" id="plantform_fx_cps_rate_1" value="<?= (@$data['plantform_fx_cps_rate_1']['config_value']) ?>"   placeholder="<?=__('请填写百分比符号%前面的数字')?>" readonly />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="buy_prize_da_rate">区代消费奖</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[buy_prize_da_rate]" id="buy_prize_da_rate" value="<?= (@$data['buy_prize_da_rate']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="buy_prize_ca_rate">市代消费奖</label>

                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[buy_prize_ca_rate]" id="buy_prize_ca_rate" value="<?= (@$data['buy_prize_ca_rate']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                                </div>
                            </div>

                            <div class="form-group">
                                <a type="submit"
                                   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                   id="submit-btn">
                                    <i class="fa-pencil"></i>
                                    <span>修改</span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title">销售奖比例</div>
                        <p class="panel-options">推广的粉丝在平台开店销售产品的时候，推广者获取销售奖。</p>
                    </div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" id="site-distribution-setting-form" name="site-distribution-setting-form" class="form-horizontal setting-form">
                            <input type="hidden" name="config_type[]" value="distribution"/>

                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="sale_prize_sp_rate_1">服务商销售奖</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[sale_prize_sp_rate_1]" id="sale_prize_sp_rate_1" value="<?= (@$data['sale_prize_sp_rate_1']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" readonly />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="sale_prize_da_rate">区代销售奖</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[sale_prize_da_rate]" id="sale_prize_da_rate" value="<?= (@$data['sale_prize_da_rate']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="sale_prize_ca_rate">市代销售奖</label>

                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[sale_prize_ca_rate]" id="sale_prize_ca_rate" value="<?= (@$data['sale_prize_ca_rate']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                                </div>
                            </div>

                            <div class="form-group">
                                <a type="submit"
                                   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                   id="submit-btn">
                                    <i class="fa-pencil"></i>
                                    <span>修改</span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
 -->
    <!-- <div class="row">
            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title">升级身份</div>
                    </div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" id="site-distribution-setting-form" name="site-distribution-setting-form" class="form-horizontal setting-form">
                            <input type="hidden" name="config_type[]" value="distribution"/>

                            <div class="form-group hide">
                                <label class="col-sm-3 control-label" for="reg_seller_fee">商家开户费</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[reg_seller_fee]" id="reg_seller_fee" value="<?= (@$data['reg_seller_fee']['config_value']) ?>" placeholder="<?=__('开户费')?>" />
                                </div>
                            </div>

                            <div class="form-group  form-inline">
                                <label class="col-sm-3 control-label" for="reg_sp_fee">服务商加盟费</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[reg_sp_fee]" id="reg_sp_fee" value="<?= (@$data['reg_sp_fee']['config_value']) ?>" placeholder="<?=__('加盟费')?>"  style="width:48%"/>
                                    
                                </div>
                            </div>


                            <div class="form-group hide">
                                <label class="col-sm-3 control-label" for="reg_da_fee">区代加盟费</label>

                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[reg_da_fee]" id="reg_da_fee" value="<?= (@$data['reg_da_fee']['config_value']) ?>" placeholder="<?=__('加盟费')?>" style="width:48%"/>
                                    
                                </div>
                            </div>


                            <div class="form-group hide">
                                <label class="col-sm-3 control-label" for="reg_ca_fee">市代加盟费</label>

                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[reg_ca_fee]" id="reg_ca_fee" value="<?= (@$data['reg_ca_fee']['config_value']) ?>" placeholder="<?=__('加盟费')?>" style="width:48%"/>
                                    
                                </div>
                            </div>


                            <div class="form-group">
                                <a type="submit"
                                   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                   id="submit-btn">
                                    <i class="fa-pencil"></i>
                                    <span>修改</span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title">推荐奖比例</div>
                    </div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" id="store-distribution-setting-form" name="site-distribution-setting-form"  class="form-horizontal setting-form">
                            <input type="hidden" name="config_type[]" value="distribution"/>

                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="zs_seller_prize">商家推荐奖</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[zs_seller_prize]" id="zs_seller_prize" value="<?= (@$data['zs_seller_prize']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="zs_sp_prize">服务商推荐奖</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[zs_sp_prize]" id="zs_sp_prize" value="<?= (@$data['zs_sp_prize']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>"/>
                                </div>
                            </div>

                            <div class="form-group hide">
                                <label class="col-sm-3 control-label" for="zs_da_prize">区代商推荐奖</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[zs_da_prize]" id="zs_da_prize" value="<?= (@$data['zs_da_prize']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>"/>
                                </div>
                            </div>

                            <div class="form-group hide">
                                <label class="col-sm-3 control-label" for="zs_ca_prize">市代商推荐奖</label>
                                <div class="col-sm-9">
                                    <input class="form-control" name="distribution[zs_ca_prize]" id="zs_ca_prize" value="<?= (@$data['zs_ca_prize']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <a type="submit"
                                   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                   id="submit-btn">
                                    <i class="fa-pencil"></i>
                                    <span>修改</span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> -->


    <!--  <div class="col-sm-6 hide">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="panel-title">品牌店消费奖比例</div>
                </div>
                <div class="panel-body">
                    <form method="post" enctype="multipart/form-data" id="site-distribution-setting-form" name="site-distribution-setting-form" class="form-horizontal setting-form">
                        <input type="hidden" name="config_type[]" value="distribution"/>

                        <div class="form-group">
                            <label class="col-sm-3 control-label" for="plantform_fx_cps_pp_rate_1">用户消费奖</label>
                            <div class="col-sm-9">
                                <input class="form-control" name="distribution[plantform_fx_cps_pp_rate_1]" id="plantform_fx_cps_pp_rate_1" value="<?= (@$data['plantform_fx_cps_pp_rate_1']['config_value']) ?>"   placeholder="<?=__('请填写百分比符号%前面的数字')?>"  />
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label" for="buy_prize_pp_da_rate">区代消费奖</label>
                            <div class="col-sm-9">
                                <input class="form-control" name="distribution[buy_prize_pp_da_rate]" id="buy_prize_pp_da_rate" value="<?= (@$data['buy_prize_pp_da_rate']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                            </div>
                        </div>


                        <div class="form-group">
                            <label class="col-sm-3 control-label" for="buy_prize_pp_ca_rate">市代消费奖</label>

                            <div class="col-sm-9">
                                <input class="form-control" name="distribution[buy_prize_pp_ca_rate]" id="buy_prize_pp_ca_rate" value="<?= (@$data['buy_prize_pp_ca_rate']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                            </div>
                        </div>

                       
                       

                        <div class="form-group">
                            <a type="submit"
                               class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                               id="submit-btn">
                                <i class="fa-pencil"></i>
                                <span>修改</span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div> -->
</div>
</div>
<script src="<?=$this->js('bootstrap-switch', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
