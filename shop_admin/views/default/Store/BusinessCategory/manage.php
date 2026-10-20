    <?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<?php
//    print_r($_GET['store_id']);

?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">
                <input type="hidden" class="form-control" name="store_id" id="store_id" value="<?php echo $_GET['store_id']?>">

                <input type="hidden" class="form-control" name="store_business_category_id" id="store_business_category_id"  placeholder="<?=__('店铺经营分类id')?>" autocomplete="off" />

                <div class="form-group flex-row">
                     <label class="col-3 col-form-label" for="store_business_category_enable"><?=__('商品分类')?></label>
                     <div class="col-8">
                         <span id="category_id"></span>
                     </div>
                </div>


                <div class="form-group flex-row hide">
                    <label class="col-3 col-form-label" for="store_business_category_commission_rate"><?=__('佣金比率')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="store_business_category_commission_rate" id="store_business_category_commission_rate"  placeholder="<?=__('佣金比率')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_business_category_enable"><?=__('是否启用')?></label>
                    <div class="col-8">
                        <label class="col-form-label col-radio-label" title="<?=__('开启')?>" for="store_business_category_enable_1">
                            <input class="cbr cbr-success form-control" id="store_business_category_enable_1" name="store_business_category_enable" value="1" type="radio"  ><?=__('开启')?>
                        </label>
                        <label class="col-form-label col-radio-label" title="<?=__('关闭')?>" for="store_business_category_enable_0">
                            <input class="cbr cbr-success form-control" id="store_business_category_enable_0" name="store_business_category_enable" value="0" type="radio" checked ><?=__('关闭')?>
                        </label>
                    </div>
                </div>



            </form>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<script src="<?=$this->js('controllers/store/store_business_category')?>"></script>
<!--    <script type="text/javascript">-->
<!--        var curRow, curCol, curArrears, $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;-->
<!---->
<!--        initPopBtns();-->
<!--        initField();-->
<!---->
<!--        function initField()-->
<!--        {-->
<!--            var opts = {-->
<!--                url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=tree&typ=json',-->
<!--                width : 300,-->
<!--                selectOnlyLeaf : false,-->
<!--                //inputWidth : (SYSTEM.enableStorage ? 145 : 208),-->
<!--                inputWidth :  300,-->
<!--                //defaultSelectValue : rowData.category_id,-->
<!--                //defaultSelectValue : rowData.categoryId || '',-->
<!--                showRoot : true-->
<!--            }-->
<!--            if (rowData.id) {-->
<!--                $('#store_business_category_id').val(rowData.store_business_category_id);-->
<!--                $('#store_id').val(rowData.store_id);-->
<!--                $('#category_id').val(rowData.category_id);-->
<!--                $('#store_business_category_commission_rate').val(rowData.store_business_category_commission_rate);-->
<!--                // $('#store_business_category_enable').val(rowData.store_business_category_enable);-->
<!--                $("input[name='store_business_category_enable'][value='" + rowData.store_business_category_enable + "']").click();-->
<!--                opts['defaultSelectValue'] = rowData.category_id;-->
<!---->
<!--                //$('#' + this.$priKey).attr("readonly", "readonly");-->
<!--                //$('#' + this.$priKey).addClass('ui-input-dis');-->
<!--            }-->
<!---->
<!--            if ($('#category_id').length > 0)-->
<!--            {-->
<!--                var defaultPage = Public.getDefaultPage();-->
<!--                defaultPage.SYSTEM = defaultPage.SYSTEM || {};-->
<!---->
<!--                var categoryTree = Public.categoryTree($('#category_id'), opts, 'product_category');-->
<!--            }-->
<!--        }-->
<!---->
<!--        function initPopBtns()-->
<!--        {-->
<!--            var btn = "add" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];-->
<!--            $api.button({-->
<!--                id: "confirm", name: btn[0], focus: !0, callback: function ()-->
<!--                {-->
<!--                    alert(3);-->
<!---->
<!--                    postData(oper, rowData.id);-->
<!--                    return $_form.trigger("submit"), !1;-->
<!--                }-->
<!--            }, {id: "cancel", name: btn[1]})-->
<!--        }-->
<!---->
<!--        function postData(oper, id)-->
<!--        {-->
<!--            $_form.validate({-->
<!--                ignore: ':hidden',-->
<!--                theme: 'yellow_bottom',-->
<!--                timely: 1,-->
<!--                stopOnError: true,-->
<!--                fields: {-->
<!--                    //'keyword_find': 'required;'-->
<!--                },-->
<!--                valid: function (form)-->
<!--                {-->
<!---->
<!--                    var me = this;-->
<!--                    // 提交表单之前，hold住表单，防止重复提交-->
<!--                    me.holdSubmit();-->
<!--                    var n =  __("审核");-->
<!---->
<!--                    Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=&ctl=Store_BusinessCategory&met=add&typ=json", $_form.serialize(), function (resp)-->
<!--                    {-->
<!--                        if (200 == resp.status || true)-->
<!--                        {-->
<!--                            alert(1);-->
<!--                            resp.data['id'] = resp.data['store_business_category_id'];-->
<!--                            parent.parent.Public.tips({content: n + __("成功！")});-->
<!--                            callback && "function" == typeof callback && callback(resp.data, 'edit', window)-->
<!--                        }-->
<!--                        else-->
<!--                        {-->
<!--                            alert(2);-->
<!--                            parent.parent.Public.tips({type: 1, content: n + __("失败！") + resp.msg})-->
<!--                        }-->
<!---->
<!--                        // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单-->
<!--                        me.holdSubmit(false);-->
<!--                    })-->
<!--                },-->
<!--            })-->
<!--            //     .on("click", "a.submit-btn", function (e)-->
<!--            // {-->
<!--            //     $(e.delegateTarget).trigger("validate");-->
<!--            // });-->
<!--        }-->
<!---->
<!--        function resetForm(t)-->
<!--        {-->
<!--            $('#store_business_category_id').val();-->
<!--            $('#store_id').val();-->
<!--            $('#category_id').val();-->
<!--            $('#store_business_category_commission_rate').val();-->
<!--            $("input[name='store_business_category_enable'][value='" + rowData.store_business_category_enable + "']").click();-->
<!--            opts['defaultSelectValue'] = rowData.category_id;-->
<!---->
<!--        }-->
<!--    </script>-->
