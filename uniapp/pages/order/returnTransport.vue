<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="填写物流信息"  backgroundColor="#f8f8f8" rightIcon="more-filled" @clickRight="$refs.topPopup.open()" />
		<!-- #endif -->
		<view class="goodInfo">
			<image :src="toImgSize(list.order_item_image,200)" mode="aspectFill"/>
			<view class="right">
				<view class="name">{{list.item_name}}</view>
				<view class="spec">
					<view>{{list.spec}}</view>
					<view>x{{list.order_item_quantity}}</view>
				</view>
			</view>
		</view>
		<view class="writeBox">
			<view class="content" @click="$refs.centerPopup.open()">
				<view>物流公司</view>
				<input type="text" placeholder="选择物流公司" v-model="express_name" disabled>
			</view>
			<view class="content">
				<view>物流单号</view> 
				<input type="text" placeholder="请填写物流单号" placeholder-style="color:#999999" v-model="return_tracking_number" maxlength="20">
			</view>
		</view>
		<view class="writeBox">
			<view class="content">
				<view>联系电话</view>
				<input type="number" placeholder="请填写联系电话" placeholder-style="color:#999999" v-model="return_tel" maxlength="11">
			</view>
		</view>

		<view class="submitButton" @click="submit">提交</view>
		<uni-popup ref="centerPopup" type="center">
			<view class="centerPopup">
				<scroll-view scroll-y>
					<view class="inbox">
						<view v-for="(item,index) in expressList" :key="index" class="content" @click="choose(item.express_id,item.express_name)">
							<view class="left">
								<image src="/static/icon/select_after.png" v-if="express_id==item.express_id"/>
								<image src="/static/icon/select_before.png" v-if="express_id!==item.express_id"/>
							</view>
							<view>{{item.express_name}}</view>
						</view>
					</view>
				</scroll-view>
			</view>
		</uni-popup>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup" />
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				return_id:'',
				expressList:[],
				express_id:'',
				express_name:'',
				return_tel:'',
				return_tracking_number:'',
				refund_pic:[],
				return_reason_id:'',
				return_reason_name:'',
				return_buyer_message:'',
				is_mp:false
			};
		},
		methods: {
			choose(express_id,express_name){
				this.express_id=express_id
				this.express_name=express_name
				this.$refs.centerPopup.close()
			},
			submit() {
				if(this.express_id==''){
					this.toast('请选择物流公司')
				}else if(this.return_tracking_number==''){
					this.toast('请填写物流单号')
				}else if (!(/^[1][3-9][0-9]{9}$/).test(this.return_tel)) {
					this.toast('输入的手机号不正确')
				}else{
					this.$post('index.php?ctl=User_Return&met=editExepress&typ=json', {
						return_tracking_number:this.return_tracking_number,
						return_tel:this.return_tel,
						express_id:this.express_id,
						return_id: this.return_id,
						return_reason_id: this.return_reason_id,//退款原因id
						return_reason_name:this.return_reason_name,
						refund_pic: JSON.stringify(this.refund_pic),//图片
						return_buyer_message: this.return_buyer_message,//留言
					})
					.then(res => {
						if(res.status==200){
							this.toast('提交成功')
							var url='/order/return'
							if(this.is_mp){
								url=url+'?is_mp=1'
							}
							this.jump(url)
						}else{
							this.toast(res.msg)
						}
					})
				}
			},
			getList(return_id) {
				this.$post('index.php?ctl=User_Return&met=get&typ=json', {
					return_id: this.return_id
				}).then(res => {
					this.list = res.data.items[0]
					var reArr=res.data
					this.refund_pic=reArr.items[0].return_item_image
					this.return_reason_id=reArr.return_reason_id
					this.return_reason_name=reArr.return_reason_name
					this.return_buyer_message=reArr.return_buyer_message
				})
			},
			getCompany(){
				this.$post('index.php?ctl=User_Return&met=getExepress&typ=json')
				.then(res => {
					this.expressList=res.data.items
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				this.return_id=e.return_id
				if(e.is_mp){
					this.is_mp=true
				}
				this.getList()
				this.getCompany()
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
		padding: 10upx 0 0 0;
		.goodInfo {
			background-color: #fff;
			height: 184upx;
			display: flex;

			image {
				width: 146upx;
				height: 146upx;
				margin: auto 22upx auto 20upx;
			}

			.right {
				width: 544upx;
				.name {
					font-size: 28upx;
					height: 80upx;
					margin: 20upx 0 10upx 0;
					overflow: hidden;
					display: -webkit-box;
					-webkit-line-clamp: 2;
					-webkit-box-orient: vertical;
				}

				.spec {
					color: #999999;
					font-size: 26upx;
					display: flex;
					justify-content: space-between;
				}
			}
		}

		.writeBox {
			margin: 20upx 0 0 0;
			background-color: #fff;
			padding: 0 20upx;
			.content {
				height: 90upx;
				font-size: 28upx;
				display: flex;
				align-items: center;
				view {
					margin: 0 30upx 0 0;
				}
				input {
					flex:1;
					font-size: 28upx;
				}
			}
		}
		.submitButton {
			width: 678upx;
			height: 76upx;
			background: $mainColor;
			border-radius: 43upx;
			position: fixed;
			bottom: 14upx;
			left: 50%;
			transform: translateX(-50%);
			color: #fff;
			line-height: 76upx;
			text-align: center;
			font-size: 32upx;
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
