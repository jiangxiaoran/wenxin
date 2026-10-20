$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
        initField: function(rowData) {
            if (rowData.id) {
               
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {

            this.initState();

            return this;
        }
    });


    var $col_model = [
        {
            field: 'user_account',
            title: __('会员名称'),
            align: 'left',
            visible:true,
        },{
            field: 'points_type_id',
            title: __('积分类型'),
            align: 'center',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("会员注册"),
                    "2": __("会员登录"),
                    "3": __("商品评论"),
                    "4": __("购买商品"),
                    "5": __("管理员操作"),
                    "7": __("积分换购商品"),
                    "8": __("积分兑换优惠券")
                };
                return r[val];
            }

        },{
            field: "points_log_points",
            title: __("积分变动值"),
            align: "center",
            visible:true
        },{
            field: "points_log_time",
            title: __("创建时间"),
            align: "center",
            visible:true
        },{
            field: "points_log_desc",
            title: __("描述"),
            align: "center",
            visible:true
        }];

        
    $handle.init($grid, $form, 'points_log_id', 'User_PointsHistory', '');

    var $opt = {
        pageSize:15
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