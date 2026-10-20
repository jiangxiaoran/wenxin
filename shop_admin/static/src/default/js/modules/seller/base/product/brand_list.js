$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        $w : 700,
        $h : 500,

        initDom: function() {
            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#brand_id').val(rowData.brand_id);
                $('#brand_name').val(rowData.brand_name);
                $('#brand_name_pinyin').val(rowData.brand_name_pinyin);
                $('#brand_initial').val(rowData.brand_initial);
                $('#brand_desc').val(rowData.brand_desc);
                $('#category_id').val(rowData.category_id);
                $("input[name='brand_show_type'][value='" + rowData.brand_show_type + "']").click();
                $('#brand_image').val(rowData.brand_image);
                $('#brand_image').siblings('img').prop('src', rowData.brand_image);
                $("input[name='brand_recommend'][value='" + rowData.brand_recommend + "']").click();
                $("input[name='brand_enable'][value='" + rowData.brand_enable + "']").click();
                $('#store_id').val(rowData.store_id);
                $("input[name='brand_apply'][value='" + rowData.brand_apply + "']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#brand_id').val('');
            $('#brand_name').val('');
            $('#brand_name_pinyin').val('');
            $('#brand_initial').val('');
            $('#brand_desc').val('');
            $('#category_id').val('');
            $("input[name='brand_show_type'][value='1']").click();
            $('#brand_image').val('');
            $("input[name='brand_recommend'][value='0']").click();
            $("input[name='brand_enable'][value='1']").click();
            $('#store_id').val('');
            $("input[name='brand_apply'][value='1']").click();

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,      
    }, {
        field: "brand_id",
        title: __("品牌编号"),
        classes: "",
        align: "center",
        visible: true,
    }, {
        field: "brand_name",
        title: __("品牌名称"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "brand_desc",
        title: __("品牌描述"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "category_name",
        title: __("所属分类"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "brand_show_type",
        title: __("展示方式"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("图片"),
                "2": __("文字")
            };
            return r[val];
        }
    }, {
        field: "brand_image",
        title: __("品牌LOGO"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: $handle.imageFormatter
    }, {
        field: "brand_recommend",
        title: __("是否推荐"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: function(val, row, index) {
            var r = {
                "1": __("是"),
                "0": __("否")
            };
            return r[val];
        }
    }, {
        field: "brand_enable",
        title: __("是否启用"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: $handle.statusFormatter,
    }, {
        field: "brand_apply",
        title: __("品牌申请"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: function(val, row, index) {
            var r = [
                __("申请中"),
                __("通过")
            ];
            return r[val];
        }
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'brand_id', 'Base_ProductBrand', 'seller');

    var $opt = {
        toolbar:'#toolbar',
        toolbarAlign:'right',
    };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            rules: {
                brand_name: "required",
                brand_desc: "required",
                brand_image:"required"
            },
            messages: {
                brand_name: __("请输入品牌名称"),
                brand_desc: __("请输入品牌描述"),
                brand_image:__('请选择品牌图片')
            }
        });

        $handle.initField(api.data.rowData || {}).initState();



        function initCombo()
        {
            if ($('#category_id').length > 0)
            {

                var opts = {
                    url: SYS.CONFIG.index_url + '?mdu=seller&ctl=Base_ProductCategory&met=tree&typ=json',
                    width : $('.col-8').width(),
                    selectOnlyLeaf : false,
                    //inputWidth : (SYSTEM.enableStorage ? 145 : 208),
                    inputWidth :  $('.col-8').width(),
                    //defaultSelectValue : '-1',
                    defaultSelectValue : api.data.rowData && api.data.rowData.category_id ?  api.data.rowData.category_id : '',
                    showRoot : true
                }


                var typeCategoryTree = Public.categoryTree($('#category_id'), opts, 'product_category');
            }
        }

        setTimeout(initCombo, 200);
    }


});