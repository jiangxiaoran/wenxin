<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar :bgColor="$mainColor"/>
		<!-- #endif -->
		<view class="topBox">
			<div class="header">
				<!-- #ifdef MP-WEIXIN -->
				<view class="left"></view>
				<!-- #endif -->
				<!-- #ifndef MP-WEIXIN -->
				<view class="left">商家中心</view>
				<!-- #endif -->
				<view class="right">
					<image src="/static/icon/set2.png" @click="navTo('/user/set')"/>
					<image src="/static/icon/message2.png" @click="navTo('/user/message')"/>
					<text v-if="number>0" :class="{num:number<10}">{{number}}</text>
				</view>
			</div>
		</view>  
		<view class="centerBox">
			<view class="user">
				<view class="img">
					<image :src="list.store_logo" class="header" mode="aspectFill"/>
					<view class="lv">
						<image src="/static/icon/seller_lv.png"/>
						<view><text>V</text>{{grade}}</view>
					</view>
				</view>
				<view class="center">
					<view class="name">{{list.store_name}}</view>
					<view class="money" @click="jump('/seller/money')">{{list.user_money||0}} <view>余额<uni-icons type='forward' size="12" color="#999"/></view></view>
				</view>
				<view class="change" @click="reLaunch('/user/user')">切换买家</view>
			</view>
			<view class="number">
				<view class="box">
					<view>今日营业额</view>
					<view>{{order.day_pay_amount||0}}</view>
					<view>昨日 {{order.yestoday_pay_amount||0}}</view>
				</view>
				<view class="box">
					<view>今日订单</view>
					<view>{{order.day_num||0}}</view>
					<view>昨日 {{order.yestoday_num||0}}</view>
				</view>
				<view class="box">
					<view>当月订单</view>
					<view>{{order.month_num||0}}</view>
					<view>上月 {{order.lastmonth_num||0}}</view>
				</view>
			</view>
		</view>
		<!-- icon -->
		<view class="main">
			<view class="icon" @click="jump('/seller/income')">
				<image src="/static/icon/seller_income.png" mode="aspectFit">
				<view>我的收入</view>
			</view>
			<view class="icon" @click="jump('/seller/address')">
				<image src="/static/icon/seller_address.png" mode="aspectFit">
				<view>发货地址</view>
			</view>
			<view class="icon" @click="jump('/seller/sale')">
				<image src="/static/icon/seller_sale.png" mode="aspectFit">
				<view>扫码核销</view>
			</view>
			<view class="icon" @click="jump('/seller/set')">
				<image src="/static/icon/seller_set.png" mode="aspectFit">
				<view>店铺设置</view>
			</view>
			<view class="icon" @click="jump('/seller/market')">
				<image src="/static/icon/seller_market.png" mode="aspectFit">
				<view>批发市场</view>
			</view>
			<view class="icon" @click="jump('/seller/info')">
				<image src="/static/icon/seller_shop.png" mode="aspectFit">
				<view>入驻信息</view>
			</view>
			<view class="icon" @click="clearStorage">
				<image src="/static/icon/seller_clear.png" mode="aspectFit">
				<view>清除缓存</view>
			</view>
		</view>
		<!-- 底部栏 -->
		<view class="bottomContainer">
			<view class="item">
				<image src="/static/icon/seller_index2.png" mode="aspectFit"/>
				<view>商家中心</view>
			</view>
			<view class="item" @click="jump('/seller/order')">
				<image src="/static/icon/seller_order.png" mode="aspectFit"/>
				<view>订单管理</view>
			</view>
			<view class="item" @click="jump('/seller/goods')">
				<image src="/static/icon/seller_good.png" mode="aspectFit"/>
				<view>商品管理</view>
			</view>
		</view>
		<!-- 二次确认 -->
		<xzw-centerPopup ref="centerPopup" :title="title" @confirmClick="confirmClick" />
	</view>
