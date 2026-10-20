<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="账单详情" backgroundColor="#f8f8f8" rightIcon="more-filled" @clickRight="$refs.topPopup.open()"/>
		<!-- #endif -->
		<!-- 充值 -->
		<view class="topBox" v-if="type==1">
			<image src="/static/icon/chongzhi2.png" />
			<view>充值</view>
			<view>+{{list.trade_payment_amount}}</view>
		</view>
		<view class="main" v-if="type==1">
			<view><text>账单类型</text><text>充值</text></view>
			<view><text>创建时间</text><text>{{list.trade_create_time}}</text></view>
			<view><text>交易单号</text><text>{{list.order_id}}</text></view>
			<view><text>账户余额</text><text>{{list.money}}</text></view>
		</view>
		<!-- 提现 -->
		<view class="topBox" v-if="type==2">
			<image src="/static/icon/tixian.png" />
			<view>余额提现-到{{list.withdraw_bank}}</view>
			<view>{{Number(list.withdraw_amount).toFixed(2)}}</view>
		</view>
		<view class="explain" v-if="type==2">
			<view class="left">当前状态</view>
			<view class="right">
				<view class="content">
					<view class="sub"></view>
					<view class="item">
						<view>发起提现</view>
						<view>{{list.withdraw_time}}</view>
					</view>
				</view>
				<view class="content">
					<view class="sub"></view>
					<image src="/static/icon/select_after.png" v-if="list.withdraw_state==2"/>
					<view class="item">银行处理中</view>
				</view>
				<view class="content" v-if="list.withdraw_state==1">
					<view class="sub"></view>
					<image src="/static/icon/select_after.png"/>
					<view class="item">
						<view>到账时间</view>
						<view>{{list.withdraw_opertime}}</view>
					</view>
				</view>
				<view class="content" v-if="list.withdraw_state==0">
					<view class="sub"></view>
					<image src="/static/icon/select_after.png"/>
					<view class="item">
						<view>提现失败</view>
						<view>{{list.withdraw_desc}}</view>
					</view>
				</view>
			</view>
		</view>
		<view class="main" v-if="type==2">
			<view><text>提现单号</text><text>{{code}}</text></view>
			<view><text>提现金额</text><text> <text class="moneyType">¥</text> {{Number(list.withdraw_amount).toFixed(2)}}</text></view>
			<view><text>服务费</text><text><text class="moneyType">¥</text>{{Number(list.withdraw_fee).toFixed(2)}}</text></view>
			<view><text>申请时间</text><text>{{list.withdraw_time}}</text></view>
			<view v-if="list.withdraw_state==1"><text>到账时间</text><text>{{list.withdraw_opertime}}</text></view>
			<view><text>提现银行</text><text>{{list.withdraw_bank}}</text></view>
			<view><text>开户人姓名</text><text>{{list.withdraw_account_name}}</text></view>
			<view><text>联系手机</text><text>{{list.withdraw_mobile}}</text></view>
		</view>
		<!-- 交易 -->
		<view class="topBox" v-if="type==3">
			<image :src="list.store_logo" mode="aspectFill" v-if='orderType!=3'/>
			<image src="/static/vip/vip_my_header.png" mode="heightFix" v-if='orderType==3'/>
			<view>{{list.store_name}}</view>
			<view>{{record_money||Number(list.trade_payment_money).toFixed(2)}}</view>
			<view>{{back!==1?'交易关闭':list.order_state_name}}</view>
		</view>
		<view class="main" v-if="type==3">
			<view><text>商品说明</text><text>{{list.order_title}}</text></view>
			<view class="look" v-if="orderType<3"><text></text><text @click="goUrl()">查看详情</text></view>
			<view v-if="orderType!=3"><text>收货地址</text><text>{{address}}</text></view>
			<view><text>创建时间</text><text>{{list.payment_time}}</text></view>
			<view><text>交易单号</text><text>{{list.order_id}}</text></view>
			<view v-if="back!==1"><text>退款单号</text><text>{{back}}</text></view>
			<view v-if="back==1"><text>账单类型</text><text>{{list.order_state_id==2070?'收入':'支出'}}</text></view>
			<view v-if="back!==1"><text>账单类型</text><text>退款</text></view>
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
				type: 1,
				list: [],
				address:'',
				record_money:'',
				back:'',
				code:'',//提现单号
				order_id:'',
				orderType:''//1商城2外卖3Plus
			};
		},
		methods: {
			goUrl(){
				if(this.orderType==1){
					this.navTo('/order/orderDetail?type=back&order_id='+this.order_id)
				}else if(this.orderType==2){
					this.navTo('/food/orderDetail?backType=2&order_id='+this.order_id)
				}else{
					return
				}
			},
			getWithdraw(withdraw_id) {
				this.$get('account.php?mdu=pay&ctl=Index&met=withdrawInfo&typ=json', {
					withdraw_id: withdraw_id
				})
				.then(res => {
					this.list = res.data
					this.code='TX-'+this.list.withdraw_time.slice(0,4)+this.list.withdraw_time.slice(5,7)+this.list.withdraw_time.slice(8,10)+'-'+(this.list.id*9876).toString().slice(0,4)
				})
			},
			getList(order_id) {
			    this.$post('index.php?ctl=User_Order&met=detail&typ=json', {
					order_id: order_id
				}).then(res => {
					this.list = res.data
					this.list.store_logo=this.toImgSize(this.list.store_logo)
					this.address=this.list.delivery.da_province+this.list.delivery.da_city+this.list.delivery.da_county+this.list.delivery.da_address
				})
			},
			getFoodList(order_id) {
			    this.$post('catering.php?ctl=Order_Base&met=detail&typ=json', {
					order_id: order_id
				}).then(res => {
					this.list=res.data
					this.list.store_logo=this.list.store.store_logo
					this.address=this.list.delivery.da_province+this.list.delivery.da_city+this.list.delivery.da_county+this.list.delivery.da_address
				})
			},
			getVipList(order_id) {
			    this.$post('index.php?ctl=Plus_Card&met=getCardDetail&typ=json', {
					order_id: order_id
				}).then(res => {
					this.list=res.data.record
					this.list.order_title=this.list.record_title
					this.list.payment_time=this.list.record_time
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				if(e.type){
					this.type = e.type
					if(this.type==1){
						this.list=e
					}else if (this.type == 2) {
						this.getWithdraw(e.withdraw_id)
					}else{
						if(e.record_title.slice(0,2)=='退款'){
							this.back=e.record_title.slice(4,30)
						}else{
							this.back=1
						}
						this.record_money=Number(e.record_money).toFixed(2)
						if(e.order_id){
							this.order_id=e.order_id
							if(e.order_id.slice(0,2)=='CA'){
								this.orderType=2
								this.getFoodList(e.order_id)
							}else if(e.order_id.slice(0,2)=='HY'){
								this.orderType=3
								this.getVipList(e.order_id)
							}else{
								this.orderType=1
								this.getList(e.order_id)
							}
						}
					}
				}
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
		padding: 100upx 0 20upx 0;
		.topBox {
			text-align: center;
			image {
				width: 82upx;
				height: 82upx;
				border-radius: 50%;
			}

			view:nth-child(2) {
				height: 50upx;
				font-size: 32upx;
				margin: 10upx 0 10upx;
			}

			view:nth-child(3) {
				font-size: 48upx;
			}
			view:nth-child(4) {
				height: 50upx;
				font-size: 32upx;
			}
			view:last-child{
				margin: 0 0 48upx 0;
			}
		}

		.explain {
			margin: 0 20upx 20upx;
			padding: 40upx 32upx 0;
			border-radius: 10upx;
			background-color: #fff;
			display: flex;
			color: #999999;
			.left {
				font-size: 28upx;
				width: 180upx;
				margin: -8upx 0 0 0;
			}
			.right {
				.content{
					margin: 9upx 0 0 0;
					display: flex;
					font-size: 24upx;
					border-left: 1px dashed $mainColor;
					box-sizing: border-box;
					position: relative;
					.sub{
						width: 15upx;
						height: 15upx;
						border-radius: 50%;
						background-color: $mainColor;
						margin: -7upx 0 0 -9upx;
					}
					image{
						position: absolute;
						width: 44upx;
						height: 44upx;
						left:-22upx;
						top:-22upx;
						z-index: 100;
					}
					
					.item {
						margin: -15upx 0 0 0;
						padding: 0 0 0 64upx;
						height: 120upx;
						view:nth-child(2) {
							font-size: 20upx;
						}
					}
				}
				.content:last-child {
					border-left: 1upx dashed transparent;
					.sub{
						background-color: #fff;
					}
				};


			}
		}

		.main {
			margin: 0 20upx;
			padding: 25upx 0;
			border-radius: 10upx;
			background-color: #fff;
			view {
				font-size: 28upx;
				height: 80upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				padding: 0 32upx;
				text:first-child {
				color: #999999;
				}
				text:nth-child(2) {
					text-align: right;
					width: 400upx;
					overflow: hidden;
					display: -webkit-box;
					-webkit-line-clamp: 1;
					-webkit-box-orient: vertical;
					.moneyType{
						color: #333;
					}
				}
			}
			.look{
				height: 40upx;
				color:#007aff;
			}
		}
	}
</style>
