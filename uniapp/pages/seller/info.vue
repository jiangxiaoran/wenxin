<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="入驻信息"/>
		<!-- #endif -->
		<view class="main" v-if="store.length>0">
			<view><text>公司名称</text><text>{{company.company_name||'未填写'}}</text></view>
			<view><text>公司地址</text><text>{{company.company_area||'未填写'}}{{company.company_address}}</text></view>
			<view><text>店铺名称</text><text>{{store.store_name}}</text></view>
			<view><text>经营类目</text><text>{{store_category_name||'未填写'}}</text></view>
			<view><text>联系人</text><text>{{company.contacts_name||'未填写'}}</text></view>
			<view><text>联系手机</text><text>{{company.contacts_phone||'未填写'}}</text></view>
			<view v-if="company.business_license_electronic!==''"><text>营业执照</text><image :src="company.business_license_electronic" mode="aspectFill"/></view>
			<view v-if="company.business_license_electronic==''"><text>营业执照</text><text>未上传</text></view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				company:[],
				store:[],
				store_category_name:''
			};
		},
		methods: {
			getList() {
				this.$get('index.php?ctl=Join&met=step&typ=json')
				.then(res => {
				  this.company=res.data.company
				  this.store=res.data.store
				  this.store_category_name=res.data.store.category_rows.store_category_name
				  this.store.length=1
				})
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.getList()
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
	page{
		background-color: #fff;
	}
	.container{
		padding: 20upx 0 0 0;
		.main{
			padding: 0 20upx;
			view{
				border-bottom: 1upx solid #D8D8D8;
				font-size: 28upx;
				padding:36upx 0;
				display: flex;
				text:first-child{
					width: 180upx;
				}
				image{
					height: 174upx;
					width: 174upx;
				}
			}
		}
	}
</style>