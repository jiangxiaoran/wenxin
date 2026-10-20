<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="用户反馈"/>
		<!-- #endif -->
		<view class="main" v-if="show==1">
			<view class="textarea">
				<textarea v-model="feedback" placeholder="请描述一下您遇到的问题，200字以内" maxlength="200" @input="input"/>
				<view class="num">{{number}}/200</view>
			</view>
			<view class="button" @click="submit" :class="{active:number>0}">提交</view>
		</view>
		<view class="main2" v-if="show==2">
			<uni-icons type="checkbox-filled" size="38" :color="mainColor"/>
			<view class="title">反馈已提交</view>
			<view>平台会查看您的反馈 , 感谢您的支持</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				feedback:'',
				number:0,
				show:1,
				mainColor:''
			}
		},
		methods:{
			input(e){
				this.number=e.detail.cursor
			},
			submit(){
				if(this.feedback==''){
					this.toast('请输入内容')
				}else{
					this.$post('index.php?ctl=User_Feedback&met=add&typ=json',{
						feedback:this.feedback
					}).then(res=>{
						this.toast(res.msg)
						this.show=2
					})
				}
			}
		},
		onLoad() {
			this.mainColor=this.$mainColor
			if(!this.$state.hasLogin){
				this.jump('/index/login')
			}else{
				// #ifdef H5
				this.wechatShare()
				// #endif
			}
		}
	}
</script>

<style lang="scss">
	.container{
		.main{
			.textarea{
				position: relative;
				width: 710upx;
				height: 370upx;
				margin: 20upx 20upx;
				background-color: #fff;
				border-radius: 24upx;
				padding: 28upx;
				box-sizing: border-box;
				textarea{
					font-size: 28upx;
					width: 100%;
				}
				.num{
					color: #999;
					font: 20upx;
					position: absolute;
					bottom: 20upx;
					right: 20upx;
				}
			}
			.button{
				margin: 28upx auto;
				height: 76upx;
				border-radius: 43upx;
				font-size: 30upx;
				width: 660upx;
				background: $lightColor;
				color: #fff;
				display: flex;
				align-items: center;
				justify-content: center;
				&.active{
					background: $mainColor;
					transition: background 0.3s;
				}
			}
		}
		.main2{
			text-align: center;
			padding: 40% 0 0;
			font-size: 30upx;
			.title{
				font-size: 36upx;
				font-weight: bold;
				margin: 30upx 0 20upx;
			}
		}
	}
</style>