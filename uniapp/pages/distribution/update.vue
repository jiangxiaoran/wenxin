<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="分销会员" :backgroundImg="dis_bg" color="#fff" backgroundColor="#f8f8f8"/>
		<!-- #endif -->
		<view class="main" v-if="show">
			<view class="background" :style="{backgroundImage:'url(' + dis_bg + ')'}"></view>
			<view class="personBox">
				<view class="face">
					<image :src="userInfo.user_avator" mode="aspectFill"/>
				</view>
				<view class="name xzw_word1">{{userInfo.user_nickname}}</view>
				<view class="vipCard" :style="{backgroundImage:'url(' + dis_level_bg + ')'}">
					<view class="title">当前等级为{{level==0?'普通会员':level==1?'V1':level==2?'V2':'V3'}}</view>
					<view class="progress">
						<text class="text_center" :style="{background:lightColor}" v-if="level<3">升级【{{level==0?'V1':level==1?'V2':'V3'}}】还差{{list.surplusPercent}}%</text>
					</view>
					<view class="line" :style="{background:darkColor}">
						<view class="lineItem"><text :style="{background:lowColor}"></text></view>
						<view class="lineItem center"><text :style="{background:lowColor}"></text></view>
						<view class="lineItem"><text :style="{background:lowColor}"></text></view>
						<view class="lineProgress" :style="{background:'linear-gradient(90deg,' +lightColor+ ' 0%,' +lowColor +' 100%)',width:level<3?list.progressPercent:'100%'}"></view>
					</view>
					<view class="textLine">
						<view :style="{color:darkColor}">普通</view>
						<view :style="{color:darkColor}">V1</view>
						<view :style="{color:darkColor}">V2</view>
						<view :style="{color:darkColor}">V3</view>
					</view>
				</view>
			</view>
			<view class="actionBox" v-if="level<3">
				<view class="title">
					<text :style="{background:'linear-gradient(270deg,' +lightColor+ ' 0%,#f8f8f8 100%)'}"></text>
					{{level==0?'V1':level==1?'V2':'V3'}}升级途径
					<text :style="{background:'linear-gradient(90deg,' +lightColor+ ' 0%,#f8f8f8 100%)'}"></text>
				</view>
				<view class="action">
					<view class="tag" :style="{background:'linear-gradient(270deg,' +lightColor+ ' 0%,' +lowColor +' 100%)'}">升级途径1</view>
					<view class="item">
						<view class="left">
							<view class="progress"><text :style="{background:lightColor,width:list.invitePercent+'%'}"></text></view>
							<view class="number">
								<view>邀请好友>{{list.invitation}}人</view>
								<view>{{list.already_invitation}}/{{list.invitation}}</view>
							</view>
						</view>
						<view class="right" @click="navTo('/distribution/share')" :style="{background:lightColor}">去邀请</view>
					</view>
				</view>
				<view class="action">
					<view class="tag" :style="{background:'linear-gradient(270deg,' +lightColor+ ' 0%,' +lowColor +' 100%)'}">升级途径2</view>
					<view class="item">
						<view class="left">
							<view class="progress"><text :style="{background:lightColor,width:list.consumePercent+'%'}"></text></view>
							<view class="number">
								<view>消费金额>{{list.consumption}}元</view>
								<view>{{list.already_consumption}}/{{list.consumption}}</view>
							</view>
						</view>
						<view class="right" @click="navTo('/goods/cate')" :style="{background:lightColor}">去购买</view>
					</view>
				</view>
				<view class="action">
					<view class="tag" :style="{background:'linear-gradient(270deg,' +lightColor+ ' 0%,' +lowColor +' 100%)'}">升级途径3</view>
					<view class="item">
						<view class="left">
							<view class="progress"><text :style="{background:lightColor,width:'0%'}"></text></view>
							<view class="number">
								<view>购买会员大礼包</view>
								<view>0/1</view>
							</view>
						</view>
						<view class="right" @click="navTo('/distribution/bag')" :style="{background:lightColor}">去购买</view>
					</view>
				</view>
			</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				dis_bg:'',
				dis_level_bg:'',
				userInfo:{},
				list:{},
				level:0,
				lowColor:'',
				lightColor:'',
				darkColor:'',
				show:false
			};
		},
		methods: {
			getList() {
				this.$get('index.php?ctl=Distribution_User&met=getDistributionUserLevel&typ=json')
				.then(res => {
					this.show=true
					this.level=res.data.user_distribution_level
					this.list=res.data
					if(this.level==0){
						this.dis_bg=this.staticPath+'/static/vip/dis_bg1.png'
						this.dis_level_bg=this.staticPath+'/static/vip/dis_level_bg1.png'
						this.lowColor='#D8E6F2'
						this.lightColor='#A5B7CA'
						this.darkColor='#8193A3'
						this.list.invitePercent=this.list.already_invitation/this.list.invitation*100
						this.list.consumePercent=this.list.already_consumption/this.list.consumption*100
						if(this.list.invitePercent>this.list.consumePercent){
							this.list.surplusPercent=parseInt(100-this.list.invitePercent)
						}else{
							this.list.surplusPercent=parseInt(100-this.list.consumePercent)
						}
						this.list.progressPercent=(100-this.list.surplusPercent)*0.35+'%'
					}else if(this.level==1){
						this.dis_bg=this.staticPath+'/static/vip/dis_bg2.png'
						this.dis_level_bg=this.staticPath+'/static/vip/dis_level_bg2.png'
						this.lowColor='#E8CDB4'
						this.lightColor='#C29A77'
						this.darkColor='#A5896B'
						this.list.invitePercent=this.list.already_invitation/this.list.invitation*100
						this.list.consumePercent=this.list.already_consumption/this.list.consumption*100
						if(this.list.invitePercent>this.list.consumePercent){
							this.list.surplusPercent=parseInt(100-this.list.invitePercent)
						}else{
							this.list.surplusPercent=parseInt(100-this.list.consumePercent)
						}
						this.list.progressPercent=(100-this.list.surplusPercent)*0.67+'%'
					}else{
						this.dis_bg=this.staticPath+'/static/vip/dis_bg3.png'
						this.dis_level_bg=this.staticPath+'/static/vip/dis_level_bg3.png'
						this.lowColor='#F2F2F2'
						this.lightColor='#BCBCBC'
						this.darkColor='#8E8E8E'
						if(this.level==2){
							this.list.invitePercent=this.list.already_invitation/this.list.invitation*100
							this.list.consumePercent=this.list.already_consumption/this.list.consumption*100
							if(this.list.invitePercent>this.list.consumePercent){
								this.list.surplusPercent=parseInt(100-this.list.invitePercent)
							}else{
								this.list.surplusPercent=parseInt(100-this.list.consumePercent)
							}
							this.list.progressPercent=100-this.list.surplusPercent+'%'
						}
					}
					this.userInfo=this.$state.userInfo
				})
			}
		},
		onLoad() {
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
	.container{
		.background{
			position: absolute;
			top: 0;
			width: 100%;
			left: 0;
			height: 860upx;
			background-repeat: no-repeat;
			background-size: 100% 100%;
			z-index: -1;
		}
		.personBox{
			padding: 30upx 20upx 0;
			.face{
				margin: 0 auto;
				width: 144upx;
				height: 144upx;
				image{
					width: 144upx;
					height: 144upx;
					border-radius: 50%;
				}
			}
			.name{
				font-size: 32upx;
				color: #fff;
				margin: 14upx auto 36upx;
				color: #fff;
				text-align: center;
				width: 500upx;
			}
			.vipCard{
				height: 364upx;
				background-repeat: no-repeat;
				background-size: 100% 100%;
				padding: 60upx 32upx 0;
				box-sizing: border-box;
				.title{
					color: #556775;
					padding: 0 20upx;
				}
				.progress{
					display: flex;
					align-items: center;
					margin: 24upx 20upx 68upx;
					height: 42upx;
					text{
						color: #fff;
						border-radius:20upx;
						font-size: 18upx;
						padding: 4upx 20upx;
					}
				}
			}
			.line{
				display: flex;
				align-items: center;
				justify-content: space-between;
				height: 16upx;
				border-radius: 8upx;
				position: relative;
				margin: 0 20upx;
				.lineItem{
					width: 33.33%;
					display: flex;
					align-items: center;
					justify-content: flex-end;
					text-align: right;
					height: 16upx;
					text{
						height: 16upx;
						width: 16upx;
						display: inline-block;
						border-radius: 50%;
					}
				}
				.lineItem:nth-child(1){
					width: 35%;
				}
				.lineItem:nth-child(2){
					width: 32%;
				}
				
				.lineProgress{
					border-radius: 8upx;
					height: 16upx;
					position: absolute;
					left: 0;
					top:0;
					width: 20%;
				}
			}
			.textLine{
				display: flex;
				align-items: center;
				justify-content: space-between;
				margin-top: 18upx;
				view{
					display: flex;
					align-items: center;
					justify-content: center;
					width: 70upx;
					height: 44upx;
					font-size: 24upx;
					background: rgba(#fff,0.32);
					border-radius: 19upx;
					transform: scale(0.95);
				}
			}
		}
		.actionBox{
			background: #F8F8F8;
			border-radius: 24upx;
			margin: 48upx 0 0 0;
			padding: 0 0 18upx;
			.title{
				font-size: 36upx;
				font-weight: bold;
				display: flex;
				align-items: center;
				justify-content: center;
				height: 114upx;
				text{
					width: 92upx;
					height: 4upx;
					border-radius: 4upx;
					margin: 0  26upx 0 0;
				}
				text:nth-child(2){
					margin: 0 0 0 26upx;
				}
			}
			.action{
				margin: 0 20upx 32upx;
				height: 216upx;
				background: #FFFFFF;
				border-radius: 16upx;
				padding: 0 32upx;
				.tag{
					width: 160upx;
					height: 50upx;
					border-radius: 0px 4upx 10upx 10upx;
					transform: translateY(-10upx);
					font-size: 24upx;
					display: flex;
					align-items: center;
					justify-content: center;
					font-weight: bold;
				}
				.item{
					margin: 40upx 0 0 0;
					display:flex;
					justify-content: space-between;
					.left{
						padding-top: 20upx;
						.progress{
							width: 492upx;
							height: 12upx;
							background: #EBEBEB;
							border-radius: 8upx;
							display: flex;
							text{
								height: 12upx;
								border-radius: 8upx;
								display: inline-block;
							}
						}
						.number{
							display: flex;
							align-items: center;
							justify-content: space-between;
							font-size: 26upx;
							color: #617280;
							margin: 14upx 0 0 0;
						}
					}
					.right{
						width: 120upx;
						height: 50upx;
						border-radius: 25upx;
						color: #fff;
						font-size: 26upx;
						display: flex;
						align-items: center;
						justify-content: center;
					}
				}
			}
		}
	}
</style>
