<style>
    .btn-primary {
        color: #fff;
        background-color: #ff6700;
        border-color: #e65d00;
        width: 140px;
        font-size: 12px;
        padding: 5px 5px;
        text-align: center;
        line-height: 23px;
        margin-right: 17px;
    }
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
                            <h1 class="title"><?=('白条账单【'.$info["id"].'】')?></h1>
                            <div class="page-heading" style="margin-top:-40px"></div>
                        </div>

                        <form style="display: block;" method="post" enctype="multipart/form-data"  id="seperator-form" name="seperator-form">


                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="username" data-toggle="tooltip" title="" data-original-title="订单号：">订单号：</label>
                                <div class="col-sm-10">
                                    <span class="txtsoan"><?=$info["order_id"]?></span>
                                </div>
                            </div>
                            <div>&nbsp;</div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="username" data-toggle="tooltip" title="" data-original-title="消费金额：">消费金额：</label>
                                <div class="col-sm-10">
                                    <span class="txtsoan"><?=$info["record_total"]?></span>
                                </div>
                            </div>
                            <div>&nbsp;</div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="username" data-toggle="tooltip" title="" data-original-title="描述：">描述：</label>
                                <div class="col-sm-10">
                                    <span class="txtsoan"><?=$info["record_desc"]?></span>
                                </div>
                            </div>
                            <div>&nbsp;</div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="username" data-toggle="tooltip" title="" data-original-title="创建时间：">创建时间：</label>
                                <div class="col-sm-10">
                                    <span class="txtsoan"><?=$info["record_time"]?></span>
                                </div>
                            </div>
                            <div>&nbsp;</div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="username" data-toggle="tooltip" title="" data-original-title="支付时间：">支付时间：</label>
                                <div class="col-sm-10">
                                    <span class="txtsoan"><?=$info["paytime"]?></span>
                                </div>
                            </div>
                            <div>&nbsp;</div>


                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="username" data-toggle="tooltip" title="" data-original-title="支付状态：">支付状态：</label>
                                <div class="col-sm-10">
                                    <span class="txtsoan"><?=$info["statuslabel"]?></span>
                                </div>
                            </div>
                            <div>&nbsp;</div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="username" data-toggle="tooltip" title="" data-original-title="分期：">分期(天)：</label>
                                <div class="col-sm-10">
                                    <span class="txtsoan"><?=$info["periods"]?></span>
                                </div>
                            </div>
                            <div>&nbsp;</div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="username" data-toggle="tooltip" title="" data-original-title="利率：">利率(%/天)：</label>
                                <div class="col-sm-10">
                                    <span class="txtsoan"><?=$info["rates"]?></span>
                                </div>
                            </div>
                            <div>&nbsp;</div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="username" data-toggle="tooltip" title="" data-original-title="实际还款总额：">实际还款总额：</label>
                                <div class="col-sm-10">
                                    <span class="txtsoan"><?=$info["repaycash"]?></span>
                                </div>
                            </div>
                            <div>&nbsp;</div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="username" data-toggle="tooltip" title="" data-original-title="还款状态：">还款状态：</label>
                                <div class="col-sm-10">
                                    <span class="txtsoan"><?=$info["repaystatuslabel"]?></span>
                                </div>
                            </div>
                            <div>&nbsp;</div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="username" data-toggle="tooltip" title="" data-original-title="还款日期：">还款日期：</label>
                                <div class="col-sm-10">
                                    <span class="txtsoan"><?=$info["paydatetime"]?></span>
                                </div>
                            </div>
                            <div>&nbsp;</div>


                            <?php  if($info["huancan"] == "1"){  ?>
                            <a href="javascript:void(0);" id="offpay" editid="<?=$info["id"]?>"  class="btn btn-primary form-control">立即还款（线下支付）</a>
                            <a href="javascript:void(0);" id="onlinepay" editid="<?=$info["id"]?>"   class="btn btn-primary form-control">立即还款（在线支付）</a>
                            <?php }  ?>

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




