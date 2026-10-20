<div class="mod_box"  id="profile-manage" style="width: 600px;">
    <div class="mod_box_hd">
        <h4><?=__('编辑基础资料')?></h4>
    </div>
    <div class="mod_box_bd">

        <div class="manage-edit-box">
            <div class="box-main">
                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">

                    <input type="hidden" class="input-text form-control" name="ud_id" id="ud_id" value="<?= empty($_GET['ud_id'])?'0':$_GET['ud_id']?>" placeholder="用户id" autocomplete="off" />
                    <div class="row">

                        <div class="form-section col-xs-6" >
                            <label class="input-label" for="ud_name"><?=__('收件人')?></label>
                            <input type="text" class="input-text form-control" name="ud_name" id="ud_name" value="<?=@$data['ud_name']?>" placeholder="用户名" autocomplete="off" />
                           <p id="ud_name1" style="color: red;font-size: 8px;" ></p>
                        </div>
                        <div class="form-section col-xs-6" >
                            <label class="input-label" for="ud_mobile"><?=__('手机号')?></label>
                            <input type="text" class="input-text form-control" name="ud_mobile" id="ud_mobile" value="<?=@$data['ud_mobile']?>" placeholder="手机号" autocomplete="off" />
                            <p id="ud_mobile1" style="color: red;font-size: 8px;" ></p>
                        </div>

                        <div class="form-section col-xs-12" >
                            <input type="text" class="input-text form-control"  data-toggle="city-picker"  name="district_info" id="district_info"  autocomplete="off" value="<?= @$data['district_info']?>" />
                        </div>

                        <div class="form-section col-xs-12" >
                            <label class="input-label" for="ud_address"> <?=__('详细地址')?></label>
                            <textarea type="text" class="input-text form-control autosize" name="ud_address" id="ud_address"  placeholder="详细地址" autocomplete="off" ><?=@$data['ud_address']?></textarea>
                            <p id="ud_address1" style="color: red;font-size: 8px;" ></p>
                        </div>
                        <div class="form-section col-xs-12" >
                            <label class="input-label" for="ud_postalcode"> <?=__('邮政编码')?></label>
                            <input type="text" class="input-text form-control" name="ud_postalcode" id="ud_postalcode" value="<?=@$data['ud_postalcode']?>" placeholder="邮政编码" autocomplete="off" />
                        </div>
                        <div class="form-section col-xs-12" >
                            <input type="checkbox" class="" name="ud_is_default" value="1" id="ud_is_default" <?= @$data['ud_is_default'] ? "checked" : ""?>  />
                            <label class="" for="ud_is_default">
                                <?=__('默认地址')?>
                            </label>
                        </div>
                        <div class="form-section text-center address col-xs-12" id="div" >

                            <a class="btn btn-primary add " id="button" ><?=__('提交')?></a>
                            <a class="btn btn-default cancel" ><?=__('取消')?></a>
                        </div>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>
<script>
    $(function () {
        var res=false;
        var res1=false;
        var res2=false;
        $("#ud_name").blur(function () {
            if($(this).val()=="")
            {
                $("#ud_name1").text("收件人不能为空");
                return false;
            }else
            {
                $("#ud_name1").text("");
                return true;
            }
        });
        $("#ud_mobile").blur(function () {
            var reg=/^[1][3,4,5,7,8,9,0,2,6][0-9]{9}$/;
            if (!reg.test($(this).val())) {
                $("#ud_mobile1").text("请填写正确的手机号");
                return false;
            } else {
                $("#ud_mobile1").text("");
                return true;
            }
        });

        $("#ud_address").blur(function () {
            if($(this).val()=="")
            {
                $("#ud_address1").text("详细地址不能为空");
                return false;

            }else
            {
                $("#ud_address1").text("");
                return true;
            }
        })
        $("#button").click(function () {
            var ud_mobile1=true;
                var reg=/^[1][3,4,5,7,8][0-9]{9}$/;
                if (!reg.test($("#ud_mobile").val())) {
                    ud_mobile1=false;
                }
            if($("#district_info").val()!="" && $("#ud_name").val()!="" && $("#ud_mobile").val()!="" && ud_mobile1 && $("#ud_address").val()!="" && $("#ud_postalcode").val()!="" )
            {
                return true;
            }else {
                alert("请编辑完整的基础资料");
                return false;
            }
        })

    })

</script>