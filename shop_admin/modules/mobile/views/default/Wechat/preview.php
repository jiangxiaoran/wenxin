<!DOCTYPE html>
<html >
<head>
    <meta charset="utf-8" />
    <title></title>
    <meta name="viewport" content="user-scalable=no,initial-scale=1,maximum-scale=1,minimum-scale=1">
    <link rel="stylesheet" href="<?=$this->css('preview', true)?>">
    <script type="text/javascript" src="<?=$this->js('diy/preview.min', true)?>"></script>

</head>
<body>
<div class="m-phone" id="app">
    <div class="pagexd">
        <div v-for="item in info" class="dropItem">
            <div  v-if="item.eltmType==1" v-bind:class="{ms:item.eltmType==1,s1:item.eltm1.layout==1,s2h:item.eltm1.layout==2,s2v:item.eltm1.layout==3,s4h:item.eltm1.layout==4,s4v:item.eltm1.layout==5,s8h:item.eltm1.layout==6,s8v:item.eltm1.layout==7,s16:item.eltm1.layout==8,fl:item.eltm1.align==1,fr:item.eltm1.align==2}" v-bind:style="{
                                                            paddingTop:item.eltm1.paddingTop+'px',
                                                            paddingBottom:item.eltm1.paddingBottom+'px',
                                                            paddingLeft:item.eltm1.paddingLeftt+'px',
                                                            paddingRight:item.eltm1.paddingRight+'px',
                                                            backgroundColor:item.bgColor
                                                            }">
                <img v-if="item.eltm1.data.path!=null" :src="item.eltm1.data.path" />
            </div>
            <div  v-if="item.eltmType==2" class="m-RichText" v-bind:style="{padding:item.eltm2.padding+ 'px',backgroundColor:item.bgColor}">
                <div  v-html="item.eltm2.data.words">
                
                </div>
            </div>
            <div  v-if="item.eltmType==3" class="m-scrollBox" v-bind:style="{height:item.eltm3.height+ 'px',lineHeight:item.eltm3.height+ 'px',backgroundColor:item.bgColor}">
                <img v-if="item.eltm3.data.length>0" :src="item.eltm3.data[0].path"  />
                <div v-if="item.eltm3.data.length>0" class="m-scrollBox-bot" >
                    <div class="bot-item" v-for="item in item.eltm3.data"></div>
                </div>
            </div>
            <div  v-if="item.eltmType==4" v-bind:class="{m_plist:item.eltmType==4,p1:item.eltm4.listTyle==1,p2:item.eltm4.listTyle==2,p3:item.eltm4.listTyle==3,p4:item.eltm4.listTyle==4}" v-bind:style="{backgroundColor:item.bgColor}">
                
                <div class="m_pitem" v-if="item.eltm4.data.length>0" v-for="items in item.eltm4.data" v-bind:style="{backgroundColor:item.bgColor}">
                    <div class="m_pinfo">
                        <div class="pimg" v-if="items.path!=''">
                            <img :src="items.path" />
                        </div>
                        <div class="pname" v-if="items.name!=''">
                            <label>{{items.name}}</label>
                        </div>
                        <div class="pname" v-if="items.name==''">
                            <label>商品名称</label>
                        </div>
                        <div class="pSelling" v-if="items.ProductTips!='' && item.eltm4.isProductTips && item.eltm4.isPrice">
                            {{items.ProductTips}}
                        </div>
                        <div class="pSelling" v-if="items.ProductTips=='' && item.eltm4.isProductTips && item.eltm4.isPrice">
                            商品卖点
                        </div>
                        <div class="pSelling" v-if="items.ProductTips!='' && item.eltm4.isProductTips && !item.eltm4.isPrice" style="display: inline-block; padding-top: 0.6rem; padding-bottom: 0.6rem; ">
                            {{items.ProductTips}}
                        </div>
                        <div class="pSelling" v-if="items.ProductTips=='' && item.eltm4.isProductTips && !item.eltm4.isPrice" style="display: inline-block; padding-top: 0.6rem; padding-bottom: 0.6rem; ">
                            商品卖点
                        </div>
                        <div class="pprice" v-if="items.ItemSalePrice!='' && item.eltm4.isPrice" v-bind:style="{color:item.eltm4.priceColor}">
                            <label>￥</label>{{items.ItemSalePrice}}
                        </div>
                        <div class="pprice" v-if="items.ItemSalePrice=='' && item.eltm4.isPrice" v-bind:style="{color:item.eltm4.priceColor}">
                            <label>￥</label>19.88
                        </div>
                        <div v-if="item.eltm4.btnType==1 || item.eltm4.btnType==2" v-bind:class="{c1:item.eltm4.btnType==1,c2:item.eltm4.btnType==2}">
                        
                        </div>
                        <div v-if="item.eltm4.btnType==3" class="c3" >
                            buy
                        </div>
                        <div v-if="item.eltm4.btnType==4" class="c4" v-bind:style="{backgroundColor:item.eltm4.btnColor,color:item.eltm4.btnFontColor}">
                            {{item.eltm4.btnText}}
                        </div>
                    </div>
                </div>
            </div>
            <div  v-if="item.eltmType==5"  class="m-blank" v-bind:style="{height:item.eltm5.height+ 'px',lineHeight:item.eltm5.height+ 'px',backgroundColor:item.bgColor}">
            
            </div>
            <div v-if="item.eltmType==6"
                 v-bind:class="{boxFlex:item.eltmType==6,
                                           fdRow:item.eltm6.flexDirection==0,
                                           fdRowReverse:item.eltm6.flexDirection==1,
                                           fdColumn:item.eltm6.flexDirection==2,
                                           fdColumnReverse:item.eltm6.flexDirection==3,
                                           fwNowrap:item.eltm6.flexWrap==0,
                                           fwWrap:item.eltm6.flexWrap==1,
                                           fwWrapReverse:item.eltm6.flexWrap==2,
                                           jcFlexStart:item.eltm6.justifyContent==0,
                                           jcFlexEnd:item.eltm6.justifyContent==1,
                                           jcCenter:item.eltm6.justifyContent==2,
                                           jcSpaceBetween:item.eltm6.justifyContent==3,
                                           jcSpaceAround:item.eltm6.justifyContent==4,
                                           aiFlexStart:item.eltm6.alignItems==0,
                                           aiFlexEnd:item.eltm6.alignItems==1,
                                           aiCenter:item.eltm6.alignItems==2,
                                           aiBaseline:item.eltm6.alignItems==3,
                                           aiStretch:item.eltm6.alignItems==4
                                                                    }"
                 v-bind:style="{backgroundColor:item.bgColor}">
                <div v-if="item.eltm6.data.length>0" v-for="items in item.eltm6.data"
                     v-bind:class="{boxFlexItem1:items.flexNum==1,
                                           boxFlexItem2:items.flexNum==2,
                                           boxFlexItem3:items.flexNum==3,
                                           boxFlexItem4:items.flexNum==4,
                                           boxFlexItem5:items.flexNum==5
                                           }" v-bind:style="{
                                                            paddingTop:item.eltm6.paddingTop+'px',
                                                            paddingBottom:item.eltm6.paddingBottom+'px',
                                                            paddingLeft:item.eltm6.paddingLeftt+'px',
                                                            paddingRight:item.eltm6.paddingRight+'px',
                                                            fontSize:item.eltm6.fontSize+'px',
                                                            color:item.eltm6.fontColor
                                                            }">
                    <span v-if="item.eltm6.type==1">{{items.name}}</span>
                    <img v-if="item.eltm6.type==0" :src="items.path" />
                </div>
            </div>
            <div v-if="item.eltmType==7" v-bind:class="{boxGrids:item.eltmType==7,boxGridsBorder:item.eltm7.border}">
                            <span  v-bind:class="{boxGrid:item.eltmType==7,boxGridBorder:item.eltm7.border}" v-if="item.eltm7.data.length>0" v-for="items in item.eltm7.data" v-bind:style="{width:(100/item.eltm7.column)+'%',paddingTop:item.eltm7.paddingTop+'px',paddingBottom:item.eltm7.paddingBottom+'px',paddingLeft:item.eltm7.paddingLeftt+'px',paddingRight:item.eltm7.paddingRight+'px',backgroundColor:item.bgColor}">
                                <div class="boxGridIcon">
                                    <img :src="items.path" alt="">
                                </div>
                                <p class="boxGridLabel">{{items.name}}</p>
                            </span>
            </div>
            <div  v-if="item.eltmType==9" class="searchBox"  v-bind:style="{backgroundColor:item.bgColor,paddingTop:item.eltm9.paddingTop+'px',
                                                            paddingBottom:item.eltm9.paddingBottom+'px',
                                                            paddingLeft:item.eltm9.paddingLeftt+'px',
                                                            paddingRight:item.eltm9.paddingRight+'px',}">
                <div class="contentBox">
                    <i class="iconfont icon-sousuo"></i>{{item.eltm9.tipText}}
                </div>
            </div>
            <div v-if="item.eltmType==8" class="mTel" v-bind:style="{backgroundColor:item.bgColor}">
                <i class="iconfont icon-dianhua--copy" v-bind:style="{color:item.eltm8.fontColor}"></i>
            </div>
        </div>
    </div>
