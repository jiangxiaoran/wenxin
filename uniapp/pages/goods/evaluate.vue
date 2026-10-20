<template>
	<view class='container'>
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="商品评价" rightIcon="more-filled"  @clickRight="$refs.topPopup.open()"/>
		<!-- #endif -->
		<view class="main" v-if="show&&totalRecords>0">
			<view class="title"><view>全部评价</view><view><text>好评度</text>{{percent}}%</view></view>
			<view class="header" v-if="sum">
				<view :class="current==0?'active':''" @click="change(0)">全部<text>{{sum}}</text></view>
				<view :class="current==1?'active':''" @click="change(1)">好评<text>{{good}}</text></view>
				<view :class="current==2?'active':''" @click="change(2)">中评<text>{{satisfied}}</text></view>
				<view :class="current==3?'active':''" @click="change(3)">差评<text>{{bad}}</text></view>
				<view :class="current==4?'active':''" @click="change(4)">晒图<text>{{img}}</text></view>
			</view>
			<view class="listBox">
				<view class="item" v-for="(item,index) in list " :key="index" @click="jump('/goods/evaluateDetail?comment_id='+item.comment_id)">
					<view class="top">
						<view class="left">
							<image :src="item.user_avatar" mode="aspectFill"/>
							<view class="info">
								<view class='name' v-if="item.comment_is_anonymous==1">{{item.user_nickname?item.user_nickname.toString().slice(0,1)+'**':item.user_nickname}}</view>
								<view class='name' v-if="item.comment_is_anonymous==0">{{item.user_nickname}}</view>
								<uni-rate size="10" disabled margin="1" :value="item.comment_scores" max='5' :active-color="mainColor"></uni-rate>
							</view>
						</view>
						<view class="right">{{item.comment_time}}</view>
					</view>
					<view class="middle">
						<view class='content'>{{item.comment_content}}</view>
						<scroll-view scroll-x class="img" v-if="item.comment_image">
							<view class="scrollBox">
								<view v-for="(item2,index2) in item.comment_image" :key="index2"  @click.stop="previewImage(item.comment_image,index2)">
									<image :src="item2" mode="aspectFill"/>
								</view>
							</view>
						</scroll-view>
					</view>
					<view class="bottom">
						<view class="left" v-if="item.product_item_row!==''">
							<text v-for="(item3,index3) in item.product_item_row" :key="index3">{{item3}}</text>
						</view>
						<view class="left" v-if="item.product_item_row==''">默认规格</view>
						<view class="right">
							<view class="number">
								<image src="/static/icon/zan.png" v-if="item.helpful==0" @click.stop="like(item.comment_id,index,0)" class="nolike"/>
								<image src="/static/icon/zan2.png" v-if="item.helpful==1" @click.stop="like(item.comment_id,index,1)" class="like"/>
								<view>{{item.comment_helpful}}</view>
							</view>
							<view class="number">
								<image src="/static/icon/message6.png"/>
								<view class="text2">{{item.comment_reply_num}}</view>
							</view>
						</view>
					</view>
				</view>
			</view>
		</view>
		<view v-if="records==0" class="emptyBox">
			<image src="/static/icon/empty2.png"/>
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
				list:[],
				current:0,
				good:'',
				satisfied:'',
				bad:'',
				img:'',
				records:-1,
				percent:'',
				sum:'',//总条数
				page:1,
				rows:10,
				more:'',
				comment_type:'',
				show:false,
				mainColor:'',
				totalRecords:-1
			};
		},
		methods: {
			like(comment_id,index,type){
				this.$post('index.php?ctl=Product&met=commentHelpful&typ=json', {
					comment_id: comment_id
				}).then(res => {
					if(res.status==200){
						if(type==1){
							this.list[index].helpful=0
							this.list[index].comment_helpful=res.data.comment_helpful
						}else{
							this.list[index].helpful=1
							this.list[index].comment_helpful=res.data.comment_helpful
						}
					}
				})
			},
			previewImage(imgArr,index){
				uni.previewImage({
					urls: imgArr,
					current: imgArr[index]
				})
			},
			change(e){
				if(this.current!==e){
					this.page=1
					this.current=e
					this.list=[]
					this.getList()
				}
			},
			getList() {
				if(this.current==0){
					this.comment_type=''
				}else{
					this.comment_type=this.current
				}
				this.more = 'loading'
				this.$get('index.php?ctl=Product&met=comment&typ=json', {
					item_id: this.item_id,
					page:this.page,
					rows:this.rows,
					comment_type:this.comment_type
				}).then(res => {
					if(this.comment_type==''){
						this.totalRecords=res.data.records
					}
					this.show=true
					this.total=res.data.total
					this.list=this.list.concat(res.data.items)
					this.list.splice(0,0)
					this.records=res.data.records
					this.good=res.data.comment_num.good
					this.satisfied=res.data.comment_num.satisfied
					this.bad=res.data.comment_num.bad
					this.img=res.data.comment_num.img
					this.sum=this.good+this.satisfied+this.bad
					if(this.sum>0){
						if(this.good==0){
							this.percent=0
						}else{
							this.percent=(this.good/this.sum*100).toFixed(1)
						}
					}else{
						this.percent=100
					}
					if (this.page == this.total) {
						this.more = "noMore"
					} else {
						this.more = "more"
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
		onLoad(e) {
			this.ifParam(e)
			if(e.item_id){
				this.item_id=e.item_id
				this.mainColor=this.$mainColor
				this.getList()
				// #ifdef H5
				this.wechatShare()
				// #endif
			}
		}
	}
</script>
<style lang="scss">
	page{
		background-color: #fff;
	}
	.container{
		.main{
			padding: 0 30upx;
			.title{
				display: flex;
				align-items: center;
				justify-content: space-between;
				font-size:28upx;
				margin: 32upx 0 32upx 0;
				view:last-child{
					font-size: 28upx;
					text{
						color: #999999;
						margin: 0 10upx 0 0;
					}
				}
			}
			.header{
				display: flex;
				flex-wrap: wrap;
				view{
					min-width: 80upx;
					height: 46upx;
					line-height: 46upx;
					text-align: center;
					background-color: $lowColor;
					border: 1upx solid $lowColor;
					margin: 0 20upx 20upx 0;
					border-radius: 30upx;
					font-size: 24upx;
					padding: 0 15upx;
					text{
						margin: 0 0 0 10upx;
					}
				}
				.active{
					border: 1upx solid $mainColor;
					color: $mainColor;
				}
				view:last-child{
					margin: 0 0 20upx 0;
				}
			}
			.listBox{
				.item{
					border-bottom: 1upx solid #eeeeee;
					padding:46upx 0;
					.top {
						display: flex;
						align-items: center;
						justify-content: space-between;
						margin: 24upx 0;
						font-size: 24upx;
						.left{
							display: flex;
							align-items: center;
							image {
								width: 60upx;
								height: 60upx;
								border-radius: 50%;
								margin: auto 24upx auto 0;
							}			
							.info {	
								.uni-rate {
									margin: 13upx 0 0 -3upx;
								}
							}
						}
						.right{
							color: #999999;
						}
					}
					.middle {
						.content {
							font-size: 24upx;
							margin: 0 0 22upx 0;
						}
						.img {
							.scrollBox{
								display: flex;
								view{							
									margin: 10upx 10upx 0 0;
									width: 172upx;
									height: 172upx;
									image {
										width: 172upx;
										height: 172upx;
									}
								}
							}
						}
					}
					.bottom{
						margin: 28upx 0 0 0;
						display: flex;
						align-items: center;
						justify-content: space-between;
						.left{
							width: 500upx;
							font-size: 24upx;
							color: #999999;
							text{
								margin: 0 10upx 0 0;
							}
						}
						.right{
							display: flex;
							align-items: center;
							.number{
								height: 40upx;
								font-size: 22upx;
								display: flex;
								align-items: center;
								width: 90upx;
								position: relative;
								box-sizing: border-box;
								margin: 0 0 0 10upx;
								image{
									width: 32upx;
									height: 32upx;	
									margin: 0 12upx 0 0;
								}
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
				width: 280upx;
				height: 184upx;
				margin: 50% 0 16upx;
			}
		}
	}
</style>
