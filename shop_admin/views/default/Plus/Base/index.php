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
</style>
    <div class="page-container">
     <div class="main-content">
          <section class="content-header">
            <div class="row">
               <div class="col-sm-6 col-lg-4">

                  <ol class="breadcrumb">
                      <li>
                          <a href="index.html"><?=__('PLUS会员')?></a>
                      </li>
                      <li>
                          <strong><?=__('会员价格设置')?></strong>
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


                                    <div class="form-group">
                                        <div class="row" >
                                            <div class="col-sm-4">
                                                 <div class="tab-item">
                                                      <div class="item-title">
                                                          <label class="control-label" for="mothcash"><?=__('月卡')?></label>
                                                      </div>
                                                      <div class="item-main">
                                                          <input id="mothcash" name="mothcash"  v-model="mothcash" placeholder="请输入价格"  class="form-control" type="text"/>
                                                          <p class="help-block">按月付，有效期一个月</p>
                                                      </div>
                                                 </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="tab-item">
                                                    <div class="item-title">
                                                        <label class="control-label" for="seaoncash"><?=__('季卡')?></label>
                                                    </div>
                                                    <div class="item-main">
                                                        <input id="seaoncash" name="seaoncash" v-model="resoncash" placeholder="请输入价格" class="form-control" type="text"/>
                                                        <p class="help-block">按月付，三个月为一个季度</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="tab-item">
                                                    <div class="item-title">
                                                        <label class="control-label" for="yearcash"><?=__('年卡')?></label>
                                                    </div>
                                                    <div class="item-main">
                                                        <input id="yearcash" name="yearcash" v-model="yearcash"  placeholder="请输入价格" class="form-control" type="text"/>
                                                        <p class="help-block">按年付款，有效期一年</p>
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
            mothcash:"0.00",
            resoncash:"0.00",
            yearcash:"0.00",
            mothcost:{
                card_name:"月卡",
                card_price:"0.00",
            },
            reasoncost:{
                card_name:"季卡",
                card_price:"0.00",
            },
            yearcost:{
                card_name:"年卡",
                card_price:"0.00",
            }
        },
        methods: {
            initData(){
                // 初始化数据信息
                var _this = this;
                var param = {};
                $.ajax({
                    type: 'post',
                    url:SYS.CONFIG.index_url+'?ctl=Plus_Base&met=detail&typ=json',
                    data: param,
                    dataType: 'json',
                    success: function (result)
                    {
                        if( result.status == 200 ){
                            var info = result.data ;
                            if(info.mothcost){
                                _this.mothcost = info.mothcost ;
                                if(typeof  info.mothcost.card_price != "undefined"){
                                    _this.mothcash = info.mothcost.card_price ;
                                }
                            }
                            if(info.reasoncost){
                                _this.reasoncost = info.reasoncost ;
                                if(typeof  info.reasoncost.card_price != "undefined"){
                                    _this.resoncash = info.reasoncost.card_price ;
                                }
                            }
                            if(info.yearcost){
                                _this.yearcost = info.yearcost ;
                                if(typeof  info.yearcost.card_price != "undefined"){
                                    _this.yearcash = info.yearcost.card_price ;
                                }
                            }

                        }
                    }
                });
            },



            saveSets(){
                var _this = this;

                var param = {};
                param.mothcash = _this.mothcash ;
                param.resoncash = _this.resoncash ;
                param.yearcash = _this.yearcash ;

                Public.ajax({
                    type: 'post',
                    url:SYS.CONFIG.index_url+'?ctl=Plus_Base&met=save&typ=json',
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



