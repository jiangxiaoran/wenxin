<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>"
        charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>"
        charset="utf-8"></script>

<style type="text/css">
    body, html{width: 100%;height: 100%;margin:0;font-family:"微软雅黑";font-size:14px;}
    #l-map{height:100px;width:100%;display: none;}
    #r-result{width:100%;}
    .tangram-suggestion-main{z-index: 1000}
</style>

<link rel="stylesheet" href="<?=$this->css('plugins/citypicker/css/city-picker', true)?>">
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
        <!--<style type="text/css">
            body {
                background-color: #fff;
                min-width: 200px;
            }
        </style>-->
        <!--表头-->
        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'>资金管理</a>
                        </li>
                        <li>
                            <strong>缴费管理</strong>
                        </li>
                    </ol>
                </div>
                    <div class='col-sm-4'>
                        <div class='title-action pull-right'>
                         
                        </div>
                    </div>
            </div>
             
        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro">

                <?php if(Base_ConfigModel::getConfig('store_pay')==0){ ?>

                <p style="color:red;">平台已关闭缴费，您无需缴费</p>
                <?php } ?> 
                <?php if(Base_ConfigModel::getConfig('store_pay')==1){ ?>
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-content col-xs-12">
                            <table border="0" cellpadding="0" cellspacing="0" class="table table-bordered table-responsive cart_summary">
                                <thead>
                                <tr>
                                    <th colspan="4">缴费明细</th>
                                </tr>
                                </thead>
                                <tbody><tr>
                                    <td>店铺类别</td>
                                    <td>经营类别</td>
                                    <td>平台佣金扣点比例</td>
                                    
                                </tr>
                                <tr>
                                    <td><?=$data['company_row']['store_category']?></td>
                                    <td><?=$data['company_row']['business_category']?></td>
                                    <td><?=$data['company_row']['store_class_commission']?></td>
                                </tr>
                            </tbody></table>
                            <div style="height: 80px;"><span>保证金：<?=$data['company_row']['contacts_deposit']?>元</span>
                                <?php if($data['store_info']['store_bz_price_state']==1){?>
                                    <a style="float: right;background-color: #999;" href="javascript:;" class="btn" 
                                        data-toggle="<?=$data['bz_str']?>" data-w="700"><?=$data['bz_str']?></a>
                                <?php }else{?>
                                <a style="float: right;" href="javascript:;" id="pay-bz" class="btn btn-primary" 
                                 data-toggle="<?=$data['bz_str']?>" data-w="700"><?=$data['bz_str']?></a>
                                <?php }?>
                            </div>
                            <div style="height: 80px;"><span>服务费：<?=$data['company_row']['fw_price']?>元</span> 
                                <?php if($data['store_info']['store_fw_price_state']==1){?>
                                    <a style="float: right;background-color: #999;" href="javascript:;" class="btn" 
                                        data-toggle="<?=$data['fw_str']?>" data-w="700"><?=$data['fw_str']?></a>
                                <?php }else{?>
                                <a style="float: right;" href="javascript:;" id="pay-fw" class="btn btn-primary" 
                                 data-toggle="<?=$data['fw_str']?>" data-w="700"><?=$data['fw_str']?></a>
                                <?php }?>
                            </div>
                    </div>
                    </div>
                </div>
                <?php }?>
            </div>
        </div>


       
    </div>
</div>


<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>

<script type="text/javascript" src="<?= $this->js('img-upload')?>"></script>
<script type="text/javascript" src="<?= $this->js('ckeditor/ckeditor', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('ckeditor/config', true) ?>"></script>


<script src="<?=$this->js('plugins/citypicker/js/city-picker.data', true)?>"></script>
<script src="<?=$this->js('plugins/citypicker/js/city-picker', true)?>"></script>

<div id="l-map" style="margin-bottom: 20px  "></div>

<script type="text/javascript">
    $('#pay-bz').on('click', function(e) {
        var price = <?=$data['company_row']['contacts_deposit']?$data['company_row']['contacts_deposit']:0?>;
        console.log(price);
        var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Base&met=payManage&typ=e';
        var data = {
                oper: "add",
                price:price,
                type:1
        };
        // data.dialogData = this.$dialogData;

        var w = 800 ;
        var h = 450 ;
        var title = "";
        $.dialog({
            title: title,
            content: 'url:' + url,
            data: data,
            width: w,
            height: h,
            max: !0,
            min: !1,
            cache: !1,
            lock: !0
        });
    });

    $('#pay-fw').on('click', function(e) {
        var price = <?=$data['company_row']['fw_price']?$data['company_row']['fw_price']:0?>;
        var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_Base&met=payManage&typ=e';
        var data = {
                oper: "add",
                price:price,
                type:2
        };
        // data.dialogData = this.$dialogData;

        var w = 800 ;
        var h = 450 ;
        var title = "";
        $.dialog({
            title: title,
            content: 'url:' + url,
            data: data,
            width: w,
            height: h,
            max: !0,
            min: !1,
            cache: !1,
            lock: !0
        });
    });

</script>




