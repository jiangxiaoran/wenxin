<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<!-- #ifndef MP-WEIXIN -->
		<view class='headerBox' :style="{ opacity: 1-opaStatus}">
			<view class="left" @click="goback()"><uni-icons type="back" color="#fff" size="24"/></view>
			<view class="right" v-if="!is_mp&&!addShop">
				<view class="more" @click="$refs.topPopup.open()"><uni-icons type="more-filled" color="#fff" size="24"/></view>
				<view class="share" @click="openShare"><image src="/static/icon/share3.png"/></view>
			</view>
		</view>
		<view class='headerBox headerBox_after' :style="{opacity:opaStatus}">
			<view class="left" @click="goback()"><uni-icons type="back" size="24"/></view>
			<view class="center">商品详情</view>
			<view class="right" v-if="!is_mp&&!addShop">
				<view class="more" @click="$refs.topPopup.open()"><uni-icons type="more-filled" size="24"/></view>
				<view class="share" @click="openShare"><image src="/static/icon/share.png"/></view>
			</view>
		</view>
		<!-- #endif -->
		<view class="lunboBox" v-if="goodInfo.goods_source_id == 0">
			<video  :src="goodInfo.product_video" :poster="goodInfo.product_video_cover" v-if="isPlay" ref="video"  object-fit="cover"  @ended="isPlay=false"  @pause="isPlay=false" :autoplay="true"/>
			<swiper circular @change="swiperChange" v-if="!isPlay">
				<swiper-item v-for="(item ,index) in lunboList" :key="index" class="swiperOut">
					<view class="swiperIn" :style="{backgroundImage:'url('+toImgSize(item,400)+')'}" @click="previewImage(index)">
						<image src="/static/icon/play.png" class="playButton" v-if="index==0&goodInfo.product_video!==''" @click="playVideo()">
					</view>
				</swiper-item>
			</swiper>
			<view v-if="!isPlay" class="numDiv">{{current+1}}/{{lunboList.length}}</view>
		</view>
		
		<view class="lunboBox" v-else>
			<video  :src="goodInfo.product_video" :poster="goodInfo.product_video_cover" v-if="isPlay" ref="video"  object-fit="cover"  @ended="isPlay=false"  @pause="isPlay=false" :autoplay="true"/>
			<swiper circular @change="swiperChange" v-if="!isPlay">
				<swiper-item v-for="(item ,index) in lunboList" :key="index" class="swiperOut">
					<view class="swiperIn" :style="{backgroundImage:'url('+item+')'}" @click="previewImage(index)">
						<image src="/static/icon/play.png" class="playButton" v-if="index==0&goodInfo.product_video!==''" @click="playVideo()">
					</view>
				</swiper-item>
			</swiper>
			<view v-if="!isPlay" class="numDiv">{{current+1}}/{{lunboList.length}}</view>
		</view>

		<!--1101加价购1102满赠1103折扣1107满减1109积分兑换1122秒杀1123拼团1124砍价1142预售-->
		<view class="activityBox" :class="activity_type==1142?'activityBox5':activity_type==1109?'activityBox4':activity_type==1103?'activityBox3':activity_type==1122?'activityBox2':'activityBox'" v-if="activity_type>0">
			<view class="inBox">
				<view class="leftBox" v-if="activity_type!=1142">
					<view class="text text2" v-if="activity_type==1101||activity_type==1102||activity_type==1107">
						{{activity_type==1101?'加价购':activity_type==1102?'满赠':'满减'}}
					</view>
					<view class="text" v-else>{{activity_type==1103?'限时折扣':activity_type==1109?'积分兑换':activity_type==1122?'限时秒杀':activity_type==1123?'拼团活动':'砍价活动'}}</view>
					<view class="priceBox">
						<view class="salePrice"><text>¥</text>{{group_sale_price||0}}</view>
						<view class="marketPrice"><view class="left"><text>¥</text>{{goodInfo.item_unit_price}}</view><view class="right" v-if="activity_item_row.success_num>0">{{activity_item_row.success_num}}件已售</view></view>
					</view>
				</view>
				<view class="leftBox" :style="{backgroundImage:'url(' + bgImg + ')'}" v-if="activity_type==1142">
					<view class="text">{{preWord}}</view>
					<view class="priceBox">
						<view class="salePrice"><text>预售价：¥</text>{{group_sale_price||0}}</view>
						<view class="marketPrice"><view class="left"><text>¥</text>{{activity_type==1142?goodInfo.product_market_price:goodInfo.item_sale_price}}</view><view class="right" v-if="activity_item_row.success_num>0">{{activity_item_row.success_num}}件已售</view></view>
					</view>
				</view>
				<view class="rightBox">
					<view>{{activity_time}}:</view>
					<uni-countdown @timeup="timeup" color="#FFFFFF" background-color="#FF5B3D" :day="day" :hour="hour" :minute="minute" :second="second" :show-day="day>0?true:false" splitor-color="#FF5B3D" v-if="activity_type==1103"/>
					<uni-countdown @timeup="timeup" color="#FFFFFF" background-color="#FFC300" :day="day" :hour="hour" :minute="minute" :second="second" :show-day="day>0?true:false" splitor-color="#FFC300" v-if="activity_type==1109"/>
					<uni-countdown @timeup="timeup" color="#FFFFFF" background-color="#C544D7" :day="day" :hour="hour" :minute="minute" :second="second" :show-day="day>0?true:false" splitor-color="#C544D7" v-if="activity_type==1122||activity_type==1142"/>
					<uni-countdown @timeup="timeup" color="#FFFFFF" background-color="#2EA353" :day="day" :hour="hour" :minute="minute" :second="second" :show-day="day>0?true:false" splitor-color="#2EA353" v-if="activity_type==1101||activity_type==1102||activity_type==1107||activity_type==1123||activity_type==1124"/>
				</view>
			</view>
		</view>
		<!-- 商品价格 -->
		<view class="goodsInfo">
			<view class="depositBox" v-if="activity_type==1142">定金：<view>¥{{activity_item_row.activity_deposit_price}}</view><view v-if="activity_item_row.activity_rule.expandType==1"><text></text>可抵¥{{activity_item_row.activity_expand_price}}</view></view>
			<view class="nameBox">
				<view class="name"><text v-if="goodInfo.kind_id==1202">虚拟</text>{{goodInfo.product_name}}</view>
				<view class="rightImg" v-if="activity_type>0">
					<image src="/static/icon/heart2.png" @click="collect" v-if="!is_favorite" class="nolike"/>
					<image src="/static/icon/heart.png"  @click="collect" v-if="is_favorite" class="like"/>
				</view>
			</view>
			<view class="ad" v-if="goodInfo.product_tips!==''">{{goodInfo.product_tips}}</view>
			<view class='priceBlock' v-if="show&activity_type==0">
				<view class="left">
					¥<text class="salePrice">{{goodInfo.item_sale_price}}</text>
					<text  class="salePrice" v-if="goodInfo.item_unit_points>0"> + {{goodInfo.item_unit_points}}积分</text>
					<text class="marketPrice" v-if="goodInfo.item_market_price"><text>¥</text>{{goodInfo.item_market_price}}</text>
				</view>
				<view class="right" v-if="!is_mp&&!addShop">
					<image src="/static/icon/heart2.png" @click="collect" v-if="!is_favorite" class="nolike"/>
					<image src="/static/icon/heart.png"  @click="collect" v-if="is_favorite" class="like"/>
				</view>
			</view>
			<view class="tagBox">
				<view v-for="(item,index) in goodInfo.product_tags" :key="index" v-if="item!==''">{{item}}</view>
			</view>
			<view class='sales'>
				<!-- <text>销量{{productInfo.product_sale_num||0}}笔</text> -->
				<view v-if="activity_type==1109" class="bargain bargain2" @click="navTo('/point/goodDetail?activity_item_id='+activity_item_row.activity_item_id)">积分兑换<uni-icons type="forward" color="#fff" size="12"/></view>
				<view v-if="activity_type==1124" class="bargain" @click="navTo('/bargain/index?id=1&status=1')">去砍价<uni-icons type="forward" color="#fff" size="12"/></view>
			</view>
			<view class="activeInfo" v-if="activity_type==1101||activity_type==1102||activity_type==1107">
				<view class="first">
					<view v-if="activity_type!==1107">
						<text class="tag">{{activity_type==1101?'加价购':'满赠'}}</text>
						<text v-if="activity_item_row.activity_rule.rule[0]">加入购物车后，可选择{{activity_type==1101?'加价购':'满赠'}}商品。单笔订单满{{activity_item_row.activity_rule.rule[0].total}}元，{{activity_type==1101?'可加价购':'选择如下'}}{{activity_item_row.activity_rule.rule[0].max_num}}件商品</text>
					</view>
					<view v-for="(item2,index2) in activity_item_row.activity_rule.rule" :key="index2" v-if="activity_type==1107">
						<text class="tag" :class="{tag2:index2>0}">满减</text>单笔订单满{{item2.total}}元，立减{{item2.max_num}}元
					</view>
				</view>
				<view class="second" v-if="activity_type==1101||activity_type==1102">
					<image :src="toImgSize(item.product_image)" v-for="(item,index) in activity_item_row.activity_rule.item_rows" :key="index"/>
				</view>
			</view>
			<view class="vipBox" @click="$refs.vipPopup.open()" v-if="plusTip">
				<view class="left">开通PLUS会员，预估省<text>{{goodInfo.plus_save_price}}元</text></view>
				<view class="right">查看详情 <uni-icons type="forward" size='12' color="#B47B09"/></view>
			</view>
		</view>
		<!-- 已选规格 -->
		<view class="specSelectBox" @click="openSpecPop()" v-if="activity_type!=1142&!addShop">
			<view class="left">已选</view>
			<view class="center">
				<view v-if="goodInfo.item_name==''">默认规格</view>
				<view v-for="(item,index) in goodInfo.item_name" :key="index" v-if="goodInfo.item_name!==''">{{item}}<text v-if="index!==goodInfo.item_name.length-1">/</text></view>
			</view>
			<uni-icons type="more-filled" size="16" color="#999"/>
		</view>
		<!-- 服务 -->
		<view class="serviceBox" v-if="contractlist.length>0">
			<view class="title"><text>服务</text><view>由{{store_info.store_name}}店铺销售和发货，并享受售后服务</view></view>
			<view class="subBox">
				<view v-for="(item,index) in contractlist" :key="index"><image :src="item.contract_type_icon" mode="aspectFit"/>{{item.contract_type_name}}</view>
			</view>
		</view>
		<!-- 拼团 -->
		<view class='togetherBox' v-if="activity_type==1123">
			<view class="header" v-if="group_rows.length>0">
				<view class="left">{{group_rows.length}}人正在拼团</view>
				<view class="right" @click="$refs.togetherPopup.open()">查看全部
					<uni-icons type="arrowright" size="12" color="#CDCDCD" class="arrowright"/>
				</view>
			</view>
			<scroll-view scroll-y class="togetherList">
				<view class="content" v-for="(item,index) in group_rows" :key="index">
					<view class="left">
						<image :src="item.user_avatar" mode="aspectFill"/>
						<view>{{item.user_name}}</view>
					</view>
					<view class="right">
						<view class="number">
							<view>还差<text>{{item.gb_quantity-item.gb_amount_quantity}}人</text>成团</view>
							<view class="time">剩余{{item.restTime}}</view>
						</view>
						<view class="button" @click="jump('/together/being?gb_id='+item.gb_id)">去拼单</view>
					</view>
				</view>
			</scroll-view>
			<view class="bottom">
				<text>拼团玩法</text>
				<text>开团/参团 </text>
				<uni-icons type="arrowright" size="12" color="#CDCDCD" class="arrowright" />
				<text>邀请好友</text>
				<uni-icons type="arrowright" size="12" color="#CDCDCD" class="arrowright" />
				<text> 满员发货不满退款</text>
			</view>
		</view>
		<!-- 收货地址 -->
		<view class="centerBox" v-if="!is_mp&&!addShop">
			<view v-if="location!==''">
				<text>送至</text>
				<image src="/static/icon/location2.png" />
				<text>{{location}}</text>
			</view>
			<view v-if="location==''" @click="navTo('/address/addressEdit?type=3&product_id='+goodInfo.product_id)">
				<text>送至</text>
				<image src="/static/icon/location2.png"/>
				<text>去添加收货地址</text>
				<uni-icons type="arrowright" size="12" color="#CDCDCD" class="arrowright" />
			</view>
		</view>
		<!-- 门店 -->
		<view class="shopBlock" v-if="shopList.length>0">
			<view class="title"><image src="/static/icon/store.png" mode="aspectFit"/>门店信息（各个门店价格可能会不一样）</view>
			<view class="middle">
				<view class="shopInfo" @click="load()">
					<view class="name">{{activeShopList.chain_name}}</view>
					<view class="sub">门店价格<text>¥{{activeShopList.chain_item_unit_price}}</text></view>
					<view class="sub">门店地址<text>{{activeShopList.chain_address}}</text></view>
					<view class="sub">门店电话<text>{{activeShopList.chain_telephone}}</text></view>
				</view>
				<view class="car" @click="navTo('/order/orderConfirm?ifcart=0&cart_id='+goodInfo.item_id+'|1'+'&chain_id='+activeShopList.chain_id)">
					<image src="/static/icon/store.png" mode="widthFix"/>
					<text>门店下单</text>
				</view>
			</view>
			<view class="look" @click="jump('/goods/shopAddress?item_id='+goodInfo.item_id+'&store_id='+store_info.store_id)">查看所有门店<uni-icons type="arrowright" size="12" color="#CDCDCD"/></view>
		</view>
		<!-- 评价 -->
		<view class='evaluate' @click="jump('/goods/evaluate?item_id='+goodInfo.item_id)">
			<view class='header'>
				<view class="left"><text>评价</text><text class='number'>{{productInfo.product_evaluation_num?productInfo.product_evaluation_num:0}}人评价</text></view>
				<view class="right">
					好评度{{productInfo.evaluation_percent==null?100:(productInfo.evaluation_percent==0?0:productInfo.evaluation_percent)}}%
					<uni-icons type="arrowright" size="12" color="#CDCDCD" class="arrowright" />
				</view>
			</view>
			<view class="commentBox" v-for="(item,index) in comment" :key="index">
				<view class="middle" v-if="comment!==''">
					<image :src="item.user_avatar" mode="aspectFill"/>
					<view class="right">
						<view class='name' v-if="item.comment_is_anonymous==1">{{item.user_nickname?item.user_nickname.slice(0,1)+'**':item.user_nickname}}</view>
						<view class='name' v-if="item.comment_is_anonymous==0">{{item.user_nickname}}</view>
						<uni-rate size="10" disabled margin="1" :value="item.comment_scores" max='5' :active-color="mainColor"/>
					</view>
				</view>
				<view class="bottom" v-if="comment!==''">
					<view class='content'>{{item.comment_content}}</view>
					<scroll-view scroll-x class="img" v-if="item.comment_image">
						<view class="scrollBox">
							<view v-for="(item2,index2) in item.comment_image" :key="index2">
								<image :src="toImgSize(item2,200)" mode="aspectFill"/>
							</view>
						</view>
					</scroll-view>
				</view>
			</view>
			<view class='more' v-if="comment.length!==0">查看全部评价</view>
		</view>
		<!-- 店铺 -->
		<view class='shopBox' v-if="!is_mp">
			<view class='shopInfo'>
				<view class='left'>
					<image :src="store_info.store_logo" mode="aspectFill" @click="jump('/store/store?store_id='+store_info.store_id)"/>
					<view class='content'>
						<view class='shopName'>{{store_info.store_name}}</view>
						<view class="number">
							<view class="bg"><uni-rate size="10" disabled margin="0" :value="store_result" max='5' color="#fff" :active-color="mainColor"/></view>
							<text class="text">综合体验</text>
						</view>
					</view>
				</view>
				<view class='right'>
					<view>发货速度 {{store_deliverycredit}}</view>
					<view>描述相符 {{store_desccredit}}</view>
					<view>服务态度 {{store_servicecredit}}</view>
				</view>
			</view>
			<view class='shopButton'>
				<text @click="jump('/store/store?store_id='+store_info.store_id)">进店逛逛</text>
				<text @click="jump('/store/store?current=1&store_id='+store_info.store_id)">全部宝贝</text>
			</view>
		</view>
		<!-- 商品详情 -->
		<view class='detailBox' v-if="goodInfo.product_detail!==''&recommendShow">
			<view class="header"><text></text>详情<text></text></view>
			<view v-html="goodInfo.product_detail" class="goodsDetail"></view>
		</view>
		<!-- 底部栏 -->
		<view class="bottomContainer">
			<view class="left" v-if="show&&!is_mp&&!addShop">
				<!-- <view class="leftButton" @click="navTo('/user/chat?user_id='+store_info.user_id+'&user_nickname='+store_info.store_name+'&item_id='+goodInfo.item_id)">
					<image src="/static/icon/kefu.png" mode="aspectFit" />
					<view>客服</view>
				</view> -->
				
				<view class="leftButton" @click="$refs.addPopups.open">
					<image src="/static/icon/kefu.png" mode="aspectFit" />
					<view>客服</view>
				</view>
				
				<view class="leftButton" @click="jump('/store/store?store_id='+store_info.store_id)">
					<image src="/static/icon/shop.png" mode="aspectFit" />
					<view>店铺</view>
				</view>
				<view class="leftButton" @click="reLaunch('/goods/car')">
					<image src="/static/icon/car2.png" mode="aspectFit" />
					<view>购物车</view>
					<text v-if="cartNum>0">{{cartNum}}</text>
				</view>
			</view>
			<view class='right' v-if="activity_type!=1123&activity_type!=1142&goodInfo.kind_id==1201&!is_mp&!addShop" @click="$refs.addPopup.open()">
				<view class="addCar">加入购物车</view>
				<view class="toBuy">直接购买</view>
			</view>
			<view class='togetherRight' v-if="activity_type==1123" @click="$refs.addPopup.open()">
				<view class="myBuy">
					<view class="price"><text>¥</text>{{goodInfo.item_sale_price||goodInfo.item_unit_price}}</view>
					<view>单独购买</view>
				</view>
				<view class='otherBuy'>
					<view class="price"><text>¥</text>{{group_sale_price}}</view>
					<view>立即拼单</view>
				</view>
			</view>
			<view class="buyRight text_center" v-if="is_mp" @click="$refs.addPopup.open()">
				<view class="addCar text_center">加入购物车</view>
				<view class="toBuy text_center">直接购买</view>
			</view>
			<view class="shopRight text_center" v-if="addShop" @click="addGoods()">添加到小店</view>
			<view class='presaleRight' v-if="activity_type==1142">
				<view class="myBuy otherBuy">
					<view>预售结束付尾款后</view>
					<view>{{goodInfo.activity_item_row.activity_rule.deliverDay}}天内发货</view>
				</view>
				<view class='otherBuy' v-if="preWord=='定金预售'" @click="$refs.addPopup.open()">
					<view>立即付定金</view>
					<view>定金<text>¥</text>{{activity_item_row.activity_deposit_price}}</view>
				</view>
				<view class='otherBuy' v-if="activity_time=='距付尾款开始'">
					<view>等待付尾款</view>
				</view>
				<view class='otherBuy' v-if="activity_time=='距付尾款结束'" @click="navTo('/order/orderList')">
					<view>立即付尾款</view>
					<view>尾款<text>¥</text>{{activity_item_row.activity_balance_price}}</view>
				</view>
				<view class='otherBuy' v-if="preWord=='预售活动'">
					<view>活动已结束</view>
				</view>
				<view class='otherBuy' v-if="preWord=='即将预售'" @click="toast('预约成功!')">
					<view>立即预约</view>
				</view>
			</view>
			<view class='virtualRight' v-if="goodInfo.kind_id==1202&activity_type!==1123&goodInfo.product_state_id==1001" @click="$refs.addPopup.open()">
				<view>立即购买</view>
			</view>
			<view class='virtualRight' v-if="goodInfo.kind_id==1202&activity_type!==1123&goodInfo.product_state_id!==1001">
				<view class="gray">商品已下架</view>
			</view>
		</view>
		<!-- 分享弹窗 -->
		<uni-popup ref="sharePopup" type="bottom">
			<view class="sharePopup">
				<view class='title'>分享到</view>
				<view class='content'>
					<view @click="share(1)">
						<image src="/static/icon/wx.png" />
						<text>微信好友</text>
					</view>
					<view @click="share(2)">
						<image src="/static/icon/friends.png" />
						<text>朋友圈</text>
					</view>
					<view @click="openPoster">
						<image src="/static/icon/poster.png" />
						<text>海报</text>
					</view>
				</view>
				<view class='cancel' @click="closeShare">取消</view>
			</view>
		</uni-popup>
		<!-- PLUS会员弹窗 -->
		<uni-popup ref="vipPopup" type="bottom">
			<view class="vipPopup">
				<view class="title text_center">
					PLUS会员 享更多优惠
					<image src="/static/icon/close2.png" @click="$refs.vipPopup.close()"/>
				</view>
				<view class="desc" v-if="goodInfo.plus_pos">
					<view class="left"><text></text>PLUS会员专属优惠</view>
					<view class="right">共可省<text>{{goodInfo.plus_pos}}元</text></view>
				</view>
				<view class="content" v-if="goodInfo.plus_pos">
					<view>PLUS专享券<text>省{{goodInfo.plus_pos}}元</text></view>
					<view>无门槛减{{goodInfo.plus_pos}}全品类券</view>
				</view>
				<view class="bottomButton" @click="navTo('/vip/vip')">
					<view>立即开通</view>
					<view>开通PLUS会员，预估优惠{{goodInfo.plus_save_price}}元</view>
				</view>
			</view>
		</uni-popup>
		<!-- 海报弹窗 -->
		<uni-popup ref="posterPopup" type="bottom">
			<view class="shareBox">
				<view class="top">
					<view class="other" @click="closeShare"></view>
					<view class="sharePicture">
						<image :src="img" class="goodImage" mode="aspectFill"/>
					</view>
					<view class="other" @click="closeShare"></view>
				</view>
				<view class="kong" @click="closeShare"></view>
				<view class="sharePopup">
					<view class='title'>分享当前海报到</view>
					<view class='content'>
						<view @click="share(3)">
							<image src="/static/icon/wx.png" />
							<text>微信好友</text>
						</view>
						<view @click="share(4)">
							<image src="/static/icon/friends.png" />
							<text>微信好友</text>
						</view>
						<view @click="share(5)">
							<image src="/static/icon/download.png" />
							<text>下载</text>
						</view>
					</view>
					<view class='cancel' @click="closeShare">取消</view>
				</view>
			</view>
		</uni-popup>
		<!-- 加入购物车弹窗 -->
		<uni-popup ref="addPopup" type="bottom" v-if="show"> 
			<view class="addPopup">
				<view class="close">
					<image src="/static/icon/close2.png" @click="$refs.addPopup.close()" />
				</view>
				<view class="info">
					<view class="left" v-if="goodInfo.goods_source_id == 0">
						<xzw-imgcache :src="toImgSize(goodInfo.proimg,300)" mode="aspectFill" v-if="goodInfo.proimg!==''" @click="previewImage2(goodInfo.proimgBig)"/>
						<xzw-imgcache :src="toImgSize(goodInfo.product_image,300)" mode="aspectFill" v-if="goodInfo.proimg==''" @click="previewImage2(shareImg)"/>
					</view>
					<view class="left" v-else>
						<xzw-imgcache :src="goodInfo.proimg" mode="aspectFill" v-if="goodInfo.proimg!==''" @click="previewImage2(goodInfo.proimgBig)"/>
						<xzw-imgcache :src="goodInfo.product_image" mode="aspectFill" v-if="goodInfo.proimg==''" @click="previewImage2(shareImg)"/>
					</view>
					<view class="right">
						<view class="price">
							<text>¥</text>
							<text class="moneyNum">{{group_sale_price}}</text>
							<text class="moneyNum" v-if="goodInfo.item_unit_points>0"> + {{goodInfo.item_unit_points}}积分</text>
						</view>
						<view class="number" v-if="numberShow">商品编号：{{goodInfo.item_number}}</view>
					</view>
				</view>
				<scroll-view scroll-y class="scrollBox">
					<view class="specBox">
						<view class="content" v-for="(item,index) in goodInfo.product_spec" :key="index">
							<view class="title">{{item.name}}</view>
							<view class="spec">
								<view :class="goodInfo.item_spec[index].item.id==item2.id?'item active':'item'" v-for="(item2,index2) in item.item" :key="index2" @click="changeSpec(index,item2.id)">{{item2.name}}</view>
							</view>
						</view>
					</view>
					<view class="quantity">
						<view class="title">数量</view>
						<xzw-numberBox :value="carNumber" @change="change" :max='goodInfo.item_quantity' :disabled="goodInfo.item_enable!==1001"/>
					</view>
				</scroll-view>
				<view class="confirmButton normal" v-if="!is_mp&&activity_type!=1142&goodInfo.item_quantity>0&goodInfo.item_enable==1001&goodInfo.product_verify_id==3001&goodInfo.kind_id==1201&activity_type!==1123">
					<view class="left" @click="tap(1)">加入购物车</view>
					<view class="right" @click="tap(2)">直接购买</view>
				</view>
				<view class="confirmButton normal" v-if="goodInfo.item_quantity>0&goodInfo.item_enable==1001&goodInfo.product_verify_id==3001&activity_type==1123">
					<view class="left left2" @click="tap(3)">单独购买<text>¥</text>{{goodInfo.item_sale_price||goodInfo.item_unit_price}}</view>
					<view class="right right2" @click="tap(4)">立即拼单<text>¥</text>{{group_sale_price}}</view>
				</view>
				<view class="confirmButton gray" v-if="goodInfo.item_quantity==0||goodInfo.item_enable!==1001||goodInfo.product_state_id!==1001||goodInfo.product_verify_id!==3001" @click="$refs.addPopup.close()">{{goodInfo.product_state_id==1002?'已下架':'暂时缺货'}}</view>
				<view class="confirmButton gray virtual" v-if="goodInfo.item_quantity>0&goodInfo.item_enable==1001&goodInfo.product_state_id==1001&goodInfo.kind_id==1202&goodInfo.product_verify_id==3001&activity_type!==1123" @click="tap(5)">立即购买</view>
				<view class="confirmButton gray presale" @click="tap(2)" v-if="activity_type==1142">确定</view>
				<view class="confirmButton normal" v-if="is_mp">
					<view class="left" @click="tap(1)">加入购物车</view>
					<view class="right" @click="tap(2)">直接购买</view>
				</view>
			</view>
		</uni-popup>
		<!-- 拼团弹窗 -->
		<uni-popup ref="togetherPopup" type="center">
			<view class="togetherPopup">
				<view class="title">正在拼团</view>
				<scroll-view scroll-y class="content">
					<view class="person" v-for="(item,index) in group_rows" :key="index">
						<view class="left">
							<image :src="item.user_avatar" mode="aspectFill"/>
							<view class="center">
								<view>{{item.user_name.length>5?item.user_name.slice(0,6)+'..':item.user_name}}还差<text>{{item.gb_quantity-item.gb_amount_quantity}}人</text>成团</view>
								<view class="time">剩余{{item.restTime}}</view>
							</view>
						</view>
						<view class="right" @click="jump('/together/being?gb_id='+item.gb_id)">去拼单</view>
					</view>
				</scroll-view>
				<view class="bottom">仅显示10个正在拼团的人</view>
			</view>
			<uni-icons type="close" size="30" color="#fff" class="closeTogether" @click="$refs.togetherPopup.close()" />
		</uni-popup>
		<!-- 更多商品 -->
		<xzw-recommend  ref="recommend" @func="func" v-if="recommendShow&&!is_mp&&!addShop" :category_id="category_id"/>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<xzw-poster v-if="showPoster" :board="base" isRenderImage @success="createPoster($event)" custom-style="position: absolute;left:-999upx;top:-999upx"/>
		<xzw-toTop  :style="{right: scrollTop>600 ? '40upx':'-300upx',opacity: scrollTop>600 ? 1:0}" style="bottom:230upx"/>
		<!-- #endif -->
		<!-- #ifdef MP-WEIXIN -->
		<xzw-toTop   v-if="scrollTop>600"/>
		<!-- #endif -->
		<!-- #ifdef H5 -->
		<uni-popup type="top" ref="shareWxPopup">
			<view class="shareWxPopup" @click="$refs.shareWxPopup.close()">
				<image :src="staticPath+'/static/icon/wx_share.png'"/>
			</view>
		</uni-popup>
		<!-- #endif -->
		
		<!-- ss -->
		<uni-popup ref="addPopups" class="addPopups" type="center"> 
			<!-- 二维码，海报展示 -->
			<view class="codeBox">
				<image :src="getStaticImgPath('/static/icon/qiyekefu.jpg')" :show-menu-by-longpress="true" mode="widthFix"></image>
			</view>
		</uni-popup>
		
	</view>
