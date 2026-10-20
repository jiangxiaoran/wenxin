<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  right-icon="more-filled" title="秒杀"  @clickRight="$refs.topPopup.open()" backgroundColor="#C446DC" color="#fff"/>
		<!-- #endif -->
		<view :class="sessionRecords==0?'topBox topBox2':'topBox'"></view>
		<view class="headerBox">
			<scroll-view scroll-x class="scrollBox" :scroll-into-view="scrollId" scroll-with-animation="true">
				<view class="box">
					<view class="item" v-for="(item,index) in session" :key="index" @click="change(item.time,index)" :id="'time'+index">
						<view>{{item.time}}</view>
						<view :class="time==item.time?'noraml active':'normal'">{{item.text}}</view>
					</view>
				</view>
			</scroll-view>
		</view>
		<view class="main">
			<view v-for="(item,index) in list" :key="index" class="content" @click="jump('/goods/detail?item_id='+item.item_id)">
				<xzw-imgcache :src="toImgSize(item.product_image,200)" mode="aspectFill"/>
				<view class="info">
					<view class="name">{{item.product_name}}</view>
					<view class="price">
						<view class="left"><text>¥</text>{{item.activity_item_price}}<text>¥</text><text>{{item.product_unit_price}}</text></view>
						<view class="right">
							<view>已抢购</view>
							<view>{{item.activity_salenum}}件</view>
						</view>
					</view>
				</view>
			</view>
		</view>
		<view v-if="sessionRecords==0||records==0" class="empty">
			<image src="/static/icon/good7.png" mode="aspectFit" />
			<view>暂无任何商品</view>
		</view>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup"/>
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				scrollId:'',
				list: [],
				session:[],//场次数组
				records:1,
				sessionRecords:1,
				time:'',
				index:0
			};
		},
		methods: {
			change(time,index){
				this.$nextTick(function() {
					this.scrollId = 'time'+index
				})
				if(this.time!==time){
					this.time=time
					this.list=[]
					this.page=1
					this.getList()
				}
			},
			getSession() {
				this.$post('index.php?ctl=Activity&met=flash_time&typ=json')
					.then(res => {
						this.session = res.data.period
						for(var i in this.session){
							if(this.session[i].state==1){
								this.time=this.session[i].time
								this.index=i
							}
						}
						this.$nextTick(function() {
							this.scrollId = 'time'+this.index
						})
						this.getList()
					})
			},
			getList() {
				this.$post('index.php?ctl=Activity&met=flash_time&typ=json',{
					page:this.page,
					time:this.time
				}).then(res => {
					this.list = this.list.concat(res.data.items)
					this.records=this.list.length
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getList()
			}
		},
		onLoad() {
			this.getSession()
			// #ifdef H5			this.wechatShare()			// #endif
		}
	}
</script>
<style lang="scss">
	.container {
		.topBox{
			margin: 0upx 0 0 0;
			width: 100%;
			position: fixed;
			z-index: -1;
			background:linear-gradient(180deg,#C446DC 0%,#E68CBD 100%);
			height: 180upx;
			border-radius: 0 0 76upx 76upx;
		}
		.topBox2{
			display: none;
		}
		.headerBox{
			padding: 20upx 0 0 0;
			.scrollBox{
				padding: 0 20upx;
				box-sizing: border-box;
				.box{
					display: flex;
					align-items: center;
					padding: 0 20upx;
					.item{
						min-width: 140upx;
						font-size: 28upx;
						color: #fff;
						text-align: center;
						.normal{
							font-size: 24upx;
							width: 120upx;
							height: 40upx;
							line-height: 40upx;
							margin: 0 auto;
							border-radius: 30upx;
							border: 1upx solid transparent;
						}
						.active{
							height: 40upx;
							line-height: 40upx;
							font-size: 24upx;
							border: 1upx solid #fff;
							border-radius: 30upx;
						}
					}
				}
			}
		}
		.main {
			margin: 40upx 20upx 0;
			.content {
				margin:0 0 20upx 0;
				border-radius: 20upx;
				background-color: #fff;
				height: 260upx;
				display: flex;
				image{
					width: 216upx;
					height: 216upx;
					margin: 20upx;
					border-radius: 20upx;
				}
				.info{
					flex:1;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					padding: 20upx 20upx 10upx 0;
					box-sizing: border-box;
					.name{
						font-size: 28upx;
						overflow:hidden;
						display:-webkit-box;   
						-webkit-line-clamp:2; 
						-webkit-box-orient:vertical;
					}
					.price{
						margin: 60upx 0 0 0;
						display: flex;
						align-items: center;
						justify-content: space-between;
						.left{
							font-size: 36upx;
							color:$redColor;
							font-weight: bold;
							text:first-child{
								font-size: 24upx;
								font-family: none;
							}
							text:nth-child(2){
								font-weight: normal;
								margin:0 0 0 10upx;
								color: #999999;
								font-size: 24upx;
							}
							text:last-child{
								font-weight: normal;
								font-size: 24upx;
								font-family: none;
								color: #999999;
								text-decoration: line-through;
							}
						}
						.right{
							width: 120upx;
							view:first-child{
								border-radius: 10upx 10upx 0 0;
								color: #721293;
								font-size: 20upx;
								background-color: #FAEDFF;
								height: 36upx;
								display: flex;
								align-items: center;
								justify-content: center;
							}
							view:last-child{
								border-radius: 0 0 10upx 10upx;
								height: 40upx;
								font-size: 24upx;
								color: #FAEDFF;
								background-color:#721293;
								display: flex;
								align-items: center;
								justify-content: center;
							}
						}
					}
				}
			}
		}
		.empty {
			text-align: center;
			image {
				width: 82upx;
				height: 82upx;
				margin: 300upx 0 0 0;
			}
			view {
				margin: 20upx 0 12upx;
				font-size: 28upx;
				font-weight: bold;
			}
		}
	}
</style>
