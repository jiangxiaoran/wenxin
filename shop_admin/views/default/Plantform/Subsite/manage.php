<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="subsite_id" id="subsite_id"  placeholder="<?=__('ID')?>" autocomplete="off" />
                   
               <!--  <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_parent_id"><?=__('父id')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="subsite_parent_id" id="subsite_parent_id"  placeholder="<?=__('父id')?>" autocomplete="off" />
                    </div>
                </div> -->
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_name"><?=__('分站名称')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subsite_name" id="subsite_name"  placeholder="<?=__('分站名称')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_domain"><?=__('分站域名前缀')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subsite_domain" id="subsite_domain"  placeholder="<?=__('分站域名前缀')?>" autocomplete="off" />
                    </div>
                </div>



                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_logo"><?=__('LOGO')?></label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_category_image" data-target="category_image">
                            <input type="hidden" class="form-control" name="subsite_logo" id="subsite_logo" value="<?=$this->img('image.png', true)?>" />
                            <img  src="<?=$this->img('image.png', true)?>"  width="64" height="64"   data-toggle="tooltip" data-container="body" />
                        </a>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_copyright"><?=__('版权')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subsite_copyright" id="subsite_copyright"  placeholder="<?=__('版权')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_template"><?=__('模板')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subsite_template" id="subsite_template"  placeholder="<?=__('模板')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_enable"  title="<?=__('是否启用')?>" data-toggle="tooltip"><?=__('是否启用')?></label>
                    <div class="col-8">
                        <div class="switch">
                            <input name="subsite_enable" id="subsite_enable" type="checkbox" value="1"  data-on-text="<?=__('是')?>" data-off-text="<?=__('否')?>">
                        </div>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_title"><?=__('SEO标题')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subsite_title" id="subsite_title"  placeholder="<?=__('SEO标题')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_keywords"><?=__('SEO关键字')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subsite_keywords" id="subsite_keywords"  placeholder="<?=__('SEO关键字')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_description"><?=__('SEO描述')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subsite_description" id="subsite_description"  placeholder="<?=__('SEO描述')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subsite_des"><?=__('描述')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subsite_des" id="subsite_des"  placeholder="<?=__('描述')?>" autocomplete="off" />
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('modules/plantform/subsite/plantform_subsite')?>"></script>