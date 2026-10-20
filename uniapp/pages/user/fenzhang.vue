<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="分账配置"/>
		<!-- #endif -->
		<view class="main" v-if="show">
			<view class="cont"><text>开户行名称</text><input type="text" maxlength="20" v-model="backname" placeholder="请输入开户行名称"></view>
			<view class="cont"><text>开户行账号</text><input type="number" maxlength="20" v-model="banknum" placeholder="请输入开户行账号"></view>
			<view class="cont"><text>开户行行号</text><input type="number" maxlength="20" v-model="bankcode" placeholder="请输入开户行行号"></view>
			<view class="cont"><text>收款人姓名</text><input type="text" maxlength="20" v-model="bankusername" placeholder="请输入收款人姓名"></view>
			<view class="cont last"><text>状态</text>{{statusname}}</view>
			<view class="button" @click="submit()">提交</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				backname:'',
				banknum:'',
				bankcode:'',
				bankusername:'',
				statusname:'',
				show:false
			};
		},
		methods:{
			getList(){
				this.$post('index.php?ctl=Separate_Account&met=index&typ=json')
				.then(res => {
					if(res.status==200){
						if(res.data.info){
							this.backname=res.data.info.backname
							this.banknum=res.data.info.banknum
							this.bankcode=res.data.info.bankcode
							this.bankusername=res.data.info.bankusername
							this.statusname=res.data.info.statusname
						}else{
							this.statusname='关闭'
						}
						this.show=true
					}else{
						this.toast(res.msg)
					}
				})
			},
			submit(){
				if(this.backname==''){
					this.toast('请输入开户行名称')
				}else if(this.banknum==''){
					this.toast('请输入开户行账号')
				}else if(this.bankcode==''){
					this.toast('请输入开户行行号')
				}else if(this.bankusername==''){
					this.toast('请输入收款人姓名')
				}else{
					this.$post('index.php?ctl=Separate_Account&met=editinfo&typ=json',{
						backname: this.backname,
						banknum: this.banknum,
						bankcode: this.bankcode,
						bankusername: this.bankusername
					}).then(res => {
						if(res.status==200){
							this.toast('提交成功!')
							this.getList()
						}else{
							this.toast(res.msg)
						}
					})
				}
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
	.container{
		.main{
			.cont{
				display: flex;
				align-items: center;
				height: 90upx;
				padding: 0 20upx;
				border-bottom: 1upx solid #e5e5e5;
				background-color: #fff;
				font-size: 28upx;
				&.last{
					border: none;
				}
				text{
					width: 200upx;
				}
				input{
					font-size: 28upx;
					flex:1;
				}
			}
			.button{
				background-color: $mainColor;
				height: 76upx;
				color: #fff;
				width: 680upx;
				display: flex;
				align-items: center;
				justify-content: center;
				border-radius: 43upx;
				margin: 60upx auto 0;
			}
		}
	}
</style>
