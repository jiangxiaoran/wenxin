$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter: function(val, row, index) {
            var cls = '';

            if( row.spec_buildin == 1)
            {
                cls = 'disabled';
            }
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '" data-w="520" data-h="280">' + __('编辑') + '</a><a href="javascript:;" class="btn-delone '+ cls +'" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>' ;

            return html_con;
        },
        specShowFormatter: function(val, row, index) {
            var r = {
                    "image": __("图片"),
                    "text": __("文字")
                };
                return r[val];
        },
        specBuildinFormatter: function(val, row, index) {
            var text = val == 1 ? __('&nbsp;是&nbsp;') : __('&nbsp;否&nbsp;');
            var cls = val == 0 ? 'label-default' : 'label-success';
            return '<span class="label ' + cls + '" data-id="' + row.id + '">' + text + '</span>';
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#spec_id').val(rowData.spec_id);
                $('#spec_name').val(rowData.spec_name);
                $('#spec_remark').val(rowData.spec_remark);
                $('#spec_format').val(rowData.spec_format);
                $("input[name='spec_format'][value='" + rowData.spec_format + "']").click();
                $('#spec_order').val(rowData.spec_order);
                $('#spec_buildin').val(rowData.spec_buildin);

              
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#spec_id').val('');
            $('#spec_name').val('');
            $('#spec_remark').val('');
            $('#spec_format').val('');
            $('#spec_order').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [
        {
            checkbox: true,
            class:'',
            width:60,
        },
        {
            field: "spec_name",
            title: __("规格名称"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "spec_format",
            title: __("展示方式"),
            align: 'center',
            ortable:false,
            order:'asc',
            visible:true,
            formatter: handle.specShowFormatter
        },
        {
            field: "spec_order",
            title: __("规格排序"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "spec_buildin",
            title: __("系统内置"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            formatter: handle.specBuildinFormatter
        },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operFormatter,//按钮
            width: 150,
            sortable:false,
            order:'asc',
            visible:true
        }

    ];

    $handle.init($grid, $form, 'spec_id', 'Base_ProductSpec', '');

    var $opt = {
        sortName:'spec_order',//指定默认排序的列
        sortOrder:"asc",//指定默认排序方式
    };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {
                'spec_name':'required;'
            },
        });

        $handle.initField(api.data.rowData || {}).initState();
    }


});
