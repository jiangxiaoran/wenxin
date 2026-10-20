<style>
    .recordtotal{ width: 150px;display: inline-block;}
</style>
<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('我的白条')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>
<?php  $info = $data["info"]; ?>

<div class="uc-content">
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- Left colunm -->
            <?php $this->userLeftWidgets(); ?>
            <!-- ./left colunm -->

            <!-- Center colunm-->
            <div class="center_column col-xs-12 col-sm-9">

                <div class="uc-box uc-main-box">
                    <div class="uc-content-box portal-content-box">

                        <div class="box-hd">
                            <h1 class="title"><?=('线下支付')?></h1>
                            <div class="page-heading" style="margin-top:-40px"></div>
                        </div>
                        <div class="box-hd">
                            <p class="lipitem"> 1：请上传支付信息。</p>
                            <p class="lipitem"> 2：等待平台审核。</p>
                            <p class="lipitem"> 3：审核通过，还款成功，否则还款失败</p>
                        </div>



                        <form style="display: block;" method="post" enctype="multipart/form-data"  id="offpayconfirmform" name="offpayconfirmform">


                            <input type="hidden" value="<?=$info["id"]?>"  name="editid">

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="bashcash" data-toggle="tooltip" title="" data-original-title="还款金额：">还款金额：</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="bashcash" id="bashcash" value="<?=$info["cancash"]?>"  userates="<?=$info["userates"]?>" useday="<?=$info["useday"]?>" placeholder="请输入还款金额"   autocomplete="off" required="" aria-required="true">
                                </div>
                            </div>
                            <div>&nbsp;</div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="record_desc" data-toggle="tooltip" title="" data-original-title="描述：">描述：</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="record_desc" id="record_desc" value="" placeholder="请输入描述" autocomplete="off" required="" aria-required="true">
                                </div>
                            </div>
                            <div>&nbsp;</div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="idcardspic"><?=__('还款凭证')?></label>
                                <div class="col-sm-10">
                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="idcardspic">
                                        <input type="hidden" class="form-control" name="idcardspic[]" value="" />
                                        <img  src="<?=$this ->img("default_01.png")?>"   width="100" height="100" />
                                    </a>

                                </div>
                            </div>

                            <div>&nbsp;</div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="intervalcash"  >利息：</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control recordtotal" name="intervalcash" id="intervalcash" value="0.00" readonly >

                                </div>
                            </div>
                            <div>&nbsp;</div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="record_total"  >实付款：</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control recordtotal" name="record_total" id="record_total" value="0.00" readonly >
                                  <span class="tips">（本金+ 利息）</span>
                                </div>
                            </div>
                            <div>&nbsp;</div>


                            <a href="javascript:void(0);" id="offpayconfirmbtn" class="btn btn-primary form-control">提交</a>

                        </form>


                    </div>
                </div>
            </div>
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>
<script src="<?=$this->js('libs.min', true)?>"></script>

<?php $this->lazyJs('img-upload') ?>
<?php $this->lazyJs('baitiao') ?>
<script>

</script>




