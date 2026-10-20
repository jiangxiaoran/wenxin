<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar bgColor="#f8f8f8"/>
		<!-- #endif -->
		<xzw-topSearch  word="搜索主播" @input="input" @toSearch="goSearch" @clear="clear"/>
		<view class="historyBox" v-if="history.length>0&keywords==''">
			<view class="title">
				<view>历史搜索</view>
				<uni-icons type="trash" size="14" color="#333" @click="clearHistory" />
			</view>
			<view class="content">
				<view class="item" v-for="(item,index) in history" :key="index" @click="toSearch(item)">{{item}}</view>
			</view>
		</view>
		
		<view class="main" v-if="list.length!==0&!listShow&&keywords!==''">
			<view class="content" v-for="(item,index) in list" :key="index" @click="jump('/video/play?storeId='+item.store_id+'&roomId='+item.room_id+'&sysRoomId='+item.id+'&mp4='+item.play_url+'&jpg='+item.jpg)">{{item.broadcast_title}}</view>
		</view>
		<view class="list" v-if="list.length!==0&listShow">
			<view class="content" v-for="(item,index) in list" :key="index" @click="jump('/video/play?storeId='+item.store_id+'&roomId='+item.room_id+'&sysRoomId='+item.id+'&mp4='+item.play_url+'&jpg='+item.jpg)">
				<view class="leftBox">
					<image :src="toImgSize(item.broadcast_image,300)" mode="aspectFill"/>
					<view class="tip" :class="{already:item.status==0}">
						<view class="left">{{item.status==0?'回放':'直播中'}}</view>
						<view class="right">{{item.online>9999?Math.floor(item.online/10000)+'万':item.online}}观看</view>
					</view>
				</view>
				<view class="rightBox">
					<view class="title">{{item.broadcast_title}}</view>
					<view class="center">
						<xzw-imgcache :src="toImgSize(item.zhuboinfo.anchor_image)" mode="aspectFill"/>{{item.zhuboinfo.anchor_name}}
					</view>
					<view class="bottom">
						<view v-for="(item2,index2) in item.goods2" :key="index2" class="img">
							<xzw-imgcache :src="toImgSize(item2.product_image,200)" mode="aspectFill" v-if="index2<2"/>
							<view v-if="item.goods2.length>2&index2==1">{{item.goods2.length-2}}+</view>
						</view>
					</view>
				</view>
			</view>
		</view>
		<view v-if="emptyShow&keywords!=''" class="emptyBox">
			<image src="/static/icon/empty2.png"/>
			<view>这里空空的~</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				keywords:'',
				page:1,
				total:1,
				list:[],
				history:[],
				listShow:false,
				emptyShow:false
			};
		},
		methods:{
			clear(){
				this.keywords=''
				this.emptyShow=false
			},
			clearHistory() {
				uni.removeStorage({
					key: this.$md5('videoKeyword')
				})
				this.history=[]
			},
			goSearch(keyword){
				this.keywords=keyword
				if (this.keywords!== '') {
					if (this.history.indexOf(this.keywords) == -1) {
						this.history.unshift(this.keywords);
					}
					if (this.history.length > 12) {
						this.history.pop()
					}
					uni.setStorage({
						key: this.$md5('videoKeyword'),
						data: this.history
					})
					this.toSearch(this.keywords)
				}else{
					this.emptyShow=false
				}
			},
			toSearch(keyword){
				this.keywords=keyword
				this.listShow=true
				this.$get('index.php?ctl=Zhibo&met=getZhuBoList&typ=json',{
					page:this.page,
					keywords:this.keywords
				}).then(res => {
					this.list=res.data.items
					for (let i in this.list) {
						this.list[i].goods2=[]
						for (let j in this.list[i].goods) {
							this.list[i].goods2.push(this.list[i].goods[j]);
						}
					}
					this.total=res.data.total
					if(res.data.items.length==0){
						this.emptyShow=true
					}
				})
			},
			input(keyword){
				this.keywords=keyword
				this.emptyShow=false
				this.listShow=false
				if(this.keywords==''){
					this.list=[]
				}else{
					this.$get('index.php?ctl=Zhibo&met=getZhuBoList&typ=json',{
						page:this.page,
						keywords:this.keywords
					}).then(res => {
						this.list=res.data.items
						this.total=res.data.total
						if(res.data.items.length==0){
							this.emptyShow=true
						}
					})
				}
			}
		},
		onLoad() {
			var that = this
			uni.getStorage({
				key: this.$md5('videoKeyword'),
				success: function(res) {
					that.history = res.data
				}
			})
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	.container{
		.historyBox {
			margin: 100upx 0 0 0;
			padding: 20upx 30upx 0;
			background-color: #fff;
			.title {
				font-size: 28upx;
				font-weight: bold;
				display: flex;
				align-items: center;
				justify-content: space-between;
				.uni-icons {
					font-weight: normal;
				}
			}
			.content {
				display: flex;
				flex-wrap: wrap;
				padding: 10upx 0 70upx;
				.item {
					font-size: 24upx;
					min-width: 30upx;
					text-align: center;
					margin: 22upx 24upx 0 0;
					height: 48upx;
					line-height: 48upx;
					border-radius: 20upx;
					padding: 0 22upx;
					background-color: #F8F8F8;
				}
			}
		}
		.main{
			margin: 100upx 0 0 0;
			width: 100%;
			height: 100%;
			background-color: #fff;
			.content{
				margin: 0 20upx;
				line-height: 80upx;
				font-size: 28upx;
				height: 80upx;
				border-bottom: 1upx solid #eee;
			}
			.content:last-child{
				border: none;
			}
		}
		.list{
			margin: 100upx 20upx 0;
			.content{
				background-color: #fff;
				display: flex;
				height: 320upx;
				border-radius: 15upx;
				margin: 0 0 20upx 0;
				.leftBox{
					position: relative;
					.tip{
						position: absolute;
						font-size: 20upx;
						display: flex;
						align-items: center;
						bottom: 24upx;
						left:18upx;
						border-radius: 6upx;
						color: #fff;
						.left{
							width: 100upx;
							border-radius: 6upx 0 0 6upx;
							background-color:#FF8599;
							height: 36upx;
							display: flex;
							align-items: center;
							justify-content: center;
							view{
								background-color: #fff;
								height: 10upx;
								width: 10upx;
								display: inline-block;
								border-radius: 50%;
								margin: 0 5upx 0 0;
							}
						}
						.right{
							height: 36upx;
							display: flex;
							align-items: center;
							justify-content: center;
							background: rgba(0,0,0,.5);
							padding: 0 15upx;
							border-radius: 0 6upx 6upx 0;
						}
					}
					.already{
						.left{
							background-color: #73A8D3;
							width: 70upx;
						}
						.right{
							padding: 0 15upx;
						}
					}
					image{
						height: 320upx;
						width: 320upx;
						border-radius: 15upx 0 0 15upx;
					}
				}
				.rightBox{
					padding: 20upx 30upx;
					flex:1;
					.title{
						font-size: 28upx;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
						width: 330upx;
					}
					.center{
						margin:22upx 0;
						display: flex;
						align-items: center;
						font-size: 26upx;
						color: #999999;
						image{
							margin: 0 12upx 0 0;
							width: 44upx;
							height: 44upx;
							border-radius: 50%;
						}
					}
					.bottom{
						display:flex;
						.img{
							width: 138upx;
							height: 138upx;
							margin: 0 16upx 0 0;
							position: relative;
							image{
								width: 138upx;
								height: 138upx;
								border-radius: 10upx;
							}
							view{
								display: flex;
								align-items: center;
								justify-content: center;
								color: #fff;
								border-radius: 10upx;
								position: absolute;
								left: 0;
								top:0;
								right: 0;
								bottom: 0;
								background-color: rgba(0,0,0,0.3);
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
				margin: 55% 0 16upx;
			}
		}
	}
</style>
