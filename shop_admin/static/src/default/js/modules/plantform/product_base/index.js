window.spec_img_name = null; //存在的图片规格spec_id
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operate: function(oper, row_id) {
            var url = this.$url.manage;

            if (oper == 'edit'){
                if (row_id)
                {
                    var title = __('编辑商品');
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                    parent.tab.addTabItem({
                        tabid: 'Product_Base-edit',
                        text:title,
                        url: url + '&product_id=' + row_id
                    });
                    return;
                }
            }
            else if (oper == 'getSku'){
                var title = sprintf(__('商品库 [%s] 的价格表'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:this.getRowData(row_id),
                    callback: this.callback
                };
                // url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Item&met=index&typ=e&product_id=' + row_id;
                url = SYS.CONFIG.index_url + '?ctl=Plantform_ProductItem&met=index&typ=e&product_id=' + row_id;
            }
            else if (oper == 'detail'){
                var title = sprintf(__('商品 [%s] 预览'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:this.getRowData(row_id),
                    callback: this.callback
                };

                url = shop_url + '?ctl=Product&met=detail&typ=e&product_id=' + row_id;
            }
            else
            {
                var title = __('详情');
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:this.getRowData(row_id),
                    callback: this.callback
                };
                var met = 'details';
                url = SYS.CONFIG.index_url + '?ctl=Product_Base&met=' + met + '&typ=e';
            }

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: $(window).width() * 0.95,
                height: $(window).height() * 0.95,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        operFormatter: function(val, row, index) {
            var text = '';
            var cls = '';
            var verify_str = row.product_state_id == StateCode.PRODUCT_STATE_ILLEGAL ? 'disabled' : '';

            if (row.product_state_id == StateCode.PRODUCT_STATE_NORMAL)
            {
                text = '下架';
                cls = 'btn-closeone';
            }
            else if (row.product_state_id == StateCode.PRODUCT_STATE_OFF_THE_SHELF)
            {
                text = '上架';
                cls = 'btn-shelfone';
            } else {
                text = '上架';
                cls = 'btn-shelfone';
            }

             var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="'+cls+'" data-toggle="tooltip" title="下架" data-original-title="下架">'+text+'</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>' ;
            return html_con;
        },
        imageFormatter: function (val, row, index) {
            if (row.product_image)
            {
                val = '<img src="' + row.product_image + '" width="35">';
            }
            else
            {
                val = '&#160;';
            }
            return val;
        },
        initDom: function() {
            var defaultPage = Public.getDefaultPage();
            defaultPage.SYSTEM = defaultPage.SYSTEM || {};
            defaultPage.SYSTEM.categoryInfo = defaultPage.SYSTEM.categoryInfo || {};
            var opts = {
                url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=tree&typ=json',
                width : 300,
                selectOnlyLeaf : false,
                inputWidth :  300,
                showRoot : true
            };
            this.$searchForm = $('#grid-search-form');
            return this;
        },
        initGridEvent: function() {
            var $grid = this.$grid;
            var $handle = this;

            //查看详情
            $grid.on('click', '.operating .btn-skuone', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.operate('getSku', id);
            });
            $(document).on('click', '#btn-state-1000:not(.disabled)', function(e) {
                e.preventDefault();

                $handle.refreshGrid({
                    page: 1, 
                    query: {'product_state_id':1000}
                });
                $('#J_product_state button').removeClass('active');
                $(this).addClass('active');
            });

            $(document).on('click', '#btn-state-all:not(.disabled)', function(e) {
                e.preventDefault();
                $handle.refreshGrid({
                    page: 1, 
                    query: {'product_state_id':-1}
                });

                $('#J_product_state button').removeClass('active');
                $(this).addClass('active');
            });


            $(document).on('click', '#btn-state-1001:not(.disabled)', function(e) {
                e.preventDefault();
                $handle.refreshGrid({
                    page: 1, 
                    query: {'product_state_id':1001}
                });
                $('#J_product_state button').removeClass('active');
                $(this).addClass('active');
            });

            $(document).on('click', '#btn-state-1002:not(.disabled)', function(e) {
                e.preventDefault();
                $handle.refreshGrid({
                    page: 1, 
                    query: {'product_state_id':1002}
                });

                $('#J_product_state button').removeClass('active');
                $(this).addClass('active');
            });

            $('#btn-on').on('click', function(e) {
                e.preventDefault();
                var ids = $handle.getIdSelections();
                if (!ids || ids.length == 0)
                {
                    parent.Public.tips({type: 1, content: __(' 请先选择商品！')});
                    return;
                }
                $handle.setProductState(ids, 'product_state_id', '1001');
            });

            $('#btn-off').on('click', function(e) {
                e.preventDefault();
                var ids = $handle.getIdSelections();
                if (!ids || ids.length == 0)
                {
                    parent.Public.tips({type: 1, content: __(' 请先选择商品！')});
                    return;
                }

                $handle.setProductState(ids, 'product_state_id', '1002');
            });
            //预览
            $grid.on('click', '.operating .btn-viewone:not(.disabled)', function(e) {
                var id = $(this).parent().data('id');
                window.open( SYS.CONFIG.base_url + '?ctl=Product&met=detail&typ=e&product_id=' + id );
            });
            $grid.on('click', '.btn-delone', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                $handle.del(id + '',e);
            });
            $grid.on('click', '.btn-editone', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                $handle.operate('edit', id,e);
            });
            $grid.on('click', '.show-product', function(e) {
                e.preventDefault();
                var id = $(this).data('product_id');
                window.open( SYS.CONFIG.base_url + '?ctl=Product&met=detail&typ=e&product_id=' + id );
            });
            //下架
            $grid.on('click', '.operating .btn-closeone:not(.disabled)', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                $handle.setProductState(id, 'product_state_id', StateCode.PRODUCT_STATE_OFF_THE_SHELF);
            });
            //上架
            $grid.on('click', '.operating .btn-shelfone:not(.disabled)', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                $handle.setProductState(id, 'product_state_id', StateCode.PRODUCT_STATE_NORMAL);
            });
            //设置状态
            $grid.on('click', '.set-state:not(.disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();
                var id = $(this).data('id'),
                    is_enable = Number($(this).data('state')),
                    name = $(this).data('name');
                $handle.setProductState([id], name, is_enable);
            });
            //价格策略
            $grid.on('click', '.set-policy:not(.disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();
                var id = $(this).data('id');
                var row_id = id;

                var title = sprintf(__('商品 [%s] 的SKU类表'), row_id);
                var data = {
                    oper: 'getSku',
                    rowId: row_id,
                    rowData: $handle.getRowData(row_id),
                    callback: $handle.callback
                };

                var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Item&met=index&typ=e&product_id=' + row_id;
                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: $(window).width() * 0.95,
                    height: $(window).height() * 0.95,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });
            return this;
        },
        setProductState: function (ids, name, is_enable) {
            if (!ids)
            {
                return;
            }

            var $handle = this;
            var send_data =  {}
            send_data[$handle.$priKey] = ids;
            send_data[name]         = Number(is_enable);
            //通用设置
            send_data['enable_name']       = name;
            send_data['enable_id']         = $handle.$priKey;
            $.dialog.confirm(__('请确认是否更改状态？'), function ()
            {
                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Plantform_ProductBase&met=editState&typ=json', send_data, function (data)
                {
                    parent.Public.tips({content: data.msg});
                    window.location.reload();
                });
            });


        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#product_id').val(rowData.product_id);
                $('#product_name').val(rowData.product_name);
                $('#product_market_price').val(rowData.product_market_price);
                $('#product_unit_price').val(rowData.product_unit_price);
                $('#product_image').val(rowData.product_image);
                $('#product_verify_id').val(rowData.product_verify_id);
                $('#product_state_id').val(rowData.product_state_id);
                $('#product_sale_time').val(rowData.product_sale_time);
                $('#product_tags').val(rowData.product_tags);
                this.initState();
            }
            return this;
        },
        resetForm: function(t) {
            $('#product_id').val('');
            $('#product_name').val('');
            $('#product_market_price').val('');
            $('#product_unit_price').val('');
            $('#product_image').val('');
            $('#product_verify_id').val('');
            $('#product_state_id').val('');
            $('#product_sale_time').val('');
            $("#product_tags").val()
            this.initState();
            return this;
        }
    });
    var $col_model = [
        {
        field: "product_id",
        title: "商品库编号",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "product_name",
        title: "产品名称",
        classes: "",
        align: "center",
        visible: true,
        width:350,
        formatter: function(val, row, index) {
            return "<a href='javascript:void(0)' class='show-product ellipsis' data-product_id='" + row.product_id + "' >" +val+ "</a>";
        }
    },{
        field: "product_image",
        title: "主图",
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.imageFormatter
    }, {
        field: "product_unit_price",
        title: "供货价",
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "product_plantform_price",
        title: "平台价",
        classes: "",
        align: "center",
        visible: true
    },  {
        field: "product_state_id",
        title: "商品状态",
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1001": '<span class="set-state label label-success" data-name="product_state_id" data-state="1002" data-id="' + row.id + '">显示</span>',
                "1002": '<span class="set-state label label-default" data-name="product_state_id" data-state="1001" data-id="' + row.id + '">仓库中</span>',
                "1000": "违规禁售"
            };
            return r[val];
        }
    }, {
        field: "product_sale_time",
        title: "添加时间",
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "operate",
        title: "操作",
        align: "center",
        visible: true,
        width:200,
        formatter: $handle.operFormatter
    }];
    $handle.init($grid, $form, 'product_id', 'Plantform_ProductBase', '');
    var $opt = {
        sortName:'product_add_time',//指定默认排序的列
        sortOrder:"DESC",//指定默认排序方式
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