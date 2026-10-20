<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar :title="title"/>
		<!-- #endif -->
		<view class="goodBox" v-if="show" @click="jump('/goods/detail?item_id='+activity.item_id)">
			<view class="left">
				<image :src="activity.product_image" mode="aspectFill"/>
				<view class="tag">{{activity.gb_quantity}}人团</view>
			</view>
			<view class="right">
				<view class="top">
					<view class="name">{{activity.product_name}}</view>
					<view class="price">
						<text class="first"><text class="moneyType">¥</text>{{Number(activity.activity_item_price).toFixed(2)}}</text>
						<text class="second"><text class="moneyType">¥</text>{{Number(activity.item_unit_price).toFixed(2)}}</text>
					</view>
				</view>
				<view class="number">已拼{{activity.success_num}}件</view>
			</view>
		</view>

		<view class="centerBox" v-if="show">
			<view class="time">
				<text>距结束还剩：</text>
				<uni-countdown color="#FFFFFF" :background-color="mainColor" :day="day" :hour="hour" :minute="minute" :second="second" :show-day="showDay"
				 :splitor-color="mainColor" @timeup="getTogether"/>
			</view>
			<view class="img">
				<view class="person" v-for="(item,index) in gbh_rows" :key="index">
					<image :src="item.user_avatar" mode="aspectFill"/>
					<view v-if="index==0">团长</view>
				</view>
				<view class="person" v-if="activity.gb_amount_quantity<activity.gb_quantity">
					<text>?</text>
				</view>
			</view>
			<!-- 提示 -->
			<view class="text" v-if="gb_enable==2">拼团中，还差{{activity.gb_quantity-activity.gb_amount_quantity}}人拼团成功</view>
			<view class="text" v-if="type==2&gb_enable==1">拼团成功，我们会尽快为您发货</view>
			<view class="text" v-if="type==2&gb_enable==0">拼团失败，原路退还您的金额</view>
			<view class="text" v-if="type==1&gb_enable==0||type==1&gb_enable==1">拼团已结束</view>
			<!-- 按钮 -->
			<view class="button" v-if="type==1&gb_enable==2">
				<view class="left" @click="navTo('/order/orderConfirm?ifcart=0&buytype=group&cart_id='+activity.item_id+'|1'+'&activity_id='+activity.activity_id+'&gb_id='+activity.gb_id)">立即参团</view>
				<view class="right" @click="navTo('/order/orderConfirm?ifcart=0&buytype=group&gb_id=0&cart_id='+activity.item_id+'|1'+'&activity_id='+activity.activity_id)">我要开团</view>
			</view>
			<view class="button" v-if="type==2&gb_enable==2">
				<view class="left" @click="jump('/together/together')">返回首页</view>
				<!-- #ifndef MP-WEIXIN -->
				<view class="right" @click="share()">邀请好友拼团</view>
				<!-- #endif -->
				<!-- #ifdef MP-WEIXIN -->
				<button class="right"  open-type="share">邀请好友拼团</button>
				<!-- #endif -->
			</view>
			<view class="button" v-if="type==2&gb_enable!==2">
				<view class="left" @click="jump('/together/together')">返回首页</view>
				<view class="right" @click="navTo('/order/orderDetail?order_id='+order_id)">查看订单</view>
			</view>
			<view class="button button2" v-if="type==1&gb_enable==0||type==1&gb_enable==1">
				<view class="left" @click="jump('/together/together')">返回首页</view>
			</view>
			<view class="tip">分享好友越多，拼团越快</view>
		</view>

		<view class="recommend" v-if="list.length>0&show">
			<view class="title">拼团</view>
			<view class="listBox">
				<view class="content" v-for="(item,index) in list" :key="index" @click="jump('/goods/detail?item_id='+item.item_id)">
					<view class="top">
						<view class="tag">{{item.activity_rule.group_quantity}}人团</view>
						<image :src="toImgSize(item.product_image,250)" mode="aspectFill"/>
					</view>
					<view class="name">{{item.product_name}}</view>
					<view class="bottom">
						<text class="price"><text>¥</text>{{item.activity_item_price}}</text>
						<text class="number">已拼{{item.success_num}}件</text>
					</view>
				</view>
			</view>
		</view>
		<!-- #ifdef H5 -->
		<uni-popup type="top" ref="shareWxPopup">
			<view class="shareWxPopup">
				<image :src="wx_share"/>
			</view>
		</uni-popup>
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				perm_id: '',
				list: [],
				activity:[],
				gbh_rows: [],//参团数组
				day:0,
				hour:0,
				minute:0,
				second:0,
				showDay:false,
				gb_enable:'',//0失败1成功2进行中
				type:0,//1未参团2参团
				show:false,
				page:1,
				total:1,
				order_id:'',
				wx_share:'',
				shareUrl:'',
				gb_id:'',//拼团id
				mainColor:'',
				title:''
			};
		},
		methods: {
			// #ifdef MP-WEIXIN
			onShareAppMessage(res) {
				if(this.$state.hasLogin){
					var path='/pages/together/being?gb_id='+this.gb_id+'&invite='+this.$state.userInfo.user_id
				}else{
					var path='/pages/together/being?gb_id='+this.gb_id
				}
				return {
					title: '(拼团中)'+this.activity.product_name,
					path: path,
					imageUrl: this.activity.product_image
				}
			},
			onShareTimeline(res) {
				if(this.$state.hasLogin){
					var path='/pages/together/being?gb_id='+this.gb_id+'&invite='+this.$state.userInfo.user_id
				}else{
					var path='/pages/together/being?gb_id='+this.gb_id
				}
				return {
					title: '(拼团中)'+this.activity.product_name,
					path: path,
					imageUrl: this.activity.product_image
				}
			},
			// #endif
			share(){
				// #ifdef H5
				this.$refs.shareWxPopup.open()
				// #endif
				// #ifdef APP-PLUS
				uni.share({
				    provider: "weixin",
				    scene: "WXSceneSession",
				    type: 0,
				    href: this.shareUrl,
				    title: this.baseName+'(拼团中)',
				    summary: this.activity.product_name,
				    imageUrl: this.activity.product_image,
				    success: function (res) {
				        console.log("success:" + JSON.stringify(res));
				    },
				    fail: function (err) {
				        console.log("fail:" + JSON.stringify(err));
				    }
				});
				// #endif
			},
			getTogether() {
				this.$post('index.php?ctl=User_Activity&met=getUserGroupbooking&typ=json', {
						gb_id: this.gb_id
					}).then(res => {
						this.activity=res.data
						this.gb_enable=res.data.gb_enable
						
						this.gbh_rows = res.data.gbh_rows
						//是否参团
						var arr=[]
						for(var i in this.gbh_rows){
							arr.push(this.gbh_rows[i].user_id)
						}
						var index=arr.indexOf(this.$state.userInfo.user_id)
						if(index>=0){
							this.type=2
							this.order_id=this.gbh_rows[index].order_id
						}else{
							this.type=1
						}
						if(this.gb_enable==2){
							this.title='拼团中'
						}else if(this.type==2&this.gb_enable==1){
							this.title='拼团成功'
						}else if(this.type==2&this.gb_enable==0){
							this.title='拼团失败'
						}else{
							this.title='拼团已结束'
						}
						uni.setNavigationBarTitle({
							title:this.title
						});
						//倒计时
						if(this.gb_enable==2){
							res.data.activity_endtime=res.data.activity_endtime.replace(/-/g,'/');
							res.data.gb_endtime=res.data.gb_endtime.replace(/-/g,'/');
							var activity_endtime = new Date(res.data.activity_endtime).getTime()
							var gb_endtime = new Date(res.data.gb_endtime).getTime()
							if (activity_endtime - gb_endtime > 0) {
								var res=this.computeTime(new Date(),res.data.gb_endtime,1)
							} else {
								var res=this.computeTime(new Date(),res.data.activity_endtime,1)
							}
							this.day=res.d
							this.hour=res.h2
							this.minute=res.m2
							this.second=res.s2
							if(this.day>0){
								this.showDay=true
							}
						}
						this.show=true
						if(this.$state.hasLogin){
							this.shareUrl=this.localUrl+'/pages/together/being?gb_id='+this.gb_id+'&invite='+this.$state.userInfo.user_id
						}else{
							this.shareUrl=this.localUrl+'/pages/together/being?gb_id='+this.gb_id
						}
						// #ifdef H5
						var info={
							title:this.baseName+'(拼团中)',
							desc:this.activity.product_name,
							link:this.shareUrl,
							imgUrl:this.activity.product_image
						}
						this.wechatShare(info)
						// #endif
					})
			},
			getList() {
				this.$post('index.php?ctl=Store&met=groupBook&typ=json', {
					page:this.page
				}).then(res => {
					this.list = res.data.items
				})
			}
		},
		onLoad(e) {
			this.ifParam(e)
			this.gb_id=e.gb_id
			this.mainColor=this.$mainColor
			this.getTogether()
			this.getList()
			if(!this.$state.hasLogin){
				this.toast('登录后可参与好友的拼团',4000)
			}
			if (e.invite) {
				if(!this.$state.hasLogin){
					uni.setStorage({
						key: "invite",
						data: e.invite
					})
				}
			}
			// #ifdef H5
			this.wx_share=this.staticPath+'/static/icon/wx_share.png'
			// #endif
		}
	}
