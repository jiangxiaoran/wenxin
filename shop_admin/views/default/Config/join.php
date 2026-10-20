<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<?php//var_dump($data)?>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-4">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('店铺')?></a>
                        </li>
                        <li>
                            <a href="javascript:;"><?=__('店铺入驻')?></a>
                        </li>

                        <li>
                            <strong><?= __('店铺入驻页面设置') ?></strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-8">
                    <div class="title-action pull-right">

                    </div>
                </div>
            </div>

        </section>


        <div class="panel panel-default">
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal setting-form" >
                    <input type="hidden" name="config_type[]" value="joinin"/>

                    <?php for($i =0 ;$i<1;$i++){?>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="default_store_logo"><?=__('图片')?></label>
                        <div class="col-sm-10">

                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_joinin_slide_<?=$i?>">
                                <input type="hidden" class="form-control" name="joinin[joinin_slide][]" id="joinin_slide_<?=$i?>" value="<?= (@$data['joinin_slide']['config_value'][$i]) ?>" />
                                <img src="<?= (@$data['joinin_slide']['config_value'][$i]) ?>"  width="760" height="160" />
                            </a>
                            <p class="help-block">750 * 300,<?=__('轮播图')?></p>
                        </div>
                    </div>
                    <div class="form-group-separator"></div>
                    <?php }?>

                  

                 <!--   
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
                    </div> -->

                    <div class="form-group">
                        <label class="col-sm-2 control-label"></label>

                        <div class="col-sm-4">
                            <a href="javascript:;" class="btn btn-primary" type="submit" id="submit-btn"><?=__('提交')?></a>
                        </div>
                    </div>


                </form>
            </div>
        </div>

    </div>
</div>


<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script>
