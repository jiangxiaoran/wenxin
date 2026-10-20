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
                                   <strong> <?=__('互联登录')?></strong>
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
			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
                        <div class="panel-title"><?=__('微信账号设置')?></div>
                        <small class="pull-right"><a target="_blank" href="https://jingyan.baidu.com/article/cb5d6105fa1c90005c2fe0c1.html"><?=__('如何申请')?></a></small>
					</div>
					<div class="panel-body">
						<form method="post" id="weixin-connect-form" name="weixin-connect-form" class="form-horizontal setting-form">
							<input type="hidden" name="config_type[]" value="connect"/>

							<div class="form-group">
                                <label class="col-sm-2 control-label" for="weixin_app_id">开放平台 App Id</label>

								<div class="col-sm-10">
									<input type="text" value="<?=$data['weixin_app_id']['config_value']?>" name="connect[weixin_app_id]" id="weixin_app_id" class="form-control">
									<p class="help-block"></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="weixin_app_key">开放平台 App Key</label>
								<div class="col-sm-10">
									<input type="text" value="<?=$data['weixin_app_key']['config_value']?>" name="connect[weixin_app_key]" id="weixin_app_key" class="form-control">
									<p class="help-block"></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="weixin_status"><?=__('是否开启')?></label>
                                <div class="col-sm-10">
                                    <label title="<?=__('开启')?>" for="weixin_status1">
                                    <input class="cbr cbr-success"  id="weixin_status1" name="connect[weixin_status]" value="1" type="radio" <?= ($data['weixin_status']['config_value'] == 1 ? 'checked' : '') ?>>
                                        <?=__('开启')?></label>
                                    &nbsp;&nbsp;
                                    <label title="<?=__('关闭')?>" for="weixin_status0">
                                    <input class="cbr " id="weixin_status0" name="connect[weixin_status]" value="0"  type="radio" <?= ($data['weixin_status']['config_value'] == 0 ? 'checked' : '') ?>><?=__('关闭')?></label>

                                    <p class="help-block"></p>
                                </div>
                            </div>
                            <div class="form-group-separator"></div>

							<div class="form-group">
                                <label class="col-sm-2 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                </div>
                            </div>


						</form>
					</div>
				</div>
			</div>

			<div class="col-sm-6" style="display:none;">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('Weibo账号设置')?></div>
                        <small class="pull-right"><a target="_blank" href="https://jingyan.baidu.com/article/455a99508c91c8a166277893.html"><?=__('如何申请')?></a></small>
					</div>
					<div class="panel-body">
						<form method="post" id="weibo-connect-form" name="weibo-connect-form" class="form-horizontal setting-form">
							<input type="hidden" name="config_type[]" value="connect"/>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="weibo_app_id">Weibo App Id</label>

								<div class="col-sm-10">
									<input type="text" value="<?=$data['weibo_app_id']['config_value']?>" name="connect[weibo_app_id]" id="weibo_app_id" class="form-control">
									<p class="help-block"></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="weibo_app_key">Weibo App Key</label>
								<div class="col-sm-10">
									<input type="text" value="<?=$data['weibo_app_key']['config_value']?>" name="connect[weibo_app_key]" id="weibo_app_key" class="form-control">
									<p class="help-block"></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="weibo_status"><?=__('是否开启')?></label>
                                <div class="col-sm-10">
                                    <label title="<?=__('开启')?>" for="weibo_status1">
                                    <input class="cbr cbr-success"  id="weibo_status1" name="connect[weibo_status]" value="1" type="radio" <?= ($data['weibo_status']['config_value'] == 1 ? 'checked' : '') ?>>
                                        <?=__('开启')?></label>
                                    &nbsp;&nbsp;
                                    <label title="<?=__('关闭')?>" for="weibo_status0">
                                    <input class="cbr " id="weibo_status0" name="connect[weibo_status]" value="0"  type="radio" <?= ($data['weibo_status']['config_value'] == 0 ? 'checked' : '') ?>><?=__('关闭')?></label>

                                    <p class="help-block"></p>
                                </div>
                            </div>
                            <div class="form-group-separator"></div>

							<!-- <div class="form-group">
								<a type="submit"
								   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
								   id="submit-btn">
									<i class="fa-pencil"></i>
									<span>修改</span>
								</a>
							</div> -->

							<div class="form-group">
                                <label class="col-sm-2 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                </div>
                            </div>



						</form>
					</div>
				</div>
			</div>

			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('QQ账号设置')?></div>
                        <small class="pull-right"><a target="_blank" href="https://jingyan.baidu.com/article/d8072ac498fd2dec95cefd1d.html"><?=__('如何申请')?></a></small>
					</div>
					<div class="panel-body">
						<form method="post" id="qq-connect-form" name="qq-connect-form" class="form-horizontal setting-form">
							<input type="hidden" name="config_type[]" value="connect"/>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="qq_callback_url"><?=__('回调地址')?></label>

								<div class="col-sm-10">
									<input type="text" value="<?=$data['qq_callback_url']['config_value']?>" name="connect[qq_callback_url]" id="qq_callback_url" class="form-control" readonly >
									<p class="help-block"><?=__('在QQ互联平台中会要求填写回调地址。')?></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="qq_app_id">Qq App Id</label>

								<div class="col-sm-10">
									<input type="text" value="<?=$data['qq_app_id']['config_value']?>" name="connect[qq_app_id]" id="qq_app_id" class="form-control">
									<p class="help-block"></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-group">
								<label class="col-sm-2 control-label" for="qq_app_key">Qq App Key</label>
								<div class="col-sm-10">
									<input type="text" value="<?=$data['qq_app_key']['config_value']?>" name="connect[qq_app_key]" id="qq_app_key" class="form-control">
									<p class="help-block"></p>
								</div>
							</div>
							<div class="form-group-separator"></div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="qq_status"><?=__('是否开启')?></label>
                                <div class="col-sm-10">
                                    <label title="<?=__('开启')?>" for="qq_status1">
                                    <input class="cbr cbr-success"  id="qq_status1" name="connect[qq_status]" value="1" type="radio" <?= ($data['qq_status']['config_value'] == 1 ? 'checked' : '') ?>>
                                        <?=__('开启')?></label>
                                    &nbsp;&nbsp;
                                    <label title="<?=__('关闭')?>" for="qq_status0">
                                    <input class="cbr " id="qq_status0" name="connect[qq_status]" value="0"  type="radio" <?= ($data['qq_status']['config_value'] == 0 ? 'checked' : '') ?>><?=__('关闭')?></label>

                                    <p class="help-block"></p>
                                </div>
                            </div>
                            <div class="form-group-separator"></div>

							<!-- <div class="form-group">
								<a type="submit"
								   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
								   id="submit-btn">
									<i class="fa-pencil"></i>
									<span>修改</span>
								</a>
							</div> -->
							<div class="form-group">
                                <label class="col-sm-2 control-label"></label>

                                <div class="col-sm-4">
                                    <a href="javascript:;" type="submit" class="btn btn-primary" id="submit-btn"><?=__('确定')?></a>
                                </div>
                            </div>



						</form>
					</div>
				</div>
			</div>


			<div class="col-sm-6">
				<div class="panel panel-default">
					<div class="panel-heading">
						<div class="panel-title"><?=__('手机动态码登录设置')?></div>
                        <small class="pull-right" id="set-mobile-connect"><a target="_blank" href="javascript:void(0)"><?=__('设置')?></a></small>
					</div>
					<div class="panel-body">
						<form method="post" id="mobile-connect-form" name="mobile-connect-form" class="form-horizontal setting-form">
							<input type="hidden" name="config_type[]" value="connect"/>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="mobile_status"><?=__('是否开启')?></label>
                                <div class="col-sm-10">
                                    <label title="<?=__('开启')?>" for="mobile_status1">
                                    <input class="cbr cbr-success"  id="mobile_status1" name="connect[mobile_status]" value="1" type="radio" <?= ($data['mobile_status']['config_value'] == 1 ? 'checked' : '') ?>>
                                        <?=__('开启')?></label>
                                    &nbsp;&nbsp;
                                    <label title="<?=__('关闭')?>" for="mobile_status0">
                                    <input class="cbr " id="mobile_status0" name="connect[mobile_status]" value="0"  type="radio" <?= ($data['mobile_status']['config_value'] == 0 ? 'checked' : '') ?>><?=__('关闭')?></label>

                                    <p class="help-block"></p>
                                </div>
                            </div>
                            <div class="form-group-separator"></div>

							<!-- <div class="form-group">
								<a type="submit"
								   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
								   id="submit-btn">
									<i class="fa-pencil"></i>
									<span>修改</span>
								</a>
							</div> -->
							<div class="form-group">
                                <label class="col-sm-2 control-label"></label>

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

<script type="text/javascript" src="<?=$this->js('plugins/tagsinput/bootstrap-tagsinput.min', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('modules/account/config')?>" charset="utf-8"></script>
<script type="text/javascript">
    $(document).on("click", "#set-mobile-connect", function () {
        var text = __("短信登录");
        var url =  SYS.CONFIG.index_url + '?mdu=plantform&ctl=Config&met=sms&config_type%5B%5D=service&config_type%5B%5D=sms';
        parent.tab.addTabItem({
            text: text,
            url: url
        });
    });
</script>
