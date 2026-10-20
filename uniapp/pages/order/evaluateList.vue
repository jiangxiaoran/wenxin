<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="评价中心" :default="false" @clickLeft="clickLeft"/>
		<!-- #endif -->
		<xzw-tab  :tabs="items" v-model="current" @change="change($event)"  :activeColor="mainColor" :lineColor="mainColor" :lineScale="0.2"/>
		<!-- 待评价 -->
		<view class="content" v-for="(item,index) in list[current]" :key="index" v-if="current==0">
			<view class="store" v-if="!is_mp">
				<view class="left" @click="jump('/store/store?store_id='+item.store_id)">
					<image src="/static/icon/shop.png" />
					<text>{{item.store_name}}</text>
					<uni-icons type="arrowright" size="12" color="#999" />
				</view>
			</view>
			<view class="good" v-for="(item2,index2) in item.item" :key="index2" @click="goGood(item2.product_id,item.micro_store_id)">
				<image :src="toImgSize(item2.order_item_image,200)" mode="aspectFill" lazy-load/>
				<view class="info">
					<view class="shangBox">
						<view class="name">{{item2.item_name}}</view>
						<view class="price"><text>¥</text>{{item2.order_item_payment_amount.toFixed(2)}}</view>
					</view>
					<view class="xiaBox">
						<text class="spec">{{item2.spec_info!=='null'?item2.spec_info:''}}</text>
						<text>x{{item2.order_item_quantity}}</text>
					</view>
				</view> 
			</view>
			<view class="button">
				<view @click="goEvaluate(item.order_id,item.kind_id)">评价</view>
			</view>
		</view>
		<!-- 已评价 -->
		<view class="content" v-for="(item,index) in list[current]" :key="index" v-if="current==1">
			<view class="store" v-if="!is_mp">
				<view class="left" @click="jump('/store/store?store_id='+item.store_id)">
					<image src="/static/icon/shop.png" />
					<text>{{item.store_name}}</text>
					<uni-icons type="arrowright" size="12" color="#999" />
				</view>
			</view>
			<view class="alreadyGood" v-for="(item2,index2) in item.item" :key="index2">
				<view class="goodInfo" @click="goGood(item2.product_id,item.micro_store_id)">
					<image :src="toImgSize(item2.order_item_image,200)" mode="aspectFill" lazy-load />
					<view class="info">
						<view class="shangBox">
							<view class="name">{{item2.item_name}}</view>
							<view class="price"><text>¥</text>{{item2.order_item_payment_amount.toFixed(2)}}</view>
						</view>
						<view class="xiaBox">
							<text class="spec">{{item2.spec_info!=='null'?item2.spec_info:''}}</text>
							<text>x{{item2.order_item_quantity}}</text>
						</view>
					</view>
				</view>
				<view class="evaluateBox" @click="jump('/goods/evaluateDetail?comment_id='+item2.commentInfo.comment_id)" v-if="item2.commentInfo">
					<view class="rate"><view>评价</view><uni-rate disabled size="14" margin="5" :value="item2.commentInfo.comment_scores" max='5' :active-color="mainColor"/></view>
					<view class="text">{{item2.commentInfo.comment_content}}</view>
					<view class="img">
						<view v-for="(item3,index3) in item2.commentInfo.comment_image" :key="index3">
							<image :src="item3"  mode="aspectFill"/>
						</view>
					</view>
				</view>
			</view>
		</view>
		<view class="empty" v-if="records[current]==0">
			<image src="/static/icon/emptyOrder.png" />
			<view>您还没有相关的订单～</view>
		</view>
		<uni-load-more :status="more"  v-if="records[current]>0"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				items: ['待评价', '已评价'],
				current: 0,
				kind_id: 1201,//1201普通商品1202虚拟
				list:[[],[]],
				page:[1,1],
				total:[1,1],
				records:[1,1],
				more:'',
				moreArr:['',''],
				mainColor:'',
				is_mp:false
			}
		},
		methods: {
			clickLeft(){
				if(this.is_mp){
					this.jump('/shop/index?tab=2&id='+uni.getStorageSync('shopId'))
				}else{
					this.goback()
				}
			},
			goEvaluate(order_id,kind_id){
				var url='/order/evaluate?order_id='+order_id+'&kind_id='+kind_id
				if(this.is_mp){
					url=url+'&is_mp=1'
				}
				this.jump(url)
			},
			goGood(id,micro_store_id){
				if(this.is_mp){
					if(micro_store_id>0){
						uni.setStorageSync('micro_store_id',micro_store_id.toString())
					}
					this.jump('/goods/detail?is_mp=1&product_id='+id)
				}else{
					this.jump('/goods/detail?product_id='+id)
				}
			},
			change(e) {
				this.current = e
				if(this.list[this.current].length==0){
					this.getList()
				}else{
					this.more=this.moreArr[this.current]
				}
			},
			getList() {
				var current=this.current
				this.more='loading'
				var data={
					state_type: this.current==0?"state_noeval":"state_noevaled",
					page: this.page[this.current],
					kind_id: this.kind_id,
					rows:10
				}
				if(this.is_mp){
					data.is_mp=1
				}
				this.$post('index.php?ctl=User_Order&met=lists&typ=json',data)
				.then(res => {
					this.list[current] = this.list[current] .concat(res.data.items)
					this.total[current] = res.data.total==0?1:res.data.total
					this.records[current]=res.data.records
					if (this.page[current] == this.total[current]) {
						this.moreArr[current] = "no"
					} else {
						this.moreArr[current] = "more"
					}
					this.more=this.moreArr[current]
				})
			}
		},
		onReachBottom() {
			if (this.page[this.current] < this.total[this.current]) {
				this.page[this.current]++
				this.getList()
			}
		},
		onLoad(e) {
			if(e.kind_id==1202){
				this.kind_id=1202
			}
			if(e.current==1){
				this.current=1	
			}
			if(e.is_mp){
				this.is_mp=true
			}
			this.mainColor=this.$mainColor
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
	.container {
		/* #ifdef MP-WEIXIN */
		padding-top: 110upx;
		/* #endif */
		/* #ifndef MP-WEIXIN */
		padding-top: 120upx;
		/* #endif */
		.tabLine {
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top:80upx;
			margin-top: var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			z-index: 100;
			padding: 10upx 24upx;
			box-sizing: border-box;
			width: 750upx;
		}

		.content {
			background-color: #fff;
			margin: 0 0 20upx 0;
			border-radius: 18upx;
			padding: 20upx 26upx 20upx 30upx;
			box-sizing: border-box;

			.store {
				height: 50upx;
				font-size: 32upx;
				display: flex;
				align-items: center;

				.left {
					display: flex;
					align-items: center;
					height: 20upx;
					image {
						width: 32upx;
						height: 28upx;
						margin: 0 16upx 0 0;
					}

					.uni-icons {
						margin: 4upx 0 0 10upx;
					}
				}
			}

			.good {
				display: flex;
				align-items: center;
				margin: 20upx 0 20upx 0;
				background-color: #f3f3f3;
				border-radius: 10upx;
				image {
					border-radius: 10upx;
					width: 160upx;
					height: 160upx;
				}

				.info {
					padding:10upx 10upx 10upx 20upx;
					width: 540upx;	
					height: 160upx;
					box-sizing: border-box;
					.shangBox {
						display: flex;
						justify-content: space-between;
						font-size: 28upx;

						.name {
							width: 320upx;
							height: 80upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
					}

					.xiaBox {
						margin: 15upx 0 0 0;
						color: #999999;
						font-size: 26upx;
						display: flex;
						align-items: center;
						justify-content: space-between;
						.spec{
							width: 430upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 1;
							-webkit-box-orient: vertical;
						}
					}
				}
			}

			.button {
				display: flex;
				flex-direction: row-reverse;
				view {
					width: 186upx;
					height: 60upx;
					border-radius: 43upx;
					text-align: center;
					line-height: 60upx;
					font-size: 26upx;
					margin: 0 0 0 18upx;
					border: 1upx solid $mainColor;
					color: $mainColor;
				}
			}
			.alreadyGood{
				border-bottom: 1upx solid #ddd;
				.goodInfo{
					background-color: #f3f3f3;
					display: flex;
					border-radius: 10upx;
					margin: 20upx 0 0 0;
					image {
						border-radius: 10upx;
						width: 160upx;
						height: 160upx;
					}
					.info {
						padding:10upx 10upx 10upx 20upx;
						width: 540upx;	
						height: 160upx;
						box-sizing: border-box;
						.shangBox {
							display: flex;
							justify-content: space-between;
							font-size: 28upx;

							.name {
								width: 320upx;
								height: 80upx;
								overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 2;
								-webkit-box-orient: vertical;
							}
						}
						.xiaBox {
							margin: 15upx 0 0 0;
							color: #999999;
							font-size: 26upx;
							display: flex;
							align-items: center;
							justify-content: space-between;
							.spec{
								width: 430upx;
								overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 1;
								-webkit-box-orient: vertical;
							}
						}
					}
				}
				.evaluateBox{
					.rate{
						margin: 10upx 0 0 0;
						display:flex;
						align-items: center;
						font-size: 28upx;
						.uni-rate{
							margin: 8upx 0 0 0;
						}
					}
					.text{
						font-size: 28upx;
						margin: 10upx 0 10upx 0;
					}
					.img{
						display: flex;
						overflow-x: auto;
						image{
							width: 166upx;
							height: 166upx;
							margin: 0 10upx 0 0;
						}
					}
				}
			}
			.alreadyGood:last-child{
				border: none;
			}
		}
		.empty {
			text-align: center;
			color: #999999;
			font-size: 24upx;
			margin: 100upx 0 158upx;
			image {
				width: 148upx;
				height: 142upx;
				margin: 158upx 0 30upx 0;
			}
		}
	}
</style>
