/**
 * Created by Y.fs on 2018/6/25.
 */
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },
        callbackAccess:function(e, t, i, n) {
                
               
             history.go(0)
                              
        },
        //修改、新增
        operate: function(oper, row_id,e) {
        
            var w = this.$w;
            var h = this.$h;
            if (oper == 'add')
            {
                var title = sprintf(__('添加会员分类'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callbackAccess
                };
                url = SYS.CONFIG.index_url + '?ctl=User_Class&met=addManage&typ=e';
                w = 450 ;
                h = 200 ;
            }

            if (oper == 'edit')
            {
                var title = sprintf(__('编辑会员分类'), row_id);
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData: this.getRowData(row_id),
                    callback: this.callbackAccess
                };
                url = SYS.CONFIG.index_url + '?ctl=User_Class&met=editManage&typ=e';
                w = 450 ;
                h = 200 ;
            }

           
            data.dialogData = this.$dialogData;

                // 设置高度和宽度信息
                // 设置支付方式的参数
               

            if ($(e.target).data('title'))
            {
                title = $(e.target).data('title');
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
        del: function (row_ids)
        {
            var $handle = this;
            $.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function ()
            {
                var send_data =  {}
                send_data.id= row_ids;
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=&ctl=User_Class&met=remove&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                     history.go(0)
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('删除失败！') + data.msg});
                    }
                });
            });
        },
        setMessage: function (t, e)
        {
            var url = SYS.CONFIG.index_url + '?ctl=User_Class&met=messageManage&typ=e';

            var title =__('批量发消息');

            var data = {oper: 'message',callback: this.callback.bind(this)};

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: 800,
                height: 500,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        setCoupon: function (t, e)
        {
            var url = SYS.CONFIG.index_url + '?ctl=User_Class&met=couponManage&typ=e';

            var title = sprintf(__('批量发放优惠券'), t);

            var data = {oper: 'edit', rowId: t, rowData: this.getRowData(t), callback: this.callback.bind(this)};

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: 800,
                height: 500,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },

        initField: function(rowData) {
            if (rowData.id) {
              
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },
        initEvent: function() {
            var t = this;
            $('#btn-add').on('click', function(e) {
                e.preventDefault();
                t.operate('add',null, e);
            });
             //批量发消息
            $('#btn-message').click(function( e ){

                t.setMessage();
            });
            //批量发优惠券
            $('#btn-coupon').click(function( e ){

                t.setCoupon();
            });
            return this;

        },
        initGridEvent: function() {

            var e = this.$grid,
                t = this;

            e.on('click', '.operating .btn-edit', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('edit', i, e);
            });
            e.on('click', '.operating .btn-del', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                t.del(id);
            });
            e.on('click', '.operating .btn-bind', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                
                var title = __('绑定会员');
                
                url = SYS.CONFIG.index_url + '?ctl=User_Class&met=bindManage&typ=e&id='+i;
                parent.tab.addTabItem({
                    tabid: 'bind',
                    text : title,
                    url  : url
                });
                    
            });
            return this;
       },
        resetForm: function(t) {
           
            this.initState();

            return this;
        }
    });

    var $col_model = [
        {
            field: "user_class_id",
            classes: "",
            align: "center",
            visible: true,
            formatter:function( val,row,index ){

                var user_id_row = '1';
                if( $.cookie('user_class_id_row')){
                    user_id_row =$.cookie('user_class_id_row')
                }
                if( user_id_row.search(val)>=0 ){
                    
                    return '<input type="checkbox" value="'+val+'" checked class="btn-check">';
                }else{
                    
                    return '<input type="checkbox" value="'+val+'" class="btn-check">';
                }
               
                
            }
        },{
            field: 'user_class_id',
            title: __('编号'),
            align: 'left',
            visible:true,
        },{
            field: 'user_class_name',
            title: __('分类名称'),
            align: 'center',
            visible:true
        },{
            field: 'num',
            title: __('数量'),
            align: 'center',
            visible:true
        },{
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter: function(val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.id+ '">';
                html_con += '<a href="javascript:;" class="btn-bind" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('绑定会员') + '" data-original-title="' + __('绑定会员') + '">' + __('绑定会员') + '</a>';
                html_con += '<a href="javascript:;" class="btn-edit" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a>';
                html_con += '<a href="javascript:;" class="btn-del" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a>';
                html_con += '</div>';
                return html_con;
            }
        }];
    $handle.init($grid, $form, 'user_class_id', 'User_Class', '');
   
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

    var user_id_row = new Array();

    $(document).on('click','.btn-check',function(){
        var user_id = $(this).val();
        console.log($(this).prop('checked'));
        if($(this).prop('checked')){
            user_id_row.push(user_id);
            $.cookie('user_class_id_row', user_id_row);

            console.log($.cookie('user_class_id_row'));
        }else{
            
            var new_user_id_row = new Array();
            user_id_rows = $.cookie('user_class_id_row');
            user_id_rows = user_id_rows.split(',');
            for(var i in user_id_rows){
                if(user_id_rows[i]!=user_id){
                    new_user_id_row.push(user_id_rows[i]);
                }
            }
            $.cookie('user_class_id_row', new_user_id_row);
            console.log($.cookie('user_class_id_row'));
            user_id_row = new_user_id_row;
        }
        

    })


 
   
});