<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar :default="false" @clickLeft="clickLeft()" :backgroundColor="$mainColor" color="#fff" rightIcon="more-filled"  @clickRight="$refs.topPopup.open()"/>
		<!-- #endif -->
		<view class="topBox">
			<view class="title" >
				<image src="/static/icon/right2.png" />
				<view v-if="type=='order'">交易成功</view>
				<view v-if="type=='evaluate'">评价成功</view>
			</view>
			<view class="button">
				<view @click="goIndex()">返回首页</view>
				<view v-if="type=='order'" @click="goOrder()">查看订单</view>
				<view v-if="type=='evaluate'" @click="goEvaluate()">查看评价</view>
			</view>
		</view>
		<xzw-fastJump ref="topPopup"/>
		<xzw-recommend ref="recommend" @func="func" v-if="!is_mp"/>
	</view>
</template>

<script>
    export default {
        data() {
            return {
				type:'evaluate',
				order_id:'',
				recTotal:1,
				recPage:1,
				kind_id:1201,
				is_mp:false
            }
        },
		methods:{
			clickLeft(){
				if(this.is_mp){
					this.jump('/shop/index?id='+uni.getStorageSync('shopId'))
				}else{
					this.jump('/user/user')
				}
			},
			goIndex(){
				if(this.is_mp){
					this.jump('/shop/index?id='+uni.getStorageSync('shopId'))
				}else{
					this.jump('/index/hometown') // 返回首页 = 家乡首页
				}
			},
			goOrder(){
				if(this.is_mp){
					this.jump('/order/orderDetail?is_mp=1&order_id='+this.order_id)
				}else{
					this.jump('/order/orderDetail?order_id='+this.order_id)
				}
			},
			goEvaluate(){
				if(this.is_mp){
					this.jump('/order/evaluateList?is_mp=1&current=1&kind_id='+this.kind_id)
				}else{
					this.jump('/order/evaluateList?current=1&kind_id='+this.kind_id)
				}
			},
			func(data){
				this.recTotal=data
			}
		},
		onReachBottom() {
			if (this.recPage < this.recTotal&&!is_mp) {
				this.recPage++
				this.$refs.recommend.getRecommendGoods()
			}
		},
        onLoad(e) {
			this.ifParam(e)
			if(e.is_mp){
				this.is_mp=true
			}
			this.type=e.type
			this.order_id=e.order_id
			if(e.kind_id){
				this.kind_id=e.kind_id
			}
			// #ifdef H5
			this.wechatShare()
			// #endif
        }
    }
</script>

<style lang="scss">
    .container {
        .topBox {
            background: linear-gradient($mainColor 0%, $lightColor 100%);
            color: #fff;
            height: 220upx;
            text-align: center;
            .title {
                font-size: 40upx;
                font-weight: bold;
                padding: 20upx 0 40upx;
                box-sizing: border-box;
                display: flex;
                align-items: center;
                justify-content: center;
                image {
                    width: 44upx;
                    height: 44upx;
                    margin: 0 16upx 0 0;
                }
            }
			.button{
				display: flex;
				justify-content: space-between;
				padding: 0 162upx;
				view{
					width:186upx;
					height:60upx;
					border-radius:43upx;
					color: #fff;
					border: 1upx solid #fff;
					box-sizing: border-box;
					text-align: center;
					line-height: 60upx;
					font-size: 26upx;
				}
			}
        }
    }
</style>