<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="我的粉丝" backgroundColor="#f8f8f8"/>
		<!-- #endif -->
		<view class="main">
			<view class="content" v-for="(item,index) in list" :key="index">
				<xzw-imgcache :src="toImgSize(item.user_avatar,200)" mode="aspectFill"/>
				<view class="info">
					<view>用户名：{{item.user_nickname}}</view>
					<view>注册时间：{{item.user_time}}</view>
				</view>
			</view>
		</view>
		<view class="emptyBox" v-if="records==0">
			<image src="/static/icon/empty2.png"/>
			<view>你还没有粉丝</view>
		</view>
		<uni-load-more :status="more" v-if="records>0" />
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				page:1,
				total:1,
				records:1,
				more:''
			};
		},
		methods:{
			getList() {
				this.more='loading'
				this.$post('index.php?ctl=Distribution_User&met=lists&typ=json',{
					page:this.page
				}).then(res => {
					this.list=this.list.concat(res.data.items)
					this.total=res.data.total
					this.records=res.data.records
					if(this.page==this.total||this.total==0){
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
		padding: 20upx 0 0 0;
		.main{
			margin: 0 20upx 20upx;
			.content{
				background-color: #fff;
				display: flex;
				align-items: center;
				margin: 0 0 25upx 0;
				border-radius: 10upx;
				height: 152upx;
				image{
					margin: 0 14upx 0 18upx;
					width: 124upx;
					height: 124upx;
					border-radius: 50%;
				}
				.info{
					font-size: 28upx;
					view:last-child{
						margin: 10upx 0 0 0;
						font-size: 24upx;
						color: #999999;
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
				margin: 40% 0 16upx;
			}
		}
	}
</style>
