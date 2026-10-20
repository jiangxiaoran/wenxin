<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="扫码核销"/>
		<!-- #endif -->
		<view class="topBox">
			<image  src="/static/icon/scan.png" @click="loadCode()"/>
			<view class="button">
				<view @click="navTo('/seller/saleCode')">取货码核销</view>
				<view @click="navTo('/seller/saleList')">核销记录</view>
			</view>
		</view>
		<view class="footer" @click="navTo('/seller/saleManage')">
			<view>核销订单管理</view>
			<uni-icons type="forward" size="20" color="#999"/>
		</view>
	</view>
</template>

<script>
	export default {
		methods: {
			loadCode(){
				var that=this
				// #ifndef H5
				uni.scanCode({
				    success: function (res) {
						if(res.errMsg=='scanCode:ok'){
							that.submit(res.result)
						}else{
							that.toast('提货码错误')
						}
				    }
				})
				// #endif
				//#ifdef H5
				if (window.navigator.userAgent.toLowerCase().match(/MicroMessenger/i) == 'micromessenger') {
					wx.scanQRCode({
						needResult: 1,
						scanType: ["qrCode", "barCode"],
						success: function (res) {
							that.submit(res.resultStr)
						}
					});
				}else{
					this.navTo('/seller/saleCode')
				}
				// #endif
			},
			submit(chain_code) {
				this.$get('administrator.php?mdu=seller&ctl=Order_Base&met=getOrderByPickUpCode&typ=json',{
					chain_code:chain_code
				}).then(res => {
					if(res.status==200){
						this.navTo('/seller/saleResult?code='+chain_code)
					}else{
						this.toast(res.msg)
					}
				})
			}
		},
		onLoad() {
			if(!this.$state.hasLogin){
				this.jump('/index/login')
			}else{
				// #ifdef H5
				this.wechatShare()
				// #endif
			}
		}
	}
</script>

<style lang="scss">
	.container{
		.topBox{
			text-align: center;
			padding: 60upx 112upx 74upx;
			background-color: #fff;
			image{
				height: 204upx;
				width: 204upx;
				margin: 0 0 36upx 0;
			}
			.button{
				display: flex;
				justify-content: space-between;
				align-items: center;
				view{
					width:204upx;
					height:60upx;
					border-radius:4upx;
					border:1upx solid $mainColor;
					color: $mainColor;
					font-size: 26upx;
					text-align: center;
					line-height: 60upx;
				}
			}
		}
		.footer{
			background-color: #fff;
			margin: 20upx 0 0 0;
			display: flex;
			align-items: center;
			justify-content: space-between;
			height: 112upx;
			padding: 0 20upx;
			font-size: 28upx;
			color: #999;
		}
	}
</style>