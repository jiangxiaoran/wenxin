<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="账户余额" rightIcon="more-filled" @clickRight="$refs.topPopup.open()" backgroundColor="#f8f8f8" :default="false" @clickLeft="goUrl"/>
		<!-- #endif -->
		<view class="topBox">
			<image src="/static/icon/background.png" class="background" />
			<view class="title">余额</view>
			<view class="price"><text>¥</text>{{money}}</view>
			<view class="buttonLine" v-if="show">
				<view @click="navTo('/property/recharge')" v-if="money_recharge_enable==1">充值</view>
				<view @click="navTo('/property/withdraw')">提现</view>
			</view>
		</view>
		<xzw-tab :tabs="items" v-model="current" @change="change" bgColor="#f8f8f8" activeColor="#FFAA00"  lineColor="#FFAA00" fontSize="30upx" activeFontSize="30upx"/>
		<view class="main">
			<view v-if="current==0" class="content" v-for="(item,index) in rechargeList" :key="index" @click="jump('/property/propertyDetail?type=1&money='+money+'&trade_create_time='+item.trade_create_time+'&order_id='+item.order_id+'&trade_payment_amount='+item.trade_payment_money)">
				<view class="left">
					<view class="explain">{{item.trade_title}}</view>
					<view class="time">{{item.trade_create_time}}</view>
				</view>
				<view class="zheng">{{item.trade_payment_money.toFixed(2)}}</view>
			</view>
			<view v-if="current==1" class="content" v-for="(item,index) in withdrawList" :key="index" @click="jump('/property/propertyDetail?type=2&withdraw_id='+item.withdraw_id)">
				<view class="left">
					<view class="explain">{{item.withdraw_state==2?'提现审核中':item.withdraw_state==1?'提现成功':'提现失败'}}</view>
					<view class="time">{{item.withdraw_time}}</view>
				</view>
				<view :class="item.withdraw_state==1?'zheng':'zheng fu'">{{item.withdraw_amount.toFixed(2)}}</view>
			</view>
			<view v-if="current==2" class="content" v-for="(item,index) in transactionList" :key="index" @click="jump('/property/propertyDetail?type=3&order_id='+item.order_id+'&record_money='+Math.abs(item.record_money)+'&record_title='+item.record_title)">
				<view class="left">
					<view class="explain">{{item.record_title}}</view>
					<view class="time">{{item.record_date}}</view>
				</view>
				<view :class="item.record_money>0?'zheng':'zheng fu'">{{item.record_money.toFixed(2)}}</view>
			</view>

			<view v-if="current==0&records1==0" class="empty">
				<image src="/static/icon/yue3.png"/>
				<view>您还没有充值记录</view>
			</view>
			<view v-if="current==1&records2==0" class="empty">
				<image src="/static/icon/yue3.png"/>
				<view>您还没有提现记录</view>
			</view>
			<view v-if="current==2&records3==0" class="empty">
				<image src="/static/icon/yue3.png"/>
				<view>您还没有交易记录</view>
			</view>
		</view>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				current: 0,
				items: ['充值记录', '提现记录', '交易明细'],
				money: 0,
				rechargeList: [],
				withdrawList: [],
				transactionList: [],
				records1: 1,
				records2: 1,
				records3: 1,
				page1: 1,
				page2: 1,
				page3: 1,
				total1: 1,
				total2: 1,
				total3: 1,
				money_recharge_enable:1,
				show:false,
				back:0
			}
		},
		methods: {
			goUrl(){
				if(this.back==1){
					this.goback()
				}else{
					this.jump('/user/user')
				}
			},
			change(e) {
				this.current = e
				if (this.current == 0&this.rechargeList=='') {
					this.getRecharge()
				} 
				if (this.current == 1&this.withdrawList=='') {
					this.getWithdraw()
				} 
				if (this.current == 2&this.transactionList=='') {
					this.getTransaction()
				}
			},
			getMoney() {
				this.$get('account.php?mdu=pay&ctl=Index&met=resourceIndex&typ=json')
				.then(res => {
					this.money = res.data.user_money.toFixed(2)
					if(res.data.money_recharge_enable==undefined||res.data.money_recharge_enable==1){
						this.money_recharge_enable=1
					}else{
						this.money_recharge_enable=0
					}
					this.show=true
				})
			},
			getRecharge() {
				this.$get('account.php?mdu=pay&ctl=Index&met=consumeTrade&typ=json', {
					page: this.page1
				}).then(res => {
					this.total1 = res.data.total
					this.records1 = res.data.records
					this.rechargeList = this.rechargeList.concat(res.data.items)
				})
			},
			getWithdraw() {
				this.$get('account.php?mdu=pay&ctl=Index&met=consumeWithdraw&typ=json', {
					page: this.page2
				}).then(res => {
					this.total2 = res.data.total
					this.records2 = res.data.records
					this.withdrawList = this.withdrawList.concat(res.data.items)
				})
			},
			getTransaction() {
				this.$get('account.php?mdu=pay&ctl=Index&met=consumeRecord2&typ=json', {
					page: this.page3
				}).then(res => {
					this.total3 = res.data.total
					this.records3 = res.data.records
					this.transactionList = this.transactionList.concat(res.data.items)
				})
			}
		},
		onReachBottom() {
			if (this.page1 < this.total1&this.current==0) {
				this.page1++
				this.getRecharge()
			}
			if (this.page2 < this.total2&this.current==1) {
				this.page2++
				this.getWithdraw()
			}
			if (this.page3 < this.total3&this.current==2) {
				this.page3++
				this.getTransaction()
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				if(e.back){
					this.back=1
				}
				this.getMoney()
				this.getRecharge()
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
		padding: 0 0 5upx;
		.topBox {
			margin: 10upx 20upx 0;
			border-radius: 10upx;
			height: 376upx;
			text-align: center;
			color: #fff;
			position: relative;
			.background {
				width: 100%;
				height: 376upx;
				position: absolute;
				left: 0;
				top: 0;
				z-index: -1;
			}
			.title {
				font-size: 32upx;
				padding: 70upx 0 0 0;
			}

			.price {
				margin: 20upx 0 52upx 0;
				font-size: 54upx;
				font-weight: bold;
				text {
					font-size: 28upx;
				}
			}
			.buttonLine {
				display: flex;
				justify-content: space-evenly;
				margin: 0 70upx;
				view {
					background-color: #fff;
					color: #FFAA00;
					font-size: 28upx;
					width: 234upx;
					height: 60upx;
					border-radius: 43upx;
					line-height: 60upx;
				}
				view:nth-child(2){
					background-color: #FFAA00;
					border: 1upx solid #fff;
					box-sizing: border-box;
					color: #fff
				}
			}
		}
		.tabLine {
			padding: 10upx 0;
			/* #ifndef MP-WEIXIN */
			position: sticky;
			top: calc(var(--status-bar-height) + 80upx);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			position: sticky;
			top: 0;
			/* #endif */
		}
		.main {
			.content {
				margin: 0 20upx 34upx;
				padding: 32upx;
				box-sizing: border-box;
				border-radius: 10upx;
				background-color: #fff;
				display: flex;
				justify-content: space-between;

				.left {
					margin: 5upx 60upx 0 0;
					.explain {
						font-size: 28upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}

					.time {
						font-size: 24upx;
						color: #999999;
						margin: 10upx 0 0 0;

					}
				}

				.zheng {
					color: #FFAA00;
					font-size: 32upx;
					font-weight: bold;
				}

				.fu {
					color: #333333;
				}
			}

			.empty {
				margin: 200upx 0 0 0;
				text-align: center;

				image {
					height: 80upx;
					width: 96upx;
				}

				view {
					margin: 22upx 0 0 0;
					color: #999999;
					font-size: 24upx;
				}
			}
		}
	}
</style>
