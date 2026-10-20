$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        

        $w : $(window).width() * 0.8,
        $h : $(window).height() * 0.8,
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
                    window.location.reload()

                } else parent.Public.tips({
                    type: 1,
                    content: __('failure') + i.msg
                });
            });
        });
    },

        operFormatter : function (value, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href = "javascript:;" class="btn-editone" title="' + __('修改') + '"> ' + __('修改') + '</a><a href = "javascript:;" class="btn-delone" title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#rights_group_id').val(rowData.rights_group_id);
                $('#rights_group_name').val(rowData.rights_group_name);
                $('#rights_group_rights_ids').val(rowData.rights_group_rights_ids);
                $('#rights_group_rights_data').val(rowData.rights_group_rights_data);
                $('#rights_group_add_time').val(rowData.rights_group_add_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#rights_group_id').val('');
            $('#rights_group_name').val('');
            $('#rights_group_rights_ids').val('');
            $('#rights_group_rights_data').val('');
            $('#rights_group_add_time').val('');

            this.initState();

            return this;
        }
    });
    var $col_model = [{
            field: "rights_group_name",
            title: __("权限组名称"),
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true
         
        },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operFormatter,//按钮
            width: 150,
            sortable:false,
            order:'asc',
            visible:true
        }
    ];
    $handle.init($grid, $form, 'rights_group_id', 'Rights_Group', 'shop_admin');


    var $opt = {};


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
    //全选框
    (function(){
        $("input[data-type]").on("click",function(){
            if($(this).is(":checked")){
                var $val = $(this).attr("data-type");
                $('input[data="'+$val+'"]').prop("checked",true);
                $('input[data="'+$val+'"]').attr("checked",true);
            }else{
                var $val = $(this).attr("data-type");
                $('input[data="'+$val+'"]').removeProp("checked",true);
                $('input[data="'+$val+'"]').removeAttr("checked",true);
            }
            
        });
        $('input[data]').on("click",function(){
            var $data = $(this).attr("data");
            if($(this).attr("checked")=="checked"){
                $(this).removeProp("checked",true);
                $(this).removeAttr("checked",true);

                //移除全选
                $('input[data-type="'+$data+'"]').removeAttr("checked",true);
                $('input[data-type="'+$data+'"]').removeProp("checked",true);
            }else{
                $(this).prop("checked",true);
                $(this).attr("checked",true);
                // 当所有子选项被选择时，勾选全选
                var $state =0;
                $('input[data="'+$data+'"]').each(function(){
                    if($(this).attr("checked")){
                        $state = 1;
                    }else{
                        $state = 0;
                        return false; 
                    }
                });
                if($state){
                    console.log("ok");
                    $('input[data-type="'+$data+'"]').attr("checked",true);
                    $('input[data-type="'+$data+'"]').prop("checked",true);
                }
            }
        });
    })();

});