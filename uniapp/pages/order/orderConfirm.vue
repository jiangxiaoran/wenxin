<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="确认订单" :backgroundColor="$mainColor" color="#fff" :default="false" @clickLeft="clickLeft()"/>
		<!-- #endif -->
		<view class="main" v-if="bottomShow">
			<view class="topBox">
				<view class="address" @click="toChooseAddress()" v-if="address!=''">
					<uni-icons type="forward" size="24" color="#fff" />
					<view class="person">{{address.ud_name}}<text>{{address.ud_mobile}}</text></view>
					<view><image src="/static/icon/location4.png" />{{address.ud_province}}{{address.ud_city}}{{address.ud_county}}{{address.ud_address}}</view>
				</view>
				<view class="address" v-if="address==''" @click="toAddAddress()">
					<uni-icons type="forward" size="24" color="#fff" />
					<view><image src="/static/icon/location4.png"/>暂无收货地址,立即添加</view>
				</view>
			</view>
			<view :class="address==''?'infoBox infoBox2':'infoBox'">
				<view class="storeBox" v-for="(item,index) in orderList" :key="index">
					<view class="header" v-if="!is_mp">
						<image :src="toImgSize(item.store_logo)" mode="aspectFill"/>
						<view>{{item.store_name}}</view>
					</view>
					<view class="goodBox" v-for="(item2,index2) in item.items" :key="index2">
						<view class="good">
							<image v-if="item2.goods_source_id == 0" :src="toImgSize(item2.product_image,200)" mode="aspectFill" />
							<image v-else :src="item2.product_image" mode="aspectFill" />
							<view class="right">
								<view class="name">{{item2.product_name}}</view>
								<view class="spec">
									<view v-if="item2.item_spec_name!=='null'">{{item2.item_spec_name}}</view>
									<view>
										<text>¥{{Number(item2.item_sale_price).toFixed(2)}}</text>
										<text>+{{Number(item2.item_unit_points).toFixed(2)}}积分</text>
										<text v-if="(item2.fixfreightfee>0&chain_id==0)||(item2.fixfreightfee>0&chain_id>0&delivery_type_id!==5)">运费¥{{item2.fixfreightfee*item2.num}}</text>
									</view>
								</view>
								<view class="tag" v-if="item2.pulse_reduction.length==0">
									<view class="first" :class="{padding:item2.product_tags}">{{item2.product_tags?item2.product_tags[0]:''}}</view>
									<view class="second">x {{item2.num}}</view>
								</view>
								<view class="tag" v-if="item2.pulse_reduction.length>0">
									<view class="first" :class="{padding:item2.product_tags}" v-if="item2.pulse_reduction[0].reduceMoney==0">{{item2.product_tags?item2.product_tags[0]:''}}</view>
									<view class="reduce" v-if="item2.pulse_reduction[0].reduceMoney>0">满减</view>
									<view class="second">x {{item2.num}}<text v-if="item2.pulse_reduction[0].reduceMoney>0">-¥{{item2.pulse_reduction[0].reduceMoney}}</text></view>
								</view>
							</view>
						</view>
						<view class="good gift" v-if='item2.pulse_gift_cart.length>0'>
							<image :src="toImgSize(item2.pulse_gift_cart[0].product_image,200)" mode="aspectFill" />
							<view class="right">
								<view class="name">{{item2.pulse_gift_cart[0].product_name}}</view>
								<view class="spec">
									<view></view>
									<view><text>¥</text>0</view>
								</view>
								<view class="tag">
									<view class="first">赠品</view>
									<view class="second">x1</view>
								</view>
							</view>
						</view>
						<view class="good gift" v-if='item2.pulse_bargains_cart.length>0' v-for="(item3,index3) in item2.pulse_bargains_cart" :key="index3">
							<image :src="toImgSize(item3.product_image,200)" mode="aspectFill" />
							<view class="right">
								<view class="name">{{item3.item_name}}</view>
								<view class="spec">
									<view></view>
									<view><text>¥</text>{{item3.item_sale_price}}</view>
								</view>
								<view class="tag">
									<view class="first">加价购</view>
									<view class="second">x{{item3.cart_quantity}}</view>
								</view>
							</view>
						</view>
					</view>
					<view class="presaleBox" v-if="presale">
						<view class="line">
							<view><text></text>定金</view>
							<view>¥{{presaleInfo.activity_deposit_price}}</view>
						</view>
						<view class="line">
							<view><text></text>尾款<text>{{presaleInfo.activity_rule.balance_starttime}}开始支付尾款</text></view>
							<view>¥{{presaleInfo.activity_balance_price}}</view>
						</view>
					</view>
					<view class="invoice" @click="openCoupon(item.new_voucher_items,index)">
						<view>优惠券</view>
						<view v-if="item.coupon==0">不使用优惠券
							<uni-icons type="forward" size="18" color="#999" />
						</view>
						<view v-if="item.coupon>0" class="red">-<text>¥</text>{{item.price}}
							<uni-icons type="forward" size="18" color="#999" />
						</view>
					</view>
					<view class="remark">
						<view>订单备注</view>
						<input type="text" placeholder="选填，请先与商家协商一致" v-model="item.comment">
					</view>
					<view class="remark" v-if="(item.freight>0&chain_id==0)||(item.freight>0&chain_id>0&delivery_type_id!==5)">
						<view>运费</view>
						<text class="freight">¥{{item.freight}}</text>
					</view>
					<view class="remark" v-if="item.orderUserDiscount>0">
						<view>会员折扣</view>
						<text>-¥{{item.orderUserDiscount.toFixed(2)}}</text>
					</view>
					<view class="remark" v-if="item.orderUserDiscount>0">
						<view>小计</view>
						<text v-if="chain_id==0||(chain_id>0&delivery_type_id!==5)">¥{{Number(item.store_order_money_select_items)+Number(item.freight)}}</text>
						<text v-if="chain_id>0&delivery_type_id==5">¥{{item.store_order_money_select_items}}</text>
					</view>
				</view>
			</view>
			
			<!-- <view class="shopBox">
				<view>支付方式</view>
				<view class="right">
					<view @click="changePaymentType(1302)">
						<image src="/static/icon/select_before.png" v-if="payment_type_id!==1302"/>
						<image src="/static/icon/select_after.png" v-if="payment_type_id==1302"/>在线支付
					</view>
					<view @click="changePaymentType(1305)">
						<image src="/static/icon/select_before.png" v-if="payment_type_id!==1305"/>
						<image src="/static/icon/select_after.png" v-if="payment_type_id==1305"/>线下付款
					</view>
				</view>
			</view> -->
			
			
			<view class="shopBox" v-if="chain_id>0">
				<view>配送方式</view>
				<view class="right">
					<view @click="changeMethod(5)">
						<image src="/static/icon/select_before.png" v-if="delivery_type_id!==5"/>
						<image src="/static/icon/select_after.png" v-if="delivery_type_id==5"/>门店自提
					</view>
					<view @click="changeMethod(10)">
						<image src="/static/icon/select_before.png" v-if="delivery_type_id!==10"/>
						<image src="/static/icon/select_after.png" v-if="delivery_type_id==10"/>快递到家
					</view>
				</view>
			</view>

			<view class="pointBox">
				<view class="item first" @click="openInvoice()">
					<view>发票</view>
					<view v-if="user_invoice_id==''">不需要发票<uni-icons type="forward" size="18" color="#999" /></view>
					<view v-if="user_invoice_id!==''" class="active">{{invoice_title}}<uni-icons type="forward" size="18" color="#999"/></view>
				</view>
				<view class="last" @click="openInvoice()" v-if="user_invoice_id!==''"><view>{{invoice_content}}</view></view>
			</view>

			<view class="pointBox">
				<view class="item">
					<view>商品金额</view>
					<view class="active"><text>¥</text>{{totalMoney}}</view>
				</view>
				<view class="item" v-if="pointsAmount>0">
					<view>积分</view>
					<view class="active"><text>¥</text>{{pointsAmount}}</view>
				</view>
				<view class="item">
					<view>运费</view>
					<view class="active"><text>¥</text>{{fee==0?0:Number(fee).toFixed(2)}}</view>
				</view>
				<view class="item" v-if="cutMoney>0">
					<view>优惠券抵扣</view>
					<view class="red"><text>-¥</text>{{cutMoney}}</view>
				</view>
				<view class="item agree" v-if="presale">
					<view>我已同意定金不退<text @click="jump('/index/document?type=2')">《定金协议》</text></view>
					<switch checked @change="setting" :color="mainColor" :checked="agree?true:false"/>
				</view>
				
				<view class="item" v-if="pointsAmount>0">
					<view>积分账户余额</view>
					<view class="active"><text>¥</text>{{userPoints}}</view>
				</view>
				
			</view>
			<view class="bottomContainer">
				<view class="left">共{{number}}件，合计<text class="bizhong">¥</text><text class="bizVal">{{payMoney}}</text><text class="san" v-if="pointsAmount>0"> + {{pointsAmount}} 积分</text></view>
				<view class="right active" @click="openPay()" v-if="address!==''&can_delivery&!product_verify">去支付</view>
				<view class="right" @click="toast('请选择收货地址!')" v-if="address==''&!product_verify">去支付</view>
				<view class="right" @click="toast('当前地址不可配送，请重新选择地址',4000)" v-if="address!==''&!can_delivery&!product_verify">暂时缺货</view>
				<view class="right" @click="toast('商品待审核，无法购买!',4000)" v-if="product_verify">暂时缺货</view>
			</view>
		</view>
		<xzw-payPopup ref="payPopup" :payMoney="payMoney" :order_id="order_id" :bag="bag" :failJump="true" :order_type="is_mp?4:1"/>

		<!-- 发票弹窗 -->
		<uni-popup ref="invoicePopup" type="right">
			<view class="invoicePopup">
				<view class="main" v-if="!addInvoice">
					<view class="headerBox">
						<!-- #ifndef MP-WEIXIN -->
						<uni-icons type="back" size="24" @click="$refs.invoicePopup.close()" />
						<view>确认订单</view>
						<!-- #endif -->
						<!-- #ifdef MP-WEIXIN -->
						<text @click="$refs.invoicePopup.close()">关闭</text>
						<!-- #endif -->
					</view>
					<view class="noUse" @click="user_invoice_id=''">
						<image src="/static/icon/select_before.png" v-if="user_invoice_id!==''"/>
						<image src="/static/icon/select_after.png" v-if="user_invoice_id==''" />不需要发票</view>
					<view class="middle">发票信息</view>
					<view class="list">
						<view class="title" @click="addInvoice=true"><text>＋</text>添加抬头</view>
						<scroll-view scroll-y class="scrollBox" v-if="InvoiceList.length>0">
							<uni-swipe-action>	
								<uni-swipe-action-item :options="options" class="subBox" v-for="(item,index) in InvoiceList" :key="index" @click="deleteInvoice(item.user_invoice_id)">
									<view class="sub">
										<view class="info">
											<view>{{item.invoice_title}}</view>
											<view v-if="item.invoice_type=='person'"><text>个人发票</text>{{item.invoice_content}}</view>
											<view v-if="item.invoice_type=='company'"><text>税号:</text>{{item.invoice_content}}</view>
											<view v-if="item.invoice_beizhu!=''&item.invoice_beizhu"><text>备注:</text>{{item.invoice_beizhu}}</view>
										</view>
										<view class="use" @click="chooseInvoice(item.user_invoice_id,item.invoice_title,item.invoice_content,item.invoice_beizhu)">使用</view>
									</view>
								</uni-swipe-action-item>
							</uni-swipe-action>
						</scroll-view>
					</view>
					<view class="button bottomFixed" @click="$refs.invoicePopup.close()">确定</view>
				</view>
				<view class="main" v-if="addInvoice">
					<view class="headerBox" @click="addInvoice=false">
						<!-- #ifdef MP-WEIXIN -->
						<text>关闭</text>
						<!-- #endif -->
						<!-- #ifndef MP-WEIXIN -->
						<uni-icons type="back" size="24"/>
						<view>添加抬头</view>
						<!-- #endif -->
					</view>
					<view class="item">
						<view>抬头类型</view>
						<view class="right">
							<view @click="changeInvoiceType('company')"><image src="/static/icon/select_before.png" v-if="invoice_type=='person'"/><image src="/static/icon/select_after.png" v-if="invoice_type=='company'"/>单位</view>
							<view @click="changeInvoiceType('person')"><image src="/static/icon/select_before.png" v-if="invoice_type=='company'"/><image src="/static/icon/select_after.png" v-if="invoice_type=='person'"/>个人/非企业单位</view>
						</view>
					</view>
					<view class="item" :class="invoice_type=='company'?'center':'center2'"><view>抬头名称</view><input v-model="invoice_title" type="text" :placeholder="invoice_type=='company'?'请输入公司抬头名称':'建议填写个人姓名'" maxlength="15"></view>
					<view class="item" v-if="invoice_type=='company'"><view>公司税号</view><input v-model="invoice_content" type="text" placeholder="请输入公司税号" maxlength="20"></view>
					<view class="item beizhu"><view>备注</view><input v-model="invoice_beizhu" type="text" placeholder="请输入备注" maxlength="50"></view>
					<view class="button2 bottomFixed">
						<view @click="saveInvoice(1)">保存</view>
						<view @click="saveInvoice(2)">保存并使用</view>
					</view>
				</view>
			</view>
		</uni-popup>
		<!-- 优惠券 -->
		<uni-popup ref="couponPopup" type="right" v-if="show">
			<view class="couponPopup">
				<!-- #ifndef MP-WEIXIN -->
				<view class="headerBox">
					<uni-icons type="back" size="24" @click="$refs.couponPopup.close()"/>
					<view>确认订单</view>
				</view>
				<!-- #endif -->
				<view class="tipBox">
					<image src="/static/icon/message5.png" />
					<view>注意：使用优惠券生成订单后, 不返还优惠券</view>
				</view>
				<!-- #ifdef MP-WEIXIN -->
				<view class="headerBox">
					<text @click="$refs.couponPopup.close()">关闭</text>
				</view>
				<!-- #endif -->
				<scroll-view scroll-y class="scrollBox" v-if="store_index!==-1">
					<view class="list">
						<view class="content" @click="cancel()">
							<image src="/static/icon/select_before.png" v-if="orderList[store_index].coupon>0"/>
							<image src="/static/icon/select_after.png"  v-if="orderList[store_index].coupon==0"/>
							<view class="info">不使用优惠券</view>
						</view>
						<view class="content" v-for="(item,index) in couponList" :key="index" @click="chooseCoupon(item.id,item.redenvelopes_subtotal,item.redenvelopes_price)">
							<image src="/static/icon/select_before.png" v-if="orderList[store_index].coupon!==item.user_redenvelopes_id"/>
							<image src="/static/icon/select_after.png" v-if="orderList[store_index].coupon==item.user_redenvelopes_id"/>
							<view class="info">
								<view class="title">{{item.store_id==10001?'平台':'店铺'}}优惠券：满{{item.redenvelopes_subtotal}}元<text>减{{item.redenvelopes_price}}元</text></view>
								<view class="time">有效期至：{{item.redenvelopes_end_date}}</view>
							</view>
						</view>
					</view>
				</scroll-view>
				<view class="button" @click="$refs.couponPopup.close()">确定</view>
			</view>
		</uni-popup>
	
	</view>
