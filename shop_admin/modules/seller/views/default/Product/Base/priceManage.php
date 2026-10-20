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
                    
                        <ul style="width: 97%"> 
                        <?php foreach($data as $key=>$val){ ?>   
                        <li> 
                        <table  class="text-nowrap table table-bordered table-hover">
                            <input class="form-control input-text-75" type="hidden" value="<?=$val['product_id']?>" name="product_id[]">
                            <h4>商品名称：<?=$val['product_name']?></h4>
                            <tr>
                                <th style="text-align: center; width: 150px; background-color: #eff4fc;">规格</th>
                                <th style="text-align: center; width: 150px; background-color: #eff4fc;">市场价</th>
                                <th style="text-align: center; width: 150px; background-color: #eff4fc;">零售价</th>
                                <!-- <th style="text-align: center; width: 150px; background-color: #eff4fc;">最低零售价</th>
                                <th style="text-align: center; width: 150px; background-color: #eff4fc;">最高零售价</th> -->
                                <th style="text-align: center; width: 150px; background-color: #eff4fc;">库存</th>
                                <th style="text-align: center; width: 150px; background-color: #eff4fc;">库存预警</th>
                            </tr>
                            <?php foreach($val['items'] as $k=>$v){ ?>
                            <tr class="class-item">
                                <input class="form-control input-text-75 item-id"  type="hidden" value="<?=$v['item_id']?>" name="item_id[<?=$k?>]">
                                <td><?=$v['item_name']?></td>
                                <td><input class="form-control input-text-75 market-price" type="text"  name="item_market_price[<?=$k?>]" value="<?=$v['item_market_price']?>"></td>
                                <td><input class="form-control input-text-75 unit-price" type="text" name="item_unit_price[<?=$k?>]" value="<?=$v['item_unit_price']?>"><label id="" class="error" for=""></label></td>
                              <!--   <td><input class="form-control input-text-75" type="text" name="item_min_retail_price[<?=$k?>]" value="<?=$v['item_min_retail_price']?>"></td>
                                <td><input class="form-control input-text-75" type="text" name="item_max_retail_price[<?=$k?>]" value="<?=$v['item_max_retail_price']?>"></td> -->
                                <td><input class="form-control input-text-75 quantity"  type="text" name="item_quantity[<?=$k?>]" value="<?=$v['item_quantity']?>"></td>
                                <td><input class="form-control input-text-75 warn-quantity"  type="text" name="item_warn_quantity[<?=$k?>]" value="<?=$v['item_warn_quantity']?>"></td>
                            </tr>
                            <?php } ?>
                        </table>
                        </li>
                        <?php } ?>
                        </ul>
                    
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
				
			},
			submitHandler: function (form)
			{	
                               
          
				var me = this;
				// 提交表单之前，hold住表单，防止重复提交
				
				var n =  __("审核");
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=editPrice&typ=json', $_form.serialize(), function (data)
                {
                    if (data && data.status == 200)
                    {
                        parent.Public.tips({content: __('修改成功！')});
                        callback && "function" == typeof callback && callback(rowData, oper, window)
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('修改失败！') + data.msg});
                    }
                });
			},
		});

	}

    function cancleGridEdit()
    {
        null !== curRow && null !== curCol && ($grid.jqGrid("saveCell", curRow, curCol), curRow = null, curCol = null)
    }

    $('.market-price').blur(function(){
        var market_price = parseInt($(this).val());
        if(!market_price){
            parent.Public.tips({type: 1, content: __('市场价必须填写！')});
        }
    })
    $('.unit-price').blur(function(){
        var unit_price = parseInt($(this).val());
        if(!unit_price){
            parent.Public.tips({type: 1, content: __('零售价必须填写！')});
        }
        var market_price = parseInt($(this).parents('.class-item').find('.market-price').val());
        console.log(market_price);
        if(unit_price>market_price){
            parent.Public.tips({type: 1, content: __('零售价不能大于市场价！')});
        }
    })
    $('.quantity').blur(function(){
        var quantity = parseInt($(this).val());
        if(!quantity){
            parent.Public.tips({type: 1, content: __('库存必须填写！')});
        }
    })
    $('.warn-quantity').blur(function(){
        var warn_quantity = parseInt($(this).val());
        if(!warn_quantity){
            parent.Public.tips({type: 1, content: __('库存预警必须填写！')});
        }
        var quantity = parseInt($(this).parents('.class-item').find('.quantity').val());
        if(warn_quantity>quantity){
            parent.Public.tips({type: 1, content: __('库存预警不能大于库存！')});
        }
    })
</script>