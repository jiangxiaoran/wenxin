<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="我的分销" backgroundColor="linear-gradient(90deg, #2d2f3e 0%, #555665 100%)" color="#fff"/>
		<!-- #endif -->
		<view class="main" v-if="show">
			<view class="personBox">
				<view class="person">
					<view class="face">
						<image :src="info.member_info.user_avatar" mode="aspectFill"/>
					</view>
					<view class="center">
						<view class="name">{{info.member_info.user_nickname}}</view>
						<view class="level" v-if="vipLevel>0&!hide">
							<image src="/static/vip/div_v1.png" v-if="vipLevel==1"/>
							<image src="/static/vip/div_v2.png" v-if="vipLevel==2"/>
							<image src="/static/vip/div_v3.png" v-if="vipLevel==3"/>
							<view @click="navTo('/distribution/update')" v-if="vipLevel==1||vipLevel==2">立即升级<uni-icons type="forward" color="#FD690B" size="10"/></view>
						</view>
					</view>
					<view class="button text_center" @click="navTo('/index/document?type=1')" v-if="!hide">VIP说明</view>
				</view>
			</view>
			<view class="levelBox" v-if="vipLevel==0">
				<view class="title">当前等级为普通会员</view>
				<view class="line">
					<view class="active"><uni-icons type="checkmarkempty" color="#fff" size="10"/></view>
					<view></view>
					<view></view>
					<view></view>
				</view>
				<view class="tip" v-if="info.user_info"><text>再消费{{info.user_info.differ_amount}}元升初级VIP</text></view>
				<view class="button text_center" @click="navTo('/distribution/update')">升级VIP</view>
			</view>
			<view class="levelBox levelBox2" v-if="vipLevel==0">
				<view class="title">VIP特权</view>
				<view class="itemBox">
					<view class="item">
						<view class="icon">
							<image src="/static/vip/dis_icon1.png"/>
						</view>
						<view class="text">推广赚钱</view>
						<view class="detail">
							<text>分享商品成交后可以赚取佣金，</text>
							<text>动动手指，轻松赚钱</text>
						</view>
					</view>
					<view class="item">
						<view class="icon">
							<image src="/static/vip/dis_icon2.png"/>
						</view>
						<view class="text">自买省钱</view>
						<view class="detail">
							<text>自己买商品可以返还佣金，</text>
							<text>买的多省的多</text>
						</view>
					</view>
				</view>
			</view>
			<view class="middleBox" v-if="vipLevel>0">
				<view class="able">
					<view class="top">可提现佣金<text>¥{{info.user_commission_now}}</text></view>
					<view class="bottom" v-if='info.separatestatus==1' @click="navTo('/user/fenzhang')">绑定银行卡<uni-icons type="forward" size="16" color="#FE700A"/></view>
				</view>
				<view class="button">
					<view @click="navTo('/distribution/withdraw')">{{info.btntitle||'提现到余额'}}</view>
				</view>
			</view>
			<view class="centerBox" v-if="vipLevel>0">
				<view class="sub" @click="navTo('/distribution/withdrawList')">
					<view>{{already}}</view>
					<view>已提现金额</view>
				</view>
				<view class="sub" @click="navTo('/distribution/fansList')">
					<view>{{info.all_num||0}}</view>
					<view>累计邀请</view>
				</view>
			</view>
			<view class="numberBox" v-if="vipLevel>0">
				<view class="item" @click="navTo('/distribution/underFans')"  :style="{backgroundImage:'url(' + distribution4 + ')'}">
					<view>推广收入<text>(总计)</text></view>
					<view>+{{info.commission_buy_amount||0}}</view>
				</view>
				<view class="item" @click="navTo('/distribution/predict')" :style="{backgroundImage:'url(' + distribution1 + ')'}">
					<view>预估收入<text>(待收益)</text></view>
					<view>+{{buy_commission_total}}</view>
				</view>
				<view class="item" @click="navTo('/distribution/fansList')" :style="{backgroundImage:'url(' + distribution2 + ')'}">
					<view>本月新增粉丝</view>
					<view>+{{info.month_num}}</view>
				</view>
				<view class="item" @click="navTo('/distribution/share')" :style="{backgroundImage:'url(' + distribution3 + ')'}">
					<view>推广二维码</view>
					<view>邀请粉丝</view>
				</view>
			</view>
		</view>

	</view>
</template>

