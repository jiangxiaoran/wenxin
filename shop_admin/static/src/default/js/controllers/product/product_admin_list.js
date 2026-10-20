$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $query = Public.urlParam();

    var $handle = $.extend(handle, {

        //修改、新增
        operate: function(oper, row_id,e) {

            var url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=manage&typ=e';
            if (oper == 'close'){
                var title = sprintf(__('违规商品 [%s] 下架理由'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  this.getRowData(row_id),
                    callback: this.callback.bind(this),
                };


                var met = 'closeManage';
                url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=' + met + '&typ=e';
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
                    rowData:  this.getRowData(row_id),
                    callback: this.callback.bind(this)
                };
                var met = 'agree_view&apply_id=' + row_id;
                
                url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=' + met+'&typ=e';
            }else
            {
                var title = __('详情');
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:this.getRowData(row_id),
                    callback: this.callback.bind(this)
                };
                var met = 'details';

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
        del: function (row_id)
            {
                var $handle = this;
                $.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function ()
                {
                    var send_data =  {}
                    send_data.id = row_id;
                    Public.ajaxPost(SYS.CONFIG.index_url + '?&ctl=Product_Base&met=removeAdminProduct&typ=json', send_data, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            parent.Public.tips({content: __('删除成功！')});
                            history.go(0)
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('删除失败！') + data.msg});
                        }
                    });
                });
            },

        //操作项格式化，适用于有“修改、删除”操作的表格
        operAllFormatter: function(val, row, index) {
            //<a href="javascript:;" class="' + cls + '" data-w="500" data-h="150"  data-toggle="tooltip" title="' + text + '" data-original-title="' + text + '">' + text + '</a>
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" title="修改" data-toggle="tooltip">' + __('修改') + '</a><a href="javascript:;" class="btn-delone" title="修改" data-toggle="tooltip">' + __('删除') + '</a></div>';

            return html_con;
        },
        //操作项格式化，适用于有“修改、删除”操作的表格
        operVerifyFormatter: function(val, row, index) {
            var clr ='';
            if(row.apply_status>0){
               clr+=  'disabled'; 
            }
            var html_con = '<div class="operating" data-id="' + row.apply_id + '"><a href="javascript:;" class="btn-verify '+ clr +'" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('审核') + '" data-original-title="' + __('审核') + '">' + __('审核') + '</a><a href="javascript:;" class="btn-delone" title="修改" data-toggle="tooltip">' + __('删除') + '</a></div>' ;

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



           
            

            $('a[data-id="btn-import"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var query = '';
                for (x in queryConditions)
                {
                    query += "&" + x + "=" + queryConditions[x];
                }

                window.open(SYS.CONFIG.index_url + "?ctl=Product_Base&met=admin_push&"+query);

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

                handle.operate('edit', id, e);
            });
            $grid.on('click', '.operating .btn-editone', function(e) {
                var title = "编辑商品";
                e.preventDefault();
                var id = $(this).parent().data('id');
                var url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=manage&typ=e'+'&is_admin=1&product_admin_id='+id;//平台商品池修改图片、详情等信息
                parent.tab.addTabItem({
                tabid: 'product_admin_id',
                text : title,
                url  : url
            });
            })

            //审核
            $grid.on('click', '.operating .btn-verify:not(.disabled)', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.operate('verify', id, e);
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


            //违规下架
            $grid.on('click', '.operating .btn-close', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.operate('close', id,e);
            });
            $grid.on('click', '.operating .btn-delone', function(e) {
                
                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.del(i);
            });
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
        }, {
            field: 'store_name',
            title: __('申请店铺'),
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
        },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operVerifyFormatter,//按钮
            width: 150,
            sortable:false,
            order:'asc',
            visible:true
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
