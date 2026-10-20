$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        operFormatter: function(val, row, index) {
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('变更用户积分') + '" data-original-title="变更用户积分" data-w="400" data-h="300">变更用户积分</a></div>' ;

            return html_con;
        },
        pageInitEvent(){
            $('#btn-rules').click(function(e){
                e.preventDefault();
                var obj = $(this);
                var title = __('积分规则');
                var url = SYS.CONFIG.index_url + '?ctl=Config&met=points&typ=e&menu_id=40402&config_type%5B%5D=points';

                parent.tab.addTabItem({
                    tabid: 'User_points-rules',
                    text : title,
                    url  : url
                });
            });
            return this;
        },
        initPageGridEvent: function() {

            $grid.on('click', '.operating .btn-editone', function (e) {

                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.operate('edit', i, e);

            });
            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#points_log_id').val(rowData.points_log_id);
                $("input[name='points_kind_id'][value='" + rowData.points_kind_id + "']").click();
                $("input[name='points_type_id'][value='" + rowData.points_type_id + "']").click();
                $('#user_id').val(rowData.user_id);
                $('#points_log_points').val(rowData.points_log_points);
                $('#user_points').val(rowData.user_points);
                $('#points_log_time').val(rowData.points_log_time);
                $('#points_log_desc').val(rowData.points_log_desc);
                $('#store_id').val(rowData.store_id);
                $('#user_account').val(rowData.user_account);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#points_log_id').val('');
            $("input[name='points_kind_id'][value='1']").click();
            $("input[name='points_type_id'][value='0']").click();
            $('#user_id').val('');
            $('#points_log_points').val('');
            $('#user_points').val('');
            $('#points_log_time').val('');
            $('#points_log_desc').val('');
            $('#store_id').val('');
            $("#user_account").val('');

            this.initState();

            return this;
        }
    });


    var $col_model = [
        {
            field: 'points_kind_id',
            title: __('操作类型'),
            align: 'left',
            visible:true,
            formatter: function(val, row, index) {
                var r = {
                    "1": __("获取积分"),
                    "2": __("消费积分")
                };
                return r[val];
            }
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

        }, {
            field: 'user_id',
            title: __('会员ID'),
            align: 'center',
            visible:true
        }, {
            field: 'user_account',
            title: __('会员名称'),
            align: 'center',
            visible:true
        },{
            field: "points_log_points",
            title: __("积分变动值"),
            align: "center",
            visible:true
        },{
            field: "user_points",
            title: __("当前积分"),
            align: "center",
            visible:true,
            formatter: function(val, row, index) {
                return val + row.points_log_points;
            }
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

    //if( points_recharge_enable ){
        $col_model.push({
            field: "operate",
            title: __("操作"),
            align: "center",
            visible:true,
            width:120,
            formatter:$handle.operFormatter
        })
    //}
    $handle.init($grid, $form, 'points_log_id', 'User_PointsHistory', '');
    var $opt = {
        queryParams: function(params) {
            return {
                rows:params.pageSize,
                page:params.pageNumber,
                sidx:params.sortName,
                sord:params.sortOrder
            }
        },
        pageSize:10,
    };
    if ($grid.length > 0) {
        $handle.initDom().initEvent().pageInitEvent().initGrid($col_model, $opt).initPageGridEvent();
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