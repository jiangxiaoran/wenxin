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
				<input type="hidden" class="form-control" name="plus_id" id="plus_id" value="<?= @$data['id'] ?>"  placeholder="产品SPU-定为SPU编号" autocomplete="off" />
				<div class="form-group flex-row">
					<label class="col-3 col-form-label form-label-required" for="plus_product_state_remark"><?=__('违规原因')?></label>
					<div class="col-8">
						<input type="text" class="form-control" name="plus_product_state_remark" id="plus_product_state_remark" value="<?= @$data['plus_product_state_remark'] ?>"  placeholder="<?=__('违规原因')?>" autocomplete="off" />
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
			$('#plus_id').val(rowData.id);
			$('#plus_product_state_remark').val(rowData.plus_product_state_remark);
		}
	}

	function initPopBtns()
	{
		var btn = "add" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];
		$api.button({
			id: "confirm", name: btn[0], focus: !0, callback: function ()
			{

				postData(oper, rowData.id);
				return cancleGridEdit(), $_form.trigger("submit"),!1;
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

                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Plus_Base&typ=json&met=close", $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status  )
                            {
                                resp.data['id'] = resp.data['id'];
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
	function cancleGridEdit()
	{
		null !== curRow && null !== curCol && ($grid.jqGrid("saveCell", curRow, curCol), curRow = null, curCol = null)
	}

	//设置表单元素回车事件
	function bindEventForEnterKey()
	{
		Public.bindEnterSkip($_form, function()
		{
			$('#grid tr.jqgrow:eq(0) td:eq(0)').trigger('click');
		});
	}

	
</script>