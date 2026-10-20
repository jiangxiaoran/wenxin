<?php if (!defined('ROOT_PATH')) {exit('No Permission');}?>
<link rel="stylesheet" href="<?=$this->css('bootstrap-select', true)?>">

 <style>
        
        html,body {
    color: #333;
    margin: 0;
    height: 100%;
    font-family: "Myriad Set Pro","Helvetica Neue",Helvetica,Arial,Verdana,sans-serif;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    font-weight: normal;
}

* {
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
}

a {
    text-decoration: none;
    color: #000;
}

a, label, button, input, select {
    -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
}

img {
    border: 0;
}

body {
    background: #fff;
    color: #666;
}

html, body, div, dl, dt, dd, ol, ul, li, h1, h2, h3, h4, h5, h6, p, blockquote, pre, button, fieldset, form, input, legend, textarea, th, td {
    margin: 0;
    padding: 0;
}

a {
    text-decoration: none;
    color: #08acee;
}

button {
    outline: 0;
}

img {
    border: 0;
}

button,input,optgroup,select,textarea {
    margin: 0;
    font: inherit;
    color: inherit;
    outline: none;
}

li {
    list-style: none;
}

a {
    color: #666;
}

.clearfix::after {
    clear: both;
    content: ".";
    display: block;
    height: 0;
    visibility: hidden;
}

.clearfix {
}

.divHeight {
    width: 100%;
    height: 10px;
    background: #f5f5f5;
    position: relative;
    overflow: hidden;
}

.r-line {
    position: relative;
}

.r-line:after {
    content: '';
    position: absolute;
    z-index: 0;
    top: 0;
    right: 0;
    height: 100%;
    border-right: 1px solid #D9D9D9;
    -webkit-transform: scaleX(0.5);
    transform: scaleX(0.5);
    -webkit-transform-origin: 100% 0;
    transform-origin: 100% 0;
}

.b-line {
    position: relative;
}

.b-line:after {
    content: '';
    position: absolute;
    z-index: 2;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 1px;
    border-bottom: 1px solid #e2e2e2;
    -webkit-transform: scaleY(0.5);
    transform: scaleY(0.5);
    -webkit-transform-origin: 0 100%;
    transform-origin: 0 100%;
}

.aui-flex {
    display: -webkit-box;
    display: -webkit-flex;
    display: flex;
    -webkit-box-align: center;
    -webkit-align-items: center;
    align-items: center;
    padding: 15px;
    position: relative;
}

.aui-flex-box {
    -webkit-box-flex: 1;
    -webkit-flex: 1;
    flex: 1;
    min-width: 0;
    font-size: 14px;
    color: #333;
}

/* 必要布局样式css */
.aui-flexView {
    width: 100%;
    height: 100%;
    margin: 0 auto;
    display: -webkit-box;
    display: -webkit-flex;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-orient: vertical;
    -webkit-box-direction: normal;
    -webkit-flex-direction: column;
    -ms-flex-direction: column;
    flex-direction: column;
}

.aui-scrollView {
    width: 100%;
    height: 100%;
    -webkit-box-flex: 1;
    -webkit-flex: 1;
    -ms-flex: 1;
    flex: 1;
    -webkit-overflow-scrolling: touch;
    position: relative;
    margin-top: 0;
}

.aui-navBar {
    height: 44px;
    position: relative;
    display: -webkit-box;
    display: -webkit-flex;
    display: -ms-flexbox;
    display: flex;
    z-index: 1002;
    background: #fff;
}

.aui-navBar-item {
    height: 44px;
    min-width: 25%;
    -webkit-box-flex: 0;
    -webkit-flex: 0 0 25%;
    -ms-flex: 0 0 25%;
    flex: 0 0 25%;
    padding: 0 0.9rem;
    display: -webkit-box;
    display: -webkit-flex;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -webkit-align-items: center;
    -ms-flex-align: center;
    align-items: center;
    font-size: 0.7rem;
    white-space: nowrap;
    overflow: hidden;
    color: #353535;
    position: relative;
}

