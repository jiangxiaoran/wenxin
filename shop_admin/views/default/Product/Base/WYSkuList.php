<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<style>
    .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
        background-color: #F4F6FF !important;
        color: #000;
    }

    .pro-mainxs{
        display:block ;
        margin:10px 0 10px 20px;
        white-space: normal;
        word-break: break-all;
        overflow: hidden;
        padding-left: 14px;
    }

</style>
<style>
    #bigimg{
        width: 100%;
        height: 100%;
        position: fixed;
        background: rgba(0,0,0,.3);
        top: 0;
        display: none;
        z-index: 999;
    }

    #bigimg img{
        width: 30%;
        margin:auto;
        position: fixed;
        left:0;
        right:0;
        top: 80px;
        cursor: pointer;
    }
</style>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">

                    <ol class="breadcrumb">
                        <li>
                            <a href="javascript:;">商品</a>
                        </li>
                        <li>
                            <strong>网易商品库</strong>
                        </li>
                    </ol>
                </div>
            </div>

        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-body pt-5">
                    <div class="tab-content">
                        <div class='tab-pane active'>
                            <form class='form-inline title-form'>
                                <div class='row '>
                                    <div class='col-sm-12'>

                                        <div class="form-group">
                                            <label class='form-label' for='name'>商品名称:</label>
                                            <input type='input' class='form-control input-text' name='name' id='name' placeholder=''>
                                        </div>

                                      <?php
                                           $brand_rows = Base_ProductBrandModel::getInstance()->find(array('is_outer_brand'=>1),array('brand_name'=>'asc'));
                                            $brand_rows = array_values($brand_rows);
                                        ?>

                                        <div class='form-group'>
                                            <label class='form-label' for='brand_id'>品牌:</label>
                                            <select class='selectpicker form-control input-text' name="brand_id" id="brand_id">
                                                <option value='0' selected>全部品牌</option>
                                                <?php foreach($brand_rows as $brand){?>
                                                    <option value='<?=$brand["brand_id"];?>'><?=$brand["brand_name"];?></option>
                                                <?php }?>
                                            </select>
                                        </div>

                                        <!--<div class='form-group'>
                                            <label class='form-label' for='categoryId1'>一级分类:</label>
                                            <select class="selectpicker select-text select2" id="categoryId1" name="categoryId1" data-placeholder="一级分类"></select>

                                        </div>

                                        <div class='form-group'>
                                            <label class="form-label" for="categoryId2"><?php /*=__('二级分类：')*/?></label>
                                            <select class="selectpicker select-text select2" id="categoryId2" name="categoryId2" data-placeholder="二级分类"></select>
                                        </div>

                                        <div class='form-group'>
                                            <label class="form-label" for="categoryId3"><?php /*=__('三级分类：')*/?></label>
                                            <select class="selectpicker select-text select2" id="categoryId3" name="categoryId3" data-placeholder="三级分类"></select>
                                        </div>-->

                                        <div class="form-group">
                                            <label class="form-label" for="status">上架状态:</label>
                                            <select class="selectpicker form-control input-text" name="status" id="status">
                                                <option value="-1">全部</option>
                                                <option value="0">已上架</option>
                                                <option value="1">已下架</option>
                                            </select>
                                        </div>

                                        <div class='btn-group form-group-xy'>
                                            <a class='btn btn-default btn-primary btn-defined' id='btn-search'><?=__('查询')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-reset' ><?=__('重置')?></a>
                                            <a class='btn btn-default btn-defined' id='btn-refresh' ><?=__('刷新')?></a>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane active" style="display: block !important;">
                            <table id="table" class="text-wrap"></table>
                        </div>
                    </div>

                </div>


            </div>
        </div>



    </div>
</div>

<div id="bigimg" onclick="closeimg();"></div>


<script src="<?=$this->js('select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>

<script type="text/javascript">
    $(function(){
        get_category_1_lists();
        get_category_2_lists();
        get_category_3_lists();
    });
</script>

<script type="text/javascript">
    function closeimg() {
        $("#bigimg").css("display","none");
    }
</script>

