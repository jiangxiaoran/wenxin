<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="发货" backgroundColor="#f8f8f8"/>
		<!-- #endif -->
		<view class="main" v-if="show">
			<view class="topBox">
				<view class="addressBox">
					<image src="/static/icon/location3.png"/>
					<view class="info">
						<view class="sub"><text class="gray">收货人</text><view><text>{{delivery.da_name}}</text><text>{{delivery.da_mobile}}</text></view></view>
						<view class="sub"><text class="gray">收货地址</text><view>{{delivery.da_province}}{{delivery.da_city}}{{delivery.da_county}}{{delivery.da_address}}</view></view>
					</view>
				</view>
				<view class="goodBox">
					<view class="content" v-for="(item,index) in list.items" :key="index">
						<image :src="item.order_item_image" mode="aspectFill"/>
						<view class="right">
							<view class="name">{{item.item_name}}</view>
							<view class="price"><text class="moneyType">¥</text><text class="big">{{item.item_unit_price.toFixed(2).split('.')[0]}}</text>.{{item.item_unit_price.toFixed(2).split('.')[1]}}</view>
							<view class="number"><text>买家:{{list.user_nickname}}</text><text>x{{item.order_item_quantity}}</text></view>
						</view>
					</view>
				</view>
			</view>
			<view class="transportBox">
				<view class="item" @click="openCompany()"><text>物流公司</text><view :class="express_name==''?'empty':''">{{express_name||"请选择物流公司"}}</view></view>
				<view class="item"><text>物流单号</text><input type="text" placeholder="请输入单号" maxlength="15" v-model="order_tracking_number"></view>
			</view>
			<view class="bottomFixed" @click="submit">立即发货</view>
		</view>
		<uni-popup ref="centerPopup" type="center">
			<view class="centerPopup">
				<scroll-view scroll-y class="inBox">
					<view  class="content" v-for="(item,index) in company" :key="index" @click="choose(item.logistics_id,item.express_name)">
						<image src="/static/icon/select_after.png" v-if="logistics_id==item.logistics_id"/>
						<image src="/static/icon/select_before.png" v-if="logistics_id!==item.logistics_id"/>
						<view>{{item.express_name}}</view>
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
				list:[],
				delivery:[],
				company:[],
				logistics_id:'',
				express_name:'',
				order_id:'',
				order_tracking_number:'',
				logistics_id:'',//物流公司id
				show:false
			};
		},
		methods: {
			openCompany(){
				if(this.company.length==0){
					this.toast('请到后台添加物流公司')
				}else{
					this.$refs.centerPopup.open()
				}
			},
			submit(){
				if(this.logistics_id==''){
					this.toast('请选择物流公司')
				}else if(this.order_tracking_number==''){
					this.toast('请填写物流单号')
				}else{
					var logistics_time=this.changeTime().time
					this.$post('administrator.php?mdu=seller&ctl=Order_Base&met=saveOrderLogistics&typ=json',{
						order_id:this.order_id,
						order_tracking_number:this.order_tracking_number,
						logistics_id:this.logistics_id,
						logistics_time:logistics_time
					}).then(res => {
						this.toast(res.msg)
						if(res.status==200){
							setTimeout(()=>{
								this.jump('/seller/order')
							},500)
						}
					})
				}
			},
			choose(logistics_id,express_name){
				this.logistics_id=logistics_id
				this.express_name=express_name
				this.$refs.centerPopup.close()
			},
			getList() {
				this.$get('administrator.php?mdu=seller&ctl=Order_Base&met=getOrderStock&typ=json',{
					order_id:this.order_id
				}).then(res => {
					this.show=true
					this.list=res.data.order_detail
					this.delivery=res.data.order_detail.delivery
					this.getCompany()
				})
			},
			getCompany() {
				this.$get('administrator.php?mdu=seller&ctl=Store_ExpressLogistics&met=lists&typ=json',{
					logistics_is_enable:1
				})
				.then(res => {
					this.company=res.data.items
					//取后台设置的默认物流公司
					if(this.company.length>0){
						for(var i in this.company){
							if(this.company[i].logistics_is_default==1){
								this.express_name=this.company[i].express_name
								this.logistics_id=this.company[i].logistics_id
							}
						}
					}
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				this.order_id=e.order_id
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
	.container{
		padding: 10upx 0 0 0;
		.topBox{
			background-color: #fff;
			padding: 36upx 20upx;
			.addressBox{
				padding: 0 0 20upx 0;
				border-bottom: 1upx solid #eee;
				display: flex;
				image{
					margin: 3upx 0 0 0;
					width: 30upx;
					height: 34upx;
				}
				.info{
					margin: 0 0 0 12upx;
					font-size: 28upx;
					.gray{
						color: #999;
						width: 140upx;
					}
					.sub{
						display: flex;
						view{
							width: 506upx;
						}
					}
					.sub:first-child{
						margin: 0 0 15upx 0;
						view{
							text:first-child{
								margin: 0 20upx 0 0;
							}
						}
					}
				}
			}
			.goodBox{
				.content{
					margin: 30upx 0 0 0;
					display: flex;
					image{
						height: 162upx;
						width: 162upx;
						border-radius: 10upx;
					}
					.right{
						margin: 0 0 0 22upx;
						width: 528upx;
						.name{
							font-size: 28upx;
							height: 80upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						.price{
							text-align: right;
							font-size: 24upx;
							.big{
								font-size: 32upx;
							}
						}
						.number{
							display: flex;
							align-items: center;
							justify-content: space-between;
							font-size: 26upx;
							color: #999999;
						}
					}
				}
			}

		}
		.transportBox{
			background-color: #fff;
			margin: 20upx 0 0 0;
			.item{
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 0 20upx;
				font-size: 28upx;
				height: 90upx;
				input{
					font-size: 28upx;
					text-align: right;
				}
				.empty{
					color: #999999;
				}
			}
		}
		.bottomFixed{
			background-color: $mainColor;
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
			padding: 20upx;
			width: 500upx;
			background-color: #fff;
			border-radius: 20upx;
			.inBox{
				max-height: 800upx;
				.content{
					height: 80upx;
					display: flex;
					align-items: center;
					font-size: 32upx;
					image{
						width: 40upx;
						height: 40upx;
						margin: 0 20upx 0 0;
					}
				}
			}
		}
	}
</style>