.aui-navBar-item:first-child {
    -webkit-box-ordinal-group: 2;
    -webkit-order: 1;
    -ms-flex-order: 1;
    order: 1;
    margin-right: -25%;
    font-size: 0.9rem;
    font-weight: bold;
}

.aui-navBar-item:last-child {
    -webkit-box-ordinal-group: 4;
    -webkit-order: 3;
    -ms-flex-order: 3;
    order: 3;
    -webkit-box-pack: end;
    -webkit-justify-content: flex-end;
    -ms-flex-pack: end;
    justify-content: flex-end;
}

.aui-center {
    -webkit-box-ordinal-group: 3;
    -webkit-order: 2;
    -ms-flex-order: 2;
    order: 2;
    display: -webkit-box;
    display: -webkit-flex;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-pack: center;
    -webkit-justify-content: center;
    -ms-flex-pack: center;
    justify-content: center;
    -webkit-box-align: center;
    -webkit-align-items: center;
    -ms-flex-align: center;
    align-items: center;
    height: 44px;
    width: 50%;
    margin-left: 25%;
}

.aui-center-title {
    text-align: center;
    width: 100%;
    white-space: nowrap;
    overflow: hidden;
    display: block;
    text-overflow: ellipsis;
    font-size: 0.95rem;
    color: #333;
}

.icon {
    width: 20px;
    height: 20px;
    display: block;
    border: none;
    float: left;
    background-size: 20px;
    background-repeat: no-repeat;
}


.aui-aircraft-img {
    margin-right: .8em;
    width: 45px;
    height: 45px;
    line-height: 45px;
    text-align: center;
}

.aui-aircraft-img img {
    width: 100%;
    max-height: 100%;
    vertical-align: top;
}

.aui-flex-lag .aui-flex-box h2 {
    font-size: 14px;
    color: #999999;
}

.aui-flex-lag .aui-flex-box h2 em {
    font-style: normal;
    color: #333;
}

.aui-text-copy {
    border-radius: 20px;
    color: #333;
    border: 1px solid #bbbbbb;
    font-size: 12px;
    padding: 2px 10px;
}

.aui-footer {
    width: 100%;
    position: relative;
    z-index: 100;
    display: -webkit-box;
    display: -webkit-flex;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -webkit-align-items: center;
    -ms-flex-align: center;
    align-items: center;
    /* padding: 7px 5px 7px 5px; */
    background: #ffffff;
    height: 55px;
}

.aui-footer:after {
    content: '';
    position: absolute;
    z-index: 0;
    top: 0;
    left: 0;
    width: 100%;
    height: 1px;
    border-top: 1px solid #bbbbbb;
    -webkit-transform: scaleY(0.5);
    transform: scaleY(0.5);
    -webkit-transform-origin: 0 100%;
    transform-origin: 0 100%;
}

.aui-tabBar-item {
    -webkit-box-flex: 1;
    -webkit-flex: 1;
    -ms-flex: 1;
    flex: 1;
    display: -webkit-box;
    display: -webkit-flex;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-orient: vertical;
    -webkit-box-direction: normal;
    -webkit-flex-direction: column;
    -ms-flex-direction: column;
    flex-direction: column;
    -webkit-box-pack: center;
    -webkit-justify-content: center;
    -ms-flex-pack: center;
    justify-content: center;
    -webkit-box-align: center;
    -webkit-align-items: center;
    -ms-flex-align: center;
    align-items: center;
    color: #979797;
}

.aui-artificial {
    position: absolute;
    right: 20px;
    top:15px;
    background: #e31436;
    border-radius: 30px;
    color: #fff;
    font-size: 12px;
    padding: 4px 10px;
}

