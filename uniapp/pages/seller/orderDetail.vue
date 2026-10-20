<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="订单详情"  :backgroundColor="$mainColor" color="#fff"/>
		<!-- #endif -->
		<view class="topBox">
			<view class="title" v-if="list.order_state_id==2010"><image src="/static/icon/yuyue.png" />等待付款</view>
			<view class="title" v-if="list.order_state_id==2020"><image src="/static/icon/yifukuan.png" />{{list.order_state_name}}</view>
			<view class="title" v-if="list.order_state_id==2030"><image src="/static/icon/yifukuan.png" />买家已付款</view>
			<view class="title" v-if="list.order_state_id==2040"><image src="/static/icon/yifahuo.png" />卖家已发货</view>
			<view class="title" v-if="list.order_state_id==2060"><image src="/static/icon/right2.png" /><view>交易成功</view></view>
			<view class="title" v-if="list.order_state_id==2070"><image src="/static/icon/close4.png" />交易关闭</view>
			<view class="subTitle" v-if="list.order_state_id==2010&restShow">需付款：<text>¥</text>{{order_payment_amount.split(".")[0]}}<text>.{{order_payment_amount.split(".")[1]}}</text>剩余：{{rest}}</view>
			<view class="subTitle" v-if="list.order_state_id==2040&restShow">剩余：{{rest}}自动确认收货</view>
		</view>
		<view class="mainBox">
			<view class="transport" @click="jump('/order/orderTransport?order_id='+delivery.order_id)" v-if="list.order_state_id==2040&transport!==''||list.order_state_id==2060&transport!==''">
				<image src="/static/icon/daishouhuo.png" />
				<view>{{transport}}</view>
				<uni-icons type="forward" size="20"/>
			</view>
			<view class="address">
				<view><image src="/static/icon/location3.png" /><text>{{delivery.da_name}}</text>{{phone}}</view>
				<view>收货地址：{{delivery.da_province}}{{delivery.da_city}}{{delivery.da_county}}{{delivery.da_address}}</view>
			</view>
			<view class="content"> 
				<view class="store" @click="jump('/store/store?store_id='+list.store_id)">
					<image src="/static/icon/shop.png" />{{list.store_name}}
					<uni-icons type="arrowright" size="12" color="#999" />
				</view>
				<view class="goodBox" v-for="(item,index) in list.items" :key="index">
					<view class="info">
						<image :src="item.order_item_image" mode="aspectFill" @click="jump('/goods/detail?product_id='+item.product_id)"/>
						<view class="right">
							<view class="name" @click="jump('/goods/detail?product_id='+item.product_id)">{{item.item_name}}</view>
							<view class="spec" @click="jump('/goods/detail?product_id='+item.product_id)">
								<text>{{item.spec_info=='null'?'':item.spec_info}}</text>
								<text>x{{item.order_item_quantity}}</text>
							</view>
							<view class="price" @click="jump('/goods/detail?product_id='+item.product_id)">
								<text>¥</text>{{item.item_unit_price.toFixed(2)}}
							</view>
						</view>
					</view>
				</view>
				<view class="orderPrice">
					<view><text>商品总价</text><text>¥{{Number(list.order_item_amount).toFixed(2)}}</text></view>
					<view><text>运费</text><text>¥{{list.order_shipping_fee}}</text></view>
					<view><text>实付款</text><text><text>¥</text>{{order_payment_amount}}</text></view>
				</view>
			</view>

			<view class="orderId">
				<view><text>订单编号:</text><text>{{order_id}}</text></view>
				<view><text>买家留言:</text><text>{{list.order_message||'无'}}</text></view>
				<view><text>发票信息:</text><text>{{list.order_invoice_title||'无'}}</text></view>
				<view><text>下单时间:</text><text>{{delivery.da_time}}</text></view>
				<view v-if="list.order_state_id!=2010"><text>付款时间:</text><text>{{list.payment_time}}</text></view>
				<view v-if="list.order_state_id==2040||list.order_state_id==2060"><text>发货时间:</text><text>{{list.logistics[0].logistics_time}}</text></view>
				<view v-if="list.order_state_id==2060"><text>成交时间:</text><text>{{list.order_finished_time}}</text></view>
			</view>
		</view>
		<view class="bottomContainer" v-if="list.order_state_id!==2070&show">
			<view class="red" v-if="(list.order_state_id==2020||list.order_state_id==2030)&!list.is_virtual&list.can_shipping" @click="jump('/seller/sendGoods?order_id='+order_id)">立即发货</view>
			<view class="red" v-if="list.order_state_id==2010" @click="$refs.editPopup.open()">修改邮费</view>
			<view class="gray" v-if="list.order_state_id==2010||list.order_state_id==2020" @click="$refs.cancelPopup.open()">取消订单</view>
			<view class="gray" v-if="(list.order_state_id==2040||list.order_state_id==2060)&!list.is_virtual" @click="jump('/order/orderTransport?order_id='+order_id)">查看物流</view>
		</view>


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
		<!-- 修改邮费 -->
		<uni-popup type="center" ref="editPopup">
			<view class="editPopup">
				<view class="title">修改订单价格</view>
				<view class="item"><text>买家:</text><text>{{list.user_nickname}}</text></view>
				<view class="item"><text>订单号:</text><text>{{order_id}}</text></view>
				<view class="item"><text>新邮费:</text><input type="number" maxlength="6" v-model="order_shipping_fee"></view>
				<view class="bottom">
					<view @click="$refs.editPopup.close()">取消</view>
					<view @click="editConfirn()">确定</view>
				</view>
			</view>
		</uni-popup>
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
                list: [],
                delivery: [],
                order_payment_amount: '', //实付款
                rest: '',
                phone: '',
				transport:'',//物流
				restShow:false,
				order_id:'',
				order_shipping_fee:0,
				reasonList:['无法备齐货物','买家主动要求','不是有效订单','其他原因'],
				reason:'',
				show:false
            }
        },
        methods: {
			chooseReason(reason){
				this.reason=reason
				this.$refs.centerPopup.close()
			},
			//取消订单
			cancelConfirn(){
				this.$post('administrator.php?mdu=seller&ctl=Order_Base&met=cancel&typ=json',{
					'order_id[]':this.order_id,
					reason:this.reason
				})
				.then(res => {
					this.$refs.cancelPopup.close()
					this.toast(res.msg)
					if(res.status==200){
						this.getList()
					}
				})
			},
			editConfirn(){
				this.$post('administrator.php?mdu=seller&ctl=Order_Base&met=editFee&typ=json',{
					order_id:this.order_id,
					fee_amount:this.order_shipping_fee
				})
				.then(res => {
					this.$refs.editPopup.close()
					this.toast(res.msg)
					if(res.status==200){
						this.getList()
					}
				})
			},
            getList() {
                this.$get('index.php?ctl=User_Order&met=detail&typ=json', {
                        order_id: this.order_id
                    }).then(res => {
						if(res.status==200){
							this.list = res.data
							this.order_shipping_fee=res.data.order_shipping_fee
							this.delivery = res.data.delivery
							this.phone = this.delivery.da_mobile
							this.order_payment_amount = this.list.order_payment_amount.toFixed(2)
							if((this.list.order_state_id==2020||this.list.order_state_id==2030)&this.list.is_virtual){
								this.show=false
							}else{
								this.show=true
							}
							if(res.data.order_state_id==2010||res.data.order_state_id==2040){
								setInterval(() => {
									if(res.data.order_state_id==2010){
										var waitConfirm = new Date(this.delivery.da_time).getTime()+1000*30*60
									}else{
										var waitConfirm = (new Date(this.list.logistics[0].logistics_time).getTime())+1000*24*60*60*15
									}
									var now=new Date().getTime()
									var time=this.computeTime(now,waitConfirm,2)
									if(waitConfirm-now>0){
										this.restShow=true
									}else{
										this.restShow=false
									}
									var day= time.d
									var hour= time.h2
									var minute= time.m2
									if(day>0&hour>0){
										this.rest=day+'天'+hour+'小时'+minute+'分钟'
									}else if(day==0&hour>0){
										this.rest=hour+'小时'+minute+'分钟'
									}else{
										this.rest=minute+'分钟'
									}
								}, 1000)
							}
							if(this.list.order_state_id==2040||this.list.order_state_id==2060){
								this.getTransport()
							}
						}else{
							this.toast(res.msg)
							setTimeout(()=>{
								this.reLaunch('/index/index')
							},1500)
						}
                    })
            },
			getTransport() {
				this.$post('shop/api/delivery.php?typ=json', {
					order_id: this.order_id
				}).then(res => {
					if(res.data.deliver_info){
						this.transport=res.data.deliver_info.reverse()[0].context
					}
				})
			},
        },
        onLoad(e) {
			this.ifParam(e)
            this.order_id = e.order_id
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
		padding: 0 0 20upx;
        .topBox {
			/* #ifndef MP-WEIXIN */
			margin-top:var(--status-bar-height);
			top: 80upx;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
            position: fixed;
            z-index: -1;
            width: 100%;
            background: linear-gradient($mainColor 0%, $lightColor 100%);
            color: #FFFFFF;
            height: 220upx;
            text-align: center;
            .title {
                font-size: 40upx;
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
        .mainBox {
            background-color: #F8F8F8;
            border-radius: 20upx 20upx 0 0;
            margin: 200upx 0 120upx 0;
			.transport{
				background-color: #fff;
				border-radius: 20upx;
				padding: 0;
				display: flex;
				padding: 32upx 0 32upx 24upx;
				margin: 0 0 20upx 0;
				image{
					width: 32upx;
					height: 26upx;
					margin: 8upx 12upx 0 0;
				}
				view{
					width: 600upx;
					font-size: 24upx;
					overflow: hidden;
					display: -webkit-box;
					-webkit-line-clamp: 2;
					-webkit-box-orient: vertical;
				}
				.uni-icons{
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
                padding: 20upx 30upx 20upx 30upx;
                box-sizing: border-box;
                .store {
					margin:0 0 20upx 0;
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
					.info{
						display: flex;
						image {
						    border-radius: 10upx;
						    width: 174upx;
						    height: 174upx;
						    margin: 0 14upx 0 0;
						}
						.right {
						    width: 500upx;
						    .name {
						        height: 80upx;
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
						    }
						}
					}
                }

                .orderPrice {
					margin: 10upx 0 0 0;
                    view {
                        display: flex;
						align-items: center;
                        justify-content: space-between;
						height: 60upx;
                        font-size: 26upx;
                        text:first-child {
                            color: #999999;
                        }
                    }
                    view:last-child {
                        text:first-child {
                            color: #333333;
                            font-size: 30upx;
                        }
                        text:last-child {
                            color: $redColor;
                            font-size: 32upx;
                            text:first-child {
                                font-size: 24upx;
                            }
                        }
                    }
                }
            }
            .orderId {
                background-color: #fff;
                font-size: 26upx;
                padding: 32upx 32upx 32upx 30upx;
                border-radius: 20upx;
                view {
                    line-height: 50upx;
                    display: flex;
                    justify-content: space-between;
                    text:first-child {
                        color: #999999;
                    }
                }
            }
        }
        .bottomContainer {
			display: flex;
			flex-direction: row-reverse;
			background-color: #fff;
			align-items: center;
			position: fixed;
			bottom: 0;
			z-index: 200;
			height: 100upx;
			width: 100%;
            view {
                margin: 0 20upx 0 0;
                border-radius: 43upx;
                height: 60upx;
                font-size: 26upx;
                padding: 0 40upx;
				display: flex;
				align-items: center;
				justify-content: center;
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