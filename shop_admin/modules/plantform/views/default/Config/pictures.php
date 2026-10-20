<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">

<div class="page-container">
    <div class="main-content">
        <div class="page-title">
            <div class="title-env">
                <p class="description"><?= __('默认图片设置') ?></p>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                    <input type="hidden" name="config_type[]" value="pictures"/>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="default_user_avatar">默认会员头像</label>
                        <div class="col-sm-10">

                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_default_user_avatar">
                                <input type="hidden" class="form-control" name="pictures[default_user_avatar]" id="default_user_avatar" value="<?= (@$data['default_user_avatar']['config_value']) ?>" />
                                <img src="<?= (@$data['default_user_avatar']['config_value']) ?>"  width="160" height="160" />
                            </a>
                            <p class="help-block">160 * 160,默认会员头像</p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>

                     <div class="form-group">
                        <label class="col-sm-2 control-label" for="default_store_logo">默认店铺标志</label>
                        <div class="col-sm-10">

                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_default_store_logo">
                                <input type="hidden" class="form-control" name="pictures[default_store_logo]" id="default_store_logo" value="<?= (@$data['default_store_logo']['config_value']) ?>" />
                                <img src="<?= (@$data['default_store_logo']['config_value']) ?>"  width="160" height="160" />
                            </a>
                            <p class="help-block">160 * 160,默认店铺标志</p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>


                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="default_image">默认商品图片</label>
                        <div class="col-sm-10">

                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_default_image">
                                <input type="hidden" class="form-control" name="pictures[default_image]" id="default_image" value="<?= (@$data['default_image']['config_value']) ?>" />
                                <img src="<?= (@$data['default_image']['config_value']) ?>"  width="256" height="256" />
                            </a>
                            <p class="help-block">255 * 256,默认商品图片</p>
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


<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
