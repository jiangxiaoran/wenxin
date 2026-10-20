<?php //if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>

<script src='<?= $this->js('bootstrap-select', true) ?>'></script>
<script src="<?= $this->js('bootstrap-select-zh_CN', true) ?>"></script>

<link rel="stylesheet" href="<?= $this->css('plugins/citypicker/css/city-picker', true) ?>">
<script src="<?= $this->js('plugins/citypicker/js/city-picker.data', true) ?>"></script>
<script src="<?= $this->js('plugins/citypicker/js/city-picker', true) ?>"></script>
<!--<script src="--><? //= $this->js('controllers/moments/tag') ?><!--"></script>-->
<?php if (!defined('ROOT_PATH')) {
    exit('No Permission');
} ?>

<style>
    .form-section .wrapper div {
        padding-right: 0px;
    }
</style>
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

<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>

                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'><?= __('交易') ?></a>
                        </li>
                        <li>
                            <a href='javascript:;'><?= __('申报商品') ?></a>
                        </li>


                    </ol>
                </div>
                <div class='col-sm-4'>
                    <div class='title-action pull-right'>

                    </div>
                </div>
            </div>

        </section>

        <div class='content-wrap'>
            <div class='panel panel-default panel-intro'>
                <div class='panel-body pt-0'>
                    <div class="tab-content col-xs-12" style="padding: 0">
                        <div class="form-group flex-row">
                            <label class="col-2 col-form-label form-label-required"
                                   for="tag_name"><?= __('报备项目：') ?></label>
                            <div class="col-9">
                                    <select id="project_id" class="selectpicker select-text"   >
                                        <?php foreach ($data["project"] as $key => $row) { ?>
                                            <option value="<?=$row['declare_project_id']?>"><?=$row['name']?></option>
                                        <?php } ?>
                                    </select>
                            </div>

                        </div>
                        <div class="form-group flex-row">
                            <label class="col-2 col-form-label form-label-required"
                                   for="tag_name"><?= __('报备平台：') ?></label>
                            <div class="col-9">
                                <select id="platform_id" class="selectpicker select-text"   >
                                    <?php foreach ($data["platform"] as $key => $row) { ?>
                                        <option value="<?=$row['declare_platform_id']?>"><?=$row['name']?></option>
                                    <?php } ?>
                                </select>
                            </div>

                        </div>
                        <div class="form-group flex-row">
                            <label class="col-2 col-form-label form-label-required"
                                   for="title"><?= __('申报商全称：') ?></label>
                            <div class="col-8">
                                <input type="text" class="form-control" name="title" id="title"
                                       placeholder="<?= __('申报商全称') ?>" autocomplete="off"/>
                            </div>
                        </div>
                        <div class="form-group flex-row">
                            <label class="col-2 col-form-label form-label-required"
                                   for="user_name"><?= __('申报人：') ?></label>
                            <div class="col-3">
                                <input type="text" class="form-control" name="user_name" id="user_name"
                                       placeholder="<?= __('申报人') ?>" autocomplete="off"/>
                            </div>
                            <label class="col-2 col-form-label form-label-required"
                                   for="tag_name"><?= __('报备人电话：') ?></label>
                            <div class="col-3">
                                <input type="text" maxlength="11" class="form-control" name="phone" id="phone"
                                       placeholder="<?= __('报备人电话') ?>" autocomplete="off"/>
                            </div>
                        </div>
                        <div class="form-group flex-row">
                            <label class="col-2 col-form-label form-label-required"
                                   for="expected_date"><?= __('预计下单时间：') ?></label>
                            <div class="col-8">
                                <input type="text" class="form-control" name="expected_date" id="expected_date"
                                       placeholder="<?= __('预计下单时间') ?>" autocomplete="off"/>
                            </div>
                        </div>
                        <div class="form-group flex-row">
                            <label class="col-2 col-form-label form-label-required"
                                   for="expected_date"><?= __('地址：') ?></label>
                            <div class="col-8">
                                <input class="input-text form-control"
                                       data-toggle="city-picker"
                                       name="district_info" id="district_info" autocomplete="off"/>
                            </div>
                        </div>

                        <div class="form-group flex-row">
                            <label class="col-2 col-form-label form-label-required"
                                   for="address_info"><?= __('详细地址：') ?></label>
                            <div class="col-8">
                                <input type="text" class=" form-control "
                                       name="address_info"
                                       id="address_info" placeholder="详细地址"
                                       autocomplete="off">
                            </div>
                        </div>
                        <div class="form-group flex-row">
                            <label class="col-2 col-form-label form-label-required"
                                   for="address_info"><?= __('申报商品：') ?></label>
                            <a  href="javascript:;" class="btn btn-default" id="addProductDeclare" data-w="500" data-h="400"><?=__('添加申报商品')?> </a>
                        </div>

                        <div class="lists wrap clearfix" id="prodcutListDeclare" style="display: none">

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
                                        <a class="btn btn-primary add"  id="productSelect"  title="<?=__('确认选择')?>" href="javascript:void(0)" ><?=__('确认选择')?></a>
                                    </div>

                                    <div class="no_content" style="display: none"><p><?=__('对不起，对应商品分类或筛选组合下没有商品!')?></p></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group flex-row" style="margin-top: 20px">

                        </div>
                        <div class="form-group flex-row" style="margin-top: 20px">
                            <div class="col-11">
                                <table class="table1" style="width: 100%; text-align: center">
                                    <tr style="border:1px solid #c1c1c1;height: 50px">
                                        <td style="width:20%">商品id</td>
                                        <td style="width:50%">申报商品名称</td>
                                        <td style="width: 10%">商品数量</td>
                                        <td style="width: 10%;">操作</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-11">
                                <table class="table1" style="width: 100%;text-align: center"" id="table_product">

                                </table>
                            </div>


                        </div>
                        <div class="form-group flex-row">
                            <div class="col-11">
                                    <a class="btn btn-primary add " id="button"><?= __('提交') ?></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<script type="text/javascript" src="<? //= $this->js('vue.min', true) ?>"></script>
