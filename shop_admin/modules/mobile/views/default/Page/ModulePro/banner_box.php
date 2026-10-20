<link rel="stylesheet" href="<?=$this->css('mobilePro')?>">
<style>
    .content .imageB{
        width:250px;
        height:300px;
    }
    .content .imageB img{
        width:100%;
        height:100%;
    }
</style>
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">

            <form id="form_image" action="" class="form-horizontal">

                <div class="mb-item-edit-content">
                    <div class="index_block goods-list">
                        <!--<h3>商品版块</h3>-->
                        <div class="title">
                            <h5><?=__('标题：')?></h5>
                            <input id="home1_title" type="text" class="form-control" name="item_data[title]" value="">
                        </div>

                        <div sstype="item_content_image" class="content">
                            <h5>图片：</h5>
                            <div sstype="item_image" class="item imageB"> <img sstype="image_url" src="<?=$this->img('', true)?>/image.png" alt="">
                                <input sstype="image_name" name="item_data[image]" type="hidden" value="s0_04953034893900222.jpg">
                                <input sstype="image_type" name="item_data[type]" type="hidden" value="special">
                                <input sstype="image_data" name="item_data[data]" type="hidden" value="3">
                                <a sstype="btn_edit_item_image" data-desc="640*260" href="javascript:;"><i class="fa fa-pencil-square-o"></i><?=__('编辑')?></a>
                            </div>
                        </div>

                        <div class="title">
                            <h5><?=__('选择商品：')?></h5>
                            <a class="btn product-item-search" id="product_item_id" style="color:#000;">
                                <?=__('添加商品')?>
                            </a>
                        </div>
                        
                        <div sstype="item_content" class="content">
                            <h5><?=__('内容：')?></h5>
                        </div>
                    </div>

                </div>

            </form>
            

        </div>
    </div>
</div>


<script type="text/javascript" src="<?=$this->js('template', true)?>"></script>

<script id="item_goods_template" type="text/html">
    <div sstype="item_image" class="item">
        <div class="goods-pic"><img width="220px" height="220px" sstype="image" src="<%=product_image%>" alt=""></div>
        <div class="goods-name" sstype="product_name"><%=product_name%></div>
        <div class="goods-price" sstype="product_unit_price"><%=product_unit_price%></div>
        <input sstype="product_id" name="item_data[item][]" type="hidden" value="<%=product_id%>">
        <a sstype="btn_del_item_image" href="javascript:;"><?=__('删除')?></a>
    </div>
</script>


<script type="text/javascript">
    
    Array.prototype.remove = function ( val ) {
        var index = this.indexOf(val);
        if (index > -1) {
            this.splice(index, 1);
        }
    };

    $(document).ready(function(){


        $(document).on('click', '.product-item-search', function(e){
            e.preventDefault();

            filterProduct(function (ids, obj) {
                $.each(ids, function(i, product_id)
                {
                    var item = {};
                    product_ids.push(product_id);
                    item.product_id = product_id;
                    item.product_name = obj[product_id].product_name;
                    item.product_unit_price = obj[product_id].product_unit_price;;
                    item.product_image = obj[product_id].product_image;;
    
                    var html = template.render('item_goods_template', item);
    
                    $('[sstype="item_content"]').append(html);
                });
            });
        });
        
        var api = frameElement.api,
            item_data = api.data.item_data,
            pm_id = item_data.pm_id,
            pm_json = item_data.pm_json,
            callback = api.data.callback;

        var product_ids = new Array();

        if ( pm_json ) {
            //init
            $('#home1_title').val(item_data.pm_name);
            var goods_html = new String();
            if('goods' in pm_json){
                for (var i=0; i<pm_json.goods.length; i++) {
                    console.log(pm_json.goods[i])
                    goods_html = template.render('item_goods_template', pm_json.goods[i]);

                    $('[sstype="item_content"]').append(goods_html);
                    product_ids.push(pm_json.goods[i].product_id);
                }
            }

            if('image' in pm_json){
                render(pm_json.image);
            }


        } else {
            /*var pm_json = new Array();*/
        }

        $('#btn_mb_special_goods_search').on('click', function() {
            var keyword = $('#txt_product_name').val();
            if(keyword) {
                $("#grid").jqGrid('setGridParam', {
                    page: 1,
                    postData: {
                        common_state: 1,    //正常状态
                        common_verify: 1,   //通过审核
                        common_name: keyword
                    }
                }).trigger("reloadGrid");
            }
        });


        $('.goods-list').on('click', '[sstype="btn_del_item_image"]', function() {
            var product_id = $(this).prev().val();
            product_ids.remove(parseInt(product_id));
            $(this).parents('div:eq(0)').remove();
        });


        api.button({
            id: "confirm", name: __('确定'), focus: !0, callback: function () {
                postData();
                return false;
            }
        }, {id: "cancel", name: __('取消')});

        function postData() {
            var pm_name = $('#home1_title').val();
            // 创建包含商品ID和图片信息的完整pm_json对象
            var completePmJson = {
                goods: product_ids,                 // 保留原有的商品ID数组
                image: pm_json?pm_json.image:null   // 添加图片信息
            };


            Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=mobile&ctl=Page_Module&met=editData&typ=json', {
                pm_id: pm_id,
                pm_json: completePmJson,
                pm_name: pm_name
            }, function (data) {
                if (data.status == 200) {
                    typeof callback == 'function' && callback();
                    return true;
                } else {
                    Public.tips({type: 1, content: data.msg});
                }
            })
        }

        $('[sstype="btn_edit_item_image"]').on('click', function () {
            $.dialog({
                title: __('添加'),
                content: 'url:' + SYS.CONFIG.index_url + '?mdu=mobile&ctl=Page_Module&met=editImage&typ=e',
                max: true,
                min: false,
                cache: false,
                lock: true,
                width: $(window).width() * 0.9,
                height: $(window).height() * 0.9,
                zIndex: 9999,
                parent: parent,
                data: {
                    image_spec: '640*260',
                    dialog_type: 'banner_box',
                    pm_json: pm_json.image,
                    callback: function (img_data) {
                        pm_json.image = img_data;
                        render(img_data);
                    }
                }
            })
        });

        function render (img_data) {
            console.info(img_data);
            $('[sstype="image_url"]').prop('src', img_data.image);
            $('[sstype="image_name"]').val(img_data.image_name);
            $('[sstype="image_type"]').val(img_data.image_type);
            $('[sstype="image_data"]').val(img_data.image_data);
        }

    });
</script>

