


<style>
body{
    font-size: 14px;
}
dt {
    font-weight: normal;
}
.clearfix{
    zoom:1;
}
.clearfix::after{
    content:"";
    display:block;
    height:0;
    clear:both;
}
.fl {
    float: left;
}
.fr {
    float: right;
}
.page-container .main-content .page-title {
    margin: 0;
    padding: 0;
    font-size: 14px;
    padding :10px 0;
}
.blue {
    color: #5264B3;
}
.page_content {
  background: #fff;
  padding-top: 50px;
  padding-bottom: 200px;
}
.page_content .card {

    margin: 0 auto;
    display: flex;
    /*box-shadow: 0px 1px 1px #ccc;*/
}
.page_content ul {
    margin-bottom: 0;
}
.card_left {
    /*flex: 3.5;*/
    width:220px;
    text-align: right;
    /*background: #5264B3;
    padding-right: 20px;
    color: #fff;
    padding-bottom: 20px;
    padding-top: 10px;*/
}
.card_right {
    flex: 6.5;
    text-align: left;
    padding-left: 40px;
    /*background: #f8f8f8;
    padding-top: 10px;*/
}
.pt {
    padding-top: 5px;
}
.pb {
    padding-bottom: 5px;
}
.card_right>div,
 .card_right span {

    display: inline-block;
    float: left;
}
.card_right span.help-span {
      margin-top: 4px;
    margin-left: 20px;
        color: #979898;
}

.card_right .dropdown {
  width: 70% !important;
}


.switch {
    display: inline-block;
    font-size: 1rem
}

.switch input:empty {
    margin-left: -999px;
    height: 0;
    width: 0;
    overflow: hidden;
    position: absolute;
    opacity: 0
}

.switch input:empty ~ span {
    display: inline-block;
    position: relative;
    float: left;
    width: 1px;
    text-indent: 0;
    cursor: pointer;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none
}

.switch input:empty ~ span:before,.switch input:empty ~ span:after {
    position: absolute;
    display: block;
    top: 0;
    bottom: 0;
    left: 0;
    content: ' ';
    -webkit-transition: all 100ms ease-in;
    transition: all 100ms ease-in
}

.switch.switch--icon input:empty ~ span:after {
    font-family: "LineAwesome";
    text-decoration: inherit;
    text-rendering: optimizeLegibility;
    text-transform: none;
    -moz-osx-font-smoothing: grayscale;
    -webkit-font-smoothing: antialiased;
    font-smoothing: antialiased;
    content: "ï‚"
}

.switch.switch--icon input:checked ~ span:after {
    content: '\f17b'
}

.switch.switch--icon-check input:checked ~ span:after {
    font-family: "LineAwesome";
    text-decoration: inherit;
    text-rendering: optimizeLegibility;
    text-transform: none;
    -moz-osx-font-smoothing: grayscale;
    -webkit-font-smoothing: antialiased;
    font-smoothing: antialiased;
    content: "ï…»"
}

.switch input:empty ~ span {
    line-height: 22px;
    margin: 2px 0;
    height: 22px;
    width: 46px;
    border-radius: 10px;
    box-shadow: 0px 1px 5px #bbb
}

.switch input:empty ~ span:before,.switch input:empty ~ span:after {
    width: 46px;
    border-radius: 10px
}

.switch input:empty ~ span:after {
    height: 12px;
    width: 12px;
    line-height: 12px;
    top: 5px;
    bottom: 3px;
    margin-left: 5px;
    font-size: .9em;
    text-align: center;
    vertical-align: middle
}

.switch input:checked ~ span:after {
    margin-left: 28px
}

.switch input:empty ~ span:before {
    background-color: #ffffff
}

.switch input:empty ~ span:after {
    color: #f8f9fb;
    background-color: #999999
}

.switch input:checked ~ span:before {
    background-color: #ffffff
}

.switch input:checked ~ span:after {
    background-color: #5d78ff;
    color: #fff
}

.switch input[disabled] {
    cursor: not-allowed
}

.switch input[disabled] ~ span:after,.switch input[disabled] ~ span:before {
    cursor: not-allowed;
    opacity: 0.7
}

.kt-radio {
    display: inline-block;
    position: relative;
    padding-left: 30px;
    text-align: left;
    margin-bottom: 10px;
    cursor: pointer;
    font-size: 1rem;
    -webkit-transition: all 0.3s ease;
    transition: all 0.3s ease
}

