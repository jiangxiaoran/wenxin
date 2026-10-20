<script type="text/javascript" src="<?= $this->js('plugins/multiselect/js/jquery.multi-select', true) ?>"
        charset="utf-8"></script>
<script type="text/javascript" src="<?= $this->js('plugins/select2/js/select2.full', true) ?>"
        charset="utf-8"></script>
<link rel="stylesheet" href="<?= $this->css('plugins/icheck/skins/all', true) ?>">
<link rel="stylesheet" href="<?= $this->css('plugins/citypicker/css/city-picker', true) ?>">
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<style>
    .tip{
        margin-top: 7px!important;
    }
    .hide{ display: none;}
</style>
<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class='content-header'>
            <div class="row">
                <div class='col-sm-8'>
                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;"><?= __('问卷调查') ?></a>
                        </li>
                        <li>
                            <strong><?=__('设置')?></strong>
                        </li>
                    </ol>
                </div>
            </div>
        </section>
        <div class="panel panel-default">
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form"
                      class="form-horizontal setting-form" action="">
                    <div class="form-group">

                        <label class="col-sm-2 control-label" for="exam_title"><?= __('问卷名称') ?>：</label>
                        <div class="col-sm-6 col-lg-4">
                            <input type="text" class="form-control" name="exam_title" id="exam_title" value="<?= @Exam_RuleModel::getInstance()->getRuleValue('exam_title');?>" placeholder="问卷名称" autocomplete="off" />
                        </div>
                        <p class="tip">问卷名称</p>
                    </div>


                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="exam_status"><?= __('状态') ?></label>
                        <div class="col-sm-6 col-lg-4">
                            <label title="<?= __('开启') ?>" for="exam_status_1"><input class="cbr cbr-success" id="exam_status_1" name="exam_status" value="1" type="radio" <?=('1' == @Exam_RuleModel::getInstance()->getRuleValue('exam_status') ? 'checked' : '')?>  ><?= __('开启') ?></label>
                            <label title="<?= __('关闭') ?>" for="exam_status_2"><input class="cbr cbr-success" id="exam_status_2" name="exam_status" value="2" type="radio" <?=('1' != @Exam_RuleModel::getInstance()->getRuleValue('exam_status') ? 'checked' : '')?> ><?= __('关闭') ?></label>
                        </div>
                    </div>


                    <div class="form-group">

                        <label class="col-sm-2 control-label" for="picture_upload_bannerimage"><?= __('问卷广告') ?>：</label>
                        <div class="col-sm-6 col-lg-4">
                            <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_bannerimage" data-target="bannerimage">
                                <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" style="top: -7px;right: -7px;"></div>
                                <input type="hidden" class="form-control" name="bannerimage" id="site_logo" value="<?= @Exam_RuleModel::getInstance()->getRuleValue('bannerimage');?>" />
                                <img src="<?= @Exam_RuleModel::getInstance()->getRuleValue('bannerimage');?>"  data-placeholder="<?=$this->img('', true)?>/image.png" width="255" height="64" />
                            </a>
                            <p class="help-block">255 * 64, <?=__('问卷广告')?></p>
                        </div>

                    </div>


                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="coupon_type"><?= __('优惠券类型') ?></label>
                        <div class="col-sm-6 col-lg-4">
                            <label title="<?= __('通用平台红包') ?>" for="coupon_type_1"><input class="cbr cbr-success" id="coupon_type_1" name="coupon_type" value="1" type="radio" <?=('2' != @Exam_RuleModel::getInstance()->getRuleValue('coupon_type') ? 'checked' : '')?>  ><?= __('通用平台红包') ?></label>
                            <label title="<?= __('单品优惠券') ?>" for="coupon_type_2"><input class="cbr cbr-success" id="coupon_type_2" name="coupon_type" value="2" type="radio" <?=('2' == @Exam_RuleModel::getInstance()->getRuleValue('coupon_type') ? 'checked' : '')?> ><?= __('单品优惠券') ?></label>
                        </div>
                    </div>


                    <div class="form-group hide" id="conponplat">
                        <label class="col-sm-2 control-label" for="couponplat_id"><?= __('通用平台红包选择') ?></label>
                        <div class="col-sm-6 col-lg-4">
                            <select class="selectpicker form-control" id="couponplat_id" name="couponplat_id">
                                <option value="0">请选择</option>
                                <?php foreach ($data['couponplaylist'] as $key => $row ) :?>
                                    <option value="<?=$row['id']?>" <?php if( @Exam_RuleModel::getInstance()->getRuleValue('coupon_id') == $row['id'] ):?> selected <?php endif;?>><?=$row['name']?></option>
                                <?php endforeach;?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group hide" id="conponsign">
                        <label class="col-sm-2 control-label" for="couponsign_id"><?= __('单品优惠券') ?></label>
                        <div class="col-sm-6 col-lg-4">
                            <select class="selectpicker form-control" id="couponsign_id" name="couponsign_id">
                                <option value="0">请选择</option>
                                <?php foreach ($data['couponsignlist'] as $key => $row ) :?>
                                    <option value="<?=$row['id']?>" <?php if( @Exam_RuleModel::getInstance()->getRuleValue('coupon_id') == $row['id'] ):?> selected <?php endif;?>><?=$row['name']?></option>
                                <?php endforeach;?>
                            </select>
                        </div>
                    </div>




                    <div class="form-group">
                        <div class="col-sm-6 col-lg-4" style='width:15%;margin-left: 17%;'>
                            <a type="submit"
                               class="btn btn-primary btn-single btn-block"
                               id="submit-btn">
                                <span><?= __('提交') ?></span>
                            </a>
                        </div>
                    </div>


                </form>
            </div>
        </div>


    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script src="<?=$this->js('plugins/citypicker/js/city-picker.data', true)?>"></script>
<script src="<?=$this->js('plugins/citypicker/js/city-picker', true)?>"></script>

<script type="text/javascript">


    function  selectCoupon(){
        var v = $("input[name='coupon_type']:checked").val();
        if(v  == 2){
            $("#conponsign").removeClass("hide") ;
            $("#conponplat").addClass("hide");
        }else{
            $("#conponplat").removeClass("hide") ;
            $("#conponsign").addClass("hide");
        }
    }
    selectCoupon();

    $("body").on("click","input[name='coupon_type']",function (){
        selectCoupon();
    })



    var opeType = getQueryString("opeType"); //
    function getQueryString(name) {
        var res = new RegExp("(^|&)" + name + "=([^&]*)(&|$)");
        var zhi = window.location.search.substr(1).match(res);
        if (zhi != null) return unescape(zhi[2]);
        return null;
    }
    // 确认
    $('#submit-btn').click(function (e) {


        var me = this;
        var url = SYS.CONFIG.index_url + '?ctl=Exam_Base&met=setRule&typ=json';

        $.dialog.confirm(__('确认提交吗？'), function ()
            {
                Public.ajaxPost(url,$("#manage-form").serialize(), function (resp)
                    {
                        if (200 == resp.status)
                        {

                            parent.parent.Public.tips({content: __("操作成功！")});

                        }
                        else
                        {
                            parent.parent.Public.tips({type: 1, content:resp.msg})
                        }
                    })
            },
            function ()
            {

            });
    });



</script>

<script type="text/javascript">
    $('.delete_pic1').click(function(e) {
        e.stopPropagation();
        $(this).siblings("input").val('');
        $(this).siblings("img").attr('src','');
    })
</script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>

