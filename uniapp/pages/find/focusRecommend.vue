<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  title="关注"/>
		<!-- #endif -->
		<xzw-tab v-model="current" :tabs="items" @change="change" activeColor="#333" color="#777"/>
		<view class="maybeBox">
			<view class="content" v-for='(item,index) in personList' :key="index" v-if="current==0">
				<view class="left">
					<image :src="toImgSize(item.user_avatar)" @click="jump('/find/person?user_id='+item.user_id)" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item.user_nickname}}</view>
						<view>你可能感兴趣</view>
					</view>
				</view>
				<view class="right" v-if="item.follow_id==0" @click="focus(item.user_id,index,1)">关注</view>
				<view class="right after" v-if="item.follow_id>0" @click="removeFocus(item.follow_id,index,1)">已关注</view>
			</view>
			<view class="content" v-for='(item,index) in storeList' :key="index" v-if="current==1">
				<view class="left">
					<image :src="toImgSize(item.store_logo)" @click="jump('/store/store?store_id='+item.store_id)" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item.store_name}}</view>
						<view>你可能感兴趣</view>
					</view>
				</view>
				<view class="right" v-if="item.follow_id==0" @click="focus(item.store_id,index,2)">关注</view>
				<view class="right after" v-if="item.follow_id>0" @click="removeFocus(item.follow_id,index,2)">已关注</view>
			</view>
			<view class="content" v-for='(item,index) in topicList' :key="index" v-if="current==2">
				<view class="left">
					<image :src="toImgSize(item.tag_album)" @click="jump('/find/topic?tag_id='+item.tag_id)" mode="aspectFill" v-if="item.tag_album!==''"/>
					<image src="/static/icon/topic3.png" @click="jump('/find/topic?tag_id='+item.tag_id)" mode="aspectFill" v-if="item.tag_album==''"/>
					<view class="info">
						<view class="name">{{item.tag_name}}</view>
						<view>你可能感兴趣</view>
					</view>
				</view>
				<view class="right" v-if="item.follow_id==0" @click="focus(item.tag_id,index,3)">关注</view>
				<view class="right after" v-if="item.follow_id>0" @click="removeFocus(item.follow_id,index,3)">已关注</view>
			</view>
		</view>
		<!-- 空 -->
		<view class="empty" v-if="personRecords==0&current==0">还没有相关的用户哦</view>
		<view class="empty" v-if="storeRecords==0&current==1">还没有相关的店铺哦</view>
		<view class="empty" v-if="topicRecords==0&current==2">还没有相关的话题哦</view>
		<!-- 加载 -->
		<uni-load-more :status="more" v-if="personRecords>0&current==0"/>
		<uni-load-more :status="more" v-if="storeRecords>0&current==1"/>
		<uni-load-more :status="more" v-if="topicRecords>0&current==2"/>
		<!-- 二次确认 -->
		<xzw-centerPopup ref="centerPopup" :title="title" @confirmClick="confirmClick" />
	</view>
</template>

