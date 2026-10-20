<?php if (!defined('ROOT_PATH')){exit('No Permission');} ?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-treeview', true)?>">
<style type="text/css">
    


.h-title{ 
    background: #ffffff;
    width: 100%;
    height: 100px; 
    margin-bottom:20px; 
    position: fixed;
    z-index: 99999999999;
    top: 0px;
    left: 0px;

}


.l-h2{
   width: 140px;
    height: 50px;
    font-size: 19px;
    font-weight: 800;
    color: rgba(27,27,27,1);
    line-height: 111px;
    margin-left: 40px;
    position: absolute;
    left: 0px;
    top: 0px;

}

#step {
   
    width: 677px;
    margin: auto;
    height: 100%;
    position: relative;
    padding-top: 18px;
}
.ui-step-wrap {
    position: relative;
    display: block;
    width: 100%;
    height: 100%;
}
.ui-step-wrap .ui-step {
    position: relative;
    z-index: 1;
    list-style: none;
    padding: 0px;
}

.ui-step-wrap .ui-step .ui-step-item {
    float: left;
    width: 33%;
}

.ui-step-wrap .ui-step .ui-step-item div {
    color: #625454;
}

.ui-step-wrap .ui-step-progress {
    width: 0;
    background: #64BD2E;
}
.ui-step-wrap .ui-step-bg, .ui-step-wrap .ui-step-progress {
    height: 6px;
    position: absolute;
    top: 50px;
    left: 0;
}


.ui-step-wrap .ui-step-bg {
   width: 100%;
    height: 6px;
    background:rgba(236,239,244,1);
    border:1px solid rgba(202, 211, 223, 1);
    border-radius:1px;
}
.ui-step-wrap .ui-step-bg, .ui-step-wrap .ui-step-progress {
    
   position: absolute;
    left: 0;
    bottom: 0p;
    bottom: 0px;
}

