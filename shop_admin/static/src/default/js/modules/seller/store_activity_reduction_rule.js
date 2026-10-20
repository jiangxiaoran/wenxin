$(function() {
    var $grid = $("#grid_reduction_rule");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var $handle = $.extend(handle, {



        operFormatter : function (val, row, index){
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },

        initField : function(rowData)
        {   
            //console.log(rowData);
            if( rowData.activity_id){
                $('#id').val( rowData.id )
                $('#total').val(rowData.total);
                $('#max_num').val(rowData.max_num);
                this.initState();

            }

            return this;
       
        },

        initDom: function() {
            return this;
        },

        initEvent: function() {

            var $handle = this;
            var $grid = this.$grid;

            $grid.on("click",".reduction-items-chosebox",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('管理满减商品');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=reductionItemManage&activity_id=' + t['activity_id'] + '&total_id=' + id;

                var w =$handle.$w;
                var h = $handle.$h;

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



            $('#btn-chooser-item-rule').on('click', function (e)
            {

                var send_data =  {}

                send_data.activity_id = t['activity_id'];

                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBuyItem&met=addRule&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                        if(data.msg != 'success')parent.Public.tips({content: data.msg});

                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('新增失败！') + data.msg});
                    }
                    $('#btn-refresh').click();

                    window.parent.frames[1].$('#btn-refresh').click();

                });

            });
            return this;
        },

        del: function (row_ids)
        {
            var $handle = this;
            $.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function ()
            {
                var send_data =  {}
                send_data[$handle.$priKey] = row_ids;
                send_data.activity_id = t['activity_id'];

                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBuyItem&met=removeRule&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                        var id_arr = data.data[$handle.$priKey] || [];
                        if (row_ids.split(',').length === id_arr.length)
                        {
                            parent.Public.tips({content: sprintf(__('成功删除 %d 个！'), id_arr.length)});
                        }
                        else
                        {
                            parent.Public.tips({type: 2, content: data.data.msg});
                        }
                        for (var i = 0, len = id_arr.length; i < len; i++)
                        {
                            $handle.$grid.jqGrid('setSelection', id_arr[i]);
                            $handle.$grid.jqGrid('delRowData', id_arr[i]);
                        }

                        $('#btn-refresh').click();

                        window.parent.frames[1].$('#btn-refresh').click();
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('删除失败！') + data.msg});
                    }
                });
            });
        },


    });

    var $col_model = [{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }, {
        field: "total",
        title: __("单笔订单需满足金额"),
        classes: "",
        align: "center",
        visible: true,
        editable: true

    }, {
        field: "max_num",
        title: __("满减金额"),
        classes: "",
        align: "center",
        visible: true,
        editable: true

    }, ];

    $handle.init($grid, $form, 'total_id', 'Store_ActivityBuyItem', 'seller');
    $handle.$url = {

        lists:  $handle.ctl + '&met=listReductionRule&typ=json',
        add:$handle.ctl + '&met=addRule&typ=json',
        edit:$handle.ctl + '&met=editRule&typ=json'

    };

    var $opt = {

        postData: {activity_id: t['activity_id']},
        cellEdit: true,
        cellsubmit : 'remote',
        cellurl : SYS.CONFIG.index_url+'?mdu=seller&ctl=Store_ActivityBuyItem&met=cellEditRule&typ=json&activity_id='+t['activity_id'],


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

        //console.log(api);

        $handle.initField(api.data.rowData || {}).initState();
    }
});