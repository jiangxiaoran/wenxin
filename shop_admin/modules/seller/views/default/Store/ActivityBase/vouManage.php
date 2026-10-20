<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
    body {
        background-color: #fff;
        min-width: 200px;
    }

</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" data-validator-option="{stopOnError:false, timely:false}">
                <input type="hidden" class="form-control" name="activity_id" id="activity_id" value="<?=i('activity_id')?>"  placeholder="<?=__('活动编号')?>" autocomplete="off" />
                <?php if(@i('activity_type_id')):?>
                    <input type="hidden" name="activity_type_id" value="<?=i('activity_type_id')?>">
                <?php endif;?>

                <input type="hidden" name="action" value="voucher">

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_title"><?=__('优惠券名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_title" id="activity_title" <?=s('action') == 'detail'?'readonly':''?> placeholder="<?=__('优惠券名称')?>" autocomplete="off" data-rule="<?=__('优惠券名称')?>:required" required  />
                    </div>
                </div>
                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="voucher_image"><?=__('优惠券图标：')?></label>
                    <div class="col-8">
                        <div class="inline">
                            <a href="#"  data-toggle="image" class="img-thumbnail picture_upload_replace" id="voucher_image_upload_replace_id" data-target="voucher_image">
                            <input type="hidden" class="form-control" name="voucher_image" id="voucher_image"
                                   value="" placeholder="商品单价" autocomplete="off"/>
                            <img src=""  data-placeholder="" width="120" height="120" data-toggle="tooltip" /></a>
                            <p class="help-block">120 * 120</p>
                        </div>
                        <div class="btn btn-default btn-primary J_choosePic"><?=__('从图片空间选择')?></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subtotal"><?=__('消费金额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subtotal" id="subtotal" <?=s('action') == 'detail'?'readonly':''?>  placeholder="<?=__('消费金额')?>" autocomplete="off"  data-rule="<?=__('消费金额')?>:required" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="voucher_price" title="<?=__('优惠券的消费金额须大于面额')?>" data-toggle="tooltip"><?=__('面额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="voucher_price" id="voucher_price" <?=s('action') == 'detail'?'readonly':''?>  placeholder="<?=__('面额')?>" autocomplete="off"  data-rule="<?=__('面额')?>:required" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="voucher_quantity"><?=__('可发放总数：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="voucher_quantity" id="voucher_quantity" <?=s('action') == 'detail'?'readonly':''?> placeholder="<?=__('可发放总数')?>" autocomplete="off"  data-rule="<?=__('可发放总数')?>:required" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="voucher_pre_quantity"><?=__('每人限领：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="voucher_pre_quantity" id="voucher_pre_quantity" <?=s('action') == 'detail'?'readonly':''?>  placeholder="<?=__('每人限领')?>" autocomplete="off"  data-rule="<?=__('每人限领')?>:required" autocomplete="off" />
                   <span id="one" style="font-size: 12px;color: red;" ></span>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_starttime" title="<?=__('开始时间发布之后不能修改')?>" data-toggle="tooltip"><?=__('活动开始时间：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_starttime" id="start_datetime" data-format="Y-m-d"  placeholder="<?=__('活动开始时间')?>" autocomplete="off"  <?php if(i('activity_id')){ echo 'disabled';}?> data-rule="<?=__('活动开始时间')?>:required" required  />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_endtime" title="<?=__('结束时间发布之后不能修改')?>" data-toggle="tooltip"><?=__('活动结束时间：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="activity_endtime" id="end_datetime" data-format="Y-m-d"   placeholder="<?=__('活动结束时间')?>" autocomplete="off"  <?php if(i('activity_id')){ echo 'disabled';}?> data-rule="<?=__('活动结束时间')?>:required" required  />
                    </div>
                </div>

<!--                <div class="form-group flex-row">-->
<!--                    <label class="col-3 col-form-label" for="activity_state">--><?//=__('活动状态：')?><!--</label>-->
<!--                    <div class="col-8">-->
<!--                        <label title="未开启" for="activity_state_0" class="col-form-label"><input class="cbr cbr-success form-control" id="activity_state_0" name="activity_state" value="0" type="radio"  >--><?//=__('未开启')?><!--</label>-->
<!--                        <label title="--><?//=__('正常')?><!--" for="activity_state_1" class="col-form-label"><input class="cbr cbr-success form-control" id="activity_state_1" name="activity_state" value="1" type="radio" checked >--><?//=__('正常')?><!--</label>-->
<!--                    </div>-->
<!--                </div>-->

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="activity_type" title="<?=__('“积分参与”时会员可以在积分中心用积分进行兑换；“购买参与”时会员需要在购买商品时获得；“免费参与”时会员可以点击店铺的优惠券推广广告领取优惠券。')?>" data-toggle="tooltip"><?=__('参与类型：')?></label>
                    <div class="col-8">
                        <label title="<?=__('免费参与')?>" for="activity_type_1" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="activity_type_1" name="activity_type" value="1" type="radio" checked ><?=__('免费参与')?></label>
                        <label title="积分参与" for="activity_type_2" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="activity_type_2" name="activity_type" value="2" type="radio"  ><?=__('积分参与')?></label>
                        <label title="<?=__('购买参与')?>" for="activity_type_3" class="col-form-label col-radio-label"><input class="cbr cbr-success form-control" id="activity_type_3" name="activity_type" value="3" type="radio"  ><?=__('购买参与')?></label>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="voucher_points_needed"><?=__('需要积分数：')?></label>
                    <div class="col-8" id="jf" >
<!--                        <input type="text" class="form-control" name="voucher_points_needed" id="voucher_points_needed" --><?//=s('action') == 'detail'?'readonly':''?><!--  placeholder="--><?//=__('请输入参与的积分数')?><!--" autocomplete="off"  data-rule="--><?//=__('积分')?><!--:required"  />-->
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('modules/seller/store_activity_base')?>"></script>
<script src="<?=$this->js('modules/seller/product/product_select_pic')?>"></script>
<script>
    $("#start_datetime").datetimepicker();
    $("#end_datetime").datetimepicker();
    $("#subtotal").blur(function () {
        if(isNaN($(this).val()))
        {
            $(this).val("10");
            alert("只能输入数字");
        }
    });
    $("#voucher_price").blur(function () {
        if(isNaN($(this).val()))
        {
            $(this).val("5");
            alert("只能输入数字");
        }
        // alert( $("#subtotal").val());
        // if($("#voucher_price").val()<$("#subtotal").val())
        // {
        //     $(this).val("5");
        //     alert("面额不能超过消费金额");
        // }
    });
    $("#voucher_quantity").blur(function () {
        if(isNaN($(this).val()))
        {
            $(this).val("5");
            alert("只能输入数字");
        }
    });
    $("#voucher_pre_quantity").blur(function () {
        if(isNaN($(this).val()))
        {
            $(this).val("2");
            alert("只能输入数字");
        }
    });
    $("#voucher_points_needed").blur(function () {
        if(isNaN($(this).val()))
        {
            $(this).val("30");
            alert("只能输入数字");
        }
    });
    $(function () {
        $("input[type='radio']").on("click",function () {
            var list= $('input:radio[name="activity_type"]:checked').val();
            if(list==2)
            {
                document.getElementById('jf').innerHTML = "<input type=\"text\" class=\"form-control\" name=\"voucher_points_needed\" id=\"voucher_points_needed\" <?=s('action') == 'detail' ? 'readonly' : ''?>  placeholder=\"<?=__('请输入参与的积分数')?>\" autocomplete=\"off\"  data-rule=\"<?=__('积分')?>:required\"  />";
            }else{
                document.getElementById('jf').innerHTML ="";
            }
        })

        $("#voucher_pre_quantity").blur(function () {
            var voucher_quantity=$("#voucher_quantity").val();
            var voucher_pre_quantity=$(this).val();
            if(voucher_pre_quantity>voucher_quantity)
            {
                $(this).val("1");
                $("#one").text("每人限领不能超过可发放总数");
            }
        })

    });

</script>