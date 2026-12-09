<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="订单详情" :backgroundColor="$mainColor" color="#fff" :default="false" @clickLeft="clickLeft()"/>
		<!-- #endif -->
		<!-- 普通订单 -->
		<view class="topBox" v-if="list.delivery_type_id!==5&!list.is_virtual">
			<view class="title" v-if="list.order_state_id==2010"><image src="/static/icon/yuyue.png" />{{list.is_pre==0?'等待付款':list.pre_status==0?'待付定金':'待付尾款'}}</view>
			<view class="title" v-if="list.order_state_id==2020"><image src="/static/icon/yifukuan.png" />{{list.order_state_name}}</view>
			<view class="title" v-if="list.order_state_id==2030"><image src="/static/icon/yifukuan.png" />买家已付款</view>
			<view class="title" v-if="list.order_state_id==2040"><image src="/static/icon/yifahuo.png" />卖家已发货</view>
			<view class="title" v-if="list.order_state_id==2060"><image src="/static/icon/right2.png" /><view>交易成功</view></view>
			<view class="title" v-if="list.order_state_id==2070"><image src="/static/icon/close4.png" />交易关闭</view>
			<view class="subTitle" v-if="list.order_state_id==2010&restShow&list.is_pre!=1&&!is_shop">需付款：<text class="moneyType">¥</text>{{order_payment_amount.split(".")[0]}}<text>.{{order_payment_amount.split(".")[1]}}</text>剩余：{{rest}}</view>
			<view class="subTitle" v-if="list.order_state_id==2010&list.is_pre==1&list.pre_status==0&&!is_shop">您的订单已提交</view>
			<view class="subTitle" v-if="list.order_state_id==2010&list.is_pre==1&list.pre_status==1&restShow&&!is_shop">买家已付定金，等待支付尾款，剩余：{{rest}}</view>
			<view class="subTitle" v-if="list.order_state_id==2030&&!is_shop">您已完成付款，您的包裹正在整装待发</view>
			<view class="subTitle" v-if="list.order_state_id==2040&restShow&&!is_shop">剩余：{{rest}}自动确认收货</view>
		</view>
		<!-- 自提订单 -->
		<view class="topBox" v-if="list.delivery_type_id==5&!list.is_virtual">
			<view class="title" v-if="list.order_state_id==2010"><image src="/static/icon/yuyue.png" />自提/待付款</view>
			<view class="title" v-if="list.order_state_id==2060"><image src="/static/icon/right2.png" />交易成功</view>
			<view class="title" v-if="list.order_state_id==2070"><image src="/static/icon/close4.png" />交易关闭</view>
			<view class="title" v-if="list.order_state_id!==2010&list.order_state_id!==2060&list.order_state_id!==2070"><image src="/static/icon/yifukuan.png" />待自提</view><view class="subTitle" v-if="list.order_state_id==2010&restShow">需付款：<text class="moneyType">¥</text>{{order_payment_amount.split(".")[0]}}<text>.{{order_payment_amount.split(".")[1]}}</text>剩余：{{rest}}</view>
		</view>
		<!-- 虚拟订单 -->
		<view class="topBox" v-if="list.is_virtual">
			<view class="title" v-if="list.order_state_id==2010"><image src="/static/icon/yuyue.png" />待付款</view>
			<view class="title" v-if="list.order_state_id==2020||list.order_state_id==2030||list.order_state_id==2040||list.order_state_id==2060"><image src="/static/icon/yifukuan.png" />{{list.order_state_id==2040?'待使用':list.order_state_id==2060?'交易成功':'待商家确认'}}</view>
			<view class="title" v-if="list.order_state_id==2070"><image src="/static/icon/close4.png" />交易关闭</view>
			<view class="subTitle" v-if="list.order_state_id==2010&restShow">需付款：<text class="moneyType">¥</text>{{order_payment_amount.split(".")[0]}}<text>.{{order_payment_amount.split(".")[1]}}</text>剩余：{{rest}}</view>
		</view>
		<!-- 自提二维码 -->
		<view class="codeBox" v-if="list.delivery_type_id==5&list.order_state_id!==2010&list.order_state_id!==2070&!list.is_virtual&&!is_shop">
			<view class="code"  @click="$copy(chain_code)">
				<image :src="qrcodeSrc" class="qrcode"/>
				<view>自提码：{{chain_code}} <image src="/static/icon/copy2.png" class="copy"/></view>
			</view>
		</view>
		<!-- 虚拟兑换码 -->
		<view class="codeBox" v-if="list.is_virtual&(list.order_state_id==2030||list.order_state_id==2040)&&!is_shop">
			<view class="code" @click="$copy(chain_code)">
				<image :src="qrcodeSrc" class="qrcode"/>
				<view >虚拟兑换码：{{chain_code}}<image src="/static/icon/copy2.png" class="copy"/></view>
			</view>
		</view>

		<view class="mainBox" v-if="show">
			<view class="transport" @click="jump('/order/orderTransport?order_id='+delivery.order_id)" v-if="list.order_state_id==2040&transport!==''||list.order_state_id==2060&transport!==''">
				<image src="/static/icon/daishouhuo.png" />
				<view>{{transport}}</view>
				<uni-icons type="forward" size="20" />
			</view>
			<view class="address" v-if="list.delivery_type_id!==5&!list.is_virtual">
				<view><image src="/static/icon/location3.png" /><text>{{delivery.da_name}}</text>{{phone}}</view>
				<view>地址：{{delivery.da_province}}{{delivery.da_city}}{{delivery.da_county}}{{delivery.da_address}}</view>
			</view>
			<view class="content">
				<view class="store" @click="jump('/store/store?store_id='+list.store_id)" v-if="!is_mp||is_shop">
					<image src="/static/icon/shop.png" />{{list.store_name}}
					<uni-icons type="arrowright" size="12" color="#999" />
				</view>
				<view class="goodBox" v-for="(item,index) in list.items" :key="index">
					<view class="info" @click="goGood(item.item_id)">
						<image v-if="item.goods_source_id == 0"  :src="toImgSize(item.order_item_image,200)" mode="aspectFill"/>
						<image v-else  :src="item.order_item_image" mode="aspectFill"/>
						<view class="right">
							<view class="name">{{item.item_name}}</view>
							<view class="spec">
								<text>{{item.spec_info=='null'?'':item.spec_info}}</text>
								<text>x{{item.order_item_quantity}}</text>
							</view>
							<view class="price">
								¥{{Number(item.item_unit_price||0).toFixed(2)}}
								<text v-if="item.order_item_discount_amount>0" class="red">（会员折扣¥{{item.order_item_discount_amount}})</text>
								<text v-if="item.item_unit_price==0&item.activity_type_id==1102">（赠品）</text>
							</view>
							<view class="price points-price" v-if="linePoints(item)>0">
								{{formatPoints(linePoints(item))}} 积分
							</view>
						</view>
					</view>
					<view  v-if="(list.order_state_id==2030||list.order_state_id==2040||list.order_state_id==2060)&exchange_points_fee==0&!(item.item_unit_price==0&item.activity_type_id==1102)&&!is_shop"  :class="list.is_virtual&list.order_state_id==2060?'button2':'button'">
						<view v-if="list.order_state_id==2030&item.return_info==''&list.can_return&item.if_return==1" @click="goReturn('/order/returnSubmit?status=1&order_id='+item.order_id+'&order_item_id='+item.order_item_id)">退款</view>
						<view v-if="list.order_state_id==2040&item.return_info==''&list.can_return&item.if_return==1" @click="goReturn('/order/returnSubmit?order_id='+item.order_id+'&order_item_id='+item.order_item_id)">退款</view>
						<view v-if="list.order_state_id==2060&item.return_info==''&list.can_return&item.if_return==1" @click="goReturn('/order/returnSubmit?order_id='+item.order_id+'&order_item_id='+item.order_item_id)">申请售后</view>
						<view v-if="item.return_info.return_is_paid==0&item.return_info.return_state_id!==3135" @click="goReturn('/order/returnDetail?return_id='+item.return_info.return_id)">退款中</view>
						<view v-if="item.return_info.return_is_paid==1" @click="goReturn('/order/returnDetail?return_id='+item.return_info.return_id)">退款详情</view>
						<view v-if="item.return_info.buyer_user_id>0&list.can_return&item.if_return==1" @click="goReturn('/order/returnSubmit?status=2&order_id='+item.order_id+'&order_item_id='+item.order_item_id+'&return_id='+item.return_info.return_id)">退款</view>
					</view>
				</view>
				<view class="orderPrice">
					<view><text class="left">商品总价</text><text>¥{{order_item_amount}}</text></view>
					<view><text class="left">运费</text><text>¥{{list.order_shipping_fee}}</text></view>
					<view v-if="list.redpacket_price>0"><text class="left">优惠券</text><text>-¥{{list.redpacket_price}}</text></view>
					<view class="last">
						<text class="left">{{list.pre_status?'需付款':'实付款'}}</text>
						<text class="right">
							<text>¥</text><text class="center">{{order_payment_amount}}</text>
						</text>
					</view>
					<view class="last" v-if="orderPointsTotal>0">
						<text class="left">积分</text>
						<text class="right points-total">{{formatPoints(orderPointsTotal)}}积分</text>
					</view>
					<view class="last" v-if="list.pre_status">
						<text class="left">预售金额</text>
						<text class="right">定金¥{{list.deposit_price}}+尾款¥{{list.balance_price}}</text>
					</view>
				</view>
			</view>
			<view class="presaleBox" v-if="list.is_pre>0">
				<view>阶段1：{{list.pre_status>0?'买家已付定金':'等待买家付定金'}}<text class="red">¥{{list.deposit_price}}</text></view>
				<view class="red">定金</view>
				<view>阶段2：{{list.pre_status==2?'买家已付尾款':'等待买家付尾款'}}<text>¥{{list.balance_price}}</text></view>
				<view>尾款</view>
			</view>

			<!-- #ifdef MP-WEIXIN -->
			<view class="kefu" @click="openCustomerService">
				<view class="left">
					<image src="../../static/icon/store_kefu.png"></image>
					<view class="title">
						联系客服
					</view>
				</view>
				<view class="arrowRight">
					<uni-icons type="forward" size="24"  color="#ccc" class="leftIcon"/>
				</view>
			</view>
			<!-- #endif -->
			
			<view class="orderId">
				<view class="cont"><text>订单编号:</text><view @click="$copy(order_id)"><image src="/static/icon/copy2.png"/>{{list.order_id}}</view></view>
				<view class="cont" v-if="list.invoice==1"><text>发票抬头:</text><view>{{list.invoice_person}}</view></view>
				<view class="cont" v-if="list.invoice==2"><text>发票抬头:</text><view>{{list.invoice_person}}</view></view>
				<view class="cont" v-if="list.invoice==2"><text>公司税号:</text><view>{{list.invoice_number}}</view></view>
				<view class="cont" ><text>下单时间:</text><view>{{delivery.da_time}}</view></view>
				<view class="cont" v-if="list.order_state_id!=2010"><text>付款时间:</text><view>{{list.payment_time}}</view></view>
				<view class="cont" v-if="(list.order_state_id==2040||list.order_state_id==2060)&!list.is_virtual&list.delivery_type_id!==5&logistics.show"><text>发货时间:</text><view>{{logistics.logistics_time}}</view></view>
				<view class="cont" v-if="list.order_state_id==2060"><text>成交时间:</text><view>{{list.order_finished_time}}</view></view>
				<view class="cont" v-if="list.order_message!=''"><text>备注:</text><view>{{list.order_message}}</view></view>
			</view>
			
			<view class="paymentInfo" v-if="logistics.show||1">
				<view class="cont"><text style="font-weight:bold;">物流信息</text></view>
				<view class="cont"><text>物流单号:</text><view>{{logistics.order_tracking_number}}</view></view>
				<view class="cont"><text>物流备注:</text><view>{{logistics.logistics_explain}}</view></view>
			</view>
			
			
			<view class="paymentInfo" v-if="list.payment_type_id == 1305">
				<view class="cont"><text style="font-weight:bold;">收款账户信息</text></view>
				<view class="cont"><text>收款账号名称:</text><view>{{list.payee_account_name}}</view></view>
				<view class="cont"><text>开户银行名称:</text><view>{{list.bank_name}}</view></view>
				<view class="cont"><text>开户银行账号:</text><view>{{list.bank_account}}</view></view>
				<view class="cont"><text>联&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;行 &nbsp;&nbsp;&nbsp;&nbsp;号:</text><view>{{list.inter_bank_num}}</view></view>
			</view>
			
			<view class="photoBox" v-if="list.payment_type_id == 1305">
				<view class="title">上传付款凭证</view>
				<view class="upload">
					<view @click="upload()" v-if="imageOne=='' || imageOne==null" class="img">
						<image src="/static/icon/photo.png" />
						<text>付款凭证</text>
					</view>
					<xzw-imgcache :src="imageOne" v-if="imageOne!=='' &&  imageOne!==null" class="img img2 img-cache" @click="imagePreview(imageOne)" mode="aspectFill"/>
				</view>
			</view>
			
		</view>
		<view class="bottomContainer" v-if="bottomShow&&!is_shop">
			<view class="red" v-if="list.order_state_id==2060&list.order_buyer_evaluation_status==0" @click="jump('/order/evaluate?order_id='+order_id+'&kind_id='+list.kind_id)">立即评价</view>
			<view class="red" v-if="list.order_state_id==2040&!list.is_virtual&list.can_receive" @click="confirmOrder()">确认收货</view>
			
			<view class="red" v-if="list.payment_type_id==1302&&list.order_state_id==2010&&list.is_pre==0" @click="openPay(order_payment_amount)">付款</view>
			<view class="red" v-if="list.payment_type_id==1305&&list.order_state_id==2010&&list.is_pre==0&&list.invoice_is_write==0" @click="submitPayVoucher">提交付款凭证</view>
			
			<view class="red" v-if="list.order_state_id==2010&&list.is_pre==1&&list.pre_status==0&&presaleStatus==1" @click="openPay(order_payment_amount)">立即支付</view>
			<view class="gray" v-if="list.order_state_id==2010&&list.is_pre==1&&list.pre_status==1&&presaleStatus==1"  @click="toast('还没到支付尾款的时间~')">待支付尾款</view>
			<view class="red" v-if="list.order_state_id==2010&&list.is_pre==1&&list.pre_status==1&&presaleStatus==2" @click="openPay(order_payment_amount)">立即支付尾款</view>
			<view class="gray" v-if="list.order_state_id==2010&list.delivery_type_id!==5&!list.is_virtual" @click="goReturn('/address/orderAddress?page=orderDetail&order_id='+order_id)">修改地址</view>
			<view class="gray" v-if="list.order_state_id==2010&&list.is_pre!=1" @click="cancelOrder()">取消订单</view>
			<view class="gray" v-if="(list.order_state_id==2040||list.order_state_id==2060)&!list.is_virtual&list.delivery_type_id!==5" @click="jump('/order/orderTransport?order_id='+order_id)">查看物流</view>
			<view class="gray" v-if="list.order_state_id==2060||list.order_state_id==2070" @click="deleteOrder()">删除订单</view>
			<view class="gray" v-if="list.order_state_id==2060" @click="jump('/order/invoiceApply?order_id='+order_id)">开具发票</view>
		</view>
		<xzw-payPopup ref="payPopup" :payMoney="payMoney" :order_id="order_id" :rest="rest" :restShow="restShow" :order_type="list.micro_store_id>0?4:1"/>
		<xzw-centerPopup ref="confirmPopup" :title="title" @confirmClick="confirmClick" />
	</view>
