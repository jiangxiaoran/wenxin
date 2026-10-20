$(function() {
    var $grid = $("#grid_rule_manage");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var $handle = $.extend(handle, {


        operFormatter : function (val, row, index){
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },



        initDom: function() {
            return this;
        },

        initEvent: function() {

            var $handle = this;
            var $grid = this.$grid;

            $grid.on("click",".rule-items-chosebox",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('管理换购商品');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=barginItemManage&activity_id=' + t['activity_id'] + '&total_id=' + id;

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

        ruleItems : function (val, row, index)
        {
            var rule = '';
            if(val.length != 0)
            {
                for(var i in val)
                {
                    rule += '<p>';
                    rule  += val[i].product_item_name;
                    rule  += '</p>';
                }
            }
            else
            {
                rule = __('请选择商品');
            }


            var html = '<a class="rule-items-chosebox" href="javascript:void(0)" style="word-wrap:break-word;white-space:pre-wrap;"   data-id="' + row.id + '" >'+rule+'</a>';
            return html;
        },


        del: function (row_ids)
        {
            var $handle = this;
            $.dialog.confirm(__('删除的将不能恢复，请确认是否删除？'), function ()
            {
                var send_data =  {}
                send_data[$handle.$priKey] = row_ids;
                send_data.activity_id = t['activity_id'];
                send_data.action = 'rule';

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

                        window.parent.frames[1].$('#btn-refresh').click();                    }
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
        title: __("购买同一加价购活动商品消费满足金额"),
        classes: "",
        align: "center",
        visible: true,
        editable: true
    }, {
        field: "max_num",
        title: __("可换购商品件数"),
        classes: "",
        align: "center",
        visible: true,
        editable: true
    }, {
        field: "item",
        title: __("换购商品"),
        classes: "",
        align: "left",
        formatter:$handle.ruleItems

    }, ];

    $handle.init($grid, $form, 'total_id', 'Store_ActivityBuyItem', 'seller');

    $handle.$url = {

        lists:  $handle.ctl + '&met=listBarginRule&typ=json',

    };


    var $opt = {

        queryParams: {activity_id: t['activity_id'], action: 'rule'},
        toolbar:'#toolbar',
        toolbarAlign: 'right',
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

        $handle.initField(api.data.rowData || {}).initState();
    }
});