<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="会员升级" color="#000"/>
		<!-- #endif -->
		<view class="main">
			
			<view class="topMain">
				<view class="tp">
					<image :src="user_avatar" mode=""></image>
					<view class="userBox">
						<view style="font-size: 16px;font-weight: 600;color: #FFFFFF;">{{userName}}</view>
						<view style="font-size: 13px;font-weight: 400;color: #FFFFFF;">{{user_mobile}}</view>
					</view>
				</view>
				<view class="bm">
					<view class="tline">
						<view><image src="/static/icon/huangguan.png"></image></view>
						<view style="">{{vipName}}</view>
					</view>
					<view class="dueBox" style="font-size: 13px;">
						<view class="dueDate">会员到期：{{expirationDateEnd}}</view>
					</view>	
				</view>
			</view>
			
			<view class="contentMain" v-for="(item,index) in list">
				<view class="title">
					<view>{{item.user_level_name}}</view>
					<view>折扣比例：{{item.user_level_rate}}%</view>
				</view>
				<view class="box">
					<view class="memberBox" @click="memberChange(index,index2,item2.id)" v-for="(item2,index2) in item.items" :key="index2">
						<text class="one">{{item2.name}}</text>
						<text class="two">￥{{item2.money}}</text>
						<image v-if="current==item2.id" src="/static/icon/select_icon.png"></image>
					</view>
				</view>
			</view>
			
			
		</view>
		
		<view class="button">
			<view class="check">
				<radio-group @click="radioChange">
					<label>
						<radio style="transform:scale(0.6)" :checked="status" color="#E0024F" backgroundColor="#fff" borderColor="#E0024F" activeBorderColor="#E0024F"/>
					</label>
				</radio-group>
				<text>阅读并同意<text style="color: #E0024F;" @click="jump('/index/document?type=2')">《会员付费升级协议》</text></text>
			</view>
			<view class="payBox" @click="submitOrder">支付</view>
		</view>
		
		<xzw-payPopup ref="payPopup" :payMoney="payMoney" :order_id="order_id" color="#CBAE73" :order_type="5"/>
		
		
	</view>
</template>

<script>
	export default {
		data() {
			return {
				order_id:'',
				payMoney:0,
				money:0,
				current_user_level_id:0,
				status:false,//协议是否选中
				current:0,//选中的套餐下标
				userInfo:'',
				user_avatar:'',
				user_mobile:'',
				list:[],
				userName:'',//用户名称
				endData:'',//有效期
				expirationDateEnd:'',//到期时间
				dueDays:'',//还剩几天到期
				expireDays:'',//已经过期时间
				state:0,//会员状态；0-没有，1-正常；2-快到期；3-已经过期
				user_level_id:0,//会员等级ID
				vipName:'',//会员等级名称
			}
		},
		
		methods: {
			radioChange(){
				this.status = !this.status
			},
			memberChange(i1,i2,e){
				this.order_id = ''
				this.current       = e
				this.money         = this.list[i1].items[i2].money;
				this.user_level_id = e;
			},
			
			//获取升级的基础数据
			getInitData(){
				this.$get('index.php?ctl=User_Level&met=getUserLevelData&typ=json').then(res=>{
					if(res.status == 200){
						this.list  			= res.data;
						this.money 			= this.list[0].items[0].money;
					}
				})
			},
			
			submitOrder(){
				if(!this.status){
					this.toast('请阅读并勾选《会员等级充值协议》')
					return false;
				}
				
				if(!this.user_level_id){
					this.toast('请选择升级的项目！')
					return false;
				}
				
				
				if(this.$state.hasLogin){
					if(this.order_id==''){
						uni.showLoading({
							title:'订单生成中..',
							mask:true
						})
						this.$post('index.php?ctl=User_Level&met=addVipOrder&typ=json', {
							user_level_id: this.user_level_id
						}).then(res => {
							uni.hideLoading()
							if(res.status==200){
								this.order_id=res.data.pay_sn
								this.payMoney=res.data.payMoney
								this.$refs.payPopup.open()
							}else{
								this.toast(res.msg)
							}
						})
					}else{
						this.$refs.payPopup.open()
					}
				}else{
					this.jump('/index/login?type=1')
				}
				
			},
			getMemberInfo(){
				this.$get('index.php?ctl=User_Account&met=overview&typ=json').then(res=>{
					if(res.status == 200){
						
						this.expirationDateEnd = res.data.base.due_time; //会员到期时间
						this.dueDays           = res.data.dueDays;//还剩几天到期
						this.expireDays        = res.data.expireDays;//已经过期时间
						this.state 			   = res.data.state
						
						this.current_user_level_id  = res.data.base.user_level_id;
						this.userInfo               = res.data.member_info
						this.userName               = this.userInfo.user_nickname
						this.user_mobile            = this.userInfo.user_mobile;
						this.vipName                = this.userInfo.user_level_name
						this.user_avatar     		= res.data.member_info.user_avatar
	
					}
				
				})
			},
			
			// #ifdef MP-WEIXIN
			onShareAppMessage(res) {
				var path = '/pages/vip/member'
				return {
					title: "升级会员，享受更多优惠！",
					path: path,
					imageUrl: this.staticPath + '/static/icon/app_logo_share.png?' + Math.random()
				}
			},
			onShareTimeline(res) {
				var path = '/pages/vip/member'
				return {
					title: "升级会员，享受更多优惠！",
					path: path,
					imageUrl: this.staticPath + '/static/icon/app_logo_share.png?' + Math.random()
				}
			},
			// #endif
			
			
		},
		onLoad() {
			
			if(this.$state.hasLogin){
				this.getMemberInfo();
			}else{
				this.jump('/index/login')
			}
			
			this.getInitData()
			
			// #ifdef H5
			this.wechatShare()
			// #endif
			
		}
	}
