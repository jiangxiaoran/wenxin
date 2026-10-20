<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">
<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main">
            <form method="post" enctype="multipart/form-data" id="alipay-form" name="manage-form">
                <input type="hidden" class="form-control" name="payment_channel_id" id="payment_channel_id" />
                <input type="hidden" class="form-control" name="payment_channel_code" id="payment_channel_code" value="alipay" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="appid"><?=__('应用ID：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="appid" id="appid"  placeholder="<?=__('APPID')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="rsaPrivateKey"><?=__('商户私钥：')?></label>
                    <div class="col-8">
                        
                        <textarea class="form-control" name="rsaPrivateKey" id="rsaPrivateKey" rows="10"></textarea>
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="alipayPublicKey"><?=__('支付宝公钥：')?></label>
                    <div class="col-8">
                       
                        <textarea class="form-control" name="alipayPublicKey" id="alipayPublicKey" rows="10"></textarea>
                    </div>
                    
                </div>
            </form>

            <form method="post" enctype="multipart/form-data" id="wexin-form" name="manage-form">
                <input type="hidden" class="form-control" name="payment_channel_id" id="payment_channel_id" />
                <input type="hidden" class="form-control" name="payment_channel_code" id="payment_channel_code" value="wx_native" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="mchid"><?=__('商户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="mchid" id="mchid"  placeholder="<?=__('商户号')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('商户秘钥：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="key" id="key"  placeholder="<?=__('商户秘钥')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wechat_app_id"><?=__('公众号APPID：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wechat_app_id" id="wechat_app_id"  placeholder="<?=__('公众号APPID')?>" autocomplete="off" />
                    </div>
                    
                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wechat_app_secret"><?=__('公众号APPSECRET：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wechat_app_secret" id="wechat_app_secret"  placeholder="<?=__('公众号APPSECRET')?>" autocomplete="off" />
                        
                    </div>
                    
                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wechat_app_id"><?=__('小程序APPID：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wechat_xcx_app_id" id="wechat_xcx_app_id"  placeholder="<?=__('小程序APPID')?>" autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wechat_app_secret"><?=__('小程序APPSECRET：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wechat_xcx_app_secret" id="wechat_xcx_app_secret"  placeholder="<?=__('小程序APPSECRET')?>" autocomplete="off" />

                    </div>

                </div>



            </form>

            <form method="post" enctype="multipart/form-data" id="wexin-form-app" name="manage-form">
                <input type="hidden" class="form-control" name="payment_channel_id" id="payment_channel_id" />
                <input type="hidden" class="form-control" name="payment_channel_code" id="payment_channel_code" value="wx_app" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="mchid"><?=__('商户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="mchid" id="mchid"  placeholder="<?=__('商户号')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('商户秘钥：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="key" id="key"  placeholder="<?=__('商户秘钥')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wechat_app_id"><?=__('应用APPID：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wechat_app_id" id="wechat_app_id"  placeholder="<?=__('应用APPID')?>" autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wechat_app_secret"><?=__('应用APPSECRET：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="wechat_app_secret" id="wechat_app_secret"  placeholder="<?=__('应用APPSECRET')?>" autocomplete="off" />

                    </div>

                </div>


            </form>

              
             <!-----------银联pc端的配置信息------------>
             <form method="post" enctype="multipart/form-data" id="unipay-pc-form" name="manage-form">
                <input type="hidden" class="form-control" name="payment_channel_id" id="payment_channel_id" />
                <input type="hidden" class="form-control" name="payment_channel_code" id="payment_channel_code" value="unipay" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="mchid"><?=__('商户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="mid" id="mid"  placeholder="<?=__('商户号')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('终端号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="tid" id="tid"  placeholder="<?=__('终端号：')?>" autocomplete="off" />
                    </div>

                </div>



                  <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('MD5密钥：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="md5key" id="md5key"  placeholder="<?=__('MD5密钥：')?>" autocomplete="off" />
                    </div>

                </div>



                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrc"><?=__('消息来源：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrc" id="msgSrc"  placeholder="<?=__('消息来源：')?>" autocomplete="off" />
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrcId"><?=__('来源编号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrcId" id="msgSrcId"  placeholder="<?=__('来源编号：：')?>" autocomplete="off" />
                    </div>

                </div>



                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('企业用户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="companycode" id="companycode"  placeholder="<?=__('企业用户号：')?>" autocomplete="off"  placeholder="分账使用"/>
                    </div>
                </div>

                 
                 


            </form>







            <!-----------银联h5端的配置信息------------>
             <form method="post" enctype="multipart/form-data" id="unipayh5-form" name="manage-form">
                <input type="hidden" class="form-control" name="payment_channel_id" id="payment_channel_id" />
                <input type="hidden" class="form-control" name="payment_channel_code" id="payment_channel_code" value="unipayh5" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="mchid"><?=__('商户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="mid" id="mid"  placeholder="<?=__('商户号')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('终端号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="tid" id="tid"  placeholder="<?=__('终端号：')?>" autocomplete="off" />
                    </div>

                </div>



                  <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('MD5密钥：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="md5key" id="md5key"  placeholder="<?=__('MD5密钥：')?>" autocomplete="off" />
                    </div>

                </div>



                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrc"><?=__('消息来源：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrc" id="msgSrc"  placeholder="<?=__('消息来源：')?>" autocomplete="off" />
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrcId"><?=__('来源编号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrcId" id="msgSrcId"  placeholder="<?=__('来源编号：：')?>" autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('企业用户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="companycode" id="companycode"  placeholder="<?=__('企业用户号：')?>" autocomplete="off"  placeholder="分账使用"/>
                    </div>
                </div>
                 







            </form>





            <!-----------银联银联-微信小程序的配置信息------------>
             <form method="post" enctype="multipart/form-data" id="unipaywxxcx-form" name="manage-form">
                <input type="hidden" class="form-control" name="payment_channel_id" id="payment_channel_id" />
                <input type="hidden" class="form-control" name="payment_channel_code" id="payment_channel_code" value="unipaywxxcx" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="mchid"><?=__('商户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="mid" id="mid"  placeholder="<?=__('商户号')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('终端号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="tid" id="tid"  placeholder="<?=__('终端号：')?>" autocomplete="off" />
                    </div>

                </div>


                  <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('MD5密钥：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="md5key" id="md5key"  placeholder="<?=__('MD5密钥：')?>" autocomplete="off" />
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrc"><?=__('消息来源：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrc" id="msgSrc"  placeholder="<?=__('消息来源：')?>" autocomplete="off" />
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrcId"><?=__('来源编号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrcId" id="msgSrcId"  placeholder="<?=__('来源编号：：')?>" autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('企业用户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="companycode" id="companycode"  placeholder="<?=__('企业用户号：')?>" autocomplete="off"  placeholder="分账使用"/>
                    </div>
                </div>
                 






            </form>




             <!-----------银联银联-app支付的配置信息------------>
             <form method="post" enctype="multipart/form-data" id="unipayapp-form" name="manage-form">
                <input type="hidden" class="form-control" name="payment_channel_id" id="payment_channel_id" />
                <input type="hidden" class="form-control" name="payment_channel_code" id="payment_channel_code" value="unipayapp" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="mchid"><?=__('商户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="mid" id="mid"  placeholder="<?=__('商户号')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('终端号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="tid" id="tid"  placeholder="<?=__('终端号：')?>" autocomplete="off" />
                    </div>

                </div>



                  <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('MD5密钥：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="md5key" id="md5key"  placeholder="<?=__('MD5密钥：')?>" autocomplete="off" />
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrc"><?=__('消息来源：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrc" id="msgSrc"  placeholder="<?=__('消息来源：')?>" autocomplete="off" />
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrcId"><?=__('来源编号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrcId" id="msgSrcId"  placeholder="<?=__('来源编号：')?>" autocomplete="off" />
                    </div>

                </div>

                 <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="subappid"><?=__('微信appid：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="subappid" id="subappid"  placeholder="<?=__('app应用的appid')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('企业用户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="companycode" id="companycode"  placeholder="<?=__('企业用户号：')?>" autocomplete="off"  placeholder="分账使用"/>
                    </div>
                </div>
                 






            </form>



            <!-----------银联银联-公众号支付的配置信息------------>
             <form method="post" enctype="multipart/form-data" id="unipaycommon-form" name="manage-form">
                <input type="hidden" class="form-control" name="payment_channel_id" id="payment_channel_id" />
             <input type="hidden" class="form-control" name="payment_channel_code" id="payment_channel_code" value="unipaycommon" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="mchid"><?=__('商户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="mid" id="mid"  placeholder="<?=__('商户号')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('终端号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="tid" id="tid"  placeholder="<?=__('终端号：')?>" autocomplete="off" />
                    </div>

                </div>




                  <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('MD5密钥：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="md5key" id="md5key"  placeholder="<?=__('MD5密钥：')?>" autocomplete="off" />
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrc"><?=__('消息来源：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrc" id="msgSrc"  placeholder="<?=__('消息来源：')?>" autocomplete="off" />
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrcId"><?=__('来源编号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrcId" id="msgSrcId"  placeholder="<?=__('来源编号：：')?>" autocomplete="off" />
                    </div>

                </div>
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('企业用户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="companycode" id="companycode"  placeholder="<?=__('企业用户号：')?>" autocomplete="off"  placeholder="分账使用"/>
                    </div>
                </div>
                 





            </form>




            <!-----------银联银联-h5支付宝支付信息------------>
             <form method="post" enctype="multipart/form-data" id="unipayh5alipay-form" name="manage-form">
                <input type="hidden" class="form-control" name="payment_channel_id" id="payment_channel_id" />
            <input type="hidden" class="form-control" name="payment_channel_code" id="payment_channel_code" value="unipayh5alipay" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="mchid"><?=__('商户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="mid" id="mid"  placeholder="<?=__('商户号')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('终端号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="tid" id="tid"  placeholder="<?=__('终端号：')?>" autocomplete="off" />
                    </div>

                </div>



                  <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('MD5密钥：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="md5key" id="md5key"  placeholder="<?=__('MD5密钥：')?>" autocomplete="off" />
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrc"><?=__('消息来源：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrc" id="msgSrc"  placeholder="<?=__('消息来源：')?>" autocomplete="off" />
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrcId"><?=__('来源编号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrcId" id="msgSrcId"  placeholder="<?=__('来源编号：：')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('企业用户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="companycode" id="companycode"  placeholder="<?=__('企业用户号：')?>" autocomplete="off"  placeholder="分账使用"/>
                    </div>
                </div>


                 






            </form>



            <!-----------银联银联-h5微信支付信息------------>
             <form method="post" enctype="multipart/form-data" id="unipayh5wx-form" name="manage-form">
                <input type="hidden" class="form-control" name="payment_channel_id" id="payment_channel_id" />
             <input type="hidden" class="form-control" name="payment_channel_code" id="payment_channel_code" value="unipayh5wx" />
                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="mchid"><?=__('商户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="mid" id="mid"  placeholder="<?=__('商户号')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('终端号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="tid" id="tid"  placeholder="<?=__('终端号：')?>" autocomplete="off" />
                    </div>

                </div>



                  <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('MD5密钥：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="md5key" id="md5key"  placeholder="<?=__('MD5密钥：')?>" autocomplete="off" />
                    </div>

                </div>


               <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrc"><?=__('消息来源：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrc" id="msgSrc"  placeholder="<?=__('消息来源：')?>" autocomplete="off" />
                    </div>

                </div>


                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="msgSrcId"><?=__('来源编号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="msgSrcId" id="msgSrcId"  placeholder="<?=__('来源编号：：')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('企业用户号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="companycode" id="companycode"  placeholder="<?=__('企业用户号：')?>" autocomplete="off"  placeholder="分账使用"/>
                    </div>
                </div>
                

            </form>

         
            <!---线下付款--->
            <form method="post" enctype="multipart/form-data" id="offmoney-form" name="manage-form">
                <input type="hidden" class="form-control" name="payment_channel_id" id="payment_channel_id" />
            <input type="hidden" class="form-control" name="payment_channel_code" id="payment_channel_code" value="offmoney" />

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="mchid"><?=__('公司名称：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="paycomoney" id="paycomoney"  placeholder="<?=__('公司名称')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="key"><?=__('开户行：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="paybanks" id="paybanks"  placeholder="<?=__('开户行')?>" autocomplete="off" />
                    </div>

                </div>

                <div class="form-group flex-row">
                    <label class="col-3 col-form-label" for="wechat_app_id"><?=__('账号：')?></label>
                    <div class="col-8">
                        <input type="text" class="form-control" name="paynumber" id="paynumber"  placeholder="<?=__('账号')?>" autocomplete="off" />
                    </div>
                </div>
            </form>




        </div>
    </div>
</div>

<script type="text/javascript">
var $api = frameElement.api;
var oper = $api.data.oper;
var rowData = $api.data.rowData || {};
var callback = $api.data.callback;
    
console.log( rowData );

initPopBtns();
initField();
initEvent();

function initField(){
    if(rowData.id){
        if(rowData.payment_channel_code == 'alipay'){
            $('#wexin-form').remove();
            $('#wexin-form-app').remove();
            $('#unipay-pc-form').remove();

            $('#unipayh5-form').remove();
            $('#unipaywxxcx-form').remove();
            $('#unipayapp-form').remove();
            $('#unipaycommon-form').remove();
            $('#unipayh5alipay-form').remove();
            $('#unipayh5wx-form').remove();
            $('#offmoney-form').remove();
            


            $('#payment_channel_id').val(rowData.id);
            $('#appid').val( rowData.payment_channel_config.appid );
            $('#rsaPrivateKey').val( rowData.payment_channel_config.rsaPrivateKey );
            $('#alipayPublicKey').val( rowData.payment_channel_config.alipayPublicKey );

        } else if( rowData.payment_channel_code == 'wx_native' ){
            $('#alipay-form').remove();
            $('#wexin-form-app').remove();
            $('#unipay-pc-form').remove();

            $('#unipayh5-form').remove();
            $('#unipaywxxcx-form').remove();
            $('#unipayapp-form').remove();
            $('#unipaycommon-form').remove();
            $('#unipayh5alipay-form').remove();
            $('#unipayh5wx-form').remove();
            $('#offmoney-form').remove();
            



            $('#payment_channel_id').val(rowData.id);
            $('#wechat_app_id').val( rowData.payment_channel_config.wechat_app_id );
            $('#wechat_app_secret').val( rowData.payment_channel_config.wechat_app_secret );
            $('#wechat_xcx_app_id').val( rowData.payment_channel_config.wechat_xcx_app_id );
            $('#wechat_xcx_app_secret').val( rowData.payment_channel_config.wechat_xcx_app_secret );
            $('#mchid').val( rowData.payment_channel_config.mchid );
            $('#key').val( rowData.payment_channel_config.key );

        } else if( rowData.payment_channel_code == 'wx_app' ){
            $('#alipay-form').remove();
            $('#wexin-form').remove();
            $('#unipay-pc-form').remove();

            $('#unipayh5-form').remove();
            $('#unipaywxxcx-form').remove();
            $('#unipayapp-form').remove();
            $('#unipaycommon-form').remove();
            $('#unipayh5alipay-form').remove();
            $('#unipayh5wx-form').remove();
            $('#offmoney-form').remove();
            



            $('#payment_channel_id').val(rowData.id);
            $('#wechat_app_id').val( rowData.payment_channel_config.wechat_app_id );
            $('#wechat_app_secret').val( rowData.payment_channel_config.wechat_app_secret );
            $('#mchid').val( rowData.payment_channel_config.mchid );
            $('#key').val( rowData.payment_channel_config.key );
        } else if(rowData.payment_channel_code == 'unipay' ){
            // 银联pc 端支付功能
            $('#alipay-form').remove();
            $('#wexin-form').remove();
            $('#wexin-form-app').remove();

            $('#unipayh5-form').remove();
            $('#unipaywxxcx-form').remove();
            $('#unipayapp-form').remove();
            $('#unipaycommon-form').remove();
            $('#unipayh5alipay-form').remove();
            $('#unipayh5wx-form').remove();
            $('#offmoney-form').remove();
            


            $('#payment_channel_id').val(rowData.id);
            $('#mid').val( rowData.payment_channel_config.mid );
            $('#tid').val( rowData.payment_channel_config.tid );


            $('#md5key').val( rowData.payment_channel_config.md5key );
            
            /****
            $('#transCode').val( rowData.payment_channel_config.transCode );
            $('#verNo').val( rowData.payment_channel_config.verNo );
            $('#channelId').val( rowData.payment_channel_config.channelId );
            $('#groupId').val( rowData.payment_channel_config.groupId );
            ****/


            $('#msgSrc').val( rowData.payment_channel_config.msgSrc );
            $('#msgSrcId').val( rowData.payment_channel_config.msgSrcId );
            $('#companycode').val( rowData.payment_channel_config.companycode );


            
           




        }else if(rowData.payment_channel_code == 'unipayh5' ){
            // 银联h5 端支付功能
            $('#alipay-form').remove();
            $('#wexin-form').remove();
            $('#wexin-form-app').remove();

            $('#unipay-pc-form').remove();
            $('#unipaywxxcx-form').remove();
            $('#unipayapp-form').remove();
            $('#unipaycommon-form').remove();
            $('#unipayh5alipay-form').remove();
            $('#unipayh5wx-form').remove();
            $('#offmoney-form').remove();
            


            $('#payment_channel_id').val(rowData.id);
            $('#mid').val( rowData.payment_channel_config.mid );
            $('#tid').val( rowData.payment_channel_config.tid );


            $('#md5key').val( rowData.payment_channel_config.md5key );
             
             /****
            $('#transCode').val( rowData.payment_channel_config.transCode );
            $('#verNo').val( rowData.payment_channel_config.verNo );
            $('#channelId').val( rowData.payment_channel_config.channelId );
            $('#groupId').val( rowData.payment_channel_config.groupId );
            ****/



             $('#msgSrc').val( rowData.payment_channel_config.msgSrc );
            $('#msgSrcId').val( rowData.payment_channel_config.msgSrcId );
            $('#companycode').val( rowData.payment_channel_config.companycode );
           




        }else if(rowData.payment_channel_code == 'unipaywxxcx' ){
            // 银联微信小程序 端支付功能
            $('#alipay-form').remove();
            $('#wexin-form').remove();
            $('#wexin-form-app').remove();

            $('#unipayh5-form').remove();
            $('#unipay-pc-form').remove();
            $('#unipayapp-form').remove();
            $('#unipaycommon-form').remove();
            $('#unipayh5alipay-form').remove();
            $('#unipayh5wx-form').remove();
            $('#offmoney-form').remove();
            


            $('#payment_channel_id').val(rowData.id);
            $('#mid').val( rowData.payment_channel_config.mid );
            $('#tid').val( rowData.payment_channel_config.tid );
            $('#md5key').val( rowData.payment_channel_config.md5key );
            
            /****
            $('#transCode').val( rowData.payment_channel_config.transCode );
            $('#verNo').val( rowData.payment_channel_config.verNo );
            $('#channelId').val( rowData.payment_channel_config.channelId );
            $('#groupId').val( rowData.payment_channel_config.groupId );
            *****/


             $('#msgSrc').val( rowData.payment_channel_config.msgSrc );
            $('#msgSrcId').val( rowData.payment_channel_config.msgSrcId );
            $('#companycode').val( rowData.payment_channel_config.companycode );
           




        }else if(rowData.payment_channel_code == 'unipayapp' ){
            // 银联app 端支付功能
            $('#alipay-form').remove();
            $('#wexin-form').remove();
            $('#wexin-form-app').remove();

            $('#unipayh5-form').remove();
            $('#unipaywxxcx-form').remove();
            $('#unipay-pc-form').remove();
            $('#unipaycommon-form').remove();
            $('#unipayh5alipay-form').remove();
            $('#unipayh5wx-form').remove();
            $('#offmoney-form').remove();
            


            $('#payment_channel_id').val(rowData.id);
            $('#mid').val( rowData.payment_channel_config.mid );
            $('#tid').val( rowData.payment_channel_config.tid );


           
            $('#md5key').val( rowData.payment_channel_config.md5key );
            
            /****
            $('#transCode').val( rowData.payment_channel_config.transCode );
            $('#verNo').val( rowData.payment_channel_config.verNo );
            $('#channelId').val( rowData.payment_channel_config.channelId );
            $('#groupId').val( rowData.payment_channel_config.groupId );
            *****/


             $('#msgSrc').val( rowData.payment_channel_config.msgSrc );
            $('#msgSrcId').val( rowData.payment_channel_config.msgSrcId );

            $('#subappid').val( rowData.payment_channel_config.subappid );
            $('#companycode').val( rowData.payment_channel_config.companycode );

            
           




        }else if(rowData.payment_channel_code == 'unipaycommon' ){
            // 银联公众号 端支付功能
            $('#alipay-form').remove();
            $('#wexin-form').remove();
            $('#wexin-form-app').remove();
             
             $('#unipay-pc-form').remove();
            $('#unipayh5-form').remove();
            $('#unipaywxxcx-form').remove();
            $('#unipayapp-form').remove();
            $('#unipayh5alipay-form').remove();
            $('#unipayh5wx-form').remove();
            $('#offmoney-form').remove();
            
           

            $('#payment_channel_id').val(rowData.id);
            $('#mid').val( rowData.payment_channel_config.mid );
            $('#tid').val( rowData.payment_channel_config.tid );


            
            $('#md5key').val( rowData.payment_channel_config.md5key );
            
            /****
            $('#transCode').val( rowData.payment_channel_config.transCode );
            $('#verNo').val( rowData.payment_channel_config.verNo );
            $('#channelId').val( rowData.payment_channel_config.channelId );
            $('#groupId').val( rowData.payment_channel_config.groupId );
            *****/


             $('#msgSrc').val( rowData.payment_channel_config.msgSrc );
            $('#msgSrcId').val( rowData.payment_channel_config.msgSrcId );
            $('#companycode').val( rowData.payment_channel_config.companycode );
           

        }else if(rowData.payment_channel_code == 'unipayh5alipay' ){
            // 银联公众号 端支付功能
            $('#alipay-form').remove();
            $('#wexin-form').remove();
            $('#wexin-form-app').remove();
             
             $('#unipay-pc-form').remove();
            $('#unipayh5-form').remove();
            $('#unipaywxxcx-form').remove();
            $('#unipayapp-form').remove();
            $('#unipaycommon-form').remove();
        
            $('#unipayh5wx-form').remove();
            $('#offmoney-form').remove();
            
           

            $('#payment_channel_id').val(rowData.id);
            $('#mid').val( rowData.payment_channel_config.mid );
            $('#tid').val( rowData.payment_channel_config.tid );


            $('#md5key').val( rowData.payment_channel_config.md5key );
            
            /****
            $('#transCode').val( rowData.payment_channel_config.transCode );
            $('#verNo').val( rowData.payment_channel_config.verNo );
            $('#channelId').val( rowData.payment_channel_config.channelId );
            $('#groupId').val( rowData.payment_channel_config.groupId );
            *****/

             $('#msgSrc').val( rowData.payment_channel_config.msgSrc );
            $('#msgSrcId').val( rowData.payment_channel_config.msgSrcId );
            $('#companycode').val( rowData.payment_channel_config.companycode );
           

        }else if(rowData.payment_channel_code == 'unipayh5wx' ){
            // 银联公众号 端支付功能
            $('#alipay-form').remove();
            $('#wexin-form').remove();
            $('#wexin-form-app').remove();
             
             $('#unipay-pc-form').remove();
            $('#unipayh5-form').remove();
            $('#unipaywxxcx-form').remove();
            $('#unipayapp-form').remove();
            $('#unipayh5alipay-form').remove();
             $('#unipaycommon-form').remove();
             $('#offmoney-form').remove();

        
         
            

            $('#payment_channel_id').val(rowData.id);
            $('#mid').val( rowData.payment_channel_config.mid );
            $('#tid').val( rowData.payment_channel_config.tid );


          
            $('#md5key').val( rowData.payment_channel_config.md5key );
            
            /****
            $('#transCode').val( rowData.payment_channel_config.transCode );
            $('#verNo').val( rowData.payment_channel_config.verNo );
            $('#channelId').val( rowData.payment_channel_config.channelId );
            $('#groupId').val( rowData.payment_channel_config.groupId );
            *****/


            $('#msgSrc').val( rowData.payment_channel_config.msgSrc );
            $('#msgSrcId').val( rowData.payment_channel_config.msgSrcId );
            $('#companycode').val( rowData.payment_channel_config.companycode );




           

        }else if(rowData.payment_channel_code == 'offmoney'){
            // 线下付款
             $('#alipay-form').remove();
            $('#wexin-form').remove();
            $('#wexin-form-app').remove();
             
             $('#unipay-pc-form').remove();
            $('#unipayh5-form').remove();
            $('#unipaywxxcx-form').remove();
            $('#unipayapp-form').remove();
            $('#unipayh5alipay-form').remove();
            $('#unipaycommon-form').remove();
            $('#unipayh5wx-form').remove();


            $('#payment_channel_id').val(rowData.id);
            $('#paycomoney').val( rowData.payment_channel_config.paycomoney );
            $('#paybanks').val( rowData.payment_channel_config.paybanks );
            $('#paynumber').val( rowData.payment_channel_config.paynumber );


        }






    }
}

function initEvent(){
   
}

function initPopBtns(){
    var operName = oper == "add" ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];
    $api.button({
        id: 'confirm',
        name: operName[0],
        focus: true,
        callback: function() {
            postData(oper);
            return false;
        }
    },{
        id: 'cancel',
        name: operName[1]
    });
}


function postData(oper){
    Public.ajaxPost(SYS.CONFIG.index_url + '?mdu=pay&ctl=Payment_Channel&met=setConfig&typ=json', $('form[name="manage-form"]').serialize(), function(data){
        if (data.status == 200) {
            rowData = data.data;
            rowData.operate = oper;
            parent.parent.Public.tips({content : 'success !'});
            if(callback && typeof callback == 'function'){
                callback(rowData, oper, window);
            }
        } else {
            parent.parent.Public.tips({type:1, content :  'failure ！' + data.msg});
        }
    });
}

</script>