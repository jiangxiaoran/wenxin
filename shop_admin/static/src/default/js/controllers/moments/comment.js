
$(function() {
    var $grid = $('#table');
    var $form = $('#manage-form');
    var $handle = $.extend(handle, {
            initGridEvent: function() {

        var e = this.$grid,
            t = this;


        e.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
            e.preventDefault();
            var i = $(this).parent().data('id');
            t.del(i + '',e);
        });

        return this;
    },
        del: function(e) {
        var t = this;
        $.dialog.confirm(__('删除后不可恢复，确认要删除吗？'), function() {
            var i = {};
            //console.log(  t.$priKey );
            //console.log(e);
            i[t.$priKey] = e, Public.ajaxPost(t.$url.remove, i, function(i) {
                //console.log(e);
                if (i && 200 == i.status) {
                    var n = i.data[t.$priKey] || [];

                    e.toString().split(',').length === n.length ? parent.Public.tips({
                        content: sprintf(__('success'), n.length)
                    }) : parent.Public.tips({
                        type: 2,
                        content: i.data.msg
                    });

                    t.$grid.bootstrapTable("remove",{field:t.$priKey,values:n})
                    window.location.reload();

                } else parent.Public.tips({
                    type: 1,
                    content: __('failure') + i.msg
                });
            });
        });
    },
        operFormatter: function( val, row, index ){
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-delone" title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;

            return html_con;
        },
        initDom:function(){
            $("#comment_time_start").datetimepicker();
            $("#comment_time_end").datetimepicker();
            return this;
        },
        initField: function(rowData) {
            if (rowData.id)
            {
                $('#comment_id').val(rowData.comment_id);
                $('#comment_content').val(rowData.comment_content);
               
                this.initState();
            } else {
                this.resetForm();
            }
            return this;
        },
        resetForm: function(t)
        {
            $('#comment_id').val('');
            $('#comment_content').val('');
            this.initState();
            return this;
        },
    });
    var $col_model = [
        {
            field: 'comment_id',
            title: __('评论编号'),
            align: 'left',
            visible:true
        },{
            field: 'comment_content',
            title: __('评论内容'),
            align: 'center',
            visible:true
        },{
            field: 'comment_time',
            title: __('评论时间'),
            align: 'center',
            visible:true
        },{
            field: 'user_nickname',
            title: __('评论人'),
            align: 'center',
            visible:true
        },{
            field: 'comment_state',
            title: __('评论状态'),
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
              var r = {
                  "0": __("正常"),
                  "1": __("屏蔽"),
              };
              return r[val];
            }
        },{
          field: 'operate',
          title: __('操作'),
          align: 'center',
          formatter:$handle.operFormatter,//按钮
          width: 100,
          sortable:false,
          order:'asc',
          visible:true
        }];

    $handle.init($grid, $form, 'comment_id', 'Moments_Comment', '');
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