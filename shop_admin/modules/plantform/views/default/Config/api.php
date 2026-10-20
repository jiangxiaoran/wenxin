<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/multiselect/css/multi-select', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-new', true)?>">
<link rel="stylesheet" href="<?=$this->css('plugins/select2/select2-bootstrap', true)?>">

<div class="page-container">
	<div class="main-content">
		<div class="page-title">
			<div class="title-env">
				<p class="description">

                    只设置一个用户中心KEY, 独立系统通过用户中心key，同步所有API数据

                </p>
			</div>
		</div>

		<div class="row">
			<div class="col-sm-12">
				<div class="panel panel-default manage-edit-box">
					<div class="panel-heading">
						<div class="panel-title">用户中心API</div>
					</div>
					<div class="panel-body box-main">
						<form method="post" enctype="multipart/form-data" id="site-passport-setting-form" name="site-passport-setting-form">
							<input type="hidden" name="config_type[]" value="passport"/>

							<div class="form-section">
								<label class="input-label" for="passport_app_id">APP ID</label>

								<div class="">
									<input class="input-text form-control" name="passport[passport_app_id]" id="passport_app_id"  placeholder="应用Id" value="<?= Base_ConfigModel::getConfig('passport_app_id') ?>"/>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-section">
								<label class="input-label" for="passport_app_url">URL</label>

								<div class="">
									<input class="form-control" name="passport[passport_app_url]" id="passport_app_url" value="<?= Base_ConfigModel::getConfig('passport_app_url') ?>"/>
								</div>
							</div>
							<div class="form-group-separator"></div>

							<div class="form-section">
								<label class="input-label" for="passport_app_key">KEY</label>

								<div class="">
									<input class="form-control" name="passport[passport_app_key]" id="passport_app_key" value="<?= Base_ConfigModel::getConfig('passport_app_key') ?>"/>
								</div>
							</div>

							<div class="form-section">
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
	</div>
</div>
<script type="text/javascript">

</script>
<script type="text/javascript" src="<?=$this->js('plugins/tagsinput/bootstrap-tagsinput.min', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>" charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
