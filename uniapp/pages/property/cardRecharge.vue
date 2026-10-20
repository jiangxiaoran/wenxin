<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="充值卡充值"  backgroundColor="#f8f8f8" rightIcon="more-filled" @clickRight="$refs.topPopup.open()"/>
		<!-- #endif -->
		<view class="main">
			<view class="tip">
				<view>请输入已知平台充值卡号码</view>
				<view>充值后可以在购物结算时选取使用充值卡余额进行支付</view>
			</view>
			<view class="center">
				<view>充值卡号</view>
				<input type="text" placeholder="请输入平台充值卡号" v-model="card_code" maxlength="25">
			</view>
			<view class="button" @click="submit" :class="{active:card_code!==''}">确认提交</view>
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
				card_code:''
			}
		},
		methods: {
			submit() {
				if(this.$state.hasLogin){
					if(this.card_code!==''){
						this.$post('account.php?mdu=pay&ctl=Card&met=addCard&typ=json',{
							card_code: this.card_code
						}).then(res => {
							if(res.status==200){
								this.toast('充值成功')
								setTimeout(()=>{
									this.goback()
								},500)
							}else{
								this.toast(res.msg)
							}
						})
					}
				}else{
					this.jump('/index/login')
				}
			}
		},
		onLoad() {
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss" scoped>
	.container {
		padding: 20upx 0 0 0;
		.main{
			margin: 0 20upx;
			background-color: #fff;
			box-shadow: 0 28upx 53upx -48upx rgba(235,234,234,0.5);
			border-radius: 10upx;
			padding-bottom: 48upx;
			.tip{
				padding: 32upx 52upx ;
				background-color: #EDEDED;
				font-size: 24upx;
				border-radius: 10upx 10upx 0 0;
				view{
					margin-bottom: 12upx;
				}
			}
			.center{
				padding: 28upx 52upx 0 52upx ;
				font-size: 28upx;
				input{
					margin: 24upx 0 48upx 0;
					font-size: 28upx;
					height: 92upx;
					line-height: 92upx;
					border-bottom: 1upx solid #D8D8D8;
				}
			}
			.button{
				width: 614upx;
				height: 84upx;
				line-height: 84upx;
				background: #EDEDED;
				border-radius: 10upx;
				color: #999999;
				font-size: 32upx;
				text-align: center;
				margin: 0 auto;
			}
			.active{
				background: #FFAA00;
				color: #fff;
			}
		}
	}
</style>
