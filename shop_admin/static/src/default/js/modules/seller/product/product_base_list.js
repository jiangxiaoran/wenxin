window.spec_img_name = null; //存在的图片规格spec_id


if(typeof product_state_id =='undefined'){
   var product_state_id="";
}
if(typeof product_verify_id =='undefined'){
   var product_verify_id="";
}


$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    product_verify_id = t.product_verify_id ;
    product_state_id = t.product_state_id ;
    
    var $handle = $.extend(handle, {

        //修改、新增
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
            else if (oper == 'add'){
                var title = __('选择商品分类');
                var data = {oper: oper, callback: this.selectCategoryCallback.bind(this)};

                var met = 'selectCategory';
                url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=selectCategory&typ=e';
            }
            else if (oper == 'getSku'){
                var title = sprintf(__('商品 [%s] 的SKU类表'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:this.getRowData(row_id),
                    callback: this.callback
                };

                url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Item&met=index&typ=e&product_id=' + row_id;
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
            else if (oper == 'copyProductOne'){
                var title = sprintf(__('商品拷贝'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:this.getRowData(row_id),
                    callback: this.callback
                };

                url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=copyProduct&typ=e&product_id=' + row_id;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: 900,
                    height: 400,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });

                return;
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
        editPrice: function (t, e)
        {
            var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=priceManage&typ=e';

            var title =__('批量改价');

            var data = {oper: 'message',callback: this.callback.bind(this)};
            var product_id_row = $.cookie('product_id_row');
            if(!product_id_row){
                Public.tips({type: 1, content: __('请选择商品')});
                return false;
            }
            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: 1200,
                height: 800,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        selectCategoryCallback: function (data, oper, $handle, dialogWin)
        {
            //$handle && $handle.$api.close();
        },

        //操作项格式化，适用于有“修改、删除”操作的表格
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
            }
            /*else
            {
                text = '上架';
                cls = 'btn-shelfone';
            }*/

             var html_con = '<div class="operating" data-id="' + row.id + '">' +
                 '<a href="javascript:;"" class="btn-copyone" data-toggle="tooltip" title="商品复制" data-original-title="商品复制">商品复制</a>' +
                 '<a href="javascript:;"" class="btn-viewone" data-toggle="tooltip" title="预览" data-original-title="预览">预览</a>' +
                 '<a href="javascript:;"" class="btn-skuone" data-toggle="tooltip" title="SKU" data-original-title="SKU">SKU</a>' +
                 '<a href="javascript:;"" class="' + cls + '" data-toggle="tooltip" title="' + text + '" data-original-title="' + text + '">' + text + '</a>' +
                 '<a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a>' +
                 '<a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a>' +
                 '</div>' ;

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
                val = '<img src="' + row.product_image + '" width="35">';

            }
            else
            {
                val = '&#160;';
            }
            return val;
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

            var defaultPage = Public.getDefaultPage();
            defaultPage.SYSTEM = defaultPage.SYSTEM || {};
            defaultPage.SYSTEM.categoryInfo = defaultPage.SYSTEM.categoryInfo || {};

            //商品类别
            var opts = {
                url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=tree&typ=json',
                width : 300,
                selectOnlyLeaf : false,
                //inputWidth : (SYSTEM.enableStorage ? 145 : 208),
                inputWidth :  300,
                //defaultSelectValue : '-1',
                //defaultSelectValue : rowData.categoryId || '',
                showRoot : true
            }

            this.$searchForm = $('#manage-form');

          

            return this;
        },

        initGridEvent: function() {


            var $grid = this.$grid;
            var $handle = this;
            //批量发消息
            $('#btn-editPrice').click(function( e ){
                e.preventDefault();
                $handle.editPrice();
            });
            //所有商品
            $('#tab-all').click(function(e){
                e.preventDefault();
                $(".tab-content").find(".tab-pane").removeClass("active");
                $('#tab-all-content').addClass("active");   

                $handle.$searchForm = $('#tab-all-content').find('.search-form');
                $handle.loadGrid( $col_model ,{
                    pageNumber: 1,
                    query: {},
                    url:SYS.CONFIG.index_url + '?ctl=Product_Base&met=lists&typ=json',
                })
                
            });

            //分销商品
            $('#tab-fx').click(function(e){
                e.preventDefault();
                $(".tab-content").find(".tab-pane").removeClass("active");
                $('#tab-all-content').addClass("active");   

                $handle.$searchForm = $('#tab-all-content').find('.search-form');
                $handle.loadGrid( $col_model ,{
                    pageNumber: 1,
                    query: {},
                    url:SYS.CONFIG.index_url + '?ctl=Product_Base&met=lists&typ=json&tabid=1',
                })
                
            });

            //京东商品
            $('#tab-jd').click(function(e){
                e.preventDefault();
                 $(".tab-content").find(".tab-pane").removeClass("active");
                $('#tab-verify-content').addClass("active");

                $handle.$searchForm = $('#tab-verify-content').find('.search-form');
                $handle.loadGrid( $col_model,{
                    pageNumber: 1,
                    query: {},
                    url:SYS.CONFIG.index_url + '?ctl=Product_Base&met=lists&typ=json&tabid=2',
                })
               
            });



            //平台商品
            $('#tab-pt').click(function(e){
                e.preventDefault();
                 $(".tab-content").find(".tab-pane").removeClass("active");
                $('#tab-close-content').addClass("active");
                
                $handle.$searchForm = $('#tab-close-content').find('.search-form');
                $handle.loadGrid( $col_model,{
                    pageNumber: 1,
                    query: {},
                    url:SYS.CONFIG.index_url + '?ctl=Product_Base&met=lists&typ=json&tabid=3',
                })
                
            });    

            //查看详情
            $grid.on('click', '.operating .btn-skuone', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.operate('getSku', id);
            });

            //拷贝商品
            $grid.on('click', '.operating .btn-copyone', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');
                handle.operate('copyProductOne', id);
            });

            
            /*
            //查看SKU详情
            $grid.on('click', '.operating .ui-icon-info', function(e) {
                e.preventDefault();
                //if (!Business.verifyRight('BU_UPDATE'))
                //{
                //    return;
                //}
                var id = $(this).parent().data('id');
                handle.operate('getSku', id);
            });
            */

            $(document).on('click', '#btn-state-1000:not(.disabled)', function(e) {
                e.preventDefault();

                $handle.refreshGrid({
                    page: 1, 
                    query: {'product_state_id':1000}
                });
                $('#J_product_state button').removeClass('active');
                $(this).addClass('active');
                product_state_id=1000;
                $.cookie('product_id_row','');
            });

            $(document).on('click', '#btn-state-all:not(.disabled)', function(e) {
                e.preventDefault();
                $handle.refreshGrid({
                    page: 1, 
                    query: {'product_state_id':-1}
                });

                $('#J_product_state button').removeClass('active');
                $(this).addClass('active');
                product_state_id="-1";
                $.cookie('product_id_row','');
            });


            $(document).on('click', '#btn-state-1001:not(.disabled)', function(e) {
                e.preventDefault();
                $handle.refreshGrid({
                    page: 1, 
                    query: {'product_state_id':1001}
                });
                $('#J_product_state button').removeClass('active');
                $(this).addClass('active');
                product_state_id=1001;
                $.cookie('product_id_row','');
            });

            $(document).on('click', '#btn-state-1002:not(.disabled)', function(e) {
                e.preventDefault();
                $handle.refreshGrid({
                    page: 1, 
                    query: {'product_state_id':1002}
                });

                $('#J_product_state button').removeClass('active');
                $(this).addClass('active');
                product_state_id=1002;
                $.cookie('product_id_row','');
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
                // e.preventDefault();

                var id = $(this).parent().data('id');
                // $handle.operate('detail', id);
              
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

                /*
                //
                var data = {};
                data['product_id'] = id;

                $.dialog({
                    title: __('价格策略'),
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_PricingPolicy&met=index&typ=e',
                    data: data,
                    width: $(window).width() * 0.95,
                    height: $(window).height() * 0.95,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
                */
            });

            $('#btn-import').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var product_state_id = $('.nav-tabs').children('.active').data('state_id');
                var query = "product_state_id=" + product_state_id;
                for (x in queryConditions)
                {
                    query += "&" + x + "=" + queryConditions[x];
                }
                if(product_state_id >0){
                    query += "&product_state_id=" + product_state_id;
                }
                window.open(SYS.CONFIG.index_url + "?ctl=Product_Base&met=push&"+query);
            });




            // 商品导入的功能
            $('#export-zip').click(function( e ){
                e.preventDefault();
                var title = __('zip包导入');
                var data = {oper: 'add',rowData: {},callback:$handle.callback};

                var met = 'zipExport';
                url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=' + met + '&typ=e';
                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: 700,
                    height: 400,
                    max: false,
                    min: false,
                    cache: false,
                    lock: true
                });
            });
            $(document).on('click', '#export-excel', function(e) {
                e.preventDefault();
                var title = __('excel导入');

                var data = {oper: 'add',rowData: {},callback:$handle.callback};
                var met = 'excel_import';
                url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=' + met + '&typ=e';
                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: 700,
                    height: 600,
                    max: false,
                    min: false,
                    cache: false,
                    lock: true
                });
            });
            $('#export-img').click(function( e ){
                e.preventDefault();
                var title = __('本地图片导入');

                var data = {oper: 'add',rowData: {},callback:$handle.callback};
                var met = 'image_import';
                url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=' + met + '&typ=e';
                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: 700,
                    height: 600,
                    max: false,
                    min: false,
                    cache: false,
                    lock: true
                });
            });

            //分类商品批量下架
            $('#btn-category-unShelf').click(function(e){
                e.preventDefault();
                var that = $handle;

                var data = {
                    oper: "edit",
                    rowId: 0,
                    rowData: {},
                    callback: that.callback.bind(that)
                };

                $.dialog({
                    title: "商品批量下架",
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=categoryUnshelf&typ=e',
                    data: data,
                    width: 650,
                    height: 440,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });

            //品牌商品批量下架
            $('#btn-brand-unShelf').click(function(e){
                e.preventDefault();
                var that = $handle;

                var data = {
                    oper: "edit",
                    rowId: 0,
                    rowData: {},
                    callback: that.callback.bind(that)
                };

                $.dialog({
                    title: "商品批量下架",
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=brandUnshelf&typ=e',
                    data: data,
                    width: 650,
                    height: 440,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });


            //批量下架，选择商品
            $('#btn-unShelf-batch').click(function (e) {
                var that = $handle;

                //o = $handle.getSelectionsData();
                //i = that.getIdSelections();

                // 仅匹配btn-check类的复选框，且是选中状态
                const checkedBoxes = document.querySelectorAll('input.btn-check[type="checkbox"]:checked');
                // 提取value，空数组则无选中项
                const i = Array.from(checkedBoxes).map(box => box.value);
                console.log("选中的商品",i);

                if (i.length == 0){
                    parent.Public.tips({type: 1, content: __('至少选择一个商品！')});
                    return;
                }else{
                    e.preventDefault();

                    //var ids = JSON.stringify(i);
                    var ids = i;

                    var send_data =  {}
                    send_data['product_id']         = ids;
                    send_data['product_state_id']   = 1002;
                    send_data['enable_name']        = 'product_state_id';
                    send_data['enable_id']          = 'product_id';

                    $.dialog.confirm(__('请确认是否更改状态？'), function()
                    {
                        Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=editState&typ=json', send_data, function (data)
                        {
                            if (data && data.status == 200)
                            {
                                parent.Public.tips({content: __('状态修改成功！')});

                                var gridData = $grid.data('gridData');
                                if (!gridData) {
                                    gridData = {};
                                    $grid.data('gridData', gridData);
                                }

                                for (var i = 0; i < ids.length; i++)
                                {
                                    var id = ids[i];
                                    var rowData = that.getRowData(id);
                                    console.log(rowData);

                                    rowData["product_state_id"] = 1002;
                                    $grid.jqGrid('setRowData', id, rowData);

                                    $grid.bootstrapTable("updateByUniqueId", {id:id, row:rowData});
                                    $grid.jqGrid('setCell', id, "product_state_id", 1002);
                                }

                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: __('状态修改失败！') + data.msg});
                            }
                        });
                    });


                }
            });

            //分类批量拷贝
            $('#btn-cate-copy').click(function(e){
                e.preventDefault();
                var that = $handle;

                var data = {
                    oper: "edit",
                    rowId: 0,
                    rowData: {},
                    callback: that.callback.bind(that)
                };

                $.dialog({
                    title: "商品批量拷贝",
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=copyProductByCat&typ=e',
                    data: data,
                    width: 900,
                    height: 400,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });

            //品牌批量拷贝
            $('#btn-brand-copy').click(function(e){
                e.preventDefault();
                var that = $handle;

                var data = {
                    oper: "edit",
                    rowId: 0,
                    rowData: {},
                    callback: that.callback.bind(that)
                };

                $.dialog({
                    title: "商品批量拷贝",
                    content: 'url:' + SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=copyProductByBrand&typ=e',
                    data: data,
                    width: 900,
                    height: 400,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });

            return this;
        },


        //修改状态
        setProductState: function (ids, name, is_enable)
        {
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
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=editState&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                        parent.Public.tips({content: __('状态修改成功！')});
                        window.location.reload();

                        for (var i = 0; i < ids.length; i++)
                        {
                            var id = ids[i];
                            //$handle.$grid.jqGrid('setCell', id, name, is_enable);


                            // //涉及到操作，全部重绘
                            // var gridData = $handle.$grid.data('gridData');
                            // if (!gridData) {
                            //     gridData = {};
                            //     $handle.$grid.data('gridData', gridData);
                            // }

                            // var rowData = gridData[id];
                            // rowData['operate'] = null;
                            // rowData[name] = send_data[name];
                            // $handle.$grid.jqGrid('setRowData', id, rowData);
                        }
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('状态修改失败！') + data.msg});
                    }
                });
            });


        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#product_id').val(rowData.product_id);
                $('#product_name').val(rowData.product_name);
                //$('#product_tips').val(rowData.product_tips);
                //$('#store_id').val(rowData.store_id);
                //$('#store_name').val(rowData.store_name);
                $('#product_market_price').val(rowData.product_market_price);
                $('#product_unit_price').val(rowData.product_unit_price);
                //$('#product_cost_price').val(rowData.product_cost_price);
                $('#product_image').val(rowData.product_image);
                //$('#transport_type_id').val(rowData.transport_type_id);
                //$('#product_seo_url').val(rowData.product_seo_url);
                //$('#layout_route_id').val(rowData.layout_route_id);
                $('#product_verify_id').val(rowData.product_verify_id);
                $('#product_state_id').val(rowData.product_state_id);
                $('#product_sale_time').val(rowData.product_sale_time);
                $('#product_tags').val(rowData.product_tags);
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#product_id').val('');
            $('#product_name').val('');
            //$('#product_tips').val('');
            //$('#store_id').val('');
            //$('#store_name').val('');
            $('#product_market_price').val('');
            $('#product_unit_price').val('');
            //$('#product_cost_price').val('');
            $('#product_image').val('');
            //$('#transport_type_id').val('');
            //$('#product_seo_url').val('');
            //$('#layout_route_id').val('');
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
        classes: "",
        align: "center",
        visible: true,
        formatter:function( val,row,index ){

            var product_id_row = '1';
            if( $.cookie('product_id_row')){
                product_id_row =$.cookie('product_id_row')
            }
            if( product_id_row.search(val)>=0 ){
                
                return '<input type="checkbox" value="'+val+'" checked class="btn-check">';
            }else{
                
                return '<input type="checkbox" value="'+val+'" class="btn-check">';
            }
           
            
        }
    },{
        field: "product_id",
        title: "产品SPU",
        classes: "",
        align: "center",
        visible: true
    },{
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
        field: "product_market_price",
        title: "市场价",
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "product_unit_price",
        title: "商品单价",
        classes: "",
        align: "center",
        visible: true
    },{
        field: "product_quantity",
        title: "当前库存",
        classes: "",
        align: "center",
        visible: true,
            formatter: function(val, row, index) {
                var product_warn_quantity = row.product_warn_quantity ;
                var product_quantity = row.product_quantity ;
                var html = "";
               if(product_warn_quantity>=product_quantity){
                   html = '<span class="red" style="color: #ff0000;">'+product_quantity+'</span>';
               }else{
                   html = '<span class="nomao">'+product_quantity+'</span>';
               }
               return  html ;
            }
    },{
        field: "product_verify_id",
        title: "商品审核",
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "3001": "审核通过",
                "3002": "审核中",
                "3000": "审核未通过"
            };
            return r[val];
        }
    }, {
        field: "product_tags",
        title: "商品标签",
        classes: "",
        align: "center",
        visible: true,
    },  {
        field: "product_state_id",
        title: "商品状态",
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1001": '<span class="set-state label label-success" data-name="product_state_id" data-state="1002" data-id="' + row.id + '">销售中</span>',
                "1002": '<span class="set-state label label-default" data-name="product_state_id" data-state="1001" data-id="' + row.id + '">仓库中</span>',
                "1000": "违规禁售"
            };
            return r[val];
        }
    }, {
        field: "product_sale_time",
        title: "上架时间",
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "pricing_policy",
        title: "价格策略",
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            return  '<span class="set-policy label label-warning"  data-id="' + row.id + '">查看</span>';
        }
    },{
        field: "operate",
        title: "操作",
        align: "center",
        visible: true,
        width:200,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'product_id', 'Product_Base', 'seller');
    // console.log(product_state_id);
    var $opt = {
        sortName:'product_add_time',//指定默认排序的列
        sortOrder:"DESC",//指定默认排序方式
       // product_state_id:"1002",
        queryParams: function(params) {
            var serachParam = $('#manage-form').serializeJSON();
            return $.extend({},{
                rows:params.pageSize,
                page:params.pageNumber,
                sidx:params.sortName,
                sord:params.sortOrder,
                'product_state_id' : product_state_id,
                'product_verify_id' : product_verify_id
            } ,serachParam);
        },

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

    var product_id_row = new Array();
    
    $(document).on('click','.btn-check',function(){
        var product_id = $(this).val();
        
        if($(this).prop('checked')){
            product_id_row.push(product_id);
            $.cookie('product_id_row', product_id_row);

            console.log($.cookie('product_id_row'));
        }else{
            var new_product_id_row = new Array();
            product_id_rows = $.cookie('product_id_row');
            product_id_rows = product_id_rows.split(',');
            for(var i in product_id_rows){
                if(product_id_rows[i]!=product_id){
                    new_product_id_row.push(product_id_rows[i]);
                }
            }
            $.cookie('product_id_row', new_product_id_row);
            console.log($.cookie('product_id_row'));
            product_id_row = new_product_id_row;
        }
        

    })

   
});