.ui-step-wrap .ui-step-progress {
 width:183px;
height:6px;
background:linear-gradient(90deg,rgba(44,214,100,1) 0%,rgba(0,130,213,1) 100%);
border-radius:1px 0px 0px 1px;
}
.active .ui-step-item-title{color: #17AE9A !important;}
.item-left{  }
.item-right{ }
.item-middle{ display:block;  margin:auto; }

.item-left .ui-step-item-title{ text-align: left; }
.item-right .ui-step-item-title{ text-align:right; }
.item-middle .ui-step-item-title{ text-align:center; }
.step-address{
    width: 20px;
    height: 20px;
    margin-right: 10px;
    position: relative;
}







        
 .containt-main{ width: 100%;
    height: 900px;
    position: relative;
    background: #ffffff;
    padding-top: 100px; 
}
         .containt-main  .main-targart{
width: 754px;
    height: 400px;
    background: rgba(248,248,248,1);
    box-shadow: 0px 1px 0px 0px rgba(0, 0, 0, 0.07);
    border-radius: 2px;
    margin: auto;
    padding: 65px;
         }
         .containt-main   .main-middle{
            margin: auto;
            width: 500px;
            position: relative;

         }
         .main-middle .list-item{ position: relative; width: 100%; }
         .main-middle .list-item .suceeimg{
            width: 40px;
    height: 40px;
    position: absolute;
    left: -44px;
    top: 0px;

         }
         .main-middle .list-item .title1{
    width: 244px;
    height: 40px;
    font-size: 24px;
    font-family: PingFang SC;
    font-weight: 500;
    color: rgba(27,27,27,1);
    line-height: 40px;


         }
         .main-middle .list-item  .lia{
    width: 74px;
    height: 8px;
    font-size: 16px;
    font-family: PingFang SC;
    font-weight: 400;
    text-decoration: underline;
    color: rgba(255,131,31,1);
    line-height: 31px;
    margin-right: 20px;

}
         .main-middle .list-item  .title2{
            width: 33px;
    height: 17px;
    font-size: 15px;
    font-family: PingFang SC;
    font-weight: 500;
    color: rgba(27,27,27,1);
    line-height: 8px;

         }
         .main-middle .list-item  .icon-img{
            width: 30px;
    height: 30px;
    margin-right: 10px
         }
         .main-middle .list-item  .title3{
            width: 104px;
            height: 28px;
            font-size: 14px;
            font-family: PingFang SC;
            font-weight: 500;
            color: rgba(73,146,255,1);
            line-height: 24px;
            cursor:pointer;
        }

.item-contain{  margin-bottom: 30px; }
.item-a{  margin-bottom: 30px; }
.item-thirds{ margin-bottom: 30px; }
.item-bots{ margin-bottom: 20px; }


.page-container .main-content .box-content-container {
    padding: 30px;
    background:none;
}
</style>


<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>"
        charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>"
        charset="utf-8"></script>
<script type="text/javascript" src="<?= $this->js('plugins/formwizard/jquery.bootstrap.wizard', true) ?>"></script>



<?php

$data= conversion_type($data);
$product_id = $data["product_id"] ;
$act = $data["act"] ;

$title="恭喜您，商品发布成功! 等待管理员审核商品";
if($act == "edit"){
  $title="恭喜您，商品编辑成功! 等待管理员审核商品";
}

?>



<div class="page-container">
    <div class="main-content">
        <div class="box-content-container box-main">
        

        <div  class="h-title">
            <div  class="l-h2">发布商品</div>
            <div id="step">
                <div class="ui-step-wrap">
                   <div class="ui-step-bg"></div>
                   <div class="ui-step-progress" style="width: 100%;"></div>
                    <ul class="ui-step">
                        <li class="ui-step-item item-left active" >
                            <div class="ui-step-item-title">选择商品分类</div>
                        </li>
                         <li class="ui-step-item  item-middle active" >
                            <div class="ui-step-item-title">编辑商品信息</div>
                        </li>
                         <li class="ui-step-item  item-right" >
                            <div class="ui-step-item-title"><img class="step-address" src="<?=$this->img('step2.png')?>">商品发布完成</div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div style="width: 100%; height: 120px; position: relative; display:block;"></div>

        <!------中间主题内容--------->
         

        <div  class="containt-main">
            
            <div  class="main-targart">
               <div  class="main-middle">
                     <div  class="list-item">
                        <img src="<?=$this->img('pro_success.png')?>" class="suceeimg">
                        <div  class="item-contain"><span  class="title1"><?=$title?></span></div>
                        
                     </div>

                    <div  class="list-item">
                        <div  class="item-a">
                        <a  class="lia"  id="detail_btn" href="javascript:void(0);">去店铺查看商品详情>></a><a  class="lia" href="javascript:void(0);"   id="edit_btn" >重新编辑刚发布的商品>></a>
                        </div>
                   </div>

                    <div  class="list-item">
                        <div  class="item-thirds">
                       <span  class="title2">您还可以</span>
                       </div>
                   </div>

                   <?php if($data['store_base']['goods_source_id'] == 0){?>
                       <div  class="list-item">
                           <div  class="item-bots">
                               <img src="<?=$this->img('pro_edit.png')?>"  class="icon-img"><span  class="title3"  id="add_btn">继续 "发布新商品"</span>
                           </div>
                       </div>
                   <?php }?>

                     <div  class="list-item">
                        <div  class="item-bots">
                          <img src="<?=$this->img('pro_shop.png')?>"  class="icon-img"  style="width: 28px; height: 28px;"><span  class="title3"  id="list_btn">进入 "我的商城"管理"商品列表"</span>
                        </div>
                   </div>

               </div>
            
            </div>
        </div>



        <!------中间主题内容------->

        </div>

    </div>
</div>






<script>
$(function(){

// 添加事件

// 查看商品详情
$("#detail_btn").click(function(){

 var product_id = "<?=$product_id?>";
 window.open( SYS.CONFIG.base_url + '?ctl=Product&met=detail&typ=e&product_id=' + product_id );



   return false ;
});

// 重新编辑新的商品信息

$("#edit_btn").click(function(){

    var timestamp = (new Date()).getTime();


    var product_id ="<?=$product_id?>";
    var url = SYS.CONFIG.index_url+"?mdu=seller&ctl=Product_Base&met=manage&typ=e&product_id=" +product_id + "&timestamp=" + timestamp ;   
    var title = __('编辑商品');
    parent.tab.addTabItem({
        tabid: 'Product_Base-edit',
        text:title,
        url: url 
    });

                 


});


// 发布新的商品信息
$("#add_btn").click(function(){
  
    var timestamp = (new Date()).getTime();
    var url = SYS.CONFIG.index_url+"?mdu=seller&ctl=Product_Base&met=selectCategory&typ=e&timestamp=" + timestamp  ;           
    var title = __('添加商品');
    parent.tab.addTabItem({
        tabid: '20020105',
        text:title,
        url: url 
    });




});

// 商品列表信息
$("#list_btn").click(function(){
  
    var timestamp = (new Date()).getTime();
    var url = SYS.CONFIG.index_url+"?mdu=seller&ctl=Product_Base&met=index&typ=e&timestamp="+timestamp  ;           
    var title = __('商品列表');
    parent.tab.addTabItem({
        tabid: '20020101',
        text:title,
        url: url 
    });


});

 




});



</script>

