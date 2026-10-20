/**
 * Created by tech1001 on 2017/8/23.
 */

// 银联二维码支付
 function dashangToggle(){
        $(".hide_box").fadeToggle();
        $(".shang_box").fadeToggle();
       
}



// 上传凭证的图片信息
function  init_upload_proff_event($dom,$){

    //start
    
    $(".picture_upload_common", $dom).each(function ()
    {
        var _this = $(this);
        var browse_button_id = $(this).attr('id');
        var browse_button_target_id = $(this).data('target');


        var init_flag =  $(this).data('hasInit');
        if (init_flag)
        {
        }
        else
        {

            //修正位置

            $(this).prepend($('<em class="pur-edit"></em>'));

            if ($(this).find('.pur-edit').length > 0)
            {
                $(this).find('.pur-edit').css({"top": ($(this).find('img').actual('height') - 30)/2 + "px", left:($(this).find('img').actual('width') - 43)/2 + "px"});

            }
            
           

            var uploader = new plupload.Uploader($.extend(upload_opt, {

                browse_button: browse_button_id,
                init: {
                    FilesAdded: function (up, files)
                    {
                      
                        uploader.start();
                    },
                    BeforeUpload:function(up,file){
                      
                    },
                    UploadProgress: function (up, file)
                    {
                        //上传中，显示进度条
                       
                    },
                    FileUploaded: function (up, file, info)
                    {
                        var data = eval("(" + info.response + ")");
                        if (data.status != 200)
                        {
                            alert(data.msg);
                            return true ;
                        }
                        
                        // 上传成功
                        _this.find('img').prop('src', data.data.url);
                        _this.find('input').val(data.data.url);
                      
                        
                       

                    },
                    Error: function (up, err)
                    {
                        if (err.code == -601)
                        {
                            alert("请上传jpg,png,gif,jpeg,zip或rar！");
                            
                        }
                         
                    }
                }
            }));

            uploader.init();

            $(this).data('hasInit', true);
        }
    })






    // end
} 




