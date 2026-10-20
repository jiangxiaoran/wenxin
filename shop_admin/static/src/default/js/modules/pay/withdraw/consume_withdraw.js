$(function() {
    var $grid = $("#table");
    var $form = $("#manage-form");

    var $query = Public.urlParam();
    var act_withdraw_state = "";
    if(typeof $query.act_withdraw_state !="undefined"){
         act_withdraw_state = $query.act_withdraw_state ;
    }
    $("#act_withdraw_state").val(act_withdraw_state);



    var $handle = $.extend(handle, {
        callbackAccess:function(e, t, i, n) {
                
                if ( "edit" == t )
                {
                    
                                //$grid.bootstrapTable("updateByUniqueId", {id:e[this.$priKey], row:e});
                                $grid.bootstrapTable("refresh");
                                i && i.$api.close()
                }
                else if( 'remove' == t ){
                    
                                // $grid.bootstrapTable("remove",this.$priKey,e.id);
                                 $grid.bootstrapTable("refresh");
                                i && i.$api.close()
                }
                else if( 'add' == t ){
                                
                                $grid.bootstrapTable("refresh");
                                // $grid.bootstrapTable("insertRow",{index:0, row:e});
                                i && i.$api.close()
                }
                else
                {
                    $grid.bootstrapTable("refresh");
                                i && i.$api.close()
                }
        },
        //确订通过审核
        review: function(row_id) {
            $.dialog.confirm(__('确定通过提现审核？'), function() {
                Public.ajaxPost(
                    //SYS.CONFIG.index_url + '?mdu=pay&ctl=Consume_Withdraw&met=enable&typ=json',
                    SYS.CONFIG.index_url + '?mdu=pay&ctl=Consume_Withdraw&met=edit&typ=json',
                    {
                        withdraw_id: row_id,
                        comment_enable: 1,
                        withdraw_state: 1,
                        enable_name:'withdraw_state',
                        enable_id:'withdraw_id',
                    },
                    function(data) {
                        if (data && data.status == 200) {
                            //$handle.$grid.bootstrapTable("remove",this.$priKey,row_id);
                            parent.Public.tips({

                                content: __('提现成功！')
                            });
                            window.location.reload();
                        } else {
                            parent.Public.tips({
                                type: 1,
                                content: __('提现失败！') + data.msg
                            });
                        }
                    });
            });
        },
        verify:function(oper, row_id,e){
            // 审核提现
            var url = SYS.CONFIG.index_url + '?mdu=pay&ctl=Consume_Withdraw&met=verifyManage&withdraw_id=' +row_id+"&typ=e";
            var title = "提现审核";
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  this.getRowData(row_id),
                    callback: this.callbackAccess
                };

            var w = this.$w;
            var h = this.$h;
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
                max: false,
                min: false,
                cache: false,
                lock: true
            });


        },
        check:function(oper, row_id,e){

            // 审核提现
            var url = SYS.CONFIG.index_url + '?mdu=pay&ctl=Consume_Withdraw&met=checkManage&withdraw_id=' +row_id+"&typ=e";
            var title = "详情";
                var data = {
                    oper: oper,
                    rowId: row_id,
                    rowData:  this.getRowData(row_id),
                    callback: this.callbackAccess
                };

            var w = this.$w;
            var h = this.$h;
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
                max: false,
                min: false,
                cache: false,
                lock: true
            });



        },
        //操作项格式化，适用于有“修改、删除”操作的表格
        operFormatter: function(val, row, index) {
            if (row.withdraw_state==2){
                var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-verify" data-toggle="tooltip" data-w="500" data-h="220" title="审核提现" data-original-title="审核提现">审核</a></div>' ;
            } else {
                var html_con = '<div class="operating" data-id="' + row.id + '"><a href="javascript:;" class="btn-check" data-toggle="tooltip"  data-w="500" data-h="220"  title="查看" data-original-title="查看">查看</a></div>' ;
            }
            return html_con;
        },
        serFormatter:function(val, row, index)
        {
             var html_con =row.withdraw_account_no.substring(1,row.withdraw_account_no.length-1);

            return html_con;
        },
        initDom:function(){
            $('#start_datetime').datepicker();
            $('#end_datetime').datepicker();

            $('#btn-rules').click(function(){
                var title = __('提现设置');
                var url = $(this).data('href');;

                parent.tab.addTabItem({
                    tabid: 'Config_withdraw-rules',
                    text : title,
                    url  : url
                });
            })

            t['withdraw_state'] && $('#withdraw_state').selectpicker('val',(t['withdraw_state']));

            return this;
        },
        initGridEvent:function(){
            var $grid = this.$grid;

            var $handle = this;

            $grid.on('click', '.operating .btn-draw', function(e) {
                e.preventDefault();

                var id = $(this).parent().data('id');

                $handle.review(id);
            });
            //审核
            $grid.on('click', '.operating .btn-verify', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
               
                handle.verify('verify', id, e);

            });
            // 查看结果
            $grid.on('click', '.operating .btn-check', function(e) {
                e.preventDefault();
                var id = $(this).parent().data('id');
        
                handle.check('check', id, e);

            });
            

           

            return this;
        },
        initField: function(rowData) {
            if (rowData.id) {
                $('#withdraw_id').val(rowData.withdraw_id).attr("readonly", "readonly");
                $('#user_id').val(rowData.user_id);
                $('#store_id').val(rowData.store_id);
                $('#order_id').val(rowData.order_id);
                $('#withdraw_amount').val(rowData.withdraw_amount);
                $('#withdraw_state').bootstrapSwitch('state', rowData.withdraw_state);
                $('#withdraw_desc').val(rowData.withdraw_desc);
                $('#withdraw_bank').val(rowData.withdraw_bank);
                $('#withdraw_account_no').val(rowData.withdraw_account_no);
                $('#withdraw_account_name').val(rowData.withdraw_account_name);
                $('#withdraw_fee').val(rowData.withdraw_fee);
                $('#withdraw_time').val(rowData.withdraw_time);
                $('#withdraw_bankflow').val(rowData.withdraw_bankflow);
                // $('#withdraw_user_id').val(rowData.withdraw_user_id);
                $('#withdraw_opertime').val(rowData.withdraw_opertime);
                $('#withdraw_mobile').val(rowData.withdraw_mobile);


                //$('#' + this.$priKey).attr("readonly", "readonly");
                //$('#' + this.$priKey).addClass('ui-input-dis');
                this.initState();
            } else {
                this.resetForm();
            }

            return this;
        },

        resetForm: function(t) {
            $('#withdraw_id').val('').attr("readonly", "readonly");
            $('#user_id').val('').attr("type", "hidden").parent().addClass('hide');
            $('#store_id').val('').attr("type", "hidden").parent().addClass('hide');
            $('#order_id').val('').attr("type", "hidden").parent().addClass('hide');
            $('#withdraw_amount').val('');
            $('#withdraw_state').val('').attr("type", "hidden").parent().addClass('hide');
            $('#withdraw_desc').val('');
            $('#withdraw_bank').val('');
            $('#withdraw_account_no').val('');
            $('#withdraw_account_name').val('');
            $('#withdraw_fee').val('');
            $('#withdraw_time').val('').attr("type", "hidden").parent().addClass('hide');
            $('#withdraw_bankflow').val('').attr("type", "hidden").parent().addClass('hide');
            $('#withdraw_user_id').val('').attr("type", "hidden").parent().addClass('hide');
            $('#withdraw_opertime').val('').attr("type", "hidden").parent().addClass('hide');
            $('#withdraw_mobile').val('');

            this.initState();

            return this;
        }
    });

    var $col_model = [{
        field: "user_id",
        title: "ID",
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "user_nickname",
        title: __("会员用户名"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "withdraw_amount",
        title: __("提现金额"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "withdraw_state",
        title: __("提现状态"),
        classes: "",
        align: "center",
        visible:true,
        formatter: function(val, row, index) {
            var r = {
                "0": __("不通过"),
                "1": __("提现通过"),
                "2": __("申请中"),
                // "0": __("申请中"),
            };
            return r[val];
        }
    },{
        field: "withdraw_bank",
        title: __("银行名称"),
        classes: "",
        align: "center",
        visible:true,
        // formatter: function(val, row, index) {
        //     var r = {
        //         "-1": __("微信收款"),
        //         "-2": __("支付宝收款"),
        //         "1001": __("中国银行"),
        //         "1002": __("农业银行"),
        //         "1003": __("工商银行"),
        //         "1004": __("建设银行"),
        //         "1005": __("邮政银行"),
        //         "1006": __("招商银行"),
        //         "1007": __("光大银行"),
        //         "1008": __("兴业银行"),
        //         "1009": __("民生银行"),
        //         "1010": __("交通银行"),
        //         "1011": __('中信银行'),
        //         "1012": __("广发银行"),
        //         "1013": __("华夏银行"),
        //         "1014": __("深圳发展银行"),
        //         "1015": __("浦发银行"),
        //         "1016": __("平安银行"),
        //         "1017": __("上海银行"),
        //     };
        //     return r[val];
        // }

    }, {
        field: "withdraw_account_no",
        title: __("银行账户"),
        classes: "",
        align: "center",
        visible:true,
         formatter: $handle.serFormatter
    }, {
        field: "user_bank_card_address",
        title: __("开户支行"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "withdraw_account_name",
        title: __("收款人姓名"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "withdraw_fee",
        title: __("提现手续费"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "withdraw_time",
        title: __("申请时间"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "withdraw_oper_username",
        title: __("操作管理员"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "withdraw_opertime",
        title: __("操作时间"),
        classes: "",
        align: "center",
        visible:true
    }, {
        field: "withdraw_mobile",
        title: __("联系手机"),
        classes: "",
        align: "center",
        visible:true
    },{
        field: "operate",
        title: __("操作"),
        align: "center",
        visible:true,
        width:120,
        formatter: $handle.operFormatter
    },];

    $handle.init($grid, $form, 'withdraw_id', 'Consume_Withdraw', 'pay');

    var t = Public.urlParam();
    // console.log(t);
    var $opt = {
        // queryParams: function(params) {
        //     return {
        //         rows:params.pageSize,
        //         page:params.pageNumber,
        //         sidx:params.sortName,
        //         sord:params.sortOrder,
        //         withdraw_state:t['withdraw_state']
        //     }
        // },
        // queryParams:{act_withdraw_state:act_withdraw_state}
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