.icon-air {
    margin-right: 5px;
    background-image: url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAA8CAYAAAA6/NlyAAAFd0lEQVRoQ+2aeahVVRTGf19FM0b5V2lFmQ0mpVlRFqQ0F5lZpFRU/xRFSVZgWdloZgmVDTQQSRIWEg00QAqm0SBoUYgNWjQXFc1ZNPnFeu77OD7fffecOxzf07vg/nPP3mutb09rrW9vsYmJNjG8tAFv7DPenuH2DG9kI1DKkra9JbA3MCT9hgIGVgDvpd+Hkv5p9fi2FLDtAHkZcD6wbQ0wq4HHgLskfdQq4C0BbPsY4HLgRFgv9P0CfJoA7QH06wIuZv7FBHxhs4E3FbDtHYEngeMyjn4PPAA8B3wi6acsiNRnT2AMcAnQP/N9PjCha59GBqFpgG0fBjwN7Jwcej9mCZgj6a88TtreGjgXuALYJ/X5BhgnaUkeHbXaNAzY9mbA1cDNwObAf8CNwK2SYnkWlqTzWuCGpPNfYCpwe706K040A/AM4KpWzIbtkcA8YEDSP0PSlMIjmOnQEGDbJwMvJH1N32+h1/ZOwOPpAIy/xkh6vl7QdQO2PQh4B9geiP01stHlVg2E7fDztbAB/A4Mrzd01QXYdsTUt9PB8iswVNIX9Y56nn62d0sJynbAB8CwvIdhVn+9gCPG3pkUnSdpTh6nG21jOxKY2UnPJEmziuqsF/BbwEEx0pL2K2q0kfa2PwYibi+VdGhRXYUB2w5jYTRkiqQ4pUsT29dEyEsGBxfdy/UADmNhNGLsQElfl4Z27ak9EPg8paw3SYqYn1vqARz57WhglaQoDkoX26uAvYCFko4u4kA9gFcCg4H5ko4vYqxZbW1HzD8WiJJy3yJ66wEcNesWwIOSLi5irFltbT8MXACslhR5QG4pBDhlPT8k7ZMlzcxtqYkNbUd6OT2p7Cfpt7zqiwIOpmJ5Uj5eUuS5pYvtCcATyfAQSVGZ5ZKigEcAy5LmhnLaXN5VaWQ7aueor0NGSIqsL5fkAmz7yMRFDQcuSprnAvc2q07N5e3asHQ4cClwVuoT5ELk9CskvV5LT4+AU0F+TzogutO1BhgkqULZ1LLX0PeU9ATfVc3vOMwmSvq7mqFagJ8FTq3h5WhJixpCkrOz7VHAKzWaz5V0dmHAtk9LlE30jZo3GIjlUQJ2MbyhAHfYtR0sy0mJhDgiAR0rqbLH18FedYZtx1KeCPyYUsg/Kz17E+CMT7sCn6XlfrekqOjWk54ALwCCbn1DUmXkOhT0RsDJr6XAwT1lgT0Bjn15FLBYUuydTunFgKv6XHG+DTizJ9oz3JsPrbSHG1rSlRJsmaRD+sgerhxaCyRlr3s63c8TloLZ2D3LSvbGQ8v2LsCXKSzNkjSpaFjKJh6vAlEKviRpTW8CnBKPuKWMkjF465DiiUfaE08Bp9dI5TZUplXNrXmSxhdOLRPguLmfDFwHbFVFSRDi79YYlKZ8th2UcLwY6E4iEwyCcWbdxUPmVI5L60g+hgFxW1iRbyVFeVaa2D4HOAU4MxmNC4E4nRflYT5y1cOloclpyPZDwIWp+YAiVHGfA2x7fyC2UFRJsbzjXiv3PXQpgG3HlpiWnkIEnxzOZiXCSbAVUyUF59yt2D4DeATYITUYJWlxzoXR0awswLelVwK1fFsiKSicTklPnsYBV6ZKqPLtfklB9RSSsgAHLRP3yd8BjwLZNx/hw1jggMwhFM8m4g4rCP9469E1Qtwi6fpCSFPjsgDHG41YxndIqjyPyM5ikOrBR9WSeM40rRHisCzAfwDbAPdJChZlHbEdHFQ8a+gqXwFvBgkBvCypWgyuNVCd38sCHDTqgTm8Cha0v6Sfc7Stq0lZgCNReKab07mr09MlBVnYMikFcHifHq6d0AOSlZKC3G+plAa4pSgKKG8DLjBYfbJpe4b75LQVcLo9wwUGq082/R/dkTtbcJtBQAAAAABJRU5ErkJggg==');
}

