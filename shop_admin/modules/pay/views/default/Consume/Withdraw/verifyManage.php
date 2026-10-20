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

			<form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal">
				<input type="hidden" class="form-control" name="withdraw_id" id="withdraw_id" value=""   autocomplete="off" />


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="withdraw_state"><?=__('提现审核：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('审核通过')?>" for="withdraw_state_1">
                        	<input class="cbr cbr-success form-control" id="withdraw_state_1" name="withdraw_state" value="1" type="radio"  checked  ><?=__('审核通过')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('审核未通过')?>" for="withdraw_state_0">
                        	<input class="cbr cbr-success form-control" id="withdraw_state_0" name="withdraw_state" value="0" type="radio"  ><?=__('审核未通过')?>
                        </label>
                    </div>
                </div>
                
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="withdraw_desc"><?=__('审核备注：')?></label>
					<div class="col-8">
						<input type="text" class="form-control" name="withdraw_desc" id="withdraw_desc" value=""  placeholder="<?=__('备注')?>" autocomplete="off" />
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
			$('#withdraw_id').val(rowData.withdraw_id);
            $("input[name='withdraw_state'][value='" + rowData.withdraw_state + "']").click();
			$('#withdraw_desc').val(rowData.withdraw_desc);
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
				

				$.dialog.confirm(__('审核之后不可以更该,是否继续？'), function ()
					{
						

						Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=pay&ctl=Consume_Withdraw&met=edit&typ=json", $_form.serialize(), function (resp)
						{
							if (200 == resp.status)
							{
								resp.data['id'] = resp.data['withdraw_id'];
								parent.parent.Public.tips({content:  __("操作成功！")});
								callback && "function" == typeof callback && callback(resp.data, 'edit', window, window)
							}
							else
							{
								parent.parent.Public.tips({type: 1, content: __("操作失败！") + resp.msg})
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
		$('#withdraw_id').val('');
		$('#withdraw_desc').val('');
	}
</script>