<script src="<?= $this->js('controllers/order/order_declare') ?>"></script>
<script>
    $(function () {
        $("#expected_date").datetimepicker();
    })

</script>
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


<script>



    var product_arr = [];
    var product_ids = []
    //删除不需要的申报商品
    function delProduct(item_id) {
        // $('#product_id' + item_id).remove();

        product_arr = $.grep(product_arr, function (index,value) {
            return index.item_id != item_id
        });
        var html= ''
        $.each(product_arr,function(index,item){

            html += ' <tr  style="border:1px solid #c1c1c1;height: 50px;line-height: 50px; id="product_id' + item.item_id + '">\n' +
                '                                    <td style="width:20%">' + item.item_id + '</td>\n' +
                '                                    <td style="width:50%">' + item.product_name + '</td>\n' +
                '                                    <td style="width: 10%"> <input  style="width:70%" min="1" onblur="setNumber(' + item.product_id + ',this)" type="number" value="1"></td>\n' +
                '                                    <td  style="width: 10%;"  onclick="delProduct(' + item.item_id + ')">删除</td>\n' +
                '                                </tr>'
        })
        $('#table_product').html(html);


    }

    function setNumber(item_id, that) {

        $.each(product_arr, function (index, value) {

            if (value.item_id == item_id) {
                value.num = that.value
            }
            product_arr[index] = value
        })
        console.log(product_arr);
    }

    function setProductTable(){
        let html = '';
        $.each(product_arr,function(index,item){

            html += ' <tr  style="border:1px solid #c1c1c1;height: 50px;line-height: 50px;" id="product_id' + item.item_id + '">\n' +
                '                                    <td style="width:20%">' + item.item_id + '</td>\n' +
                '                                    <td style="width:50%">' + item.product_name + '</td>\n' +
                '                                    <td style="width: 10%"> <input  style="width:70%" min="1" onblur="setNumber(' + item.item_id + ',this)" type="number" value="'+item.num+'"></td>\n' +
                '                                    <td  style="width: 10%;"  onclick="delProduct(' + item.item_id + ')">删除</td>\n' +
                '                                </tr>'
        })
        $('#table_product').html(html);
    }
    $(function () {











        var res = false;
        var res1 = false;
        var res2 = false;



        $("#user_name").blur(function () {
            if ($(this).val() == "") {
                $("#ud_name1").text("收件人不能为空");
                return false;
            } else {
                $("#ud_name1").text("");
                return true;
            }
        });
        $("#phone").blur(function () {
            var reg = /^[1][3,4,5,7,8,9,0,2,6][0-9]{9}$/;
            if (!reg.test($(this).val())) {
                $("#ud_mobile1").text("请填写正确的手机号");
                return false;
            } else {
                $("#ud_mobile1").text("");
                return true;
            }
        });

        $("#ud_address").blur(function () {
            if ($(this).val() == "") {
                $("#ud_address1").text("详细地址不能为空");
                return false;

            } else {
                $("#ud_address1").text("");
                return true;
            }
        })
        $("#button").click(function () {
            // var product_id =  $('#product_id option:selected').val();
            // console.log(product_id);

            let title = $('#title').val();
            let user_name = $('#user_name').val();
            let phone = $('#phone').val();
            let expected_date = $('#expected_date').val();
            let  district_info = $('#district_info').val();
            let  address_info = $('#address_info').val();
            let project_id = $('#project_id').val();
            let platform_id = $('#platform_id').val()
            if(!title || !user_name || !phone || !expected_date || !district_info || !address_info || product_arr.length < 0 ){
                alert("请填写信息")
                return false;
            }



            var data = {};
            data.title = title;
            data.user_name = user_name;
            data.phone = phone;
            data.expected_date = expected_date;
            data.district_info = district_info;
            data.address_info = address_info;
            data.product_id = product_arr;
            data.project_id = project_id
            data.platform_id = platform_id
            console.log(data);
            $.ajax({
                type: "POST",
                // url:SYS.URL.user.address_add,
                url: SYS.CONFIG.index_url + '?ctl=Order_Declare&met=add&typ=json',
                data: data,
                dataType: 'json',
                async: true,
                timeout: 1e4,
                error: function () {
                    alert("failure");
                },

                success: function (data) {
                    if(data.status == 200){
                        Public.tips({content: __('申报成功')})
                        // window.location.href= SYS.CONFIG.index_url + '?ctl=User_Declare&met=lists&typ=e';
                    }


                }
            });
        })


    })

