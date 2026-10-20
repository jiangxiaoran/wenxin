<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="推广收入" backgroundColor="#f8f8f8"/>
		<!-- #endif -->
		<xzw-tab v-model="current" :tabs="items" @change="change($event)"  lineColor="#FFAA00" activeColor="#333" color="#777"/>
		<view class="main">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="top">
					<view><image :src="toImgSize(item.user_avatar)" mode="aspectFill"/>{{item.user_nickname}}</view>
					<view>{{item.ugc_amount}}</view>
				</view>
				<view class="bottom">
					<view>购买的订单数量：{{item.ugc_num}}</view>
					<view>奖励</view>
				</view>
				<view class="time">{{item.user_date_time}}</view>
			</view>
		</view>
		<view v-if="records==0" class="emptyBox">
			<image src="/static/icon/yue3.png"/>
			<view>还没有数据~</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				current:0,
				items:['一级粉丝','二级粉丝','三级粉丝'],
				page:1,
				total:1,
				records:1,
				list:[]
			};
		},
		methods: {
			change(e){
				this.current=e
				this.page=1
				this.list=[]
				this.getList()
			},
			getList() {
				this.$get('index.php?ctl=Distribution_User&met=listsCommission&typ=json',{
					page:this.page,
					ugc_level:this.current+1
				})
				.then(res => {
					this.list=this.list.concat(res.data.items)
					this.total=res.data.total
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
		padding: 110upx 0 0 0;
		.tabLine{
			position: fixed;
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			/* #ifndef MP-WEIXIN */
			top:80upx;
			margin-top:var(--status-bar-height);
			/* #endif */
			z-index: 100;
			width: 100%;
		}
		.main{
			.content{
				margin: 0 20upx 20upx;
				background-color: #fff;
				border-radius: 20upx;
				padding: 32upx;
				box-sizing: border-box;
				font-size: 28upx;
				.top{
					display: flex;
					align-items: center;
					justify-content: space-between;
					view:first-child{
						display: flex;
						align-items: center;
						image{
							height: 40upx;
							width: 40upx;
							border-radius: 50%;
							margin: 0 20upx 0 0;
						}
					}
					view:last-child{
						color: #FFAA00;
					}
				}
				.bottom{
					margin: 20upx 0 0 0;
					display: flex;
					align-items: center;
					justify-content: space-between;
				}
				.time{
					margin:20upx 0 0 0;
					display:flex;
					align-items: center;
					justify-content: space-between;
					color: #FFAA00;
				}
			}
		}
		.emptyBox{
			text-align: center;
			font-size: 24upx;
			image{
				height: 80upx;
				width: 96upx;
				margin: 50% 0 22upx;
			}
		}
	}
</style>
