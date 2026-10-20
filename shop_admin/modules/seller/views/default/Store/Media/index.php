<?php if (!defined('ROOT_PATH')) {
    exit('No Permission');
} ?>
<style>
    .li-drop-default{
        border: 2px solid #b7b7b7;
    }
    .gallery-env .album-images .album-image .video-options {
        float: right;
        width: 25%;
        text-align: right;
        white-space: nowrap;
    }
    .gallery-env .album-images .album-image .video-checkbox {
        position: absolute;
        right: 17px;
        top: 15px;
        z-index: 5;
    }
    .gallery-env .album-images .album-image .time {
        position: absolute;
        left: 5px;
        bottom: 30px;
        font-size: 12px;
        padding: 2px 8px;
        background: rgba(0,0,0,.7);
        z-index: 999;
        color: #ffffff;
        border-radius: 1px;
    }
    .gallery-env .album-images .album-image .time i {
        display: inline-block;
        vertical-align: middle;
        background: url(<?=$this->img?>/video-play.png);
        width: 9px;
        height: 9px;
        background-size: 100%;
         background-position: 51% 50%; 
        background-repeat: no-repeat;
        margin-right: 2px;
        margin-top: -2px;position: 
    }
    .upload-progress-bar {
        width:100%;
        display:none;
        -webkit-border-radius:5px;
        -moz-border-radius:5px;
        border-radius:5px;
       
    }
    .uploading-flash .upload-progress-bar {
        display:block
    }
    .upload-progress-bar .title {
        font-size:18px;
        line-height:40px;
        text-align:center
    }
    .upload-progress-bar .title span {
        color:#669f00
    }
    .upload-progress-bar .upload-ing-tip-icon {
        width:24px;
        height:18px;
        display:inline-block;
        margin-right:5px;
        overflow:hidden;
        vertical-align:-4px;
    }
    .upload-progress-bar .progress-bar {
        width:85%;
        height:8px;
        position:relative;
        -webkit-border-radius:2px;
        -moz-border-radius:2px;
        border-radius:2px;
        background-color:#008000;
        margin-top: 5px;
    }
    .upload-progress-bar .progress-bar .progress {
        overflow:hidden;
        -webkit-border-radius:2px;
        -moz-border-radius:2px;
        border-radius:2px;
        float:left;
        height:8px
    }
    .upload-progress-bar .progress-bar-tip {
       
        color:#008000;
        float: left;
    }
    .progress-bar-box .cancel i {
        padding-top:-2px;
        overflow:hidden;
        float:left
    }
    .progress-bar-box .cancel span {
        overflow:hidden;
        float:left
    }
    .progress-bar-status {
        line-height:30px
    }
    .progress-bar-status span {
        padding-right:40px
    }
    .upload-progress-ing-bar .progress-bar .progress {
        background-color:transparent;
        background-image:-webkit-linear-gradient(left,#019eeb,#008000);
        background-image:-moz-linear-gradient(left,#019eeb,#008000);
        background-image:-o-linear-gradient(left,#019eeb,#008000);
        background-image:-ms-linear-gradient(left,#019eeb,#008000);
        background-image:linear-gradient(left,#019eeb,#008000);
        -webkit-border-radius:5px;
        -moz-border-radius:5px;
        border-radius:5px;
        filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#019eeb',endColorstr='#008000',grandientType=1);
        -ms-filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#019eeb',endColorstr='#008000',grandientType=1)
    }
    .upload-progress-ing-bar .progress-bar-tip {
        
    }
    .upload-progress-ing-bar .upload-tip {
        line-height:18px;
        color:#999
    }
    .upload-progress-over-bar .upload-tip {
        font-size:20px;
        line-height:24px;
        color:#008000
    }
    .upload-progress-over-bar .progress-bar .progress {
        background-color:#008000
    }
    .upload-progress-over-bar .progress-bar-tip {
        right:-16px
    }
    
    /**
     *  调整一下图片样式文件css
    **/
    .gallery-env .album-images .album-image .thumb img {
    display: block;
    margin: 0;
    line-height: 1;
    width: 100%;
    margin: auto;
    max-height: 100px;
    opacity: 0;
    }
    .gallery-env .album-images .album-image {
    position: relative;
    padding: 10px;
    background: #fff;
    margin-bottom: 20px;
    width: 100%;
    height: 150px;
   }

   .gallery-env .album-images .album-image .thumb {
    position: relative;
    display: block;
    margin-bottom: 10px;
    z-index: 2;
    height: 100px;
    background-repeat: no-repeat;
    margin: auto;
    background-size: contain;
    background-position: bottom;
    width: 100%;
    background-image: url(https://shop.xunyoutest.com/image.php/shop/data/upload/media/store/42/image/20200515/1589536455525240.jpg);
    }

</style>

<script type="text/javascript" src="<?= $this->js('jquery-ui.min', true) ?>"></script>

<script type="text/javascript">

var  inputmaxnum = "<?=  i('num') >0 ? i('num') : 0  ?>" ;

</script>


<?php if( s('media') == 'video') : ?>
<link rel="stylesheet" type="text/css" href="<?=$this->css('plugins/video/video-js.min',true)?>" />
<div class="page-container">
    <div class="main-content">
        <section class="gallery-env">
            <div class="row">
                <!-- Gallery Album Optipns and Images -->
                <div class="col-sm-9 gallery-right">
                    <!-- Album Header -->
                    <div class="row form-inline">
                        <form class="form-inline title-form" id="grid-search-form">
                            <div class="col-sm-12">

                                <div class="form-group">
                                    <input type="text" id="video_name" name="video_name" class="form-control" placeholder="视频标题"   autocomplete="off" >
                                </div>
                                <div class="form-group">
                                    <a href="javascript:;" class="btn btn-secondary btn-single" data-color="blue" data-style="slide-left" id="search"><i class="fa fa-search" aria-hidden="true"></i> 查询</a>
                                </div>

                                <div class="btn-group  pull-right">
                                    <button type="button" class="btn btn-default" id="btn-add"><i class="fa fa-plus-circle" aria-hidden="true"></i> <?=__('上传视频')?></button>
                                    <a class="btn btn-default btn-single" id="btn-refresh"><i class="fa fa-refresh" aria-hidden="true"></i> <?=__('刷新')?></a>
                            
                                </div>
                            </div>
                        </form>
                    </div>

                    <div id="media-lists">
                    <!-- Album Images -->
                        <div class="album-images row">

                            <!-- Album Image -->
                           <!--  <div @click="selectCheckbox(item.media_id)" v-for="item in items" :id="'image-div-' + item.media_id" class="media-image col-md-3 col-sm-4 col-xs-6"
                                 :data-media_name="item.media_name"
                                 :data-media_desc="item.media_desc"
                                 :data-url="item.url"
                                 :data-media_id="item.media_id">

                                <div class="album-image">
                                    <a href="javascript:void(0)" class="thumb" data-action="edit">
                                        <img :data-original="item.url" :src="item.url" class="img-responsive"/>
                                    </a>

                                    <a href="javascript:void(0)" class="name">
                                        <span v-text="item.media_name"></span>
                                        <em v-text="item.media_desc"></em>
                                    </a>

                                    <div class="image-options ">
                                        <a href="javascript:void(0)" :data-media_id="item.media_id" data-action="edit"><i class="fa-pencil"></i></a>
                                        <a href="javascript:void(0)" :data-media_id="item.media_id" data-action="trash"><i class="fa-trash"></i></a>
                                    </div>

                                    <div class="image-checkbox">
                                        <input type="checkbox" class="cbr" :data-media_id="item.media_id" />
                                    </div>
                                </div>
                            </div> -->

                        </div>
                        <button id="loadMore" class="hide btn btn-white btn-block">
                            <i class="fa-bars"></i>
                            加载更多
                        </button>
                    </div>
                    <div class="row">
                       <!--  <ul class="pagination center-block" >
                            <li v-show="page!=1" @click="page-- && goto(page)" ><a href="javascript:void(0)">上一页</a></li>
                            <li v-for="index in pages" @click="goto(index)" :class="{'active':page == index}" :key="index">
                                <a href="javascript:void(0)" v-text="index"></a>
                            </li>
                            <li v-show="total!=page&&total!=0 " @click="page++ && goto(page++)"><a href="javascript:void(0)" >下一页</a></li>
                        </ul> -->
                    </div>

                </div>
                
                <!-- Gallery Sidebar -->
                <div class="col-sm-3 gallery-left ">

                    <div class="gallery-sidebar" id="gallery-sidebar">

                        <a href="javascript:void(0)" id="admin-gallery"  title="分类管理" class="btn btn-block btn-secondary btn-icon btn-icon-standalone btn-icon-standalone-right">
                            <i class="fa fa-plus"></i>
                            <span><?= __('视频分类管理') ?></span>
                        </a>

                        <ul class="list-unstyled">
                            <?php
                            $default_gallery_id = 0;
                            foreach ($data['gallery_rows'] as $k => $row): ?>
                                <li data-gallery_id="<?= $row['gallery_id'] ?>" class="media-li <?= ($row['gallery_is_default'] && $default_gallery_id = $row['gallery_id']) ? 'active' : '' ?>">
                                    <a href="javascript:void(0)">
                                        <i class="<?= $row['gallery_is_default'] ? 'fa-folder-open-o' : 'fa-folder-o' ?>"></i>
                                        <span><?= $row['gallery_name'] ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            <li data-gallery_id="0" class="media-li <?= ($default_gallery_id == 0) ? 'active' : '' ?>">
                                <a href="javascript:void(0)">
                                    <i class="<?= $default_gallery_id == 0 ? 'fa-folder-open-o' : 'fa-folder-o' ?>"></i>
                                    <span>未分类</span>
                                </a>
                            </li>
                        </ul>
                        <form id="upload_form">
                            <input type="hidden" id="gallery_id" name="gallery_id" value="1">
                        </form>
                    </div>
                </div>

            </div>
        </section>

        <div class="modal" id="upload-video-modal" style="display: none;background: #ffffff;padding-top:20px">
            <div class="upload-box">
                <div class="box-main col-sm-12">
                    <form  id="media-form" name="manage-form" class="form-horizontal">
                        <input type="hidden" name="media_url" id="media_url" value="">
                        <input type="hidden" name="media_domain" id="media_domain" value="">
                        <input type="hidden" name="media_path" id="media_path" value="">
            
                        <div class="form-group">
                            
                            <label class="col-xs-2 control-label" for="store_tel">视频上传</label>
                            <div class="col-xs-10">
                                <div class="upload-btn">
                                    <div class="btn btn-default btn-primary J_choosePic active" id="upload-video">本地视频上传</div>
                                    <p>大小不超过50M,视频长度不超过90s,支持mp4等视频格式,禁止包含色情内容</p>
                                </div>
                                <div class="upload-progress" style="display: none;">
                                    <div class="title" style="width: 85%;text-align: center;">当前上传：<span data-upload-info="filename" ></span></div>
                                    <div class="upload-progress-bar clearfix upload-progress-over-bar" data-upload-info="content" style="display: block;">
                            
                                        <div class="upload-tip" data-upload-info="tip"></div>
                                        <div class="progress-bar-box clearfix">
                                            <div class="progress-bar fl">
                                                <span class="progress videoLoading-end" style="width: 0%;" data-upload-info="progress"></span>
                                            </div>
                                            <div class="progress-bar-tip" style="left: auto; right: -16px;" data-upload-info="percent"></div>
                                            <a href="javascript:void(0);" id="cancel" class="cancel fr">
                                                <i>×</i><span>取消</span>
                                            </a>
                                        </div>
                                        <div class="progress-bar-status">
                                            <span data-upload-info="speed" data-private-display="" style="display: none;"></span>
                                            <span data-upload-info="finished" ></span>
                                            <span data-upload-info="remain" data-private-display="" style="display: none;"></span>
                                        </div>
                                    </div>
                                </div>
                                

                            </div>

                        </div>

                        <div class="form-group">
                            <label class="col-xs-2 control-label" for="media_name">视频标题</label>
                            <div class="col-xs-10">
                                <input type="text" class="form-control n-valid" name="media_name" id="media_name" value="" placeholder="标题" autocomplete="off" required="" aria-required="true">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-xs-2 control-label" for="media_desc">视频简介</label>
                            <div class="col-xs-10">
                               <textarea class="form-control autogrow" style="min-height: 80px; overflow: hidden; word-wrap: break-word; resize: horizontal; height: 80px;width: 100%" name="media_desc" id="media_desc"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-xs-2 control-label" for="media_image"><?=__('视频封面')?></label>
                            <div class="col-xs-10">
                                <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="media_image_upload_btn" data-target="media_image">
                                    <input type="hidden" class="form-control" name="media_image" id="media_image"
                                        value="" placeholder="封面" autocomplete="off"/>
                                    <img id='media_image_src' src=""  width="100" height="100" /></a>
                                    <p>文件仅支持JPG、PNG、GIF格式，建议尺寸为320 * 240，大小不超过1M</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-2"></div>
                            <div class="col-sm-2">
                                <a type="submit" class="btn btn-primary" id="media-submit-btn">
                        
                                    <span>确认上传</span>
                                </a>
                            </div>
                            <div class="col-sm-2">
                                <a href="javascript:;" class="btn" id="media-back-btn" style="border: 1px solid #999999;color: #666666">
                                    <span>返回视频列表</span>
                                </a>
                            </div>
                             
                        </div>

                    </form>
                </div>


            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="gallery-video-modal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-body">

                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label for="field-1" class="control-label"><?= __('标题') ?></label>

                            <input type="text" class="form-control" id="field-1" placeholder="<?= __('输入视频标题') ?>">
                        </div>

                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label for="field-2" class="control-label"><?= __('描述') ?></label>

                            <textarea class="form-control autogrow" id="field-2" placeholder="<?= __('输入图片的描述') ?>" style="min-height: 80px;"></textarea>
                        </div>

                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label class="control-label" for="media_image"><?=__('封面')?></label>
                            <div>
                                <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="video_upload_btn_field" data-target="field-3">
                                    <input type="hidden" class="form-control" id="field-3"
                                        value="" placeholder="封面" autocomplete="off"/>
                                    <img id="field-4" src=""  width="100" height="100" /></a>
                            </div>
                            <p>文件仅支持JPG、PNG、GIF格式，建议尺寸为320 * 240，大小不超过1M</p>
                        </div>


                    </div>
                </div>

            </div>

            <div class="modal-footer modal-gallery-top-controls">
                <button type="button" class="btn btn-xs btn-white" data-dismiss="modal"><?= __('关闭') ?></button>
                <button type="button" class="hide btn btn-xs btn-info"><?= __('裁剪图片') ?></button>
                <button type="button" id="btn-save-media" class="btn btn-xs btn-secondary"><?= __('保存') ?></button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="media-play-modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <video class="video-js vjs-big-play-centered">
                </video>
                <div class="modal-footer modal-gallery-top-controls">
                    <button type="button" class="btn btn-xs btn-white" data-dismiss="modal"><?= __('关闭') ?></button>
                </div>

            </div>
        </div>
    </div>
</div>

<?php $this->lazyJs('plugins/video/video.min',true) ?>
<script type="text/javascript">
    var media_type = 'video';
</script>


<?php elseif( s('media') == 'videoLocal') : ?>
   






<link rel="stylesheet" type="text/css" href="<?=$this->css('plugins/video/video-js.min',true)?>" />
<div class="page-container">
    <div class="main-content">




        <div class="modal" id="upload-video-modal" style="background: #ffffff;padding-top:20px; display: block;">
            <div class="upload-box">
                <div class="box-main col-sm-12">
                    <form  id="media-form" name="manage-form" class="form-horizontal">
                        <input type="hidden" name="media_url" id="media_url" value="">
                        <input type="hidden" name="media_domain" id="media_domain" value="">
                        <input type="hidden" name="media_path" id="media_path" value="">
            
                        <div class="form-group">
                            
                            <label class="col-xs-2 control-label" for="store_tel">视频上传</label>
                            <div class="col-xs-10">
                                <div class="upload-btn">
                                    <div class="btn btn-default btn-primary J_choosePic active" id="upload-video">本地视频上传</div>
                                    <p>大小不超过50M,视频长度不超过90s,支持mp4等视频格式,禁止包含色情内容</p>
                                </div>
                                <div class="upload-progress" style="display: none;">
                                    <div class="title" style="width: 85%;text-align: center;">当前上传：<span data-upload-info="filename" ></span></div>
                                    <div class="upload-progress-bar clearfix upload-progress-over-bar" data-upload-info="content" style="display: block;">
                            
                                        <div class="upload-tip" data-upload-info="tip"></div>
                                        <div class="progress-bar-box clearfix">
                                            <div class="progress-bar fl">
                                                <span class="progress videoLoading-end" style="width: 0%;" data-upload-info="progress"></span>
                                            </div>
                                            <div class="progress-bar-tip" style="left: auto; right: -16px;" data-upload-info="percent"></div>
                                            <a href="javascript:void(0);" id="cancel" class="cancel fr">
                                                <i>×</i><span>取消</span>
                                            </a>
                                        </div>
                                        <div class="progress-bar-status">
                                            <span data-upload-info="speed" data-private-display="" style="display: none;"></span>
                                            <span data-upload-info="finished" ></span>
                                            <span data-upload-info="remain" data-private-display="" style="display: none;"></span>
                                        </div>
                                    </div>
                                </div>
                                

                            </div>

                        </div>

                        <div class="form-group">
                            <label class="col-xs-2 control-label" for="media_name">视频标题</label>
                            <div class="col-xs-10">
                                <input type="text" class="form-control n-valid" name="media_name" id="media_name" value="" placeholder="标题" autocomplete="off" required="" aria-required="true">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-xs-2 control-label" for="media_desc">视频简介</label>
                            <div class="col-xs-10">
                               <textarea class="form-control autogrow" style="min-height: 80px; overflow: hidden; word-wrap: break-word; resize: horizontal; height: 80px;width: 100%" name="media_desc" id="media_desc"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-xs-2 control-label" for="media_image"><?=__('视频封面')?></label>
                            <div class="col-xs-10">
                                <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="media_image_upload_btn" data-target="media_image">
                                    <input type="hidden" class="form-control" name="media_image" id="media_image"
                                        value="" placeholder="封面" autocomplete="off"/>
                                    <img id='media_image_src' src=""  width="100" height="100" /></a>
                                    <p>文件仅支持JPG、PNG、GIF格式，建议尺寸为320 * 240，大小不超过1M</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-2"></div>
                            <div class="col-sm-2">
                                <a type="submit" class="btn btn-primary" id="media-submit-btn">
                        
                                    <span>确认上传</span>
                                </a>
                            </div>
                           
                             
                        </div>

                    </form>
                </div>


            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="gallery-video-modal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-body">

                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label for="field-1" class="control-label"><?= __('标题') ?></label>

                            <input type="text" class="form-control" id="field-1" placeholder="<?= __('输入视频标题') ?>">
                        </div>

                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label for="field-2" class="control-label"><?= __('描述') ?></label>

                            <textarea class="form-control autogrow" id="field-2" placeholder="<?= __('输入图片的描述') ?>" style="min-height: 80px;"></textarea>
                        </div>

                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label class="control-label" for="media_image"><?=__('封面')?></label>
                            <div>
                                <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="video_upload_btn_field" data-target="field-3">
                                    <input type="hidden" class="form-control" id="field-3"
                                        value="" placeholder="封面" autocomplete="off"/>
                                    <img id="field-4" src=""  width="100" height="100" /></a>
                            </div>
                            <p>文件仅支持JPG、PNG、GIF格式，建议尺寸为320 * 240，大小不超过1M</p>
                        </div>


                    </div>
                </div>

            </div>

            <div class="modal-footer modal-gallery-top-controls">
                <button type="button" class="btn btn-xs btn-white" data-dismiss="modal"><?= __('关闭') ?></button>
                <button type="button" class="hide btn btn-xs btn-info"><?= __('裁剪图片') ?></button>
                <button type="button" id="btn-save-media" class="btn btn-xs btn-secondary"><?= __('保存') ?></button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="media-play-modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <video class="video-js vjs-big-play-centered">
                </video>
                <div class="modal-footer modal-gallery-top-controls">
                    <button type="button" class="btn btn-xs btn-white" data-dismiss="modal"><?= __('关闭') ?></button>
                </div>

            </div>
        </div>
    </div>
</div>

<?php $this->lazyJs('plugins/video/video.min',true) ?>
<script type="text/javascript">
    var media_type = 'videoLocal';
</script>








<?php else: ?>
<div class="page-container">
    <div class="main-content">
        <section class="gallery-env">

            <div class="row">

                <!-- Gallery Album Optipns and Images -->
                <div class="col-sm-9 gallery-right">

                    <!-- Album Header -->
                    <div class="album-header">
                        <h2><?= __('全部图片') ?></h2>

                        <ul class="album-options list-unstyled list-inline">
                            <li>
                                <a href="javascript:void(0)" id="compare">
                                    <i class="fa-download"></i>
                                    <?= __('同步图片') ?>
                                </a>
                            </li>
                            <li>
                                <input type="checkbox" class="cbr" id="select-all"/>
                                <label for="select-all"><?= __('全选') ?></label>
                            </li>
                            <li>
                                <a href="javascript:void(0)" id="upload_img">
                                    <i class="fa-upload"></i>
                                    <?= __('添加图片') ?>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0)" data-action="sort">
                                    <i class="fa-arrows"></i>
                                    <?= __('重新排序') ?>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0)" data-action="move">
                                    <i class="fa-edit"></i>
                                    <?= __('移动分类') ?>
                                </a>
                            </li>
                            <li class="hide">
                                <a href="javascript:void(0)" data-action="edit">
                                    <i class="fa-edit"></i>
                                    <?= __('编辑') ?>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0)" data-action="trash">
                                    <i class="fa-trash"></i>
                                    <?= __('删除') ?>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Sorting Information -->
                    <div class="album-sorting-info album-sorting-div">
                        <div class="album-sorting-info-inner album-sorting-div-inner clearfix">
                            <a href="javascript:void(0)" id="save-sort" class="btn btn-secondary btn-xs btn-single btn-icon btn-icon-standalone pull-right"
                               data-action="sort">
                                <i class="fa-save"></i>
                                <span><?= __('保存') ?></span>
                            </a>

                            <i class="fa-arrows-alt"></i>
                            <?= __('拖拽排序') ?>
                        </div>
                    </div>

                    <!-- Sorting Information -->
                    <div class="album-sorting-info album-move-div">
                        <div class="album-sorting-info-inner album-move-div-inner clearfix">
                            <i class="fa-arrows-alt"></i>
                            将图片点击拖动到想要移动到的分类下。
                        </div>
                    </div>

                    <div id="media-lists">
                    <!-- Album Images -->
                        <div class="album-images row">

                            <!-- Album Image -->
                            <!--<div @click="selectCheckbox(item.media_id)" v-for="item in items" :id="'image-div-' + item.media_id" class="media-image col-md-3 col-sm-4 col-xs-6"
                                 :data-media_name="item.media_name"
                                 :data-media_desc="item.media_desc"
                                 :data-url="item.url"
                                 :data-media_id="item.media_id">

                                <div class="album-image">
                                    <a href="javascript:void(0)" class="thumb" data-action="edit">
                                        <img :data-original="item.url" :src="item.url" class="img-responsive"/>
                                    </a>

                                    <a href="javascript:void(0)" class="name">
                                        <span v-text="item.media_name"></span>
                                        <em v-text="item.media_desc"></em>
                                    </a>

                                    <div class="image-options ">
                                        <a href="javascript:void(0)" :data-media_id="item.media_id" data-action="edit"><i class="fa-pencil"></i></a>
                                        <a href="javascript:void(0)" :data-media_id="item.media_id" data-action="trash"><i class="fa-trash"></i></a>
                                    </div>

                                    <div class="image-checkbox">
                                        <input type="checkbox" class="cbr" :data-media_id="item.media_id" />
                                    </div>
                                </div>
                            </div>-->




                        </div>
                        <button id="loadMore" class="hide btn btn-white btn-block">
                            <i class="fa-bars"></i>
                            加载更多
                        </button>
                    </div>
                    <div class="row">
                        <!--<ul class="pagination center-block" >
                            <li v-show="page!=1" @click="page-- && goto(page)" ><a href="javascript:void(0)">上一页</a></li>
                            <li v-for="index in pages" @click="goto(index)" :class="{'active':page == index}" :key="index">
                                <a href="javascript:void(0)" v-text="index"></a>
                            </li>
                            <li v-show="total!=page&&total!=0 " @click="page++ && goto(page++)"><a href="javascript:void(0)" >下一页</a></li>
                        </ul>-->
                    </div>

                </div>
                <!-- Gallery Sidebar -->
                <div class="col-sm-3 gallery-left ">

                    <div class="gallery-sidebar" id="gallery-sidebar">

                        <a href="javascript:void(0)" id="admin-gallery"  title="类管理" class="btn btn-block btn-secondary btn-icon btn-icon-standalone btn-icon-standalone-right">
                            <i class="fa fa-plus"></i>
                            <span><?= __('图片分类管理') ?></span>
                        </a>

                        <ul class="list-unstyled">
                            <?php
                            $default_gallery_id = 0;
                            foreach ($data['gallery_rows'] as $k => $row): ?>
                                <li data-gallery_id="<?= $row['gallery_id'] ?>" class="media-li <?= ($row['gallery_is_default'] && $default_gallery_id = $row['gallery_id']) ? 'active' : '' ?>">
                                    <a href="javascript:void(0)">
                                        <i class="<?= $row['gallery_is_default'] ? 'fa-folder-open-o' : 'fa-folder-o' ?>"></i>
                                        <span><?= $row['gallery_name'] ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            <li data-gallery_id="0" class="media-li <?= ($default_gallery_id == 0) ? 'active' : '' ?>">
                                <a href="javascript:void(0)">
                                    <i class="<?= $default_gallery_id == 0 ? 'fa-folder-open-o' : 'fa-folder-o' ?>"></i>
                                    <span>未分类</span>
                                </a>
                            </li>
                        </ul>
                        <form id="upload_form">
                            <input type="hidden" id="gallery_id" name="gallery_id" value="1">
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

</div>


<!-- Gallery Modal Image -->
<div class="modal fade" id="gallery-image-modal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-gallery-image">
                <img src="<?= $this->img('album-image-full.jpg') ?>" class="img-responsive"/>
            </div>

            <div class="modal-body">

                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label for="field-1" class="control-label"><?= __('标题') ?></label>

                            <input type="text" class="form-control" id="field-1" placeholder="<?= __('输入图片标题') ?>">
                        </div>

                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label for="field-2" class="control-label"><?= __('描述') ?></label>

                            <textarea class="form-control autogrow" id="field-2" placeholder="<?= __('输入图片的描述') ?>" style="min-height: 80px;"></textarea>
                        </div>

                    </div>
                </div>

            </div>

            <div class="modal-footer modal-gallery-top-controls">
                <button type="button" class="btn btn-xs btn-white" data-dismiss="modal"><?= __('关闭') ?></button>
                <button type="button" class="hide btn btn-xs btn-info"><?= __('裁剪图片') ?></button>
                <button type="button" id="btn-save-media" class="btn btn-xs btn-secondary"><?= __('保存') ?></button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal_upload">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span
                            class="sr-only"><?= __('关闭') ?></span></button>
                <h4 class="modal-title">上传图片</h4>
            </div>
            <form id="upload_form">
                <input type="hidden" name="gallery_id" id="gallery_id" />
            </form>
            <div class="modal-body">
                <form class="form-inline">
                    <div class="form-inline">
                        <label class="control-label">网络图片：</label>
                        <input type="text" class="form-control" id="pic_url" style="margin:0 10px;width:400px"
                               placeholder="请贴入网络图片地址" autocomplete="off"/>
                        <button type="button" class="btn btn-primary" onclick="getPicUrl()">提取</button>
                    </div>
                    <div class="form-inline clearfix" style="margin:15px 0 0">
                        <label class="control-label" style="float:left">本地图片：</label>
                        <div id="photos_area" class="photos_area">
                            <a class="cover_btn picture_cover_btn picture_upload_add" id="cover_btn_big"><span>+</span></a>
                        </div>
                    </div>
                    <div class="controls preview-container"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?= __('关闭') ?></button>
                <button type="button" class="btn btn-primary upload_complete">上传完成</button>
            </div>
        </div>
    </div>
</div>

<!-- Gallery Delete Image (Confirm)-->
<div class="modal fade" id="gallery-image-delete-modal" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title"><?= __('确定删除图片') ?></h4>
            </div>

            <div class="modal-body">
                
                <?= __('你确定要删除这张图片吗?') ?>?

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-white" data-dismiss="modal"><?= __('关闭') ?></button>
                <button type="button" class="btn btn-danger btn-delete"><?= __('删除') ?></button>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    var media_type = 'image';
</script>
<?php endif;?>

<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript" src="<?= $this->js('video-upload') ?>"></script>
<script type="text/javascript" src="<?= $this->js('vue.min', true) ?>"></script>
<?php $this->lazyJs('modules/seller/store/lists_store_media') ?>

