$(function() {
    var $grid = $("#grid_full_rule");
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

            $grid.on("click",".full-items-chosebox",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('管理活动商品');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=fullItemManage&action=item&activity_id=' + t['activity_id'] + '&total_id=' + id;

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

        FullItems : function (val, row, index)
        {
            var item = '';

            if(val && val.length)
            {
                for(var i in val)
                {
                    item  += '<p>';
                    item  += val[i].product_item_name;
                    item  += '</p>';
                }
            }
            else
            {
                item = __('请选择商品');
            }


            var html = '<a class="full-items-chosebox" href="javascript:void(0)" style="word-wrap:break-word;white-space:pre-wrap;"   data-id="' + row.id + '" >'+item+'</a>';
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

        initField: function(rowData) {
            if (rowData.id) {
                $('#activity_id').val(rowData.activity_id);
                $('#store_id').val(rowData.store_id);
                $('#user_id').val(rowData.user_id);
                $('#activity_name').val(rowData.activity_name);
                $('#activity_title').val(rowData.activity_title);
                $('#activity_remark').val(rowData.activity_remark);
                $('#activity_combo_id').val(rowData.activity_combo_id);
                $('#activity_type_id').val(rowData.activity_type_id);
                $('#activity_starttime').val(rowData.activity_starttime);
                $('#activity_endtime').val(rowData.activity_endtime);
                $("input[name='activity_state'][value='" + rowData.activity_state + "']").click();
                $('#activity_rule').val(JSON.stringify(rowData.activity_rule));
                $("input[name='activity_type'][value='" + rowData.activity_type + "']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#activity_id').val('');
            $('#store_id').val('');
            $('#user_id').val('');
            $('#activity_name').val('');
            $('#activity_title').val('');
            $('#activity_remark').val('');
            $('#activity_combo_id').val('');
            $('#activity_type_id').val('');
            $('#activity_starttime').val('');
            $('#activity_endtime').val('');
            $("input[name='activity_state'][value='1']").click();
            $('#activity_rule').val('');
            $("input[name='activity_type'][value='0']").click();

            this.initState();

            return this;
        }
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
        field: "item",
        title: __("满即送商品"),
        classes: "",
        align: "left",
        formatter:$handle.FullItems

    }];

    $handle.init($grid, $form, 'total_id', 'Store_ActivityBuyItem', 'seller');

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

        $handle.initField(api.data.rowData || {}).initState();
    }
});