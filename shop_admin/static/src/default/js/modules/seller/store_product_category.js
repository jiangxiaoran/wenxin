$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        $w : 700,
        operFormatter : function (val, row, index)
        {

          
            var html_con = '<div class="operating" data-id="' + row.id + '">';
                html_con += '<a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a>';
                html_con += '<a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a>';
                if(row.store_product_cat_level < 3){
                   html_con += '<a href="javascript:;"" class="btn-addone" data-toggle="tooltip" title="' + __('添加') + '" data-original-title="' + __('添加') + '">' + __('添加') + '</a>';
                }else{
                    // 不能添加
                   html_con += '<a href="javascript:;"" class="disbblebtn" data-toggle="tooltip" title="' + __('添加') + '" data-original-title="' + __('添加') + '">' + __('添加') + '</a>';
                }
                html_con +='</div>' ;

           return html_con;



        },

        initDom: function() {
            return this;
        },


        initField: function(rowData, oper) {
             // console.info(rowData);
            if (rowData.id) {

                if (oper=='edit')
                {
                    $('#store_product_cat_id').val(rowData.store_product_cat_id);
                    $('#store_product_cat_name').val(rowData.store_product_cat_name);
                    $('#store_product_cat_enable').bootstrapSwitch('state', rowData.store_product_cat_enable);
                    $('#store_product_cat_order').val(rowData.store_product_cat_order);
                    $('#store_product_cat_image').val(rowData.store_product_cat_image);
                    $('#store_product_cat_image').siblings('img').attr('src', rowData.store_product_cat_image);

                    $('#parent_id').val(rowData.parent_id);
                }
                else
                {
                    $('#parent_id').val(rowData.store_product_cat_id);
                    $('#store_product_cat_enable').bootstrapSwitch('state', rowData.store_product_cat_enable);
                }


                $('#parent_id').attr("readonly", "readonly");
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
                $('#parent_id').val(0);
            }
            $('#parent_id').attr("readonly", "readonly");
            return this;
        },

        resetForm: function(t) {
            $('#store_product_cat_id').val('');
            $('#store_product_cat_name').val('');
            $('#store_product_cat_enable').bootstrapSwitch('state', 1);
            $('#store_product_cat_order').val('');


            this.initState();

            return this;
        },

        initGridEvent:function(){
            

            var e = this.$grid,
                t = this;

            var gridLoaded = [];
          e.on('click', '.operating .btn-addone', function(e) {

                e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('add', i, e);
            });


            e.on('click', '.operating .btn-editone', function(e) {
            
                e.preventDefault();
                var i = $(this).parent().data('id');
                
                var test = t.getRowData(i);
                
                t.operate('edit', i, e);
            });

            e.on('click', '.operating .btn-delone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.del(i,e);
            });



           
           

            e.on('click','.treegrid-expander-load',function( e ){
                e.stopPropagation();

                var $this = $(this);
                var n = $(this).parent('td').parent('tr').data('index'),
                    d = $(this).data('nodeid'),
                    p = $(this).data('parentid'),
                    e = $(this).data('n_level');

                var params = {
                    nodeid:d,
                    parentid : p,
                    n_level : e,

                };
              
                Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=seller&ctl=Store_ProductCategory&met=listTrees&typ=json",params, function ( res )
                {
                    if( res.status ){
                        gridLoaded.push( d );
                        var data = res.data.items;
                        for( var i = 0; i < data.length; i++ ){
                            $grid.bootstrapTable('insertRow', {
                                index: n+1,
                                row: data[i],
                            })
                            n++;
                        }
                        
                        for( var i = 0; i < gridLoaded.length; i++ ){
                            $('.treegrid-' + gridLoaded[i]).find('.treegrid-expander-load').removeClass('treegrid-expander-load');
                        }
                    
                        $grid.treegrid({
                            //initialState: 'collapsed',// 所有节点都折叠
                            initialState: 'expanded',// 所有节点都展开，默认展开
                            treeColumn: 1,
                            expanderExpandedClass: 'fa fa-minus',  //图标样式
                            expanderCollapsedClass: 'fa fa-plus',
                            treeExpandedDataType:'server',
                            onChange: function() {
                                $grid.bootstrapTable('resetWidth');
                            }
                        });
                    }
                })
            })

            return this;

         
        }
    });

    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,      
    }, {
        field: "store_product_cat_name",
        title: __("分类名称"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter(val,row,index ){
            if( row.store_product_cat_is_leaf == false ){
                return '<span class="treegrid-expander treegrid-expander-load fa fa-plus" data-nodeid="'+row.id+'" data-nodeid="'+row.id+'" data-parentid="'+ row.parent_id +'" data-n_level="'+row.store_product_cat_level+'"></span>' + val
            } else {
                return '<span class="treegrid-expander"></span>' + val
            }
        }

          


    },{
        field: "store_product_cat_image",
        title: __("分类图片"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: $handle.imageFormatter
    },   {
        field: "store_id",
        title: __("所属店铺"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "parent_id",
        title: __("父编号"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "store_product_cat_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("禁用"),
                __("启用")
            ];
            return r[val];
        }
    }, {
        field: "store_product_cat_order",
        title: __("排序"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "store_product_cat_level",
        title: __("分类等级"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        width:150,
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'store_product_cat_id', 'Store_ProductCategory', 'seller');

    var $opt = {
            toolbar:'#toolbar',
            toolbarAlign:'right',
            pageSize:10,
           sortName:"store_product_cat_order",
           sortOrder:'ASC',
            idField:'store_product_cat_id',
            //在哪一列展开树形
            treeShowField: 'store_product_cat_name',
            //指定父id列
            parentIdField: 'parent_id',
    
            onResetView: function(data) {
                //console.log('load');
                $grid.treegrid({
                    initialState: 'collapsed',// 所有节点都折叠
                    // initialState: 'expanded',// 所有节点都展开，默认展开
                    treeColumn: 1,
                    expanderExpandedClass: 'fa fa-minus',  //图标样式
                    expanderCollapsedClass: 'fa fa-plus',
                    onChange: function() {
                        // $grid.bootstrapTable('resetWidth');
                    }
                });

                //只展开树形的第一级节点
                //$grid.treegrid('getRootNodes').treegrid('expand');

            }
        };


    var $opt = {
            url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ProductCategory&met=listTrees&typ=json',
            pageSize:1000,
            idField:'store_product_cat_id',
            //在哪一列展开树形
            treeShowField: 'store_product_cat_name',
            //指定父id列
            parentIdField: 'parent_id',
    
            onResetView: function(data) {
               

            }
        };






    var $opt_new = {
        pageSize:1000,
        idField:'store_product_cat_id',
        //在哪一列展开树形
        treeShowField: 'store_product_cat_name',
        //指定父id列
        parentIdField: 'parent_id',

        onResetView: function(data) {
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

        $handle.initField(api.data.rowData || {}, api.data.oper).initState();
    }
});