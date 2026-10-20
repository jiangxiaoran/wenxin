<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="账单详情" backgroundColor="#f8f8f8" rightIcon="more-filled" @clickRight="$refs.topPopup.open()"/>
		<!-- #endif -->
		<view class="topBox">
			<image src="/static/icon/tixian.png" />
			<view>提现到余额</view>
			<view>{{duw_amount}}</view>
		</view>
		<view class="explain">
			<view class="left">当前状态</view>
			<view class="right">
				<view class="content">
					<view class="sub"></view>
					<view class="item">
						<view>发起提现</view>
						<view>{{duw_time}}</view>
					</view>
				</view>
				<view class="content">
					<view class="sub"></view>
					<image src="/static/icon/select_after.png"/>
					<view class="item">
						<view>到账时间</view>
						<view>{{duw_time}}</view>
					</view>
				</view>
			</view>
		</view>
		<view class="main">
			<view><text>提现单号</text><text>{{code}}</text></view>
			<view><text>提现金额</text><text> <text class="moneyType">¥</text>{{duw_amount}}</text></view>
			<view><text>申请时间</text><text>{{duw_time}}</text></view>
			<view><text>到账时间</text><text>{{duw_time}}</text></view>
		</view>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				duw_time:'',
				duw_amount:'',
				duw_id:'',
				code:''//提现单号
			};
		},
		onLoad(e) {
			this.ifParam(e)
			if(this.$state.hasLogin){
				// #ifdef H5
				this.wechatShare()
				// #endif
				this.duw_id=e.duw_id
				this.duw_time=e.duw_time
				this.duw_amount=Number(e.duw_amount).toFixed(2) 
				this.code='TX-'+this.duw_time.slice(0,4)+this.duw_time.slice(5,7)+this.duw_time.slice(8,10)+'-'+(this.duw_id*9876).toString().slice(0,4)
			}else{
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss">
	.container {
		padding: 50upx 0 0 0;
		.topBox {
			text-align: center;
			image {
				width: 82upx;
				height: 82upx;
				border-radius: 50%;
			}
			view:nth-child(2) {
				height: 50upx;
				font-size: 32upx;
				margin: 10upx 0 10upx;
			}
			view:nth-child(3) {
				font-size: 48upx;
			}
		}

		.explain {
			margin: 40upx 20upx 20upx;
			padding: 40upx 32upx 0;
			border-radius: 10upx;
			background-color: #fff;
			display: flex;
			color: #999999;
			.left {
				font-size: 28upx;
				width: 180upx;
				margin: -8upx 0 0 0;
			}
			.right {
				.content{
					margin: 9upx 0 0 0;
					display: flex;
					font-size: 24upx;
					border-left: 1px dashed $mainColor;
					box-sizing: border-box;
					position: relative;
					.sub{
						width: 15upx;
						height: 15upx;
						border-radius: 50%;
						background-color: $mainColor;
						margin: -7upx 0 0 -9upx;
					}
					image{
						position: absolute;
						width: 44upx;
						height: 44upx;
						left:-22upx;
						top:-22upx;
						z-index: 100;
					}
					
					.item {
						margin: -15upx 0 0 0;
						padding: 0 0 0 64upx;
						height: 120upx;
						view:nth-child(2) {
							font-size: 20upx;
						}
					}
				}
				.content:last-child {
					border-left: 1upx dashed transparent;
					.sub{
						background-color: #fff;
					}
				}
			}
		}

		.main {
			margin: 0 20upx;
			padding: 25upx 0;
			border-radius: 10upx;
			background-color: #fff;
			view {
				font-size: 28upx;
				height: 80upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				padding: 0 32upx;
				text:first-child {
				color: #999999;
				}
				text:nth-child(2) {
					text-align: right;
					width: 400upx;
					overflow: hidden;
					display: -webkit-box;
					-webkit-line-clamp: 1;
					-webkit-box-orient: vertical;
					.moneyType{
						color: #333;
					}
				}
			}
		}
	}
</style>
