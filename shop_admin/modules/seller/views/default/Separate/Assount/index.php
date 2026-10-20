<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>

<script type="text/javascript" src="<?=$this->js('plugins/multiselect/js/jquery.multi-select', true)?>"
        charset="utf-8"></script>
<script type="text/javascript" src="<?=$this->js('plugins/select2/js/select2.full', true)?>"
        charset="utf-8"></script>

<style type="text/css">
    body, html{width: 100%;height: 100%;margin:0;font-family:"微软雅黑";font-size:14px;}
    #l-map{height:100px;width:100%;display: none;}
    #r-result{width:100%;}
    .tangram-suggestion-main{z-index: 1000}
</style>

<link rel="stylesheet" href="<?=$this->css('plugins/citypicker/css/city-picker', true)?>">
<div class="page-container"><!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
        <?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
        <!--<style type="text/css">
            body {
                background-color: #fff;
                min-width: 200px;
            }
        </style>-->
        <!--表头-->
        <section class='content-header'>
            <div class='row'>
                <div class='col-sm-8'>
                 
                    <ol class='breadcrumb'>
                        <li>
                            <a href='javascript:;'>分账管理</a>
                        </li>
                        <li>
                            <strong>银联账号信息</strong>
                        </li>
                    </ol>
                </div>
                    <div class='col-sm-4'>
                        <div class='title-action pull-right'>
                         
                        </div>
                    </div>
            </div>
             <p class="description"><?= __('银联账号信息-每次修改需要平台审核，为了正常使用，请谨慎修改') ?></p>
        </section>

        <div class="content-wrap">
            <div class="panel panel-default panel-intro">
                <div class="panel-heading">   
                    <div class="panel-lead"></div>    
                    <ul class="nav nav-tabs">
                        <li  class="active"><a href="#tab-yinlianset" data-toggle="tab">分账账号</a></li>
                    </ul>
                </div>

                <div class="panel-body"  id="appYset">
                    <div class="tab-content">
                        <div class="tab-content col-xs-12">

                        <form method="post" enctype="multipart/form-data" name="manage-form" class="form-horizontal config-form" action="">
                            

                            <!--新增店铺的分账设置-->
                            <div class="tab-pane active"  id="tab-yinlianset" >
                              <div class="row" >
                                <div class="col-sm-2 col-lg-3"></div>
                                <div class="col-sm-8 col-lg-6">
                                    <div class="wrapper page"  >

                                    <div class="form-group">
                                        <label class="col-xs-2 control-label" for="statustxt"><?=__('状态')?></label>
                                        <div class="col-xs-10">
                                            <span  class="statustips" v-html="statustxt"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="col-xs-2 control-label" for="mid"><?=__('商户编号')?></label>
                                        <div class="col-xs-10">
                                            <input type="text"  class="form-control" name="mid" id="mid"  placeholder="<?=__('商户编号')?>" autocomplete="off"  v-model="mid" />

                                        </div>
                                    </div>
                                     <div class="form-group">
                                        <label class="col-xs-2 control-label" for="companycode"><?=__('企业用户号')?></label>
                                        <div class="col-xs-10">
                                            <input type="text" class="form-control" name="companycode" id="companycode"  placeholder="<?=__('企业用户号')?>" autocomplete="off"  v-model="companycode"/>

                                        </div>
                                    </div>
                                     <div class="form-group">
                                        <label class="col-xs-2 control-label" for="banknum"><?=__('开户行账号')?></label>
                                        <div class="col-xs-10">
                                            <input type="text" class="form-control" name="banknum" id="banknum"  placeholder="<?=__('开户行账号')?>" autocomplete="off" v-model="banknum" />

                                        </div>
                                    </div>
                                     <div class="form-group">
                                        <label class="col-xs-2 control-label" for="backname"><?=__('开户行名称')?></label>
                                        <div class="col-xs-10">
                                            <input type="text" class="form-control" name="backname" id="backname"  placeholder="<?=__('开户行名称')?>" autocomplete="off" v-model="backname" />

                                        </div>
                                    </div>
                                     <div class="form-group">
                                        <label class="col-xs-2 control-label" for="bankcode"><?=__('开户行行号')?></label>
                                        <div class="col-xs-10">
                                            <input type="text" class="form-control" name="bankcode" id="bankcode"  placeholder="<?=__('开户行行号')?>" autocomplete="off" v-model="bankcode" />

                                        </div>
                                    </div>
                                     <div class="form-group">
                                        <label class="col-xs-2 control-label" for="bankusername"><?=__('收款人姓名')?></label>
                                        <div class="col-xs-10">
                                            <input type="text" class="form-control" name="bankusername" id="bankusername"  placeholder="<?=__('收款人姓名')?>" autocomplete="off" v-model="bankusername"  />

                                        </div>
                                    </div>
                                 
                                     
                                    <div class="form-group">
                                        <a class="btn btn-primary btn-single btn-block " @click="saveInfo">
                                            <span>确定</span>
                                        </a>
                                    </div>
                                       

                                    </div>
                                </div>
                                    
                                <div class="col-sm-2 col-lg-3"></div>
                                </div>
                            </div>




            
                        </form>
                    </div>
                    </div>
                </div>
            </div>
        </div>


       
    </div>
