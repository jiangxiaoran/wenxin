<template>
	<view :class="self?'container':'container container2'">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar  :title="self?'我的关注':'Ta的关注'" border="true"/>
		<!-- #endif -->
		<xzw-tab v-model="current" :tabs="items" @change="change"  activeColor="#333" color="#777" v-if="self"/>
		<view class="maybeBox" v-if="(personMay.length>0&current==0)||(storeMay.length>0&current==1)||(topicMay.length>0&current==2)">
			<view class="header">
				<view v-if="current==0">你可能感兴趣的人</view>
				<view v-if="current==1">你可能感兴趣的商家</view>
				<view v-if="current==2">你可能感兴趣的话题</view>
				<view class="more" @click="jump('/find/focusRecommend?current='+current)">查看更多 <uni-icons type="forward" size="18" color="#999"/></view>
			</view>
			<view class="content" v-for='(item,index) in personMay' :key="index" v-if="current==0">
				<view class="left">
					<image :src="item.user_avatar" @click="jump('/find/person?user_id='+item.user_id)" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item.user_nickname}}</view>
						<view>你可能感兴趣</view>
					</view>
				</view>
				<view class="right" v-if="item.follow_id==0" @click="focus(item.user_id,index,1)">关注</view>
				<view class="right after" v-if="item.follow_id>0" @click="removeFocus(item.follow_id,index,1)">已关注</view>
			</view>
			<view class="content" v-for='(item,index) in storeMay' :key="index" v-if="current==1">
				<view class="left">
					<image :src="item.store_logo" @click="jump('/store/store?store_id='+item.store_id)" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item.store_name}}</view>
						<view>你可能感兴趣</view>
					</view>
				</view>
				<view class="right" v-if="item.follow_id==0" @click="focus(item.store_id,index,3)">关注</view>
				<view class="right after" v-if="item.follow_id>0" @click="removeFocus(item.follow_id,index,3)">已关注</view>
			</view>
			<view class="content" v-for='(item,index) in topicMay' :key="index" v-if="current==2">
				<view class="left">
					<image :src="item.tag_album" @click="jump('/find/topic?tag_id='+item.tag_id)" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item.tag_name}}</view>
						<view>你可能感兴趣</view>
					</view>
				</view>
				<view class="right" v-if="item.follow_id==0" @click="focus(item.tag_id,index,5)">关注</view>
				<view class="right after" v-if="item.follow_id>0" @click="removeFocus(item.follow_id,index,5)">已关注</view>
			</view>
		</view>
		
		<view class="maybeBox">
			<view class="header" v-if="(personList.length>0&current==0&self)||(storeList.length>0&current==1&self)||(topicList.length>0&current==2&self)">
				<view>正在关注</view>
			</view>
			<view class="content" v-for='(item,index) in personList' :key="index" v-if="current==0">
				<view class="left">
					<image :src="item.user_avatar" @click="jump('/find/person?user_id='+item.up_user_id)" mode="aspectFill"/>
					<view class="info">
						<view class="name">{{item.user_nickname}}</view>
					</view>
				</view>
				<view class="right" v-if="item.follow_id==0&item.up_user_id!==$state.userInfo.user_id&self" @click="focus(item.user_id,index,2)">关注</view>
				<view class="right after" v-if="item.follow_id>0&item.up_user_id!==$state.userInfo.user_id&self" @click="removeFocus(item.follow_id,index,2)">已关注</view>
			</view>
			<view class="content" v-for='(item,index) in storeList' :key="index" v-if="current==1">
				<view class="left">
					<image :src="item.store_logo" @click="jump('/store/store?store_id='+item.store_id)"/>
					<view class="info">
						<view class="name">{{item.store_name}}</view>
					</view>
				</view>
				<view class="right" v-if="item.follow_id==0" @click="focus(item.store_id,index,4)">关注</view>
				<view class="right after" v-if="item.follow_id>0" @click="removeFocus(item.follow_id,index,4)">已关注</view>
			</view>
			<view class="content" v-for='(item,index) in topicList' :key="index" v-if="current==2">
				<view class="left">
					<image :src="item.tag_album" @click="jump('/find/topic?tag_id='+item.tag_id)"/>
					<view class="info">
						<view class="name">{{item.tag_name}}</view>
					</view>
				</view>
				<view class="right" v-if="item.follow_id==0" @click="focus(item.tag_id,index,6)">关注</view>
				<view class="right after" v-if="item.follow_id>0" @click="removeFocus(item.follow_id,index,6)">已关注</view>
			</view>
		</view>
		<view class="empty" v-if="records==0&!self">
			<image src="/static/icon/empty.png"/>
			<view>Ta还没有关注</view>
		</view>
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
				personMay:[],
				personPage:1,
				personTotal:1,
				storeMay:[],
				storeList:[],
				storePage:1,
				storeTotal:1,
				topicMay:[],
				topicList:[],
				topicPage:1,
				topicTotal:1,
				title:'',
				index:'',
				follow_id:'',
				type:'',
				userId:'',
				self:false,
				records:1//关注数量
			};
		},
		methods:{
			change(e){
				this.current = e
				if (this.current == 0) {
					this.personPage=1
					this.personList=[]
					this.getPersonMay()
					this.getPersonFocus()
				} 
				if (this.current == 1) {
					this.storePage=1
					this.storeList=[]
					this.getStoreMay()
					this.getStoreFocus()
				} 
				if(this.current == 2) {
					this.topicPage=1
					this.topicList=[]
					this.getTopicMay()
					this.getTopicFocus()
				}
			},
			//关注
			focus(user_id,index,type) {
				if(type==1||type==2){
					this.$post('index.php?mdu=moments&ctl=Follow&met=add&typ=json', {
						up_user_id: user_id
					}).then(res => {
						if (res.status == 200) {
							if(type==1){
								this.personMay[index].follow_id = res.data.follow_id
							}
							if(type==2){
								this.personList[index].follow_id = res.data.follow_id
							}
							this.toast('关注成功')
						} else {
							this.toast(res.msg)
						}
					})
				}else if(type==3||type==4){
					this.$post('index.php?mdu=moments&ctl=StoreFollow&met=add&typ=json', {
						store_id: user_id
					}).then(res => {
						if (res.status == 200) {
							if(type==3){
								this.storeMay[index].follow_id = res.data.follow_id
							}
							if(type==4){
								this.storeList[index].follow_id = res.data.follow_id
							}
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
							if(type==5){
								this.topicMay[index].follow_id = res.data.follow_id
							}
							if(type==6){
								this.topicList[index].follow_id = res.data.follow_id
							}
							this.toast('关注成功')
						} else {
							this.toast(res.msg)
						}
					})
				}

			},
			//取消关注
			removeFocus(follow_id,index,type) {
				this.$refs.centerPopup.show()
				this.title = "确定不再关注?"
				this.index=index
				this.follow_id=follow_id
				this.type=type
			},
			confirmClick() {
				this.$refs.centerPopup.hidden()
				if(this.type==1||this.type==2){
					this.$post('index.php?mdu=moments&ctl=Follow&met=remove&typ=json', {
						follow_id: this.follow_id
					}).then(res => {
						if (res.status == 200) {
							if(this.type==1){
								this.personMay[this.index].follow_id = 0
							}
							if(this.type==2){
								this.personList[this.index].follow_id = 0
							}
						} else {
							this.toast(res.msg)
						}
					})
				}else if(this.type==3||this.type==4){
					this.$post('index.php?mdu=moments&ctl=StoreFollow&met=remove&typ=json', {
						follow_id: this.follow_id
					}).then(res => {
						if (res.status == 200) {
							if(this.type==3){
								this.storeMay[this.index].follow_id = 0
							}
							if(this.type==4){
								this.storeList[this.index].follow_id = 0
							}
						} else {
							this.toast(res.msg)
						}
					})
				}else{
					this.$post('index.php?mdu=moments&ctl=TagFollow&met=remove&typ=json', {
						follow_id: this.follow_id
					}).then(res => {
						if (res.status == 200) {
							if(this.type==5){
								this.topicMay[this.index].follow_id = 0
							}
							if(this.type==6){
								this.topicList[this.index].follow_id = 0
							}
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			getPersonMay() {
				this.$get('index.php?mdu=moments&ctl=Follow&met=recommend&typ=json', {
					page: 1,
					rows:3
				}).then(res => {
					this.personMay=res.data.items
				})
			},
			getPersonFocus() {
				this.$get('index.php?mdu=moments&ctl=Follow&met=userFollow&typ=json', {
					user_id:this.userId,
					page: this.personPage,
					rows:10
				}).then(res => {
					this.personList=this.personList.concat(res.data.items) 
					this.personTotal=res.data.total
					this.records=this.personList.length
				})
			},
			getStoreMay() {
				this.$get('index.php?mdu=moments&ctl=StoreFollow&met=recommend&typ=json', {
					page: 1,
					rows:3
				}).then(res => {
					this.storeMay=res.data.items
				})
			},
			getStoreFocus() {
				this.$get('index.php?mdu=moments&ctl=StoreFollow&met=follow&typ=json', {
					page: this.storePage,
					rows:10,
					user_id:this.userId
				}).then(res => {
					this.storeList=this.storeList.concat(res.data.items) 
					this.storeTotal=res.data.total
				})
			},
			getTopicMay() {
				this.$get('index.php?mdu=moments&ctl=TagFollow&met=recommend&typ=json', {
					page: 1,
					rows:3
				}).then(res => {
					this.topicMay=res.data.items
				})
			},
			getTopicFocus() {
				this.$get('index.php?mdu=moments&ctl=TagFollow&met=follow&typ=json', {
					page: this.topicPage,
					rows:10
				}).then(res => {
					this.topicList=this.topicList.concat(res.data.items) 
					this.topicTotal=res.data.total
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
			this.ifParam(e)
			if(this.$state.hasLogin){
				if(e.user_id){
					this.userId=e.user_id
					if(this.$state.userInfo.user_id==e.user_id){
						this.self=true
						this.getPersonMay()
					}else{
						this.self=false
					}
					this.getPersonFocus()
					// #ifdef H5v
					this.wechatShare()
					// #endif
				}
			}else{
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss">
	.container{
		padding: 100upx 0 20upx 0;
		.tabLine{
			z-index: 100;
			position: fixed;
			width: 750upx;
			padding: 10upx 80upx;
			box-sizing: border-box;
			/* #ifndef MP-WEIXIN */
			margin-top:var(--status-bar-height);
			top:80upx;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			top:0;
			/* #endif */
		}
		.maybeBox{
			margin: 0 0 20upx 0;
			background-color: #fff;
			.header{
				height: 80upx;
				font-size: 28upx;
				margin: 0 0 0 20upx;
				display: flex;
				justify-content: space-between;
				align-items: center;
				.more{
					color: #999;
					display: flex;
					align-items: center;
					margin: 0 10upx 0 0;
				}
			}
			.content{
				margin: 0 0 0 20upx;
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
						margin: 0 20upx 0 0;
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
		}
		.empty {
			text-align: center;
			font-size: 28upx;
			image{
				margin: 50% 0 20upx 0;
				width: 66upx;
				height: 66upx;
			}
		}
	}
	.container2{
		padding: 0 0 20upx;
	}
</style>
