$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter : function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        }
    });
    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,      
    }, {
        field: "user_id",
        title: __("用户Id"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "user_account",
        title: __("用户名"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "add_time",
        title: __("添加时间"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        width:120,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'id', 'Store_CustomService', 'seller');

    var $opt = {
        toolbar:'#toolbar',
        toolbarAlign:'right'
    };
    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }
    //manage
    if (frameElement && frameElement.api) {
        var api = frameElement.api;
        $handle.initPopBtns(api, {fields: {}});
        $handle.initField(api.data.rowData || {}).initState();
    }
});