;(function (factory) {
    if (typeof define === "function" && define.amd) {
        // AMD模式
        define(["jquery"], factory);
    } else {
        // 全局模式
        factory(jQuery);
    }
}(function ($) {

    payList = {
        init: function () {
            this.loadPayList();
            this.clickEvent();
            this.checkOrderStatus();

        },
        config: {
            canPay: false,
        },
        clickEvent: function () {
            var that = this;
            
            


            // 选择余额支付
            $('body').on('click', '#select_money input[type="checkbox"]', function () {

                if ($(this).is(':checked'))
                {
                    $("#pay_password").removeClass('hide');

                    if($("#money").val()*1 >= $("#pm_money").val()*1)
                    {
                        $('.payment-list .pay_type').removeClass('selected');
                    }

                    if($('#select_offmoney input[type="checkbox"]').is(":checked")){
                        // 
                        $('#select_offmoney input[type="checkbox"]').click();
                    }
                    if($('#baitiao').is(":checked")){
                        $('#baitiao').click();
                    }


                    if($('#select_rechargecard input[type="checkbox"]').is(":checked")){
                        //
                        $('#select_rechargecard input[type="checkbox"]').click();
                    }




                }
                else
                {
                    $("#pay_password").addClass('hide');
                }
            });

            // 选择充值卡支付

            $('body').on('click', '#select_rechargecard input[type="checkbox"]', function () {

                if ($(this).is(':checked'))
                {
                    $("#payrecards_password").removeClass('hide');
                    if($('#select_money input[type="checkbox"]').is(":checked")){
                        //
                        $('#select_money input[type="checkbox"]').click();
                    }
                    $('.payment-list .pay_type').removeClass('selected');
                    if($('#select_offmoney input[type="checkbox"]').is(":checked")){
                        $('#select_offmoney input[type="checkbox"]').click();
                    }
                    if($('#baitiao').is(":checked")){
                        $('#baitiao').click();
                    }




                }
                else
                {
                    $("#payrecards_password").addClass('hide');
                }
            });


            // 选择线下付款
            
            $('body').on('click', '#select_offmoney input[type="checkbox"]', function () {

                if ($(this).is(':checked'))
                {
                    // 账户余额隐藏
                    // 在线支付去掉
                    
                    if($('#select_money input[type="checkbox"]').is(":checked")){
                        // 
                        $('#select_money input[type="checkbox"]').click();
                    }
                    $('.payment-list .pay_type').removeClass('selected');
                    $("#info_offmoney").removeClass('hide');
                    if($('#baitiao').is(":checked")){
                        $('#baitiao').click();
                    }


                    if($('#select_rechargecard input[type="checkbox"]').is(":checked")){
                        //
                        $('#select_rechargecard input[type="checkbox"]').click();
                    }



                }
                else
                {
                    $("#info_offmoney").addClass('hide');
                }




            });
            

            

            // 选择在线支付方式
            $('body').on('click', '.pay_type', function () {

                // 如果余额被选中关掉
                if ($('#pay_money').is(':checked'))
                {
                    $('#select_money input[type="checkbox"]').click();
                }
                
                // 如果线下付款被被选中关掉
                if($('#select_offmoney input[type="checkbox"]').is(":checked")){
                        // 
                    $('#select_offmoney input[type="checkbox"]').click();
                }

                if($('#baitiao').is(":checked")){
                    $('#baitiao').click();
                }


                if($('#select_rechargecard input[type="checkbox"]').is(":checked")){
                    //
                    $('#select_rechargecard input[type="checkbox"]').click();
                }


                $(this).addClass('selected').siblings('li').removeClass('selected');
                payList.config.payType = $(this).children('input').data('channel_id');
                $('#toPay').removeClass('btn-gray');

                if( $(this).children('input').val() == 'quick' ){
                    $('.cardListBox').show();
                }else{
                    $('.cardListBox').hide();
                }
            
            });

            // 银行卡支付
            $('body').on('click', '.cardList .card', function () {
                if( $(this).children('input').val() ){
                    $(this).addClass('selected').siblings('li').removeClass('selected');
                }
            });



            // 选择白条支付

            $('body').on('click', '#baitiao', function () {

                if ($(this).is(':checked'))
                {
                    // 账户余额隐藏
                    // 在线支付去掉
                    // 线下支付也去掉

                    // 账户余额去掉
                    if($('#select_money input[type="checkbox"]').is(":checked")){
                        $('#select_money input[type="checkbox"]').click();
                    }
                    // 在线支付去掉
                    $('.payment-list .pay_type').removeClass('selected');

                    // 白条去掉
                    if($('#select_offmoney input[type="checkbox"]').is(":checked")){
                        //
                        $('#select_offmoney input[type="checkbox"]').click();
                    }


                    if($('#select_rechargecard input[type="checkbox"]').is(":checked")){
                        //
                        $('#select_rechargecard input[type="checkbox"]').click();
                    }


                }
                else
                {




                }




            });

            // 选择分期事件


            $('body').on('click', '.pay-instalments-item', function () {

                $(".pay-instalments-item").removeClass("selected");
                $(this).addClass("selected");


            });




            // 确认支付的功能
            $('body').on('click', '#pay_btn', function () {
                var data = {
                    psw:'',
                    pay_sn: item_pay.order_id,
                    channel_id: $('.pay_type.selected').children('input').data('channel_id'),
                    payment_channel_code: $('.pay_type.selected').children('input').val(),
                }

                if( data.payment_channel_code == 'quick'){
                    data.bankCardNo = $('.cardList .card.selected').children('input').val();
                }

                if ($("#pay_money").is(":checked")) {
                    // 账户余额支付
                    // 所以账户密码不能为空
                    data.psw = $('#paymentPassword').val().trim() ;
                    // 验证支付密码是否填写
                    if (data.psw == '') {
                        Public.showErrorModal('请填写支付密码');
                        return false;
                    }
                    //
                    if (parseFloat($('#money').val()) < parseFloat($('#pm_money').val())) {
                        if (data.channel_id == undefined) {
                            Public.showErrorModal('请选择支付方式');
                            return false;
                        }
                        
                        Public.showErrorModal('余额不足');
                        return false ;

                    }

                    // 验证支付密码是否正确
                    $.request({
                        type: 'post',
                        url: sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", SYS.CONFIG.base_url, 'Index', 'checkPayPasswd'),
                        dataType: 'json',
                        async: false,
                        data: {password: data.psw},
                        success: function (result) {
                            if (result.status != 200) {
                                Public.showErrorModal(result.msg);
                                return false;
                            }
                            if (parseFloat($('#money').val()) < parseFloat($('#pm_money').val())) {
                                if (data.channel_id == undefined) {
                                    Public.showErrorModal('请选择在线支付方式');
                                    return false;
                                }
                            }
                            that.goToPayment(item_pay.order_id, data);
                        }
                    });
                }else if($('#select_offmoney input[type="checkbox"]').is(":checked")){
                  // 线下付款功能
                   // 验证一下付款凭证是否存在
                   var proofurl = $("#proof").val();
                   if(proofurl.length > 0 ){
                   }else{
                        Public.showErrorModal('请上传支付凭证');
                        return false;
                   }
                    
                    var payment_channel_code = $("#pay_offmoney").val();
                    var channel_id = $("#pay_offmoney").data('channel_id');

                    var  param = {};
                   param.channel_id = channel_id;
                   param.payment_channel_code = payment_channel_code;
                   param.order_id = item_pay.order_id;
                   param.proof = $("#proof").val();

                    // 线下付款的接口信息
                   $.request({
                        type: 'post',
                        url: sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", SYS.CONFIG.base_url, 'Index', 'offPay'),
                        dataType: 'json',
                        async: false,
                        data: param,
                        success: function (result) {
                            if (result.status != 200) {
                                Public.showErrorModal(result.msg);
                                return false;
                            }
                            
                        var url =sprintf("%s/index.php?ctl=%s&met=%s&typ=e", SYS.CONFIG.base_url, 'User_Order', 'index') ;  
                        Public.tipMsg(result.msg);

                        setTimeout(function(){
                            window.open(url);
                        }, 3000 );
                        
                        return true;
                           
                        }
                    });

                } else if($('#baitiao').is(":checked")){

                    // 如果是白条支付被选中，使用白条支付
                    // 分期数字
                    var periods = $(".pay-instalments  ul li.selected").find("input[name='periods']").val();
                    var password = $("#baitiaopassword").val();

                    var  param = {};
                    param.order_id = item_pay.order_id;
                    param.periods = periods;
                    param.password = password;

                    // 线下付款的接口信息
                    $.request({
                        type: 'post',
                        url: sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", SYS.CONFIG.base_url, 'Index', 'baitiaoPay'),
                        dataType: 'json',
                        async: false,
                        data: param,
                        success: function (result) {
                            if (result.status != 200) {
                                Public.showErrorModal(result.msg);
                                return false;
                            }

                            var url =sprintf("%s/index.php?ctl=%s&met=%s&typ=e", SYS.CONFIG.base_url, 'User_Order', 'index') ;
                            Public.tipMsg(result.msg);

                            setTimeout(function(){
                                window.open(url);
                            }, 3000 );

                            return true;

                        }
                    });


                  return true ;

                }else if(data.payment_channel_code == 'quick' || data.payment_channel_code == 'balance'){
                    $.request({
                        type: 'post',
                        url: SYS.CONFIG.account_url + '?mdu=pay&ctl=Index&met=pay&typ=json',
                        data: data,
                        dataType: 'json',
                        success: function (result)
                        {
                            if( result.status === 200 ){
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
                                                    url: SYS.CONFIG.account_url + '?mdu=pay&ctl=Index&met=checkPayVerify&typ=json',
                                                    data: {
                                                        bizOrderNo: result.data.data.bizOrderNo,
                                                        verifyCode: value
                                                    },
                                                    dataType: 'json',
                                                    success: function (res) {
                                                        if (res.status == 200) {
                                                            window.location.href = SYS.CONFIG.base_url + '/account/modules/pay/api/payment/allinpay/return_url.php?bizOrderNo' + result.data.data.bizOrderNo;
                                                        } else {
                                                            Public.tipMsg(res.msg);
                                                        }
                                                    }
                                                });
                                            }
                                        });
                                });
                            } else {
                                Public.showErrorModal(result.msg);
                                return false;
                            }
                        }
                    });
                }else if($("#pay_rechargecardcard").is(":checked")){
                    // 充值卡被选中
                    var data = {
                        psw:'',
                        pay_sn: item_pay.order_id,
                        payment_channel_code: $('#pay_rechargecardcard').val(),
                    }

                    data.psw = $('#paymentcardPassword').val().trim() ;
                    // 验证支付密码是否填写
                    if (data.psw == '') {
                        Public.showErrorModal('请填写支付密码');
                        return false;
                    }
                    //
                    if (parseFloat($('#moneyrechargecard').val()) < parseFloat($('#pmmoneyrechargecard').val())) {
                        if (data.payment_channel_code == undefined) {
                            Public.showErrorModal('请选择支付方式');
                            return false;
                        }

                        Public.showErrorModal('余额不足');
                        return false ;

                    }

                    // 验证支付密码是否正确
                    $.request({
                        type: 'post',
                        url: sprintf("%s/account.php?mdu=pay&ctl=%s&met=%s&typ=json", SYS.CONFIG.base_url, 'Index', 'checkPayPasswd'),
                        dataType: 'json',
                        async: false,
                        data: {password: data.psw},
                        success: function (result) {
                            if (result.status != 200) {
                                Public.showErrorModal(result.msg);
                                return false;
                            }
                            if (parseFloat($('#money').val()) < parseFloat($('#pm_money').val())) {
                                if (data.payment_channel_code == undefined) {
                                    Public.showErrorModal('请选择在线支付方式');
                                    return false;
                                }
                            }
                            that.goToPayment(item_pay.order_id, data);
                        }
                    });


                } else {
                    if (data.channel_id == undefined) {
                        Public.showErrorModal('请选择支付方式');
                        return false;
                    }
                    that.goToPayment(item_pay.order_id, data);
                }

            });

            $('body').on('click', '#J_showDetail', function () {
                if ($('#J_postInfo').hasClass('hide')) {
                    $('#J_postInfo').slideDown("slow").removeClass('hide');
                    $('.order-detail').slideUp("slow");
                } else {
                    $('#J_postInfo').slideUp("slow").addClass('hide');
                    $('.order-detail').slideDown("slow");
                }
            })



          


        },
        goToPayment: function (pay_sn, data) {
            //window.location.href
            //todo 余额支付，余额没有传递过去。
            var key = '';
            var password = data.psw;
            var pm_recharge_card = '';
            var pm_money = $('#pm_money').val();
           if($('#pay_money').is(':checked')){
              var pm_money = $('#pm_money').val();
            }else{
                     var pm_money = 0;
            }

            if($('#pay_rechargecardcard').is(':checked')){
                var pm_recharge_card = $('#pmmoneyrechargecard').val();
            }else{
                var pm_recharge_card = 0;
            }


            var payment_channel_code = data.payment_channel_code;
            var toUrl = itemUtil.getUrl(SYS.URL.pay.pay, {
                key: key,
                pay_sn: pay_sn,
                password: password,
                pm_recharge_card: pm_recharge_card,
                pm_money: pm_money,
                payment_channel_code: data.payment_channel_code
            });


            if(data.payment_channel_code == "unipay"){
                // 银联支付，请求接口。获取支付二维码信息
               
            dashangToggle() ;   

            // 防止重复请求数据信息
            var  paycode = $("#saouisao").attr("pay-code");
            if(paycode == ""){
             
            }else{
                return true ;
                 //支付方式选择
            }
           
            $.request({
                type: "POST",
                url: SYS.CONFIG.base_url + "/account.php?mdu=pay&ctl=Index&met=unipay&typ=json",
                dataType: "json",
                data: {
                    pay_sn: pay_sn,
                    payment_channel_code: data.payment_channel_code ,
                },
                timeout: 1e4,
                error: function () {
                  //   Public.showErrorModal("网络超时，请刷新重试！")
                },
                success: function (res) {
                    if(res.status == 200){
                     
                     var codeurl = res.data.codeurl ;
                     $("#saouisao").attr("src",codeurl) ;
                     $("#saouisao").attr("pay-code",codeurl);

                    }else{
                      

                      dashangToggle() ;   
                      var msg = res.msg ;
                      Public.showErrorModal(msg) ;

                    }
                
                   console.log(res);


                }
            });



              return true ;
                



            }
            
          
              window.open(toUrl);
             Public.tipMsg("操作成功", this.successPay);

        },
        successPay: function () {
            console.log(SYS.URL.user.order_index.replace('json', 'e'));
            // Location.href = SYS.URL.user.order_index.replace('json', 'e');
        },
        renderPayList: function (data) {

            data['static_url'] = SYS.CONFIG.static_url
            var app6 = new Vue({
                el: '#J_paymentBox',
                data: data,
                created:function(){

                },
                mounted:function(){
                      // 初始化上传插件
                     init_upload_proff_event($("body"),$);
                }
            })
        },
        loadPayList: function () {
            var that = this;
            //支付方式选择
            $.request({
                type: "POST",
                url: SYS.URL.pay.lists,
                dataType: "json",
                data: {
                    payment_type_id: item_pay.payment_type_id,
                    pay_sn: item_pay.order_id,
                    clientsource: "pc",
                },
                timeout: 1e4,
                error: function () {
                    Public.showErrorModal("网络超时，请刷新重试！")
                },
                success: function (res) {
                   
                    res && 200 === res.status ? that.renderPayList(res.data) : Public.showInfoModal(res.msg)
                }
            });
        },
        checkOrderStatus:function(){
           // 检查订单状态是否已经支付成功，如果成功，直接跳转到订单详情页面去。
           
           var  queryNum  = 1 ;

           var int = setInterval(function(){

               if(queryNum > 1000){
                    // 防止无限次请求数据信息
                   return false ;
               }

               // 如果选择了银联支付才成立
               // 否则不处
               var paytpe = $(".payment-body .selected input[name='payment_channel_code']").val();
               if(paytpe == "unipay"){

               }else{
                return false ;
               }            
 
              
              queryNum += 1 ;
             // 定时查询订单的状态
             
             $.request({
                type: "POST",
                url: SYS.CONFIG.base_url + "/account.php?mdu=pay&ctl=Index&met=checkOrserStatus&typ=json",
                dataType: "json",
                data: {
                    pay_sn: item_pay.order_id,
                },
                timeout: 10000000000,
                error: function () {
                   
                },
                success: function (res) {
                   
                   if(res.status == 200){

                        dashangToggle() ;
                        Public.showErrorModal('付款成功');
                        
                        setTimeout(function(){
                          
                          window.location = SYS.CONFIG.base_url + "/?ctl=User_Order&met=detail&order_id=" + item_pay.order_id ;

                        },2000);

                        return false;

                   }
                   
                }
            });






           },5000);




        },
    }

    $(function () {
        payList.init();

    });
}));


