<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="我的白条" backgroundColor="#ffaa00" color="#fff" :default="false" @clickLeft="jump('/user/user')"/>
		<!-- #endif -->
		<view class="main" v-if="show==1">
			<view class="topBox">
				<view class="person">
					<image :src="userInfo.avator" mode="aspectFill"/>
					<view class="info">
						<view>可用额度：¥{{info.avaiablelimit||0}}</view>
						<view>总额度：¥{{info.cashlimit||0}}</view>
					</view>
				</view>
				<view class="other">
					<view class="cont">
						<view>¥{{info.rates||0}}/天</view>
						<view>利率</view>
					</view>
					<view class="cont">
						<view>{{info.usedlimitlabel}}</view>
						<view>我的账单</view>
					</view>
					<view class="cont">
						<view>{{info.statuslabel}}</view>
						<view>状态</view>
					</view>
				</view>
			</view>
			<xzw-tab v-model="current" :tabs="items" @change="change" activeColor="#ffaa00" color="#333" bgColor="#f8f8f8" lineColor="#ffaa00"/>
			<view class="listBox">
				<view v-if="current==0" class="content" v-for="(item,index) in details" :key="index">
					<view class="top">
						<view class="title">{{item.record_title}}</view>
						<view class="money">{{item.record_total}}</view>
					</view>
					<view class="bottom">
						<view class="time">{{item.record_time}}</view>
						<view class="desc">{{item.statuslabel}}</view>
					</view>
				</view>
				<view v-if="current==1" class="content" v-for="(item,index) in bills" :key="index" @click="navTo('/note/detail?id='+item.id)">
					<view class="top">
						<view class="title">{{item.record_title}}</view>
						<view class="money">{{item.record_total}}</view>
					</view>
					<view class="bottom">
						<view class="time">{{item.record_time}}</view>
						<view class="desc">{{item.repaystatuslabel}}</view>
					</view>
				</view>
				<view v-if="current==2" class="content" v-for="(item,index) in returns" :key="index">
					<view class="top">
						<view class="title">{{item.record_title}}</view>
						<view class="money">{{item.record_total}}</view>
					</view>
					<view class="bottom">
						<view class="time">{{item.record_time}}</view>
						<view class="desc">{{item.statuslabel}}</view>
					</view>
				</view>
			
				<view v-if="current==0&records1==0" class="empty">
					<image src="/static/icon/yue3.png"/>
					<view>您还没有充值记录</view>
				</view>
				<view v-if="current==1&records2==0" class="empty">
					<image src="/static/icon/yue3.png"/>
					<view>您还没有提现记录</view>
				</view>
				<view v-if="current==2&records3==0" class="empty">
					<image src="/static/icon/yue3.png"/>
					<view>您还没有交易记录</view>
				</view>
				<uni-load-more :status="more" v-if="current==0&records1>0"/>
				<uni-load-more :status="more" v-if="current==1&records2>0"/>
				<uni-load-more :status="more" v-if="current==2&records3>0"/>
			</view>
		</view>
		<view class="emptyBox" v-if="show>1">
			<view class="tip">{{show==2?'您还没有申请白条~':show==3?'平台审核中':show==4?'审核不通过':'白条已关闭, 您可以联系平台客服'}}</view>
			<view class="xzwBtn" @click="navTo('/note/apply')" v-if="show!=5">{{show==2?'立即申请':'查看'}}</view>
			<view class="xzwBtn" @click="navTo('/user/chat?user_id=10001&user_nickname=平台客服')" v-if="show==5">联系平台</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				userInfo:{},
				info:{},
				current:0,
				items:['白条明细','白条账单','还款记录'],
				details:[],
				bills:[],
				returns:[],
				records1: 1,
				records2: 1,
				records3: 1,
				page1: 1,
				page2: 1,
				page3: 1,
				total1: 1,
				total2: 1,
				total3: 1,
				show:0,
				more:''
			};
		},
		methods:{
			change(e) {
				this.current = e
				if (this.current == 0&this.details=='') {
					this.getDetail()
				} 
				if (this.current == 1&this.bills=='') {
					this.getBill()
				} 
				if (this.current == 2&this.returns=='') {
					this.getReteun()
				}
			},
			getInfo(){
				this.$post('index.php?ctl=User_Baitiao&met=index&typ=json')
				.then(res => {
					if(res.status==200){
						this.info=res.data.baitiaoInfo
						this.show=1
						this.getDetail()
					}else if(res.status==400){
						this.show=2
					}else if(res.status==401){
						this.show=3
					}else if(res.status==402){
						this.show=4
					}else if(res.status==403){
						this.show=5
					}else{
						this.taost(res.msg)
					}
				})
			},
			getDetail() {
				this.more="loading"
				this.$get('index.php?ctl=User_Baitiao&met=consumeRecord&typ=json', {
					page: this.page1
				}).then(res => {
					this.total1 = res.data.total
					this.records1 = res.data.records
					this.details = this.details.concat(res.data.items)
					if (this.page1 == this.total1||this.total1==0) {
						this.more = "noMore"
					} else {
						this.more = "more"
					}
				})
			},
			getBill() {
				this.more="loading"
				this.$get('index.php?ctl=User_Baitiao&met=baibillRecord&typ=json', {
					page: this.page2
				}).then(res => {
					this.total2 = res.data.total
					this.records2 = res.data.records
					this.bills = this.bills.concat(res.data.items)
					if (this.page2 == this.total2||this.total2==0) {
						this.more = "noMore"
					} else {
						this.more = "more"
					}
				})
			},
			getReteun() {
				this.more="loading"
				this.$get('index.php?ctl=User_Baitiao&met=repaysRecord&typ=json', {
					page: this.page3
				}).then(res => {
					this.total3 = res.data.total
					this.records3 = res.data.records
					this.returns = this.returns.concat(res.data.items)
					if (this.page3 == this.total3||this.total3==0) {
						this.more = "noMore"
					} else {
						this.more = "more"
					}
				})
			}
		},
		onReachBottom() {
			if (this.page1 < this.total1&this.current==0) {
				this.page1++
				this.getDetail()
			}
			if (this.page2 < this.total2&this.current==1) {
				this.page2++
				this.getBill()
			}
			if (this.page3 < this.total3&this.current==2) {
				this.page3++
				this.getReteun()
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.userInfo=this.$state.userInfo
				this.getInfo()
			}
		}
	}
