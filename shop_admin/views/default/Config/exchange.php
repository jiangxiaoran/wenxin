<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">

<div class="page-container">
    <div class="main-content">
        <div class="page-title">
            <div class="title-env">
                <p class="description">
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title"><?=__('消费奖比例')?></div>
                    </div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" id="site-distribution-setting-form" name="site-distribution-setting-form" class="form-horizontal setting-form">
                            <input type="hidden" name="config_type[]" value="distribution"/>

                            <div class="form-group"><!-- buy_prize_user_rate -->
                                <label class="control-label" for="plantform_fx_cps_rate_1"><?=__('用户消费奖 下级消费上级获得奖励- 分销设置出设置')?></label>
                                <div class="">
                                    <input class="form-control" name="distribution[plantform_fx_cps_rate_1]" id="plantform_fx_cps_rate_1" value="<?= (@$data['plantform_fx_cps_rate_1']['config_value']) ?>"   placeholder="<?=__('请填写百分比符号%前面的数字')?>" readonly />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label" for="buy_prize_da_rate"><?=__('区代理消费奖')?></label>
                                <div class="">
                                    <input class="form-control" name="distribution[buy_prize_da_rate]" id="buy_prize_da_rate" value="<?= (@$data['buy_prize_da_rate']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                                </div>
                            </div>
                            

                            <div class="form-group">
                                <label class="control-label" for="buy_prize_ca_rate"><?=__('市代理消费奖')?></label>

                                <div class="">
                                    <input class="form-control" name="distribution[buy_prize_ca_rate]" id="buy_prize_ca_rate" value="<?= (@$data['buy_prize_ca_rate']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                                </div>
                            </div>

                            <div class="form-group">
                                <a type="submit"
                                   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                   id="submit-btn">
                                    <i class="fa-pencil"></i>
                                    <span><?=__('修改')?></span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title"><?=__('销售奖比例')?></div>
                    </div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" id="site-rolerate-setting-form" name="site-rolerate-setting-form" class="form-horizontal setting-form">
                            <input type="hidden" name="config_type[]" value="rolerate"/>

                            <div class="form-group">
                                <label class="control-label" for="sale_prize_sp_rate_1"><?=__('服务商销售奖 - 商家销售其上级获取奖励')?></label>
                                <div class="">
                                    <input class="form-control" name="rolerate[sale_prize_sp_rate_1]" id="sale_prize_sp_rate_1" value="<?= (@$data['sale_prize_sp_rate_1']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label" for="sale_prize_da_rate"><?=__('区代理销售奖')?></label>
                                <div class="">
                                    <input class="form-control" name="rolerate[sale_prize_da_rate]" id="sale_prize_da_rate" value="<?= (@$data['sale_prize_da_rate']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label" for="sale_prize_ca_rate"><?=__('市代理销售奖')?></label>

                                <div class="">
                                    <input class="form-control" name="rolerate[sale_prize_ca_rate]" id="sale_prize_ca_rate" value="<?= (@$data['sale_prize_ca_rate']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                                </div>
                            </div>

                            <div class="form-group">
                                <a type="submit"
                                   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                   id="submit-btn">
                                    <i class="fa-pencil"></i>
                                    <span><?=__('修改')?></span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row">
            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title"><?=__('升级身份费用')?></div>
                    </div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" id="site-rolerate-setting-form" name="site-rolerate-setting-form" class="form-horizontal setting-form">
                            <input type="hidden" name="config_type[]" value="rolerate"/>

                            <div class="form-group">
                                <label class="control-label" for="reg_seller_fee"><?=__('商家')?></label>
                                <div class="">
                                    <input class="form-control" name="rolerate[reg_seller_fee]" id="reg_seller_fee" value="<?= (@$data['reg_seller_fee']['config_value']) ?>"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label" for="reg_sp_fee"><?=__('服务商')?></label>
                                <div class="">
                                    <input class="form-control" name="rolerate[reg_sp_fee]" id="reg_sp_fee" value="<?= (@$data['reg_sp_fee']['config_value']) ?>"/>
                                </div>
                            </div>
                            
                            
                            <div class="form-group">
                                <label class="control-label" for="reg_da_fee"><?=__('区代理')?></label>
                                
                                <div class="">
                                    <input class="form-control" name="rolerate[reg_da_fee]" id="reg_da_fee" value="<?= (@$data['reg_da_fee']['config_value']) ?>"/>
                                </div>
                            </div>
                            
                            
                            <div class="form-group">
                                <label class="control-label" for="reg_ca_fee"><?=__('市代理')?></label>
                                
                                <div class="">
                                    <input class="form-control" name="rolerate[reg_ca_fee]" id="reg_ca_fee" value="<?= (@$data['reg_ca_fee']['config_value']) ?>"/>
                                </div>
                            </div>


                            <div class="form-group">
                                <a type="submit"
                                   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                   id="submit-btn">
                                    <i class="fa-pencil"></i>
                                    <span><?=__('修改')?></span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title"><?=__('推荐奖比例')?></div>
                    </div>
                    <div class="panel-body">
                        <form method="post" enctype="multipart/form-data" id="store-rolerate-setting-form" name="site-rolerate-setting-form"  class="form-horizontal setting-form">
                            <input type="hidden" name="config_type[]" value="rolerate"/>

                            <div class="form-group">
                                <label class="control-label" for="zs_seller_prize"><?=__('商家推荐奖')?></label>
                                <div class="">
                                    <input class="form-control" name="rolerate[zs_seller_prize]" id="zs_seller_prize" value="<?= (@$data['zs_seller_prize']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>" />
                                </div>
                            </div>


                            <div class="form-group">
                                <label class="control-label" for="zs_sp_prize"><?=__('服务商推荐奖')?></label>
                                <div class="">
                                    <input class="form-control" name="rolerate[zs_sp_prize]" id="zs_sp_prize" value="<?= (@$data['zs_sp_prize']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label" for="zs_da_prize"><?=__('区代理商推荐奖')?></label>
                                <div class="">
                                    <input class="form-control" name="rolerate[zs_da_prize]" id="zs_da_prize" value="<?= (@$data['zs_da_prize']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label" for="zs_ca_prize"><?=__('市代理商推荐奖')?></label>
                                <div class="">
                                    <input class="form-control" name="rolerate[zs_ca_prize]" id="zs_ca_prize" value="<?= (@$data['zs_ca_prize']['config_value']) ?>"  placeholder="<?=__('请填写百分比符号%前面的数字')?>"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <a type="submit"
                                   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                   id="submit-btn">
                                    <i class="fa-pencil"></i>
                                    <span><?=__('修改')?></span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


     
</div>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
