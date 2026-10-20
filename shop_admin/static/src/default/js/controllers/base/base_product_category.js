$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
               callbackAccess:function(e, t, i, n) {

                   if ( "edit" == t )
                {
                    
                                //$grid.bootstrapTable("updateByUniqueId", {id:e[this.$priKey], row:e});
                                history.go(0)
                                // $grid.bootstrapTable("refresh");
                                // i && i.$api.close()
                }
                else if( 'remove' == t ){
                    
                                // $grid.bootstrapTable("remove",this.$priKey,e.id);
                                history.go(0)
                                // $grid.bootstrapTable("refresh");
                                // i && i.$api.close()
                }
                else if( 'add' == t ){
                                history.go(0)
                                // $grid.bootstrapTable("refresh");
                                // i && i.$api.close()
                }
                else
                {
                                i && i.$api.close()
                }
        },
        //修改、新增
        operate: function(oper, row_id,e) {
            
            var  level = "" ;

            if (oper == 'add' && !row_id )
            {
                var title = __('新增一级分类');
                var data = {
                    oper: oper,
                    rowData:{},
                    callback: this.callbackAccess
                };
                var met = 'manage'; // 添加以及分类

                level = "toplevel" ;
            }
            else if (oper == 'add' && row_id)
            {
                var title = __('新增子分类');
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callbackAccess
                };
                var met = 'manage';
            }
            else if (oper == 'editNav')
            {
                var title = sprintf(__('编辑分类导航 [%s]'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callback.bind(this)
                };
                var met = 'listCatNav&id=' + row_id;
            }
            else
            {
                var title = sprintf(__('修改分类 [%s]'), this.getRowData(row_id)['category_name']);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callbackAccess
                };

                var met = 'manage';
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
                content: 'url:' + this.$url.manage + "&level=" + level,
                data: data,
                width: w,
                height: h,
                max: false,
                min: false,
                cache: false,
                lock: true
            });
        },
        operFormatter: function(val, row, index) {

        
            var html_con  = '<div class="operating" data-id="' + row.id + '">' ;
                html_con += '<a href="javascript:;" class="btn-editone" data-w="700" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a>' ;
                
                if(row.category_level <3){
                html_con += '<a href="javascript:;" class="btn-addone" data-w="700" data-toggle="tooltip" title="' + __('添加下级分类') + '" data-original-title="' + __('添加下级分类') + '">' + __('添加下级分类') + '</a>';

                }else{
                  html_con += '<a href="javascript:;"  data-w="700"  class="nonext"  >' + __('添加下级分类') + '</a>';
                }


                html_con += '<a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a>' ;
            
                html_con += '</div>';
            return html_con;
        },
         stateFormatter: function(val, row, index) {
            var text, cls;

            if (val == StateCode.PRODUCT_STATE_ILLEGAL)
            {
                text = __('违规下架');
                cls = 'label-default';
            }
            else if (val == StateCode.PRODUCT_STATE_NORMAL)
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

        virtualFormatter: function(val, row, index) {

            var text,cls;

            if (val == 1)
            {
                text = __('允许');
                cls = 'label-success';
            }
            else
            {
                text = __('禁止');
                cls = 'label-default';
            }

            return '<span class="set-status label ' + cls + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';
        },

        showFormatter: function(val, row, index) {

            if (val == 1)
            {
                text = __('SPU');
            }
            else if(val == 2)
            {
                text = __('颜色');
            }
            else
            {
                text = __('SPU');
            }

            return text;
        },

        commissionFormatter: function(val, row, index) {

            return sprintf('%d \%', val);
        },


        imageFormatter: function (val, row, index)
        {
            if (row.category_pic)
            {
                val = '<img src="' + row.category_pic + '">';
            }
            else
            {
                val = '&#160;';
            }

            return val;
        },

        initField: function(data) {
            var rowData = data.rowData;
            var oper = data.oper;
            if (oper=='edit' && typeof rowData.id!== "undefined" &&  rowData.id) {
                $('#category_id').val(rowData.category_id);
                $('#category_parent_id').val(rowData.category_parent_id);
                $('#category_name').val(rowData.category_name);
                $('#category_image').val(rowData.category_image);
                $('#category_image').siblings('img').prop('src', rowData.category_image);

                if(rowData.category_parent_id == 0 || rowData.category_parent_id == ''){
                    $('#category_poster_image').val(rowData.category_poster_image);
                    $('#category_poster_image').siblings('img').prop('src', rowData.category_poster_image);
                    $('#category_poster_url').val(rowData.category_poster_url);
                }else{
                    $('.category_poster_image').hide();
                    $('.category_poster_url').hide();
                }
           

                $('#type_id').val(rowData.type_id);
                $("input[name='category_virtual_enable'][value='" + rowData.category_virtual_enable + "']").click();
                $("input[name='category_show_type'][value='" + rowData.category_show_type + "']").click();
                $('#category_commission_rate').val(rowData.category_commission_rate);
                $('#category_order').val(rowData.category_order);
                $('#category_level').val(rowData.category_level);
                $('#category_is_leaf').val(rowData.category_is_leaf);
                
                $("input[name='category_is_hot'][value='" + rowData.category_is_hot + "']").click();

                 $("input[name='isshow'][value='" + rowData.isshow + "']").click();

                $('#type_id').selectpicker('val',rowData.type_id);
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }
            else
            {  
                

                if(typeof rowData.id!== "undefined" && rowData.id)
                {
                    $('.category_poster_image').hide();
                    $('.category_poster_url').hide();
                     
                    //添加下级分类信息
                    $('#category_parent_name').val(rowData.category_name); // 父级分类的名称
                    $('#category_parent_id').val(rowData.category_id); // 父级别ID
                    $('#category_level').val(rowData.category_level);  // 分类分类等级
                    $('#type_id').selectpicker('val',rowData.type_id);

                    



                }
            }

            $('#category_parent_id').attr("readonly", "readonly");

            return this;
        },

        resetForm: function(t) {

            $('#category_id').val('');
            $('#category_parent_id').val('');
            $('#category_name').val('');
            $('#category_image').val('');
            $('#type_id').val('');
            $("input[name='category_virtual_enable'][value='0']").click();
            $("input[name='category_show_type'][value='COLOR']").click();
            $('#category_commission_rate').val('');
            $('#category_order').val('');
            $('#category_level').val('');
            $('#category_is_leaf').val('');

            this.initState();

            return this;
        },


        initGridEvent:function(){
            var e = this.$grid,
                t = this;
               console.log( e );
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


            var gridLoaded = [];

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
              
                Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Base_ProductCategory&met=listTrees&typ=json",params, function ( res )
                {
                    if( res.status ){
                        gridLoaded.push( d );
                        var data = res.data.items;
                        for( var i = 0; i < data.length; i++ ){
                           
                          
                           var category_id = data[i].category_id ;

                          if($('tr[data-uniqueid="'+category_id+'"]').length >0){
                              // 如果已经有这个分类就不加入了
                              continue  ;
                          }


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

            return this;
        }
    });
    var $col_model = [
        {
            checkbox: true,
            class:'',
            width:60,  
        },
        {
            field: 'category_name',
            title:__('一级分类名称'),
            align: 'left',
            width:250,
            visible:true,
            formatter:function(val,row,index ){
                //return val;
                //
                
                var category_level = row.category_level*1  - 1 ;
                category_level = category_level >0 ? category_level : 0 ;

                var width = category_level*30 ;

                if( row.category_is_leaf == false ){
                    return '<span style="width:'+width+'px;" class="treegrid-expander treegrid-expander-load fa fa-plus" data-nodeid="'+row.category_id+'" data-nodeid="'+row.category_id+'" data-parentid="'+ row.category_parent_id +'" data-n_level="'+row.category_level+'"></span>' + val
                } else {
                    return '<span style="width:'+width+'px;" class="treegrid-expander"></span>' + val
                }
            }
        },{
            field: 'category_id',
            title:__('分类ID'),
            align: 'center',
            visible:true
        },
        {
            field: 'category_image',
            title:__('分类图片'),
            align: 'center',
            visible:true,
            formatter: function(value,row,index) {
                return '<img src = "'+ row.category_image+'" style="width:35px;">';
            }
        },
        {
            field: 'category_order',
            title: __('分类排序'),
            align: 'center',
            visible:true
        },
        {
            field: 'name',
            title:__('分类类型'),
            align: 'center',
            visible:true
        },
        {
            field: 'category_commission_rate',
            title: __('分佣比例'),
            align: 'center',
            visible:true
        },
        {
            field: 'category_virtual_enable',
            title: __('允许虚拟商品'),
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("是"),
                    "0": __("否")
                };
                return r[val];
            }
        }, {
            field: 'category_poster_image',
            title:__('移动端广告图'),
            align: 'left',
            width:250,
            visible:true,
            formatter:function(val,row,index ){

                if(val != ''){
                    return '<img src = "'+ val+'" style="width:70px;height:40px">';
                }else{
                    return '';
                }
              
            }
        },
        {
            field: 'category_poster_url',
            title: __('移动端广告链接'),
            align: 'center',
            visible:true
        },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            width: 200,
            visible:true,
            formatter:$handle.operFormatter//按钮
        }];

    $handle.init($grid, $form, 'category_id', 'Base_ProductCategory', '');

    $table = $('#table');
    var $opt = {
            url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=listTrees&typ=json',
            pageSize:1000,
            idField:'category_id',
            //在哪一列展开树形
            treeShowField: 'category_name',
            //指定父id列
            parentIdField: 'category_parent_id',
            sortOrder: 'ASC',
            onResetView: function(data) {
                //console.log('load');
                // $grid.treegrid({
                //     initialState: 'collapsed',// 所有节点都折叠
                //     // initialState: 'expanded',// 所有节点都展开，默认展开
                //     treeColumn: 1,
                //     expanderExpandedClass: 'fa fa-minus',  //图标样式
                //     expanderCollapsedClass: 'fa fa-plus',
                //     onChange: function() {
                //         $grid.bootstrapTable('resetWidth');
                //     }
                // });
              
                //只展开树形的第一级节点
                // var RootNodes = $grid.treegrid('getRootNodes');
                // if( RootNodes.length > 0 ){
                //     RootNodes.treegrid('expand');
                // }
                

            }
        };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        var oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;

        $handle.initPopBtns(api, {
            fields: {
                type_id: 'required;integer(+);',
                category_name: 'required;'
            },
            validOther: function (form)
            {

                if (parseInt($('input[name=type_id]').val()) <= 0)
                {
                    parent.Public.tips({
                        type: 1,
                        content: __('请选商品择类型！')
                    });


                    return false;
                }
                else
                {
                    return true;
                }
            }
        });

        $handle.initField(api.data || {}).initState();
    }
})