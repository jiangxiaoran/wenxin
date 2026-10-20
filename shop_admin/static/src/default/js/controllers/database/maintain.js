$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter : function (val, row, index)
        {
            var html_con = '<div class="operating" data-id="' + row.id + '"><span class="ui-icon ui-icon-pencil" title="优化"></span><span class="ui-icon ui-icon-trash" title="整理"></span><span class="ui-icon ui-icon-trash" title="备份"></span></div>';
            return html_con;
        },

        //
        optimize: function (oper)
        {
            var ids = $handle.getIdSelections();
            var table_rows = {'table_name_row': ids};

            Public.ajaxPost($handle.ctl + '&met=optimize&typ=json&oper=' + oper, table_rows, function (data)
            {
                if (data.status == 200)
                {
                    parent.Public.tips({content: __('操作成功！')});
                }
                else
                {
                    parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                }
            });
        },
        initEvent: function() {
            //备份
            $('#btn-backup').on('click', function(e){
                e.preventDefault();

                $handle.optimize('backup');
            });

            //修复
            $('#btn-repair').on('click', function (e)
            {
                e.preventDefault();
                $handle.optimize('repair');
            });

            //优化
            $('#btn-optimize').on('click', function (e)
            {
                e.preventDefault();
                $handle.optimize('optimize');
            });

            //优化
            $('#btn-refresh').on('click', function (e)
            {
                e.preventDefault();
                $handle.refreshGrid({});
            });


            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#Name').val(rowData.Name);
                $('#Engine').val(rowData.Engine);
                $('#Collation').val(rowData.Collation);
                $('#Collation').val(rowData.Collation);
                $('#Rows').val(rowData.Rows);
                $('#Data_length').val(rowData.Data_length);
                $('#Comment').val(rowData.Comment);
                $('#app_id').val(rowData.app_id);
                $('#licence_admin').val(rowData.licence_admin);
                $('#licence_time').val(rowData.licence_time);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            }

            return this;
        },

        resetForm: function(t) {
            $('#Name').val('');
            $('#Engine').val('');
            $('#Collation').val('');
            $('#Collation').val('');
            $('#Rows').val('');
            $('#Data_length').val('');
            $('#Comment').val('');
            $('#app_id').val('');
            $('#licence_admin').val('');
            $('#licence_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
          checkbox: true,
          class:'',
          width:60,      
      },{
        field: "Name",
        title: __("表名"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },  {
        field: "Rows",
        title: __("记录数"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "Data_length",
        title: __("大小"),
        classes: "",
        width:200,
        align: "center",
    }, {
        field: "Comment",
        title: __("备注"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter:function( val,row,index ){
            return  '<div class="ellipsis">' + val + '</div>'
        }
    }];

    var $opt = {
        toolbar: '#toolbar',
        toolbarAlign: 'right'
     };

    $handle.init($grid, $form, 'Name', 'Database_Maintain', '');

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