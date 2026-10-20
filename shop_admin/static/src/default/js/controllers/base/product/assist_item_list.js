var curRow, curCol, curArrears, $grid = $("#grid"), $_form = $("#manage-form"), $api = frameElement.api, oper = $api.data.oper, rowData = $api.data.rowData || {}, callback = $api.data.callback;

    var type_id =  Public.urlParam().type_id;
   
    initPopBtns();
    initField();

    function initField()
    {
        if (rowData.id)
        {
            $('#assist_name').val(rowData.assist_name);
            $('#type_id').val(rowData.type_id);
            $('#assist_item').val(rowData.assist_item);
            $('#assist_is_search').val(rowData.assist_is_search);
            $('#assist_format').val(rowData.assist_format);
            $('#assist_order').val(rowData.assist_order);
            $('#assist_id').val(rowData.assist_id);
           
            //$('#keyword_find').attr("readonly", "readonly");
            //$('#keyword_find').addClass('ui-input-dis');
        }
    }

    function initPopBtns()
    {
        var btn = "add" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];
        $api.button({
            id: "confirm", name: btn[0], focus: !0, callback: function ()
            {
                postData(oper, rowData.id);
                return $_form.trigger("submit"), !1;
            }
        }, {id: "cancel", name: btn[1]})
    }

    function postData(oper, id)
    {
        $_form.validate({
            ignore: ':hidden',

            submitHandler: function (form)
            {
                var me = this;


                $.dialog.confirm(__("修改立马生效,是否继续？"), function ()
                    {
                        $('#grid').jqGrid('saveCell', curRow, curCol);

                        // var por = $('#grid').jqGrid('getRowData');
                        // var assist_item_rows = {};
                        // var assist_item_name_row = [];
                        // $.each(por,function(name, value){
                        //     var array = {};
                        //     array['assist_item_order'] = value.assist_item_order;
                        //     array['assist_item_name'] = value.assist_item_name;
                        //     array['assist_item_id']  = $(value.operate).data('id');
                        //     assist_item_rows[name] = array;
                        //     assist_item_name_row.push(value.assist_item_name);
                        // });

                         var params = {
                             type_id: type_id,
                             assist_name: $("#assist_name").val(),
                             assist_format: $("#assist_format").val(),
                             assist_order: $("#assist_order").val(),
                             assist_item: $('#assist_item').val(),
                             assist_id:$('#assist_id').val(),
                             
                         };
                        
                        var n = "add" == oper ? __("新增模版") : __("修改模版");

                        Public.ajaxPost(SYS.CONFIG.index_url + "?ctl=Base_ProductAssist&typ=json&met=" + ("add" == oper ? "save" : "edit"), params, function (resp)
                        {
                            if (200 == resp.status)
                            {
                                resp.data['id'] = resp.data['assist_id'];
                                parent.parent.Public.tips({content: n + __("成功！")});

                                oper = 'edit' == oper ? 'edit' : '';
                                callback && "function" == typeof callback && callback(resp.data, oper, window,window)
                            }
                            else
                            {
                                parent.parent.Public.tips({type: 1, content: n + __("失败！") + resp.msg})
                            }

                            // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单

                        })
                    },
                    function ()
                    {

                    });
            },
        });
    }


    function resetForm(data)
    {
        $("#grid").trigger("reloadGrid");

        $('#assist_id').val('');
        $('#assist_name').val('');
        $('#assist_item').val('');
        $('#assist_is_search').val('');
        $('#assist_order').val('');
    }

    //item 操作