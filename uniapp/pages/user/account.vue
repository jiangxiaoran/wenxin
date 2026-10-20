<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-nav-bar title="账号绑定管理"/>
		<!-- #endif -->
		<!-- #ifdef H5 -->
		<uni-nav-bar title="账号绑定管理" :default="false" @clickLeft="reLaunch('/user/user')"/>
		<!-- #endif -->
		<view class="main">
			<view class="item" @click="tap()">
				<view class="left"><image src="/static/icon/wx.png" v-if="bind_wxstatus==1"/><image src="/static/icon/wx_gray.png" v-if="bind_wxstatus==2"/>微信</view>
				<view class="right">{{bind_wxstatus==1?list.bind_nickname:''}}<uni-icons type="forward" size="18" color="#999"/></view>
			</view>
		</view>
		<xzw-centerPopup ref="centerPopup" :title="title" @confirmClick="cancelClick" />
	</view>
</template>
<script>
	export default {
		data() {
			return {
				title:'',
				list:{},
				bind_wxstatus:2
			};
		},
		methods:{
			tap(e){
				if(this.bind_wxstatus==1){
					this.title="要解除与微信账号的绑定吗?"
					this.$refs.centerPopup.show()
				}else{
					// #ifdef APP-PLUS
					var that=this
					uni.getProvider({
						service: 'oauth',
						success: function (res) {
							if (res.provider.indexOf('weixin')!==-1) {
								uni.login({
									provider: 'weixin',
									success: function (loginRes) {
										uni.getUserInfo({
											provider: 'weixin',
											success: function(userRes) {
												that.$post('account.php?ctl=Connect_Weixin&met=bindUserFomApp&typ=json&flag=app',{
													bind_id:loginRes.authResult.unionid,
													access_token:loginRes.authResult.access_token,													
													openid:loginRes.authResult.openid,
													bind_avator:userRes.userInfo.avatarUrl,
													bind_nickname:userRes.userInfo.nickName,
													bind_gender:userRes.userInfo.gender,													
													type:'weixin'
												}).then(res => {
													that.toast(res.msg)
													if(res.status==200){
														that.list.bind_nickname=res.data.bind_nickname
														that.bind_wxstatus=1
													}
												})
											},
											fail:function(fail){
												that.toast(fail)
											}
										})
									},
									fail:function(err){
										that.toast(err)
									}
								})
							}else{
								this.toast('手机尚未安装微信')
							}
						}
					})
					// #endif
					// #ifdef H5
					if (window.navigator.userAgent.toLowerCase().match(/MicroMessenger/i) == 'micromessenger') {
						this.href(this.baseUrl+"/account.php?ctl=Connect_Weixin&met=wxBindLogin&type=uniapp&user_id"+this.$state.userInfo.user_id)
					}else{
						this.toast('请在微信中绑定微信号')
					}
					// #endif
				}
			},
			cancelClick(){
				this.$post('account.php?ctl=Connect_Weixin&met=unbindWx&typ=json&flag=app')
				.then(res=>{
					this.$refs.centerPopup.hidden()
					this.toast(res.msg)
					if(res.status==200){
						this.bind_wxstatus=2
					}
				})
			},
			getList(){
				this.$get('account.php?ctl=Connect_Weixin&met=checkWexinBind&typ=json&flag=app')
				.then(res=>{
					if(res.status==200){
						this.bind_wxstatus=res.data.bind_wxstatus
						this.list=res.data
					}
				})
			}
		},
		onShow() {
			if(!this.$state.hasLogin){
				this.jump('/index/login')
			}else{
				this.getList()
				// #ifdef H5
				this.wechatShare()
				// #endif
			}
		}
	}
</script>

<style lang="scss">
	.container{
		.main{
			background-color: #fff;
			.item{
				display: flex;
				align-items: center;
				justify-content: space-between;
				height: 116upx;
				font-size: 28upx;
				margin: 0 20upx;
				border-bottom: 1upx solid #eee;
				.left{
					image{
						vertical-align: middle;
						width: 56upx;
						height: 56upx;
						margin: 0 24upx 0 0;
					}
				}
				.right{
					color: #999999;
					display: flex;
					align-items: center;
				}
			}
			.item:last-child{
				border: none;
			}
		}
	}
</style>