</template>

<script>
	export default {
		data() {
			return {
				is_mp:false,
				agree:true,
				mainColor:'',
				presale:false,
				presaleInfo:{},
				chain_id:0,
				show:false,
				param:[],
				address:'',
				orderList: [],
				totalMoney: 0,//订单总额
				pointsAmount:0,
				userPoints:0,
				payMoney: 0,
				fee: 0, //运费
				fee2:0,//运费
				cutMoney:0,//折扣价
				ifcart: '',
				cart_id: '',
				order_id: '',
				number: 0, //总计个数
				activity_id: 0,
				gb_id: '',
				buytype: '',
				ud_id: '',
				items: [],
				InvoiceList: [],
				type: 1, //1不需要发票2需要
				invoice_type: "person", //person个人company单位
				user_invoice_id: '', //发票id
				invoice_title: '', //发票抬头名称
				invoice_content: '', //发票公司税号
				invoice_beizhu:'',
				couponList: [], //优惠券
				addInvoice: false ,//是否添加抬头
				user_redenvelopes_ids:[],
				store_index:0,
				delivery_type_id:5,//门店自提方式5，10
				delivery_type_id2:5,
				payment_type_id:1302,//支付方式。1302-在线支付；1305-在线支付
				can_delivery:false,//是否可配送
				bottomShow:false,
				product_verify:false,//是否有审核中商品
				bag:0,
				options: [{
					text: '删除',
					style: {
						backgroundColor: '#FF87A5'
					}
				}],
				code:''
			}
		},
		methods: {
			toChooseAddress(){
				var url='/address/orderAddress?type=1&cart_id='+this.cart_id+'&ifcart='+this.ifcart+'&ud_id='+this.address.ud_id+'&activity_id='+this.activity_id+'&gb_id='+this.gb_id+'&buytype='+this.buytype+'&chain_id='+this.chain_id+'&bag='+this.bag
				if(this.is_mp){
					url=url+'&is_mp=1'
				}
				this.navTo(url)
			},
			toAddAddress(){
				var url='/address/addressEdit?type=2&cart_id='+this.cart_id+'&ifcart='+this.ifcart+'&activity_id='+this.activity_id+'&gb_id='+this.gb_id+'&buytype='+this.buytype+'&chain_id='+this.chain_id+'&bag='+this.bag
				if(this.is_mp){
					url=url+'&is_mp=1'
				}
				this.navTo(url)
			},
			setting(e){
				this.agree=e.detail.value
			},
			changeMethod(e){
				this.delivery_type_id=e
				if(e==5){
					this.fee=0
					this.cutMoney=0
					this.user_redenvelopes_ids=[]
					for(var i in this.orderList){
						this.cutMoney+=this.orderList[i].price
						if(this.orderList[i].coupon>0){
							this.user_redenvelopes_ids.push(this.orderList[i].coupon)
						}
					}
					this.payMoney=(Number(this.totalMoney)-Number(this.cutMoney)).toFixed(2)
				}else{
					this.fee=this.fee2
					this.computePrice()
				}
			},
			changePaymentType(e){
				this.payment_type_id=e
				
			},
			clickLeft() {
				if(this.is_mp){
					this.jump('/shop/index?id='+uni.getStorageSync('shopId'))
				}else{
					if (this.ifcart == 0) {
						this.goback()
					} else {
						this.jump("/goods/car")
					}
				}
			},
			openCoupon(array,index){
				this.store_index=index
				this.couponList=array
				this.$refs.couponPopup.open()
			},
			// 不使用优惠券
			cancel() {
				this.orderList[this.store_index].coupon=0
				this.orderList[this.store_index].price=0
				this.orderList.splice(0,0)
				this.computePrice()
			},
			chooseCoupon(id, redenvelopes_subtotal, redenvelopes_price) {
				if(this.user_redenvelopes_ids.indexOf(id)==-1){
					this.orderList[this.store_index].coupon=id
					this.orderList[this.store_index].price=redenvelopes_price
					this.orderList.splice(0,0)
					this.computePrice()
				}else{
					this.toast('不可选择！其它店铺已使用该平台优惠券')
				}
			},
			computePrice(){
				this.cutMoney=0
				this.user_redenvelopes_ids=[]
				for(var i in this.orderList){
					this.cutMoney+=this.orderList[i].price
					if(this.orderList[i].coupon>0){
						this.user_redenvelopes_ids.push(this.orderList[i].coupon)
					}
				}
				this.payMoney=(Number(this.totalMoney) + Number(this.fee)-Number(this.cutMoney)).toFixed(2)
			},
			// 选择发票
			chooseInvoice(user_invoice_id, invoice_title, invoice_content,invoice_beizhu) {
				this.user_invoice_id = user_invoice_id
				this.invoice_title = invoice_title
				this.invoice_content = invoice_content
				this.invoice_beizhu=invoice_beizhu
				this.$refs.invoicePopup.close()
			},
			openInvoice() {
				if (this.InvoiceList.length == 0) {
					this.getInvoiceList()
				}
				this.$refs.invoicePopup.open()
			},
			changeInvoiceType(invoice_type){
				this.invoice_type=invoice_type
				this.invoice_title=''
				this.invoice_content=''
			},
			saveInvoice(e){
				 if(this.invoice_title==''){
					 this.toast('抬头名称必填')
				 }else if(this.invoice_type=='company'&this.invoice_content==''){
					this.toast('公司税号必填')
				}else{
					this.$post('index.php?ctl=User_Invoice&met=add&typ=json', {
						invoice_type: this.invoice_type,
						invoice_title: this.invoice_title,
						invoice_content: this.invoice_content,
						invoice_beizhu:this.invoice_beizhu
					}).then(res => {
						if (res.status == 200) {
							this.getInvoiceList()
							if(e==1){
								this.addInvoice=false
							}else{
								this.user_invoice_id = res.data.user_invoice_id
								this.invoice_content = res.data.invoice_content
								this.invoice_title = res.data.invoice_title
								this.$refs.invoicePopup.close()
								this.addInvoice=false
							}
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			getInvoiceList() {
				this.$post('index.php?ctl=User_Invoice&met=lists&typ=json')
					.then(res => {
						this.InvoiceList = res.data.items
					})
			},
			deleteInvoice(user_invoice_id) {
				this.$post('index.php?ctl=User_Invoice&met=remove&typ=json', {
					user_invoice_id: user_invoice_id
				}).then(res => {
					if (res.status== 200) {
						this.toast('删除成功')
						this.getInvoiceList()
					}else{
						this.toast(res.msg)
					}
				})
			},
			openPay() {
				if(!this.$state.hasLogin){
					this.toast('请登录!')
					setTimeout(()=>{
						this.jump('/index/login?type=1')
					},400)
				}else{
					
					if(this.pointsAmount >0){
						if(this.userPoints < this.pointsAmount){
							this.toast('积分不足无法下单!')
						}
					}
					
					if(this.presale&&!this.agree){
						this.toast('请同意定金协议!')
					}else if(this.order_id==''){
						this.createOrder()
					}else{
						if(this.delivery_type_id2!==this.delivery_type_id){
							this.createOrder()
						}else{
							this.$refs.payPopup.open()
						}
					}
					this.delivery_type_id2=this.delivery_type_id
				}
			},
			createOrder(){
				uni.showLoading({
				   mask:true,
				   title:'订单生成中'
				});
				if (this.invoice_title == '') {
					var order_invoice_title = "不需要发票"
				} else {
					var order_invoice_title = this.invoice_title + '&' + this.invoice_content+ '&' + this.invoice_beizhu
				}
				var data={
					ud_id: this.ud_id,
					ifcart: this.ifcart,
					cart_id: this.cart_id,
					activity_id: this.activity_id,
					'checkout_row[order_invoice_title]': order_invoice_title,
					'checkout_row[payment_type_id]': this.payment_type_id,
					'checkout_row[invoice_type_id]': 1,
					'checkout_row[order_message]': '',
					'user_redenvelopes_ids':'['+this.user_redenvelopes_ids+']'
				}
				if(this.gb_id){
					data.buytype=this.buytype,
					data.gb_id=this.gb_id
				}
				if(this.presale){
					data.pre=1
				}
				if(this.is_mp){
					data.micro_store_id=uni.getStorageSync('shopId')
				}
				if(this.chain_id>0){
					data['checkout_row[delivery_type_id]']=this.delivery_type_id
					data.if_chain=1
					data.chain_id=this.chain_id
				}
				for(var i in this.orderList){
					data['store_message'+'['+this.orderList[i].store_id+']']=this.orderList[i].comment
				}
				this.$post('index.php?ctl=User_Order&met=add&typ=json',data)
				.then(res => {
					uni.hideLoading()
					if (res.status == 200) {
						this.order_id = res.data.order_id
						if(this.payMoney>0){
							if(this.payment_type_id == 1305){
								this.reLaunch('/order/orderList')
							}else{
								this.$refs.payPopup.open()
							}
							
						}else{
							this.reLaunch('/order/orderFinish?is_mp=1&type=order&order_id=' + this.order_id)
						}
					} else {
						this.toast(res.msg)
					}
				})
			},
			getOrder() {
				var data={
					ifcart: this.ifcart,
					cart_id: this.cart_id,
				}

				if(this.gb_id){
					data.activity_id=this.activity_id,
					data.buytype=this.buytype,
					data.gb_id=this.gb_id
				}
				if(this.activity_id!=='undefined'){
					data.activity_id=this.activity_id
				}
				if(this.chain_id>0){
					data.chain_id=this.chain_id
					data.if_chain=1
				}
				if(this.is_mp){
					data.micro_store_id=uni.getStorageSync('shopId')
				}
				this.$post('index.php?ctl=Cart&met=checkout&typ=json', data)
				.then(res => {
					if(res.status==200){
						if(res.data.address_row.length>0){
							this.ud_id = res.data.address_row[0].ud_id
						}
						this.getAddress()
					}else{
						this.toast(res.msg,4000)
						setTimeout(()=>{
							this.goback()
						},4000)
					}
				})
			},
			getAddress() {
				uni.showLoading({
					mask:true,
					title:'加载中..'
				})
				var data={
					ifcart: this.ifcart,
					cart_id: this.cart_id,
					ud_id:this.ud_id
				}
				if(this.is_mp==1){
					data.is_mp=1
				}
				if(this.gb_id){
					data.activity_id=this.activity_id,
					data.buytype=this.buytype,
					data.gb_id=this.gb_id
				}
				if(this.activity_id!=='undefined'){
					data.activity_id=this.activity_id
				}
				if(this.chain_id>0){
					data.chain_id=this.chain_id
					data.if_chain=1
				}
				if(this.is_mp){
					data.micro_store_id=uni.getStorageSync('shopId')
				}
				this.$post('index.php?ctl=Cart&met=checkDelivery&typ=json',data)
				.then(res => {
					uni.hideLoading()
					if(res.status==200){
						this.bottomShow=true
						this.can_delivery=res.data.can_delivery
						this.orderList = res.data.items
						for(var i in this.orderList){	
							this.orderList[i].coupon=0
							this.orderList[i].comment=''
							this.orderList[i].price=0
						}
						this.show         = true
						this.totalMoney   = res.data.orderSelMoneyAmount.toFixed(2)
						this.pointsAmount = res.data.orderSelPointsAmount.toFixed(2)
						this.userPoints   = res.data.user_points.toFixed(2)
						
						var arr=[]
						for (var i in this.orderList) {
							this.fee +=this.orderList[i].freight==''?0:this.orderList[i].freight
							for (var j in this.orderList[i].items) {
								this.number += this.orderList[i].items[j].cart_quantity
								arr.push(this.orderList[i].items[j].product_verify_id)
							}
						}
						//判断是否有审核中商品，有的话不能购买
						if(arr.indexOf(3000)>-1||arr.indexOf(3002)>-1){
							this.product_verify=true
						}
						this.fee = this.fee.toFixed(2)
						this.fee2=this.fee
						if(this.chain_id>0){
							this.fee=0
							this.payMoney = Number(this.totalMoney).toFixed(2)
						}else{
							this.payMoney = (Number(this.totalMoney) + Number(this.fee)).toFixed(2)
						}
						if(res.data.address_row.length>0){
							this.address = res.data.address_row[0]
							this.ud_id = this.address.ud_id
						}
						if(this.orderList[0].items[0].pulse_discount){
							if(this.orderList[0].items[0].pulse_discount.activity_type_id==1142){
								this.presale=true
								this.presaleInfo=this.orderList[0].items[0].pulse_discount
							}
						}
					}else{
						this.toast(res.msg,4000)
						setTimeout(()=>{
							this.goback()
						},4000)
					}
				})
			},
			setOpenId(){
				this.$post('account.php?ctl=Connect_Weixin&met=getOpendidByCode&typ=json&flag=app',{
					code:this.code
				}).then(success => {
					this.$state.userInfo.openId = success.data.openid
					this.$login(this.$state.userInfo);
				})
			}
			
			
		},
		onLoad(e) {
			this.mainColor=this.$mainColor
			if(this.$state.hasLogin){
				this.ifParam(e)
				this.param=e
				if(e.is_mp){
					this.is_mp=true
				}
				if(e.chain_id){
					this.chain_id=e.chain_id
				}
				this.cart_id = e.cart_id
				this.ifcart = e.ifcart
				this.activity_id = e.activity_id
				if(e.bag==1||e.bag==2||e.bag==3){
					this.bag=e.bag
				}else{
					this.bag=0
				}
				if(e.gb_id){
					this.gb_id = e.gb_id
				}
				if(e.buytype){
					this.buytype = e.buytype
				}
				if(e.ud_id){
					this.ud_id = e.ud_id
					this.getAddress()
				}else{
					this.getOrder()
				}
				// #ifdef H5
				this.wechatShare()
				// #endif
				
				
				// #ifdef MP-WEIXIN
				var that=this
				// 勿只判断 == ''：silentJump 后 openId 常为 undefined
				if(!that.$state.userInfo || !that.$state.userInfo.openId){
					uni.login({
						provider: 'weixin',
						success: function (loginRes) {
							that.code=loginRes.code
							that.setOpenId();
						}
					})
				}
				// #endif
				
			}else{
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss">
	.container {
		padding: 0 0 110upx 0;
		.couponPopup {
			box-sizing: border-box;
			width: 750upx;
			height: 100vh;
			background-color: #F8F8F8;
			/* #ifndef MP-WEIXIN */
			padding-top: var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			padding-top: 0;
			/* #endif */
			.headerBox {
				height: 80upx;
				display: flex;
				align-items: center;
				justify-content: center;
				/* #ifdef MP-WEIXIN */
				text{
					font-size: 28upx;
					position: absolute;
					left: 20upx;
				}
				/* #endif */
				/* #ifndef MP-WEIXIN */
				font-size: 32upx;
				.uni-icons {
					position: absolute;
					left: 10upx;
				}
				/* #endif */
			}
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

			.scrollBox {
				max-height: 900upx;
				background-color: #fff;

				.list {
					.content {
						padding: 20upx;
						display: flex;
						align-items: center;
						border-bottom: 1upx solid #ddd;

						image {
							height: 32upx;
							width: 32upx;
						}

						.info {
							margin: 0 0 0 20upx;
							font-size: 28upx;
						}
					}

					.content:last-child {
						border: none;
					}
				}
			}
			.button {
				width: 710upx;
				height: 76upx;
				background: $mainColor;
				border-radius: 43upx;
				position: fixed;
				margin: 0 20upx;
				bottom: 50upx;
				color: #fff;
				display: flex;
				align-items: center;
				justify-content: center;
				font-size: 28upx;
			}
		}

		.invoicePopup {
			box-sizing: border-box;
			width: 750upx;
			height: 100vh;
			background-color: #f8f8f8;
			/* #ifndef MP-WEIXIN */
			padding-top: var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			padding-top: 0;
			/* #endif */
			.main {
				.headerBox {
					height: 80upx;
					display: flex;
					align-items: center;
					justify-content: center;
					/* #ifdef MP-WEIXIN */
					text{
						font-size: 28upx;
						position: absolute;
						left: 20upx;
					}
					/* #endif */
					/* #ifndef MP-WEIXIN */
					font-size: 32upx;
					.uni-icons {
						position: absolute;
						left: 10upx;
					}
					/* #endif */
				}
				.noUse {
					height: 96upx;
					display: flex;
					align-items: center;
					background-color: #fff;
					padding: 0 20upx;
					font-size: 28upx;
					image {
						margin: -1upx 10upx 0 0;
						height: 32upx;
						width: 32upx;
					}
				}
				.middle {
					padding: 0 20upx;
					height: 78upx;
					font-size: 24upx;
					line-height: 78upx;
				}
				.list {
					padding: 0 20upx;
					background-color: #fff;
					font-size: 28upx;
					.title {
						display: flex;
						align-items: center;
						height: 92upx;
						text {
							margin: 0 10upx 0 0;
							font-size: 34upx;
						}
					}
					.scrollBox {
						max-height: 700upx;
						border-top: 1upx solid #E5E5E5;
						.subBox {
							width: 100%;
							border-top: 1upx solid #E5E5E5;
							.sub{
								width: 100%;
								display: flex;
								align-items: center;
								justify-content: space-between;
								padding: 22upx 0;
								.info {
									width: 590upx;
									line-height: 36upx;
									view:nth-child(2) {
										color: #999;
										font-size: 24upx;
										text{
											margin: 0 15upx 0 0;
										}
									}
									view:nth-child(3) {
										color:#999;
										font-size: 24upx;	
										text{
											margin: 0 15upx 0 0;
										}
									}
								}
								.use {
									margin: 0 20upx 0 0;
									color: $mainColor;
								}
							}
						}
						.subBox:first-child{
							border: none;
						}
					}
				}
				.button {
					width: 710upx;
					height: 76upx;
					background: $mainColor;
					border-radius: 43upx;
					position: fixed;
					margin: 0 20upx;
					bottom: 30upx;
					color: #fff;
					display: flex;
					justify-content: center;
					align-items: center;
					font-size: 28upx;
				}
				.item{
					padding: 0 20upx;
					display: flex;
					align-items: center;
					justify-content: space-between;
					font-size: 28upx;
					height: 92upx;
					background-color: #fff;
					
					.right{
						display: flex;
						view{
							display: flex;
							align-items: center;
							image{
								width: 32upx;
								height: 32upx;
								margin: -1upx 10upx 0 36upx;
							}
						}
					}

					input{
						font-size: 28upx;
						text-align: right;
						width: 500upx;
					}
				}
				.center{
					border-top: 1upx solid #E5E5E5;
					border-bottom: 1upx solid #E5E5E5;
				}
				.center2{
					border-top: 1upx solid #E5E5E5;
				}
				.beizhu{
					border-top: 1upx solid #E5E5E5;
				}
				.button2{
					width: 710upx;
					margin: 0 20upx;
					height: 76upx;
					position: fixed;
					bottom: 30upx;
					display: flex;
					align-items: center;
					justify-content: space-between;
					view{
						width: 336upx;
						height: 76upx;
						display: flex;
						align-items: center;
						justify-content: center;
						background-color: $mainColor;
						border:1upx solid $mainColor;
						border-radius: 43upx;
						font-size: 28upx;
						color: #fff;
					}
					view:first-child{
						color: $mainColor;
						border:1upx solid $mainColor;
						background-color: #fff;
					}
				}
			}
		}

		.topBox {
			width: 100%;
			padding: 30upx 0 40upx;
			background-color: $mainColor;
			.address {
				position: relative;
				margin: 0 74upx 0 50upx;
				font-size: 36upx;
				color: #fff;
				.person {
					font-weight: bold;
					text {
						margin: 0 0 0 20upx;
					}
				}
				view:last-child {
					font-size: 28upx;
					overflow: hidden;
					display: -webkit-box;
					-webkit-line-clamp: 2;
					-webkit-box-orient: vertical;
					image {
						vertical-align: -2upx;
						margin: 0 8upx 0 0;
						width: 26upx;
						height: 26upx;
					}
				}
				.uni-icons {
					position: absolute;
					top: 50%;
					transform: translateY(-50%);
					right: -60upx;
				}
			}
		}

		.infoBox {
			.storeBox {
				padding: 30upx 44upx 30upx;
				background-color: #fff;
				margin: 0 0 20upx 0;
				.header {
					display: flex;
					align-items: center;
					font-size: 28upx;
					image {
						width: 48upx;
						height: 48upx;
						border-radius: 50%;
						border: 1upx solid transparent;
						box-sizing: border-box;
						margin: 0 14upx 0 0;
					}
				}

				.goodBox {
					margin: 26upx 0 0 0;
					.good{
						display: flex;
						image {
							margin: 0 28upx 0 0;
							width: 200upx;
							height: 200upx;
							border-radius: 10upx;
						}
						.right {
							flex:1;
							display: flex;
							flex-direction: column;
							justify-content: space-between;
							.name {
								font-size: 28upx;
								overflow: hidden;
								text-overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 2;
								-webkit-box-orient: vertical;
							}
							.spec {
								margin: 15upx 0 0 0;
								display: flex;
								justify-content: space-between;
								font-size: 24upx;
								view:first-child {
									width: 300upx;
									word-wrap: break-word;
									color: #999;
								}
								view:last-child {
									flex:1;
									text-align: right;
									text{
										display: block;
									}
									text:nth-child(2){
										color: $redColor;
										font-size: 20upx;
									}
								}
							}
							.tag {
								height: 40upx;
								margin: 20upx 0 0 0;
								display: flex;
								align-items: center;
								font-size: 24upx;
								position: relative;
								justify-content: space-between;
								.first {
									background-color: $lowColor;
									color: $mainColor;
									height: 40upx;
									line-height: 40upx;
									text-align: center;
									border-radius: 8upx;
								}	
								.padding{
									padding: 0 10upx;
								}
								.reduce{
									font-size: 24upx;
									background-color:#FF6700;
									color: #fff;
									display: flex;
									align-items: center;
									justify-content: center;
									border-radius: 8upx;
									margin-right: 20upx;
									padding: 2upx 10upx;
								}
								.second{
									display: flex;
									align-items: center;
									text{
										color: $redColor;
										margin-left: 10upx;
									}
								}
							}
						}
					}
					.gift{
						margin: 20upx 0 0 0;
						.right{
							.tag{
								.first{
									background-color:#FF6700;
									color: #fff;
									padding: 0 10upx;
								}
							}
						}
					}
				}
				.presaleBox{
					margin: 20upx 0 0;
					.line{
						display: flex;
						align-items: center;
						justify-content: space-between;
						font-size: 28upx;
						view{
							display: flex;
							align-items: center;
							text:first-child{
								width: 21upx;
								height: 21upx;
								border-radius: 50%;
								background-color: $mainColor;
								box-sizing: border-box;
								display: block;
								margin-right: 20upx;
							}
							text:nth-child(2){
								color: #999;
								font-size: 20upx;
								transform: scale(0.95);
								margin-left: 6upx;
							}
						}
						&:first-child{
							color: $redColor;
						}
						&:nth-child(2){
							margin-top: 26upx;
							text:first-child{
								background-color: #fff;
								border: 1upx solid #999;
								position: relative;
								&::before{
									content: '';
									position: absolute;
									top:-46upx;
									left: 8upx;
									height: 46upx;
									width: 2upx;
									background-color: #999;
								}
							}
						}
					}
				}
				.invoice {
					margin: 20upx 0 0 0;
					display: flex;
					justify-content: space-between;
					align-items: center;
					font-size: 28upx;
					height: 60upx;
					view:last-child {
						color: #999999;
						margin: 0 -10upx 0 0;
						.uni-icons {
							vertical-align: -5upx;
						}
					}
					.red{
						color:$redColor !important;
					}
				}
				.remark {
					height: 60upx;
					display: flex;
					justify-content: space-between;
					align-items: center;
					font-size: 28upx;
					input {
						width: 500upx;
						font-size: 28upx;
						text-align: right;
					}
					text{
						color: $redColor;
					}
					.freight{
						color: #333;
					}
				}
			}
		}
		.shopBox{
			padding: 0 44upx;
			margin:0 0 20upx;
			display: flex;
			align-items: center;
			justify-content: space-between;
			font-size: 28upx;
			height: 92upx;
			background-color: #fff;
			.right{
				display: flex;
				view{
					display: flex;
					align-items: center;
					image{
						width: 32upx;
						height: 32upx;
						margin: 3upx 10upx 0 36upx;
					}
				}
			}
		}

		.pointBox {
			padding: 20upx 44upx;
			background-color: #fff;
			margin: 20upx 0;
			.item {
				font-size: 28upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				line-height: 60upx;
				view:last-child {
					color: #999;
					.uni-icons {
						vertical-align: -5upx;
					}
				}
				.red {
					color: $redColor !important;
				}
				&.agree{
					text{
						color: #16A4F8;
					}
					switch{
						transform: scale(0.8);
						transform-origin: right;
						margin-right: -10upx;
					}
				}
			}
			.first {
				view:last-child {
					margin: 0 -10upx 0 0;
				}
			}
			.last{
				margin: -10upx 26upx 0 0;
				font-size: 28upx;
				text-align: right;
			}
			.active{
				color: #333333 !important;
			}
		}

		.bottomContainer {
			position: fixed;
			z-index: 100;
			bottom: 0;
			height: 100upx;
			display: flex;
			font-size: 28upx;
			justify-content: space-between;
			align-items: center;
			background-color: #fff;
			.left {
				margin: 0 0 0 26upx;
				.bizhong {
					color:$mainColor;
					margin: 0 0 0 10upx;
				}
				.bizVal {
					color:$mainColor;
					font-size: 32upx;
				}
				.san{
					color:$mainColor;
					font-size: 32upx;
				}
			}
			.right{
				margin: 0 26upx 0 0;
				width: 220upx;
				height: 75upx;
				font-size: 32upx;
				color: #fff;
				background-color: #aaa;
				border-radius: 40upx;
				display: flex;
				align-items: center;
				justify-content: center;
			}
			.active{
				background-color:$mainColor !important;
			}
		}
	}
</style>