</template>
<script>
	export default {
		data() {
			return {
				list: [],
				delivery: [],
				order_item_amount: '',
				order_payment_amount: '',
				imageOne:'',
				rest: '',
				money: '',
				payMoney: '',
				title: '',
				phone: '',
				transport: '',
				restShow: false,
				type: '',
				qrcodeSrc: '',
				chain_code: '',
				status: 0,
				bottomShow:false,
				id:'',
				order_id:'',
				order_item_points_fee:0, // 兼容旧逻辑
				exchange_points_fee:0, // 积分换购 fee（>0 时隐藏普通退款入口）
				orderPointsTotal:0, // 展示用：换购 fee 或日常 unit_points×数量合计
				logistics:{},
				payWord:'',
				presaleStatus:0,
				show:false,
				is_mp:false,
				is_shop:false,
				index:''
			}
		},
		methods: {
			// #ifdef MP-WEIXIN
			openCustomerService() {
				uni.openCustomerServiceChat({
					extInfo: {url: 'https://work.weixin.qq.com/kfid/kfc3c65803ab2d0caa6'},
				    corpId: 'ww2b4cb445fd0e4670',
					success: function (res) {
						console.log('成功打开客服会话', res);
					},
					fail: function (err) {
						console.error('打开客服会话失败', err);
					}
				});
			},
			// #endif
			imagePreview(image){
				var arr=[]
				arr.push(image)
				uni.previewImage({
					urls: arr
				})
			},
			upload() {
				uni.chooseImage({
					count: 1,
					sizeType: ['compressed'],
					sourceType: ['album', 'camera '],
					success: res => {
						uni.showLoading({
						   title: '上传中...',
						   mask:true
					  });
					  this.uploadFile(res.tempFilePaths[0])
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
						this.imageOne = JSON.parse(res.data).data.url
					}
				})
			},
			goReturn(url){
				if(this.is_mp){
					url=url+'&is_mp=1'
				}
				this.navTo(url)
			},
			/** 单行积分：换购用 order_item_points_fee；日常购物用单价积分×数量 */
			linePoints(item) {
				if (!item) return 0
				var fee = Number(item.order_item_points_fee || 0)
				if (fee > 0) return fee
				var unit = Number(item.item_unit_points || 0)
				var qty = Number(item.order_item_quantity || 1)
				if (unit > 0) return unit * (qty > 0 ? qty : 1)
				return 0
			},
			formatPoints(n) {
				var v = Number(n || 0)
				if (!isFinite(v) || v <= 0) return '0'
				// 整数不显示小数；有小数最多 2 位
				if (Math.abs(v - Math.round(v)) < 1e-9) return String(Math.round(v))
				return v.toFixed(2)
			},
			syncOrderPoints() {
				var total = 0
				var exchange = 0
				var items = (this.list && this.list.items) ? this.list.items : []
				for (var i = 0; i < items.length; i++) {
					var fee = Number(items[i].order_item_points_fee || 0)
					if (fee > 0) exchange += fee
					total += this.linePoints(items[i])
				}
				this.exchange_points_fee = exchange > 0 ? exchange : 0
				this.order_item_points_fee = this.exchange_points_fee
				this.orderPointsTotal = total > 0 ? total : 0
			},
			goGood(id){
				if(this.is_mp&&!this.is_shop){
					if(this.list.micro_store_id>0){
						uni.setStorageSync('micro_store_id',this.list.micro_store_id.toString())
					}
					this.jump('/goods/detail?is_mp=1&item_id='+id)
				}else{
					this.jump('/goods/detail?&item_id='+id)
				}
			},
			make() {
				this.$post('index.php?ctl=Distribution_User&met=invite_s&typ=json',{
					url:this.chain_code
				}).then(res => {
					this.qrcodeSrc=res.data.invite_info.qrcode
				})
			},
			clickLeft() {
				if (this.type == "back") {
					this.goback()
				} else {
					if(this.is_mp){
						this.jump('/shop/userOrder')
					}else{
						if(this.list.is_virtual){
							this.jump('/order/virtualList')
						}else{
							this.jump('/order/orderList')
						}
					}
				}
			},
			openPay(money) {
				this.payMoney = money
				this.$refs.payPopup.open()
			},
			deleteOrder() {
				this.status = 1
				this.title = "确定要删除订单吗?"
				this.$refs.confirmPopup.show()
			},
			cancelOrder() {
				this.status = 2
				this.title = "确定要取消订单吗?"
				this.$refs.confirmPopup.show()
			},
			confirmOrder(order_id) {
				this.status = 3
				this.title = "确认收货吗?"
				this.$refs.confirmPopup.show()
			},
			confirmClick() {
				this.$refs.confirmPopup.hidden()
				if (this.status == 1) {
					this.$post('index.php?ctl=User_Order&met=remove&typ=json', {
						order_id: this.order_id
					}).then(res => {
						if (res.status == 200) {
							this.getList()
							if(this.is_mp){
								this.jump('/shop/userOrder')
							}else{
								if(this.list.is_virtual){
									this.jump('/order/virtualList')
								}else{
									this.jump('/order/orderList')
								}
							}
						} else {
							this.toast(res.msg)
						}
					})
				} else if (this.status == 2) {
					this.$post('index.php?ctl=User_Order&met=cancel&typ=json', {
						order_id: this.order_id
					}).then(res => {
						if (res.status == 200) {
							this.getList()
							if(this.is_mp){
								this.jump('/shop/userOrder')
							}else{
								if(this.list.is_virtual){
									this.jump('/order/virtualList')
								}else{
									this.jump('/order/orderList')
								}
							}
						} else {
							this.toast(res.msg)
						}
					})
				} else {
					this.$post('index.php?ctl=User_Order&met=receive&typ=json', {
						order_id: this.order_id
					}).then(res => {
						if (res.status == 200) {
							this.getList()
							if(this.is_mp){
								this.jump('/shop/userOrder?id=4')
							}else{
								this.jump('/order/orderList?id=4')
							}
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
		
			submitPayVoucher() {
				
				if(this.imageOne == "")
				{
					this.toast("请上传付款凭证");
					return;
				}
				let image_row = []
				image_row.push(this.imageOne);
				
				this.$post('index.php?ctl=User_Order&met=uploadPaymentVoucherImg&typ=json', {
					order_id: this.order_id,
					payment_voucher_url:JSON.stringify(image_row)
				}).then(res => {
					if (res.status == 200) {
						this.toast('操作成功')
						
						this.getList()
						
					} else {
						this.toast(res.msg)
					}
				})
			},
			
			
			
			getList() {
				this.$post('index.php?ctl=User_Order&met=detail&typ=json', {
						order_id: this.order_id
					}).then(res => {
						if(res.status==200){
							this.show=true
							this.list = res.data
							if(this.list.order_invoice_title.indexOf('不需要')==-1&this.list.order_invoice_title!==''){
								if(this.list.order_invoice_title.indexOf('&')>-1){
									var tmp=this.list.order_invoice_title.split('&')
									if(tmp[1]==''){
										this.list.invoice=1
										this.list.invoice_person=tmp[0]
									}else{
										this.list.invoice=2
										this.list.invoice_person=tmp[0]
										this.list.invoice_number=tmp[1]
									}
								}else{
									this.list.invoice=1
									this.list.invoice_person=this.list.order_invoice_title
								}
							}else{
								this.list.invoice=0
							}
							if(this.list.is_pre==1){
								var now=new Date().getTime()
								var pre_starttime=new Date(res.data.items[0].activity_item.activity_rule.pre_starttime).getTime()
								var balance_starttime=new Date(res.data.items[0].activity_item.activity_rule.balance_starttime).getTime()
								var balance_endtime=new Date(res.data.items[0].activity_item.activity_rule.balance_endtime).getTime()
								if(now>=pre_starttime&&now<balance_starttime){
									this.presaleStatus=1
									setInterval(()=>{
										var limit=this.computeTime(now,balance_starttime,2)
										var day = limit.d
										var hour =limit.h2
										var minute = limit.m2
										if (day > 0 ) {
											this.rest = day + '天' + hour + '小时' + minute + '分钟'
										} else if (hour >0) {
											this.rest = hour + '小时' + minute + '分钟'
										} else {
											this.rest = minute + '分钟'
										}
										this.restShow=true
									},1000)
								}else if(now>=balance_starttime&&now<balance_endtime){
									this.presaleStatus=2
								}else{
									this.presaleStatus=3
								}
							}
							
							this.imageOne = this.list.payment_voucher_url
							this.delivery = res.data.delivery
							this.phone = this.delivery.da_mobile
							this.order_item_amount = this.list.order_item_amount.toFixed(2)
							this.order_payment_amount = this.list.order_payment_amount.toFixed(2)
							if(this.list.order_state_id!==2020&this.list.order_state_id!==2030){
								if(this.list.order_state_id==2040&this.list.is_virtual){
									this.bottomShow=false
								}else{
									this.bottomShow=true
								}
							}
							if (this.list.delivery_type_id == 5) {
								var tmp=(this.list.chain_code).toString().trim()
								for(var i=tmp.length;i<=5;i++){
									tmp='0'+tmp
								}
								this.chain_code = tmp
								this.make()
							}
							if (this.list.is_virtual) {
								if(this.list.order_state_id==2020||this.list.order_state_id==2030||this.list.order_state_id==2040){
									var tmp=(this.list.chain_code).toString().trim()
									for(var i=tmp.length;i<=5;i++){
										tmp='0'+tmp
									}
									this.chain_code = tmp
									this.make()
								}
							}
							if ((res.data.order_state_id == 2010 || res.data.order_state_id == 2040)&this.list.is_pre!=1) {
								setInterval(() => {
									if (res.data.order_state_id == 2010) {
										if(typeof(this.delivery.da_time)=='string'){
											var da_time=this.delivery.da_time.replace(/-/g,'/');
										}
										var waitConfirm = new Date(da_time).getTime() + 1000 * 30 * 60
									} else {
										if(typeof(this.list.logistics[0].logistics_time)=='string'){
											var logistics_time=this.list.logistics[0].logistics_time.replace(/-/g,'/');
										}
										var waitConfirm = (new Date(logistics_time).getTime()) + 1000 * 24 * 60 * 60 * 15
									}
									var rest = waitConfirm - this.newDate()
									if (rest > 0) {
										this.restShow = true
									} else {
										this.restShow = false
									}
									var limit=this.computeTime(new Date().getTime(),waitConfirm,2)
									var day = limit.d
									var hour =limit.h2
									var minute = limit.m2
									if (day > 0 ) {
										this.rest = day + '天' + hour + '小时' + minute + '分钟'
									} else if (hour >0) {
										this.rest = hour + '小时' + minute + '分钟'
									} else {
										this.rest = minute + '分钟'
									}
								}, 1000)
							}
							this.syncOrderPoints()
							if (this.list.order_state_id == 2040 || this.list.order_state_id == 2060) {
								this.getTransport()
							}
							if(this.list.logistics.length>0){
								this.logistics=this.list.logistics[0]
								this.logistics.show=true
							}
						}else{
							this.toast(res.msg)
							setTimeout(()=>{
								this.reLaunch('/index/index')
							},1000)
						}
					})
			},
			getList2() {
				this.$post('index.php?ctl=User_Order&met=detail2&typ=json', {
						id: this.id
					}).then(res => {
						if(res.status==200){
							this.order_id = res.data.order_id
							this.show=true
							this.list = res.data
							if(this.list.order_invoice_title.indexOf('不需要')==-1&this.list.order_invoice_title!==''){
								if(this.list.order_invoice_title.indexOf('&')>-1){
									var tmp=this.list.order_invoice_title.split('&')
									if(tmp[1]==''){
										this.list.invoice=1
										this.list.invoice_person=tmp[0]
									}else{
										this.list.invoice=2
										this.list.invoice_person=tmp[0]
										this.list.invoice_number=tmp[1]
									}
								}else{
									this.list.invoice=1
									this.list.invoice_person=this.list.order_invoice_title
								}
							}else{
								this.list.invoice=0
							}
							if(this.list.is_pre==1){
								var now=new Date().getTime()
								var pre_starttime=new Date(res.data.items[0].activity_item.activity_rule.pre_starttime).getTime()
								var balance_starttime=new Date(res.data.items[0].activity_item.activity_rule.balance_starttime).getTime()
								var balance_endtime=new Date(res.data.items[0].activity_item.activity_rule.balance_endtime).getTime()
								if(now>=pre_starttime&&now<balance_starttime){
									this.presaleStatus=1
									setInterval(()=>{
										var limit=this.computeTime(now,balance_starttime,2)
										var day = limit.d
										var hour =limit.h2
										var minute = limit.m2
										if (day > 0 ) {
											this.rest = day + '天' + hour + '小时' + minute + '分钟'
										} else if (hour >0) {
											this.rest = hour + '小时' + minute + '分钟'
										} else {
											this.rest = minute + '分钟'
										}
										this.restShow=true
									},1000)
								}else if(now>=balance_starttime&&now<balance_endtime){
									this.presaleStatus=2
								}else{
									this.presaleStatus=3
								}
							}
							
							this.imageOne = this.list.payment_voucher_url
							this.delivery = res.data.delivery
							this.phone = this.delivery.da_mobile
							this.order_item_amount = this.list.order_item_amount.toFixed(2)
							this.order_payment_amount = this.list.order_payment_amount.toFixed(2)
							if(this.list.order_state_id!==2020&this.list.order_state_id!==2030){
								if(this.list.order_state_id==2040&this.list.is_virtual){
									this.bottomShow=false
								}else{
									this.bottomShow=true
								}
							}
							if (this.list.delivery_type_id == 5) {
								var tmp=(this.list.chain_code).toString().trim()
								for(var i=tmp.length;i<=5;i++){
									tmp='0'+tmp
								}
								this.chain_code = tmp
								this.make()
							}
							if (this.list.is_virtual) {
								if(this.list.order_state_id==2020||this.list.order_state_id==2030||this.list.order_state_id==2040){
									var tmp=(this.list.chain_code).toString().trim()
									for(var i=tmp.length;i<=5;i++){
										tmp='0'+tmp
									}
									this.chain_code = tmp
									this.make()
								}
							}
							if ((res.data.order_state_id == 2010 || res.data.order_state_id == 2040)&this.list.is_pre!=1) {
								setInterval(() => {
									if (res.data.order_state_id == 2010) {
										if(typeof(this.delivery.da_time)=='string'){
											var da_time=this.delivery.da_time.replace(/-/g,'/');
										}
										var waitConfirm = new Date(da_time).getTime() + 1000 * 30 * 60
									} else {
										if(typeof(this.list.logistics[0].logistics_time)=='string'){
											var logistics_time=this.list.logistics[0].logistics_time.replace(/-/g,'/');
										}
										var waitConfirm = (new Date(logistics_time).getTime()) + 1000 * 24 * 60 * 60 * 15
									}
									var rest = waitConfirm - this.newDate()
									if (rest > 0) {
										this.restShow = true
									} else {
										this.restShow = false
									}
									var limit=this.computeTime(new Date().getTime(),waitConfirm,2)
									var day = limit.d
									var hour =limit.h2
									var minute = limit.m2
									if (day > 0 ) {
										this.rest = day + '天' + hour + '小时' + minute + '分钟'
									} else if (hour >0) {
										this.rest = hour + '小时' + minute + '分钟'
									} else {
										this.rest = minute + '分钟'
									}
								}, 1000)
							}
							this.syncOrderPoints()
							if (this.list.order_state_id == 2040 || this.list.order_state_id == 2060) {
								this.getTransport()
							}
							if(this.list.logistics.length>0){
								this.logistics=this.list.logistics[0]
								this.logistics.show=true
							}
						}else{
							this.toast(res.msg)
							setTimeout(()=>{
								this.reLaunch('/index/index')
							},1000)
						}
					})
			},
			
			getTransport() {
				this.$post('shop/api/delivery.php?typ=json', {
					order_id: this.order_id
				}).then(res => {
					if (res.data.deliver_info) {
						this.transport = res.data.deliver_info.reverse()[0].context
					}
				})
			},
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				this.type = e.type
				if(e.is_mp){
					this.is_mp=true
				}
				if(e.is_shop){
					this.is_shop=true
				}
				if(e.order_id){
					this.order_id = e.order_id
					this.getList()
				}
				if(e.id){
					this.id = e.id
					this.getList2()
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
		padding: 0 0 50upx;
		.topBox {
			position: fixed;
			z-index: -1;
			/* #ifndef MP-WEIXIN */
			top: 80upx;
			margin-top: var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			width: 100%;
			background: linear-gradient($mainColor 0%, $lightColor 100%);
			color: #FFFFFF;
			height: 220upx;
			text-align: center;

			.title {
				font-size: 38upx;
				font-weight: bold;
				padding: 34upx 0 28upx;
				box-sizing: border-box;
				display: flex;
				align-items: center;
				justify-content: center;

				image {
					width: 44upx;
					height: 44upx;
					margin: 0 16upx 0 0;
				}
			}

			.subTitle {
				font-size: 28upx;

				text {
					font-size: 20upx;
				}

				text:last-child {
					margin: 0 15upx 0 0;
				}
			}
		}

		.codeBox {
			background-color: #fff;
			margin: 180upx 0 -240upx 0;
			border-radius: 20upx;
			.address {
				margin: 0 20upx;
				padding: 32upx 0 40upx;
				border-bottom: 1upx dashed #d8d8d8;
				view:first-child {
					display: flex;
					align-items: center;
					font-size: 26upx;
					image {
						width: 22upx;
						height: 26upx;
					}
				}

				view:last-child {
					margin: 12upx 0 0 0;
					font-size: 24upx;
					color: #999999;
				}
			}
			.code {
				padding: 0 0 50upx;
				text-align: center;
				font-size: 28upx;
				.qrcode {
					width: 253upx;
					height: 253upx;
					margin: 40upx 0 20upx;
				}
				view{
					display: flex;
					align-items: center;
					justify-content: center;
					.copy{
						height: 30upx;
						width: 30upx;
					}
				}
			}
		}

		.mainBox {
			background-color: #F8F8F8;
			border-radius: 20upx 20upx 0 0;
			margin: 180upx 0 120upx 0;

			.transport {
				background-color: #fff;
				border-radius: 20upx;
				padding: 0;
				display: flex;
				padding: 32upx 0 32upx 24upx;
				margin: 0 0 20upx 0;

				image {
					width: 32upx;
					height: 26upx;
					margin: 8upx 12upx 0 0;
				}

				view {
					width: 600upx;
					font-size: 24upx;
					overflow: hidden;
					display: -webkit-box;
					-webkit-line-clamp: 2;
					-webkit-box-orient: vertical;
				}

				.uni-icons {
					margin: auto 0 auto 20upx;
				}
			}

			.address {
				background-color: #fff;
				border-radius: 20upx;
				position: relative;
				padding: 32upx 32upx 42upx 30upx;

				view:first-child {
					display: flex;
					align-items: center;
					font-size: 26upx;

					text {
						margin: 0 28upx 0 12upx;
					}

					image {
						width: 22upx;
						height: 26upx;
					}
				}

				view:last-child {
					margin: 12upx 0 0 0;
					font-size: 24upx;
					color: #999999;
				}
			}

			.content {
				background-color: #fff;
				margin: 20upx 0 24upx 0;
				border-radius: 18upx;
				padding: 34upx 30upx 38upx 30upx;
				box-sizing: border-box;

				.store {
					margin: 0 0 20upx 0;
					font-size: 32upx;
					display: flex;
					align-items: center;
					font-weight: bold;

					image {
						width: 32upx;
						height: 28upx;
						margin: 0 16upx 0 2upx;
					}

					.uni-icons {
						margin: 10upx 0 0 10upx;
					}
				}

				.goodBox {
					.info {
						display: flex;

						image {
							border-radius: 10upx;
							width: 174upx;
							height: 174upx;
							margin: 0 14upx 0 0;
						}

						.right {
							flex:1;
							display: flex;
							flex-direction: column;
							justify-content: space-between;
							.name {
								font-size: 28upx;
								overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 2;
								-webkit-box-orient: vertical;
							}

							.spec {
								margin: 12upx 0 12upx 0;
								color: #999999;
								font-size: 26upx;
								display: flex;
								justify-content: space-between;
							}

							.price {
								text-align: right;
								font-size: 28upx;
								text {
									font-size: 20upx;
									color: $redColor;
								}
							}
							.points-price {
								margin-top: 6upx;
								color: $redColor;
								font-size: 26upx;
							}
						}
					}

					.button {
						display: flex;
						flex-direction: row-reverse;
						margin: 25upx 0;

						view {
							border: 1upx solid #999999;
							height: 58upx;
							width: 140upx;
							line-height: 58upx;
							color: #999999;
							text-align: center;
							font-size: 26upx;
							border-radius: 43upx;
						}
					}
					.button2{
						display: none;
					}
				}

				.orderPrice {
					margin: 20upx 0 0 0;
					.points-total {
						color: $redColor;
					}
					view {
						display: flex;
						justify-content: space-between;
						font-size: 26upx;
						line-height: 50upx;
						.left {
							color: #999999;
						}
						.center{
							font-size: 32upx;
						}
					}
					.last{
						color: $redColor;
					}
				}
			}
			.presaleBox{
				background-color: #fff;
				font-size: 26upx;
				padding: 30upx 30upx 30upx;
				border-radius: 20upx;
				margin: 0 0 20upx;
				view{
					display: flex;
					align-items: center;
					justify-content: space-between;
					line-height: 38upx;
					text{
						color: #333;
					}
				}
				view.red{
					margin-bottom: 10upx;
				}
				.red{
					color: $redColor;
				}
			}
		.kefu {
			margin: 20upx 0 20upx;
			background-color: #fff;
			border-radius: 6upx;
			padding: 0 20upx;
			box-sizing: border-box;
			height:88upx;
			display:flex;
			justify-content: space-between;
			flex-direction: row;
			align-items: center;
			.left{
				display:flex;
				justify-content: flex-start;
				flex-direction: row;
				align-items: center;
				
				image{
					width:34upx;
					height:30upx;
				}
				
				.title {
					height: 90upx;
					padding: 0 14upx;
					font-size: 26upx;
					display: flex;
					align-items: center;
					justify-content: space-between;
					text:last-child {
						color: #999999;
						font-weight: normal;
						font-size: 24upx;
					}
				}
			}
		
		}
		
			.orderId {
				background-color: #fff;
				font-size: 26upx;
				padding: 20upx 30upx 20upx;
				border-radius: 20upx;
				.cont {
					height: 54upx;
					display: flex;
					align-items: center;
					justify-content: space-between;
					text{
						color: #999999;
					}
					view{
						display: flex;
						align-items: center;
						image{
							height: 35upx;
							width: 35upx;
						}
					}
				}
			}
			
			.paymentInfo {
				margin: 11px 0 13px 0;
				background-color: #fff;
				font-size: 26upx;
				padding: 20upx 30upx 20upx;
				border-radius: 20upx;
				.cont {
					//height: 54upx;
					display: flex;
					align-items: flex-start;
					padding:10upx 0;
					justify-content: flex-start;
					text{
						color: #999999;
						width:170upx;
						
					}
					view{
						display: flex;
						align-items: center;
						text-align: left;
						padding-left:10upx;
						image{
							height: 35upx;
							width: 35upx;
						}
					}
				}
			}
			
			.photoBox {
				margin: 22upx 0 0 0;
				padding: 0 20upx;
				background-color: #FFFFFF;
			
				.title {
					font-size: 28upx;
					padding: 30upx 0;
				}
			
				.upload {
					display: flex;
					justify-content: space-between;
					.img {
						width: 344upx;
						height: 218upx;
						border: 2upx dashed #D8D8D8;
						text-align: center;
						box-sizing: border-box;
						image {
							margin: 60upx 0 0 0;
							width: 56upx;
							height: 50upx;
						}
						text {
							display: block;
							font-size: 22upx;
						}
					}
					.img-cache{
						border: none;
						width: 344upx;
						height: 218upx;
						display: block;
					}
				}
			}
			.bottom {
				padding: 0 20upx;
				display: flex;
				align-items: center;
				height: 78upx;
				font-size: 24upx;
				color: #999999;
				background-color: #fff;
				image {
					margin: 0 12upx 0 0;
					width: 24upx;
					height: 24upx;
				}
			}
			
		}

		.bottomContainer {
			height: 100upx;
			display: flex;
			flex-direction: row-reverse;
			background-color: #fff;
			align-items: center;
			position: fixed;
			bottom: 0;
			width: 100%;
			z-index: 50;
			view {
				margin: 0 20upx 0 0;
				border-radius: 43upx;
				height: 60upx;
				font-size: 26upx;
				text-align: center;
				line-height: 60upx;
				padding: 0 30upx;
			}
			.red {
				border: 1upx solid $mainColor;
				color: $mainColor;
			}
			.gray {
				border: 1upx solid #999999;
				color: #999999;
			}
		}
	}
</style>
