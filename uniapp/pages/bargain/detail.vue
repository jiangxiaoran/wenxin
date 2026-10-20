<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="砍价免费拿" color="#fff" :backgroundColor="$mainColor" rightIcon="more-filled" @clickRight="$refs.topPopup.open()" :default="false" @clickLeft="navTo('/bargain/index')"/>
		<!-- #endif -->
		<view class="topBox">
		<!-- #ifdef MP-WEIXIN -->
		<view class="rule" @click="jump('/bargain/rule')">砍价规则</view>
		<!-- #endif -->
		</view>
		<view class="main" v-if="showPage">
			<image :src="list.user_avatar" mode="aspectFill" class="logo"/>
			<view class="userName">{{list.user_name}}</view>
			<view class="tip">发现一件好东西，一起砍价{{list.ac_mix_limit_price}}元拿！</view>
			<view class="good" @click="jump('/goods/detail?item_id='+list.item_id)">
				<image :src="list.product_image" mode="aspectFill"/>
				<view class="info">
					<view class="name">{{list.product_name}}</view>
					<view class="number">
						<view><text>原价</text><text>¥</text>{{list.ac_sale_price}}</view>
						<view>{{list.activity_part_num}}人{{list.ac_mix_limit_price}}元拿</view>
					</view>
				</view>
			</view>
			<view class="tip2" v-if="list.ac_status==1">已砍<text>{{list.ac_cut_price}}</text>元，只差<text>{{list.cutprice_rest}}</text>元了</view>
			<view class="tip2" v-if="list.ac_status==5&self">支付完成</view>
			<view class="progress"><view :style="{width:list.cutprice_progress+'%'}"></view></view>
			<!-- #ifndef MP-WEIXIN -->
			<view class="button" @click="share" v-if="list.ac_status==1&self">分享给好友，帮我砍价</view>
			<!-- #endif -->
			<!-- #ifdef MP-WEIXIN -->
			<button class="button"  v-if="list.ac_status==1&self"  open-type="share">分享给好友，帮我砍价</button>
			<!-- #endif -->
			<view class="button" @click="help" v-if="list.ac_status==1&!self&!list.user_help_parted">帮他砍一刀</view>
			<view class="button"  v-if="list.ac_status==1&!self&list.user_help_parted">已经砍过了</view>
			<view class="button" v-if="list.ac_status==3">砍价失败</view>
			<view class="button" v-if="list.ac_status==2&!self&list.user_help_parted||list.ac_status==4&!self&list.user_help_parted||list.ac_status==5&!self&list.user_help_parted">帮砍成功</view>
			<view class="button" v-if="list.ac_status==2&self" @click="topay()">立即支付</view>
			<view class="button" v-if="list.ac_status==4&self" @click="$refs.payPopup.open()">立即支付</view>
			<view class="button" v-if="list.ac_status!==1&!self&!list.user_help_parted">砍价已结束</view>
			<view class="button" v-if="list.ac_status==5&self" @click="jump('/order/orderDetail?order_id='+list.order_id)">砍价成功，查看订单</view>
			<view class="button" v-if="list.ac_status==6&self" @click="recut()">再砍一刀</view>
			<view class="button button2" @click="navTo('/bargain/index?id=1')" v-if="!self">我也要砍价</view>
			<view class="limitTime" v-if="show&!self&list.ac_status==1">还剩<text>{{time}}</text>结束，赶快砍价吧</view>
			<view class="limitTime" v-if="show&self">还剩<text>{{time}}</text>结束，{{list.ac_status==2||list.ac_status==4?'请立即支付':'赶快砍价吧'}}</view>
		</view>
		<view class="person" v-if="showPage">
			<view class="content" v-for="(item,index) in list.user_help" :key="index">
				<view class="left">
					<image :src="item.user_avatar" mode="aspectFill"/>
					<view class="user">
						<view class="personName">{{item.user_name}}</view>
						<view class="time">{{item.ach_datetime}}</view>
					</view>
				</view>
				<view class="right"><image src="/static/icon/money2.png"/>已砍<text>{{item.ach_price}}</text>元</view>
			</view>
		</view>
		<uni-popup type="bottom" ref="bottomPopup">
			<view class="bottomPopup">
				<image src="/static/icon/close2.png" class="close" @click="$refs.bottomPopup.close()"/>
				<image src="/static/icon/money3.png" class="money"/>
				<view class="text" v-if="self">你已砍<text>{{list.user_self_cut_price}}</text>元， 赶快分享给好友吧</view>
				<view class="text" v-if="self&list.cut_down_share_price>0&activity_rule.cut_down_type==1">分享后可以多砍<text>{{list.cut_down_share_price}}</text>元哦～</view>
				<view class="text" v-if="!self">你已帮砍<text>{{ach_price}}</text>元</view>
				<view class="button" @click="$refs.bottomPopup.close()">确定</view>
			</view>
		</uni-popup>
		<xzw-payPopup ref="payPopup" :payMoney="list.ac_mix_limit_price" :order_id="order_id"/>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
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
				ac_id:'',
				list:{},
				activity_rule:{},
				time:'',
				show:false,
				showPage:false,
				order_id:'',
				type:'',
				self:false,
				ach_price:0,
				wx_share:'',
				shareUrl:''
			}
		},
		methods:{
			recut(){
				if(this.$state.hasLogin){
					this.$post('index.php?ctl=Activity&met=addUserCutPriceActivity&typ=json',{
						ac_id:this.ac_id,
						activity_id: this.list.activity_id
					}).then(res => {
						if(res.status==200){
							this.toast("再砍一刀成功!")
							this.getList()
						}else{
							this.toast(res.msg)
						}
					})
				}else{
					this.jump('/index/login?type=1&id='+this.ac_id)
				}
			},
			topay(){
				this.$post('index.php?ctl=User_Order&met=add&typ=json',{
					ac_id:this.ac_id,
					cart_id: this.list.item_id+'|1',
					ifcart: 0,
					ud_id: this.list.ac_ud_id,
					if_chain: 0,
					activity_id: this.list.activity_id
				}).then(res => {
					if(res.status==200){
						this.order_id=res.data.order_id
						this.$refs.payPopup.open()
						this.list.ac_status=4
					}else{
						this.toast(res.msg)
					}
				})
			},
			help(){
				if(this.$state.hasLogin){
					this.$post('index.php?ctl=Activity&met=helpUserCutPriceActivity&typ=json',{
						ac_id:this.ac_id
					}).then(res => {
						if(res.status==200){
							this.$refs.bottomPopup.open()
							this.ach_price=res.data.ach_price
							this.getList()
						}else{
							this.toast(res.msg)
						}
					})
				}else{
					this.jump('/index/login?type=1&id='+this.ac_id)
				}
			},
			// #ifdef MP-WEIXIN
			onShareAppMessage(res) {
				if(this.$state.hasLogin){
					var path='/pages/bargain/detail?id='+this.ac_id+'&invite='+this.$state.userInfo.user_id
				}else{
					var path='/pages/bargain/detail?id='+this.ac_id
				}
				return {
					title: '(砍价中)'+this.list.product_name,
					path: path,
					imageUrl: this.list.product_image
				}
			},
			onShareTimeline(res) {
				if(this.$state.hasLogin){
					var path='/pages/bargain/detail?id='+this.ac_id+'&invite='+this.$state.userInfo.user_id
				}else{
					var path='/pages/bargain/detail?id='+this.ac_id
				}
				return {
					title: '(砍价中)'+this.list.product_name,
					path: path,
					imageUrl: this.list.product_image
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
				    title: this.baseName+'(砍价中)',
				    summary: this.list.product_name,
				    imageUrl: this.list.product_image,
				    success: function (res) {
				        console.log("success:" + JSON.stringify(res));
				    },
				    fail: function (err) {
				        console.log("fail:" + JSON.stringify(err));
				    }
				});
				// #endif
			},
			getList() {
				this.$post('index.php?ctl=Activity&met=getCutPriceActivityDetail&typ=json',{
					ac_id:this.ac_id
				}).then(res => {
					if(res.status==200){
						this.showPage=true
						this.list=res.data
						this.order_id=res.data.order_id
						this.activity_rule=res.data.activity_rule
						if(this.$state.userInfo.user_id==this.list.user_id){
							this.self=true
						}else{
							this.self=false
						}
						if(this.type==1&this.self){
							this.$refs.bottomPopup.open()
						}
						if(new Date().getTime()<new Date(this.list.activity_item_endtime)){
							if(this.list.ac_status!==3&this.list.ac_status!==5){
								setInterval(()=>{
									this.time=this.computeTime(new Date(),new Date(this.list.activity_item_endtime)).time	
									this.show=true
								},1000)
							}
						}
						if(this.$state.hasLogin){
							this.shareUrl=this.localUrl+'/pages/bargain/detail?id='+this.ac_id+'&invite='+this.$state.userInfo.user_id
						}else{
							this.shareUrl=this.localUrl+'/pages/bargain/detail?id='+this.ac_id
						}
						// #ifdef H5
						var info={
							title:this.baseName+'(砍价中)',
							desc:this.list.product_name,
							link:this.shareUrl,
							imgUrl:this.list.product_image
						}
						this.wechatShare(info)
						// #endif
					}else{
						this.toast(res.msg)
						setTimeout(()=>{
							this.goback()
						},1000)
					}
				})
			}
		},
		onShow(){
			setTimeout(()=>{
				this.getList()
			},100)
		},
		onLoad(e) {
			// #ifdef H5
			this.wx_share=this.staticPath+'/static/icon/wx_share.png'
			// #endif
			this.ifParam(e)
			this.type=e.type
			this.ac_id=e.id
			if (e.invite) {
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
		padding: 0 0 20upx;
		.topBox {
			background-color: $mainColor;
			height: 270upx;
			border-radius: 0 0 76upx 76upx;
			/* #ifdef MP-WEIXIN */
			.rule{
				color: #fff;
				text-align: right;
				padding: 20upx 20upx 0 0;
				font-size: 30upx;
			}
			/* #endif */
		}
		.main{
			background-color: #fff;
			text-align: center;
			border-radius: 16upx;
			margin: -180upx 20upx 32upx;
			padding: 0 20upx 48upx;
			.logo{
				height: 124upx;
				width: 124upx;
				border-radius: 50%;
				margin-top: -62upx;
				background-color: #fff;
			}
			.userName{
				font-size: 26upx;
				color: #666666;
			}
			.tip{
				font-size: 30upx;
				font-weight: bold;
				margin: 10upx 0 0 0;
			}
			.good{
				display: flex;
				background-color: #FAFAFA;
				border-radius: 16upx;
				height: 192upx;
				margin: 12upx 0 38upx;
				image{
					height: 154upx;
					width: 154upx;
					border-radius: 10upx;
					margin: auto 18upx;
				}
				.info{
					padding: 10upx 20upx 10upx 0;
					flex:1;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					.name{
						font-size: 28upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
						text-align: left;
					}
					.number{
						display: flex;
						align-items: center;
						justify-content: space-between;
						color: #999999;
						font-size: 24upx;
						view:first-child{
							font-size: 32upx;
							color: $redColor;
							font-weight:bold;
							text{ 
								font-size:24upx;
							}
							text:last-child{
								margin:0 0 0 15upx;
							}
						}
					}
				}
			}
			.tip2{
				font-weight: bold;
				font-size: 30upx;
				text{
					color: $mainColor;
				}
			}
			.progress{
				width: 548upx;
				height: 20upx;
				margin:30upx  auto;
				overflow: hidden;
				background-color: #F4F4F4;
				border-radius: 12upx;
				view{
					border-radius: 12upx;
					height: 20upx;
					background-color: $mainColor;
				}
			}
			.button{
				background: linear-gradient(270deg, $mainColor 0%, $lightColor 100%);
				box-shadow: 0 4upx 8upx 0 $lightColor;
				border-radius: 43upx;
				height: 86upx;
				display: flex;
				align-items: center;
				justify-content: center;
				color: #fff;
				font-size: 28upx;
				margin: 16upx 0;
			}
			.button2{
				background:#fff;
				border: 1upx solid $mainColor;
				color: $mainColor;
				box-sizing: border-box;
			}
			.limitTime{
				font-size: 30upx;
				font-weight: bold;
				margin-top: 20upx;
				text{
					color: $redColor;
				}
			}
		}
		.person{
			padding: 0 20upx;
			background-color: #fff;
			margin: 0 20upx;
			border-radius: 16upx;
			padding: 40upx 20upx 0;
			.content{
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 0 0 40upx;
				.left{
					display: flex;
					align-items: center;
					image{
						width: 76upx;
						height: 76upx;
						border-radius: 50%;
					}
					.user{
						margin: 0 0 0 24upx;
						.personName{
							font-size: 28upx;
						}
						.time{
							color: #999999;
							font-size: 24upx;
						}
					}
				}
				.right{
					display: flex;
					align-items: center;
					font-size: 26upx;
					font-weight: bold;
					letter-spacing:2upx;
					image{
						width: 30upx;
						height: 32upx;
						margin: 0 10upx 0 0;
					}
					text{
						color: $redColor;
					}
				}
			}
		}
		.bottomPopup{
			height: 502upx;
			border-radius: 20upx 20upx 0 0;
			background-color: #fff;
			text-align: center;
			.close{
				width: 34upx;
				height: 34upx;
				position: fixed;
				top:46upx;
				right: 36upx;
			}
			.money{
				width: 156upx;
				height: 156upx;
				margin: 26upx 0 30upx;
			}
			.text{
				font-size: 30upx;
				font-weight: bold;
				text{
					color: $redColor;
				}
			}
			.button{
				width: 680upx;
				height: 88upx;
				line-height: 88upx;
				background: $mainColor;
				border-radius: 43upx;
				color: #fff;
				text-align: center;
				font-size: 28upx;
				position: fixed;
				bottom: 30upx;
				left: 50%;
				transform: translateX(-50%);
			}
		}
	}
</style>
