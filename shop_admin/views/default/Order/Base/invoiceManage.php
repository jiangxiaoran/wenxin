<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<style>
    .require-tip{color:red;padding-left:3px;}
    .tag-item{
        position: relative;
        display: block;
        width: 402px;
        margin-bottom:20px;
    }
    .tag-item .picture_delete{
        position: absolute;
        z-index: 91;
        top: -11px;
        right: 1px;
        width: 18px;
        height: 18px;
        font-size: 16px;
        line-height: 18px;
        color: #fff;
        text-align: center;
        cursor: pointer;
        background: rgba(153,153,153,.6);
        border-radius: 10px;
        display: none;
    }

    .tag-item:hover .picture_delete {
        display: block;
    }
    .tag-item .picture_delete:hover {
        color: #FFF;
        background: #000;
    }

    .btns{
        border: 1px solid #e5e5e5;
        cursor: pointer;
        width: 35px;
        height: 35px;
        display:inline-block;
        text-align: center;

    }
    .btns .add-plus{ line-height: 35px; }
    .coltitles{color: rgba(57,137,236,1);}

    .oHbox{
        display:flex;
        justify-content:flex-start;
        padding:10px;
        flex-direction:column;
    }
    .oHbox .oItemBox1{
        display:flex;
        justify-content:flex-start;
        flex-direction:row;
    }
    .oHbox .oItemBox2{
        display:flex;
        justify-content:flex-start;
        padding:10px 0;
        flex-direction:column;
    }
    .invoiceInfo{
        display:flex;
        justify-content:space-between;
        flex-direction:row;
    }
    .invoiceInfo div{
        margin:0 20px;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <div style="max-height:500px;overflow-y:scroll;">
                <?php foreach($data['invoice_list']  as $key=>$value){ ?>
                    <div class="oHbox">
                        <div class="oItemBox1">
                            <div>订单号：</div>
                            <div><?=$value['order_id'];?></div>
                        </div>
                        <div class="oItemBox2">
                            <div style="margin-bottom:10px;">
                                <span style="font-weight:bold;">开票信息</span>
                            </div>
                            <div class="invoiceInfo">
                                <div><span class="hTitle">发票类型：</span><span><?php if($value['invoice_kind_id'] ==1){?>普票<?php }else{ ?>专票<?php } ?></span></div>
                                <div><span class="hTitle">发票抬头：</span><span><?=$value['order_invoice_title'];?></span></div>
                                <div><span class="hTitle">纳税人识别号：</span><span><?=$value['invoice_company_code'];?></span></div>
                                <div><span class="hTitle">开票金额：</span><span><?=$value['invoice_amount'];?></span></div>
                            </div>
                            
                            <div class="invoiceInfo" style="margin-top:20px;">
                                <div><span class="hTitle">电话：</span><span><?=$value['invoice_company_phone'];?></span></div>
                                <div><span class="hTitle">开户银行：</span><span><?=$value['invoice_company_bank'];?></span></div>
                                 <div><span class="hTitle">开户银行账号：</span><span><?=$value['invoice_company_bank_account'];?></span></div>
                               
                            </div>
                            
                            
                              <div class="invoiceInfo" style="margin-top:20px;">
                                <div><span class="hTitle">地址：</span><span><?=$value['invoice_company_address'];?></span></div>
                            </div>
                            
                        </div>
                    </div>
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th class="text-center"></th>
                                <th class="text-center"><?=__('商品名称')?></th>
                                <th class="text-center"><?=__('单价')?></th>
                                <th class="text-center"><?=__('数量')?></th>
                                <th class="text-center"><?=__('小计')?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($value['goods_list']  as $key=>$value){ ?>
                            <tr class="item_list">
                                <td class="text-center"><?=$key+1?></td>
                                <td class="text-center"><?=$value['item_name'];?></td>
                                <td class="text-center"><?=$value['order_item_unit_price'];?></td>
                                <td class="text-center"><?=$value['order_item_quantity'];?></td>
                                <td class="text-center"><?=$value['order_item_amount'];?></td>
                            </tr>
                        <?php } ?>

                        </tbody>
                    </table>
                <?php } ?>
            </div>



            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form"  data-validator-option="{stopOnError:false, timely:false}">
                <input type="hidden" class="form-control" name="order_invoice_ids" id="order_invoice_ids" value="<?=$data['ids'];?>" placeholder="" autocomplete="off" />
                <div class="form-group flex-row" style="padding-top: 20px;border-top: solid 1px #ccc;">
                    <label class="col-1 col-form-label" for="invoice_url"><?=__('发票')?></label>
                    <div class="col-8">
                        <a href="#"  data-toggle="image" class="img-thumbnail  picture_upload_replace" id="picture_upload_category_image" data-target="invoice_url">
                            <input type="hidden" class="form-control" name="invoice_url" id="invoice_url" value="<?=$this->img('image.png', true)?>" />
                            <img  src="<?=$this->img('image.png', true)?>" data-placeholder="<?=$this->img('image.png', true)?>" width="300" height="200"   data-toggle="tooltip" data-container="body" /><em class="pur-edit"></em>
                        </a>
                        <p class="help-block"></p>
                    </div>
                </div>


            </form>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>

<link rel="stylesheet" href="<?=$this->css('plugins/validator/jquery.validator', true)?>">
<script type="text/javascript" src="<?= $this->js('plugins/validator/jquery.validator', true) ?>" charset="utf-8"></script>
<script type="text/javascript" src="<?= $this->js('plugins/validator/local/zh_CN', true) ?>" charset="utf-8"></script>
<script type="text/javascript">
    var curRow, curCol, curArrears, $grid = $("#grid"), $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;

    initPopBtns();
    initField();
    
    function initField()
    {
        if(rowData.id)
        {
            //$('#invoice_url').val(rowData.invoice_url);
            //$('#invoice_url').siblings('img').prop('src', rowData.invoice_url);
        }
    }

    function initPopBtns()
    {
        var btn = "add" == oper ? ["保存", "关闭"] : ["确定", "取消"];
        $api.button({
            id: "confirm", name: btn[0], focus: !0, callback: function ()
            {
                postData(oper, rowData.id);
                return $_form.trigger("validate"), !1;
            }
        }, {id: "cancel", name: btn[1]})
    }

    function postData(oper, id)
    {
        $_form.validator({
            ignore: ':hidden',
            theme: 'yellow_bottom',
            timely: 1,
            stopOnError: true,
            fields: {
                'commission_rate_1': {
                    required : true,
                    number: true,//期望的是true,如果为false则展示提示信息
                    range:[1,100]
                },
                'commission_rate_2': 'required;'
            },
            valid: function (form)
            {
                var me = this;
                // 提交表单之前，hold住表单，防止重复提交
                me.holdSubmit();

                $.dialog.confirm('修改立马生效,是否继续？', function ()
                    {
                        var n = "add" == oper ? __("新增") : __("修改");

                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Order_Base&typ=json&met=uploadInvoice" , $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                resp.data['id'] = resp.data['id'];
                                parent.parent.Public.tips({content: n + "成功！"});
                                $api.close();
                                $api.reload();
                                callback && "function" == typeof callback && callback(resp.data, oper, window);
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: n + "失败！" + resp.msg})
                            }

                            // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                            me.holdSubmit(false);
                        })
                    },
                    function ()
                    {
                        me.holdSubmit(false);
                    });
            },
        }).on("click", "a.submit-btn", function (e)
        {
            $(e.delegateTarget).trigger("validate");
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

    function resetForm(t)
    {
        $('#id').val('');

    }
</script>