<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<view class="main" v-if="showText">
			<!-- #ifndef MP-WEIXIN -->
			<view class="close">
				<uni-icons type="closeempty" color="#aaa" size="32" @click="out()"/>	
			</view>
			<!-- #endif -->
			<view class="addBox">
				<view v-for="(item,index) in moments_image" :key="index" class="photos" @click="select(index)">
					<image :src="item"  mode="aspectFill" class="logo"/>
					<image src="/static/icon/play.png" v-if="moments_type==4" class="playButton">
				</view>
				<view class="addPhoto" @click="upload()" v-if="moments_image.length<9&moments_type==1||moments_image.length==0&moments_type==4||moments_type==0">+</view>
			</view>
			<view class="title"><input type="text" maxlength="20" placeholder="填写标题会有更多赞哦~" v-model="moments_title"><text v-if="moments_title">{{20-moments_title.toString().length}}</text></view>
			<view class="content"><textarea v-model="moments_content" placeholder="添加正文" maxlength="300"/></view>
			<view :class="moments_tag_name==''?'other':'other active'" @click="openTopic()"><image :src="moments_tag_name==''?'/static/icon/topic2.png':'/static/icon/topic3.png'" mode="aspectFit"><view>{{moments_tag_name||'参与话题'}}</view> <uni-icons type="forward" size="20" color="#999"/></view>
			<view :class="moments_area_name==''?'other':'other active'" @click="openMap()"><image :src="moments_area_name==''?'/static/icon/location6.png':'/static/icon/location5.png'" mode="aspectFit"/><view>{{moments_area_name||'添加地点'}}</view> <uni-icons type="forward" size="20" color="#999"/></view>
			<view class="other last"><image src="/static/icon/good3.png" mode="aspectFit"/>添加商品(只能添加已经购买的商品~)</view>
			<view class="addBox">
				<view v-for="(item,index) in addGoods" :key="index" class="photos">
					<image :src="toImgSize(item.product_image,200)"  mode="aspectFill" class="logo"/>
					<image src="/static/icon/close3.png" class="close" @click="deleteItem(index,item.id)">
				</view>
				<view class="addPhoto" @click="openGoods()" v-if="addGoods.length<10">+</view>
			</view>
			<view class="button" @click="submit" v-if="fixed">发布动态</view>
		</view>
		<view class="videoShow"  v-if="videoShow">
			<uni-nav-bar title="" leftText="退出" :default="false" @clickLeft="videoShow=false"/>
			<video :src="moments_video" :poster="moments_image[0]" :autoplay="true"/>
		</view>
		<!-- 选择话题弹窗 -->
		<uni-popup type="right" ref="topicPopup">
			<view class="topicPopup">
				<view class="header">
					<input type="text" placeholder="请输入搜索关键词"  v-model="tag_name" @input="getSearchTopic()" maxlength="8"><view @click="closeTopic(2)">取消</view>
				</view>
				<scroll-view scroll-x :scroll-into-view="scrollToView"  scroll-with-animation="true" v-if="tag_name==''">
					<view class="cateBox">
						<view v-for="(item,index) in topicList" :key="index" @click="changeTopicCate(item.id)" class="content" :id="'cate'+item.id">
							<image :src="toImgSize(item.tag_category_album,160,140)" mode="aspectFill"/>
							<view class="text">
								<view>{{item.tag_category_name}}</view>
								<view class="line" v-if="item.id==tag_category_id"></view>
							</view>
						</view>
					</view>
				</scroll-view>
				<view class="searchBox" v-if="tag_name==''">
					<view v-if="moments_tag_name" @click="closeTopic(1)"><text>x</text>不参与任何话题</view>
					<view v-for="(item,index) in subTopicList" :key="index" @click="chooseTopic(item.tag_id,item.tag_name)"><text>#</text>{{item.tag_name}}<text class="number">{{item.tag_count}}</text></view>
				</view>
				<view class="searchBox" v-if="tag_name!==''">
					<view v-if="searchTopic.length==0" @click="addTopic()"><text>#</text>{{tag_name}}<text class="number">0</text></view>
					<view v-for="(item,index) in searchTopic" :key="index" @click="chooseTopic(item.tag_id,item.tag_name)"><text>#</text>{{item.tag_name}}<text class="number">{{item.tag_count}}</text></view>
				</view>
				<view class="bottomFixed"  @click="closeTopic(2)">确定</view>
			</view>
		</uni-popup>

		<!-- 选择商品弹窗 -->
		<uni-popup type="right" ref="goodsPopup">
			<view class="goodsPopup">
				<view class="header">
					<input type="text" placeholder="请输入搜索关键词" @input="getGoods()" v-model="product_name"><view @click="closeGoodPopup">取消</view>
				</view>
				<scroll-view scroll-y class="scrollBox" v-if="goodsRecords>0">
					<view class="content" v-for="(item,index) in goodsList" :key="index" @click="change(item.select,index)">
						<xzw-imgcache :src="toImgSize(item.product_image,200)" mode="aspectFill" class="img-cache"/>
						<view class="info">
							<view>{{item.product_name}}</view>
							<view><text>¥</text>{{item.product_unit_price.toFixed(2)}}</view>
						</view>
						<image src="/static/icon/select_before.png" v-if="item.select==0" class="icon"/>
						<image src="/static/icon/select_after.png" v-if="item.select==1" class="icon"/>
					</view>
				</scroll-view>
				<view class="empty" v-if="goodsRecords==0">
					<image src="/static/icon/good2.png" mode="aspectFit" />
					<view>没有相关商品</view>
				</view>
				<view class="bottomFixed" v-if="goodsRecords>0" @click="closeGoodPopup">确定</view>
			</view>
		</uni-popup>
		
		<xzw-compress ref='wCompress'/>
	</view>
