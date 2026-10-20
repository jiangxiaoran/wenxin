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


        //修改、新增
        operate: function (oper, row_id, e)
        {
            var url = this.$url.manage

            if (oper == 'add')
            {
                var title = __('新增');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callbackGenerate.bind(this)};


                    url = SYS.CONFIG.index_url + '?mdu=pay&ctl=Card_Type&met=generate&typ=e&' + this.$priKey + '=' + data['rowData'][this.$priKey];
                }
                else
                {
                    var data = {oper: oper, callback: this.callbackAccess};
                }
            }
            else if (oper == 'operate')
            {
                var title = __('操作');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey];
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.operate;
            }
            else if (oper == 'detail')
            {
                var title = __('卡片详情');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey];
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.detail;

                parent.tab.addTabItem({
                    text:title,
                    url: url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]
                });

                return;
            }
            else
            {
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey];
            }

            var w = this.$w;
            var h = this.$h;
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


        operFormatter : function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a><a href="javascript:;" class="btn-addone" data-toggle="tooltip" title="添加" data-original-title="添加" data-w="500" data-h="300">添加</a><a href="javascript:;" class="btn-detail" data-toggle="tooltip" title="详情" data-original-title="详情">详情</a></div>';
            return html_con;
        },

        callbackGenerate: function(data, oper, $handle, dialogWin) {
            $handle.$api.close();
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#card_type_id').val(rowData.card_type_id);
                $('#app_id').val(rowData.app_id);
                $('#card_type_name').val(rowData.card_type_name);
                $('#card_type_prize').val(rowData.card_type_prize);
                $('#card_type_desc').val(rowData.card_type_desc);
                $('#card_type_starttime').val(rowData.card_type_starttime);
                $('#card_type_endtime').val(rowData.card_type_endtime);
                $('#card_type_image').val(rowData.card_type_image);
                $('#card_type_card').val(rowData.card_type_card);
                $('#card_type_points').val(rowData.card_type_points);
                $('#card_type_money').val(rowData.card_type_money);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#card_type_id').val('');
            $('#app_id').val('');
            $('#card_type_name').val('');
            $('#card_type_prize').val('');
            $('#card_type_desc').val('');
            $('#card_type_starttime').val('');
            $('#card_type_endtime').val('');
            $('#card_type_image').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "card_type_name",
        title: __("充值卡名称"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true
    }, {
        field: "card_type_prize",
        title: __("充值卡内容"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true,
        formatter: function(val,row,index){
            return '额度：' + val.c + '  积分：' + val.p + '  金额：' + val.m;
        }
    }, {
        field: "card_type_desc",
        title: __("类型描述"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true
    }, {
        field: "card_type_starttime",
        title: __("有效开始时间"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true
    }, {
        field: "card_type_endtime",
        title: __("有效结束时间"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true
    }, {
        field: "card_type_image",
        title: __("卡片Logo"),
        classes: "ui-ellipsis",
        align: "center",
        visible: true,
        formatter: $handle.imageFormatter
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        width:100,
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'card_type_id', 'Card_Type', 'pay');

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