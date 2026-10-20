<?php if (!defined('ROOT_PATH')) exit('No Permission');?>
<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

<style>
a {
  /* color: #5264B3; */
}
.modal-backdrop{
 display: none;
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

.panel .panel-heading {
  padding-bottom: 0;
}
.nav.nav-tabs>li>a {
  background:#ffffff;
  font-size: 15px;
  padding-top: 0;
  padding-bottom: 10px;
  padding-left: 0;
  padding-right: 0;
  margin-right: 50px;
}

.nav.nav-tabs>li.active>a {
    border: 0;
    border-bottom: 2px solid #5264B3;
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


#table {
    font-size: 14px;
}
#table thead {
    background: #F4F6FF;
}

.btn-detail,
.btn-verify,
.btn-close,
.btn-detail,
.btn-delone,
.btn-editone {
  margin: 0 3px;
}
.btn-detail.disabled,
.btn-verify.disabled,
.btn-close.disabled,
.btn-detail.disabled,
.btn-delone.disabled,
.btn-editone.disabled {
    filter: alpha(opacity=65);
    -webkit-box-shadow: none;
    box-shadow: none;
    opacity: .65;
    pointer-events: none;
}
 .dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
      background-color: #F4F6FF !important;
      color: #000;
  }
.img-thumbnail  .picture_upload_replace img {
    width: 100%;
}
.form-horizontal .control-label {
    color: #434343;
}
.tab-item{
    text-align: center;
    width: 200px;
    margin: auto;
}
.item-title{
    margin-bottom: 20px;
    font-size: 18px;
    font-weight: bold;
    color: #434343 !important;
}
.item-main .form-control{
    text-align: center !important;
    color: #434343 !important;
}
.help-block{
    color: #434343 !important;
    text-align: left;
}
.bottom{
    margin-top: 100px;
}
 .item-img {
    width:auto;
    text-align: center;
    padding: 10px;
    position: relative;
    float: left;
}
.item-img .item-picmain .picmain-h {
    display: block;
    width: 100px;
    height: 70px;
    margin: auto;
    line-height: 70px;
    font-size: 36px;
    font-weight: 900;
}
 .item-img .item-picmain {
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,1);
    box-shadow: 0px 1px 0px 0px rgb(0 0 0 / 7%);
    border-radius: 1px 1px 1px 1px;
    margin: auto;
    overflow: hidden;
}
.col-lg-4{
  width: 100px;
}
.col-sm-2{
  width: 120px;
}
.pp{
  margin-top: 35px;
}
.delete_pic1{
    top: -7px;right: -7px;
}
</style>
    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-6">

                  <ol class="breadcrumb">
                      <li>
                          <a href="index.html"><?=__('分销')?></a>
                      </li>
                      <li>
                          <strong><?=__('分销门槛设置')?></strong>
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
              <div class="panel panel-default panel-intro" id="app" v-cloak>

                <div class="panel-body">
                    <div class="tab-content">
                          <div class="tab-pane active" id="tab-site">

                                <form method="post" enctype="multipart/form-data" id="plus-form" name="form1"
                                      class="form-horizontal">

                                <div>  
                                	<h4>消费升级</h4>
                                    <div class="form-group">
                                      
                                        <label class="col-sm-2 control-label" for="consumption"><?=__('累计消费')?></label>

                                        <div class="col-lg-4">
                                            <input id="consumption_one" name="consumption[consumption_one]"
                                                   v-model="consumption_one"
                                                   class="form-control" type="text"/>
                                            <!-- <p class="help-block">网站名称，将显示在前台顶部欢迎信息等位置</p> -->
                                        </div>
                                        <label class=" control-label" for="consumption_one"><?=__('元 后成为初级分销商')?></label>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="consumption_two"><?=__('累计消费')?></label>

                                        <div class="col-lg-4">
                                            <input id="consumption_two" name="consumption[consumption_two]"
                                                   v-model="consumption_two"
                                                   class="form-control" type="text"/>
                                            <!-- <p class="help-block">网站名称，将显示在前台顶部欢迎信息等位置</p> -->
                                        </div>
                                        <label class="control-label" for="consumption_two"><?=__('元 后成为中级分销商')?></label>
                                    </div>
                                    <div class="form-group">
                                        
                                        <label class="col-sm-2 control-label" for="consumption_three"><?=__('累计消费')?></label>

                                        <div class="col-lg-4">
                                            <input id="consumption_three" name="consumption[consumption_three]"
                                                   v-model="consumption_three"
                                                   class="form-control" type="text"/>
                                            <!-- <p class="help-block">网站名称，将显示在前台顶部欢迎信息等位置</p> -->
                                        </div>
                                        <label class=" control-label" for="consumption_three"><?=__('元 后成为高级分销商')?></label>
                                    </div>
                                </div>

                                <div>  
                                	<h4>邀请升级</h4>
                                    <div class="form-group">
                                        
                                        <label class="col-sm-2 control-label" for="invitation"><?=__('累计邀请')?></label>

                                        <div class="col-lg-4">
                                            <input id="invitation_one" name="invitation[invitation_one]"
                                                   v-model="invitation_one"
                                                   class="form-control" type="text"/>
                                            <!-- <p class="help-block">网站名称，将显示在前台顶部欢迎信息等位置</p> -->
                                        </div>
                                        <label class=" control-label" for="invitation_one"><?=__('人 后成为初级分销商')?></label>
                                    </div>
                                    <div class="form-group">
                                       
                                        <label class="col-sm-2 control-label" for="invitation_two"><?=__('累计邀请')?></label>

                                        <div class="col-lg-4">
                                            <input id="invitation_two" name="invitation[invitation_two]"
                                                   v-model="invitation_two"
                                                   class="form-control" type="text"/>
                                            <!-- <p class="help-block">网站名称，将显示在前台顶部欢迎信息等位置</p> -->
                                        </div>
                                        <label class=" control-label" for="invitation_two"><?=__('人 后成为中级分销商')?></label>
                                    </div>
                                    <div class="form-group">
                                        
                                        <label class="col-sm-2 control-label" for="invitation_three"><?=__('累计邀请')?></label>

                                        <div class="col-lg-4">
                                            <input id="invitation_three" name="invitation[invitation_three]"
                                                   v-model="invitation_three"
                                                   class="form-control" type="text"/>
                                            <!-- <p class="help-block">网站名称，将显示在前台顶部欢迎信息等位置</p> -->
                                        </div>
                                        <label class="control-label" for="invitation_three"><?=__('人 后成为高级分销商')?></label>
                                    </div>
                                </div>
                                
                                <div>  
                                    <h4>礼包升级</h4>
                                    <div class="form-group">
                                        <h5>初级分销商礼包</h5>
                                        <div>
                                            

                                            <div class="item-img" v-if="selectData11.product_id">                       
                                              <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,11)">
                                                   <div class="picmain-h">
                                                     <img :src="selectData11.product_image" width="100" height="100">
                                                   </div>
                                                   <p class="pp">{{selectData11.product_name}}</p>
                                              <input name="primary_product_id[]" type="hidden" v-model="selectData11.product_id">                  
                                              </div>

                                                <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle" @click="delepro(11)"></div>
                                            </div>
                                            <div v-else class="item-img">                       
                                              <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,11)">
                                                   <div class="picmain-h">
                                                     <span class="addpus">+</span>
                                                   </div>
                                              <input name="primary_product_id[]" type="hidden">                  
                                              </div>

                                              
                                            </div>
                                            
                                            
                                            <div class="item-img" v-if="selectData12.product_id">                       
                                              <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,12)">
                                                   <div class="picmain-h">
                                                     <img :src="selectData12.product_image" width="100" height="100">
                                                   </div>
                                                   <p class="pp">{{selectData12.product_name}}</p>
                                              <input name="primary_product_id[]" type="hidden" v-model="selectData12.product_id">                  
                                              </div>
                                                <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle"  @click="delepro(12)"></div>
                                            </div>
                                            <div v-else class="item-img">                       
                                            <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,12)">
                                                 <div class="picmain-h">
                                                   <span class="addpus">+</span>
                                                 </div>
                                            <input name="primary_product_id[]" type="hidden" value="">                  
                                            </div>
                                            </div>
                                      
                                            <div class="item-img" v-if="selectData13.product_id">                       
                                              <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,13)">
                                                   <div class="picmain-h">
                                                     <img :src="selectData13.product_image" width="100" height="100">
                                                   </div>
                                                   <p class="pp">{{selectData13.product_name}}</p>
                                              <input name="primary_product_id[]" type="hidden" v-model="selectData13.product_id">                  
                                              </div>
                                                <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle"  @click="delepro(13)"></div>
                                            </div> 
                                            <div v-else class="item-img">                       
                                            <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,13)">
                                                 <div class="picmain-h">
                                                   <span class="addpus">+</span>
                                                 </div>
                                            <input name="primary_product_id[]" type="hidden" value="">                  
                                            </div>
                                            </div>
                                           
                                        </div>
                                    </div>
                                    <div>  
                                    <div class="form-group">
                                        <h5>中级分销商礼包</h5>
                                        <div>
                                           <div class="item-img" v-if="selectData21.product_id">                       
                                              <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,21)">
                                                   <div class="picmain-h">
                                                     <img :src="selectData21.product_image" width="100" height="100">
                                                   </div>
                                                   <p class="pp">{{selectData21.product_name}}</p>
                                              <input name="primary_product_id[]" type="hidden" v-model="selectData21.product_id">                  
                                              </div>
                                               <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle"  @click="delepro(21)"></div>
                                            </div>

                                            <div v-else class="item-img">                       
                                            <div  data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,21)">
                                                 <div class="picmain-h">
                                                   <span class="addpus">+</span>
                                                 </div>
                                                 <input name="intermediate_product_id[]" type="hidden" value="">                  
                                            </div>
                                           
                                            </div>
                                    
                                            <div class="item-img" v-if="selectData22.product_id">                       
                                              <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,22)">
                                                   <div class="picmain-h">
                                                     <img :src="selectData22.product_image" width="100" height="100">
                                                   </div>
                                                   <p class="pp">{{selectData22.product_name}}</p>
                                              <input name="primary_product_id[]" type="hidden" v-model="selectData22.product_id">                  
                                              </div>
                                                <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle"  @click="delepro(22)"></div>
                                            </div>
                                            <div v-else class="item-img">                       
                                            <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,22)">
                                                 <div class="picmain-h">
                                                   <span class="addpus">+</span>
                                                 </div>
                                            <input name="intermediate_product_id[]" type="hidden" value="">                  
                                            </div>
                                            </div>
                                      
                                            <div class="item-img" v-if="selectData23.product_id">                       
                                              <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,23)">
                                                   <div class="picmain-h">
                                                     <img :src="selectData23.product_image" width="100" height="100">
                                                   </div>
                                                   <p class="pp">{{selectData23.product_name}}</p>
                                              <input name="primary_product_id[]" type="hidden" v-model="selectData23.product_id">                  
                                              </div>
                                                <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle"  @click="delepro(23)"></div>
                                            </div>
                                            <div v-else class="item-img">                       
                                            <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,23)">
                                                 <div class="picmain-h">
                                                   <span class="addpus">+</span>
                                                 </div>
                                            <input name="intermediate_product_id[]" type="hidden" value="" >          
                                            </div>
                                            </div>
                                           
                                        </div>
                                    </div>
                                    <div>  
                                  <div class="form-group">
                                        <h5>高级分销商礼包</h5>
                                        <div>
                                          
                                            <div class="item-img" v-if="selectData31.product_id">                       
                                              <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,31)">
                                                   <div class="picmain-h">
                                                     <img :src="selectData31.product_image" width="100" height="100">
                                                   </div>
                                                   <p class="pp">{{selectData31.product_name}}</p>
                                              <input name="primary_product_id[]" type="hidden" v-model="selectData31.product_id">                  
                                              </div>
                                                <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle"  @click="delepro(31)"></div>
                                            </div>
                                            <div v-else class="item-img">                       
                                            <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,31)">
                                                 <div class="picmain-h">
                                                   <span class="addpus">+</span>
                                                 </div>
                                                <input name="senior_product_id[]" type="hidden" value="">     
                                            </div>
                                            </div>
                                    
                                            <div class="item-img" v-if="selectData32.product_id">                       
                                              <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,32)">
                                                   <div class="picmain-h">
                                                     <img :src="selectData32.product_image" width="100" height="100">
                                                   </div>
                                                   <p class="pp">{{selectData32.product_name}}</p>
                                              <input name="primary_product_id[]" type="hidden" v-model="selectData32.product_id">                  
                                              </div>
                                                <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle"  @click="delepro(32)"></div>
                                            </div>
                                            <div v-else class="item-img">                       
                                            <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,32)">
                                                <div class="picmain-h">
                                                    <span class="addpus">+</span>
                                                </div>
                                                <input name="senior_product_id[]" type="hidden" value="">     
                                            </div>
                                            </div>
                                      
                                            <div class="item-img" v-if="selectData33.product_id">                       
                                              <div data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,33)">
                                                   <div class="picmain-h">
                                                     <img :src="selectData33.product_image" width="100" height="100">
                                                   </div>
                                                   <p class="pp">{{selectData33.product_name}}</p>
                                              <input name="primary_product_id[]" type="hidden" v-model="selectData33.product_id">                  
                                              </div>
                                                <div class="delete_pic1 l-tab-links-item-close fa fa-times-circle"   @click="delepro(33)"></div>
                                            </div>
                                            <div v-else class="item-img">                       
                                            <div  data-target="#productModal" data-toggle="modal" class="item-picmain btn blue" @click="selectgoods(1,33)">
                                                <div class="picmain-h">
                                                   <span class="addpus" >+</span>
                                                </div>
                                                <input name="senior_product_id[]" type="hidden" value="">      
                                            </div>
                                            </div>
                                           
                                        </div>
                                    </div>
                                </div>


                                        <div style="display: none;" class="modal fade" role="dialog" id="productModal" aria-labelledby="productModalLabel" aria-hidden="true">
        <div class="modal-dialog" style="width: 900px">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <form class="form-inline mtb0" style="margin-bottom: 0">
                        <div class="form-group mtb0" style="margin-right: -15px;margin-left: 1px;display: inline-block;margin-bottom: 0;vertical-align: middle;" >
                            <label for="product_name" class="form-label"   ><?=__('商品名称')?>:</label>
                            <input type="input" v-model="searchData.product_name" class="form-control input-text" placeholder=""  autocomplete="off" >
                        </div>


                        <div class="form-group mtb0" style="margin-left: 5px;display: inline-block;margin-bottom: 0px;vertical-align: middle;" >
                            <label for="product_id" class="form-label"><?=__('产品SPU')?>:</label>
                            <input type="input"  v-model="searchData.product_id"  id="product_id" class="form-control input-text" placeholder="" autocomplete="off"  >
                        </div>

                        <div class="btn-group">
                            <a class="btn btn-default btn-primary btn-defined" @click="searchHandle"><?=__('查询')?></a>
                        </div>

                    </form>
                </div>
                <div class="modal-body">
                    <div class="table-wrapper w100">
                        <table class="table table-bordered table-manage w100">
                            <tr>
                                <th>商品信息</th>
                                <th>原价（元）</th>
                                <th>操作</th>
                            </tr>
                            <tr :key="index" v-for="(item,index) in productData.items">
                                <td class="product-cell flex">
                                    
                                    <img :src="item.product_image" width="50">
                                    <dl>
                                       <dt>{{item.product_name}}</dt>
                                       <dd>库存：{{item.product_quantity}}</dd>
                                      
                                    </dl>
                                </td>
                                <td>{{item.product_unit_price}}</td>
                                
                                <td>
                                   
                                    <template>
                                        <a href="javascript:;" class="btn btn-primary" @click="clickHandle(item,1)"  >加入礼包</a>
                                    </template>
                                    
                                </td>
                            </tr>
                        </table>
                        
                        <ul class="pagination" id="pagination" v-if="productData.total　> 1" style="padding: 0;margin: 0"></ul>
                        
                    </div>


                </div>
               
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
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
            consumption_one:"0",
            consumption_two:"0",
            consumption_three:"0",
            invitation_one:"0",
            invitation_two:"0",
            invitation_three:"0",
            productData:{
                page: 1,
                records: 0,
                total: 0,
                items: []
            },
            selectData11:{},
            selectData12:{},
            selectData13:{},
            selectData21:{},
            selectData22:{},
            selectData23:{},
            selectData31:{},
            selectData32:{},
            selectData33:{},
            level:0,
            selectData:{},
            searchData:{
                product_state_id:1001,
                product_name:'',
                product_id:''
            },
        },
        methods: {
            delepro:function (type){
                 if(type == 11){
                 this.selectData11 = {};
                }
                if(type == 12){
                    this.selectData12 = {};
                }
                if(type == 13){
                    this.selectData13 = {};
                }
                if(type == 21){
                    this.selectData21 = {};
                }
                if(type == 22){
                    this.selectData22 = {};
                }
                if(type == 23){
                    this.selectData23 = {};
                }

                if(type == 31){
                    this.selectData31 = {};
                }
                if(type == 32){
                    this.selectData32 = {};
                }
                if(type == 33){
                    this.selectData33 = {};
                }


            },
            initData(){
                // 初始化数据信息
                var _this = this;
                var param = {};
                $.ajax({
                    type: 'post',
                    url:SYS.CONFIG.index_url+'?ctl=Distribution_ThresholdConfig&met=detail&typ=json',
                    data: param,
                    dataType: 'json',
                    success: function (result)
                    {
                        if( result.status == 200 ){
                            var info = result.data.items ;
                            var data = result.data;
                            if(typeof info[0] != 'undefined'){


                            if(info[0].config_key=='consumption_one'){
                                _this.consumption_one = info[0].config_value ;
                               
                            }
                            if(info[2].config_key=='consumption_two'){
                                _this.consumption_two = info[2].config_value ;
                                
                            }
                            if(info[1].config_key=='consumption_three'){
                                _this.consumption_three = info[1].config_value ;
                               
                            }
                             if(info[3].config_key=='invitation_one'){
                                _this.invitation_one = info[3].config_value ;
                               
                            }
                            if(info[5].config_key=='invitation_two'){
                                _this.invitation_two = info[5].config_value ;
                               
                            }
                            if(info[4].config_key=='invitation_three'){
                                _this.invitation_three = info[4].config_value ;
                               
                            }

                            }


                            if(data.selectData11){
                               _this.selectData11 = data.selectData11;
                            }
                            if(data.selectData12){
                               _this.selectData12 = data.selectData12;
                            }
                            if(data.selectData13){
                               _this.selectData13 = data.selectData13;
                            }

                            if(data.selectData21){
                               _this.selectData21 = data.selectData21;
                            }
                            if(data.selectData22){
                               _this.selectData22 = data.selectData22;
                            }
                            if(data.selectData23){
                               _this.selectData23 = data.selectData23;
                            }

                            if(data.selectData31){
                               _this.selectData31 = data.selectData31;
                            }
                            if(data.selectData32){
                               _this.selectData32 = data.selectData32;
                            }
                            if(data.selectData33){
                               _this.selectData33 = data.selectData33;
                            }
                        }
                    }
                });
            },



            saveSets(){
                var _this = this;

                var param = {};
                param.consumption_one = _this.consumption_one ;
                param.consumption_two = _this.consumption_two ;
                param.consumption_three = _this.consumption_three ;
                param.invitation_one = _this.invitation_one ;
                param.invitation_two = _this.invitation_two ;
                param.invitation_three = _this.invitation_three ;
                param.selectData11 = _this.selectData11;
                param.selectData12 = _this.selectData12;
                param.selectData13 = _this.selectData13;
                param.selectData21 = _this.selectData21;
                param.selectData22 = _this.selectData22;
                param.selectData23 = _this.selectData23;
                param.selectData31 = _this.selectData31;
                param.selectData32 = _this.selectData32;
                param.selectData33 = _this.selectData33;
                Public.ajax({
                    type: 'post',
                    url:SYS.CONFIG.index_url+'?ctl=Distribution_ThresholdConfig&met=save&typ=json',
                    data: param,
                    dataType: 'json',
                    success: function (result)
                    {
                        if( result.status == 200 ){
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
                        'consumption_one':   'required;number',
                        'consumption_two':   'required;number',
                        'consumption_three':    'required;number',
                        'invitation_one':   'required;number',
                        'invitation_two':   'required;number',
                        'invitation_three':   'required;number'
                        
                    },
                    valid: function(form){
                        _this.saveSets();
                    }
                })
            },

            selectgoods:function (page,level){
                var _this = this;
                _this.level = level;
                this.getProduct(page,level);
            },
            getProduct( page,level ){
                // if( this.hold ){
                //     return;
                // }
                var _this = this;
                var params = this.searchData;
                params.page = page ? page : 1;
                params.rows = 8;
                // params.category_id = $('#category_id').val();

                $.ajax({
                    type: 'get',
                    url:SYS.CONFIG.index_url+'?mdu=seller&ctl=Product_Base&met=listsSpu&typ=json',
                    data: params,
                    dataType: 'json',
                    success: function (result)
                    {   
                        
                        _this.hold = false;
                        if( result.status == 200 ){
                            _this.productData = result.data;
                            _this.renderPage();
                        }
                    }
                });
            },
            searchHandle(){
                this.hold = false;
                this.getProduct(1);
            },
            renderPage(){
                var _this = this;
                this.$nextTick(function () {
                    $('#pagination').pagination({
                        items: _this.productData.total,
                        itemOnPage: 8,
                        currentPage: _this.productData.page,
                        cssStyle: '',
                        prevText: '<span aria-hidden="true">&laquo;</span>',
                        nextText: '<span aria-hidden="true">&raquo;</span>',
                        onPageClick: function (page, evt) {
                            if( page != _this.productData.page ){
                                _this.getProduct( page );
                            }
                        }
                    });
                })
            },
            clickHandle(item,type){
                var _this = this;
                var level =_this.level;
                var product_id = item.product_id;
                for( var i in item.items ){
                    item.items[i].selected = true;
                }
                console.log(level);
                if( type === 1 ){
                    if(level==11){
                        _this.selectData11 = item;
                    }
                    if(level==12){
                        _this.selectData12 = item;
                    }
                    if(level==13){
                        _this.selectData13 = item;
                    }
                    if(level==21){
                       _this.selectData21 = item;
                    }
                    if(level==22){
                        _this.selectData22= item;
                    }
                    if(level==23){
                       _this.selectData23= item;
                    }
                    if(level==31){
                        _this.selectData31 = item;
                    }
                    if(level==32){
                        _this.selectData32 = item;
                    }
                    if(level==33){
                        _this.selectData33 = item;
                    }
                    console.log(_this.selectData11);
                    
                } else {
                    _this.$delete(_this.selectData,product_id);
                }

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



