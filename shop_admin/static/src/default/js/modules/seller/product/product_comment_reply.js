var returnData = {};
jQuery(document).ready(function ($)
{
    returnData.comment_id = $('#comment_id').val();
    returnData.comment_reply_id = $('#comment_reply_id').val();

    $("#comment_reply_content").bind('input propertychange', function ()
    {
        returnData.comment_reply_content = $(this).val();
    });
});
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var $handle = $.extend(handle, {
        $w :$(window).width() * 0.8,
        $h :$(window).height() * 0.8,
        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#comment_reply_id').val(rowData.comment_reply_id);
                $('#comment_id').val(rowData.comment_id);
                $('#user_id').val(rowData.user_id);
                $('#user_name').val(rowData.user_name);
                $('#user_id_to').val(rowData.user_id_to);
                $('#user_name_to').val(rowData.user_name_to);
                $('#comment_reply_content').val(rowData.comment_reply_content);
                $('#comment_reply_time').val(rowData.comment_reply_time);
                $('#comment_reply_enable').val(rowData.comment_reply_enable);
                $('#comment_reply_isadmin').val(rowData.comment_reply_isadmin);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
                $('#comment_id').val(t['comment_id']);
            }

            return this;
        },

        resetForm: function() {
            $('#comment_reply_id').val('');
            $('#user_id').val('');
            $('#user_name').val('');
            $('#user_id_to').val('');
            $('#user_name_to').val('');
            $('#comment_reply_content').val('');
            $('#comment_reply_time').val('');
            $('#comment_reply_enable').val('');
            $('#comment_reply_isadmin').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "user_name",
        title: __("买家评论者姓名"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_name_to",
        title: __("回复用户名称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_reply_content",
        title: __("评论回复内容"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_reply_time",
        title: __("评论回复时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_reply_enable",
        title: __("允许显示"),
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.statusFormatter
    }, {
        field: "comment_reply_isadmin",
        title: __("管理员评价"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function (val) {
            var t = {
                '0': __('否'),
                '1': __('是'),
            }
            return t[val];
        }
    }];

    $handle.init($grid, $form, 'comment_reply_id', 'Product_CommentReply', 'seller');
    $handle.$url.lists =  $handle.ctl + '&met=listCommentReply&comment_id='+ t['comment_id']+'&typ=json';
    $handle.$url.manage =  $handle.ctl + '&met=manage&comment_id='+ t['comment_id']+'&typ=e';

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