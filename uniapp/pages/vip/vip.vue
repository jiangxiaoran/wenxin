<template>
	<view class='container'>
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="PLUS会员" backgroundColor="#f8f8f8" v-if="type==1" @clickLeft="goUrl()" :default="false"/>
		<uni-nav-bar title="我的PLUS" backgroundColor="linear-gradient(90deg, #E5CB98 0%, #CAAD72 100%)" color="#fff" v-if="type==2"  @clickLeft="goUrl()" :default="false"/>
		<!-- #endif -->
		
		<!-- 首页 -->
		<view class="indexBlock" v-if="type==1">
			<view class="topBox" v-if="vipInfo.status==1" :style="{backgroundImage:'url(' + vip_bg + ')', backgroundSize: '100% ',backgroundRepeat:'no-repeat'}">
				<view class="person">
					<view class="left">
						<image :src="userInfo.avator" mode="aspectFill"/>
						<view class="info">
							<view class="name xzw_word1">{{userInfo.user_nickname}}</view>
							<view class="time">{{vipInfo.end_time.slice(0,10)}} 到期</view>
						</view>
					</view>
					<view class="button text_center" @click="navTo('/vip/buy')">立即续费</view>
				</view>
				<view class="money">
					<view class="left">累计已省<text>{{vipInfo.save_money}}</text>元</view>
					<view class="right" @click="navTo('/vip/history')">购买记录<uni-icons type='forward' size="12" color="#78663D"/></view>
				</view>
			</view>
			
			<view class="couponBox" v-if="showCoupon&vipInfo.status==2">
				<view class="line text_center">
					<text></text>
					<view>PLUS会员专享优惠券</view>
					<text class="right"></text>
				</view>
				<view class="title" v-if="platFreeVoucherList.length>0">
					<view class="left"><view class="text_center">全场通用</view>无门槛券</view>
					<view class="right">价值<text>{{value1}}</text>元</view>
				</view>
				<view class="block" v-if="platFreeVoucherList.length>0">
					<view class="item" v-for="(item,index) in platFreeVoucherList" :key="index">
						<view class="number"><text>{{item.price}}</text>元</view>
						<view class="desc">无门槛券</view>
						<view class="right" @click="take(item.id,item.status)" v-if="item.status==0"><view>免费</view><view>领取</view></view>
						<view class="right already" @click="take(item.id,item.status)" v-if="item.status==1"><view></view><view>已领</view></view>
					</view>
				</view>
				<view class="title" v-if="platDiscountVoucherList.length>0">
					<view class="left"><view class="text_center">全场通用</view>满减券</view>
					<view class="right">价值<text>{{value2}}</text>元</view>
				</view>
				<view class="block" v-if="platDiscountVoucherList.length>0">
					<view class="item" v-for="(item,index) in platDiscountVoucherList" :key="index">
						<view class="number"><text>{{item.price}}</text>元</view>
						<view class="desc">满减券</view>
						<view class="right" @click="take(item.id,item.status)" v-if="item.status==0"><view>免费</view><view>领取</view></view>
						<view class="right already" @click="take(item.id,item.status)" v-if="item.status==1"><view></view><view>已领</view></view>
					</view>
				</view>
				<view class="title" v-if="soreVoucherList.length>0">
					<view class="left"><view class="text_center">店铺专用</view>满减券</view>
					<view class="right">价值<text>{{value3}}</text>元</view>
				</view>
				<view class="block" v-if="soreVoucherList.length>0">
					<view class="item" v-for="(item,index) in soreVoucherList" :key="index">
						<view class="number"><text>{{item.freeprice}}</text>元</view>
						<view class="desc">满减券</view>
						<view class="right" @click="take(item.id,item.status)" v-if="item.status==0"><view>免费</view><view>领取</view></view>
						<view class="right already" @click="take(item.id,item.status)" v-if="item.status==1"><view></view><view>已领</view></view>
					</view>
				</view>
			</view>
			
			<view class="midBox" v-if="vipInfo.status==1||vipInfo.status==2">
				<view class="line text_center">
					<text></text>
					<view>PLUS会员权益</view>
					<text class="right"></text>
				</view>
				<view class="box">
					<view class="sub">
						<image src="/static/vip/vip_lv1.png"/>
						<view class="info">
							<view>{{vipInfo.status==1?'续费':'开通'}}立享会员价</view>
							<view>优惠享不停</view>
						</view>
					</view>
					<view class="sub">
						<image src="/static/vip/coupon.png" class="img2"/>
						<view class="info">
							<view>无门槛券商品券</view>
							<view>{{vipInfo.status==1?'续费':'开通'}}立即领取</view>
						</view>
					</view>
				</view>
			</view>
			
			<!-- 广告位预留 -->
			<view class="centerBox" v-if="1>2">
				<image src="/static/icon/background.png"/>
			</view>
			
			<view class="goodBox" v-if="vipInfo.status==1&list.length>0">
				<view class="title">
					<view class="left">精选会员<text>PLUS</text>商品</view>
					<view class="right" @click="navTo('/vip/list')"><uni-icons type="forward" size="16" color="#fff"/></view>
				</view>
				<view class="box">
					<view class="sub" v-for="(item,index) in list" :key="index" @click="jump('/goods/detail?product_id='+item.product_id)">
						<image :src="item.product_image" mode="aspectFill"/>
						<view class="name">{{item.product_name}}</view>
						<view class="price">￥{{item.plus_item_price}}</view>
					</view>
				</view>
			</view>
		</view>

		<!-- 我的Plus -->
		<view class="myBlock" v-if="type==2">
			<view class="topBg"></view>
			<view class="myBox">
				<view class="img text_center">
					<image src="/static/vip/vip.png"/>
				</view>
				<view class="name">{{userInfo.user_nickname}}</view>
				<view class="text_center button" @click="navTo('/vip/buy')">{{vipInfo.status==1?'立即续费':'立即开通'}}</view>
				<view class="time" v-if="vipInfo.status==1">{{vipInfo.end_time.slice(0,10)}}  到期</view>
				<view class="bottom" @click="navTo('/vip/history')">
					<view>购买记录</view>
					<view>查看明细 <uni-icons type="forward" size="16" color="#999"/></view>
				</view>
			</view>
			<view class="advertisement" v-if="vipInfo.status==2">
				<view class="header"><text>PLUS会员尊享特权</text><image src="/static/vip/vip_header.png"/></view>
				<view class="blackBox">
					<view class="left" :style="{backgroundImage:'url(' + black_bg1 + ')', backgroundSize: '100% 100%',backgroundRepeat:'no-repeat'}">开通立享会员价</view>
					<view class="right" :style="{backgroundImage:'url(' + black_bg2 + ')', backgroundSize: '100% 100%',backgroundRepeat:'no-repeat'}">无门槛商品券</view>
				</view>
			</view>
			
			<view class="couponBox" v-if="showCoupon&vipInfo.status==1">
				<view class="line text_center">
					<text></text>
					<view>PLUS会员专享优惠券</view>
					<text class="right"></text>
				</view>
				<view class="title" v-if="platFreeVoucherList.length>0">
					<view class="left"><view class="text_center">全场通用</view>无门槛券</view>
					<view class="right">价值<text>{{value1}}</text>元</view>
				</view>
				<view class="block" v-if="platFreeVoucherList.length>0">
					<view class="item" v-for="(item,index) in platFreeVoucherList" :key="index">
						<view class="number"><text>{{item.price}}</text>元</view>
						<view class="desc">无门槛券</view>
						<view class="right" @click="take(item.id,item.status)" v-if="item.status==0"><view>免费</view><view>领取</view></view>
						<view class="right already" @click="take(item.id,item.status)" v-if="item.status==1"><view></view><view>已领</view></view>
					</view>
				</view>
				<view class="title" v-if="platDiscountVoucherList.length>0">
					<view class="left"><view class="text_center">全场通用</view>满减券</view>
					<view class="right">价值<text>{{value2}}</text>元</view>
				</view>
				<view class="block" v-if="platDiscountVoucherList.length>0">
					<view class="item" v-for="(item,index) in platDiscountVoucherList" :key="index">
						<view class="number"><text>{{item.price}}</text>元</view>
						<view class="desc">满减券</view>
						<view class="right" @click="take(item.id,item.status)" v-if="item.status==0"><view>免费</view><view>领取</view></view>
						<view class="right already" @click="take(item.id,item.status)" v-if="item.status==1"><view></view><view>已领</view></view>
					</view>
				</view>
				<view class="title" v-if="soreVoucherList.length>0">
					<view class="left"><view class="text_center">店铺专用</view>满减券</view>
					<view class="right">价值<text>{{value3}}</text>元</view>
				</view>
				<view class="block" v-if="soreVoucherList.length>0">
					<view class="item" v-for="(item,index) in soreVoucherList" :key="index">
						<view class="number"><text>{{item.freeprice}}</text>元</view>
						<view class="desc">满减券</view>
						<view class="right" @click="take(item.id,item.status)" v-if="item.status==0"><view>免费</view><view>领取</view></view>
						<view class="right already" @click="take(item.id,item.status)" v-if="item.status==1"><view></view><view>已领</view></view>
					</view>
				</view>
			</view>
		</view>
		<view class="bottomContainer">
			<view class="left" @click="changeItem(1)">
				<image src="/static/vip/vip_tab1.png" v-if="type==2" mode="aspectFit" />
				<image src="/static/vip/vip_tab2.png" v-if="type==1" mode="aspectFit" />
				<view :class="type==1?'active':''">PLUS首页</view>
			</view>
			<view class="right" @click="changeItem(2)">
				<image src="/static/vip/vip_tab3.png" v-if="type==1" mode="aspectFit" />
				<image src="/static/vip/vip_tab4.png" v-if="type==2" mode="aspectFit" />
				<view :class="type==2?'active':''">我的PLUS</view>
			</view>
		</view>
		<xzw-centerPopup ref="centerPopup" title="开通plus会员" subTitle="每月领取无门槛商品券, 是否去开通？" @confirmClick="confirmClick" color="#CBAE73"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				type:1,
				userInfo:{},
				vip_bg:'',
				list:[],
				vipInfo:{},
				black_bg1:'',
				black_bg2:'',
				platFreeVoucherList:[],
				platDiscountVoucherList:[],
				soreVoucherList:[],
				value1:0,
				value2:0,
				value3:0,
				back:0,
				showCoupon:false
			};
		},
		methods:{
			confirmClick(){
				this.$refs.centerPopup.hidden()
				this.navTo('/vip/buy')
			},
			goUrl(){
				if(this.back==0){
					this.goback()
				}else{
					this.jump('/user/user')
				}
			},
			take(id,status){
				if(this.vipInfo.status==1){
					if(status==0){
						this.$get('index.php?ctl=Plus_Base&met=addRedenvelopes&typ=json',{
							id:id
						}).then(res => {
							if(res.status==200){
								this.toast('领取成功!')
								this.getInfo()
							}else{
								this.toast(res.msg)
							}
						})
					}else{
						this.toast('本月已领取')
					}
				}else{
					this.$refs.centerPopup.show()
				}
			},
			getInfo(e){
				this.$get('index.php?ctl=Plus_Card&met=plusUserCardList&typ=json')
				.then(res => {
					this.vipInfo=res.data
					this.platFreeVoucherList=res.data.config.platFreeVoucherList
					this.platDiscountVoucherList=res.data.config.platDiscountVoucherList
					this.soreVoucherList=res.data.config.soreVoucherList
					if(this.platFreeVoucherList.length>0&this.value1==0){
						for(var i in this.platFreeVoucherList){
							this.value1+=this.platFreeVoucherList[i].price
						}
					}
					if(this.platDiscountVoucherList.length>0&this.value2==0){
						for(var i in this.platDiscountVoucherList){
							this.value2+=this.platDiscountVoucherList[i].price
						}
					}
					if(this.platDiscountVoucherList.length>0&this.value3==0){
						for(var i in this.platDiscountVoucherList){
							this.value3+=this.platDiscountVoucherList[i].price
						}
					}
					if(this.platFreeVoucherList.length+this.platDiscountVoucherList.length+this.platDiscountVoucherList.length>0){
						this.showCoupon=true
					}
					if(this.list.length==0){
						this.getList()
					}
				})
			},
			// 获取商品
			getList(){
				this.$get('index.php?ctl=Plus_Product&met=productlist&typ=json',{
					page:1,
					rows:5
				}).then(res => {
					this.list=res.data.items
				})
			},
			changeItem(e) {
				if(this.$state.hasLogin){
					this.type=e
				}else{
					this.jump('/index/login?type=1')
				}
			}
		},
		onShow(){
			if(this.$state.hasLogin){
				this.userInfo=this.$state.userInfo
				this.getInfo()
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.userInfo=this.$state.userInfo
				this.vip_bg=this.staticPath+'/static/vip/vip_bg.png'
				this.black_bg1=this.staticPath+'/static/vip/black_bg1.png'
				this.black_bg2=this.staticPath+'/static/vip/black_bg2.png'
				if(e.back){
					this.back=e.back
				}
				// #ifdef H5
				this.wechatShare()
				// #endif
			}else{
				this.jump('/index/login?type=1')
			}
		}
	}
