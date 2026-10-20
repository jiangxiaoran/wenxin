<template>
	<view class="container">
		<view class="headerBox">
			<view class="topBox"> 
				<!-- #ifndef MP-WEIXIN -->
				<uni-icons type="back" size="24" @click="jump('/user/user')" color="#fff" />
				<!-- #endif -->
				<view class="center">
					<image src="/static/icon/search.png"/>
					<input type="text" placeholder="搜索商品名/订单号" v-model="order_key" @confirm="getList(2)">
					<text class="xzwBtn" v-if="order_key!=''" @click="getList(2)">搜索</text>
				</view>
				<uni-icons type="more-filled" size="20" color="#fff" @click="$refs.topPopup.open()" v-if="order_key==''"/>
			</view>
			<xzw-tab v-model="current" :tabs="items" @change="change" activeColor="#fff" color="#fff" :bgColor="$mainColor" lineColor="#fff"/>
		</view>

		<view class="main" v-if="records>0">
			<view class="content" v-for="(item,index) in orderList" :key="index">
				<view class="store">
					<view class="left" @click="jump('/store/store?store_id='+item.store_id)">
						<image src="/static/icon/shop.png"/>
						<text>{{item.store_name}}</text>
						<uni-icons type="arrowright" size="12" color="#999"/>
					</view>
					<view class="right">{{item.order_state_id==2070?'交易关闭':item.order_state_id==2040?'待使用':item.order_state_id==2030?'待商家确认':item.order_state_name}}</view>
				</view>
				<view class="good" v-for="(item2,index2) in item.item" :key="index2" @click="jump('/order/orderDetail?type=back&order_id='+item.order_id)">
					<image :src="toImgSize(item2.order_item_image,200)" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item2.item_name}}</view>
						<view class="spec">
							<text>{{item2.spec_info=='null'?'':item2.spec_info}}</text>
							<text>x{{item2.order_item_quantity}}</text>
						</view>
						<view class="price">
							<text>¥</text>{{item2.order_item_payment_amount.toFixed(2).split(".")[0]}}<text>.{{item2.order_item_payment_amount.toFixed(2).split(".")[1]}}</text>
						</view>
					</view>
				</view>
				<view class="button">
					<view class="red" v-if="item.order_state_id==2060&item.order_buyer_evaluation_status==0" @click="jump('/order/evaluate?order_id='+item.order_id+'&kind_id='+item.kind_id)">立即评价</view>
					<view class="red" v-if="item.order_state_id==2010" @click="openPay(item.order_payment_amount,item.order_id,item.item[0].order_item_time)">付款</view>
					<view class="gray" v-if="item.order_state_id==2010" @click="cancelOrder(item.order_id)">取消订单</view>
					<view class="gray" v-if="item.order_state_id==2060||item.order_state_id==2070" @click="deleteOrder(item.order_id,index)">删除订单</view>
				</view>
			</view>
		</view>
		<view class="empty" v-if="records==0">
			<image src="/static/icon/emptyOrder.png"/>
			<view>您还没有相关的订单～</view>
		</view>
		<uni-load-more :status="more" v-if="records>0"/>
		<xzw-fastJump ref="topPopup" />
		<xzw-payPopup ref="payPopup" :payMoney="payMoney" :order_id="order_id" :rest="rest" :restShow="restShow" />
		<xzw-centerPopup ref="confirmPopup" :title="title" @confirmClick="confirmClick"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				items: ['全部', '待付款', '待使用', '待评价'],
				current: 0,
				orderList: [],
				state_type: '',
				money: '',
				records: 1,
				payMoney: '',
				title: '',
				id: '',
				order_key: '',
				order_id:'',
				page:1,
				total:'',
				restShow:false,
				rest:'',
				type:'',//弹窗类型
				index:0,
				more:''
			}
		},
		methods: {
			openPay(money,order_id,order_item_time) {
				this.$refs.payPopup.open()
				setInterval(() => {
					var waitConfirm = new Date(order_item_time).getTime()+1000*30*60
					var now = new Date().getTime()
					var rest=waitConfirm-(new Date().getTime())
					if(rest>0){
						this.restShow=true
					}else{
						this.restShow=false
					}
					var day= Math.floor((waitConfirm-now)/1000/60/60/24)
					var hour= Math.floor((waitConfirm-now)/1000/60/60)
					var minute= Math.floor((waitConfirm-now)/1000/60)
					if(day>0&hour>0){
						rest=day+'天'+hour+'小时'+minute+'分钟'
					}else if(day==0&hour>0){
						rest=hour+'小时'+minute+'分钟'
					}else{
						rest=minute+'分钟'
					}
					this.rest=rest
				}, 1000)
				this.payMoney = money.toFixed(2)
				this.$refs.payPopup.open()
				this.order_id=order_id
			},
			change(e) {
				this.current = e
				this.getList(2)
			},
			getList(e) {
				if(e==2){
					this.records=1
					this.page=1
					this.orderList = []
					this.recShow = false
				}
				this.more="loading"
				if (this.current == 1) {
					this.state_type = 2010
				} else if (this.current == 2) {
					this.state_type = 2030
				} else if (this.current == 3) {
					this.state_type = 'state_noeval'
				} else {
					this.state_type = ""
				}
				this.$post('index.php?ctl=User_Order&met=lists&typ=json', {
					state_type: this.state_type,
					page:this.page,
					kind_id: 1202,
					order_key: this.order_key
				}).then(res => {
					this.total=res.data.total
					this.records = res.data.records
					this.orderList = this.orderList.concat(res.data.items)
					if (this.page == this.total||this.total==0) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
			deleteOrder(order_id,index) {
				this.index=index
				this.type=1
				this.title = "确定要删除订单吗?"
				this.id = order_id
				this.$refs.confirmPopup.show()
			},
			cancelOrder(order_id) {
				this.type=2
				this.title = "确定要取消订单吗?"
				this.id = order_id
				this.$refs.confirmPopup.show()
			},
			confirmClick() {
				this.$refs.confirmPopup.hidden()
				if(this.type==1){
					this.$post('index.php?ctl=User_Order&met=remove&typ=json', {
						order_id: this.id
					}).then(res => {
						this.toast('删除成功')
						this.orderList.splice(this.index,1)
					})
				}else{
					this.$post('index.php?ctl=User_Order&met=cancel&typ=json', {
						order_id: this.id
					}).then(res => {
						this.toast(res.msg)
						this.page=1
						this.orderList=[]
						this.current=0
						this.state_type=''
						this.getList()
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
		onLoad(e) {
			if(e.id){
				this.current=e.id
			}
			if(this.$state.hasLogin){
				this.getList()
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
		padding: 210upx 0 0 0;
		.headerBox {
			position: fixed;
			/* #ifndef MP-WEIXIN */
			padding-top: var(--status-bar-height);
			/* #endif */
			top:0;
			left: 0;
			width: 750upx;
			height: 190upx;
			z-index: 50;
			background-color: $mainColor;
			.topBox {
				width: 100%;
				height: 100upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				padding: 0 26upx 0 10upx;
				box-sizing: border-box;
				.center {
					flex:1;
					position: relative;
					background-color: #F8F8F8;
					border-radius: 34upx;
					margin: 0 10upx;
					image {
						position: absolute;
						left: 24upx;
						top: 50%;
						transform: translateY(-50%);
						height: 32upx;
						width: 32upx;
					}
					input {
						width: 610upx;
						height: 64upx;
						padding: 0 100upx 0 60upx;
						box-sizing: border-box;
						font-size: 24upx;
					}
					.xzwBtn{
						background-color: $lightColor;
						color: #fff;
						position: absolute;
						top:50%;
						right:6upx;
						transform: translateY(-50%);
						width: 120upx;
						height: 60upx;
						color: #fff;
						font-size: 24upx;
						border-radius: 30upx;
					}
				}
			}
		}

		.main {
			.content {
				background-color: #fff;
				margin: 0 20upx 24upx;
				border-radius: 18upx;
				padding: 20upx 20upx 26upx 20upx;
				box-sizing: border-box;
				.store {
					font-size: 32upx;
					display: flex;
					justify-content: space-between;
					align-items: center;

					.left {
						display: flex;
						align-items: center;
						font-weight: bold;
						height: 20upx;

						image {
							width: 32upx;
							height: 28upx;
							margin: 0 16upx 0 0;
						}

						text {
							vertical-align: middle;
						}

						.uni-icons {
							margin: 8upx 0 0 10upx;
						}
					}

					.right {
						font-size: 26upx;
						color: $mainColor;
					}
				}

				.good {
					display: flex;
					margin: 20upx 0 20upx 0;

					image {
						border-radius: 10upx;
						width: 174upx;
						height: 174upx;
						margin: 0 20upx 0 0;
					}

					.info {
						flex:1;
						.name {
							font-size: 28upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}

						.spec {
							color: #999999;
							font-size: 26upx;
							display: flex;
							justify-content: space-between;
						}

						.price {
							margin: 10upx 0 0 0;
							text-align: right;
							color: $redColor;
							font-size: 32upx;
							font-weight: bold;
							text {
								font-size: 24upx;
							}
						}
					}
				}

				.button {
					display: flex;
					flex-direction: row-reverse;

					view {
						width: 186upx;
						height: 60upx;
						border-radius: 43upx;
						border: 1upx solid #ccc;
						color: #999999;
						text-align: center;
						line-height: 60upx;
						font-size: 26upx;
						margin: 0 0 0 18upx;
					}

					.red {
						border: 1upx solid $mainColor;
						color: $mainColor;
					}
				}
			}
		}

		.empty {
			text-align: center;
			color: #999999;
			font-size: 24upx;
			padding: 60upx 0 158upx;
			image {
				width: 148upx;
				height: 142upx;
				margin: 158upx 0 30upx 0;
			}
		}
	}
</style>
