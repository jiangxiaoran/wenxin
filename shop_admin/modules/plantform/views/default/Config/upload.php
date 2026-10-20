<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<?php
$max_upload_file_size =  $data['sys_max_upload_file_size'];

?>
<div class="page-container">
    <div class="main-content">
        <div class="page-title">
            <div class="title-env">
                <p class="description"><?= __('上传设置-网站全局图片、上传等参数设定') ?></p>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                    <input type="hidden" name="config_type[]" value="upload"/>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="image_max_filesize">图片文件大小</label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <input type="text" class="form-control" id="image_max_filesize" name="upload[image_max_filesize]"  value="<?=@$data['image_max_filesize']['config_value']?>" data-rule="required;integer[+]"  />
                                <span class="input-group-addon">KB</span>
                            </div>
                            <p class="help-block">当前服务器环境，最大允许上传 <?= $max_upload_file_size/1024 ?> MB 的文件(1024 KB = 1MB)，您的设置请勿超过该值。
                            </p>
                        </div>
                    </div>

                    <div class="form-group-separator"></div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="image_allow_ext">图片上传类型</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="image_allow_ext" name="upload[image_allow_ext]"  value="<?=@implode(',',$data['image_allow_ext']['config_value'])?>" data-rule="required;"  />
                            <p class="help-block">当前服务器环境，允许gif,jpg,jpeg,bmp,png,swf图片扩展名，多个后缀名间请用半角逗号 "," 隔开。。
                            </p>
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
                                <span>修改</span>
                            </a>
                        </div>
                        <div class="col-sm-4"></div>
                    </div>
                </form>
            </div>
        </div>


        <div class="panel panel-default">
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                    <input type="hidden" name="config_type[]" value="site"/>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="site_logo">PC端LOGO</label>
                        <div class="col-sm-10">
                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_site_logo" data-target="site[site_logo]">
                                <input type="hidden" class="form-control" name="site[site_logo]" id="site_logo" value="<?= (@$data['site_logo']['config_value']) ?>" />
                                <img src="<?= (@$data['site_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('', true)?>/image.png" width="255" height="64" />
                            </a>
                            <p class="help-block">255 * 64</p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="wap_site_logo">移动端LOGO</label>
                        <div class="col-sm-10">
                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_wap_site_logo" data-target="site[wap_site_logo]">
                                <input type="hidden" class="form-control" name="site[wap_site_logo]" id="wap_site_logo" value="<?= (@$data['wap_site_logo']['config_value']) ?>" />
                                <img src="<?= (@$data['wap_site_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="100" height="50" />
                            </a>
                            <p class="help-block">100 * 50, 移动端使用</p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>

                     <div class="form-group">
                        <label class="col-sm-2 control-label" for="admin_logo">管理后台LOGO</label>
                        <div class="col-sm-10">
                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_admin_logo" data-target="site[admin_logo]">
                                <input type="hidden" class="form-control" name="site[admin_logo]" id="admin_logo" value="<?= (@$data['admin_logo']['config_value']) ?>" />
                                <img src="<?= (@$data['admin_logo']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="100" height="100" />
                            </a>
                            <p class="help-block">100 * 100, 移动端使用</p>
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
                                <span>修改</span>
                            </a>
                        </div>
                        <div class="col-sm-4"></div>
                    </div>
                </form>
            </div>
        </div>






    </div>
</div>
<script type="text/javascript">
    var max_upload_file_size = <?= $max_upload_file_size ?>;
</script>


<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
