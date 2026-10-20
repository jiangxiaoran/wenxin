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
                $('#story_id').val(rowData.story_id);
                $('#user_id').val(rowData.user_id);
                $('#story_title').val(rowData.story_title);
                $('#story_content').val(rowData.story_content);
                $('#story_file').val(rowData.story_file);
                $("input[name='story_type'][value='" + rowData.story_type + "']").click();
                $('#story_src_id').val(rowData.story_src_id);
                $('#story_time').val(rowData.story_time);
                $("input[name='story_status'][value='" + rowData.story_status + "']").click();
                $('#story_enable').bootstrapSwitch('state', rowData.story_enable);
                $("input[name='story_privacy'][value='" + rowData.story_privacy + "']").click();
                $('#story_comment_count').val(rowData.story_comment_count);
                $('#story_forward_count').val(rowData.story_forward_count);
                $('#story_like_count').val(rowData.story_like_count);
                $('#story_collection_count').val(rowData.story_collection_count);
                $('#story_forward').bootstrapSwitch('state', rowData.story_forward);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#story_id').val('');
            $('#user_id').val('');
            $('#story_title').val('');
            $('#story_content').val('');
            $('#story_file').val('');
            $("input[name='story_type'][value='1']").click();
            $('#story_src_id').val('');
            $('#story_time').val('');
            $("input[name='story_status'][value='0']").click();
            $('#story_enable').bootstrapSwitch('state', 1);
            $("input[name='story_privacy'][value='0']").click();
            $('#story_comment_count').val('');
            $('#story_forward_count').val('');
            $('#story_like_count').val('');
            $('#story_collection_count').val('');
            $('#story_forward').bootstrapSwitch('state', 1);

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
        field: "story_id",
        title: "ID",
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_id",
        title: __("会员ID"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "story_title",
        title: __("标题"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "story_content",
        title: __("内容"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "story_file",
        title: __("图片"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "story_type",
        title: __("类型"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("文字"),
                "2": __("图片"),
                "3": __("音乐"),
                "4": __("视频"),
                "5": __("商品")
            };
            return r[val];
        }
    }, {
        field: "story_src_id",
        title: __("转发源"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "story_time",
        title: __("添加时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "story_status",
        title: __("状态"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [];
            return r[val];
        }
    }, {
        field: "story_enable",
        title: __("是否删除"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("删除"),
                __("有效")
            ];
            return r[val];
        }
    }, {
        field: "story_privacy",
        title: __("隐私可见度"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("所有人可见"),
                __("好友可见"),
                __("仅自己可见")
            ];
            return r[val];
        }
    }, {
        field: "story_comment_count",
        title: __("评论数"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "story_forward_count",
        title: __("转发数"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "story_like_count",
        title: __("点赞数"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "story_collection_count",
        title: __("帖子收藏数"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "story_forward",
        title: __("是否可以转发"),
        classes: "",
        align: "center",
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("不可以"),
                __("可以")
            ];
            return r[val];
        }
    }];

    $handle.init($grid, $form, 'story_id', 'Story_Base', 'sns');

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