.kt-radio.kt-radio--disabled {
    opacity: 0.8;
    cursor: not-allowed
}

.kt-radio>input {
    position: absolute;
    z-index: -1;
    opacity: 0
}

.kt-radio>span {
    background: none;
    position: absolute;
    top: 1px;
    left: 0;
    height: 18px;
    width: 18px;
    border-radius: 50% !important
}

.kt-radio>span:after {
    content: '';
    position: absolute;
    display: none;
    top: 50%;
    left: 50%;
    margin-left: -3px;
    margin-top: -3px;
    width: 6px;
    height: 6px;
    border-radius: 100% !important
}

.kt-radio>input:checked ~ span {
    -webkit-transition: all 0.3s ease;
    transition: all 0.3s ease;
    background: none
}

.kt-radio>input:checked ~ span:after {
    display: block
}

.kt-radio:hover>input:not([disabled]):checked ~ span,.kt-radio>input:checked ~ span {
    -webkit-transition: all 0.3s ease;
    transition: all 0.3s ease
}

.kt-radio>input:disabled ~ span {
    opacity: 0.6;
    pointer-events: none
}
.kt-radio>span {
    border: 1px solid #d1d7e2
}

.kt-radio>span:after {
    border: solid #bfc7d7;
    background: #bfc7d7
}

.kt-radio>input:disabled ~ span:after {
    border-color: #c8cfdd
}

.kt-radio>input:checked ~ span {
    border: 1px solid #c8cfdd
}

.kt-radio.kt-radio--brand>span {
    border: 1px solid #5d78ff
}

.kt-radio.kt-radio--brand>span:after {
    border: solid #5d78ff;
    background: #5d78ff
}

.kt-radio.kt-radio--brand>input:disabled ~ span:after {
    border-color: #5d78ff
}

.kt-radio.kt-radio--brand>input:checked ~ span {
    border: 1px solid #5d78ff
}

.kt-radio.kt-radio--brand.kt-radio--bold>input:checked ~ span {
    border: 2px solid #5d78ff
}

.kt-radio.kt-radio--brand>input:disabled ~ span {
    opacity: 0.6
}

.kt-radio.kt-radio--brand.kt-radio--solid>span {
    background: #5d78ff;
    border: 1px solid transparent !important
}

.kt-radio.kt-radio--brand.kt-radio--solid>span:after {
    border: solid #fff;
    background: #fff
}

.kt-radio.kt-radio--brand.kt-radio--solid>input:focus ~ span {
    border: 1px solid transparent !important
}

.kt-radio.kt-radio--brand.kt-radio--solid>input:checked ~ span {
    background: #5d78ff
}

.kt-radio-inline {
    padding: 0 0
}

.kt-radio-inline .kt-radio {
    display: inline-block;
    margin-right: 15px;
    margin-bottom: 5px
}

.kt-radio-inline .kt-radio:last-child {
    margin-right: 0
}border-left: 
</style>

