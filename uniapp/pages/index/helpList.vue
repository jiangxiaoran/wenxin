<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="公告中心" backgroundColor="#FF6700" color="#fff"/>
		<!-- #endif -->
		<view class="topBox" v-if="show">
			<view class="left">
				<xzw-tab v-model="current" :tabs="items" @change="change($event)"  lineColor="#fff" activeColor="#fff" color="#fff" bgColor="transparent" scroll/>
			</view>
			<view class="right" v-if="!iconShow" @click="iconShow=true">
				<image src="/static/icon/more.png" class="more"/>
			</view>
			<view class="right" v-if="iconShow" @click="iconShow=false">
				<image src="/static/icon/up.png" class="up"/>
			</view>
		</view>
		
		<view class="mask" v-if="iconShow">
			<view class="content" v-for="(item,index) in itemsList" :key="index" @click="changeItem(index,item[0])">{{item[1]}}</view>
			<view class="close" @click="iconShow=false">关闭</view>
		</view>
		
		
		<view class="subBox">
			<view class="content" v-for="(item,index) in subList" :key="index" @click="jump('/index/helpDetail?article_id='+item.article_id+'&title='+item.article_title)"><view>{{item.article_title}}</view><uni-icons type="forward" size="14" color="#999"/></view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list: [],
				subList:[],
				category_id:'',
				current:0,
				show:false,
				items:[],
				itemsList:[],
				iconShow:false
			}
		},
		methods: {
			change(e) {
				this.current = e
				this.category_id=this.itemsList[e][0]
				this.subList=[]
				this.getSubList()
				this.iconShow=false
			},
			changeItem(index,id){
				this.current=index
				this.iconShow=false
				this.category_id=id
				this.getSubList()
			},
			getList() {
				this.$post('index.php?mdu=cms&ctl=Article&met=category&typ=json')
				.then(res => {
					this.list = res.data.items
					for(var i in this.list){
						this.itemsList.push([this.list[i].id,this.list[i].category_name])
						this.items.push(this.list[i].category_name.toString().slice(0,6))
					}
					this.show=true
					this.category_id=this.list[0].category_id
					this.getSubList()
					
				})
			},
			getSubList() {
				this.$post('index.php?mdu=cms&ctl=Article&met=lists&typ=json', {
					category_id: this.category_id
				}).then(res => {
					this.subList = res.data.items
				})
			},
			
		},
		onLoad(e) {
			this.getList()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	page {
		background-color: #fff;
	}
	.container {
		.topBox{
			width: 100%;
			background-color: #FF6700;
			position: fixed;
			/* #ifndef MP-WEIXIN */
			top: var(--status-bar-height);
			padding: 80upx 0 0 0;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top: 0;
			/* #endif */
			height: 100upx;
			display: flex;
			align-items: center;
			justify-content: space-between;
			.left{
				width:680upx;
			}
			.right{
				height: 100upx;
				line-height: 100upx;
				/* #ifdef APP-PLUS */
				line-height: 95upx;
				/* #endif */
				position: absolute;
				bottom:0;
				right:0;
				background-color: #FF6700;
				z-index: 100;
				width: 80upx;
				text-align: center;
				.more{
					width: 28upx;
					height: 28upx;
				}
				.up{
					width: 28upx;
					height: 18upx;
					margin: 0 0 4upx 0;
				}
			}
		}
		.mask{
			/* #ifndef MP-WEIXIN */
			margin-top: var(--status-bar-height);
			top:180upx;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:100upx;
			/* #endif */
			height: 100%;
			position: fixed;
			width: 100%;
			padding: 28upx 0 0 20upx;
			box-sizing: border-box;
			background: rgba(255,255,255,0.9);
			.content{
				margin: 0 40upx 32upx 0;
				display: inline-block;
				height: 62upx;
				font-size: 28upx;
				line-height:62upx;
				border: 1upx solid #FF6700;
				color: #FF6700;
				border-radius: 31upx;
				padding: 0 10upx;
				min-width: 80upx;
				text-align: center;
			}
			.close{
				width: 710upx;
				position: fixed;
				bottom: 60upx;
				height: 80upx;
				text-align: center;
				border: 1upx solid #FF6700;
				color: #FF6700;
				line-height: 80upx;
				border-radius: 40upx;
				font-size: 32upx;
			}
		}
		.subBox{
			margin: 100upx 0 0 0;
			padding: 10upx 20upx;
			.content{
				font-size: 32upx;
				height: 80upx;
				line-height: 80upx;
				border-bottom: 1upx solid #eee;
				display: flex;
				align-items: center;
				justify-content: space-between;
				view{
					height: 80upx;
					line-height: 80upx;
					flex:1;
					overflow: hidden;
					display: -webkit-box;
					-webkit-line-clamp: 1;
					-webkit-box-orient: vertical;
				}
			}
		}
	}
</style>