<script>
	export default {
		data() {
			return {
				vipLevel:3,
				info: [],
				imgList: [],
				current: 0,
				already: 0, 
				buy_commission_total: 0,
				qrcodeSrc: '',
				showPoster: false,
				show:false,
				distribution1:'',
				distribution2:'',
				distribution3:'',
				distribution4:'',
				hide:false
			};
		},
		methods: {
			getInfo() {
				this.$post('index.php?ctl=Distribution_User&met=index&typ=json')
				.then(res => {
					this.show=true
					this.info = res.data
					if(res.data.user_info){
						this.vipLevel=res.data.user_info.user_distribution_level
					}else{
						this.hide=true
					}
					this.already = this.info.commission_buy_amount - this.info.user_commission_now
					if(this.info.user_commission_now>0){
						this.info.user_commission_now=this.info.user_commission_now.toFixed(2)
					}
					this.already = this.already == 0 ? 0 : this.already.toFixed(2)
					this.buy_commission_total = this.info.buy_commission_total == null ? 0 : this.info.buy_commission_total
				})
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.distribution1=this.staticPath+'/static/icon/distribution1.png'
				this.distribution2=this.staticPath+'/static/icon/distribution2.png'
				this.distribution3=this.staticPath+'/static/icon/distribution3.png'
				this.distribution4=this.staticPath+'/static/icon/distribution4.png'
				this.getInfo()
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
		.main {
			.personBox{
				height: 230upx;
				/* #ifndef MP-WEIXIN */
				background: linear-gradient(90deg, #2d2f3e 0%, #555665 100%);
				/* #endif */
				/* #ifdef MP-WEIXIN */
				background:#2d2f3e;
				/* #endif */
				.person{
					display: flex;
					align-items: center;
					height: 102upx;
					position: relative;
					padding: 30upx 0 0 0;
					.face{
						width: 102upx;
						height: 102upx;
						margin: 0 20upx 0 30upx;
						image{
							width: 102upx;
							height: 102upx;
							border-radius: 50%;
						}
					}
					.center{
						height: 84upx;
						display: flex;
						justify-content: center;
						flex-direction: column;
						.name{
							font-size: 32upx;
							color: #fff;
						}
						.level{
							font-size: 20upx;
							color: #FD690B;
							display: flex;
							align-items: center;
							margin: 10upx 0 0 0;
							image{
								height: 32upx;
								width: 120upx;
								border-radius: 16upx;
								margin: 0 20upx 0 0;
							}
							view{
								transform: scale(0.85);
								transform-origin: left;
							}
						}
					}
					.button{
						position: absolute;
						right: 0;
						width: 138upx;
						height: 60upx;
						background: #FD690B;
						border-radius: 30upx 0 0 30upx;
						color: #fff;
						font-size: 26upx;
					}
				}
			}
			.levelBox{
				background-color: #fff;
				border-radius: 10upx;
				margin: -65upx 20upx 28upx;
				border-radius: 10upx;
				padding: 0 34upx 42upx;
				.title{
					text-align: center;
					height: 116upx;
					line-height: 116upx;
					font-size: 32upx;
					font-weight: bold;
				}
				.line{
					display: flex;
					align-items: center;
					justify-content: center;
					width: 100%;
					border-radius: 15px;
					overflow: hidden;
					view{
						width: 25%;
						background-color: #ffe8da;
						height: 26upx;
					}
					.active{
						background-color: #FD690B;
						display: flex;
						align-items: center;
						justify-content: center;
					}
				}
				.tip{
					margin: 34upx 0 68upx;
					display: flex;
					flex-direction: row-reverse;
					text{
						color: #FD690B;
						font-size: 20upx;
						transform: scale(0.9);
						transform-origin:right;
						display: inline-block;
					}
				}
				.button{
					width: 644upx;
					height: 72upx;
					background: #FD690B;
					border-radius: 36upx;
					color: #fff;
					font-size: 32upx;
				}
				.itemBox{
					display: flex;
					align-items: center;
					justify-content: space-between;
					margin: 10upx 0 0 0;
					.item{
						width: 50%;
						text-align: center;
						.icon{
							width: 80upx;
							height: 80upx;
							margin: 0 auto;
							image{
								width: 80upx;
								height: 80upx;
							}
						}
						.text{
							font-size: 32upx;
							margin: 20upx 0 10upx;
						}
						.detail{
							margin: 16upx 0 0 0;
							text{
								display: block;
								line-height: 30upx;
								color: #999;
								font-size: 20upx;
								transform: scale(0.85);
							}
						}
					}
				}
			}
			.levelBox2{
				margin: 0 20upx 80upx;
				padding: 0 10upx 26upx;
			}

			.middleBox {
				margin: -60upx 20upx 0;
				background-color: #fff;
				border-radius: 10upx;
				padding: 10upx 20upx;
				height: 116upx;
				display: flex;
				align-items: center;
				justify-content: space-between;
				.able{
					.top {
						font-size: 30upx;
						text {
							margin-left: 20upx;
							font-size: 34upx;
							color: $redColor;
						}
					}
					.bottom{
						display: flex;
						align-items: center;
						font-size: 26upx;
						color: #FE700A;
						margin-top: 10upx;
						.uni-icons{
							margin-top: 4upx;
						}
					}
				}
				.button {
					display: flex;
					view {
						color: #fff;
						width: 168upx;
						height: 58upx;
						line-height: 58upx;
						border-radius: 6upx;
						text-align: center;
						background-color: #FFB638;
						font-size: 24upx;
					}
				}
			}

			.centerBox {
				margin: 28upx 20upx 28upx;
				background-color: #fff;
				display: flex;
				align-items: center;
				justify-content: space-between;
				height: 184upx;
				border-radius: 10upx;
				.sub {
					height: 76upx;
					border-right: 1upx solid #d8d8d8;
					width: 50%;
					text-align: center;
					font-size: 24upx;
					view:first-child {
						margin: -20upx 0 20upx 0;
						color: $redColor;
						font-size: 36upx;
						font-weight: bold;
					}
				}
				.sub:last-child {
					border: none;
				}
			}

			.numberBox {
				display: flex;
				flex-wrap: wrap;
				justify-content: space-between;
				margin: 0 20upx;
				.item {
					padding: 30upx 0 0 20upx;
					box-sizing: border-box;
					color: #fff;
					width: 354upx;
					height: 185upx;
					background-size: 100% 100%;
					font-size: 32upx;
					margin-bottom: 20upx;
					background-Size: 100%;
					background-Repeat:no-repeat;
					text {
						font-size: 24upx;
					}
					view:nth-child(2) {
						margin: 10upx 0 0 0;
						font-size: 24upx;
					}
				}
			}
		}
	}
</style>
