<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="退款详情"  :backgroundColor="$mainColor" color="#fff"/>
		<!-- #endif -->
		<!-- 头部状态 -->
		<view class="topBox" v-if="list.return_state_id==3105">
			<view class="orderStatus">待处理</view>
			<view class="limitTime" v-if="restShow">还剩{{rest}}</view>
		</view>
		<view class="topBox" v-if="list.return_state_id==3100">
			<view class="orderStatus">退款中</view>
		</view>
		<view class="topBox" v-if="list.return_state_id==3110&list.return_tracking_number==''">
			<view class="orderStatus">退款中</view>
			<view class="limitTime" v-if="restShow">还剩{{rest}}</view>
		</view>
		<view class="topBox" v-if="list.return_state_id==3110&list.return_tracking_number!==''">
			<view class="orderStatus">退款中</view>
			<view class="limitTime" v-if="restShow">还剩{{rest}}</view>
		</view>
		<view class="topBox" v-if="list.return_state_id==3130||list.return_state_id==3135">
			<view class="orderStatus">退款关闭</view>
		</view>
		<view class="topBox" v-if="list.return_state_id==3115||list.return_state_id==3125">
			<view class="orderStatus">退款成功</view>
			<view class="limitTime">{{list.return_finish_time}}</view>
		</view>
		<view class="centerBox" v-if="show">
			<!-- 中间标题 -->
			<view class="title" v-if="list.return_state_id==3105">买家已成功发起退款申请，请尽快处理</view>
			<view class="title" v-if="list.return_state_id==3110&list.return_tracking_number==''">请等待买家填写物流单号</view>
			<view class="title" v-if="list.return_state_id==3110&list.return_tracking_number!==''">买家已发货，收到货后，请尽快退款</view>
			<view class="title end" v-if="list.return_state_id==3130||list.return_state_id==3135">退款已关闭</view>
			<view class="title end" v-if="list.return_state_id==3115"><text class="left">退款金额:</text><text class="right"><text>¥</text>{{Number(list.return_refund_amount).toFixed(2)}}</text></view>
			<!-- 提示 -->
			<view class="middle" v-if="list.return_state_id==3105||list.return_state_id==3110">
				<!-- 退款待处理 -->
				<view v-if="list.return_state_id==3105&list.return_type==1"><text></text>超时未处理，系统将自动退款至买家</view>
				<!-- 退货待处理 -->
				<view v-if="list.return_state_id==3105&list.return_type==2"><text></text>同意后，请提醒买家填写物流单号</view>
				<view v-if="list.return_state_id==3105&list.return_type==2"><text></text>超时未处理，系统将自动退款至买家</view>
				<view v-if="list.return_state_id==3110&list.return_tracking_number==''"><text></text>同意后，请提醒买家填写物流单号</view>
				<view v-if="list.return_state_id==3110&list.return_tracking_number==''"><text></text>超时未处理，系统将自动退款至买家</view>
				<view v-if="list.return_state_id==3110&list.return_tracking_number!==''"><text></text>收到货后，请尽快处理给买家退款</view>
				<view v-if="list.return_state_id==3110&list.return_tracking_number!==''"><text></text>超时未处理，系统将自动退款至买家</view>
			</view>
			<!-- 按钮 -->
			<view class="bottom" v-if="list.return_state_id!==3130&list.return_state_id!==3135">
				<view class="last" @click="agree(1)" v-if="list.return_state_id==3105">同意申请</view>
				<view class="last" v-if="list.return_state_id==3110&list.return_tracking_number!==''" @click="agree(2)">确定退款</view>
				<view @click="$refs.refusePopup.open()" v-if="list.return_state_id==3105">拒绝申请</view>
				<view v-if="list.return_state_id==3110&list.return_tracking_number!==''" @click="jump('/order/orderTransport?return_tracking_number='+list.return_tracking_number+'&express_id='+list.express_id+'&return_tel='+list.return_tel+'&order_id='+list.order_id)">查看物流</view>
			</view>
		</view>
		<view class="returnInfo" v-if="show">
			<view class="title">退款信息</view>
			<view class="goodInfo" v-for="(item,index) in list.items" :key="index">
				<image :src="item.order_item_image" mode="aspectFill"/>
				<view class="right">
					<view class="name">{{item.item_name}}</view>
					<view class="spec">
						<view>{{item.spec}}</view>
						<view>x{{item.order_item_quantity}}</view>
					</view>
				</view>
			</view>
			<view class="bottomBox">
				<view>退款编号：{{list.return_id}}</view>
				<view>申请时间：{{list.return_add_time}}</view>
				<view>退款原因：{{list.return_reason_name}}</view>
				<view>退款金额：¥{{Number(list.return_refund_amount).toFixed(2)}}</view>
				<view>买家备注：{{list.return_buyer_message||'无'}}</view>
				<view v-if="list.return_store_message!==''">拒绝理由：{{list.return_store_message}}</view>
				<view class="photoBox">
					<image v-for="(item,index) in return_item_image" :key="index" :src="item" mode="aspectFill"/>
				</view>
			</view>
		</view>
		<!-- 二次确认 -->
		<xzw-centerPopup ref="centerPopup" :title="title" @confirmClick="cancalClick" />
		<!-- 拒绝退款弹窗 -->
		<uni-popup type="center" ref="refusePopup">
			<view class="refusePopup">
				<view class="title">拒绝理由</view>
				<textarea  v-model="return_store_message"/>
				<view class="bottom">
					<view @click="$refs.refusePopup.close()">取消</view>
					<view @click="refuse()">确定</view>
				</view>
			</view>
		</uni-popup>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				return_id:'',
				list: [],
				title:'',
				rest:'',
				restShow:false,
				location:'',
				return_store_message:'',//拒绝理由
				type:'',//二次确认id
				return_item_image:[],//退款图片数组
				show:false
			};
		},
		methods: {
			//同意申请
			agree(e){
				this.title='确定同意买家退款申请？'
				this.type=e
				this.$refs.centerPopup.show()
			},
			// 二次确认
			cancalClick(){
				this.$refs.centerPopup.hidden()
				if(this.type==1){
					// 同意申请
					this.$post('/administrator.php?mdu=seller&ctl=Order_Return&met=review&typ=json',{
						return_id:this.return_id
					}).then(res => {
						this.toast(res.msg)
						if(res.status==200){
							this.reLaunch('/seller/orderReturn?return_id='+this.return_id)
						}
					})
				}else{
					//确定退款
					this.$post('administrator.php?mdu=seller&ctl=Order_Return&met=refund&typ=json',{
						return_id:this.return_id,
						return_state_id:3115
					})
					.then(res => {
						this.toast(res.msg)
						if(res.status==200){
							this.reLaunch('/seller/orderReturn?return_id='+this.return_id)
						}
					})
				}
			},
			//拒绝退款
			refuse(){
				this.$refs.refusePopup.close()
				this.$post('administrator.php?mdu=seller&ctl=Order_Return&met=refused&typ=json',{
					return_id:this.return_id,
					return_store_message:this.return_store_message
				})
				.then(res => {
					this.toast(res.msg)
					if(res.status==200){
						this.getList()
					}
				})
			},
			getList() {
				this.$post('administrator.php?mdu=seller&ctl=Order_Return&met=get&typ=json', {
						return_id: this.return_id
					})
					.then(res => {
						this.list = res.data
						this.return_item_image=this.list.items[0].return_item_image
						this.show=true
						if(res.data.return_state_id==3105||res.data.return_state_id==3110){
							setInterval(() => {
								if(res.data.return_state_id==3110&res.data.return_type==2&res.data.return_tracking_number==''){
									var waitConfirm = (new Date(this.list.return_store_time).getTime())+1000*24*60*60*7
								}else if(res.data.return_state_id==3110&res.data.return_type==2&res.data.return_tracking_number!==''){
									var waitConfirm = (new Date(this.list.return_edit_time).getTime())+1000*24*60*60*7
								}else{
									var waitConfirm = (new Date(this.list.return_add_time).getTime())+1000*24*60*60*7
								}
				
								var rest=waitConfirm-(new Date().getTime())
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
			},
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				this.return_id=e.return_id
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
		.refusePopup{
			height: 450upx;
			width: 586upx;
			border-radius: 20upx;
			background-color: #fff;
			padding: 42upx 62upx 44px;
			box-sizing: border-box;
			.title{
				font-size: 32upx;
			}
			textarea{
				padding: 5upx;
				box-sizing: border-box;
				margin: 24upx 0 40upx 0;
				width:462upx;
				height:196upx;
				background-color: #f9f9f9;
				border-radius:10upx;
				border:1upx solid #d8d8d8;
			}
			.bottom{
				display: flex;
				align-items: center;
				justify-content: space-between;
				view{
					width: 216upx;
					height: 60upx;
					border: 1upx solid $mainColor;
					color: $mainColor;
					text-align: center;
					font-size: 28upx;
					line-height: 60upx;
					border-radius: 40upx;
				}
				view:last-child{
					background-color: $mainColor;
					color: #fff;
				}
			}
		}

		.topBox {
			height: 200upx;
			background: linear-gradient(180deg,$mainColor 0%,$lightColor 100%);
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
			padding: 0 0 0 20upx;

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

				image {
					width: 146upx;
					height: 146upx;
					margin: auto 22upx auto 20upx;
				}

				.right {
					width: 544upx;

					.name {
						font-size: 28upx;
						height: 80upx;
						margin: 20upx 0 10upx 0;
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
				}
			}

			.bottomBox {
				padding: 20upx 18upx 25upx 18upx;
				font-size: 26upx;
				color: #999999;
				line-height: 50upx;
				.photoBox{
					margin: 10upx 0 0 0;
					display: flex;
					image{
						width: 172upx;
						height: 172upx;
						margin: 0 20upx 0 0;
					}
				}
			}
		}
	}
</style>
