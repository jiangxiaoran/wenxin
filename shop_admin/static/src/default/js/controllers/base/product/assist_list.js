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

        bindAssess:function( o,t,i){
          if( 'edit' == o ){
                var title = __('编辑属性');
                var data = {
                    oper: o,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callbackAccess
                };
                var content = 'url:' + SYS.CONFIG.index_url + '?ctl=Base_ProductAssist&met=manage&typ=e&type_id=' + t;
            }
            

            var a = 700,
                s = 400;
           
            data.dialogData = this.$dialogData, $(i.target).data('title') && (title = $(i.target).data('title')), $(i.target).data('w') && (a = $(i.target).data('w')), $(i.target).data('h') && (s = $(i.target).data('h')),$.dialog({
                title: title,
                content: content,
                data: data,
                width: a,
                height: s,
                max: !0,
                min: !1,
                cache: !1,
                lock: !0
            });
        },
        operFormatter: function(val, row, index) {

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a>' ;
              html_con += '<a href="javascript:;" class="btn-edit-assist" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a>' ;
              html_con +='</div>' ;
            return html_con;
        },
        subOperFormatter:function( val,row,index ){
            return html_con = '<div class="operating" data-assist_id="'+row.assist_id+'" data-id="' + row.id + '"><a href="javascript:;" class="btn-item-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>' ;

        },
        subDel:function(){

        },
        initEvent:function(){
            var e = this.$grid,
                t = this;



            $(document).on('click','.btn-item-delone',function( e ){
                e.preventDefault();
                var assist_item_id= $(this).parent().data('id');
                var assist_id = $(this).parent().data('assist_id'); 


                $.dialog.confirm(__('删除后不可恢复，确认要删除吗？'), function() {
                    Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Base_ProductAssistItem&met=remove&typ=json',{assist_item_id:assist_item_id}, function( res ){
                        if( res.status == 200 ){
                            var data = res.data;
                            $('#table_' + assist_id).bootstrapTable("remove",{field:'assist_item_id',values:data.assist_item_id});
                            $handle.$grid.bootstrapTable("updateByUniqueId", {id:data.assist.assist_id, row:data.assist});

                        } else parent.Public.tips({
                            type: 1,
                            content: __('failure') + res.msg
                        });
                    }); 
                });
            })



              //编辑属性
            e.on('click','.operating .btn-edit-assist',function( e ){
                e.preventDefault();
                var id = $(this).parent().data('id');

                t.bindAssess('edit',id,e);
            })






            return this;
        }
    });

    var $col_model = [{
            field: "assist_name",
            title: __("属性名称"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "assist_item",
            title: __("属性值列"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "assist_format",
            title: __("显示类型"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "assist_order",
            title: __("排序"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            visible: true,
            width:120,
            formatter: $handle.operFormatter
        }];

    var subColModel = [{
            field: "assist_item_name",
            title: __("属性值名称"),
            classes: "",
            align: "left",
            visible: true
        },{
            field: "assist_item_order",
            title: __("排序"),
            classes: "",
            align: "center",
            visible: true
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            visible: true,
            width:120,
            formatter: $handle.subOperFormatter
        }];

   
    $handle.init($grid, $form, 'assist_id', 'Base_ProductAssist', '');
    $handle.$url.manage += '&type_id=' + Public.urlParam()['type_id'];

    var $opt = {
            detailView: true, 
            queryParams:{
                type_id:Public.urlParam()['type_id']
            },
            onExpandRow: function (index, row, $detail) {
                var subTable = $detail.html('<table id="table_'+row.assist_id+'"></table>').find('table');
                rows = $handle.$grid.bootstrapTable('getRowByUniqueId',row.assist_id);
                console.log( row );
                subTable.bootstrapTable({
                    columns:subColModel,
                    data:row.assist_item_row,
                    sidePagination:'client',
                    pagination:false,
                    showToolbar:false,
                });
               
            }
        };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }