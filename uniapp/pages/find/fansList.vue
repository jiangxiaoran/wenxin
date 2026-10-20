<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar :title="user_id==$state.userInfo.user_id?'我的粉丝':'Ta的粉丝'" border="true"/>
		<!-- #endif -->
		<view class="main">
			<view class="content" v-for='(item,index) in list' :key="index">
				<view class="left">
					<image :src="item.user_avatar" @click="jump('/find/person?user_id='+item.user_id)"  mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item.user_nickname}}</view>
						<view>你可能感兴趣</view>
					</view>
				</view>
				<view class="right" v-if="item.is_follow==0&item.user_id!==$state.userInfo.user_id" @click="focus(item.user_id,index)">关注</view>
				<view class="right after" v-if="item.is_follow>0&item.user_id!==$state.userInfo.user_id" @click="removeFocus(item.is_follow,index)">已关注</view>
			</view>
		</view>
		<view class="empty" v-if="records==0">
			<image src="/static/icon/empty.png"/>
			<view>{{user_id==$state.userInfo.user_id?'您还没有粉丝~':'Ta还没有粉丝~'}}</view>
		</view>
		<xzw-centerPopup ref="centerPopup" title="确定不再关注？" @confirmClick="confirmClick"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				total: 1,
				page: 1,
				records:1,
				is_follow:'',
				index:'',
				user_id:0
			}
		},
		methods: {
			focus(user_id,index) {
				this.$post('index.php?mdu=moments&ctl=Follow&met=add&typ=json', {
					up_user_id: user_id
				}).then(res => {
					if (res.status == 200) {
						this.list[index].is_follow = res.data.follow_id
						this.toast('关注成功')
					} else {
						this.toast(res.msg)
					}
				})
			},
			removeFocus(is_follow,index) {
				this.$refs.centerPopup.show()
				this.index=index
				this.is_follow=is_follow
			},
			confirmClick() {
				this.$refs.centerPopup.hidden()
				this.$post('index.php?mdu=moments&ctl=Follow&met=remove&typ=json', {
					follow_id: this.is_follow
				}).then(res => {
					if (res.status == 200) {
						this.list[this.index].is_follow = 0
					} else {
						this.toast(res.msg)
					}
				})
			},
			getList() {
				this.$get('index.php?mdu=moments&ctl=Follow&met=fans&typ=json', {
					user_id:this.user_id,
					page: this.page
				}).then(res => {
					this.total=res.data.total
					this.list = this.list.concat(res.data.items)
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
			this.ifParam(e)
			if(this.$state.hasLogin){
				if(e.user_id>0){
					this.user_id=e.user_id
					this.getList()
				}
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
		.main {
			background-color: #fff;
			.content {
				margin: 0 0 0 20upx;
				border-top: 1upx solid #ddd;
				height: 146upx;
				display: flex;
				align-items: center;
				justify-content: space-between;

				.left {
					display: flex;
					align-items: center;

					image {
						width: 88upx;
						height: 88upx;
						border-radius: 50%;
						margin: 0 20upx 0 0;
					}

					.info {
						font-size: 28upx;
					}
				}

				.right {
					border: 1px solid $mainColor;
					color: $mainColor;
					border-radius: 29upx;
					height: 50upx;
					text-align: center;
					line-height: 50upx;
					font-size: 24upx;
					padding: 0 20upx;
					margin: 0 20upx 0 0;
				}

				.after {
					color: #999;
					border: 1px solid #999;
				}
			}
			.content:first-child{
				border: none;
			}
		}
		.empty {
			text-align: center;
			font-size: 28upx;
			image{
				margin: 50% 0 20upx 0;
				width: 66upx;
				height: 66upx;
			}
		}
	}
</style>
