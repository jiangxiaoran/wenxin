if ('undefined' == typeof window.SS)
{
    window.SS = {};
}
;(function(t){
    productList('',1);

    var page = 1;
    var keywords = '';
    function productList(keywords,page) {
        var data = {keywords: keywords,page:page};
        $.ajax({
            type: "POST",
            url: SYS.CONFIG.index_url + '?ctl=User_Declare&met=productLists&typ=json',
            data: data,
            dataType: 'json',
            async: true,
            timeout: 1e4,
            error: function () {
                alert("failure");
            },

            success: function (data) {
                if (data.status == 200) {
                    console.log(data)

                }

            }
        });
    }
})