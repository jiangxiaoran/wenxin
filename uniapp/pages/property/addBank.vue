<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="添加银行卡信息" backgroundColor="#f8f8f8" />
		<!-- #endif -->
		<view class="main">
			<view @click="$refs.centerPopup.open()"><text>选择银行：</text><input type="text" disabled placeholder="请选择选择银行" v-model="bank_name"></view>
			<view><text>开户支行：</text> <input type="text" placeholder="请填写开户支行"  v-model="user_bank_card_address"></view>
			<view><text>银行卡卡号：</text> <input type="number" placeholder="请输入银行卡卡号" maxlength="19"  v-model="user_bank_card_code"></view>
			<view><text>持卡人姓名：</text> <input type="text" placeholder="请输入持卡人姓名" maxlength="6"  v-model="user_bank_card_name"> </view>
			<view><text>预留手机号：</text> <input type="number" placeholder="请输入预留手机号" maxlength="11"  v-model="user_bank_card_mobile"></view>
			<view><text>设置默认银行卡：</text><switch checked @change="setting" color="#FFAA00" :checked="user_bank_default==1?true:false"/></view>
		</view>
		<view class="bottomBox" @click="save">保存</view>
		<uni-popup ref="centerPopup" type="center">
			<view class="centerPopup">
				<scroll-view scroll-y class="inbox">
					<view v-for="(item,index) in list" :key="index" class="content" @click="chooseBank(item.bank_id,item.bank_name)">
						<view class="left">
							<image src="/static/icon/select_after.png" v-if="bank_id==item.bank_id"/>
							<image src="/static/icon/select_before.png" v-if="bank_id!==item.bank_id"/>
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
				bank_info: '',
				bank_id: '',
				bank_name: '',
				user_bank_card_address: '',
				user_bank_card_code: '',
				user_bank_card_name: '',
				user_bank_card_mobile: '',
				user_bank_default:0
			}
		},
		methods: {
			setting(e){
				if(e.detail.value){
					this.user_bank_default=1
				}else{
					this.user_bank_default=0
				}
			},
			save() {
				if (this.bank_id == '' || this.bank_name == '') {
					this.toast('请选择银行')
				} else if (!(/^[\u4e00-\u9fa5]+$/gi.test(this.user_bank_card_address)) || this.user_bank_card_address.length < 3) {
					this.toast('请正确填写开户支行')
				} else if (!(/^([1-9]{1})(\d{15}|\d{18})$/).test(this.user_bank_card_code)) {
					this.toast('银行卡账号不正确')
				} else if (!(/^[\u4e00-\u9fa5]+$/gi.test(this.user_bank_card_name)) || this.user_bank_card_name.length < 2) {
					this.toast('请填写持卡人姓名')
				} else if (!(/^[1][3-9][0-9]{9}$/).test(this.user_bank_card_mobile)) {
					this.toast('手机号不正确')
				} else {
					this.$post('account.php?mdu=pay&ctl=Index&met=addUserBank&typ=json', {
						bank_id: this.bank_id,
						bank_name: this.bank_name,
						user_bank_card_address: this.user_bank_card_address,
						user_bank_card_code: this.user_bank_card_code,
						user_bank_card_name: this.user_bank_card_name,
						user_bank_card_mobile: this.user_bank_card_mobile,
						user_bank_default:this.user_bank_default
					}).then(res => {
						if (res.status == 200) {
							this.toast('绑定成功')
							setTimeout(() => {
								this.reLaunch('/property/withdraw')
							}, 500)
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			chooseBank(bank_id,bank_name) {
				this.bank_id=bank_id
				this.bank_name=bank_name
				setTimeout(()=>{
					this.$refs.centerPopup.close()
				},300)
			},
			getBank() {
				this.$get('account.php?mdu=pay&ctl=Index&met=UserBank&typ=json')
				.then(res => {
					this.list = res.data.bank_list
				})
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.getBank()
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
		padding: 20upx 0 0 0;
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
				border-bottom: 1upx solid #D8D8D8;
				text:first-child {
					width: 176upx;
				}
				input {
					font-size: 28upx;
					width: 450upx;
				}
				.uni-input-placeholder{
					color: #999999;
				}
			}

			view:last-child {
				border: none;
				text{
					width: 230upx;
				}
			}
		}

		.bottomBox {
			background-color: #FFAA00;
			color: #fff;
			font-size: 32upx;
			height: 76upx;
			line-height: 76upx;
			border-radius: 43upx;
			text-align: center;
			margin: 50upx auto 0;
			width: 678upx;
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
