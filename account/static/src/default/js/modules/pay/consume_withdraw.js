$(function () {
    function loadWithdraw() {
        $('#J_withdrawTable').DataTable({
            "language": {
                "lengthMenu": "每页 _MENU_ 条记录",
                "zeroRecords": "没有找到记录",
                "info": "第 _PAGE_ 页 ( 总共 _PAGES_ 页 )",
                "infoEmpty": "无记录",
                "infoFiltered": "(从 _MAX_ 条记录过滤)",
                "search": "搜索",

                /**
                 * Pagination string used by DataTables for the built-in pagination
                 * control types.
                 *  @namespace
                 *  @name DataTable.defaults.language.paginate
                 */
                "paginate": {
                    "first": "第一页",
                    "last": "最后一页",
                    "next": "下一页",
                    "previous": "上一页"
                }

            },
            "bFilter" : false,
            "bSort" : false,
            "bLengthChange": false,

            "processing": true,
            "serverSide": true,

            "sAjaxSource" : SYS.CONFIG.index_url + '?mdu=pay&ctl=Index&met=consumeWithdraw&typ=json',
            //服务器端，数据回调处理
            "fnServerData" : function(url, data, fnCallback) {
                $.ajax({
                    "dataType" : 'json',
                    "type" : "post",
                    "url" : url,
                    "data" : data,
                    "success" : function(resp){
                        var o = {};
                        o['data'] = resp.data.items;
                        o['recordsTotal'] = resp.data.total;
                        o['recordsFiltered'] = resp.data.records;
                        fnCallback(o);
                    }
                });
            },

            "columns": [
                //{"data": "consume_trade_id"},
                //{"data": "trade_title"},
                {"data": "withdraw_id"},
                {"data": "withdraw_amount"},
                {"data": "withdraw_time"},
                {"data": function ( data, type, full, meta ) {
                        var r = {
                            "2": "申请中",
                            "1": "已审核",
                            "0": "未通过"
                        };

                        var d = typeof r[data.withdraw_state] == 'undefined' ? '' : r[data.withdraw_state];
                        return '<span class="badge badge-dark">' + d + '</span>';
                    }},
                {"data": "withdraw_desc"}
                //{"data": "trade_pay_time"}
            ]
        });
    }
    loadWithdraw();
    $(document).on('click', '#J_addWithdraw', function(e) {
        e.preventDefault();
        var that = $(this);
        var form = $('#withdraw-form');
        $('#password').attr('type', 'password').val("");
        $('#withdraw_mobile').attr('type', 'number');
        form.stop().toggle('normal', function () {
            if (form.css('display') == 'none'){
                that.html('申请提现');

            } else {
                that.html('关闭申请');
            }
        });
        /*if (form.hasClass('hide')){
            form.removeClass('hide');
            $(this).html('关闭申请');
        } else {
            form.addClass('hide');
            $(this).html('申请提现');
        }*/

    });

    $(document).on('change', "#withdraw_bank", function(e) {
        var id = $(this).val();
        $.ajax({
            type: "post",
            url: SYS.CONFIG.account_url + '?mdu=pay&ctl=Index&met=getUserBank&typ=json',
            data:{id:id},
            dataType: "json",
            success:function(result){
                if(result.status==200){
                    $('#withdraw_account_no').val(result.data.user_bank_card_code);
                    $('#withdraw_account_name').val(result.data.user_bank_card_name);
                    $('#withdraw_mobile').val(result.data.user_bank_card_mobile);
                } else {
                    return;
                }
            }
        });
    });

    $(document).on('click', "#J_submit", function(e) {
        e.preventDefault();
        submitWithdraw();
    });

    $(document).on('click', "#Allinpay_submit", function(e) {
        e.preventDefault();
        submitAllinpayWithdraw();
    });


    function checkFormData(params)
    {
        for (var i in params) {
            if (params[i].name == "withdraw_amount") {
                if (parseFloat(params[i].value) > parseFloat($('#user_money_amount').data("value"))) {
                    Public.tipMsg(__("提现金额超过余额！"));
                    return false;
                }
            }
        }
        return true;
    }

    function submitWithdraw() {
        var form_data = $('#withdraw-form').serializeArray();

        if (checkFormData(form_data)) {
            $.request({
                type: "post",

                url: SYS.URL.pay.consume_withdraw_add,

                data:form_data,

                dataType: "json",
                success:function(result){
                    if(result.status==200){
                        $('#withdraw-form')[0].reset();
                        Public.tipMsg('已提交提现申请！');
                    }else{
                        if(result.status==230){
                            Public.tipMsg(__('提现失败，请前往实名认证？'),function () {
                                window.location.href = SYS.URL.account.certificate;
                            });
                        }else{
                            Public.tipMsg(result.msg);
                        }
                    }
                }

            });
        }


    }

    function submitAllinpayWithdraw() {
        var form_data = $('#withdraw-form').serializeArray();
        if (checkFormData(form_data)) {
            $.request({
                type: "post",

                url: SYS.URL.pay.consume_withdraw_add,

                data:form_data,

                dataType: "json",
                success:function(result){
                    if(result.status==200){
                        $('#withdraw-form')[0].reset();
                        //Public.tipMsg('已提交提现申请！');
                        payAllinpayWithdraw( result.data.bizOrderNo);
                    }else{

                        Public.tipMsg(result.msg);
                    }
                }

            });
        }


    }

    function payAllinpayWithdraw(bizOrderNo){
        layer.ready(function(){
            layer.prompt({
                    title: '输入短信验证码，并确认',
                    formType: 0,
                    closeBtn:0,
                    btn2: function(){
                        window.history.go(-1);
                    }
                },
                function(value, index, elem){
                    if( value ){
                        $.request({
                            type: 'post',
                            url: SYS.CONFIG.index_url + '?mdu=pay&ctl=Index&met=payWithdraw&typ=json',
                            data: {
                                bizOrderNo: bizOrderNo,
                                verifyCode: value
                            },
                            dataType: 'json',
                            success: function (res) {
                                if (res.status == 200) {
                                    if( res.data.payStatus == 'success' ){
                                        location.reload();
                                    } else {
                                        Public.tipMsg(res.data.payFailMessage);
                                    }
                                    //

                                } else {
                                    Public.tipMsg(res.msg);
                                }
                            }
                        });
                    }
                });
        });
    }

});
