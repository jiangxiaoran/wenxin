<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="编辑发货地址" rightText="删除" @clickRight="deleteAddress" v-if="edit" />
		<uni-nav-bar title="新增发货地址" v-if="!edit" />
		<!-- #endif -->
		<view class="main">
			<view><text>联系人</text><input type="text" v-model="addressList.ss_name" maxlength="15" placeholder="请填写姓名"></view>
			<view><text>手机号码</text><input type="number" v-model="addressList.ss_mobile" maxlength="11" placeholder="请填写手机号"></view>
			<view><text>所在地区</text>
				<image src="/static/icon/location2.png" class="location" />
				<input type="text" disabled placeholder="省市区县、乡镇等"  @click="$refs.selectAddress.show()" v-model="location">
			</view>
			<!-- #ifdef MP-WEIXIN -->
			<view><text>详细地址</text><input type="text" v-model="addressList.ss_address" maxlength="50" placeholder="街道/楼牌号等"/></view>
			<!-- #endif -->
			<!-- #ifndef MP-WEIXIN -->
			<view class="detail"><text>详细地址</text><textarea type="text" v-model="addressList.ss_address" maxlength="50" placeholder="街道/楼牌号等"/></view>
			<!-- #endif -->
			<view><text>邮政编码</text><input type="number" v-model="addressList.ss_postalcode" maxlength="6" placeholder="请填写邮政编码" ></view>
			<view><text>设置默认地址</text><switch checked @change="setting" :color="mainColor" :checked="addressList.ss_is_default==1?true:false"/></view>
		</view>
		<view class="button" @click="saveAddress(1)" v-if="!edit">保存地址</view>
		<view class="button" @click="saveAddress(2)" v-if="edit">保存地址</view>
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
				ss_is_default:0,
				addressList: [],
				ss_id:'',
				edit:false,
				title:'',
				saveStatu:false,
				location:'',
				param:'',//路由参数
				mainColor:''
			}
		},
		methods: {
			setting(e){
				if(e.detail.value){
					this.ss_is_default=1
				}else{
					this.ss_is_default=0
				}
			},
			saveAddress(type){
				if(this.addressList.ss_name==''|this.addressList.ss_name==undefined){
					this.toast('请填写联系人')
				}else if(!(/^[1][3-9][0-9]{9}$/).test(this.addressList.ss_mobile)){
					this.toast('请填写正确手机号')
				}else if(this.addressList.ss_province==''|this.addressList.ss_province==undefined){
					this.toast('请选择所在地区')
				}else if(this.addressList.ss_address==''|this.addressList.ss_address==undefined){
					this.toast('请填写详细地址')
				}else{
					if(type==1){
						this.$post('administrator.php?mdu=seller&ctl=Store_ShippingAddress&met=add&typ=json', {
							ss_name:this.addressList.ss_name,
							ss_mobile:this.addressList.ss_mobile,
							ss_province_id:this.addressList.ss_province_id,
							ss_city_id:this.addressList.ss_city_id,
							ss_county_id:this.addressList.ss_county_id,
							ss_address:this.addressList.ss_address,
							ss_postalcode:this.addressList.ss_city_id,
							ss_is_default:this.ss_is_default,
							ss_province:this.addressList.ss_province,
							ss_city:this.addressList.ss_city,
							ss_county:this.addressList.ss_county ,
							ss_district_info:this.addressList.ss_province+this.addressList.ss_city+this.addressList.ss_county
							}).then(res => {
								if (res.status == 200) {
									this.jump('/seller/address')
								}else{
									this.toast(res.msg)
								}
							})
					}else{
						this.$post('administrator.php?mdu=seller&ctl=Store_ShippingAddress&met=edit&typ=json', {
							ss_id: this.ss_id,
							ss_name:this.addressList.ss_name,
							ss_mobile:this.addressList.ss_mobile,
							ss_province_id:this.addressList.ss_province_id,
							ss_city_id:this.addressList.ss_city_id,
							ss_county_id:this.addressList.ss_county_id,
							ss_address:this.addressList.ss_address,
							ss_postalcode:this.addressList.ss_city_id,
							ss_is_default:this.ss_is_default,
							ss_province:this.addressList.ss_province,
							ss_city:this.addressList.ss_city,
							ss_county:this.addressList.ss_county ,
							ss_district_info:this.addressList.ss_province+this.addressList.ss_city+this.addressList.ss_county
							}).then(res => {
								if (res.status == 200) {
									this.jump('/seller/address')
								}else{
									this.toast(res.msg)
								}
							})
					}
				}
			},
			deleteAddress() {
				this.$refs.confirmPopup.show()
				this.title='确定要删除吗?'
			},
			confirmClick(){
				this.$refs.confirmPopup.hidden()
					this.$post('administrator.php?mdu=seller&ctl=Store_ShippingAddress&met=remove&typ=json', {
						ss_id: this.ss_id
					}).then(res => {
						if (res.status == 200) {
							this.jump('/seller/address')
						}else{
							this.toast(res.msg)
						}
					})
			},
			getAddress() {
				this.$get('administrator.php?mdu=seller&ctl=Store_ShippingAddress&met=get&typ=json', {
						ss_id: this.ss_id
					}).then(res => {
						this.addressList=res.data[0]
						this.ss_is_default=this.addressList.ss_is_default
						this.location=this.addressList.ss_province+this.addressList.ss_city+this.addressList.ss_county
					})
			},
			selectAddress(e,d){
				this.location=e[0]+e[1]+e[2]
				this.addressList.ss_province=e[0]
				this.addressList.ss_city=e[1]
				this.addressList.ss_county=e[2]
				this.addressList.ss_province_id=d[0]
				this.addressList.ss_city_id=d[1]
				this.addressList.ss_county_id=d[2]
			}
		},
		onLoad(e) {
			this.mainColor=this.$mainColor
			if(this.$state.hasLogin){
				this.param=e
				if(e.ss_id){
					this.ss_id=e.ss_id
					 this.edit=true
					this.getAddress()
				}else{
					this.addressList=[]
					this.addressList.ss_mobile=''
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
					font-size: 28upx;
					height: 130upx;
				}
				input{
					width: 480upx;
					font-size: 28upx;
					height: 50upx;
				}
				text{
					font-weight: bold;
					width: 168upx;
					display: inline-block;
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
			line-height: 76upx;
			text-align: center;
			font-size: 28upx;
		}
		.button2{
			color: #333333;
			background: #d8d8d8;
		}
	}
</style>
