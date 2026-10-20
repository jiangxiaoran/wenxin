<template>
	<view class="container">
		<view class="homeBox" v-if="tab==0">
			<view class="topBox" :style="{backgroundImage:'url(' + shop_bg + ')'}">
				<!-- #ifndef MP-WEIXIN -->
				<uni-icons type="back" size="24" class="back" @click="jump('/user/user')" v-if="self"/>
				<!-- #endif -->
				<view class="center" @click="jump('/shop/search?id='+id)"><uni-icons type="search" color="#fff"/>店铺内搜索</view>
				<!-- #ifndef MP-WEIXIN -->
				<image src="/static/icon/share.png" @click="share"/>
				<!-- #endif -->
			</view>
			<view class="store" :style="{backgroundImage:'url(' + shop_bg + ')'}">
				<view class="left">
					<image :src="store.store_logo" mode="aspectFill"/>
					<view class="info" v-if="store.store_name"><view class="xzw_word1">{{store.store_name}}</view></view>
				</view>
				<view class="xzwBtn_dark" v-if="self" @click="$refs.addPop.open()">添加商品</view>
			</view>
			<xzw-tab :tabs="array" v-model="current" @change="changeCurrent" bgColor="#f8f8f8" activeColor="#333" lineScale="0.2" v-if="self"/>
			<view class="emptyBox" v-if="records==0">
				<image :src="emptyImg"/>
				<text>这里没有商品哦~</text>
				<view class="xzwBtn_dark" @click="$refs.addPop.open()" v-if="current==0&self">立即添加</view>
			</view>
			<view class="goodsBox">
				<view v-for="(item,index) in list" :key="index" class="good">
					<image :src="toImgSize(item.base.product_image,300)" mode="aspectFill" class="logo" @click="goUrl(item.product_id)"/>
					<view class="info">
						<view class="xzw_word2">{{item.base.product_name}}</view>
						<view class="bottom">
							<view class="price"><view>¥</view><text>{{item.micro_product_unit_price}}</text></view>
							<view class="xzwBtn_light" @click="upProduct(item.id,index)" v-if="item.micro_product_state==1&self">上架</view>
							<view class="xzwBtn_light" @click="downProduct(item.id,index)" v-if="item.micro_product_state!=1&self">下架</view>
						</view>
					</view>
				</view>
			</view>
		</view>
		
		<view class="carBox" v-if="tab==1">
			<view class="carHeader"><view class="left">购物车</view><view class="right" v-if="carNum>0"><text @click="editStatus=!editStatus">{{editStatus?'完成':'编辑'}}</text></view></view>
			<view class="goods" v-for="(item,index) in carList" :key="index">
				<uni-swipe-action>
					<uni-swipe-action-item :options="options" class='shopGoods' v-for="(item2,index2) in item.items" :key="index2" @click="goodClick(item2.cart_id)">
						<view class="goodsInfo">
							<image src="/static/icon/select_after.png" v-if="item2.cart_select==1" @click="shopSelect(item2.cart_select,item2.cart_id,2)" />
							<image src="/static/icon/select_before.png" v-if="item2.cart_select===0&&item2.is_on_sale" @click="shopSelect(item2.cart_select,item2.cart_id,2)" />
							<image src="/static/icon/select_before.png" v-if="item2.cart_select===0&&!item2.is_on_sale"/>
							<image :src="toImgSize(item2.product_image,200)" @click="jump('/goods/detail?is_mp=1&item_id='+item2.item_id)" class="goodImage" mode="aspectFill" />
							<view class="right">
								<view class='name'>{{item2.product_name}}</view>									
								<view class="spec_name">{{item2.item_spec_name}}</view>								
								<view class="middle" v-if="!item2.is_on_sale">
									<view class="status">已下架</view>
								</view>
								<view class="middle" v-if="item2.pulse_reduction.length>0&&item2.pulse_reduction[0].reduceMoney>0">
									<view class="status status2">满减</view>
									<text v-if="item2.pulse_reduction[0].reduceMoney>0">-{{item2.pulse_reduction[0].reduceMoney}}元</text>
								</view>									
								<view class="price">
									<view class="sub"><text>¥</text>{{item2.item_sale_price.toFixed(2)}}</view>
									<xzw-numberBox :value="item2.cart_quantity" :min="1" :max="item2.buy_limit" @change="change" :ID="item2.cart_id" />
								</view>
							</view>
						</view>
					</uni-swipe-action-item>
				</uni-swipe-action>
			</view>
			<view class="empty" v-if="carNum==0">
				<image src="/static/icon/car.png" />
				<view>购物车还是空的哦～</view>
			</view>
		</view>
		
		<view class="myBox" v-if="tab==2">
			<view class="headerBox">
				<image src="/static/icon/set4.png"  @click="navTo('/user/set')" class="set"/>
				<!-- #ifdef APP-PLUS -->
				<view class="title">我的</view>
				<!-- #endif -->
				<view class="right">
					<image src="/static/icon/message6.png"  @click="navTo('/user/message')"/>
					<text v-if="number>0" :class="{num:number<10}">{{number}}</text>
				</view>
			</view>
			<view class="pearsonBox" v-if="loginStatus==1" @click="jump('/index/login?type=1')">
				<image src="/static/icon/header.png" mode="aspectFill" class="face"/>
				<view class="info">
					<view>游客</view>
				</view>
			</view>
			<view class="pearsonBox" v-if="loginStatus==2" @click="navTo('/user/userInfo')">
				<xzw-imgcache :src="toImgSize(member_info.user_avator)" class="face" mode="aspectFill"/>
				<view class="info">
					<view>{{member_info.user_nickname}}</view>
					<view>编辑个人资料<uni-icons type="forward" size="10"/></view>
				</view>
			</view>
			<view class="orderBox">
				<view class="title">我的订单<text v-if="!self" @click="navTo('/shop/userOrder')">查看全部</text></view>
				<view class="line" v-if="self">
					<view class="cont" @click="navTo('/shop/shopOrder?id=0')">
						<image src="/static/shop/order_all.png" mode="aspectFit"/><view>全部订单</view><text v-if="all_num>0">{{all_num}}</text>
					</view>
					<view class="cont" @click="navTo('/shop/shopOrder?id=1')">
						<image src="/static/icon/daifukuan.png" mode="aspectFit"/><view>待结算</view><text v-if="unsettled_num>0">{{unsettled_num}}</text>
					</view>
					<view class="cont" @click="navTo('/shop/shopOrder?id=2')">
						<image src="/static/shop/order_finish.png" mode="aspectFit"/><view>已完成</view><text v-if="settled_num>0">{{settled_num}}</text>
					</view>
				</view>
				<view class="line" v-if="!self">
					<view class="cont" @click="navTo('/shop/userOrder?id=1')">
						<image src="/static/shop/order_all.png" mode="aspectFit"/><view>待付款</view><text v-if="waitPay>0">{{waitPay}}</text>
					</view>
					<view class="cont" @click="navTo('/shop/userOrder?id=2')">
						<image src="/static/icon/daifahuo.png" mode="aspectFit"/><view>待发货</view><text v-if="waitSend>0">{{waitSend}}</text>
					</view>
					<view class="cont" @click="navTo('/shop/userOrder?id=3')">
						<image src="/static/icon/daishouhuo.png" mode="aspectFit"/><view>待收货</view><text v-if="waitReceipt>0">{{waitReceipt}}</text>
					</view>
					<view class="cont" @click="navTo('/order/evaluateList?is_mp=1')">
						<image src="/static/icon/pingjia.png" mode="aspectFit"/><view>待评价</view><text v-if="waitEvaluate>0">{{waitEvaluate}}</text>
					</view>
					<view class="cont" @click="navTo('/order/return?is_mp=1')">
						<image src="/static/icon/return.png" mode="aspectFit"/><view>退换/售后</view><text v-if="reback>0">{{reback}}</text>
					</view>
				</view>
			</view>
			<view class="item" @click="navTo('/shop/commission')" v-if="self"><view class="left"><image src="/static/shop/money.png" mode="aspectFit"/>佣金收入</view><uni-icons type="forward" size="10" color="#99"/></view>
			<view class="item" @click="$refs.confirmPopup.show()"><view class="left"><image src="/static/shop/clear.png" mode="aspectFit"/>清除缓存</view><uni-icons type="forward" size="10" color="#99"/></view>
		</view>
		
		<view class="bottomBlock">
			<view class="carBottom" v-if="carNum>0&&tab==1">
				<view class='left' @click="shopSelect(allSellect,goodsArr,3)">
					<image src="/static/icon/select_after.png" v-if="allSellect==1"/>
					<image src="/static/icon/select_before.png" v-if="allSellect==0"/>
					<text>全选</text>
				</view>
				<view class='right_finish' v-if="editStatus">
					<text class="xzwBtn" @click="deleteAll()">删除</text>
				</view>
				<view class='right_edit' v-if="!editStatus">
					<text>合计：</text>
					<text class="total">¥{{money}}</text>
					<text class="xzwBtn" @click="toPay(cartArr)">去结算</text>
				</view>
			</view>
			<view class="bottomTab">
				<view class="item" @click="changeTab(0)" :class="{active:tab==0}">
					<image :src="tab==0?'/static/shop/home_active.png':'/static/shop/home.png'" mode="widthFix"/>
					<view>全部商品</view>
				</view>
				<view class="item"  @click="changeTab(1)" :class="{active:tab==1}" v-if="!self">
					<image :src="tab==1?'/static/icon/car4.png':'/static/icon/car2.png'" mode="widthFix"/>
					<view>购物车</view>
				</view>
				<view class="item"  @click="changeTab(2)" :class="{active:tab==2}">
					<image :src="tab==2?'/static/shop/my_active.png':'/static/shop/my.png'" mode="widthFix"/>
					<view>我的</view>
				</view>
			</view>
		</view>
		<view class="mask" v-if="iswMask" @touchmove.prevent></view>
		<uni-popup type="center" ref="addPop">
			<view class="addBox">
				<view class="title">添加商品</view>
				<view class="options">
					<view class="cont" @click="goGood(1)">
						<view class="text_center"><image src="/static/shop/store2.png" mode="heightFix"/></view>
						<text>找店铺</text>
					</view>
					<view class="cont" @click="goGood(2)">
						<view class="text_center"><image src="/static/shop/good.png" mode="heightFix"/></view>
						<text>找商品</text>
					</view>
				</view>
				<view class="xzwBtn_dark" @click="$refs.addPop.close()">返回</view>
			</view>
		</uni-popup>
		<!-- #ifdef H5 -->
		<uni-popup type="top" ref="shareWxPopup">
			<view class="shareWxPopup" @click="$refs.shareWxPopup.close()">
				<image :src="staticPath+'/static/icon/wx_share.png'"/>
			</view>
		</uni-popup>
		<!-- #endif -->
		<uni-load-more :status="more" v-if="records>0&tab==0"/>
		<xzw-centerPopup ref="confirmPopup" title="确定要清除缓存?" @confirmClick="confirmClick"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				shop_bg:'',
				emptyImg:'',
				current:0,
				tab:0,
				array:['全部','售卖中','仓库'],
				records:-1 ,
				number:0,
				loginStatus:0,
				member_info:{},
				id:'',
				list:[],
				page:1,
				total:1,
				more:'',
				store:{},
				self:false,
				goodItem:{
					base:{}
				},
				goodIndex:'',
				newPrice:'',
				all_num:0,
				unsettled_num:0,
				settled_num:0,
				waitPay: 0,
				waitSend: 0,
				waitReceipt: 0,
				waitEvaluate: 0,
				reback: 0,
				shareLink:'',
				iswMask:false,
				carNum:-1,
				editStatus:false,
				carList:[],
				money:0,
				selectArr:[],
				selectItemArr:[],
				cartArr:[],
				allSellect:false,
				title:'',
				options: [{
					text: '删除',
					style: {
						backgroundColor: ''
					}
				}]
			}
		},
		// #ifdef MP-WEIXIN
		 onShareAppMessage(res) {
			return {
				title:this.store.store_name,
				path: this.shareLink,
				imageUrl:this.store.store_logo
			}
		 },
		 onShareTimeline(res) {
		 	return {
				title:this.store.store_name,
				path: this.shareLink,
				imageUrl:this.store.store_logo
		 	}
		 },
		 // #endif
		methods: {
			share(){
				// #ifdef APP-PLUS
				uni.share({
					provider: "weixin",
					scene: "WXSceneSession",
					type: 0,
					href: this.localUrl+this.shareLink,
					title: this.baseName,
					summary: this.store.store_name,
					imageUrl: this.store.store_logo
				});
				// #endif
				// #ifdef H5
				if (window.navigator.userAgent.toLowerCase().match(/MicroMessenger/i) == 'micromessenger') {
					this.$refs.shareWxPopup.open()
				}else{
					this.$copy(this.localUrl+this.shareLink)
					this.toast('复制链接成功，分享给好友吧','success')
				}
				// #endif
			},
			changeTab(e){
				this.tab=e
				if(e==0){
					
				}else if(e==1){
					if (this.$state.hasLogin) {
						this.getCarList()
					}else{
						this.carNum=0
					}
				}else{
					if (this.$state.hasLogin) {
						if(this.self){
							this.getOrder(1)
						}else{
							this.getOrder(2)
						}
					}
				}
			},
			confirmClick() {
				this.$refs.confirmPopup.hidden()
				var shopId=uni.getStorageSync('shopId')
				var invite=uni.getStorageSync('invite')
				if(this.$state.hasLogin){
					uni.clearStorage()
					this.toast('清除缓存成功')
					this.$login(this.member_info)
					if(!this.self){
						uni.setStorageSync('shopId',shopId)
						uni.setStorageSync('micro_store_id',this.store.store_id.toString())
					}
				}else{
					if(invite==''){
						uni.clearStorage()
						this.toast('清除缓存成功')
					}else{
						uni.clearStorage()
						this.toast('清除缓存成功')
						uni.setStorageSync('invite',invite)
					}
				}
			},
			goGood(e){
				this.$refs.addPop.close()
				if(e==1){
					this.jump('/shop/storeList')
				}else{
					this.jump('/shop/goods')
				}
			},
			goUrl(product_id,mp_id){
				if(this.self){
					this.jump('/goods/detail?product_id='+product_id)
				}else{
					this.jump('/goods/detail?is_mp=1&product_id='+product_id)
				}
			},
			upProduct(id,index){
				this.$post('index.php?ctl=Micro_Store&met=upProduct&typ=json',{
					mp_id:id
				}).then(res => {
					this.toast(res.msg)
					if(res.status==200){
						this.list[index].micro_product_state=2
						this.list.splice(0,0)
					}
				})
			},
			downProduct(id,index){
				this.$post('index.php?ctl=Micro_Store&met=downProduct&typ=json',{
					mp_id:id
				}).then(res => {
					this.toast(res.msg,true)
					if(res.status==200){
						this.list[index].micro_product_state=1
						this.list.splice(0,0)
					}
				})
			},
			getOrder(e){
				this.$get(e==1?'index.php?ctl=Micro_Store&met=getOrderNum&typ=json':'index.php?ctl=User_Account&met=overview&typ=json&is_mp=1')
				.then(res => {
					if(res.status==200){
						if(e==1){
							this.all_num = res.data.all_num>99?'99':res.data.all_num
							this.unsettled_num = res.data.unsettled_num>99?'99':res.data.unsettled_num
							this.settled_num = res.data.settled_num>99?'99':res.data.settled_num
						}else{
							this.waitPay = res.data.wait_pay>99?'99':res.data.wait_pay
							this.waitSend = res.data.wait_shippind>99?'99':res.data.wait_shippind
							this.waitReceipt = res.data.shipped>99?'99':res.data.shipped
							this.waitEvaluate = res.data.finish>99?'99':res.data.finish
							this.reback = res.data.order_return>99?'99':res.data.order_return
						}
					}else{
						this.toast(res.msg)
					}
				})
			},
			changeCurrent(e){
				this.current=e
				this.page=1
				this.records=1
				this.list=[]
				this.getList()
			},
			getUserInfo() {
				this.$get('index.php?ctl=Micro_Store&met=getMicroStoreInfo&typ=json',{
					user_id:this.id
				}).then(res => {
					if(res.status==200){
						if(res.data.micro.store_id){
							this.store=res.data.micro
							this.store.store_logo=this.toImgSize(this.store.store_logo)
							this.shareLink="/pages/shop/index?id="+this.id
							uni.setStorageSync('micro_store_id',res.data.micro.store_id.toString())
							// #ifdef H5
							var info={
								title:this.baseName,
								desc:this.store.store_name,
								link:this.shareLink,
								imgUrl:this.store.store_logo
							}
							this.wechatShare(info)
							// #endif
						}else{
							this.toast('小店不存在~')
							setTimeout(()=>{
								this.jump('/user/user')
							},1000)
						}
					}else{
						this.toast(res.msg)
					}
				})
			},
			getMessage(){
				this.$get('account.php?mdu=sns&ctl=User_Message&met=getMsgCount&typ=json')
				.then(res => {
					this.number = res.data.num>99?99:res.data.num
				})
			},
			getList(e){
				var data={
					page:this.page
				}
				if(e==1){
					data.page=1
					this.more="no"
				}else{
					this.more="loading"
				}
				if(this.self){
					data.state=this.current==1?2:this.current==2?1:''
				}else{
					data.user_id=this.id
				}
				this.$get(
					this.self?'index.php?ctl=Micro_Store&met=microProductManageLists&typ=json':'index.php?ctl=Micro_Store&met=getMicroProductManageLists&typ=json',
					data
				).then(res => {
					if(e==1){
						this.list=res.data.items
					}else{
						this.list=this.list.concat(res.data.items)
					}
					this.records=res.data.records
					this.total=res.data.total
					if(this.page==this.total||this.total==0){
						this.more="no"
					}else{
						this.more="more"
					}
				})
			},
			getCarList() {
				this.goodsArr = []
				this.$get('index.php?ctl=Cart&met=lists&typ=json',{
					is_mp:1,
					micro_store_id:this.id
				}).then(res => {
					this.carList = res.data.items
					this.carNum = this.carList.length
					if (this.carNum > 0) {
						this.money = res.data.orderSelMoneyAmount.toFixed(2)
						this.selectArr = []
						this.selectItemArr = []
						this.cartArr = []
						this.allSellect = res.data.cart_select
						for (let i in this.carList) {
							for (let j in  this.carList[i].items) {
								this.goodsArr.push(this.carList[i].items[j].cart_id)
								if (this.carList[i].items[j].cart_select == 1) {
									this.selectArr.push(this.carList[i].items[j].cart_id)
									this.selectItemArr.push(this.carList[i].items[j].item_id)
									this.cartArr.push(this.carList[i].items[j].item_id + '|' + this.carList[i].items[j].cart_quantity)
								}
							}
						}
					}
					this.recShow = true
				})
			},
			goodClick(cart_id) {	
				this.$post('index.php?ctl=Cart&met=remove&typ=json', {
					cart_id: cart_id
				}).then(res => {
					if (res.status == 200) {
						this.getCarList()
						this.toast('删除成功')
						uni.pageScrollTo({
							scrollTop: 0,
							duration: 0
						})
					} else {
						this.toast(res.msg)
					}
				})
			},
			change(e) {
				this.iswMask = true
				if (e.value < 1) {
					var number = 1
				} else if (e.value > e.max) {
					var number = e.value
				} else {
					number = e.value
				}
				setTimeout(() => {
					this.iswMask = false
				}, 800);
				this.$post('index.php?typ=json&ctl=Cart&met=editQuantity', {
					cart_quantity: number,
					cart_id: e.id,
					is_mp:1,
					micro_store_id:this.id
				}).then(res => {
					if (res.status == 200) {
						this.money = res.data.orderSelMoneyAmount.toFixed(2)
						this.cartArr=[]
						for (var i in res.data.items) {
							for (var j in res.data.items[i].items) {
								this.cartArr.push(res.data.items[i].items[j].item_id + '|' + res.data.items[i].items[j].cart_quantity)
							}
						}
						this.carList = res.data.items
					}else{
						this.toast(res.msg)
					}
				})
			},
			toPay(cartArr) {
				if (cartArr.length > 0) {
					this.navTo('/order/orderConfirm?is_mp=1&ifcart=1&cart_id=' + cartArr)
				} else {
					this.toast('请选择商品')
				}
			},
			shopSelect(select, id, index) {
				if (select == 0) {
					var select = 1
				} else {
					var select = 0
				}
				if (index == 1) {
					var data = {
						cart_select: select,
						store_id: id
					}
				} else {
					var data = {
						cart_select: select,
						cart_id: id
					}
				}
				this.$post('index.php?ctl=Cart&met=sel&typ=json', data)
				.then(res => {
					if (res.status == 200) {
						this.getCarList()
					}
				})
			},
			deleteAll() {
				if (this.selectArr.length == 0) {
					this.toast('请选择要删除的商品')
				} else {
					this.$get('index.php?typ=json&ctl=Cart&met=remove', {
						cart_id: this.selectArr.toString()
					}).then(res => {
						if (res.status == 200) {
							this.getCarList()
							uni.pageScrollTo({
								scrollTop: 0,
								duration: 0
							})
						}
					})
				}
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getList()
			}
		},
		onShow() {
			this.getList(1)
			if (this.$state.hasLogin) {
				this.member_info=this.$state.userInfo
				this.loginStatus=2
			}
			if(this.tab==3){
				if (this.$state.hasLogin) {
					if(this.self){
						this.getOrder(1)
					}else{
						this.getOrder(2)
					}
				}
			}
		},
		onLoad(e) {
			this.emptyImg=this.staticPath+'/static/shop/emptyImg.png'
			this.shop_bg=this.staticPath+'/static/shop/shop_bg.png'
			if (e.id>0) {
				if(!this.$state.hasLogin){
					uni.setStorage({
						key: "invite",
						data: e.id
					})
				}
			}
			if (this.$state.hasLogin) {
				this.member_info=this.$state.userInfo
				this.loginStatus=2
				if(e.id){
					this.id=e.id
					if(this.member_info.id==e.id){
						this.self=true
					}else{
						this.self=false
					}
				}else{
					this.self=true
					this.id=this.member_info.id
				}
				this.options[0].style.backgroundColor=this.$mainColor
			}else{
				this.ifParam(e)
				this.id=e.id
				this.self=false
				this.loginStatus=1
				this.member_info = {}
			}
			if(!this.self){
				uni.setStorageSync('shopId',this.id)
			}
			this.getUserInfo()
			if(e.tab==2){
				this.tab=2
				this.getOrder()
			}
		}
	}
