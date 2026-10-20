<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">

<div class="page-container">
	<div class="main-content">
	<section class="content-header">
                     <div class="row">
                        <div class="col-sm-8">
                          
                           <ol class="breadcrumb">
                               <li> <a href="javascript:;"><?=__('设置')?></a> </li>
							   <li> <a href="javascript:;"><?=__('接口设置')?></a> </li>
                               <li>
                                   <strong> <?=__('API设置')?></strong>
                               </li>
                           </ol>
                       </div>
                       <div class="col-sm-8">
                           <div class="title-action pull-right">
            

                           </div>
                       </div>
                     </div>
					 <p class="description"> &nbsp; &nbsp;<?=__('只设置一个用户中心KEY, 独立系统通过用户中心key，同步所有API数据')?></p>
              </section>


		

		<div class="row">
			<div class="col-sm-12">
				<div class="panel panel-default manage-edit-box">
					
					<div class="panel-body">
						<form method="post" enctype="multipart/form-data" id="site-passport-setting-form" name="site-passport-setting-form" class="form-horizontal config-form">
							<input type="hidden" name="config_type[]" value="passport"/>
							<input type="hidden" name="config_type[]" value="site"/>

							
							

							<div class="form-group">
								<div class="col-sm-2 col-lg-2"></div>
								<label class="col-sm-2 control-label" for="passport_app_url">URL</label>

								<div class="col-sm-6 col-lg-4 ">
									<input class="form-control" name="passport[passport_app_url]" id="passport_app_url" value="<?= Base_ConfigModel::getConfig('passport_app_url') ?>"/>
								</div>
							</div>
							

							<div class="form-group">
								<div class="col-sm-2 col-lg-2"></div>
								<label class="col-sm-2 control-label" for="passport_app_key">KEY</label>

								<div class="col-sm-6 col-lg-4 ">
									<input class="form-control" name="passport[passport_app_key]" id="passport_app_key" value="<?= Base_ConfigModel::getConfig('passport_app_key') ?>"/>
								</div>
							</div>


                            

                            <div class="form-group">
                            	<div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="qrcode_url"><?=__('二维码生成网址')?></label>

                                <div class="col-sm-6 col-lg-4 ">
                                    <input class="form-control" name="site[qrcode_url]" id="qrcode_url" value="<?= Base_ConfigModel::getConfig('qrcode_url', Zero_Registry::get('base_url') . '/shop/api/qrcode.php') ?>"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="api_broadcast_key">腾讯直播KEY</label>

                                <div class="col-sm-6 col-lg-4 ">
                                    <input class="form-control" name="passport[api_broadcast_key]" id="api_broadcast_key" value="<?= Base_ConfigModel::getConfig('api_broadcast_key') ?>"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="api_broadcast_push_url">腾讯直播推流网址</label>

                                <div class="col-sm-6 col-lg-4 ">
                                    <input class="form-control" name="passport[api_broadcast_push_url]" id="api_broadcast_push_url" value="<?= Base_ConfigModel::getConfig('api_broadcast_push_url') ?>"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="api_broadcast_play_url">腾讯直播播放网址</label>

                                <div class="col-sm-6 col-lg-4 ">
                                    <input class="form-control" name="passport[api_broadcast_play_url]" id="api_broadcast_play_url" value="<?= Base_ConfigModel::getConfig('api_broadcast_play_url') ?>"/>
                                </div>
                            </div>

                            <div class="form-group hide">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="ali_oss_id">阿里云OSS_Id</label>

                                <div class="col-sm-6 col-lg-4 ">
                                    <input class="form-control" name="passport[ali_oss_id]" id="ali_oss_id" value="<?= Base_ConfigModel::getConfig('ali_oss_id') ?>"/>
                                </div>
                            </div>

                            <div class="form-group hide">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="ali_oss_secrect">阿里云OSS_Secrect</label>

                                <div class="col-sm-6 col-lg-4 ">
                                    <input class="form-control" name="passport[ali_oss_secrect]" id="ali_oss_secrect" value="<?= Base_ConfigModel::getConfig('ali_oss_secrect') ?>"/>
                                </div>
                            </div>

                            <div class="form-group hide">
                                <div class="col-sm-2 col-lg-2"></div>
                                <label class="col-sm-2 control-label" for="ali_oss_bucket">阿里云OSS_Bucket</label>

                                <div class="col-sm-6 col-lg-4 ">
                                    <input class="form-control" name="passport[ali_oss_bucket]" id="ali_oss_bucket" value="<?= Base_ConfigModel::getConfig('ali_oss_bucket','shop-img') ?>"/>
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
<script type="text/javascript">
</script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
