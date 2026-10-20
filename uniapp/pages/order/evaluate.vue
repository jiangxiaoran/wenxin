<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="发表评价" rightText="提交" @clickRight="send" backgroundColor="#f8f8f8" />
		<!-- #endif -->
		<view class="content" v-for="(item,index) in list" :key="index" v-if="storeShow">
			<view class="goodInfo">
				<image :src="toImgSize(item.order_item_image,200)" mode="aspectFill" />
				<view class="right">
					<view class="name">{{item.item_name}}</view>
					<view class="spec">
						<view>{{item.spec_info=='null'?'':item.spec_info}}</view>
						<view class="number">x{{item.order_item_quantity}}</view>
					</view>
				</view>
			</view>

			<view class="rate">
				<view class="title">描述相符</view>
				<uni-rate size="26" margin="10" :value="item.score" max='5' :active-color="mainColor" @change="change($event,index)"/>
				<text class="text">{{item.score==1?'非常差':item.score==2?'差':item.score==3?'一般':item.score==4?'好':'非常好'}}</text>
			</view>

			<view class="writeBox">
				<textarea selection-start="-100" placeholder="亲写点儿吧！您的意见对其他买家有很大帮助" placeholder-style="color:#999" v-model="item.comment"/>
			</view>
			
			<view class="uploadBox" >
				<view class="imgList" v-for="(item2,index2) in item.comment_image" :key="index2">
					<image :src="item2" class="item" mode="aspectFill"/>
					<view class="close" @click="deleteItem(index,index2)">
						<image src="/static/icon/close3.png" />
					</view>
				</view>
				<view class="photo" @click="choosePhoto(index)" v-if="item.comment_image.length<3">
					<image src="/static/icon/photo.png" />
					<view>拍买家照</view>
				</view>
			</view>
			<view class="bottom">
				<image src="/static/icon/select_before.png" v-if="item.comment_is_anonymous==0" @click="nick(item.comment_is_anonymous,index)"/>
				<image src="/static/icon/select_after.png" v-if="item.comment_is_anonymous==1" @click="nick(item.comment_is_anonymous,index)"/>
	      		匿名评价
			</view>
		</view>  
		<!-- 店铺评价 -->
		<view class="storeBox" v-if="storeShow&&!is_mp">
			<view class="store"><image :src="store_logo"></image>{{store_name}}</view>
			<view class="item">
				<text class="title">描述相符</text>
				<uni-rate size="22" margin="10" :value="store_desccredit" max='5' :active-color="mainColor" @change="changeStore($event,1)"/>
				<text class="text">{{store_desccredit==1?'非常差':store_desccredit==2?'差':store_desccredit==3?'一般':store_desccredit==4?'好':'非常好'}}</text>
			</view>
			<view class="item">
				<text class="title">服务态度</text>
				<uni-rate size="22" margin="10" :value="store_servicecredit" max='5' :active-color="mainColor" @change="changeStore($event,2)"/>
				<text class="text">{{store_servicecredit==1?'非常差':store_servicecredit==2?'差':store_servicecredit==3?'一般':store_servicecredit==4?'好':'非常好'}}</text>
			</view>
			<view class="item">
				<text class="title">发货速度</text>
				<uni-rate size="22" margin="10" :value="store_deliverycredit" max='5' :active-color="mainColor" @change="changeStore($event,3)"/>
				<text class="text">{{store_deliverycredit==1?'非常差':store_deliverycredit==2?'差':store_deliverycredit==3?'一般':store_deliverycredit==4?'好':'非常好'}}</text>
			</view>
		</view> 
		<!-- #ifdef MP-WEIXIN -->
		<view class="button" @click="send" v-if="storeShow">提交</view>
		<!-- #endif -->
		<xzw-compress ref='wCompress' />
	</view>
</template>

