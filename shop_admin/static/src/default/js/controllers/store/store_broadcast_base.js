$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var param = Public.urlParam();
    var defaultPage = Public.getDefaultPage();
    var $handle = $.extend(handle, {
          operFormatter : function (val, row, index)
        {

            var html_con = '<div class="operating" data-id="' + row.broadcast_id + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>';
            return html_con;
        },
   

        operate: function (oper, row_id, e)
        {
            var url = this.$url.manage;


            if (oper == 'add')
            {
                
                var title = __('新增直播');

            url = SYS.CONFIG.index_url + '?mdu=&ctl=Store_BroadcastBase&met=broadcastAdd&typ=e&action=add'
            var data = {oper: oper, callback: this.callback.bind(this)};


        
            }else if(oper=='edit')
            {
                $handle.$w=580;
                $handle.$h=600;
                var title = __('编辑直播');

                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    url = SYS.CONFIG.index_url + '?mdu=&ctl=Store_BroadcastBase&met=broadcastEdit&&typ=e' + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&action=edit';
            }
            var w =$handle.$w;
            var h = $handle.$h;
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
                content: 'url:' + url,
                data: data,
                width: w,
                height: h,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
          initGridEvent: function() {
            var $handle = this;
            var $grid = this.$grid;
            $grid.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.del(i + '',e);
            });
             $grid.on("click",".set-status-store",function(){
            
                var id = $(this).data('id'),
                    is_enable = Number(!$(this).data('enable'));
                $handle.setStatus(id, is_enable);

             });
             $grid.on('click', '.operating .btn-editone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.operate('edit', i, e);
            });
             $grid.on('click', '.operating .btn-item', function(e) {
               var obj = $(this);
                var id = obj.parent().data('id');

                var title = __('管理带货商品');

                url =  SYS.CONFIG.index_url + '?mdu=&ctl=Store_BroadcastBase&met=fullBuyItemManage&broadcast_id=' + id;

                var w = 700;
                var h = $(window).height() * 0.75;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: [],
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });
        
            return this;
        },
        itemFormatter:function(val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.broadcast_id + '" ><a href="javascript:;" class="btn-item" data-toggle="tooltip" title="' + __('带货') + '" data-original-title="' + __('带货') + '">' + __('带货') + '</a></div>';

            return html_con;
        
        },

        itemFormatter2:function(val, row, index)
        {
            var html_con = '<img src="https://www.xunyoutest.com/shop/api/qrcode.php?url=' + row.push_url + '" width="120" height="120">';

            return html_con;

        },


          //修改状态
        initField: function(rowData) {
            if (rowData.id) {
                 $('#broadcast_id').val(rowData.broadcast_id);
                $('#broadcast_title').val(rowData.broadcast_title);
                $('#admin_name').val(rowData.admin_name);
                $('#admin_pwd').val(rowData.admin_pwd);
                $('#broadcast_desc').val(rowData.broadcast_desc);
                $('#broadcast_image').val(rowData.broadcast_image);
                $('#broadcast_image').siblings('img').attr('src',rowData.broadcast_image);
                $('#broadcast_start_time').val(rowData.broadcast_start_time);
                $('#broadcast_end_time').val(rowData.broadcast_end_time);
                $('#anchor_id').val(rowData.anchor_id);
                $('#status').val(rowData.status);
                $('#play_url').val(rowData.play_url);
                $('#online').val(rowData.online);
              this.initState();
            } else {
                this.resetForm();
            }
            return this;
    
          },

        resetForm: function(t) {
            $('#broadcast_title').val('');
            $('#admin_name').val('');
            $('#admin_pwd').val('');
            $('#broadcast_desc').val('');
            $("#broadcast_image").val('');
            $("#broadcast_start_time").val('');
            $("#broadcast_end_time").val('');
            $("#anchor_id").val('');
            $('#status').val('');
            $('#play_url').val('');
            $('#online').val('');
            this.initState();

            return this;
        },


    });

    var $col_model = [];

        $col_model = [{
            field: "broadcast_title",
            title: __("直播标题"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        },{
            field: "broadcast_image",
            title: __("直播封面"),
            classes: "",
            align: "center",
            width: 200,
            formatter: $handle.imageFormatter
            
        },{
            field: "broadcast_start_time",
            title: __("直播开播时间"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
          
        },{
            field: "broadcast_end_time",
            title: __("直播结束时间"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
        
        },{
            field: "anchor_name",
            title: __("主播名称"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
        
        },/* {
            field: "admin_name",
            title: __("管理员账户"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
        }, {
            field: "admin_pwd",
            title: __("管理员密码"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, */{
            field: "broadcast_desc",
            title: __("直播简介"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        },{
            field: "broadcast_item",
            title: __("直播商品"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: $handle.itemFormatter
        },{
            field: "push_url",
            title: __("推流地址"),
            classes: "",
            align: "center",
            width: 300,
            visible: true,
            formatter: $handle.itemFormatter2
        },{
            field: "status",
            title: __("状态"),
            classes: "",
            align: "center",
            width: 300,
            visible: true,
            formatter: function(val, row, index)
            {
               return row.status ? "直播" : "录播";
            }
        },{
            field: "play_url",
            title: __("录播地址"),
            classes: "",
            align: "center",
            width: 0,
            visible: false
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            width: 120,
            formatter: $handle.operFormatter,
        }];
 
    $handle.init($grid, $form, 'broadcast_id', 'Store_BroadcastBase', '');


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

});