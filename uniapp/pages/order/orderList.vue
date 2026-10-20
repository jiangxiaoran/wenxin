<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar :bgColor="$mainColor"/>
		<!-- #endif -->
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
					<view class="right" v-if="item.delivery_type_id!==5">{{item.order_state_id==2070?'交易关闭':item.order_state_name}}</view>
					<view class="right" v-if="item.delivery_type_id==5">{{item.order_state_id==2070?'交易关闭':item.order_state_id==2010?'自提/待付款':item.order_state_name}}</view>
				</view>
				<view class="good" v-for="(item2,index2) in item.item" :key="index2" @click="jump('/order/orderDetail?type=back&order_id='+item.order_id)">
					<xzw-imgcache v-if="item2.goods_source_id == 0" :src="toImgSize(item2.order_item_image,200)" mode="aspectFill"/>
					<xzw-imgcache v-else :src="item2.order_item_image" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item2.item_name}}</view>
						<view class="spec">
							<text>{{item2.spec_info=='null'?'':item2.spec_info}}</text>
							<text>x{{item2.order_item_quantity}}</text>
						</view>
						<view class="price">
							<text>¥</text>{{item2.order_item_payment_amount.toFixed(2).split(".")[0]}}<text>.{{item2.order_item_payment_amount.toFixed(2).split(".")[1]}}</text><text v-if="item2.order_item_points_fee">+{{item2.order_item_points_fee}}积分</text>
						</view>
					</view>
				</view>
				<view class="button">
					<view class="red" v-if="item.order_state_id==2060&item.order_buyer_evaluation_status==0" @click="jump('/order/evaluate?order_id='+item.order_id+'&kind_id='+item.kind_id)">立即评价</view>
					<view class="red" v-if="item.order_state_id==2040&item.can_receive" @click="confirmOrder(item.order_id)">确认收货</view>
					<view class="red" v-if="item.payment_type_id==1302&&item.order_state_id==2010&&getStatus(item)" @click="openPay(item)">{{getStatus(item)}}</view>
					<!-- <view class="red" v-if="item.payment_type_id==1305&&item.order_state_id==2010&&getStatus(item)" @click="jump('/order/orderDetail?type=back&order_id='+item.order_id)">上传付款凭证</view>
					 -->
					<view class="gray" v-if="item.delivery_type_id!==5&&(item.order_state_id==2060||item.order_state_id==2040)" @click="jump('/order/orderTransport?order_id='+item.order_id)">查看物流</view>
					<view class="gray" v-if="item.order_state_id==2010&item.delivery_type_id!==5" @click="jump('/address/orderAddress?page=orderList&order_id='+item.order_id)">修改地址</view>
					<view class="gray" v-if="(item.order_state_id==2010&item.is_pre!=1)||(item.order_state_id==2030&&item.order_payment_name=='货到付款')" @click="cancelOrder(item.order_id)">取消订单</view>
					<view class="gray" v-if="item.order_state_id==2060||item.order_state_id==2070" @click="deleteOrder(item.order_id,index)">删除订单</view>
				</view>
			</view>
		</view>
		<view class="empty" v-if="records==0">
			<image src="/static/icon/emptyOrder.png" />
			<view>您还没有相关的订单～</view>
		</view>
		<uni-load-more :status="more" v-if="records>0"/>
		<xzw-fastJump ref="topPopup"/>
		<xzw-recommend v-if="recShow" ref="recommend" @func="func"/>
		<xzw-payPopup ref="payPopup" :payMoney="payMoney" :order_id="order_id" :rest="rest" :restShow="restShow"/>
		<xzw-centerPopup ref="confirmPopup" :title="title" @confirmClick="confirmClick" />
	</view>
</template>