</script>

<style lang="scss">
	.container{
		.topBox{
			background-color: #ffaa00;
			color: #fff;
			height: 280upx;
			padding: 30upx 0;
			box-sizing: border-box;
			.person{
				display: flex;
				align-items: center;
				padding: 0 30upx;
				image{
					height: 100upx;
					width: 100upx;
					border-radius: 50%;
					margin-right: 20upx;
				}
				.info{
					font-size: 28upx;
					font-weight: bold;
					view:nth-child(2){
						opacity: 0.8;
						font-size: 24upx;
						margin: 10upx 0 0;
						font-weight: normal;
					}
				}
			}
			.other{
				margin-top:30upx;
				display: flex;
				justify-content: space-evenly;
				.cont{
					font-size: 28upx;
					width: 100%;
					text-align: center;
					font-weight: bold;
					view:nth-child(2){
						opacity: 0.8;
						font-size: 24upx;
						margin: 10upx 0 0;
						font-weight: normal;
					}
				}
			}
		}
		.tabLine{
			padding-bottom: 10upx;
		}
		.listBox {
			.content {
				margin: 0 20upx 30upx;
				padding: 32upx;
				box-sizing: border-box;
				border-radius: 10upx;
				background-color: #fff;
				.top{
					display: flex;
					align-items: center;
					justify-content: space-between;
					font-size: 28upx;
					.money{
						color: #FFAA00;
						font-size: 32upx;
						font-weight: bold;
					}
				}
		
				.bottom {
					margin: 10upx 0 0 0;
					font-size: 24upx;
					display: flex;
					align-items: center;
					justify-content: space-between;
					.time {
						color: #666;
					}
					.desc{
						color: #999999;
					}
				}
			}
			.empty {
				margin: 200upx 0 0 0;
				text-align: center;
		
				image {
					height: 80upx;
					width: 96upx;
				}
		
				view {
					margin: 22upx 0 0 0;
					color: #999999;
					font-size: 24upx;
				}
			}
		}
		.emptyBox{
			text-align: center;
			font-size: 28upx;
			margin: 55% 0 0;
			.xzwBtn{
				margin: 30upx auto 0;
				width: 180upx;
				height: 60upx;
				border-radius: 14upx;
				background-color: #fa0;
				color: #fff;
			}
		}
	}
</style>