</script>

<style lang="scss">
	.container{
		/* #ifdef MP-WEIXIN */
		padding: 15upx 0 120upx 0;
		/* #endif */
		/* #ifndef MP-WEIXIN */
		padding: 10upx 0 120upx 0;
		/* #endif */
		.topBox{
			background-color: #E6D0A3;
			margin: 0 22upx;
			border-radius: 20upx;
			padding: 30upx 30upx 50upx;
			color: #78663D;
			.person{
				display: flex;
				align-items: center;
				justify-content: space-between;
				.left{
					display: flex;
					align-items: center;
					flex:1;
					margin: 0 20upx 0 0;
					image{
						height: 106upx;
						width: 106upx;
						border-radius: 50%;
						margin: 0 20upx 0 0;
					}
					.info{
						font-size: 32upx;
						.time{
							margin: 5upx 0 0 0;
							font-size: 24upx;
						}
					}
				}
				.button{
					width: 140upx;
					height: 52upx;
					background: #FFFFFF;
					border-radius: 27upx;
					font-size: 28upx;
				}
			}
			.money{
				margin: 32upx 0 0 0;
				display: flex;
				align-items: center;
				justify-content: space-between;
				font-size: 28upx;
				.left{
					text{
						font-size: 40upx;
						margin: 0 0 0 10upx;
					}
				}
				.right{
					font-size: 24upx;
				}
			}
		}
		.line{
			font-size: 28upx;
			height: 112upx;
			view{
				margin: 0 20upx;
			}
			text{
				display: block;
				width: 92upx;
				height: 4upx;
				border-radius: 4upx;
				background: linear-gradient(90deg, #F8F8F8 0%, #E5CB98 100%);
			}
			.right{
				background: linear-gradient(90deg, #E5CB98 0%, #F8F8F8 100%);
			}
		}
		.midBox{
			margin: 20upx 20upx;
			height: 244upx;
			background: #FFFFFF;
			box-shadow: 0 4upx 24upx 0 rgba(226,226,226,0.5);
			border-radius: 12upx;
			.box{
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 0 40upx;
				.sub{
					display: flex;
					align-items: center;
					image{
						height: 96upx;
						width: 106upx;
						margin: 0 10upx 0 0;
					}
					.img2{
						height: 104upx;
						width: 88upx;
					}
					.info{
						font-size: 26upx;
						view:nth-child(2){
							font-size: 24upx;
							margin: 8upx 0 0 0;
							color: #999;
						}
					}
				}
			}
		}
		.couponBox{
			margin: 20upx 20upx 0;
			background: #FFFFFF;
			box-shadow: 0 4upx 24upx 0 rgba(226,226,226,0.5);
			border-radius: 12upx;
			padding: 0 36upx 30upx;
			.title{
				display: flex;
				align-items: center;
				justify-content: space-between;
				font-size: 24upx;
				margin: 8upx 0 28upx;
				.left{
					display: flex;
					align-items: center;
					font-size: 28upx;
					view{
						width: 120upx;
						height: 38upx;
						background: #40383F;
						border-radius: 24upx;
						font-size: 24upx;
						color: #F9DFAB;
						margin: 0 14upx 0 0;
					}
				}
				.right{
					text{
						color: $redColor;
					}
				}
			}
			.block{
				display: flex;
				align-items: center;
				justify-content: space-between;
				flex-wrap: wrap;
				.item{
					position: relative;
					width: 278upx;
					height: 128upx;
					background: linear-gradient(88deg, #FFE8B9 0%, #D9B368 100%);
					border-radius: 10upx;
					color: #A07B22;
					font-size: 20upx;
					margin: 0 0 20upx;
					.number{
						width: 226upx;
						text-align: center;
						margin: 20upx 0 10upx;
						text{
							font-size: 32upx;
							font-weight: bold;
							margin: 0 4upx 0 0;
						}
					}
					.desc{
						width: 226upx;
						text-align: center;
					}
					.right{
						color: #fff;
						position: absolute;
						top:50%;
						transform: translateY(-50%);
						right: -14upx;
						width: 60upx;
						height: 108upx;
						background: #40383F;
						display: flex;
						align-items: center;
						justify-content: center;
						flex-direction: column;
						padding: 0 8upx 0 5upx;
						box-sizing: border-box;
						font-size: 24upx;
						&::before {
							content: '';
							display: block;
							width: 32upx;
							height: 108upx;
							position: absolute;
							transform: skewX(-15deg);
							background: #40383F;
							top: 0;
							left: -16upx;
							z-index: -1;
						}
					}
					.already{
						view{
							opacity: 0.5;
						}
					}
				}
			}
		}
		.centerBox{
			height: 188upx;
			margin: 0 20upx 30upx;
			image{
				height: 188upx;
				width: 100%;
				border-radius: 100upx;
			}
		}
		.goodBox{
			background: #FFFFFF;
			box-shadow: 0 4upx 24upx 0 rgba(226,226,226,0.5);
			border-radius: 16upx;
			margin: 20upx 20upx 0;
			padding: 0 26upx;
			.title{
				display: flex;
				align-items: center;
				justify-content: space-between;
				height: 102upx;
				.left{
					font-size: 30upx;
					font-weight: bold;
					text{
						background: linear-gradient(90deg, #DCC28E 0%, #C1A46B 100%);
						-webkit-background-clip: text;
						-webkit-text-fill-color: transparent;
					}
				}
				.right{
					width: 40upx;
					height: 40upx;
					background: #D0B47A;
					display: flex;
					align-items: center;
					justify-content: center;
					border-radius: 50%;
				}
			}
			.box{
				display: flex;
				align-items: center;
				overflow-x: auto;
				.sub{
					width: 237upx;
					margin: 0 20upx 0 0;
					font-size: 26upx;
					padding: 0 0 20upx;
					image{
						width: 237upx;
						height: 314upx;
						border-radius: 20upx;
					}
					.name{
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
						margin: 16upx 0;
						padding: 0 4upx;
					}
					.price{
						color: $redColor;
						padding: 0 4upx;
					}
				}
			}
			.box::-webkit-scrollbar{
				display: none;
			}
		}
		.topBg{
			height: 450upx;
			background: linear-gradient(90deg, #E5CB98 0%, #CAAD72 100%);
			border-radius: 0 0 50% 50%/0 0 20% 20%;
			position: fixed;
			z-index: -1;
			top:0;
			width: 100%;
		}
		.myBox{
			margin: 0 20upx 20upx;
			background: #FFFFFF;
			box-shadow: 0px 4upx 10upx 0px rgba(234,233,233,0.5);
			border-radius: 20upx;
			text-align: center;
			padding: 48upx 0 0 0;
			box-sizing: border-box;
			.img{
				width: 92upx;
				height: 92upx;
				background: #FFFFFF;
				border: 1upx solid #E8C481;
				margin: 0 auto;
				box-sizing: border-box;
				border-radius: 50%;
				image{
					width: 54upx;
					height: 44upx;
				}
			}
			.name{
				font-size: 32upx;
				color: #78663D;
				margin: 10upx 0 0 0;
			}
			.button{
				width: 244upx;
				height: 68upx;
				background: #CBAE73;
				border-radius: 40upx;
				margin: 38upx auto 16upx;
				color: #fff;
				font-size: 28upx;
				box-shadow: 0px 0px 12px 0px rgba(223,189,119,1);
			}
			.time{
				font-size: 20upx;
				color: #999999;
			}
			.bottom{
				display: flex;
				align-items: center;
				justify-content: space-between;
				height: 86upx;
				margin: 52upx 0 0 0;
				font-size: 26upx;
				border-top: 1upx solid #F3F3F3;
				padding: 0 50upx 0 58upx;
				view:nth-child(2){
					display: flex;
					align-items: center;
				}
			}
		}
		.advertisement{
			border-radius: 20upx;
			padding: 0 66upx 20upx;
			background-color: #fff;
			margin: 0 20upx;
			.header{
				display: flex;
				align-items: center;
				justify-content: center;
				height: 150upx;
				position: relative;
				text{
					position: absolute;
					left:50%;
					top:74upx;
					transform: translateX(-50%);
					font-size: 28upx;
					z-index: 1;
				}
				image{
					height: 72upx;
					width: 90upx;
				}
			}
			.blackBox{
				display: flex;
				align-items: center;
				justify-content: space-between;
				font-size: 28upx;
				color: #FDE6B5;
				.left{
					width: 306upx;
					height: 128upx;
					background: linear-gradient(320deg, #2A2224 0%, #6F6979 100%);
					border-radius: 6upx 0upx 0upx 6upx;
					display: flex;
					align-items: center;
					justify-content: center;
					position: relative;
				}
				.left::after{
					top:-12upx;
					position: absolute;
					z-index: 100;
					right: -16upx;
					content:'';
					width: 32upx;
					height: 154upx;
					background-color: #fff;
					transform: rotate(16deg);
				}
				.right{
					width: 334upx;
					height: 128upx;
					background: linear-gradient(320deg, #6F6979 0%, #2A2224 100%);
					border-radius: 6upx 0upx 0upx 6upx;
					display: flex;
					align-items: center;
					justify-content: center;
				}
			}
		}
		.bottomContainer {
			position: fixed;
			background-color: #fff;
			bottom: 0;
			height: 100upx;
			display: flex;
			.left,.right {
				width: 50%;
				text-align: center;
				color: #c2c2c2;
				image {
					margin: 10upx 0 6upx 0;
					height: 48upx;
					width: 48upx;
				}
				view {
					margin: -10upx 0 0 0;
					font-size: 20upx;
				}
				.active {
					color: #CBAE73;
				}
			}
		}
	}
</style>
