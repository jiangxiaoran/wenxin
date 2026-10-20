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
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form"  data-validator-option="{stopOnError:false, timely:false}">
                <?php
                $brand_rows = Base_ProductBrandModel::getInstance()->find(array(),array('brand_name'=>'asc'));
                $brand_rows = array_values($brand_rows);
                ?>

                <div class='form-group flex-row'>
                    <label class='col-3 col-form-label' for='brand_id'>品牌:</label>
                    <div class="col-8">
                        <select class='selectpicker form-control input-text' name="brand_id" id="brand_id">
                            <option value='0' selected><?=__('全部品牌')?></option>
                            <?php foreach($brand_rows as $brand){?>
                                <option value='<?=$brand["brand_id"];?>'><?=$brand["brand_name"];?></option>
                            <?php }?>
                        </select>
                    </div>
                </div>


                <!--<div class="form-group">
                    <label class="form-label" for="status">上架状态:</label>
                    <select class="selectpicker form-control input-text" name="status" id="status">
                        <option value="-1">全部</option>
                        <option value="0">已上架</option>
                        <option value="1">已下架</option>
                    </select>
                </div>-->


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

                        Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=seller&ctl=Product_Base&typ=json&met=doBrandUnshelf" , $_form.serialize(), function (resp)
                        {
                            if (200 == resp.status)
                            {
                                resp.data['id'] = resp.data['id'];
                                parent.parent.Public.tips({content: "操作成功！"});
                                callback && "function" == typeof callback && callback(resp.data, oper, window);
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: "操作失败！" + resp.msg})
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