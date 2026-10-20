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

          e.on('click', '.operating .btn-editone', function(e) {
              e.preventDefault();
              var i = $(this).parent().data('id');
              t.operate('edit', i, e);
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
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-w="500" data-h="300" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;" class="btn-delone" title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;

            return html_con;
        },
        initDom:function(){
            $("#tag_category_datetime_start").datetimepicker();
            $("#tag_category_datetime_end").datetimepicker();
            return this;
        },
        initField: function(rowData) {
            if (rowData.id)
            {
    
                $('#tag_category_id').val(rowData.tag_category_id);
                $('#tag_category_name').val(rowData.tag_category_name);
                $('#tag_category_order').val(rowData.tag_category_order);
                $('#tag_category_album').val(rowData.tag_category_album);
                $('#tag_category_album').siblings('img').prop('src', rowData.tag_category_album);
                

                this.initState();
            } else {
                this.resetForm();
            }
            return this;
        },
        resetForm: function(t)
        {
            $('#tag_category_id').val('');
            $('#tag_category_name').val('');
            $('#tag_category_order').val('');
            $('#tag_category_album').val('');
           
          this.initState();
          return this;
        },
    });
    var $col_model = [
        {
            field: 'tag_category_id',
            title: __('标签分类编号'),
            align: 'left',
            visible:true
        },{
            field: 'tag_category_name',
            title: __('标签分类名称'),
            align: 'center',
            visible:true
        },{
            field: 'tag_category_album',
            title: __('标签分类相册'),
            align: 'center',
            visible:true,
            formatter: $handle.imageFormatter
        },{
            field: 'tag_category_enable',
            title: __('是否启用'),
            align: 'center',
            visible:true,
            formatter: $handle.statusFormatter
        },{
            field: 'tag_category_order',
            title: __('标签分类排序'),
            align: 'center',
            visible:true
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

    $handle.init($grid, $form, 'tag_category_id', 'Moments_TagCategory', '');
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