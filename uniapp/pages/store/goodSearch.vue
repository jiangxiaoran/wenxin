<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<xzw-topSearch word="店铺内搜索" @toSearch="toSearch" :rightBgColor="mainColor" border="#fff" rightColor="#fff"/>
		<view class="goodsBox" v-if="show">
			<view class="goodsLine">
				 <view :class="current!==0?'item':'item active'" @click="changeType(0)"><text>综合</text><view></view></view>
				 <view :class="current!==1?'item':'item active'" @click="changeType(1)"><text>人气</text><view></view></view>
				 <view :class="current!==2?'item':'item active'" @click="changeType(2)"><text>销量</text><view></view></view>
				 <view :class="current!==3?'item':'item active'" @click="changeType(3)">
					 <text>价格</text>					 
					 <uni-icons type="arrowup" size="10" v-if="priceType==1&current==3" :color="$mainColor"/>
					 <uni-icons type="arrowdown" size="10" v-if="priceType==2&current==3" :color="$mainColor"/>
					 <view></view>
				 </view>
			</view>
			<view class="content" v-for="(item,index) in goodsList" :key="index" v-if="type==1">
				<view class="logo">
					<view class="tip" v-if="item.activity.activity_type_id==1101">加价购</view>
					<view class="tip tip2" v-if="item.activity.activity_type_id==1102">满赠</view>
					<view class="tip tip3" v-if="item.activity.activity_type_id==1103">限时折扣</view>
					<view class="tip tip4" v-if="item.activity.activity_type_id==1107">满减</view>
					<view class="tip tip5" v-if="item.activity.activity_type_id==1109">积分兑换</view>
					<view class="tip tip6" v-if="item.activity.activity_type_id==1122">秒杀</view>
					<view class="tip tip6" v-if="item.activity.activity_type_id==1142">预售</view>
					<view class="tip tip7" v-if="item.activity.activity_type_id==1123">拼团</view>
					<view class="tip tip8" v-if="item.activity.activity_type_id==1124">砍价</view>
					<view class="tip tip9" v-if="item.is_virtual&!item.activity.activity_type_id">虚拟</view>
					<xzw-imgcache :src="toImgSize(item.product_image,250)" mode="aspectFill"  @click="goUrl(item.item_id)"/>
				</view>
				<view class="info">
					<view class="name" @click="goUrl(item.item_id)">{{item.product_name}}</view>
					<view class="bottom">
						<view class="price" @click="goUrl(item.item_id)">
							¥{{item.activity.activity_item_row.activity_item_price||item.product_unit_price}}
							<text style="margin-left:20upx;color:#ccc;font-weight: normal;font-size:24upx;text-decoration:line-through;">¥{{item.product_market_price}}</text>
							<view class="sale">销量{{item.product_sale_num}}</view>
						</view>
						<view class="number">
							<view class="desc">
								<text>{{item.analytics_row.product_evaluation_num||0}}条评价</text><text>{{item.analytics_row.evaluation_percent||100}}%好评</text>
							</view>
							<image src="/static/icon/car4.png" @click="addCar(item.item_id)" v-if="!addShop">
						</view>
					</view>
				</view>
			</view>
			<view class="content2" v-for="(item,index) in goodsList" :key="index" v-if="type==2" @click="jump('/seller/goodDetail?product_id='+item.product_id)">
				<view class="logo">
					<xzw-imgcache :src="toImgSize(item.product_image,250)" mode="aspectFill"/>
				</view>
				<view class="info">
					<view class="name">{{item.product_name}}</view>
					<view class="bottom">
						<view class="price"><text>利润率</text>{{item.rate}}</view>
						<view class="price"><text>批发价</text>¥{{item.product_unit_price}}</view>
						<view class="price last"><text>销量</text>{{item.product_sale_num}}</view>
					</view>
				</view>
			</view>
			<uni-load-more :status="more" v-if="show" />
		</view>
		<view v-if="empty" class="emptyBox">
			<image src="/static/icon/empty2.png"/>
			<view>未找到相关商品~</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				keyword:'',
				page:1,
				records:1,
				total:1,
				goodsList:[],
				store_id:'',
				current:0,
				priceType:0,
				more:'more',
				show:false,
				empty:false,
				type:1,
				mainColor:'',
				addShop:false
			};
		},
		methods:{
			goUrl(id){
				if(this.addShop){
					this.jump('/goods/detail?addShop=1&item_id='+id)
				}else{
					this.jump('/goods/detail?item_id='+id)
				}
			},
			addCar(item_id) {
				this.$get('index.php?ctl=Cart&met=add&typ=json', {
					item_id: item_id
				}).then(res => {
					if (res.status == 200) {
						this.toast('添加成功')
					} else {
						this.toast(res.msg)
					}
				})
			},
			changeType(e){
				if(this.keyword==''){
					this.show=false
				}
				if(e==3){
					if(this.priceType==0){
						this.priceType=1
					}else if(this.priceType==1){
						this.priceType=2
					}else{
						this.priceType=1
					}
					this.current = e
					this.goodsList=[]
					this.page=1
					this.toSearch(this.keyword)
				}else{
					this.priceType=0
					if(this.current!==e){
						this.current = e
						this.goodsList=[]
						this.page=1
						this.toSearch(this.keyword)
					}
				}
			},
			toSearch(keyword,status){   
				this.keyword=keyword
				if(status!==2){
					this.goodsList=[]
					this.page=1
				}
				this.empty=false
				this.show=true
				this.more = 'loading'
				if(this.current==0){
					var sidx=''
					var sord=''
				}else if(this.current==1){
					var sidx='product_favorite_num'
					var sord='DESC'
				}else if(this.current==2){
					var sidx='product_sale_num'
					var sord='DESC'
				}else{
					if(this.priceType==1){
						var sidx='product_unit_price'
						var sord='ASC'
					}else{
						var sidx='product_unit_price'
						var sord='DESC'
					}
				}
				this.$get('index.php?ctl=Product&met=lists&typ=json',{
					store_id:this.store_id,
					page:this.page,
					keyword:this.keyword,
					sidx:sidx,
					sord:sord,
					rows:10
				}).then(res => {
					this.goodsList = this.goodsList.concat(res.data.items)
					this.total=res.data.total
					if(res.data.records==0){
						this.show=false
						this.empty=true
					}
					this.records=res.data.records
					if (this.page == this.total||this.total<2) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.toSearch(this.keyword,2)
			}
		},
		onLoad(e) {
			this.ifParam(e)
			this.mainColor=this.$mainColor
			if(e.addShop){
				this.addShop=true
			}
			if(e.type){
				this.type=e.type
			}
			if(e.store_id){
				this.store_id=e.store_id
				this.toSearch()
			}
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	.container{
		padding: 120upx 0 20upx 0;
		.goodsBox{
			padding: 70upx 0 0 0;
			.goodsLine{
				width: 750upx;
				height: 90upx;
				position: fixed;
				top:100upx;
				/* #ifndef MP-WEIXIN */
				margin-top:var(--status-bar-height);
				/* #endif */
				background-color: #f8f8f8;
				z-index: 100;
				display: flex;
				align-items: center;
				.item{
					text-align: center;
					width: 25%;
					font-size: 30upx;
				}
				.active{
					color: $mainColor;
					font-weight: bold;
					position: relative;
					.uni-icons{
						position: absolute;
						right:30upx;
						top:50%;
						transform: translateY(-40%);
					}
					view{
						bottom: -10upx;
						left:50%;
						transform: translateX(-50%);
						position: absolute;
						display: inline-block;
						height: 5upx;
						width: 54upx;
						background-color:$mainColor;
					}
				}
			}
			.content {
				margin: 0 20upx 20upx;
				height: 234upx;
				display: flex;
				background-color: #fff;
				border-radius: 10upx;
				.logo {
					margin: 0 20upx 0 0;
					image{
						width: 234upx;
						height: 234upx;
						border-radius: 10upx;
					}
					.tip{
						background:linear-gradient(270deg,rgba(149,241,255,1) 0%,rgba(66,203,223,1) 100%);
						border-radius:10upx 0 10upx 0;
						font-size:26upx;
						position: absolute;
						z-index: 10;
						color: #fff;
						padding: 0 15upx;
					}
					.tip2{
						 background:linear-gradient(270deg,rgba(172,202,255,1) 0%,rgba(112,165,255,1) 100%);
					}
					.tip3{
						background:linear-gradient(270deg,rgba(255,199,5,1) 0%,rgba(255,150,2,1) 100%);
					}
					.tip4{
						background:linear-gradient(270deg,rgba(26,255,163,1) 0%,rgba(45,193,132,1) 100%);
					}
					.tip5{
						background:linear-gradient(270deg,rgba(255,227,69,1) 0%,rgba(255,186,25,1) 100%);
					}
					.tip6{
						background:linear-gradient(270deg,rgba(193,172,255,1) 0%,rgba(164,112,255,1) 100%);
					}
					.tip7{
						background:linear-gradient(270deg,rgba(255,108,142,1) 0%,rgba(229,15,65,1) 100%);
					}
					.tip8{
						background:linear-gradient(270deg,rgba(255,157,149,1) 0%,rgba(240,97,85,1) 100%);
					}
					.tip9{
						background:linear-gradient(270deg,#ffa200 0%,#FF6700 100%);
					}
				}
				.info {
					flex: 1;
					padding: 20upx 10upx 20upx 0;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					.name {
						font-size: 28upx;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.bottom{
						.price {
							color: $redColor;
							font-size: 26upx;
							font-weight: bold;
							margin: 0 0 20upx 0;
							display: flex;
							align-items: center;
							view{
								font-size: 20upx;
								color: #999;
								font-weight: normal;
								margin: 0 0 0 10upx;
							}
						}
						.number {
							color: #999999;
							font-size: 22upx;
							display: flex;
							align-items: center;
							justify-content: space-between;
							.desc{
								text {
									margin: 0 10upx 0 0;
								}
							}
							image{
								width: 30upx;
								height: 30upx;
							}
						}
					}
				}
			}
			.content2 {
				margin: 0 20upx 20upx;
				height: 234upx;
				display: flex;
				background-color: #fff;
				border-radius: 10upx;
				.logo {
					margin: 0 20upx 0 0;
					image{
						width: 234upx;
						height: 234upx;
						border-radius: 10upx;
					}
				}
				.info {
					flex: 1;
					padding: 18upx 10upx 18upx 0;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					.name {
						font-size: 28upx;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.price{
						font-size: 24upx;
						color: $redColor;
						margin: 8upx 0 0 0;
						text{
							color: #999999;
							margin: 0 16upx 0 0;
						}
					}
					.last {
						color: #999999;
						text{
							margin: 0 10upx 0 0;
						}
					}
				}
			}
			.content2:last-child{
				.info{
					border: none;
				}
			}
		}
		.emptyBox {
			text-align: center;
			font-size: 28upx;
			image {
				width: 280upx;
				height: 184upx;
				margin: 50% 0 16upx;
			}
		}
	}
</style>
