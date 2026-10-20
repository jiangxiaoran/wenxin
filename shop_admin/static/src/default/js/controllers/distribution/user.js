$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var $handle = $.extend(handle, {

        operFormatter : function (val, row, index)
        {

            var str0 = __('查看用户粉丝'), str1 = __('查看订单');
            var html_con = '<div class="operating" data-id="' + row.id + '">' +
                '<span class="show-referrals label label-default" title="" style="background-color: #40bbea !important;color:#fff !important;">' + str0 + '</span>&nbsp;&nbsp;' +
                '<span  class="show-orders label label-default" title="" style="background-color: #40bbea !important;color:#fff !important;">' + str1 + '</span>' +
                '</div>';
            return html_con;
        },
        initDom: function() {
            return this;
        },

        initGridEvent: function() {
            $grid.on("click", '.operating span.show-referrals', function(e)
            {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var title = __(id + '-粉丝');
                var url =  SYS.CONFIG.index_url + '?ctl=Distribution_User&met=index&user_parent_id=' + id;
                console.info(url)
                parent.tab.addTabItem({
                    tabid: 'Distribution_User-index',
                    text:title,
                    url: url
                });

                return 1;
            });
            $grid.on("click", '.operating span.show-orders', function(e)
            {
                e.preventDefault();
                var obj = $(this);
                var id = obj.parent().data('id');
                var title = __(id + '-订单');
                var url =  SYS.CONFIG.index_url + '?ctl=Distribution_UserOrder&met=index&user_id=' + id;
                console.info(url)
                parent.tab.addTabItem({
                    tabid: 'Distribution_UserOrder-index',
                    text: title,
                    url: url
                });

                return 1;
            });

          $grid.on("click", '.operating span.set-ca', function(e)
          {
            e.preventDefault();
            var that = $handle;
            var obj = $(this);
            var row_id = obj.parent().data('id');
            var url =  SYS.CONFIG.index_url + '?ctl=Distribution_User&met=setCA&user_id=' + row_id;

            var oper = 'edit';
            {
              var title = __('设置代理');

              var data = {oper: oper, rowId: row_id, rowData: that.getRowData(row_id), callback: that.callback.bind(that)};
              url = url + '&' + that.$priKey + '=' + data['rowData'][that.$priKey];
            }

            var w = that.$w;
            var h = that.$h;
            data.dialogData = that.$dialogData;

            if ($(e.target).data('title'))
            {
              title = $(e.target).data('title');
            }

            if ($(e.target).data('w'))
            {
              w = $(e.target).data('w');
            }

            if ($(e.target).data('h'))
            {
              h = $(e.target).data('h');
            }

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

            return 1;
          });

          $grid.on("click", '.operating span.set-da', function(e)
          {
            e.preventDefault();
            var that = $handle;
            var obj = $(this);
            var row_id = obj.parent().data('id');
            var url =  SYS.CONFIG.index_url + '?ctl=Distribution_User&met=setDA&user_id=' + row_id;

            var oper = 'edit';
            {
              var title = __('设置代理');

              var data = {oper: oper, rowId: row_id, rowData: that.getRowData(row_id), callback: that.callback.bind(that)};
              url = url + '&' + that.$priKey + '=' + data['rowData'][that.$priKey];
            }

            var w = that.$w;
            var h = that.$h;
            data.dialogData = that.$dialogData;

            if ($(e.target).data('title'))
            {
              title = $(e.target).data('title');
            }

            if ($(e.target).data('w'))
            {
              w = $(e.target).data('w');
            }

            if ($(e.target).data('h'))
            {
              h = $(e.target).data('h');
            }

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
          });

            return this;
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#user_id').val(rowData.user_id);
                $('#user_fans_num').val(rowData.user_fans_num);
                $('#user_active').bootstrapSwitch('state', rowData.user_active);
                $('#user_time').val(rowData.user_time);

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
            $('#user_fans_num').val('');
            $('#user_active').bootstrapSwitch('state', 1);
            $('#user_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "user_id",
        title: __("用户id"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_nickname",
        title: __("用户昵称"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "user_time",
        title: __("注册时间"),
        classes: "",
        classes: "",
        align: "center",
        visible: true,
        formatter: $handle.datetimeFormatter
    }, {
        field: "commission_amount",
        title: __("佣金总额"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_buy_amount_0",
        title: __("消费奖"),
        classes: "",
        align: "center"
    }, {
        field: "commission_buy_amount_1",
        title: __("一级消费奖"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_buy_amount_2",
        title: __("二级消费奖"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "commission_settled",
        title: __("已经结算佣金"),
        classes: "",
        align: "center",
        visible: true
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible: true,
        width: 150,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'user_id', 'Distribution_User', '');

    var user_parent_id = $.getUrlParam('user_parent_id');
    if (user_parent_id != 0) {
        $handle.$url.lists = $handle.$url.lists + "&user_parent_id=" + user_parent_id;
    }
    var $opt = {
        autowidth: true,
        shrinkToFit: false,
        forceFit: false,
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
