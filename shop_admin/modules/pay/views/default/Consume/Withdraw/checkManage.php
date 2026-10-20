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
                    <label class="col-3 col-form-label" for="withdraw_state"><?=__('审核状态：')?></label>
                    <div class="col-8">
						<input type="text" class="form-control" name="withdraw_state" id="withdraw_state" value=""  placeholder="<?=__('状态')?>" autocomplete="off"  readonly />
					</div>
                </div>
                
				<div class="form-group flex-row">
					<label class="col-3 col-form-label" for="withdraw_desc"><?=__('审核备注：')?></label>
					<div class="col-8">
						<input type="text" class="form-control" name="withdraw_desc" id="withdraw_desc" value=""  placeholder="<?=__('备注')?>" autocomplete="off"  readonly />
					</div>
				</div>

				<div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="withdraw_opertime"><?=__('操作时间')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control " name="withdraw_opertime" id="withdraw_opertime"  placeholder="<?=__('操作时间')?>" autocomplete="off"  readonly />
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

			
            if(rowData.withdraw_state == 1){
                $('#withdraw_state').val("提现通过");
            }
            if(rowData.withdraw_state == 0){
                $('#withdraw_state').val("审核失败");
            }
            if(rowData.withdraw_state == 2){
                $('#withdraw_state').val("申请中");
            }

			$('#withdraw_desc').val(rowData.withdraw_desc);
			$('#withdraw_opertime').val(rowData.withdraw_opertime);

			
		}
	}

	function initPopBtns()
	{
		var btn =  [];
		/*****
		$api.button({
			id: "confirm", name: btn[0], focus: !0, callback: function ()
			{
				postData(oper, rowData.id);
				return $_form.trigger("submit"), !1;
			}
		}, {id: "cancel", name: btn[1]})
		****/
	}

	function postData(oper, id)
	{
		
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