<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="核销订单管理"/>
		<!-- #endif -->
		<xzw-tab :tabs="items" v-model="current" @change="change($event)"  bgColor="#F8F8F8" :lineScale="0.2" :activeColor="$mainColor" :lineColor="$mainColor"/>
		
		<view class="main">
			<view class="infoBox" v-for="(item,index) in list" :key="index" @click="jump('/seller/saleDetail?type='+current+'&order_id='+item.order_id)">
				<view class="good">
					<image :src="item.order_item_image" mode="aspectFill"/>
					<view class="right">
						<view class="name">{{item.item_name}}</view>
						<view class="number">
							<view class="spec">{{item.spec_info!='null'?item.spec_info:''}}</view>
							<view class="price">
								<view><text class="moneyType">¥</text>{{item.order_item_unit_price}}<text>x{{item.order_item_quantity}}</text></view>
							</view>
						</view>
					</view>
				</view>
				<view class="bottom">
					<view v-if="item.order_verification_finished_time.slice(0,2)!=='00'">{{current==0?'付款时间':'核销时间'}}：{{item.order_verification_finished_time}}</view>
					<view v-if="item.order_verification_finished_time.slice(0,2)=='00'">待付款</view>
					<view v-if="current==1">核销员：{{item.verification_user}}</view>
				</view>
			</view>
		</view>
		<view v-if="records==0" class="empty">
			<image src="/static/icon/seller_order2.png" mode="aspectFit"/>
			<view>还没相关订单</view>
		</view>

		<uni-load-more :status="more" v-if="records>0"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				records:1,
				page:1,
				rows:8,
				more:'',
				current:0,
				items:["未核销","已核销"],
				end:false
			};
		},
		methods: {
			change(e){
				this.current=e
				this.end=false
				this.page=1
				this.list=[]
				this.getList()
			},
				
			getList() {
				this.more="loading"
				this.$get('index.php?ctl=Index&met=verification&typ=json',{
					page:this.page,
					rows:this.rows,
					type:this.current,
					sidx:'order_id',
					sord:'DESC'
				})
				.then(res => {
					var arr=res.data
					if(arr.length==0){
						this.end=true
					}
					this.list=this.list.concat(res.data)
					this.records=this.list.length
					this.more = "no"
				})
			}
		},
		onReachBottom() {
			if (!this.end) {
				this.page++
				this.getList()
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
		.tabLine{
			position: fixed;
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			/* #ifndef MP-WEIXIN */
			top:80upx;
			margin-top: var(--status-bar-height);
			/* #endif */
			z-index: 100;
			width: 100%;
		}
		.main {
			margin: 100upx 20upx 0;

			.infoBox{
				border-radius: 10upx;
				background-color: #fff;
				padding: 46upx 20upx 0;
				box-sizing: border-box;
				height: 324upx;
				margin: 0 0 20upx;
				.good{
					display: flex;
					padding: 0 0 38upx 0;
					border-bottom: 1upx solid #EDEDED;
					image{
						width: 150upx;
						height: 150upx;
						margin: 0 20upx 0 0;
					}
					.right{
						width: 540upx;
						.name{
							height: 80upx;
							font-size: 28upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.number{
							margin: 20upx 0 0 0;
							display: flex;
							justify-content: space-between;
							.spec{
								color: #999;
								font-size: 26upx;
							}
							.price{
								font-size: 32upx;
								color: $redColor;
								text:last-child{
									margin: 0 0 0 8upx;
									color: #999;
									font-size: 26upx;
								}
							}
						}
					}
				}
				.bottom{
				   height: 86upx;
				   display: flex;
				   align-items: center;
				   justify-content: space-between;
				   font-size: 26upx;
				   view:first-child{
					   color: #999;
					   font-size: 24upx;
				   }
				}
			}
		}
		.empty {
			margin-top: 45%;
			text-align: center;
			image {
				height: 92upx;
				width: 76upx;
			}
			view {
				margin: 22upx 0 0 0;
				font-size: 28upx;
			}
		}
	}
</style>
