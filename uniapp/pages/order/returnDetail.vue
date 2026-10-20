<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="退款详情"  :backgroundColor="$mainColor" color="#fff" rightIcon="more-filled" @clickRight="$refs.topPopup.open()" />
		<!-- #endif -->
		<!-- 头部状态 -->
		<view class="topBox" v-if="list.return_state_id==3105">
			<view class="orderStatus">请等待商家处理</view>
			<view class="limitTime" v-if="restShow">还剩{{rest}}</view>
		</view>
		<view class="topBox" v-if="list.return_state_id==3110&list.return_tracking_number==''">
			<view class="orderStatus">商家已同意，请填写物流单号</view>
			<view class="limitTime" v-if="restShow">还剩{{rest}}</view>
		</view>
		<view class="topBox" v-if="list.return_state_id==3110&list.return_tracking_number!==''">
			<view class="orderStatus">等待商家确认收货</view>
			<view class="limitTime" v-if="restShow">还剩{{rest}}</view>
		</view>
		<view class="topBox" v-if="list.return_state_id==3130">
			<view class="orderStatus">商家拒绝了你的退款申请</view>
			<view class="limitTime">您可以修改申请，商家会重新处理</view>
		</view>
		<view class="topBox" v-if="list.return_state_id==3135">
			<view class="orderStatus">退款关闭</view>
		</view>
		<view class="topBox" v-if="list.return_state_id==3115||list.return_state_id==3125">
			<view class="orderStatus">退款成功</view>
			<view class="limitTime">{{list.return_finish_time}}</view>
		</view>
		
		<view class="centerBox"  v-if="show">
			<!-- 中间标题 -->
			<view class="title" v-if="list.return_state_id==3105">您已成功发起退款申请，请耐心等待商家处理</view>
			<view class="title" v-if="list.return_state_id==3110&list.return_tracking_number==''">商家已同意退货申请，请尽早退货</view>
			<view class="title" v-if="list.return_state_id==3110&list.return_tracking_number!==''">如果商家收到货并验货无误，将操作退款给您</view>
			<view class="title end" v-if="list.return_state_id==3135">您已关闭本次退款申请,如问题仍未解决,售后保障期内,您可以重新发起售后申请</view>
			<view class="title end" v-if="list.return_state_id==3115||list.return_state_id==3125"><text class="left">退款金额：</text><text class="right"><text>¥</text>{{Number(list.return_refund_amount).toFixed(2)}}</text></view>

			
			<!-- 退货物流 -->
			<view class="transport" v-if="list.return_state_id==3110&list.return_tracking_number!==''" 
			@click="jump('/order/orderTransport?return_tracking_number='+list.return_tracking_number+'&express_id='+list.express_id+'&return_tel='+list.return_tel+'&order_id='+list.order_id)">
				<image src="/static/icon/car5.png"/>
				<view class="center">
					<view>退货物流：</view>
					<view>{{list.express_name}}（{{list.return_tracking_number}}）</view>
				</view>
				<uni-icons type="forward" size="18" color="#999" />
			</view>
			<!-- 提示 -->
			<view class="middle" v-if="list.return_state_id==3105||list.return_state_id==3110">
				<view v-if="list.return_state_id==3105&list.return_type==1"><text></text>商家同意或超时未处理，系统将退款给您</view>
				<view v-if="list.return_state_id==3105&list.return_type==1"><text></text>商家拒绝，您可以修改两次申请，商家会重新处理</view>
				
				<view v-if="list.return_state_id==3105&list.return_type==2"><text></text>商家同意后，请按照给出的地址退货，并填写物流单号</view>
				<view v-if="list.return_state_id==3105&list.return_type==2"><text></text>商家超时未处理，系统将退款给您</view>
				
				<view v-if="list.return_state_id==3110&list.return_tracking_number==''"><text></text>商家已同意，请在7天内寄出并填写物流单号</view>
				<view v-if="list.return_state_id==3110&list.return_tracking_number==''"><text></text>超时未填写，自动关闭</view>
				<view v-if="list.return_state_id==3110&list.return_tracking_number!==''"><text></text>如果商家超时未处理，将自动退款给您</view>
			</view>
			<!-- 商家地址 -->
			<view class="storeAddress" v-if="list.return_state_id>=3110&&list.return_addr!=''">
				<view class="left">
					<image src="/static/icon/location3.png" class="address"/>
					<view>收货信息</view>
				</view>
				<view class="right" @click="$copy(location)">
					<view>收货地址：{{list.return_addr}}</view>
					<view>收货人： {{list.return_addr_contacter}}</view>
					<view>联系电话：{{list.return_tel}}</view>
				</view>
			</view>
			
			
			
			<!-- 按钮 -->
			<view class="bottom" v-if="list.return_tracking_number==''&list.return_state_id!==3115">
				<view class="last" @click="goNext('/order/returnTransport?return_id='+list.return_id)" v-if="list.return_state_id==3110">填写物流单号</view>
				<view class="last" @click="goNext('/order/returnSubmit?status=2&order_id='+list.order_id+'&order_item_id='+order_item_id+'&return_id='+return_id)" v-if="list.return_state_id==3105&list.return_type==1||list.return_state_id==3130&list.return_type==1||list.return_state_id==3135&list.return_type==1&list.order_source_flag==1">修改申请</view>
				<view class="last" @click="goNext('/order/returnSubmit?status=3&order_id='+list.order_id+'&order_item_id='+order_item_id+'&return_id='+return_id)" v-if="list.return_state_id==3105&list.return_type==2||list.return_state_id==3130&list.return_type==2||list.return_state_id==3135&list.return_type==2&list.order_source_flag==1">修改申请</view>
				<view @click="$refs.cancelPopup.show()" v-if="list.return_state_id==3105||list.return_state_id==3110">撤销申请</view>
			</view>
		</view>


		<view class="returnInfo" v-if="show">
			<view class="title">我的退款信息</view>
			<view v-for="(item,index) in list.items" :key="index">
				<view class="goodInfo" @click="goGood('/goods/detail?item_id='+item.item_id)">
					<image v-if="item.goods_source_id == 0" :src="toImgSize(item.order_item_image,200)" mode="aspectFill"/>
					<image v-else :src="item.order_item_image" mode="aspectFill"/>
					<view class="right">
						<view class="name">{{item.item_name}}</view>
						<view class="spec">
							<view>{{item.spec=='null'?'':item.spec}}</view>
							<view>x{{item.order_item_quantity}}</view>
						</view>
					</view>
				</view>
				<view class="goodInfo" v-if="item.song">
					<image v-if="item.goods_source_id == 0" :src="toImgSize(item.song.order_item_image,200)" mode="aspectFill"/>
					<image v-else :src="item.song.order_item_image" mode="aspectFill"/>
					<view class="right">
						<view class="name">{{item.song.item_name}}</view>
						<view class="spec">
							<view class="red">(赠品)</view>
							<view>x{{item.song.order_item_quantity}}</view>
						</view>
					</view>
				</view>
			</view>
			<view class="bottomBox">
				<view @click="$copy(list.return_id)">退款编号：{{list.return_id}} <text>复制</text></view>
				<view>申请时间：{{list.return_add_time}}</view>
				<view>退款原因：{{list.return_reason_name}}</view>
				<view>付款总额：¥{{Number(list.items[0].order_item_amount).toFixed(2)}}</view>
				<view>退款金额：¥{{Number(list.return_refund_amount).toFixed(2)}}</view>
				<view v-if="list.items[0].return_item_point>0">退还积分：¥{{Number(list.items[0].return_item_point).toFixed(2)}}</view>
				<view>买家备注：{{list.return_buyer_message||'无'}}</view>
				<view v-if="list.return_store_message!==''">卖家备注：{{list.return_store_message}}</view>
			</view>
		</view>

		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
		<xzw-centerPopup ref="cancelPopup" title="确定要撤销申请?" @confirmClick="cancalClick"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				return_id:'',
				list: [],
				rest:'',
				restShow:false,
				location:'',
				show:false,
				order_item_id:'',
				is_mp:false
			};
		},
		methods: {
			goGood(url){
				uni.setStorageSync('micro_store_id',this.list.order_info.micro_store_id.toString())
				if(this.is_mp){
					url=url+'&is_mp=1'
				}
				this.navTo(url)
			},
			goNext(url){
				if(this.is_mp){
					url=url+'&is_mp=1'
				}
				this.navTo(url)
			},
			cancalClick() {
				this.$post('index.php?ctl=User_Return&met=cancel&typ=json', {
					return_id: this.return_id
				}).then(res => {
					this.$refs.cancelPopup.hidden()
					this.toast(res.msg)
					if(res.status==200){
						this.getList()
					}else{
						this.toast(res.msg)
					}
				})
			},
			getList() {
				this.$get('index.php?ctl=User_Return&met=get&typ=json', {
					return_id: this.return_id
				})
				.then(res => {
					this.list = res.data
					this.show=true
					this.location = '地址：'+this.list.return_addr+'  收货人：'+this.list.return_addr_contacter + '  电话：'+this.list.return_tel
					this.order_item_id=this.list.items[0].order_item_id
					if(res.data.return_state_id==3105||res.data.return_state_id==3110){
						setInterval(() => {
							if(res.data.return_state_id==3110&res.data.return_type==2&res.data.return_tracking_number==''){
								if(typeof(this.list.return_store_time)=='string'){
									this.list.return_store_time=this.list.return_store_time.replace(/-/g,'/');
								}
								var waitConfirm = this.newDate(this.list.return_store_time)+1000*24*60*60*7
							}else if(res.data.return_state_id==3110&res.data.return_type==2&res.data.return_tracking_number!==''){
								if(typeof(this.list.return_edit_time)=='string'){
									this.list.return_edit_time=this.list.return_edit_time.replace(/-/g,'/');
								}
								var waitConfirm = this.newDate(this.list.return_edit_time)+1000*24*60*60*7
							}else{
								if(typeof(this.list.return_add_time)=='string'){
									this.list.return_add_time=this.list.return_add_time.replace(/-/g,'/');
								}
								var waitConfirm = this.newDate(this.list.return_add_time)+1000*24*60*60*7
							}
							var rest=waitConfirm-this.newDate()
							if(rest>0){
								this.restShow=true
							}else{
								this.restShow=false
							}
							var day= Math.floor(rest/1000/60/60/24)
							var hour= Math.floor(rest/1000/60/60%24)
							var minute= Math.floor(rest/1000%3600/60)
							if(day!==0&hour!==0){
								rest=day+'天'+hour+'小时'+minute+'分钟'
							}else if(day==0&hour!==0){
								rest=hour+'小时'+minute+'分钟'
							}else{
								rest=minute+'分钟'
							}
							this.rest=rest
						}, 1000)
					}
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				this.return_id=e.return_id
				if(e.is_mp){
					this.is_mp=true
				}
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
		.topBox {
			height: 200upx;
			background: linear-gradient(180deg, $mainColor 0%, $lightColor 100%);
			color: #fff;
			font-size: 26upx;
			padding: 0 0 0 22upx;
			.orderStatus {
				font-size: 32upx;
				padding: 60upx 0 10upx 0;
			}
		}
		.centerBox {
			background-color: #fff;
			padding: 0 20upx 0 20upx;

			.title {
				padding: 20upx 20upx 20upx 0;
				border-bottom: 1upx solid #d8d8d8;
				font-size: 28upx;
			}
			.end{
				border: none;
				display: flex;
				justify-content: space-between;
				text:last-child{
					font-family: none;
					color: $redColor;
				}
			}

			.middle {
				padding: 22upx 0 22upx 0;

				view {
					color: #999999;
					font-size: 24upx;
					line-height: 46upx;
					display: flex;
					align-items: center;

					text {
						display: inline-block;
						height: 10upx;
						width: 10upx;
						border-radius: 50%;
						background-color: #999;
						margin: 0 20upx 0 0;
					}
				}
			}
			.transport{
				border-bottom: 1upx solid #d8d8d8;
				display: flex;
				position: relative;
				padding: 20upx 0 26upx;
				image{
					height: 30upx;
					width: 36upx;
					margin: 10upx 20upx 0 0;
				}
				.center{
					font-size: 28upx;
					view:first-child{
						color:$mainColor;
					}
					view:last-child{
						color:$lightColor;
					}
				}
				.uni-icons{
					position: absolute;
					right:20upx;
					top:50%;
					transform: translateY(-50%);
				}
			}
			.storeAddress{
			    border-top: 1upx solid #d8d8d8;
			    padding: 20upx 0 10upx 0;
			    margin: 0 0 10upx 0;
			    display: flex;
			    align-items: center;
				font-size:24upx;
			    .left{
			        flex-shrink: 0;
				    display: flex;
				    align-items: center;
					view{
						display: flex;
						        align-items: center;
					}
			    }
			
			    .right{
			        flex: 1;
			        margin-left: 20upx;
			        text-align: left;
					view{
						padding:0 0 10upx 0;
						line-height: 36upx; 
					}
			    }
			
			    .address{
			        width: 20upx;
			        height: 24upx;
			        margin: 0 10upx 0 0;
			    }
			
			    .copy{
			        margin:0 0 0 10upx;
			        vertical-align: -5upx;
			        width: 30upx;
			        height: 30upx;
			    }
			
			    
			}

			.bottom {
				padding: 18upx 20upx 22upx;
				display: flex;
				flex-direction: row-reverse;

				view {
					font-size: 28upx;
					height: 60upx;
					text-align: center;
					line-height: 60upx;
					padding: 0 16upx;
					box-sizing: border-box;
					border: 1upx solid #999999;
					border-radius: 4upx;
					color: #999999;
				}

				.last {
					color: $mainColor;
					border: 1upx solid $mainColor;
					margin: 0 24upx 0 14upx;
				}
			}
		}

		.returnInfo {
			margin: 20upx 0 0 0;
			background-color: #fff;
			.title {
				font-size: 28upx;
				height: 88upx;
				line-height: 88upx;
				padding: 0 0 0 20upx;
			}
			.goodInfo {
				height: 184upx;
				display: flex;
				align-items: center;
				image {
					width: 146upx;
					height: 146upx;
					margin: auto 22upx auto 20upx;
				}

				.right {
					flex:1;
					height: 146upx;
					display: flex;
					justify-content: space-between;
					flex-direction: column;
					padding: 0 20upx 0 0;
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
						.red{
							color: $mainColor;
						}
					}
				}
			}

			.bottomBox {
				padding: 20upx 18upx 25upx 18upx;
				font-size: 26upx;
				color: #999999;
				line-height: 50upx;
				text{
					color: $mainColor;
					margin-left: 10upx;
				}
			}
		}
	}
</style>
