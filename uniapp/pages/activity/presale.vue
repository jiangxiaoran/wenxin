<template>
	<view class='container'>
		<view class="headerBox" :style="{backgroundImage:'url(' + bgImg + ')'}">
			<view class="searchBox">
				<!-- #ifndef MP-WEIXIN -->
				<view class="left" @click="goback()">
					<uni-icons type="back" size="20" color="#fff"/><view>预售</view>
				</view>
				<!-- #endif -->
				<view class="center">
					<uni-icons type="search" color="#fff"/>
					<input type="text" placeholder="请输入关键字" v-model="keyword" @confirm="getList(2)" placeholder-style="color:#fff">
					<text v-if="keyword!=''" @click="getList(2)" class="xzwBtn">搜索</text>
				</view>
				<uni-icons type="more-filled" size="20" @click="$refs.topPopup.open()" class="more" color="#fff" v-if="keyword==''"/>
			</view>
			<view class="tabBox" v-if="show">
				<xzw-tab v-model="current" :tabs="tabs" @change="changeCate"  lineColor="#fff"  scroll bgColor="transparent" color="#fff" activeColor="#fff" activeFontSize="30upx"/>
				<view class="right"  @click="openPop()">
					<uni-icons :type="!cateShow?'bars':'arrowdown'" color="#fff" :size="!cateShow?'20':'16'"/>
				</view>
			</view>
		</view>
		<view class="bgBox" :style="{backgroundImage:'url(' + bgImg + ')'}" v-if="records>1"></view>
		<view class="main">
			<view class="good" v-for="(item,index) in list" :key="index" @click="jump('/goods/detail?item_id='+item.item_id)" v-if="item.product_unit_price">
				<view class="left">
					<image :src="toImgSize(item.product_image,200)" mode="aspectFill"/>
				</view>
				<view class="right">
					<view class="xzw_word2">{{item.product_name}}</view>
					<view class="time" v-if="item.preWord!='已结束'">
						倒计时：<uni-countdown @timeup="getList(2)" color="#C634DB" :showDay="item.day>0?true:false" background-color="#F9EBFB" :day="item.day" :hour="item.hour" :minute="item.minute" :second="item.second" splitor-color="#C634DB"/>
					</view>
					<view class="bottom">
						<view class="price">
							<view>¥<text>{{item.product_unit_price.toFixed(2).split('.')[0]}}</text>.{{item.product_unit_price.toFixed(2).split('.')[1]}}</view>
							<text class="gray">¥{{item.product_market_price}}</text>
						</view>
						<view class="status text_center">{{item.preWord}}</view>
					</view>
				</view>
			</view>
		</view>
		<uni-load-more :status="more" v-if="records>0"/>
		<view class="emptyBox" v-if="records==0">
			<image src="/static/icon/good7.png" mode="heightFix"/>
			<view>这里空空的~</view>
		</view>
		<xzw-fastJump ref="topPopup"/>
		<uni-popup type="top" ref="catePopup" @change="popChange">
			<view class="catePopup">
				<view class="xzwBtn" :class="{active:current==index}" v-for="(item,index) in tabs" :key="index" @click="changeItem(index)">{{item.toString().slice(0,5)}}</view>
			</view>
		</uni-popup>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				keyword:'',
				page:1,
				records:-1,
				more:'',
				tabs: ['全部'],
				tabsArr:[],
				current:0,
				cateShow:false,
				cate_id:'',
				show:false,
				bgImg:''
			};
		},
		methods: {
			openPop(){
				if(this.cateShow){
					this.$refs.catePopup.close()
					this.cateShow=false
				}else{
					this.$refs.catePopup.open()
					this.cateShow=true
				}
			},
			popChange(e){
				if(!e.show){
					this.cateShow=false
				}
			},
			changeCate(e){
				this.cate_id=this.tabsArr[e].id
				this.current=e
				this.getList(2)
			},
			changeItem(e){
				this.current=e
				this.cateShow=false
				this.$refs.catePopup.close()
				this.cate_id=this.tabsArr[e].id
				this.getList(2)
			},
			getList(type) {
				if(type==2){
					this.records=1
					this.page=1
					this.list=[]
				}
				this.more = 'loading'
				this.$get('index.php?ctl=Activity&met=preSale&typ=json',{
					keyword:this.keyword,
					page:this.page,
					category_id:this.cate_id,
					rows:10
				}).then(res => {
					if(res.status==200){
						if(res.data.items){
							var now=this.newDate()
							for(var i in res.data.items){
									
								if(res.data.items[i].activity_rule){
									var hot_starttime=this.newDate(res.data.items[i].activity_rule.balance_starttime)
									var hot_endtime=this.newDate(res.data.items[i].activity_rule.balance_endtime)
									
									var pre_starttime=this.newDate(res.data.items[i].activity_rule.pre_starttime)
									var pre_endtime=this.newDate(res.data.items[i].activity_rule.pre_endtime)
									
									var balance_starttime=this.newDate(res.data.items[i].activity_rule.balance_starttime)
									var balance_endtime=this.newDate(res.data.items[i].activity_rule.balance_endtime)
									if(now<pre_starttime){
										res.data.items[i].preWord='即将开始'
										var time=this.computeTime(now,pre_starttime,2)
										res.data.items[i].day=time.d
										res.data.items[i].hour=time.h2
										res.data.items[i].minute=time.m2
										res.data.items[i].second=time.s2
									}else if(now>=pre_starttime&&now<pre_endtime){
										res.data.items[i].preWord='付定金'
										var time=this.computeTime(now,pre_endtime,2)
										res.data.items[i].day=time.d
										res.data.items[i].hour=time.h2
										res.data.items[i].minute=time.m2
										res.data.items[i].second=time.s2
									}else if(now>=pre_endtime&&now<balance_starttime){
										res.data.items[i].preWord='等待付尾款'
										var time=this.computeTime(now,balance_starttime,2)
										res.data.items[i].day=time.d
										res.data.items[i].hour=time.h2
										res.data.items[i].minute=time.m2
										res.data.items[i].second=time.s2
									}else if(now>=balance_starttime&&now<balance_endtime){
										res.data.items[i].preWord='付尾款'
										var time=this.computeTime(now,balance_endtime,2)
										res.data.items[i].day=time.d
										res.data.items[i].hour=time.h2
										res.data.items[i].minute=time.m2
										res.data.items[i].second=time.s2
									}else{
										res.data.items[i].preWord='已结束'
									}
								}
							}
							if(type==1||type==3){
								this.list=this.list.concat(res.data.items)
								if(type==1){
									for(var i in res.data.category){
										this.tabs.push(res.data.category[i].name)
									}
									this.tabsArr.push({id:'',name:'全部'})
									this.tabsArr=this.tabsArr.concat(res.data.category)
								}
							}else{
								this.list=res.data.items
							}
							this.records=res.data.records
							if(res.data.items.length==0){
								this.records=0
							}
							this.show=true
							if (this.page <this.records/10) {
								this.more = "more"
							} else {
								this.more = "noMore"
							}
						}
					}
				})
			}
		},
		onReachBottom() {
			if (this.page < this.records/10) {
				this.page++
				this.getList(3)
			}
		},
		onLoad(e) {
			this.bgImg=this.staticPath+'/static/shop/presale_bg1.png'
			this.getList(1)
		}
	}
