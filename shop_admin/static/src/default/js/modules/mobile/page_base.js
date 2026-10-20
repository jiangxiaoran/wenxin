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
            n = this.$url.operate + '&' + this.$priKey + '=' + o.rowData[this.$priKey];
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
                    callback: this.callbackAccess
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
             e.on('click', '.operating .btn-operone', function(e) {
            e.stopPropagation(), e.preventDefault();
            var i = $(this).parent().data('id');
            t.operate('operate', i, e);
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

            $queryConditions : {
                'page_type' : 2
            },
            $w : $(window).width(),
            $h : $(window).height(),
            //操作项格式化，适用于有“修改、删除”操作的表格
            operFormatter : function (val, row, index)
            {
                var cls = '';

                if(row.page_buildin == 1){

                    cls = 'disabled';
                }
                var html_con = '<div class="operating" data-id="' + row.id + '"><a href = "javascript:;" class="btn-editone" title="' + __('修改') + '"  data-w="400" data-h="150">' + __('修改') + '</a><a href = "javascript:;" class="btn-delone '+ cls +'" title="' + __('删除') + '">' + __('删除') + '</a><a href = "javascript:;" class="btn-operone" title="' + __('设置') + '">' + __('设置') + '</a></div>';
                return html_con;
            },

            enableFormatter: function(e, t, i, f ) {
               var r = {
                    "0": '<span class="set-state label label-default" data-name="page_enable" data-state="1" data-id="' + t.id + '">已禁用</span>',
                    "1": '<span class="set-state label label-success" data-name="page_enable" data-state="0" data-id="' + t.id + '">已启用</span>',
                    
                };
                return r[e];
            },


            //修改状态
            setEnable: function (id,is_enable)
            {
                var send_data =  {}
                send_data['page_enable']     = Number(is_enable);
                send_data['page_id']         = id;

                $.dialog.confirm(__('请确认是否更改状态？'), function ()
                {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=mobile&ctl=Page_Base&met=editEnable&typ=json', send_data, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            parent.Public.tips({content: __('状态修改成功！')});

                            $('#btn-refresh').trigger('click');
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('状态修改失败！') + data.msg});
                        }
                    });
                });


            },

            initDom: function() {
                //设置状态
                $grid.on('click', '.set-state:not(.ui-icon-disabled)', function (e)
                {
                    e.stopPropagation();
                    e.preventDefault();

                    var id = $(this).data('id'),
                        is_enable = Number($(this).data('state')),
                        name = $(this).data('name');

                    $handle.setEnable(id, is_enable);
                });

                return this;
            },


            initField: function(rowData) {
                if (rowData.id) {
                    $('#page_id').val(rowData.page_id);
                    $('#page_name').val(rowData.page_name);
                    $('#page_code').val(rowData.page_code);
                    $('#store_id').val(rowData.store_id);
                    $('#page_tpl').val(rowData.page_tpl);
                    $('#user_id').val(rowData.user_id);
                    $('#subsite_id').val(rowData.subsite_id);
                    $('#page_blabelldin').bootstrapSwitch('state', rowData.page_blabelldin);

                    //$('#' + this.$priKey).attr("readonly", "readonly");
                    //$('#' + this.$priKey).addClass('label-input-dis');
                    this.initState();
                }

                return this;
            },

            resetForm: function(t) {
                $('#page_id').val('');
                $('#page_name').val('');
                $('#page_code').val('');
                $('#store_id').val('');
                $('#page_tpl').val('');
                $('#user_id').val('');
                $('#subsite_id').val('');
                $('#page_blabelldin').bootstrapSwitch('state', 0);

                this.initState();

                return this;
            }
        });

        var $col_model = [{
            checkbox: true,
            class:'',
            width:60,
        },{
            field: "page_id",
            title: __("页面编号"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "page_enable",
            title: __("是否启用"),
            classes: "",
            align: "center",
            visible: true,
            formatter: $handle.enableFormatter
        }, {
            field: "page_name",
            title: __("页面名称"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "operate",
                title: __("操作"),
                align: "center",
                width:200,
                visible: true,
                formatter: $handle.operFormatter
        }];

        $handle.init($grid, $form, 'page_id', 'Page_Base', 'mobile');
        $handle.$url.manage += '&page_id=' + Public.urlParam()['page_id'] + "&page_type=1";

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