<div class="page-container">
    <!-- add class "sidebar-collapsed" to close sidebar by default, "chat-visible" to make chat appear always -->
    <div class="main-content">
    <section class="content-header">
            <div class="row">
               <div class="col-sm-8">
                 
                  <ol class="breadcrumb">
                      <li>
                          <a href="javasscript:;"><?=__('设置')?></a>
                      </li>
                      <li>
                          <strong><?=__('商城设置')?></strong>
                      </li>
                  </ol>
              </div>
              <div class="col-sm-8">
                  <div class="title-action pull-right">
                     

                  </div>
              </div>
            </div>
             
          </section>
     <!-- 内容 -->
        <div class="page_content" id = "mySwitch_bak">
          <div class="row">


              <div class="col-sm-10 col-md-8 col-lg-6">
                <form method="post" enctype="multipart/form-data" id="site-setting-form" name="form1"
                                      class="form-horizontal">
                    <input type="hidden" name="config_type[]" value="plantform"/>


                  <div class="">
                      <!-- <dl class = "card ">
                          <dt class="card_left  pt"> 交易模式</dt>
                          <dd class="card_right pt">
                          
                              <div class="kt-radio-inline">
                                  <label class="kt-radio kt-radio--solid kt-radio--brand">
                                    <input type="radio" <?php if( $data['trade_mode']['config_value'] == 1 ) {?> checked <?php } ?> value="1"  name="plantform[trade_mode]"> 担保交易 
                                    <span></span>
                                  </label>

                                  <label class="kt-radio kt-radio--solid kt-radio--brand">
                                    <input type="radio" <?php if( $data['trade_mode']['config_value'] == 2 ) {?> checked <?php } ?> value="2"  name="plantform[trade_mode]"> 直接交易 
                                    <span></span>
                                  </label>
                              </div>
                              

                          </dd>
                        </dl> -->


                        <dl class = "card ">
                          <dt class="card_left    pb"> <?=__('启用虚拟商品')?></dt>
                          <dd class="card_right pb">
                
                              <div class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[virtual_enable]" <?php if( $data['virtual_enable']['config_value'] == 1 ) {?> checked <?php } ?> />
                                      <span></span>
                                  </label>
                              </div>

                            <span class="help-span hide"><?=__('启用虚拟商品')?></span>
                          </dd>
                        </dl>

                        <dl class = "card ">
                          <dt class="card_left pb"> <?=__('启用积分商城')?></dt>
                          <dd class="card_right pb">
                              <!--<div class="switch " >
                                  <input type="checkbox" name="plantform[point_enable]" <?php if( $data['point_enable']['config_value'] == 1 ) {?> checked <?php } ?> />
                              </div>-->
                              <div class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[point_enable]" <?php if( $data['point_enable']['config_value'] == 1 ) {?> checked <?php } ?> />
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span hide"><?=__('启用积分商城')?></span>
                          </dd>
                        </dl>

                        <dl class = "card ">
                          <dt class="card_left pb"> <?=__('启用IM系统')?></dt>
                          <dd class="card_right pb">
                             <div class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[im_enable]" <?php if( $data['im_enable']['config_value'] == 1 ) {?> checked <?php } ?> />
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span hide"><?=__('启用IM系统')?></span>

                          </dd>
                        </dl>
                        <dl class = "card ">
                          <dt class="card_left pb"> <?=__('商品是否需要审核')?></dt>
                          <dd class="card_right pb">
                          <!-- <div class="switch " >
                                  <input type="checkbox" name="plantform[product_verify_flag]" <?php if( $data['product_verify_flag']['config_value'] == 1 ) {?> checked <?php } ?>/>
                              </div> -->
                              <div class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[product_verify_flag]" <?php if( $data['product_verify_flag']['config_value'] == 1 ) {?> checked <?php } ?>/>
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span  hide"><?=__('商品是否需要审核')?></span>
                           
                          </dd>
                        </dl>

                       <!--  <dl class = "card ">
                          <dt class="card_left  "> 店铺是否支持二级域名</dt>
                          <dd class="card_right ">
                              <span class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[store_domain_enable]" <?php if( $data['store_domain_enable']['config_value'] == 1 ) {?> checked <?php } ?> />
                                      <span></span>
                                  </label>
                              </span>
                              <span class="help-span">店铺是否支持二级域名</span>

                          </dd>
                        </dl> -->

                        <dl class = "card hide">
                          <dt class="card_left pb"> <?=__('是否支持平台充值积分')?></dt>
                          <dd class="card_right pb">
                    
                              <div class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[points_recharge_enable]" <?php if( $data['points_recharge_enable']['config_value'] == 1 ) {?> checked <?php } ?> />
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span  hide"><?=__('是否支持平台充值积分')?></span>
                           
                          </dd>
                        </dl>
                        <dl class = "card ">
                          <dt class="card_left pb"> <?=__('是否支持平台充值余额')?></dt>
                          <dd class="card_right pb">
                              <div class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[money_recharge_enable]" <?php if( $data['money_recharge_enable']['config_value'] == 1 ) {?> checked <?php } ?> />
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span hide"><?=__('是否支持平台充值余额')?></span>
                           
                          </dd>
                        </dl>
