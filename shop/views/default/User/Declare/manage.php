<!---->
<!--<script src="--><?//= $this->js('bootstrap/jquery.min')?><!-- " type="text/javascript"></script>-->
<!---->
<!---->
<!--<script src="--><?//= $this->js('bootstrap/bootstrap-datepicker.min')?><!-- " type="text/javascript"></script>-->
<!--<script src="--><?//= $this->js('bootstrap/jquery.min') ?><!-- " type="text/javascript"></script>-->

<style type="text/css">
    a.more-delivery {
        color: #ff6700;
        margin-left: 10px;
    }
    a.more-delivery:after {
        content: "\f107";
        font-family: FontAwesome;
        font-size: 17px;
        vertical-align: 0;
        font-weight: 700;
    }
    #logistics_info {
        margin-top: -10px;
        padding-top: 20px;
        z-index: 99999;
        display: none;
        position: absolute;
    }
    .pc {
        background-color: #ffffff;
        line-height: 22px;
        box-shadow: 2px 2px 2px #ECECEC;
        color: #999;
        cursor: default;
        text-align: left;
        font-size: 12px;
    }
    .p-tit {
        font-size: 14px;
        border-bottom: 1px dashed #ddd;
        margin: 0px 10px;
        padding: 3px 0;
    }
    .logistics-cont {

    }
    .logistics-cont ul {
        padding: 5px 10px;
    }
    .logistics-cont ul li {

    }
    .track-list li.first{color: red;}
    .logistics-cont ul li span {
        margin-right: 10px;
    }
</style>
<div class="uc-content">
    <div class="container columns">
        <!-- breadcrumb -->
        <div class="breadcrumb clearfix">
            <a class="home" href="<?=url('Index')?>" data-pjax="#page-container" title="<?=__('返回首页')?>"><?=__('首页')?></a>
            <span class="navigation-pipe">&nbsp;</span>
            <span class="navigation_page"><?=__('订单详情')?></span>
        </div>
        <!-- ./breadcrumb -->
    </div>
</div>

