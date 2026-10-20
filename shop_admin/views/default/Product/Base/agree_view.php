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
				<input type="hidden" class="form-control" name="apply_id" id="apply_id" value="<?= $_REQUEST['apply_id'] ?>" autocomplete="off" />


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="apply_status"><?=__('选择状态：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('申请通过')?>" for="apply_status_1">
                        	<input class="cbr cbr-success form-control" id="apply_status_1" name="apply_status" value="1" type="radio"  checked  ><?=__('申请通过')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('申请未通过')?>" for="apply_status_2">
                        	<input class="cbr cbr-success form-control" id="apply_status_2" name="apply_status" value="2" type="radio"  ><?=__('申请不通过')?>
                        </label>
                    </div>
                </div>
                
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="apply_result"><?=__('不通过原因：')?></label>
					<div class="col-8">
						<input type="text" class="form-control" name="apply_result" id="apply_result"  placeholder="<?=__('不通过原因')?>" autocomplete="off" />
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
			$('#apply_id').val(rowData.apply_id);
               $("input[name='apply_status'][value='" + rowData.apply_status + "']").click();
			$('#apply_result').val(rowData.apply_result);
		}
	}

	function initPopBtns()
	{
		var btn = "add" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];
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

						Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=seller&ctl=Product_Base&typ=json&met=verifyAdminProduct", $_form.serialize(), function (resp)
						{
							if (200 == resp.status)
							{
								resp.data['id'] = resp.data['apply_id'];
								parent.parent.Public.tips({content: n + __("成功！")});
								callback && "function" == typeof callback && callback(resp.data, 'edit', window, window)
							}
							else
							{
								parent.parent.Public.tips({type: 1, content: n + __("失败！") + resp.msg})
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
		$('#apply_id').val('');

		$('#apply_status').val('');
		$('#apply_result').val('');

	}
</script>