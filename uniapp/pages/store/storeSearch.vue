<template>
	<view class="container">
		<xzw-topSearch word="请输入店铺名" @toSearch="toSearch" border="#ffcb00"/>
		<view class="main" v-if="records>0">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="header" @click="jump('/store/store?store_id='+item.store_id)">
					<view class="left">
						<image :src="toImgSize(item.store_logo)" mode="aspectFill"/>
						<view class="info">
							<view class="name">{{item.store_name}}</view>
							<view class="number">粉丝数{{item.store_favorite_num}}</view>
						</view>
					</view>
					<view class="right">进店<uni-icons type="forward" size="16" color="#fff"/></view>
				</view>
				<view class="img">
					<xzw-imgcache :src="toImgSize(item2.product_image,250)"  v-if="index2<3" mode="aspectFill" v-for="(item2,index2) in item.goods.items" :key="index2" @click="jump('/goods/detail?product_id='+item2.product_id)"/>
				</view>
			</view>
		</view>
		<view class="empty" v-if="records==0">
			<image src="/static/icon/store2.png" mode="aspectFit" />
			<view>未找到相关店铺~</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				page:1,
				records:1,
				total:1,
				rows:10,
				subsite_id:0,
				keyword:''
			};
		},
		methods:{
			toSearch(keyword){
				if(keyword!==''){
					if(this.keyword!==keyword){
						this.keyword=keyword
						this.page=1
						this.list=[]
						this.getList()
					}
				}
			},
			getList(){
				this.$get('index.php?ctl=Store&met=lists&typ=json',{
					page:this.page,
					keyword:this.keyword,
					rows:this.rows,
					subsite_id:this.subsite_id
				}).then(res => {
					this.list = this.list.concat(res.data.items)
					this.total=res.data.total
					this.records=res.data.records
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getList()
			}
		},
		onLoad(e) {
			var that=this
			uni.getStorage({
				key: 'selectCity',
				success: function(res) {
					that.subsite_id=res.data.subsite_id
				}
			})
			if(e.keyword){
				this.toSearch(e.keyword)
			}
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	.container{
		padding: 100upx 0 0 0;
		.main{
			/* #ifndef MP-WEIXIN */
			margin: var(--status-bar-height) 20upx 0;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			margin: 0 20upx;
			/* #endif */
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
				.img{
					display: flex;
					image{
						margin: 0 12upx 0 0;
						width: 214upx;
						height: 214upx;
						border-radius:10upx;
					}
				}
			}
		}
		.empty{
			text-align: center;
			font-size: 28upx;
			image {
				width: 82upx;
				height: 82upx;
				margin: 370upx 0 10upx 0;
			}
		}
	}
</style>
