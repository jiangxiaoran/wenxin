<template>
	<view class="container">
		<view class="headerBox">
			<view class="topBox">
				<view class="center">
					<image src="/static/icon/search.png" class="search"/>
					<input type="text" placeholder="请输入商品名称或订单号" v-model="searchKey" @confirm="getList">
					<image src="/static/icon/close6.png" class="close" v-if="searchKey!==''" @click="searchKey=''"/>
				</view>
				<view class="rightText" @click="getList">搜索</view>
			</view>
			<xzw-tab v-model="current" :tabs="items" @change="changeItem($event)" activeColor="#fff" color="#fff" :bgColor="$mainColor" lineColor="#fff"/>
		</view>
		<view class="main">
			<view class="content" v-for="(item,index) in list" :key="index" @click="jump('/seller/orderDetail?order_id='+item.order_id)" v-if="current!==5">
				<view class="header">
					<text @click.stop="$copy(item.order_id)">单号:{{item.order_id}}</text>
					<text>{{item.order_state_name||'退款'}}</text>
				</view>
				<view class="goodBox" v-for="(item2,index2) in item.item" :key="index2">
					<view class="box">
						<image :src="toImgSize(item2.order_item_image,200)" mode="aspectFill"/>
						<view class="info">
							<view class="name">{{item2.item_name}}</view>
							<view class="center">
								<view class="number">x{{item2.order_item_quantity}}</view>
							</view>
							<view class="price"><text class="moneyType">¥</text>{{item2.order_item_amount.toFixed(2).split(".")[0]}}<text>.{{item2.order_item_amount.toFixed(2).split(".")[1]}}</text></view>
						</view>
					</view>
				</view>
				<view class="time">
					<view class="leftText">买家：</view>
					<view class="rightText">{{item.buyer_user_name}}</view>
				</view>
				<view class="time time2">
					<view class="leftText" v-if="item.order_state_id!==2010&item.order_state_id!==2070">{{item.payment_time}}</view>
					<view class="leftText" v-if="item.order_state_id==2010||item.order_state_id==2070"></view>
					<view class="rightText">共{{getTotal(item.item)}}件商品，合计<text><text class="moneyType">¥</text>{{item.order_payment_amount}}</text><text class="small" v-if="item.order_shipping_fee>0">(含运费<text class="moneyType">¥</text>{{item.order_shipping_fee}})</text> </view>
				</view>
				<view class="button">
					<view v-if="item.order_state_id==2010||item.order_state_id==2020" @click.stop="cancelOrder(item.order_id)">取消订单</view>
					<view v-if="item.order_state_id==2010" @click.stop="editMoney(item.buyer_user_name,item.order_id)">修改邮费</view>
					<view v-if="(item.order_state_id==2020||item.order_state_id==2030)&item.is_virtual==0&item.can_shipping" @click.stop="jump('/seller/sendGoods?order_id='+item.order_id)">立即发货</view>
					<view v-if="(item.order_state_id==2040||item.order_state_id==2060)&item.is_virtual==0" @click.stop="jump('/order/orderTransport?order_id='+item.order_id)">查看物流</view>
				</view>
			</view>
			<view class="content" v-for="(item,index) in returnList" :key="index" @click="jump('/seller/orderDetail?order_id='+item.order_id)" v-if="current==5">
				<view class="header">
					<text>单号:{{item.order_id}}</text>
					<text v-if="item.return_state_id==3100||item.return_state_id==3105||item.return_state_id==3110||item.return_state_id==3120">退款中</text>
					<text v-if="item.return_state_id==3115||item.return_state_id==3125">退款成功</text>
					<text v-if="item.return_state_id==3130||item.return_state_id==3135">退款关闭</text>
				</view>
				<view class="goodBox" v-for="(item2,index2) in item.items" :key="index2">
					<view class="box">
						<image :src="item2.product_image" mode="aspectFill"/>
						<view class="info">
							<view class="name">{{item2.product_name}}</view>
							<view class="center">
								<view class="number">x{{item2.order_item_quantity}}</view>
							</view>
							<view class="price"><text class="moneyType">¥</text>{{item2.order_item_amount.toFixed(2).split(".")[0]}}<text>.{{item2.order_item_amount.toFixed(2).split(".")[1]}}</text></view>
						</view>
					</view>
				</view>
				<view class="time">
					<view class="leftText">买家：</view>
					<view class="rightText">{{item.buyer_user_nickname}}</view>
				</view>
				<view class="time time2">
					<view class="leftText">{{item.return_add_time}}</view>
					<view class="rightText">共{{item.return_num}}件商品，合计<text><text class="moneyType">¥</text>{{item.submit_return_refund_amount}}</text>
					<text class="small" v-if="item.items.length>0">(含运费<text class="moneyType">¥</text>{{item.items[0].fixfreightfee}})</text>
				</view>
				</view>
				<view class="button">
					<view  @click.stop="jump('/seller/orderReturn?return_id='+item.return_id)">查看详情</view>
					<view  @click.stop="openRefuse(item.return_id)" v-if="item.return_state_id==3105">拒绝申请</view>
				</view>
			</view>
		</view>
		<!-- 修改邮费 -->
		<uni-popup type="center" ref="editPopup">
			<view class="editPopup">
				<view class="title">修改订单价格</view>
				<view class="item"><text>买家:</text><text>{{buyer_user_name}}</text></view>
				<view class="item"><text>订单号:</text><text>{{order_id}}</text></view>
				<view class="item"><text>新邮费:</text><input type="number" maxlength="6" v-model="fee_amount" @input="input()"></view>
				<view class="bottom">
					<view @click="cancelEdit()">取消</view>
					<view @click="editConfirn()">确定</view>
				</view>
			</view>
		</uni-popup>
		<!-- 取消订单 -->
		<uni-popup type="center" ref="cancelPopup">
			<view class="cancelPopup">
				<view class="title">取消订单</view>
				<view class="item"><text>订单号:</text><text>{{order_id}}</text></view>
				<view class="item"><text>取消原因:</text><input v-model="reason" type="text" placeholder="选择原因" @click="$refs.centerPopup.open()" disabled></view>
				<view class="bottom">
					<view @click="$refs.cancelPopup.close()">取消</view>
					<view @click="cancelConfirn()">确定</view>
				</view>
			</view>
		</uni-popup>
		<!-- 拒绝退款 -->
		<uni-popup type="center" ref="refusePopup">
			<view class="refusePopup">
				<view class="title">拒绝理由</view>
				<textarea  v-model="return_store_message"/>
				<view class="bottom">
					<view @click="$refs.refusePopup.close()">取消</view>
					<view @click="refuse()">确定</view>
				</view>
			</view>
		</uni-popup>
		<!-- 底部栏 -->
		<view class="bottomContainer">
			<view class="item" @click="jump('/seller/seller')">
				<image src="/static/icon/seller_index.png" mode="aspectFit"/>
				<view>商家中心</view>
			</view>
			<view class="item">
				<image src="/static/icon/seller_order2.png" mode="aspectFit"/>
				<view>订单管理</view>
			</view>
			<view class="item" @click="jump('/seller/goods')">
				<image src="/static/icon/seller_good.png" mode="aspectFit"/>
				<view>商品管理</view>
			</view>
		</view>
		<!-- 空 -->
		<view v-if="records==0&current<5" class="empty">
			<image src="/static/icon/seller_order2.png" mode="aspectFit" />
			<view>还没相关订单</view>
		</view>
		<view v-if="returnRecords==0&current==5" class="empty">
			<image src="/static/icon/seller_order2.png" mode="aspectFit" />
			<view>还没相关订单</view>
		</view>
		<!-- 加载 -->
		<uni-load-more :status="more" v-if="records>0&current<5"/>
		<uni-load-more :status="more2" v-if="returnRecords>0&current==5"/>
		<uni-popup ref="centerPopup" type="center">
			<view class="centerPopup">
				<scroll-view scroll-y class="inbox">
					<view v-for="(item,index) in reasonList" :key="index" class="content" @click="chooseReason(item)">
						<view class="left">
							<image src="/static/icon/select_after.png" v-if="reason==item"/>
							<image src="/static/icon/select_before.png" v-if="reason!==item"/>
						</view>
						<view>{{item}}</view>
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
				items: ['全部', '待付款', '待发货','已发货','已完成','售后'],
				current: 0,
				order_state_id:'',//2010待付款20202030待发货2040已发货2060已完成
				list:[],
				page:1,
				rows:10,
				total:1,
				records:1,
				returnList:[],
				returnPage:1,
				returnTotal:1,
				returnRecords:1,
				more:'',
				more2:'',
				buyer_user_name:'',
				order_id:'',
				fee_amount:'',//邮费
				reasonList:['无法备齐货物','买家主动要求','不是有效订单','其他原因'],
				reason:'',
				return_store_message:'',//拒绝理由
				searchKey:'',
				return_id:''//选中的退款单号
			};
		},
		methods: {
			getTotal(obj){
				var total=0
				for(var i in obj){
					total+=obj[i].order_item_quantity
				}
				return total
			},
			chooseReason(reason){
				this.reason=reason
				this.$refs.centerPopup.close()
			},
			input(){
				this.fee_amount=this.fee_amount.replace(/[^\d^\.]+/g,'')
			},
			cancelOrder(order_id){
				this.order_id=order_id
				this.$refs.cancelPopup.open()
			},
			cancelConfirn(){
				this.$post('administrator.php?mdu=seller&ctl=Order_Base&met=cancel&typ=json',{
					'order_id[]':this.order_id,
					reason:this.reason
				})
				.then(res => {
					this.$refs.cancelPopup.close()
					this.toast(res.msg)
					if(res.status==200){
						this.list=[]
						this.getList()
					}
				})
			},
			cancelEdit(){
				this.$refs.editPopup.close()
				this.fee_amount=0
			},
			editMoney(buyer_user_name,order_id){
				this.buyer_user_name=buyer_user_name
				this.order_id=order_id
				this.$refs.editPopup.open()
			},
			editConfirn(){
				this.$post('administrator.php?mdu=seller&ctl=Order_Base&met=editFee&typ=json',{
					order_id:this.order_id,
					fee_amount:this.fee_amount
				})
				.then(res => {
					this.$refs.editPopup.close()
					this.toast(res.msg)
					if(res.status==200){
						this.list=[]
						this.fee_amount=''
						this.getList()
					}
				})
			},
			openRefuse(return_id){
				this.return_id=return_id
				this.$refs.refusePopup.open()
			},
			//拒绝退款
			refuse(){
				this.$post('administrator.php?mdu=seller&ctl=Order_Return&met=refused&typ=json',{
					return_id:this.return_id,
					return_store_message:this.return_store_message
				})
				.then(res => {
					this.$refs.refusePopup.close()
					if(res.status==200){
						this.toast(res.msg)
						this.returnPage=1
						this.returnList=[]
						this.getReturn()
					}else{
						this.toast(res.msg)
					}
				})
			},
			changeItem(e){
				this.current=e
				if(e!==5){
					if(e==0){
						this.order_state_id=''
					}else if(e==1){
						this.order_state_id=2010
					}else if(e==2){
						this.order_state_id=2030
					}else if(e==3){
						this.order_state_id=2040
					}else{
						this.order_state_id=2060
					}
					this.page=1
					this.list=[]
					this.getList()
				}
				if(e==5&this.returnList==''){
					this.getReturn()
				}
			},
			//售后订单
			getReturn(){
				this.more2='loading'
				this.$post('administrator.php?mdu=seller&ctl=Order_Return&met=lists&typ=json',{
					page:this.returnPage,
					rows:this.rows
				})
				.then(res => {
					this.returnList=this.returnList.concat(res.data.items)
					this.returnTotal=res.data.total
					this.returnRecords=res.data.records
					if (this.returnPage == this.returnTotal) {
						this.more2 = "no"
					} else {
						this.more2 = "more"
					}
				})
			},
			
			getList(type) {
				if(type!==1&this.searchKey!==''){
					this.list=[]
					this.page=1
				}
				this.more='loading'
				this.$post('administrator.php?mdu=seller&ctl=Order_Base&met=listsOrderAndsProduct&typ=json',{
					page:this.page,
					rows:this.rows,
					order_state_id:this.order_state_id,
					sidx: 'order_time',
					sord: 'desc',
					order_key:this.searchKey
				})
				.then(res => {
					if(res.status==200){
						this.list=this.list.concat(res.data.items)
						this.total=res.data.total
						this.records=res.data.records
						if (this.page == this.total) {
							this.more = "no"
							
						} else {
							this.more = "more"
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
			if (this.page < this.total&this.current<5) {
				this.page++
				this.getList(1)
			}
			if (this.returnPage < this.returnTotal&this.current==5) {
				this.returnPage++
				this.getReturn()
			}
		},
		onLoad(){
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
	.container {
		padding: 220upx 0 90upx 0;
		.refusePopup{
			height: 450upx;
			width: 586upx;
			border-radius: 20upx;
			background-color: #fff;
			padding: 42upx 62upx 44px;
			box-sizing: border-box;
			.title{
				font-size: 32upx;
			}
			textarea{
				padding: 5upx;
				box-sizing: border-box;
				margin: 24upx 0 40upx 0;
				width:462upx;
				height:196upx;
				background-color: #f9f9f9;
				border-radius:10upx;
				border:1upx solid #d8d8d8;
			}
			.bottom{
				display: flex;
				align-items: center;
				justify-content: space-between;
				view{
					width: 216upx;
					height: 60upx;
					border: 1upx solid $mainColor;
					color: $mainColor;
					text-align: center;
					font-size: 28upx;
					line-height: 60upx;
					border-radius: 40upx;
				}
				view:last-child{
					background-color: $mainColor;
					color: #fff;
				}
			}
		}
		.editPopup{
			height: 484upx;
			width: 586upx;
			border-radius: 20upx;
			background-color: #fff;
			padding: 40upx 48upx 0;
			box-sizing: border-box;
			.title{
				text-align: center;
				font-size: 32upx;
				margin: 0 0 20upx 0;
			}
			.item{
				height: 70upx;
				display: flex;
				align-items: center;
				font-size: 24upx;
				text{
					height: 40upx;
					width: 120upx;
				}
				text:last-child{
					width: 400upx;
					overflow: hidden;
				}
				input{
					font-size: 26upx;
					padding: 0 20upx;
					width:300upx;
					height:52upx;
					background:rgba(249,249,249,1);
					border-radius:10upx;
					border:1px solid rgba(216,216,216,1);
				}
			}
			.bottom{
				margin: 60upx 0 0 0;
				display: flex;
				align-items: center;
				justify-content: space-between;
				view{
					width: 228upx;
					height: 60upx;
					border: 1upx solid $mainColor;
					color: $mainColor;
					text-align: center;
					font-size: 28upx;
					line-height: 60upx;
					border-radius: 40upx;
				}
				view:last-child{
					background-color: $mainColor;
					color: #fff;
				}
			}
		}
		.cancelPopup{
			height: 390upx;
			width: 586upx;
			border-radius: 20upx;
			background-color: #fff;
			padding: 40upx 48upx 0;
			box-sizing: border-box;
			.title{
				text-align: center;
				font-size: 32upx;
				margin: 0 0 20upx 0;
			}
			.item{
				height: 70upx;
				display: flex;
				align-items: center;
				font-size: 24upx;
				text{
					height: 40upx;
					width: 130upx;
					line-height: 70upx;
					height: 70upx;
				}
				text:last-child{
					width: 400upx;
					overflow: hidden;
				}
				input{
					font-size: 28upx;
					border: 1upx solid #eee;
					height: 50upx;
					padding: 0 0 0 10upx;
					margin: 0 0 0 -10upx;
					width: 200upx;
				}
			}
			.bottom{
				margin: 40upx 0 0 0;
				display: flex;
				align-items: center;
				justify-content: space-between;
				view{
					width: 228upx;
					height: 60upx;
					border: 1upx solid $mainColor;
					color: $mainColor;
					text-align: center;
					font-size: 28upx;
					line-height: 60upx;
					border-radius: 40upx;
				}
				view:last-child{
					background-color: $mainColor;
					color: #fff;
				}
			}
		}
		.headerBox {
			/* #ifndef MP-WEIXIN */
			padding-top: var(--status-bar-height);
			/* #endif */
			position: fixed;
			top: 0;
			left: 0;
			width: 750upx;
			height: 200upx;
			z-index: 50;
			background-color: $mainColor;
			.topBox {
				width: 100%;
				height: 100upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				padding: 0 26upx;
				box-sizing: border-box;
				.center {
					position: relative;
					.search {
						position: absolute;
						left: 24upx;
						top: 50%;
						transform: translateY(-50%);
						height: 32upx;
						width: 32upx;
					}
					input {
						width: 616upx;
						height: 64upx;
						border-radius: 34upx;
						padding: 0 90upx 0 60upx;
						box-sizing: border-box;
						font-size: 24upx;
						background-color: #F8F8F8;
					}
					.close{
						z-index: 10;
						position: absolute;
						right: 24upx;
						top: 50%;
						transform: translateY(-50%);
						height: 40upx;
						width: 40upx;
					}
				}
				.rightText{
					font-size: 28upx;
					color: #fff;
				}
			}
			.tabLine{
				width: 750upx;
			}
		}
		.main{
			/* #ifndef MP-WEIXIN */
			padding-top:var(--status-bar-height);
			/* #endif */
			margin: 0 20upx;
			.content{
				background-color: #fff;
				margin: 0 0 20upx 0;
				padding: 0 20upx 0upx;
				border-radius: 18upx;
				.header{
					height: 90upx;
					line-height: 90upx;
					display: flex;
					align-items: center;
					justify-content: space-between;
					font-size: 28upx;
					text:last-child{
						color: $mainColor;
						font-size: 26upx;
					}
				}
				.goodBox{
					width: 100%;
					.box{
						padding: 0 0 20upx 0;
						display: flex;
						image{
							height: 174upx;
							width: 174upx;
							border-radius: 10upx;
						}
						.info{
							width: 480upx;
							margin: 0 0 0 20upx;
							.name{
								height: 80upx;
								font-size: 28upx;
								overflow: hidden;
								display: -webkit-box;
								-webkit-line-clamp: 2;
								-webkit-box-orient: vertical;
							}
							.center{
								margin: 10upx 0 0 0;
								display: flex;
								justify-content: flex-end;
								font-size: 26upx;
								color: #999999;
							}
							.price{
								text-align: right;
								font-size: 32upx;
								text{
									font-size: 24upx;
								}
							}
						}
					}
				}
				.time{
					height: 60upx;
					border-top: 1upx solid #D8D8D8;
					display: flex;
					align-items: center;
					justify-content: space-between;
					font-size: 24upx;
					.leftText{
						color: #999999;
					}
					.rightText{
						text:nth-child(1){
							color: $redColor;
						}
						.small{
							font-size: 18upx;
							.moneyType{
								color: #333333;
							}
						}
					}
				}
				.time2{
					border: none;
				}
				.button{
					display: flex;
					align-items: center;
					flex-direction:row-reverse;
					margin:20upx 0 0 0;
					padding: 0 0 20upx 0;
					view{
						margin: 0 0 0 18upx;
						width: 186upx;
						height: 60upx;
						line-height: 60upx;
						text-align: center;
						color: $mainColor;
						border: 1upx solid $mainColor;
						box-sizing: border-box;
						border-radius: 43upx;
						font-size: 26upx;
					}
				}
			}
		}
		.empty {
			text-align: center;
			font-size: 28upx;
			image {
				width: 82upx;
				height: 82upx;
				margin: 300upx 0 20upx 0;
			}
		}
		.bottomContainer {
			display: flex;
			align-items: center;
			background-color: #fff;
			position: fixed;
			bottom: 0;
			z-index: 100;
			width: 100%;
			height: 100upx;
			box-shadow:0 -4upx 14upx 0 rgba(229,229,229,0.5);
			.item{
				width: 33.3%;
				text-align: center;
				font-size: 20upx;
				image{
					height: 40upx;
					width: 40upx;
				}
			}
			.item:nth-child(2){
				color: $mainColor;
			}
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