<script>
    $(function() {
        var $grid = $("#table");
        var $form = $("#manage-form");
        var $handle = $.extend(handle, {

            operFormatter : function (val, row, index)
            {
                var html_con = '<div class="operating" data-id="' + row.skuId + '"><a href="javascript:;"" class="btn-edit" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a></div>';

                return html_con;
            },

            initDom: function() {

                $('#start_datetime').datepicker({
                    format: 'Y-m-d',
                    timepicker: false
                });
                $('#end_datetime').datepicker({
                    format: 'Y-m-d',
                    timepicker: false
                });

                return this;
            },
            initField: function(rowData) {
                if (rowData.id) {
                    $('#skuId').val(rowData.skuId);
                    $('#brand_id').val(rowData.brand_id);
                    //$("input[name='brand_show_type'][value='" + rowData.brand_show_type + "']").click();
                    this.initState();
                } else {
                    this.resetForm();
                }

                return this;
            },
            resetForm: function(t) {
                $('#skuId').val('');
                $('#brand_id').val('');
                $("input[name='brand_show_type'][value='1']").click();
                this.initState();

                return this;
            },
            initEvent: function() {
                var t = this;
                //搜索
                $('#btn-search').click(function(e){
                    e.preventDefault();
                    var form = $(this).parents('form');
                    var queryConditions = form.serializeJSON();
                    var param = {query:queryConditions};
                    t.refreshGrid(param);
                });

                $('#btn-reset').click(function( e ){
                    e.preventDefault();
                    var form = $(this).parents('form')[0];
                    form.reset();
                });

                //刷新
                $('#btn-refresh').click(function( e ){
                    e.preventDefault();
                    t.refreshGrid({});
                });

                return this;
            },
            initGridEvent:function(){
                var e = this.$grid,
                    t = this;

                //查看图片
                $grid.on('click', 'img', function (e)
                {
                    var imgsrc = $(this).attr('src');
                    $("#bigimg").html("<img src="+imgsrc+" />");
                    $("#bigimg").css("display","block");
                });

                /*修改商品SkU信息*/
                $grid.on('click', '.operating .btn-edit', function(e) {
                    e.preventDefault();
                    var that = $handle;
                    var row_id = $(this).parent().data('id');
                    var data = {
                        oper: "edit",
                        rowId: row_id, rowData: that.getRowData(row_id),
                        callback: that.callback.bind(that)
                    };

                    $.dialog({
                        title: "修改商品SkU信息",
                        content: 'url:' + SYS.CONFIG.index_url + '?ctl=Product_Base&met=YYTSkuEdit&typ=e&id='+row_id,
                        data: data,
                        width: 650,
                        height: 440,
                        max: true,
                        min: false,
                        cache: false,
                        lock: true
                    });
                });

                return this;
            }
        });

        var $col_model = [ {
            field: "listPicUrl",
            title: "图片",
            cellEdit: false,
            classes: "",
            align: "center",
            formatter: function(val, row, index) {
                let html="";
                html+= '<div><img src='+val+' style="width:80px;height:80px;margin-right:10px;"></div>';
                return html;
            },
            visible: true
        },{
            field: "specName",
            title: "商品规格名称",
            classes: "",
            width:300,
            align: "left",
            formatter: function(val, row, index) {
                let html="";
                html+= '<div>商品名称：'+row.itemName+'</div>';
                html+= '<div>规格：'+row.specName+'</div>';
                return html;
            },
            visible: true
        },{
            field: "skuId",
            title: "编号",
            classes: "",
            align: "left",
            formatter: function(val, row, index) {
                let html="";
                html+= '<div>商品编码：'+row.spuId+'</div>';
                html+= '<div>规格编码：'+row.skuId+'</div>';
                return html;
            },
            visible: true,
            editable: true

        },{
            field: "standardPrice",
            title: "基准价",
            cellEdit: false,
            classes: "",
            align: "center",
            visible: true
        },{
            field: "tobSettlementPrice",
            title: "结算价",
            cellEdit: false,
            classes: "",
            align: "center",
            visible: true
        },/*{
            field: "plantformPrice",
            title: "平台价格",
            cellEdit: false,
            classes: "",
            align: "center",
            visible: true
        },*/{
            field: "status",
            title: "状态",
            cellEdit: false,
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "0": "已上架",
                    "1": "已下架"
                };
                return r[val];
            }
        },{
            field: "stock",
            title: "库存",
            cellEdit: false,
            classes: "",
            align: "center",
            visible: true
        },{
            field: "saleUnit",
            title: "销售单位",
            cellEdit: false,
            classes: "",
            align: "center",
            visible: true
        },{
            field: "update_time",
            title: "最后更新时间",
            cellEdit: false,
            classes: "",
            align: "center",
            visible: true
        }/*,{
            field: "operate",
            title: "操作",
            align: "center",
            visible: true,
            formatter: $handle.operFormatter
        }*/];

        $handle.init($grid, $form, 'skuId', 'Product_Base', '');

        var $opt = {
            url: SYS.CONFIG.index_url + '?ctl=Product_Base&met=getWYSkuList&typ=json',
            uniqueId:'skuId',
            idField:'skuId',
            jsonReader: {
                root: "data.items",
                records: "data.records",
                total: "data.total",
                repeatitems: false,
                id: "skuId"
            }
        };

        if ($grid.length > 0) {
            $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
        }


        if (frameElement && frameElement.api) {

            var api = frameElement.api;

            $handle.initPopBtns(api, {
                fields: {},
            });

            $handle.initField(api.data.rowData || {}).initState();
        }


    });
</script>

