<?php if (!defined('ROOT_PATH')){exit('No Permission');} ?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<link rel="stylesheet" href="<?=$this->css('controller/productmgr')?>">
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<style>
#replace_image{
    position: relative;
    border: 1px solid #999;
    float: left;
    overflow: hidden;
    height: 308px;
    width: 100%;
    overflow-y: auto;
}
.item-img{
    float: left;
    display: block;
    width: 100px;
    height: 112px;
    margin: 0 8px 8px 8px;
    padding-top: 8px;
    position: relative;
}
.div{
    height: 26px;
    position: relative;
    display: inline-block;
    text-align: center;
    width: 100px;
    margin: 5px 0;
}
.picture_edit{
    position: absolute;
    z-index: 91;
    top: 0px;
    right: 25px;
    width: 18px;
    height: 18px;
    font-size: 16px;
    line-height: 18px;
    color: #fff;
    text-align: center;
    cursor: pointer;
    background-image: url(./shop_admin/static/src/default/images/n-ava-edit.png);
    background-size: 100%;
    /* background: rgba(153,153,153,.6); */
    border-radius: 10px;
    /* display: none; */
}
    /* 弹窗样式修改 */
    .modal-dialog{
    width:400px !important;
    margin: 150px auto;
}
.modal-content{
    box-shadow:0;
}
.btn-primary{
    color: #fff;
    background-color: #234F9D;
    border-color: #234F9D;
}
.form-control{
    width: 80%;
    display: inline-block;
    height: 45px;
}
.form-group label{
    width: 100px;
}
.form-group {
    margin-bottom: 18px;
    line-height: 45px;
}
.form-group textarea{
    width: 80%;
    display: inline-block;
    border: 1px solid #e4e4e4;
    color: #555;
}
.btn-primary.active, .btn-primary:active, .btn-primary:hover, .open>.btn-primary.dropdown-toggle {
    color: #fff;
    background-color: #234F9D;
    border-color: #234F9D;
}
.btn-primary.active.focus, .btn-primary.active:focus, .btn-primary.active:hover, .btn-primary:active.focus, .btn-primary:active:focus, .btn-primary:active:hover, .open>.btn-primary.dropdown-toggle.focus, .open>.btn-primary.dropdown-toggle:focus, .open>.btn-primary.dropdown-toggle:hover {
    color: #fff;
    background-color: #234F9D;
    border-color: #234F9D;
}
.col-sm-10 {
    width: 67%;
}
.form-group label {
    width: 100px;
    text-align: right;
}
.city-picker-span,.city-picker-dropdown{
    width: 100% !important;
}
.bottomTips{
    
    display: flex;
    justify-content: center;
    padding-bottom: 10px;

}
.content-text p {
    background-color: #fff !important;
}

td {
    word-wrap: break-word;
    word-break: break-all;
}

a {
    text-decoration: none;
    color: inherit;
}
.modal-backdrop.in {
    opacity:0 !important;
    position: relative !important;
}
</style>

<!----  图片排序组件  ------->
<script type="text/javascript" src="<?= $this->js('plugins/Sortable', true) ?>"></script>