</script>
 
<style lang="scss">
	.container {
		.main {
			display: flex;
			flex-direction: column;
			margin: 0 0 20upx 0;
			padding-bottom:260upx;
			.topMain {
				z-index:9;
				background-color: #F20055;
				height: 170upx;
				padding:20upx 20upx 30upx;
				margin: 10upx 20upx;
				border-radius: 5px;
				
				/* #ifdef MP-WEIXIN */
				top: var(--status-bar-height);
				/* #endif */
				
				/* #ifdef H5 */
				
				/* #endif */
				
				.tp{
					display: flex;
					align-items: center;	
					image {
						width: 60px;
						height: 60px;
						border-radius:60upx;
					}
					.userBox {
						display: flex;
						flex-direction: column;
						justify-content: flex-start;
						margin-left: 10px;
						color:#fff;
						line-height:50upx;
					}
				}
				.bm{
					margin-top:5px;
					display: flex;
					flex-direction: row;
					justify-content: space-between;
					color:#fff;
					font-size: 26upx;
					.tline{
						display:flex;
						image{
							width:30upx;
							height:30upx;
							margin-right:4upx;
						}
					}
					
					.dueBox{
						display: flex;
						justify-content: space-between;
						padding:0 20upx 0 0;
						.dueDate{
							
						}
						
					}
					
				}
			}
			
			.priceBox {
				display: flex;
				justify-content: flex-start;
				width: 100%;
				margin: 40upx 8upx;
				height:70upx;
				align-items: center;
				text{
					margin:0 10upx 0 0;
				}
				input {
					border: 1px solid #999999;
					padding:4upx 8upx;
					width:400upx;
					border-radius: 4upx;
				}
			}
			
			.contentMain {
				display: flex;
				flex-direction: column;
				justify-content: space-around;
				background-color: #fff;
				width:710upx;
				margin: 10upx auto;
				border:solid #fff 1px;
				border-radius: 5px;
				padding:5px 10px 5px;
				box-sizing: border-box;
				
				.title{
					height:34px;
					line-height: 34px;
					margin-left:1%;
					margin-bottom:5px;
					display: flex;
					flex-direction: row;
					justify-content: space-between;
					view:nth-child(2){
						font-size:24upx;
						color:#F20055;
					}
				}
				
				
				.box{
					display: flex;
					flex-direction: row;
					justify-content: space-between;
					flex-wrap: wrap;
					.memberBox {
						position: relative;
						display: flex;
						flex-direction: column;
						align-items: center;
						border: 2upx solid #F20055;
						width: 22%;
						margin:10upx 10upx;
						height: 60px;
						background: #fff;
						border-radius: 10upx;
						justify-content: space-between;
						padding: 10upx 0;
						box-sizing: border-box;
						color: #F20055;
						font-size: 28upx;
						.two{
							color:#000;
							font-size: 28upx;
						}
						image{
							width:40upx;
							height:40upx;
							position: absolute;
							top:0;
							right:0;
						}
					}
					
				}
				
			}
			
			
		}
		.button {
			padding:30upx 0 60upx;
			z-index:99;
			position: fixed;
			box-sizing: border-box;
			bottom: 0;
			width: 100%;
			left: 50%;
			transform: translateX(-50%);
			background-color: #fff;
				
				
			.check {
				display: flex;
				align-items: center;
				padding: 0 20px 20px;
				font-size:26upx;
				
			}
			.payBox {
				width: 90%;
				height: 70upx;
				margin: 0 auto;
				border-radius: 10upx;
				line-height: 70upx;
				text-align: center;
				background-color: #E0024F;
				margin-top: 20upx;
				color: #fff;
			}
		}
		
	}
</style>
