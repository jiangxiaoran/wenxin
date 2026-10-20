<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/multiselect/css/multi-select', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-new', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-bootstrap', true)?>">
<?php
foreach ($data as $key =>$item) {
	$$key = $item['config_value'];
}
?>
<div class="page-container">
	<div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-4">
                  
                   <ol class="breadcrumb">
                       <li> <a href="javascript:;"><?=__('设置')?></a> </li>
                       <li> <a href="javascript:;"><?=__('接口设置')?></a> </li>
                       <li>
                           <strong> <?=__('微信设置')?></strong>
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
			<div class="col-sm-12">
				<div class="panel panel-default">
					
					<div class="panel-body">
						<form method="post" id="wechat-form" name="wechat-form" class="form-horizontal setting-form">
							<input type="hidden" name="config_type[]" value="wechat"/>
							
							
							<div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
								<label class="col-sm-2 control-label" for="wechat_app_id"><?= __('公众号 App Id') ?></label>
								
								<div class="col-sm-6 col-lg-4">
									<input type="text" value="<?=$data['wechat_app_id']['config_value']?>" name="wechat[wechat_app_id]" id="wechat_app_id" class="form-control">
									<p class="help-block"></p>
								</div>
							</div>
							

							<div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
								<label class="col-sm-2 control-label" for="wechat_app_secret"><?= __('公众号 App Secret') ?></label>
								<div class="col-sm-6 col-lg-4">
									<input type="text" value="<?=$data['wechat_app_secret']['config_value']?>" name="wechat[wechat_app_secret]" id="wechat_app_secret" class="form-control">
									<p class="help-block"></p>
								</div>
							</div>
                            

                         
                            
                            <div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="wechat_xcx_app_id"><?= __('小程序App Id') ?></label>

                                <div class="col-sm-6 col-lg-4">
                                    <input type="text" value="<?=$data['wechat_xcx_app_id']['config_value']?>" name="wechat[wechat_xcx_app_id]" id="wechat_xcx_app_id" class="form-control">
                                    <p class="help-block"></p>
                                </div>
                            </div>
                            

                            <div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="wechat_xcx_app_secret"><?= __('小程序 App Secret') ?></label>
                                <div class="col-sm-6 col-lg-4">
                                    <input type="text" value="<?=$data['wechat_xcx_app_secret']['config_value']?>" name="wechat[wechat_xcx_app_secret]" id="wechat_xcx_app_secret" class="form-control">
                                    <p class="help-block"></p>
                                </div>
                            </div>
                            

                            <div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="wechat_bind_mobile"><?=__('是否必须绑定手机')?></label>
                                <div class="col-sm-6 col-lg-4 radio-inline">
                                    <label title="<?=__('开启')?>" for="wechat_bind_mobile1">
                                        <input class="cbr cbr-success"  id="wechat_bind_mobile1" name="wechat[wechat_bind_mobile]" value="1" type="radio" <?= ($data['wechat_bind_mobile']['config_value'] == 1 ? 'checked' : '') ?>>
                                        <?=__('开启')?></label>
                                    &nbsp;&nbsp;
                                    <label title="<?=__('关闭')?>" for="wechat_bind_mobile0">
                                        <input class="cbr " id="wechat_bind_mobile0" name="wechat[wechat_bind_mobile]" value="0"  type="radio" <?= ($data['wechat_bind_mobile']['config_value'] == 0 ? 'checked' : '') ?>><?=__('关闭')?></label>

                                    <p class="help-block"></p>
                                </div>
                            </div>
                            

                            <div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="wechat_status"><?=__('是否开启')?></label>
                                <div class="col-sm-6 col-lg-4 radio-inline">
                                    <label title="<?=__('开启')?>" for="wechat_status1">
                                    <input class="cbr cbr-success"  id="wechat_status1" name="wechat[wechat_status]" value="1" type="radio" <?= ($data['wechat_status']['config_value'] == 1 ? 'checked' : '') ?>>
                                        <?=__('开启')?></label>
                                    &nbsp;&nbsp;
                                    <label title="<?=__('关闭')?>" for="wechat_status0">
                                    <input class="cbr " id="wechat_status0" name="wechat[wechat_status]" value="0"  type="radio" <?= ($data['wechat_status']['config_value'] == 0 ? 'checked' : '') ?>><?=__('关闭')?></label>
                                    
                                    <p class="help-block"></p>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-sm-4 col-lg-4"></div>
                                <div class="col-sm-6 col-lg-4">
                                    <a type="submit" class="btn btn-primary btn-single btn-block" id="submit-btn">
                                        <span><?=__('修改')?></span>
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

<script type="text/javascript" src="<?=$this->js('plugins/tagsinput/bootstrap-tagsinput.min', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('modules/mobile/config')?>" charset="utf-8"></script>