</div>
<script>
   
</script>

<link rel="stylesheet" href="<?=$this->css('plugins/zTree/css/zTreeStyle/zTreeStyle', true)?>">
<script src="<?=$this->js('plugins/zTree/js/jquery.ztree.all-3.5', true)?>"></script>

<script type="text/javascript" src="<?= $this->js('plugins/plupload/plupload.full.min', true) ?>"></script>

<script type="text/javascript" src="<?= $this->js('img-upload')?>"></script>
<script type="text/javascript" src="<?= $this->js('ckeditor/ckeditor', true) ?>"></script>
<script type="text/javascript" src="<?= $this->js('ckeditor/config', true) ?>"></script>


<script src="<?=$this->js('plugins/citypicker/js/city-picker.data', true)?>"></script>
<script src="<?=$this->js('plugins/citypicker/js/city-picker', true)?>"></script>


<script type="text/javascript">
     $('a[type=submit]').click(function () {
        //需要手动更新CKEDITOR字段
        for (instance in CKEDITOR.instances)
            CKEDITOR.instances[instance].updateElement();

        $('#district_ids').val($('#store_area[data-toggle="city-picker"]').data('citypicker').getCode());

        return true;
    });

</script>

<script src="<?=$this->js('vue.min', true)?>"></script>
<script type="text/javascript">

    var app = new Vue({
        el: '#appYset',
        data: {
            mid:'',
            companycode:"",
            banknum:"",
            backname:"",
            bankcode:"",
            bankusername:"",
            statustxt:""
        },
        methods: {
            getYAccountInfo( ){
                var _this = this;
                var params = {};
                $.ajax({
                    type: 'get',
                    url:SYS.CONFIG.index_url+'?mdu=seller&ctl=Separate_Assount&met=getAccountsStore&typ=json',
                    data: params,
                    dataType: 'json',
                    success: function (result)
                    {  
                        if( result.status == 200 ){
                            
                            var sellerAccount =  result.data.sellerAccount ;
                            _this.mid = sellerAccount.mid ;
                            _this.companycode = sellerAccount.companycode ;
                            _this.banknum = sellerAccount.banknum ;
                            _this.backname = sellerAccount.backname ;
                            _this.bankcode = sellerAccount.bankcode ;
                            _this.bankusername = sellerAccount.bankusername ;
                            _this.statustxt = sellerAccount.statustxt ;
                            
                            
                        }
                    }
                });
            },
           
            saveInfo(){
                var _this = this;
               
                var params= {};
                params.mid = this.mid ;
                params.companycode = this.companycode ;
                params.banknum = this.banknum ;
                params.backname = this.backname ;
                params.bankcode = this.bankcode ;
                params.bankusername = this.bankusername ;
                params.type = 1 ;

                

                 $.dialog.confirm(__('申请需要等待审核,是否继续？'), function ()
                    {
                     Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Separate_Assount&met=sellerEditOrAdd&typ=json', params, function (data)
                        {
                            if (data.status == 200)
                            {   
                                _this.getYAccountInfo();
                                parent.Public.tips({content: __(data.msg)});
                            }
                            else
                            {
                                parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                            }

                            // 提交表单成功后，释放hold，如果不释放hold，就变成了只能提交一次的表单
                           
                        });
                    },
                    function ()
                    {
                       
                    }
                );
            
              
            },
           
        

        },
        watch:{
            
        },
        mounted() {
            _this = this;
            this.$nextTick(function () {
              
               

            })
        },
        created() {
            
            // 初始化日期函数
             _this = this;
             this.$nextTick(function () {
              _this.getYAccountInfo();

            })
 
        },

    });




</script>


