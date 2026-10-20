<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title></title>
    <meta name="viewport" content="user-scalable=no,initial-scale=1,maximum-scale=1,minimum-scale=1">

    <link rel="stylesheet" href="<?= $this->css('preview', true) ?>">

    <script type="text/javascript" src="<?= $this->js('diy/preview.min', true) ?>"></script>
    <style>
    </style>
</head>
<body>

<div class="m-phone" id="app" :style="{background:(PageConfig.BackgroundObj.type==1?PageConfig.BackgroundObj.bgColor:'url('+PageConfig.BackgroundObj.path+') no-repeat '+PageConfig.BackgroundObj.pathColor+' ')}">
    <div class="pagexd">
        <div class="weui-tabbar" v-if="appConfig.tabBar.position=='bottom'" :style="{color:appConfig.tabBar.color,backgroundColor:appConfig.tabBar.backgroundColor }" >
                        <span class="weui-tabbar__item weui-bar__item_on" v-for="(item,index) in appConfig.tabBar.list" >
                            <div v-if="index==0" :style="{color:appConfig.tabBar.selectedColor}" >
                                <span>
                                    <img :src="item.selectedIconPath || 'shop_admin/static/src/common/images/diy/img/icon_tabbar.png' " alt="" class="weui-tabbar__icon" >
                                </span>
                                <p class="weui-tabbar__label" >{{item.text}}</p>
                            </div>
                            <div  v-if="index>0">
                                <span>
                                    <img :src="item.iconPath || 'shop_admin/static/src/common/images/diy/img/icon_tabbar.png'" alt="" class="weui-tabbar__icon"  >
                                </span>
                                <p class="weui-tabbar__label" >{{item.text}}</p>
                            </div>
                        </span>
        </div>

        <div class="weui-navbar" v-if="appConfig.tabBar.position=='top'" :style="{color:appConfig.tabBar.color,backgroundColor:appConfig.tabBar.backgroundColor}" >
            <div class="weui-navbar__item" v-for="(item,index) in appConfig.tabBar.list"  >
                <label v-if="index==0" v-if="index" :style="{color:appConfig.tabBar.selectedColor}" >
                    {{item.text}}
                    <span :style="{backgroundColor:appConfig.tabBar.selectedColor}"></span>
                </label>
                <label v-if="index>0" v-if="index" >
                    {{item.text}}
                </label>
            </div>
        </div>

        <div v-if="IsPersonalCenter=='True'">
            <div class="m-banner-img">
                <div class="m-animate-warp" style="background:url(img/photo.png);background-size: cover;">
                    <div class="m-animate-img" style="background:url(img/photo.png);background-size: cover;"></div>
                </div>
                <div  class="m-user-info">
                    <image src="shop_admin/static/src/common/images/diy/img/photo.png" />
                    <label>昵称</label>
                </div>
            </div>
            <div class="g-flex m-od-tab">
                      <span  class="g-flex-item">
                        <div class="iconfont icon-daizhifu i-type"></div>
                        待支付
                      </span>
                <span  class="g-flex-item">
                        <div class="iconfont icon-zhifu i-type"></div>
                        待收货
                      </span>
                <div class="g-flex-item"></div>
                <span  class="g-flex-item">
                        <div class="iconfont icon-myiwancheng i-type"></div>
                        已完成
                      </span>
                <span  class="g-flex-item">
                        <div class="iconfont icon-quanbudingdan i-type"></div>
                        全部订单
                      </span>
            </div>
            <div class="iconBoxList" :class="{iconBoxLattice:PersonalCenter.PageCode.type==2}">
                <ul>
                    <li v-for="item in PersonalCenter.PageCode.list" v-if="item.isShow">
                        <div class="iconText">
                            <label class="iconfont" :class="item.icon" v-bind:style="{color:item.color}"></label><span>{{item.name}}</span>
                            <i class="iconfont icon-right"></i>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <div class="pagexd" id="sortable_container" >
            <div v-for="item in info" class="dropItem">
                <div v-if="item.eltmType==1" v-bind:class="{ms:item.eltmType==1,s1:item.eltm1.layout==1,s2h:item.eltm1.layout==2,s2v:item.eltm1.layout==3,s4h:item.eltm1.layout==4,s4v:item.eltm1.layout==5,s8h:item.eltm1.layout==6,s8v:item.eltm1.layout==7,s16:item.eltm1.layout==8,s250h:item.eltm1.layout==9,fl:item.eltm1.align==1,fr:item.eltm1.align==2}" v-bind:style="{
                                                            paddingTop:(item.eltm1.paddingTop/20)+'rem',
                                                            paddingBottom:(item.eltm1.paddingBottom/20)+'rem',
                                                            paddingLeft:(item.eltm1.paddingLeft/20)+'rem',
                                                            paddingRight:(item.eltm1.paddingRight/20)+'rem',
                                                            backgroundColor:item.bgColor
                                                            }"   :data-id="item.eltm1.data.id" :data-name="item.eltm1.data.name" :data-type="item.eltm1.data.selectType" :data-keyWord="item.eltm1.data.keyWord" :data-AppId="item.eltm1.data.AppId" :data-AppUrl="item.eltm1.data.AppUrl"  :data-MinAppUrl="item.MinAppUrl" @click="tplGoToPage">
                    <img v-if="item.eltm1.layout==1" :src="item.eltm1.data.path || 'shop_admin/static/src/common/images/diy/img/750x750.png'" />
                    <img v-if="item.eltm1.layout==2" :src="item.eltm1.data.path || 'shop_admin/static/src/common/images/diy/img/750x375.png'" />
                    <img v-if="item.eltm1.layout==3" :src="item.eltm1.data.path || 'shop_admin/static/src/common/images/diy/img/375x750.png'" />
                    <img v-if="item.eltm1.layout==4" :src="item.eltm1.data.path || 'shop_admin/static/src/common/images/diy/img/750x188.png'" />
                    <img v-if="item.eltm1.layout==5" :src="item.eltm1.data.path || 'shop_admin/static/src/common/images/diy/img/375x375.png'" />
                    <img v-if="item.eltm1.layout==6" :src="item.eltm1.data.path || 'shop_admin/static/src/common/images/diy/img/375x188.png'" />
                    <img v-if="item.eltm1.layout==7" :src="item.eltm1.data.path || 'shop_admin/static/src/common/images/diy/img/188x375.png'" />
                    <img v-if="item.eltm1.layout==8" :src="item.eltm1.data.path || 'shop_admin/static/src/common/images/diy/img/188x188.png'" />
                    <img v-if="item.eltm1.layout==9" :src="item.eltm1.data.path || 'shop_admin/static/src/common/images/diy/img/750x500.png'" />
                </div>
                <div  v-if="item.eltmType==2" class="m-RichText" v-bind:style="{padding:item.eltm2.padding+ 'px',backgroundColor:item.bgColor}">
                    <div  v-html="item.eltm2.data.words">

                    </div>
                </div>

                <swiper ref="awesomeSwiperA"  @set-translate="onSetTranslate"   v-if="item.eltmType==3" class="m-scrollBox"  v-bind:style="{height:(item.eltm3.height/20)+ 'rem',lineHeight:(item.eltm3.height/20)+ 'rem',backgroundColor:item.bgColor}"  :options="{
        pagination: {
          el: '.swiper-pagination',
          dynamicBullets: true
        }}">
                    <img v-if="item.eltm3.data.length<=0" src="shop_admin/static/src/common/images/diy/img/375x200.png" />
                    <!-- slides -->
                    <swiper-slide v-for="items in item.eltm3.data"  :key="items.id">
                        <img :src="items.path || 'shop_admin/static/src/common/images/diy/img/375x200.png'"   :data-id="items.id" :data-name="items.name" :data-type="items.selectType" :data-keyWord="items.keyWord" :data-AppId="items.AppId" :data-AppUrl="items.AppUrl"  :data-MinAppUrl="item.MinAppUrl" @click="tplGoToPage" />
                    </swiper-slide>
                    <!-- Optional controls -->
                    <div class="swiper-pagination"  slot="pagination"  style="line-height: 10px;"></div><!--
                    <div class="swiper-button-prev" slot="button-prev"></div>
                    <div class="swiper-button-next" slot="button-next"></div>-->
                </swiper>
                <!--
                <div  v-if="item.eltmType==3" class="m-scrollBox" v-bind:style="{height:(item.eltm3.height/20)+ 'rem',lineHeight:(item.eltm3.height/20)+ 'rem',backgroundColor:item.bgColor}">

                    <img v-if="item.eltm3.data.length<=0" src="shop_admin/static/src/common/images/diy/img/375x200.png" />
                    <img v-if="item.eltm3.data.length>0" :src="item.eltm3.data[0].path || 'shop_admin/static/src/common/images/diy/img/375x200.png'"  />
                    <div v-if="item.eltm3.data.length>0" class="m-scrollBox-bot" >
                        <div class="bot-item" v-for="item in item.eltm3.data"></div>
                    </div>
                </div>-->
                <div  v-if="item.eltmType==4" v-bind:class="{m_plist:item.eltmType==4,p1:item.eltm4.listTyle==1,p2:item.eltm4.listTyle==2,p3:item.eltm4.listTyle==3,p4:item.eltm4.listTyle==4}" v-bind:style="{backgroundColor:item.bgColor}">
                    <div class="m_pitem" v-if="item.eltm4.data.length<=0">
                        <div class="m_pinfo">
                            <div class="pimg">
                                <img v-if="item.eltm4.listTyle==1" src="shop_admin/static/src/common/images/diy/img/350x350.png" />
                                <img v-if="item.eltm4.listTyle==2" src="shop_admin/static/src/common/images/diy/img/180x180.png" />
                                <img v-if="item.eltm4.listTyle==3" src="shop_admin/static/src/common/images/diy/img/355x166.png" />
                                <img v-if="item.eltm4.listTyle==4" src="shop_admin/static/src/common/images/diy/img/140x140.png" />
                            </div>
                            <div class="pname">
                                <label>商品名称 </label>
                            </div>
                            <div class="pprice" v-bind:style="{color:item.eltm4.priceColor}">
                                <label>￥</label>0.00
                            </div>
                            <div v-if="item.eltm4.btnType==1 || item.eltm4.btnType==2" v-bind:class="{c1:item.eltm4.btnType==1,c2:item.eltm4.btnType==2}">

                            </div>
                            <div v-if="item.eltm4.btnType==3" class="c3">
                                buy
                            </div>
                            <div v-if="item.eltm4.btnType==4" class="c4" v-bind:style="{backgroundColor:item.eltm4.btnColor,color:item.eltm4.btnFontColor}">
                                购买
                            </div>
                        </div>
                    </div>
                    <div class="m_pitem" v-if="item.eltm4.data.length>0" v-for="items in item.eltm4.data"   :key="items.id" v-bind:style="{backgroundColor:item.bgColor}">
                        <div class="m_pinfo"   :data-id="items.id" :data-name="items.name" :data-type="items.selectType" :data-keyWord="items.keyWord" :data-AppId="items.AppId" :data-AppUrl="items.AppUrl"  :data-MinAppUrl="item.MinAppUrl" @click="tplGoToPage">
                            <div class="pimg" v-if="items.path!=''">
                                <img :src="items.path" />
                            </div>
                            <div class="pimg" v-if="items.path==''" style="background-color: #81d5fa;">
                                <img v-if="item.eltm4.listTyle==1" src="shop_admin/static/src/common/images/diy/img/350x350.png" />
                                <img v-if="item.eltm4.listTyle==2" src="shop_admin/static/src/common/images/diy/img/180x180.png" />
                                <img v-if="item.eltm4.listTyle==3" src="shop_admin/static/src/common/images/diy/img/355x166.png" />
                                <img v-if="item.eltm4.listTyle==4" src="shop_admin/static/src/common/images/diy/img/140x140.png" />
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
                            <div class="pSelling" v-if="items.ProductTips!='' && item.eltm4.isProductTips && !item.eltm4.isPrice" style="display: inline-block; padding-top: 12px;padding-bottom: 12px ">
                                {{items.ProductTips}}
                            </div>
                            <div class="pSelling" v-if="items.ProductTips=='' && item.eltm4.isProductTips && !item.eltm4.isPrice" style="display: inline-block; padding-top: 12px;padding-bottom: 12px ">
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
                <div  v-if="item.eltmType==5"  class="m-blank" v-bind:style="{height:(item.eltm5.height/20)+ 'rem',lineHeight:(item.eltm5.height/20)+ 'rem',backgroundColor:item.bgColor}">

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
                    <div v-if="item.eltm6.data.length>0" v-for="items in item.eltm6.data"   :key="items.id"
                         class="boxFlexItem1" v-bind:style="{
                                                            paddingTop:(item.eltm6.paddingTop/20)+'rem',
                                                            paddingBottom:(item.eltm6.paddingBottom/20)+'rem',
                                                            paddingLeft:(item.eltm6.paddingLeft/20)+'rem',
                                                            paddingRight:(item.eltm6.paddingRight/20)+'rem',
                                                            fontSize:(item.eltm6.fontSize/20)+'rem',
                                                            color:item.eltm6.fontColor
                                                            }"   :data-id="items.id" :data-name="items.name" :data-type="items.selectType" :data-keyWord="items.keyWord" :data-AppId="items.AppId" :data-AppUrl="items.AppUrl"  :data-MinAppUrl="item.MinAppUrl" @click="tplGoToPage">
                        <span v-if="item.eltm6.type==1" :style="{width:(items.flexNum>1?((items.flexNum/20)+'rem'):'100%')}">{{items.name || '请输入文字'}}</span>
                        <img v-if="item.eltm6.type==0" :src="items.path ||  'shop_admin/static/src/common/images/diy/img/187x100.png'" :style="{width:(items.flexNum>1?((items.flexNum/20)+'rem'):'100%')}"/>
                    </div>
                    <div class="boxFlexItem1" v-if="item.eltm6.data.length<=0" v-bind:style="{
                                                            paddingTop:(item.eltm6.paddingTop/20)+'rem',
                                                            paddingBottom:(item.eltm6.paddingBottom/20)+'rem',
                                                            paddingLeft:(item.eltm6.paddingLeft/20)+'rem',
                                                            paddingRight:(item.eltm6.paddingRight/20)+'rem',
                                                            fontSize:(item.eltm6.fontSize/20)+'rem',
                                                            color:item.eltm6.fontColor
                                                            }">
                        <img src="shop_admin/static/src/common/images/diy/img/187x100.png" />
                    </div>
                    <div class="boxFlexItem1" v-if="item.eltm6.data.length<=0" v-bind:style="{
                                                            paddingTop:(item.eltm6.paddingTop/20)+'rem',
                                                            paddingBottom:(item.eltm6.paddingBottom/20)+'rem',
                                                            paddingLeft:(item.eltm6.paddingLeft/20)+'rem',
                                                            paddingRight:(item.eltm6.paddingRight/20)+'rem',
                                                            fontSize:(item.eltm6.fontSize/20)+'rem',
                                                            color:item.eltm6.fontColor
                                                            }">
                        <img src="shop_admin/static/src/common/images/diy/img/187x100.png" />
                    </div>
                </div>
                <div v-if="item.eltmType==7" v-bind:class="{boxGrids:item.eltmType==7,boxGridsBorder:item.eltm7.border}">
                            <span  v-bind:class="{boxGrid:item.eltmType==7,boxGridBorder:item.eltm7.border}" v-if="item.eltm7.data.length>0" v-for="items in item.eltm7.data"   :key="items.id" v-bind:style="{width:(100/item.eltm7.column)+'%',paddingTop:(item.eltm7.paddingTop/20)+'rem',paddingBottom:(item.eltm7.paddingBottom/20)+'rem',paddingLeft:(item.eltm7.paddingLeft/20)+'rem',paddingRight:(item.eltm7.paddingRight/20)+'rem',backgroundColor:item.bgColor}"   :data-id="items.id" :data-name="items.name" :data-type="items.selectType" :data-keyWord="items.keyWord" :data-AppId="items.AppId" :data-AppUrl="items.AppUrl"  :data-MinAppUrl="item.MinAppUrl" @click="tplGoToPage">
                                <div class="boxGridIcon">
                                    <img :src="items.path || 'shop_admin/static/src/common/images/diy/img/90x90.png'" alt="">
                                </div>
                                <p class="boxGridLabel">{{items.name || '功能入口'}}</p>
                            </span>
                    <span  class="boxGrid" v-if="item.eltm7.data.length==0" v-for="items in [1,2,3,4,5,6,7,8,9]" v-bind:class="{boxGrid:item.eltmType==7,boxGridBorder:item.eltm7.border}" v-if="item.eltm7.data.length>0" v-for="items in item.eltm7.data"   :key="items.id" v-bind:style="{width:(100/item.eltm7.column)+'%',paddingTop:(item.eltm7.paddingTop/20)+'rem',paddingBottom:(item.eltm7.paddingBottom/20)+'rem',paddingLeft:(item.eltm7.paddingLeft/20)+'rem',paddingRight:(item.eltm7.paddingRight/20)+'rem',backgroundColor:item.bgColor}">
                                <div class="boxGridIcon">
                                    <img src="shop_admin/static/src/common/images/diy/img/90x90.png" />
                                </div>
                                <p class="boxGridLabel">功能入口</p>
                            </span>
                </div>
                <div v-if="item.eltmType==9" class="searchBox" v-bind:style="{backgroundColor:item.bgColor,paddingTop:(item.eltm9.paddingTop/20)+'rem',
                                                            paddingBottom:(item.eltm9.paddingBottom/20)+'rem',
                                                            paddingLeft:(item.eltm9.paddingLeft/20)+'rem',
                                                            paddingRight:(item.eltm9.paddingRight/20)+'rem'}">
                    <div class="contentBox">
                        <i class="iconfont icon-sousuo"></i>{{item.eltm9.tipText}}
                    </div>
                </div>
                <div class="videoBox" v-if="item.eltmType==12" >
                    <video :src="item.eltm12.src" :controls="item.eltm12.controls" :autoplay="item.eltm12.autoplay" :loop="item.eltm12.loop" v-bind:style="{backgroundColor:item.bgColor,paddingTop:(item.eltm12.paddingTop/20)+'rem',
                                                                paddingBottom:(item.eltm12.paddingBottom/20)+'rem',
                                                                paddingLeft:(item.eltm12.paddingLeft/20)+'rem',
                                                                paddingRight:(item.eltm12.paddingRight/20)+'rem',width:(item.eltm12.width/20)+'rem',height:(item.eltm12.height/20)+'rem'}">
                        您的浏览器不支持 video 标签。
                    </video>
                </div>
                <div class="formBox" v-if="item.eltmType==13" v-bind:style="{backgroundColor:item.bgColor}">
                    <div v-if="item.eltm13.data.length>0">
                        <div v-for="items in item.eltm13.data"   :key="items.id">
                            <div class="fromInput" v-if="items.type==1">
                                <label v-bind:style="{color:item.eltm13.labelColor}">{{items.labelText}}</label>
                                <input type="text" name="name" value="" :placeholder="items.placeholderText" :style="{borderColor:items.borderColor,color:item.eltm13.textColor}"/>
                            </div>
                            <div class="fromInput" v-if="items.type==2">
                                <label v-bind:style="{color:item.eltm13.labelColor}" >{{items.labelText}}</label>
                                <input type="date" name="name" value="" :placeholder="items.placeholderText" :style="{borderColor:items.borderColor,color:item.eltm13.textColor}"/>
                            </div>
                            <div class="fromInput" v-if="items.type==3">
                                <label v-bind:style="{color:item.eltm13.labelColor}" >{{items.labelText}}</label>
                                <textarea :placeholder="items.placeholderText" :style="{borderColor: items.borderColor,color:item.eltm13.textColor}">

                                        </textarea>
                            </div>
                            <div class="fromInput" v-if="items.type==4">
                                <label v-bind:style="{color:item.eltm13.labelColor}">{{items.labelText}}</label>
                                <div class="fromCK_item" v-for="info in items.data">
                                    <input type="radio" id="Radio56"  name="name" checked="checked" value=""/><i class="iconfont icon-danxuan1"></i><i class="iconfont icon-icon-text-fi-radio" :style="{color:items.selColor}"></i><span v-bind:style="{color:item.eltm13.textColor}">{{info.text}}</span>
                                    <label for="d"></label>
                                </div>
                            </div>
                            <div class="fromCK" v-if="items.type==5">
                                <label v-bind:style="{color:item.eltm13.labelColor}">{{items.labelText}}</label>
                                <div class="fromCK_item" v-for="info in items.data">
                                    <input type="checkbox" id="Checkbox1" checked="checked" name="name" value=""/><i class="iconfont icon-xuanze"></i><i class="iconfont icon-xuanze1" :style="{color:items.selColor}"></i><span v-bind:style="{color:item.eltm13.textColor}">{{info.text}}</span>
                                    <label for="Radio53"></label>
                                </div>
                            </div>
                        </div>
                        <div class="formSubmit">
                            <a class="formButtom" v-bind:style="{backgroundColor:item.eltm13.btnColor,color:item.eltm13.fontColor}">{{item.eltm13.btnText}}</a>
                        </div>
                    </div>
                    <div v-if="item.eltm13.data.length==0">
                        <div class="fromInput">
                            <label v-bind:style="{color:item.eltm13.labelColor}">联系电话</label>
                            <input type="text" name="name" value="" placeholder="请输入联系电话" :style="{color:item.eltm13.textColor}"/>
                        </div>
                        <div class="fromInput">
                            <label v-bind:style="{color:item.eltm13.labelColor}">选择时间</label>
                            <input type="date" name="name" value="" placeholder="请选择时间" :style="{color:item.eltm13.textColor}"/>
                        </div>
                        <div class="fromInput">
                            <label v-bind:style="{color:item.eltm13.labelColor}">输入描述</label>
                            <textarea placeholder="请输入描述" :style="{color:item.eltm13.textColor}">

                                    </textarea>
                        </div>
                        <div class="fromCK">
                            <label v-bind:style="{color:item.eltm13.labelColor}">单项选择</label>
                            <div class="fromCK_item">
                                <input type="radio" id="d" name="name" checked="checked" value=""/><i class="iconfont icon-danxuan1"></i><i class="iconfont icon-icon-text-fi-radio"></i><span v-bind:style="{color:item.eltm13.textColor}">选项一</span>
                                <label for="d"></label>
                            </div>
                            <div class="fromCK_item">
                                <input type="radio" id="a" name="name" value=""/><i class="iconfont icon-danxuan1"></i><i class="iconfont icon-icon-text-fi-radio"></i><span v-bind:style="{color:item.eltm13.textColor}">选项二</span>
                                <label for="a"></label>
                            </div>
                        </div>
                        <div class="fromCK">
                            <label v-bind:style="{color:item.eltm13.labelColor}">多项选择</label>
                            <div class="fromCK_item">
                                <input type="checkbox" id="Radio53" checked="checked" name="name" value=""/><i class="iconfont icon-xuanze"></i><i class="iconfont icon-xuanze1"></i><span v-bind:style="{color:item.eltm13.textColor}">选项一</span>
                                <label for="Radio53"></label>
                            </div>
                            <div class="fromCK_item">
                                <input type="checkbox" id="Radio54" name="name" value=""/><i class="iconfont icon-xuanze"></i><i class="iconfont icon-xuanze1"></i><span v-bind:style="{color:item.eltm13.textColor}">选项二</span>
                                <label for="Radio54"></label>
                            </div>
                        </div>
                        <div class="formSubmit">
                            <a class="formButtom" v-bind:style="{backgroundColor:item.eltm13.btnColor,color:item.eltm13.fontColor}">{{item.eltm13.btnText}}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-for="item in info" v-if="item.eltmType==8">
            <div  class="mTel" v-bind:style="{backgroundColor:item.bgColor}">
                <a :href="'tel:' + item.eltm8.tel"><i class="iconfont icon-dianhua--copy" v-bind:style="{color:item.eltm8.fontColor}"></i></a>
            </div>
        </div>
        <div v-for="item in info" v-if="item.eltmType==11">
            <div  class="mCS" v-bind:style="{backgroundColor:item.bgColor}">
                <i class="iconfont icon-kefu1" v-bind:style="{color:item.eltm11.fontColor}"></i>

            </div>
        </div>
    </div>
