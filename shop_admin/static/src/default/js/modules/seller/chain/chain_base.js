$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");

    var $handle = $.extend(handle, {
         $w : 700,

        initDom: function() {
            return this;
        },
        operFormatter:function(val,row,index){
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-viewone" data-toggle="' + __('查看') + '" title="' + __('查看') + '">' + __('查看') + '</a><a href="javascript:;" class="btn-editone" data-toggle="' + __('编辑') + '" title="' + __('编辑') + '">' + __('编辑') + '</a><a href="javascript:;" class="btn-delone" data-toggle="' + __('删除') + '" title="' + __('删除') + '">' + __('删除') + '</a></div>';
            return html_con;
        },
        initGridEvent: function() {
            var $grid = this.$grid;
            var $handle = this;

            $grid.on('click', '.operating .btn-viewone', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                var url   = SYS.CONFIG.index_url + '?mdu=seller&ctl=Chain_Index&met=dashboard&typ=e';
                parent.tab.addTabItem({
                    tabid: 'Store_Chain-dashboard',
                    text:'门店统计',
                    url: url + '&chain_id=' + i,
                });
            });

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

            // 进行实名认证
            $grid.on('click', '.label-default.set-state:not(.disabled)', function (e)
            {
                e.preventDefault();
                //
                var id = $(this).data('id');

                $handle.setAdmin(id, e);
            });


            // 进行实名认证
            $grid.on('click', '.label-default.get-qrcode:not(.disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var chain_id = $(this).data('id');

                $handle.getQrCode(chain_id);
            });

            return this;
        },
        setAdmin: function ( id, e) {
            var title = __('设置管理员');
            var data = {
                rowId: id,
                rowData: $("#table").data('gridData')[id],
                callback: this.callback.bind(this)
            };
            var met = 'setChainAdmin';
            url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Chain_Base&met=' + met + '&typ=e';
            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: $(window).width() * 0.8,
                height: 250,
                max: false,
                min: false,
                cache: false,
                lock: true,
                ok: function () {   // 点击确定执行的回掉操作
                    var user_nickname = this.content.user_nickname;
                    var user_password = this.content.user_password;
                    var send_data = {chain_id: id,user_nickname:user_nickname, user_password:user_password};
                    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=seller&ctl=Chain_Base&met=setAdmin&typ=json', send_data, function (data)
                    {
                        if (data && data.status == 200)
                        {
                            parent.Public.tips({content: __('设置管理员成功！')});

                            var gridData = $handle.$grid.data('gridData');
                            if (!gridData) {
                                gridData = {};
                                $handle.$grid.data('gridData', gridData);
                            }

                            var rowData = gridData[id];
                            rowData['operate'] = null;
                            $handle.$grid.jqGrid('setRowData', chain_id, rowData);
                            $handle && $handle.$api.close();
                        }
                        else
                        {
                            parent.Public.tips({type: 1, content: __('设置管理员失败！') + data.msg});
                        }
                    });
                },
                cancel: function () {    //   点击取消执行的回掉操作
                    return !0
                }
            });
        },

        getQrCode: function (id) {
            var title = __('门店二维码');
            var data = {
                rowId: id,
                rowData: $("#table").data('gridData')[id],
                callback: this.callback.bind(this)
            };

            url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Chain_Base&met=getQrCode&typ=e&chain_id=' + id;
            $.dialog({
                title: title,
                content: 'url:' + url,
                data: data,
                width: 500,
                height: 500,
                max: false,
                min: false,
                cache: false,
                lock: true,
                cancel: function () {    //   点击取消执行的回掉操作
                    return !0
                }
            });
        },

        initField: function(rowData) {
            if (rowData.id) {
                $('#chain_id').val(rowData.chain_id);
                $('#store_id').val(rowData.store_id);
                $('#chain_name').val(rowData.chain_name);
                $('#chain_mobile').val(rowData.chain_mobile);
                $('#chain_telephone').val(rowData.chain_telephone);
                $('#chain_contacter').val(rowData.chain_contacter);
                $('#chain_lng').val(rowData.chain_lng);
                $('#chain_lat').val(rowData.chain_lat);
                $('#chain_district_id').val(rowData.chain_district_id);
                $('#chain_district_info').val(rowData.chain_district_info);
                $('#chain_address').val(rowData.chain_address);
                $('#chain_opening_hours').val(rowData.chain_opening_hours);
                $('#chain_close_hours').val(rowData.chain_close_hours);
                $('#chain_traffic_line').val(rowData.chain_traffic_line);
                $('#chain_img').val(rowData.chain_img).siblings('img').attr('src', rowData.chain_img);
                $('#chain_time').val(rowData.chain_time);
                $('#user_nickname').val(rowData.user_nickname).attr("readonly", "readonly");
                $('#user_account').val(rowData.user_account).attr("readonly", "readonly");
                //$('#user_password').parent().addClass("hide");
                $("#chain_admin_id").append(new Option(rowData.user_nickname, rowData.user_id, false, true));

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#chain_id').val('');
            $('#store_id').val('');
            $('#chain_name').val('');
            $('#chain_mobile').val('');
            $('#chain_telephone').val('');
            $('#chain_contacter').val('');
            $('#chain_lng').val('');
            $('#chain_lat').val('');
            $('#chain_district_id').val('');
            $('#chain_district_info').val('');
            $('#chain_address').val('');
            $('#chain_opening_hours').val('');
            $('#chain_close_hours').val('');
            $('#chain_traffic_line').val('');
            $('#chain_img').val('');
            $('#chain_time').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        checkbox: true,
        class:'',
        width:60,
    },{
        field: "chain_id",
        title: __("门店编号"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    },{
        field: "chain_name",
        title: __("门店名称"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "chain_mobile",
        title: __("手机号码"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "chain_telephone",
        title: __("联系电话"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "chain_contacter",
        title: __("联系人"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "chain_lng",
        title: __("经度"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "chain_lat",
        title: __("纬度"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "chain_district_info",
        title: __("地区"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "chain_address",
        title: __("实体店铺详细地址"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "chain_opening_hours",
        title: __("营业时间"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "chain_close_hours",
        title: __("关闭时间时间"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "chain_traffic_line",
        title: __("交通路线"),
        classes: "",
        align: "center",
        width:200,
        visible: true
    }, {
        field: "chain_img",
        title: __("门店图片"),
        classes: "",
        align: "center",
        width:200,
        visible: true,
        formatter: $handle.imageFormatter
    }, {
        field: "chain_time",
        title: __("添加时间"),
        classes: "",
        align: "center",
        visible: true
    }, {
        field: "operate",
        title: __("操作"),
        align: "center",
        width:200,
        visible: true,
        formatter: $handle.operFormatter
    }];

    $handle.init($grid, $form, 'chain_id', 'Chain_Base', 'seller');

    var $opt = {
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