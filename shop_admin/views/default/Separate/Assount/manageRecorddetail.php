<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel='stylesheet' href='<?=$this->css('bootstrap-select', true)?>'>

<style type="text/css">
.item{
    line-height: 35px;
}
</style>



<div class="page-container" id="app" v-cloak>
    <div class="main-content">
        <section class="content-header">
            <div class="row">
                <div class="col-sm-8">
                    <ol class="breadcrumb">
                        <li>
                            <strong>分账记录日志明细</strong>
                        </li>   
                    </ol>
                </div>
            </div>
        </section>

        <div class="content-wrap" >
            <div class="form-wraper">
                <form id="form" class="form-horizontal" role="form">
                   
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServer"><?=__('ID号')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.id" ></div>
                    </div>
                </div>
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServer"><?=__('用户ID')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.id" ></div>
                    </div>
                </div>
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServer"><?=__('用户名')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.id" ></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServer"><?=__('订单号')?></label>
                    <div class="col-8">
                        <div class="item"   v-html="form.order_id" ></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServer"><?=__('商家商户号')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.mid" ></div>
                    </div>
                </div>
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="storecompanycode"><?=__('商家企业号')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.storecompanycode" ></div>
                    </div>
                </div>
                
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServer"><?=__('平台商户号')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.platMid" ></div>
                    </div>
                </div>
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="companycode"><?=__('平台企业号')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.companycode" ></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServer"><?=__('分账/划付金额(￥)')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.store_amount" ></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="createtimestr"><?=__('创建时间')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.createtimestr"></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="uptimestr"><?=__('最新时间')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.uptimestr"></div>
                    </div>
                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="reqdata"><?=__('请求数据')?></label>
                    <div class="col-8">
                        <div class="item"   v-html="form.reqdata"></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="resdata"><?=__('响应数据')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.resdata"></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="unipaytypestr"><?=__('支付方式(银联)')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.unipaytypestr"></div>
                    </div>
                </div>
               
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="billNo"><?=__('交易流水号(银联)')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.billNo" ></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="order_amount"><?=__('订单金额(￥)')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.order_amount" ></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="order_return_amount"><?=__('退款金额(￥)')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.order_return_amount" ></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="store_id"><?=__('店铺ID')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.store_id"></div>
                    </div>
                </div>
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="storename"><?=__('店铺')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.storename"></div>
                    </div>
                </div>
               
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="sftpLocalStatusstr"><?=__('状态(分账/划付报文生成)')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.sftpLocalStatusstr"></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="sftpRemoteStatusstr"><?=__('状态(分账/划付回盘文件)')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.sftpRemoteStatusstr" ></div>
                    </div>
                </div>

                <div  class="form-group flex-row">
                     <label class="col-3 col-form-label" for="rfileName"><?=__('文件名(分账/划付)')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.rfileName" ></div>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="localfilepath"><?=__('文件路径(分账/划付)')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.localfilepath" ></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="remotefilepath"><?=__('回盘文件(分账/划付)')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.remotefilepath"></div>
                    </div>
                </div>
               
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="groupid"><?=__('集团号')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.groupid" ></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="channelId"><?=__('渠道号')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.channelId" ></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="transCode"><?=__('交易码')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.transCode"></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="verNo"><?=__('版本号')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.verNo" ></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServer"><?=__('sftp服务器')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.strServer"></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServerPort"><?=__('sftp端口号')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.strServerPort"></div>
                    </div>
                </div>

                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServerUsername"><?=__('sftp用户名')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.strServerUsername"></div>
                    </div>
                </div>
                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="strServerPassword"><?=__('sftp密码')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.strServerPassword"></div>
                    </div>
                </div>
               

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="banknum"><?=__('银行卡号')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.banknum"></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="backname"><?=__('开户行')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.backname"></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="bankusername"><?=__('收款人姓名')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.bankusername"></div>
                    </div>
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="bankcode"><?=__('开户行行号')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.bankcode"></div>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="sftyid"><?=__('最新文件记录ID')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.sftyid"></div>
                    </div>
                </div> 

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="payment_typestr"><?=__('支付类型')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.payment_typestr" ></div>
                    </div>
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="accounttypestr"><?=__('分账方式')?></label>
                    <div class="col-8">
                        <div class="item"  v-html="form.accounttypestr" ></div>
                    </div>
                </div>


                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="statusstr"><?=__('分账状态')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.statusstr" ></div>
                    </div>
                </div>

                <!-------新增----------->
                <div class="form-group flex-row">
                <label class="col-3 col-form-label" for="recode"><?=__('回盘状态码(分账)')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.recode" ></div>
                    </div>
                </div>
                
                 <div class="form-group flex-row">
                <label class="col-3 col-form-label" for="recodemsg"><?=__('回盘状态说明(分账)')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.recodemsg" ></div>
                    </div>
                </div>
                
                 <div class="form-group flex-row">
                 <label class="col-3 col-form-label" for="fileItemid"><?=__('最新明细ID(分账)')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.fileItemid" ></div>
                    </div>
                </div>

                 <div class="form-group flex-row">
                 <label class="col-3 col-form-label" for="recordtypestr"><?=__('记录类型')?></label>
                    <div class="col-8">
                        <div class="item" v-html="form.recordtypestr" ></div>
                    </div>
                </div>
                

                </form>
            </div>
        </div>

    </div>
    




</div>

<script src="<?=$this->js('vue.min', true)?>"></script>
<script src="<?=$this->js('jquery.twbsPagination', true)?>"></script>

<script type="text/javascript">
    //manage
   
    var api = frameElement.api;
    var rowData = api.data.rowData || {} ;
    var id = rowData.id; 

    var app = new Vue({
        el: '#app',
        data: {
            form:{
                accounttype:"",
                backname: "",
                bankcode: "",
                banknum: "",
                bankusername: "",
                billNo: "",
                channelId: "",
                companycode: "",
                createtime: "",
                groupid: "",
                id: "",
                localfilepath: "",
                mid: "",
                order_amount: "",
                order_id: "",
                order_return_amount:"",
                payment_type:"",
                platMid: "",
                platcommionm: "",
                remotefilepath: "",
                reqdata: "",
                resdata: "",
                rfileName: "",
                sftpLocalStatus: "",
                sftpRemoteStatus: "",
                sftyid: "",
                status:"",
                store_amount:"",
                store_id: "",
                storename:"",
                strServer: "",
                strServerPassword: "",
                strServerPort: "",
                strServerUsername: "",
                transCode: "",
                unipaytype: "",
                uptime: "",
                user_id: "",
                verNo: "",
                recode:"",
                recodemsg:"",
                fileItemid:"",
                sftpTranLocalStatusstr:"",
                sftpTranRemoteStatusstr:"",
                localTranfilepath:"",
                rTranfileName:"",
                sTranftyid:"",
                fileTranItemid:"",
                reTrancode:"",
                reTrancodemsg:"",
                recordtypestr:"",
            },
        },
        methods: {
            getRecordTradeDetail(){
                var _this = this;
                $.ajax({
                    type: 'get',
                    url:SYS.CONFIG.index_url+'?ctl=Separate_Assount&met=recordTradeDetaill&typ=json',
                    data: {id:id},
                    dataType: 'json',
                    success: function (result)
                    {  
                        if( result.status == 200 ){
                            var formdata = result.data ;
                            _this.form = formdata ;
                        }
                    }
                });
            },


        
           

        },
        watch:{
            
        },
        mounted() {
            _this = this;
           

        },
        created() {
           
            //var recordId = Public.urlParam()['id'] ;
            this.getRecordTradeDetail();
            
            
            
            
            
        },

    });
</script>
