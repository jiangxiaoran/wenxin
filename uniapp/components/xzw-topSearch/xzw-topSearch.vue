<template>
	<view class="topSearchBox" :style="{backgroundColor:outColor}">
		<!-- #ifndef MP-WEIXIN -->
		<uni-icons type="back" size="24"  @click="clickLeft()" :style="{color:color}" v-if="leftShow"/>
		<!-- #endif -->
		<view class="topSearchInput" :style="{backgroundColor:inColor,border:'1upx solid'+border}" :class="{topSearchInput2:rightBgColor!=='transparent'}">
			<image src="/static/icon/search.png" class="searchIcon"/>
			<input type="text" :placeholder="word" v-model="keyword" @confirm="toSearch" @input="input" maxlength="25">
			<image src="/static/icon/close6.png" class="closeIcon" v-if="keyword!=''" @click="clear()"/>
		</view>
		<view class="topSearchText" @click="clickRight" :style="{backgroundColor:rightBgColor,color:rightColor}">{{rightText}}</view>
	</view>
</template>

<script>
	export default {
		props: {
			word: {
				type: String,
				default: '搜索'
			},
			outColor:{
				type: String,
				default: '#f8f8f8'
			},
			color:{
				type: String,
				default: '#333'
			},
			inColor:{
				type: String,
				default: '#fff'
			},
			rightColor:{
				type: String,
				default: '#333'
			},
			rightBgColor:{
				type: String,
				default: 'transparent'
			},
			rightText:{
				type: String,
				default: '搜索'
			},
			border:{
				type: String,
				default: 'transparent'
			},
			default: {
				type: Boolean,
				default:true
			},
			type: {
				type: [Number,String],
				default:1
			},
			leftShow:{
				type: Boolean,
				default:true
			}
		},
		data() {
			return {
				keyword:''
			};
		},
		methods:{
			toSearch() {
				this.$emit('toSearch',this.keyword,this.type)
			},
			input() {
				this.$emit('input',this.keyword)
			},
			clear(){
				this.keyword=''
				this.$emit('clear')
			},
			clickRight(){
				if(this.default){
					this.toSearch()
				}else{
					this.$emit("clickRight")
				}
			},
			// #ifndef MP-WEIXIN
			clickLeft() {
				if(this.default){
					this.goback()
				}else{
					this.$emit("clickLeft")
				}
			}
			// #endif
		}
	}
</script>

<style lang="scss">
	.topSearchBox{
		z-index: 100;
		position: fixed;
		width: 750upx;
		display: flex;
		align-items: center;
		justify-content: space-between;
		height: 100upx;
		padding: 0 20upx 0 10upx;
		box-sizing: border-box;
		/* #ifndef MP-WEIXIN */
		top:var(--status-bar-height);
		/* #endif */
		/* #ifdef MP-WEIXIN */
		top:0;
		/* #endif */
		.topSearchInput {
			flex:1;
			margin: 0 0 0 10upx;
			padding: 0 0 0 60upx;
			border-radius: 34upx;
			box-sizing: border-box;
			position: relative;
			.searchIcon {
				position: absolute;
				left: 24upx;
				top: 50%;
				transform: translateY(-50%);
				height: 32upx;
				width: 32upx;
			}
			input {
				height: 64upx;
				box-sizing: border-box;
				font-size: 28upx;
				width: 450upx;
			}
			.closeIcon{
				z-index: 10;
				position: absolute;
				right: 24upx;
				top: 50%;
				transform: translateY(-50%);
				height: 40upx;
				width: 40upx;
			}
		}
		.topSearchInput2{
			margin: 0 20upx 0 10upx;
		}
		.topSearchText{
			font-size: 28upx;
			width:90upx;
			height:56upx;
			display: flex;
			align-items: center;
			justify-content: center;
			border-radius:25px;
		}
	}
</style>