</div>
<form method="post" action="<?= url('Page_Base', 'saveTpl') ?>" id="dir_form">
    
    <?php
    $page_row = $data;
    ?>
    <input type="hidden" name="app_id" id="app_id" value="<?= $data['app_id'] ?>"/>
    <input type="hidden" name="page_id" id="page_id" value="<?= $page_row['Id'] ?>"/>
    <input type="hidden" name="store_id" id="store_id" value="0"/>
    <input type="hidden" name="page_code" id="page_code" value='<?= $page_row['PageCode'] ?>'/>

    <input type="hidden" name="page_nav" id="page_nav" value='<?= $page_row['PageNav'] ?>'/>

    <input type="hidden" name="page_config" id="page_config" value='<?= $page_row['PageConfig'] ?>'/>


    <input type="hidden" name="IsPersonalCenter" id="IsPersonalCenter" value="False"/>
    <input type="hidden" name="app_member_center" id="app_member_center"
           value='{"Id":6934,"StoreId":0,"PageCode":"{\"type\":1,\"list\":[{\"id\":1,\"name\":\"我的拼团\",\"isShow\":true,\"color\":\"#DB384C\",\"icon\":\"icon-gouwu\",\"FeatureKey\":\"FightGrp\"},{\"id\":2,\"name\":\"我的金库\",\"isShow\":true,\"color\":\"#44afa4\",\"icon\":\"icon-xiaojinku\",\"FeatureKey\":\"MemCashAcct\"},{\"id\":3,\"name\":\"我的预约\",\"isShow\":true,\"color\":\"#44afa4\",\"icon\":\"icon-shijian\",\"FeatureKey\":\"\"},{\"id\":4,\"name\":\"我的砍价\",\"isShow\":true,\"color\":\"#ffc333\",\"icon\":\"icon-kanjia\",\"FeatureKey\":\"CutPrice\"},{\"id\":5,\"name\":\"优惠券\",\"isShow\":true,\"color\":\"#56ABE4\",\"icon\":\"icon-youhuiquan\",\"FeatureKey\":\"Coupon\"},{\"id\":6,\"name\":\"会员俱乐部\",\"isShow\":false,\"color\":\"#ffc333\",\"icon\":\"icon-zuanshi\",\"FeatureKey\":\"MemGrade\"},{\"id\":7,\"name\":\"商品收藏\",\"isShow\":true,\"color\":\"#56ABE4\",\"icon\":\"icon-liwu\",\"FeatureKey\":\"FavProd\"},{\"id\":8,\"name\":\"收货地址\",\"isShow\":true,\"color\":\"#1BC2A6\",\"icon\":\"icon-shouhuodizhi\",\"FeatureKey\":\"\"},{\"id\":9,\"name\":\"关于商家\",\"isShow\":false,\"color\":\"#DB384C\",\"icon\":\"icon-store\",\"FeatureKey\":\"AbtVendor\"},{\"id\":10,\"name\":\"用户反馈\",\"isShow\":true,\"color\":\"#DB384C\",\"icon\":\"icon-yonghufankui\",\"FeatureKey\":\"\"}]}","IsRelease":true,"TemplateWarehouseId":8,"PageNav":"","PageConfig":"","PageTitle":"个人中心","IsHome":false,"ShareTitle":"","ShareImg":"","PageQRCode":null,"IsPersonalCenter":false}'/>
    <input type="hidden" name="app_feature_keyset" id="app_feature_keyset"
           value='["AbtVendor","ShopTmpl","DiyUI","DiyLnkPage","ProdCat","ProdDetail","ProdVideo","FavProd","ProdCmt","CustServ","CallDirect","ShoppingCart","MulPhyStore","ServResv","SelfTake","PayOnline","Membership","ProdMgr","ProdQrCode","OrderMgr","RecptPnt","OrderDetail","ShipMgr","CityDist","MemCent","MemCentGrid","QrCodeMeal","TakeAway","Newsletter","VideoCnt","TmplMsg","ProdProm","FlashSale","MemDist","PhyStoreDist","FansRank","Coupon","FightGrp","CutPrice","LuckDraw","GoldenEgg","QuickPay","AdvEvent","DynForm","ECashCard","MemGrade","MemGradeDisct","MemPoint","MemTag","MemCashAcct","MemRpt","ProdRpt","OrderRpt","SrcDelgAuth","FreeUpd"]'/>

</form>
</body>
</html>
