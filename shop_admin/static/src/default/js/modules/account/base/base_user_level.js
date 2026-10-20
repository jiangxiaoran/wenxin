$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        operFormatter: function(val, row, index) {
            console.log(row);

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('编辑') + '" data-original-title="' + __('编辑') + '" data-w="600" data-h="600">' + __('编辑') + '</a><a href="javascript:;" class="btn-delone" data-toggle="tooltip" title="' + __('删除') + '" data-original-title="' + __('删除') + '">' + __('删除') + '</a></div>' ;

            return html_con;
        },
        initDom: function() {
             $('#btn-rules').click(function(){
                var title = __('规则设置');
                var url = $(this).data('href');;

                parent.tab.addTabItem({
                    tabid: 'Base_UserLevel-expRule',
                    text : title,
                    url  : url
                });
            })
            return this;
        },
        initField: function(rowData) {
            console.log(rowData);
            if (rowData.id) {
                $('#user_level_id').val(rowData.user_level_id);
                $('#user_level_name').val(rowData.user_level_name);
                $('#user_level_exp').val(rowData.user_level_exp);
                $('#user_level_logo').val(rowData.user_level_logo);
                $('#user_level_logo').siblings('img').prop('src', rowData.user_level_logo);

                $('#monthly_fee').val(rowData.monthly_fee);
                $('#quarterly_fee').val(rowData.quarterly_fee);
                $('#half_year_fee').val(rowData.half_year_fee);
                $('#annual_fee').val(rowData.annual_fee);
                $('#price_increase_rate').val(rowData.price_increase_rate);

                $('#user_level_validity').val(rowData.user_level_validity);
                $('#user_level_exp_reduction').val(rowData.user_level_exp_reduction);
                $('#user_level_annual_fee').val(rowData.user_level_annual_fee);
                $('#user_level_rate').val(rowData.user_level_rate);
                $('#user_level_privilege').val(rowData.user_level_privilege);
                $('#user_level_time').val(rowData.user_level_time);
                $('#brand_image').val(rowData.brand_image);
		        $("input[name='show_status'][value='" + rowData.show_status + "']").click();

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },
        resetForm: function(t) {
            $('#user_level_id').val('');
            $('#user_level_name').val('');
            $('#user_level_exp').val('');
            $('#user_level_logo').val('');
            $('#user_level_validity').val('');
            $('#user_level_exp_reduction').val('');
            $('#user_level_annual_fee').val('');
            $('#user_level_rate').val('');
            $('#user_level_privilege').val('');
            $('#user_level_time').val('');
            $('#monthly_fee').val('');
            $('#quarterly_fee').val('');
            $('#half_year_fee').val('');
            $('#annual_fee').val('');
            $('#price_increase_rate').val('');

            this.initState();

            return this;
        }
    });


    var $col_model = [
        {
            field: 'user_level_id',
            title: __('等级编号'),
            align: 'left',
            visible:true
        },{
            field: 'user_level_name',
            title: __('等级名称'),
            align: 'center',
            visible:true
        },{
            field: 'child_user_level_name',
            title: __('推广下级等级名称'),
            align: 'center',
            visible:true
        },/* {
            field: 'user_level_exp',
            title: __('经验值'),
            align: 'center',
            visible:true
        }, */ /*{
            field: 'user_level_logo',
            title: __('图标'),
            align: 'center',
            visible:true,
            formatter:$handle.imageFormatter
        },*/{
            field: "user_level_rate",
            title: __("折扣率"),
            align: "center",
            visible:true
        },{
            field: "show_status",
            title: __("状态"),
            classes: "",
            align: "center",
            visible: true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("展示"),
                    "0": __("隐藏")
                };
                return r[val];
            }
        },{
            field: "monthly_fee",
            title: __("月付费金额"),
            align: "center",
            visible:true
        },{
            field: "quarterly_fee",
            title: __("季度付费金额"),
            align: "center",
            visible:true
        },{
            field: "half_year_fee",
            title: __("半年付费金额"),
            align: "center",
            visible:true
        },{
            field: "annual_fee",
            title: __("年付费金额"),
            align: "center",
            visible:true
        },{
            field: "price_increase_rate",
            title: __("网易/本来生活商品价格上浮比例"),
            align: "center",
            visible:true
        },{
            field: 'operate',
            title: __('操作'),
            align: 'center',
            formatter:$handle.operFormatter,//按钮
            width: 150,
            visible:true
        }
    ];


    $handle.init($grid, $form, 'user_level_id', 'Base_UserLevel', 'account');

    var $opt = {
        uniqueId:'user_level_id',
        idField:'user_level_id',
        sortName:"user_level_id",//指定默认排序的列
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