</script>

<style lang="scss">
	.container{
		.homeBox{
			/* #ifdef APP-PLUS */
			padding: var(--status-bar-height) 0 110upx;
			/* #endif */
			/* #ifndef APP-PLUS */
			padding:0 0 110upx;
			/* #endif */
			.topBox{
				display: flex;
				align-items: center;
				justify-content: space-between;
				height: 100upx;
				position: fixed;
				width: 750upx;
				top:0;
				z-index: 100;
				/* #ifdef APP-PLUS */
				padding-top: var(--status-bar-height);
				/* #endif */
				.back{
					margin: 0 -10upx 0 10upx;
				}
				.center{
					margin: 0 30upx 0 20upx;
					flex:1;
					height: 60upx;
					background: rgba(0,0,0,0.26);
					border-radius: 30upx;
					display: flex;
					align-items: center;
					padding: 0 0 0 30upx;
					color: #fff;
					font-size: 24upx;
					.uni-icons{
						margin-right: 10upx;
					}
				}
				image{
					height: 38upx;
					width: 38upx;
					margin-right: 20upx;
				}
			}
			.store{
				height: 160upx;
				padding: 100upx 0 0;
				width: 750upx;
				display: flex;
				align-items: center;
				justify-content: space-between;
				.left{
					display: flex;
					align-items: center;
					image{
						height: 82upx;
						width: 82upx;
						border-radius: 4upx;
						margin:0 20upx;
					}
					.info{
						display: flex;
						align-items: center;
						view{
							font-size: 32upx;
							font-weight: bold;
						}
					}
				}
				.xzwBtn_dark{
					padding: 6upx 16upx;
					font-size: 26upx;
					margin-right: 20upx;
					border-radius: 30upx;
				}
			}
			.tabLine{
				position: sticky;
				z-index: 100;
				/* #ifdef APP-PLUS */
				top:calc(100upx + var(--status-bar-height));
				/* #endif */
				/* #ifndef APP-PLUS */
				top:100upx;
				/* #endif */
				padding: 0 0 10upx;
			}
			.goodsBox{
				display: flex;
				flex-wrap: wrap;
				padding: 10upx 19upx 0;
				.good{
					width: 346upx;
					background: #FFFFFF;
					border-radius: 20upx;
					padding: 29upx 29upx 16upx;
					box-sizing: border-box;
					margin: 0 20upx 20upx 0;
					display: flex;
					justify-content: space-between;
					flex-direction: column;
					&:nth-child(2n){
						margin: 0 0 20upx;
					}
					.logo{
						width: 288upx;
						height: 288upx;
						margin-bottom: 20upx;
					}
					.info{
						display: flex;
						justify-content: space-between;
						flex-direction: column;
						font-size: 28upx;
						flex:1;
						.bottom{
							color: $redColor;
							font-size: 24upx;
							display: flex;
							align-items: center;
							justify-content: space-between;
							margin-top: 6upx;
							.price{
								display: flex;
								align-items: center;
								text{
									font-size: 32upx;
								}
								image{
									height: 24upx;
									width: 24upx;
									margin-left: 10upx;
								}
							}
							.xzwBtn_light{
								width: 94upx;
								height: 48upx;
								border-radius: 10upx;
								font-size: 28upx;
							}
						}
					}
				}
			}
			.emptyBox {
				text-align: center;
				color: #999999;
				font-size: 26upx;
				image {
					width: 242upx;
					height: 170upx;
					margin: 30% 0 0;
				}
				text{
					margin: 16upx 0 46upx;
					display:block;
				}
				.xzwBtn_dark{
					width: 174upx;
					height: 50upx;
					border-radius: 25upx;
					margin: 0 auto;
				}
			}
		}
		.addBox{
			background: #fff;
			width: 586upx;
			padding: 50upx 64upx 56upx;
			box-sizing: border-box;
			text-align: center;
			border-radius: 20upx;
			.title{
				font-size: 32upx;
				font-weight: bold;
			}
			.options{
				display:flex;
				align-items: center;
				justify-content: space-between;
				margin: 42upx 36upx 62upx;
				.cont{
					font-size: 26upx;
					view{
						height: 128upx;
						width: 128upx;
						border-radius: 50%;
						background: #EEFFF4;
						margin-bottom: 16upx;
						image{
							height: 64upx;
							width: 64upx;
						}
					}
					&:nth-child(2){
						view{
							background: #EDF4FF;
						}
					}
				}
			}
			.xzwBtn_dark{
				width: 458upx;
				height: 60upx;
				border-radius: 44upx;
				font-size: 28upx;
			}
		}
		
		.carBox {
			height: 100vh;
			background-color: #fff;
			.carHeader{
				height: 80upx;
				background-color: #fff;
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 0 20upx;
				/* #ifdef APP-PLUS */
				padding-top: var(--status-bar-height);
				/* #endif */
				.left{
					font-size: 40upx;
				}
				.right{
					font-size: 28upx;
				}
			}
			.goods {
				background-color: #fff;
				padding: 10upx 0;
				.shopGoods {
					/* #ifdef MP-WEIXIN */
					border: 1upx solid transparent;
					/* #endif */					
					.goodsInfo {
						height: 216upx;
						display: flex;
						align-items: center;
						padding: 0 20upx;
						image {
							width: 44upx;
							height: 44upx;
						}
						.goodImage {
							margin: auto 22upx auto 20upx;
							width: 190upx;
							height: 190upx;
							border-radius: 10upx;
						}
						.right {
							height: 190upx;
							flex:1;
							display: flex;
							flex-flow: column;
							justify-content: space-between;
							.name {
								font-size: 28upx;
								overflow: hidden;
								text-overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 2;
								-webkit-box-orient: vertical;
							}
							.spec_name{
								font-size: 22upx;
								color: #999;
								overflow: hidden;
								text-overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 1;
								-webkit-box-orient: vertical;
							}
							.middle{
								display: flex;
								align-items: center;
								font-size: 24upx;
								.status{
									background-color:$mainColor;
									width: 75upx;
									height: 35upx;
									border-radius: 10upx;
									color: #fff;
									padding: 0 5upx;
									display: flex;
									align-items: center;
									justify-content: center;
								}
								.status2{
									width: 60upx;
								}
								text{
									color: $redColor;
									font-size: 24upx;
									margin: 0 0 0 10upx;
								}
							}
	
							.price {
								display: flex;
								justify-content: space-between;
								font-size: 32upx;
								text {
									margin: 0 5upx 0 0;
									font-size: 24upx;
								}
								.sub {
									color: $redColor;
									font-weight: bold;
								}
							}
						}
						
					}
				}
			}
			.empty {
				text-align: center;
				font-size: 24upx;
				color: #999999;
				image {
					width: 242upx;
					height: 102upx;
					margin: 50% 0 40upx 50upx;
				}
			}
		}

		.myBox{
			height: 100vh;
			background: #fff;
			.headerBox{
				height: 80upx;
				position: relative;
				font-size: 32upx;
				/* #ifdef APP-PLUS */
				padding-top: var(--status-bar-height);
				/* #endif */
				display: flex;
				align-items: center;
				justify-content: center;
				.set{
					position: absolute;
					left: 24upx;
					height: 38upx;
					width: 42upx;
				}
				.right{
					position: absolute;
					right: 32upx;
					image{
						height: 38upx;
						width: 38upx;
					}
					text{
						position: absolute;
						font-size: 16upx;
						text-align: center;
						height: 30upx;
						line-height: 30upx;
						padding: 0 4upx;
						right: -20upx;
						top:-10upx;
						background-color: $mainColor;
						color: #fff;
						border-radius: 50%;
					}
					.num{
						padding: 0;
						width: 30upx;
					}
				}
			}
			.pearsonBox{
				display: flex;
				align-items: center;
				margin: 0 26upx;
				height: 210upx;
				padding: 36upx 0 54upx;
				box-sizing: border-box;
				image{
					height: 120upx;
					width: 120upx;
					border-radius: 50%;
					box-shadow: 0 8upx 8upx rgba(0, 0, 0, 0.1);
					border: 4upx solid #FFFFFF;
				}
				.info{
					height: 90upx;
					display: flex;
					flex-direction: column;
					justify-content: center;
					flex:1;
					margin-left: 26upx;
					view:nth-child(1){
						font-size: 40upx;
						font-weight: bold;
					}
					view:nth-child(2){
						color: #999;
						font-size: 22upx;
						margin-top: 6upx;
					}
				}
			}
			.orderBox{
				background: #FFFFFF;
				box-shadow: 0 0 20upx 0 rgba(231,227,227,0.5);
				border-radius: 16upx;
				margin: 0 24upx 24upx;
				.title{
					font-size: 30upx;
					padding: 0 26upx;
					height: 92upx;
					line-height: 92upx;
					font-weight: bold;
					border-bottom: 1upx solid #eee;
					display: flex;
					align-items: center;
					justify-content: space-between;
					text{
						color: #999;
						font-size: 24upx;
						font-weight: normal;
					}
				}
				.line{
					display: flex;
					align-items: center;
					justify-content: space-between;
					height: 146upx;
					padding: 0 44upx;
					.cont{
						display: flex;
						flex-direction: column;
						align-items: center;
						justify-content: center;
						font-size: 22upx;
						position: relative;
						image{
							height: 40upx;
							width: 40upx;
							display: block;
							margin-bottom: 12upx;
						}
						view{
							width: 110upx;
							word-break: keep-all;
							text-align: center;
						}
						text{
							position: absolute;
							right: 10upx;
							top:-16upx;
							background-color: #fff;
							border: 1upx solid #333;
							border-radius: 50%;
							height: 30upx;
							font-size: 20upx;
							width: 30upx;
							min-width: 20upx;
							text-align: center;
							transform: scale(0.8);
						}
					}
				}
			}
			.item{
				display: flex;
				align-items: center;
				justify-content: space-between;
				height: 82upx;
				font-size: 30upx;
				margin: 0 48upx;
				.left{
					display: flex;
					align-items: center;
					image{
						height: 32upx;
						width: 32upx;
						margin-right: 28upx;
					}
				}
				.uni-icons{
					margin-top: 6upx;
				}
			}
		}
		.bottomBlock {
			z-index: 50;
			box-shadow: 0 -4upx 14upx 0 rgba(229, 229, 229, 0.5);
			padding-bottom: env(safe-area-inset-bottom);
			position: fixed;
			left: 0;
			right: 0;
			margin: 0 auto;
			bottom: 0;
			width: 750upx;
			background-color: #FFFFFF;
			.carBottom{
				display: flex;
				justify-content: space-between;
				background-color: #fff;
				font-size: 28upx;
				height: 100upx;
				.left {
					display: flex;
					align-items: center;
					image {
						width: 44upx;
						height: 44upx;
						margin: 0 12upx 0 20upx;
					}
				}
				.right_finish {
					display: flex;
					align-items: center;
					margin: 0 18upx 0 0;
					.xzwBtn {
						margin: auto 0;
						color: $mainColor;
						border: 1upx solid $mainColor;
						font-size: 32upx;
						border-radius: 40upx;
						width: 150upx;
						height: 60upx;
					}
				}
				.right_edit {
					display: flex;
					align-items: center;
					margin: 0 18upx 0 0;
					.total {
						color:$redColor;
						font-weight: bold;
						margin: 0 22upx 0 0;
					}
					.xzwBtn {
						color: #fff;
						font-size: 32upx;
						background-color: $mainColor;
						border-radius: 40upx;
						width: 150upx;
						height: 60upx;
					}
				}
			}
			.bottomTab{
				height: 100upx;
				display: flex;
				align-items: center;
				justify-content: space-evenly;
				.item {
					height: 100upx;
					text-align: center;
					font-size: 20upx;
					flex:1;
					image {
						margin: 16upx 0 10upx 0;
						height: 40upx;
						width: 40upx;
					}
					view {
						margin: -10upx 0 0 0;
					}
					&.active {
						color: $mainColor;
					}
				}
			}
		}
	}
</style>