<!-- 
                        <dl class = "card ">
                          <dt class="card_left  "> 是否支持平台确认售后订单</dt>
                          <dd class="card_right ">
                               <span class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[confirm_refunds_enable]" <?php if( $data['confirm_refunds_enable']['config_value'] == 1 ) {?> checked <?php } ?> />
                                      <span></span>
                                  </label>
                              </span>
                              <span class="help-span">是否支持平台确认售后订单</span>
                          </dd>
                        </dl> -->


                        <dl class = "card ">
                          <dt class="card_left  pb"> <?=__('是否支持平台删除评论')?></dt>
                          <dd class="card_right pb">
                          
                             <div class="switch">
                                  <label>
                                     <input type="checkbox" name="plantform[del_comments_enable]" <?php if( $data['del_comments_enable']['config_value'] == 1 ) {?> checked <?php } ?>/>
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span  hide"><?=__('是否支持平台删除评论')?></span>
                            
                          </dd>
                        </dl>

                      <dl class = "card ">
                          <dt class="card_left  pb"> <?=__('是否开启城市分站')?></dt>
                          <dd class="card_right pb">

                             <div class="switch">
                                  <label>
                                     <input type="checkbox" name="plantform[subsite_enable]" <?php if( $data['subsite_enable']['config_value'] == 1 ) {?> checked <?php } ?>/>
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span  hide"><?=__('是否开启城市分站')?></span>

                          </dd>
                      </dl>

                      <dl class = "card ">
                          <dt class="card_left  pb"> <?=__('是否开启批发市场')?></dt>
                          <dd class="card_right pb">

                             <div class="switch">
                                  <label>
                                     <input type="checkbox" name="plantform[supplier_enable]" <?php if( $data['supplier_enable']['config_value'] == 1 ) {?> checked <?php } ?>/>
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span  hide"><?=__('是否开启批发市场')?></span>

                          </dd>
                      </dl>

                      
					<dl class = "card ">
						  <dt class="card_left"> <?=__('是否开启帖子审核')?></dt>
						  <dd class="card_right">
					  
							 <div class="switch">
								  <label>
									 <input type="checkbox" name="plantform[examine_status]" <?php if( $data['examine_status']['config_value'] == 1 ) {?> checked <?php } ?>/>
									  <span></span>
								  </label>
							  </div>
							  <span class="help-span  hide"><?=__('是否开启帖子审核')?></span>
					  
				  </dd>

					  </dl>
         <dl class = "card ">
              <dt class="card_left"> <?=__('是否开启直播')?></dt>
              <dd class="card_right">
            
               <div class="switch">
                  <label>
                   <input type="checkbox" name="plantform[broadcast_status]" <?php if( $data['broadcast_status']['config_value'] == 1 ) {?> checked <?php } ?>/>
                    <span></span>
                  </label>
                </div>
                <span class="help-span  hide"><?=__('是否开启直播')?></span>
            
          </dd>
</dl>
           <dl class = "card " style="display:none;">
              <dt class="card_left"> <?=__('是否开启分账')?></dt>
              <dd class="card_right">
               <div class="switch">
                  <label>
                   <input type="checkbox" name="plantform[unipay_status]" <?php if( $data['unipay_status']['config_value'] >=1  ) {?> checked <?php } ?>/>
                    <span></span>
                  </label>
                </div>
                <span class="help-span  hide"><?=__('是否开启分账')?></span>
               </dd>
          </dl>

                      <dl class = "card " style="">
                          <dt class="card_left"> <?=__('是否短信通知')?></dt>
                          <dd class="card_right">
                              <div class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[news_notice]" <?php if( $data['news_notice']['config_value'] >=1  ) {?> checked <?php } ?>/>
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span  hide"><?=__('是否开启分账')?></span>
                          </dd>
                      </dl>


                      <dl class = "card " style="">
                          <dt class="card_left"> <?=__('是否开启京东商品池')?></dt>
                          <dd class="card_right">
                              <div class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[jd_product_status]" <?php if( $data['jd_product_status']['config_value'] >=1  ) {?> checked <?php } ?>/>
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span  hide"><?=__('是否开启分账')?></span>
                          </dd>
                      </dl>

                      <dl class = "card " style="">
                          <dt class="card_left"> <?=__('是否开启互联登录')?></dt>
                          <dd class="card_right">
                              <div class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[third_login]" <?php if( $data['third_login']['config_value'] >=1  ) {?> checked <?php } ?>/>
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span  hide"><?=__('是否开启分账')?></span>
                          </dd>
                      </dl>

                      <dl class = "card " style="">
                          <dt class="card_left"> <?=__('是否开启在线人数')?></dt>
                          <dd class="card_right">
                              <div class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[online_switch]" <?php if( $data['online_switch']['config_value'] >=1  ) {?> checked <?php } ?>/>
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span  hide"><?=__('是否开启分账')?></span>
                          </dd>
                      </dl>
                      <dl class = "card " style="">
                          <dt class="card_left"> <?=__('店铺入住缴费')?></dt>
                          <dd class="card_right">
                              <div class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[storefee]" <?php if( $data['storefee']['config_value'] >=1  ) {?> checked <?php } ?>/>
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span  hide"><?=__('店铺入住是否缴费')?></span>
                          </dd>
                      </dl>

                       <!-- <dl class = "card " style="">
                          <dt class="card_left"> <?=__('是否开启入驻缴费')?></dt>
                          <dd class="card_right">
                              <div class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[store_pay]" <?php if( $data['store_pay']['config_value'] >=1  ) {?> checked <?php } ?>/>
                                      <span></span>
                                  </label>
                              </div>
                              <span class="help-span  hide"><?=__('是否开启入驻缴费')?></span>
                          </dd>
                      </dl> -->
          



