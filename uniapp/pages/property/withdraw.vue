<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="余额提现" backgroundColor="#f8f8f8" rightIcon="more-filled" @clickRight="$refs.topPopup.open()"/>
		<!-- #endif -->
		<view class="main">
			<view class="first"><text>提现金额：</text><input type="number" placeholder="请输入提现金额" maxlength="8"  v-model="withdraw_amount"><text class="yuan">元</text></view>
			<view class="first" @click="$refs.centerPopup.open()"><text>收款方式：</text><input type="text" disabled placeholder="请选择选择银行" v-model="bank_name">
				<text class="add" @click.stop="goUrl()">添加银行卡</text>
			</view>
			<view><text>收款详情：</text> <text>{{user_bank_card_address}}</text></view>
			<view><text>收款账号：</text> <input type="text" placeholder="例如支付宝、微信号等" maxlength="20"  v-model="withdraw_account_no" :disabled="inputStatus"></view>
			<view><text>收款人：</text> <input type="text" placeholder="收款人" maxlength="6"  v-model="withdraw_account_name"></view>
			<view><text>手机号码：</text> <input type="number" placeholder="手机号码方便联系您" maxlength="11"  v-model="withdraw_mobile"></view>
			<view><text>支付密码：</text> <input type="text" password maxlength="20" placeholder="请输入支付密码" v-model="password"></view>
		</view>
		<view class="bottomFixed" @click="save">确认提现</view>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
		<!-- 选择弹窗 -->
		<uni-popup ref="centerPopup" type="center">
			<view class="centerPopup">
				<scroll-view scroll-y class="inbox">
					<view  class="content" @click="chooseBank(-1,'微信')">
						<view class="left">
							<image src="/static/icon/select_after.png" v-if="withdraw_bank==-1"/>
							<image src="/static/icon/select_before.png" v-if="withdraw_bank!==-1"/>
						</view>
						<view>微信</view>
					</view>
					<view  class="content" @click="chooseBank(-2,'支付宝')">
						<view class="left">
							<image src="/static/icon/select_after.png" v-if="withdraw_bank==-2"/>
							<image src="/static/icon/select_before.png" v-if="withdraw_bank!==-2"/>
						</view>
						<view>支付宝</view>
					</view>
					<view v-for="(item,index) in list" :key="index" class="content" @click="chooseBank(item.user_bank_id,item.bank_name)">
						<view class="left">
							<image src="/static/icon/select_after.png" v-if="withdraw_bank==item.user_bank_id"/>
							<image src="/static/icon/select_before.png" v-if="withdraw_bank!==item.user_bank_id"/>
						</view>
						<view>{{item.bank_name}}</view>
					</view>
				</scroll-view>
			</view>
		</uni-popup>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				client: "wap",
				withdraw_amount: "", //提现金额
				withdraw_bank: "", //收款方式id
				user_bank_card_address:'网络账号付款',//收款详情
				withdraw_account_no: "", //收款账号
				withdraw_account_name: "", //收款人
				withdraw_mobile: "", //手机号
				password: "", //支付密码
				withdrawType: '',
				inputStatus:false,
				bank_name:'',
				user_certification:0//0未1通过2审核中
			}
		},
		methods: {
			goUrl(){
				if(this.user_certification==1){
					this.jump('/property/bank')
				}else{
					this.toast('实名认证后可提现!')
					setTimeout(()=>{
						this.jump('/user/verify')
					},2000)
				}
			},
			save() {
				if(this.user_certification==1){
					if (this.withdraw_bank<0) {
						this.user_bank_card_address='网络账号付款'
					} 
					if (this.withdraw_bank == '') {
						this.toast('请选择收款方式')
					} else if (this.withdraw_account_no=='') {
						this.toast('收款账号不能为空')
					} else if (!(/^[\u4e00-\u9fa5]+$/gi.test(this.withdraw_account_name)) || this.withdraw_account_name.length < 2) {
						this.toast('请填收款人姓名')
					} else if (!(/^[1][3-9][0-9]{9}$/).test(this.withdraw_mobile)) {
						this.toast('手机号不正确')
					} else if(this.password.length<6){
						this.toast('请输入支付密码')
					}else {
						this.$post('account.php?mdu=pay&ctl=Index&met=addWithdraw&typ=json', {
							client: this.client,
							withdraw_amount: this.withdraw_amount,
							withdraw_bank: this.withdraw_bank,
							user_bank_card_address: this.user_bank_card_address,
							withdraw_account_no: this.withdraw_account_no,
							withdraw_account_name: this.withdraw_account_name,
							withdraw_mobile: this.withdraw_mobile,
							password: this.password
						}).then(res => {
							if (res.status == 200) {
								this.jump('/property/propertyDetail?type=2&withdraw_id=' + res.data.withdraw_id)
							} else {
								this.toast(res.msg)
							}
						})
					}
				}else{
					this.toast('实名认证后可提现!')
					setTimeout(()=>{
						this.jump('/user/verify')
					},2000)
				}
			},
			chooseBank(withdraw_bank,bank_name) {
				this.withdraw_bank=withdraw_bank
				this.bank_name=bank_name
				if(withdraw_bank>0){
					this.inputStatus=true
					this.getBankAddress(withdraw_bank)
				}else{
					this.user_bank_card_address ='网络账号付款'
					this.withdraw_account_no=''
					this.inputStatus=false
				}
				setTimeout(()=>{
					this.$refs.centerPopup.close()
				},300)
			},
			getBankAddress(id){
				this.$post('account.php?mdu=pay&ctl=Index&met=getUserBank&typ=json',{
					id:id
				}).then(res => {
					this.user_bank_card_address = res.data.user_bank_card_address
					this.withdraw_account_no=JSON.parse(res.data.user_bank_card_code)
				})
			},
			getList() {
				this.$post('account.php?mdu=pay&ctl=Index&met=UserBank&typ=json')
				.then(res => {
					this.list = res.data.items
				})
			},
			getMember() {
				this.$get('account.php?ctl=User_Security&met=certification&typ=json')
				.then(res => {
					this.user_certification=res.data.user_certification
				})
			},
		},
		onLoad() {
			if(!this.$state.hasLogin){
				this.jump('/index/login')
			}else{
				this.getList()
				this.getMember()
				// #ifdef H5
				this.wechatShare()
				// #endif
			}
		}
	}
