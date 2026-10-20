<template>
	<view class="container">
		<uni-nav-bar title="举报"/>
		<view class="main" v-if="show==1">
			<view class="item first" @click="reportType=1">
				<text>广告</text>
				<image src="/static/icon/select_before.png" v-if="reportType!==1" />
				<image src="/static/icon/select_after.png" v-if="reportType==1" />
			</view>
			<view class="item" @click="reportType=2">
				<text>色情低俗</text>
				<image src="/static/icon/select_before.png" v-if="reportType!==2" />
				<image src="/static/icon/select_after.png" v-if="reportType==2" />
			</view>
			<view class="item" @click="reportType=3">
				<text>反动</text>
				<image src="/static/icon/select_before.png" v-if="reportType!==3" />
				<image src="/static/icon/select_after.png" v-if="reportType==3" />
			</view>
			<view class="item" @click="reportType=4">
				<text>谣言</text>
				<image src="/static/icon/select_before.png" v-if="reportType!==4" />
				<image src="/static/icon/select_after.png" v-if="reportType==4" />
			</view>
			<view class="item" @click="reportType=5">
				<text>欺诈或恶意营销</text>
				<image src="/static/icon/select_before.png" v-if="reportType!==5" />
				<image src="/static/icon/select_after.png" v-if="reportType==5" />
			</view>
			<view class="item" @click="reportType=6">
				<text>谩骂</text>
				<image src="/static/icon/select_before.png" v-if="reportType!==6" />
				<image src="/static/icon/select_after.png" v-if="reportType==6" />
			</view>
			<view class="button" @click="submitReport()" :class="{light:reportType==0}">提交</view>
		</view>
		<view class="main2" v-if="show==2">
			<uni-icons type="checkbox-filled" size="38" :color="mainColor"/>
			<view class="title">举报已提交</view>
			<view>平台会尽快核实 , 感谢您的支持</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				reportType:0,
				user_id:'',
				show:0,
				mainColor:''
			};
		},
		methods:{
			submitReport() {
				if(this.reportType==0){
					this.toast('请选择理由!')
				}else{
					this.$post('index.php?mdu=moments&ctl=Complaint&met=add&typ=json', {
						complaint_reason_id: this.reportType,
						user_id: this.user_id
					}).then(res => {
						this.toast('提交成功!')
						this.show=2
					})
				}
			}
		},
		onLoad(e) {
			this.mainColor=this.$mainColor
			if(this.$state.hasLogin){
				this.ifParam(e)
				if(e.user_id){
					this.user_id=e.user_id
					this.show=1
				}
			}else{
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss">
	page{
		background-color: #fff;
	}
	.container{
		.main2{
			text-align: center;
			padding: 80px 0;
			font-size: 30upx;
			.title{
				font-size: 36upx;
				font-weight: bold;
				margin: 30upx 0 20upx;
			}
		}
		.main {
			font-size: 32upx;
			.item {
				height: 92upx;
				margin: 0 0 0 20upx;
				border-top: 1upx solid #eee;
				display: flex;
				align-items: center;
				justify-content: space-between;
		
				image {
					width: 44upx;
					height: 44upx;
					margin: 0 22upx 0 0;
				}
			}
		
			.first {
				border: none;
			}
		
			.button {
				width: 678upx;
				height: 76upx;
				background: $mainColor;
				border-radius: 43upx;
				position: fixed;
				bottom: 14upx;
				left: 50%;
				transform: translateX(-50%);
				color: #fff;
				line-height: 76upx;
				text-align: center;
				font-size: 28upx;
				&.light{
					background-color: $lightColor;
				}
			}
		}
	}
</style>
