<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="话题"/>
		<!-- #endif -->
		<view class="topBox">
			<view class="first"><image src="/static/icon/topic3.png"/>{{list.tag_name}}</view>
			<view class="second">
				<view><text>{{list.tag_count}}人参与</text>·<text>{{list.tag_view_count}}次浏览</text></view>
				<view class="button" v-if="list.is_follow==0" @click="focus()">关注</view>
				<view class="button button2" v-if="list.is_follow>0" @click="$refs.centerPopup.show()">已关注</view>
			</view>
		</view>
		<view class="tabBox">
			<view :class="{active:current==0}" @click="change(0)">最新</view>
			<view :class="{active:current==1}" @click="change(1)">最热</view>
		</view>
		<view  class="main">
			<view class="momentsBox" v-if="current==0">
				<view class="content" v-for="(item,index) in newList" :key="index">
					<view class="img" @click="jump('/find/findDetail?moments_id='+item.moments_id)">
						<image  :src="toImgSize(item.moments_image[0],400)" mode="aspectFill" class="logo"/>
						<image src="/static/icon/play.png" class="button" v-if="item.moments_video!==''"/>
					</view>
					<view class="text">{{item.moments_title}}</view>
					<view class="info">
						<view class="left">
							<image :src="item.user_avatar" mode="aspectFill"/>
							<view>{{item.user_nickname.slice(0,8)}}</view>
						</view>
						<image src="/static/icon/heart2.png" @click='like(item.id,index,1)' v-if="item.is_like==0" class="nolike"/>
						<image src="/static/icon/heart.png"  @click='removeLike(item.is_like,index,1)' v-if="item.is_like!=0" class="like"/>
					</view>
				</view>
			</view>
			<view class="momentsBox" v-if="current==1">
				<view class="content" v-for="(item,index) in hotList" :key="index">
					<view class="img" @click="jump('/find/findDetail?moments_id='+item.moments_id)">
						<image  :src="toImgSize(item.moments_image[0],400)" mode="aspectFill" class="logo"/>
						<image src="/static/icon/play.png" class="button" v-if="item.moments_video!==''"/>
					</view>
					<view class="text">{{item.moments_title}}</view>
					<view class="info">
						<view class="left">
							<image :src="item.user_avatar" mode="aspectFill"/>
							<view>{{item.user_nickname.slice(0,8)}}</view>
						</view>
						<image src="/static/icon/heart2.png" @click='like(item.id,index,2)' v-if="item.is_like==0" class="nolike"/>
						<image src="/static/icon/heart.png"  @click='removeLike(item.is_like,index,2)' v-if="item.is_like!=0" class="like"/>
					</view>
				</view>
			</view>
		</view>
		<view class="empty" v-if="current==0&newRecords==0||current==1&newRecords==0">
			<image src="/static/icon/empty.png"/>
			<view>还没有相关动态</view>
		</view>
		<xzw-centerPopup ref="centerPopup" title="确定不再关注?" @confirmClick="removeFocus"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				list:[],
				tag_id:'',
				current:0,
				items:['最新','最热'],
				newList:[],
				newPage:1,
				newTotal:1,
				newRecords:1,
				hotList:[],
				hotPage:1,
				hotRecords:1,
				hotTotal:1
			};
		},
		methods: {
			change(e){
				if(this.current!==e){
					this.current = e
					if(this.newList==''&&e==0){
						this.getNew()
					}
					if(this.hotList==''&&e==1){
						this.getHot()
					}
				}
			},
			like(id, index,type) {
				if(this.$state.hasLogin){
					this.$post('index.php?mdu=moments&ctl=Like&met=add&typ=json', {
						moments_id: id
					}).then(res => {
						if (res.status == 200) {
							if(type==1){
								this.newList[index].is_like = res.data.like_id
								this.newList[index].moments_like_count++
							}else{
								this.hotList[index].is_like = res.data.like_id
								this.hotList[index].moments_like_count++
							}
						}
					})
				}else{
					this.jump('/index/login')
				}
			},
			removeLike(id, index,type) {
				if(this.$state.hasLogin){
					this.$post('index.php?mdu=moments&ctl=Like&met=remove&typ=json', {
						like_id: id
					}).then(res => {
						if (res.status == 200) {
							if(type==1){
								this.newList[index].is_like = 0
								this.newList[index].moments_like_count--
							}else{
								this.hotList[index].is_like = 0
								this.hotList[index].moments_like_count--
							}
						} 
					})
				}else{
					this.jump('/index/login')
				}
			},
			focus(){
				if(this.$state.hasLogin){
					this.$post('index.php?mdu=moments&ctl=TagFollow&met=add&typ=json', {
						tag_id: this.tag_id
					}).then(res => {
						if (res.status == 200) {
							this.toast('关注成功')
							this.list.is_follow = res.data.follow_id
						} else {
							this.toast(res.msg)
						}
					})
				}else{
					this.jump('/index/login')
				}
			},
			removeFocus(){
				if(this.$state.hasLogin){
					this.$refs.centerPopup.hidden()
					this.$post('index.php?mdu=moments&ctl=TagFollow&met=remove&typ=json', {
						follow_id: this.list.is_follow
					}).then(res => {
						if (res.status == 200) {
							this.toast(res.msg)
							this.list.is_follow = 0
						} else {
							this.toast(res.msg)
						}
					})
				}else{
					this.jump('/index/login')
				}
			},
			getHot(){
				this.$get('index.php?mdu=moments&ctl=Base&met=lists&typ=json',{
					tag_id:this.tag_id,
					page:this.hotPage,
					kind:"hot"
				})
				.then(res => {
					this.hotList=res.data.items
					this.hotRecords=res.data.records
					this.hotTotal=res.data.total
				})
			},
			getNew(){
				this.$get('index.php?mdu=moments&ctl=Base&met=lists&typ=json',{
					tag_id:this.tag_id,
					page:this.newPage,
					kind:"latest"
				})
				.then(res => {
					this.newList=res.data.items
					this.newRecords=res.data.records
					this.newTotal=res.data.total
				})
			},
			getTopic() {
				this.$get('index.php?mdu=moments&ctl=Tag&met=detail&typ=json',{
					tag_id:this.tag_id
				}).then(res => {
					this.list=res.data
				})
			}
		},
		onLoad(e) {
			this.ifParam(e)
			this.list.tag_name=e.title	
			this.tag_id=e.tag_id
			this.getTopic()
			this.getNew()
			// #ifdef H5
			this.wechatShare()
			// #endif
		}
	}
