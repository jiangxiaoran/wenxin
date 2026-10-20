<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="佣金收入" backgroundColor="linear-gradient(90deg, #FF6C65 0%, #FD2D28 100%)" color="#fff"/>
		<!-- #endif -->
		<view class="main">
			<view class="topBox">
				<view class="shangBox">
					<view class="title">可提现(元)</view>
					<view class="money">{{detail.withdraw_amount||0}}<view class="xzwBtn" @click="navTo('/distribution/withdraw')">立即提现</view></view>
				</view>
				<view class="xiaBox">
					<view class="cont">
						<view>今日收益(元)</view>
						<view>{{detail.today_amount_sum||0}}</view>
						<view>昨日收益<text>{{detail.yesterday_amount_sum||0}}</text></view>
					</view>
					<view class="cont">
						<view>本月收益(元)</view>
						<view>{{detail.month_amount_sum||0}}</view>
						<view>上月收益<text>{{detail.last_month_amount_sum||0}}</text></view>
					</view>
					<view class="cont">
						<view>总收益(元)</view>
						<view>{{detail.amount_sum}}</view>
					</view>
				</view>
			</view>
			<view class="selectBox">
				<view class="selectBoxIn">
					<view :class="{active:current==0}" @click="change(0)">全部</view>
					<view :class="{active:current==1}" @click="change(1)">今日</view>
					<view :class="{active:current==2}" @click="change(2)">昨日</view>
					<view :class="{active:current==3}" @click="change(3)">{{time}}</view>
				</view>
			</view>
			<view class="listBox">
				<view class="cont" v-for="(item,index) in list" :key="index">
					<view class="xzw_word1">{{item.record_title}}</view>
					<view><text>{{item.settle_time}}</text>{{item.record_money}}</view>
				</view>
			</view>
			<uni-load-more :status="more" v-if="records>0"/>
			<view v-if="records==0" class="emptyBox">
				<image src="/static/icon/empty2.png"/>
				<view>这里空空的~</view>
			</view>
		</view>
		<uni-calendar ref="calendar" :range="true" :insert="false"  :showMonth="false" :start-date="startDate" :end-date="endDate" :startMonth="startMonth" :endMonth="endMonth"  @confirm="confirm" backgroundColor="#fff"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				current:0,
				page:1,
				records:1,
				more:'',
				list:[],
				detail:{},
				start:'',
				startDate:'',
				startMonth:'',
				end:'',
				endDate:'',
				endMonth:'',
				time:'自定义'
			}
		},
		methods: {
			confirm(e){
				if(e.range.before!==''&e.range.after!==''){
					this.current=3
					this.start=e.range.data[0]
					this.end=e.range.data[e.range.data.length-1]
					
					this.$refs.calendar.close()
					this.time=this.start.replace(/-/g,'/')+'-'+this.end.replace(/-/g,'/')
					this.getList()
				}else{
					this.toast('请选择要查询的日期范围')
				}
			},
			change(e){
				if(e==3){
					this.$refs.calendar.open()
				}else{
					this.time="自定义"
					this.current=e
					this.list=[]
					this.page=1
					this.records=1
					this.getList()
				}
			},
			getUserInfo() {
				this.$get('index.php?ctl=Micro_Store&met=getMicroStoreInfo&typ=json',{
					user_id:this.$state.userInfo.user_id
				}).then(res => {
					if(res.status==200){
						this.start=res.data.micro.store_time.slice(0,10)
						this.startMonth=res.data.micro.store_time.slice(0,7)
						this.startDate=res.data.micro.store_time.slice(0,10)
					}else{
						this.toast(res.msg)
					}
				})
			},
			getList(){
				this.more="loading"
				var data={
					page:this.page,
					current:this.current
				}
				if(this.current==1){
					data.date="today"
				}else if(this.current==2){
					data.date="yesterday"
				}else if(this.current==3){
					data.start_date=this.start  
					data.end_date=this.end
				}else{
					data=data
				}
				this.$get('index.php?ctl=Micro_Store&met=recordLists&typ=json',
					data
				).then(res => {
					if(res.status==200){
						this.list=res.data.items
						this.detail=res.data
						this.records=res.data.records
						this.total=res.data.total
						if(this.page<this.total||this.total==0){
							this.more="more"
						}else{
							this.more="no"
						}
					}else{
						this.toast(res.msg)
					}
				})
			}
		},
		onReachBottom() {
			if (this.page < this.total) {
				this.page++
				this.getList()
			}
		},
		onLoad() {
			if(this.$state.hasLogin){
				this.getList()
				this.getUserInfo()
				this.end=this.changeTime().time.slice(0,10)
				this.endMonth=this.changeTime().time.slice(0,7)
				this.endDate=this.changeTime().time.slice(0,10)
			}else{
				this.jump('index/login')
			}
		}
	}
</script>

<style lang="scss">
	.container{
		.main{
			.topBox{
				background: linear-gradient(90deg, #FF6C65 0%, #FD2D28 100%);
				color: #fff;
				.shangBox{
					border-bottom: 1upx solid  rgba(255,255,255,0.5);
					height: 220upx;
					padding: 0 44upx;
					.title{
						font-size: 28upx;
						opacity: 0.9;
						padding: 20upx 0 10upx;
					}
					.money{
						display: flex;
						align-items: center;
						justify-content: space-between;
						font-size: 66upx;
						.xzwBtn{
							border: 2upx solid #fff;
							width: 192upx;
							height: 60upx;
							border-radius: 43upx;
							font-size: 26upx;
							opacity: 0.9;
						}
					}
				}
				.xiaBox{
					height: 230upx;
					display: flex;
					justify-content: space-between;
					padding: 42upx 44upx 0;
					box-sizing: border-box;
					.cont{
						view:nth-child(1){
							font-size: 28upx;
							opacity: 0.9;
						}
						view:nth-child(2){
							font-size: 42upx;
							margin: 4upx 0 10upx;
						}
						view:nth-child(3){
							font-size: 24upx;
							opacity: 0.9;
						}
					}
				}
			}
			.selectBox{
				display: flex;
				align-items: center;
				justify-content: space-between;
				height: 104upx;
				padding: 0 20upx;
				position: sticky;
				top:80upx;
				background-color: #f8f8f8;
				/* #ifdef APP-PLUS */
				top:calc(80upx + var(--status-bar-height));
				/* #endif */
				.selectBoxIn{
					height: 104upx;
					font-size: 26upx;
					display: flex;
					align-items: center;
					width: 100%;
					view{
						min-width: 130upx;
						max-width: 300upx;
						&.active{
							color: #E63636;
						}
					}
				}
			}
			.listBox{
				background: #fff;
				.cont{
					height: 142upx;
					padding: 25upx 20upx;
					font-size: 28upx;
					border-bottom: 1upx solid #eee;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					box-sizing: border-box;
					&:last-child{
						border: none;
					}
					view:nth-child(2){
						display: flex;
						align-items: center;
						justify-content: space-between;
						font-size: 26upx;
						margin-top: 8upx;
						color: #FFAA00;
						text{
							color: #999;
						}
					}
				}
			}
			.emptyBox {
				text-align: center;
				font-size: 28upx;
				image {
					width: 280upx;
					height: 184upx;
					margin: 200upx 0 16upx;
				}
			}
		}
	}
</style>
