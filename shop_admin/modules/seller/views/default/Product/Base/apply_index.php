<?php if (!defined('ROOT_PATH')) exit('No Permission');?>

<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">


<style>
    .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
        background-color: #F4F6FF !important;
        color: #000;
    }

</style>
<div class="page-container">
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">

                    <ol class="breadcrumb">
                        <li>
                            <a href="#"><?=__('商品')?></a>
                        </li>
                        <li>
                            <strong><?=__('商品库')?></strong>
                        </li>
                    </ol>
                </div>
                <div class="col-sm-4">
                    <div class="title-action pull-right">
                        <a data-id="btn-refresh" href="javascript:;" class="btn btn-default"><?=__('刷新')?></a>
                    </div>
                </div>
            </div>

        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-heading">
                    <div class="panel-lead"></div>
                    <ul class="nav nav-tabs">
                        <li id="tab-all" class="active" data-state_id="-1"><a href="#tab-all-content" data-toggle="tab" aria-expanded="true"><?=__('平台商品库')?></a></li>
                    
                    </ul>
                </div>

                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab-all-content">
                            <form class="form-inline search-form">
                                <div class="row mt-10">
                                    <div class="col-sm-12">

                                        <div class="form-group">
                                            <label for="product_name" class="form-label"   ><?=__('商品名称')?>:</label>
                                            <input type="input" class="form-control input-text" name="product_name" placeholder=""  autocomplete="off" >
                                        </div>

                                        <div class="form-group">
                                            <label for="product_admin_id" class="form-label"><?=__('产品SPU')?>:</label>
                                            <input type="input" class="form-control input-text" name="product_admin_id" placeholder="" autocomplete="off"  >
                                        </div>


                                        <div class="btn-group form-group-xy">
                                            <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-reset" ><?=__('重置')?></a>
                                            <a class="btn btn-default btn-defined" data-id="btn-import" ><?=__('导出')?></a>

                                        </div>

                                    </div>
                                </div>

                            </form>
                        </div>
                        <div class="tab-pane" id="tab-verify-content">
                             <form class="form-inline search-form">
                               <div class="row mt-10">
                                   <div class="col-sm-12">

                                       <div class="form-group">
                                           <label class="form-label" for="product_name"><?=__('商品名称')?>:</label>
                                           <input type="input" class="form-control input-text" name="product_name" placeholder="" autocomplete="off"  >
                                       </div>

                                       <div class="form-group">
                                            <label class="form-label" for="product_id"><?=__('产品SPU')?>:</label>
                                           <input type="input" class="form-control input-text" name="product_id" id="product_id1" placeholder="" autocomplete="off"  >
                                        </div>

                                       <div class="form-group">
                                           <label class="form-label" for="store_name"><?=__('店铺名称')?>:</label>
                                           <input type="input" class="form-control input-text" name="store_name" placeholder="" autocomplete="off"  >
                                       </div>

                                       <div class="btn-group form-group-xy">
                                           <a class="btn btn-default btn-primary btn-defined" data-id="btn-search"><?=__('查询')?></a>
                                           <a class="btn btn-default btn-defined" data-id="btn-reset" ><?=__('重置')?></a>
                                           <!-- <a class="btn btn-default btn-defined" data-id="btn-import" ><?=__('导出')?></a> -->

                                       </div>

                                   </div>
                               </div>

                             </form>
                         </div> 

                        <div class="tab-pane active" style="display: block !important;margin-top: 30px">

                            <table id="table" class="text-nowrap"></table>
                        </div>

                    </div>

                </div>


            </div>
        </div>

    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script>
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $query = Public.urlParam();

    var $handle = $.extend(handle, {

        //修改、新增
        operate: function(oper, row_id,e,store_id) {

            var url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=manage&typ=e';
            if (oper == 'detail'){
             
            }
            else if (oper == 'getSku'){
                var title = sprintf(__('商品 [%s] 的SKU类表'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callback.bind(this)
                };
                url = SYS.CONFIG.index_url + '?ctl=Product_Item&met=index&typ=e&product_admin_id=' + row_id;
            }
            else if (oper == 'verify'){
                var title = sprintf(__('是否同意商品售卖 [%s]'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    storeId:store_id,
                    rowData:  this.getRowData(row_id),
                    callback: this.callback.bind(this)
                };
                var met = 'agree_view&product_admin_id=' + row_id;
                var store_id ='&store_id=' + store_id;

                url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=' + met + store_id+ '&typ=e';
            }else
            {
                var title = __('详情');
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:this.getRowData(row_id),
                    callback: this.callback.bind(this)
                };
                var met = 'admin_details';

                url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=' + met + '&typ=e';
            }

            var w = this.$w;
            var h = this.$h;
            data.dialogData = this.$dialogData;

            if ($(e.target).data('title'))
            {
                title = $(e.target).data('title');
            }

            if ($(e.target).data('w'))
            {
                w = $(e.target).data('w');
            }

            if ($(e.target).data('h'))
            {
                h = $(e.target).data('h');
            }

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: w,
                height: h,
                max: false,
                min: false,
                cache: false,
                lock: true
            });
        },

        //操作项格式化，适用于有“修改、删除”操作的表格
        operAllFormatter: function(val, row, index) {
            var clr='';
            var html = '';
            if(row.have_apply){
                clr +='disabled';
            }
            if(row.is_update){
                var html_con = '<div class="operating" data-id="' + row.product_admin_id + '"><a href="javascript:;" class="btn-apply '+ clr +'" title="" data-toggle="tooltip">' + __('加入店铺') + '</a><a style="color:red!important;" href="javascript:;" class="btn-update" title="" data-toggle="tooltip">' + __('更新') + '</a><a href="javascript:;" class="btn-detail" title="" data-toggle="tooltip">' + __('查看详情') + '</a></div>';
            }else{
                var html_con = '<div class="operating" data-id="' + row.product_admin_id + '"><a href="javascript:;" class="btn-apply '+ clr +'" title="" data-toggle="tooltip">' + __('加入店铺') + '</a><a href="javascript:;" class="btn-detail" title="" data-toggle="tooltip">' + __('查看详情') + '</a></div>';
            }
            

            return html_con;
        },
        stateFormatter: function(val, row, index) {
            var text, cls;

            if (val == 10)
            {
                text = __('违规下架');
                cls = 'label-default';
            }
            else if (val == 1)
            {
                text = __('正常');
                cls = 'label-success';
            }
            else
            {
                text = __('卖家下架');
                cls = 'label-default';
            }

            return '<span class="set-status label ' + cls + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';
        },
        imageFormatter: function (val, row, index)
        {
            if (row.product_image)
            {
                val = '<img src="' + row.product_image + '">';
            }
            else
            {
                val = '&#160;';
            }
            var html = '<div style="min-width:300px;overflow:hidden"><img src="' + row.product_image +'" style="width:60px;float:left" /><dl style="display:inline-block ;margin:10px 0 10px 20px;"><dt>' + row.product_name + '<dt></dl></div>';
            return html;
        },
        verifyFormatter: function (val, row, index)
        {
            var text, cls;

            if (val == 10)
            {
                text = __('待审核');
                cls = 'label-default';
            }
            else if (val == 1)
            {
                text = __('通过');
                cls = 'label-success';
            }
            else
            {
                text = __('未通过');
                cls = 'label-default';
            }

            return '<span class="set-status label ' + cls + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';

            return val;
        },
        initDom: function() {
            return this;
        },
        initEvent: function() {
            var t = this;
            //所有商品
            $('#tab-all').click(function(e){
                e.preventDefault();
                $(".tab-content").find(".tab-pane").removeClass("active");
                $('#tab-all-content').addClass("active");


                t.$priKey = 'product_admin_id';
                t.$searchForm = $('#tab-all-content').find('.search-form');
                t.loadGrid( $col_model ,{
                    pageNumber: 1,
                    query: {},
                    url:SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=admin_lists&typ=json',
                })

            });

            //申请列表
            $('#tab-verify').click(function(e){
                e.preventDefault();
                $(".tab-content").find(".tab-pane").removeClass("active");
                $('#tab-verify-content').addClass("active");
                t.$priKey = 'apply_id';
                t.$searchForm = $('#tab-verify-content').find('.search-form');
                t.loadGrid( $col_model2,{
                    pageNumber: 1,
                    query: {},
                    url:SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=admin_applyLists&typ=json',
                })

            });

            //搜索
            $('a[data-id="btn-search"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                console.log( param );
                t.refreshGrid(param);
            });



            $('.btn-delone').click(function(e){
                // e.preventDefault();
                var id = $(this).parent().data('id');
            });
            

            $('a[data-id="btn-import"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();

                var product_state_id = $('.nav-tabs').children('.active').data('state_id');
                var query = "product_state_id=" + product_state_id;
                for (x in queryConditions)
                {
                    query += "&" + x + "=" + queryConditions[x];
                }

                window.open(SYS.CONFIG.index_url + "?ctl=Product_Base&met=import&"+query);

            });


            $('a[data-id="btn-reset"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form')[0];
                form.reset();
            });

            //刷新
            $('a[data-id="btn-refresh"]').click(function( e ){
                e.preventDefault();
                t.refreshGrid({});
            });


            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#product_admin_id').val(rowData.product_admin_id);
                $('#product_name').val(rowData.product_name);
                $('#product_tips').val(rowData.product_tips);
                $('#store_id').val(rowData.store_id);
                $('#store_name').val(rowData.store_name);
                $('#product_market_price').val(rowData.product_market_price);
                $('#product_unit_price').val(rowData.product_unit_price);
                $('#product_cost_price').val(rowData.product_cost_price);
                $('#product_image').val(rowData.product_image);
                $('#transport_type_id').val(rowData.transport_type_id);
                $('#product_seo_url').val(rowData.product_seo_url);
                $('#layout_route_id').val(rowData.layout_route_id);
                $('#product_verify_id').val(rowData.product_verify_id);
                $('#product_state_id').val(rowData.product_state_id);
                $('#product_sale_time').val(rowData.product_sale_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },
        initGridEvent:function(){
            //查看详情
            $grid.on('click', '.operating .btn-detail', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=adminManage&typ=e&is_admin=1&product_admin_id='+id;
                var title = "详情";
                parent.tab.addTabItem({
                    tabid: 'product_admin_id',
                    text : title,
                    url  : url
                })
            });
            
            //审核
            $grid.on('click', '.operating .btn-apply:not(.disabled)', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                var send_data =  {}
                send_data['product_admin_id'] = id;
                    $.dialog.confirm(__('请确认是否申请加入店铺售卖？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=addApplyProduct&typ=json', send_data, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            parent.Public.tips({content: __('申请提交成功，请等待审核！')});
                            window.location.reload();
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('申请提交失败！') + data.msg});
                        }
                    });
                });
            });

            //更新
            $grid.on('click', '.operating .btn-update', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                var send_data =  {}
                send_data['product_admin_id'] = id;
                    $.dialog.confirm(__('请确认是否更新？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=addEditProduct&typ=json', send_data, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            parent.Public.tips({content: __('申请提交成功，请等待审核！')});
                            window.location.reload();
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('申请提交失败！') + data.msg});
                        }
                    });
                });
            });

            //查看SKU详情
            $grid.on('click', '.operating .ui-icon-cart', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                handle.operate('getSku',id,e);
            });
            $grid.on('click', '.set-policy:not(.disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.operate('getSku',id,e);
            })
            return this;
        },

        resetForm: function(t) {
            $('#product_admin_id').val('');
            $('#product_name').val('');
            $('#product_tips').val('');
            $('#store_id').val('');
            $('#store_name').val('');
            $('#product_market_price').val('');
            $('#product_unit_price').val('');
            $('#product_cost_price').val('');
            $('#product_image').val('');
            $('#transport_type_id').val('');
            $('#product_seo_url').val('');
            $('#layout_route_id').val('');
            $('#product_verify_id').val('');
            $('#product_state_id').val('');
            $('#product_sale_time').val('');

            this.initState();

            return this;
        },
    });

    var $col_model = [
        {
            checkbox: true,
            class:'',
            width:60,
        },{
            field: 'product_admin_id',
            title: __('产品SPU'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            width:200
        },
        {
            field: 'product_name',
            title: __('商品名称'),
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true,
            width:300,
            formatter:$handle.imageFormatter
        },
        {
            field: 'product_market_price',
            title: __('指导价'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: 'category_name',
            title: __('商品分类'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: 'have_apply',
            title: __('是否已申请售卖'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            formatter:function(value, row, index){
                var r = {
                    "0": __("未加入"),
                    "1": __("已申请")
                };
                return r[value];
            }
        },
       {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operAllFormatter,//按钮
            sortable:false,
            order:'asc',
            width:150,
            visible:true
        }
    ];

    var $col_model2 = [
        {
            checkbox: true,
            class:'',
            width:60,
        },{
            field: 'product_admin_id',
            title: __('产品SPU'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
        },
        {
            field: 'product_name',
            title: __('商品名称'),
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true,
            width:300,
            formatter:$handle.imageFormatter
        },
        {
            field: 'product_market_price',
            title: __('指导价'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: 'apply_status',
            title: __('申请状态'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            formatter:function(value, row, index){
                var r = {
                    "0": __("审核中"),
                    "1": __("申请通过"),
                    "2": __("申请未通过")
                };
                return r[value];
            }
        }
    ];
    $handle.init($grid, $form, 'product_admin_id', 'Product_Base', 'seller');
    $handle.$url.lists = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=admin_lists&typ=json';
    var $opt = {
        url: SYS.CONFIG.index_url + '?ctl=Product_Base&met=admin_lists&typ=json',
        uniqueId:'product_admin_id',
        idField:'product_admin_id',
        jsonReader: {
            root: "data.items",
            records: "data.records",
            total: "data.total",
            repeatitems: false,
            id: "product_admin_id"
        },
        onCheck:function( row, $element ){
            console.log( row );
            console.log( $element );
        }
    };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});
</script>


