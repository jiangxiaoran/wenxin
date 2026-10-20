<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="选择退款类型" backgroundColor="#f8f8f8" rightIcon="more-filled" @clickRight="$refs.topPopup.open()" v-if="type==0&status!==2" />
		<uni-nav-bar title="申请退款" @clickLeft="goUrl()" :default="false" backgroundColor="#f8f8f8" rightIcon="more-filled" @clickRight="$refs.topPopup.open()" v-if="type!=0&status!==2" />
		<uni-nav-bar title="修改申请" backgroundColor="#f8f8f8" rightIcon="more-filled" @clickRight="$refs.topPopup.open()" v-if="status==2" />
		<!-- #endif -->
		<view class="goodInfo">
			<image v-if="list.goods_source_id == 0" :src="toImgSize(list.order_item_image,200)" mode="aspectFill"/>
			<image v-else :src="list.order_item_image" mode="aspectFill"/>
			<view class="right">
				<view class="name">{{list.item_name}}</view>
				<view class="spec">
					<view>{{list.spec_info=='null'?'':list.spec_info}}</view>
					<view>x{{return_item_num}}</view>
				</view>
			</view>
		</view>

		<view class="sellectBox" v-if="type==0">
			<view class="content first">
				<view class="left">¥</view>
				<view class="center" @click="type=1">
					<view class="title">我要退款(无需退货)</view>
					<view class="explain">没收到货，或与卖家协商同意不用退货只退款</view>
				</view>
				<uni-icons type="forward" size="18" color="#999" />
			</view>
			<view class="content" @click="type=2">
				<view class="left">退</view>
				<view class="center">
					<view class="title">我要退货退款</view>
					<view class="explain">已收到货，需要退还收到的货物</view>
				</view>
				<uni-icons type="forward" size="18" color="#999" />
			</view>
		</view>

		<view class="reasonBox">
			<view class="content" v-if="type!==0" @click="openPopup(2)">
				<view>退款原因</view>
				<view class="right" v-if="return_reason_id==''">请选择
					<uni-icons type="forward" size="18" color="#999" />
				</view>
				<view class="right" v-if="return_reason_id!=''">{{return_reason_name}}</view>
			</view>
			<view class="content first" v-if="type==2" @click="openPopup(1)">
				<view>货物状态</view>
				<view class="right" v-if="is_receive===''">请选择
					<uni-icons type="forward" size="18" color="#999" />
				</view>
				<view class="right" v-if="is_receive!==''">{{is_receive===0?'未收到货':'已收到货'}}</view>
			</view>
		</view>

		<view class="moneyBox">
			<view class="content" v-if="type==1||type==2">
				<view>退款金额：</view>
				<text>¥</text><input type="text" v-model="return_refund_amount" placeholder="请输入退款金额" maxlength="8" @input="checkInput($event)">
			</view>
			<view class="content" v-if="type!=0">
				<view>退款说明：</view>
				<input type="text" placeholder="选填"  maxlength="40" v-model="return_buyer_message" class="input">
			</view>
		</view>

		<view class="uploadBox" v-if="type!=0">
			<view class="title">上传凭证</view>
			<view class="photoBox">
				<view class="picture" v-for="(item,index) in refund_pic" :key="index">
					<image src="/static/icon/close3.png" class="close" @click="deleteItem(index)"/>
					<image :src="item"  mode="aspectFill" class="item"/>
				</view>
				<view class="add" @click="choosePhoto" v-if="refund_pic.length<3">
					<image src="/static/icon/photo.png" />
					<view>上传凭证</view>
					<view>(最多3张)</view>
				</view>
			</view>
		</view>

		<view class="bottomFixed" v-if="type!=0&status!==2" @click="submit">提交</view>
		<view class="bottomFixed" v-if="status>1&type!=0" @click="edit">确认修改</view>

		<uni-popup ref="selectPopup" type="bottom">
			<view class="selectPopup">
				<image src="/static/icon/close2.png" class="close" @click="$refs.selectPopup.close()" />
				<view class="title">{{popupType==1?'货物状态':'退款原因'}}</view>
				<scroll-view scroll-y>
					<view class="popupType" v-if="popupType==1">
						<view class="item first" @click="is_receive=0">未收到货
							<image src="/static/icon/select_before.png" v-if="is_receive!==0" />
							<image src="/static/icon/select_after.png" v-if="is_receive===0" />
						</view>
						<view class="item" @click="is_receive=1">已收到货
							<image src="/static/icon/select_before.png" v-if="is_receive!==1" />
							<image src="/static/icon/select_after.png" v-if="is_receive==1" />
						</view>
					</view>
				</scroll-view>
				<scroll-view scroll-y>
					<view class="popupType" v-if="popupType==2">
						<view class="item first" @click="choose(item.return_reason_id,item.return_reason_name)" v-for="(item,index) in reason_list" :key="index">
							{{item.return_reason_name}}
							<image src="/static/icon/select_before.png" v-if="return_reason_id!==item.return_reason_id" />
							<image src="/static/icon/select_after.png" v-if="return_reason_id==item.return_reason_id" />
						</view>
					</view>
				</scroll-view>
				<view class="button" @click="$refs.selectPopup.close()">确定</view>
			</view>
		</uni-popup>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup"/>
		<!-- #endif -->
		<!-- 图片压缩 -->
		<xzw-compress ref='wCompress'/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				reason_list: [],
				list: [],
				type: 0, //0首页,1退款,2退货退款
				popupType: 1,
				refund_pic: [], //图片数组
				is_receive: '', //是否收到货0未收到1收到
				return_reason_id: '', //退款原因id
				return_reason_name: '', //退款原因
				return_buyer_message: '', //留言
				return_item_num: '', //退款数量
				return_refund_amount: '', //退款金额
				order_id: '',
				order_item_id: '',
				refund_type: '',
				status:0,//1退款2退款修改3退货修改
				return_id:'',//修改订单退款单号
				order:'',
				max_money:0,//最大退款金额
				is_mp:false
			};
		},
		methods: {
			checkInput(e){
			    let val = e.target.value.replace(/(^\s*)|(\s*$)/g, "")
			    if (!val) {
			     this.return_refund_amount = '';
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
			     this.return_refund_amount = val;
			    })
			 },
			goUrl(){
				if(this.status!==0){
					this.goback()
				}else{
					this.type=0
				}
			},
			deleteItem(index){
				this.refund_pic.splice(index,1)
			},
			choose(return_reason_id, return_reason_name) {
				this.return_reason_id = return_reason_id
				this.return_reason_name = return_reason_name
			},
			choosePhoto() {
				uni.chooseImage({
					count: 1,
					sizeType: ['compressed'],
					sourceType: ['album','camera'],
					success: res => {
						uni.showLoading({
							title: '上传中...',
							mask:true
						});
						if(res.tempFiles[0].size<100000){
							this.uploadFile(res.tempFilePaths[0])
						}else{
							this.$refs.wCompress.start(res.tempFilePaths[0], {
								pixels: 200000,
								quality: 0.9, 
								type: 'png', 
								base64: false, 
							}).then((compress)=>{
								this.uploadFile(compress)
							})
						}
				    },
					fail:res => {
						this.toast(res)
						uni.hideLoading();
					}
				})
			},
			uploadFile(path){
				uni.uploadFile({
					url: this.baseUrl + '/index.php?ctl=Media&met=uploadImage&typ=json',
					filePath: path,
					name: 'upfile',
					success: (res) => {
						uni.hideLoading();
						this.refund_pic.push(JSON.parse(res.data).data.url)
					}
				})
			},
			openPopup(e) {
				this.popupType = e
				this.$refs.selectPopup.open()
			},
			getList(order_id, order_item_id) {
				this.$post('index.php?ctl=User_Return&met=returnItem&typ=json', {
					order_id: this.order_id,
					order_item_id: this.order_item_id
				}).then(res => {
					if(res.status==200){
						this.order=res.data.order
						this.list = res.data.order.item
						this.reason_list = res.data.reason_list
						this.return_item_num = this.list.order_item_quantity
						if(this.status<2){
							this.return_refund_amount = this.list.order_item_amount.toFixed(2)
						}
						this.max_money = this.list.order_item_amount.toFixed(2)
					}else{
						this.toast(res.msg)
					}
				})
			},
			submit() {
				if(this.return_reason_id == '') {
					this.toast('请选择退款原因')
				}else if(this.is_receive===''&this.type==2){
					this.toast('请选择货物状态')
				}else if(this.return_refund_amount-this.max_money>0){
					this.toast('最大退款金额不能超过'+this.max_money+'元')
				}else{
					this.$post('index.php?ctl=User_Return&met=addItem&typ=json', {
						order_id: this.order_id,//订单号
						order_item_id: this.order_item_id,//商品规格id
						return_reason_id: this.return_reason_id,//退款原因id
						refund_pic: JSON.stringify(this.refund_pic),//图片
						return_buyer_message: this.return_buyer_message,//留言
						return_type: this.type,//1退款2退货退款
						is_receive: this.is_receive,//是否收到货0未收到1收到
						return_item_num: this.return_item_num,//退货数量
						return_refund_amount: this.return_refund_amount//退款金额
					})
					.then(res => {
						this.toast(res.msg)
						if(res.status==200){
							setTimeout(()=>{
								if(this.order.is_virtual&this.is_mp){
									var url='/order/return?order_typ=vir&is_mp=1'
								}
								if(!this.order.is_virtual&&this.is_mp){
									var url='/order/return?is_mp=1'
								}
								if(!this.order.is_virtual&&!this.is_mp){
									var url='/order/return'
								}
								this.jump(url)
							},500)
						}
					})
				}
			},
			// 修改退单
			edit(){
				if(this.return_reason_id == '') {
					this.toast('请选择退款原因')
				}else if(this.is_receive===''&this.type==2){
					this.toast('请选择货物状态')
				}else if(this.return_refund_amount-this.max_money>0){
					this.toast('最大退款金额不能超过'+this.max_money+'元')
				}else{
					this.$post('index.php?ctl=User_Return&met=edit2&typ=json', {
						return_id:this.return_id,
						order_id: this.order_id,//订单号
						order_item_id: this.order_item_id,//商品规格id
						return_reason_id: this.return_reason_id,//退款原因id
						refund_pic: JSON.stringify(this.refund_pic),//图片
						return_buyer_message: this.return_buyer_message,//留言
						return_type: this.type,//1退款2退货退款
						is_receive: this.is_receive,//是否收到货0未收到1收到
						return_item_num: this.return_item_num,//退货数量
						return_refund_amount: this.return_refund_amount//退款金额
					})
					.then(res => {
						this.toast(res.msg)
						if(res.status==200){
							setTimeout(()=>{
								if(this.order.is_virtual&this.is_mp){
									var url='/order/return?order_typ=vir&is_mp=1'
								}
								if(!this.order.is_virtual&&this.is_mp){
									var url='/order/return?is_mp=1'
								}
								if(!this.order.is_virtual&&!this.is_mp){
									var url='/order/return'
								}
								this.jump(url)
							},500)
						}
					})
				}
			},
			getRetrun(){
				this.$post('index.php?ctl=User_Return&met=get&typ=json', {
					return_id: this.return_id
				}).then(res => {
					var reArr=res.data
					if(reArr.items[0].return_item_image!==''){
						this.refund_pic=reArr.items[0].return_item_image
					}
					this.return_reason_id=reArr.return_reason_id
					this.return_reason_name=reArr.return_reason_name
					this.return_buyer_message=reArr.return_buyer_message
					if(this.status>1){
						this.return_refund_amount = res.data.return_refund_amount.toFixed(2)
					}
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				if(e.is_mp){
					this.is_mp=true
				}
				this.return_id=e.return_id
				this.order_item_id = e.order_item_id
				if(e.order_id){
					this.order_id = e.order_id
					this.getList()
				}
				//退款
				if (e.status == 1) {
					this.status=1
					this.type = 1
					this.is_receive=0
				}
				//退款修改申请
				if (e.status == 2) {
					this.status = 2
					this.type=1
					this.is_receive=0
					this.getRetrun()
				}
				//退货修改申请
				if (e.status == 3) {
					this.status = 3
					this.getRetrun()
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
		padding: 10upx 0 0 0;
		.goodInfo {
			background-color: #fff;
			height: 184upx;
			display: flex;
			align-items: center;
			image {
				width: 146upx;
				height: 146upx;
				margin: auto 22upx auto 20upx;
			}
			.right {
				flex:1;
				height: 146upx;
				display: flex;
				justify-content: space-between;
				flex-direction: column;
				padding: 0 20upx 0 0;
				.name {
					font-size: 28upx;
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

		.sellectBox {
			margin: 20upx 0 0 0;

			.content {
				display: flex;
				background-color: #fff;
				padding: 24upx 20upx;
				position: relative;
				border-top: 1upx solid #F8F8F8;

				.left {
					line-height: 42upx;
					text-align: center;
					font-size: 28upx;
					height: 42upx;
					width: 42upx;
					border-radius: 50%;
					color: $mainColor;
					border: 1upx solid $mainColor;
					margin: 8upx 35upx 0 0;
				}

				.center {
					.title {
						font-size: 28upx;
					}

					.explain {
						font-size: 24upx;
						color: #999999;
						margin: 5upx 0 0 0;
					}
				}

				.uni-icons {
					position: absolute;
					right: 20upx;
					top: 50%;
					transform: translateY(-50%);
				}
			}

			.first {
				border: none;

				.left {
					font-size: 36upx;
				}
			}
		}

		.reasonBox {
			background-color: #fff;
			margin: 20upx 0 0 0;

			.content {
				padding: 0 20upx 0 0;
				margin: 0 0 0 20upx;
				height: 86upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				font-size: 28upx;
				border-top: 1upx solid #F8F8F8;

				.right {
					color: #999;
					display: flex;
					align-items: center;

					.uni-icons {
						margin: 0 0 0 20upx;
					}

				}
			}

			.first {
				border: none;
			}

		}

		.moneyBox {
			margin: 20upx 0 0 0;
			background-color: #fff;

			.content {
				padding: 0 20upx;
				display: flex;
				align-items: center;
				height: 80upx;
				font-size: 28upx;
				text {
					margin: 0 5upx;
					color: $redColor;
				}

				input {
					height: 80upx;
					font-size: 28upx;
					width: 500upx;
				}
			}
		}

		.uploadBox {
			background-color: #fff;
			margin: 20upx 0 0 0;
			padding: 0 0 42upx 20upx;

			.title {
				font-size: 28upx;
				height: 80upx;
				line-height: 80upx;
			}

			.photoBox {
				display: flex;
				.picture{
					position: relative;
					margin: 0 20upx 0 0;
					.item{
						width: 160upx;
						height: 160upx;
					}
					.close{
						z-index: 10;
						top:-10upx;
						right: -10upx;
						height: 36upx;
						width: 36upx;
						position: absolute;
					}
				}
				.add {
					box-sizing: border-box;
					width: 160upx;
					height: 160upx;
					border: 2upx dashed #ddd;
					color: #999999;
					font-size: 20upx;
					text-align: center;
					image {
						margin: 20upx 0 0 0;
						width: 50upx;
						height: 50upx;
					}
				}
			}
		}

		.bottomFixed {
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
		.selectPopup {
			height: 792upx;
			background-color: #fff;
			border-radius: 20upx 20upx 0 0;
			font-size: 32upx;
			.close {
				height: 30upx;
				width: 30upx;
				position: absolute;
				top: 36upx;
				right: 36upx;
			}

			.title {
				padding: 72upx 0 36upx 0;
				text-align: center;
			}

			.popupType {
				height: 520upx;
				.item {
					height: 92upx;
					margin: 0 0 0 20upx;
					border-top: 1upx solid #F8F8F8;
					display: flex;
					align-items: center;
					justify-content: space-between;

					image {
						width: 44upx;
						height: 44upx;
						margin: 0 22upx 0 0;
					}
				}

				.first {
					border: none;
				}
			}

			.button {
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
				font-size: 28upx;
			}
		}
	}
</style>
