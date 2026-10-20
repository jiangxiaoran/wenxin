$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initDom: function() {
            return this;
        },

        initEvent: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#comment_id').val(rowData.comment_id);
                $('#article_id').val(rowData.article_id);
                $('#comment_user_ip').val(rowData.comment_user_ip);
                $('#comment_time').val(rowData.comment_time);
                $('#comment_content').val(rowData.comment_content);
                $('#comment_karma').val(rowData.comment_karma);
                $('#comment_approved').val(rowData.comment_approved);
                $('#comment_agent').val(rowData.comment_agent);
                $('#comment_type').val(rowData.comment_type);
                $('#comment_parent_id').val(rowData.comment_parent_id);
                $('#user_id').val(rowData.user_id);
                $('#comment_helpful_num').val(rowData.comment_helpful_num);
                $('#comment_is_show').bootstrapSwitch('state', rowData.comment_is_show);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#comment_id').val('');
            $('#article_id').val('');
            $('#comment_user_ip').val('');
            $('#comment_time').val('');
            $('#comment_content').val('');
            $('#comment_karma').val('');
            $('#comment_approved').val('');
            $('#comment_agent').val('');
            $('#comment_type').val('');
            $('#comment_parent_id').val('');
            $('#user_id').val('');
            $('#comment_helpful_num').val('');
            $('#comment_is_show').bootstrapSwitch('state', 0);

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
        field: "comment_id",
        title: __("评论Id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "article_id",
        title: __("文章id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_user_ip",
        title: __("评论者的IP地址"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_time",
        title: __("评论的日期和时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_content",
        title: __("评论内容"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_karma",
        title: __("评论的karma值"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_approved",
        title: __("评论许可（0，1，或'spam'）"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_agent",
        title: __("评论代理（浏览器，操作系统等）"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_type",
        title: __("有意义的评论类型（pingback|trackback），常规评论类型时为空"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_parent_id",
        title: "",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_id",
        title: __("评论者登录后的用户编号（未登录则为0）"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_helpful_num",
        title: __("有帮助数"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "comment_is_show",
        title: __("是否显示"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("显示"),
                "0": __("不显示")
            };
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'comment_id', 'Article_Comment', 'cms');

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