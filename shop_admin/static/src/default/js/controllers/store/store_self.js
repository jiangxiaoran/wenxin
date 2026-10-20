$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
       
        operFormatter: function(val, row, index) {
            var cls = '';

            if(row.store_state_id == StateCode.STORE_STATE_YES)
            {
                cls = 'disabled';
            }

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-w="700" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '">' + __('编辑') + '<a><a href="javascript:;" class="btn-detail" data-toggle="tooltip" data-w="700" title="' + __('详情') + '" data-original-title="' + __('详情') + '">' + __('详情') + '</a><a href="javascript:;" class="btn-view" data-toggle="tooltip" title="' + __('店铺预览') + '" data-original-title="' + __('店铺预览') + '">' + __('店铺预览') + '</a></div>';

            return html_con;
        },
        imageFormatter: function (val, row, index)
        {
            return '<img src="' + row.store_logo +'" style="width:60px;" />';
        },

        initDom: function() {
            return this;
        },
        initField: function(rowData) {

            if (rowData.id) {
                $('#store_id').val(rowData.store_id);
                $('#user_id').val(rowData.user_id);
                $('#store_name').val(rowData.store_name);
                $('#user_account').val(rowData.user_account).attr("readonly", "readonly");

                $('#store_logo').val(rowData.store_logo);
                $('#store_domain').val(rowData.store_domain);
                $('#store_latitude').val(rowData.store_latitude);
                $('#store_longitude').val(rowData.store_longitude);
                $("input[name='store_is_selfsupport'][value='" + rowData.store_is_selfsupport + "']").click();
                $("input[name='store_type'][value='" + rowData.store_type + "']").click();
                $("input[name='store_is_open'][value='" + rowData.store_is_open + "']").click();
                $('#shop_parent_id').val(rowData.shop_parent_id);


                setTimeout(function ()
                {
                    storeGradeCombo.selectByValue(rowData.store_grade_id);
                    stateCodeCombo.selectByValue(rowData.store_category_id);
                }, 1000);


                $("input[name='store_state_id'][value='" + rowData.store_state_id + "']").click();
                $('#store_time').val(rowData.store_time);

                $('#user_id').attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },
        initGridEvent:function(){
            var $grid = this.$grid;
            var $handle = this;

            $grid.on('click', '.operating .btn-editone', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');

                $handle.operate('edit', id, e);
            });

            $grid.on('click', '.operating .btn-view', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');

                window.open(SYS.CONFIG.base_url + '?ctl=Store&met=get&store_id=' + id);

            });

            $grid.on('click', '.operating .btn-detail', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');

                $handle.operate('detail', id, e);
            });

             $grid.on('click', '.set-status', function(e) {
                e.stopPropagation(), e.preventDefault();
                var i = $(this).data('id'),
                    n = Number(!$(this).data('enable')),
                    r = $(this).data('name');
                $handle.setStatus(i, r, n);
            });


            return this;
        },
        resetForm: function(t) {
            $('#store_id').val('');
            $('#user_id').val('');
            $('#store_name').val('');
            $('#store_grade_id').val('');
            $('#store_logo').val('');
            $('#store_domain').val('');
            $('#store_latitude').val('');
            $('#store_longitude').val('');
            $("input[name='store_is_selfsupport'][value='0']").click();
            $("input[name='store_type'][value='1']").click();
            $("input[name='store_is_open'][value='0']").click();
            $('#shop_parent_id').val('');
            $('#store_category_id').val('');
            $("input[name='store_state_id'][value='20']").click();
            $('#store_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [
    {
        checkbox: true,
        class:'',
        width:60,      
    },{
        field: 'store_name',
        title: __('店铺名称'),
        align: 'left',
        sortable:false,
        order:'asc',
        visible:true,
    },{
        field: 'user_account',
        title: __('卖家账号'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true,
    },
    {
        field: 'store_is_open',
        title: __('开启状态'),
        align: 'center',
        width:120,
        sortable:false,
        order:'asc',
        visible:true,
        formatter: $handle.statusFormatter
    },{
            field: 'goods_source_id',
            title: __('商品来源'),
            align: 'center',
            sortable:false,
            order:'asc',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    "0": __("平台内部"),
                    "1": __("网易严选"),
                    "2": __("本来生活"),
                };
                return r[val];
            }
        },
    {
        field: 'store_category_name',
        title: __('绑定分类'),
        align: 'center',
        sortable:false,
        order:'asc',
        visible:true
    },{
        field: 'operate',
        title: __('操作'),
        align: 'center',
        width:200,
        formatter:$handle.operFormatter,//按钮
        sortable:false,
        order:'asc',
        visible:true
        }
    ];


    $handle.init($grid, $form, 'store_id', 'Store_Base', '');
    //var t = Public.urlParam()
    var $opt = {
            queryParams: function(params) {
                return $.extend({},{
                    rows:params.pageSize,
                    page:params.pageNumber,
                    sidx:params.sortName,
                    sord:params.sortOrder,
                    'store_is_selfsupport' : 1
                });
            },
        };

    if ($grid.length > 0) {
        $handle.initEvent().initDom().initGrid($col_model, $opt).initGridEvent();

        $handle.$dialogData['store_id'] = t['store_id'];
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        $handle.initPopBtns(api, {
            fields: {
                'user_account' :'required;',
                'user_password' :'required;',
                'store_name' :'required;'
            },
        });

        $handle.initField(api.data.rowData || {}).initState();
    }
});