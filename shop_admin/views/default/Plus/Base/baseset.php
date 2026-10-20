<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<style>
a {
  /* color: #5264B3; */
}
.col-w-25 {
    width: 40%;
    float: left;
    text-align: center;
    padding-left: 10%;
    color: #434343;
}
.col-w-75 {
    width: 55%;
    float: left;
    text-align: left;
}
.form-group-defined {
    padding-top: 25px;
    padding-bottom: 25px;
    /*padding-right: 25%;
    padding-left: 25%;

    margin:0 !important;*/

}
.form-group-defined:hover {
    background: #F8F8F8;
}

.w250 {
    width: 250px !important;
}
.row-line {
    border-bottom: 2px solid #f5f5f5;
}
.float-left {
    float: left;
}
.float-right {
    float: right;
}
.text-left {
    text-align: left !important;
}
.content-header {
    background: #ffffff;
    margin-bottom: 10px;
    padding: 8px 10px;
}
.content-header .breadcrumb {
    font-size: 16px;
    margin-bottom: 0px;
}
.content-header .breadcrumb strong {
    color: #5264B3;
}

.btn {
  margin-bottom: 0 !important;
}
.btn-primary {
    background: #5264B3 !important;
    border-radius: 5px;
}

.btn-default {
    background: #f4f6ff;
    border-radius: 5px;
}
.btn-defined {
    margin-right: 15px;
    border-top-left-radius: 3px !important;
    border-top-right-radius: 3px !important;
    border-bottom-right-radius: 3px !important;
    border-bottom-left-radius: 3px !important;
}
.form-select {
    width: 100%;
}
.form-label {
    margin-right: 15px;
}
.input-text {
    width: 200px;
    margin-right: 20px;
    border-color: #F4F6FF;
    border-radius: 5px;
    background: #f4f6ff;
}




.btn-detail,
.btn-verify,
.btn-close,
.btn-detail,
.btn-delone,
.btn-editone {
  margin: 0 3px;
}

.tab-item{
    text-align: center;
    width: 200px;
    margin: auto;
}

.bottom{
    margin-top: 100px;
}

/**20210412***/
.h-contain{
    border-width: 0px;
    position:relative;
    width: 210px;
    height: 76px;
    font-weight: 400;
    font-style: normal;
    background-color: rgba(242, 242, 242, 1);
    border: none;
    border-radius: 0px;
    text-align: center;
    margin: auto;
    display: block;
}
.span-title{
  line-height: 80px;
}
.h-a-content{
    display: block;
    width: 100%;
    height: 100%;
    position: relative;
}
.h2-title{
    padding-left: 30px;
}
.li-contain{
}
.ul-con{
    padding: 0px;
}
.li-item{

    position: relative;
    padding: 0px;
    display:inline-block;
    background-color: rgba(204, 204, 204, 1);
    box-sizing: border-box;
    border-width: 1px;
    border-style: solid;
    border-color: rgba(0, 0, 0, 1);
    border-radius: 5px;
    font-weight: 400;
    font-style: normal;
    color: #000000;
    width: 140px;
    height: 40px;
    text-align: center;
    line-height: 40px;
    margin-right: 20px;
}

.w1{
    width: 125px;
}

