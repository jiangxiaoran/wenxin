<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<view class="header">
			<!-- #ifndef MP-WEIXIN -->
			<uni-icons type="back" size="24" @click="goUrl()" color="#fff"/>
			<!-- #endif -->
			<view class="center" @click="jump('/store/goodSearch?type=1&store_id='+store_id)">
				<image src="/static/icon/search3.png" />
				<view>店铺内搜索</view>
			</view>
			<uni-icons type="more-filled" size="20" @click="$refs.topPopup.open()" color="#fff"/>
		</view>

		<view class="topBox" :style="{backgroundImage:'url(' + info.mobile_store_banner + ')', backgroundSize: '100% ',backgroundRepeat:'no-repeat'}" v-if="info.mobile_store_banner">
			<view></view>
		</view>
		<view class="topBox2" :style="{backgroundImage:'url(' + info.mobile_store_banner + ')', backgroundSize: '100%',backgroundRepeat:'no-repeat'}" v-if="info.mobile_store_banner">
			<view class="first"></view>
			<view class="second"></view>
		</view>

		<!-- 店铺 -->
		<view :class="current==2?'shopInfo shopfix':'shopInfo'">
			<view class='left' @click="jump('/store/detail?type=1&store_id='+store_id)">
				<image :src="base.store_logo" mode="aspectFill" />
				<view class='content'>
					<view class='shopName'>{{base.store_name}}<uni-icons type="forward" size="14" color="#fff" /></view>
					<view class="number">
						<view class="bg">
							<uni-rate  size="10" disabled margin="1" :value="store_result" max='5' color="#fff" :activeColor="mainColor"/>
						</view>
						<text class="text">综合体验</text>
					</view>
				</view>
			</view>
			<view class='right' @click="collect()" v-if="analytics.store_collect==0">
				<image src="/static/icon/heart3.png" />
				<text>关注</text>
			</view>
			<view class='right' @click="removeCollect()" v-if="analytics.store_collect==1">
				<text>已关注</text>
			</view>
		</view>
		<xzw-tab  v-if="current==0" v-model="current2" :tabs="items"  @change="change" :bold="false" fontSize="32rpx" activeFontSize="32rpx" activeColor="#fff" color="#fff" lineColor="#fff"  bgColor="transparent"/>

		<!-- 精选 -->
		<view class="main" v-if="current2==0&current==0">
			<swiper class="lunbo" :indicator-dots="true" autoplay="true" interval="5000" duration="1000" circular v-if="swiper.length>0">
				<swiper-item v-for="(item ,index) in swiper" :key="index" v-if="item.img!==''">
					<image :src="item.img" mode="aspectFill" @click="goIcon(item.url)"/>
				</swiper-item>
			</swiper>
			<!-- 店铺直播 -->
			<view class="videoBox" v-if="1>2">
				<view class="left">
					<image src="/static/icon/background.png" class="logo" />
					<view class="fix">
						<view class="gifBox">
							<view class="videoGif"></view>
						</view>
						<text>直播中</text>
					</view>
				</view>
				<view class="right">
					<view class="top">
						<view class="title">百亿补贴,你想要的都在这里</view>
						<view class="button">立即观看</view>
					</view>
					<view class="bottom">
						<image src="/static/icon/background.png" />
						<image src="/static/icon/background.png" />
						<image src="/static/icon/background.png" />
					</view>
				</view>
			</view>

			<view class="saleBox" v-if="sales.length>0">
				<view class="title">
					<image src="/static/icon/sort_left.png" />
					<view>销量排行</view>
					<image src="/static/icon/sort_right.png" />
				</view>
				<view class="contentBox">
					<view v-for="(item,index) in sales" :key="index" class="good" @click="jump('/goods/detail?item_id='+item.item_id)">
						<view class="left">
							<xzw-imgcache v-if="item.goods_source_id == 0" :src="toImgSize(item.product_image,200)" mode="aspectFill" lazy-load/>
							<xzw-imgcache v-else :src="item.product_image" mode="aspectFill" lazy-load/>
						</view>
						<view class="right">
							<view class="name">{{item.product_name}}</view>
							<view style="display:flex;align-items: center;justify-content: flex-start;">
								<view class="price" style="width:150upx;"><text>¥</text>{{(item.activity.activity_item_row.activity_item_price||item.product_unit_price).toFixed(2).split(".")[0]}}.<text>{{(item.activity.activity_item_row.activity_item_price||item.product_unit_price).toFixed(2).split(".")[1]}}</text></view>
								<view style="color:#ccc;margin-left:20upx;margin-left:20upx;text-decoration: line-through;font-size:28upx;"><text>¥</text>{{(item.product_market_price).toFixed(2).split(".")[0]}}.<text>{{(item.product_market_price).toFixed(2).split(".")[1]}}</text></view>
							</view>
							<view class="buy">
								<view>立即抢购</view>
								<image src="/static/icon/background5.png" />
							</view>
						</view>
					</view>
				</view>
			</view>

			<view class="saleBox collectBox" v-if="collects.length>0">
				<view class="title">
					<image src="/static/icon/sort_left.png" />
					<view>收藏排行</view>
					<image src="/static/icon/sort_right.png" />
				</view>
				<view class="contentBox">
					<view v-for="(item,index) in collects" :key="index" class="good" @click="jump('/goods/detail?item_id='+item.item_id)">
						<view class="left">
							<xzw-imgcache v-if="item.goods_source_id == 0" :src="toImgSize(item.product_image,250)" mode="aspectFill" lazy-load/>
							<xzw-imgcache v-else :src="item.product_image" mode="aspectFill" lazy-load/>
						</view>
						<view class="right">
							<view class="name">{{item.product_name}}</view>
							<view class="price"><text>¥</text>{{(item.activity.activity_item_row.activity_item_price||item.product_unit_price).toFixed(2).split(".")[0]}}.<text>{{(item.activity.activity_item_row.activity_item_price||item.product_unit_price).toFixed(2).split(".")[1]}}</text></view>
							<view class="buy">
								<view>立即抢购</view>
								<image src="/static/icon/background5.png" />
							</view>
						</view>
					</view>
				</view>
			</view>
		</view>
		<!-- 商品 -->
		<view class="goodsBox" v-if="current==1||(current==0&current2==1)">
			<view class="goodsLine">
				<view :class="current3!==0?'item':'item active'" @click="changeType(0)"><text>综合</text>
					<view></view>
				</view>
				<view :class="current3!==1?'item':'item active'" @click="changeType(1)"><text>人气</text>
					<view></view>
				</view>
				<view :class="current3!==2?'item':'item active'" @click="changeType(2)"><text>销量</text>
					<view></view>
				</view>
				<view :class="current3!==3?'item':'item active'" @click="changeType(3)">
					<text>价格</text>
					<uni-icons type="arrowup" size="10" v-if="priceType==1&current3==3" :color="$mainColor" />
					<uni-icons type="arrowdown" size="10" v-if="priceType==2&current3==3" :color="$mainColor" />
					<view></view>
				</view>
				<view class="item last">
					<image src="/static/icon/cate.png" v-if="!showStatus" @click="showStatus=!showStatus" />
					<image src="/static/icon/cate2.png" v-if="showStatus" @click="showStatus=!showStatus" />
				</view>
			</view>
			<view :class="showStatus?'listBox':'listBox2'">
				<view class="content" v-for="(item,index) in goodsList" :key="index">
					<view class="logo">
						<view class="tip" v-if="item.activity.activity_type_id==1101">加价购</view>
						<view class="tip tip2" v-if="item.activity.activity_type_id==1102">满赠</view>
						<view class="tip tip3" v-if="item.activity.activity_type_id==1103">限时折扣</view>
						<view class="tip tip4" v-if="item.activity.activity_type_id==1107">满减</view>
						<view class="tip tip5" v-if="item.activity.activity_type_id==1109">积分兑换</view>
						<view class="tip tip6" v-if="item.activity.activity_type_id==1122">秒杀</view>
						<view class="tip tip6" v-if="item.activity.activity_type_id==1142">预售</view>
						<view class="tip tip7" v-if="item.activity.activity_type_id==1123">拼团</view>
						<view class="tip tip8" v-if="item.activity.activity_type_id==1124">砍价</view>
						<view class="tip tip9" v-if="item.is_virtual&!item.activity.activity_type_id">虚拟</view>
						<xzw-imgcache v-if="item.goods_source_id == 0" :src="toImgSize(item.product_image,300)" mode="aspectFill"  lazy-load @click="jump('/goods/detail?item_id='+item.item_id)"/>
						<xzw-imgcache v-else :src="item.product_image" mode="aspectFill"  lazy-load @click="jump('/goods/detail?item_id='+item.item_id)"/>
										
					</view>
					<view class="info">
						<view class="name" @click="jump('/goods/detail?item_id='+item.item_id)">{{item.product_name}}</view>
						<view class="price" @click="jump('/goods/detail?item_id='+item.item_id)">
							<text>¥</text>{{(item.activity.activity_item_row.activity_item_price||item.product_unit_price).toFixed(2).split(".")[0]}}.<text>{{(item.activity.activity_item_row.activity_item_price||item.product_unit_price).toFixed(2).split(".")[1]}}</text>
							<view style="margin-left:10upx;text-decoration: line-through;">
								<text>¥</text>{{(item.product_market_price).toFixed(2).split(".")[0]}}.<text>{{(item.product_market_price).toFixed(2).split(".")[1]}}</text>					
							</view>
							
							<view class="sale">销量{{item.product_sale_num}}</view>
						</view>
						
						<view class="number">
							<text>{{item.analytics_row.product_evaluation_num||0}}条评价</text><text>{{item.analytics_row.evaluation_percent||100}}%好评</text>
							<image src="/static/icon/car4.png" @click="addCar(item.item_id)">
						</view>
					</view>
				</view>
			</view>
			<uni-load-more :status="more" v-if="goodsList!==''" />
		</view>
		<!-- 上新 -->
		<view v-if="current2==2&current==0&newRecords>0&newShow" class="goodsBox">
			<view class="listBox">
				<view class="content" v-for="(item,index) in newList" :key="index">
					<!-- #ifdef MP-WEIXIN -->
					<image v-if="item.goods_source_id == 0" :src="toImgSize(item.product_image,300)" mode="aspectFill" class="logo" lazy-load @click="jump('/goods/detail?item_id='+item.item_id)" />
					<image v-else :src="item.product_image" mode="aspectFill" class="logo" lazy-load @click="jump('/goods/detail?item_id='+item.item_id)" />
					<!-- #endif -->
					<!-- #ifndef MP-WEIXIN -->
					<xzw-imgcache v-if="item.goods_source_id == 0" :src="toImgSize(item.product_image,300)" mode="aspectFill" class="logo" lazy-load @click="jump('/goods/detail?item_id='+item.item_id)" />
					<xzw-imgcache v-else :src="toImgSize(item.product_image,300)" mode="aspectFill" class="logo" lazy-load @click="jump('/goods/detail?item_id='+item.item_id)" />
					<!-- #endif -->
					<view class="info">
						<view class="name" @click="jump('/goods/detail?item_id='+item.item_id)">{{item.product_name}}</view>
						<view>
							<view class="price" @click="jump('/goods/detail?item_id='+item.item_id)">
								<text>¥</text>{{(item.activity.activity_item_row.activity_item_price||item.product_unit_price).toFixed(2).split(".")[0]}}.<text>{{(item.activity.activity_item_row.activity_item_price||item.product_unit_price).toFixed(2).split(".")[1]}}</text>
								<view class="price" style="text-decoration: line-through;color:#ccc;font-size:24upx;"><text>¥</text>{{(item.product_market_price).toFixed(2).split(".")[0]}}.<text>{{(item.product_market_price).toFixed(2).split(".")[1]}}</text></view>
								<view class="sale">销量{{item.product_sale_num}}</view>
							</view>
							
						</view>
						
						
						<view class="number">
							<text>{{item.analytics_row.product_evaluation_num||0}}条评价</text><text>{{item.analytics_row.evaluation_percent||100}}%好评</text>
							<image src="/static/icon/car4.png" @click="addCar(item.item_id)">
						</view>
					</view>
				</view>
			</view>
		</view>
		<uni-load-more :status="more" v-if="newList!==''&current2==2&current==0" />
		<view v-if="current<2&current2<3&emptyShow" class="empty empty2">
			<image src="/static/icon/good2.png" mode="aspectFit" />
			<view class="first">店铺备货中, 敬请期待</view>
		</view>
		<!-- 店铺活动 -->
		<view v-if="current2==3&current==0&activityRecords>0&activityShow" class="activityBox">
			<view class="activityTitle">
				<image src="/static/icon/sort.png" />
				<view>优惠券</view>
				<image src="/static/icon/sort.png" />
			</view>
			<view class="couponBox">
				<view class="content" v-for="(item,index) in activityList" :key="index">
					<view class="left">
						<view>¥<text>{{item.activity_rule.redenvelopes_price}}</text></view>
						<view>满{{item.activity_rule.requirement.buy.subtotal}}元可用</view>
						<image :src="background3" class="background" />
					</view>
					<view class="right">
						<view class="titleBox">
							<text>店铺券</text>
							<text>{{'仅可购买'+base.store_name+'店铺商品'}}</text>
						</view>
						<view class="bottom">
							<view class="time">{{item.activity_starttime.slice(0,10).replace(/-/g,'.')}}-{{item.activity_endtime.slice(0,10).replace(/-/g,'.')}}</view>
							<view class="button" @click="takeCoupon(item.activity_id,item.is_can)" :class="{active:item.is_can==true}">{{item.is_can==true?'立即领取':'已领取'}}</view>
						</view>
					</view>
				</view>
			</view>
		</view>

		<view v-if="current2==3&current==0&activityRecords==0" class="empty">
			<image src="/static/icon/coupon.png" mode="aspectFit" />
			<view class="first">还没有相关的优惠券</view>
		</view>
		<!-- 商品分类 -->
		<view class="cateBox" v-if="current==2">
			<scroll-view scroll-y class="leftBox" :scroll-into-view="scrollToView" scroll-with-animation>
				<view v-for="(item,index) in cateList" :key="index" class="leftContent" @click="getSubCates(item.id)" :class="{active: item.id == category_id}" :id="'cate'+item.id">
					{{item.name.toString().substr(0,7)}}
				</view>
			</scroll-view>
			<scroll-view scroll-y class="rightBox">
				<view class="rightBox2">
					<view v-for="(item,index) in subList" :key="index" class="rightContent" @click="jump('/goods/detail?item_id='+item.item_id)">
						<image v-if="item.goods_source_id==0" :src="toImgSize(item.product_image,200)" mode="aspectFill" class="logo"/>
						<image v-else :src="toImgSize(item.product_image,200)" mode="aspectFill" class="logo"/>
						<view class="info">
							<view class="title">{{item.product_name}}</view>
							<view class="priceLine">
								<view>¥{{item.product_unit_price}}</view>
								<view>
									¥{{item.product_market_price}}
								</view>
								<image src="/static/icon/car4.png" @click.stop="addCar(item.item_id)">
							</view>
							<!-- <view class="price">	
								<image src="/static/icon/car4.png" @click.stop="addCar(item.item_id)">
							</view> -->
						</view>
					</view>
				</view>
			</scroll-view>
		</view>

		<xzw-centerPopup ref="centerPopup" :title="title" @confirmClick="confirmClick" />
		<xzw-fastJump ref="topPopup" />
		<view class="bottomContainer">
			<view class="item" @click="current=0">
				<image src="/static/icon/store_index.png" v-if="current!==0" mode="widthFix" />
				<image src="/static/icon/store_indexActive.png" v-if="current==0" mode="widthFix" />
				<view :class="current==0?'active':''">首页</view>
			</view>
			<view class="item" @click="changeCurrent(1)">
				<image src="/static/icon/store_goods.png" v-if="current!==1" mode="widthFix" />
				<image src="/static/icon/store_goodsActive.png" v-if="current==1" mode="widthFix" />
				<view :class="current==1?'active':''">全部商品</view>
			</view>
			<view class="item" @click="changeCurrent(2)">
				<image src="/static/icon/store_cate.png" v-if="current!==2" mode="widthFix" />
				<image src="/static/icon/store_cateActive.png" v-if="current==2" mode="widthFix" />
				<view :class="current==2?'active':''">商品分类</view>
			</view>
			<view class="item" @click="$refs.addPopups.open">
				<image src="/static/icon/store_kefu.png" mode="widthFix" />
				<view :class="current==3?'active':''">客服</view>
			</view>
		</view>
		
		<!-- 加入购物车弹窗 -->
		<uni-popup ref="addPopup" class="addPopup" type="center"> 
			<!-- 二维码，海报展示 -->
			<view class="codeBox">
				<image :src="getStaticImgPath('/static/icon/qiyekefu.jpg')" :show-menu-by-longpress="true" mode="widthFix"></image>
			</view>
		</uni-popup>
		<!-- 拼团弹窗 -->
		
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
				showStatus: true,
				analytics: [],
				base: [],
				info: [],
				current: 0,
				order_key: '',
				current2: 0,
				items: ['精选', '商品', '上新', '优惠券'],
				current3: 0,
				store_result: '',
				collects: [],
				sales: [],
				store_id: '',
				title: '',
				scrollToView: '',
				goodsList: [],
				goodsPage: 1,
				goodsTotal: 1,
				newList: [],
				newPage: 1,
				newTotal: 1,
				newRecords: 1,
				activityList: [],
				activityPage: 1,
				activityTotal: 1,
				activityRecords: 1,
				rows: 10,
				priceType: 0,
				more: '',
				cateList: [],
				subList: [],
				category_id: '',
				swiper: [], //轮播图
				newShow: false,
				activityShow: false,
				backImg:'',//店铺背景图
				background3:'',
				show:false,
				mainColor:'',
				cateArr:'',
				shareUrl:'',
				status:0,//0默认1分享进入
				emptyShow:false
			};
		},
		methods: {
			// #ifdef MP-WEIXIN
			 onShareAppMessage(res) {
				return {
				  title:this.base.store_name,
				  path: this.shareUrl,
				  imageUrl:this.base.store_logo
				}
			 },
			 onShareTimeline(res) {
				return {
				  title:this.base.store_name,
				  path: this.shareUrl,
				  imageUrl:this.base.store_logo
				}
			 },
			 // #endif
			 // #ifndef MP-WEIXIN
			 goUrl(){
			 	if(this.status==0){
			 		this.goback()
			 	}else{
			 		this.reLaunch('/index/index')
			 	}
			 },
			 // #endif
			toUse() {
				this.current2 = 1
				this.getGoods()
			},
			addCar(item_id) {
				if(this.$state.hasLogin){
					this.$get('index.php?ctl=Cart&met=add&typ=json', {
						item_id: item_id
					}).then(res => {
						if (res.status == 200) {
							this.toast('添加成功')
						} else {
							this.toast(res.msg)
						}
					})
				}else{
					this.jump('/index/login')
				}
			},
			changeCurrent(e) {
				if (this.current !== e) {
					this.current = e
					if (e == 1) {
						if (this.goodsList == '') {
							this.getGoods()
						}
					}
					if (e == 2 & this.cateList == '') {
						this.getCates()
					}
				}
			},
			takeCoupon(activity_id,is_can) {
				if(this.$state.hasLogin){
					if(is_can!==true){
						this.toast('你已经领取过了!')
					}else{
						this.$get('index.php?ctl=User_Redenvelopes&met=add&typ=json', {
							activity_id: activity_id,
						}).then(res => {
							if (res.status == 200) {
								this.activityPage=1
								this.getActivity()
								this.toast('领取成功')
							} else {
								this.toast(res.msg)
							}
						})
					}
				}else{
					this.jump('/index/login')
				}
			},
			getCates() {
				this.$post('index.php?ctl=Store&met=productCategory&typ=json', {
					store_id: this.store_id,
				}).then(res => {
					this.cateList = res.data.items
					if(res.data.items.length>0){
						this.category_id = res.data.items[0].id
						this.getSubCates(this.category_id)
					}
				})
			},
			getSubCates(id) {
				this.category_id = id
				this.$nextTick(function() {
					this.scrollToView = 'cate' + id
				});
				this.$post('index.php?ctl=Product&met=lists&typ=json', {
					store_id: this.store_id,
					store_category_ids: id,
					category_id:  '['+ this.cateArr+ ']'
				}).then(res => {
					this.subList = res.data.items
				})
			},
			changeType(e) {
				if (e == 3) {
					if (this.priceType == 0) {
						this.priceType = 1
					} else if (this.priceType == 1) {
						this.priceType = 2
					} else {
						this.priceType = 1
					}
					this.current3 = e
					this.goodsList = []
					this.goodsPage = 1
					this.getGoods()
				} else {
					this.priceType = 0
					if (this.current3 !== e) {
						this.current3 = e
						this.goodsList = []
						this.goodsPage = 1
						this.getGoods()
					}
				}
			},
			getGoods() {
				if (this.current3 == 0) {
					var sidx = ''
					var sord = ''
				} else if (this.current3 == 1) {
					var sidx = 'product_favorite_num'
					var sord = 'DESC'
				} else if (this.current3 == 2) {
					var sidx = 'product_sale_num'
					var sord = 'DESC'
				} else {
					if (this.priceType == 1) {
						var sidx = 'product_unit_price'
						var sord = 'ASC'
					} else {
						var sidx = 'product_unit_price'
						var sord = 'DESC'
					}
				}
				this.more = 'loading'
				this.emptyShow=false
				this.$post('index.php?ctl=Product&met=lists&typ=json', {
					store_id: this.store_id,
					page: this.goodsPage,
					rows: this.rows,
					sidx: sidx,
					sord: sord,
					category_id:  '['+ this.cateArr+ ']'
				}).then(res => {
					if(res.data.items){
						this.goodsList = this.goodsList.concat(res.data.items)
						if(this.goodsList.length==0){
							this.emptyShow=true
						}else{
							this.emptyShow=false
						}
					}else{
						this.emptyShow=true
					}
					this.goodsTotal = res.data.total
					if (this.goodsPage == this.goodsTotal||this.goodsTotal==0) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
			getNew() {
				this.more = 'loading'
				this.$post('index.php?ctl=Product&met=lists&typ=json', {
					store_id: this.store_id,
					sidx: "product_add_time",
					sord: "desc",
					page: this.newPage,
					rows: 10,
					category_id:  '['+ this.cateArr+ ']'
				}).then(res => {
					this.newList = this.newList.concat(res.data.items)
					this.newTotal = res.data.total
					this.newRecords = res.data.records
					if(this.newList.length==0){
						this.emptyShow=true
					}else{
						this.emptyShow=false
					}
					this.newShow = true
					if (this.newPage == this.newTotal||this.newTotal==0) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
			getActivity() {
				this.$post('index.php?ctl=Store&met=activity&typ=json', {
					store_id: this.store_id,
					page: this.activityPage,
					activity_type_id:1132
				}).then(res => {
					this.activityList = res.data.activity_rows
					this.activityTotal = res.data.total
					this.activityRecords = res.data.records
					this.activityShow = true
				})
			},
			change(e) {
				this.current2 = e
				uni.pageScrollTo({
					scrollTop: 0,
					duration: 0
				});
				if (this.current2 == 1 & this.goodsList == '') {
					this.getGoods()
				}
				if (this.current2 == 2 & this.newList == '') {
					this.getNew()
				}
				if (this.current2 == 3 & this.activityList == '') {
					this.getActivity()
				}
			},
			collect() {
				if(this.$state.hasLogin){
					this.$post('index.php?ctl=User_Favorites&met=add&typ=json&action=store', {
						store_id: this.store_id
					}).then(res => {
						if (res.status == 200) {
							this.toast('关注成功')
							this.analytics.store_collect = 1
						} else {
							this.toast(res.msg)
						}
					})
				}else{
					this.jump('/index/login')
				}
			},
			removeCollect() {
				if(this.$state.hasLogin){
					this.$refs.centerPopup.show()
					this.title = "确定取消关注?"
				}else{
					this.jump('/index/login')
				}
			},
			confirmClick() {
				this.$refs.centerPopup.hidden()
				this.$post('index.php?ctl=User_Favorites&met=remove&typ=json&action=store', {
					store_id: this.store_id
				}).then(res => {
					if (res.status == 200) {
						this.analytics.store_collect = 0
					} else {
						this.toast(res.msg)
					}
				})
			},
			getList() {
				this.$get('index.php?ctl=Store&met=info&typ=json', {
					store_id: this.store_id
				}).then(res => {
					if(res.status==200){
						this.info = res.data.info
						this.base = res.data.base
						this.base.store_logo=this.toImgSize(this.base.store_logo)
						this.analytics = res.data.analytics
						this.store_result = (Number(this.analytics.store_credit.store_deliverycredit.credit) + Number(this.analytics.store_credit.store_desccredit.credit) + Number(this.analytics.store_credit.store_servicecredit.credit)) / 3
						this.info.mobile_store_banner=this.info.mobile_store_banner==''?this.staticPath+'/static/icon/banner.png':this.info.mobile_store_banner
						this.show=true
						if(this.info.wap_store_slide){
							var swiper = this.info.wap_store_slide
						}else{
							var swiper = this.info.store_slide
						}
						if(typeof(swiper)=='object'&&swiper.length>0){
							for (var i in swiper) {
								if (swiper[i].img !== ''&swiper[i].img.slice(swiper[i].img.length-3,swiper[i].img.length)!=='mp4') {
									this.swiper.push(swiper[i])
								}
							}
						}
						if(this.$state.hasLogin){
							this.shareUrl='/pages/store/store?status=1&store_id='+this.store_id+'&invite='+this.$state.userInfo.user_id
						}else{
							this.shareUrl='/pages/store/store?status=1&store_id='+this.store_id
						}
						// #ifdef H5
						var info={
							title:this.baseName,
							desc:this.base.store_name,
							link:this.localUrl+this.shareUrl,
							imgUrl:this.base.store_logo
						}
						this.wechatShare(info)
						// #endif
					}else{
						this.toast(res.msg,3000)
						setTimeout(()=>{
							this.goback()
						},3000)
					}
				})
			},
			getSale() {
				this.$post('index.php?ctl=Product&met=lists&typ=json', {
					store_id: this.store_id,
					sidx: "product_sale_num",
					sord: "DESC",
					category_id:  '['+ this.cateArr+ ']',
					rows:3
				}).then(res => {
					if(res.data.items){
						this.sales = res.data.items
						if(this.sales.length==0){
							this.emptyShow=true
						}else{
							this.emptyShow=false
						}
					}else{
						this.emptyShow=true
					}
					this.getCollect()
				})
			},
			getCollect() {
				this.$post('index.php?ctl=Product&met=lists&typ=json', {
					store_id: this.store_id,
					sidx: "product_favorite_num",
					sord: "DESC",
					category_id:  '['+ this.cateArr+ ']',
					rows:3
				}).then(res => {
					if(res.data.items){
						this.collects = res.data
					}
				})
			}
		},
		onReachBottom() {
			if (this.goodsPage < this.goodsTotal) {
				this.goodsPage++
				this.getGoods()
			}
			if (this.newPage < this.newTotal) {
				this.newPage++
				this.getNew()
			}
		},
		onLoad(e) {
			this.ifParam(e)
			this.background3=this.staticPath+'/static/icon/background3.png'
			this.mainColor=this.$mainColor
			if(e.store_id){
				this.store_id = e.store_id
				this.getList()
				this.getSale()
			}
			if(e.cate){
				this.current=1
				if(e.cate==0){
					this.cateArr=''
				}else{
					this.cateArr=e.cate
				}
				this.getGoods()
			}
			if (e.current) {
				this.current2 = Number(e.current)
				this.getGoods()
			}
			if(e.status){
				this.status=e.status
			}
			if (e.invite>0) {
				if(!this.$state.hasLogin){
					uni.setStorage({
						key: "invite",
						data: e.invite
					})
				}
			} 
		}
	}
</script>

<style lang="scss">
	.container {
		/* #ifndef H5 */
		padding: 0 0 calc(100upx + env(safe-area-inset-bottom));
		/* #endif */
		/* #ifdef H5 */
		padding: 0 0 100upx;
		/* #endif */
		.header {
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top:var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			z-index: 100;
			width: 750upx;
			height: 100upx;
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 0 26upx 0 10upx;
			box-sizing: border-box;
			margin: 0 0 10upx 0;
			.center {
				/* #ifndef MP-WEIXIN */
				width: 574upx;
				/* #endif */
				/* #ifdef MP-WEIXIN */
				width: 630upx;
				margin: 0 0 0 10upx;
				/* #endif */
				display: flex;
				align-items: center;
				background-color: rgba(#f5f5f5,0.5);
				color: #fff;
				border-radius: 27upx;
				height: 54upx;
				font-size: 24upx;
				padding: 0 0 0 20upx;
				box-sizing: border-box;
				image {
					height: 32upx;
					width: 32upx;
					margin: 0 10upx 0 0;
				}
			}
		}

		.topBox {
			z-index: 90;
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top:var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			width: 750upx;
			height: 100upx;
			view {
				position: absolute;
				top: 0;
				left: 0;
				background-color: rgba(0,0,0,0.5);
				width: 100%;
				height: 100upx;
			}
		}

		.topBox2 {
			z-index: -1;
			position: fixed;
			/* #ifdef APP-PLUS */
			top: var(--status-bar-height);
			/* #endif */
			/* #ifndef APP-PLUS */
			top: 0;
			/* #endif */
			width: 750upx;
			height: 430upx;
			.first {
				background: linear-gradient(180deg, rgba(0, 0, 0, .5) 0%, rgba(0, 0, 0, .5) 100%);
				position: absolute;
				top: 0;
				left: 0;
				width: 100%;
				height: 200upx;
			}
			.second {
				background: linear-gradient(180deg, rgba(0, 0, 0, .5) 0%, #f8f8f8 100%);
				position: absolute;
				top: 200upx;
				left: 0;
				width: 100%;
				height: 235upx;
			}
		}

		.shopInfo {
			margin: 100upx 0 0 0;
			padding: 0 20upx;
			display: flex;
			justify-content: space-between;
			align-items: center;
			height: 120upx;
			.left {
				display: flex;
				align-items: center;
				image {
					background-color: #eee;
					width: 82upx;
					height: 82upx;
					margin: 0 30upx 0 0;
					border-radius: 6upx;
				}
				.content {
					color: #fff;
					font-size: 20upx;
					width: 440upx;
					.shopName {
						font-size: 30upx;
						font-weight: bold;
						margin-bottom: 10upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
						.uni-icons {
							font-weight: normal;
						}
					}
					.number {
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
						.text {
							line-height: 32upx;
							height: 32upx;
							margin: 0 0 0 15upx;
						}
					}
				}
			}

			.right {
				width: 128upx;
				height: 56upx;
				background-color: $mainColor;
				border-radius: 28upx;
				color: #fff;
				font-size: 28upx;
				display: flex;
				align-items: center;
				justify-content: center;

				image {
					margin: 0 5upx 3upx 0;
					width: 30upx;
					height: 30upx;
				}
			}
		}
		.shopfix {
			box-sizing: border-box;
			z-index: 100;
			position: fixed;
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			/* #ifndef MP-WEIXIN */
			top:var(--status-bar-height);
			/* #endif */
			width: 750upx;
		}
		.tabLine{
			height: 90upx;
		}
		.main {
			margin: 20upx;
			.lunbo {
				height: 292upx;
				image {
					width: 100%;
					height: 292upx;
					border-radius: 10upx;
				}
			}
			.videoBox {
				margin: 20upx 0 0 0;
				background-color: #fff;
				height: 292upx;
				border-radius: 10upx;
				display: flex;
				.left {
					position: relative;
					image {
						height: 292upx;
						width: 292upx;
						border-radius: 10upx;
					}
					.fix {
						font-size: 24upx;
						top: 0;
						position: absolute;
						width: 130upx;
						height: 40upx;
						background: linear-gradient(270deg, rgba(255, 87, 154, 1) 0%, rgba(229, 15, 65, 1) 100%);
						border-radius: 10upx 0 10upx 0;
						color: #fff;
						line-height: 40upx;
						display: flex;
						align-items: center;

						.gifBox {
							width: 50upx;
							height: 50upx;
							display: flex;
							align-items: center;
							justify-content: center;

							.videoGif {
								width: 10%;
								height: 50%;
								position: relative;
								--color: #fff;
								background-color: var(--color);
								transform-origin: bottom;
								animation: videoGif 0.6s 0.2s infinite ease-in-out;
							}

							.videoGif::after {
								right: 200%;
								animation: videoGif 0.6s 0.4s infinite ease-in-out;
							}

							.videoGif::before {
								left: 200%;
								animation: videoGif 0.6s 0s infinite ease-in-out;
							}

							.videoGif::after,
							.videoGif::before {
								width: 100%;
								height: 100%;
								content: '';
								position: absolute;
								bottom: 0;
								background-color: var(--color);
								transform-origin: bottom;
							}
							@keyframes videoGif {
								0%,
								100% {
									transform: scaleY(1);
								}
								50% {
									transform: scaleY(0.6);
								}
							}
						}
						text {
							font-size: 20upx;
						}
					}
				}

				.right {
					margin: 0 26upx;

					.top {
						margin: 22upx 0 56upx;
						display: flex;

						.title {
							font-size: 28upx;
							font-weight: bold;
							width: 224upx;
						}

						.button {
							border: 1upx solid $mainColor;
							color: $mainColor;
							text-align: center;
							line-height: 48upx;
							width: 128upx;
							height: 48upx;
							font-size: 24upx;
							border-radius: 28upx;
						}
					}

					.bottom {
						display: flex;

						image {
							width: 112upx;
							height: 112upx;
							border-radius: 10upx;
							margin: 0 14upx 0 0;
						}
					}
				}
			}

			.saleBox {
				margin: 20upx 0 20upx 0;
				padding: 0 0 20upx;
				background: linear-gradient(360deg, rgba(255, 231, 234, 1) 0%, rgba(255, 163, 180, 1) 100%);
				border-radius: 10upx;
				.title {
					box-sizing: border-box;
					padding: 32upx 0 30upx;
					display: flex;
					align-items: center;
					justify-content: center;
					color: #fff;
					font-size: 32upx;
					font-weight: bold;

					image {
						width: 60upx;
						height: 30upx;
						margin: 0 12upx;
					}
				}
				.contentBox {
					.good {
						margin: 0 26upx 16upx;
						width: 660upx;
						height: 240upx;
						background-color: #fff;
						border-radius: 10px;
						display: flex;

						.left {
							width: 50%;
							background-color: #FFFDF5;
							text-align: center;

							image {
								margin: 20upx 0 0 0;
								height: 200upx;
								width: 200upx;
							}
						}

						.right {
							text-align: center;
							width: 50%;
							display: flex;
							justify-content: space-between;
							flex-direction: column;
							padding: 20upx 0;
							.name {
								margin: 0 10upx 0;
								font-size: 26upx;
								overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 2;
								-webkit-box-orient: vertical;
							}

							.price {
								font-size: 32upx;
								color: $redColor;
								text {
									font-size: 20upx;
									font-family: none;
								}
							}
							.buy {
								position: relative;
								margin: 20upx auto 0;
								height: 34upx;
								width: 184upx;
								view {
									font-size: 24upx;
									color: #fff;
									height: 34upx;
									line-height: 34upx;
									text-align: center;
									width: 184upx;
									position: absolute;
									z-index: 1;
								}
								image {
									left: 0;
									position: absolute;
									width: 184upx;
									height: 34upx;
								}
							}
						}
					}
				}
			}
			.collectBox {
				background: linear-gradient(360deg, rgba(242, 253, 255, 1) 0%, rgba(158, 228, 238, 1) 100%);
			}
		}
		.goodsBox {
			border-radius: 20upx 20upx 0 0;
			background-color: #fff;
			.goodsLine {
				/* #ifndef APP-PLUS */
				position: sticky;
				top: 100upx;
				padding: 20upx 0 20upx 0;
				/* #endif */
				/* #ifdef APP-PLUS */
				position: sticky;
				top: var(--status-bar-height);
				padding: 25upx 0 30upx 0;
				/* #endif */
				z-index: 200;
				background-color: #fff;
				display: flex;
				align-items: center;
				.item {
					text-align: center;
					width: 20%;
					font-size: 32upx;
					height: 50upx;
					display: flex;
					align-items: center;
					justify-content: center;

					image {
						width: 30upx;
						height: 30upx;
					}
				}

				.active {
					color: $mainColor;
					font-weight: bold;
					position: relative;

					.uni-icons {
						position: absolute;
						right: 20upx;
						top: 50%;
						transform: translateY(-40%);
					}

					view {
						bottom: -10upx;
						left: 50%;
						transform: translateX(-50%);
						position: absolute;
						display: inline-block;
						height: 5upx;
						width: 54upx;
						background-color: $mainColor;
					}
				}
			}

			.listBox {
				.content {
					padding: 0 20upx;
					height: 280upx;
					display: flex;
					align-items: center;
					.logo {
						width: 250upx;
						height: 250upx;
						margin: 0 20upx 0 0;
						.tip{
							background:linear-gradient(270deg,rgba(149,241,255,1) 0%,rgba(66,203,223,1) 100%);
							border-radius:10upx 0 10upx 0;
							font-size:24upx;
							position: absolute;
							z-index: 10;
							color: #fff;
							padding: 0 10upx;
						}
						.tip2{
							 background:linear-gradient(270deg,rgba(172,202,255,1) 0%,rgba(112,165,255,1) 100%);
						}
						.tip3{
							background:linear-gradient(270deg,rgba(255,199,5,1) 0%,rgba(255,150,2,1) 100%);
						}
						.tip4{
							background:linear-gradient(270deg,rgba(26,255,163,1) 0%,rgba(45,193,132,1) 100%);
						}
						.tip5{
							background:linear-gradient(270deg,rgba(255,227,69,1) 0%,rgba(255,186,25,1) 100%);
						}
						.tip6{
							background:linear-gradient(270deg,rgba(193,172,255,1) 0%,rgba(164,112,255,1) 100%);
						}
						.tip7{
							background:linear-gradient(270deg,rgba(255,108,142,1) 0%,rgba(229,15,65,1) 100%);
						}
						.tip8{
							background:linear-gradient(270deg,rgba(255,157,149,1) 0%,rgba(240,97,85,1) 100%);
						}
						.tip9{
							background:linear-gradient(270deg,#ffa200 0%,#FF6700 100%);
						}
						image{
							width: 250upx;
							height: 250upx;
							border-radius: 10upx;
						}
					}
					.info {
						height: 280upx;
						border-bottom: 1upx solid #eeeeee;
						flex:1;
						display: flex;
						justify-content: space-between;
						flex-direction: column;
						padding: 20upx 0;
						box-sizing: border-box;
						.name {
							font-size: 28upx;
							overflow: hidden;
							text-overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.price {
							margin: 10upx 0 10upx 0;
							color: $redColor;
							font-size: 32upx;
							font-weight: bold;
							display: flex;
							align-items: center;
							text {
								margin: 0 2upx 0 0;
							}
							view{
								font-size: 20upx;
								color: #999;
								font-weight: normal;
								margin: 2upx 0 0 10upx;
							}
						}
						.number {
							position: relative;
							color: #999999;
							font-size: 22upx;
							text {
								margin: 0 10upx 0 0;
							}
							image {
								right: 20upx;
								top: 6upx;
								position: absolute;
								width: 30upx;
								height: 30upx;
							}
						}
					}
					&:last-child{
						.info{
							border-color: #fff;
						}
					}
				}
			}

			.listBox2 {
				margin: 0 20upx;
				display: flex;
				justify-content: space-between;
				flex-wrap: wrap;
				.content {
					border: 1upx solid #ddd;
					width: 346upx;
					margin: 0 0 25upx 0;
					border-radius: 10upx;
					padding: 0 0 10upx;
					box-sizing: border-box;
					overflow: hidden;
					.logo {
						width: 342upx;
						height: 342upx;
						border-radius: 10upx;
						.tip{
							background:linear-gradient(270deg,rgba(149,241,255,1) 0%,rgba(66,203,223,1) 100%);
							border-radius:10upx 0 10upx 0;
							font-size:24upx;
							position: absolute;
							z-index: 10;
							color: #fff;
							padding: 0 10upx;
						}
						.tip2{
							 background:linear-gradient(270deg,rgba(172,202,255,1) 0%,rgba(112,165,255,1) 100%);
						}
						.tip3{
							background:linear-gradient(270deg,rgba(255,199,5,1) 0%,rgba(255,150,2,1) 100%);
						}
						.tip4{
							background:linear-gradient(270deg,rgba(26,255,163,1) 0%,rgba(45,193,132,1) 100%);
						}
						.tip5{
							background:linear-gradient(270deg,rgba(255,227,69,1) 0%,rgba(255,186,25,1) 100%);
						}
						.tip6{
							background:linear-gradient(270deg,rgba(193,172,255,1) 0%,rgba(164,112,255,1) 100%);
						}
						.tip7{
							background:linear-gradient(270deg,rgba(255,108,142,1) 0%,rgba(229,15,65,1) 100%);
						}
						.tip8{
							background:linear-gradient(270deg,rgba(255,157,149,1) 0%,rgba(240,97,85,1) 100%);
						}
						.tip9{
							background:linear-gradient(270deg,#ffa200 0%,#FF6700 100%);
						}
						image{
							width: 342upx;
							height: 342upx;
							border: 1px solid red;
						}
					}
					.info {
						margin: 0 10upx 0;
						padding: 0 0 10upx;
						.name {
							font-size: 28upx;
							overflow: hidden;
							text-overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 1;
							-webkit-box-orient: vertical;
						}

						.price {
							margin: 5upx 0 8upx;
							color: $redColor;
							font-size: 24upx;
							font-weight: bold;
							display: flex;
							align-items: center;
							text {
								margin: 0 2upx 0 0;
							}
							view{
								font-size: 20upx;
								color: #999;
								font-weight: normal;
								margin: 0 0 0 10upx;
							}
						}

						.number {
							position: relative;
							color: #999999;
							font-size: 22upx;
							text {
								margin: 0 10upx 0 0;
							}

							image {
								right: 10upx;
								position: absolute;
								width: 30upx;
								height: 30upx;
							}
						}
					}
				}

			}
		}

		.activityBox {
			border-radius: 20upx;
			background-color: #fff;
			padding: 0 0 26upx 0;
			.activityTitle {
				box-sizing: border-box;
				padding: 32upx 0 30upx;
				display: flex;
				align-items: center;
				justify-content: center;
				font-size: 32upx;
				font-weight: bold;
				image {
					width: 60upx;
					height: 30upx;
					margin: 0 12upx;
				}
			}
			.couponBox {
				margin: 0 20upx;
				.content {
					margin: 0 0 16upx 0;
					height: 228upx;
					display: flex;
					.left {
						width: 272upx;
						color: #fff;
						text-align: center;
						position: relative;
						view:first-child {
							z-index: 1;
							width: 272upx;
							position: absolute;
							top: 40upx;
							font-size: 31upx;
							text {
								font-size: 67upx;
								margin: 0 0 0 10upx;
							}
						}
						view:nth-child(2) {
							width: 272upx;
							z-index: 1;
							position: absolute;
							font-size: 24upx;
							top:140upx;
						}
						.background {
							top: 0;
							left: 0;
							position: absolute;
							height: 228upx;
							width: 272upx;
						}
					}
					.right {
						box-shadow: 0 0 10upx 0 rgba(75, 17, 17, 0.06);
						width: 444upx;
						background-color: #fff;
						padding: 0 18upx 0;
						box-sizing: border-box;
						.titleBox {
							padding: 20upx 0 0 0;
							height: 130upx;
							font-size: 26upx;
							text:first-child {
								vertical-align: middle;
								width: 78upx;
								height: 30upx;
								line-height: 30upx;
								background-color: #FF3F49;
								border-radius: 6upx;
								color: #fff;
								font-size: 20upx;
								text-align: center;
								display: inline-block;
								margin: 0 10upx 0 0;
							}
						}
						.bottom {
							display: flex;
							align-items: center;
							justify-content: space-between;
							.time {
								font-size: 18upx;
								color: #999999;
							}
							.button {
								width: 140upx;
								height: 50upx;
								background: #bbb;
								border-radius: 25upx;
								color: #fff;
								font-size: 24upx;
								text-align: center;
								line-height: 50upx;
							}
							.active{
								background: linear-gradient(270deg, rgba(255, 50, 62, 1) 0%, rgba(255, 113, 120, 1) 100%);
							}
							.before {
								background: #fff;
								border: 1upx solid #FF3F49;
								color: #FF3F49;
							}
						}
					}
				}
			}
		}

		.cateBox {
			background-color: #fff;
			position: absolute;
			z-index: 100;
			/* #ifndef APP-PLUS */
			top: 240upx;
			/* #endif */
			/* #ifdef APP-PLUS */
			top: calc(240upx + var(--status-bar-height));
			/* #endif */
			bottom: 0;
			width: 100%;
			display: flex;
			.leftBox {
				border-radius: 10upx 0 0 0;
				width: 224upx;
				position: absolute;
				top: 0;
				/* #ifndef APP-PLUS */
				bottom:100upx;
				/* #endif */
				/* #ifdef APP-PLUS */
				bottom: calc(100upx + var(--status-bar-height));
				/* #endif */
				left: 20upx;
				background-color: #F8F8F8;
				.leftContent {
					position: relative;
					height: 100upx;
					display: flex;
					align-items: center;
					justify-content: center;
					color: #999;
					font-size: 28upx;
					font-weight: bold;
					&.active {
						color: #333333;
						background: #fff;
						&:before {
							content: '';
							position: absolute;
							left: 0;
							top: 50%;
							transform: translateY(-50%);
							height: 44upx;
							width: 6upx;
							background-color: $mainColor;
						}
					}
				}

				.leftContent:first-child {
					border-radius: 10upx 0 0 0;
				}
			}

			.rightBox {
				padding: 20upx 0 0 0;
				border-radius: 0 10upx 0 0;
				background-color: #fff;
				position: absolute;
				top: 0;
				/* #ifndef APP-PLUS */
				bottom:100upx;
				/* #endif */
				/* #ifdef APP-PLUS */
				bottom: calc(100upx + var(--status-bar-height));
				/* #endif */
				left: 242upx;
				width: 486upx;
				.rightBox2 {
					margin: 0 0 0 10upx;
					.rightContent {
						background-color: #fff;
						display: flex;
						align-items: center;
						height: 180upx;
						.logo {
							border-radius: 10upx;
							width: 160upx;
							height: 160upx;
						}
						.info{
							height: 180upx;
							flex:1;
							margin: 0 0 0 16upx;
							display: flex;
							justify-content: space-between;
							flex-direction: column;
							padding: 20upx 0;
							box-sizing: border-box;
							border-bottom: 1upx solid #eee;
							word-break: break-all;
							.title {
								font-size: 26upx;
								margin: 0 0 20upx 0;
								overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 2;
								-webkit-box-orient: vertical;
							}
							.priceLine{
								color: $redColor;
								font-size: 24upx;
								display: flex;
								align-items: center;
								justify-content: space-between;
								image {
									width: 28upx;
									height: 28upx;
								}
								view{
									width:30%;
								}
								view:nth-child(2){
									color:#ccc;
									text-decoration: line-through;
								}
							}
							.price{
								color: $redColor;
								font-size: 24upx;
								display: flex;
								align-items: center;
								justify-content: space-between;
								image {
									width: 28upx;
									height: 28upx;
								}
							}
						}
					}
				}
			}
		}

		.empty {
			text-align: center;
			image {
				width: 116upx;
				height: 116upx;
				margin: 300upx 0 0 0;
			}

			.first {
				margin: 40upx 0 12upx;
				font-size: 28upx;
			}
		}
		.empty2{
			image{
				margin: 220upx 0 0 0;
			}
		}

		.bottomContainer {
			height: 100upx;
			z-index: 300;
			.item {
				text-align: center;
				width: 25%;
				font-size: 20upx;

				image {
					margin: 16upx 0 10upx 0;
					height: 40upx;
					width: 40upx;
				}

				view {
					margin: -10upx 0 0 0;
				}

				.active {
					color: $mainColor;
				}
			}
		}
		.addPopup {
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
