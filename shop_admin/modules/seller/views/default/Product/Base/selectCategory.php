<?php if (!defined('ROOT_PATH')){exit('No Permission');} ?>

<style type="text/css">
    .box-content-container .wrapper {
        width: 960px;
        margin: 0 auto;
        background: #ffffff;
    }
    .timeline {
      font-size: 22px;
    background: #F7F7F7;
    border-radius: 2px;
    height: 80px;
    line-height: 80px;
    display: block;
    padding-left: 20px;
    width: 100%;
    font-weight: 600;

    }
    .timeline .timeline-item {
        width: 33.33%;
        text-align: center;
        position: relative;
    }
    .subtitles{font-size:14px;color:#000000;}
    .sec-title{font-size:14px;color:#3989EC;}
    .timeline .timeline-item .timeline-item-name {
        line-height: 65px;
    }
    .timeline .timeline-item .timeline-item-node {
        width: 20px;
        height: 20px;
        background: #e4e4e4;
        border-radius: 10px;
        margin: 0 auto;
    }
    .timeline .timeline-item .timeline-item-line {
        position: absolute;
        width: 100%;
        height: 5px;
        background-color: #e4e4e4;
        margin-left: 50%;
        bottom: 7px;
    }
    .timeline .timeline-item.active .timeline-item-node {
        background: #0099FF;
    }

    .timeline .timeline-item.active .timeline-item-line {
        background-color: #0099FF;
    }
    .multilevel {
        margin-top: 25px;
        color: #8c8c8c;
    }
     .multilevel-title {
        margin: 15px 5px;
        display: flex;
    }
    .multilevel .multilevel-row {
        display: flex;
        justify-content: space-around;
        align-items: stretch;
    }
    .multilevel .multilevel-row .multilevel-item {
        width: 300px;
        border: 1px solid #e4e4e4;
        padding:5px;
        height: 300px;
       overflow-y: scroll;
    }
    .multilevel .multilevel-row .multilevel-item .multilevel-item-title {
        height: 30px;
        line-height: 30px;
        padding-left: 30px;
    }
    
    .multilevel .multilevel-row .multilevel-item ul {
        padding: 0;
        margin: 0;
    }
    .multilevel .multilevel-row .multilevel-item ul li {
        height: 30px;
        line-height: 30px;
        padding-left: 30px;
        cursor: pointer;
    }
    .multilevel .multilevel-row .multilevel-item ul li.active {

        font-weight: 600;
        background-color: #F7F7F7;
    }
    .finger {
        display: flex;
        align-items: center;
        justify-content: space-around;
    }
    .submit {
        text-align: center;
        margin: 60px 0;
    }
    
    .submit .btn-next {
       padding: 10px 70px;
       color: #fff;
       background-color: #0099FF;
    }
    .main-content{background: none;}
    body{background: none !important;}





/***
 步骤信息
**/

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



/*****
 底部的选择的功能
******/
.footer-main{ 
        width: 100px;
        height:100px;
        /*background: #ffffff;*/
        position: fixed;
        bottom: 0px;
        z-index: 9999999;
        right: 0px;
     }
    .btn-next{
    width: 150px;
    height: 40px;
    background: #277CEA;
    border-radius: 18px;
    display: block;
    text-align: center;
    line-height: 40px;
    float: right;
        margin-right: 107px;
        margin-top: -3px;
    cursor:pointer;
}
.btn-next  .btn-txt{
    width: 48px; 
    font-size: 14px;
    font-weight: 400;
    color: rgba(255,255,255,1);
    line-height: 40px;
}



.page-container .main-content .box-content-container {
    padding: 30px;
    width: 1053px;
    margin: AUTO;
}

    /*.footer-content{ width:1052px; margin:auto;  position: relative; height: 200px;}*/


</style>

<div class="page-container" id="app">
    <div class="main-content">
        <section class="content-header">
            <div  class="h-title">
                <div  class="l-h2">发布商品</div>
                <div id="step">
                    <div class="ui-step-wrap">
                       <div class="ui-step-bg"></div>
                       <div class="ui-step-progress" style="width: 17%;"></div>
                        <ul class="ui-step">
                            <li class="ui-step-item item-left active" >
                                <div class="ui-step-item-title"><img class="step-address" src="<?=$this->img('step2.png')?>">选择商品分类</div>
                            </li>
                             <li class="ui-step-item  item-middle active" >
                                <div class="ui-step-item-title">编辑商品信息</div>
                            </li>
                             <li class="ui-step-item  item-right" >
                                <div class="ui-step-item-title">商品发布完成</div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div style="width: 100%; height: 55px; position: relative; display:block;"></div>


        </section>
       
        <div class="box-content-container">
            <div class="wrapper">
                <div class="timeline">
                    
                    <div class="multilevel-title">
                        <span class="subtitles">您当前选择的商品分类是：</span>
                        <div  class="sec-title">
                            <template v-for="(item,index) in selectData" v-if="item.category_id != 0">
                                <span v-if="index != 0">></span>
                                {{item.category_name}}
                            </template>
                        </div>
                    </div>



                </div>
            
                <div class="multilevel">
                   

                    <div class="multilevel-row" v-if="categoryData.length > 0">
                        <template v-for="(item,index) in categoryData">
                            <div class="finger" v-if="index != 0">
                                <img src="<?= $this->img('finger.png', true) ?>" />
                            </div>
                        
                            <div class="multilevel-item" >
                                <div class="multilevel-item-title">请选择分类</div>
                                <ul v-if="categoryData[index].length > 0">
                                    <li :class="{active:vitem.checked }" :key="key" v-for="(vitem,key) in categoryData[index]" @click="selectHandle(vitem,index)">{{vitem.category_name}}</li>
                                </ul>
                            </div>

                        </template>

                    </div>
                </div>


               



            </div>
            
        </div>

    </div>




    <div  class=""  style="width: 100%; height: 90px; position: relative;"></div>
    <div  class="footer-main">
            <div  class="footer-content">
                <a type="submit" class="btn-next"   @click="nextHandle" >
                            <span  class="btn-txt">下一步 编辑</span>
                </a>
            </div>
    </div>



</div>


<!--<script type="text/javascript" src="https://shop.xunyoutest.com/shop_admin/static/src/common/js/vue.min.js?v=4.3.08"></script>-->
<script src="<?=$this->js('vue.min', true)?>"></script>
<script type="text/javascript">
    var product_id = <?=i('product_id',0)?>;
</script>
<script type="text/javascript">
    var app = new Vue({
        el: '#app',
        data: {
            selectData:[],
            categoryData:[
                [],
                [],
                []
            ]
        },
        methods: {
            getCategoryInfo(category_id){
                var _this = this;
                Public.ajax({
                    url : SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=parentsTree&typ=json', // 请求的URL
                    dataType : 'json',
                    data:{category_id:category_id},
                    success : function( res ) {
                        if( res.status === 200 ){
                           _this.selectData = res.data;
                        } else {
                            parent.Public.tips({type: 1, content : __('商品分类信息有误')});
                        }
                    }
                });
            },
            getCategoryData( nodeid,level ){
                var _this = this;
                Public.ajax({
                    url : SYS.CONFIG.index_url + '?ctl=Base_ProductCategory&met=listTrees&typ=json', // 请求的URL
                    dataType : 'json',
                    data:{nodeid:nodeid,n_level:level},
                    success : function( res ) {
                        if( res.status === 200 ){
                            
                            // 给分类元素设置一个选址的标记字段
                            
                            var items = res.data.items ; 
                            for(var i in items){
                                  items[i].checked = false;
                            }

                            if( items.length > 0 ){
                                 _this.categoryData.splice(level,1,items);
                                for( var i = level + 1;i < _this.categoryData.length;i++ ){
                                    _this.categoryData[i] && _this.categoryData[i].length > 0 &&_this.categoryData.splice(i,1,[]);
                                }
                            }else{
                              
                              // 如果没有数据，给下一级元素初始化信息
                              

                                for( var i = level ;i < _this.categoryData.length;i++ ){
                                    _this.categoryData[i] && _this.categoryData[i].length > 0 &&_this.categoryData.splice(i,1,[]);
                                }
                              



                            }
                           
                        }

        


                    }
                });
            },
            nextHandle(){
                var url = SYS.CONFIG.index_url + '?mdu=seller&ctl=Product_Base&met=manage&typ=e';

                if( product_id ){
                    url += '&product_id=' + product_id;
                } 

                if( this.selectData[this.selectData.length -1].category_id != 0 ){
                    url += '&category_id=' + this.selectData[this.selectData.length -1].category_id;
                    window.location.href = url;
                }
            },
            selectHandle(item,index){

               

                // 点击一次，所有的下级要重置
                
               

                
                for(var i in this.categoryData){
                     if( i >= index){
                          var  vitem = this.categoryData[i] ;
                          for(var j in vitem){
                            vitem[j].checked = false ;
                          }
                     }
                }
                item.checked = true ;

                this.getCategoryData(item.category_id,++index);


                // this.selectData.splice(index,1,item);
                
                    // 获取所有被选中方的元素
                        // 
                this.selectData = [] ;
                        
                for(var i in this.categoryData){
                   
                          var  vitem = this.categoryData[i] ;
                          for(var j in vitem){
                            if(vitem[j].checked ){
                               this.selectData.push(vitem[j]); 
                            }
                          }
                }
                
                     

                






            }
        },
        created: function created() {
            this.getCategoryData(0,0);

        }
    });
</script>