<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="取货码核销"/>
		<!-- #endif -->
		<view class="codeBox">
			<view class="topBox">
				<image src="/static/icon/right3.png"/>
				<input type="number" placeholder="请输入提货码" maxlength="6" v-model="chain_code">
				<view @click="submit()">下一步</view>
			</view>
			<view class="footer">
				<view class="title">核销流程：</view>
				<view class="sub"><text>1</text><view>请买家出示提货凭证</view></view>
				<view class="sub"><text>2</text><view>请输入xx位提货码</view></view>
				<view class="sub"><text>3</text><view>验证提货码是否有效</view></view>
				<view class="sub"><text>4</text><view>提货码有效,则提货成功</view></view>
			</view>
		</view>
		<uni-popup type="center" ref="centerPopup">
			<view class="centerPopup">
				<view>请输入有效的提货码！</view>
				<view @click="$refs.centerPopup.close()">知道了</view>
			</view>
		</uni-popup>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				chain_code:''
			};
		},
		methods: {
			submit() {
				if(this.chain_code.length<6){
					this.$refs.centerPopup.open()
				}else{
					this.$get('administrator.php?mdu=seller&ctl=Order_Base&met=getOrderByPickUpCode&typ=json',{
						chain_code:this.chain_code
					}).then(res => {
						if(res.status==200){
							this.jump('/seller/saleResult?code='+this.chain_code)
						}else{
							this.toast(res.msg)
						}
					})
				}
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
		.codeBox{
			.topBox{
				padding: 70upx 20upx 34upx;
				text-align: center;
				background-color: #fff;
				image{
					height: 112upx;
					width: 112upx;
				}
				input{
					margin: 40upx auto 40upx;
					width: 226upx;
					font-size: 28upx;
					height: 80upx;
					border-bottom: 1upx solid #ddd;
				}
				view{
					width: 710upx;
					height: 76upx;
					background-color: $mainColor;
					color: #fff;
					border-radius: 10upx;
					font-size: 28upx;
					line-height: 76upx;
				}
			}
			.footer{
				margin: 20upx 0 0 0;
				background-color: #fff;
				padding: 36upx 20upx 50upx;
				font-size: 28upx;
				.title{
					margin: 0 0 30upx 0;
				}
				.sub{
					margin: 0 0 70upx 16upx;
					display: flex;
					align-items: center;
					text{
						background-color: $mainColor;
						color: #fff;
						border-radius: 50%;
						height: 40upx;
						width: 40upx;
						text-align: center;
						line-height: 40upx;
						margin: 0 16upx 0 0;
					}
					view{
						font-size: 24upx;
						color: #999;
					}
				}
				.sub:last-child{
					margin:0 0 0 16upx;
				}
			}
		}
		.centerPopup{
			background-color: #fff;
			width: 586upx;
			height: 286upx;
			border-radius: 20upx;
			font-size: 32upx;
			text-align: center;
			view:first-child{
				height: 174upx;
				line-height: 174upx;
				border-bottom: 1upx solid #ddd;
			}
			view:last-child{
				margin: 30upx 0 0 0;
				color: $mainColor;
			}
		}
	}
</style>
