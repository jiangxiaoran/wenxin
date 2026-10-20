<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="直播中心"  backgroundColor="#FF8599"  color="#fff" @clickLeft="reLaunch('/index/index')" :default="false"/>
		<!-- #endif -->
		<view class="topBox" :class="{topBox2:(current==0&records>0)||(current==1&foucusRecords>0)}">
			<view class="fixBox">
				<view class="header">
					<image src="/static/icon/search3.png"/>
					<input type="text" placeholder="请输入商品/主播" placeholder-style="color:#fff" v-model="keywords" @click="jump('/video/search')" disabled>
				</view>
				<xzw-tab :tabs="['更多','关注']"  :lineScale="0.2" v-model="current" @change="change" bgColor="transparent" activeColor="#fff" lineColor="#fff" color="#fff"/>
			</view>
		</view>
		<view class="videoBox" v-if="current==0&records>0">
			<view class="content" v-for="(item,index) in list" :key="index" @click="goPlay(item.store_id,item.room_id,item.id,item.play_url)">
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
		<view class="focusBox" v-if="current==1&foucusRecords>0">
			<view class="content" v-for="(item,index) in focusList" :key="index">
				<view class="top">
					<image :src="toImgSize(item.broadcast.anchor_image,300)" mode="aspectFill"/>
					<view class="tip" v-if="item.fensi_status==2">
						<view class="left"><view></view>直播中</view>
						<view class="right">{{item.broadcast.fensi_num}}观看</view>
					</view>
					<view class="tip already" v-if="item.fensi_status==1">
						<view class="left">回放</view>
						<view class="right">{{item.broadcast.fensi_num}}观看</view>
					</view>
				</view>
				<view class="bottom">
					<image :src="toImgSize(item.broadcast.anchor_image)" mode="aspectFill"/>
					<view>{{item.broadcast.anchor_name}}</view>
				</view>
			</view>
		</view>
		<uni-load-more :status="more" v-if="records>0&current==0"/>
		<view v-if="(current==0&records==0)||(current==1&foucusRecords==0)" class="emptyBox">
			<image src="/static/icon/empty2.png"/>
			<view>这里空空的~</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				current:0,
				list:[],
				page:1,
				total:1,
				records:-1,
				focusList:[],
				foucusRecords:-1,
				keywords:'',
				cateList:[],
				show:true,
				more:'loading'
			};
		},
		methods:{
			goPlay(store_id,room_id,id,play_url){
				// #ifdef APP-PLUS
					let that = this;
					uni.preloadPage({
						url:'./play2',
						success:function(){
							that.jump('/video/play2?storeId='+store_id+'&roomId='+room_id+'&sysRoomId='+id+'&mp4='+play_url)
						},
						fail:function(){
							console.log('预加载失败')
						}
					})
				// #endif
				// #ifdef H5
					this.jump('/video/play?storeId='+store_id+'&roomId='+room_id+'&sysRoomId='+id+'&mp4='+play_url)
				// #endif
				// #ifdef MP-WEIXIN
					this.toast('小程序直播需要申请直播权限')
				// #endif
			},
			change(e){
				this.current = e
				if(this.current==0&this.list.length==0){
					this.getVideo()
				}
				if(this.current==1&this.focusList.length==0){
					if(this.$state.hasLogin){
						this.getFocus()
					}else{
						this.foucusRecords=0
						setTimeout(()=>{
							this.jump('/index/login')
						},10)
					}
				}
			},
			getVideo(){
				this.more = 'loading'
				this.$get('index.php?ctl=Zhibo&met=getZhuBoList&typ=json',{
					page:this.page,
					rows:10,
					keywords:this.keywords
				}).then(res => {
					this.list=this.list.concat(res.data.items)
					this.total=res.data.total
					this.records=res.data.records
					for (let i in this.list) {
						this.list[i].goods2=[]
						for (let j in this.list[i].goods) {
							this.list[i].goods2.push(this.list[i].goods[j]);
						}
					}
					if (this.page == this.total||this.total==0) {
						this.more = "no"
					} else {
						this.more = "more"
					}
				})
			},
			getFocus() {
				this.$get('index.php?ctl=Zhibo&met=getGuanZhuList&typ=json')
				.then(res => {
					this.focusList = res.data.items
					this.foucusRecords=res.data.records
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getVideo()
			}
		},
		onLoad() {
			this.getVideo()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	page{
		background-color: #F8F8F8;
	}
	.container{
		padding: 0 0 20upx;
		.topBox{
			background-color: #FF8599;
			height: 180upx;
			border-radius: 0;
			.fixBox{
				padding: 10upx 0 0 0;
				width: 750upx;
				position: fixed;
				background-color: #FF8599;
				z-index: 100;
				/* #ifndef MP-WEIXIN */
				margin-top:var(--status-bar-height);
				top:80upx;
				/* #endif */
				/* #ifdef MP-WEIXIN */
				top:0;
				/* #endif */
				.header{
					padding:  0 20upx;
					position: relative;
					input{
						background-color: #FFA8B6;
						border-radius: 34upx;
						font-size: 24upx;
						height: 60upx;
						padding: 0 0 0 50upx;
					}
					image{
						height: 36upx;
						width: 36upx;
						position: absolute;
						left:30upx;
						top:50%;
						transform: translateY(-50%);
						
					}
				}
			}
			&.topBox2{
				height: 260upx;
				border-radius: 0 0 76upx 76upx;
			}
		}

		.videoBox{
			margin: -90upx 20upx 0;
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
		.focusBox{
			margin: -90upx 20upx;
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
			.content{
				width: 340upx;
				margin: 0 0 15upx 0;
				background-color: #fff;
				border-radius: 15upx;
				.top{
					position: relative;
					height: 340upx;
					image{
						width: 340upx;
						height: 340upx;
						border-radius: 15upx;
					}
					.tip{
						position: absolute;
						z-index: 10;
						width: 194upx;
						font-size: 20upx;
						display: flex;
						align-items: center;
						bottom: 24upx;
						left:18upx;
						border-radius: 6upx;
						color: #fff;
						.left{
							width: 50%;
							border-radius: 6upx 0 0 6upx;
							text-align: center;
							background-color:#FF8599;
							display: flex;
							align-items: center;
							justify-content: center;
							height: 34upx;
							line-height: 36upx;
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
							text-align: center;
							height: 34upx;
							line-height: 36upx;
							background: rgba(0,0,0,.5);
							width: 50%;
							border-radius: 0 6upx 6upx 0;
						}
					}
					.already{
						.left{
							background-color: #73A8D3;
							width: 40%;
						}
						.right{
							width: 60%;
						}
					}
				}
				.bottom{
					display: flex;
					align-items: center;
					height: 84upx;
					image{
						margin: 0 16upx 0 0;
						width: 57upx;
						height: 57upx;
						border-radius: 50%;
					}
					view{
						font-size: 26upx;
						overflow: hidden;
						width: 250upx;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
					}
				}
			}
		}
		.emptyBox {
			text-align: center;
			font-size: 28upx;
			image{
				margin: 36% 0 20upx 0;
				width: 280upx;
				height: 184upx;
			}
		}
	}
</style>