<div class="page-container">
    <div class="main-content">
        <div class="box-content-container box-main">
            <form method="post" enctype="multipart/form-data" id="manage-form" name="product-form" class="form-horizontal" >
                     <div class="form-group " style="display:flex">
                        <label class="col-sm-2 control-label" style="height: 40px;line-height: 30px;">产品列表</label>
                        <div class="col-sm-10">
                          <div class="img-main   productImage" id="productImage" style="background: #eee;display: inline-block;box-shadow: none;min-height: 40px;">
                              
                              <div class="addbtn">
                                   <div  class="ctl-btn" style="width: 100%;position: static;font-size: 12px;height:15px">
                                       <div class="upbtn-img   picture_upload_local"  style="line-height: 50px;" data-toggle="image" id="picture_upload_local"   data-target="replace_image">本地上传</div> 
                                   </div>
                              </div>
                        
                          </div>

                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label"></label>
                        <div class="col-sm-10" id="replace_image" >

                        </div>
                    </div>
                    <div class="form-group" style="display:flex">
                        <label class="col-sm-2 control-label"><?=__('商品分类')?></label>
                        <div class="col-sm-10" >
                        <span ><span id="category_id"></span></span>
                        </div>
                    </div>
                   

            </form>        
        </div>
   <!-- Modal发布采购-弹窗 -->
   <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content" >
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel"><?=__('修改商品信息')?></h4>
                </div>
                <div class="modal-body">
                    <form class="row" id="form-want">
                            <div class="form-group flex-row">
                                <label for="name" class="col-sm-2 control-label"><?=__('商品名称')?></label>
                                <div class="col-sm-6">
                                <input type="text" class="form-control" name="name" id="name" placeholder="<?=__('商品名称')?>" class="form-control" style="width: 100%">
                                </div>
                            </div>
                            <div class="form-group flex-row">
                                <label for="name" class="col-sm-2 control-label"><?=__('库存')?></label>
                                <div class="col-sm-6">
                                <input type="text" class="form-control" name="quantity" id="quantity" placeholder="<?=__('库存')?>" class="form-control" style="width: 100%">
                                </div>
                            </div>
                            <div class="form-group flex-row">
                                <label for="price" class="col-sm-2 control-label"><?=__('价格')?></label>
                                <div class="col-sm-6">
                                <input type="text" class="form-control" name="price" id="price" placeholder="<?=__('价格')?>" class="form-control" style="width: 100%">
                                </div>
                            </div>
                            
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><?=__('取消')?></button>
                    <button type="button" class="btn btn-primary" id="wantBtn"><?=__('确定')?></button>
                </div>
            </div>
        </div>
</div>

              

</div>
</div>
<script>
    var   $_form = $("#manage-form"), api = frameElement.api, oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;

    window.$api = api ;
</script>
<script type="text/javascript">

// 图片排序功能
var byId = function (id) { return document.getElementById(id); }


Sortable.create(byId('replace_image'), {
  animation: 150,
  draggable: '.item-img',
});


</script>
<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script type="text/javascript" src="<?= $this->js('jquery-ui.min') ?>"></script>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>

<script>

    function initPopBtns()
    {
        var t = "add" == oper ? ["保存", "关闭"] : ["确定", "取消"];
        api.button({
            id: "confirm", name: t[0], focus: !0, callback: function ()
            {
                postData();
                return $("#manage-form").trigger("validate"), !1;
            }
        }, {id: "cancel", name: t[1]})
    }
    function postData()
    {

        var obj = this;
        var $handle = this;
        var pro_imageList = new Array();
        $(".item-img").each(function ()
        {
            pro_imageList.push($('input[name="pro_imageList[]"]').val());
        })
        if(!pro_imageList)
        {
            parent.Public.tips({type: 1, content: __('请先上传图片！')})
            return false;
        }

        var category_id = $('#category_id').val();

        if(category_id >0){

        }else{
            parent.Public.tips({type: 1, content: __('请选择商品分类！')})
            return false;
        }
        var  params = $_form.serializeJSON();
        var  url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=saveImgProduct&typ=json' ;
        Public.ajaxPost(url, params, function (resp)
        {
            if (200 == resp.status)
            {
                parent.parent.Public.tips({content:resp.msg});

                api.close();
                api.reload();
                //callback && "function" == typeof callback && callback(rowData, oper, window, window)

            }
            else
            {
                parent.parent.Public.tips({type: 1, content:resp.msg});
            }

        })


        return false;

    }

    initPopBtns();

</script>

<script>

    var defaultPage = Public.getDefaultPage();
    defaultPage.SYSTEM = defaultPage.SYSTEM || {};
    defaultPage.SYSTEM.categoryInfo = defaultPage.SYSTEM.categoryInfo || {};
    defaultPage.SYSTEM.category = defaultPage.SYSTEM.category || {};

    if ($('#category_id').length > 0)
    {
        //商品类别
        var optss = {
            url: SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=tree&typ=json',
            width : 300,
            selectOnlyLeaf : false,
            //inputWidth : (SYSTEM.enableStorage ? 145 : 208),
            inputWidth :  300,
            //defaultSelectValue : '-1',
            //defaultSelectValue : rowData.categoryId || '',
            showRoot : true
        }

        var categoryTree = Public.categoryTree($('#category_id'), optss, 'product_category');
    }


