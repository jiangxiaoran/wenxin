<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('银联账号信息')?></span>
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

                        <form style="display: block;" method="post" enctype="multipart/form-data"  id="seperator-form" name="seperator-form">


                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="backname" data-toggle="tooltip" title="" data-original-title="开户行名称：">开户行名称：</label>
                                <div class="col-sm-10">
                                    <select class="form-control  backname "  name="backname">
                                        <option value="">请选择开户行名称</option>
                                        <?php  foreach($data["banklistsnfo"] as $k=>$v){  ?>
                                            <option value="<?=$v["bankname"]?>"  bankcode="<?=$v["bankcode"]?>"  <?php  if($info["backname"] ==$v["bankname"] ){ ?> selected <?php     }  ?> ><?=$v["bankname"]?></option>
                                        <?php  } ?>
                                    </select>
                                </div>
                            </div>
                            <div>&nbsp;</div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="bankcode" data-toggle="tooltip" title="" data-original-title="开户行行号：">开户行行号：</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="bankcode" id="bankcode" value="<?=$info["bankcode"]?>" placeholder="请输入开户行行号" autocomplete="off" required="" aria-required="true">
                                </div>
                            </div>
                            <div>&nbsp;</div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="banknum" data-toggle="tooltip" title="" data-original-title="开户行账号：">开户行账号：</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="banknum" id="banknum" value="<?=$info["banknum"]?>" placeholder="请输入开户行账号" autocomplete="off" required="" aria-required="true">
                                </div>
                            </div>
                            <div>&nbsp;</div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="bankusername" data-toggle="tooltip" title="" data-original-title="收款人姓名：">收款人姓名：</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="bankusername" id="bankusername" value="<?=$info["bankusername"]?>" placeholder="请输入收款人姓名" autocomplete="off" required="" aria-required="true">
                                </div>
                            </div>
                            <div>&nbsp;</div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="status" data-toggle="tooltip" title="" data-original-title="状态：">状态：</label>
                                <div class="col-sm-10">
                                    <span class="itemtxt"><?=$info["statusname"]?></span>
                                </div>
                            </div>
                            <div>&nbsp;</div>


                            <a href="javascript:void(0);" id="confirmbtn" class="btn btn-primary form-control">提交</a>

                        </form>


                    </div>
                </div>
            </div>
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>
<?php $this->lazyJs('seprator') ?>
<script>

</script>




