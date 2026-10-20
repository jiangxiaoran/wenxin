<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="发货地址" @clickLeft="navTo('/seller/seller')" :default="false"/>
		<!-- #endif -->
		<view class="main" v-if="records>0">
			<view class="content" v-for="(item,index) in  addressList" :key="index">
				<view class="name">{{item.ss_name}}<text>{{item.ss_mobile}}</text><text class="tag" v-if="item.ss_is_default==1">默认</text></view>
				<view class="address">
					<image src="/static/icon/location2.png" class="location" />
					<view class="center">{{item.ss_province}}{{item.ss_city}}{{item.ss_county}}{{item.ss_address}}</view>
					<view class="right" @click="navTo('/seller/addressEdit?ss_id='+item.id)">
						<image src="/static/icon/edit.png" class="edit" />
					</view>
				</view>
			</view>
		</view>
		<view v-if="records==0" class="empty">
			<image src="/static/icon/good2.png" mode="aspectFit" />
			<view class="first">您还没有添加过发货地址</view>
			<view class="second" @click="navTo('/seller/addressEdit')">添加新地址</view>
		</view>
		<view class="bottomFixed" @click="navTo('/seller/addressEdit')" v-if="buttonShow&records>0">新建发货地址</view>
	</view>
</template>
<script>
	export default {
		data() {
			return {
				addressList: [],
				records:1,
				buttonShow:false,
				page:1,
				total:1
			}
		},
		methods: {
			getAddress() {
				this.$get('administrator.php?mdu=seller&ctl=Store_ShippingAddress&met=lists&typ=json',{
					page:this.page
				}).then(res => {
					if(res.status==200){
						this.total=res.data.total
						this.records=res.data.records
						this.addressList = this.addressList.concat(res.data.items)
						if(this.records>0){
							this.buttonShow=true
						}
					}else{
						this.toast(res.msg)
						setTimeout(()=>{
							this.reLaunch('/user/user')
						},1000)
					}
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getAddress()
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.getAddress()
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
			padding: 0 20upx;
			.content {
				padding: 30upx 0 28upx 0;
				border-bottom: 1px solid #d8d8d8;
				.name {
					display: flex;
					align-items: center;
					font-size: 32upx;
					font-weight: bold;
					text:first-child {
						margin: 0 20upx 0 56upx;
					}
					.tag{
						height:28upx;
						line-height: 28upx;
						background:linear-gradient(90deg,$lightColor 0%,$mainColor 100%);
						border-radius:8upx;
						color: #fff;
						font-size: 20upx;
						padding: 2upx 6upx;
					}
				}
				.address {
					display: flex;
					font-size: 24upx;
					color: #999999;
					margin: 14upx 0 0 0;
					.location {
						width: 22upx;
						height: 26upx;
						margin: 6upx 6upx 0 0;
					}
					.center {
						width: 538upx;
					}
					.right{
						position: relative;
						width: 80upx;
						margin: 0 0 0 70upx;
						.edit {
							position: absolute;
							top: 13upx;
							right: 10upx;
							width: 18upx;
							height: 18upx;
						}
					}
				}
			}
		}
		.bottomFixed{
			width:710upx;
			height:76upx;
			background:$mainColor;
			border-radius:43upx;
			position: fixed;
			bottom: 20upx;
			left:50%;
			transform: translateX(-50%);
			color:#fff;
			font-size: 28upx;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.empty {
			text-align: center;
			image {
				width: 82upx;
				height: 82upx;
				margin: 370upx 0 0 0;
			}
			.first {
				margin: 40upx 0 12upx;
				font-size: 28upx;
				font-weight: bold;
			}
			.second {
				margin: 42upx auto 0;
				width: 194upx;
				height: 50upx;
				background:$mainColor;
				border-radius: 25upx;
				color: #fff;
				font-size: 26upx;
				display: flex;
				align-items: center;
				justify-content: center;
			}
		}
	}
</style>
