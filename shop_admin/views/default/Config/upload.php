<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<?php
$max_upload_file_size =  $data['sys_max_upload_file_size'];

print_r($data['image_allow_ext']['config_value']);
?>
<div class="page-container">
    <div class="main-content">
        <div class="page-title">
            <div class="title-env">
                <p class="description"><?= __('上传设置-网站全局图片、上传等参数设定') ?></p>
            </div>
        </div>
		<?=__('依据服务器环境支持最大上传组件大小设置选项，如需要上传超大附件需调整服务器环境配置。')?>
        <div class="form-group">
            <div class="col-md-12">
                <div class="tabs-vertical-env">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-upload">
							<form role="form" method="post" enctype="multipart/form-data" id="upload-setting-form" name="upload-setting-form"
								  class="form-horizontal">
								<input type="hidden" name="config_type[]" value="upload"/>
								<div class="form-group">
									<label class="col-sm-2 control-label" for="image_max_filesize"><?=__('图片文件大小')?></label>
									<div class="col-sm-10">
										<input type="text" class="form-control" id="image_max_filesize" name="upload[image_max_filesize]"  value="<?=@$data['image_max_filesize']['config_value']?>" />
										<p class="help-block"><?=__('当前服务器环境，最大允许上传4MB 的文件，您的设置请勿超过该值。')?>
										</p></div>
								</div>

								<div class="form-group-separator"></div>

								<div class="form-group">
									<label class="col-sm-2 control-label" for="image_allow_ext"><?=__('图片扩展名')?></label>

									<div class="col-sm-10">
										<script type="text/javascript">
											jQuery(document).ready(function($)
											{
												$("#image_allow_ext").multiSelect({
													afterInit: function()
													{
														// Add alternative scrollbar to list
														this.$selectableContainer.add(this.$selectionContainer).find('.ms-list').perfectScrollbar();
													},
													afterSelect: function()
													{
														// Update scrollbar size
														this.$selectableContainer.add(this.$selectionContainer).find('.ms-list').perfectScrollbar('update');
													}
												});
											});
										</script>
										<select class="form-control" multiple="multiple" id="image_allow_ext" name="upload[image_allow_ext][]">
											<option value=".gif">gif</option>
											<option value=".jpg"  selected>jpg</option>
											<option value=".jpeg"  selected>jpeg</option>
											<option value=".bmp">bmp</option>
											<option value=".png"  selected>png</option>
										</select>
									</div>
								</div>

								<div class="form-group-separator"></div>
								<div class="form-group">
									<div class="col-sm-4"></div>
									<div class="col-sm-4">
										<a type="submit"
										   class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
										   id="submit-btn">
											<i class="fa-pencil"></i>
											<span><?=__('修改')?></span>
										</a>
									</div>
									<div class="col-sm-4"></div>
								</div>
							</form>
						</div>

						<div class="tab-pane" id="tab-default-logo">
						</div>
                    </div>
                    
                    <ul class="nav tabs-vertical">
						<li  class="active"><a href="#tab-upload" data-toggle="tab"><?=__('上传参数')?></a></li>
                        <li><a href="#tab-default-logo" data-toggle="tab"><?=__('默认图片')?></a></li>
                    </ul>
                
                </div>
            </div>
        
        </div>
    </div>
</div>
<script type="text/javascript">
	var max_upload_file_size = <?= $max_upload_file_size ?>;
</script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
