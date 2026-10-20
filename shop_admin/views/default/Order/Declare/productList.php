<style>
    .image_list .image_item{
        height: 50px;
        width: auto;
        margin: auto;
        display: block;
    }
    .shop_name {
        display: block;
        margin-bottom: 6px;
        font-size: 12px;
        color: #999;
        padding: 0 3px;
        line-height: 20px;
    }
    .input-serach{
        border: 1px solid #e13c41;
        width: 450px;
        height: 45px;
        margin-left: 30%;
        padding-left: 15px;
        display: inline-block;
        float: left
    }
    .btn-search {
        display: inline-block;
        width: 50px;

        height: 45px;
        background-color: #e13c41;
        float: left;
        background-image: url(<?=($this->img( 'header_search.png'));?>);
        background-position: center center;
        background-size: 50%;
        background-repeat: no-repeat;
        border-top-right-radius: 5px;
        border-bottom-right-radius: 5px;
    }
</style>



<div class="lists wrap clearfix">

    <div >
        <input type="text" class="input-serach" id="keywords" name="keywords" value="" style="border-right: none" placeholder="请输入关键词">
        <button  class="btn-search"></button>
    </div>
    <div class="right_goods" style="width: 100%;">


        <div class="center_column clearfix" id="center_column">

                <div id="view-product-list" class="view-product-list clearfix">
                    <ul class="goods_list">

                    </ul>
                </div>

                <div class="sortPagiBar">
                    <div class="bottom-pagination" style="float: left;margin-left: 30%">
                        <nav class="page">
                        </nav>
                    </div>
                </div>
            <div class="form-section text-center address col-xs-12" style="text-align: center" >
                <a class="btn btn-primary add"  id="productSelect"  title="<?=__('确认选择')?>" href="#" ><?=__('确认选择')?></a>
            </div>

                <div class="no_content" style="display: none"><p><?=__('对不起，对应商品分类或筛选组合下没有商品!')?></p></div>
        </div>
    </div>
</div>
<style>
    .view-product-list {
        margin-top: 80px;
        position: relative;
    }
    .right_goods .goods_list .goods_item .goods_wrap {
        width: 230px;
        padding: 10px;
        z-index: 1;
        position: relative;}

    .right_goods .goods_list .goods_item {
        width: 230px;
        float: left;
        margin-left: 10px;
        margin-bottom: 10px;
        height: 346px;
        border: 1px solid #fff;
        border-color: #e9e9e9;
        box-shadow: 0 0 2px 2px #f8f8f8;
    }
    .right_goods .goods_list .goods_item .p-name {
        height: 40px;
        margin-bottom: 8px;
        overflow: hidden;
        line-height: 20px;
        overflow: hidden;
        -o-text-overflow: ellipsis;
        text-overflow: ellipsis;
        text-align: left;
        word-break: break-all;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }
    .right_goods .goods_list .goods_item .p-price .cart {
        display: inline-block;
        width: 100px;
        text-align: center;
        color: #333;
        line-height: 30px;
        height: 30px;
        background: #FFF;
        color: #333;
        float: left;
        border: 1px solid #f12b2d;
        font-size: 12px;
        font-weight: bold;
    }
    .right_goods .goods_list .goods_item .p-price .now_price {
        display: inline-block;
        width: 100px;
        text-align: center;
        color: #FFF;
        line-height: 30px;
        height: 30px;
        background: #f12b2d;
        float: left;
        border: 1px solid #f12b2d;
    }
    .right_goods .goods_list .goods_item .p-price {
        width: 210px;
        height: 30px;
        padding-left: 5px;
    }
</style>



<?php $this->lazyJs('jquery-ui.min', true) ?>
<?php //$this->lazyJs('list') ?>

<script>
    // product_arr = [];
    function productCheckbox(that,item_id,product_name){
        if($(that).is(':checked')){
            product_data = {};
            product_data.item_id = item_id;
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
            url: SYS.CONFIG.index_url + '?ctl=Order_Declare&met=productLists&typ=json',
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
                        // $.each(product_list,function(index,item){
                        //     html += '<li class="goods_item">\n' +
                        //         '    <div class="goods_wrap">\n' +
                        //         '        <div class="p-img">\n' +
                        //         '\n' +
                        //         '            <a  class="item_link"  href="#">\n' +
                        //         '                <img class="img-responsive" src="'+item['product_image']+'" width="268" height="268"/>\n' +
                        //         '            </a>\n' +
                        //         '        </div>\n' +
                        //         '        <div class="p-name">\n' +
                        //         item['product_name']+
                        //         '        </div>\n' +
                        //         '        <div class="store-item">\n' +
                        //         item['store_name']+
                        //         '        </div>\n' +
                        //         '\n' +
                        //         '        <div class="p-price">\n' +
                        //         '            <span class="now_price"><i>¥</i><span>' +
                        //         item['product_unit_price']+
                        //         '</span></span>\n' +
                        //         '            <span class="cart add-to-cart"><a title="选择" href="#add" data-item_id="">选择</a></span>\n' +
                        //         '        </div>\n' +
                        //         '\n' +
                        //         '\n' +
                        //         '    </div>\n' +
                        //         '</li>'
                        //
                        // })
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
</script>
