

$("#confirmbtn").click(function(){

    var url = SYS.CONFIG.index_url + "?ctl=Separate_Account&met=editinfo&typ=json";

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
                    Public.showErrorModal(data.msg);
                }
                else
                {
                    Public.showErrorModal(data.msg);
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