</script>
<script>


    // 本地上传的图片信息
    $(".picture_upload_local",$("body")).each(function ()
    {

        var that = $(this);
        var browse_button_id = $(this).attr('id');
        var browse_button_target_id = $(this).data('target');
        var picture_upload_box = $("#" + browse_button_target_id) ;
        var init_flag =  $(this).data('hasInit');
        var num = 50 ;
        var maxnum = $(this).data('maxnum');
        if(typeof maxnum !='undefined' && maxnum >0){
            num = maxnum ;
        }


        if (init_flag)
        {
            return false;
        }
        else
        {

        }
        //修正位置
        var uploader = new plupload.Uploader($.extend(upload_opt, {
            browse_button: browse_button_id,
            init:   {
                FilesAdded: function (up, files)
                {
                    var length = files.length;
                    if(length <= num){
                        uploader.start();
                    }else{

                        parent.Public.tips({type: 1, content: "最多选择图片数量"+num+"张"})
                    }
                    //
                },
                BeforeUpload:function(up,file){
                    //重点在这里，上传的时候自定义参数信息
                    if ($('#upload_form').length > 0)
                    {
                        var params = $('#upload_form').serializeJson();
                        uploader.setOption("multipart_params", params);
                    }

                },
                UploadProgress: function (up, file){

                },
                FileUploaded: function (up, file, info){
                    var data = eval("(" + info.response + ")");
                    if (data.status != 200)
                    {
                        alert(data.msg);
                        return false ;
                    }
                    else
                    {

                    }

                    // 假设上传成功之后，创建图片列表信息
                    var original_name = data.data.original.split('.');
                    var itemImg = '<div class="item-img">' ;
                    itemImg +=   '<div class="item-picmain">' ;
                    itemImg +=      '<a class="img-thumbnail"    href="javascript:void(0);">' ;
                    itemImg +=          '<img src="' +data.data.url+'">' ;
                    itemImg += '<input type="hidden" name="pro_imageList[]"  value="'+data.data.url+'">' ;
                    itemImg += '<input type="hidden" name="pro_imageName[]" class="img_name"  value="'+original_name[0]+'">' ;
                    itemImg += '<input type="hidden" name="pro_price[]" class="pro_price"  value="0">' ;
                    itemImg += '<input type="hidden" name="pro_quantity[]" class="pro_quantity"  value="0">' ;
                    itemImg += '<div class="div" >'+original_name[0]+'</div>' ;
                    itemImg +=      '</a>' ;
                    itemImg +=      '<a class="picture_edit"></a>' ;
                    itemImg +=      '<a class="picture_delete">×</a>' ;
                    itemImg +=   '</div>' ;
                    itemImg +='</div>' ;



                    picture_upload_box.append(itemImg);


                },
                Error: function (up, err){

                }
            }
        }));





        uploader.init();

        $(this).data('hasInit', true);



    });

    // 删除产品图片
    $("#replace_image").on("click",".picture_delete",function(){

        $(this).parents(".item-img").remove();
    }) ;

    // 修改产品信息
    $("#replace_image").on("click",".picture_edit",function(){

        $('#myModal').modal('show');
        $('.item-img').removeClass('active');
        $(this).parents(".item-img").addClass('active');
    });

    $('#wantBtn').click(function () {
        var name    = $("#name").val();
        var price   = $("#price").val();
        var quantity = $('#quantity').val();

        if(name == ''){
            alert(__('请填写商品名称'));
            return false;
        }
        if(price == ''){
            alert(__('请填写价格'));
            return false;
        }
        if(quantity == ''){
            alert(__('请填写库存'));
            return false;
        }
        var $tr='<span>'+name+'</span>￥<span>'+price+'</span>';
        $('.active').find('.img_name').val(name);
        $('.active').find('.pro_price').val(price);
        $('.active').find('.pro_quantity').val(quantity);
        $('.active').find('.div').html( $tr)
        $('#myModal').modal('hide');

        $("#name").val('');
        $("#price").val('');
        $("#quantity").val('');
    });
</script>