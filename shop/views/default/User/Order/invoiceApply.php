<style type="text/css">
a.more-delivery {
    color: #ff6700;
    margin-left: 10px;
}
a.more-delivery:after {
    content: "\f107";
    font-family: FontAwesome;
    font-size: 17px;
    vertical-align: 0;
    font-weight: 700;
}
#logistics_info {
    margin-top: -10px;
    padding-top: 20px;
    z-index: 99999;
    display: none;
    position: absolute;
}
.pc {
     background-color: #ffffff;
    line-height: 22px;
    box-shadow: 2px 2px 2px #ECECEC;
    color: #999;
    cursor: default;
    text-align: left;
    font-size: 12px;
}
.p-tit {
    font-size: 14px;
    border-bottom: 1px dashed #ddd;
    margin: 0px 10px;
    padding: 3px 0;
}
.logistics-cont {
   
}
.logistics-cont ul {
    padding: 5px 10px;
}
.logistics-cont ul li {

}
.track-list li.first{color: red;}
.logistics-cont ul li span {
    margin-right: 10px;
}
.require-tip{
    height:24px;
    line-height:24px;
    color:red;
}
.do-ok .col-sm-10{
    padding-top:7px;
}
</style>


<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('开具电子发票')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>

<div class="uc-content">
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- Left colunm -->
            <?php $this->userLeftWidgets(); ?>
            <!-- ./left colunm -->


            <!-- Center colunm-->
            <div class="center_column col-xs-12 col-sm-9">
                <div class="uc-content-box order-view-box">
                    <div class="box-hd" >
                        <h1 class="title"><?=__('开具电子发票')?></h1>
                        <div class="more clearfix">
                            <h2 class="subtitle" style="padding-bottom:20px;"><?=__('订单号：')?><?=$data['order_id'] ?><span class="tag tag-subsidy"></span></h2>
                        </div>
                    </div>

                    <?php if($data['invoice']['invoice_state_id'] != 2){?>
                    <div class="box-bd" style="margin-top:20px;">
                        <div class="uc-order-item uc-order-item-finish">

                            <div class="invoice-box">
                                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal orderInvoice" action="<?=urlh('index.php', 'User_Order', 'saveOrderInvoice')?>"  data-validator-option="{stopOnError:false, timely:false}">
                                    <input type="hidden" name="order_id" value="<?=$data['order_id']?>" />

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_title"><?=__('发票抬头')?><span class="require-tip">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="invoice_title" id="invoice_title" value="<?= @$data['invoice']['order_invoice_title'] ?>"  placeholder="<?=__('发票抬头')?>" autocomplete="off" data-rule="required;" required />
                                        </div>
                                    </div>

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_company_code"><?=__('纳税人识别号')?><span class="require-tip">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="invoice_company_code" id="invoice_company_code" value="<?= @$data['invoice']['invoice_company_code'] ?>"  placeholder="<?=__('纳税人识别号')?>" autocomplete="off" data-rule="required;" required />
                                        </div>
                                    </div>
                                    
                                    <div class="form-group-separator"></div>
                                    
                                    
                                     <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_kind_id"><?=__('发票类型')?><span class="require-tip">*</span></label>
                                        <div class="col-sm-10 radio-inline radio-group" id="invoiceType" >
                                            
                                            <div title="普票" for="invoice_kind_id_1" class="ttl" style="width:150px;"><input class="cbr cbr-success form-control" id="invoice_kind_id_1" name="invoice_kind_id" value="1" type="radio" checked="checked" >
                                            
                                            普票
                                            </div>
                                              
                                            
                                            <div title="专票" for="invoice_kind_id_2" class="ttl" style="width:150px;"><input class="cbr cbr-success form-control" id="invoice_kind_id_2" name="invoice_kind_id" value="2" type="radio" <?=eq('2', $data['invoice']['invoice_kind_id'], 'checked')?> > 专票</div>
                                        
                                        
                                        
                                        </div>
                                    </div>
                                    
                                    <style>
                                            #invoiceType{
                                                display:flex;
                                                height: 34px;
                                                line-height: 34px;
                                                justify-content: flex-start;
                                                align-items: center;
                                                
                                            }
                                            .radio-group label{
                                                width: 100px;
                                                height: 40px;
                                                line-height: 40px;
                                                display: flex
                                                justify-content: flex-start;
                                                align-items: center;
                                                   
                                            }
                                                                                    /* 隐藏默认的单选按钮样式 */
                                            .radio-group input[type="radio"] {
                                                appearance: none;
                                                -webkit-appearance: none;
                                                width: 20px;
                                                height: 20px;
                                                border: 2px solid #ccc;
                                                border-radius: 50%;
                                                margin-right: 10px;
                                                outline: none;
                                                cursor: pointer;
                                                vertical-align: middle;
                                                margin:0px;
                                                position:relative;
                                                display: inline-block;
                                                margin-right:5px;
                                            }
                                            
                                            .ttl{
                                                    width: 150px;
                                                    display: flex;
                                                    height: 20px;
                                                    align-items: center;
                                            }
                                            /* 当单选按钮被选中时的样式 */
                                            .radio-group input[type="radio"]:checked {
                                                border-color: #007bff;
                                            }
                                            
                                            /* 使用伪元素来创建选中后的内部小圆点 */
                                            .radio-group input[type="radio"]:checked::after {
                                                content: "";
                                                display: block;
                                                width: 10px;
                                                height: 10px;
                                                border-radius: 50%;
                                                background-color: #007bff;
                                                margin: 3px auto;
                                            }
                                            
                                            
                                    </style>
                                    

                                    

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_company_address"><?=__('地址')?></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="invoice_company_address" id="invoice_company_address" value="<?= @$data['invoice']['invoice_company_address'] ?>"  placeholder="<?=__('地址')?>" autocomplete="off" data-rule="required;" required />
                                        </div>
                                    </div>

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_company_phone"><?=__('电话')?></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="invoice_company_phone" id="invoice_company_phone" value="<?= @$data['invoice']['invoice_company_phone'] ?>"  placeholder="<?=__('电话')?>" autocomplete="off" data-rule="required;" required />
                                        </div>
                                    </div>

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_company_bank"><?=__('开户银行')?></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="invoice_company_bank" id="invoice_company_bank" value="<?= @$data['invoice']['invoice_company_bank'] ?>"  placeholder="<?=__('开户银行')?>" autocomplete="off" data-rule="required;" required />
                                        </div>
                                    </div>

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_company_bank_account"><?=__('开户银行账号')?></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="invoice_company_bank_account" id="invoice_company_bank_account" value="<?= @$data['invoice']['invoice_company_bank_account'] ?>"  placeholder="<?=__('开户银行账号')?>" autocomplete="off" data-rule="required;" required />
                                        </div>
                                    </div>

                                   
                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_receive_email"><?=__('邮箱')?></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" name="invoice_receive_email" id="invoice_receive_email" value="<?= @$data['invoice']['invoice_receive_email'] ?>"  placeholder="<?=__('邮箱')?>" autocomplete="off" data-rule="required;" required />
                                        </div>
                                    </div>
                                    

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <div class="col-sm-4"></div>
                                        <div class="col-sm-4">
                                            <a type="submit" data-order_id="<?=$data['order_id']?>"
                                               class="btn btn-primary btn-single btn-block btn-icon btn-icon-standalone"
                                               id="submit-btn">
                                                <span><?=__('提交')?></span>
                                            </a>
                                        </div>
                                        <div class="col-sm-4"></div>
                                    </div>
                                
                                    
                                </form>
                            </div>


                        </div>
                    </div>
                    <?php } ?>
                    
                    
                    <?php if($data['invoice']['invoice_state_id'] == 2){?>
                    <div class="box-bd" style="margin-top:20px;">
                        <div class="uc-order-item uc-order-item-finish">

                            <div class="invoice-box  do-ok">
                                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal orderInvoice" action="<?=urlh('index.php', 'User_Order', 'saveOrderInvoice')?>"  data-validator-option="{stopOnError:false, timely:false}">
                                    <input type="hidden" name="order_id" value="<?=$data['order_id']?>" />

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_title"><?=__('发票抬头')?></label>
                                        <div class="col-sm-10">
                                            <?= @$data['invoice']['order_invoice_title'] ?>
                                        </div>
                                    </div>

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_company_code"><?=__('纳税人识别号')?></label>
                                        <div class="col-sm-10">
                                            <?= @$data['invoice']['invoice_company_code'] ?>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group-separator"></div>
                                    
                                    
                                     <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_kind_id"><?=__('发票类型')?></label>
                                        <div class="col-sm-10 radio-inline radio-group" id="invoiceType" >
                                            
                                            <?php  if($data['invoice']['invoice_kind_id'] == 1){ ?>
                                            普票
                                            <?php } ?>
                                            
                                            <?php  if($data['invoice']['invoice_kind_id'] == 2){ ?>
                                            专票
                                            <?php } ?>

                                        </div>
                                    </div>
                                    
                                    <style>
                                            #invoiceType{
                                                display:flex;
                                                height: 34px;
                                                line-height: 34px;
                                                justify-content: flex-start;
                                                align-items: center;
                                                
                                            }
                                            .radio-group label{
                                                width: 100px;
                                                height: 40px;
                                                line-height: 40px;
                                                display: flex
                                                justify-content: flex-start;
                                                align-items: center;
                                                   
                                            }
                                                                                    /* 隐藏默认的单选按钮样式 */
                                            .radio-group input[type="radio"] {
                                                appearance: none;
                                                -webkit-appearance: none;
                                                width: 20px;
                                                height: 20px;
                                                border: 2px solid #ccc;
                                                border-radius: 50%;
                                                margin-right: 10px;
                                                outline: none;
                                                cursor: pointer;
                                                vertical-align: middle;
                                                margin:0px;
                                                position:relative;
                                                display: inline-block;
                                                margin-right:5px;
                                            }
                                            
                                            .ttl{
                                                    width: 150px;
                                                    display: flex;
                                                    height: 20px;
                                                    align-items: center;
                                            }
                                            /* 当单选按钮被选中时的样式 */
                                            .radio-group input[type="radio"]:checked {
                                                border-color: #007bff;
                                            }
                                            
                                            /* 使用伪元素来创建选中后的内部小圆点 */
                                            .radio-group input[type="radio"]:checked::after {
                                                content: "";
                                                display: block;
                                                width: 10px;
                                                height: 10px;
                                                border-radius: 50%;
                                                background-color: #007bff;
                                                margin: 3px auto;
                                            }
                                            
                                            
                                    </style>
                                    

                                    

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_company_address"><?=__('地址')?></label>
                                        <div class="col-sm-10">
                                           <?= @$data['invoice']['invoice_company_address'] ?>
                                        </div>
                                    </div>

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_company_phone"><?=__('电话')?></label>
                                        <div class="col-sm-10">
                                           <?= @$data['invoice']['invoice_company_phone'] ?>
                                        </div>
                                    </div>

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_company_bank"><?=__('开户银行')?></label>
                                        <div class="col-sm-10">
                                            <?= @$data['invoice']['invoice_company_bank'] ?>
                                        </div>
                                    </div>

                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_company_bank_account"><?=__('开户银行账号')?></label>
                                        <div class="col-sm-10">
                                           <?= @$data['invoice']['invoice_company_bank_account'] ?>
                                        </div>
                                    </div>

                                   
                                    <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_receive_email"><?=__('邮箱')?></label>
                                        <div class="col-sm-10">
                                           <?= @$data['invoice']['invoice_receive_email'] ?>
                                        </div>
                                    </div>
                                    
                                    
                                     <div class="form-group-separator"></div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="invoice_url"><?=__('发票')?></label>
                                        <div class="col-sm-10">
                                           <a href="<?= @$data['invoice']['invoice_url'] ?>"><image src="<?= @$data['invoice']['invoice_url'] ?>" style="width:400px;height:260px;" /></a>
                                        </div>
                                    </div>
                                    
                                    
                                  
                                    
                                </form>
                            </div>


                        </div>
                    </div>
                    <?php } ?>
                    
                </div>
            </div>


        </div>
    </div>
</div>


<?php $this->lazyJs('order') ?>


