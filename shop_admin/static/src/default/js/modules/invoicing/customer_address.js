address_row = {};
;$(function(){
    $('#submit-btn').on('click',function () {
        var params = $("form").serialize();
        params.district_ids
        Public.ajaxGet(SYS.CONFIG.index_url + "?mdu=seller&ctl=User_DeliveryAddress&met=save&typ=json", params, function(res){

            if(res.status === 200) {
                Public.tips({content : res.msg});
                address_row = res.data;
            }
            else
            {
                Public.tips({type: 1, content : res.msg});
            }
        });
    })

});