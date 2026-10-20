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
				<input type="hidden" class="form-control" name="moments_id" id="moments_id" value="<?= @$data['moments_id'] ?>" autocomplete="off" />


                <div class="form-group flex-row">
                    <label class="col-4 col-form-label" for="moments_status"><?=__('动态审核：')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('审核通过')?>" for="moments_status_1"><input class="cbr cbr-success form-control" id="moments_status_1" name="moments_status" value="1" type="radio"  ><?=__('审核通过')?></label>
                        <label class="col-form-label col-radio-label" title="<?=__('帖子显示状态')?>审核未通过" for="moments_status_0"><input class="cbr cbr-success form-control" id="moments_status_0" name="moments_status" value="0" type="radio"  ><?=__('审核不通过')?></label>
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
			$('#moments_id').val(rowData.moments_id);
			$('#moments_status').val(rowData.moments_status);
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
            rules: {
                //'icp_number': 'required;email;'
            },
            submitHandler: function (form)
            {
                var me = this;
                // 提交表单之前，hold住表单，防止重复提交
               
               $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Moments_Base&met=status&typ=json', $_form.serialize(), function (data)
                        {
                            if (data.status == 200)
                            {
                                parent.Public.tips({content: __('修改操作成功！')});

                                if(callback && typeof callback == 'function'){
                                	rowData.moments_status = data.data.moments_status;
					                callback(rowData, 'edit', window);
					            }

                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }

                            // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                           
                        });
                    },
                    function ()
                    {
                       
                    });
            },
        }); $_form.on("click", "a#submit-btn", function (e)
        {
            $_form.trigger("submit");
        });

	}

	function resetForm(t)
	{
		$('#moments_id').val('');

		$('#moments_status').val('');

	}
</script>