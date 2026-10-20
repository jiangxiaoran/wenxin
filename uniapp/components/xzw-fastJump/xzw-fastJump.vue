<template>
	<view class="fastContainer" v-if="isShow">
		<view class="fastjump" :class="ani?'fastjump1':'fastjump2'">
			<view class="fastHeader">
				<view>功能直达</view>
				<uni-icons type="closeempty" @click="close" color="#fff" size="22"/>
			</view>
			<view class="fastContent">
				<view class="icon" @click="goUrl('/user/message',1)">
					<image src="/static/icon/message2.png" />
					<view>消息</view>
					<text v-if="number>0" :class="{num:number<10}">{{number}}</text>
				</view>
				<view class="icon" @click="goUrl('/index/index',2)">
					<image src="/static/icon/home.png" />
					<view>首页</view>
				</view>
				<view class="icon" @click="goUrl('/goods/car',2)">
					<image src="/static/icon/car3.png" />
					<view>购物车</view>
				</view>
				<view class="icon" @click="goUrl('/user/user',2)">
					<image src="/static/icon/my.png" />
					<view>我的</view>
				</view>
			</view>
		</view>
		<view class="mask" @click="close" v-if="isShow" @touchmove.prevent></view>
	</view>
</template>
<script>
	export default {
		data() {
			return {
				isShow: false,
				ani:false,
				number:0
			};
		},
		methods: {
			getMessage(){
				this.$get('account.php?mdu=sns&ctl=User_Message&met=getMsgCount&typ=json')
				.then(res => {
					this.number = res.data.num>99?99:res.data.num
				})
			},
			goUrl(url,type){
				if(type==1){
					this.navTo(url)
				}else{
					this.jump(url)
				}
				this.close()
			},
			open() {
				this.isShow = true
				this.ani=true
				this.getMessage()
			},
			close() {
				this.ani=false
				setTimeout(()=>{
					 this.isShow = false
				},200)
			}
		}
	}
</script>
<style lang="scss">
	@keyframes down {
	    0% {
	       transform: translateY(-300upx);
	    }
	    100% {
	       transform: translateY(0);
	    }
	}
	@keyframes up {
	    0% {
	       transform: translateY(0);
	    }
	    100% {
	       transform: translateY(-300upx);
	    }
	}
	.fastContainer {
		.fastjump {
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top:var(--status-bar-height);
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			z-index: 500;
			max-width: 750upx;
			height: 300upx;
			background-color: #555;
			left: 0;
			right: 0;
			margin: 0 auto;
			color: #fff;
			border-radius: 0 0 30upx 30upx;
			.fastHeader {
				display: flex;
				align-items: center;
				justify-content: space-between;
				font-size: 32upx;
				height: 120upx;
				padding: 0 30upx;
			}
			.fastContent{
				display: flex;
				justify-content: space-around;
				.icon {
					height: 148upx;
					width: 158upx;
					text-align: center;
					background-color: rgba(33, 33, 33, .8);
					border-radius: 20upx;
					font-size: 28upx;
					position: relative;
					image {
						margin: 32upx 0 16upx;
						height: 40upx;
						width: 40upx;
					}
					text{
						top:16upx;
						right: 38upx;
						border-radius: 50%;
						position: absolute;
						color: #fff;
						background-color: $redColor;
						height: 30upx;
						font-size: 20upx;
						text-align: center;
						height: 30upx;
						line-height: 30upx;
						padding: 0 4upx;
					}
					.num{
						padding: 0;
						width: 30upx;
					}
				}
			}
		}
		.fastjump1{
			animation: down 0.3s;
		}
		.fastjump2{
			animation: up 0.3s;
		}
		.mask {
			position: fixed;
			top: 0;
			left: 0;
			bottom: 0;
			right: 0;
			z-index: 100;
		}
	}
</style>