</template>

<script>
	export default {
		data() {
			return {
				shopList:[],//门店
				activeShopList:{},
				opaStatus: 0, //顶部栏透明度
				data: [], //商品请求参数
				goodInfo: [], //商品详情数组
				productInfo: [], //商品数据数组
				comment: [], //商品评论数组
				store_info: [], //店铺信息
				lunboList: [], //轮播图
				activity_item_row: [],
				group_rows: [], //拼团数组
				activity_type: 0, //1101加价购1102满赠1107满减1109积分兑换1103折扣1122秒杀1123拼团1124砍价
				shareImg: '',
				item_sale_price: '',
				group_sale_price: '',
				is_favorite: false ,//是否收藏商品
				carNumber:1,//购买的数量
				shareUrl:'',
				addressList:[],
				store_deliverycredit:5.0,
				store_desccredit:5.0,
				store_servicecredit:5.0,
				store_result:5,
				location:'',//送至地址
				spec:[],
				scrollTop:0,
				day:0,
				hour:0,
				minute:0,
				second:0,
				current:0,//轮播图下标
				isPlay:false,
				numberShow:false,//商品编号显示
				recShow:false,
				recTotal:1,
				recPage:1,
				showPoster:false,
				img:'',//海报图片
				recommendShow:false,
				qrcodeSrc:'',//二维码路径
				mainColor:'',
				cartNum:0,//购物车数量
				contractlist:[],//店铺服务
				shareTip:'',//活动商品说明
				show:false,
				status:0,//0默认1分享进入
				activity_time:'距活动结束',
				timer: null,
				category_id:'',
				plusTip:false,
				preWord:'',
				bgImg:'',
				is_mp:false,
				addShop:false,
				base: {
					width: '580rpx',
					height: '750rpx',
					background: '#fff',
					views: [{
							type: 'image',
							url: '商品图片',
							mode:'aspectFill',
							css: {
								left: '22rpx',
								top: '20rpx',
								width: '538rpx',
								height: '538rpx'
							}
						},
						{
							type: 'text',
							text: '商品名称',
							css: {
								maxLines: 2,
								width: '342rpx',
								left: '26rpx',
								top: '590rpx',
								fontSize: '28rpx',
								color: '#333',
								lineHeight: '40rpx'
							}
						},
						{
							type: 'text',
							text: '¥价格',
							css: {
								width: '342rpx',
								left: '30rpx',
								top: '678rpx',
								fontSize: '40rpx',
								color: '#2EA353'
							}
						},
						{
							type: 'image',
							url: '',
							css: {
								left: '410rpx',
								top: '575rpx',
								width: '130rpx',
								height: '130rpx'
							}
						},
						{
							type: 'text',
							text: '长按或扫描查看',
							css: {
								left: '400rpx',
								top: '710rpx',
								fontSize: '20rpx',
								color: '#999'
							}
						}
					]
				}
			};
		},
		methods: {
			// #ifdef MP-WEIXIN
			 onShareAppMessage(res) {
				 if(this.$state.hasLogin){
					 var shareUrl='/pages/goods/detail?status=1&item_id='+this.goodInfo.item_id+'&invite='+this.$state.userInfo.user_id
				 }else{
					 var shareUrl='/pages/goods/detail?status=1&item_id='+this.goodInfo.item_id
				 }
				return {
				  title:this.shareTip+this.goodInfo.product_name,
				  path: shareUrl,
				  imageUrl:this.shareImg
				}
			 },
			 onShareTimeline(res) {
				 if(this.$state.hasLogin){
					 var shareUrl='/pages/goods/detail?status=1&item_id='+this.goodInfo.item_id+'&invite='+this.$state.userInfo.user_id
				 }else{
					 var shareUrl='/pages/goods/detail?status=1&item_id='+this.goodInfo.item_id
				 }
				return {
				  title:this.shareTip+this.goodInfo.product_name,
				  path: shareUrl,
				  imageUrl:this.goodInfo.product_image
				}
			 },
			 // #endif
			 addGoods(){
				 this.$post('index.php?ctl=Micro_Store&met=addMicroProduct&typ=json',{
				 	product_id:this.product_id
				 }).then(res => {
				 	if(res.status==200){
				 		this.toast('添加成功!',1500,'success',true)
				 	}else{
						this.toast(res.msg)
					}
				 })
			 },
			 openSpecPop(){
				this.$refs.addPopup.open()
			},
			load(){
				uni.openLocation({
					latitude: this.shopList[0].chain_lat,
					longitude: this.shopList[0].chain_lng,
					name: this.shopList[0].chain_address,
					success: function (e) {
						console.log(e);
					}
				})
			},
			make() {
				if(this.qrcodeSrc==''){
					this.$post('index.php?ctl=Distribution_User&met=invite_s&typ=json',{
						url:this.shareUrl
					}).then(res => {
						if(res.data.invite_info){
							this.qrcodeSrc=res.data.invite_info.qrcode
						}
					})
				}
			},
			func(data){
				this.recTotal=data
			},
			share(e){
				var that=this
				if(e==1||e==3){
					//#ifdef H5
					this.$refs.shareWxPopup.open()
					//#endif
					// #ifdef APP-PLUS
					uni.share({
					    provider: "weixin",
					    scene: "WXSceneSession",
					    type: 0,
					    href: this.shareUrl,
					    title: this.baseName+this.shareTip,
					    summary: this.goodInfo.product_name,
					    imageUrl: this.goodInfo.product_image,
					    success: function (res) {
					        console.log("success:" + JSON.stringify(res));
					    },
					    fail: function (err) {
					        console.log("fail:" + JSON.stringify(err));
					    }
					});
					// #endif
				}else if(e==2||e==4){
					//#ifdef H5
					this.$refs.shareWxPopup.open()
					//#endif
					// #ifdef APP-PLUS
					uni.share({
					    provider: "weixin",
					    scene: "WXSenceTimeline",
					    type: 0,
					    href: this.shareUrl,
						title: this.shareTip+ this.goodInfo.product_name,
					    imageUrl: this.goodInfo.product_image,
					    success: function (res) {
					        console.log("success:" + JSON.stringify(res));
					    },
					    fail: function (err) {
					        console.log("fail:" + JSON.stringify(err));
					    }
					});
					// #endif
				}else{
					//#ifdef H5
					this.toast('长按海报保存到相册')
					//#endif
					// #ifdef APP-PLUS
					uni.saveImageToPhotosAlbum({
					    filePath: this.img,
					    success: function (res) {
							that.closeShare()
							that.toast('保存成功,分享给好友吧')
					    }
					});
					// #endif
				}
			},
			swiperChange(event) {
				this.current = event.detail.current;
			},
			previewImage(index){
				if(index==0&this.goodInfo.product_video!==''){
					return
				}else{
					uni.previewImage({
						urls: this.goodInfo.item_image_row,
						current: this.goodInfo.item_image_row[index],
						indicator:'number'
					})
				}
			},
			previewImage2(e){
				var arr=[]
				arr.push(e)
				uni.previewImage({
					urls: arr,
					current: 0
				})
			},
			playVideo(){
				this.isPlay=true
				// #ifdef H5
				setTimeout(()=>{
					 this.$refs.video.play()
				},50)
				// #endif
			},
			//切换规格
			changeSpec(index,e){
				this.goodInfo.item_spec[index].item.id=e
				var arr=[]
				for(var i in this.goodInfo.item_spec){
					arr.push(this.goodInfo.item_spec[i].item.id)
				}
				for (var i =0;i<arr.length;i++) {
					for (var j = 0; j < arr.length; j++) {
						if (arr[j] > arr[j + 1]) {
							var tmp = arr[j]
							arr[j]=arr[j+1]
							arr[j+1]=tmp
						}
					}
				}
				var id=this.goodInfo.product_uniqid[arr.join('-')][0]
				if(this.item_id!==id){
					this.carNumber=1
					this.item_id=id
					this.data = {
						item_id: this.item_id
					}
					this.getDetail()
				}
			},
			change(e) {
				if (e.value < 1) {
					this.carNumber = 1
				} else if (e.value > e.max) {
					this.carNumber = e.value
				} else {
					this.carNumber = e.value
				}
			},
			tap(e) {
				if(this.$state.hasLogin){
					if(e==1){
						var data={
							item_id: this.item_id,
							quantity:this.carNumber
						}
						if(this.is_mp){
							data.is_mp=1
							data.micro_store_id=uni.getStorageSync('shopId')
						}
						this.$post('index.php?ctl=Cart&met=add&typ=json',data)
						.then(res => {
							if (res.status == 200) {
								if(!this.is_mp){
									this.getCartNum()
								}
								this.toast('添加成功')
							} else {
								this.toast(res.msg)
							}
						})
					}else if(e==2||e==3){
						if(this.goodInfo.product_buy_limit>0&&this.carNumber>this.goodInfo.product_buy_limit){
							this.toast('商品限购'+this.goodInfo.product_buy_limit+'件')
						}else{
							if(this.activity_type>0){
								if(this.activity_type==1102){
									this.jump('/order/orderConfirm?ifcart=0&cart_id='+this.item_id+'|'+this.carNumber)
								}else{
									this.jump('/order/orderConfirm?ifcart=0&cart_id='+this.item_id+'|'+this.carNumber+'&activity_id='+this.goodInfo.activity_item_row.activity_id)
								}
							}else{
								if(this.is_mp){
									this.jump('/order/orderConfirm?is_mp=1&ifcart=0&cart_id='+this.item_id+'|'+this.carNumber)
								}else{
									this.jump('/order/orderConfirm?ifcart=0&cart_id='+this.item_id+'|'+this.carNumber)
								}
							}
						}
					}else if(e==4){
						if(this.activity_item_row.id){
							if(this.activity_item_row.activity_rule.group_buy_limit>0&this.carNumber>this.activity_item_row.activity_rule.group_buy_limit){
								uni.showToast({
									title: '活动限购'+this.activity_item_row.activity_rule.group_buy_limit+'件',
									image:'/static/icon/close.png',
									duration: 2000
								})
							}else{
								this.jump('/order/orderConfirm?ifcart=0&cart_id='+this.item_id+'|'+this.carNumber+'&activity_id='+this.goodInfo.activity_item_row.activity_id+'&gb_id=0&buytype=group')
							}
						}else{
							this.jump('/order/orderConfirm?ifcart=0&cart_id='+this.item_id+'|'+this.carNumber)
						}
					}else{
						this.jump('/order/orderConfirm?ifcart=0&cart_id='+this.item_id+'|'+this.carNumber)
					}
				}else{
					this.jump('/index/login?type=1')
				}
				this.$refs.addPopup.close()
			},
			timeup(){
				this.getDetail()
			},
			getPlusInfo(){
				if(!this.getPlus){
					this.$get('index.php?ctl=Plus_Card&met=plusUserCardList&typ=json')
					.then(res => {
						if(res.data.status==2){
							this.plusTip=true
						}
						this.getPlus=true
					})
				}
			},
			getDetail(e) {
				if(this.is_mp){
					this.data.is_mp=1
				}
				this.$get('index.php?ctl=Product&met=item&typ=json', this.data)
					.then(res => {	
						if(res.status==250){
							this.toast(res.msg)
							setTimeout(()=>{
								this.goback()
							},500)
						}else{
							this.show=true
							if(this.$state.hasLogin&&e==1&&!this.is_mp&&!this.addShop){
								this.getAddress()
							}
							if(!this.is_mp&&!this.addShop){
								if(res.data.item_row.activity_type_id>0){
									this.activity_type = res.data.item_row.activity_type_id
								}else{
									this.activity_type=0
								}
							}else{
								this.activity_type=0
							}
							this.goodInfo = res.data.item_row
							this.product_id=this.goodInfo.product_id
							this.category_id=res.data.item_row.category_id
							this.is_favorite = res.data.is_favorite == 1 ? true : false
							this.productInfo = res.data.product_analytics
							this.store_info = res.data.store_info
							this.store_deliverycredit=Number(res.data.store_info.store_credit.store_deliverycredit.credit).toFixed(1)
							this.store_desccredit=Number(res.data.store_info.store_credit.store_desccredit.credit).toFixed(1)
							this.store_servicecredit=Number(res.data.store_info.store_credit.store_servicecredit.credit).toFixed(1)
							this.store_result=(Number(this.store_deliverycredit)+Number(this.store_desccredit)+Number(this.store_servicecredit))/3
							this.shareImg = this.goodInfo.product_image
							this.store_info.store_logo=this.toImgSize(this.store_info.store_logo)
							if(this.goodInfo.goods_source_id == 0){
								this.goodInfo.product_image=this.toImgSize(this.goodInfo.product_image,200)
							}
							
							if(this.goodInfo.proimg!==''){
								this.goodInfo.proimgBig=this.goodInfo.proimg
								if(this.goodInfo.goods_source_id == 0){
									this.goodInfo.proimg=this.toImgSize(this.goodInfo.proimg,200)
								}
							}
							this.lunboList = res.data.item_row.item_image_row

							if(this.goodInfo.plus_save_price){
								if(this.$state.hasLogin){
									this.getPlusInfo()
								}else{
									this.plusTip=true
								}
							}
							this.item_id = this.goodInfo.item_id
							if(this.goodInfo.contractlist.length!==''&this.contractlist==''){
								for(var i in this.goodInfo.contractlist){
									this.contractlist.push(this.goodInfo.contractlist[i])
								}
							}
							var product_detail=this.goodInfo.product_detail
							product_detail.replace(/<img [^>]*src=['"]([^'"]+)[^>]*>/gi, function (match, capture) {
								 if(capture.indexOf('http')==-1){
									 product_detail=product_detail.replace(match,"<img  style='width:100%;height:auto;display:block' src='https:"+capture+"'/>")
								 }else{
									 product_detail=product_detail.replace(match,"<img  style='width:100%;height:auto;display:block' src='"+capture+"'/>")
								 }	
							});
							this.goodInfo.product_detail=product_detail
							if(res.data.item_row.product_video_cover!==''){
								this.lunboList.unshift(res.data.item_row.product_video_cover)
							}
							if(this.goodInfo.item_number!==''){
								if(this.goodInfo.item_number.toString().length<20){
									this.numberShow=true
								}
							}
							this.item_sale_price=Number(this.goodInfo.item_sale_price).toFixed(2)
							this.activity_item_row = this.goodInfo.activity_item_row
							this.group_rows=[]
							if (this.activity_type == 1123) {
								clearInterval(this.timer);
								this.group_sale_price = this.activity_item_row.activity_item_price
								var ac=this.computeTime(new Date(),this.activity_item_row.activity_endtime,1)
								this.day=ac.d
								this.hour=ac.h2
								this.minute=ac.m2
								this.second=ac.s2
								this.timer=setInterval(() => {
									var group_rows = this.goodInfo.activity_item_row.group_rows
									for (var i in group_rows) {
										if(new Date(group_rows[i].gb_endtime.replace(/-/g,'/')).getTime()-new Date(this.goodInfo.activity_item_row.activity_endtime.replace(/-/g,'/')).getTime()<0){
											var res=this.computeTime(new Date(),group_rows[i].gb_endtime,1)
										}else{
											var res=this.computeTime(new Date(),this.goodInfo.activity_item_row.activity_endtime,1)
										}
										group_rows[i].restTime =res.h + ':' + res.m + ':' +res.s
										group_rows.splice(0, 0);
										this.group_rows = group_rows
										this.group_rows.splice(0,0)
									}
								}, 1000)
								this.show=true
							}else if(this.activity_type == 1103||this.activity_type == 1122){
								this.group_sale_price=this.activity_item_row.activity_item_price
								if(this.goodInfo.activity_pretime_start>0){
									var ac=this.computeTime(0,this.goodInfo.activity_pretime_start*1000,2)
									this.activity_time='距活动开始'
								}else{
									var ac=this.computeTime(new Date(),this.activity_item_row.activity_endtime,1)
									this.activity_time='距活动结束'
								}
								this.day=ac.d
								this.hour=ac.h2
								this.minute=ac.m2
								this.second=ac.s2
							}else if(this.activity_type == 1101||this.activity_type == 1102||this.activity_type == 1107||this.activity_type == 1109||this.activity_type == 1124){
								this.group_sale_price = this.goodInfo.item_sale_price
								var ac=this.computeTime(new Date(),this.activity_item_row.activity_endtime,1)
								this.day=ac.d
								this.hour=ac.h2
								this.minute=ac.m2
								this.second=ac.s2
							}else if(this.activity_type == 1142){
								this.group_sale_price = this.goodInfo.item_sale_price
								var now=new Date().getTime()
								var hot_starttime=new Date(this.activity_item_row.activity_rule.balance_starttime.replace(/-/g,'/')).getTime()
								var hot_endtime=new Date(this.activity_item_row.activity_rule.balance_endtime.replace(/-/g,'/')).getTime()
								
								var pre_starttime=new Date(this.activity_item_row.activity_rule.pre_starttime.replace(/-/g,'/')).getTime()
								var pre_endtime=new Date(this.activity_item_row.activity_rule.pre_endtime.replace(/-/g,'/')).getTime()
								
								var balance_starttime=new Date(this.activity_item_row.activity_rule.balance_starttime.replace(/-/g,'/')).getTime()
								var balance_endtime=new Date(this.activity_item_row.activity_rule.balance_endtime.replace(/-/g,'/')).getTime()
								
								if(now<pre_starttime){
									this.preWord='即将预售'
									this.activity_time='距活动开始'
									var time=this.computeTime(new Date().getTime(),pre_starttime,2)
									this.day=time.d
									this.hour=time.h2
									this.minute=time.m2
									this.second=time.s2
								}else if(now>=pre_starttime&&now<pre_endtime){
									this.preWord='定金预售'
									this.activity_time='距付定金结束'
									var time=this.computeTime(new Date().getTime(),pre_endtime,2)
									this.day=time.d
									this.hour=time.h2
									this.minute=time.m2
									this.second=time.s2
								}else if(now>=pre_endtime&&now<balance_starttime){
									this.preWord='尾款预售'
									this.activity_time='距付尾款开始'
									var time=this.computeTime(new Date().getTime(),balance_starttime,2)
									this.day=time.d
									this.hour=time.h2
									this.minute=time.m2
									this.second=time.s2
								}else if(now>=balance_starttime&&now<balance_endtime){
									this.preWord='尾款预售'
									this.activity_time='距付尾款结束'
									var time=this.computeTime(new Date().getTime(),balance_endtime,2)
									this.day=time.d
									this.hour=time.h2
									this.minute=time.m2
									this.second=time.s2
								}else{
									this.preWord='预售活动'
									this.activity_time='活动已结束'
								}
								// else if(now>=balance_starttime&&now<balance_endtime){
								// 	this.preWord='尾款预售'
								// 	this.activity_time='距付尾款结束'
								// 	var time=this.computeTime(new Date().getTime(),balance_endtime,2)
								// 	this.day=time.d
								// 	this.hour=time.h2
								// 	this.minute=time.m2
								// 	this.second=time.s2
								// }else{
								// 	this.preWord='预售活动'
								// 	this.activity_time='活动已结束'
								// }
							}else{
								this.group_sale_price = this.goodInfo.item_sale_price
							}
							if (this.productInfo.product_evaluation_num > 0) {
								this.getComment()
							}
							//分享相关
							if(this.$state.hasLogin){
								this.shareUrl=this.localUrl+'/pages/goods/detail?status=1&item_id='+this.goodInfo.item_id+'&invite='+this.$state.userInfo.user_id
							}else{
								this.shareUrl=this.localUrl+'/pages/goods/detail?status=1&item_id='+this.goodInfo.item_id
							}
							if(!this.is_mp&&!this.addShop){
								this.getShop()
							}
							// #ifndef MP-WEIXIN
							if(!this.is_mp&&!this.addShop){
								this.make()
							}
							// #endif
							if(this.activity_type==1101){
								this.shareTip='(加价购)'
							}else if(this.activity_type==1102){
								this.shareTip='(满赠)'
							}else if(this.activity_type==1103){
								this.shareTip='(限时折扣)'
							}else if(this.activity_type==1107){
								this.shareTip='(满减)'
							}else if(this.activity_type==1122){
								this.shareTip='(限时秒杀)'
							}else if(this.activity_type==1123){
								this.shareTip='(拼团中)'
							}else if(this.activity_type==1124){
								this.shareTip='(砍价中)'
							}else if(this.activity_type==1142){
								this.shareTip='(预售)'
							}else{
								this.shareTip=''
							}
							// #ifdef H5
							var info={
								title:this.baseName+this.shareTip,
								desc:this.goodInfo.product_name,
								link:this.shareUrl,
								imgUrl:this.goodInfo.product_image
							}
							this.wechatShare(info)
							// #endif
						}
					})
			},
			getComment() {
				this.$get('index.php?ctl=Product&met=comment&typ=json', {
					item_id: this.goodInfo.item_id
				}).then(res => {
					this.comment = res.data.items.splice(0,1)
				})
			},
			collect() {
				if(this.$state.hasLogin){
					if (!this.is_favorite) {
						this.$post('index.php?ctl=User_Favorites&met=add&typ=json&action=item', {
							item_id: this.item_id
						}).then(res => {
							if (res.status == 200) {
								this.toast('收藏成功',2000,'success')
								this.getDetail()
							} else {
								this.toast(res.msg)
							}
						})
					} else {
						this.$post('index.php?ctl=User_Favorites&met=remove&typ=json&action=item', {
							item_id: this.item_id
						}).then(res => {
							if (res.status == 200) {
								this.getDetail()
							}
						})
					}
				}else{
					this.jump('/index/login?type=1')
				}
			},
			getAddress() {
				this.$get('index.php?ctl=User_DeliveryAddress&met=lists&typ=json')
				.then(res => {
					if(res.status==200){
						if(res.data.items.length>0){
							this.location=res.data.items[0].district_info
						}
					}
				})
			},
			getCartNum() {
				this.$get('index.php?ctl=User_Account&met=getCartNum&typ=json')
				.then(res => {
					this.cartNum=res.data.cart_count>99?99:res.data.cart_count
				})
			},
			openShare() {
				this.$refs.sharePopup.open()
			},
			openPoster() {
				this.$refs.sharePopup.close()
				if(this.img==''){
					uni.showLoading({
					    title: '海报生成中..',
						mask:true
					});
					this.base.views[0].url=this.shareImg
					this.base.views[1].text=this.goodInfo.product_name
					this.base.views[2].text='¥'+this.group_sale_price
					this.base.views[3].url=this.qrcodeSrc
					this.showPoster=true
				}else{
					// #ifdef APP-PLUS
					this.$refs.posterPopup.open()
					// #endif
					// #ifdef H5
					uni.previewImage({
						urls: [this.img]
					})
					// #endif	
				}
			},
			createPoster(e){
				var that=this
				this.img = e
				uni.hideLoading();
				this.showPoster=false
				// #ifdef APP-PLUS
				this.$refs.posterPopup.open()
				// #endif
				// #ifdef H5
				uni.previewImage({
					urls: [this.img]
				})
				// #endif	
			},
			closeShare() {
				this.$refs.sharePopup.close()
				this.$refs.posterPopup.close()
			},
			getShop(){
				this.$get('index.php?ctl=Chain&met=listChainByItem&typ=json',{
					store_id:this.store_info.store_id,
					item_id:this.item_id
				}).then(res => {
					this.shopList=res.data.items
					this.activeShopList=res.data.items[0]
				})
			}
		},
		onReachBottom() {
			if (this.recPage < this.recTotal&&!this.is_mp&&!this.addShop) {
				this.recPage++
				this.$refs.recommend.getRecommendGoods()
			}
			this.recommendShow=true
			// #ifdef H5
			setTimeout(()=>{
				let scrnW = document.body.clientWidth;
			    let scrnSu = scrnW/750;
				if(document.getElementsByClassName("ssd-module-wrap")[0]!==undefined){
					if(scrnSu<1){
				        let contentImg = document.getElementsByClassName("ssd-module-wrap")[0];
				        contentImg.style.transform = "scale("+scrnSu+")"
				        contentImg.style.transformOrigin = "0 0"
				    }
					let height = document.getElementsByClassName("ssd-module-wrap")[0].clientHeight;
					height = height*scrnSu
					let CententBox = document.getElementsByClassName("goodsDetail")[0]
					CententBox.style.height = height+"px"
				}
			},300)
			// #endif
		},
		onPageScroll(e) {
			this.scrollTop=e.scrollTop
			this.opaStatus = e.scrollTop / 200
		},
		onShow(){
			if(this.$state.hasLogin){
				if(!this.is_mp&&!this.addShop){
					this.getCartNum()
				}
			}
		},
		onLoad(e) {
			this.bgImg=this.staticPath+'/static/shop/presale_bg2.png'
			this.ifParam(e)
			if(e.addShop){
				this.addShop=true
			}
			if(e.is_mp){
				this.is_mp=true
			}
			if(e.status){
				this.status=1
			}
			this.mainColor=this.$mainColor
			if (e.product_id) {
				this.data = {
					product_id: e.product_id
				}
			} else {
				this.data = {
					item_id: e.item_id
				}
			}
			
			if (e.invite && !this.$state.hasLogin) {
				uni.setStorage({
					key: "invite",
					data: e.invite,
					success: () => {
						this.jump('/index/login');
					}
				})
			}else{
				if(e.item_id||e.product_id){
					this.getDetail(1)
				}
			}
			
			
		}
	}
