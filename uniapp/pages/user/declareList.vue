<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="申报列表"   backgroundColor="#f8f8f8" rightText="新增申报" @clickRight="rightJump"/>
		<!-- #endif -->
		
		<view class="main" v-if="records>0">
			<view class="content" v-for="(item,index) in list" :key="index">
				<view class="topLine">
					<view class="explain">
						<view>{{item.title}}</view>
						<view>平台：{{item.platform_name}}</view>
						<view>项目名称：{{item.project_name}}</view>
					</view>
					<view class="expend">
						<view class="status" v-if="item.status == 0">待审核</view>
						<view class="status"  v-if="item.status == 1">已审核</view>
						<view class="status"  v-if="item.status == 2">已拒绝</view>
						<view class="addcart"  v-if="item.status == 1" @click="addCart(item.id)">加入购物车</view>
						<view class="addcart1"  @click="declareDetial(item.id)">查看详情</view>
					</view>
				</view>
				<view class="bottomLine">
					<view class="time">{{item.add_time}}</view>
					<view class="desc">{{item.points_log_desc}}</view>
				</view>
			</view>
		</view>
		<view v-if="records==0" class="empty">
			<!-- <image src="/static/icon/yue3.png"> -->
			<view>暂无记录</view>
		</view>
		
		<!-- #ifdef MP-WEIXIN -->
		<view class="bottomFixed" @click="rightJump">新增申报</view>
		<!-- #endif -->
		
		<uni-load-more :status="more" v-if="show"/>
		<!-- #ifndef MP-WEIXIN -->
		<xzw-fastJump ref="topPopup"/>
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				user_points: 0,
				list: [],
				records:1,
				page:1,
				rows:10,
				more:'',
				show:false,
				background2:''
			}
		},
		methods: {
			rightJump(){
					this.reLaunch('/user/declare')
			},
			addCart(id){
				
				this.$post('index.php?ctl=User_Declare&met=addCart&typ=json', {
					declare_id:id
				}).then(res => {
					if (res.status == 200) {
						this.toast('加入购物车成功')
					} else {
						this.toast(res.msg)
					}
				})
			},
			//查看详情
			declareDetial(id){
				this.jump('/user/declareDetail?id='+id)
			},
			getList() {
				this.show=true
				this.more="loading"
				this.$get('index.php?ctl=User_Declare&met=lists&typ=json',{
					page:this.page,
					rows:this.rows
				}).then(res => {
					
					this.list = this.list.concat(res.data.items)
					this.records=res.data.records
					this.total=res.data.total
					if(this.page==this.total){
						this.show=false
					}else{
						this.more="more"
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
				this.background2=this.staticPath+'/static/icon/background2.png'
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

<style lang="scss" scoped>
	.container {
		padding: 10upx 0 0 0;
		.topBox {
			border-radius: 10upx;
			margin: 0 20upx;
			height: 242upx;
			color: #fff;
			padding: 64upx 0 0 98upx;
			box-sizing: border-box;
			position: relative;
			.background{
				width: 710upx;
				height: 242upx;
				position: absolute;
				left: 0;
				top: 0;
				z-index: -1;
			}
			.title {
				font-size: 32upx;
			}
			.bottom {
				font-size: 54upx;
				font-weight: bold;
				margin: 20upx 0 0 0;
			}
		}
		.main {
			margin: 36upx 0 0 0;
			.content {
				margin: 0 20upx 34upx;
				padding: 32upx;
				box-sizing: border-box;
				border-radius: 10upx;
				background-color: #fff;
				.topLine {
					display: flex;
					align-items: center;
					justify-content: space-between;
					.explain {
						width: 70%;
						font-size: 28upx;
						view{
							display: flex;
							margin:6upx 0;
						}
					}
					.income {
						font-size: 36upx;
						font-weight: bold;
						color:#FFAA00;
					}
					.expend{
						width: 23%;
						right: 0;
						// font-size: 36upx;
						// font-weight: bold;
						.status{
							width: 150upx;
							height: auto;
							text-align: center;
							font-size:26upx;
						}
						.addcart{
							padding:4upx 4upx;
							border: 1px solid $redColor;
							border-radius: 10upx ;
							color:$redColor;
							text-align: center;
							margin-top: 15upx;
							font-size: 26upx;
						}
						.addcart1{
							width: 150upx;
							line-height: 40upx;
							border-radius: 10upx ;
							height:40upx;
							text-align: center;
							margin-top: 15upx;
							font-size: 26upx;
						}
					}

				}
				.bottomLine {
					margin: 5upx 0 0 0;
					display: flex;
					align-items: center;
					justify-content: space-between;
					color: #999999;
					font-size: 24upx;
				}
			}
		}
		.empty{
			margin: 300upx 0 0 0;
			text-align: center;
			image{
				height: 80upx;
				width: 96upx;
			}
			view{
				margin:22upx 0 0 0;
				color:#999999;
				font-size: 24upx;
			}
		}
		
		.bottomFixed{
			width:710upx;
			height:76upx;
			background:$mainColor;
			border-radius:43upx;
			position: fixed;
			bottom: 20upx;
			left:50%;
			transform: translateX(-50%);
			color:#fff;
			font-size: 28upx;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		
	}
</style>
