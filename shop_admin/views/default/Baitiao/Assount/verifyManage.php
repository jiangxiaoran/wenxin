<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
	body {
		background-color: #fff;
		min-width: 200px;
	}
    .imgicard{ width: 100px; height: 100px;}
</style>
<div id="manage-wrap">
	<div class="manage-edit-box">
		<div class="box-main">

			<form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal">
				<input type="hidden" class="form-control" name="editid" id="editid" value="<?= @$data['editid'] ?>"   autocomplete="off" />


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="username"><?=__('姓名：')?></label>
                    <div class="col-8">
                       <span class="username" id="username"></span>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="usermobile"><?=__('电话：')?></label>
                    <div class="col-8">
                        <span class="usermobile" id="usermobile"></span>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="useraddress"><?=__('地址：')?></label>
                    <div class="col-8">
                        <span class="useraddress" id="useraddress"></span>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="usernumber"><?=__('身份证号：')?></label>
                    <div class="col-8">
                        <span class="usernumber" id="usernumber"></span>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="usericcardzhengpic"><?=__('身份证正面：')?></label>
                    <div class="col-8">
                        <img   class=" imgicard  usericcardzhengpic" id="usericcardzhengpic"  src="">

                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="useridcardfanpic"><?=__('身份证反面：')?></label>
                    <div class="col-8">
                        <img   class=" imgicard  useridcardfanpic" id="useridcardfanpic"  src="">

                    </div>
                </div>

                <div class="form-group flex-row" id="baipromain" >
                    <label class="col-3 col-form-label" for="baitiaopropic"><?=__('白条协议：')?></label>
                    <div class="col-8">
                        <img   class=" imgicard  baitiaopropic" id="baitiaopropic"  src="">
                    </div>
                </div>



                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="status_id"><?=__('状态：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('审核通过')?>" for="status_id_2">
                        	<input class="cbr cbr-success form-control" id="status_id_2" name="status" value="2" type="radio"  checked  ><?=__('审核通过')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('审核不通过')?>" for="status_id_3">
                        	<input class="cbr cbr-success form-control" id="status_id_3" name="status" value="3" type="radio"  ><?=__('审核未通过')?>
                        </label>
                    </div>
                </div>
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="product_verify_remark"><?=__('审核失败原因：')?></label>
					<div class="col-8">
						<input type="text" class="form-control" name="notes" id="notes" value="<?= @$data['notes'] ?>"  placeholder="<?=__('审核失败原因')?>" autocomplete="off" />
					</div>
				</div>

			</form>
		</div>
	</div>
</div>
<script type="text/javascript">
	var curRow, curCol, curArrears, $grid = $("#grid"), $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;

	initPopBtns();
	initField();

	function initField()
	{
		if (rowData.id)
		{
			$('#editid').val(rowData.id);
			$('#notes').val(rowData.notes);

            $("input[name='status'][value='" + rowData.status + "']").click();

            $('#username').html(rowData.username);
            $('#usermobile').html(rowData.usermobile);
            $('#useraddress').html(rowData.useraddress);
            $('#usernumber').html(rowData.usernumber);

            $('#usericcardzhengpic').attr("src",rowData.usericcardzhengpic);
            $('#useridcardfanpic').attr("src",rowData.useridcardfanpic);
            $('#baitiaopropic').attr("src",rowData.baitiaopropic);


		}
	}

	function initPopBtns()
	{
		var btn =  [__("确定"), __("取消")];
		$api.button({
			id: "confirm", name: btn[0], focus: !0, callback: function ()
			{
				postData(oper, rowData.id);
				return $_form.trigger("submit"), !1;
			}
		}, {id: "cancel", name: btn[1]})
	}

	function postData(oper, id)
	{
		$_form.validate({
			ignore: ':hidden',
			submitHandler: function (form)
			{
				var me = this;
				// 提交表单之前，hold住表单，防止重复提交
				

				$.dialog.confirm(__('修改立马生效,是否继续？'), function ()
					{

						var n =  __("修改");

						Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Baitiao_Assount&typ=json&met=verify", $_form.serialize(), function (resp)
						{
							if (200 == resp.status)
							{
								resp.data['id'] = resp.data['id'];
								parent.parent.Public.tips({content:__("审核成功！")});
								callback && "function" == typeof callback && callback(resp.data, 'edit', window, window)
							}
							else
							{
								parent.parent.Public.tips({type: 1, content:__("审核失败！") + resp.msg})
							}

							// 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
							
						})
					},
					function ()
					{
						
					});
			},
		});$_form.on("click", "a.submit-btn", function (e)
		{
			$(e.delegateTarget).trigger("submit");
		});
	}

	

	//设置表单元素回车事件
	function bindEventForEnterKey()
	{
		Public.bindEnterSkip($_form, function()
		{
			$('#grid tr.jqgrow:eq(0) td:eq(0)').trigger('click');
		});
	}

	function resetForm(t)
	{

        $('#editid').val('');
        $('#notes').val('');

	}
</script>