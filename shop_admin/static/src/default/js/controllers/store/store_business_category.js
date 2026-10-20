$(function() {

    var get = Public.urlParam()

    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        //修改、新增
        operFormatter: function(val, row, index) {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>';

            return html_con;
        },
        initField: function(rowData) {

            //商品类别
            var opts = {
                url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=tree&typ=json',
                width : 300,
                selectOnlyLeaf : false,
                //inputWidth : (SYSTEM.enableStorage ? 145 : 208),
                inputWidth :  300,
                //defaultSelectValue : rowData.category_id,
                //defaultSelectValue : rowData.categoryId || '',
                showRoot : true
            }

            if (rowData.id) {
                $('#store_business_category_id').val(rowData.store_business_category_id);
                $('#store_id').val(rowData.store_id);
                $('#category_id').val(rowData.category_id);
                $('#store_business_category_commission_rate').val(rowData.store_business_category_commission_rate);
                // $('#store_business_category_enable').val(rowData.store_business_category_enable);
                $("input[name='store_business_category_enable'][value='" + rowData.store_business_category_enable + "']").click();
                opts['defaultSelectValue'] = rowData.category_id;

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            if ($('#category_id').length > 0)
            {
                var defaultPage = Public.getDefaultPage();
                defaultPage.SYSTEM = defaultPage.SYSTEM || {};

                var categoryTree = Public.categoryTree($('#category_id'), opts, 'product_category');
            }

            return this;
        }
    });

     var $col_model = [
    {
        checkbox: true,
        class:'',
        width:60,
    },{
        field: 'category_name',
        title: __('经营类目'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true
    }, {
        field: 'store_business_category_commission_rate',
        title: __('佣金比率'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:false
    },
    {
        field: "store_business_category_enable",
        title: __("是否启用"),
        align: "center",
        sortable:false,
        order:'asc',
        visible:true,
        formatter:$handle.statusFormatter
    },{
        field: "store_business_category_state_id",
        title: __("审核状态"),
        align: "center",
        sortable:false,
        order:'asc',
        visible:true,
        formatter:function( val,row,index ){
            var r = {
                '1010':__('待审核'),
                '1020':__('审核通过'),
                '1030':__('审核失败')
            }

            return r[val];
        }
    },{
        field: 'operate',
        title: __('操作'),
        align: 'center',
        formatter:$handle.operFormatter,//按钮
        width: 120,
        sortable:false,
        order:'asc',
        visible:true
    }
    ];


    $handle.init($grid, $form, 'store_business_category_id', 'Store_BusinessCategory', '');




    if ($grid.length > 0) {
        //
        var $opt = {

        };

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
