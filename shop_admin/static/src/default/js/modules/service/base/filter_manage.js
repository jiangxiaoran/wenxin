var curRow, curCol, curArrears, $grid = $("#table"), $_form = $("#manage-form"), api = frameElement.api, oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;

initPopBtns();
initField();

function initField()
{
    if (rowData.id)
    {
        $('#filter_find').val(rowData.filter_find);
        //$('#filter_replace').val(rowData.filter_replace);

        //$('#filter_find').attr("readonly", "readonly");

        //$('#filter_find').addClass('ui-input-dis');
    }
}

function initPopBtns()
{
    var btn = "add" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];
    api.button({
        id: "confirm", name: btn[0], focus: !0, callback: function ()
        {
            postData(oper, rowData.id);
            return cancleGridEdit(), $("#manage-form").trigger("validate"), !1;
        }
    }, {id: "cancel", name: btn[1]})
}

function postData(t, e)
{
    $('#manage-form').validate({
        ignore: ':hidden',
        rules: {
            //'filter_find': 'required;'
        },
        submitHandler: function (form)
        {
            var me = this;
            // 提交表单之前，hold住表单，防止重复提交
           
            $.dialog.confirm(__('修改立马生效,是否继续？'), function ()
            {
                var filter_find = $.trim($("#filter_find").val()),
                    filter_replace = $.trim($("#filter_replace").val()),
                    n = "add" == t ? __("新增模版") : __("修改模版");

                var params = {filter_find: filter_find, filter_replace: filter_replace};

                Public.ajaxPost(SYS.CONFIG.index_url + "?mdu=service&ctl=Base_FilterKeyword&typ=json&met=" + ("add" == t ? "add" : "edit"), params, function (e)
                {
                    if (200 == e.status)
                    {
                        parent.parent.Public.tips({content: n + __("成功！")});
                        callback && "function" == typeof callback && callback(e.data, t, window)
                    }
                    else
                    {
                        parent.parent.Public.tips({type: 1, content: n + __("失败！") + e.msg})
                    }

                    // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                    
                })
            },
            function ()
            {
                
            });
        },
    }).on("click", "a.submit-btn", function (e)
    {
        $(e.delegateTarget).trigger("submit");
    });
}

function cancleGridEdit()
{
    null !== curRow && null !== curCol && ($grid.jqGrid("saveCell", curRow, curCol), curRow = null, curCol = null)
}

function resetForm(t)
{
    $("#filter_find").val("");
    $("#filter_replace").val("");
}