<script>
	export default {
		data() {
			return {
				storeShow:false,
				aaa:'',
				list:[],
				store_desccredit:5,
				store_servicecredit:5,
				store_deliverycredit:5,
				store_name:'',
				store_logo:'',
				item:[],
				imgList:[],
				kind_id:1201,
				mainColor:'',
				is_mp:false
			}
		},
		methods:{
			nick(e,index){
				if(e==0){
					this.list[index].comment_is_anonymous=1
				}else{
					this.list[index].comment_is_anonymous=0
				}
				this.list.splice(0,0)
			},
			deleteItem(index,index2,id){
				this.list[index].comment_image.splice(index2,1)
				this.list.splice(0,0)
			},
			choosePhoto(index){
				uni.chooseImage({
				count: 1,
				sizeType: ['compressed'],
				sourceType: ['album', 'camera'],
				success: res => {
					uni.showLoading({
						title: '上传中...',
						mask:true
					});
					if(res.tempFiles[0].size<100000){
						this.uploadFile(res.tempFilePaths[0],index)
					}else{
						this.$refs.wCompress.start(res.tempFilePaths[0], {
							pixels: 200000,
							quality: 0.9, 
							type: 'png', 
							base64: false, 
						}).then((compress)=>{
							this.uploadFile(compress,index)
						})
					}
				}
			   })
			},
			uploadFile(path,index){
				uni.uploadFile({
					url: this.baseUrl + '/index.php?ctl=Media&met=uploadImage&typ=json',
					filePath: path,
					name: 'upfile',
					success: (res) => {
						uni.hideLoading();
						this.list[index].comment_image.push(JSON.parse(res.data).data.url)
						this.list.splice(0,0)
					}
				})
			},
			change(e,index){
				this.list[index].score=e.value
				this.list.splice(0,0)
			},
			changeStore(e,index){
				if(index==1){
					this.store_desccredit=e.value
				}else if(index==2){
					this.store_servicecredit=e.value
				}else{
					this.store_deliverycredit=e.value
				}
			},
			send(){
				uni.showLoading({
					mask:true,
					title:'提交中..'
				})
				var item={}
				for(var i in this.list){
					item[this.list[i].id]={}
				    for(var j in this.list[i]){
						item[this.list[i].id]['score']=this.list[i].score
						item[this.list[i].id]['comment']=this.list[i].comment
						item[this.list[i].id]['comment_is_anonymous']=this.list[i].comment_is_anonymous
						item[this.list[i].id]['comment_image']=this.list[i].comment_image
					}
				}
				this.$post('index.php?ctl=User_Order&met=addOrderComment&typ=json',{
					item:JSON.stringify(item),
					order_id:this.order_id,
					store_desccredit:this.store_servicecredit,
					store_servicecredit:this.store_servicecredit,
					store_deliverycredit:this.store_deliverycredit
				}).then(res => {
					uni.hideLoading()
					if(res.status==200){
						this.toast('发布成功')
						setTimeout(()=>{
							if(this.is_mp){
								this.jump('/order/orderFinish?is_mp=1&type=evaluate&kind_id='+this.kind_id)
							}else{
								this.jump('/order/orderFinish?type=evaluate&kind_id='+this.kind_id)
							}
						},500)
					}else{
						this.toast(res.msg)
					}
				})
			},
			getList() {
				this.$post('index.php?ctl=User_Order&met=storeCommentManage&typ=json', {
					order_id:this.order_id
				}).then(res => {
					this.store_name=res.data.store_info.store_name
					this.store_logo=res.data.store_info.store_logo
					this.list=res.data.items
					for(var i in this.list){
						this.list[i].score=5
						this.list[i].comment=''
						this.list[i].comment_is_anonymous=1
						this.list[i].comment_image=[]
					}
					this.storeShow=true
				})
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				if(e.is_mp){
					this.is_mp=true
				}
				this.mainColor=this.$mainColor
				this.order_id=e.order_id
				this.kind_id=e.kind_id
				this.getList()
				// #ifdef H5
				this.wechatShare()
				// #endif
			}else{
				this.jump('/index/login')
			}
		}
	}
</script>

<style lang="scss">
	.container {
		padding: 10upx 0 30upx 0;
		.content{
			height: 870upx;
			background-color: #fff;
			padding: 0 20upx 30upx 30upx;
			box-sizing: border-box;
			border-radius: 20upx;
			margin: 0 20upx 20upx 20upx;
			.goodInfo {
				display: flex;
				padding: 22upx 0 40upx;
				image {
					width: 146upx;
					height: 146upx;
					border-radius: 10upx;
				}
				.right {
					margin: 0 0 0 22upx;
					width: 532upx;
					.name {
						box-sizing: border-box;
						padding: 5upx 0 0 0;
						line-height: 40upx;
						margin: 0upx 0 20upx 0;
						height: 80upx;
						font-size: 28upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 2;
						-webkit-box-orient: vertical;
					}
					.spec {
						color: #999999;
						font-size: 24upx;
						display: flex;
						justify-content: space-between;
						.number{
							font-size: 26upx;
						}
					}
				}
			}
			.rate{
				font-size: 28upx;
				display: flex;
				align-items: center;
				.title{
					margin: 0 10upx 0 0;
				}
				.text{
					color:#999999;
					margin:0 0 0 20upx;
				}
			}
			.writeBox{
				margin: 30upx 0 0 0;
				position: relative;
				textarea{
					height: 260upx;
					text-indent: 2;
					font-size: 24upx;
					width: 100%;
				}
			}

			.uploadBox {
				display: flex;
				margin: 20upx 0 0 0;
				padding: 0 0 42upx 0;
				.photo {
					width: 200upx;
					height: 200upx;
					border: 1upx dashed #999999;
					font-size: 26upx;
					text-align: center;
					image {
						margin: 50upx 0 0 0;
						width: 50upx;
						height: 50upx;
					}
				}
				.imgList{
					background-color: #fff;
					width: 200upx;
					height: 200upx;
					margin: 0 20upx 0 0;
					position: relative;
					.item {
						width: 200upx;
						height: 200upx;
					}
					.close{
						border-radius: 50%;
						width: 40upx;
						height: 40upx;
						position: absolute;
						top:-10upx;
						right:-10upx;
						text-align: center;
						image{
							border-radius: 50%;
							
							width: 40upx;
							height: 40upx;
						}

					}
				}
			}
			.bottom{
				font-size: 26upx;
				display: flex;
				align-items: center;
				image{
					width: 36upx;
					height: 36upx;
					margin: 0 10upx 0 0;
				}
			}
		}
		.storeBox{
			background-color: #fff;
			border-radius: 20upx;
			font-size: 26upx;
			padding: 26upx 0  28upx 30upx;
			margin: 0 20upx;
			.store{
				margin: 0 0 24upx 0;
				display: flex;
				align-items: center;
				image{
					width: 50upx;
					height: 50upx;
					border-radius: 50%;
					margin: 0 10upx 0 0;
				}
			}
			.item{
				height: 72upx;
				display: flex;
				align-items: center;
				.uni-rate{
					margin: 0 60upx 0 50upx;
				}
			}
		}
		/* #ifdef MP-WEIXIN */
		.button{
			width:710upx;
			height:76upx;
			background:$mainColor;
			border-radius:43upx;
			margin: 30upx auto 0;
			color:#fff;
			line-height: 76upx;
			text-align: center;
			font-size: 28upx;
		}
		/* #endif */
	}
</style>
