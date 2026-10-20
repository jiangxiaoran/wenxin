<template>
	<view class="voiceMask" :class="{active:show}" @touchmove.prevent>
		<uni-nav-bar rightIcon="closeempty" backgroundColor="transparent" leftIcon="" color="#fff" @clickRight="close" rightIconSize="24"/>
		<view class="text1">HI，我是讯有商城语音助手</view>
		<view class="text2">请说，我在听…</view>
		<view class="text3" v-if="words.length>0">大家都在说<view class="right" @click="getList(2)"><image src="/static/icon/jiaohuan.png"/>换一批</view></view>
		<view class="all"><text v-for="(item,index) in words" :key="index" @click="goSearch(item)">{{item.search_keyword}}</text></view>
		<view class="bottom" v-if="voiceShow" @click="reStart">
			<uni-icons type="mic-filled" size="30" color="#666"/>
		</view>
	</view>
</template>

<script>
	import voicejs from "@/public/voice.js"
	export default {
		mixins: [voicejs],
		props:{
			
		},
		data() {
			return {
				show: false,
				words:[],
				page:1,
				voiceShow:true
			}
		},
		watch: {
			voiceValue(newVal, oldVal) {
				if(this.voiceValue!=''){
					console.log(this.voiceValue)
					this.$emit("returnVoice",this.voiceValue)
					this.close()
				}
			}
		},
		methods:{
			reStart(){
				// #ifdef APP-PLUS
				setTimeout(()=>{
					uni.vibrateShort()
					this.startRecognize()
				},400)
				// #endif
			},
			open(e=1){
				uni.hideTabBar()
				this.show=true
				if(e==1){
					this.getList()
				}
				// #ifdef APP-PLUS
				setTimeout(()=>{
					uni.vibrateShort()
					this.startRecognize()
				},500)
				// #endif
			},
			close(){
				this.show=false
				uni.showTabBar()
			},
			goSearch(item){
				this.close()
				this.jump('/index/search_list?keyword='+item.search_keyword)
			},
			getList(e){
				if(e==2){
					this.page++
					if(this.page>this.total){
						this.page=1
					}
				}
				this.$get('index.php?ctl=Index&met=historyLists&typ=json', {
					page: this.page,
					rows:5
				}).then(res => {
					this.words=res.data.items
					this.total=res.data.total
				})
			}
		}
	}
</script>

<style lang="scss" scoped>
	.voiceMask {
		height: 100vh;
		width: 750upx;
		box-sizing: border-box;
		color: #fff;
		position: fixed;
		top:0;
		bottom: 0;
		margin: 0 auto;
		z-index: -10;
		opacity: 0;
		transition: zIndex 0.4s,opacity 0.4s;
		padding: 80upx 32upx 0;
		box-sizing: border-box;
		&.active{
			z-index: 999;
			opacity: 1;
			transition: zIndex 0.4s,opacity 0.4s;
			background-color: rgba(#1B1313, 0.8);
		}
		.text1 {
			font-size: 40upx;
		}
		.text2 {
			margin-top: 8upx;
		}
		.text3 {
			display: flex;
			align-items: center;
			justify-content: space-between;
			margin-top: 120upx;
			.right{
				display: flex;
				align-items: center;
				font-size: 24upx;
				image {
					width: 40upx;
					height: 40upx;
				}
			}
		}
		.all{
			margin-top: 32upx;
			display: flex;
			flex-wrap: wrap;
			text {
				padding: 6upx 32upx;
				background: rgba(255, 255, 255, .3);
				border-radius: 8upx 24upx 24upx 24upx;
				margin-right: 32upx;
				margin-top: 24upx;
				font-size: 24upx;
			}
		}
		.bottom{
			border-radius: 50%;
			height: 100upx;
			width: 100upx;
			display: flex;
			align-items: center;
			justify-content: center;
			background-color: rgba(#fff,0.5);
			position: absolute;
			bottom: 80upx;
			left: 50%;
			transform: translateX(-50%);
		}
	}
</style>
