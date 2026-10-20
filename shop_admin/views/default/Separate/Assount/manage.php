<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<style type="text/css">
.item-txt{  text-align: center; }
</style>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            
            <?php  if($data['accounttype'] >0){ ?> 



            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <!--- 分账方式 ---->
                <input type="hidden" class="form-control" name="accounttype" id="accounttype"   value="<?=$data['accounttype'] ?>" />
                <input type="hidden" class="form-control" name="id" id="id"  placeholder="<?=__('ID')?>" autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="username"><?=__('登录账号')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="username" id="username"  placeholder="<?=__('请输入商城商家登录账号、商城用户登录账号')?>" autocomplete="off" />
                    </div>
                </div>


                
                <?php  if($data['accounttype'] == 1){ ?>
                   <!----标准的分账方式--->
                   

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="mid"><?=__('商户号')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="mid" id="mid"  placeholder="<?=__('银联商务获取商户号')?>" autocomplete="off" />
                    </div>
                </div>


                <?php }elseif($data['accounttype'] == 2 ){  ?>
                  <!----资管的分账方式--->
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="mid"><?=__('商户编号')?></label>
                    <div class="col-8">
                    <input type="text" class="form-control" name="mid" id="mid"  placeholder="<?=__('银联商务获取商户号，商家划付使用')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="companycode"><?=__('企业用户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="companycode" id="companycode"  
                        placeholder="<?=__('银联商务获取企业用户号,商家划付使用')?>" autocomplete="off" />
                    </div>
                </div>
                 
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="banknum"><?=__('开户行账号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="banknum" id="banknum"  
                        placeholder="<?=__('开户行账号,银联备案收款账号')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="backname"><?=__('开户行名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="backname" id="backname"  placeholder="<?=__('银联商务获取开户行名称,银联备案收款账号')?>" autocomplete="off" />
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="bankcode"><?=__('开户行行号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="bankcode" id="bankcode" 
                         placeholder="<?=__('银联商务获取开户行行号,银联备案收款账号')?>" autocomplete="off" />
                    </div>
                    
                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="bankusername"><?=__('收款人姓名：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="bankusername" id="bankusername"  
                        placeholder="<?=__('银联商务获取收款人姓名,银联备案收款账号')?>" autocomplete="off" />
                    </div>
                    
                </div>




                <?php }else{ ?>
                  <!---没有选择分站的方式----->
             

                <?php } ?>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="type"><?=__('类型：')?></label>
                    <div class="col-8">
                        <select class="form-control selectpicker" name="type" id="type" style="width:100%;">
                            <option value="1" selected ><?=__('银联商务')?></option>
                        </select>
                    </div>
                </div>


                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="payment_channel_enable"><?=__('是否启用：')?></label>
                    <div class="col-8">
                         <label class="col-form-label col-radio-label" title="<?=__('启用')?>" for="status_1">
                            <input class="cbr cbr-success form-control" id="status_1" name="status" value="1" type="radio" checked ><?=__('启用')?>
                         </label>
                        <label class="col-form-label col-radio-label" title="<?=__('禁用')?>" for="status_2">
                            <input class="cbr cbr-success form-control" id="status_2" name="status" value="2" type="radio"  ><?=__('禁用')?>
                        </label>
                         <label class="col-form-label col-radio-label" title="<?=__('商家变更待审核')?>" for="status_3">
                             <input class="cbr cbr-success form-control" id="status_3" name="status" value="3" type="radio"  ><?=__('待审核')?>
                         </label>
                    </div>
                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="notes"><?=__('备注：')?></label>
                    <div class="col-8">
                        <textarea  class="form-control  notes" id="notes" name="notes" ></textarea>
                    </div>
                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="yinliancirmstatus_enable"><?=__('审核：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('待审核')?>" for="yinliancirmstatus_1">
                            <input class="cbr cbr-success form-control" id="yinliancirmstatus_1" name="yinliancirmstatus" value="1" type="radio" checked ><?=__('待审核')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('审核通过')?>" for="yinliancirmstatus_2">
                            <input class="cbr cbr-success form-control" id="yinliancirmstatus_2" name="yinliancirmstatus" value="2" type="radio"  ><?=__('审核通过')?>
                        </label>
                        <p class="tips">备注：此处信息在银联资管有备注审核通过，可以选择审核通过</p>
                    </div>
                </div>


            </form>

             <?php }else{   ?>

  
                   <div class="item-txt">请选开启分账功能，再配置商户的分账账号信息</div>
               
             <?php  }  ?>



        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('controllers/separate/account')?>" charset="utf-8"></script>