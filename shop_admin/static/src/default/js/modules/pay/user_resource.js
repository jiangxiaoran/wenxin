$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {
          //修改、新增
        // operate: function (oper, row_id, e)
        // {
        //     var url = this.$url.manage
        //     if (oper == 'detail')
        //     {
        //         $handle.$w=900;
        //         $handle.$h=800;
        //      var title = __('变更记录明细');

        //     url = SYS.CONFIG.index_url + '?mdu=pay&ctl=User_Resource&met=recordList&typ=e'
        //     var data = {oper: oper, callback: this.callback.bind(this)};

        //     }
         
        //     var w = this.$w;
        //     var h = this.$h;
        //     data.dialogData = this.$dialogData;

        //     if ($(e.target).data('title'))
        //     {
        //         title = $(e.target).data('title');
        //     }

        //     if ($(e.target).data('w'))
        //     {
        //         w = $(e.target).data('w');
        //     }

        //     if ($(e.target).data('h'))
        //     {
        //         h = $(e.target).data('h');
        //     }

        //     $.dialog({
        //         title: title,
        //         content: 'url:' + url,
        //         data: data,
        //         width: w,
        //         height: h,
        //         max: true,
        //         min: false,
        //         cache: false,
        //         lock: true
        //     });
        // },
        operFormatter: function(val, row, index) {

            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-editone" data-toggle="tooltip" title="' + __('变更用户余额') + '" data-original-title="' + __('变更用户余额') + '" data-w="500" data-h="350">' + __('变更用户余额') + '</a></div>' ;

            return html_con;
        },
        // showFormatter : function (val, row, index)
        // {
        //     var html_con = '<div class="operating" data-id="' + row.user_id + '"><a href="javascript:;" class="btn-detail" data-toggle="tooltip" title="查看" data-original-title="查看">查看</a></div>';
        //     return html_con;
        // },

        initField: function(rowData) {
            if (rowData.id) {
                $('#user_id').val(rowData.user_id);
                // $('#user_money').val(rowData.user_money);
                // $('#user_money_frozen').val(rowData.user_money_frozen);
                // $('#user_recharge_card').val(rowData.user_recharge_card);
                // $('#user_recharge_card_frozen').val(rowData.user_recharge_card_frozen);
                // $('#user_points').val(rowData.user_points);
                // $('#user_points_frozen').val(rowData.user_points_frozen);
                // $('#user_credit').val(rowData.user_credit);

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#user_id').val('');
            $('#user_money').val('');
            $('#user_money_frozen').val('');
            $('#user_recharge_card').val('');
            $('#user_recharge_card_frozen').val('');
            $('#user_points').val('');
            $('#user_points_frozen').val('');
            $('#user_credit').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "user_id",
        title: __("用户id"),
        classes: "",
        align: "left",
        visible:true
    }, {
        field: "user_account",
        title: __("用户帐号"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "user_money",
        title: __("用户余额"),
        classes: "",
        align: "center",
        visible:true,
        formatter:function (value,row,index) {
            return value ? value : "0.00";
        }
    }, {
        field: "user_money_frozen",
        title: __("冻结金额"),
        classes: "",
        align: "center",
        visible:true,
        formatter:function (value,row,index) {
            return value ? value : "0.00";
        }
    }, {
        field: "user_recharge_card",
        title: __("充值卡余额"),
        classes: "",
        align: "center",
        visible:true,
        formatter:function (value,row,index) {
            return value ? value : "0.00";
        }
    }, {
        field: "user_recharge_card_frozen",
        title: __("冻结充值卡"),
        classes: "",
        align: "center",
        visible:true,
        formatter:function (value,row,index) {
            return value ? value : "0.00";
        }
    }];
     
     // 注意，不要修改这个地方，修改完要测试
     if( money_recharge_enable ){
         $col_model.push({
            field: "operate",
         title: __("操作"),
             align: "center",
             visible:true,
             width:120,
             formatter:$handle.operFormatter
         })
    }

    $handle.init($grid, $form, 'user_id', 'User_Info', 'pay');
    $handle.$url.lists =  $handle.ctl + '&met=listUserResource&typ=json';
    $handle.$url.edit  =  SYS.CONFIG.index_url + '?mdu=pay&ctl=User_Resource&met=setMoney&typ=json';

    var $opt = {};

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