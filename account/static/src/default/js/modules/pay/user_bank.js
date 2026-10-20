$(function () {
    function loadWithdraw() {
        $('#J_userBankTable').DataTable({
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

            "sAjaxSource" : SYS.CONFIG.index_url + '?mdu=pay&ctl=Index&met=userBank&typ=json',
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

                {"data": "bank_name"},
                {"data": "user_bank_card_code"},
                {"data": "user_bank_card_name"},
                //{"data": function ( data, type, full, meta ) {
                //    var r = {
                //        "1": "已审核",
                //        "0": "未审核"
                //    };
                //
                //    var d = typeof r[data.withdraw_state] == 'undefined' ? '' : r[data.withdraw_state];
                //    return '<span class="badge badge-dark">' + d + '</span>';
                //}},
                {"data": function ( data, type, full, meta ) {
                    return '<a class="badge badge-dark remove" data-id="'+data.user_bank_id+'">删除</a>';
                }}
            ]
        });
    }
    loadWithdraw();

    $(document).on('click', '#addUserBank', function(e) {
        e.preventDefault();
        var that = $(this);
        var form = $('#userBank-form');
        $('#password').attr('type', 'password').val("");
        $('#withdraw_mobile').attr('type', 'number');
        form.stop().toggle('normal', function () {
            if (form.css('display') == 'none'){
                that.html('添加银行卡');

            } else {
                that.html('点击关闭');
            }
        });
    });

    function submitUserBank() {
        $('#bank_name').attr('value',$("#bank_id option:selected").text());
        var form_data = $('#userBank-form').serializeArray();
        $.request({
            type: "post",
            url: SYS.CONFIG.account_url + '?mdu=pay&ctl=Index&met=addUserBank&typ=json',
            data:form_data,
            dataType: "json",
            success:function(result){
                if(result.status==200){
                    $('#userBank-form')[0].reset();
                    Public.tipMsg(result.msg);
                    window.location.href = SYS.CONFIG.account_url + '?mdu=pay&ctl=Index&met=userBank';
                } else {
                    Public.tipMsg(result.msg);
                }
            }
        });
    }

    $(document).on('click', "#J_submit", function(e) {
        e.preventDefault();

        e.preventDefault();
        var mobile = $('#user_bank_card_mobile').val();
        var reg = /^1[34578]\d{9}$/;
        if (!reg.test(mobile)){
            Public.tipMsg('手机号码格式不正确');
            return false;
        }
        var name = $("#user_bank_card_name").val();
        var han = /^[\u4e00-\u9fa5]+$/;
        /*if (!han.test(name)) {
            Public.tipMsg('持卡人姓名格式不正确');
            return false;
        }*/
        var address = $('#user_bank_card_address').val();
        /*if (!han.test(address)) {
            Public.tipMsg('开户支行格式不正确');
            return false;
        }*/
        var card = $('#user_bank_card_code').val();
        var veriry = /^\d{16}|\d{19}$/;
        /*if (!veriry.test(card)) {
            Public.tipMsg('银行卡号格式不正确');
            return false;
        }*/
    
        submitUserBank();
    });

    $(document).on('click', "#A_submit", function(e) {
        e.preventDefault();
        var mobile = $('#user_bank_card_mobile').val();
        var reg = /^1[34578]\d{9}$/;
        if (!reg.test(mobile)){
            Public.tipMsg('手机号码格式不正确');
            return false;
        }
        var name = $("#user_bank_card_name").val();
        var han = /^[\u4e00-\u9fa5]+$/;
        if (!han.test(name)) {
            Public.tipMsg('持卡人姓名格式不正确');
            return false;
        }

        var card = $('#user_bank_card_code').val();
        var veriry = /^\d{16}|\d{19}$/;
        if (!veriry.test(card)) {
            Public.tipMsg('银行卡号格式不正确');
            return false;
        }

        $('#bank_name').attr('value',$("#bank_id option:selected").text());
        var form_data = $('#userBank-form').serializeArray();
        $.request({
            type: "post",
            url: SYS.CONFIG.account_url + '?mdu=pay&ctl=Index&met=addUserBank&typ=json',
            data:form_data,
            dataType: "json",
            success:function(result){
                console.log( result )
                if(result.status==200){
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
                                        url: SYS.CONFIG.account_url + '?mdu=pay&ctl=Index&met=bindUserBank&typ=json',
                                        data: {
                                            phone: mobile,
                                            tranceNum: result.data.tranceNum,
                                            verificationCode: value
                                        },
                                        dataType: 'json',
                                        success: function (result) {
                                            if (result.status == 200) {
                                                window.location.href = SYS.CONFIG.account_url + '?mdu=pay&ctl=Index&met=userBank';
                                            } else {
                                                Public.tipMsg(result.msg);
                                            }
                                        }
                                    });
                                }
                            });
                    });
                    $('#userBank-form')[0].reset();
                } else {
                    Public.tipMsg(result.msg);
                }
            }
        });
    });

    $(document).on('click', ".remove", function(e) {
        var id = $(this).data('id');
        $.ajax({
            type: "post",
            url: SYS.CONFIG.account_url + '?mdu=pay&ctl=Index&met=removeUserBank&typ=json',
            data:{id:id},
            dataType: "json",
            success:function(result){
                if(result.status==200){
                    Public.tipMsg(result.msg);
                    window.location.href = SYS.CONFIG.account_url + '?mdu=pay&ctl=Index&met=userBank';
                } else {
                    Public.tipMsg(result.msg);
                }
            }
        });
    });



});
