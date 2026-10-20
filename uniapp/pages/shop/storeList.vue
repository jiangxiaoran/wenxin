<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<image :src="bgImg" class="background" v-if="records>1"/>
		<view class="headerBox">
			<image :src="bgImg" class="background2" mode="widthFix"/>
			<view class="topBox">
				<!-- #ifndef MP-WEIXIN -->
				<uni-icons type="back" size="24" @click="goback()" color="#fff" class="leftIcon"/>
				<!-- #endif -->
				<view class="center">
					<image src="/static/icon/search.png"/>
					<input type="text" placeholder="请输入店铺名" v-model="keyword" @confirm="getList(1)">
					<view class="xzwBtn" v-if="keyword!=''" @click="getList(1)">搜索</view>
				</view>
			</view>
			<xzw-tab v-model="current" :tabs="items"  @change="change" activeColor="#fff" color="#fff" lineColor="#fff" v-if="show" scroll bgColor="transparent"/>
		</view>

		<view class="main">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="header" @click="jump('/shop/store?store_id='+item.store_id)">
					<view class="left">
						<xzw-imgcache :src="toImgSize(item.store_logo)" mode="aspectFill"/>
						<view class="info">
							<view class="name">{{item.store_name}}</view>
							<view class="number">粉丝数{{item.store_favorite_num}}</view>
						</view>
					</view>
					<view class="right">进店<uni-icons type="forward" size="16" color="#fff"/></view>
				</view>
				<view class="address" v-if="item.store_address!==''" @click="load(item.store_longitude,item.store_latitude,item.store_address)">
					<image src="/static/icon/location2.png"/>
					<view>{{item.store_address}}</view>
				</view>
				<view class="img">
					<image v-for="(item2,index2) in item.goods.items" :key="index2"  :src="toImgSize(item2.product_image,200)" @click="jump('/goods/detail?addShop=1&product_id='+item2.product_id)" mode="aspectFill" v-if="index2<3"/>
				</view>
			</view>
			<uni-load-more :status="more" v-if="records>0" />
			<view v-if="records==0" class="empty">
				<image src="/static/icon/store2.png" mode="aspectFit"/>
				<view>这里还没有店铺~</view>
			</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				show: false,
				list: [],
				page: 1,
				total: 1,
				store_category_id:'',
				current: 0,
				items: ['全部'],
				itemsList:[['','全部']],
				bgImg:'',
				more:'',
				records:1,
				subsite_id:0,
				keyword:''
			};
		},
		methods: {
			load(longitude,latitude,name){
				uni.openLocation({
					latitude: latitude,
					longitude: longitude,
					name:name,
					success: function (e) {
						console.log(e);
					}
				})
			},
			change(e) {
				if(this.current!== e){
					this.current = e
					this.store_category_id=this.itemsList[e][0]
					this.page=1
					this.records=1
					this.list=[]
					this.getList()
				}
			},
			getList(e) {
				this.more="loading"
				if(e==1){
					this.page=1
					this.list=[]
				}
				this.$post('index.php?ctl=Store&met=lists&typ=json', {
					page: this.page,
					store_category_id:this.store_category_id,
					subsite_id:this.subsite_id,
					keyword:this.keyword
				}).then(res => {
					this.list = this.list.concat(res.data.items)
					this.total = res.data.total
					this.records = res.data.records
					if (this.page == this.total) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
			getLocal() {
				var that=this
				uni.getStorage({
					key: that.$md5('storeCate'),
					success: function(res) {
						if (new Date().getTime() > res.data.endTime) {
							uni.removeStorage({
								key: that.$md5('storeCate'),
							})
							that.getStoreCate()
						} else {
							that.solveCate(res.data.value)
						}
					},
					fail: function(res) {
						that.getStoreCate()
					}
				})
			},
			getStoreCate(){
				this.$post('index.php?ctl=Store&met=category&typ=json', {
					page: this.page
				}).then(res => {
					this.solveCate(res.data.items)
					uni.setStorage({
						key: this.$md5('storeCate'),
						data: {
							value: res.data.items,
							endTime: (new Date()).getTime() + this.cacheTime
						}
					})
				})
			},
			solveCate(storeCate){
				for (var i in storeCate) {
					this.itemsList.push([storeCate[i].store_category_id,storeCate[i].store_category_name])
					this.items.push(storeCate[i].store_category_name)
				}
				this.show = true
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getList()
			}
		},
		onLoad() {
			var that=this
			this.getLocal()
			this.bgImg=this.staticPath+'/static/icon/background7.png'
			uni.getStorage({
				key: 'selectCity',
				success: function(res) {
					that.subsite_id=res.data.subsite_id
					that.getList()
				},
				fail: function(err) {
					that.getList()
				}
			})
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	.container {
		padding: 100upx 0 0 0;
		.background {
			width: 100%;
			height: 472upx;
			position: fixed;
			z-index: -1;
			/* #ifndef MP-WEIXIN */
			top:var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
		}
		.headerBox {
			background-size: 100% auto;
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top:var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			left: 0;
			width: 100%;
			height: 180upx;
			z-index: 50;
			overflow: hidden;
			.background2{
				width: 100%;
				height: 200upx ;
				position: absolute;	
				top:-var(--status-bar-height);
			}
			.topBox {
				width: 100%;
				height: 100upx;
				display: flex;
				align-items: center;
				box-sizing: border-box;
				margin: 0 0 10upx 0;
				.leftIcon{
					position: absolute;
					z-index: 10;
					left: 10upx;
				}
				.center {
					/* #ifndef MP-WEIXIN */
					width: 660upx;
					margin: 0 0 0 60upx;
					/* #endif */
					/* #ifdef MP-WEIXIN */
					width: 710upx;
					margin: 0 0 0 20upx;
					/* #endif */
					position: relative;
					display: flex;
					align-items: center;
					image {
						position: absolute;
						left: 24upx;
						top: 50%;
						transform: translateY(-50%);
						height: 32upx;
						width: 32upx;
					}
					input {
						flex:1;
						height: 64upx;
						border-radius: 34upx;
						padding: 0 140upx 0 60upx;
						box-sizing: border-box;
						font-size: 24upx;
						background-color: #F8F8F8;
					}
					.xzwBtn{
						width: 120upx;
						position: absolute;
						right: 6upx;
						font-size: 26upx;
						background-color: $lightColor;
						color: #fff;
						height: 60upx;
						border-radius: 34upx;
					}
				}
			}
			.tabLine{
				margin-top: -20upx;
			}
		}

		.main {
			margin: 90upx 20upx 0;
			z-index: 10;
			.content {
				background-color: #fff;
				border-radius: 20upx;
				margin: 0 0 24upx 0;
				padding: 22upx 28upx 22upx;
				.header{
					width: 100%;
					display: flex;
					justify-content: space-between;
					align-items: center;
					margin: 0 0 16upx 0;
					.left{
						display: flex;
						align-items: center;
						image{
							border-radius: 50%;
							width: 90upx;
							height: 90upx;
						}
						.info{
							margin: 0upx 0 0 15upx;
							font-size: 32upx;
							.number{
								margin:5upx 0 0 0;
								font-size: 22upx;
								color: #999999;
							}
						}
					}
					.right{
						padding: 0 14upx 0 0;
						display: flex;
						align-items: center;
						justify-content: center;
						position: relative;
						font-size: 24upx;
						color: #fff;
						width:100upx;
						height:50upx;
						background:linear-gradient(270deg,rgba(255,182,0,1) 0%,rgba(255,203,0,1) 100%);
						border-radius:28upx;
						.uni-icons{
							position: absolute;
							top:52%;
							right: 10upx;
							transform: translateY(-50%);
						}
					}
				}
				.address{	
					display: flex;
					align-items: center;
					margin: 0 0 15upx 0;
					color: #999999;

					image{
						width: 22upx;
						height: 26upx;
						margin: 0 10upx 0 0;
					}
					view{
						font-size: 24upx;
						width: 600upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
					}
				}
				.img{
					display: flex;
					align-items: center;
					image{
						margin: 0 12upx 0 0;
						width: 214upx;
						height: 214upx;
						border-radius:10upx;
					}
				}
			}
		}
		.empty {
			text-align: center;
			font-size: 28upx;
			image {
				width: 90upx;
				height: 90upx;
				margin: 40% 0 20upx 0;
			}
		}
	}
</style>