</script>

<style lang="scss">
	page{
		background-color: #fff;
	}
	.container{
		padding: 20upx 0 0 0;
		.topBox{
			height: 100upx;
			margin: 0 30upx 30upx;
			.first{
				height: 50upx;
				font-size: 36upx;
				display: flex;
				align-items: center;
				image{
					margin: 0 5upx 0 0;
					height: 36upx;
					width: 36upx;
				}
			}
			.second{
				height: 50upx;
				margin: 20upx 0 0 0;
				font-size: 24upx;
				display: flex;
				align-items: center;
				justify-content: space-between;
				.button{
					border-radius: 30upx;
					text-align: center;
					height: 48upx;
					line-height: 48upx;
					width: 120upx;
					font-size: 28upx;
					border: 1upx solid $mainColor;
					color: $mainColor;
				}
				.button2{
					border: 1upx solid #999;
					color: #999;
				}
			}
		}
		.tabBox{
			padding: 0 30upx;
			width: 100%;
			display: flex;
			align-items: center;
			height: 80upx;
			z-index: 10;
			position: sticky;
			background-color: #fff;
			/* #ifndef MP-WEIXIN */
			top:70upx;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
			font-size: 28upx;
			view{
				margin: 0 50upx 0 0;
			}
			.active{
				font-weight: bold;
				font-size: 32upx;
			}
		}
		.main{
			margin:0 20upx;
			.momentsBox {
				display: flex;
				flex-wrap: wrap;
				justify-content: space-between;
				.content {
					border-radius: 20upx;
					width: 344upx;
					margin: 0 0 15upx 0;
					box-shadow:2upx 4upx 6upx rgba(0,0,0,.1);
					.img {
						width: 344upx;
						height: 400upx;
						position: relative;
						.logo{
							border-radius: 20upx;
							width: 344upx;
							height: 400upx;
						}
						.button{
							top:50%;
							left: 50%;
							transform: translate(-50%,-50%);
							position: absolute;
							height: 70upx;
							width: 70upx;
						}
					}
					.text {
						font-size: 24upx;
						padding: 10upx 18upx 0;
						overflow: hidden;
						text-overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.info {
						width: 344upx;
						padding: 18upx;
						box-sizing: border-box;
						display: flex;
						align-items: center;
						justify-content: space-between;
						.left {
							display: flex;
							align-items: center;
							justify-content: space-between;
							font-size: 24upx;
							image {
								width: 56upx;
								height: 56upx;
								border-radius: 50%;
								margin: 0 10upx 0 0;
							}
						}
						.like,.nolike{
							height: 36upx;
							width: 36upx;
						}
					}
				}
			}
		}
		.empty {
			margin: 200upx 0 0 0;
			text-align: center;
			font-size: 28upx;
			image{
				margin: 0 0 20upx 0;
				width: 66upx;
				height: 66upx;
			}
		}
	}
</style>
