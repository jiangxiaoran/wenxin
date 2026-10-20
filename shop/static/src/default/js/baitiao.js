

$("#confirmbtn").click(function(){

    var url = SYS.CONFIG.index_url + "?ctl=User_Baitiao&met=editinfo&typ=json";


    var  params = $("#seperator-form").serialize();

    Public.tipMsg('确认提交吗？', function(){
        $.ajax({
            type: "POST",
            url: url,
            data:params,
            dataType:'json',
            async: false,
            error: function(data) {

            },
            success: function(data) {



                if (data.status == 200)
                {


                    setTimeout(function (){

                        window.location.href = SYS.CONFIG.index_url + "?ctl=User_Baitiao&met=index&typ=e";

                    }, 3000 )

                    Public.showInfoModal(data.msg);
                }
                else
                {

                    alert(data.msg);

                    Public.showInfoModal(data.msg);
                }
            }
        });
    });





});

// 变换事件
$(".backname").change(function(){

    var bankcode = $(this).find("option:selected").attr("bankcode");
    $("#bankcode").val(bankcode);

});



// 线下还款

$(document).on("click","#offpay",function () {

    var editid = $(this).attr("editid");
    var url =  SYS.CONFIG.index_url + '?ctl=User_Baitiao&met=offpaycash&typ=e&editid=' + editid ;
    window.location = url;

})
// 在线还款
$(document).on("click","#onlinepay",function () {
    var editid = $(this).attr("editid");
    var url =  SYS.CONFIG.index_url + '?ctl=User_Baitiao&met=onlinepaycash&typ=e&editid=' + editid ;
    window.location = url;
})

// 提交还款凭证

$("#offpayconfirmbtn").click(function(){

    var url = SYS.CONFIG.index_url + "?ctl=User_Baitiao&met=offpayconfirm&typ=json";


    var  params = $("#offpayconfirmform").serialize();

    Public.tipMsg('确认提交吗？', function(){
        $.ajax({
            type: "POST",
            url: url,
            data:params,
            dataType:'json',
            async: false,
            error: function(data) {

            },
            success: function(data) {
                alert(data.msg);
                if (data.status == 200)
                {
                    var url = SYS.CONFIG.index_url + "?ctl=User_Baitiao&met=index&action=";
                    window.location.href = url;


                    Public.showInfoModal(data.msg);
                }
                else
                {
                    Public.showInfoModal(data.msg);
                }


            }
        });
    });





});


// 验证是输入的是否为数字
function checkRate(nubmer) {
    var re = /^[0-9]+.?[0-9]*/;//判断字符串是否为数字//判断正整数/[1−9]+[0−9]∗]∗/
    if (!re.test(nubmer)) {
       return false ;
    }
    return true ;
}



// 计算利息 和 本金的东西
$("#bashcash").blur(function(){
    // 利率
var userates = $(this).attr("userates");
var bashcash = $(this).val();// 本金
var useday = $(this).attr("useday");

if(bashcash*1 >=0){

}else{
    return false ;
}
var f = checkRate(bashcash);
if(f){
}else{
    return false ;
}

var intervalcash = bashcash * userates * useday;

var record_total = bashcash*1  + intervalcash*1 ;

    record_total = record_total.toFixed(2); //
$("#record_total").val(record_total);
    intervalcash = intervalcash.toFixed(2); //
$("#intervalcash").val(intervalcash);


});

$("#bashcash").blur();









