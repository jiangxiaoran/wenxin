<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="积分记录" backgroundColor="linear-gradient(90deg, #ffc300 0%, #ffa940 100%)" color="#fff"/>
		<!-- #endif -->
		<view class="headerBox">
			<view class="number">{{point}}</view>
			<view class="option" @click="open=true">{{text}}<image src='/static/icon/sanjiao.png'/></view>
		</view>
		
		<view class="main">
			<view class="header">
				<view>本月获取<text class="red">{{month_in}}</text></view>
				<view>使用<text>{{month_out}}</text></view>
			</view>
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="first">
					<view>{{item.points_type_desc}}</view>
					<view>{{item.points_log_points}}</view>
				</view>
				<view class="second">
					<view>{{item.points_log_time}}</view>
				</view>
			</view>
		</view>
		<view class="centerPopup" v-if="open">
			<view @click="change(1)">全部</view>
			<view @click="change(2)">获取</view>
			<view @click="change(3)">使用</view>
		</view>
		<uni-load-more :status="more" v-if="records>0"/>
		<view class="mask" @click="open=false" v-if="open"  @touchmove.prevent></view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				type:'',
				text:'全部',
				open:false,//蒙版
				list:[],
				page:1,
				rows:10,
				total:1,
				records:1,
				point:0,
				month_in:'',
				month_out:'',
				more:''
			};
		},
		methods:{
			change(e){
				if(e!==this.type){
					this.type=e
					if(e==1){
						this.text="全部"
						this.type=''
					}else if(e==2){
						this.text="获取"
						this.type='in'
					}else{
						this.text="使用"
						this.type='out'
					}
					this.page=1
					this.list=[]
					this.getList()
				}
				this.open=false
			},
			getList() {
				this.more='loading'
				this.$get('index.php?ctl=User_Resource&met=pointsHistory&typ=json',{
					page:this.page,
					rows:this.rows,
					type:this.type
				}).then(res => {
					if(res.status==200){
						this.point = res.data.user_points
						this.month_in=res.data.month_in+''
						this.month_out=res.data.month_out+''
						this.list = this.list.concat(res.data.items)
						this.records=res.data.records
						this.total=res.data.total
						if(this.page==this.total){
							this.more='no'
						}else{
							this.more='more'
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
		.headerBox {
			border-radius: 0 0 30upx 30upx;
			height: 250upx;
			display: flex;
			justify-content: space-between;
			padding: 30upx 0 0 0;
			box-sizing: border-box;
			color: #fff;
			font-size: 32upx;
			background: linear-gradient(90deg, #ffc300 0%, #ffa940 100%);
			.number {
				margin: 0 0 0 30upx;
				font-size: 64upx;
				font-weight: bold;
			}
			.option {
				padding: 3upx;
				font-size: 24upx;
				background: rgba(0, 0, 0, 0.38);
				border-radius: 25upx;
				width: 90upx;
				height: 32upx;
				margin: 30upx 30upx 0upx 0upx;
				display: flex;
				justify-content: center;
				align-items: center;
				image{
					vertical-align: middle;
					width: 24upx;
					height: 24upx;
				}
			}
		}

		.main {
			background: white;
			margin: -80upx 20upx 20upx 20upx;
			padding: 34upx;
			border-radius: 10upx;
			.header {
				font-size: 30upx;
				view {
					display: inline-block;
					text {
						color: $redColor;
						margin: 0 10px;
					}
				}
			}
			.content {
				margin: 50upx 0 0 0;
				border-bottom: 1px solid #EDEDED;
				padding-bottom: 30upx;
				font-size: 26upx;
				.first {
					display: flex;
					justify-content: space-between;
					margin-bottom: 12upx;
				}
				.second {
					display: flex;
					view {
						color: #CCCCCC;
					}
				}
			}
			.content:last-child {
				border: 0;
			}
		}
		.centerPopup{
			z-index: 50;
			position: fixed;
			top: 200upx;
			/* #ifdef APP-PLUS */
			top:calc(200upx + var(--status-bar-height));
			/* #endif */
			right: calc(50% - 486upx);
			transform: translateX(-50%);
			text-align: center;
			width: 256upx;
			height: 324upx;
			background-color: #fff;
			border-radius: 10upx;
			box-sizing: border-box;
			padding: 10upx 0;
			box-shadow:0 0 32upx 0 rgba(219,219,219,0.5);
			view{
				margin: 0 auto;
				border-bottom: 1upx solid #ddd;
				height: 98upx;
				width: 180upx;
				line-height: 98upx;
				font-size: 30upx;
			}
			view:last-child{
				border: none;
			}
		}
		.mask {
			touch-action: none;
			z-index: 10;
			position: fixed;
			top: 0;
			left: 0;
			bottom: 0;
			right: 0;
			background-color: transparent;
		}
	}
</style>
