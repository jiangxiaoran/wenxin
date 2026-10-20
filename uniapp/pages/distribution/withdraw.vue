<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="佣金提现" backgroundColor="#f8f8f8" rightIcon="more-filled" @clickRight="$refs.topPopup.open()"/>
		<!-- #endif -->
		<view class="main">
			<view class="header">
				<view class="left">提现到余额</view>
				<view class="right" v-if="otherPay">
					<view>				
						<select v-model="withdrawType" :class="withdrawType==''?'select':'select after'">
							<option value="">请选择收款方式</option>
							<option value="微信">微信</option>
							<option value="支付宝">支付宝</option>
							<option v-for="(item,index) in list" :key="index" :value="item.id+item.bank_name">{{item.bank_name}}{{item.user_bank_card_code.substr(-5,4)}}</option>
						</select>
					</view>
					<view>2小时内到账</view>
				</view>
			</view>
			<view class="center">
				<view class="title">提现金额</view>
				<view class="input">¥<input type="text" v-model="inputMoney" maxlength="8" @input="checkInput($event)"></view>
				<view class="tip">当前佣金余额<text class="money">{{money}}</text>元，<text @click="all">全部提现</text></view>
				<view class="button" v-if="money==0">提现</view>
				<view class="button active" v-if="money>0" @click="submit">提现</view>
			</view>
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
				money:0,
				inputMoney:'',
				min_withdraw:'',
				list:[],
				withdrawType:'',
				otherPay:false
			};
		},
		methods:{
			checkInput(e){
				let val = e.target.value.replace(/(^\s*)|(\s*$)/g, "")
				if (!val) {
					this.inputMoney = '';
					return
				}
				var reg = /[^\d.]/g
				// 只能是数字和小数点，不能是其他输入
				val = val.replace(reg, "")
				// // 保证第一位只能是数字，不能是点
				val = val.replace(/^\./g, "");
				// // 小数只能出现1位
				val = val.replace(".", "$#$").replace(/\./g, "").replace("$#$", ".");
				// // 小数点后面保留2位
				val = val.replace(/^(\-)*(\d+)\.(\d\d).*$/, '$1$2.$3');
				this.$nextTick(() => {
					this.inputMoney = val;
				})
			},
			getList(order_id) {
				this.$post('account.php?mdu=pay&ctl=Index&met=UserBank&typ=json')
				.then(res => {
					this.list = res.data.items
				})
			},
			all(){
				if(this.money>0){
					this.inputMoney=this.money
				}
			},
			getInfo() {
				this.$post('index.php?ctl=Distribution_User&met=withdraw&typ=json')
				.then(res => {
					if(res.data.user_commission_now==0){
						this.money=res.data.user_commission_now
					}else{
						this.money=res.data.user_commission_now.toFixed(2)
					}
					this.min_withdraw=res.data.min_withdraw
				})
			},
			submit() {
				if(this.inputMoney<this.min_withdraw){
					this.toast('提现金额不能低于'+this.min_withdraw+'元')
				}else{
					this.$post('index.php?ctl=Distribution_User&met=doWithdraw&typ=json',{
						money:this.inputMoney
					}).then(res => {
						if(res.status==200){
							this.toast('提现成功')
						}else{
							this.toast(res.msg)
						}
					})
				}
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.getInfo()
				// #ifdef H5
				this.wechatShare()
				// #endif
			}else{
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss" scoped>
	.container {
		padding: 20upx 0 0 0;
		.main{
			margin: 0 20upx;
			.header{
				border-radius: 10upx 10upx 0 0;
				padding: 32upx 0 0 52upx;
				box-sizing: border-box;
				display: flex;
				background-color: #EBEAEA;
				height: 154upx;
				font-size: 28upx;
				.right{
					.select {
						border: 0;
						appearance: none;
						-moz-appearance: none;
						-webkit-appearance: none;
						width: 240upx;
						font-size: 28upx;
						text-align: center;
						color: #999999;
						background-color: #EBEAEA;
					}
					.after {
						color: #5B6E97;
					}
					view:last-child{
						margin: 10upx 0 0 0;
						color: #999999;
						font-size: 24upx;
					}
				}
			}
			.center{
				border-radius:0 0 10upx 10upx;
				background-color: #fff;
				padding: 0 48upx 50upx 48upx;
				box-sizing: border-box;
				.title{
					font-size: 28upx;
					padding: 28upx 0;
				}
				.input{
					display: flex;
					align-items: center;
					font-size: 60upx;
					border-bottom: 1upx solid #D8D8D8;
					input{
						margin: 0 0 0 10upx;
						font-size: 60upx;
					}
				}
				.tip{
					font-size: 24upx;
					color: #999999;
					margin:26upx 0 50upx;
					text{
						color: #5B6E97;
					}
					.money{
						color: #999999;
						margin: 0 5upx;
					}
				}
				.button{
					width:614upx;
					height:84upx;
					border-radius: 10upx;
					background-color: #EDEDED;
					color: #999999;
					display: flex;
					align-items: center;
					justify-content: center;
				}
				.active{
					color: #fff;
					background-color: #FFAA00;
				}
			}
		}
	}
</style>