<script>
	export default {
		data() {
			return {
				items: ['用户', '商家', '话题'],
				current: 0,
				personList:[],
				personPage:1,
				personTotal:1,
				personRecords:1,
				storeList:[],
				storePage:1,
				storeTotal:1,
				storeRecords:1,
				topicList:[],
				topicPage:1,
				topicTotal:1,
				topicRecords:1,
				title:'',
				index:'',
				follow_id:'',
				type:'',
				more:""
			};
		},
		methods:{
			change(e){
				this.current = e
				if (this.current == 0&this.personRecords<2) {
					this.getPersonFocus()
				} 
				if (this.current == 1&this.storeRecords<2) {
					this.getStoreFocus()
				} 
				if(this.current == 2&this.topicRecords<2) {
					this.getTopicFocus()
				}
			},
			focus(user_id,index,type) {
				if(type==1){
					this.$post('index.php?mdu=moments&ctl=Follow&met=add&typ=json', {
						up_user_id: user_id
					}).then(res => {
						if (res.status == 200) {
							this.personList[index].follow_id = res.data.follow_id
							this.toast('关注成功')
						} else {
							this.toast(res.msg)
						}
					})
				}else if(type==2){
					this.$post('index.php?mdu=moments&ctl=StoreFollow&met=add&typ=json', {
						store_id: user_id
					}).then(res => {
						if (res.status == 200) {
							this.storeList[index].follow_id = res.data.follow_id
							this.toast('关注成功')
						} else {
							this.toast(res.msg)
						}
					})
				}else{
					this.$post('index.php?mdu=moments&ctl=TagFollow&met=add&typ=json', {
						tag_id: user_id
					}).then(res => {
						if (res.status == 200) {
							this.topicList[index].follow_id = res.data.follow_id
							this.toast('关注成功')
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			removeFocus(follow_id,index,type) {
				this.$refs.centerPopup.show()
				this.title = "确定不再关注?"
				this.index=index
				this.follow_id=follow_id
				this.type=type
			},
			confirmClick() {
				this.$refs.centerPopup.hidden()
				if(this.type==1){
					this.$post('index.php?mdu=moments&ctl=Follow&met=remove&typ=json', {
						follow_id: this.follow_id
					}).then(res => {
						if (res.status == 200) {
							this.personList[this.index].follow_id = 0
						} else {
							this.toast(res.msg)
						}
					})
				}else if(this.type==2){
					this.$post('index.php?mdu=moments&ctl=StoreFollow&met=remove&typ=json', {
						follow_id: this.follow_id
					}).then(res => {
						if (res.status == 200) {
							this.storeList[this.index].follow_id = 0
						} else {
							this.toast(res.msg)
						}
					})
				}else{
					this.$post('index.php?mdu=moments&ctl=TagFollow&met=remove&typ=json', {
						follow_id: this.follow_id
					}).then(res => {
						if (res.status == 200) {
							this.topicList[this.index].follow_id = 0
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			getPersonFocus() {
				this.more="loading"
				this.$get('index.php?mdu=moments&ctl=Follow&met=recommend&typ=json', {
					page: this.personPage,
					rows:10
				}).then(res => {
					this.personList=this.personList.concat(res.data.items) 
					this.personTotal=res.data.total
					this.personRecords=res.data.records
					if(this.personPage<this.personTotal){
						this.more="more"
					}else{
						this.more="no"
					}
				})
			},
			getStoreFocus() {
				this.more="loading"
				this.$get('index.php?mdu=moments&ctl=StoreFollow&met=recommend&typ=json', {
					page: this.storePage,
					rows:10
				}).then(res => {
					this.storeList=this.storeList.concat(res.data.items) 
					this.storeTotal=res.data.total
					this.storeRecords=res.data.records
					if(this.storePage<this.storeTotal){
						this.more="more"
					}else{
						this.more="no"
					}
				})
			},
			getTopicFocus() {
				this.more="loading"
				this.$get('index.php?mdu=moments&ctl=TagFollow&met=recommend&typ=json', {
					page: this.topicPage,
					rows:10
				}).then(res => {
					this.topicList=this.topicList.concat(res.data.items) 
					this.topicTotal=res.data.total
					this.topicRecords=res.data.records
					if(this.topicPage<this.topicTotal){
						this.more="more"
					}else{
						this.more="no"
					}
				})
			}
		},
		onReachBottom() {
			if(this.current==0){
				if (this.personPage < this.personTotal) {
					this.personPage++
					this.getPersonFocus()
				}
			}else if(this.current==1){
				if (this.storePage < this.storeTotal) {
					this.storePage++
					this.getStoreFocus()
				}
			}else{
				if (this.topicPage < this.topicTotal) {
					this.topicPage++
					this.getTopicFocus()
				}
			}
		},
		onLoad(e) {
			this.current=Number(e.current)
			// #ifdef H5
			this.wechatShare()
			// #endif
			if(this.current==0){
				this.getPersonFocus()
			}else if(this.current==1){
				this.getStoreFocus()
			}else{
				this.getTopicFocus()
			}
		}
	}
</script>

<style lang="scss">
	.container{
		padding: 90upx 0 0upx 0;
		.tabLine{
			z-index: 100;
			position: fixed;
			width: 750upx;
			padding: 10upx 80upx;
			box-sizing: border-box;
			/* #ifndef MP-WEIXIN */
			margin: var(--status-bar-height) 0 0 0;
			top:80upx;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
		}
		.maybeBox{
			margin: 20upx 0 0 0;
			.content{
				background-color: #fff;
				border-top: 1upx solid #ddd;
				height: 146upx;
				display: flex;
				align-items: center;
				justify-content: space-between;
				.left{
					display: flex;
					align-items: center;
					image{
						width: 88upx;
						height: 88upx;
						border-radius: 50%;
						margin: 0 20upx;
					}
					.info{
						font-size: 28upx;
					}
				}
				.right{
					border: 1px solid $mainColor;
					color: $mainColor;
					border-radius: 29upx;
					height: 50upx;
					text-align: center;
					line-height: 50upx;
					font-size: 24upx;
					padding: 0 20upx;
					margin: 0 20upx 0 0;
				}
				.after{
					color: #999;
					border: 1px solid #999;
				}
			}
			.content:first-child{
				border: none;
			}
		}
		.empty{
			text-align: center;
			margin: 220upx 0 0 0;
			color: #999999;
			font-size: 30upx;
		}
	}
</style>