</div>
<form method="post" action="h5.php?id=5854" id="form1">
    <div class="aspNetHidden">
        <input type="hidden" name="__VIEWSTATE" id="__VIEWSTATE" value="/wEPDwUKLTE5NjYzODkzMGRkgXHtmbwTIUfjdz0ZavwqwfTuDjPGltgkDDZq8Bhibfo=" />
    </div>
    
    <div class="aspNetHidden">
        
        <input type="hidden" name="__EVENTVALIDATION" id="__EVENTVALIDATION" value="/wEdAAJEUzwz4Lc3cITOHGDC9Q9xXUXxcD+yP5qulXvw6xdfh39vD50EoEGypmM1Zx6JRJ2vWks5V5k07N1mEP+OB53N" />
    </div>
    <input type="hidden" name="page_code" id="page_code" value="[{&quot;id&quot;:1511940602086,&quot;eltmType&quot;:&quot;1&quot;,&quot;bgColor&quot;:&quot;&quot;,&quot;eltm1&quot;:{&quot;align&quot;:1,&quot;bgColor&quot;:4,&quot;padding&quot;:0,&quot;border&quot;:false,&quot;layout&quot;:8,&quot;paddingTop&quot;:0,&quot;paddingRight&quot;:0,&quot;paddingBottom&quot;:0,&quot;paddingLeftt&quot;:0,&quot;data&quot;:{&quot;id&quot;:&quot;1511940602086&quot;,&quot;did&quot;:0,&quot;name&quot;:&quot;&quot;,&quot;ItemSalePrice&quot;:0,&quot;path&quot;:&quot;http://kkdfile.kukeduo.cn//ad20171129/2017112915/7c26198e-e7bc-471f-b284-9e0b0cf4dc9a.png&quot;,&quot;flexNum&quot;:0,&quot;specImg&quot;:&quot;&quot;,&quot;keyWord&quot;:&quot;&quot;,&quot;words&quot;:&quot;&quot;,&quot;ProductTips&quot;:&quot;&quot;,&quot;selectType&quot;:1,&quot;AppUrl&quot;:&quot;&quot;,&quot;AppId&quot;:&quot;&quot;,&quot;MinAppUrl&quot;:&quot;&quot;}},&quot;eltm2&quot;:{&quot;padding&quot;:10,&quot;data&quot;:{}},&quot;eltm3&quot;:{&quot;padding&quot;:0,&quot;height&quot;:200,&quot;color&quot;:&quot;#DB384C&quot;,&quot;progress&quot;:true,&quot;data&quot;:[]},&quot;eltm4&quot;:{&quot;shadow&quot;:true,&quot;btnType&quot;:0,&quot;listTyle&quot;:1,&quot;isPrice&quot;:true,&quot;isProductTips&quot;:true,&quot;btnColor&quot;:&quot;#DB384C&quot;,&quot;btnText&quot;:&quot;购买&quot;,&quot;priceColor&quot;:&quot;#DB384C&quot;,&quot;btnFontColor&quot;:&quot;#fff&quot;,&quot;data&quot;:[]},&quot;eltm5&quot;:{&quot;height&quot;:20},&quot;eltm6&quot;:{&quot;paddingTop&quot;:10,&quot;paddingRight&quot;:10,&quot;paddingBottom&quot;:10,&quot;paddingLeftt&quot;:10,&quot;bgColor&quot;:&quot;#fff&quot;,&quot;fontColor&quot;:&quot;#000&quot;,&quot;fontSize&quot;:12,&quot;border&quot;:false,&quot;flexDirection&quot;:0,&quot;flexWrap&quot;:0,&quot;justifyContent&quot;:0,&quot;alignItems&quot;:0,&quot;type&quot;:0,&quot;width&quot;:170,&quot;height&quot;:90,&quot;data&quot;:[]},&quot;eltm7&quot;:{&quot;column&quot;:3,&quot;bgColor&quot;:&quot;#fff&quot;,&quot;paddingTop&quot;:20,&quot;paddingRight&quot;:10,&quot;paddingBottom&quot;:20,&quot;paddingLeftt&quot;:10,&quot;border&quot;:false,&quot;data&quot;:[]},&quot;eltm8&quot;:{&quot;fontColor&quot;:&quot;#000&quot;,&quot;tel&quot;:&quot;&quot;},&quot;eltm9&quot;:{&quot;paddingTop&quot;:10,&quot;paddingRight&quot;:40,&quot;paddingBottom&quot;:10,&quot;paddingLeftt&quot;:40,&quot;tipText&quot;:&quot;请输入提示内容&quot;},&quot;eltm11&quot;:{&quot;fontColor&quot;:&quot;#000&quot;},&quot;eltm12&quot;:{&quot;width&quot;:375,&quot;height&quot;:212,&quot;paddingTop&quot;:0,&quot;paddingRight&quot;:0,&quot;paddingBottom&quot;:0,&quot;paddingLeftt&quot;:0,&quot;src&quot;:&quot;http://wxsnsdy.tc.qq.com/105/20210/snsdyvideodownload?filekey=30280201010421301f0201690402534804102ca905ce620b1241b726bc41dcff44e00204012882540400&amp;bizid=1023&amp;hy=SH&amp;fileparam=302c020101042530230204136ffd93020457e3c4ff02024ef202031e8d7f02030f42400204045a320a0201000400&quot;,&quot;controls&quot;:true,&quot;autoplay&quot;:true,&quot;loop&quot;:true,&quot;muted&quot;:false},&quot;eltm13&quot;:{&quot;btnColor&quot;:&quot;rgb(219,56,76)&quot;,&quot;fontColor&quot;:&quot;#fff&quot;,&quot;btnText&quot;:&quot;提交&quot;,&quot;labelColor&quot;:&quot;#888&quot;,&quot;textColor&quot;:&quot;#333&quot;,&quot;btnFeedback&quot;:&quot;感谢您的填写&quot;,&quot;data&quot;:[]}},{&quot;id&quot;:1511940613052,&quot;eltmType&quot;:&quot;2&quot;,&quot;bgColor&quot;:&quot;&quot;,&quot;eltm1&quot;:{&quot;align&quot;:1,&quot;bgColor&quot;:0,&quot;padding&quot;:0,&quot;border&quot;:false,&quot;layout&quot;:8,&quot;paddingTop&quot;:0,&quot;paddingRight&quot;:0,&quot;paddingBottom&quot;:0,&quot;paddingLeftt&quot;:0,&quot;data&quot;:{}},&quot;eltm2&quot;:{&quot;padding&quot;:10,&quot;data&quot;:{&quot;id&quot;:&quot;1511940613052&quot;,&quot;did&quot;:422,&quot;name&quot;:&quot;words&quot;,&quot;ItemSalePrice&quot;:0,&quot;path&quot;:null,&quot;flexNum&quot;:0,&quot;words&quot;:&quot;&lt;section  >&lt;section style=\&quot;margin: 0.5em 0px; padding: 0px; max-width: 100%; box-sizing: border-box; color: rgb(62, 62, 62); font-size: medium; line-height: 25px; white-space: normal; border: none rgb(55, 74, 174); text-align: right; word-wrap: break-word !important;\&quot;>&lt;section   style=\&quot;margin: 0px; padding: 1.5em 0px; max-width: 100%; box-sizing: border-box; width: 12.5em; height: 9.3em; text-align: center; color: rgb(255, 255, 255); display: inline-block; word-wrap: break-word !important; background-image: url(http://files.qiluzhaoshang.com//fck007/2017042015/252e0479-1292-492e-824f-3fcf5eb38ad79.png); background-color: rgb(55, 74, 174); background-size: cover;\&quot;>&lt;section style=\&quot;margin: 0px 0px 0px 20px; padding: 0px; max-width: 100%; box-sizing: border-box; width: 160px; overflow: hidden; -webkit-transform: rotate(-13deg); font-size: 22px;  font-weight: inherit; text-decoration: inherit; color: rgb(255, 255, 255); word-wrap: break-word !important;\&quot;>&lt;section style=\&quot;margin: 0px; padding: 0px; max-width: 100%; box-sizing: border-box; word-wrap: break-word !important;\&quot;>肆意&lt;/section>&lt;/section>&lt;section style=\&quot;margin: 10px 20px; padding: 0px; max-width: 100%; box-sizing: border-box; width: 150px; overflow: hidden; -webkit-transform: rotate(-15deg);transform: rotate(-15deg); font-weight: inherit; text-decoration: inherit; color: rgb(255, 255, 255); word-wrap: break-word !important;\&quot;>&lt;section style=\&quot;margin: 0px; padding: 0px; max-width: 100%; box-sizing: border-box; word-wrap: break-word !important;\&quot;>&lt;p>青春，背景色你的地盘你做主&lt;/p>&lt;/section>&lt;/section>&lt;/section>&lt;/section>&lt;/section>&quot;,&quot;ProductTips&quot;:null,&quot;selectType&quot;:1,&quot;AppUrl&quot;:null}},&quot;eltm3&quot;:{&quot;padding&quot;:0,&quot;height&quot;:200,&quot;color&quot;:&quot;#DB384C&quot;,&quot;progress&quot;:true,&quot;data&quot;:[]},&quot;eltm4&quot;:{&quot;shadow&quot;:true,&quot;btnType&quot;:0,&quot;listTyle&quot;:1,&quot;isPrice&quot;:true,&quot;isProductTips&quot;:true,&quot;btnColor&quot;:&quot;#DB384C&quot;,&quot;btnText&quot;:&quot;购买&quot;,&quot;priceColor&quot;:&quot;#DB384C&quot;,&quot;btnFontColor&quot;:&quot;#fff&quot;,&quot;data&quot;:[]},&quot;eltm5&quot;:{&quot;height&quot;:20},&quot;eltm6&quot;:{&quot;paddingTop&quot;:10,&quot;paddingRight&quot;:10,&quot;paddingBottom&quot;:10,&quot;paddingLeftt&quot;:10,&quot;bgColor&quot;:&quot;#fff&quot;,&quot;fontColor&quot;:&quot;#000&quot;,&quot;fontSize&quot;:12,&quot;border&quot;:false,&quot;flexDirection&quot;:0,&quot;flexWrap&quot;:0,&quot;justifyContent&quot;:0,&quot;alignItems&quot;:0,&quot;type&quot;:0,&quot;width&quot;:170,&quot;height&quot;:90,&quot;data&quot;:[]},&quot;eltm7&quot;:{&quot;column&quot;:3,&quot;bgColor&quot;:&quot;#fff&quot;,&quot;paddingTop&quot;:20,&quot;paddingRight&quot;:10,&quot;paddingBottom&quot;:20,&quot;paddingLeftt&quot;:10,&quot;border&quot;:false,&quot;data&quot;:[]},&quot;eltm8&quot;:{&quot;fontColor&quot;:&quot;#000&quot;,&quot;tel&quot;:&quot;&quot;},&quot;eltm9&quot;:{&quot;paddingTop&quot;:10,&quot;paddingRight&quot;:40,&quot;paddingBottom&quot;:10,&quot;paddingLeftt&quot;:40,&quot;tipText&quot;:&quot;请输入提示内容&quot;},&quot;eltm11&quot;:{&quot;fontColor&quot;:&quot;#000&quot;},&quot;eltm12&quot;:{&quot;width&quot;:375,&quot;height&quot;:212,&quot;paddingTop&quot;:0,&quot;paddingRight&quot;:0,&quot;paddingBottom&quot;:0,&quot;paddingLeftt&quot;:0,&quot;src&quot;:&quot;http://wxsnsdy.tc.qq.com/105/20210/snsdyvideodownload?filekey=30280201010421301f0201690402534804102ca905ce620b1241b726bc41dcff44e00204012882540400&amp;bizid=1023&amp;hy=SH&amp;fileparam=302c020101042530230204136ffd93020457e3c4ff02024ef202031e8d7f02030f42400204045a320a0201000400&quot;,&quot;controls&quot;:true,&quot;autoplay&quot;:true,&quot;loop&quot;:true,&quot;muted&quot;:false},&quot;eltm13&quot;:{&quot;btnColor&quot;:&quot;rgb(219,56,76)&quot;,&quot;fontColor&quot;:&quot;#fff&quot;,&quot;btnText&quot;:&quot;提交&quot;,&quot;labelColor&quot;:&quot;#888&quot;,&quot;textColor&quot;:&quot;#333&quot;,&quot;btnFeedback&quot;:&quot;感谢您的填写&quot;,&quot;data&quot;:[]}}]" />
</form>
</body>
</html>