</script>
<style lang="scss">
	.container {
		padding: 0 0 110upx 0;
		.togetherPopup {
			background-color: #FFFFFF;
			width: 586upx;
			border-radius: 20upx;
			padding: 32upx 0 0 0;
			.title {
				font-size: 32upx;
				font-weight: 600;
				text-align: center;
			}
			.content {
				z-index: 100;
				max-height: 540upx;
				box-sizing: border-box;
				padding: 0 28upx 0 22upx;
				.person {
					padding: 20upx 0;
					display: flex;
					justify-content: space-between;
					align-items: center;
					border-bottom: 1px solid #e9e9e9;
					.left {
						display: flex;
						align-items: center;
						image {
							width: 60upx;
							height: 60upx;
							border-radius: 50%;
						}
						.center {
							margin: 0 0 0 12upx;
							font-size: 26upx;
							text{
								color: $redColor;
							}
							.time {
								color: #999999;
								font-size: 20upx;
							}
						}
					}
					.right {
						width: 130upx;
						height: 50upx;
						line-height: 50upx;
						background-color: $mainColor;
						color: #FFFFFF;
						text-align: center;
						border-radius: 25upx;
						font-size: 28upx;
						margin: 0 0 0 24upx;
					}
				}
			}

			.bottom {
				color: #999999;
				font-size: 24upx;
				text-align: center;
				padding: 32upx 0 36upx;
			}
		}

		.closeTogether {
			display: flex;
			justify-content: space-around;
			margin: 40upx 0 0 0;
		}

		.addPopup {
			background-color: #fff;
			border-radius: 20upx 20upx 0 0;
			height: 860upx;
			padding: 36upx 24upx 12upx;
			box-sizing: border-box;
			width: 750upx;
			margin: 0 auto;
			.close {
				text-align: right;
				image {
					height: 30upx;
					width: 30upx;
				}
			}
			.info {
				display: flex;
				margin: -44upx 0 0 0;
				.left{
					width: 206upx;
					height: 206upx;
					margin: 0 36upx 0 0;
					image {
						width: 206upx;
						height: 206upx;
						border-radius: 10upx;
					}
				}
				.right {
					display: flex;
					justify-content: flex-end;
					flex-direction: column;
					width: 400upx;
					.price {
						font-size: 28upx;
						color: $redColor;
						.moneyNum {
							font-size: 48upx;
						}
					}
					.number {
						display: flex;
						align-items: center;
						font-size: 24upx;
						color: #999999;
					}
				}
			}

			.scrollBox {
				height: 430upx;
				margin: 30upx 10upx 0;
				.specBox {
					.content {
						.title {
							font-size: 28upx;
							font-weight: bold;
							margin: 0 0 30upx 0;
						}
						.spec {
							display: flex;
							flex-wrap: wrap;
							.item {
								margin: 0 38upx 20upx 0;
								font-size: 24upx;
								background-color: #F7F7F7;
								border: 1upx solid #F7F7F7;
								height: 60upx;
								line-height: 60upx;
								text-align: center;
								border-radius: 30upx;
								padding: 0 30upx;
							}
							.active {
								background-color: $lowColor;
								color: $mainColor;
								border: 1upx solid $mainColor;
							}
						}
					}
				}
				.quantity {
					display: flex;
					align-items: center;
					justify-content: space-between;

					.title {
						display: inline-block;
						font-size: 28upx;
						font-weight: bold;
					}
				}
			}
			.confirmButton {
				height: 76upx;
				width: 680upx;
				font-size: 28upx;
				color: #fff;
				border-radius: 43upx;
				position: fixed;
				bottom: 20upx;
				margin-bottom: env(safe-area-inset-bottom);
				left: 50%;
				transform: translateX(-50%);
				display:flex;
				justify-content: center;
				view{
					display: flex;
					align-items: center;
					justify-content: center;
				}
				.left{
					text-align: center;
					border-radius: 43upx 0  0 43upx;
					width: 50%;
					background-color: #FF6700;
					box-shadow: 0 4upx 8upx 0 rgba(255, 199, 213, 1);
				}
				.right{
					text-align: center;
					border-radius: 0 43upx 43upx 0;
					width: 50%;
					background-color: $mainColor;
					box-shadow: 0 2upx 4upx 0 rgba(255, 102, 102, 0.53);
				}
				.left2{
					background-color: $lightColor;
				}
				.right2{
					background-color: $mainColor;
				}
			}
			.gray{
				display: flex;
				align-items: center;
				justify-content: center;
				background-color: #999;
			}
			.virtual{
				background-color: #FF6700;
			}
			.presale{
				background-color: #D017F2;
			}
		}

		.vipPopup{
			border-radius: 20upx 20upx 0 0;
			height: 594upx;
			width:750upx;
			background-color: #fff;
			text-align: center;
			padding: 40upx 34upx 0;
			box-sizing: border-box;
			margin: 0 auto;
			.title{
				font-size: 32upx;
				image{
					height: 30upx;
					width: 30upx;
					position: absolute;
					right:30upx;
				}
			}
			.desc{
				display: flex;
				align-items: center;
				justify-content: space-between;
				margin: 48upx 0 24upx 0;
				.left{
					display: flex;
					align-items: center;
					font-size: 28upx;
					text{
						width: 6upx;
						height: 32upx;
						background: $mainColor;
						border-radius: 12upx;
						margin: 0 14upx 0 0;
					}
				}
				.right{
					font-size: 24upx;
					text{
						color: $redColor;
					}
				}
			}
			.content{
				height: 128upx;
				background: #FFF9EE;
				border-radius: 10upx;
				font-size: 24upx;
				color: #B47B09;
				padding: 26upx 24upx;
				box-sizing: border-box;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				view{
					display: flex;
					align-items: center;
					justify-content: space-between;
				}
				view:nth-child(2){
					font-size: 20upx;
				}
			}
			.bottomButton{
				height: 88upx;
				background: $mainColor;
				border-radius: 43upx;
				position: fixed;
				bottom: 30upx;
				width: 680upx;
				color: #fff;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				font-size: 28upx;
				padding: 10upx 0;
				box-sizing: border-box;
				view:nth-child(2){
					font-size: 20upx;
				}
			}
		}
		.sharePopup {
			border-radius: 20upx 20upx 0 0;
			height: 508upx;
			width: 750upx;
			background-color: #fff;
			text-align: center;
			margin: 0 auto;

			.title {
				font-size: 32upx;
				font-weight: bold;
				padding: 32upx 0 80upx 0;
			}

			.content {
				display: flex;
				justify-content: space-around;

				view {
					image {
						width: 104upx;
						height: 104upx;
					}

					text {
						display: block;
						font-size: 28upx;
					}
				}
			}
			.cancel {
				width: 680upx;
				height: 88upx;
				line-height: 88upx;
				border-radius: 43upx;
				background-color: #F8F8F8;
				margin: 80upx auto 0 auto;
				color: #999999;
				font-size: 28upx;
			}
		}
		.shareBox {
			.top {
				display: flex;
				justify-content: space-between;
				.other {
					width: 84upx;
				}
				.sharePicture {
					image{
						width: 580upx;
						height: 750upx;
						border-radius: 20upx;
					}
				}
			}
			.kong {
				height: 30upx;
			}
			.sharePopup {
				border-radius: 20upx 20upx 0 0;
				height: 440upx;
				width: 100%;
				background-color: #fff;
				text-align: center;

				.title {
					color: #333;
					font-size: 32upx;
					font-weight: bold;
					padding: 32upx 0 50upx 0;
				}
				.content {
					display: flex;
					justify-content: space-around;
					view {
						image {
							width: 104upx;
							height: 104upx;
						}
						text {
							display: block;
							font-size: 28upx;
						}
					}
				}
				.cancel {
					width: 680upx;
					height: 88upx;
					line-height: 88upx;
					border-radius: 43upx;
					background-color: #F8F8F8;
					margin: 40upx auto 0;
					color: #999999;
					font-size: 28upx;
				}
			}
		}
		/* #ifndef MP-WEIXIN */
		.headerBox {
			display: flex;
			align-items: center;
			position: fixed;
			z-index: 100;
			width: 100%;
			height: 80upx;
			left: 0;
			right: 0;
			width: 750upx;
			margin: 0 auto;
			top:var(--status-bar-height);
			.left{
				position: absolute;
				left: 10upx;
				height: 60upx;
				width: 60upx;
				border-radius: 50%;
				background-color: rgba(0,0,0,0.3);
				.uni-icons{
					line-height: 60upx;
				}
			}
			.center {
				text-align: center;
				width: 750upx;
				font-size: 32upx;
			}
			.right{
				position: absolute;
				right: 10upx;
				display: flex;
				align-items: center;
				.share{
					height: 60upx;
					width: 60upx;
					border-radius: 50%;
					background-color: rgba(0,0,0,0.3);
					text-align: center;
					margin-left: 20upx;
					image {
						margin: 10upx 0 0 0;
						width: 40upx;
						height: 40upx;
					}
				}
				.more{
					text-align: center;
					height: 60upx;
					width: 60upx;
					border-radius: 50%;
					background-color: rgba(0,0,0,0.3);
					.uni-icons{
						line-height: 60upx;
					}
				}
			}
		}

		.headerBox_after {
			background-color: #fff;
			.left{
				background-color: #fff;
			}
			.right{
				.share,.more{
					background-color: #fff;
				}
			}
		}
		/* #endif */
		.lunboBox {
			height: 750upx;
			width: 750upx;
			position: relative;
			video{
				width: 750upx;
				height: 750upx;
			}
			swiper {
				width: 750upx;
				height: 750upx;
				.swiperIn {
					height: 100%;
					width: 100%;
					background-size: 100% 100%;
					background-repeat: no-repeat;
					background-position: center;
					.playButton{
						left: 50%;
						top:50%;
						transform: translate(-50%,-50%);
						position: absolute;
						width: 120upx;
						height: 120upx;
					}
				}
			}
			.numDiv{
				display: flex;
				justify-content: center;
				align-items: center;
				padding: 0 25upx;
				height: 40upx;
				border-radius: 40upx;
				font-size: 22upx;
				position: absolute;
				bottom: 20upx;
				right: 20upx;
				color: #fff;
				background-color: rgba(0, 0, 0, 0.2);
			}
		}

		.activityBox{
			background-color: #fff;
			height: 116upx;
			.inBox{
				display: flex;
				height: 116upx;
				.leftBox{
					display: flex;
					align-items: center;
					width: 70%;
					background:linear-gradient(270deg,$mainColor 0%,$lightColor 100%);
					.text{
						width:88upx;
						height:88upx;
						background-color: #fff;
						border-radius:10upx;
						color:#f482a3;
						font-size: 30upx;
						font-weight: bold;
						text-align: center;
						margin: 0 20upx;
						padding:10upx;
						box-sizing: border-box;
						line-height: 38upx;
					}
					.text2{
						width:120upx;
						height:60upx;
					}
					.priceBox{
						padding:10upx;
						height:88upx;
						display: flex;
						justify-content: space-between;
						flex-direction: column;
						color: #fff;
						.salePrice{
							font-weight: 600;
							font-size: 40upx;
							text{
								font-size: 28upx;
								font-weight: normal;
							}
						}
						.marketPrice{
							margin: -5upx 0 0 0;
							display: flex;
							align-items: center;
							font-size: 22upx;
							.left{								
								text-decoration: line-through;								
							}
							.right{
								margin: 0upx 0 0 20upx;
								padding: 0 12upx;
								height:32upx;
								line-height: 32upx;
								background:rgba(0,0,0,0.19);
								border-radius:16upx;
								font-size: 22upx;
							}
						}
					}
					.priceBox2{
						justify-content: center;
					}
				}
				.rightBox{
					padding: 15upx 0 0 0;
					background-color: #ffb5c7;
					text-align: center;
					color: $mainColor;
					font-size: 24upx;
					width: 30%;
					.uni-countdown{
						display: flex;
						justify-content: center;
					}
				}
			}
		}
		.activityBox2{
			.inBox{
				.leftBox{
					background:linear-gradient(270deg,#C544D7 0%,#FE67D6 100%);
					.text{
						color: #FB65D5;
					}
				}
				.rightBox{
					background-color: #FCE3FF;
					color: #C544D7;
				}
			}
		}
		.activityBox3{
			.inBox{
				.leftBox{
					background:linear-gradient(270deg,#FF4422 0%,#FFA56D 100%);
					.text{
						color: #FF5B3D;
					}
				}
				.rightBox{
					background-color: #FCE6D9;
					color: #FF5B3D;
				}
			}
		}
		.activityBox4{
			.inBox{
				.leftBox{
					background:linear-gradient(270deg,#ffa940 0%,#FFC300 100%);
					.text{
						color: #FFC300;
					}
				}
				.rightBox{
					background-color: #FCE6D9;
					color: #FFC300;
				}
			}
		}
		.activityBox5{
			.inBox{
				border-radius: 20upx;
				background-color: #fff;
				overflow: hidden;
				.leftBox{
					background-position: center;
					background-size: 100% 120upx;
					background-repeat: no-repeat;
					background-color: #FCE3FF;
					.text{
						color: #FFF;
						background: rgba(0, 0, 0, 0.42);
					}
					.priceBox{
						margin-top: -10upx;
					}
				}
				.rightBox{
					background-color: #FCE3FF;
					color: #C544D7;
				}
			}
		}
		.goodsInfo {
			padding: 18upx 20upx 22upx;
			background-color: #fff;
			.depositBox{
				display: flex;
				align-items:center;
				color: #CF14F3;
				font-size: 24upx;
				view:nth-child(1){
					font-size: 36upx;
				}
				view:nth-child(2){
					background-color: #FCE3FF;
					font-size: 20upx;
					margin-left: 30upx;
					position: relative;
					display: flex;
					align-items: center;
					padding: 2upx 10upx 2upx 4upx;
					border-radius: 0 2upx 2upx 0;
					text{
						height: 8upx;
						width: 8upx;
						border-radius: 50%;
						display: block;
						background-color: #fff;
						margin-right: 10upx;
					}
					&::after{
						content: '';
						position: absolute;
						left:-30upx;
						border: 16upx solid transparent;
						border-right: 16upx solid #FCE3FF;
					}
				}
			}
			.nameBox{
				padding-top: 14upx;
				display: flex;
				.name {
					font-size: 28upx;
					font-weight: bold;
					flex:1;
					text{
						color: #fff;
						padding: 0 8upx;
						border-radius: 10upx;
						font-size: 24upx;
						margin-right: 5upx;
						background-color: #FF5B3D;
						font-weight: normal;
					}
				}
				.rightImg{
					image {
						height: 46upx;
						width: 46upx;
						margin: 0 0 0 20upx;
					}
				}
			}
			.ad{
				color: #999;
				font-size: 24upx;
				margin: 10upx 0 15upx;
				overflow: hidden;
				display: -webkit-box;
				-webkit-line-clamp: 2;
				-webkit-box-orient: vertical;
			}
			.priceBlock {
				margin: 8upx 0 0 0;
				padding: 0 4upx;
				font-size: 28upx;
				color: $redColor;
				display: flex;
				justify-content: space-between;
				align-items: center;
				flex-direction: row;
				font-weight: bold;
				.left{
					.salePrice {
						font-size: 44upx;
					}
					.marketPrice {
						font-weight: normal;
						margin: 0 18upx 0 12upx;
						color: #999999;
						text-decoration: line-through;
						font-size: 24upx;
					}
					.number {
						font-weight: normal;
					}
				}
				.right{
					image {
						height: 46upx;
						width: 46upx;
					}
				}
			}
			.tagBox{
				margin: 10upx 0 15upx;
				display: flex;
				align-items: center;
				view{
					display: flex;
					align-items: center;
					justify-content: center;
					margin: 0 10upx 0 0;
					color: $mainColor;
					border: 1upx solid $lowColor;
					background-color: $lowColor;
					height: 28upx;
					font-size: 22upx;
					padding: 2upx 8upx;
					border-radius: 8upx;
				}
			}
			.sales{
				margin: 10upx 0 10upx 0;
				display: flex;
				justify-content: space-between;
				color: #999;
				font-size: 24upx;
				position: relative;
				.bargain{
					position: absolute;
					top:-5upx;
					right: 0;
					background-color: $mainColor;
					border-radius: 30upx;
					color: #fff;
					padding: 10upx 10upx 10upx 20upx;
					display: flex;
					align-items: center;
					justify-content: center;
					.uni-icons{
						margin: 4upx 0 0 0;
					}
				}
				.bargain2{
					background-color: #FFC300;
				}
			}
			.activeInfo{
				border-top: 1upx solid #ddd;
				margin-top: 15upx;
				.first{
					font-size: 26upx;
					margin: 10upx 0 0 0;
					line-height: 40upx;
					.tag{
						width:80upx;
						font-size: 24upx;
						background-color:#FF6700;
						border-radius: 10upx;
						color: #fff;
						padding: 0 10upx;
						margin: 0 20upx 0 0;
					}
					.tag2{
						background-color: #fff;
						color: #fff;
					}
				}
				.second{
					margin: 10upx 0 0 5upx;
					display: flex;
					align-items: center;
					image{
						width: 50upx;
						height: 50upx;
						margin: 0 20upx 0 0;
					}
				}
			}
			.vipBox{
				margin: 28upx 0 0 0;
				height: 52upx;
				background: #FFF9EE;
				border-radius: 10upx;
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 0 14upx;
				color: #B47B09;
				font-size: 24upx;
				.left{
					text{
						color: $redColor;
					}
				}
				.right{
					display: flex;
					align-items: center;
					.uni-icons{
						margin: 7upx 0 0 0;
					}
				}
			}
		}
		.centerBox {
			margin: 20upx 0 0;
			padding: 10upx 22upx;
			background-color: #fff;
			font-size: 24upx;
			view {
				line-height: 80upx;
				position: relative;
				height: 80upx;
				text:first-child {
					color: #999;
					margin: 0 20upx 0 0;
					display: inline-block;
				}

				text {
					.label {
						color: $mainColor;
						background-color: #FFE9E9;
						width: 54upx;
						
						height: 30upx;
						text-align: center;
						border-radius: 6upx;
						margin: 0 15upx 0 0;
						line-height: 28upx;
						padding: 0 2upx;
					}
				}

				image {
					width: 22upx;
					height: 26upx;
					vertical-align: -4upx;
					margin: 0 5upx 0 0;
				}

				.uni-icons {
					position: absolute;
					right: 0;
					top: 2upx;
				}
			}
		}
		.shopBlock{
			background-color: #fff;
			padding: 0 0 0 20upx;
			margin: 20upx 0 20upx;
			.title{
				height: 88upx;
				display: flex;
				align-items: center;
				font-size: 24upx;
				image{
					width: 30upx;
					height: 30upx;
					margin: 0 15upx 0 0;
				}
			}
			.middle{
				padding: 15upx 0;
				border-top: 1upx solid #e9e9e9;
				border-bottom: 1upx solid #e9e9e9;
				display: flex;
				align-items: center;
				.shopInfo{
					font-size: 24upx;
					width: 580upx;
					.name{
						font-size: 26upx;
						font-weight: bold;
						line-height: 50upx;
					}
					.sub{
						color: #999999;
						line-height: 40upx;
						text{
							color: #333;
							margin: 0 0 0 20upx;
						}
					}
				}
				.car{
					flex:1;
					height: 120upx;
					border-left: 1upx solid #e9e9e9;
					text-align: center;
					display: flex;
					flex-direction: column;
					justify-content: center;
					align-items: center;
					image{
						width: 60upx;
						height: 60upx;
						margin: 0 0 14upx;
					}
					text{
						background-color: $mainColor;
						color: #fff;
						padding: 2upx 10upx;
						font-size: 18upx;
						border-radius: 12upx;
						display: inline-block;
					}
				}
			}
			.look{
				padding: 0 20upx 0 0;
				display: flex;
				align-items: center;
				justify-content: space-between;
				font-size: 24upx;
				height: 88upx;
				color: #999;
				.uni-icons{
					margin: 8upx 0 0 0;
				}
			}
		}
		.specSelectBox{
			padding: 30upx 20upx;
			font-size: 24upx;
			background-color: #fff;
			border-top: 1upx solid #e9e9e9;
			display: flex;
			align-items: center;
			justify-content: space-between;
			.left{
				color: #999;
				margin: 0 20upx 0 0;
			}
			.center{
				flex:1;
				display: flex;
				align-items: center;
				flex-wrap: wrap;
				margin: 0 20upx 0 0;
			}
		}
		.serviceBox{
			background-color: #fff;
			padding: 30upx 20upx;
			font-size: 24upx;
			border-top: 1upx solid #e9e9e9;
			.title{
				display: flex;
				text{
					color: #999;
					margin: 0 20upx 0 0;
				}
				view{
					flex:1;
				}
			}
			.subBox{
				display: flex;
				align-items: center;
				margin: 20upx 0 0 70upx;
				view{
					display: flex;
					align-items: center;
					margin: 0 30upx 0 0;
					image{
						width: 30upx;
						height: 30upx;
						margin: 0 5upx 0 0;
					}
				}
			}
		}
		.togetherBox {
			margin: 20upx 0;
			padding: 24upx 20upx 30upx 22upx;
			background-color: #fff;

			.header {
				display: flex;
				justify-content: space-between;
				align-items: center;
				margin: 0 0 15upx 0;
				.left {
					font-size: 28upx;
					font-weight: 800;
				}
				.right {
					height: 30upx;
					line-height: 30upx;
					font-size: 22upx;
					color: #999999;
				}
			}

			.togetherList {
				max-height: 180upx;
				.content {
					height: 90upx;
					display: flex;
					align-items: center;
					justify-content: space-between;

					.left {
						display: flex;
						align-items: center;
						image {
							width: 60upx;
							height: 60upx;
							border-radius: 50%;
						}
						view {
							font-size: 24upx;
							margin-left: 24upx;
							width: 200upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 1;
							-webkit-box-orient: vertical;
						}
					}

					.right {
						height: 60upx;
						display: flex;
						align-items: center;
						.number {
							margin: auto 0;
							view {
								font-size: 24upx;
								text-align: center;
								line-height: 34upx;
								text{
									color: $mainColor;
								}
							}

							.time {
								color: #999999;
							}
						}

						.button {
							width: 130upx;
							height: 50upx;
							line-height: 50upx;
							background-color: $mainColor;
							color: #FFFFFF;
							text-align: center;
							border-radius: 25upx;
							font-size: 28upx;
							margin: 0 0 0 24upx;
						}
					}
				}
			}

			.bottom {
				margin: 20upx 0 0 0;
				font-size: 24upx;
				color: #999;

				text:first-child {
					color: #999;
					margin: 0 30upx 0 0;
				}

				.uni-icons {
					vertical-align: middle;
					margin: 0 5upx;
				}
			}
		}

		.evaluate {
			margin-top: 20upx;
			padding: 28upx 22upx;
			background-color: #fff;
			.header {
				display: flex;
				justify-content: space-between;
				font-size: 24upx;
				color: #999;
				.number {
					margin: 0 0 0 20upx;
				}
			}
			.commentBox{
				.middle {
					display: flex;
					margin: 24upx 0;
				
					image {
						width: 60upx;
						height: 60upx;
						border-radius: 50%;
						margin: auto 24upx auto 0;
					}
				
					.right {
						font-size: 24upx;
						.uni-rate {
							margin: 13upx 0 0 -3upx;
						}
					}
				}
				.bottom {
					.content {
						font-size: 24upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
					}
					.img {
						.scrollBox{
							display: flex;
							view{							
								margin: 10upx 10upx 0 0;
								width: 172upx;
								height: 172upx;
								image {
									width: 172upx;
									height: 172upx;
								}
							}
						}
					}
				}
			}
			.more {
				width: 226upx;
				height: 60upx;
				border: 1upx #999 solid;
				text-align: center;
				line-height: 60upx;
				font-size: 24upx;
				color: #333;
				border-radius: 30upx;
				margin: 30upx auto 0;
			}
		}

		.shopBox {
			background-color: #fff;
			padding: 46upx 20upx 34upx;
			margin: 20upx 0 0 0;
			.shopInfo {
				display: flex;
				justify-content: space-between;
				align-items: center;
				height: 120upx;
				.left {
					display: flex;
					image {
						background-color: #eee;
						width: 98upx;
						height: 98upx;
						margin: 0 30upx 0 0;
						border-radius: 6upx;
					}
					.content {
						width: 420upx;
						margin: auto 0;
						font-size: 20upx;
						.shopName {
							font-size: 30upx;
							font-weight: bold;
						}
						.number{
							margin: 12upx 0 0 0;
							display: flex;
							align-items: center;
							.bg{
								height: 32upx;
								background-color: #DDDDDD;
								padding: 0 8upx;
								border-radius: 27upx;
								display: flex;
								align-items: center;
								.uni-rate{
									box-sizing: border-box;
									padding: 8upx 0 0 0;
								}
							}
							.text{
								margin: 0 0 0 15upx;
							}
						}
					}
				}
				.right {
					margin: auto 0;
					font-size: 20upx;
				}
			}
			.shopButton {
				display: flex;
				justify-content: space-between;
				padding: 36upx 150upx 0;
				text {
					height: 60upx;
					width: 170upx;
					border-radius: 30upx;
					border: 1upx solid #999;
					font-size: 28upx;
					text-align: center;
					line-height: 60upx;
				}
			}
		}

		.detailBox {
			font-size: 26upx;
			text-align: center;
			.header {
				height: 100upx;
				line-height: 100upx;
				text {
					display: inline-block;
					width: 34upx;
					border-top: 1upx solid #333;
					vertical-align: middle;
					margin: 0 12upx;
				}
			}
			.goodsDetail {
				width: 100%;
				overflow: hidden;
			}
		}
		.otherGoods {
			font-size: 26upx;
			text-align: center;
			.header {
				height: 102upx;
				line-height: 102upx;
				text {
					display: inline-block;
					width: 34upx;
					border-top: 1upx solid #333;
					vertical-align: middle;
					margin: 0 12upx;
				}
			}
		}
		.bottomContainer {
			z-index: 10;
			height: 100upx;
			margin: 0 auto;
			position: fixed;
			bottom: 0;
			display: flex;
			align-items: center;
			justify-content: space-between;
			background-color: #fff;
			.left {
				width: 314upx;
				display: flex;
				justify-content: space-around;
				.leftButton {
					width: 33.33%;
					margin: auto;
					font-size: 20upx;
					text-align: center;
					position: relative;
					text{
						background-color: #fff;
						font-size: 18upx;
						position: absolute;
						right: 14upx;
						top:-10upx;
						width: 26upx;
						height: 26upx;
						line-height: 30upx;
						border-radius: 50%;
						border: 1upx solid $redColor;
						color: $redColor;
						text-align: center;
					}
					image {
						height: 40upx;
						width: 40upx;
					}
				}
			}
			.right {
				display: flex;
				margin: 0 20upx 0 0;
				view {
					width: 196upx;
					height: 76upx;
					color: #fff;
					text-align: center;
					display: flex;
					align-items: center;
					justify-content: center;
					font-size: 28upx;
				}
				.addCar {
					background-color: #FF6700;
					box-shadow: 0 4upx 8upx 0 rgba(255, 199, 213, 1);
					border-radius: 38upx 0 0 38upx;
					margin: auto 0 auto 22upx;
				}

				.toBuy {
					margin: auto;
					background-color: $mainColor;
					box-shadow: 0 4upx 8upx 0 rgba(255, 102, 102, 0.53);
					border-radius: 0 38upx 38upx 0;
				}
			}
			.virtualRight{
				view{
					width: 392upx;
					background-color: #FF6700;
					box-shadow: 0 4upx 8upx 0 rgba(255, 199, 213, 1);
					border-radius:38upx;
					height: 76upx;
					color: #fff;
					display: flex;
					align-items: center;
					justify-content: center;
					font-size: 28upx;
					margin: auto 20upx auto 0;
				}
				.gray{
					background-color: #aaa;
					box-shadow:none;
				}
			}

			.togetherRight {
				display: flex;
				align-items: center;
				font-size: 28upx;
				color: #fff;

				.myBuy {
					width: 196upx;
					height: 76upx;
					text-align: center;
					background-color: $lightColor;
					box-shadow: 0 4upx 8upx 0 rgba(255, 199, 213, 1);
					border-radius: 38upx 0 0 38upx;
					margin: auto 0 auto 22upx;
					.price {
						font-size: 24upx;
						height: 30upx;
					}
				}

				.otherBuy {
					width: 196upx;
					height: 76upx;
					text-align: center;
					background-color: $mainColor;
					box-shadow: 0 4upx 8upx 0upx rgba(255, 102, 102, 0.53);
					border-radius: 38upx 0 0 38upx;
					border-radius: 0 38upx 38upx 0;
					.price {
						font-size: 24upx;
						height: 30upx;
					}
				}
			}
			.buyRight{
				width:100%;
				view{
					color: #fff;
					height: 76upx;
					font-size: 28upx;
					width: 350upx
				}
				.addCar {
					background-color: #FF6700;
					border-radius: 38upx 0 0 38upx;
				}
				.toBuy {
					background-color: $mainColor;
					border-radius: 0 38upx 38upx 0;
				}
			}
			.shopRight{
				width: 100%;
				height: 76upx;
				border-radius:38upx;
				font-size: 28upx;
				background-color:$mainColor;
				margin:30upx;
				color: #fff;
			}
			.presaleRight{
				display: flex;
				align-items: center;
				font-size: 28upx;
				color: #fff;
				.otherBuy {
					display: flex;
					flex-direction: column;
					justify-content: center;
					align-items: center;
					width: 196upx;
					height: 76upx;
					background-color: #D017F2;
					color: #fff;
					border-radius: 0 38upx 38upx 0;
					font-size: 24upx;
					view{
						transform: scale(0.9);
					}
				}
				.myBuy {
					background-color: #FCE3FF;
					font-size: 24upx;
					color: #D017F2;
					border-radius:38upx 0 0 38upx;
					border: 1upx solid #D017F2;
					box-sizing: border-box;
				}
			}
		}
		
		.addPopups {
			background-color: #fff;
			border-radius: 20upx 20upx 0 0;
			height: 500upx;
			padding: 36upx 24upx 12upx;
			box-sizing: border-box;
			width: 600upx;
			margin: 0 auto;
			z-index:999;
			
			.codeBox{
				position: relative;
				border-radius: 16upx;
				overflow: hidden;
				display: flex;
				justify-content: center;
				image{
					    width: 600upx;
						height: 400upx;
					    min-height: 400upx;
				}
			}
		}
		
	}
</style>
