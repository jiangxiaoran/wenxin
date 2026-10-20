 $(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
                      callbackAccess:function(e, t, i, n) {
                
                if ( "edit" == t )
                {
                    
                                //$grid.bootstrapTable("updateByUniqueId", {id:e[this.$priKey], row:e});

                                $grid.bootstrapTable("refresh");
                                i && i.$api.close()
                }
                else if( 'remove' == t ){
                    
                                // $grid.bootstrapTable("remove",this.$priKey,e.id);
                                 $grid.bootstrapTable("refresh");
                                i && i.$api.close()
                }
                else if( 'add' == t ){
                                
                                $grid.bootstrapTable("refresh");
                                // $grid.bootstrapTable("insertRow",{index:0, row:e});
                                i && i.$api.close()
                }
                else
                {
                      $grid.bootstrapTable("refresh");
                                i && i.$api.close()
                }
        },
     operate: function(e, t, i) {
        var n = this.$url.manage;

        if ('add' == e) {
            var r = __('新增');
            if (t) {
                var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };
                n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
            } else var o = {
                oper: e,
                callback: this.callbackAccess
            };
        } else if ('operate' == e) {
            var r = __('操作');
            if (t) {
                var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };
                n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
            } else var o = {
                oper: e,
                callback: this.callback.bind(this)
            };
            n = this.$url.operate;
        } else if ('detail' == e) {

            var r = __('详情');
            if (t) {
                var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };

                n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
            } else var o = {
                oper: e,
                callback: this.callback.bind(this)
            };
            n = this.$url.detail;
        } else {
            var r = __('编辑'),
                o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };

            n = n + '&' + this.$priKey + '=' + o.rowData[this.$priKey];

        }
        var a = this.$w,
            s = this.$h;

        o.dialogData = this.$dialogData, $(i.target).data('title') && (r = $(i.target).data('title')), $(i.target).data('w') && (a = $(i.target).data('w')), $(i.target).data('h') && (s = $(i.target).data('h')),$.dialog({
            title: r,
            content: 'url:' + n,
            data: o,
            width: a,
            height: s,
            max: !0,
            min: !1,
            cache: !1,
            lock: !0
        });
    },
    initGridEvent: function() {

        var e = this.$grid,
            t = this;

        e.on('click', '.operating .btn-addone', function(e) {
            e.preventDefault();
            var i = $(this).parent().data('id');
            t.operate('add', i, e);
        });


        e.on('click', '.operating .btn-editone', function(e) {

            e.preventDefault();
            var i = $(this).parent().data('id');
            t.operate('edit', i, e);
        });

        e.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
            e.preventDefault();
            var i = $(this).parent().data('id');
            t.del(i + '',e);
        });

        return this;
    },
        del: function(e) {
        var t = this;
        $.dialog.confirm(__('删除后不可恢复，确认要删除吗？'), function() {
            var i = {};
            //console.log(  t.$priKey );
            //console.log(e);
            i[t.$priKey] = e, Public.ajaxPost(t.$url.remove, i, function(i) {
                //console.log(e);
                if (i && 200 == i.status) {
                    var n = i.data[t.$priKey] || [];

                    e.toString().split(',').length === n.length ? parent.Public.tips({
                        content: sprintf(__('success'), n.length)
                    }) : parent.Public.tips({
                        type: 2,
                        content: i.data.msg
                    });

                    t.$grid.bootstrapTable("remove",{field:t.$priKey,values:n})
                    window.location.reload();

                } else parent.Public.tips({
                    type: 1,
                    content: __('failure') + i.msg
                });
            });
        });
    },
              operFormatter : function (value, row, index)
        {
            var cls = '';

            if(row.category_buildin == 1){

                cls = '.disabled';
            }
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" title="修改"  data-w="500"  data-h="300">修改</a><a href="javascript:;" class="btn-delone ' + cls + '" title="删除">删除<a href="javascript:;" class="btn-addone" title="添加"  data-w="400"  data-h="300">添加</a></div>';
            return html_con;
        },
        initField: function(rowData, oper) {
            if (rowData.id) {

                if (oper=='edit')
                {
                    $('#category_id').val(rowData.category_id);
                    $('#category_name').val(rowData.category_name);
                    $('#category_alias').val(rowData.category_alias);
                    $('#category_parent_id').val(rowData.category_parent_id);
                    $('#category_image_url').val(rowData.category_image_url);
                    $('#category_keywords').val(rowData.category_keywords);
                    $('#category_desc').val(rowData.category_desc);
                    $('#category_count').val(rowData.category_count);
                    $('#category_template').val(rowData.category_template);
                    $('#category_order').val(rowData.category_order);
                }
                else
                {
                    $('#category_parent_id').val(rowData.category_id);
                }

                $('#category_parent_id').attr("readonly", "readonly");
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#category_id').val('');
            $('#category_name').val('');
            $('#category_alias').val('');
            $('#category_parent_id').val('');
            $('#category_image_url').val('');
            $('#category_keywords').val('');
            $('#category_desc').val('');
            $('#category_count').val('');
            $('#category_template').val('');
            $('#category_order').val('');
            this.initState();

            return this;
        }
        
    });
    var $col_model = [{
          checkbox: true,
          class:'',
          width:60,      
        },
        {
            field: 'category_name',
            title:'分类名称',
            align: 'center',
            visible:true,
          
        },
        {
            field: 'category_keywords',
            title: '分类关键字',
            align: 'center',
            visible:true
        },
        {
            field: 'category_desc',
            title:'分类描述',
            align: 'center',
            visible:true
        },
        {
            field: 'operate',
            title:'操作',
            align: 'center',
            visible:true,
            width: 150,
            formatter: $handle.operFormatter

        }
        ];

     $handle.init($grid, $form, 'category_id', 'Article_Category', 'cms');

    var $opt = {
            pageSize:10,
            idField:'category_id',
            //在哪一列展开树形
            treeShowField: 'category_name',
            //指定父id列
            parentIdField: 'category_parent_id',

            onResetView: function(data) {
                //console.log('load');
                $grid.treegrid({
                    //initialState: 'collapsed',// 所有节点都折叠
                    initialState: 'expanded',// 所有节点都展开，默认展开
                    treeColumn: 1,
                    expanderExpandedClass: 'fa fa-minus',  //图标样式
                    expanderCollapsedClass: 'fa fa-plus',
                    onChange: function() {
                        $grid.bootstrapTable('resetWidth');
                    }
                });
              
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

        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}, api.data.oper).initState();
    }

  

});