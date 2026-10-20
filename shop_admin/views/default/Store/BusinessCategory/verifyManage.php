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
				<input type="hidden" class="form-control" name="store_business_category_id" id="store_business_category_id" value="<?= @$data['store_business_category_id'] ?>" autocomplete="off" />


                <div class="form-group flex-row">
                    <label class="col-4 col-form-label" for="store_business_category_state_id"><?=__('经营类目审核：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('审核通过')?>" for="store_business_category_state_id_1020"><input class="cbr cbr-success form-control" id="store_business_category_state_id_1020" name="store_business_category_state_id" value="1020" type="radio"  checked ><?=__('审核通过')?></label>
                        <label class="col-form-label col-radio-label" title="<?=__('审核未通过')?>" for="store_business_category_state_id_1030"><input class="cbr cbr-success form-control" id="store_business_category_state_id_1030" name="store_business_category_state_id" value="1030" type="radio"  ><?=__('审核未通过')?></label>
                    </div>
                </div>
               

			</form>
		</div>
	</div>
</div>
<script type="text/javascript">
	var curRow, curCol, curArrears, $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;

	initPopBtns();
	initField();

	function initField()
	{
		if (rowData.id)
		{
			$('#store_business_category_id').val(rowData.store_business_category_id);
			$('#store_business_category_state_id').val(rowData.store_business_category_state_id);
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
			theme: 'yellow_bottom',
			timely: 1,
			stopOnError: true,
			fields: {
				//'keyword_find': 'required;'
			},
			submitHandler: function (form)
			{	

				var me = this;
				// 提交表单之前，hold住表单，防止重复提交
				
				var n =  __("审核");

				Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Store_BusinessCategory&typ=json&met=verify", $_form.serialize(), function (resp)
				{	
					if (200 == resp.status)
					{
						resp.data['id'] = resp.data['store_business_category_id'];
						parent.parent.Public.tips({content: __("审核成功！")});
						callback && "function" == typeof callback && callback(resp.data, 'edit', window)
					}
					else
					{
						parent.parent.Public.tips({type: 1, content: __("审核失败！") + resp.msg})
					}

					// 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
					
				})
			},
		});
		$_form.on("click", "a.submit-btn", function (e)
		{
			$(e.delegateTarget).trigger("submit");
		});
	}

	function resetForm(t)
	{
		$('#store_business_category_id').val('');

		$('#store_business_category_state_id').val('');

	}
</script>