<!--           <dl class = "card ">
              <dt class="card_left"> <?=__('是否开启骑手')?></dt>
              <dd class="card_right">
            
               <div class="switch">
                  <label>
                   <input type="checkbox" name="plantform[is_rider]" <?php if( $data['rider_status']['config_value'] == 1 ) {?> checked <?php } ?>/>
                    <span></span>
                  </label>
                </div>
                <span class="help-span  hide"><?=__('是否开启骑手')?></span>
            
            </dd>
          
          </dl> -->

									
                       <!--  <dl class = "card ">
                          <dt class="card_left  pb"> 提现是否自动打到微信余额</dt>
                          <dd class="card_right pb">
                          
                              <span class="switch">
                                  <label>
                                      <input type="checkbox" name="plantform[cash_to_weixin_flag]" <?php if( $data['cash_to_weixin_flag']['config_value'] == 1 ) {?> checked <?php } ?> />
                                      <span></span>
                                  </label>
                              </span>
                              <span class="help-span">提现是否自动打到微信余额</span>
                         

                          </dd>
                        </dl> -->
                  </div>
                </form>
              </div>

          </div>
          
        </div>

    </div>
</div>
<!-- <script>
        $(function(){
            $('.switch input').bootstrapSwitch({
                onColor: "success",
                offColor: "default"
            });

            $('.switch input').each(function(){
                if( this.checked == true ){
                    $(this).bootstrapSwitch('state', true);
                }
            })
            
            $('.switch input').on('click', function (e,s) {
                var state = s === true ? 1 : 0;
                var name = $(e.target).attr('name');

                var params = {};
                params[name] = state;
                params['config_type[]'] = 'plantform';
                
                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', params, function (data)
                {
                    if (data.status == 200)
                    {
                        parent.Public.tips({content: '修改操作成功！'});
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: data.msg || '操作无法成功，请稍后重试！'});
                    }
                });
             })



             $('.ui-switch-inner').click(function(){
               if($(this).hasClass('current')) {
                $(this).removeClass('current')
                    console.log('1');

               }else {
                this.className += " current"
                console.log('2');

               }
           })
        })
    </script> -->

    <script type="text/javascript">
        $(function(){
            $('.switch input').click(function(){
                var state = this.checked === true ? 1 : 0;
                var name = $(this).attr('name');

                var params = {};
                params[name] = state;
                params['config_type[]'] = 'plantform';
                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', params, function (data)
                {
                    if (data.status == 200)
                    {
                        parent.Public.tips({content: __('修改操作成功！')});
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                    }
                });
            })  


            $('.kt-radio input').click(function(){
                var state = $(this).val();
                var name  = $(this).attr('name');

                var params = {};
                params[name] = state;
                params['config_type[]'] = 'plantform';
                Public.ajaxPost(SYS.CONFIG.index_url + '?ctl=Config&met=edit&typ=json', params, function (data)
                {
                    if (data.status == 200)
                    {
                        parent.Public.tips({content: __('修改操作成功！')});
                    }
                    else
                    {
                        parent.Public.tips({type: 1, content: data.msg || __('操作无法成功，请稍后重试！')});
                    }
                });
            })  

        })
    </script>

<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<!-- <script type="text/javascript" src="<?=$this->js('controllers/config')?>" charset="utf-8"></script> -->