<div class="uc-content">
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- Left colunm -->
            <?php $this->userLeftWidgets(); ?>
            <!-- ./left colunm -->


            <!-- Center colunm-->
            <div class="center_column col-xs-12 col-sm-9">

                <div class="uc-content-box order-view-box">
                    <div class="box-hd">
                        <h1 class="title"><?=__('报备商品')?></h1>

                    </div>
                    <div class="box-bd">
                        <div class="uc-order-item uc-order-item-finish">

                            <div class="order-detail-info">

                                <div class="row">
                                    <div class="form-section col-xs-4">
                                        <span>报备项目</span>
                                        <select id="project_id" class="selectpicker form-control" title="报备项目">
                                            <?php foreach ($data["project"] as $key => $row) { ?>
                                                <option value="<?=$row['declare_project_id']?>"><?=$row['name']?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-section col-xs-4" style="margin-left: 20px">
<!--                                        <label class="" for="ud_name">--><?//= __('报备平台') ?><!--</label>-->
                                        <span>报备平台</span>
                                        <select id="platform_id" class="selectpicker form-control" title="报备平台">
                                            <?php foreach ($data["platform"] as $key => $row) { ?>
                                                <option value="<?=$row['declare_platform_id']?>"><?=$row['name']?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-section col-xs-12">
<!--                                        <label class="input-label" for="ud_name">--><?//= __('申报商全称') ?><!--</label>-->
                                        <span>报备供电局</span>
                                        <input type="text" class="input-text form-control" name="title" id="title"
                                               value="" placeholder="报备供电局" autocomplete="off"/>
                                        <p id="title" style="color: red;font-size: 11px;margin-top:5px;"></p>
                                    </div>
                                    <div class="form-section col-xs-4">
<!--                                        <label class="input-label" for="ud_name">--><?//= __('申报人') ?><!--</label>-->
                                        <span>公司名称</span>
                                        <input type="text" class="input-text form-control" name="user_name" id="user_name"
                                               value="<?= @$data['ud_name'] ?>" placeholder="公司名称" autocomplete="off"/>
                                        <p id="user_name" style="color: red;font-size: 11px;margin-top:5px;"></p>
                                    </div>
                                    <div class="form-section col-xs-4" style="margin-left: 35px">
<!--                                        <label class="input-label" for="ud_mobile">--><?//= __('报备人电话') ?><!--</label>-->
                                        <span>报备人电话</span>
                                        <input type="number" class="input-text form-control" pattern="^1[3-9]\d{9}$"  maxlength="11" name="phone" id="phone"
                                               value="<?= @$data['ud_mobile'] ?>" placeholder="报备人电话" autocomplete="off"/>
                                        <p id="ud_mobile1" style="color: red;font-size: 11px;margin-top:5px;"></p>
                                    </div>
                                    
                                    <div class="form-section col-xs-3" style="margin-left: 35px">
                                        <span>预计下单时间</span>
                                        <input type="date" class="form-control datepicker" data-format="Y-m-d"
                                               data-timepicker="false" name="expected_date" id="expected_date"  value=""
                                               placeholder="预计下单时间" autocomplete="off"/>
                                    </div>
            
            
                                    <div class="form-section col-xs-12">
                                        <input type="text" class="input-text form-control" data-toggle="city-picker"
                                               name="district_info" id="district_info" autocomplete="off"
                                               value="<?= @$data['district_info'] ?>"/>
                                    </div>
                                    <div class="form-section col-xs-12">
<!--                                        <label class="input-label" for="ud_address"> --><?//= __('详细地址') ?><!--</label>-->
                                        <span>详细地址</span>
                                        <input type="text" class="input-text form-control autosize" name="ud_address"
                                               id="address_info" placeholder="详细地址"
                                               autocomplete="off"><?= @$data['ud_address'] ?></input>
                                        <p id="ud_address1" style="color: red;font-size: 8px;"></p>
                                    </div>
                                    
                                    <div class="form-section col-xs-12">
                                        <span>备注</span>
                                        <input type="text" class="input-text form-control autosize" name="note"
                                               id="note" placeholder="备注"
                                               autocomplete="off"><?= @$data['note'] ?></input>
                                        <p id="note1" style="color: red;font-size: 8px;"></p>
                                    </div>

                                    <div class="form-section col-xs-12">
                                        <span>选择商品</span>
                                        <a  style="margin-left: 20%" class="fancybox  fancybox.ajax" data-type="ajax"
                                            data-src="<?=url('User_Declare', 'productList', null, '')?>"
                                            href="<?=url('User_Declare', 'productList', null, '')?>"
                                            title="选择商品" >
                                            <i class="fa fa-plus icon-plus"></i>
                                            <?=__(' 选择商品')?></a>
<!--                                        <a class="btn btn-primary add " id="button">--><?//= __('选择商品') ?><!--</a>-->

                                    </div>

                                    <div class="form-section col-xs-12">
                                        <table class="table1">
                                            <tr style="border:1px solid #c1c1c1;height: 50px;line-height: 50px;text-align: center">
                                                <td style="width:20%">商品id</td>
                                                <td style="width:50%">报备商品名称</td>
                                                <td style="width: 10%">商品数量</td>
                                                <td style="width: 10%;">操作</td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="form-section col-xs-12">
                                        <table class="table1" id="table_product">

                                        </table>
                                    </div>
                                    <div class="form-section text-center address col-xs-12" id="div">

                                        <a class="btn btn-primary add " id="button"><?= __('提交') ?></a>
                                        <!--                            <a class="btn btn-default fancybox-close" >-->
                                        <? //=__('取消')?><!--</a>-->
                                    </div>


                                </div>


                            </div>


                        </div>
                    </div>
                </div>

            </div>
            <!-- ./ Center colunm -->
        </div>
        <!-- ./row-->
    </div>
</div>


<style>
    .table1 {
        width: 100%;
        text-align: center;
    }

    .table1 tr td {
        border: 1px solid #c1c1c1;
    }
</style>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script type="text/javascript">
        //得到当前时间
        var date_now = new Date();
        // //得到当前年份
        var year = date_now.getFullYear();

        var month = String(date_now.getMonth()+1).padStart(2,'0');
        var day = String(date_now.getDate()).padStart(2,'0');

        var formate = `${year}-${month}-${day}`;

        document.getElementById('expected_date').setAttribute('min',formate);
        // //得到当前月份
        // //注：
        // //  1：js中获取Date中的month时，会比当前月份少一个月，所以这里需要先加一
        // //  2: 判断当前月份是否小于10，如果小于，那么就在月份的前面加一个 '0' ， 如果大于，就显示当前月份
        // var month = date_now.getMonth()+1 < 10 ? "0"+(date_now.getMonth()+1) : (date_now.getMonth()+1);
        // //得到当前日子（多少号）
        // var date = date_now.getDate() < 10 ? "0"+date_now.getDate() : date_now.getDate();
        // //设置input标签的max属性
        // $("#expected_date").attr("min",year+"-"+month+"-"+date);


</script>


<script>



    var product_arr = [];
    var product_ids = []
    //删除不需要的申报商品
    function delProduct(item_id) {
        // $('#product_id' + item_id).remove();

        product_arr = $.grep(product_arr, function (index,value) {
            return index.item_id != item_id
        });
        product_ids = $.grep(product_ids, function (index,value) {
            return index != item_id

        });
        var html= ''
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

    function setNumber(item_id, that) {

        $.each(product_arr, function (index, value) {
            if (value.item_id == item_id) {
                value.num = that.value
            }
            product_arr[index] = value
        })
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








        $('#product_id').on('change', function () {
            var selectedValue = $(this).val();
            var data = {item_id: selectedValue}
            $('table_product').html();
            var html = '';

            product_arr = []
            $('#product_id').find('option').each(function () {

                if ($(this).is(':selected')) {
                    let product_id = $(this).val();
                    let product_name = $(this).text();
                    var arr = {product_id: product_id, product_name: product_name, num: 1}
                    product_arr.push(arr);

                    html += ' <tr  style="border:1px solid #c1c1c1" id="product_id' + product_id + '">\n' +
                        '                                    <td style="width:20%">' + product_id + '</td>\n' +
                        '                                    <td style="width:50%">' + product_name + '</td>\n' +
                        '                                    <td style="width: 10%"> <input  style="width:70%" min="1" onblur="setNumber(' + product_id + ',this)" type="number" value="1"></td>\n' +
                        '                                    <td  style="width: 10%;"  onclick="delProduct(' + product_id + ')">删除</td>\n' +
                        '                                </tr>'
                }
            });
            $('#table_product').html(html);
            console.log(product_arr);


        })

        // function getProductList(category_id) {
        //     var data = {category_id: category_id};
        //     $.ajax({
        //         type: "POST",
        //         // url:SYS.URL.user.address_add,
        //         url: SYS.CONFIG.index_url + '?ctl=User_Declare&met=getCategoryList&typ=json',
        //         data: data,
        //         dataType: 'json',
        //         async: true,
        //         timeout: 1e4,
        //         error: function () {
        //             alert("failure");
        //         },
        //
        //         success: function (data) {
        //             if (data.status == 200) {
        //                 console.log(data)
        //                 var item = data.data.item;
        //                 console.log(item);
        //                 $.each(item, function (i, obj) {
        //                     $('#one_category').append($('<option></option>').val(obj.category_id).text(obj.category_name));
        //                 })
        //                 $('#one_category').selectpicker('refresh');
        //             }
        //
        //         }
        //     });
        // }


        //获取一级分类
        // function oneCategory(category_id = 0) {
        //     var data = {category_id: category_id};
        //     $.ajax({
        //         type: "POST",
        //         // url:SYS.URL.user.address_add,
        //         url: SYS.CONFIG.index_url + '?ctl=User_Declare&met=getCategoryList&typ=json',
        //         data: data,
        //         dataType: 'json',
        //         async: true,
        //         timeout: 1e4,
        //         error: function () {
        //             alert("failure");
        //         },
        //
        //         success: function (data) {
        //             if (data.status == 200) {
        //                 console.log(data)
        //                 var item = data.data.item;
        //                 $.each(item, function (i, obj) {
        //                     $('#one_category').append($('<option></option>').val(obj.category_id).text(obj.category_name));
        //                 })
        //                 $('#one_category').selectpicker('refresh');
        //             }
        //
        //         }
        //     });
        // }
        //
        // function twoCategory(category_id) {
        //     var data = {category_id: category_id};
        //     $.ajax({
        //         type: "POST",
        //         // url:SYS.URL.user.address_add,
        //         url: SYS.CONFIG.index_url + '?ctl=User_Declare&met=getCategoryList&typ=json',
        //         data: data,
        //         dataType: 'json',
        //         async: true,
        //         timeout: 1e4,
        //         error: function () {
        //             alert("failure");
        //         },
        //
        //         success: function (data) {
        //             if (data.status == 200) {
        //                 console.log(data)
        //                 $('#two_category').empty()
        //                 var item = data.data.item;
        //                 $('#two_category').append($('<option></option>').val(0).text('全部'));
        //                 $.each(item, function (i, obj) {
        //                     $('#two_category').append($('<option></option>').val(obj.category_id).text(obj.category_name));
        //                 })
        //                 $('#two_category').selectpicker('refresh');
        //             }
        //
        //         }
        //     });
        // }
        //
        // function threeCategory(category_id) {
        //     var data = {category_id: category_id};
        //     $.ajax({
        //         type: "POST",
        //         // url:SYS.URL.user.address_add,
        //         url: SYS.CONFIG.index_url + '?ctl=User_Declare&met=getCategoryList&typ=json',
        //         data: data,
        //         dataType: 'json',
        //         async: true,
        //         timeout: 1e4,
        //         error: function () {
        //             alert("failure");
        //         },
        //
        //         success: function (data) {
        //             if (data.status == 200) {
        //                 $('#three_category').empty()
        //                 console.log(data)
        //                 var item = data.data.item;
        //                 $('#three_category').append($('<option></option>').val(0).text('全部'));
        //                 $.each(item, function (i, obj) {
        //                     $('#three_category').append($('<option></option>').val(obj.category_id).text(obj.category_name));
        //                 })
        //                 $('#three_category').selectpicker('refresh');
        //             }
        //
        //         }
        //     });
        // }

        var res = false;
        var res1 = false;
        var res2 = false;

        $('.selectpicker').click(function () {
            var selected = $('#product_id').val()
            console.log(selected)
        })

        $("#user_name").blur(function () {
            if ($(this).val() == "") {
                $("#ud_name1").text("收件人不能为空");
                return false;
            } else {
                $("#ud_name1").text("");
                return true;
            }
        });
       /* $("#phone").blur(function () {
            var reg = /^[1][3,4,5,7,8,9,0,2,6][0-9]{9}$/;
            if (!reg.test($(this).val())) {
                $("#ud_mobile1").text("请填写正确的手机号");
                return false;
            } else {
                $("#ud_mobile1").text("");
                return true;
            }
        });*/


        $('#phone').on('input', function () {
            var reg = /^[1][3,4,5,7,8,9,0,2,6][0-9]{9}$/;
            
            if($(this).val().length < 11){
                $("#ud_mobile1").text("");
                return true;
            }
            else if($(this).val().length == 11)
            {
                if (!reg.test($(this).val())) {
                    $("#ud_mobile1").text("请填写正确的手机号");
                    return false;
                }
            } else if($(this).val().length > 11){
               
                let  value = $(this).val().slice(0, 11);
                $(this).val(value);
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
            let platform_id = $('#platform_id').val();
            let note = $('#note').val();
             
            if(!title){
                alert("请填写报备供电局")
                return false;
            }
            
            if(!user_name){
                alert("请填写公司名称")
                return false;
            }
            
            if(phone)
            {
                var reg = /^[1][3,4,5,7,8,9,0,2,6][0-9]{9}$/;
                if (!reg.test(phone)) {
                    
                    $("#ud_mobile1").text("请填写正确的手机号");
                    
                    return false;
                }
            }
            else
            {
                alert("请填写报备人电话")
                return false;
            }
        
            
            if(!expected_date){
                alert("请选择预计下单时间")
                return false;
            }
            
            
            if(!district_info){
                alert("请选择地区")
                return false;
            }
            
            
             if(!address_info){
                alert("请填写地址信息")
                return false;
            }
            
            
            if(product_arr.length < 0 ){
                alert("请选择报备的商品")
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
            data.project_id = project_id;
            data.platform_id = platform_id;
            data.note = note;
            
            console.log(data);
            $.ajax({
                type: "POST",
                // url:SYS.URL.user.address_add,
                url: SYS.CONFIG.index_url + '?ctl=User_Declare&met=add&typ=json',
                data: data,
                dataType: 'json',
                async: true,
                timeout: 1e4,
                error: function () {
                    alert("failure");
                },

                success: function (data) {
                    if(data.status == 200){
                        window.location.href= SYS.CONFIG.index_url + '?ctl=User_Declare&met=lists&typ=e';
                    }else{
                        alert(data.msg);
                    }


                }
            });
        })

    })

</script>
