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
        callbackAccess:function(e, t, i, n) {
                
               
             history.go(0)
                              
        },
        addStoreConpons:function(){
            var url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=addStoreConpons&typ=e';

            var data = {
                    oper: "add",
                    callback: this.callbackAccess,
            };
            data.dialogData = this.$dialogData;

            var w = 800 ;
            var h = 500 ;
            var title = "添加商家券";
            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: w,
                height: h,
                max: !0,
                min: !1,
                cache: !1,
                lock: !0
            });


        },
        del: function (row_ids)
        {
            var $handle = this;
            $.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function ()
            {
                var send_data =  {}
                send_data.vounch_id= row_ids;
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=&ctl=Plus_Base&met=deleStorecon&typ=json', send_data, function (data)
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
        editStoreConpons: function (row_ids)
        {
            var url = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=addStoreConpons&typ=e&id='+row_ids;

            var data = {
                oper: "edit",
                rowData: this.getRowData(row_ids),
                callback: this.callbackAccess,
            };
            data.dialogData = this.$dialogData;

            var w = 800 ;
            var h = 500 ;
            var title = "编辑商家券";
            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: w,
                height: h,
                max: !0,
                min: !1,
                cache: !1,
                lock: !0
            });

        },
        initField: function(rowData) {
            console.log(rowData);
            if (rowData.id) {
                $('#id').val(rowData.id);
                $('#limit').val(rowData.amount);
                $('#price').val(rowData.costrule);
                $('#store_id').val(rowData.store_id);
                $("#store_name").val(rowData.store_name);
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },
        initEvent: function() {
            var t = this;

            $('#btn-search').on('click', function(e) {
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                t.refreshGrid(param);
            });

            $('#btn-refresh').on('click', function(e) {
                e.preventDefault();
                t.refreshGrid({});
            });

            $('#btn-reset').on('click', function(e) {
                e.preventDefault();
                var form = $(this).parents('form')[0];
                form.reset();
            });

            // 添加商家券
            $('#btn-s-com').on('click', function(e) {
                e.preventDefault();
                t.addStoreConpons('add',null, e);
            });
            return this;

        },
        initGridEvent: function() {

        var e = this.$grid,
            t = this;
        e.on('click', '.operating .btn-del', function(e) {
            e.preventDefault();
            var id = $(this).parent().data('id');
            t.del(id);
        });
            e.on('click', '.operating .btn-edit', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
                t.editStoreConpons(id);
            });
        return this;
     },
        resetForm: function(t) {
            $('#id').val('');
            $('#card_name').val('');
            $('#user_name').val('');
            $('#user_account').val('');
            $('#card_duration').val('');
            $('#status').val('');
            $('#pay_time').val('');
            this.initState();

            return this;
        }
    });

    var $col_model = [
        {
            field: 'id',
            title: __('ID'),
            align: 'left',
            visible:true,
            width:100,
        },{
            field: 'type_name',
            title: __('类型'),
            align: 'center',
            visible:true,
            width:150,
        },{
            field: 'store_name',
            title: __('店铺'),
            align: 'center',
            visible:true
        },{
            field: 'amount',
            title: __('额度/元'),
            align: 'center',
            visible:true,
            width:100,
        },{
            field: 'costrule',
            title: __('消费金额/元'),
            align: 'center',
            visible:true,
            width:100,
        },{
            field: 'create_time',
            title: __('添加时间'),
            align: 'center',
            visible:true,
            width:100,
        },{
            field: 'operate',
            title: __('操作'),
            align: 'center',
            width:150,
            formatter: function(val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.id+ '">';
                html_con += '<a href="javascript:;" class="btn-edit" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a>';
                html_con += '<a href="javascript:;" class="btn-del" data-toggle="tooltip" data-w="500" data-h="220" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a>';
                html_con += '</div>';
                return html_con;
            }
        }];

    $handle.init($grid, $form, 'id', 'Plus_Base', '');
    $handle.$url.lists =  $handle.ctl + '&met=sconponList&typ=json';
    $handle.$url.add = SYS.CONFIG.index_url + '?ctl=Plus_Base&met=sconponAdd&typ=json';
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