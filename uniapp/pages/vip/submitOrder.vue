<template>
	<view class='container'>
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="购买PLUS会员" color="#000"  />
		<!-- #endif -->
		
		<view class="topMain">
			<view class="tp">
				<image :src="user_avatar" mode=""></image>
				<view class="userBox">
					<text style="font-size: 16px;font-weight: 600;color: #FFFFFF;">{{userName}}</text>
				</view>
			</view>
			<view class="bm">
				<view style="height:48upx;font-size: 26upx;display: flex;align-items: baseline;">
					<image src="/static/new_icon/huangguan.png"></image>
					<view>{{vipName}}</view>
				</view>
				<view style="font-size: 26upx;">会员到期：{{formatDay(expirationDateEnd)}}</view>
				<view style="font-size: 26upx;" @click="jump('/vip/plusHistory')">购买记录<uni-icons type="arrowright" size="16"  color="#fff" class="leftIcon"/></view>
			</view>
		</view>
		
		<view class="topBox">
			<image :src="niankahuiyuan"></image>
			<view class="label">PLUS会员</view>
			<view class="money">{{upgradeVipPrice}}元</view>
		</view>
		
		<view class="button" v-if='show'>
			<view class="check">
				<radio-group @click="radioChange">
					<label>
						<radio style="transform:scale(0.6)" :checked="status" color="#E0024F" backgroundColor="#fff" borderColor="#E0024F" activeBorderColor="#E0024F"/>
					</label>
				</radio-group>
				<text>阅读并同意<text style="color: #E0024F;" @click="jump('/protocol/plusBuy')">《PLUS会员充值协议》</text></text>
			</view>
			<view class="payBox" @click="submit"><view>签约并支付<text class="label"> ¥</text><text>{{upgradeVipPrice}}</text></view></view>
		</view>
		
		
		<xzw-payPopup ref="payPopup" :payMoney="payMoney" :order_id="order_id" color="#CBAE73" :order_type="3"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				status:false,//协议是否选中
				plantformType:1,//平台类型， 1-APP，2-小程序
				mainColor:'',
				active:'',
				show:true,
				order_id:'',
				payMoney:0,
				item:{},
				userName:'',//用户名称
				endData:'',//有效期
				upgradeVipPrice:0,//PLUS会员
				minXianbi:0,//升级鲜币
				user_avatar:'',
				expirationDateEnd:'',//到期时间
				dueDays:'',//还剩几天到期
				expireDays:'',//已经过期时间
				state:0,//会员状态；0-没有，1-正常；2-快到期；3-已经过期
				vipLevel:0,//会员类型，0-非会员；1-新手保护会员；2-充值会员；3-消费频次会员；4-PLU会员
				vipName:'',//会员类型
				stateName:'',
				niankahuiyuan:'https://www.123xst.com/prod-api/profile/store/niankahuiyuan.jpg'
			};
		},
		methods:{
			radioChange(){
				this.status = !this.status
			},
			submit(){
				if(!this.status){
					this.toast('请阅读并勾选《PLUS会员充值协议》')
					return;
				}
				
				if(this.$state.hasLogin){
					var that=this
					
					if(this.order_id==''){
						uni.showLoading({
							title:'订单生成中..',
							mask:true
						})
						
						/* APP或H5 */
						// #ifndef MP-WEIXIN
						this.plantformType = 1;
						// #endif
						
						/* 小程序 */
						// #ifdef MP-WEIXIN
						this.plantformType = 2;
						// #endif
						
						
						
						this.$jsonPost('online/xianbi/buyPlusVIP', {
							plantformType:this.plantformType,
							openid:this.$state.userInfo.openId
						}).then(res => {
							uni.hideLoading()
							if(res.code==200){
								if(this.plantformType == 1)
								{
									this.getToJump(res.data.cashier_url)
								}
								else if(this.plantformType == 2)
								{
									uni.requestPayment({
										provider: 'wxpay',
										nonceStr:res.data.nonceStr,
										package: res.data.package,
										signType:res.data.signType,
										timeStamp:String(res.data.timeStamp),
										paySign:res.data.paySign,
										success(suc) {
											that.getList();
										},
										fail(err){
											that.getList();
											
										}
									});
								}
								
								
								//this.$refs.payPopup.open()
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
			getToJump(url){
				
				// #ifdef APP-PLUS
				var that = this;
				
				wv = plus.webview.open(url, 'webview', {
				titleNView: {
				  autoBackButton: false,
				  titleColor: '#fff',
				  backgroundColor: '#E0024F',
				  titleAlign: 'center',
				  buttons: [ //Array[ WebviewCustomButtonStyles ]类型,标题栏上的自定义按钮.建的自定义按钮数目不限制,实际应用中建议最多设置4个按钮(包括左侧返回按钮).
					  {
						  color: '#fff', //String类型,按钮上文字颜色.可取值:"#RRGGBB"格式字符串,"rgba(R,G,B,A)".默认值为窗口标题栏控件的标题文字颜色.
						  colorPressed: '', //String类型,按下状态按钮文字颜色.String类型,按钮上文字颜色.可取值:"#RRGGBB"格式字符串,"rgba(R,G,B,A)".默认值为color属性值自动调整透明度为0.3.
						  float: 'left', //String类型,按钮在标题栏上的显示位置.right:在标题栏中靠右排列显示.left:在标题栏中靠左侧排列显示(在返回键后). 默认:right.
						  fontWeight: 'bold', //String类型,按钮上文字的粗细.normal:标准字体.bold:加粗字体.默认:normal.
						  fontSize: '14px', //String类型,按钮上文字大小.可取值:字体高度像素值,数字加"px"格式字符串.
						  fontSrc: '', //String类型,按钮上文字使用的字体文件路径.相对路径:相对于当前页面的host位置,如"a.jpg",注意当前页面为网络地址则不支持.绝对路径:如Android平台"/sdcard/logo.png",此类路径通常通过其它5+ API获取的.扩展相对路径URL(RelativeURL):以"_"开头的相对路径,如"_www/a.jpg".本地路径URL:以"file://"开头,后面跟随系统绝对路径.
						  onclick: function(){
							  that.jump('/vip/buy'); 
						  }, //WebviewCustomButtonCallback类型,按钮点击后触发的回调函数.回调函数中将返回此JSON对象
						  text: '返回' //String类型,按钮上显示的文字.推荐使用一个字符,超过一个字符可能无法正常显示,使用字体图标时unicode字符表示必须'\u'开头,如"\ue123"(注意不能写成"\e123").
					  },
					  {
						  color: '#fff', //String类型,按钮上文字颜色.可取值:"#RRGGBB"格式字符串,"rgba(R,G,B,A)".默认值为窗口标题栏控件的标题文字颜色.
						  colorPressed: '', //String类型,按下状态按钮文字颜色.String类型,按钮上文字颜色.可取值:"#RRGGBB"格式字符串,"rgba(R,G,B,A)".默认值为color属性值自动调整透明度为0.3.
						  float: 'right', //String类型,按钮在标题栏上的显示位置.right:在标题栏中靠右排列显示.left:在标题栏中靠左侧排列显示(在返回键后). 默认:right.
						  fontWeight: 'bold', //String类型,按钮上文字的粗细.normal:标准字体.bold:加粗字体.默认:normal.
						  fontSize: '14px', //String类型,按钮上文字大小.可取值:字体高度像素值,数字加"px"格式字符串.
						  fontSrc: '', //String类型,按钮上文字使用的字体文件路径.相对路径:相对于当前页面的host位置,如"a.jpg",注意当前页面为网络地址则不支持.绝对路径:如Android平台"/sdcard/logo.png",此类路径通常通过其它5+ API获取的.扩展相对路径URL(RelativeURL):以"_"开头的相对路径,如"_www/a.jpg".本地路径URL:以"file://"开头,后面跟随系统绝对路径.
						  onclick: function(){
							  that.jump('/vip/buy'); 
						  }, //WebviewCustomButtonCallback类型,按钮点击后触发的回调函数.回调函数中将返回此JSON对象
						  text: '完成' //String类型,按钮上显示的文字.推荐使用一个字符,超过一个字符可能无法正常显示,使用字体图标时unicode字符表示必须'\u'开头,如"\ue123"(注意不能写成"\e123").
					  }
					  ],
					},
				})
				
				
				// #endif
				// #ifdef H5
				window.location.href = url
				// #endif
				setTimeout(()=>{
					//this.reLaunch('/order/orderList')
				},2000)
				// console.log(url,'x')
			},
			getList() {
				this.$jsonGet('online/xianbi/memberInfo')
				.then(res => {
					if(res.code==200){
						this.userName          = res.data.userName
						this.upgradeVipPrice   = res.data.upgradeVipPrice 
						this.minXianbi         = res.data.minXianbi
						this.expirationDateEnd = res.data.expirationDateEnd;//会员到期日
						this.dueDays           = res.data.dueDays;//还剩几天到期
						this.expireDays        = res.data.expireDays;//已经过期时间
						this.state             = res.data.state
						this.vipName           = res.data.vipName
					}else{
						this.toast(res.msg)
					}
				})
			},
			change(index,item){
				this.current=index
				this.item=item
			}
			
		},
		
		onShow(){
			if(this.$state.hasLogin){
				this.getList()
			}
		},
		onLoad() {
			console.log('分包页面加载');
			this.mainColor=this.$mainColor
			
			if(this.$state.hasLogin){
				this.userInfo = uni.getStorageSync('userInfo')
				this.user_avatar = this.userInfo.avatar;
				// #ifdef H5
				this.wechatShare()
				// #endif
			}else{
				this.jump('/index/login?type=1')
			}
		}
	}
</script>

<style lang="scss">
	.container{
		padding: 0 0 80upx;
		.topMain {
			display:flex;
			justify-content: space-between;
			background-color: #F20055;
			height: 70px;
			padding:20px 0 10px 15px;
			margin: 5px 10px;
			border-radius: 5px;
			.tp{
				display: flex;
				align-items: flex-start;	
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
				display: flex;
				flex-direction: column;
				align-items: flex-end;
				color: #fff;
				padding: 0 10px 0 0;
				justify-content: flex-start;
				view{
					height:24px;
					line-height:24px;
					display:flex;
					align-items: center;
					justify-content: flex-end;
				}
				image{
					width:30upx;
					height:30upx;
					margin-right:4upx;
				}
				
			}
		}
		
		.topBox{
			position:relative;
			margin: 0 20upx;
			display: flex;
			align-items: center;
			justify-content: space-between;
			image{
				width:720upx;
				height:240upx;
			}
			.label{
				position:absolute;
				top:30upx;
				left:30upx;
				font-size:44upx;
				color:#BC8912;
				font-weight:bold;
			}
			.money{
				position:absolute;
				top:140upx;
				left:30upx;
				font-size:40upx;
				color:#BC8912;
				font-weight: bold;
				
			}
		}
		.midBox{
			margin: 30upx 20upx 0;
			height: 244upx;
			background: #FFFFFF;
			box-shadow: 0 4upx 24upx 0 rgba(226,226,226,0.5);
			border-radius: 12upx;
			.line{
				font-size: 28upx;
				height: 112upx;
				view{
					margin: 0 20upx;
				}
				text{
					display: block;
					width: 92upx;
					height: 4upx;
					border-radius: 4upx;
					background: linear-gradient(90deg, #F8F8F8 0%, #E5CB98 100%);
				}
				.right{
					background: linear-gradient(90deg, #E5CB98 0%, #F8F8F8 100%);
				}
			}
			.box{
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 0 40upx;
				.sub{
					display: flex;
					align-items: center;
					image{
						height: 96upx;
						width: 106upx;
						margin: 0 10upx 0 0;
					}
					.img2{
						height: 104upx;
						width: 88upx;
					}
					.info{
						font-size: 26upx;
						view:nth-child(2){
							font-size: 24upx;
							margin: 8upx 0 0 0;
							color: #999;
						}
					}
				}
			}
		}
		
		.button {
			
			
			position: fixed;
			    box-sizing: border-box;
			    bottom: 15px;
			    width: 100%;
			    left: 50%;
			    transform: translateX(-50%);
				
				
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
				border-radius: 100upx;
				line-height: 70upx;
				text-align: center;
				background-color: #E0024F;
				margin-top: 20upx;
				color: #fff;
			}
			.label{
				font-size: 26upx;
				margin-left:6upx;
			}
		}
		
	}
</style>
