<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="选择地址" @clickLeft="clickLeft()" backgroundColor="#f8f8f8" :default="false"/>
		<!-- #endif -->
		<view class="tipBox" v-if="!sellectAddress">
			<image src="/static/icon/message5.png" />
			<view>提示：地址仅支持未发货前修改，付款后，修改地址请联系商家修改</view>
		</view>
		<view class="main">
			<view class="content" v-if="!sellectAddress&da_name!==''" @click="sellectAddress=true">
				<image src="/static/icon/location3.png" class="location" />
				<view class="right">
					<view class="name">{{da_name}}<text>{{da_mobile}}</text></view>
					<view class="address">
						<view>收货地址：{{da_province}}{{da_city}}{{da_county}}{{da_address}}</view>
					</view>
				</view>
				<uni-icons type="forward" size="20" color="#999" />
			</view>
			<view class="content" v-for="(item,index) in  addressList" :key="index" v-if="sellectAddress"  @click="select(index,item.ud_name,item.ud_mobile,item.ud_province,item.ud_city,item.ud_county,item.ud_address,item.ud_province_id,item.ud_city_id,item.ud_county_id,item.ud_id)">
				<image src="/static/icon/select_after.png" v-if="chooseIndex==index" class="circle" />
				<image src="/static/icon/select_before.png" v-if="chooseIndex!=index" class="circle" />
				<view class="right">
					<view class="name">{{item.ud_name}}<text>{{item.ud_mobile}}</text></view>
					<view class="address">收货地址：{{item.ud_province}}{{item.ud_city}}{{item.ud_county}}{{item.ud_address}}</view>
				</view>
				<view class="edit">
					<image src="/static/icon/edit.png" @click.stop="editAddress(item.ud_id)"/>
				</view>
			</view>
		</view>
		<view class="bottomBox1 bottomFixed" v-if="!sellectAddress">
			<view class="button left" @click="cancelEdit">取消</view>
			<view class="button right" @click="confirmEdit">确认修改</view>
		</view>
		<view class="bottomBox2 bottomFixed" @click="addAddress()" v-if="sellectAddress">新建收货地址</view>
		<xzw-centerPopup ref="confirmPopup" :title="title" @confirmClick="confirmClick"/>
	</view>
