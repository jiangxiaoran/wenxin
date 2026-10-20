$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");
    var t = Public.urlParam();
    var $handle = $.extend(handle, {

        initDom: function() {
            return this;
        },
        initEvent2:function(){
            var t = this;
            $('#btn-rules').click(function(){
                var title = __('新增红包');
                var url = $(this).data('href');;

                parent.tab.addTabItem({
                    tabid: 'Activity_Base-rules',
                    text : title,
                    url  : url
                });
            });
            $('a[data-id="btn-search"]').click(function( e ){
                e.preventDefault();
                var form = $(this).parents('form');
                var queryConditions = form.serializeJSON();
                var param = {query:queryConditions};
                t.refreshGrid(param);
                //t.$grid.bootstrapTable('refresh', {query:queryConditions});

                // handle.refreshGrid(queryConditions);
            });
            $('#btn-refresh').click(function( e ){
                e.preventDefault();
                t.refreshGrid({});
            });
            $('#btn-reset').click(function( e ) {
                e.preventDefault();
                var form = $(this).parents('form')[0];
                form.reset();
            });
            //设置状态
            $('.set-status-store').click(function( e ) {
                console.log(1231);
                e.stopPropagation();
                e.preventDefault();

                var id = $(this).data('id'),
                    is_enable = Number(!$(this).data('enable'));
                console.log(id);
                console.log(is_enable);
                $handle.setStatus(id, is_enable);
            });



            return this;
        },
        operate: function (oper, row_id, e)
        {
            var url = this.$url.manage

            $handle.$w = 600;
            $handle.$h = $(window).height() * 0.55;

            if (oper == 'add')
            {
                var title = __('新增活动');

                //var url = this.$url.manage + '&activity_type_id=' + t['activity_type_id'] + 'action=add';
                var url = SYS.CONFIG.index_url + '?mdu=&ctl=Store_ActivityBase2&met=groupAdd&typ=e'+ '&activity_type_id=' + t['activity_type_id'] + '&action=add';
                var data = {oper: oper, callback: this.callback.bind(this)};

            }
            else if (oper == 'operate')
            {
                var title = __('操作');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.$grid.data('gridData')[row_id], callback: this.callback.bind(this)};
                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey] +  + '&transport_type_id=' + t['transport_type_id'];
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.operate;
            }
            else if (oper == 'detail')
            {
                var title = __('操作');

                if (row_id)
                {
                    var data = {oper: oper, rowId: row_id, rowData: this.$grid.data('gridData')[row_id], callback: this.callback.bind(this)};
                    url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey];
                }
                else
                {
                    var data = {oper: oper, callback: this.callback.bind(this)};
                }

                url = this.$url.detail;
            }
            else

            {
                console.log(1);
                var title = __('修改');

                var data = {oper: oper, rowId: row_id, rowData: this.getRowData(row_id), callback: this.callback.bind(this)};
                url =  SYS.CONFIG.index_url + '?mdu=&ctl=Store_ActivityBase2&met=activityManage&activity_type_id=' + row_id;
                //url = url + '&' + this.$priKey + '=' + data['rowData'][this.$priKey]  + '&action=edit';

            }

            var w =$handle.$w;
            var h = $handle.$h;
            data.dialogData = this.$dialogData;



            /*if ($(e.target).data('title'))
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
            }*/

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
                $('#store_name').val(rowData.store_name);
                $('#activity_endtime').val(rowData.activity_endtime);
                $("input[name='activity_state'][value='" + rowData.activity_state + "']").click();
                $('#activity_rule').val(JSON.stringify(rowData.activity_rule));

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
            $('#store_name').val('');
            $('#activity_endtime').val('');
            $("input[name='activity_state'][value='1']").click();
            $('#activity_rule').val('');

            this.initState();

            return this;
        },


        initGridEvent: function() {
            var $handle = this;
            var $grid = this.$grid;
            $grid.on("click",".operating .btn-editone:not(.disabled)",function(e)
            {
                var obj = $(this);
                var activity_type_id = $(this).parent().data('id');
                var title = __('修改活动');

                url =  SYS.CONFIG.index_url + '?mdu=&ctl=Store_ActivityBase2&met=activityManage&activity_type_id=' + activity_type_id;
                $handle.operate('edit',activity_type_id,e.preventDefault());
                /*var w = 700;
                var h = $(window).height() * 0.75;
                var data = {oper: 'edit', rowId: activity_type_id, rowData: this.getRowData(activity_type_id), callback: this.callback.bind(this)};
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
                });*/
            });
            $grid.on('click', '.operating .btn-delone:not(.disabled)', function(e) {
                e.preventDefault();
                var i = $(this).parent().data('id');
                $handle.del(i + '',e);
            });
            //设置状态
            $grid.on('click', '.set-state:not(.ui-icon-disabled)', function (e)
            {
                e.stopPropagation();
                e.preventDefault();

                var id = $(this).data('id'),
                    is_enable = Number($(this).data('state')),
                    name = $(this).data('name');

                $handle.setActivityState([id], name, is_enable);
            });
            return this;
        },
        item_rule: function(val, row)
        {

            var rule_html = '';

            var type = typeof(val);

            if((type == 'object' && val.length<=0 )||(type == 'string'))
            {
                rule_html = '<p>' + __('未设置规则') + '</p>';

            }
            else
            {
                rule_html = $handle.rule_html(val, row, row.activity_type_id)
            }
            return rule_html;
        },
        rule_html: function (val, row, activity_type_id) {

            var rule_html = '';
            if (activity_type_id == StateCode.ACTIVITY_TYPE_LIMITED_DISCOUNT) {
                for (var i=0;i<val.discount.length ;i++) {
                    var discount_item = val.discount[i];
                    rule_html += '<div>';

                    if( row.item[discount_item.item_id] ){
                        rule_html += row.item[discount_item.item_id].product_item_name + '&nbsp;&nbsp;&nbsp;&nbsp;原价:￥' + row.item[discount_item.item_id].item_unit_price + ',折扣价:￥' + discount_item.price;
                        rule_html += '</div>';
                    }

                }
            }

            if (activity_type_id == StateCode.ACTIVITY_TYPE_BARGAIN) {
                rule_html += '<div>' + "购买活动商品：</div>";
                for(var i=0;i<val.requirement.buy.item.length;i++) {
                    var item_id = val.requirement.buy.item[i];
                    if( row.item[item_id] ){
                        rule_html += '<div>' + row.item[item_id].product_item_name + "</div>";
                    }

                }

                for(var j=0;j<val.rule.length; j++) {
                    rule_html += '满' + val.rule[j].total + '元,可换购最多'+ val.rule[j].max_num +'件以下优惠商品:';
                    for (var id in val.rule[j].item) {
                        if(row.item[id])
                            rule_html += '<div>' + row.item[id].item_name+ '&nbsp;&nbsp;&nbsp;&nbsp;原价:￥' + row.item[id].item_market_price + ',折扣价:￥' + val.rule[j].item[id] + "</div>";
                    }
                }
                rule_html += '</div>';
            }

            if (activity_type_id == StateCode.ACTIVITY_TYPE_REDUCTION) {
                rule_html += '<div>' + "购买活动商品消费：</div>";

                for(var j=0;j<val.rule.length; j++) {
                    rule_html += '<div>满' + val.rule[j].total + '元,可立减¥'+ val.rule[j].max_num +'</div>';
                }
                rule_html += '</div>';
            }


            if (activity_type_id == StateCode.ACTIVITY_TYPE_GIFT) {
                rule_html += '<div>' + "购买活动商品消费：</div>";

                for(var j=0;j<val.rule.length; j++) {
                    rule_html += '<div>满' + val.rule[j].total + '元,可最多赠送活动商品'+ val.rule[j].max_num +'件</div>';
                }
                rule_html += '</div>';
            }


            if (activity_type_id == StateCode.ACTIVITY_TYPE_VOUCHER) {
                rule_html += '<div>';
                if (row.activity_rule.requirement.points.needed) {
                    rule_html +='参与类型:积分兑换</div><div>';
                    rule_html += '花费' + val.requirement.points.needed + "积分，";
                }else {
                    if(row.activity_type=="1")
                    {
                        rule_html +='参与类型:免费参与</div><div>';
                    }else if(row.activity_type=="3")
                    {
                        rule_html +='参与类型:购买参与</div><div>';
                    }
                }
                rule_html += '可兑换优惠券：</div><div>';
                rule_html += '满' + val.requirement.buy.subtotal + '减' + val.voucher_price + "(共" +val.voucher_quantity + "张)";
                rule_html += '</div>';
            }
            if (activity_type_id == StateCode.ACTIVITY_TYPE_CUTPRICE) {
                rule_html += '<div>';
                rule_html += '砍一刀价格：'+row.activity_rule.cut_down_fixed_price+'</div><div>';
                rule_html += '分享再砍一刀价格：：'+row.activity_rule.cut_down_share_fixed_price+'</div><div>';
                rule_html += '</div>';
            }

            if (activity_type_id == StateCode.ACTIVITY_TYPE_RED_ENVELOPES) {
                rule_html += '<div>';
                rule_html += '消费满：'+val.requirement.buy.subtotal +'</div><div>';
                rule_html += '红包可抵消：：'+val.redenvelopes_price +'</div><div>';
                rule_html += '</div>';
            }
            if (activity_type_id == StateCode.ACTIVITY_TYPE_STORE_ENVELOPES) {
                rule_html += '<div>';
                if (row.activity_rule.requirement.points.needed) {
                    rule_html += '花费' + val.requirement.points.needed + "积分，";
                }
                rule_html += '可兑换红包：</div><div>';
                rule_html += '满' + val.requirement.buy.subtotal + '减' + val.voucher_price + "(共" +val.voucher_quantity + "张)";
                rule_html += '</div>';
            }

            return rule_html;
        }
        ,
        item_name: function(val, row)
        {
            var item_name = '';

            var type = typeof(val);

            if((type == 'object' && val.length<=0 )||(type == 'string'))
            {
                item_name = '<p>请选择商品</p>';

            }
            else
            {
                for(var i in row.item)
                {
                    item_name += '<p>';
                    item_name += row.item[i].product_item_name;
                    item_name += '</p>';
                }

                if (row.activity_type_id == StateCode.ACTIVITY_TYPE_GROUPBUY_STORE)
                {
                    item_name += '<p>';
                    item_name += row.activity_rule.product_name;
                    item_name += '</p>';
                }

            }
if(item_name.length>30){item_name=item_name.substring(0,30)+"...<br/><em style='text-decoration: underline !important;margin: 0 5px;color: #5264B3 !important;' >更多...</em>"}

            return item_name;

        },

        showItems : function (val, row, index)
        {
            if(!val){
                val = "请选择活动商品";
            }

            // var html = '<a class="choose-item-chosebox" href="javascript:void(0)" style="word-wrap:break-word;white-space:pre-wrap;"  data-pos="' + (opt.pos-1) + '" data-id="' + row.id + '" >'+$handle.item_name(val, row)+'</a>';

            if(row.activity_type_id == StateCode.ACTIVITY_TYPE_FLASHSALE)
            {

            }else{
                var res = row.activity_rule.item_name;
                return res;
            }


        },

        showRule : function (val, row, index)
        {
            if(!val){
                val = "请设定规则";
            }
            if(row.activity_type_id == StateCode.ACTIVITY_TYPE_FLASHSALE)
            {
                return row.activity_remark;
            }else{
                var html = $handle.item_rule(val, row);
                return html;
            }
            //var html = '<a class="set-rule-chosebox" href="javascript:void(0)" style="word-wrap:break-word;white-space:pre-wrap;"  data-pos="' + (opt.pos-1) + '" data-id="' + row.id + '" >'+$handle.item_rule(val, row)+'</a>';

        },
        statusFormatter: function(val, row, index) {
            var text = val == 1001 ? __('否') : __('是');
            var cls = val == 1001 ? 'label-default' : 'label-success';
            return '<span class="set-status-store label ' + cls + '" data-enable="' + val + '" data-id="' + row.id + '">' + text + '</span>';
        },
        //修改状态
        setStatus: function(id, is_enable) {
            if (!id) {
                return;
            }
            $.dialog.confirm(__('请确认是否更改状态？'), function () {
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=sns&ctl=Store_ActivityBase&met=enableActivity&typ=json', {
                    activity_id: id,
                    activity_new_user: is_enable
                }, function (data) {
                    if (data && data.status == 200) {
                        parent.Public.tips({
                            content: __('状态修改成功！')
                        });
                        $('#grid').jqGrid('setCell', id, 'activity_new_user', is_enable);
                    } else {
                        parent.Public.tips({
                            type: 1,
                            content: __('状态修改失败！') + data.msg
                        });
                    }
                });
            });
        },
        //修改状态
        setActivityState: function (ids, name, is_enable)
        {
            if (!ids)
            {
                return;
            }

            var $handle = this;
            var send_data =  {}
            send_data[$handle.$priKey] = ids;
            send_data[name]         = Number(is_enable);

            //通用设置
            send_data['enable_name']       = name;
            send_data['enable_id']         = $handle.$priKey;


            $.dialog.confirm(__('请确认是否更改状态？'), function ()
            {
                Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=sns&ctl=Store_ActivityBase&met=editState&typ=json', send_data, function (data)
                {
                    if (data && data.status == 200)
                    {
                        parent.Public.tips({content: __('状态修改成功！')});
                        //$grid.trigger("reloadGrid");

                        for (var i = 0; i < ids.length; i++)
                        {
                            var id = ids[i];

                            //$handle.$grid.jqGrid('setCell', id, name, is_enable);
                            var o = $handle.getRowData(id);
                            o['activity_state'] = data.data.activity_state;
                            $grid.bootstrapTable("updateByUniqueId", {id:id, row:o});
                            //涉及到操
                            //涉及到操作，全部重绘
                            /*var gridData = $handle.$grid.data('gridData');
                            if (!gridData) {
                                gridData = {};
                                $handle.$grid.data('gridData', gridData);
                            }

                            var rowData = gridData[id];
                            //rowData['operate'] = null;
                            //rowData[name] = send_data[name];

                            $handle.$grid.jqGrid('setRowData', id, rowData);*/
                        }
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: __('状态修改失败！') + data.msg});
                    }
                });
            });
        }
    });

    {
        var $col_model = [{
            field: "activity_item_id",
            title: __("序号"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "activity_title",
            title: __("活动标题"),
            classes: "",
            align: "center",
            visible: true
        }, {
            field: "product_name",
            title: __("活动商品"),
            classes: "",
            align: "center",
            visible: true,
            formatter:function(val, row, index) {
                var product = "<a href='/?ctl=Product&met=detail&item_id=" + row.item_id + "' target='_blank'>"+val+"</a>";
                return product;
            }
        },{
            field: "activity_starttime",
            title: __("开始时间"),
            classes: "",
            align: "center",
            visible: true,
           //formatter:$handle.showRule
        }, {
            field: "activity_endtime",
            title: __("结束时间"),
            classes: "",
            align: "center",
            visible: true,
            //formatter:$handle.showRule
        }, {
            field: "activity_state",
            title: __("活动状态"),
            classes: "",
            align: "center",
            visible: true,
            formatter:function(val, row, index) {
                var name = 'activity_state';
                var r = {
                    "0": '<span class="set-state label label-success" data-name="' + name + '" data-enable="' + val + '" data-state="1" data-id="' + row.id + '">未开启</span>',
                    "1": '<span class="set-state label label-success" data-name="' + name + '" data-enable="' + val + '" data-state="3" data-id="' + row.id + '">正常</span>',
                    "2": '<span class="set-state label label-default ui-icon-disabled" data-name="' + name + '" data-enable="' + val + '" data-state="0" data-id="' + row.id + '">已结束</span>',
                    "3": '<span class="set-state label label-default" data-name="' + name + '" data-enable="' + val + '" data-state="0" data-id="' + row.id + '">管理员关闭</span>',
                    "4": '<span class="set-state label label-default" data-name="' + name + '" data-enable="' + val + '" data-state="0" data-id="' + row.id + '">商家关闭</span>'
                };
                return r[val];
            }
        }, {
            field: "activity_creattime",
            title: __("商品数据"),
            classes: "",
            align: "center",
            visible: true,
            formatter:function(val, row, index) {
                var view = "<a href='/?ctl=Product&met=detail&item_id=" + row.item_id + "' target='_blank'>查看</a>";
                return view;
            }
        }];
        $col_model.push({
            field: "store_id",
            title: "操作",
            align: "center",
            width: 120,
            visible: true,
            formatter:function(val, row, index) {
                var html_con = '<div class="operating" data-id="' + row.id + '"> <a href="javascript:;" " class="btn-editone" data-toggle="tooltip" title="编辑" data-original-title="编辑">编辑</a> <a href="javascript:;"" class="btn-delone" data-toggle="tooltip" title="删除" data-original-title="删除">删除</a><a href="javascript:;" " class="btn-editone" data-toggle="tooltip" title="下架" data-original-title="下架">下架</a></div>';
                return   html_con;
            }
        });

    }

    $handle.init($grid, $form, 'activity_item_id', 'Store_ActivityBase3', 'sns');


    var activity_type_id = t['activity_type_id'];
    var $opt = {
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
        $handle.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
    }

    //manage
    if (frameElement && frameElement.api) {
        //var curRow, curCol, curArrears;
        var api = frameElement.api;

        //console.log(api);
        $handle.initPopBtns(api, {
            fields: {},
        });

        $handle.initField(api.data.rowData || {}).initState();
    }

    function init_grid_buy_item()
    {
        var $grid = $("#grid_buy_item");
        var itemInfo = [];

        if ($grid.length > 0)
        {

            var $handle_item = $.extend(handle, {

            });

            $handle_item.init($('#grid_buy_item'), $form, 'activity_id','Store_ActivityBase');

            var w = $('.form-section.col-sm-12').width();

            if ($grid.length > 0) {

                if (frameElement && frameElement.api) {
                    //var curRow, curCol, curArrears;
                    var api = frameElement.api;
                    var activity_id = api.data.rowData.activity_id;

                    $.ajax({
                        type: "post",

                        url: SYS.CONFIG.index_url + '?mdu=sns&ctl=Store_ActivityBase&met=listBuyItem&typ=json',
                        data: {activity_id:activity_id},
                        dataType: "json",

                        success: function(data){

                            itemInfo = data.data;
                        }
                    });



                    var t = Public.urlParam();
                    //grid bill item
                    var $col_item_model = [{
                        field: "operate",
                        title: __("操作"),
                        align: "center",
                        visible: true,
                        formatter: $handle_item.operNewFormatter
                    },  {
                        field: "item_id",
                        title: __("商品编码"),
                        classes: "",
                        align: "center",
                        visible: true
                    }, {
                        field: "item_name",
                        title: __("商品名称"),
                        classes: "",
                        align: "center",
                        visible: true
                    }, {
                        field: "item_price",
                        title: __("价格"),
                        cellEdit: false,
                        classes: "",
                        align: "center",
                        visible: true
                    },];

                    var $opt = [];

                    $opt = {
                        url:null,
                        data: itemInfo,
                        datatype: 'local',
                        colModel: $col_item_model,
                        cellEdit: true,
                        width: w,
                        height: 200,
                        loadComplete: function (response)
                        {
                        },
                        gridComplete: function() {
                            //②在gridComplete调用合并方法
                            var gridName = "item_id";
                            //Merger(gridName, 'item_id');
                            //Merger(gridName, 'product_name');
                        }

                    };


                }

                $handle_item.initDom().initEvent().initGrid($col_model, $opt).initGridEvent();
                //if(api.data.oper != 'add')
                //{
                //    var t = Public.urlParam();
                //
                //    $handle_item.$dialogData['po_id'] = t['po_id'];
                //    $handle_item.$dialogData['po_checked'] = t['po_checked'];
                //}


            }
        }
    }

    // setTimeout(init_grid_buy_item, 200);
})
