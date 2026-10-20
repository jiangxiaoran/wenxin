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
                <div class="form-group flex-row">
                    <input type="hidden" id="user_id" name="user_id" value="<?=s("user_id")?>" >
                    <label class="col-4 col-form-label"  for="user_certification"><?=__('实名认证审核')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('审核通过')?>" >
                        <input  name="user_certification"  value="1" type="radio"  >
                        <?=__('审核通过')?></label>
                        <label class="col-form-label col-radio-label" title="<?=__('审核未通过')?>" >
                        <input  name="user_certification" value="3" type="radio"  >
                        <?=__('审核未通过')?></label>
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
            var send_data =  {}
            //通用设置
            send_data['user_id']       = $("#user_id").val();
            send_data['user_certification']   = $('input[name=user_certification]:radio:checked').val();
				var me = this;
				// 提交表单之前，hold住表单，防止重复提交
				
				var n =  __("审核");
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=editCertification&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                        parent.Public.tips({content: __('状态修改成功！')});
                        callback && "function" == typeof callback && callback(rowData, oper, window)
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('状态修改失败！') + data.msg});
                    }
                });
			},
		});

	}

    function cancleGridEdit()
    {
        null !== curRow && null !== curCol && ($grid.jqGrid("saveCell", curRow, curCol), curRow = null, curCol = null)
    }
</script>