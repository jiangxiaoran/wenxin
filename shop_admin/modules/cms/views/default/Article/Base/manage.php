<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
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
                <input type="hidden" class="form-control" name="article_id" id="article_id"  placeholder="<?=__('ID')?>" autocomplete="off" />


                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="article_title"><?=__('标题：')?></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="article_title" id="article_title"  placeholder="<?=__('标题')?>" autocomplete="off" />
                    </div>
                    
                </div>


                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="category_id"><?=__('所属分类：')?></label>
                    <div class="col-9">
                        <select name="category_id" id="category_id" class="form-control selectpicker">
                        </select>
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="article_sort"><?=__('排序：')?></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="article_sort" id="article_sort"  placeholder="<?=__('排序,数字越小越靠前')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="article_seo_title"><?=__('SEO标题：')?></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="article_seo_title" id="article_seo_title"  placeholder="<?=__('SEO标题')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="article_seo_keywords"><?=__('SEO关键字：')?></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="article_seo_keywords" id="article_seo_keywords"  placeholder="<?=__('SEO关键字')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="article_seo_description"><?=__('SEO描述：')?></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="article_seo_description" id="article_seo_description"  placeholder="<?=__('SEO描述')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row ">
                    <label class="col-2 col-form-label" for="article_type"><?=__('文章类型：')?></label>
                    <div class="col-9">
                        <label class="col-form-label col-radio-label" title="<?=__('文章')?>" for="article_type_1"><input class="cbr cbr-success form-control" id="article_type_1" name="article_type" value="1" type="radio" checked ><?=__('文章')?></label><label class="col-form-label col-radio-label" title="<?=__('公告')?>" for="article_type_2"><input class="cbr cbr-success form-control" id="article_type_2" name="article_type" value="2" type="radio"  ><?=__('公告')?></label>
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="article_status"><?=__('是否启用：')?></label>

                    <div class="col-9">

                        <label class="col-form-label col-radio-label" title="<?=__('启用')?>" for="article_status_1"><input class="cbr cbr-success form-control" id="article_status_1" name="article_status" value="1" type="radio" checked ><?=__('启用')?></label><label class="col-form-label col-radio-label" title="<?=__('关闭')?>" for="article_status_0"><input class="cbr cbr-success form-control" id="article_status_0" name="article_status" value="0" type="radio"  ><?=__('关闭')?></label>

                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="product_image"><?=__('文章图片：')?></label>
                    <div class="col-9">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="article_image_logo" data-target="article_image">
                            <input type="hidden" class="form-control" name="article_image" id="article_image"
                                   value="" placeholder="<?=__('店铺logo')?>" autocomplete="off"/>
                            <img id='atricle_image_src' src=" "  data-placeholder="" width="100" height="100" /></a>
                    </div>
                    
                </div>



                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="article_content"><?=__('文章内容：')?></label>
                    <div class="col-10">
                        <textarea class="ckeditor" name="article_content" id="article_content" rows="10"></textarea>
                    </div>
                    
                </div>


                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="article_url"><?=__('链接：')?></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="article_url" id="article_url"  placeholder="<?=__('默认为本页面构造的网址')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="article_reply_flag"><?=__('允许评论：')?></label>
                    <div class="col-9">
                        <input id="article_reply_flag" name="article_reply_flag" type="checkbox" value="1" checked="checked" data-on-text="<?=__('是')?>" data-off-text="<?=__('否')?>">
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="article_name"><?=__('文章别名：')?></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="article_name" id="article_name"  placeholder="<?=__('文章别名')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-2 col-form-label" for="article_excerpt"><?=__('文章摘要：')?></label>
                    <div class="col-9">
                        <input type="text" class="form-control" name="article_excerpt" id="article_excerpt"  placeholder="<?=__('文章摘要')?>" autocomplete="off" />
                    </div>
                    
                </div>

            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('bootstrap-select', true)?>"></script>

<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>

<script src="<?=$this->js('modules/cms/article_base')?>"></script>

<script type="text/javascript" src="<?=$this->js('ckeditor/ckeditor', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('ckeditor/config', true)?>"></script>

<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload')?>"></script>

<script>

    $('a[type=submit]').click(function(){
        //需要手动更新CKEDITOR字段
        console.log( CKEDITOR.instances );

        console.log( 11111 );

        for ( instance in CKEDITOR.instances )

            console.log( CKEDITOR.instances );
            CKEDITOR.instances[instance].updateElement();
        return true;
    });
</script>

<script>
    $(function(){

        $('#atricle_image_src').attr('src',$('#article_image').val());

    })
</script>