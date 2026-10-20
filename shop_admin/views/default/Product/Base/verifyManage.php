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
				<input type="hidden" class="form-control" name="product_id" id="product_id" value="<?= @$data['product_id'] ?>"  placeholder="产品SPU-定为SPU编号" autocomplete="off" />


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="product_verify_id"><?=__('商品审核：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('审核通过')?>" for="product_verify_id_3001">
                        	<input class="cbr cbr-success form-control" id="product_verify_id_3001" name="product_verify_id" value="3001" type="radio"  checked  ><?=__('审核通过')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('审核未通过')?>" for="product_verify_id_3000">
                        	<input class="cbr cbr-success form-control" id="product_verify_id_3000" name="product_verify_id" value="3000" type="radio"  ><?=__('审核未通过')?>
                        </label>
                    </div>
                </div>
                
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="product_verify_remark"><?=__('审核失败原因：')?></label>
					<div class="col-8">
						<input type="text" class="form-control" name="product_verify_remark" id="product_verify_remark" value="<?= @$data['product_verify_remark'] ?>"  placeholder="<?=__('审核失败原因')?>" autocomplete="off" />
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
			$('#product_id').val(rowData.product_id);
			$('#product_state_id').val(rowData.product_state_id);
			$('#product_state_remark').val(rowData.product_state_remark);

            $("input[name='product_verify_id'][value='" + rowData.product_verify_id + "']").click();
			$('#product_verify_remark').val(rowData.product_verify_remark);


			//$('#keyword_find').attr("readonly", "readonly");
			//$('#keyword_find').addClass('ui-input-dis');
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
						/*
						 var keyword_find = $.trim($("#keyword_find").val());

						 var params = {keyword_find: keyword_find, keyword_replace: keyword_replace};
						 */
						var n =  __("修改");

						Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Product_Base&typ=json&met=verify", $_form.serialize(), function (resp)
						{
							if (200 == resp.status)
							{
								resp.data['id'] = resp.data['product_id'];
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
		$('#product_id').val('');

		$('#product_verify_id').val('');
		$('#product_verify_remark').val('');

	}
</script>