</script>

<script>
    // product_arr = [];
    function productCheckbox(that,item_id,product_name){
        if($(that).is(':checked')){
            product_data = {};
            product_data.item_id = item_id;
            product_data.num = 1;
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
            return;
        })

        $('#addProductDeclare').on('click',function(){
            $('#prodcutListDeclare').css('display','block')
        })
        $('.btn-search').on('click',function(){
            var keyword = $('#keywords').val();
            productList(keyword)
        })
    })
</script>
<!--<script>-->
<!---->
<!---->
<!--    var product_arr = [];-->
<!--    var product_ids = [];-->
<!--    //删除不需要的申报商品-->
<!--    function delProduct(item_id) {-->
<!--        $('#product_id' + item_id).remove();-->
<!--        var values = $('#product_id').val()-->
<!--        arr = $.grep(values, function (value) {-->
<!--            return value != item_id;-->
<!--        });-->
<!---->
<!--        $('#product_id').val(arr)-->
<!---->
<!--        $('#product_id').selectpicker('render');-->
<!---->
<!--    }-->
<!---->
<!--    function setNumber(item_id, that) {-->
<!---->
<!--        $.each(product_arr, function (index, value) {-->
<!--            if (value.product_id == item_id) {-->
<!--                value.num = that.value-->
<!--            }-->
<!--            product_arr[index] = value-->
<!--        })-->
<!--    }-->
<!---->
<!--    function productList(category_id){-->
<!--        var data = {category_id: category_id};-->
<!--        $.ajax({-->
<!--            type: "POST",-->
<!--            // url:SYS.URL.user.address_add,-->
<!--            url: SYS.CONFIG.index_url + '?ctl=Order_Declare&met=productList&typ=json',-->
<!--            data: data,-->
<!--            dataType: 'json',-->
<!--            async: true,-->
<!--            timeout: 1e4,-->
<!--            error: function () {-->
<!--                alert("failure");-->
<!--            },-->
<!---->
<!--            success: function (data) {-->
<!--                if (data.status == 200) {-->
<!--                    console.log(data)-->
<!--                    $('#product_id').empty();-->
<!--                    let  item = data.data.items-->
<!--                    $.each(item, function (i, obj) {-->
<!--                        $('#product_id').append($('<option></option>').val(obj.product_id).text(obj.product_name));-->
<!--                    })-->
<!--                    $('#product_id').selectpicker('refresh');-->
<!--                }-->
<!---->
<!--            }-->
<!--        });-->
<!--    }-->
<!--    $(function () {-->
<!--        $(".selectpicker").selectpicker();-->
<!--        $("#product_id").selectpicker({-->
<!--            'selectedText': 'cat',-->
<!--            "container": "body"-->
<!--        });-->
<!---->
<!--        oneCategory(0);-->
<!--        productList(0);-->
<!---->
<!--        $('#one_category').on('change', function () {-->
<!--            var selectedValue = $(this).val();-->
<!--            console.log(selectedValue)-->
<!--            twoCategory(selectedValue)-->
<!--        })-->
<!---->
<!--        $('#two_category').on('change', function () {-->
<!--            var selectedValue = $(this).val();-->
<!--            console.log(selectedValue);-->
<!--            threeCategory(selectedValue)-->
<!--        })-->
<!--        $('#three_category').on('change', function () {-->
<!--            var selectedValue = $(this).val();-->
<!--            productList(selectedValue)-->
<!--        })-->
<!---->
<!---->
<!--        $('#product_id').on('change', function () {-->
<!--            var selectedValue = $(this).val();-->
<!--            var data = {item_id: selectedValue}-->
<!--            $('table_product').html();-->
<!--            var html = '';-->
<!---->
<!--            product_arr = []-->
<!--            $('#product_id').find('option').each(function () {-->
<!---->
<!--                if ($(this).is(':selected')) {-->
<!---->
<!--                    let product_id = $(this).val();-->
<!--                    let product_name = $(this).text();-->
<!--                    console.log(product_id)-->
<!--                    var arr = {product_id: product_id, product_name: product_name, num: 1}-->
<!--                    product_arr.push(arr);-->
<!---->
<!--                    html += ' <tr  style="border:1px solid #c1c1c1;text-align: center;height:50px" id="product_id' + product_id + '">\n' +-->
<!--                        '                                    <td style="width:20%">' + product_id + '</td>\n' +-->
<!--                        '                                    <td style="width:50%">' + product_name + '</td>\n' +-->
<!--                        '                                    <td style="width: 10%"> <input  style="width:70%" min="1" onblur="setNumber(' + product_id + ',this)" type="number" value="1"></td>\n' +-->
<!--                        '                                    <td  style="width: 10%;"  onclick="delProduct(' + product_id + ')">删除</td>\n' +-->
<!--                        '                                </tr>'-->
<!--                }-->
<!--            });-->
<!--            $('#table_product').html(html);-->
<!--            console.log(product_arr);-->
<!---->
<!---->
<!--        })-->
<!---->
<!--        function getProductList(category_id) {-->
<!--            var data = {category_id: category_id};-->
<!--            $.ajax({-->
<!--                type: "POST",-->
<!--                // url:SYS.URL.user.address_add,-->
<!--                url: SYS.CONFIG.index_url + '?ctl=Order_Declare&met=getCategoryList&typ=json',-->
<!--                data: data,-->
<!--                dataType: 'json',-->
<!--                async: true,-->
<!--                timeout: 1e4,-->
<!--                error: function () {-->
<!--                    alert("failure");-->
<!--                },-->
<!---->
<!--                success: function (data) {-->
<!--                    if (data.status == 200) {-->
<!--                        console.log(data)-->
<!--                        var item = data.data.item;-->
<!--                        console.log(item);-->
<!--                        $.each(item, function (i, obj) {-->
<!--                            $('#one_category').append($('<option></option>').val(obj.category_id).text(obj.category_name));-->
<!--                        })-->
<!--                        $('#one_category').selectpicker('refresh');-->
<!--                    }-->
<!---->
<!--                }-->
<!--            });-->
<!--        }-->
<!---->
<!---->
<!--        //获取一级分类-->
<!--        function oneCategory(category_id = 0) {-->
<!--            var data = {category_id: category_id};-->
<!--            $.ajax({-->
<!--                type: "POST",-->
<!--                // url:SYS.URL.user.address_add,-->
<!--                url: SYS.CONFIG.index_url + '?ctl=Order_Declare&met=getCategoryList&typ=json',-->
<!--                data: data,-->
<!--                dataType: 'json',-->
<!--                async: true,-->
<!--                timeout: 1e4,-->
<!--                error: function () {-->
<!--                    alert("failure");-->
<!--                },-->
<!---->
<!--                success: function (data) {-->
<!--                    if (data.status == 200) {-->
<!--                        console.log(data)-->
<!--                        var item = data.data.item;-->
<!--                        $.each(item, function (i, obj) {-->
<!--                            $('#one_category').append($('<option></option>').val(obj.category_id).text(obj.category_name));-->
<!--                        })-->
<!--                        $('#one_category').selectpicker('refresh');-->
<!--                    }-->
<!---->
<!--                }-->
<!--            });-->
<!--        }-->
<!---->
<!--        function twoCategory(category_id) {-->
<!--            var data = {category_id: category_id};-->
<!--            $.ajax({-->
<!--                type: "POST",-->
<!--                // url:SYS.URL.user.address_add,-->
<!--                url: SYS.CONFIG.index_url + '?ctl=Order_Declare&met=getCategoryList&typ=json',-->
<!--                data: data,-->
<!--                dataType: 'json',-->
<!--                async: true,-->
<!--                timeout: 1e4,-->
<!--                error: function () {-->
<!--                    alert("failure");-->
<!--                },-->
<!---->
<!--                success: function (data) {-->
<!--                    if (data.status == 200) {-->
<!--                        console.log(data)-->
<!--                        $('#two_category').empty()-->
<!--                        var item = data.data.item;-->
<!---->
<!--                        $('#three_category').append($('<option></option>').val(0).text('全部'));-->
<!--                        $.each(item, function (i, obj) {-->
<!--                            $('#two_category').append($('<option></option>').val(obj.category_id).text(obj.category_name));-->
<!--                        })-->
<!--                        $('#two_category').selectpicker('refresh');-->
<!--                    }-->
<!---->
<!--                }-->
<!--            });-->
<!--        }-->
<!---->
<!--        function threeCategory(category_id) {-->
<!--            var data = {category_id: category_id};-->
<!--            $.ajax({-->
<!--                type: "POST",-->
<!--                // url:SYS.URL.user.address_add,-->
<!--                url: SYS.CONFIG.index_url + '?ctl=Order_Declare&met=getCategoryList&typ=json',-->
<!--                data: data,-->
<!--                dataType: 'json',-->
<!--                async: true,-->
<!--                timeout: 1e4,-->
<!--                error: function () {-->
<!--                    alert("failure");-->
<!--                },-->
<!---->
<!--                success: function (data) {-->
<!--                    if (data.status == 200) {-->
<!--                        $('#three_category').empty()-->
<!--                        $('#three_category').append($('<option></option>').val(0).text('全部'));-->
<!--                        console.log(data)-->
<!--                        var item = data.data.item;-->
<!--                        console.log(item);-->
<!--                        $.each(item, function (i, obj) {-->
<!--                            $('#three_category').append($('<option></option>').val(obj.category_id).text(obj.category_name));-->
<!--                        })-->
<!--                        $('#three_category').selectpicker('refresh');-->
<!--                    }-->
<!---->
<!--                }-->
<!--            });-->
<!--        }-->
<!---->
<!--        var res = false;-->
<!--        var res1 = false;-->
<!--        var res2 = false;-->
<!---->
<!--        $('.selectpicker').click(function () {-->
<!--            var selected = $('#product_id').val()-->
<!--            console.log(selected)-->
<!--        })-->
<!---->
<!--        $("#user_name").blur(function () {-->
<!--            if ($(this).val() == "") {-->
<!--                $("#ud_name1").text("收件人不能为空");-->
<!--                return false;-->
<!--            } else {-->
<!--                $("#ud_name1").text("");-->
<!--                return true;-->
<!--            }-->
<!--        });-->
<!--        $("#phone").blur(function () {-->
<!--            var reg = /^[1][3,4,5,7,8,9,0,2,6][0-9]{9}$/;-->
<!--            if (!reg.test($(this).val())) {-->
<!--                $("#ud_mobile1").text("请填写正确的手机号");-->
<!--                return false;-->
<!--            } else {-->
<!--                $("#ud_mobile1").text("");-->
<!--                return true;-->
<!--            }-->
<!--        });-->
<!---->
<!--        $("#ud_address").blur(function () {-->
<!--            if ($(this).val() == "") {-->
<!--                $("#ud_address1").text("详细地址不能为空");-->
<!--                return false;-->
<!---->
<!--            } else {-->
<!--                $("#ud_address1").text("");-->
<!--                return true;-->
<!--            }-->
<!--        })-->
<!--        $("#button").click(function () {-->
<!--            // var product_id =  $('#product_id option:selected').val();-->
<!--            // console.log(product_id);-->
<!---->
<!--            let title = $('#title').val();-->
<!--            let user_name = $('#user_name').val();-->
<!--            let phone = $('#phone').val();-->
<!--            let expected_date = $('#expected_date').val();-->
<!--            let  district_info = $('#district_info').val();-->
<!--            let  address_info = $('#address_info').val();-->
<!---->
<!--            if(!title || !user_name || !phone || !expected_date || !district_info || !address_info || product_arr.length < 0 ){-->
<!--                alert("请填写信息")-->
<!--                return false;-->
<!--            }-->
<!---->
<!---->
<!---->
<!--            var data = {};-->
<!--            data.title = title;-->
<!--            data.user_name = user_name;-->
<!--            data.phone = phone;-->
<!--            data.expected_date = expected_date;-->
<!--            data.district_info = district_info;-->
<!--            data.address_info = address_info;-->
<!--            data.product_id = product_arr;-->
<!--            console.log(data);-->
<!--            $.ajax({-->
<!--                type: "POST",-->
<!--                // url:SYS.URL.user.address_add,-->
<!--                url: SYS.CONFIG.index_url + '?ctl=Order_Declare&met=add&typ=json',-->
<!--                data: data,-->
<!--                dataType: 'json',-->
<!--                async: true,-->
<!--                timeout: 1e4,-->
<!--                error: function () {-->
<!--                    alert("failure");-->
<!--                },-->
<!---->
<!--                success: function (data) {-->
<!--                    if(data.status == 200){-->
<!--                        Public.tips({content: __('申报成功')});-->
<!--                    }-->
<!---->
<!---->
<!--                }-->
<!--            });-->
<!--        })-->
<!---->
<!--    })-->
<!---->
<!--</script>-->
