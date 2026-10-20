<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="银行卡管理"  backgroundColor="#f8f8f8"/>
		<!-- #endif -->
		<view class="main">
			<view class="content" v-for="(item,index) in list" :key="index">
				<image :src="item2" v-for="(item2,index2) in bgImg" :key="index2" class="background" v-if="(index2+1001)==item.bank_id"/>
				<view class="top"><view class="left">{{item.bank_name}}<view v-if="item.user_bank_default==1">默认</view></view><view class="right" @click="cancel(item.id,index)">解除绑定</view></view>
				<view class="middle">储蓄卡</view>
				<view class="bottom">{{item.user_bank_card_code}}</view>
			</view>
		</view>
		
		<view class="bottomFixed" @click="navTo('/property/addBank')" v-if="records>0&show">添加银行卡</view>
		
		<view v-if="records==0" class="empty">
			<image src="/static/icon/yue3.png">
			<view class="tip">您还没有过银行卡信息</view>
			<view class="button" @click="navTo('/property/addBank')">添加银行卡</view>
		</view>
		<xzw-centerPopup ref="centerPopup" :title="title" @confirmClick="confirmClick" color="#FFAA00"/> 
	</view>
</template>

<script>
	export default {
		data() {
			return {
				records:1,
				title:'',
				list:[],
				id:'',
				page:1,
				total:1,
				show:false,
				bgImg:[],
				index:''
			}
		},
		methods: {
			cancel(id,index){
				this.title="确定取消绑定?"
				this.$refs.centerPopup.show()
				this.id=id
				this.index=index
			},
			confirmClick(){
				this.$refs.centerPopup.hidden()
				this.$post('account.php?mdu=pay&ctl=Index&met=removeUserBank&typ=json',{
					id:this.id
				})
				.then(res => {
					if(res.status==200){
						this.toast('解绑成功')
						this.list.splice(this.index,1)
					}else{
						this.toast(res.msg)
					}
				})
			},
			getList(){
				this.$get('account.php?mdu=pay&ctl=Index&met=userBank&typ=json',{
					page:this.page
				})
				.then(res => {
					this.total=res.data.total
					this.records=res.data.records
					this.list=res.data.items
					this.show=true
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
				for(var i=1;i<=17;i++){
					this.bgImg.push(this.staticPath+'/static/icon/bank'+i+'.png')
				}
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
		padding: 20upx 0 100upx;
		.main{
			margin: 0 20upx;
			.content{
				margin: 0 0 20upx 0;
				color: #fff;
				width: 710upx;
				height: 248upx;
				border-radius: 10upx;
				box-sizing: border-box;
				position: relative;
				.background{
					height: 248upx;
					width: 710upx;
					position: absolute;
					z-index: -1;
				}
				.top{
					display: flex;
					justify-content: space-between;
					padding: 24upx 26upx 0 110upx;
					box-sizing: border-box;
					.left{
						font-size: 32upx;
						display: flex;
						align-items: center;
						height: 36upx;
						view{
							margin: 0 0 0 20upx;
							height: 36upx;
							width: 66upx;
							background-color: rgba(255,255,255,0.19);
							text-align: center;
							line-height: 36upx;
							border-radius:10upx;
							font-size: 24upx;
							margin: 0 0 0 20upx;
						}
					}
					.right{
						margin: 5upx 0 0 0;
						width: 148upx;
						height: 50upx;
						text-align: center;
						line-height: 50upx;
						font-size: 24upx;
						border-radius: 10upx;
						background-color: rgba(255,255,255,0.19);
					}
	
				}
				.middle{
					font-size: 26upx;
					margin: -15upx 0 0 110upx;
					color: rgba(255,255,255,0.5);
				}
				.bottom{
					margin: 75upx 0 0 26upx;
					font-size: 24upx;
				}
			}
		}
		.bottomFixed {
			background-color: #FFAA00;
			color: #fff;
			font-size: 32upx;
			height: 76upx;
			border-radius: 43upx;
			position: fixed;
			bottom: 20upx;
			left: 50%;
			transform: translateX(-50%);
			width: 678upx;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.empty{
			margin: 300upx 0 0 0;
			text-align: center;
			image{
				height: 80upx;
				width: 96upx;
			}
			.tip{
				margin:22upx 0 60upx 0;
				color:#999999;
				font-size: 24upx;
			}
			.button{
				background-color: #FFAA00;
				color: #fff;
				font-size: 26upx;
				height: 50upx;
				line-height: 50upx;
				border-radius: 43upx;
				text-align: center;
				margin: 0 auto;
				width: 194upx;
			}
		}
	}
</style>