</script>

<style lang="scss">
	.container {
		padding-top: 20upx;
		.main {
			margin: 0 20upx;
			background-color: #fff;
			border-radius: 10upx;

			view {
				position: relative;
				display: flex;
				align-items: center;
				margin: 0 30upx;
				height: 102upx;
				font-size: 28upx;
				border-bottom: 1upx solid #eee;
				text:first-child {
					width: 154upx;
				}
				.select {
					border: 0;
					appearance: none;
					-moz-appearance: none;
					-webkit-appearance: none;
					width: 240upx;
					font-size: 28upx;
					text-align: center;
					color: #999999;
					background-color: #fff;
				}
				.after {
					color: #333333;
				}
				.add {
					color: #FFAA00;
				}
				.yuan,.add {
					position: absolute;
					right: 0
				}
				input{
					font-size:28upx;
					width: 350upx;
				}
			}
			view:last-child {
				border: none;
			}
		}

		.bottomFixed {
			background-color: #FFAA00;
			color: #fff;
			font-size: 32upx;
			height: 76upx;
			border-radius: 43upx;
			position: fixed;
			bottom: 20upx;
			left: 50%;
			transform: translateX(-50%);
			width: 678upx;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.centerPopup{
			padding: 30upx 20upx;
			width: 500upx;
			background-color: #fff;
			border-radius: 20upx;
			.inbox{
				max-height: 800upx;
				.content{
					height: 60upx;
					display: flex;
					align-items: center;
					font-size: 32upx;
					.left{
						height: 60upx;
						width: 50upx;
						image{
							margin: 10upx 0;
							width: 40upx;
							height: 40upx;
						}
					}
				}
			}
		}
	}
</style>
