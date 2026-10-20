;(function (factory) {
    if (typeof define === "function" && define.amd) {
        // AMD模式
        define(["jquery"], factory);
    } else {
        // 全局模式
        factory(jQuery);
    }
}(function ($) {
    
     function productCheckbox(that,item_id,product_name){
    if($(that).is(':checked')){
    product_data = {};
    product_data.item_id = item_id;
    product_data.num  = 1;
    product_data.product_name = product_name;
    if($.inArray(item_id,product_ids) !== -1){

}else{
    product_arr.push(product_data);
    product_ids.push(item_id)
}


    console.log(product_arr)

}else{
    console.log(product_arr);
    product_arr = $.grep(product_arr, function (index,value) {
    return index.item_id != item_id
});
    product_ids = $.grep(product_ids, function (index,value) {
    return index != item_id

});

}
}
    function pageClick(page){
    var keywords = $('#keywords').val();
    console.log(page)

    productList(keywords,page)

}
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
    let product_list = data.data.items;
    if(product_list.length > 0 ){
    let html = "";
    $('.goods_list').css('display','block')
    $('.no_content').css('display','none')
    $('.goods_list').html();
    var total = data.data.total


    $('.page').html(data.data.page)
    // $('.goods_list').html(html)
    $('.goods_list').html(data.data.html)
}else{
    $('.goods_list').html('');
    $('.page').html('')
    $('.goods_list').css('display','none')
    $('.no_content').css('display','block')
}

}

}
});
}

    $(function(){
        productList('',1);
        var show = 10;
        var page = 1;
        var keywords = '';

        $('#productSelect').on('click',function(){
            setProductTable();
            $.fancybox.close();
        })


    $('.btn-search').on('click',function(){
        var keyword = $('#keywords').val();
        productList(keyword)
    })
})
    
    
    
    
}));

   

