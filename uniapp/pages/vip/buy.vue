<template>
	<view class='container'>
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="购买PLUS会员" backgroundColor="#f8f8f8" />
		<!-- #endif -->
		<view class="topBox">
			<view class="sub" :class="{active:current==index}" @click="change(index,item)" v-for="(item,index) in cards" :key="index">
				<view class="img">
					<image src="/static/vip/vip_lv1.png" mode="widthFix" v-if="index==0"/>
					<image src="/static/vip/vip_lv2.png" mode="widthFix" v-if="index==1"/>
					<image src="/static/vip/vip_lv3.png" mode="widthFix" v-if="index==2"/>
				</view>
				<view class="name">PLUS会员{{item.card_name}}</view>
				<view class="money">¥<text>{{item.card_price}}</text>/{{index==0?'月':index==1?'季':'年'}}</view>
				<uni-icons type="checkbox-filled" color="#DEC89A" size="32" v-if="current==index"/>
			</view>
		</view>
		<view class="midBox" v-if='show'>
			<view class="line text_center">
				<text></text>
				<view>PLUS会员权益</view>
				<text class="right"></text>
			</view>
			<view class="box">
				<view class="sub">
					<image src="/static/vip/vip_lv1.png"/>
					<view class="info">
						<view>{{status==1?'续费':'开通'}}立享会员价</view>
						<view>优惠享不停</view>
					</view>
				</view>
				<view class="sub">
					<image src="/static/vip/coupon.png" class="img2"/>
					<view class="info">
						<view>无门槛券商品券</view>
						<view>{{status==1?'续费':'开通'}}立即领取</view>
					</view>
				</view>
			</view>
		</view>
		<view class="recommend" v-if="records>0">
			<view class="title">更多商品</view>
			<view class="goodBox">
				<view class="good" v-for="(item,index) in list" :key="index" @click="jump('/goods/detail?item_id='+item.item_id)">
					<view class="img">
						<xzw-imgcache :src="toImgSize(item.product_image,250)" mode="aspectFill" lazyLoad/>
					</view>
					<view class="info">
						<view class="name xzw_word2">{{item.product_name}}</view>
						<view class="bottom">
							<view class="price">
								<text>¥{{item.plus_item_price}}</text><view>¥{{item.product_unit_price}}</view>
							</view>
						</view>
					</view>
				</view>
			</view>
		</view>
		<uni-load-more :status="more" v-if="records>0" />
		<view v-if='show' class="bottomFixed" @click="submit"><view>立即{{status==1?'续费':'开通'}} ¥<text>{{item.card_price}}</text>/{{current==0?'月':current==1?'季':'年'}}</view></view>
		<xzw-payPopup ref="payPopup" :payMoney="payMoney" :order_id="order_id" color="#CBAE73" :order_type="3"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				current:0,
				order_id:'',
				payMoney:0,
				item:{},
				cards:[],
				show:false,
				status:'',
				page:1,
				rows: 10,
				records: -1,
				total:1,
				list:[],
				more:'more'
			};
		},
		methods:{
			submit(){
				if(this.$state.hasLogin){
					if(this.order_id==''){
						uni.showLoading({
							title:'订单生成中..',
							mask:true
						})
						this.$post('index.php?ctl=Plus_Card&met=addPlusCard&typ=json', {
							card_id: this.item.id
						}).then(res => {
							uni.hideLoading()
							if(res.status==200){
								this.order_id=res.data.pay_sn
								this.payMoney=this.item.card_price
								this.$refs.payPopup.open()
							}else{
								this.toast(res.msg)
							}
						})
					}else{
						this.$refs.payPopup.open()
					}
				}else{
					this.jump('/index/login?type=1')
				}
			},
			getList() {
				this.$post('index.php?ctl=Plus_Card&met=plusLists&typ=json')
				.then(res => {
					if(res.status==200){
						this.cards=res.data.items
						this.item=this.cards[0]
					}else{
						this.toast(res.msg)
					}
				})
			},
			change(index,item){
				this.current=index
				this.item=item
			},
			getInfo(e){
				this.$get('index.php?ctl=Plus_Card&met=plusUserCardList&typ=json')
				.then(res => {
					this.show=true
					this.status=res.data.status
				})
			},
			getGood() {
				this.more = 'loading'
				this.$get('index.php?ctl=Plus_Product&met=productlist&typ=json',{
					page:this.page,
					rows:this.rows
				}).then(res => {
					this.list = this.list.concat(res.data.items)
					this.records = this.list.length
					this.total=res.data.total
					if (this.page == this.total||this.total==0) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getGood()
			}
		},
		onShow(){
			if(this.$state.hasLogin){
				this.getInfo()
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.getList()
				this.getGood()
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
		padding: 30upx 0 80upx;
		.topBox{
			margin: 0 20upx;
			display: flex;
			align-items: center;
			justify-content: space-between;
			.sub{
				width: 220upx;
				height: 302upx;
				text-align: center;
				background-color: #fff;
				padding: 60upx 0 0 0;
				box-sizing: border-box;
				border-radius: 16upx;
				box-shadow: 0 4upx 24upx 0 rgba(226,226,226,0.5);
				border: 4upx solid #fff;
				overflow: hidden;
				position: relative;
				.img{
					height: 110upx;
					image{
						height: 96upx;
						width: 96upx;
					}
				}
				.name{
					font-size: 28upx;
					font-weight: bold;
					margin: 0 0 10upx;
				}
				.money{
					color: $redColor;
					font-size: 20upx;
					text{
						font-size: 32upx;
					}
				}
				.uni-icons{
					position: absolute;
					right: -15upx;
					bottom:-20upx;
				}
			}
			.active{
				border: 4upx solid #DFC899;
			}
		}
		.midBox{
			margin: 40upx 20upx 0;
			height: 244upx;
			background: #FFFFFF;
			box-shadow: 0 4upx 24upx 0 rgba(226,226,226,0.5);
			border-radius: 12upx;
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
		.recommend{
			margin: 10upx 0 0;
			.title{
				height: 80upx;
				padding: 0 20upx;
				display: flex;
				align-items: center;
				font-weight: bold;
			}
			.goodBox {
				display: flex;
				flex-wrap: wrap;
				justify-content: space-between;
				margin: 12upx 18upx 0;
			
				.good {
					width: 348upx;
					background-color: #fff;
					border-radius: 10upx;
					margin: 0 0 20upx 0;
					padding: 0 0 10upx 0;
					box-shadow: 0 4upx 24upx 0 rgba(226,226,226,0.5);
					.img{
						margin: 0 0 -5upx;
						position: relative;
						image {
							width: 348upx;
							height: 348upx;
							border-radius: 10upx;
						}
					}
			
					.info {
						padding: 0 20upx;
						.name{
							font-size: 28upx;
						}
						.bottom{
							.price {
								margin: 5upx 0 0 0;
								display: flex;
								text {
									height: 40upx;
									display: flex;
									align-items: flex-end;
									transform: translateY(3upx);
									font-size: 32upx;
									font-weight: bold;
									color: $redColor;
								}
								view{
									height: 40upx;
									display: flex;
									align-items: flex-end;
									font-size: 20upx;
									color: #999;
									margin: 0 0 0 12upx;
									text-decoration: line-through;
								}
							}
						}
					}
				}
			}
		}
		.bottomFixed{
			color: #fff;
			font-size: 24upx;
			width: 690upx;
			height: 92upx;
			border-radius: 44upx;
			background-color: #DFC899;
			left: 50%;
			transform: translateX(-50%);
			view{
				text{
					font-weight: bold;
					font-size: 32upx;
				}
			}
		}
	}
</style>
