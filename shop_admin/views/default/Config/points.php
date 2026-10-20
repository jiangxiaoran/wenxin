<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">


<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <div class="row">
            <ol class="breadcrumb" style="font-size: 16px;margin-bottom: 0px;" >
                <li>
                    <a href="javascript:;"><?=__('会员')?></a>
                </li>
                <li>
                    <a href="javascript:;"><?=__('会员积分')?></a>
                </li>
                <li>
                    <strong style="color: #5264B3;" ><?=__('积分规则')?></strong>
                </li>
            </ol>
        </div>
        <div class="panel panel-default">
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                    <input type="hidden" name="config_type[]" value="points"/>

                    <div class="form-group">
                        <div class="col-sm-2 col-lg-2"></div>
                        <label class="col-sm-2 control-label" for="points_reg"><?=__('会员注册')?></label>
                        <div class="col-sm-6 col-lg-4">
                            <input type="text" class="form-control" name="points[points_reg]" id="points_reg" value="<?= Base_ConfigModel::getConfig('points_reg') ?>"  placeholder="<?=__('会员注册')?>" autocomplete="off" />
                        </div>
                    </div>
                    

                    <div class="form-group">
                        <div class="col-sm-2 col-lg-2"></div>
                        <label class="col-sm-2 control-label" for="points_evaluate_good"><?=__('订单商品评论')?></label>
                        <div class="col-sm-6 col-lg-4">
                            <input type="text" class="form-control" name="points[points_evaluate_good]" id="points_evaluate_good" value="<?= Base_ConfigModel::getConfig('points_evaluate_good') ?>"  placeholder="<?=__('订单商品评论')?>" autocomplete="off" />
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="col-sm-2 col-lg-2"></div>
                        <label class="col-sm-2 control-label" for="points_login"><?=__('会员每天登录')?></label>
                        <div class="col-sm-6 col-lg-4">
                            <input type="text" class="form-control" name="points[points_login]" id="points_login" value="<?= Base_ConfigModel::getConfig('points_login') ?>"  placeholder="<?=__('会员每天登录')?>" autocomplete="off" />
                        </div>
                    </div>

                    
                    <div class="form-group">
                        <div class="col-sm-2 col-lg-2"></div>
                        <label class="col-sm-2 control-label" for="points_consume_rate" data-toggle="tooltip"
                               title="<?=__('消费额与赠送积分比例。 获得积分额度 = 消费额度 * 赠送比例。 如果填写100， 用户消费1元，则赠送100积分！')?>"><?=__('消费赠送积分倍率比例')?></label>
                        <div class="col-sm-6 col-lg-4">
                            <input type="text" class="form-control" name="points[points_consume_rate]" id="points_consume_rate" value="<?= Base_ConfigModel::getConfig('points_consume_rate') ?>"  placeholder="<?=__('消费额与赠送积分比例为倍率比例 比如1的意思就是1:1')?>" autocomplete="off" />
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="col-sm-2 col-lg-2"></div>
                        <label class="col-sm-2 control-label" for="points_consume_max"><?=__('每订单最多赠送积分')?></label>
                        <div class="col-sm-6 col-lg-4">
                            <input type="text" class="form-control" name="points[points_consume_max]" id="points_consume_max" value="<?= Base_ConfigModel::getConfig('points_consume_max') ?>"  placeholder="<?=__('每订单最多赠送积分')?>" autocomplete="off" />
                        </div>
                    </div>

 
                    <div class="form-group">
                        <div class="col-sm-2 col-lg-2"></div>
                        <label class="col-sm-2 control-label" for="points_vaue_rate"><?=__('积分价值')?></label>
                        <div class="col-sm-6 col-lg-4">
                            <input type="text" class="form-control" name="points[points_vaue_rate]" id="points_vaue_rate" value="<?= Base_ConfigModel::getConfig('points_vaue_rate') ?>"  placeholder="<?=__('1 积分 = N 元人民币')?>" autocomplete="off" />
                        </div>
                    </div>
                    

                    <div class="form-group">
                        <div class="col-sm-4 col-lg-4"></div>
                        <div class="col-sm-6 col-lg-4">
                            <a type="submit"
                               class="btn btn-primary btn-single btn-block"
                               id="submit-btn">
                
                                <span><?=__('确认')?></span>
                            </a>
                        </div>
                        <div class="col-sm-6 col-lg-4"></div>
                    </div>


                </form>
            </div>
        </div>

    </div>
</div>

<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>