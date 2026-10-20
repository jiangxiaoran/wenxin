<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main" style="padding: 0">
            <form role="form" class="box-main" method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                    <input type="hidden" class="form-control" name="order_id" id="order_id"  placeholder="<?=__('订单Id')?>" autocomplete="off" />
                    <input type="hidden" class="form-control" name="stock_bill_id" id="stock_bill_id" value="" >

                    <input type="hidden" class="form-control" name="order_logistics_id" id="order_logistics_id" value="" >
                
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="logistics_time">发货日期：</label>
                        <div class="col-8">
                            <input type="text"  class="form-control" name="logistics_time" id="logistics_time" value=" <?php echo date('Y-m-d H:i:s');?>"  placeholder="<?=__('请选择日期')?>" required >
                        </div>
                    </div>

                     <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="shipping_id">发货地址：</label>
                        <div class="col-8">
                           
                            <select name="shipping_id" id="shipping_id" class="form-control selectpicker">
                            <?php foreach ($data['data']['shipper_row'] as $key => $row ) { ?>
                               <option value="<?=$row['ss_id']?>" <?php if( $row['ss_is_default'] ){?> selected <?php } ?>><?=$row['ss_province'].$row['ss_city'].$row['ss_county'].$row['ss_address']?></option>
                            <?php } ?>
                            </select>

                        </div>
                        
                    </div>

                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="logistics_id">物流公司：</label>
                        <div class="col-8">
                            <select name="logistics_id" id="logistics_id" class="form-control selectpicker">
                            <?php foreach ($data['data']['express_row'] as $key => $row ) { ?>
                               <option value="<?=$row['logistics_id']?>"><?=$row['logistics_name']?></option>
                            <?php } ?>
                            </select>

                        </div>
                        
                    </div>
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="order_tracking_number">物流单号：</label>
                        <div class="col-8">
                            <input type="text"  class="form-control" name="order_tracking_number" id="order_tracking_number" placeholder="<?=__('请物流单号')?>" required >
                        </div>
                    </div>
                    <div class="form-group flex-row">
                        <label class="col-3 col-form-label" for="logistics_explain">物流备注：</label>
                        <div class="col-8">
                            <input type="text"  class="form-control" name="logistics_explain" id="logistics_explain" placeholder="<?=__('请物流备注')?>" required >
                        </div>
                    </div>
            </form>
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script>
    $(function() {
    
        var shipper_default_row = <?=encode_json($data['data']['shipper_row'])?>;
        var express_default_row = <?=encode_json($data['data']['express_row'])?>;

        // 如下快递公司支持无需账号直接打印，可通过快递鸟后台直接申请开通：
        // 顺丰（SF）、EMS（EMS）（仅支持广东省内发货）、快捷快递（FAST）、宅
        // 急送（ZJS）、邮政快递包裹（YZPY）、中铁快运（ZTKY）
        var express_free_row    = ['SF','FAST','ZJS','YZPY','ZTKY'];

        // 使用不到这个功能，暂时屏蔽
        express_free_row = [] ; 


        $('#logistics_id').on('changed.bs.select', function (e, i, s, v) {
           

            var val  = $(this).val(),
                pval = v,
                t    = express_default_row[val];

                if( $.inArray( t.express_pinyin, express_free_row ) > -1 ){
                    $('#order_tracking_number').attr('readonly',false).data('pick',true).val('点击获取物流单号');
                    if( val !== pval ){
                        $('#logistics_template').remove();
                    }

                } else {
                    $('#logistics_template').remove();
                    $('#order_tracking_number').val('').data('pick',false).attr('readonly',false);
                }
        });

        $('#shipping_id').on('changed.bs.select', function (e, i, s, v) {

            var val  = $(this).val(),
                pval = v,
                t    = express_default_row[val];
                if( val !== pval ){
                    $('#order_tracking_number').val('').data('pick',false).attr('readonly',false);
                    $('#logistics_template').remove();
                }
        });

        if( express_default_row && $.inArray( express_default_row.express_pinyin, express_free_row ) > -1 ){
            $('#order_tracking_number').attr('readonly',false).data('pick',true);
        }

        $('#order_tracking_number').click(function(){
            var shipping_id = $('#shipping_id').val();
            if( !shipping_id || shipping_id <= 0 ){
                alert('请选择发货地址');
                return;
            }
            var params = {
                order_id : $('#order_id').val(),
                shipping_id : shipping_id,
                logistics_id : $('#logistics_id').val(),
                logistics_explain : $('#logistics_explain').val(),
            };

            if( $(this).data('pick') ){
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=sendOrderLogistics&typ=json', params, function (resp)
                {
                    if (200 == resp.status)
                    {   
                        $('#order_tracking_number').val(resp.data.Order.LogisticCode).data('pick',false);
                        $('#manage-form').append('<div class="form-group flex-row" id="logistics_template"><label class="col-2 col-form-label"><input type="hidden" name="logistics_eorder_id" value="'+resp.data.Order.EorderId+'"/></label><div class="col-8">' + resp.data.PrintTemplate + '</div></div>');  
                        
                    }
                    else
                    {
                        parent.parent.Public.tips({type: 1, content: __("failure") + resp.msg})
                    }
                })
            }
        })


        var offline = {
            $form:$('#manage-form'),

            //manage+++++++++++++++++++++++++++++
            initPopBtns : function (api, validator_opt)
            {
                this.$api = api;
                var $handle = this;
                var oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;

                $_form = this.$form;

                var btn = "add" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];


                if (api.config.ok)
                {
                   
                }
                else
                {
                    
                    api.button({
                        id: "confirm", name: btn[0], focus: !0, callback: function ()
                        {   
                            $handle.postData(validator_opt);
                            return $_form.trigger("submit"), !1;
                        }
                    }, {id: "cancel", name: btn[1]})
                }
            },

            postData : function (validator_opt)
            {
                var api = this.$api;
                var oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;

                var $grid = this.$grid;
                var $handle = this;
                var $_form = this.$form;

                var validator_opt = $.extend({
                    ignore: ':hidden',
                    submitHandler: function (form)
                    {
                        var me = this;
                        // 提交表单之前，hold住表单，防止重复提交
                        

                        $.dialog.confirm(__("修改立马生效,是否继续？"), function ()
                            {
                                var n = "add" == oper ? __("新增") : __("修改");


                                var  params = $_form.serializeJSON();

                                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Order_Base&met=saveOrderLogistics&typ=json', params, function (resp)
                                {
                                    if (200 == resp.status)
                                    {
                                        resp.data['id'] = resp.data[$handle.$priKey];
                                        resp.data['operate'] = null;

                                        parent.parent.Public.tips({content: n + __("成功！")});
                                        //callback && "function" == typeof callback && callback(resp.data, oper, window)
                                        callback && "function" == typeof callback && callback(resp.data, oper, $handle, window)
                                    }
                                    else
                                    {
                                        parent.parent.Public.tips({type: 1, content: n + __("failure") + resp.msg})
                                    }

                                    // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                                    
                                })
                            },
                            function ()
                            {
                               
                            });
                    },
                }, validator_opt);

                $_form.validate(validator_opt);
                $_form.on("click", "a.submit-btn", function (e)
                {
                    $(e.delegateTarget).trigger("submit");
                });
            },
            cancleGridEdit : function ()
            {
            }
        };

        //manage
        if (frameElement && frameElement.api) {
            //var curRow, curCol, curArrears;
            var api = frameElement.api;

            if (api.data.isFilter)
            {
                $opt = {
                    
                };

                $('#search_box').show()
            }
            else
            {
                $('#search_box').hide()
            }


            $('#order_id').val(frameElement.api.data.rowData.order_id);
            $('#stock_bill_id').val(frameElement.api.data.rowData.stock_bill_id);

            
            if ('add' == frameElement.api.data.oper)
            {
            
            }
            else
            {

                $('#order_logistics_id').val(frameElement.api.data.rowData.order_logistics_id);
                $('#logistics_explain').val(frameElement.api.data.rowData.logistics_explain);
                $('#logistics_number').val(frameElement.api.data.rowData.logistics_number);
                $('#logistics_time').val(frameElement.api.data.rowData.logistics_time);
                $('#logistics_name').val(frameElement.api.data.rowData.logistics_name);
            }
      
            offline.initPopBtns(api, {});



            $(".box-main .form-section:has(label)").each(function(i, el)
            {
                var $this = $(el),
                    $label = $this.find('label'),
                    $input = $this.find('.form-control');

                $input.on('focus', function()
                {
                    $this.addClass('form-section-active');
                    $this.addClass('form-section-focus');
                });

                $input.on('keydown', function()
                {
                    $this.addClass('form-section-active');
                    $this.addClass('form-section-focus');
                });

                $input.on('blur', function()
                {
                    $this.removeClass('form-section-focus');

                    if(!$.trim($input.val()))
                    {
                        $this.removeClass('form-section-active');
                    }
                });

                $label.on('click', function()
                {
                    $input.focus();
                });

                if($.trim($input.val()))
                {
                    $this.addClass('form-section-active');
                }
            });
        }
    });

</script>
<script>
    $("#logistics_time").datetimepicker();
</script>