</template>

<script>
    export default {
        data() {
            return {
				videoShow:false,
                moments_id: 0,
                moments_title:'',
                moments_content: '',
                moments_image: [],
                moments_product_id: '',//商品id
                moments_tag_id: '', //选中的话题id
				moments_tag_name:'',//选中的话题名称
                moments_area_name: '', //位置
				moments_longitude: '',//经度
				moments_latitude:'',//纬度
                moments_type: 0 ,//1为图片,4为视频
				moments_draft:1,
				moments_video:'',
				moments_area_id:'',
				topicList:[],
				topicPage:1,
				tag_category_id:'',//选中的话题分类id
				subTopicList:[],
				searchTopic:[],
				goodsPage:1,
				goodsList:[],
				addGoods:[],
				goodsTotal:1,
				goodsRecords:1,
				product_name:'',//搜索商品关键词
				tag_name:'',//搜索话题关键词
				scrollToView:'',
				fixed:true,
				param:'',
				showText:true
            };
        },
        methods: {
			closeGoodPopup(){
				this.showText=true
				this.$refs.goodsPopup.close()
			},
			openTopic(){
				this.$refs.topicPopup.open()
				this.showText=false
			},
			// #ifndef MP-WEIXIN
			out(){
				if(this.moments_image.length>0&this.moments_title!==''&this.moments_content!==''){
					var that = this
					uni.showActionSheet({
						itemList: ['保存为草稿', '不保存'],
						success: e => {
							if (e.tapIndex == 0) {
								this.save()
							} else {
								this.reLaunch('/find/find')
							}
						}
					})
				}else{
					this.reLaunch('/find/find')
				}
			},
			// #endif
			openMap(){
				var that=this
				uni.chooseLocation({
					success: function (res) {
						that.moments_area_name=res.name
						that.moments_longitude=res.longitude
						that.moments_latitude=res.latitude
					}
				})
			},
			save(){
				if(this.moments_id==0){
					var url="index.php?mdu=moments&ctl=Base&met=add&typ=json"
				}else{
					var url="index.php?mdu=moments&ctl=Base&met=edit&typ=json"
				}
				this.$get(url,{
					moments_video:this.moments_video,
					moments_id: this.moments_id,
					moments_draft:0,
					moments_title:this.moments_title,
					moments_content: this.moments_content,
					moments_area_id: this.moments_area_id,
					moments_tag_id: this.moments_tag_id,
					moments_image: this.moments_image,
					moments_type: this.moments_type,
					moments_area_name: this.moments_area_name,
					moments_longitude: this.moments_longitude,
					moments_latitude: this.moments_latitude,
				}).then(res => {
					if (res.status == 200) {
						this.toast('保存成功')
						setTimeout(()=>{
							this.reLaunch('/find/find')
						},500)
					} else {
						this.toast(res.msg)
					}
				})
			},
			deleteItem(index,id){
				this.addGoods.splice(index,1)
				for(var i in this.goodsList){
					if(this.goodsList[i].id==id){
						this.goodsList[i].select=0
					}
				}
			},
			change(e,index){
				if(e==0&this.addGoods.length>9){
					this.toast('最多只能添加十件商品')
				}else{
					if(e==0){
						this.goodsList[index].select=1
						this.addGoods.push(this.goodsList[index])
					}else{
						this.goodsList[index].select=0
						this.addGoods.shift(this.goodsList[index])
					}
					this.goodsList.splice(0,0)
				}
			},
			openGoods(){
				if(this.goodsList==''){
					this.getGoods()
				}
				this.$refs.goodsPopup.open()
				this.showText=false
			},
			// 获取添加的商品
			getGoods(){
				this.$get('index.php?mdu=moments&ctl=Base&met=product&typ=json',{
					product_name:this.product_name,
					page:this.goodsPage,
					rows:100
				})
				.then(res => {
					this.goodsRecords=res.data.records
					this.goodsTotal=res.data.total
					var goodsList=res.data.items
					for(var i in goodsList){
						if(this.addGoods.length>0){
							for(var j in this.addGoods){
								if(goodsList[i].id==this.addGoods[j].id){
									goodsList[i].select=1
								}
								if(goodsList[i].id!==this.addGoods[j].id&!goodsList[i].select){
									goodsList[i].select=0
								}
							}
						}else{
							goodsList[i].select=0
						}
					}
					this.goodsList=goodsList
				})
			},
			//获取参与的话题
			changeTopicCate(id){
				this.tag_category_id=id
				this.getSubTopic()
				// 点击后滚动
				this.$nextTick(function() {
					this.scrollToView = 'cate'+id
				});
			},
			getTopic(){
				this.$get('index.php?mdu=moments&ctl=TagCategory&met=lists&typ=json',{
					page:this.topicPage,
					rows:100
				})
				.then(res => {
					this.topicList=res.data.items
					this.tag_category_id=this.topicList[0].tag_category_id
					this.getSubTopic()
				})
			},
			getSubTopic(){
				this.$get('index.php?mdu=moments&ctl=Tag&met=lists&typ=json',{
					tag_category_id:this.tag_category_id,
					page:1,
					rows:100
				}).then(res => {
					this.subTopicList=res.data.items
				})
			},
			getSearchTopic(){
				this.$get('index.php?mdu=moments&ctl=Tag&met=lists&typ=json',{
					tag_name:this.tag_name,
					page:1,
					rows:100
				}).then(res => {
					this.searchTopic=res.data.items
				})
			},
			addTopic(){
				this.$get('index.php?mdu=moments&ctl=Tag&met=add&typ=json',{
					tag_name:this.tag_name,
					tag_category:this.tag_category_id
				}).then(res => {
					this.$refs.topicPopup.close()
					this.tag_name=''
					this.moments_tag_id=res.data.tag_id
					this.moments_tag_name=res.data.tag_name
					this.getSubTopic()
				})
			},
			closeTopic(e){
				this.showText=true
				this.$refs.topicPopup.close()
				this.tag_name=''
				if(e==1){
					this.moments_tag_name=''
					this.moments_tag_id=''
				}
			},
			chooseTopic(moments_tag_id,moments_tag_name){
				this.showText=true
				this.$refs.topicPopup.close()
				this.tag_name=''
				this.moments_tag_id=moments_tag_id
				this.moments_tag_name=moments_tag_name
			},
			submit(){
				this.moments_product_id=''
				if(this.addGoods!==''){
					for(var i in this.addGoods){
						this.moments_product_id+=','+this.addGoods[i].id
					}
				}
				this.moments_product_id=this.moments_product_id.slice(1)
				if(this.moments_image.length==0){
					this.toast('请选择要上传的图片或视频')
				}else{
					uni.showLoading({
					   title: '发布中...',
					   mask:true
					});
					if(this.moments_id>0){
						var url='index.php?mdu=moments&ctl=Base&met=edit&typ=json'
					}else{
						var url='index.php?mdu=moments&ctl=Base&met=add&typ=json'
					}
					this.$post(url, {
						moments_video:this.moments_video,
						moments_id: this.moments_id,
						moments_draft:1,
						moments_title:this.moments_title,
						moments_content: this.moments_content,
						moments_area_id: this.moments_area_id,
						moments_area_name: this.moments_area_name,
						moments_tag_id: this.moments_tag_id,
						moments_product_id: this.moments_product_id,
						moments_longitude: this.moments_longitude,
						moments_latitude: this.moments_latitude,
						moments_image: this.moments_image,
						moments_type: this.moments_type
					}).then(res => {
						uni.hideLoading()
						if (res.status == 200) {
							this.toast('发布成功')
							setTimeout(()=>{
								this.reLaunch('/find/find')
							},500)
						} else {
							this.toast(res.msg)
						}
					})
				}
			},
			select(index){
				var that = this
				uni.showActionSheet({
				    itemList: ['删除', '预览'],
				    success: e => {
						if (e.tapIndex == 0) {
							if(this.moments_type==1){
								that.moments_image.splice(index,1)
							}else{
								that.moments_image.splice(index,1)
								this.moments_video=''
								this.moments_type=0
							}
						}else{
							if(that.moments_type==1){
								uni.previewImage({
									urls: that.moments_image,
									current: index,
									indicator:"default"
								})
							}else{
								that.videoShow=true
							}
						}
					}
				})
			},
            upload() {
				if(this.moments_type==1){
					this.chooseImage()
				}else if(this.moments_type==4){
					this.chooseVideo()
				}else{
					var that = this
					uni.showActionSheet({
					    itemList: ['图片', '视频'],
					    success: e => {
					        if (e.tapIndex == 0) {
								that.chooseImage()
					        } else {
								that.chooseVideo()
					        }
					    }
					})
				}
            },
			chooseImage(){
				this.moments_type=1
				uni.chooseImage({
				    count: 9,
				    sizeType: ['compressed'],
				    sourceType: ['album', 'camera'],
				    success: res => {
						if(res.tempFiles.length<10){
							uni.showLoading({
							   title: '上传中...',
							   mask:true
							});
							for(var i in res.tempFiles){
								if(res.tempFiles[i].size<100000){
									this.uploadFile(res.tempFiles[i].path)
								}else{
									this.$refs.wCompress.start(res.tempFiles[i].path, {
										pixels: 500000,
										quality: 1, 
										type: 'png', 
										base64: false, 
									}).then((compress)=>{
										this.uploadFile(compress)
									})
								}
							}
						}else{
							this.toast('最多只能上传9张图片!')
						}
					}
				})
			},
			uploadFile(path){
				uni.uploadFile({
					url: this.baseUrl + '/index.php?ctl=Media&met=uploadImage&typ=json',
					filePath: path,
					name: 'upfile',
					success: (res) => {
						uni.hideLoading();
						this.moments_image.push(JSON.parse(res.data).data.url)
					}
				})
			},
			chooseVideo(){
				this.moments_type=4
				var that=this
				uni.chooseVideo({
				    count: 1,
				    sourceType: ['camera', 'album'],
				    success: function(res) {
						uni.showLoading({
						    title: '视频上传中...',
							mask:true
						});
				        uni.uploadFile({
				            url: that.baseUrl + '/index.php?ctl=Media&met=uploadMoments&typ=json',
				            filePath: res.tempFilePath,
				            name: 'upfile',
				            success: (res) => {
								uni.hideLoading()
								that.moments_image.push(JSON.parse(res.data).data.cover)
								that.moments_video=JSON.parse(res.data).data.url
				            }
				        })
				    }
				});
			},
			getDraft(){
				this.$get('index.php?mdu=moments&ctl=Base&met=detail&typ=json', {
					moments_id:this.moments_id
				}).then(res => {
					this.moments_video=res.data.moments_video
					this.moments_title=res.data.moments_title
					this.moments_content=res.data.moments_content
					if(res.data.moments_tag_id!==''){
						this.moments_tag_id=res.data.moments_tag[0].tag_id
						this.moments_tag_name=res.data.moments_tag[0].tag_name
					}
					this.moments_image=res.data.moments_image
					this.moments_type=res.data.moments_type
					this.moments_area_name=res.data.moments_area_name
					this.moments_longitude=res.data.moments_longitude
					this.moments_latitude=res.data.moments_latitude
				})
			}
        },
		onLoad(e) {
			if(this.$state.hasLogin){
				if(e.moments_id){
					this.moments_id=e.moments_id
					this.getDraft()
				}
				this.getTopic()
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
    page {
        background-color: #FFFFFF;
    }
    .container {
		.videoShow {
			position: fixed;
			top: 0upx;
			left: 0;
			bottom: 0;
			right: 0;
			video{
				width: 100%;
				height: 100%;
			}
		}
        .main {
            padding: 50upx 20upx 0;
			/* #ifndef MP-WEIXIN */
			.close {
			    margin: 0 0 20upx 10upx;
			}
			/* #endif */
            .addBox {
                margin: 0 0 20upx 0;
                display: flex;
                flex-wrap: wrap;
                .addPhoto {
                    color: #999999;
                    font-size: 70upx;
                    width: 226upx;
                    height: 226upx;
                    display: flex;
					align-items: center;
					justify-content: center;
                    border-radius: 10upx;
                    border: 1upx solid #DDDDDD;
                }
                .photos {
					position: relative;
                    .logo {
                        margin: 0 10upx 0 0;
                        width: 226upx;
                        height: 226upx;
                        border-radius: 10upx;
                    }
                    .logo:nth-child(3n) {
                        margin: 0;
                    }
					.close{
						top:-10upx;
						right: 0;
						height: 36upx;
						width: 36upx;
						position: absolute;
					}
					.playButton{
						width: 50upx;
						height: 50upx;
						position: absolute;
						left:50%;
						top:50%;
						transform: translate(-50%,-50%);
					}
                }
            }
            .title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                height: 100upx;
                border-bottom: 1upx solid #DDDDDD;
                input {
                    font-size: 32upx;
                }
                text {
                    margin: 0 10upx 0 0;
                    font-size: 28upx;
                    color: #999999;
                }
            }
            .content {
                border-bottom: 1upx solid #DDDDDD;
                textarea {
					max-height: 300upx;
                    width: 100%;
                    padding: 10upx 0;
                    font-size: 30upx;
                }
            }
            .other {
                position: relative;
                border-bottom: 1upx solid #DDDDDD;
                height: 100upx;
                display: flex;
                align-items: center;
                font-size: 28upx;
				image {
				    margin: 0 10upx 5upx 0;
				    height: 36upx;
				    width: 36upx;
				}
				view{
					width: 600upx;
					overflow: hidden;
					display: -webkit-box;
					-webkit-line-clamp: 1;
					-webkit-box-orient: vertical;
				}
                .uni-icons {
                    position: absolute;
                    right: 0;
					top:50%;
					transform: translateY(-50%);
                }
            }
			.active{
				color: #7499CE;
			}
			.last{
			   border: none;
			}
            .button {
				margin: 40upx auto;
				width: 670upx;
				height: 76upx;
				background-color:$mainColor;
				border-radius: 43upx;
				color: #fff;
				display: flex;
				align-items: center;
				justify-content: center;
				font-size: 28upx;
            }
        }
		.goodsPopup{
			width: 750upx;
			background-color: #fff;
			height: 100vh;
			box-sizing: border-box;
			/* #ifndef MP-WEIXIN */
			padding: var(--status-bar-height) 20upx 0;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			padding: 0 20upx;
			/* #endif */
			.header{
				margin: 0 0 20upx 0;
				height: 100upx;
				display: flex;
				align-items: center;
				justify-content: space-between;
				font-size: 28upx;
				input{
					padding:0 0 0 30upx;
					font-size: 28upx;
					background-color: #f1f1f1;
					border-radius: 30upx;
					width: 600upx;
					height: 64upx;
				}
			}
			.scrollBox{
				height: 80%;
				.content{
					padding: 10upx 0;
					display: flex;
					align-items: center;
					position: relative;
					.img-cache{
						height: 120upx;
						width: 120upx;
						margin: 0 20upx 0 0;
					}
					.info{
						width: 500upx;
						font-size: 28upx;
						view:first-child{
							height: 80upx;
							overflow: hidden;
							display: -webkit-box;
							-webkit-line-clamp: 2;
							-webkit-box-orient: vertical;
						}
						view:last-child{
							font-size: 20upx;
							color:$redColor;
						}
					}
					
					.icon{
						position: absolute;
						right: 0;
						height: 40upx;
						width: 40upx;
					}
				}
			}
			.empty {
				text-align: center;
				font-size: 28upx;
				font-weight: bold;
				image {
					width: 82upx;
					height: 82upx;
					margin: 50% 0 30upx;
				}
			}
		}
		.bottomFixed{
			border-radius: 43upx;
			position: absolute;
			left: 50%;
			transform: translateX(-50%);
			bottom: 20upx;
			height: 76upx;
			width: 670upx;
			color: #fff;
			background-color: $mainColor;
			font-size: 32upx;
			display:flex;
			align-items: center;
			justify-content: center;
		}
		.topicPopup{
			width: 750upx;
			background-color: #fff;
			height: 100vh;
			box-sizing: border-box;
			/* #ifndef MP-WEIXIN */
			padding: var(--status-bar-height) 20upx 0;
			/* #endif */
			/* #ifdef MP-WEIXIN */
			padding: 0 20upx;
			/* #endif */
			.header{
				margin: 0 0 10upx 0;
				height: 100upx;
				display: flex;
				align-items: center;
				justify-content: space-between;
				font-size: 28upx;
				input{
					padding:0 0 0 30upx;
					font-size: 28upx;
					background-color: #f1f1f1;
					border-radius: 30upx;
					width: 600upx;
					height: 64upx;
				}
			}
			.cateBox{
				display: flex;
				padding: 0 0 20upx;
				.content{
					position: relative;
					margin: 0 20upx 0 0;
					width: 160upx;
					height: 140upx;
					image{
						width: 160upx;
						height: 140upx;
						border-radius: 20upx;
					}
					.text{
						width: 160upx;
						font-weight: bold;
						font-size: 28upx;
						color: #fff;
						bottom:10upx;
						position: absolute;
						text-align: center;
						z-index: 10;
						.line{
							margin: 0 auto;
							width: 50upx;
							height: 5upx;
							background-color: #fff;
						}

					}
				}
				.content:after{
					border-radius: 20upx;
				    position: absolute;
				    top: 0;
				    left: 0;
				    content: "";
				    background:rgba(0,0,0,0.2);
				    z-index: 1;
				    width: 100%;
				    height: 100%;
				}
			}
			.searchBox{
				margin: 0 10upx;
				view{
					display: flex;
					align-items: center;
					height: 80upx;
					font-size: 30upx;
					border-bottom: 1upx solid #ddd;
					text{
						margin: 0 10upx 0 0;
					}
					.number{
						display: inline-block;
						margin: 0 0 0 15upx;
						border-radius: 30upx;
						text-align: center;
						padding: 0 10upx;
						height: 30upx;
						line-height: 30upx;
						font-size: 20upx;
						background-color: #E5E5E5;
					}
				}
				view:last-child{
					border: none;
				}
			}

			.empty {
				position: absolute;
				top: 0;
				left: 50%;
				transform: translateX(-50%);
				text-align: center;
				image {
					width: 82upx;
					height: 82upx;
					margin: 370upx 0 40upx 0;
				}
				.first {
					font-size: 28upx;
					font-weight: bold;
				}
			}
		}
    }
</style>