</template>
<script>
	export default {
		data() {
			return {
				title: '',
				list:[],
				order:[],
				grade:'',
				number:''
			}
		},
		methods: {
			clearStorage() {
				this.$refs.centerPopup.show()
				this.title = '确定要清除缓存？'
			},
			confirmClick() {
				this.$refs.centerPopup.hidden()
				var userInfo = uni.getStorageSync('userInfo');
				uni.clearStorage()
				this.toast('清除缓存成功')
				this.$login(userInfo)
			},
			getSeller() {
				this.$get('index.php?ctl=Index&met=store_info&typ=json')
					.then(res => {
						if(res.data.store_state_id!=3240){
							this.toast('商家信息错误')
							setTimeout(()=>{
								this.reLaunch('/user/user')
							},500)
						}else if(res.data.store_is_open==0){
							this.toast('店铺已被禁用,请联系平台管理员')
							setTimeout(()=>{
								this.reLaunch('/user/user')
							},500)
						}else{
							this.list=res.data
							this.order=res.data.order
							this.list.store_logo=this.toImgSize(this.list.store_logo,200)
							this.grade=this.list.store_grade_id.toString()
							this.grade=this.grade.charAt(this.grade.length-1)
							uni.setStorage({
								key: this.$md5("storeInfo"),
								data: res.data
							})
							if(res.data.key){
								var userInfo = uni.getStorageSync('userInfo');
								userInfo.key = res.data.key
								userInfo.k = res.data.key
								uni.setStorageSync('userInfo',userInfo);
							}
						}
					})
			},
			getMessageNum(){
				this.$get('account.php?mdu=sns&ctl=User_Message&met=getMsgCount&typ=json')
				.then(res => {
					this.number = res.data.num>99?99:res.data.num
				})
			}
		},
		onShow() {
			if (this.$state.hasLogin) {
				this.getMessageNum()
			}
		},
		onLoad() {
			if (this.$state.hasLogin) {
				this.getSeller()
				// #ifdef H5
				this.wechatShare()
				// #endif
			}else{
				this.jump('/index/login')
			}
		}
	}
</script>
<style lang="scss">
	.container {
		padding: 0 0 50upx 0;
		.topBox {
			height: 340upx;
			padding: 20upx 30upx 0 20upx;
			box-sizing: border-box;
			background-color: $mainColor;
			border-radius: 0 0 76upx 76upx;
			.header {
				color: #fff;
				font-size: 40upx;
				display: flex;
				justify-content: space-between;
				.right {
					position: relative;
					image {
						vertical-align: -8upx;
						height: 40upx;
						width: 40upx;
						margin: 0 0 0 30upx;
					}
					image:first-child {
						width: 44upx;
					}
					text {
						position: absolute;
						text-align: center;
						line-height: 30upx;
						border-radius: 50%;
						height: 30upx;
						padding: 0 4upx;
						font-size: 16upx;
						background: #fff;
						color: $mainColor;
						top: -5upx;
						right: -18upx;
					 }
					 .num{
					  width: 30upx;
					  padding: 0;
					 }
				}
			}
		}
		.centerBox {
			width: 710upx;
			height: 348upx;
			border-radius: 16upx;
			background-color: #fff;
			margin: -230upx auto 0;
			.user {
				height: 200upx;
				display: flex;
				position: relative;
				.img{
					width: 124upx;
					height: 124upx;
					margin: auto 28upx;
					position: relative;
					.header {
						width: 124upx;
						height: 124upx;
						border-radius: 50%;
					}
					.lv{
						width: 40upx;
						height: 40upx;
						position: absolute;
						right: -5upx;
						bottom: 0;
						image{
							width: 40upx;
							height: 40upx;
							position: absolute;
							z-index: 0;
						}
						view{
							width: 40upx;
							height: 40upx;
							text-align: center;
							position: absolute;
							font-size: 14upx;
							color: #fff;
							text-align: center;
							line-height: 44upx;
							text{
								font-size: 22upx;
							}
						}
					}
				}
				.center {
					font-size: 32upx;
					margin: auto 0;
					height: 80upx;
					.name{
						font-weight: bold;
						height: 50upx;
					}
					.money {
						display: flex;
						align-items: center;
						view{
							display: flex;
							align-items: flex-end;
							margin: 0 0 0 15upx;
							color: #999;
							font-size:22upx;
						}
					}
				}
				.change {
					position: absolute;
					right: 0upx;
					top: 74upx;
					margin: auto 0;
					width: 124upx;
					height: 54upx;
					background-color: $mainColor;
					color: #fff;
					font-size: 24upx;
					text-align: center;
					line-height: 54upx;
					border-radius: 200upx 0px 0 200upx;
				}
			}
			.number {
				display: flex;
				justify-content: space-around;
				font-size: 24upx;
				text-align: center;
				.box{
					view:nth-child(2) {
						font-size: 40upx;
						font-weight: bold;
					}
					view:last-child{
						color: #999;
						font-size: 20upx;
					}
				}
			}
		}

		.main {
			margin: 20upx 20upx 0;
			background-color: #fff;
			border-radius: 16upx;
			padding: 60upx 0 0 0;
			box-sizing: border-box;
			display: flex;
			flex-wrap: wrap;
			.icon {
				height: 100upx;
				width: 33.3%;
				margin:0 0 60upx 0;
				text-align: center;
				font-size: 22upx;
				image {
					margin: 0 auto 10upx;
					height: 42upx;
					width: 42upx;
					display: block;
				}
			}
		}
		.bottomContainer{
			display: flex;
			align-items: center;
			background-color: #fff;
			position: fixed;
			bottom: 0;
			z-index: 100;
			width: 100%;
			height: 100upx;
			.item{
				width: 33.3%;
				text-align: center;
				font-size: 20upx;
				image{
					height: 40upx;
					width: 40upx;
				}
			}
			.item:nth-child(1){
				color: $mainColor;
			}
		}
	}
</style>