<script>
	export default {
		data() {
			return {
				items: ['全部', '待付款', '待发货', '待收货', '待评价'],
				current: 0,
				orderList: [],
				state_type: '',
				money: '',
				records: 1,
				payMoney: '',
				title: '',
				id: '',
				recShow: false,
				recTotal:1,
				recPage:1,
				order_key: '',
				order_id:'',
				page:1,
				total:'',
				restShow:false,
				rest:'',
				type:'',
				index:0,
				timer:'',
				more:''
			};
		},
		methods: {
			func(data){
				this.recTotal=data
			},
			getStatus(item){
				if(item.item[0].activity_item){
					if(item.item[0].activity_item.activity_type_id==1142){
						var activity_rule=item.item[0].activity_item.activity_rule
						var now=this.newDate()
						var pre_starttime=this.newDate(activity_rule.pre_starttime)
						var balance_starttime=this.newDate(activity_rule.balance_starttime)
						var balance_endtime=this.newDate(activity_rule.balance_endtime)
						if(now>=pre_starttime&&now<balance_starttime){
							if(item.pre_status==0){
								return '支付定金'
							}else{
								return '待支付尾款'
							}
						}else if(now>=balance_starttime&&now<balance_endtime){
							if(item.pre_status==0){
								return false
							}else{
								return '立即支付尾款'
							}
						}else{
							return false
						}
					}else{
						return '付款'
					}
				}else{
					return '付款'
				}
			},
			openPay(item) {
				var order_id=item.order_id
				var order_item_time=item.order_item_time
				if(item.item[0].activity_item.activity_type_id==1142){
					var activity_rule=item.item[0].activity_item.activity_rule
					var now=this.newDate()
					var pre_starttime=this.newDate(activity_rule.pre_starttime)
					var balance_starttime=this.newDate(activity_rule.balance_starttime)
					var balance_endtime=this.newDate(activity_rule.balance_endtime)
					if(now>=pre_starttime&&now<balance_starttime){
						if(item.pre_status==0){
							var money=item.order_payment_amount
						}else{
							this.toast('还没到支付尾款的时间~')
							return
						}
					}else if(now>=balance_starttime&&now<balance_endtime){
						var money=item.order_payment_amount
					}else{
						this.toast('预售活动已结束!')
						return
					}
				}else{
					var money=item.order_payment_amount
					
				}
				this.restShow=false
				if(this.timer){
					clearInterval(this.timer); 
				}
				this.timer=setInterval(() => {
					if(typeof(order_item_time)=='string'){
						order_item_time=order_item_time.replace(/-/g,'/');
					}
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
				this.order_id=order_id
				this.$refs.payPopup.open()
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
					this.state_type = 2040
				} else if (this.current == 4) {
					this.state_type = 'state_noeval'
				} else {
					this.state_type = ""
				}
				this.$get('index.php?ctl=User_Order&met=lists&typ=json', {
					state_type: this.state_type,
					page:this.page,
					kind_id: 1201,
					order_type:1,//只取非积分订单
					order_key:this.order_key
				}).then(res => {
					this.total=res.data.total
					this.records = res.data.records
					this.orderList = this.orderList.concat(res.data.items)
					if(this.records<5){
						this.recShow = true
					}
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
			confirmOrder(order_id) {
				this.type=3
				this.title = "确认收货吗?"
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
				}else if(this.type==2){
					this.$post('index.php?ctl=User_Order&met=cancel&typ=json', {
						order_id: this.id
					}).then(res => {
						this.toast(res.msg)
						this.page=1
						this.orderList=[]
						this.state_type=''
						this.current=0
						this.getList()
					})
				}else{
					this.$post('index.php?ctl=User_Order&met=receive&typ=json', {
						order_id: this.id
					}).then(res => {
						this.toast(res.msg)
						this.page=1
						this.orderList=[]
						this.state_type='state_noeval'
						this.current=4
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
			if(this.recShow&this.recPage < this.recTotal) {
				this.recPage++
				this.$refs.recommend.getRecommendGoods()
			}
		},
		onLoad(e) {
			if(e.id){
				this.current = e.id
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
		padding: 210upx 0 10upx 0;
		.headerBox {
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top: var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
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
				width: 710upx;
				background-color: #fff;
				margin: 0 auto 24upx auto;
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
						image {
							width: 32upx;
							height: 28upx;
							margin: 0 16upx 0 0;
						}
						text {
							max-width: 360upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 1;
							-webkit-box-orient: vertical;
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
						margin: 0 14upx 0 0;
					}

					.info {
						width: 480upx;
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
