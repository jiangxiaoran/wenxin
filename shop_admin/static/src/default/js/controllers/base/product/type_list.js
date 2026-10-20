$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        bind:function( o,t,i){
             if ( 'spec' == o ) {
                var title = __('绑定规格');
                var data = {
                    oper: o,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback:  function(){
                        location.reload();
                    }
                };
                var content = 'url:' + SYS.CONFIG.index_url + '?ctl=Base_ProductSpec&met=category&typ=e&type_id=' + t;
            } 
            else if ( 'brand' == o ){
                var title = __('绑定品牌');
                var data = {
                    oper: o,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback:  function(){
                        location.reload();
                    }
                };
                var content = 'url:' + SYS.CONFIG.index_url + '?ctl=Base_ProductType&met=bindBrandList&typ=e&type_id=' + t;
            }
            else if( 'assist' == o ){
                var title = __('添加属性');
                var data = {
                    oper: "add",
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback
                };
                var content = 'url:' + SYS.CONFIG.index_url + '?ctl=Base_ProductAssist&met=manage&typ=e&type_id=' + t;
            }
            else if( 'assist_lists' == o ){
                var title = __('属性列表');
                var data = {
                    oper: o,
                    rowId: t,
                    rowData: this.getRowData(t),
                    callback: this.callback
                };
                var content = 'url:' + SYS.CONFIG.index_url + '?ctl=Base_ProductAssist&met=index&typ=e&type_id=' + t;
            }

            var a = 1000,
                s = 700;
           
            data.dialogData = this.$dialogData, $(i.target).data('title') && (title = $(i.target).data('title')), $(i.target).data('w') && (a = $(i.target).data('w')), $(i.target).data('h') && (s = $(i.target).data('h')),$.dialog({
                title: title,
                content: content,
                data: data,
                width: a,
                height: s,
                max: !0,
                min: !1,
                cache: !1,
                lock: !0
            });
        },
        operFormatter: function(val, row, index) {

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-w="500" data-h="300" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a><a href="javascript:;" class="btn-bind-spec" data-toggle="tooltip" title=' + __('绑定规格') + ' data-original-title=' + __('绑定规格') + '>绑定规格</a><a href="javascript:;" class="btn-bind-brand" data-toggle="tooltip" title=' + __('绑定品牌') + ' data-original-title=' + __('绑定品牌') + '>' + __('绑定品牌') + '</a><a href="javascript:;" class="btn-bind-assist" data-w="500" data-h="400" data-toggle="tooltip" title=' + __('绑定属性') + ' data-original-title=' + __('绑定属性') + '>' + __('绑定属性') + '</a><a href="javascript:;" class="btn-assist-lists" data-toggle="tooltip" title=' + __('属性列表') + ' data-original-title=' + __('属性列表') + '>' + __('属性列表') + '</a></div>' ;

            return html_con;
        },
        specShowFormatter: function(val, row, index) {
            return val;
        },
        specBuildinFormatter: function(val, row, index) {
            var text = val == 1 ? __('&nbsp;是&nbsp;') : __('&nbsp;否&nbsp;');
            var cls = val == 0 ? 'btn-default' : 'btn-success';
            return '<button type="button" class="btn ' + cls + '" ata-id="' + row.id + '">' + text + '</button>';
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
                $('#type_category_id').val(rowData.type_category_id);
                $('#type_category_id').selectpicker('val',rowData.type_category_id);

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
        },
        initGridEvent:function(){
            var e = this.$grid,
                t = this;

            e.on('click', '.operating .btn-addone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.operate('add', i, e);
            });


            e.on('click', '.operating .btn-editone', function(e) {
            
                e.preventDefault();
                var i = $(this).parent().data('id');
                
                var test = t.getRowData(i);
                console.log( test );
                t.operate('edit', i, e);
            });

            e.on('click', '.operating .btn-delone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                t.del(i,e);
            });

    
            //绑定规格
            e.on('click','.operating .btn-bind-spec',function( e ){
                e.preventDefault();
                var id = $(this).parent().data('id');
                t.bind('spec',id,e);
            })

            //绑定品牌
            e.on('click','.operating .btn-bind-brand',function( e ){
                e.preventDefault();
                var id = $(this).parent().data('id');

                t.bind('brand',id,e);
            })

            //添加属性
            e.on('click','.operating .btn-bind-assist',function( e ){
                e.preventDefault();
                var id = $(this).parent().data('id');

                t.bind('assist',id,e);
            })

            e.on('click','.operating .btn-assist-lists',function( e ){
                e.preventDefault();
                var id = $(this).parent().data('id');

                t.bind('assist_lists',id,e);
            })


            //搜索
            $('a[data-id="btn-search"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                t.refreshGrid(param);

            });

            $('a[data-id="btn-reset"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form')[0];
                form.reset();
            });

            //刷新
            $('a[data-id="btn-refresh"]').click(function( e ){
                e.preventDefault();
                t.refreshGrid({});
            });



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
            field: "type_id",
            title: __("类型编号"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },
        {
            field: "type_name",
            title: __("类型名称"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true
        },{
            field: "type_category_id",
            title: __("分类id"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            formatter:function( val ,row, index ){
                return val ? val : __('无');
            }
        },{
            field: "type_is_draft",
            title: __("是否草稿"),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            "formatter": function(val, row, index) {
                var r = [
                    __("发布"),
                    __("草稿")
                ];
                return r[val];
            }
        },
        {
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operFormatter,//按钮
            width: 400,
            sortable:false,
            order:'asc',
            visible:true
        }

    ];

    $handle.init($grid, $form, 'type_id', 'Base_ProductType', '');

    var $opt = {
        
    };

    if ($grid.length > 0) {
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage//
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;
        console.log(api);
        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();

        function initCombo()
        {
            // if ($('#type_category_id').length > 0)
            // {
            //
            //     var opts = {
            //         url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=tree&typ=json',
            //         width : $('.form-section').width(),
            //         selectOnlyLeaf : false,
            //         //inputWidth : (SYSTEM.enableStorage ? 145 : 208),
            //         inputWidth :  $('.form-section').width(),
            //         //defaultSelectValue : '-1',
            //         defaultSelectValue : api.data.hasOwnProperty('rowData') ? api.data.rowData.type_category_id : '',
            //         showRoot : true
            //     }
            //
            //
            //     //var typeCategoryTree = Public.categoryTree($('#category_id'), opts, 'product_category');
            //
            //     var categoryCombo = Business.categoryCombo($('#type_category_id'), {
            //         editable: false,
            //         extraListHtml: '',/*
            //         addOptions: {
            //             value: 0,
            //             text: '选择分类'
            //         },*/
            //         width: $('.form-section').width(),
            //         defaultSelected: api.data.hasOwnProperty('rowData') ? api.data.rowData.type_category_id : '',
            //         trigger: true
            //     }, 'product_category_id');
            //
            //     setTimeout(function ()
            //     {
            //         categoryCombo.selectByValue(api.data.hasOwnProperty('rowData') ? api.data.rowData.type_category_id : '');
            //     }, 1000);
            //
            // }
        }

        setTimeout(initCombo, 200);
    
    }


});