</template>
<script>
	export default {
		data() {
			return {
				delivery: [],
				addressList: [],
				sellectAddress: false,//是否选择地址
				chooseIndex: '',
				da_name: '',
				da_mobile: '',
				da_province: '',
				da_city: '',
				da_county: '',
				da_address: '',
				title:'',
				order_id:'',
				param:'',
				page:1,
				total:1,
				type:'',
				is_mp:false
			}
		},
		methods: {
			goNext(url){
				if(this.is_mp){
					url=url+'&is_mp=1'
				}
				this.jump(url)
			},
			editAddress(ud_id){
				if(this.$state.hasLogin){
					if(this.param.order_id){
						this.goNext('/address/addressEdit?order_id='+this.param.order_id+'&ud_id='+ud_id)
					}else if(this.param.type==4){
						this.navTo('/address/addressEdit?type=4&activity_item_id='+this.param.activity_item_id+'&ud_id='+ud_id+'&bag='+this.param.bag)
					}else{
						this.goNext('/address/addressEdit?type=2&ifcart='+this.param.ifcart+'&cart_id='+this.param.cart_id+'&gb_id='+this.param.gb_id+'&activity_id='+this.param.activity_id+'&buytype='+this.param.buytype+'&chain_id='+this.param.chain_id+'&ud_id='+ud_id+'&bag='+this.param.bag)
					}
				}else{
					this.jump('/index/login')
				}
			},
			addAddress(){
				if(this.$state.hasLogin){
					if(this.param.order_id){
						this.goNext('/address/addressEdit?order_id='+this.param.order_id)
					}else if(this.param.type==4){
						this.navTo('/address/addressEdit?type=4&activity_item_id='+this.param.activity_item_id+'&bag='+this.param.bag)
					}else{
						this.goNext('/address/addressEdit?type=2&ifcart='+this.param.ifcart+'&cart_id='+this.param.cart_id+'&gb_id='+this.param.gb_id+'&activity_id='+this.param.activity_id+'&buytype='+this.param.buytype+'&chain_id='+this.param.chain_id+'&bag='+this.param.bag)
					}
				}else{
					this.jump('/index/login')
				}
			},
			clickLeft(){
				if(this.param.order_id!==undefined&this.sellectAddress){
					this.sellectAddress=false
				}else if(this.param.order_id!==undefined&!this.sellectAddress){
					this.confirmClick()
				}else{
					this.goback()
				}
			},
			select(index, da_name, da_mobile, da_province, da_city, da_county, da_address,da_province_id,da_city_id,da_county_id,ud_id) {
				if(this.param.order_id==undefined){
					this.chooseIndex = index
					setTimeout(() => {
						if(this.type==1){
							this.goNext('/order/orderConfirm?ifcart='+this.param.ifcart+'&cart_id='+this.param.cart_id+'&ud_id='+ud_id+'&gb_id='+this.param.gb_id+'&activity_id='+this.param.activity_id+'&buytype='+this.param.buytype+'&chain_id='+this.param.chain_id+'&bag='+this.param.bag)
						}else{
							this.goNext('/point/pointConfirm?activity_item_id='+this.param.activity_item_id+'&ud_id='+ud_id+'&ud_name='+da_name+'&ud_mobile='+da_mobile+'&ud_province='+da_province+'&ud_city='+da_city+'&ud_county='+da_county+'&ud_address='+da_address)
						}
					}, 200)
				}else{
					this.chooseIndex = index
					this.da_name = da_name
					this.da_mobile = da_mobile
					this.da_province = da_province
					this.da_city = da_city
					this.da_county = da_county
					this.da_address = da_address
					this.da_province_id=da_province_id
					this.da_city_id=da_city_id
					this.da_county_id=da_county_id
					setTimeout(() => {
						this.sellectAddress = false
					}, 200)
				}
			},
			cancelEdit(){
				this.title="你确定取消修改地址吗?"
				this.$refs.confirmPopup.show()
			},
			confirmClick(){
				this.$refs.confirmPopup.hidden()
				this.goNext('/order/orderDetail?order_id='+this.order_id)
			},
			confirmEdit() {
				this.$post('index.php?ctl=User_Order&met=changeOrderAddress&typ=json',{
					order_id:this.order_id,
					da_name:this.da_name,
					da_mobile:this.da_mobile,
					da_province:this.da_province,
					da_city:this.da_city,
					da_county:this.da_county,
					da_address:this.da_address,
					da_province_id:this.da_province_id,
					da_city_id:this.da_city_id,
					da_county_id:this.da_county_id
				}).then(res => {
					this.goNext('/order/orderDetail?order_id='+this.order_id)
				})
			},
			// 获取所有地址
			getList() {
				this.$get('index.php?ctl=User_DeliveryAddress&met=lists&typ=json',{
					page:this.page
				}).then(res => {
					this.total=res.data.total
					this.addressList = this.addressList.concat(res.data.items)
					for(var i in this.addressList){
						if(this.addressList[i].ud_id==this.param.ud_id){
							this.chooseIndex=i
						}
					}
				})
			},
			getAddress() {
				this.$post('index.php?ctl=User_Order&met=detail&typ=json', {
					order_id: this.order_id
				}).then(res => {
					this.delivery = res.data.delivery
					this.da_name = this.delivery.da_name
					this.da_mobile = this.delivery.da_mobile
					this.da_province = this.delivery.da_province
					this.da_city = this.delivery.da_city
					this.da_county = this.delivery.da_county
					this.da_address = this.delivery.da_address
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getList()
			}
		},
		onShow(){
			if(this.$state.hasLogin){
				this.page=1
				this.addressList=[]
				this.getList()
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				this.param=e
				if(e.is_mp){
					this.is_mp=true
				}
				if(e.type==1||e.type==4){
					this.type=e.type
					this.sellectAddress=true
				}
				if(e.order_id){
					this.order_id=e.order_id
					this.getAddress()
				}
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
		.tipBox {
			padding: 20upx 30upx;
			background-color: $mainColor;
			display: flex;
			align-items: center;
			font-size: 28upx;
			color: #fff;
			image {
				width: 22upx;
				height: 28upx;
				margin: 0 18upx 0 0;
			}
			view{
				width: 640upx;
			}
		}

		.main {
			background-color: #fff;
			.content {
				position: relative;
				padding: 36upx 20upx 26upx;
				border-bottom: 1px solid #d8d8d8;
				display: flex;
				align-items: center;

				.uni-icons {
					position: absolute;
					right: 20upx;
				}

				.location {
					width: 32upx;
					height: 36upx;
					margin: 0 24upx 0 0;
				}

				.circle {
					width: 40upx;
					height: 40upx;
					margin: 0 24upx 0 0;
				}

				.right {
					.name {
						display: flex;
						align-items: center;
						font-size: 32upx;
						font-weight: bold;

						text:first-child {
							margin: 0 20upx 0 56upx;
						}
					}

					.address {
						width: 580upx;
						display: flex;
						font-size: 24upx;
						color: #999999;
						margin: 10upx 0 0 0;
					}
				}
				.edit{
					position: absolute;
					top: 50%;
					transform: translateY(-50%);
					right: 30upx;
					height: 50upx;
					width: 50upx;
					text-align: center;
					image{
						width: 18upx;
						height: 18upx;
					}
				}
			}
			.content:last-child {
				border: none;
			}
		}

		.bottomBox1 {
			width: 100%;
			box-sizing: border-box;
			display: flex;
			justify-content: center;
			align-items: center;
			position: fixed;
			bottom: 20upx;
			.button {
				width: 328upx;
				height: 88upx;
				background: $mainColor;
				color: #fff;
				border-radius: 43upx;
				line-height: 88upx;
				text-align: center;
				font-size: 28upx;
			}
			.left {
				background-color: #F8F8F8;
				color: $mainColor;
				border: 1upx solid $mainColor;
				box-sizing: border-box;
				margin: 0 40upx 0 0;
			}
		}
		.bottomBox2{
			width: 680upx;
			height: 88upx;
			position: fixed;
			bottom: 20upx;
			left: 50%;
			transform: translateX(-50%);
			background: $mainColor;
			color: #fff;
			border-radius: 43upx;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 28upx;
		}
	}
</style>