/* time seed */
.aui-timeLine {
    background-color: #fff;
    font-size: 13px;
    color: #6e6e6e;
    overflow: hidden;
    position: relative;
    z-index: 1;
}

.aui-timeLine-content {
    margin-left: 16px;
    border-left: 1px solid #e4e5e9;
}

.aui-timeLine-content-item {
    padding: 16px 12px 16px 0;
    margin-left: 16px;
    position: relative;
}

.aui-timeLine-content .aui-timeLine-content-item:first-child {
    margin-top: 16px;
    padding-top: 0;
    color: #ff8785;
}

.aui-timeLine-content .aui-timeLine-content-item:first-child:before {
    content: "";
    width: 16px;
    height: 16px;
    position: absolute;
    z-index: 0;
    top: 0;
    left: -24px;
    background-color: #fbbfbf;
    border-radius: 99px;
}

.aui-timeLine-content-icon {
    width: 8px;
    height: 8px;
    border-radius: 99px;
    background-color: #e4e5e9;
    content: "";
    position: absolute;
    z-index: 1;
    left: -16px;
    display: block;
    top: 19px;
    -webkit-transform: translate(-50%);
    transform: translate(-50%);
}

.aui-timeLine-content-item:first-child>.aui-timeLine-content-icon {
    top: 3px;
}

.aui-timeLine-content-item:first-child>.aui-timeLine-content-icon {
    background-color: #f23030;
    width: 10px;
    height: 10px;
}