</script>

<style lang="scss">
	.container {
		padding: 10upx 0 0 0;
		.goodBox {
			display: flex;
			align-items: center;
			height: 248upx;
			border-radius: 16upx;
			background-color: #fff;
			margin: 10upx 20upx 22upx;
			padding: 0 20upx 0 0;
			.left {
				position: relative;
				image {
					width: 212upx;
					height: 212upx;
					border-radius: 10upx;
					margin: 0 14upx 0 16upx;
				}
				.tag {
					position: absolute;
					color: $mainColor;
					background-color: $lowColor;
					text-align: center;
					left: 16upx;
					top: 22upx;
					font-size: 24upx;
					padding: 0 14upx 0 10upx;
					height: 38upx;
					line-height: 38upx;
					border-radius: 0 16upx 16upx 0;
				}
			}
			.right {
				flex:1;
				display: flex;
				justify-content: space-between;
				flex-direction: column;
				height: 212upx;
				.top{
					.name {
						font-size: 28upx;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.price {
						margin: 8upx 0 0 0;
						font-size: 20upx;
						color: $mainColor;
						.moneyType {
							font-size: 20upx;
						}
						.first {
							font-size: 32upx;
							font-weight: bold;
							text {
								font-family: none;
							}
						}
						.second {
							margin: 0 0 0 10upx;
							color: #999999;
							text-decoration: line-through;
						}
					}
				}
				.number {
					margin: 8upx 0 0 0;
					font-size: 26upx;
					color: #D5D5D5;
				}
			}
		}
		.centerBox {
			width: 710upx;
			margin: 0 auto;
			background-color: #fff;
			border-radius: 16upx;
			text-align: center;

			.time {
				padding: 10upx 0;
				font-size: 24upx;
				color: $mainColor;
				display: flex;
				align-items: center;
				justify-content: center;

				.uni-countdown {
					width: auto;
				}
			}

			.img {
				width: 100%;
				display: flex;
				justify-content: center;
				.person {
					margin: 0 0 0 26upx;
					height: 80upx;
					width: 80upx;
					position: relative;
					image {
						box-sizing: border-box;
						height: 80upx;
						width: 80upx;
						border-radius: 50%;
					}
					view {
						position: absolute;
						bottom: -15upx;
						width: 60upx;
						height: 28upx;
						left: 50%;
						transform: translateX(-50%);
						text-align: center;
						border-radius: 14upx;
						background-color: $mainColor;
						font-size: 20upx;
						color: #fff;
					}

					text {
						box-sizing: border-box;
						display: inline-block;
						border: 2upx dashed #D8D8D8;
						color: #D8D8D8;
						height: 80upx;
						width: 80upx;
						border-radius: 50%;
						line-height: 80upx;
					}
				}
			}

			.text {
				margin: 40upx 0 0 0;
				font-size: 30upx;
				font-weight: bold;
			}

			.button {
				display: flex;
				justify-content: center;
				margin: 38upx 0 22upx;
				.left {
					width: 334upx;
					height: 76upx;
					color: #fff;
					font-size: 28upx;
					background: $lightColor;
					border-radius: 38upx 0 0 38upx;
					display: flex;
					align-items: center;
					justify-content: center;
				}
				.right {
					width: 334upx;
					height: 76upx;
					color: #fff;
					font-size: 28upx;
					background: $mainColor;
					border-radius: 0 38upx 38upx 0;
					display: flex;
					align-items: center;
					justify-content: center;
					margin: 0;
				}
			}
			.button2{
				view:last-child{
					border-radius: 38upx;
				}
			}

			.tip {
				color: #999999;
				font-size: 24upx;
				padding: 0 0 42upx 0;
			}
		}

		.recommend {
			margin: 46upx 20upx;
			.title {
				font-size: 36upx;
				margin: 0 0 22upx 8upx;
				font-weight: bold;
			}
			.listBox {
				display: flex;
				flex-wrap: wrap;
				justify-content: space-between;
				.content {
					position: relative;
					margin: 0 0 24upx 0;
					width: 346upx;
					padding: 0 0 10upx;
					border-radius: 16upx;
					background-color: #fff;
					.top {
						.tag {
							position: absolute;
							color: $mainColor;
							background-color: $lowColor;
							z-index: 10;
							text-align: center;
							top: 22upx;
							font-size: 24upx;
							padding: 0 14upx 0 10upx;
							height: 38upx;
							line-height: 38upx;
							border-radius: 0 16upx 16upx 0;
						}
						image {
							height: 304upx;
							width: 346upx;
							border-radius: 16upx 16upx 0 0;
						}
					}
					.name {
						padding: 0 12upx;
						font-size: 28upx;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.bottom {
						margin: 10upx 0 0 0;
						padding: 0 18upx;
						display: flex;
						justify-content: space-between;
						align-items: center;
						.price {
							color: $redColor;
							font-size: 30upx;
							font-weight: 600;
						}
						.number {
							color: #D5D5D5;
							font-size: 24upx;
						}
					}
				}
			}
		}
	}
</style>
