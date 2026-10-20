<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  right-icon="more-filled" title="限时折扣"  @clickRight="$refs.topPopup.open()" backgroundColor="#F7744F" color="#fff" />
		  <!-- #endif -->
		<xzw-tab v-model="current" :tabs="items" @change="change($event)" activeColor="#fff" color="#fff" bgColor="#F7744F" lineColor="#fff" v-if="show" scroll/>
		<view :class="records<2?'topBox topBox2':'topBox'" v-if="show"></view>
		<view class="main">
			<view v-for="(item,index) in list" :key="index" class="content" @click="jump('/goods/detail?item_id='+item.item_id)">
				<xzw-imgcache :src="toImgSize(item.product_image,200)" mode="aspectFill"/>
				<view class="info">
					<view class="name">{{item.product_name}}</view>
					<view class="price">
						<view class="left"><text>¥</text>{{item.activity_item_price}}<text>¥</text><text>{{item.item_unit_price||item.product_unit_price}}</text></view>
						<view class="right">
							<view>已抢购</view>
							<view>{{item.activity_salenum}}件</view>
						</view>
					</view>
				</view>
			</view>
		</view>
		<view v-if="records==0" class="emptyBox">
			<image src="/static/icon/good6.png"/>
			<view>这里空空的~</view>
		</view>
		<uni-load-more :status="more" v-if="records>0"/>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				current:0,
				cateList:[],
				items:[],
				show:false,
				category_id:'',
				page:1,
				records:1,
				total:1,
				more:''
			};
		},
		methods: {
			change(e){
				this.current=e
				this.category_id=this.cateList[e].category_id
				this.list=[]
				this.page=1
				this.records=1
				this.getList()
			},
			getList() {
				this.more="loading"
				this.$get('index.php?ctl=Activity&met=discount&typ=json', {
					page:this.page,
					category_id:this.category_id
				}).then(res => {
					if(this.cateList.length==0){
						this.cateList = res.data.category
						for(var i in this.cateList){
							this.items.push(this.cateList[i].name)
						}
						this.show=true
					}
					if(this.category_id!==''){
						this.list =this.list.concat(res.data.items)
						this.total=res.data.total
						this.records=this.list.length
					}
					if(this.category_id==''){
						this.category_id=this.cateList[0].category_id
						this.getList()
					}
					if(this.page < this.total||this.total==0){
						this.more='more'
					}else{
						this.more='no'
					}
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
			this.getList()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>
<style lang="scss">
	.container {
		.tabLine {
			position: fixed;
			width: 750upx;
			z-index: 100;
			padding: 0 0 10upx 0;
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
		}
		.topBox{
			margin: -20upx 0 0 0;
			/* #ifndef MP-WEIXIN */
			margin: 80upx 0 0 0;
			/* #endif */
			width: 100%;
			position: fixed;
			z-index: -1;
			background:linear-gradient(180deg,#F7744F 0%,#F38F94 100%);
			height: 200upx;
			border-radius: 0 0 76upx 76upx;
		}
		.topBox2{
			display: none;
		}
		.main {
			margin: 110upx 20upx 0;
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
						margin: 50upx 0 0 0;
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
							text-align: center;
							view:first-child{
								border-radius: 10upx 10upx 0 0;
								height: 36upx;
								color: #F46650;
								font-size: 20upx;
								background-color: #FFE7EC;
								display: flex;
								align-items: center;
								justify-content: center;
							}
							view:last-child{
								border-radius: 0 0 10upx 10upx;
								height: 40upx;
								font-size: 24upx;
								color: #FAEDFF;
								background-color:#F46650;
								display: flex;
								align-items: center;
								justify-content: center;
							}
						}
					}
				}
			}
		}
		.emptyBox {
			text-align: center;
			font-size: 28upx;
			image {
				width: 74upx;
				height: 82upx;
				margin: 50% 0 20upx;
			}
		}
	}
</style>
