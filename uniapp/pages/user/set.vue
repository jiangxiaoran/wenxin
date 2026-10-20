<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="设置"/>
		<!-- #endif -->
		<view class="main">
			<view class="content" @click="jump('/user/userInfo')">
				<view class="left">
					<view class="title">基本信息</view>
					<view>账户基本信息管理</view>
				</view>
				<uni-icons type="forward" size="18" color="#999"/>
			</view>
			<view class="content" @click="jump('/user/verifyPhone')">
				<view class="left">
					<view class="title">手机验证</view>
					<view>若您的手机已经丢失或停用，请立即修改更换</view>
				</view>
				<uni-icons type="forward" size="18" color="#999"/>
			</view>
			<view class="content" @click="jump('/user/changeMode?type=1')">
				<view class="left">
					<view class="title">登录密码</view>
					<view>建议您定期更改密码以保护账户安全</view>
				</view>
				<uni-icons type="forward" size="18" color="#999"/>
			</view>
			<view class="content" @click="goUrl()">
				<view class="left">
					<view class="title">支付密码</view>
					<view>建议您定期更改密码以保护账户安全</view>
				</view>
				<view class="right">
					<text v-if="status==2">未设置</text>
					<uni-icons type="forward" size="18" color="#999"/>
				</view>
			</view>
			<view class="content" @click="jump('/user/verify')">
				<view class="left">
					<view class="title">实名认证</view>
					<view>账户实名认证信息管理</view>
				</view>
				<uni-icons type="forward" size="18" color="#999"/>
			</view>
			<!-- #ifndef MP-WEIXIN -->
			<view class="content" @click="jump('/user/account')">
				<view class="left">
					<view class="title">账号绑定管理</view>
					<view>绑定微信快捷登录</view>
				</view>
				<uni-icons type="forward" size="18" color="#999"/>
			</view>
			<!-- #endif -->
			<view class="content" @click="jump('/index/privacy')">
				<view class="left">
					<view class="title">隐私政策</view>
				</view>
				<uni-icons type="forward" size="18" color="#999"/>
			</view>
			<view class="content" @click="jump('/index/about')">
				<view class="left">
					<view class="title">服务协议</view>
				</view>
				<uni-icons type="forward" size="18" color="#999"/>
			</view>
			<view class="content" @click="jump('/index/us')">
				<view class="left">
					<view class="title">关于我们</view>
				</view>
				<uni-icons type="forward" size="18" color="#999"/>
			</view>
			<!-- #ifndef MP-WEIXIN -->
			<view class="content" @click="contact()">
				<view class="left">
					<view class="title">联系客服</view>
				</view>
				<uni-icons type="forward" size="18" color="#999"/>
			</view>
			<!-- #endif -->
			<!-- #ifdef MP-WEIXIN -->
			<button class="content contact" open-type="contact" lang="zh_CN"  @contact="contact">
				<view class="left">
					<view class="title">联系客服</view>
				</view>
				<uni-icons type="forward" size="18" color="#999"/>
			</button>
			<!-- #endif -->
			<view class="content other" @click="cancel()">
				<view class="left">
					<view class="title">注销账号</view>
				</view>
				<uni-icons type="forward" size="18" color="#999"/>
			</view>
		</view>
		<view class="main">
			<view class="content other"  @click="navTo('/user/feedback')">
				<view class="left">
					<view class="title">用户反馈</view>
					<view>您在使用中遇到的问题与建议可向我们反馈</view>
				</view>
				<uni-icons type="forward" size="18" color="#999"/>
			</view>
		</view>
		<view class="button" @click="toLogout()">退出登录</view>
		<xzw-centerPopup ref="centerPopup" :title="title" @confirmClick="confirmClick" />
	</view>
</template>

<script>
	export default {
		data() {
			return {
				title: '',
				status:0,//0已设2未设
				index:0
			};
		},
		methods: {
			contact(e){
				// #ifdef MP-WEIXIN
				console.log(e)
				// #endif
				// #ifndef MP-WEIXIN
				this.navTo('/user/chat?user_id=10001&user_nickname=客服')
				// #endif
			},
			goUrl(){
				if(this.status==0){
					this.jump('/user/changeMode?type=2')
					
				}else{
					this.jump('/user/changePassword?type=2&status=2')
				}
			},
			toLogout() {
				this.title = "确定要退出登录?"
				this.index=1
				this.$refs.centerPopup.show()
			},
			confirmClick() {
				this.$refs.centerPopup.hidden()
				if(this.index==1){
					this.$logout('/index/login')
				}else if(this.index==2){
					setTimeout(()=>{
						this.index=3
						this.title="注销后不可恢复, 确定后将删除账号!"
						this.$refs.centerPopup.show()
					},300)
				}else{
					this.$post('index.php?ctl=Index&met=cancel&typ=json')
					.then(res => {
						if(res.status==200){
							this.$logout('/index/login')
						}else{
							this.toast(res.msg)
						}
					})
				}
			},
			getPassword(){
			    this.$get('account.php?mdu=pay&ctl=Index&met=getPayPasswd&typ=json')
			    .then(res => {
					this.status=res.status==200?0:2
			    })
			 },
			 cancel(){
				 this.index=2
				 this.title='确定注销账号吗?'
				 this.$refs.centerPopup.show()
			 }
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.getPassword()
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
		padding: 0 0 100upx;
		.main{
			background-color: #fff;
			margin:0 0 20upx 0;
			.content{
				padding: 27upx 30upx 27upx 0;
				margin: 0 0 0 20upx;
				font-size: 24upx;
				color: #999999;
				border-bottom: 1upx solid #E5E5E5;
				display: flex;
				align-items: center;
				justify-content: space-between;
				.title{
					font-size: 28upx;
					color: #333; 
				}
				.right{
					display: flex;
					font-size: 26upx;
				}
			}
			.contact{
				height: 84upx !important;
				background-color: #fff;
				border: none;
				border-bottom: 1upx solid #E5E5E5;
				border-radius: 0;
			}
			.contact:after{
				border: none !important;
			}
			.other{
				border: none;
			}

		}
		.button{
			background-color: $mainColor;
			justify-content: center;
			color: #fff !important;
			display: flex;
			align-items: center;
			justify-content: center;
			height: 76upx;
			width: 710upx;
			position: fixed;
			left: 50%;
			transform: translateX(-50%);
			bottom: 30upx;
			border-radius: 43upx;
			font-size: 32upx;
		}
	}
</style>
