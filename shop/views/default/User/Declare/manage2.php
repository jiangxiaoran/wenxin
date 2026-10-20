
<link rel="stylesheet" type="text/css" href="<?= $this->css('bootstrap/bootstrap-datepicker.min', true) ?>"/>

<div class="mod_box" id="profile-manage" style="width: 800px;">
    <div class="mod_box_hd">
        <h4><?= __('选择商品') ?></h4>
    </div>
    <div class="mod_box_bd" style="height: 1000px;">

        <div class="manage-edit-box" style="height: 1000px">
            <div class="box-main" style="height: 1000px;">
                <form method="post" enctype="multipart/form-data" id="manage-form" name="manage-form">



                    <div class="row">
                        <div class="form-section col-xs-4">
                            <label class="input-label" for="ud_name"><?= __('报备项目') ?></label>
                            <select id="project_id" class="selectpicker form-control" title="报备项目">
                                <?php foreach ($data["project"] as $key => $row) { ?>
                                    <option value="<?=$row['declare_project_id']?>"><?=$row['name']?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-section col-xs-4">
                            <label class="input-label" for="ud_name"><?= __('报备平台') ?></label>
                            <select id="platform_id" class="selectpicker form-control" title="报备平台">
                                <?php foreach ($data["platform"] as $key => $row) { ?>
                                    <option value="<?=$row['declare_platform_id']?>"><?=$row['name']?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-section col-xs-12">
                            <label class="input-label" for="ud_name"><?= __('报备供电局') ?></label>
                            <input type="text" class="input-text form-control" name="title" id="title"
                                   value="<?= @$data['title'] ?>" placeholder="报备供电局" autocomplete="off"/>
                            <p id="title" style="color: red;font-size: 8px;"></p>
                        </div>
                        <div class="form-section col-xs-6">
                            <label class="input-label" for="ud_name"><?= __('申报人') ?></label>
                            <input type="text" class="input-text form-control" name="user_name" id="user_name"
                                   value="<?= @$data['ud_name'] ?>" placeholder="申报人" autocomplete="off"/>
                            <p id="user_name" style="color: red;font-size: 8px;"></p>
                        </div>
                        <div class="form-section col-xs-6">
                            <label class="input-label" for="ud_mobile"><?= __('报备人电话') ?></label>
                            <input type="text" class="input-text form-control" maxlength="11" name="phone" id="phone"
                                   value="<?= @$data['ud_mobile'] ?>" placeholder="报备人电话" autocomplete="off"/>
                            <p id="phone" style="color: red;font-size: 8px;"></p>
                        </div>

                        <div class="form-section col-xs-12">
                            <input type="text" class="form-control datepicker" data-format="Y/m/d"
                                   data-timepicker="false" name="expected_date" id="expected_date" value=""
                                   placeholder="<?= __('预计下单时间') ?>" autocomplete="off"/>
                        </div>
                        <div class="form-section col-xs-12">
                            <input type="text" class="input-text form-control" data-toggle="city-picker"
                                   name="district_info" id="district_info" autocomplete="off"
                                   value="<?= @$data['district_info'] ?>"/>
                        </div>
                        <div class="form-section col-xs-12">
                            <label class="input-label" for="ud_address"> <?= __('详细地址') ?></label>
                            <input type="text" class="input-text form-control autosize" name="ud_address"
                                   id="address_info" placeholder="详细地址"
                                   autocomplete="off"><?= @$data['ud_address'] ?></input>
                            <p id="ud_address1" style="color: red;font-size: 8px;"></p>
                        </div>

                        <div class="form-section col-xs-12">
                            <table class="table1">
                                <tr style="border:1px solid #c1c1c1">
                                    <td style="width:20%">商品id</td>
                                    <td style="width:50%">申报商品名称</td>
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
                </form>
            </div>

        </div>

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
<style>
    .fancybox-skin {
        height: 1000px;
    }
</style>
<script>

    // $(function () {
    //     $(".selectpicker").selectpicker();
    // })
    var product_arr = [];

    //删除不需要的申报商品
    function delProduct(item_id) {
        $('#product_id' + item_id).remove();
        var values = $('#product_id').val()
        arr = $.grep(values, function (value) {
            return value != item_id;
        });

        $('#product_id').val(arr)

        $('#product_id').selectpicker('render');

    }

    function setNumber(item_id, that) {

        $.each(product_arr, function (index, value) {
            if (value.product_id == item_id) {
                value.num = that.value
            }
            product_arr[index] = value
        })
    }

    function productList(category_id) {
        var data = {category_id: category_id};
        $.ajax({
            type: "POST",
            // url:SYS.URL.user.address_add,
            url: SYS.CONFIG.index_url + '?ctl=User_Declare&met=productList&typ=json',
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
                    $('#product_id').empty();
                    let item = data.data.items
                    $.each(item, function (i, obj) {
                        $('#product_id').append($('<option></option>').val(obj.product_id).text(obj.product_name));
                    })
                    $('#product_id').selectpicker('refresh');
                }

            }
        });
    }

    $(function () {
        $(".selectpicker").selectpicker();
        $("#product_id").selectpicker({
            'selectedText': 'cat',
            "container": "body"
        });
        $('#expected_date').datepicker({
            autoclose: true,
            format: 'yyyy-mm-dd',
            startDate: 0,
            language: "zh-CN"
        });
        oneCategory(0);


        $('#one_category').on('change', function () {
            var selectedValue = $(this).val();
            console.log(selectedValue)
            twoCategory(selectedValue)
        })

        $('#two_category').on('change', function () {
            var selectedValue = $(this).val();
            console.log(selectedValue);
            threeCategory(selectedValue)
        })
        $('#three_category').on('change', function () {
            var selectedValue = $(this).val();
            productList(selectedValue)
        })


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

        function getProductList(category_id) {
            var data = {category_id: category_id};
            $.ajax({
                type: "POST",
                // url:SYS.URL.user.address_add,
                url: SYS.CONFIG.index_url + '?ctl=User_Declare&met=getCategoryList&typ=json',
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
                        var item = data.data.item;
                        console.log(item);
                        $.each(item, function (i, obj) {
                            $('#one_category').append($('<option></option>').val(obj.category_id).text(obj.category_name));
                        })
                        $('#one_category').selectpicker('refresh');
                    }

                }
            });
        }


        //获取一级分类
        function oneCategory(category_id = 0) {
            var data = {category_id: category_id};
            $.ajax({
                type: "POST",
                // url:SYS.URL.user.address_add,
                url: SYS.CONFIG.index_url + '?ctl=User_Declare&met=getCategoryList&typ=json',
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
                        var item = data.data.item;
                        $.each(item, function (i, obj) {
                            $('#one_category').append($('<option></option>').val(obj.category_id).text(obj.category_name));
                        })
                        $('#one_category').selectpicker('refresh');
                    }

                }
            });
        }

        function twoCategory(category_id) {
            var data = {category_id: category_id};
            $.ajax({
                type: "POST",
                // url:SYS.URL.user.address_add,
                url: SYS.CONFIG.index_url + '?ctl=User_Declare&met=getCategoryList&typ=json',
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
                        $('#two_category').empty()
                        var item = data.data.item;
                        $('#two_category').append($('<option></option>').val(0).text('全部'));
                        $.each(item, function (i, obj) {
                            $('#two_category').append($('<option></option>').val(obj.category_id).text(obj.category_name));
                        })
                        $('#two_category').selectpicker('refresh');
                    }

                }
            });
        }

        function threeCategory(category_id) {
            var data = {category_id: category_id};
            $.ajax({
                type: "POST",
                // url:SYS.URL.user.address_add,
                url: SYS.CONFIG.index_url + '?ctl=User_Declare&met=getCategoryList&typ=json',
                data: data,
                dataType: 'json',
                async: true,
                timeout: 1e4,
                error: function () {
                    alert("failure");
                },

                success: function (data) {
                    if (data.status == 200) {
                        $('#three_category').empty()
                        console.log(data)
                        var item = data.data.item;
                        $('#three_category').append($('<option></option>').val(0).text('全部'));
                        $.each(item, function (i, obj) {
                            $('#three_category').append($('<option></option>').val(obj.category_id).text(obj.category_name));
                        })
                        $('#three_category').selectpicker('refresh');
                    }

                }
            });
        }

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
            let district_info = $('#district_info').val();
            let address_info = $('#address_info').val();

            if (!title || !user_name || !phone || !expected_date || !district_info || !address_info || product_arr.length < 0) {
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
                    if (data.status == 200) {
                        window.location.reload(true);
                    }


                }
            });
        })

    })

</script>
