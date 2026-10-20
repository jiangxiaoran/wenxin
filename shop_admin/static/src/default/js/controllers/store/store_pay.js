$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        setting: function(e, t, i) {
            var r = __('设置');
            if (t) {
                var o = {
                    oper: e,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback.bind(this)
                };
                n = SYS.CONFIG.index_url + '?&ctl=Store_Base&met=payVerifyManage';
            }

            var a = 500 ,
                s = 200 ;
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
        
        operFormatter: function(val, row, index) {
            var cls = '';
            if(row.status == 1||row.status == 2)
            {
                 cls = 'disabled';
            }
            var html_con = '' ;
            html_con += '<div class="operating" data-id="' + row.id + '">';
            html_con += '<a href="javascript:;" class="btn-editone ' + cls + '"  data-w="700" data-toggle="tooltip" title="' + __('审核') + '" data-original-title="' + __('审核') + '">' + __('审核') + '</a>' ;
           
            html_con += '</div>' ;

            return html_con;
        },
        initGridEvent:function(){
            var e = this.$grid,
                t = this;

           

            e.on('click', '.operating .btn-editone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');

               t.$w  = 800 ;
               t.$h = 450 ;

                t.setting('edit', i, e);
            });

          
            $('a[data-id="btn-search"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                console.log( param );
                t.refreshGrid(param);
                //t.$grid.bootstrapTable('refresh', {query:queryConditions});

                // handle.refreshGrid(queryConditions);
            });
            

             $('a[data-id="btn-reset"]').click(function( e ){
               e.preventDefault();
                var form = $(this).parents('form')[0];
                form.reset();
            });
            

             




            return this;
        },
      

      
    });

     var $col_model = [
        {
            field: "order_id",
            title: __("订单号"),
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "store_name",
            title: __("店铺名称"),
            align: 'left',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "price",
            title: __("金额"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "user_account",
            title: __("用户名"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "record_title",
            title: __("说明"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true,    
        },
        {
            field: "pay_time",
            title: __("缴费时间"),
            ortable:false,
            order:'asc',
            align: 'center',
            visible:true,    
        }

    ];


    $handle.init($grid, $form, 'id', 'Store_Base', '');
    $handle.$url.lists =  $handle.ctl + '&met=payLists&typ=json';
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
