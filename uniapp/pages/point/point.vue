<template>
	<view class="container">
		<view class="indexBox" v-if="type==1">
			<!-- #ifndef MP-WEIXIN -->
			<uni-nav-bar title="积分商城" :backgroundImg="bgImg1"/>
			<!-- #endif -->
			<view class="topBox" v-if="show" :style="{backgroundImage:'url(' + bgImg1 + ')', backgroundSize: '100% ',backgroundRepeat:'no-repeat'}">
				<view class="box">
					<view>我的积分</view>
					<view @click="goUrl('/point/pointHistory',1)">{{point||0}}<uni-icons type="forward" size="18"/></view>
				</view>
			</view>
			
			<view :class="open==1?' cardBox1':'cardBox2'" class="cardBox" v-if="show">
				<image :src="bgImg2" class="background3"/>
				<view class="content">
					<view class="title">
						<view>积分获取方法</view>
						<view  @click="open=!open">
							<image src="/static/icon/sanjiao2.png"  :class="{img:open}"/>
						</view>
					</view>
					<view class="sub"><image src="/static/icon/point_register.png" mode="aspectFit"/><view class="right"><view>会员注册赠送积分</view><view>会员注册赠送{{rule.points_reg}}积分</view></view></view>
					<view class="sub"><image src="/static/icon/point_chat.png" mode="aspectFit"/><view class="right"><view>订单商品评论得积分</view><view>订单商品评论得{{rule.points_evaluate_good}}积分</view></view></view>
					<view class="sub"><image src="/static/icon/point_person.png" mode="aspectFit"/><view class="right"><view>会员每天登录得积分</view><view>会员每天登录得{{rule.points_login}}积分</view></view></view>
					<view class="sub"><image src="/static/icon/point_order.png" mode="aspectFit"/><view class="right"><view>每订单最多赠送积分</view><view>每订单最多赠送{{rule.points_consume_max}}积分</view></view></view>
				</view>
			</view>
			<view class="other" v-if="show">
				<image src='/static/icon/background12.png'/>
			</view>
			<view class="tabLine" v-if="show">
				<xzw-tab v-model="current" :tabs="items" @change="change"  lineColor="#FFC300" activeColor="#FFC300" scroll/>
			</view>
			<view class="main">
				<view class="content" @click="goUrl('/point/goodDetail?activity_item_id='+item.activity_item_id,2)" v-for="(item,index) in goodsList" :key="index">
					<image :src="toImgSize(item.product_image,300)" mode="aspectFill"/>
					<view class="name">{{item.product_item_name}}</view>
					<view class="price">{{item.activity_points_num}}积分<text v-if="item.activity_item_price>0">+{{item.activity_item_price}}元</text></view>
					<view class="number">已兑{{item.activity_part_num}}件</view>
				</view>
			</view>
			<view v-if="records==0" class="empty">
				<image src="/static/icon/good5.png"/>
				<view>暂无任何商品~</view>
			</view>
		</view>
		<view class="historyBox" v-if="type==2">
			<!-- #ifndef MP-WEIXIN -->
			<uni-nav-bar title="兑换记录"/>
			<!-- #endif -->
			<view class="main">
				<view class="content" @click="jump('/point/orderDetail?order_id='+item.order_id)" v-for='(item,index) in history' :key="index">
					<view v-for='(item2,index2) in item.item' :key="index2">
						<view class="time">{{item2.order_item_time}}</view>
						<view class="bottom">
							<view class="left">
								<image :src="toImgSize(item2.order_item_image)" mode="aspectFill"/>
								<view class="info">
									<view class="name">{{item2.item_name}}</view>
									<view class="number">x{{item2.order_item_quantity}}</view> 
								</view>
							</view>
							<view class="right">
								<view class="point">-{{item2.order_item_points_fee}}积分<uni-icons type="forward" size="16"/></view>
								<view class="state" v-if="item.order_state_id==2010">待付款</view>
								<view class="state" v-if="item.order_state_id==2020||item.order_state_id==2030">待发货</view>
								<view class="state" v-if="item.order_state_id==2040">待收货</view>
								<view class="state" v-if="item.order_state_id==2060">已完成</view>
							</view>
						</view>
					</view>
				</view>
			</view>
			<uni-load-more :status="more" v-if="hisRecords>0" />
			<view v-if="hisRecords==0" class="empty">
				<image src="/static/icon/yue3.png" mode="aspectFit" />
				<view>暂无记录</view>
			</view>
		</view>

		<view class="bottomContainer">
			<view class="left" @click="changeItem(1)">
				<image src="/static/icon/point_index1.png" v-if="type==2" mode="aspectFit" />
				<image src="/static/icon/point_index2.png" v-if="type==1" mode="aspectFit" />
				<view :class="type==1?'active':''">积分中心</view>
			</view>
			<view class="right" @click="changeItem(2)">
				<image src="/static/icon/point_history1.png" v-if="type==1" mode="aspectFit" />
				<image src="/static/icon/point_history2.png" v-if="type==2" mode="aspectFit" />
				<view :class="type==2?'active':''">兑换记录</view>
			</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				type:1,
				current: 0,
				cateList:[],
				items:[],
				show:false,
				point:0,//个人积分
				goodsList:[],
				category_id:'',
				page:1,
				total:1,
				records:1,
				history:[],
				historyTotal:1,
				historyPage:1,
				historyRecords:1,
				open:false,//是否展开
				rule:[],
				bgImg1:'',
				bgImg2:'',
				hisRecords:1,
				more:'',
				rows:10
			};
		},
		methods: {
			changeOpen(){
				if(this.open==1){
					this.open=0
				}else{
					this.open=1
				}
			},
			goUrl(url,type) {
				this.open=0
				if(type==1){
					this.navTo(url)
				}else{
					this.jump(url)
				}
			},
			getHistory() {
				this.more='loading'
				this.$get('/index.php?ctl=User_Order&met=lists&typ=json',{
					page:this.historyPage,
					cart_type_id:2,
					rows:this.rows
				})
				.then(res => {
					if(res.status==200){
						this.historyRecords=res.data.records
						this.historyTotal=res.data.total
						this.history=this.history.concat(res.data.items)
						this.hisRecords=this.history.length
						if (this.historyPage == this.historyTotal) {
							this.more = "no"
						} else {
							this.more = "more"
						}
					}else{
						this.toast(res.msg)
						if(res.msg=='需要登录'){
							this.$logout('/index/login')
						}
					}
				})
			},
			change(e) {
				this.open=0
				this.current = e
				this.category_id=this.cateList[e].category_id
				this.goodsList=[]
				this.page=1
				this.getList()
			},
			changeItem(e) {
				this.open=0
				if(e==2&!this.$state.hasLogin){
					this.jump("/index/login")
				}else{
					if (this.type!==e) {
						this.type=e
						if(e==2&this.history.length==0){
							this.getHistory()
						}
					}
				}
			},
			getList(){
				this.$get('index.php?ctl=Point&met=index&typ=json',{
					category_id:this.category_id,
					page:this.page
				})
				.then(res => {
					if(this.$state.hasLogin){
						this.point = res.data.user_points
					}
					var cateList = res.data.category
					if(this.items.length==0){
						for (var i in cateList) {
							this.cateList.push(cateList[i])
							this.items.push(cateList[i].category_name)
						}
					}
					this.show = true
					if(this.category_id==''){
						this.category_id=this.cateList[0].category_id
						this.getList()
					}else{
						this.goodsList = this.goodsList.concat(res.data.product_rows)
						this.records=res.data.product_rows.length
						this.total=res.data.total
					}
				})
			},
			getRule(){
				this.$get('index.php?ctl=index&met=points_rule&typ=json')
				.then(res => {
					this.rule=res.data
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total&this.type==1) {
				this.page++
				this.getList()
			}
			if (this.historyPage < this.historyTotal&this.type==2) {
				this.historyPage++
				this.getHistory()
			}
		},
		onLoad(){
			this.getList()
			this.getRule()
			this.bgImg1=this.staticPath+'/static/icon/background10.png'
			this.bgImg2=this.staticPath+'/static/icon/background11.png'
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	.container {
		padding:0 0 100upx 0;
		.indexBox {
			.topBox{
				position: relative;
				max-width: 750upx;
				height: 438upx;
				/* #ifndef MP-WEIXIN */
				margin: -80upx 0 0 0;
				/* #endif */
				.box {
					padding: 70upx 0 0 40upx;
					box-sizing: border-box;
					font-size: 28upx;
					position: absolute;
					top:50upx;
					view:last-child {
						display: flex;
						align-items: center;
						font-size: 64upx;
						font-weight: bold;
					}
				}
			}
			
			.cardBox{
				overflow: hidden;
				margin: -160upx 0 0 0;
				position: relative;
				max-width: 750upx;
				height: 90upx;
				.background3{
					z-index: 0;
					position: absolute;
					top:0;
					width: 100%;
					height: 576upx;
				}
				.content{
					z-index: 10;
					width:100%;
					position: absolute;
					color: #EEBD75;
					.title{
						padding: 0 0 0 80upx;
						height: 90upx;
						font-size: 32upx;
						font-weight: bold;
						display: flex;
						align-items: center;
						justify-content: space-between;
						view:last-child{
							height: 90upx;
							line-height: 90upx;
							width: 200upx;
							text-align: center;
							image{
								height: 24upx;
								width: 24upx;
								transition: all ease-in-out 0.1s;
							}
							.img{
								transform: rotate(180deg);
								transition: all ease-in-out 0.3s;
							}
						}
					}
					.sub{
						padding: 0 80upx 0 80upx;
						height: 110upx;
						display: flex;
						align-items: center;
						image{
							height: 50upx;
							width: 50upx;
							margin: 0 40upx 0 0;
						}
						.right{
							font-size: 28upx;
							view:last-child{
								color: #fff;
								font-size: 20upx;
							}
						}
					}
				}
			}
			.cardBox1{
				height: 576upx;
				transition:height 0.2s;
				-moz-transition:height 0.2s; /* Firefox 4 */
				-webkit-transition:height 0.2s; /* Safari and Chrome */
				-o-transition:height 0.2s; /* Opera */
			}
			.cardBox2{
				height: 90upx;
				transition:height 0.2s;
				-moz-transition:height 0.2s; /* Firefox 4 */
				-webkit-transition:height 0.2s; /* Safari and Chrome */
				-o-transition:height 0.2s; /* Opera */
			}
			.other{
				width: 100%;
				height: 42upx;
				margin: -30upx 0 0 0;
				image{
					width: 100%;;
					height: 42upx;
				}
			}
			
			.tabLine{
				 background-color: #fff;
				 padding: 0 0 10upx 0;
				 position: sticky;
				 /* #ifndef MP-WEIXIN */
				  top:79upx;
				 /* #endif */
				/* #ifdef MP-WEIXIN */
				 top:0;
				/* #endif */
				 z-index: 10;
			}
			.main {
				margin: -2upx 0 0 0;
				background-color: #F8F8F8;
				display: flex;
				flex-wrap: wrap;
				padding: 20upx 20upx 0;
				justify-content: space-between;
				.content {
					background-color: #fff;
					border-radius: 10upx;
					height: 500upx;
					font-size: 28upx;
					margin-bottom: 20upx;
					width: 342upx;

					image {
						border-radius: 10upx 10upx 0 0;
						width: 342upx;
						height: 332upx;
					}

					.name {
						margin: 10upx 0 12upx 16upx;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
					}

					.price {
						margin: 0 0 4upx 16upx;
						color: #FFC300;
					}

					.number {
						margin: 0 0 0 16upx;
						font-size: 22upx;
						color: #999;
					}
				}
			}
			.empty {
				background-color: #F8F8F8;
				text-align: center;
				padding: 200upx 0 400upx 0;
				font-size: 28upx;
				image {
					width: 74upx;
					height: 82upx;
					margin: 0 0 20upx;
				}
			}
		}
		.historyBox{
			.main{
				/* #ifndef APP-PLUS */
				margin: 0 20upx 0;
				/* #endif */
				/* #ifndef APP-PLUS */
				margin: 20upx 20upx 0;
				/* #endif */
				.content{
					margin: 0 0 22upx 0;
					padding: 20upx 22upx 0 26upx;
					box-sizing: border-box;
					height: 188upx;
					border-radius: 10upx;
					background-color: #fff;
					.time{
						font-size: 24upx;
						color: #ccc;
					}
					.bottom{
						margin:20upx 0 0 0;
						display: flex;
						justify-content: space-between;
						font-size: 26upx;
						.left{
							display: flex;
							image{
								margin:0 20upx 0 0;
								width: 80upx;
								height: 80upx;
								border-radius: 50%;
							}
							.info{
								width: 400upx;
								.name{
									height: 40upx;
									font-size: 28upx;
									overflow: hidden;
									display: -webkit-box;
									-webkit-line-clamp: 1;
									-webkit-box-orient: vertical;
								}
								.number{
									color: #999999;
								}
							}
						}
						.right{
							.point{
								height: 40upx;
								image{
									margin: 0 0 0 10upx;
									width: 14upx;
									height: 20upx;
								}
							}
							.state{
								margin: 0 20upx 0 0;
								text-align: right;
								color: #FFC300;
							}
						}
					}
				}
			}
			.empty {
				background-color: #F8F8F8;
				text-align: center;
				padding: 300upx 0 400upx 0;
				image {
					width: 96upx;
					height: 80upx;
				}
				view {
					margin: 20upx 0 12upx;
					font-size: 28upx;
					font-weight: bold;
				}
			}
		}
		.bottomContainer {
			position: fixed;
			background-color: #fff;
			bottom: 0;
			height: 100upx;
			display: flex;
			left: 0;
			right: 0;
			margin: 0 auto;
			.left,.right {
				width: 50%;
				text-align: center;
				image {
					margin: 10upx 0 6upx 0;
					height: 48upx;
					width: 48upx;
				}
				view {
					margin: -10upx 0 0 0;
					font-size: 20upx;
				}
				.active {
					color: #FFC300;
				}
			}
		}
	}	
</style>
