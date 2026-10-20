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
                    
                   	<label class="col-3 col-form-label" for="user_state"><?=__('已选用户')?>：</label>
                    <div class="col-8">
                        <?=$data['user_nickname_row']?>
                    </div>
                     <label class="col-3 col-form-label" for="user_state"><?=__('选择优惠券')?>：</label>
                     <div class="col-8">
                         <select name="activity_id" id="activity_id" class="col-form-labe form-control">
                         	<option >请选择</option>
                         	<?php foreach($data['items'] as $key=>$val){ ?>
                             <option  value="<?=$val['activity_id']?>"><?=$val['activity_name']?></option>
                            <?php }?>
                         </select>
                    </div>
                    <label class="col-3 col-form-label" for="user_state"><?=__('优惠券数量')?>：</label>
                    <div class="col-8">
                        <input type='text' class='form-control input-text' id="num" name='num' placeholder='' autocomplete="off"  >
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
            send_data['user_id_row']       = $.cookie('user_id_row_message');
            send_data['activity_id']       = $('#activity_id').val();
            send_data['num']       = $('#num').val();
				var me = this;
				// 提交表单之前，hold住表单，防止重复提交
				
				var n =  __("审核");
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=account&ctl=User_Info&met=sendCouponsUsers&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                        parent.Public.tips({content: __('发放成功！')});
                        callback && "function" == typeof callback && callback(rowData, oper, window)
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('发放失败！') + data.msg});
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