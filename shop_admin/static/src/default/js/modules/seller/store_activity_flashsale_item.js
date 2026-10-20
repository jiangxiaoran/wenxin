$(function() {
    var $grid = $("#grid_lottery_item");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var $handle = $.extend(handle, {



        operFormatter : function (val, row, index){
            var html_con = '<div class="operating" data-id="' + row.index + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>';
            return html_con;
        },
    });

    var $col_model = [ ];

    $handle.init($grid, $form, 'index', 'Store_ActivityBase', 'seller');

    $handle.$url = {
      add   : $handle.ctl + "&met=add&typ=json&activity_id=" + t["activity_id"],
 };

    var $opt = {};

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {}
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});