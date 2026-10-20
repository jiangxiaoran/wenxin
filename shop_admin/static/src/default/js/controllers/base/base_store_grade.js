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

        e.on('click', '.operating .ui-icon-gear:not(.disabled)', function(e) {
            e.stopPropagation(), e.preventDefault();
            var i = $(this).parent().data('id');
            t.operate('operate', i, e);
        });

        e.on('click', '.operating .btn-detail', function(e) {
            e.stopPropagation(), e.preventDefault();
            var i = $(this).parent().data('id');
            t.operate('detail', i, e);
        });

        e.on('click', '.operating .btn-operone', function(e) {
            e.stopPropagation(), e.preventDefault();
            var i = $(this).parent().data('id');
            t.operate('operate', i, e);
        });

        e.on('click', '.set-status:not(.disabled)', function(e) {
            e.stopPropagation(), e.preventDefault();
            var i = $(this).data('id'),
                n = Number(!$(this).data('enable')),
                r = $(this).data('name');
            t.setStatus(i, r, n);
        });

        e.on('click', '.set-enable:not(.disabled)', function(e) {
            e.stopPropagation(), e.preventDefault();
            var i = $(this).data('id'),
                n = Number(!$(this).data('enable')),
                r = $(this).data('name');
            t.setEnable(i, r, n);
        });

        e.on('click', '.new.ui-icon-plus', function(i) {
            var n = $(this).parent().data('id'),
                r = ($('#grid_bill_item tbody tr').length, {
                    id: t._self.newId
                });
            e.jqGrid(saveCell, curRow, curCol);
            var o = e.jqGrid(addRowData, t._self.newId, r, before, n);
            o && ($(this).parents('td').removeAttr('class'), $(this).parents('tr').removeClass('selected-row ui-state-hover'), e.jqGrid(resetSelection), t._self.newId--);
        });

        return this;
    },
        operFormatter: function(val, row, index) {

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" data-w="700" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>' ;

            return html_con;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#store_grade_id').val(rowData.store_grade_id);
                $('#store_grade_name').val(rowData.store_grade_name);
                $('#store_grade_fee').val(rowData.store_grade_fee);
                $('#store_grade_desc').val(rowData.store_grade_desc);
                $('#store_grade_product_limit').val(rowData.store_grade_product_limit);
                $('#store_grade_album_limit').val(rowData.store_grade_album_limit);
                $('#store_grade_template').val(rowData.store_grade_template);
                $('#store_grade_function_id').val(rowData.store_grade_function_id);
                $('#store_grade_sort').val(rowData.store_grade_sort);
                $('#store_grade_image').val(rowData.store_grade_image);
                $('#store_grade_image').siblings('img').prop('src', rowData.store_grade_image);
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#store_grade_id').val('');
            $('#store_grade_name').val('');
            $('#store_grade_fee').val('');
            $('#store_grade_desc').val('');
            $('#store_grade_product_limit').val('');
            $('#store_grade_album_limit').val('');
            $('#store_grade_template').val('');
            $('#store_grade_function_id').val('');
            $('#store_grade_sort').val('');
            $('#store_grade_image').val('');
            this.initState();

            return this;
        }
    });

    var $col_model = [
        {
            field: 'store_grade_name',
            title: __('等级名称'),
            align: 'left',
            visible:true
        },
        {
            field: 'store_grade_image',
            title:__('等级L图标'),
            align: 'center',
            visible:true,
            formatter: function(value,row,index) {
                return '<img src = "'+ value +'" style="width:35px;">';
            }
        },
        {
            field: 'store_grade_fee',
            title: __('收费标准（元/年）'),
            align: 'center',
            visible:true
        }/*,
        {
            field: 'store_grade_product_limit',
            title: __('可发布商品数'),
            align: 'center',
            visible:true
        },
        {
            field: 'store_grade_album_limit',
            title: __('可上传图片数'),
            align: 'center',
            visible:true
        }*/,
        {
            field: 'store_grade_sort',
            title: __('等级排序'),
            align: 'center',
            visible:true
        },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            width: 120,
            visible:true,
            formatter:$handle.operFormatter//按钮
        }];

    $handle.init($grid, $form, 'store_grade_id', 'Base_StoreGrade', '');

    var $opt = {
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