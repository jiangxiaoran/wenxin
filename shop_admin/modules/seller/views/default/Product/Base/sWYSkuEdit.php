<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>
<link rel="stylesheet" href="<?=$this->css('bootstrap-treeview', true)?>">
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


    .bootstrap-select{
        width:300px !important;
    }

</style>
<?php
$user_level_rows = Base_UserLevelModel::getInstance()->find();
?>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form"  data-validator-option="{stopOnError:false, timely:false}">

                <input type="hidden" class="form-control" name="skuId" id="skuId" value="<?=@$data['sku']['skuId'];?>" placeholder="" autocomplete="off" />

                <div class="form-group flex-row">
                    <label class="col-4 col-form-label" for="spec_name">商品名称</label>
                    <div class="col-8" style="height:36px;line-height: 36px;">
                        <?=@$data['sku']['itemName'];?>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-4 col-form-label" for="spec_name">规格</label>
                    <div class="col-8" style="line-height: 36px;height:36px;">
                        <?=@$data['sku']['specName'];?>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-4 col-form-label" for="standardPrice">基准价：</label>
                    <div class="col-8">
                        <input  style="width:300px"  class="form-control" disabled name="standardPrice" id="standardPrice" value="<?=@$data['sku']['standardPrice'];?>" placeholder="基准价" autocomplete="off" />
                    </div>
                </div>


                <div class="form-group flex-row">
                    <label class="col-4 col-form-label" for="plantformPrice">结算价：</label>
                    <div class="col-8">
                        <input  style="width:300px"  class="form-control" disabled name="tobSettlementPrice" id="tobSettlementPrice" value="<?=@$data['sku']['tobSettlementPrice'];?>" placeholder="结算价" autocomplete="off" />
                    </div>
                </div>

                <div class='form-group flex-row'>
                    <label class='col-4 col-form-label' for='product_cate_id'>商品分类:</label>
                    <div class="col-8">
                        <span id="category_id"></span>
                        <span id="product_category"></span>
                        <input type="hidden" class="form-control" name="cat" required />
                    </div>
                </div>

                <div class="form-group  flex-row">
                    <label class="col-4 col-form-label" for="plantformPrice">店铺商品分类：</label>
                    <div class="col-8">
                        <select class="selectpicker select-text" id='store_category_ids' name="store_category_ids" style="width:300px;">
                            <option value="" style="width:300px;"><?=__('店铺商品分类')?></option>
                            <?php foreach($data['store_product_category_rows'] as $key=>$cate){ ?>
                            <option style="width:300px;" value="<?=$cate['store_product_cat_id']?>"><?=$cate['store_product_cat_name']?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <?php
                $brand_rows = Base_ProductBrandModel::getInstance()->find(array(),array('brand_name'=>'asc'),0,5000);
                $brand_rows = array_values($brand_rows);
                ?>

                <div class='form-group flex-row'>
                    <label class='col-4 col-form-label' for='brand_id'><span class="require-tip">*</span>品牌:</label>
                    <div class="col-8">
                        <select class='selectpicker select-text' name="brand_id" id="brand_id"  style="width:300px;" data-live-search="true">
                            <option value='0' selected><?=__('请选择品牌')?></option>
                            <?php foreach($brand_rows as $brand){?>
                                <option value='<?=$brand["brand_id"];?>'><?=$brand["brand_name"];?></option>
                            <?php }?>
                        </select>
                    </div>
                </div>


                <div class="form-group flex-row">
                    <label class="col-4 col-form-label" for="user_level_ids"><span style="color:red">*</span>会员等级：</label>
                    <div class="col-8" style="height:36px;line-height: 36px;">
                        <?php foreach($user_level_rows as $key=>$value){?>
                            <label title="<?=$value['user_level_name']?>" >
                                <input  class="cbr cbr-success form-control" id="user_level_id_<?=$value['user_level_id']?>" name="user_level_ids" value="<?=$value['user_level_id']?>" onchange="setLevelPrice(this.value)" type="radio"><?=$value['user_level_name']?>
                            </label>
                        <?php } ?>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-4 col-form-label" for="price"><span class="require-tip">*</span>店铺销售价格：</label>
                    <div class="col-8">
                        <input  style="width:300px"  class="form-control" name="price" id="price" readonly value="<?=@$data['price'];?>" placeholder="店铺销售价格" autocomplete="off" />
                        <p class="tip">店铺销售价格不得低于结算价</p>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-4 col-form-label" for="market_price"><span class="require-tip">*</span>市场价（划线价）：</label>
                    <div class="col-8">
                        <input  style="width:300px"  class="form-control" name="market_price" id="market_price" value="<?=@$data['market_price'];?>" placeholder="市场价（划线价）" autocomplete="off" />
                        <p class="tip">市场价（划线价）</p>
                    </div>
                </div>

                <div class="form-group  flex-row">
                    <label class="col-4 col-form-label" for="plantformPrice">分销比例设置：</label>
                    <div class="col-8">
                        <select class="selectpicker select-text" id='proportion_id' name="proportion_id" style="width:500px;">
                            <option value="" style="width:500px;"><?=__('请选择')?></option>
                            <?php foreach($data['proportion'] as $key=>$value){?>
                                <option style="width:500px;" value="<?=$value['id']?>"><?=$value['name']?></option>
                            <?php }?>
                        </select>
                    </div>
                </div>

                <div class='form-group flex-row'>
                    <label class='col-4 col-form-label' for='product_cate_id'><span class="require-tip">*</span>运费模板:</label>
                    <div class="col-8">
                        <select class="selectpicker select-text" id="transport_type_id" name="transport_type_id" style="width:300px;"    data-placeholder="运费设置">
                            <?php foreach ($data['transport_type'] as $transport_type_row):?>
                                <option value="<?= @$transport_type_row['transport_type_id'] ?>"><?=@$transport_type_row['transport_type_name'] ?></option>
                            <?php endforeach;?>
                        </select>
                    </div>
                </div>


            </form>
        </div>
    </div>
</div>

<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>


<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<script src="<?=$this->js('bootstrap-treeview', true)?>"></script>


<link rel="stylesheet" href="<?=$this->css('plugins/validator/jquery.validator', true)?>">
<script type="text/javascript" src="<?= $this->js('plugins/validator/jquery.validator', true) ?>" charset="utf-8"></script>
<script type="text/javascript" src="<?= $this->js('plugins/validator/local/zh_CN', true) ?>" charset="utf-8"></script>
<script type="text/javascript">
    var curRow, curCol, curArrears, $grid = $("#grid"), $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;

    var level_price = <?=json_encode($data['sku']['level_price'])?>;
    //console.log(level_price)
    // 设置价格
    function setLevelPrice(levelId) {
        var price = level_price[levelId] || '0.00';
        document.getElementById('price').value = price;
    }

    initPopBtns();
    initField();
    
    function initField()
    {
        //商品类别
        var opts = {
            url: SYS.CONFIG.index_url + '?ctl=Product_Base&met=storeProductCateTree&typ=json',
            width : 300,
            selectOnlyLeaf : false,
            //inputWidth : (SYSTEM.enableStorage ? 145 : 208),
            inputWidth :  300,
            //defaultSelectValue : '',
            //defaultSelectValue : rowData.categoryId || '',
            showRoot : true
        }

        if ($('#category_id').length > 0)
        {
            var defaultPage = Public.getDefaultPage();
            defaultPage.SYSTEM = defaultPage.SYSTEM || {};

            var categoryTree = Public.categoryTree($('#category_id'), opts, 'product_category');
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

                        Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=seller&ctl=Product_Base&typ=json&met=importSkuToStore" , $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                resp.data['id'] = resp.data['id'];
                                parent.parent.Public.tips({content: "上架成功！"});
                                callback && "function" == typeof callback && callback(resp.data, oper, window);
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: "上架失败！" + resp.msg})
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

<!--<script>

    //商品类别
    var opts = {
        url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=storeProductCateTree&typ=json',
        width : 300,
        selectOnlyLeaf : false,
        //inputWidth : (SYSTEM.enableStorage ? 145 : 208),
        inputWidth :  300,
        //defaultSelectValue : '',
        //defaultSelectValue : rowData.categoryId || '',
        showRoot : true
    }

    var typeCategoryTree = Public.storeProductCategoryTreeLast($('#category_id'), opts, 'product_category');
    typeCategoryTree.obj.change(function(){
        if (category_id != typeCategoryTree.getValue())
        {
            //window.location.href = window.location.href.replace('category_id', "t") + '&category_id=' + typeCategoryTree.getValue();
        }
    });

</script>-->