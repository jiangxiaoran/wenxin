<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="开具发票" />
		<!-- #endif -->
		<view class="main">
			<view class="item"><text>订单号：</text>{{order.order_id}}</view>
			<view class="item"><text>商品金额：</text>{{order.order_item_amount}}</view>
			<view class="item"><text>发票抬头：</text><input type="text" placeholder="发票抬头" v-model="invoice_title"></view>
			<view class="item"><text>纳税人识别号：</text><input type="text" placeholder="纳税人识别号" v-model="invoice_company_code"></view>
			<view class="item"><text>地址：</text><input type="text" placeholder="地址" v-model="invoice_company_address"></view>
			<view class="item"><text>电话：</text><input type="text" placeholder="电话" v-model="invoice_company_phone"></view>
			<view class="item"><text>开户银行：</text><input type="text" placeholder="开户银行" v-model="invoice_company_bank"></view>
			<view class="item"><text>开户银行账号：</text><input type="text" placeholder="开户银行账号" v-model="invoice_company_bank_account"></view>
			<view class="item"><text>邮箱：</text><input type="text" placeholder="邮箱" v-model="invoice_receive_email"></view>
		</view>
		<view class="bottomBox" @click="save()">保存</view>
		<xzw-compress ref='wCompress'/>
	</view> 
</template>

<script>
	export default {
		data() {
			return {
				invoice_title: '',
				invoice_company_code: '',
				invoice_company_address: '',
				invoice_company_phone: '',
				invoice_company_bank: '',
				invoice_company_bank_account:'',
				invoice_delivery_address:'',
				invoice_delivery_contacter:'',
				invoice_delivery_mobile:'',
				invoice_receive_email:'',
				order_id: '',
				order:{},
				invoice:{}
			};
		},
		methods: {
			input(){
				this.user_nickname=this.user_nickname.replace(/\s+/g,""); 
			},
			
			getOrderInfo() {
				this.$get('index.php?ctl=User_Order&met=invoiceApply&typ=json',{order_id:this.order_id})
				.then(res => {
					console.log(res.data.invoice);
					this.order = res.data;
					
					if(res.data.invoice != undefined && res.data.invoice != false){
						this.invoice = res.data.invoice;
			
						this.invoice_title = this.invoice.order_invoice_title
						this.invoice_company_code = this.invoice.invoice_company_code
						this.invoice_company_address = this.invoice.invoice_company_address
						this.invoice_company_phone = this.invoice.invoice_company_phone
						this.invoice_company_bank = this.invoice.invoice_company_bank
						this.invoice_company_bank_account = this.invoice.invoice_company_bank_account			
						this.invoice_receive_email = this.invoice.invoice_receive_email
					}
					
				})
			},
			
			save() {
				if(this.invoice_title==''){
					this.toast('请填写发票抬头!')
					return false;
				}
				if(this.invoice_company_code == ''){
					this.toast('请填写纳税人识别号')
					return false;
				}
				
				if(this.invoice_receive_email == ''){
					this.toast('请填写邮箱')
					return false;
				}
				
				this.$post('index.php?ctl=User_Order&met=saveOrderInvoiceApply&typ=json', {
					invoice_title: this.invoice_title,
					invoice_company_code: this.invoice_company_code,
					invoice_company_address: this.invoice_company_address,
					invoice_company_phone: this.invoice_company_phone,
					invoice_company_bank: this.invoice_company_bank,
					invoice_company_bank_account:this.invoice_company_bank_account,
					invoice_delivery_address:this.invoice_delivery_address,
					invoice_delivery_contacter:this.invoice_delivery_contacter,
					invoice_delivery_mobile:this.invoice_delivery_mobile,
					invoice_receive_email:this.invoice_receive_email,
					order_id: this.order_id
				}).then(res => {
					if (res.status == 200) {
						setTimeout(() => {
							this.jump('/order/orderDetail?order_id='+this.order_id)
						}, 500)
					} else {
						this.toast(res.msg)
					}
				})
				
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				
				this.order_id = e.order_id;
				
				this.getOrderInfo()
				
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
		padding: 0 0 30upx;
		.main {
			background-color: #fff;
			.img {
				text-align: center;
				image {
					width: 204upx;
					height: 204upx;
					border-radius: 50%;
					margin: 70upx 0 16upx;
					box-shadow: 0 8upx 8upx rgba(0, 0, 0, 0.1);
				}
				.xzwBtn_light {
					width: 152upx;
					height: 52upx;
					border-radius: 44upx;
					font-size: 24upx;
					margin: 0 auto 40upx;
				}
			}
			.item {
				height: 100upx;
				border-top: 1upx solid #d8d8d8;
				display: flex;
				align-items: center;
				margin: 0 20upx;
				font-size: 28upx;
				position: relative;

				text {
					width: 168upx;
					display: inline-block;
				}

				input {
					font-size: 28upx;
					width: 520upx;
				}
				.yzm_img {
					width: 174upx;
					height: 64upx;
					border-radius: 6upx;
					position: absolute;
					right: 0upx;
					top: 25upx;
					z-index: 10;
				}
			}
		}

		.bottomBox {
			height: 76upx;
			background: $mainColor;
			border-radius: 43upx;
			margin: 40upx 25upx 0;
			color: #fff;
			font-size: 28upx;
			display: flex;
			align-items: center;
			justify-content: center;
		}
	}
</style>