.yd-timeline-custom-item:not(:last-child):after, .aui-timeLine-content-item:not(:last-child):after {
    height: 1px;
    position: absolute;
    z-index: 0;
    bottom: 0;
    left: 0;
    content: "";
    width: 100%;
    background-image: -webkit-linear-gradient(bottom,#ececec 50%,transparent 0);
    background-image: linear-gradient(0deg,#ececec 50%,transparent 0);
}

.yd-timeline-custom-item:last-child:before, .aui-timeLine-content-item:last-child:before {
    content: "";
    width: 1px;
    height: 100%;
    background-color: #fff;
    position: absolute;
    left: -17px;
    top: 19px;
}

.aui-shop-news {
    text-align: center;
    padding: 20px;
}

.aui-shop-news h2 {
    position: relative;
    background: #fff;
    width: 102px;
    margin: 0 auto;
    color: #333333;
    font-size: 0.9rem;
    font-weight: normal;
}

.aui-shop-news h2:before {
    content: '';
    position: absolute;
    z-index: 0;
    top: 10px;
    left: -100%;
    width: 100%;
    height: 1px;
    border-top: 1px solid #bbbbbb;
    -webkit-transform: scaleY(0.5);
    transform: scaleY(0.5);
    -webkit-transform-origin: 0 100%;
    transform-origin: 0 100%;
}

.aui-shop-news h2:after {
    content: '';
    position: absolute;
    z-index: 0;
    top: 10px;
    right: -100%;
    width: 100%;
    height: 1px;
    border-top: 1px solid #bbbbbb;
    -webkit-transform: scaleY(0.5);
    transform: scaleY(0.5);
    -webkit-transform-origin: 0 100%;
    transform-origin: 0 100%;
}

/* shop list */
.aui-shop-list {
    position: relative;
    overflow: hidden;
    padding-left: 10px;
}

.aui-shop-list-item {
    width: 48%;
    float: left;
    position: relative;
    z-index: 0;
    padding: 0.32rem 0;
    font-size: 0.28rem;
    margin-right: 2%;
}

.aui-shop-list-item-hd {
    position: relative;
}

.aui-shop-list-item-hd img {
    width: 100%;
    height: auto;
    display: block;
    border: none;
}

.aui-shop-list-selected .aui-shop-list-item-tag {
    width: 19px;
    text-align: center;
    padding: 0;
    background-color: rgba(255,255,255,0.8);
    border: 1px solid #ddd;
    border-radius: 20px;
    color: #333;
    line-height: 16px;
    font-size: 0.7rem;
    position: absolute;
    left: 7px;
    bottom: 7px;
}

.aui-shop-list-item-bd {
    text-align: center;
    font-size: 0.9rem;
    color: #333;
    padding: 0.5rem 0 0.01rem 0;
    font-weight: bold;
}

.aui-shop-list-selected .aui-shop-list-item h3 {
    color: #333;
    font-size: 0.8rem;
    line-height: 1.4;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    font-weight: normal;
    text-align: left;
    margin-top: 0.5rem;
    margin-bottom: 0.5rem;
}

.aui-shop-list-selected .aui-special-text {
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 1;
    font-weight: normal;
}

.aui-shop-list-selected .aui-special-etc {
    color: #e82440;
    font-weight: bold;
    padding-top: 10px;
    font-size: 0.9rem;
    text-align: left;
}

.aui-shop-list-selected .aui-special-etc .aui-special-etc-bd {
    text-decoration: line-through;
    color: #999;
    font-weight: normal;
    font-size: 0.7rem;
}

.aui-shop-list-selected .aui-special-text em {
    color: #eb2745;
    font-size: 0.65rem;
    border-radius: 20px;
    border: 1px solid #eb2745;
    font-style: normal;
    padding: 0 0.4rem;
    margin-right: 2px;
}

.aui-shop-list-selected .aui-special-text span {
    color: #999;
    font-weight: normal;
    font-size: 0.65rem;
}

.box-main{ padding-bottom: 50px; }  
.sstouch-delivery-tip {
    font-size: 16px;
    line-height: 2rem;
    color: #999;
    text-align: center;
    width: 60%;
    margin: .25rem auto 0;
}   
        </style>



<div id="manage-wrap">
    <div class="manage-edit-box">
        <div class="box-main" style="padding: 0">
            <!------物流信息-------------->
           <div  class="wiliu-main">

 <section class="aui-flexView">
        <?php  if($data["logisticsList"]):?>


            <?php  foreach($data["logisticsList"] as $k=>$v ):  ?>
            <section class="aui-scrollView"  id="seconhamanin<?=$k?>">
                <div class="aui-flex aui-flex-lag">
                    <div class="aui-aircraft-img">
                        <img src="shop_admin/static/src/default/images/wuliu-cart.png" alt="">
                    </div>
                    <div class="aui-flex-box">
                        <h2>
                            物流公司：<em class="expressname"><?=$v['express_name']?></em>
                        </h2>
                        <h2  class="operating-main">
                            物流单号：<em class="numbers"><?=$v['order_tracking_number']?></em>
                        </h2>
                    </div>
                    
                </div>
                <div class="divHeight"></div>
            </section>



            <section class="aui-scrollView"  id="hamanin<?=$k?>">
                <div class="aui-flex aui-flex-lag">
                    <div class="aui-flex-box">
                        <h2 style="color:#333">订单跟踪</h2>
                    </div>
                </div>
                <div class="aui-timeLine b-line">
                    <ul class="aui-timeLine-content"  id="logist_mains<?=$k?>" >
                        
                    </ul>
                </div>
                <div class="b-line divHeight"></div>
            </section>


             

            <section class="aui-scrollView"  style="display:none;"  id="empty-tips<?=$k?>">
                <div class="aui-flex aui-flex-lag">
                    <div class="aui-flex-box">
                            <div class="sstouch-delivery-tip" >
                             <span class="tiposx">暂无物流信息</span><br>
                            <span class="tiposx">以上部分信息来自于第三方，仅供参考</span><br>
                            <span class="tiposx">如需准确信息可联系卖家或物流公司</span><br>
                            </div>
                    </div>
                </div>
            </section>





           <?php  endforeach;?>
        <?php else: ?>
         
          <section class="aui-scrollView">
                <div class="aui-flex aui-flex-lag">
                    <div class="aui-flex-box">
                            <div class="sstouch-delivery-tip" >
                             <span class="tiposx">暂无物流信息</span><br>
                            <span class="tiposx">以上部分信息来自于第三方，仅供参考</span><br>
                            <span class="tiposx">如需准确信息可联系卖家或物流公司</span><br>
                            </div>
                    </div>
                </div>
            </section>
        <?php  endif; ?>



          
        </section>




            </div>

            <!-------物流信息------------->
        </div>
    </div>
</div>
<script src="<?=$this->js('bootstrap-select', true)?>"></script>
<script src="<?=$this->js('bootstrap-select-zh_CN', true)?>"></script>
<script>
    $(function() {
    
        var shipper_default_row = <?=encode_json($data['data']['shipper_row'])?>;
        var express_default_row = <?=encode_json($data['data']['express_row'])?>;

    

        var offline = {
            $form:$('#manage-form'),

            //manage+++++++++++++++++++++++++++++
            initPopBtns : function (api, validator_opt)
            {
                this.$api = api;
                var $handle = this;
                var oper = api.data.oper, rowData = api.data.rowData || {}, callback = api.data.callback;

                $_form = this.$form;

                var btn = "add" == oper ? [__("保存"), __("关闭")] : [__("确定"), __("取消")];

                // api.button({id: "confirm", name: btn[0], focus: !0 }, {id: "cancel", name: btn[1]})
                
            },
        };


       



        //manage
        if (frameElement && frameElement.api) {
            //var curRow, curCol, curArrears;
            var api = frameElement.api;
            offline.initPopBtns(api, {});


        <?php if($data["logisticsList"]): ?>
        <?php  foreach($data["logisticsList"] as $k=>$v ):  ?>


        var url = SYS.CONFIG.base_url + "/shop/api/delivery.php?typ=json" ;
        var params = {};
            params.order_id = "<?=$v["order_id"]?>" ;
			
            Public.ajaxPost(url, params, function (resp)
                {
                    if (200 == resp.status)
                    {   
                        var data = resp.data ;
                        var express_name  = data.express_name ;   // 物流公司
                        var shipping_code = data.shipping_code ;  // 物流单号
                        var deliver_info  = data.deliver_info ;   // 物流信息
                        
                       
                        if(typeof deliver_info !="undefined" && typeof deliver_info =="object" && deliver_info != null){
                            var html = "";
                            for(var i in deliver_info){
                                var item  = deliver_info[i] ;
                                html +='<li class="aui-timeLine-content-item">';
                                html +='<em class="aui-timeLine-content-icon"></em>';
                                html +='<p>'+item.context +'</p>';
                                html +='<p style="margin-top: 10px;">'+item.time+'</p>';
                                html +='</li>';
                            }
                       
                            $("#hamanin<?=$k?>").show();
                            $("#logist_mains<?=$k?>").html(html);
                            $("#seconhamanin<?=$k?>").find(".numbers").html(shipping_code);
                            $("#seconhamanin<?=$k?>").find(".expressname").html(express_name);
                        }else{
                           $("#hamanin<?=$k?>").hide();
                           $("#empty-tips<?=$k?>").show();

                        }
                    }
                    else
                    {
                        $("#hamanin<?=$k?>").hide();
                        $("#empty-tips<?=$k?>").show();
                    }
            })


         
        <?php  endforeach ; ?>
        <?php endif;?>



        }



    });

</script>
<script>
   
</script>