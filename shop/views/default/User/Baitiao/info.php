<style>
    .btips{
        margin-top: 10px;
        font-size: 12px;
    }
    .prohref{ color: #ff6700;}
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
                            <h1 class="title"><?=('我的白条')?></h1>
                            <div class="page-heading" style="margin-top:-40px"></div>
                        </div>
                        <div class="box-hd">
                            <p> 请认证填写，以便审核通过</p>
                        </div>



                        <form style="display: block;" method="post" enctype="multipart/form-data"  id="seperator-form" name="seperator-form">




                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="username" data-toggle="tooltip" title="" data-original-title="姓名：">姓名：</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="username" id="username" value="<?=$info["username"]?>" placeholder="请输入申请人姓名" autocomplete="off" required="" aria-required="true">
                                </div>
                            </div>
                            <div>&nbsp;</div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="usermobile" data-toggle="tooltip" title="" data-original-title="电话：">电话：</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="usermobile" id="usermobile" value="<?=$info["usermobile"]?>" placeholder="请输入申请人电话" autocomplete="off" required="" aria-required="true">
                                </div>
                            </div>
                            <div>&nbsp;</div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="useraddress" data-toggle="tooltip" title="" data-original-title="地址：">地址：</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="useraddress" id="useraddress" value="<?=$info["useraddress"]?>" placeholder="请输入申请人地址" autocomplete="off" required="" aria-required="true">
                                </div>
                            </div>
                            <div>&nbsp;</div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="usernumber" data-toggle="tooltip" title="" data-original-title="身份证号：">身份证号：</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="usernumber" id="usernumber" value="<?=$info["usernumber"]?>" placeholder="请输入申请人身份证号" autocomplete="off" required="" aria-required="true">
                                </div>
                            </div>
                            <div>&nbsp;</div>


                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="usericcardzhengpic"><?=__('身份证正面照')?></label>
                                <div class="col-sm-10">
                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="usericcardzhengpic">
                                        <input type="hidden" class="form-control" name="usericcardzhengpic" value="<?=$info["usericcardzhengpic"]?>" />
                                        <?php  if($info["usericcardzhengpic"]){  ?>
                                            <img  src="<?=$info["usericcardzhengpic"]?>"   width="100" height="100" />
                                        <?php  }else{  ?>
                                            <img  src="<?=$this ->img("idcardpic01.png")?>"   width="100" height="100" />
                                        <?php  } ?> </a>

                                </div>
                            </div>

                            <div>&nbsp;</div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="useridcardfanpic"><?=__('身份证反面照')?></label>
                                <div class="col-sm-10">
                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="useridcardfanpic">
                                        <input type="hidden" class="form-control" name="useridcardfanpic" value="<?=$info["useridcardfanpic"]?>" />
                                        <?php  if($info["useridcardfanpic"]){  ?>
                                            <img  src="<?=$info["useridcardfanpic"]?>"   width="100" height="100" />
                                        <?php  }else{  ?>
                                            <img  src="<?=$this ->img("idcardpic02.png")?>"   width="100" height="100" />
                                        <?php  } ?>
                                    </a>
                                </div>
                            </div>


                            <div>&nbsp;</div>


                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="baitiaopropic"><?=__('白条协议')?></label>
                                <div class="col-sm-10">
                                    <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="baitiaopropic">
                                        <input type="hidden" class="form-control" name="baitiaopropic" value="<?=$info["baitiaopropic"]?>" />
                                        <?php  if($info["baitiaopropic"]){  ?>
                                            <img  src="<?=$info["baitiaopropic"]?>"   width="100" height="100" />
                                        <?php  }else{  ?>
                                            <img  src="<?=$this ->img("image.png")?>"   width="100" height="100" />
                                        <?php  } ?>
                                    </a>

                                    <div class="btips">注：请先下载白条协议文档，并且签字，最后把签字协议文档拍照并且上传。<a class="prohref" href="<?=$data["profileurl"]?>">点击下载协议文档</a></a></div>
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
<script src="<?=$this->js('libs.min', true)?>"></script>

<?php $this->lazyJs('img-upload') ?>
<?php $this->lazyJs('baitiao') ?>
<script>

</script>




