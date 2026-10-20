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

    input[type="checkbox"] {
        position: absolute;
        clip: rect(0, 0, 0, 0);
    }

    input[type='checkbox'] + label {
        display: block;
        height: 30px;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.428571429;
        /*color: #009aff;*/
        border: 1px solid #ccc;
        text-align: center;
        float: left;
        margin-right: 10px;
        cursor: pointer;
        border-radius: 2px;
    }

    input[type='checkbox']:checked + label {
        /*border: 1px solid #009aff;*/
        background-color: #337ab7;
        color: #fff;
        border-radius: 2px;
        font-weight: 500;
    }
</style>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-4">

                    <ol class="breadcrumb">
                        <li>
                            <a href="index.html"><?=__('营销')?></a>
                        </li>
                        <li>
                            <strong><?=__('分享有礼')?></strong>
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
                                <form method="post" enctype="multipart/form-data" name="form1" class="form-horizontal" id="activity-setting-form">
                                <div class="form-group flex-row "> 
                                    <label class="col-sm-3  control-label" for="fenxiaotype"data-toggle="tooltip"><?=__('是否开启分享送券')?></label>
                                    <div class="col-sm-9 switch">
                                        <div  class="item-sm" style="display:block;width: 400px;">
                                            <label class="col-sm-2 control-label col-item-1" for="share_type1" >
                                            <input id="share_type1" name="share_type" <?php  if($data['share_array']["share_type"] ==1){ ?>checked <?php } ?>   type="radio" value="1" >
                                            <?=__('是')?>
                                            </label>
                                            <label class="col-sm-2 control-label col-item-1" for="share_type2" >
                                            <input id="share_type2" name="share_type" <?php  if($data['share_array']["share_type"] ==2){ ?>checked <?php } ?>   type="radio" value="2" >
                                            <?=__('否')?>
                                            </label>
                                          
                                         </div>
                                
                                    </div>
                                 
                                </div>
                                <div class="form-group flex-row ">
                                    <label class="col-sm-3  control-label" for="fenxiaotype"data-toggle="tooltip"><?=__('优惠券类型')?></label>
                                        <div class="col-sm-9 switch">
                                            <div  class="item-sm" style="display:block;width: 910px; margin-left: -17px;">
                                            <label class="col-sm-2 control-label col-item-1" for="redenvelopes_type1" >
                                            <input id="redenvelopes_type1" name="redenvelopes_type" checked  type="radio" value="1" >
                                            <?=__('通用平台红包')?>

                                            </label>
                                          
                                         </div>
                                     </div>
                                </div>
                                <div class='form-group flex-row'>
                                            <label class='col-sm-3  control-label' for='redenvelopes_one'><?=__('通用平台红包选择')?>:</label>
                                     <select style="margin-left: 30px;" class='selectpicker select-text' name="redenvelopes_one" id="redenvelopes_one">
                                                <option value=' '><?=__('读取平台红包')?></option>
                                                <?php foreach($data['redenvelopes_one'] as $k=>$v ) { ?>
                                                <option  <?php  if($data['share_array']["redenvelopes_one"] ==$v['activity_id']){ ?> selected <?php } ?> value="<?=$v['activity_id']?>"><?=$v['activity_title']?>&nbsp;&nbsp;&nbsp;<?=__('满')?><?=$v['activity_rule']['requirement']['buy']['subtotal']?><?=__('减')?><?=$v['activity_rule']['redenvelopes_price']?></option>
                                                <?php } ?>
                                            </select>
                                </div>

                                <div class='form-group flex-row'>
                                            <label class='col-sm-3  control-label' for='redenvelopes_two'><?=__('通用平台红包选择')?>:</label>
                                            <select style="margin-left: 30px;" class='selectpicker select-text' name="redenvelopes_two" id="redenvelopes_two">
                                                <option value=' '><?=__('读取平台红包')?></option>
                                                <?php foreach($data['redenvelopes_one'] as $k=>$v ) { ?>
                                                <option  <?php  if($data['share_array']["redenvelopes_two"] ==$v['activity_id']){ ?> selected <?php } ?> value="<?=$v['activity_id']?>"><?=$v['activity_title']?>&nbsp;&nbsp;&nbsp;<?=__('满')?><?=$v['activity_rule']['requirement']['buy']['subtotal']?><?=__('减')?><?=$v['activity_rule']['redenvelopes_price']?></option>
                                                <?php } ?>
                                            </select>
                                </div>
                                              <div class='form-group flex-row'>
                                            <label class='col-sm-3  control-label' for='redenvelopes_three'><?=__('通用平台红包选择')?>:</label>
                                            <select style="margin-left: 30px;" class='selectpicker select-text' name="redenvelopes_three" id="redenvelopes_three">
                                                <option value=' '><?=__('读取平台红包')?></option>
                                                <?php foreach($data['redenvelopes_one'] as $k=>$v ) { ?>
                                                <option  <?php  if($data['share_array']["redenvelopes_three"] ==$v['activity_id']){ ?> selected <?php } ?>  value="<?=$v['activity_id']?>"><?=$v['activity_title']?>&nbsp;&nbsp;&nbsp;<?=__('满')?><?=$v['activity_rule']['requirement']['buy']['subtotal']?><?=__('减')?><?=$v['activity_rule']['redenvelopes_price']?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    <div class="form-group flex-row">
                                        <label class="col-sm-3 col-form-label" for="share_image"><?=__('分享有礼海报图背景:')?></label>
                                        <div style="margin-left: 10px;" class="col-sm-8">
                                            <div class="inline">
                                                <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="redenvelopes_image_upload_replace_id" data-target="redenvelopes_image">
                                                    <input type="hidden" class="form-control" name="share_image" id="share_image" value="<?=$data['share_array']['share_image']?>"  autocomplete="off"/>
                                                    <img src="<?=$data['share_array']['share_image']?>"  data-placeholder="" width="350" height="710" data-toggle="tooltip" /></a>
                                                <p class="help-block">350*710 小于500kb 海报底部会系统增加二维码,文案控制在图片中上方</p>
                                            </div>
                                        </div>
                                    </div>
  

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <div class="col-sm-2"></div>
                                        <div class="col-sm-6">
                                            <a type="submit"
                                               class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                               id="submit-btn">
                                                <i class="fa-pencil"></i>
                                                <span><?=__('提交')?></span>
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

<script src="<?=$this->js('bootstrap-treeview', true)?>"></script>
<script type="text/javascript">
    $('a[type=submit]').click(function () {
        // 需要手动更新CKEDITOR字段
        for (instance in CKEDITOR.instances)
            CKEDITOR.instances[instance].updateElement();
        return true;
    });

    $(function () {
        $(function ()
        {
            if ($('#activity-setting-form').length > 0)
            {
                $('#activity-setting-form').validate({
                    ignore: ':hidden',
                    rules: {
                        'activity[directional_name]': 'required;',
                        'activity[directional_peopal]': 'required;',
                    },
                    submitHandler: function (form)
                    {
                        $.dialog.confirm(__('新增立马生效,是否继续？'), function ()
                            {
                                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=&ctl=Share_Redenvelopes&met=addShare&typ=json', $('#activity-setting-form').serialize(), function (data)
                                {
                                    if (data.status == 200)
                                    {
                                         parent.Public.tips({content: __('新增操作成功！')});
                                         history.go(0);
                                    }
                                    else
                                    {
                                        parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                                    }
                                });
                            },
                            function ()
                            {
                            });
                    },
                });
                $('#activity-setting-form').on("click", "a#submit-btn", function (e)
                {
                    $(e.delegateTarget).trigger("submit");
                });

            }
        });

    })
</script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
