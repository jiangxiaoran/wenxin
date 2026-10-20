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
                            <strong>平台商品池</strong>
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
                                        $brand_rows = Base_ProductBrandModel::getInstance()->find(array('is_outer_brand'=>1),array('brand_name'=>'asc'),1,5000);
                                        $brand_rows = array_values($brand_rows);
                                        ?>

                                        <div class='form-group'>
                                            <label class='form-label' for='brand'>品牌:</label>
                                            <select class='selectpicker form-control input-text' data-live-search="true" name="brand" id="brand">
                                                <option value='0' selected>全部品牌</option>
                                                <?php foreach($brand_rows as $brand){?>
                                                    <option value='<?=$brand["brand_name"];?>'><?=$brand["brand_name"];?></option>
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
                                                <option value="">全部</option>
                                                <option value="UP">已上架</option>
                                                <option value="DOWN">已下架</option>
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
<script src="<?=$this->js('bootstrap-select', true)?>"></script>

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
                var html_con = "";
                if(row.updownstatus == 'UP')
                {
                    if(row.is_join == 0)
                    {
                        html_con += '<div class="operating" data-id="' + row.product_id + '"><a href="javascript:;"" class="btn-edit" data-toggle="tooltip" title="上架到店铺" data-original-title="上架">上架</a></div>';
                    }
                    else
                    {
                        html_con += '<span style="color:#ff0000;">已同步到店铺</span>';
                    }

                }
                else
                {
                    html_con += '<span style="color:#ff0000;">商品已下架</span>';
                }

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
                    $('#product_id').val(rowData.product_id);
                    $('#brand').val(rowData.brand);
                    //$("input[name='brand_show_type'][value='" + rowData.brand_show_type + "']").click();
                    this.initState();
                } else {
                    this.resetForm();
                }

                return this;
            },
            resetForm: function(t) {
                $('#product_id').val('');
                $('#brand').val('');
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

                /*商品上架*/
                $grid.on('click', '.operating .btn-edit', function(e) {
                    e.preventDefault();
                    var that = $handle;
                    var row_id = $(this).parent().data('id');
                    var data = {
                        oper: "edit",
                        rowId: row_id,
                        rowData: that.getRowData(row_id),
                        callback: that.callback.bind(that)
                    };

                    $.dialog({
                        title: "上架",
                        content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=sBLSkuEdit&typ=e&id='+row_id,
                        data: data,
                        width: 900,
                        height: 680,
                        max: true,
                        min: false,
                        cache: false,
                        lock: true
                    });
                });


                return this;
            }
        });

        var $col_model = [{
            field: "main_image",
            title: "商品信息",
            cellEdit: false,
            align: "left",
            width: 500,
            formatter: function(val, row) {
                return `
            <div style="display: flex; align-items: flex-start; gap: 10px;">
                <img
                    src="${val}"
                    style="width: 80px; height: 80px; object-fit: cover; flex-shrink: 0;"
                >
                <div style="flex: 1; padding-top: 2px; line-height: 1.6;">
                    <div style="font-weight: 500;">${row.product_name || ''}</div>
                    <div style="color: #888; font-size: 13px;">商品编号：${row.product_id || ''}</div>
                    <div style="color: #888; font-size: 13px;">品牌：${row.brand || '无'}</div>
                </div>
            </div>
        `;
            },
            visible: true
        },{
            field: "c1_name",
            title: "商品分类",
            align: "center",
            formatter: function(val, row){
            const categories = [row.c1_name, row.c2_name, row.c3_name].filter(Boolean);
            return categories.map(name => `<div style="color:#333;">${name}</div>`).join('');
            },
            width: 200,
            visible: true
        },/*{
                field: "basic_price",
                title: "建议零售价",
                align: "center",
                visible: true
        },*/{
            field: "price",
            title: "含税单价",
            align: "center",
            visible: true
        },/*{
            field: "shop_price",
            title: "平台价格",
            align: "center",
            visible: true
            },*/{
            field: "stock_qty",
            title: "可售库存",
            align: "center",
            visible: true
        },{
            field: "sale_unit",
            title: "销售单位",
            align: "center",
            visible: true
        },{
            field: "min_buy_num",
            title: "起售数量",
            align: "center",
            visible: true
        },{
            field: "updownstatus",
            title: "上下架状态",
            align: "center",
            formatter: function(val, row, index) {
            if(val === 'UP'){
            return '<span style="color:green">已上架</span>';
            }else if(val === 'DOWN'){
            return '<span style="color:red">已下架</span>';
            }
            return val;
            },
            visible: true
        },{
            field: "update_time",
            title: "最后更新时间",
            cellEdit: false,
            classes: "",
            align: "center",
            visible: true
        },{
            field: "operate",
            title: "操作",
            align: "center",
            visible: true,
            width:200,
            formatter: $handle.operFormatter
        }];


        $handle.init($grid, $form, 'product_id', 'Product_Base', 'seller');

        var $opt = {
            url: SYS.CONFIG.index_url + '?ctl=Product_Base&met=getBLSkuList&typ=json',
            uniqueId:'product_id',
            idField:'product_id',
            jsonReader: {
                root: "data.items",
                records: "data.records",
                total: "data.total",
                repeatitems: false,
                id: "product_id"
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

