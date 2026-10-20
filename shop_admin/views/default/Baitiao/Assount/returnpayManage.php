<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style type="text/css">
	body {
		background-color: #fff;
		min-width: 200px;
	}
    .proimg{ width: 50px; height:50px; margin: 10px; display: inline-block;}
</style>
<?php  $info = $data["info"];   ?>
<div id="manage-wrap">
	<div class="manage-edit-box">
		<div class="box-main">

			<form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form" class="form-horizontal">
				<input type="hidden" class="form-control" name="editid" id="editid" value=""   autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="record_total"><?=__('金额：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="record_total" id="record_total" value=""  placeholder="<?=__('还款金额')?>" autocomplete="off" />
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="record_desc"><?=__('描述：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="record_desc" id="record_desc" value=""  placeholder="<?=__('描述')?>" autocomplete="off" />
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="record_total"><?=__('还款凭证：')?></label>
                    <div class="col-8">

                        <div class="prolist">
                            <?php  foreach ($data["idcardpicslist"] as $k=>$v){  ?>
                                <img   class="proimg" src="<?=$v?>">
                            <?php  }  ?>
                        </div>
                    </div>
                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label form-label-required" for="verifystatus"><?=__('状态：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('审核通过')?>" for="verifystatus_2">
                        	<input class="cbr cbr-success form-control" id="verifystatus_2" name="verifystatus" value="2" type="radio"  checked  ><?=__('审核通过')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('审核不通过')?>" for="verifystatus_3">
                        	<input class="cbr cbr-success form-control" id="verifystatus_3" name="verifystatus" value="3" type="radio"  ><?=__('审核不通过')?>
                        </label>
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
			$('#record_total').val(rowData.record_total);
            $('#record_desc').val(rowData.record_desc);
            $("input[name='verifystatus'][value='" + rowData.verifystatus + "']").click();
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

						Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Baitiao_Assount&typ=json&met=editreturn", $_form.serialize(), function (resp)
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
        $('#record_total').val('');

	}
</script>