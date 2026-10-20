<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="编辑收货地址"  rightText="删除" @clickRight="deleteAddress" v-if="edit" />
		<uni-nav-bar title="新增收货地址"  v-if="!edit" />
		<!-- #endif -->
		<view class="main">
			<view><text>收货人</text><input type="text" v-model="addressList.ud_name" maxlength="15" placeholder="请填写收货人姓名"></view>
			<view><text>手机号码</text><input type="number" v-model="addressList.ud_mobile" maxlength="11" placeholder="请填写收货人手机号"></view>
			<view @click="$refs.selectAddress.show()"><text>所在地区</text><image src="/static/icon/location2.png" class="location" />
				<input type="text" disabled placeholder="省市区县、乡镇等" v-model="location">
			</view>
			<!-- #ifndef MP-WEIXIN -->
			<view class="detail"><text>详细地址</text><textarea type="text" v-model="addressList.ud_address" maxlength="50" placeholder="街道/楼牌号等"/></view>
			<!-- #endif -->
			<!-- #ifdef MP-WEIXIN -->
			<view><text>详细地址</text><input type="text" v-model="addressList.ud_address" maxlength="50" placeholder="街道/楼牌号等"/></view>
			<!-- #endif -->
			<view><text>邮政编码</text><input type="number" v-model="addressList.ud_postalcode" maxlength="6" placeholder="请填写邮政编码"></view>
			<view><text>设置默认地址</text><switch checked @change="setting" :color="mainColor" :checked="addressList.ud_is_default==1?true:false"/></view>
		</view>
		<view class="button" @click="saveAddress()">保存地址</view>
		<!-- #ifdef MP-WEIXIN -->
		<view class="button button2" @click="deleteAddress()" v-if="edit">删除地址</view>
		<!-- #endif -->
		<xzw-centerPopup ref="confirmPopup" :title="title" @confirmClick="confirmClick" />
		<xzw-selectAddress ref='selectAddress' @selectAddress="selectAddress"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				ud_is_default:0,
				addressList: [],
				ud_id:'',
				edit:false,
				title:'',
				saveStatu:false,  
				location:'',
				param:'',//路由参数
				mainColor:'',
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
			setting(e){
				if(e.detail.value){
					this.ud_is_default=1
				}else{
					this.ud_is_default=0
				}
			},
			saveAddress(){
				if(this.addressList.ud_name==''|this.addressList.ud_name==undefined){
					this.toast('请填写收货人')
				}else if(!(/^[1][3-9][0-9]{9}$/).test(this.addressList.ud_mobile)){
					this.toast('请填写正确手机号')
				}else if(this.addressList.ud_province==''|this.addressList.ud_province==undefined){
					this.toast('请选择所在地区')
				}else if(this.addressList.ud_address==''|this.addressList.ud_address==undefined){
					this.toast('请填写收货地址')
				}else if(this.addressList.ud_address.length<5){
					this.toast('详细地址至少5个字')
				}else{
					this.$post('index.php?ctl=User_DeliveryAddress&met=save&typ=json', {
						ud_id: this.ud_id,
						ud_name:this.addressList.ud_name,
						ud_mobile:this.addressList.ud_mobile,
						ud_province_id:this.addressList.ud_province_id,
						ud_city_id:this.addressList.ud_city_id,
						ud_county_id:this.addressList.ud_county_id,
						ud_address:this.addressList.ud_address,
						ud_postalcode:this.addressList.ud_city_id,
						ud_is_default:this.ud_is_default,
						ud_province:this.addressList.ud_province,
						ud_city:this.addressList.ud_city,
						ud_county:this.addressList.ud_county 
					}).then(res => {
						if (res.status == 200) {
							if(this.param.order_id){
								this.goNext('/address/orderAddress?type=1&order_id='+this.param.order_id)
							}else if(this.param.type==1){
								this.jump('/address/orderAddress?type=1ifcart='+this.param.ifcart+'&cart_id='+this.param.cart_id+'&gb_id='+this.param.gb_id+'&activity_id='+this.param.activity_id+'&buytype='+this.param.buytype+'&bag='+this.param.bag)
							}else if(this.param.type==2){
								this.goNext('/order/orderConfirm?ifcart='+this.param.ifcart+'&cart_id='+this.param.cart_id+'&gb_id='+this.param.gb_id+'&activity_id='+this.param.activity_id+'&buytype='+this.param.buytype+'&ud_id='+res.data.ud_id+'&bag='+this.param.bag)
							}else if(this.param.type==3){
								this.jump('/goods/detail?product_id='+this.param.product_id)
							}else if(this.param.type==4){
								this.jump('/point/pointConfirm?activity_item_id='+this.param.activity_item_id)
							}else if(this.param.type==5){
								this.jump('/bargain/index?id=1')
							}else{
								this.jump('/address/address')
							}
						}else{
							this.toast(res.msg)
						}
					})
				}
			},
			deleteAddress() {
				this.$refs.confirmPopup.show()
				this.title='确定要删除吗?'
			},
			confirmClick(){
				this.$refs.confirmPopup.hidden()
				this.$post('index.php?ctl=User_DeliveryAddress&met=remove&typ=json', {
					ud_id: this.ud_id
				}).then(res => {
					if (res.status == 200) {
						this.jump('/address/address')
					}else{
						this.toast(res.msg)
					}
				})
			},
			getAddress(ud_id) {
				this.$get('index.php?ctl=User_DeliveryAddress&met=get&typ=json', {
					ud_id: ud_id
				}).then(res => {
					this.addressList=res.data
					this.ud_is_default=this.addressList.ud_is_default
					this.location=this.addressList.ud_province+this.addressList.ud_city+this.addressList.ud_county
				})
			},
			selectAddress(e,d){
				this.location=e[0]+e[1]+e[2]
				this.addressList.ud_province=e[0]
				this.addressList.ud_city=e[1]
				this.addressList.ud_county=e[2]
				this.addressList.ud_province_id=d[0]
				this.addressList.ud_city_id=d[1]
				this.addressList.ud_county_id=d[2]
			}
		},
		onLoad(e) {
			this.mainColor=this.$mainColor
			if(this.$state.hasLogin){
				this.param=e
				if(e.is_mp){
					this.is_mp=true
				}
				if(e.ud_id){
					this.ud_id=e.ud_id
					this.getAddress(e.ud_id)
				    this.edit=true
				}else{
					this.addressList=[]
					this.addressList.ud_mobile=''
					this.edit=false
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
	page {
		background-color: #fff;
	}
	.container {
		.main {
			view{
				display: flex;
				position: relative;
				align-items: center;
				border-bottom: 1upx solid #D8D8D8;
				padding: 28upx 20upx;
				margin: 0 20upx;
				font-size: 28upx;
				textarea{
					width: 500upx;
					height: 130upx;
					font-size: 28upx;
				}
				input{
					width: 480upx;
					font-size: 28upx;
					height: 50upx;
				}
				text{
					width: 168upx;
					display: inline-block;
					font-weight: bold;
				}
				image{
					position: absolute;
					top:50%;
					transform: translateY(-50%);
					right: 20upx;
					width: 22upx;
					height: 26upx;
				}
			}
			.detail{
				align-items:initial ;
			}
			view:last-child{
				text{
					width: 220upx;
				}
			}
		}
		.button {
			width: 710upx;
			height: 76upx;
			background: $mainColor;
			border-radius: 43upx;
			margin: 30upx auto;
			color: #fff;
			font-size: 28upx;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.button2{
			color: #333333;
			background: #eee;
		}
	}
</style>