</script>
<style lang="scss">
	$purple:#CF14F3;
	.container{
		padding: 220upx 0 0;
		/* #ifdef APP-PLUS */
		padding-top: calc(220upx + var(--status-bar-height));
		/* #endif */
		.bgBox{
			position: fixed;
			top: 0;
			width: 750upx;
			background:$purple;
			height: 382upx;
			border-radius: 0 0 76upx 76upx;
			z-index: -1;
			background-size: 100% 100%;
			background-repeat: no-repeat;
		}
		.headerBox{
			position: fixed;
			top: 0;
			width: 750upx;
			background: $purple;
			height: 200upx;
			z-index: 400;
			background-size: 100% auto;
			background-repeat: no-repeat;
			/* #ifdef APP-PLUS */
			padding-top: var(--status-bar-height);
			/* #endif */
			.searchBox{
				width: 100%;
				height: 100upx;
				display: flex;
				align-items: center;
				justify-content: space-between;
				align-items: center;
				padding: 0 26upx 0 10upx;
				box-sizing: border-box;
				.left{
					color: #fff;
					display: flex;
					align-items: center;
					margin-right: 10upx;
					view{
						font-style: italic;
					}
				}
				.center {
					display: flex;
					align-items: center;
					background-color: #E481F0;
					height: 64upx;
					border-radius: 34upx;
					flex:1;
					margin: 0 10upx;
					padding: 0 10upx 0 24upx;
					box-sizing: border-box;
					position: relative;
					.uni-icons {
						margin: 0 14upx 0 0;
					}
					input {
						height: 64upx;
						font-size: 24upx;
						flex:1;
						color: #fff;
					}
					.xzwBtn{
						background-color: $purple;
						position: absolute;
						top:50%;
						right:6upx;
						color: #fff;
						transform: translateY(-50%);
						width: 120upx;
						height: 60upx;
						color: #fff;
						font-size: 24upx;
						border-radius: 30upx;
					}
				}
			}
			.tabBox {
				width: 100%;
				display: flex;
				align-items: center;
				justify-content: space-between;
				height: 100upx;
				.tabLine{
					width:685upx;
				}
				.right{
					width: 75upx;
					text-align: center;
				}
			}
		}
		.main{
			.good{
				display: flex;
				align-items: center;
				background-color: #fff;
				margin: 0 20upx 18upx;
				border-radius: 20upx;
				padding: 24upx;
				box-shadow: 0 4upx 16upx 0 rgba(0,0,0,0.05);
				.left{
					width: 200upx;
					height: 200upx;
					position: relative;
					margin-right: 20upx;
					image{
						width: 200upx;
						height: 200upx;
						border-radius: 10upx;
					}
				}
				.right{
					flex:1;
					font-size: 28upx;
					height: 195upx;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					.time{
						display: flex;
						align-items: center;
						color: #C32BDE;
						font-size: 24upx;
					}
					.bottom{
						display: flex;
						align-items: center;
						justify-content: space-between;
						.price{
							view{
								font-size: 24upx;
								color:$redColor;
								display: inline-block;
								text{
									font-size: 32upx;
								}
							}
							.gray{
								color: #999;
								font-size: 20upx;
								text-decoration: line-through;
								margin-left: 10upx;
							}
						}
						.status{
							width: 140upx;
							height: 50upx;
							background: linear-gradient(270deg, #E356F1 0%, #C32BDE 100%);
							border-radius: 10upx;
							font-size: 24upx;
							color: #fff;
						}
					}
				}
			}
		}
		.emptyBox{
			text-align: center;
			font-size: 28upx;
			color: #666;
			image{
				margin:40% 0 20upx;
				width: 140upx;
				height: 140upx;
			}
		}
		.catePopup{
			width: 100%;
			padding: 220upx 30upx 0;
			/* #ifdef APP-PLUS */
			padding-top: calc(220upx + var(--status-bar-height));
			/* #endif */
			box-sizing: border-box;
			display: flex;
			flex-wrap: wrap;
			background-color: #fff;
			.xzwBtn{
				width: 156upx;
				height: 72upx;
				border-radius: 8upx;
				background: #f2f2f2;
				border: 1upx solid #f2f2f2;
				margin: 0 22upx 32upx 0;
				font-size: 26upx;
			}
			.xzwBtn:nth-child(4n){
				margin: 0 0 32upx;
			}
			.active{
				color: #E356F1;
				background: #f7e0ff;
				border: 1upx solid #E356F1;
			}
		}
	}
</style>
