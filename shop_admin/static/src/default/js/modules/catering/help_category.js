 $(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initField: function(rowData, oper) {
            if (rowData.id) {

                if (oper=='edit')
                {
                    $('#category_id').val(rowData.category_id);
                    $('#category_name').val(rowData.category_name);
                    $('#category_parent_id').val(rowData.category_parent_id);
                    $('#category_image_url').val(rowData.category_image_url);
                }
                else
                {
                    $('#category_parent_id').val(rowData.category_id);
                }

                $('#category_parent_id').attr("readonly", "readonly");
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#category_id').val('');
            $('#category_name').val('');
            $('#category_parent_id').val('');
            $('#category_image_url').val('');
            $('#category_desc').val('');
            this.initState();

            return this;
        }
        
    });
    var $col_model = [{
          checkbox: true,
          class:'',
          width:60,      
        },
        {
            field: 'category_name',
            title:'分类名称',
            align: 'center',
            visible:true,
        },
        {
            field: 'operate',
            title:'操作',
            align: 'center',
            visible:true,
            width: 150,
            formatter: $handle.operFormatter

        }];

     $handle.init($grid, $form, 'category_id', 'Help_Category', 'catering');

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, {}).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}, api.data.oper).initState();
    }

  

});