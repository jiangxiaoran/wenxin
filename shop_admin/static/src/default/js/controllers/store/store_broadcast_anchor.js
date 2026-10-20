$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var param = Public.urlParam();
    var defaultPage = Public.getDefaultPage();
    var $handle = $.extend(handle, {
          operFormatter : function (val, row, index)
        {

            var html_con = '<div class="operating" data-id="' + row.anchor_id + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>';
            return html_con;
        },

        initDom: function() {
            return this;
        },

        operate: function (oper, row_id, e)
        {
            var url = this.$url.manage;


            if (oper == 'add')
            {
                
             var title = __('新增主播');

            url = SYS.CONFIG.index_url + '?mdu=&ctl=Store_BroadcastBase&met=anchorAdd&typ=e&action=add'
            var data = {oper: oper, callback: this.callback.bind(this)};


        
            }else if(oper=='edit')
            {
                $handle.$w=580;
                $handle.$h=600;

                var title = __('编辑主播');

                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    url = SYS.CONFIG.index_url + '?mdu=&ctl=Store_BroadcastBase&met=anchorEdit&&typ=e' + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&action=edit';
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
        
            return this;
        },
        itemFormatter:function(val, row, index)
        {

            var html_con = '<div class="operating" data-id="' + row.broadcast_id + '" ><a href="javascript:;" class="btn-item" data-toggle="tooltip" title="' + __('带货') + '" data-original-title="' + __('带货') + '">' + __('带货') + '</a></div>';

            return html_con;
        
        },


          //修改状态
        initField: function(rowData) {
            if (rowData.id) {
                 $('#anchor_id').val(rowData.anchor_id);
                $('#anchor_name').val(rowData.anchor_name);
                $('#anchor_age').val(rowData.anchor_age);
                $('#anchor_sex').val(rowData.anchor_sex);
                $('#anchor_desc').val(rowData.anchor_desc);
                $('#anchor_image').val(rowData.anchor_image);
                $('#anchor_image').siblings('img').attr('src',rowData.anchor_image);
                $('#fensi_num').val(rowData.fensi_num);
              this.initState();
            } else {
                this.resetForm();
            }
            return this;
    
          },

        resetForm: function(t) {
            $('#anchor_id').val('');
            $('#anchor_name').val('');
            $('#anchor_age').val('');
            $('#anchor_sex').val('');
            $("#anchor_desc").val('');
            $("#fensi_num").val('');
            $("#anchor_image").val('');
            $('#anchor_image').siblings('img').attr('src', '');
            this.initState();

            return this;
        },


    });

    var $col_model = [];

        $col_model = [{
            field: "anchor_name",
            title: __("主播名称"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        },{
            field: "anchor_image",
            title: __("主播头像"),
            classes: "",
            align: "center",
            width: 200,
            formatter: $handle.imageFormatter
            
        },{
            field: "anchor_age",
            title: __("主播年龄"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
          
        },{
            field: "anchor_sex",
            title: __("主播性别"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
          
        },{
            field: "anchor_desc",
            title: __("主播介绍"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
        
        },{
            field: "fensi_num",
            title: __("粉丝量"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            width: 120,
            formatter: $handle.operFormatter,
        }];
 
    $handle.init($grid, $form, 'anchor_id', 'Store_BroadcastAnchor', '');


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