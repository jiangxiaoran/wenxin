<link rel="stylesheet" href="<?=$this->css('plugins/icheck/skins/all', true)?>">
<style type="text/css">
    
    .content-tab {
        vertical-align: bottom;
        display: inline-block;
    }
    .content-tab li {
        height: 41px;
        line-height: 41px;
        margin-right: 2px;
        position: relative;
        top: 5px;
        z-index: 2;
        vertical-align: top;
        letter-spacing: normal;
        display: inline-block !important;
    }
    .content-tab li a {
        line-height: 20px !important;
        color: #777;
        position: relative;
        display: block;
        height: 41px;
        padding: 7px 20px 8px !important;
        cursor: pointer;
    }
    .content-tab li a.current {
        font-size: 16px !important;
        font-weight: 600 !important;
        cursor: default !important;
        color: #FF4564;
        border-bottom: 1px solid #FF4564;
    }
</style>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-4">
                 
                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?=__('营销')?></a>
                        </li>
                        <li>
                            <?php if( $_REQUEST['activity_type_id'] == '1123' ) { ?>
                            <a href="javascript:;"><?=__('拼团')?></a>
                            <?php } else if( $_REQUEST['activity_type_id'] == '1124' ) { ?>
                                <a href="javascript:;"><?=__('砍价')?></a>
                            <?php } ?>
                        </li>
                        <li>
                            <strong><?=__('活动规则管理')?></strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-8">
                    <div class="title-action pull-right">
                      
                    </div>
                </div>
            </div>
        </section>


        <div class="content-wrap">
            <div class="panel panel-default panel-intro">

                <div class="panel-body">
                    <div class="tab-content">
                          
                       <div class="tab-pane active" id="activity">
                            <div class="wrapper page">
                                <form method="post" enctype="multipart/form-data" name="form1"
                                      class="form-horizontal" id="activity-setting-form">
                                <?php if( $_REQUEST['activity_type_id'] == '1123' ) { ?>
                                    <input type="hidden" name="config_type[]" value="activity"/>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="picture_upload"><?=__('活动BANNER')?></label>
                                        <div class="col-sm-10">
                                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload" data-target="activity[groupbook_banner]">
                                                <input type="hidden" class="form-control" name="activity[groupbook_banner]" id="groupbook_banner" value="<?= (@$data['groupbook_banner']['config_value']) ?>" />
                                                <img src="<?= (@$data['groupbook_banner']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="375" height="130" />
                                            </a>
                                            <p class="help-block">375 * 130, <?=__('移动端使用')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="groupbook_banner_url"><?=__('活动BANNER链接')?></label>

                                        <div class="col-sm-6">
                                            <input id="groupbook_banner_url" name="activity[groupbook_banner_url]"
                                                   value="<?= (@$data['groupbook_banner_url']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="groupbook_rules"><?=__('活动规则')?></label>

                                        <div class="col-sm-6">
                                             <textarea class="ckeditor form-control" name="activity[groupbook_rules]" id="groupbook_rules" rows="4"><?= @$data['groupbook_rules']['config_value'] ?></textarea>
                                            <p class="help-block"></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                <?php } else if( $_REQUEST['activity_type_id'] == '1124' ) { ?>
                                    <input type="hidden" name="config_type[]" value="activity"/>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="picture_upload"><?=__('活动BANNER')?></label>
                                        <div class="col-sm-10">
                                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload" data-target="activity[cutprice_banner]">
                                                <input type="hidden" class="form-control" name="activity[cutprice_banner]" id="cutprice_banner" value="<?= (@$data['cutprice_banner']['config_value']) ?>" />
                                                <img src="<?= (@$data['cutprice_banner']['config_value']) ?>"  data-placeholder="<?=$this->img('image.png', true)?>" width="375" height="130" />
                                            </a>
                                            <p class="help-block">375 * 130, <?=__('移动端使用')?></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>


                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="cutprice_banner_url"><?=__('活动BANNER链接')?></label>

                                        <div class="col-sm-6">
                                            <input id="cutprice_banner_url" name="activity[cutprice_banner_url]"
                                                   value="<?= (@$data['cutprice_banner_url']['config_value']) ?>"
                                                   class="form-control" type="text"/>
                                            <p class="help-block"></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="cutprice_rules"><?=__('活动规则')?></label>

                                        <div class="col-sm-6">
                                             <textarea class="ckeditor form-control" name="activity[cutprice_rules]" id="cutprice_rules" rows="4"><?= @$data['cutprice_rules']['config_value'] ?></textarea>
                                            <p class="help-block"></p>
                                        </div>
                                    </div>
                                    <div class="form-group-separator"></div>
                                <?php } ?>

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <div class="col-sm-2"></div>
                                        <div class="col-sm-6">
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
                        </div>

                    </div>

                </div>


            </div>
        </div>


    </div>
</div>
<script type="text/javascript">
    $('a[type=submit]').click(function () {
        //需要手动更新CKEDITOR字段
        for (instance in CKEDITOR.instances)
            CKEDITOR.instances[instance].updateElement();
        return true;
    });
</script>
<script type="text/javascript" src="<?= $this->js('ckeditor/ckeditor', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('ckeditor/config', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('controllers/config') ?>/.js" charset="utf-8"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>