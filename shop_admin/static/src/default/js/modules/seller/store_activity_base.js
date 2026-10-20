
$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var param = Public.urlParam();
    var defaultPage = Public.getDefaultPage();
    var $handle = $.extend(handle, {

        initDom: function() {
            return this;
        },

        operFormatter : function (val, row, index) {
            var str = "";
            if (row.activity_state != 0) {
                str = "disabled";
            }
            var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;"" class="btn-editone" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a><a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a></div>';
            return html_con;
        },

        operate: function (oper, row_id, e)
        {
            var url = this.$url.manage;

            $handle.$w = 800;
            $handle.$h = $(window).height() * 0.75;

            if (oper == 'add')
            {
                var title = __('新增');

                if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_VOUCHER)
                {
                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=vouManage&typ=e'+ '&activity_type_id=' + param['activity_type_id'] + '&action=add'

                }
                else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_STORE_ENVELOPES)
                {
                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=redManage&typ=e'+ '&activity_type_id=' + param['activity_type_id'] + '&action=add'

                }
                else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_MARKETING)
                {
                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=marketingManage&typ=e'+ '&activity_type_id=' + param['activity_type_id'] + '&action=add'

                }
                else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_LOTTERY)
                {
                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=lotteryManage&typ=e'+ '&activity_type_id=' + param['activity_type_id'] + '&action=add'

                }
                else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_GROUPBOOKING)
                {
                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=groupManage&typ=e'+ '&activity_type_id=' + param['activity_type_id'] + '&action=add'
                }
                else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_CUTPRICE)
                {
                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=cutPriceManage&typ=e'+ '&activity_type_id=' + param['activity_type_id'] + '&action=add'
                }else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_FLASHSALE)
                {
                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=FlashsaleManage&typ=e'+ '&activity_type_id=' + param['activity_type_id'] + '&action=add'

                }else if(param['activity_type_id'] == 1132 )
                {
                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=redEnvelopesManage&typ=e'+ '&activity_type_id=' + param['activity_type_id'] + '&action=add'

                }
                else
                {
                    url = this.$url.manage + '&activity_type_id=' + param['activity_type_id'] + '&action=add';

                    $handle.$w = 600;
                    $handle.$h = 400;
                }


                var data = {oper: oper, callback: this.callback.bind(this)};


            }
            else if (oper == 'operate')
            {
                var title = __('操作');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey] +  + '&transport_type_id=' + param['transport_type_id'];
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.operate;
            }
            else
            {
                if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_VOUCHER )
                {
                    var title = __('优惠券管理');

                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=vouManage&typ=e' + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&action=edit&activity_type_id=' + param['activity_type_id'];

                }
                if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_STORE_ENVELOPES )
                {
                    var title = __('红包管理');

                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=redManage&typ=e' + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&action=edit&activity_type_id=' + param['activity_type_id'];

                }
                else if(param['activity_type_id'] == 1132)
                {
                    var title = __('红包');

                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=redenvelopesItemManage&typ=e' + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&action=edit&activity_type_id=' + param['activity_type_id'];

                }
                else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_MARKETING)
                {
                    var title = __('市场活动管理');

                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=marketingManage&typ=e' + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&action=edit&activity_type_id=' + param['activity_type_id'];

                }
                else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_LOTTERY)
                {
                    var title = __('抽奖活动管理');

                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=lotteryManage&typ=e' + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&action=edit&activity_type_id=' + param['activity_type_id'];

                }
                else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_GROUPBOOKING)
                {
                    var title = __('团购管理');

                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=groupManage&typ=e' + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&action=edit&activity_type_id=' + param['activity_type_id'];

                }
                else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_CUTPRICE)
                {
                    var title = __('砍价管理');

                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};


                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=cutPriceManage&typ=e' + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&action=edit&activity_type_id=' + param['activity_type_id'];

                }else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_FLASHSALE)
                {

                    var title = __('秒杀活动管理');

                    var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};

                    url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=flashManage&typ=e' + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&action=edit&activity_type_id=' + param['activity_type_id']+'&activity_id=' + param['activity_id'];
                    $handle.$w = 800;
                    $handle.$h = 500;
                }
                else
                {
                    if(param['activity_type_id'] != StateCode.ACTIVITY_TYPE_VOUCHER )
                    {
                        $handle.$w = 600;
                        $handle.$h = 400;

                        var title = __('修改');

                        var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                        url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&action=edit&activity_type_id=' + param['activity_type_id'];

                    }
                }

            }

            var w =$handle.$w;
            var h = $handle.$h;
            data.dialogData = this.$dialogData;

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
        },


        initField: function(rowData) {
            if (rowData.id) {
                $('#activity_id').val(rowData.activity_id);
                $('#store_id').val(rowData.store_id);
                $('#user_id').val(rowData.user_id);
                $('#activity_name').val(rowData.activity_name);
                $('#activity_title').val(rowData.activity_title);
                $('#activity_remark').val(rowData.activity_remark);
                $('#activity_combo_id').val(rowData.activity_combo_id);
                $('#activity_type_id').val(rowData.activity_type_id);
                $('#activity_starttime').val(rowData.activity_starttime);
                $('#activity_endtime').val(rowData.activity_endtime);
                $("input[name='activity_state'][value='" + rowData.activity_state + "']").click();
                $('#activity_rule').val(JSON.stringify(rowData.activity_rule));

                if ($('#subtotal').length > 0)
                {
                    $('#subtotal').val(rowData.activity_rule.requirement.buy.subtotal);
                }

                $("input[name='activity_type'][value='" + rowData.activity_type + "']").click();

                if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_VOUCHER )
                {
                    $('#voucher_end_date').val(rowData.activity_rule.voucher_end_date);
                    $('#voucher_quantity').val(rowData.activity_rule.voucher_quantity);
                    $('#voucher_price').val(rowData.activity_rule.voucher_price);
                    $('#voucher_pre_quantity').val(rowData.activity_rule.voucher_pre_quantity);
                    $('#voucher_points_needed').val(rowData.activity_rule.requirement.points.needed);
                    $('#voucher_image').val(rowData.activity_rule.voucher_image);
                    $('#voucher_image').siblings('img').attr('src', rowData.activity_rule.voucher_image);

                } else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_STORE_ENVELOPES )
                {
                    $('#voucher_end_date').val(rowData.activity_rule.voucher_end_date);
                    $('#voucher_quantity').val(rowData.activity_rule.voucher_quantity);
                    $('#voucher_price').val(rowData.activity_rule.voucher_price);
                    $('#voucher_pre_quantity').val(rowData.activity_rule.voucher_pre_quantity);
                    $('#voucher_points_needed').val(rowData.activity_rule.requirement.points.needed);
                    $('#voucher_image').val(rowData.activity_rule.voucher_image);
                    $('#voucher_image').siblings('img').attr('src', rowData.activity_rule.voucher_image);

                }
                else if(param['activity_type_id'] == 1132)
                {
                    $('#redenvelopes_end_date').val(rowData.activity_rule.redenvelopes_end_date);
                    $('#redenvelopes_quantity').val(rowData.activity_rule.redenvelopes_quantity);
                    $('#redenvelopes_pre_quantity').val(rowData.activity_rule.redenvelopes_pre_quantity);
                    $('#redenvelopes_price').val(rowData.activity_rule.redenvelopes_price);
                    $('#activity_intro').val(rowData.activity_rule.activity_intro);
                    $('#redenvelopes_pre_quantity').val(rowData.activity_rule.redenvelopes_pre_quantity);
                    $('#redenvelopes_points_needed').val(rowData.activity_rule.requirement.points.needed);
                    $('#subtotal').val(rowData.activity_rule.requirement.buy.subtotal);
                    $('#redenvelopes_image').val(rowData.activity_rule.redenvelopes_image);
                    $('#redenvelopes_image').siblings('img').attr('src', rowData.activity_rule.redenvelopes_image);
                }
                else if (param['activity_type_id'] == StateCode.ACTIVITY_TYPE_MARKETING)
                {
                    $('#start_join_time').val(rowData.activity_rule.start_join_time);
                    $('#end_join_time').val(rowData.activity_rule.end_join_time);
                    $('#activity_address').val(rowData.activity_rule.activity_address);
                    $('#activity_sponsor').val(rowData.activity_rule.activity_sponsor);
                    $('#activity_co_sponsor').val(rowData.activity_rule.contact_phone);
                    $('#contact_organizer').val(rowData.activity_rule.contact_organizer);
                    $('#contact_phone').val(rowData.activity_rule.contact_phone);
                    $('#activity_intro').val(rowData.activity_rule.activity_intro);

                    $('#activity_detail_intro').val(rowData.activity_rule.activity_detail_intro);
                    $('#activity_process').val(rowData.activity_rule.activity_process);

                    $('#activity_image').val(rowData.activity_rule.activity_image);
                    $('#activity_image').siblings('img').attr('src', rowData.activity_rule.activity_image);

                    $('#guest_image').val(rowData.activity_rule.guest_image);
                    $('#guest_image').siblings('img').attr('src', rowData.activity_rule.guest_image);
                }
                else if (param['activity_type_id'] == StateCode.ACTIVITY_TYPE_LOTTERY)
                {
                    $('#lottery_type').val(rowData.activity_rule.lottery_type);
                    // $('#lottery_not_awards_remark').val(rowData.activity_rule.lottery_not_awards_remark);
                    $('#lottery_day_times').val(rowData.activity_rule.lottery_day_times);
                    $('#lottery_share_add_times').val(rowData.activity_rule.lottery_share_add_times);
                    $('#lottery_max_awards_times').val(rowData.activity_rule.lottery_max_awards_times);
                    $('#lottery_used_times').val(rowData.activity_rule.lottery_used_times);
                    $('#lottery_awards_times').val(rowData.activity_rule.lottery_awards_times);
                    $('#activity_intro').val(rowData.activity_rule.activity_intro);
                    $('#lottery_image').val(rowData.activity_rule.lottery_image);
                    $('#lottery_image').siblings('img').attr('src', rowData.activity_rule.lottery_image);

                    $("input[name='lottery_type'][value='" + rowData.activity_rule.lottery_type + "']").click();
                }
                else if (param['activity_type_id'] == StateCode.ACTIVITY_TYPE_GROUPBOOKING)
                {
                    $('#group_buy_limit').val(rowData.activity_rule.group_buy_limit);
                    $('#group_remain_quantity').val(rowData.activity_rule.group_remain_quantity);
                    $('#group_quantity').val(rowData.activity_rule.group_quantity);
                    $('#group_fixed_amount').val(rowData.activity_rule.group_fixed_amount);
                    $('#group_fixed_discount').val(rowData.activity_rule.group_fixed_discount);
                    $('#group_sale_price').val(rowData.activity_rule.group_sale_price);
                    $('#group_discount_type').val(rowData.activity_rule.group_discount_type);
                    $('#activity_intro').val(rowData.activity_rule.activity_intro);
                    $('#group_days_limit').val(rowData.activity_rule.group_days_limit);
                    $('.group_discount').addClass('hide');
                    $('.group_discount1').removeClass('hide');
                    $('.group_discount' + rowData.activity_rule.group_discount_type).removeClass('hide');
                    $('#item_id').val(rowData.activity_rule.item_id);
                    $('#item_name').val(rowData.activity_rule.item_name);
                    $('#item_unit_price').val(rowData.activity_rule.item_unit_price);
                    $('#group_sale_price').val(rowData.activity_rule.group_sale_price);
                    $('#alone_sale_price').val(rowData.activity_rule.alone_sale_price);
                    $("input[name='group_discount_type'][value='" + rowData.activity_rule.group_discount_type + "']").click();
                }
                else if (param['activity_type_id'] == StateCode.ACTIVITY_TYPE_CUTPRICE)
                {
                    $('#item_id').val(rowData.activity_rule.item_id);
                    $('#item_name').val(rowData.activity_rule.item_name);
                    $('#item_unit_price').val(rowData.activity_rule.item_unit_price);
                    $('#cut_down_fixed_price').val(rowData.activity_rule.cut_down_fixed_price);
                    $('#cut_down_max_price').val(rowData.activity_rule.cut_down_max_price);
                    $('#cut_down_share_max_price').val(rowData.activity_rule.cut_down_share_max_price);
                    $('#cut_down_share_min_price').val(rowData.activity_rule.cut_down_share_min_price);
                    $('#cut_down_min_price').val(rowData.activity_rule.cut_down_min_price);
                    $('#cut_down_type').val(rowData.activity_rule.cut_down_type);
                    $('#cut_down_min_limit_price').val(rowData.activity_rule.cut_down_min_limit_price);
                    $('#item_show').val(rowData.activity_rule.item_name + " ￥" + rowData.activity_rule.item_unit_price);
                    $('#cut_down_share_fixed_price').val(rowData.activity_rule.cut_down_share_fixed_price);
                    $('#activity_intro').val(rowData.activity_rule.activity_intro);
                    $("input[name='cut_down_type'][value='" + rowData.activity_rule.cut_down_type + "']").click();
                }

                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#activity_id').val('');
            $('#store_id').val('');
            $('#user_id').val('');
            $('#activity_name').val('');
            $('#activity_title').val('');
            $('#activity_remark').val('');
            $('#activity_combo_id').val('');
            $('#activity_type_id').val('');
            $('#activity_starttime').val('');
            $('#activity_endtime').val('');
            $("input[name='activity_state'][value='1']").click();
            $('#activity_rule').val('');

            if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_VOUCHER )
            {
                //$('#voucher_end_date').val('');
                $('#voucher_quantity').val('');
                $('#voucher_price').val('');
                $('#voucher_pre_quantity').val('');
                $('#voucher_image').val('');
                $('#voucher_points_needed').val('');
                $('#activity_intro').val('');
            }
            else if(param['activity_type_id'] == 1132)
            {
                $('#redenvelopes_end_date').val('');
                $('#redenvelopes_quantity').val('');
                $('#redenvelopes_price').val('');
                $('#activity_intro').val('');
                $('#redenvelopes_pre_quantity').val('');
                $('#redenvelopes_points_needed').val('');
                $('#subtotal').val('');
                $('#redenvelopes_image').val('');
            }
            else if (param['activity_type_id'] == StateCode.ACTIVITY_TYPE_MARKETING)
            {
                $('#start_join_time').val('');
                $('#end_join_time').val('');
                $('#activity_address').val('');
                $('#activity_sponsor').val('');
                $('#activity_co_sponsor').val('');
                $('#activity_image').val('');
                $('#guest_image').val('');
                $('#activity_process').val('');
                $('#activity_intro').val('');
                $('#activity_detail_intro').val(rowData.activity_rule.activity_detail_intro);
            }
            else if (param['activity_type_id'] == StateCode.ACTIVITY_TYPE_LOTTERY)
            {
                $('#lottery_type').val('');
                // $('#lottery_not_awards_remark').val(rowData.activity_rule.lottery_not_awards_remark);
                $('#lottery_day_times').val('');
                $('#lottery_share_add_times').val('');
                $('#lottery_max_awards_times').val('');
                $('#lottery_used_times').val('');
                $('#lottery_awards_times').val('');
                $('#lottery_image').val('');
                $('#activity_intro').val('');

            }
            else if (param['activity_type_id'] == StateCode.ACTIVITY_TYPE_GROUPBOOKING)
            {
                $('#group_buy_limit').val("");
                $('#group_remain_quantity').val("");
                $('#group_quantity').val("");
                $('#group_fixed_amount').val("");
                $('#group_fixed_discount').val("");
                $('#group_sale_price').val("");
                $('#group_discount_type').val("");
                $('#group_days_limit').val("");
                $('#item_id').val("");
                $('#item_name').val("");
                $('#group_sale_price').val("");
                $('#activity_intro').val("");
                $('.group_discount').addClass('hide');
                $('.group_discount1').removeClass('hide');
            }
            else if (param['activity_type_id'] == StateCode.ACTIVITY_TYPE_CUTPRICE)
            {
                $('#item_id').val("");
                $('#item_name').val("");
                $('#item_unit_price').val("");
                $('#cut_down_fixed_price').val("");
                $('#cut_down_max_price').val("");
                $('#cut_down_share_max_price').val();
                $('#cut_down_share_min_price').val();
                $('#cut_down_min_price').val("");
                $('#cut_down_type').val("");
                $('#cut_down_min_limit_price').val("");
                $('#cut_down_share_fixed_price').val("");
                $('#activity_intro').val();
                $("input[name='cut_down_type'][value='1']").click();
            }

            this.initState();

            return this;
        },


        initGridEvent: function() {
            var $handle = this;
            var $grid = this.$grid;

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

            $grid.on("click",".choose-item-chosebox:not(.disabled)",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('管理活动商品');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=buyManage&action=item&activity_id=' + id;

                var w = 700;
                var h = $(window).height() * 0.75;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: [],
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });

            $grid.on("click",".choose-bargin-item-chosebox:not(.disabled)",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('管理活动商品');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=barginManage&action=item&activity_id=' + id;

                var w = 800;
                var h = $(window).height() * 0.75;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: [],
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true,
                    ok: function() {
                        $handle.refreshGrid({});
                    },
                    cancel: function() {
                        return !0;
                    }
                });
            });

            $grid.on("click", ".list-marketing-item", function ()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('市场活动') + "--" + obj.data('activity_title');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Activity_MarketingHistory&met=index&activity_id=' + id;

                parent.tab.addTabItem({
                    text:title,
                    url: url
                });
            });


            $grid.on("click", ".list-lottery-item", function ()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('市场活动') + "--" + obj.data('activity_title');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Activity_LotteryHistory&met=index&activity_id=' + id;

                parent.tab.addTabItem({
                    text:title,
                    url: url
                });
            });


            $grid.on("click",".set-rule-chosebox:not(.disabled)",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('设置加价购规则');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=barginRule&action=rule&activity_id=' + id;

                parent.tab.addTabItem({
                    text:title,
                    url: url
                });

                return ;
            });

            // 积分商品兑换
            $grid.on("click", ".list-point-item", function ()
            {
                var obj = $(this);
                var id = obj.data('id');
                var title = __('积分商品兑换') + "--" + obj.data('activity_title');
                var url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=pointShoppingManage&action=pointShopping&activity_id=' + id;
                var w = $(window).width() * 0.75;
                var h = $(window).height() * 0.75;
                var data = {};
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

            $grid.on("click",".chooser-discount-item",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('选择折扣商品');
                var data = {};
                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=discountManage&action=discount&activity_id=' + id;

                var w = 700;
                var h = $(window).height() * 0.75;

                data.dialogData = this.$dialogData;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true,
                    ok: function() {
                        $handle.refreshGrid({});
                    },
                    cancel: function() {
                        return !0;
                    }
                });
            });
            $grid.on("click",".chooser-flash-item",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('选择秒杀商品');
                var data = {};
                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=flashcountManage&action=discount&activity_id=' + id;

                var w = $(window).width() * 0.75;
                var h = $(window).height() * 0.75;

                data.dialogData = this.$dialogData;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true,
                    ok: function() {
                        $handle.refreshGrid({});
                    },
                    cancel: function() {
                        return !0;
                    }
                });
            });

            $grid.on("click",".chooser-suit-item",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('选择优惠商品');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=discountManage&action=discount&activity_id=' + id;

                var w = 700;
                var h = $(window).height() * 0.75;

                data.dialogData = this.$dialogData;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: data,
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true,
                    ok: function() {
                        $handle.refreshGrid({});
                    },
                    cancel: function() {
                        return !0;
                    }
                });
            });


            $grid.on("click",".set-full-rule",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('设置满即送规则');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=fullRule&action=discount&activity_id=' + id;

                parent.tab.addTabItem({
                    text:title,
                    url: url
                });

                return ;
            });

            $grid.on("click",".set-reduction-rule",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('设置满减规则');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=reductionRule&activity_id=' + id;

                parent.tab.addTabItem({
                    text:title,
                    url: url
                });

                return ;
            });



            $grid.on("click",".set-reduction-item",function()
            {
                var obj = $(this);
                var id = obj.data('id');
                var title = __('管理满减商品');
                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=reductionItemManage&activity_id=' + id;
                var w = 700;
                var h = $(window).height() * 0.75;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: [],
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true,
                    ok: function() {
                        $handle.refreshGrid({});
                    },
                    cancel: function() {
                        return !0;
                    }
                });
            });

            $grid.on("click",".set-marketing-rule",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('管理市场活动');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=marketingManage&activity_id=' + id;

                var w = 700;
                var h = $(window).height() * 0.75;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: [],
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true
                });
            });

            $grid.on("click",".set-lottery-item",function()
            {
                var obj = $(this);
                var id = obj.data('id');

                var title = __('管理砸金蛋/大转盘活动奖项');

                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=lotteryItemManage&activity_id=' + id;

                parent.tab.addTabItem({
                    text:title,
                    url: url
                });

                return ;
            });


            $grid.on("click",".set-full-buy-item",function()
            {
                var obj = $(this);
                var id = obj.data('id');
                var title = __('管理满即送商品');
                url =  SYS.CONFIG.index_url + '?mdu=seller&ctl=Store_ActivityBase&met=fullBuyItemManage&activity_id=' + id;

                var w = 700;
                var h = $(window).height() * 0.75;

                $.dialog({
                    title: title,
                    content: 'url:' + url,
                    data: {},
                    width: w,
                    height: h,
                    max: true,
                    min: false,
                    cache: false,
                    lock: true,
                    ok: function() {
                        // var t = this.content,
                        //     data = t.handle.getGridData();
                        // if( Object.getOwnPropertyNames(data).length == 0 ){
                        //     data = [];
                        // }
                        // $grid.bootstrapTable("updateByUniqueId", {id:id, row:{item:data}});
                        $handle.refreshGrid({});
                    },
                    cancel: function() {
                        return !0;
                    }
                });
            });

            return this;
        },

        item_name: function(val, row)
        {
            var item_name = '';
            var type = typeof(val);
            if((type == 'object' && val.length<=0 )||(type == 'string'))
            {
                item_name = '<p>' + __('请选择商品') + '</p>';
            }
            else
            {

                for(var i in row.item)
                {
                    item_name += '<p>';
                    item_name += row.item[i].product_item_name;
                    item_name += '</p>';

                }

            }
            console.log( item_name )
            return item_name;

        },
        item_images:function(val, row){
            var item_name = '';
            var type = typeof(val);
            if((type == 'object' && val.length<=0 )||(type == 'string'))
            {
                item_name = '<p>' + __('暂无活动商品') + '</p>';
            }
            else
            {
                for(var i in row.item)
                {
                    item_name += '<img src="'+row.item[i].product_image+'" style="width:50px;height:50px;margin:5px"/>';
                }
            }
            return item_name;
        },
        showBarginItems : function (val, row, index)
        {
            var cls = ''
            var bargin = $handle.item_name(val, row);
            if( row.activity_state == 2 || row.activity_state == 3 ){
                cls = 'disabled';
            }
            var html = '<a class="choose-bargin-item-chosebox ' + cls + '" href="javascript:void(0)"    data-id="' + row.id + '" >'+bargin+'</a>';
            return html;
        },
        showBarginImages(val, row, index){
            var cls = ''
            var bargin = $handle.item_name(val, row);
            if( row.activity_state == 2 || row.activity_state == 3 ){
                cls = 'disabled';
            }
            var item_image = $handle.item_images(val, row);
            var html = '<a class="choose-bargin-item-chosebox ' + cls + '" href="javascript:void(0)"    data-id="' + row.id + '" >'+item_image+'</a>';
            return html;
        },
        showRule : function (val, row, index)
        {
            var cls = ''
            var rule = __("请设定加价购规则");
            if( row.activity_state == 2 || row.activity_state == 3 ){
                cls = 'disabled';
            }
            var html = '<a class="set-rule-chosebox ' + cls + '" href="javascript:void(0)"    data-id="' + row.id + '" >'+rule+'</a>';
            return html;
        },

        showFullRule : function (val, row, index)
        {

            var rule = __("请设定满即送规则");

            var html = '<a class="set-full-rule" href="javascript:void(0)"    data-id="' + row.id + '" >'+rule+'</a>';
            return html;
        },


        showReductionRule : function (val, row, index)
        {

            var rule = __("请设定满减规则");

            var html = '<a class="set-reduction-rule" href="javascript:void(0)"  data-id="' + row.id + '" >'+rule+'</a>';
            return html;
        },


        showReductionItem : function (val, row, index)
        {

            var item_name = $handle.item_name(val, row);
            if(item_name.length>30){item_name=item_name.substring(0,30)+"...<br/><em style='text-decoration: underline !important;margin: 0 5px;color: #5264B3 !important;' >更多...</em>"}


            var html = '<a class="set-reduction-item" href="javascript:void(0)"   data-id="' + row.id + '" >' + item_name + '</a>';
            return html;
        },
        showReductionImages(val, row, index){
            var item_image = $handle.item_images(val, row);
            var html = '<a class="set-reduction-item" href="javascript:void(0)"    data-id="' + row.id + '" >' + item_image + '</a>';
            return html;
        },

        showFullBuyItem : function (val, row, index)
        {

            var item_name = $handle.item_name(val, row);
            if(item_name.length>30){item_name=item_name.substring(0,30)+"...<br/><em style='text-decoration: underline !important;margin: 0 5px;color: #5264B3 !important;' >更多...</em>"}


            var html = '<a class="set-full-buy-item" href="javascript:void(0)"    data-id="' + row.id + '" >' + item_name + '</a>';
            return html;
        },
        showFullBuyImages(val, row, index){
            var item_image = $handle.item_images(val, row);
            var html = '<a class="set-full-buy-item" href="javascript:void(0)"    data-id="' + row.id + '" >' + item_image + '</a>';
            return html;
        },
        showDiscountItems : function (val, row, index)
        {
            var discount = $handle.item_name(val, row);
            if(discount.length>30){discount=discount.substring(0,30)+"...<br/><em style='text-decoration: underline !important;margin: 0 5px;color: #5264B3 !important;' >更多...</em>"}

            var html = '<a class="chooser-discount-item" href="javascript:void(0)"    data-id="' + row.id + '" >'+discount+'</a>';
            // html+="<p style='text-align: right;' >1212</p>";
            return html;
        },
        showDiscountImages(val, row, index){
            var item_image = $handle.item_images(val, row);
            var html = '<a class="chooser-discount-item" href="javascript:void(0)"    data-id="' + row.id + '" >' + item_image + '</a>';
            return html;
        },
        showFlashsaleItems : function (val, row, index)
        {
            var flash = $handle.item_name(val, row);
            if(flash.length>30){flash=flash.substring(0,30)+"...<br/><em style='text-decoration: underline !important;margin: 0 5px;color: #5264B3 !important;' >更多...</em>"}
            var html = '<a class="chooser-flash-item" href="javascript:void(0)"    data-id="' + row.id + '" >'+flash+'</a>';
            return html;
        },
        showFlashsaleImages(val, row, index){
            var item_image = $handle.item_images(val, row);
            var html = '<a class="chooser-flash-item" href="javascript:void(0)"    data-id="' + row.id + '" >' + item_image + '</a>';
            return html;
        },
        showSuitItems : function (val, row, index)
        {
            var suit =  $handle.item_name(val, row);
            var html = '<a class="chooser-suit-item" href="javascript:void(0)"    data-id="' + row.id + '" >'+suit+'</a>';
            return html;
        },
        showSuitImages(val, row, index){
            var item_image = $handle.item_images(val, row);
            var html = '<a class="chooser-suit-item" href="javascript:void(0)"    data-id="' + row.id + '" >' + item_image + '</a>';
            return html;
        },
        showLotteryItems: function (val, row, index) {
            var rule = __("设置奖项");

            var html = '<a class="set-lottery-item" href="javascript:void(0)"  data-id="' + row.id + '" >'+rule+'</a>';
            return html;
        },
        showLotteryImages(val, row, index){
            var item_image = $handle.item_images(val, row);
            var html = '<a class="set-lottery-item" href="javascript:void(0)"    data-id="' + row.id + '" >' + item_image + '</a>';
            return html;
        },


    });

    var $col_model = [];

    if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_VOUCHER )
    {
        $col_model = [{
            checkbox: true,
            class:'',
            width:60,
        },{
            field: "activity_title",
            title: __("优惠券名称"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_rule.voucher_image",
            title: __("优惠券图标"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: $handle.imageFormatter
        },{
            field: "activity_rule.requirement.buy.subtotal",
            title: __("消费金额"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_rule.voucher_price",
            title: __("优惠券面额"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_rule.requirement.points.needed",
            title: __("需要积分数"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        },{
            field: "activity_rule.voucher_quantity_use",
            title: __("已领张数"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_endtime",
            title: __("有效期至"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_state",
            title: __("状态"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: function(val, row, index) {
                var r = [
                    __("未开启"),
                    __("正常"),
                    __("已结束"),
                    __("管理员关闭")
                ];
                return r[val];
            }
        }, {
            field: "activity_type",
            title: __("领取方式"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: function(val, row, index) {
                var r = [
                    "",
                    __("免费参与"),
                    __("积分参与"),
                    __("购买参与"),
                ];
                return r[val];
            }
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            width: 120,
            visible: true,
            formatter: $handle.operFormatter
        }];
    }  else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_STORE_ENVELOPES )
    {
        $col_model = [{
            checkbox: true,
            class:'',
            width:60,
        },{
            field: "activity_title",
            title: __("红包名称"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_rule.voucher_image",
            title: __("红包图标"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: $handle.imageFormatter
        },{
            field: "activity_rule.requirement.buy.subtotal",
            title: __("消费金额"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_rule.voucher_price",
            title: __("红包面额"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_rule.requirement.points.needed",
            title: __("需要积分数"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        },{
            field: "activity_rule.voucher_quantity_use",
            title: __("已领张数"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        },{
            field: "activity_starttime",
            title: __("开始时间"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_endtime",
            title: __("有效期至"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_state",
            title: __("状态"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: function(val, row, index) {
                var r = [
                    __("未开启"),
                    __("正常"),
                    __("已结束"),
                    __("管理员关闭")
                ];
                return r[val];
            }
        }, {
            field: "activity_type",
            title: __("领取方式"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: function(val, row, index) {
                var r = [
                    "",
                    __("免费参与"),
                    __("积分参与"),
                    __("购买参与"),
                ];
                return r[val];
            }
        },{
            field: "operate",
            title: __("操作"),
            align: "center",
            width: 120,
            visible: true,
            formatter: $handle.operFormatter
        }];
    }
    else if(param['activity_type_id'] == 1132 )
    {
        $col_model = [{
            checkbox: true,
            class:'',
            width:60,
        },{
            field: "activity_title",
            title: __("红包名称"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_rule.redenvelopes_image",
            title: __("红包图标"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: $handle.imageFormatter
        }, {
            field: "activity_rule.activity_intro",
            title: __("红包描述"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_rule.store_category_ids",
            title: __("红包应用分类"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        },{
            field: "activity_rule.requirement.buy.subtotal",
            title: __("红包消费金额"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_rule.redenvelopes_price",
            title: __("红包面额"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        },{
            field: "activity_starttime",
            title: __("开始时间"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        },{
            field: "activity_endtime",
            title: __("结束时间"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_state",
            title: __("状态"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: function(val, row, index) {
                var r = [
                    __("未开启"),
                    __("正常"),
                    __("已结束"),
                    __("管理员关闭")
                ];
                return r[val];
            }
        }, {
            field: "operate",
            title: __("操作"),
            align: "center",
            width: 120,
            visible: true,
            formatter: $handle.operFormatter
        }];
    }
    else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_DISCOUNT_PACKAGE)
    {
        $col_model = [{
            checkbox: true,
            class:'',
            width:60,
        },{
            field: "activity_title",
            title: __("活动标题"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_rule.requirement.buy.subtotal",
            title: __("套装价格"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        },{
            field: "activity_state",
            title: __("状态"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: function(val, row, index) {
                var r = [
                    __("未开启"),
                    __("正常"),
                    __("已结束"),
                    __("管理员关闭")
                ];
                return r[val];

            }
        }, {
            field: "item_number",
            title: __("商品数量"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_rule.discount",
            title: __("优惠商品"),
            classes: "",
            formatter:$handle.showSuitItems
        }];
    }
    else
    {
        $col_model = [{
            checkbox: true,
            class:'',
            width:60,
        },{
            field: "activity_title",
            title: __("活动标题"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_starttime",
            title: __("活动开始时间"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_endtime",
            title: __("活动结束时间"),
            classes: "",
            align: "center",
            width: 200,
            visible: true
        }, {
            field: "activity_state",
            title: __("活动状态"),
            classes: "",
            align: "center",
            width: 200,
            visible: true,
            formatter: function(val, row, index) {

                var r = [
                    __("未开启"),
                    __("正常"),
                    __("已结束"),
                    __("管理员关闭")
                ];
                return r[val];
            }
        }];


        if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_BARGAIN)
        {
            var buy_item = {
                field: "activity_rule.requirement.buy.item",
                title: __("活动商品"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter:$handle.showBarginItems
            };

            $col_model.push(buy_item);

            var buy_images = {
                field: "activity_rule.requirement.buy.item",
                title: __("活动商品图片"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter:$handle.showBarginImages
            };

            $col_model.push(buy_images);

            var activity_rule = {
                field: "activity_rule",
                title: __("活动规则"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter:$handle.showRule
            };
            $col_model.push(activity_rule);
        }
        else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_LIMITED_DISCOUNT)
        {
            var discount_item = {

                field: "activity_rule.discount",
                title: __("折扣商品"),
                class: "zhekou",
                align: "center",
                width: 200,
                visible: true,
                formatter:$handle.showDiscountItems
            }
            $col_model.push(discount_item);

            var discount_images = {

                field: "activity_rule.discount",
                title: __("折扣商品"),
                class: "zhekou",
                align: "center",
                width: 200,
                visible: true,
                formatter:$handle.showDiscountImages
            }
            $col_model.push(discount_images);

        }
        else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_FLASHSALE)
        {
            var activity_remark = {

                field: "activity_remark",
                title: __("活动场次"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter: function(val, row, index) {
                    console.log(val);
                    if(val=="")
                    {
                        return "00:00:00";
                    }else {
                        return val;
                    }
                }
            }
            $col_model.push(activity_remark);
            var flashe_item = {

                field: "activity_rule.discount",
                title: __("秒杀商品"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter:$handle.showFlashsaleItems
            }
            $col_model.push(flashe_item);

            var flashe_item = {

                field: "activity_rule.discount",
                title: __("秒杀商品图品"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter:$handle.showFlashsaleImages
            }
            $col_model.push(flashe_item);
        }
        else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_GIFT)
        {

            var full_buy_item = {

                field: "activity_rule.requirement.buy.item",
                title: __("满即送需购买商品"),
                classes: "",
                align: "center",
                width: 150,
                visible: true,
                formatter:$handle.showFullBuyItem

            }
            $col_model.push(full_buy_item);
            var full_buy_item_image = {
                field: "activity_rule.requirement.buy",
                title: __("活动商品图片"),
                classes: "",
                align: "center",
                width: 150,
                visible: true,
                formatter:$handle.showFullBuyImages

            }
            $col_model.push(full_buy_item_image);
            var full_rule = {
                field: "activity_rule",
                title: __("满即送规则"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter:$handle.showFullRule
            }

            $col_model.push(full_rule);


        }
        else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_REDUCTION)
        {

            var reduction_item = {

                field: "activity_rule.requirement.buy.item",
                title: __("满减需购买商品"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter:$handle.showReductionItem

            }

            $col_model.push(reduction_item);

            var reduction_images = {

                field: "activity_rule.requirement.buy.item",
                title: __("活动商品商品图片"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter:$handle.showReductionImages

            }

            $col_model.push(reduction_images);


            var reduction_rule = {
                field: "activity_rule",
                title: __("满减规则"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter:$handle.showReductionRule
            }

            $col_model.push(reduction_rule);

        }
        else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_MARKETING)
        {

            var marketing_item = {

                field: "activity_rule.start_join_time",
                title: __("参加时间"),
                classes: "",
                align: "center",
                width: 200,
                visible: true
            }

            $col_model.push(marketing_item);

            var marketing_list = {
                field: "activity_rule",
                title: __("参赛名单"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter: function (val, row, index) {
                    return '<a class="list-marketing-item" href="javascript:void(0)" data-activity_title="' + row.activity_title + '"  data-id="' + row.id + '" >参赛名单</a>';
                }
            }

            $col_model.push(marketing_list);

        }
        else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_LOTTERY)
        {
            var lottery_rule = {
                field: "activity_rule",
                title: __("活动内容"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter:$handle.showLotteryItems
            }

            $col_model.push(lottery_rule);

            var lottery_rule = {
                field: "activity_rule",
                title: __("查看中奖名单"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter: function (val, row, index) {
                    return '<a class="list-lottery-item" href="javascript:void(0)" data-activity_title="' + row.activity_title + '"  data-id="' + row.id + '" >查看中奖名单</a>';
                }
            }

            $col_model.push(lottery_rule);
        }
        else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_GROUPBOOKING)
        {
            var groupBooking_rule = {
                field: "activity_rule",
                title: __("拼团人数"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter: function (val, row, index) {
                    return row.activity_rule.group_remain_quantity;
                }
            }

            $col_model.push(groupBooking_rule);

            var groupBooking_rule = {
                field: "activity_rule",
                title: __("团购活动商品"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter: function (val, row, index) {
                    if( row.activity_rule.item_name ){
                        return '<img src="'+row.activity_rule.product_image+'" style="width: 50px;height: 50px;margin-right: 10px"><div class="ellipsis">' + row.activity_rule.item_name + '</div>';
                    } else {
                        return '--'
                    }
                }
            }
            $col_model.push(groupBooking_rule);
        }
        else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_CUTPRICE)
        {
            var cutprice_rule = {
                field: "activity_rule",
                title: __("砍价底价"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter: function (val, row, index) {
                    return row.activity_rule.cut_down_min_limit_price;
                }
            }

            $col_model.push(cutprice_rule);

            var cutprice_rule = {
                field: "activity_rule",
                title: __("砍价活动商品"),
                classes: "",
                align: "center",
                width: 200,
                visible: true,
                formatter: function (val, row, index) {
                    if( row.activity_rule.item_name ){
                        return '<img src="'+row.activity_rule.product_image+'" style="width: 50px;height: 50px;margin-right: 10px"> <div class="ellipsis">' + row.activity_rule.item_name + '</div>';
                    } else {
                        return '--'
                    }
                }
            }

            $col_model.push(cutprice_rule);


        }
        else if(param['activity_type_id'] == StateCode.ACTIVITY_TYPE_POINT_SHOPPING)
        {
            var point_item = {
                field   : "activity_rule",
                title  : __("积分换购商品"),
                classes: "",
                align  : "center",
                formatter: function (val, row, index) {
                    var rule = __("查看可换购商品");

                    var html = '<a class="list-point-item" href="javascript:void(0)" data-activity_title="' + row.activity_name + '"  data-id="' + row.id + '" >' + rule + '</a>';
                    return html;
                }
            };
            $col_model.push(point_item);
        }

        $col_model.push({
            field: "operate",
            title: __("操作"),
            align: "center",
            width: 120,
            visible: true,
            formatter: $handle.operFormatter
        });
    }



    $handle.init($grid, $form, 'activity_id', 'Store_ActivityBase', 'seller');


    var activity_type_id = param['activity_type_id'];
    console.log( activity_type_id )
    var $opt = {
        sortName :'activity_id',
        sortOrder:'desc',
        queryParams: function(params) {
            var serachParam = $('.search-form').serializeJSON();
            return $.extend({},{
                rows:params.pageSize,
                page:params.pageNumber,
                sidx:params.sortName,
                sord:params.sortOrder,
                'activity_type_id' : activity_type_id
            } ,serachParam);
        },
    };

    if ($grid.length > 0) {
        console.log( $col_model )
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