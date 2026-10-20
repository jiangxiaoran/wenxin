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
				<input type="hidden" class="form-control" name="goods_id" id="goods_id" value="<?= @$data['goods_id'] ?>"  placeholder="产品SPU-定为SPU编号" autocomplete="off" />


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="goods_verify"><?=__('商品审核：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('审核通过')?>" for="goods_verify_3001">
                        	<input class="cbr cbr-success form-control" id="goods_verify_3001" name="goods_verify" value="3001" type="radio"  checked  ><?=__('审核通过')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('审核未通过')?>" for="goods_verify_3000">
                        	<input class="cbr cbr-success form-control" id="goods_verify_3000" name="goods_verify" value="3000" type="radio"  ><?=__('审核未通过')?>
                        </label>
                    </div>
                </div>
                
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="goods_verify_remark"><?=__('审核失败原因：')?></label>
					<div class="col-8">
						<input type="text" class="form-control" name="goods_verify_remark" id="goods_verify_remark" value="<?= @$data['goods_verify_remark'] ?>"  placeholder="<?=__('审核失败原因')?>" autocomplete="off" />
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
			$('#goods_id').val(rowData.goods_id);

            $("input[name='goods_verify'][value='" + rowData.goods_verify + "']").click();
			$('#goods_verify_remark').val(rowData.goods_verify_remark);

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
				$.dialog.confirm(__('修改立马生效,是否继续？'), function ()
					{
						var n =  __("修改");

						Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=catering&ctl=Goods_Base&typ=json&met=verify", $_form.serialize(), function (resp)
						{
							if (200 == resp.status)
							{
								resp.data['id'] = resp.data['goods_id'];
								parent.parent.Public.tips({content: n + __("成功！")});
								callback && "function" == typeof callback && callback(resp.data, 'edit', window, window)
							}
							else
							{
								parent.parent.Public.tips({type: 1, content: n + __("失败！") + resp.msg})
							}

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

</script>