$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
       
        operFormatter : function (val, row, index)
        {
           
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href = "javascript:;" class="btn-editone" title="' + __('修改') + '" data-w="700">' + __('修改') + '</a><a href = "javascript:;" class="btn-delone" title="' + __('删除') + '">' + __('删除') + '</a><a href = "javascript:;" class="btn-setone" title="' + __('设置') + '">' + __('设置') + '</a></div>';

            return html_con;
        },

        initGridEvent: function() {

              var $grid = this.$grid;
              
              var $handle = this;
                
                $grid.on('click', '.operating .btn-editone', function(e) {
            
                    e.preventDefault();
                    var i = $(this).parent().data('id');
                    $handle.operate('edit', i, e);
                });

                $grid.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
                    e.preventDefault();
                    var i = $(this).parent().data('id');
                    $handle.del(i + '',e);
                });


                $grid.on('click', '.operating .btn-setone', function(e) {
                    e.preventDefault();
                  //
                    var id = $(this).parent().data('id');
              
                    $handle.operate('operate', id);
              
                });
              
              return this;
        },



        operate: function (oper, row_id, e)  {
       
            var url = this.$url.manage


            if (oper == 'add')
            {
                var title = __('新增');


                var data = {oper: oper, callback: this.callback.bind(this)};

                url = url + '&action=add';

                $handle.$w = 600;
                $handle.$h = 600;

            }
            else if (oper == 'operate')
            {

                url = this.$url.operate;
                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                var url =  url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey] + '&action=operate&temp_type=' + data['rowData'].temp_type;

                var title = data['rowData'].temp_type == 1?__('修改分类'):__('修改商品');

                $handle.$w = $(window).width() * 0.9;
                $handle.$h = $(window).height() * 0.9;

            }
            else
            {
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey] + '&action=edit&temp_type=' + data['rowData'].temp_type;

                $handle.$w = 600;
                $handle.$h = 600;

            }

            var w =$handle.$w;
            var h = $handle.$h;
            data.dialogData = $handle.$dialogData;

            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: w,
                height: h,
                max: true,
                min: false,
                cache: false,
                lock: true
            });
        },
        initField: function(rowData) {
            if (rowData.id) {
                console.log(rowData);
                $('#category_id').val(rowData.category_id);
                $('#category_ids_recommend').val(rowData.category_ids_recommend);
                $('#brand_ids_recommend').val(rowData.brand_ids_recommend);
                $('#category_nav_adv').val(JSON.stringify(rowData.category_nav_adv));
                $('#category_alias').val(rowData.category_alias);
                $('#category_name').val(rowData.category_name);
                $('#category_image').val(rowData.category_image);
                $('#category_image').siblings('img').prop('src', rowData.category_image);
                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                $('#category_order').val(rowData.category_order);


                $("input[name='temp_type'][value='" + rowData.temp_type + "']").click();
                $("input[name='temp_type']").attr("disabled", "disabled");


                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                
                $('#category_image_1').val(rowData.category_nav_adv[0].img);
                $('#category_image_1').siblings('img').prop('src', rowData.category_nav_adv[0].img);
                $('#category_image_1_url').val(rowData.category_nav_adv[0].url);
                
                $('#category_image_2').val(rowData.category_nav_adv[1].img);
                $('#category_image_2').siblings('img').prop('src', rowData.category_nav_adv[1].img);
                $('#category_image_2_url').val(rowData.category_nav_adv[1].url);
                
                $('#category_image_3').val(rowData.category_nav_adv[2].img);
                $('#category_image_3').siblings('img').prop('src', rowData.category_nav_adv[2].img);
                $('#category_image_3_url').val(rowData.category_nav_adv[2].url);
                //$('#category_image_1_url').siblings('img').prop('src', rowData.category_image);


                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#category_id').val('');
            $('#category_ids_recommend').val('');
            $('#brand_ids_recommend').val('');
            $('#category_nav_adv').val('');
            $('#category_alias').val('');
            $('#category_name').val('');
            
            $('#category_order').val(50);


            this.initState();

            return this;
        }

    });
    var $col_model = [
    
        {
            field: 'category_name',
            title:__('分类名称'),
            align: 'left',
            visible:true,
         
        },
        {
            field: 'category_alias',
            title:__('分类别名'),
            align: 'center',
            visible:true,
            
        },
        {
            field: 'temp_type',
            title: __('模板'),
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
            var r = ['', __('分类模板'),__('商品模板')];
            return r[val];
        }
        },
        {
            field: 'category_image',
            title: __('分类图片'),
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("是"),
                    "0": __("否")
                };
                return r[val];
            }
        },
        {
            field: 'category_order',
            title: __('排序'),
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("是"),
                    "0": __("否")
                };
                return r[val];
            }
        },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            width: 150,
            visible:true,
            formatter: $handle.operFormatter

        }];

        $handle.init($grid, $form, 'category_id', 'Base_ProductCategoryNav', '');

        var $opt = {
            sortName:'category_order',//指定默认排序的列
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
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();
    }

});