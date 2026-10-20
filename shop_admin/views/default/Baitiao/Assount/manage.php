<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<style type="text/css">
    .item-txt{  text-align: center; }
    #rates{ width: 200px;display: inline-block;}
    .inpu001{ position: relative;}
    .tioline{     position: absolute;
        top: 9px;
        left: 217px;}
</style>

<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">



            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">

                <input type="hidden" class="form-control" name="id" id="id"  placeholder="<?=__('ID')?>" autocomplete="off" />


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="cashlimit"><?=__('用户额度')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="cashlimit" id="cashlimit"  placeholder="<?=__('用户最大使用额度')?>" autocomplete="off" />
                    </div>
                </div>



                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="canuselimit"><?=__('启用额度')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="canuselimit" id="canuselimit"  placeholder="<?=__('满足最小消费金额可用')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="period"><?=__('周期：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="period" id="period"
                               placeholder="<?=__('消费者最大还款时间，单位天')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="rates"><?=__('利率：')?></label>
                    <div class="col-8 inpu001">
                        <input type="text" class="form-control" name="rates" id="rates"
                               placeholder="<?=__('使用白条利率，单位: %/天')?>" autocomplete="off" />
                        <div class="tioline">%/天</div>

                        <p class="tips">备注：用100元每天还款金额</p>
                    </div>

                </div>



                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="payment_channel_enable"><?=__('status：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('开启')?>" for="status_2">
                            <input class="cbr cbr-success form-control" id="status_2" name="status" value="2" type="radio" checked ><?=__('开启')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('关闭')?>" for="status_0">
                            <input class="cbr cbr-success form-control" id="status_0" name="status" value="0" type="radio"  ><?=__('关闭')?>
                        </label>
                        <p class="tips">备注：关闭后用户消费不能使用白条支付</p>
                    </div>
                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="notes"><?=__('备注：')?></label>
                    <div class="col-8">
                        <textarea  class="form-control  notes" id="notes" name="notes" ></textarea>
                    </div>
                </div>





            </form>



        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script type="text/javascript" src="<?=$this->js('controllers/baitiao/account')?>" charset="utf-8"></script>