.s-ul-contain{
}
.s-li-item{
}
.s-item-title{
}
.aui-list-theme{
    overflow: hidden;
    position: relative;
    padding: 10px 5px 0;
}
.aui-list-theme-item {
    width:288px;
    height: 140px;
    float: left;
    padding: 10px;
    margin: 0 10px 20px 10px;
    background: #fff;
    border-radius: 5px;
    color: #666;
    cursor: pointer;
}
.aui-list-img{
    height: 100%;
    width: 100%;
    overflow: hidden;
    background-image: linear-gradient(to bottom,#f8b591,#fb8a78);
    background-color: #fb8a78;
    text-align: center;
    color: #fff;
    padding: 1rem 0;
    border-radius: 5px;
    margin-bottom: 15px;
}
.aui-list-img h2 {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}
.aui-list-img h2 em {
    font-style: normal;
    font-weight: normal;
    font-size: 0.8rem;
}
.aui-list-img h3 {
    font-size: 0.7rem;
    font-weight: normal;
    border-bottom: 1px dashed #ffffff;
    width: 100px;
    padding-bottom: 0.3rem;
    margin: 0 auto;
}
.aui-list-img h4 {
    font-size: 0.95rem;
    font-weight: normal;
    margin-top: 0.5rem;
}
.row{
    margin-bottom: 10px;
}

.store-select{
    width:100%;
}

.edit-spn{
    position: relative;
    font-size: 14px;
    padding: 0px 10px;
}
.w2{
    width: 70px;
}
.edit-item{
    margin-top: 30px;
    position: relative;
}
.cur-item{
    color: #fff;
    background: #1890FF;
    border-color: #1890FF;
}
.w3{ width: 200px;}
.select-main{

    height: 200px;
    overflow-y: auto;
    width: 100%;
    padding: 5px;
}
.select-contan{
    position: relative;
    width: 300px;
}
.modal-dialog {
    width: 600px;
    margin: 0 auto;
    position: relative; /*脱离文档流*/
    top: 35%; 
}
</style>
    <div class="page-container"  id="app" v-cloak>
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-6 col-lg-4">

                  <ol class="breadcrumb">
                      <li>
                          <a href="index.html"><?=__('PLUS会员')?></a>
                      </li>
                      <li>
                          <strong><?=__('配置权益')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-8">
                  <div class="title-action pull-right">

                  </div>
              </div>
            </div>

          </section>

          <div class="content-wrap">
              <div class="panel panel-default panel-intro">

                <div class="panel-body">
                    <div class="tab-content">
                          <div class="tab-pane active" id="tab-site">

                                <form method="post" enctype="multipart/form-data" id="plus-form" name="form1"
                                      class="form-horizontal">


                                    <div class="form-group">
                                        <div class="row" >
                                            <div class="col-sm-4">
                                                <div class="h-contain">
                                                    <a href="javascript:void(0);" class="h-a-content tooltip-show"  data-toggle="tooltip" title="会员的用户可享受plus会员价">
                                                        <span class="span-title">plus会员权益？</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="h-contain">
                                                    <a href="javascript:void(0);" class="h-a-content tooltip-show"  data-toggle="tooltip" title="优惠券期限为领取后的一个月">
                                                        <span class="span-title">会员优惠券权益？</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="form-group">
                                        <div class="row" >
                                            <div class="col-sm-12">

                                                <div class="panel panel-default">
                                                    <div class="panel-heading">
                                                        <h3 class="panel-title h1-title">
                                                            平台优惠券
                                                        </h3>
                                                    </div>
                                                    <div class="panel-body">
                                                        <div class="row" >
                                                            <div class="col-sm-2">
                                                                <label class="control-label h2-title" >选择优惠券类型:</label>
                                                            </div>
                                                            <div class="col-sm-10">
                                                                <div class="li-contain">
                                                                    <ul class="ul-con">
                                                                        <li :class='["li-item",platVoucherType=="1" ? "cur-item" : ""]'  @click="handleSelectChange(1)">无门槛优惠券</li>
                                                                        <li :class='["li-item",platVoucherType=="2" ? "cur-item" : ""]' @click="handleSelectChange(2)">满减券</li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="row" v-if="platVoucherType == 1" >
                                                            <div class="col-sm-2">
                                                                <label class="control-label h2-title" for="platFreeVoucherNum">每月发放平台无门槛优惠券:</label>
                                                            </div>
                                                            <div class="col-sm-10">
                                                                <input class="form-control w1" @blur="handleFreeNumVour" id="platFreeVoucherNum" v-model="platFreeVoucherNum" name="platFreeVoucherNum"  aria-invalid="false">
                                                                <span class="">张 (最多设置10张)</span>
                                                            </div>

                                                        </div>
                                                        <div class="row" v-if="platVoucherType == 1">
                                                            <div class="col-sm-12">
                                                                <div class="aui-list-theme">
                                                                    <a class="aui-list-theme-item" v-for="(item,i) in platFreeVoucherList" :key="i" >
                                                                        <div class="aui-list-img" data-toggle="modal" @click="editPlatFreeItem(i)" data-target="#myModal">
                                                                            <h2><em>￥</em>{{item.price}}</h2>
                                                                            <h3>{{item.title}}</h3>
                                                                            <h4>{{item.price}}元优惠券</h4>
                                                                        </div>

                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>



                                                        <div class="row"  v-if="platVoucherType == 2" >
                                                            <div class="col-sm-2">
                                                                <label class="control-label  h2-title" for="platDiscountVoucherNum">每月发放平台满减优惠券:</label>
                                                            </div>
                                                            <div class="col-sm-10">
                                                                <input class="form-control w1" @blur="handleDiscountNumVour" id="platDiscountVoucherNum" v-model="platDiscountVoucherNum" name="platDiscountVoucherNum"   aria-invalid="false">
                                                                <span class="">张 (最多设置10张)</span>
                                                            </div>

                                                        </div>

                                                        <div class="row"  v-if="platVoucherType == 2">
                                                            <div class="col-sm-12">
                                                                <div class="aui-list-theme">
                                                                    <a class="aui-list-theme-item"  v-for="(item,i) in platDiscountVoucherList" :key="i">
                                                                        <div class="aui-list-img" data-toggle="modal" @click="editPlatDiscountItem(i)" data-target="#setPlatDiscountVoucher" >
                                                                            <h2><em>￥</em>{{item.price}}</h2>
                                                                            <h3>满{{item.limitmax}}可用</h3>
                                                                            <h4>满{{item.limitmax}}减{{item.price}}元</h4>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>





                                    <div class="form-group hide">
                                        <div class="row" >
                                            <div class="col-sm-12">

                                                <div class="panel panel-default">
                                                    <div class="panel-heading">
                                                        <h3 class="panel-title h1-title">
                                                            商家优惠券
                                                        </h3>
                                                    </div>
                                                    <div class="panel-body">



                                                        <div class="store-list" v-for="(storeitem,key) in soreVoucherList" :key="key">


                                                            <div class="row" >
                                                                <div class="col-sm-2">
                                                                    <label class="control-label h2-title" >选择商家:</label>

                                                                </div>
                                                                <div class="col-sm-10">

                                                                    <div class="dropdown  select-contan">
                                                                        <button type="button" class="btn dropdown-toggle store-select" id="dropdownMenu1" data-toggle="dropdown">
                                                                           {{storeitem.store_name}}
                                                                            <span class="caret" v-if="storeitem.store_id == 0"></span>
                                                                        </button>
                                                                        <ul v-if="storeitem.store_id == 0"  class="dropdown-menu select-main" role="menu" aria-labelledby="dropdownMenu1">
                                                                            <li role="presentation" v-for="(item,i) in storeList" :key="i" :store-id="item.store_id">
                                                                                <a @click="slelctOneStore(key,i)"  role="menuitem" :tabindex="item.store_id" href="javascript:void(0)">{{item.store_name}}</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>

                                                                </div>

                                                            </div>
                                                            <div class="row" >
                                                                <div class="col-sm-2">
                                                                    <label class="control-label h2-title" for="platnum">设置商家优惠券:</label>
                                                                </div>
                                                                <div class="col-sm-10">
                                                                    <input class="form-control w1"  @blur="handleStoreNumVour(key)"  v-model="storeitem.vouchernum" :name="'vouchernum['+ storeitem.store_id + ']'"   aria-invalid="false">
                                                                    <span class="s1-txt">张 </span>
                                                                    <span class="s2-txt">(开通可领取) </span>
                                                                </div>

                                                            </div>
                                                            <div class="row" >
                                                                <div class="col-sm-12">

                                                                    <div class="aui-list-theme">
                                                                        <a class="aui-list-theme-item" v-for="(vitem,ii) in storeitem.voucherlist" :key="ii">
                                                                            <div class="aui-list-img"  data-toggle="modal" @click="editStoreDiscountItem(key,ii)" data-target="#setStoreDiscountVoucher">
                                                                                <h2><em>￥</em>{{vitem.price}}</h2>
                                                                                <h3>满{{vitem.limitmax}}可用</h3>
                                                                                <h4>满{{vitem.limitmax}}减{{vitem.price}}元</h4>
                                                                            </div>
                                                                        </a>

                                                                    </div>


                                                                </div>
                                                            </div>


                                                        </div>



                                                        <div class="row" >
                                                            <div class="col-sm-4">
                                                                <button type="button" class="btn btn-primary" @click="addStoreVoucher"><span class="glyphicon glyphicon-plus"></span>添加</button>
                                                            </div>
                                                            <div class="col-sm-10">
                                                            </div>
                                                        </div>






                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>



                                    <div class="form-group bottom">
                                        <div class="col-sm-2 col-lg-4"></div>
                                        <div class="col-sm-8 col-lg-4">
                                            <a type="submit"
                                               class="btn btn-primary btn-single btn-block"
                                               id="submit-btn" @click="handleSave">

                                                <span><?=__('确认')?></span>
                                            </a>
                                        </div>
                                        <div class="col-sm- col-lg-4"></div>
                                    </div>
                                </form>
                          </div>


                        <!--基础设置-->




                    </div>

                </div>





              </div>
          </div>


    </div>



        <!---提示框信息---->

        <!-- 模态框（Modal） -->
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                            &times;
                        </button>
                        <h4 class="modal-title" id="myModalLabel">
                            设置优惠券额度
                        </h4>
                    </div>
                    <div class="modal-body">
                       <div class="v1-main">
                           <input class="form-control w3"  v-model="setPlatFreeVoucher.price"  placeholder="设置优惠券额度">
                       </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">关闭
                        </button>
                        <button type="button" style="background: #5264B3 !important;border-radius: 5px;" class="btn btn-default" data-dismiss="modal" @click="setSurePlatFreePrice">
                            提交更改
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="setPlatDiscountVoucher" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                            &times;
                        </button>
                        <h4 class="modal-title" id="myModalLabel">
                            设置满减券
                        </h4>
                    </div>
                    <div class="modal-body">
                        <div class="v1-main">
                            <label class="control-label item-txt" >满</label>
                            <input class="form-control w3"  v-model="setPlatDiscountVoucher.limit"  placeholder="">
                            <label class="control-label item-txt" >减</label>
                            <input class="form-control w3"  v-model="setPlatDiscountVoucher.price"  placeholder="">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">关闭
                        </button>
                        <button type="button" style="background: #5264B3 !important;border-radius: 5px;" class="btn btn-default" data-dismiss="modal" @click="setSurePlatDiscountPrice">
                            提交更改
                        </button>
                    </div>
                </div>
            </div>
        </div>



        <div class="modal fade" id="setStoreDiscountVoucher" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                            &times;
                        </button>
                        <h4 class="modal-title" id="myModalLabel">
                            设置商家满减券
                        </h4>
                    </div>
                    <div class="modal-body">
                        <div class="v1-main">
                            <label class="control-label item-txt" >满</label>
                            <input class="form-control w3"  v-model="storeSetDiscountVoucher.limit"  placeholder="">
                            <label class="control-label item-txt" >减</label>
                            <input class="form-control w3"  v-model="storeSetDiscountVoucher.price"  placeholder="">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">关闭
                        </button>
                        <button type="button" style="background: #5264B3 !important;border-radius: 5px;" class="btn btn-default" data-dismiss="modal" @click="setSureStoreDiscountPrice">
                            提交更改
                        </button>
                    </div>
                </div>
            </div>
        </div>




        <!---提示框信息---->


    </div>



<link rel="stylesheet" type="text/css" href="<?=$this->css('plugins/validator/jquery.validator',true)?>" />
<script type="text/javascript" src="<?=$this->js('plugins/validator/jquery.validator',true)?>"></script>
<script type="text/javascript" src="<?=$this->js('plugins/validator/local/zh_CN',true)?>"></script>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script type="text/javascript" src="<?= $this->js('img-upload') ?>"></script>
<script src="<?=$this->js('vue.min', true)?>"></script>
<script src="<?=$this->js('jquery.twbsPagination', true)?>"></script>

<!--
 使用vue实现
 -->
<script>

    var app = new Vue({
        el: '#app',
        data: {
            storeList:[],
            platFreeVoucherNum:0,
            platDiscountVoucherNum:0,
            platFreeVoucherList:[],
            platDiscountVoucherList:[],
            soreVoucherList:[],
            platVoucherType:1,
            setPlatFreeVoucher:{index:0,price:0},
            setPlatDiscountVoucher:{index:0,price:0,limit:0},
            storeSetDiscountVoucher:{index:0,subindex:0,price:0,limit:0},
            btnCans:false,

        },
        methods: {
            initData(){
                // 初始化数据信息
                var _this = this;
                var param = {};
                $.ajax({
                    type: 'post',
                    url:SYS.CONFIG.index_url+'?ctl=Plus_Base&met=plusSetInfos&typ=json',
                    data: param,
                    dataType: 'json',
                    success: function (result)
                    {
                        if( result.status == 200 ){
                            _this.btnCans = true ;
                            var data = result.data ;
                            _this.storeList = data.storeList;
                            _this.platFreeVoucherNum = data.platFreeVoucherNum;
                            _this.platDiscountVoucherNum = data.platDiscountVoucherNum;
                            _this.platFreeVoucherList = data.platFreeVoucherList;
                            _this.platDiscountVoucherList = data.platDiscountVoucherList;
                            _this.soreVoucherList = data.soreVoucherList;

                        }
                    }
                });
            },
            handleSelectChange(type = 1){
                this.platVoucherType  = type;
            },
            handleFreeNumVour(){
                // 处理无门槛优惠券
                var  platFreeVoucherNum = this.platFreeVoucherNum;
                if(platFreeVoucherNum>10){
                    //platFreeVoucherNum = 10 ;
                    //this.platFreeVoucherNum = platFreeVoucherNum ;
                    return true ;
                }

                var platFreeVoucherList = this.platFreeVoucherList ;

                var curItem = [] ;
                for(var i = 0 ; i<platFreeVoucherNum ; i++){
                  if(typeof platFreeVoucherList[i] !='undefined'){
                      curItem.push(platFreeVoucherList[i]);
                  }else{
                       var item = {};
                           item.id=0;
                           item.title="无门槛优惠券";
                           item.subtitle="无门槛优惠券";
                           item.price="0";
                           item.act="1";
                           curItem.push(item);
                  }
                }
                this.platFreeVoucherList = curItem ;


            },
            handleDiscountNumVour(){
                // 设置平台满减优惠券
                var  platDiscountVoucherNum = this.platDiscountVoucherNum;
                if(platDiscountVoucherNum>10){

                    return true ;
                }

                var platDiscountVoucherList = this.platDiscountVoucherList ;

                var curItem = [] ;
                for(var i = 0 ; i<platDiscountVoucherNum ; i++){
                    if(typeof platDiscountVoucherList[i] !='undefined'){
                        curItem.push(platDiscountVoucherList[i]);
                    }else{
                        var item = {};
                        item.id=0;
                        item.title="满减优惠券";
                        item.subtitle="满减优惠券";
                        item.price="0";
                        item.limitmax="0";
                        item.act="1";
                        curItem.push(item);
                    }
                }
                this.platDiscountVoucherList = curItem ;

            },
            handleStoreNumVour(key){
                // 设置店铺的优惠券
                var soreVoucherList = this.soreVoucherList[key] ;
                var vouchernum = soreVoucherList.vouchernum ;

                if(vouchernum>10){
                    return true ;
                }

                var voucherlist = soreVoucherList.voucherlist ;

                var curItem = [] ;
                for(var i = 0 ; i<vouchernum ; i++){
                    if(typeof voucherlist[i] !='undefined'){
                        curItem.push(voucherlist[i]);
                    }else{
                        var item = {};
                        item.id=0;
                        item.title="满减优惠券";
                        item.subtitle="满减优惠券";
                        item.price="0";
                        item.limitmax="0";
                        item.act="1";
                        curItem.push(item);
                    }
                }
                this.soreVoucherList[key].voucherlist = curItem ;


            },
            editPlatFreeItem(i){
                this.setPlatFreeVoucher = {} ;
                // 编辑平台无门槛优惠券
                var price =   this.platFreeVoucherList[i]["price"] ;
                var item = {};
                item.index = i;
                item.price = price;
                this.setPlatFreeVoucher = item ;
            },
            setSurePlatFreePrice(){
                var setPlatFreeVoucher = this.setPlatFreeVoucher ;
                var index = setPlatFreeVoucher.index;
                var price = setPlatFreeVoucher.price;
                this.platFreeVoucherList[index]["price"] = price ;
            },
            editPlatDiscountItem(i){
                this.setPlatDiscountVoucher = {} ;
                // 编辑平台满减优惠券
                var price =   this.platDiscountVoucherList[i]["price"] ;
                var limit =   this.platDiscountVoucherList[i]["limitmax"] ;
                var item = {};
                item.index = i;
                item.price = price;
                item.limit = limit;
                this.setPlatDiscountVoucher = item ;

            },
            setSurePlatDiscountPrice(){
                var setPlatDiscountVoucher = this.setPlatDiscountVoucher ;
                var index = setPlatDiscountVoucher.index;
                var price = setPlatDiscountVoucher.price;
                var limit = setPlatDiscountVoucher.limit;
                this.platDiscountVoucherList[index]["price"] = price ;
                this.platDiscountVoucherList[index]["limitmax"] = limit ;
            },
            setSureStoreDiscountPrice(){
                var storeSetDiscountVoucher = this.storeSetDiscountVoucher ;
                var index = storeSetDiscountVoucher.index;
                var price = storeSetDiscountVoucher.price;
                var limit = storeSetDiscountVoucher.limit;
                var subindex = storeSetDiscountVoucher.subindex;
                this.soreVoucherList[index]["voucherlist"][subindex]["price"] = price ;
                this.soreVoucherList[index]["voucherlist"][subindex]["limitmax"] = limit ;


            },
            editStoreDiscountItem(key,ii){
                // 设置商家优惠券
                this.storeSetDiscountVoucher = {} ;
                // 编辑平台无门槛优惠券
                var price =   this.soreVoucherList[key]["voucherlist"][ii]["price"] ;
                var limit =   this.soreVoucherList[key]["voucherlist"][ii]["limitmax"] ;
                var item = {};
                item.index = key;
                item.price = price;
                item.limit = limit;
                item.subindex = ii;
                this.storeSetDiscountVoucher = item ;
            },
            addStoreVoucher(){
                // 添加店优惠券
                var  item = {};
                item.store_id = 0 ;
                item.store_name = "选择店铺" ;
                item.vouchernum = "0" ;
                var voucherlist = [] ;
                item.voucherlist = voucherlist ;
                this.soreVoucherList.push(item);

            },
            slelctOneStore(key,i){
                // 选择店铺
              var storeInfo = this.storeList[i];
              this.soreVoucherList[key].store_id = storeInfo.store_id;
              this.soreVoucherList[key].store_name = storeInfo.store_name;
            },
            saveSets(){
                var _this = this;
                if(!this.btnCans ){
                    return true ;
                }
                this.btnCans = false;
                var param = {};
                param.platFreeVoucherNum = this.platFreeVoucherNum ;
                param.platDiscountVoucherNum = this.platDiscountVoucherNum ;
                param.platFreeVoucherList = this.platFreeVoucherList ;
                param.platDiscountVoucherList = this.platDiscountVoucherList ;
                param.soreVoucherList = this.soreVoucherList ;


                Public.ajax({
                    type: 'post',
                    url:SYS.CONFIG.index_url+'?ctl=Plus_Base&met=plusSetSave&typ=json',
                    data: param,
                    dataType: 'json',
                    success: function (result)
                    {
                        if( result.status == 200 ){
                            // 刷新一下页面
                            _this.initData();
                            parent.Public.tips({content : __(result.msg)});
                        } else {
                            parent.Public.tips({type: 1, content : __(result.msg)});
                        }
                    }
                });
            },
            validator(){

                var _this = this;
                $('#plus-form').validator({
                    theme: 'yellow_right',
                    timely: true,
                    fields: {
                        'mothcash':   'required;number',
                        'seaoncash':   'required;number',
                        'yearcash':    'required;number'
                    },
                    valid: function(form){
                        _this.saveSets();
                    }
                })
            },
            handleSave(){
                $('#plus-form').trigger("submit");
            },
            handleNumbrtInput3(e) {
                // 去掉负数
                e.target.value=e.target.value.replace(/[^\d]/g,'');
                if(this.form.activity_rule.limitQuantity>=0){
                }else{
                    this.form.activity_rule.limitQuantity = e.target.value.replace(/[^\d]/g,'') ;
                }
            }

        },
        computed: {

        },
        watch: {

        },
        mounted() {
            _this = this;
            this.$nextTick(function () {
                _this.validator();
            })
        },
        created() {
            // 初始化日期函数
            _this = this;
            this.$nextTick(function () {
                _this.initData();
            })

        },

    });


</script>



