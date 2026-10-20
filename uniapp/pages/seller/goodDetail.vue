<template>
	<view class="container">
		<!-- #ifdef APP-PLUS -->
		<uni-status-bar/>
		<!-- #endif -->
		<!-- #ifndef MP-WEIXIN -->
		<view class='headerBox' :style="{ opacity: 1-opaStatus}">
			<view class="left" @click="goback()"><uni-icons type="back" color="#fff" size="24"/></view>
		</view>
		<view class='headerBox headerBox_after' :style="{opacity:opaStatus}">
			<view class="left" @click="goback()"><uni-icons type="back" size="24"/></view>
			<view class="center">商品详情</view>
		</view>
		<!-- #endif -->
		<view class="lunboBox">
			<video  :src="goodInfo.product_video" :poster="goodInfo.product_video_cover" v-show="isPlay" ref="video"  object-fit="cover"  @ended="isPlay=false" @pause="isPlay=false" :autoplay="true"/>
			<swiper circular="true" @change="swiperChange" v-if="!isPlay">
				<swiper-item v-for="(item ,index) in lunboList" :key="index">
					<xzw-imgcache :src="item" mode="aspectFill" @click="previewImage(index)" class="img-cache"/>
					<image src="/static/icon/play.png"  v-if="index==0&goodInfo.product_video!==''" @click="playVideo()" class="playButton">
				</swiper-item>
			</swiper>
			<view v-if="!isPlay">{{current+1}}/{{lunboList.length}}</view>
		</view>
		<!-- 商品价格 -->
		<view class="goodsInfo">
			<view class="name"><text v-if="goodInfo.kind_id==1202">虚拟</text>{{goodInfo.product_name}}</view>
			<view class="number">利润率{{goodInfo.product_retail_min_rate}}%~{{goodInfo.product_retail_max_rate}}%</view>
			<view class="bottom">
				<view class="price"  v-if="goodInfo.store_is_distributor"><text>¥</text>{{goodInfo.item_sale_price}}</view>
				<view class="sales">销量{{productInfo.product_sale_num||0}}</view>
			</view>
		</view>
		
		<!-- 已选规格 -->
		<view class="specSelectBox" @click="$refs.addPopup.open()" v-if="goodInfo.store_is_distributor">
			<text class="left">已选</text>
			<view class="center">
				<view v-if="goodInfo.item_name==''">默认规格</view>
				<view v-for="(item,index) in goodInfo.item_name" :key="index" v-if="goodInfo.item_name!==''">{{item}}<text v-if="index!==goodInfo.item_name.length-1">/</text></view>
			</view>
			<uni-icons type="more-filled" size="16" color="#999"/>
		</view>

		<!-- 评价 -->
		<view class='evaluate' @click="jump('/goods/evaluate?item_id='+goodInfo.item_id)">
			<view class='header'>
				<view class="left"><text>评价</text><text class='number'>{{productInfo.product_evaluation_num?productInfo.product_evaluation_num:0}}人评价</text></view>
				<view class="right">
					好评度{{productInfo.evaluation_percent||100}}%
					<uni-icons type="arrowright" size="12" color="#CDCDCD" class="arrowright" />
				</view>
			</view>
			<view class="commentBox" v-for="(item,index) in comment" :key="index">
				<view class="middle" v-if="comment!==''">
					<image :src="item.user_avatar" mode="aspectFill"/>
					<view class="right">
						<view class='name' v-if="item.comment_is_anonymous==1">{{item.user_nickname.slice(0,1)+'**'}}</view>
						<view class='name' v-if="item.comment_is_anonymous==0">{{item.user_nickname}}</view>
						<uni-rate size="10" disabled margin="1" :value="item.comment_scores" max='5'/>
					</view>
				</view>
				<view class="bottom" v-if="comment!==''">
					<view class='content'>{{item.comment_content}}</view>
					<scroll-view scroll-x class="img" v-if="item.comment_image">
						<view class="scrollBox">
							<view v-for="(item2,index2) in item.comment_image" :key="index2">
								<image :src="item2" mode="aspectFill" />
							</view>
						</view>
					</scroll-view>
				</view>
			</view>
			<view class='more' v-if="comment.length!==0">查看全部评价</view>
		</view>
		<!-- 店铺 -->
		<view class='shopBox'>
			<view class='shopInfo'>
				<view class='left'>
					<image :src="store_info.store_logo" mode="aspectFill"/>
					<view class='content'>
						<view class='shopName'>{{store_info.store_name}}</view>
						<view class="number">
							<view class="bg"><uni-rate size="10" disabled margin="0" :value="store_result" max='5' color="#fff"/></view>
							<text class="text">综合体验</text>
						</view>
					</view>
				</view>
				<view class='right'>
					<view>发货速度 {{store_deliverycredit}}</view>
					<view>描述相符 {{store_desccredit}}</view>
					<view>服务态度 {{store_servicecredit}}</view>
				</view>
			</view>
			<view class='shopButton' @click="jump('/seller/store?store_id='+store_info.store_id)">
				<text>进店逛逛</text>
				<text>全部宝贝</text>
			</view>
		</view>
		<!-- 商品详情 -->
		<view class='detailBox' v-if="goodInfo.product_detail">
			<view class="header"><text></text>详情<text></text></view>
			<view v-html="goodInfo.product_detail" class="goodsDetail"></view>
		</view>
		<!-- 底部栏 -->
		<view class="bottomContainer" v-if="bottomShow">
			<view class="left">
				<view class="leftButton" @click="jump('/user/chat?user_id='+store_info.user_id+'&user_nickname='+store_info.store_name+'&item_id='+goodInfo.item_id)">
					<image src="/static/icon/kefu.png" mode="aspectFit" />
					<view>客服</view>
				</view>
				<view class="leftButton" @click="jump('/seller/store?store_id='+store_info.store_id)">
					<image src="/static/icon/shop.png" mode="aspectFit" />
					<view>店铺</view>
				</view>
				<view class="leftButton" @click="reLaunch('/goods/car')">
					<image src="/static/icon/car2.png" mode="aspectFit" />
					<view>购物车</view>
					<text v-if="cartNum>0">{{cartNum}}</text>
				</view>
			</view>
			<view class='right'>
				<view class="addCar" v-if="goodInfo.store_is_distributor" @click="$refs.addPopup.open()">加入购物车</view>
				<view class='rightButton2' v-if="!goodInfo.store_is_distributor" @click="submit()">申请分销商</view>
				<view class='rightButton' v-if="goodInfo.store_is_distributor&!goodInfo.product_is_distributed" @click="add()">立即分销</view>
				<view class='rightButton' v-if="goodInfo.store_is_distributor&goodInfo.product_is_distributed" @click="$refs.addPopup.open()">立即购买</view>
			</view>
		</view>
		<!-- 加入购物车弹窗 -->
		<uni-popup ref="addPopup" type="bottom"> 
			<view class="addPopup">
				<view class="close">
					<image src="/static/icon/close2.png" @click="$refs.addPopup.close()"/>
				</view>
				<view class="info">
					<xzw-imgcache :src="goodInfo.proimg" mode="aspectFill" v-if="goodInfo.proimg!==''" @click="previewImage2(goodInfo.proimg)" class="img-cache"/>
					<xzw-imgcache :src="goodInfo.product_image" mode="aspectFill" v-if="goodInfo.proimg==''" @click="previewImage2(goodInfo.product_image)" class="img-cache"/>
					<view class="right">
						<view class="price" ><text class="moneyType">¥</text><text class="moneyNum">{{goodInfo.item_sale_price}}</text></view>
					</view>
				</view>
				<scroll-view scroll-y class="scrollBox">
					<view class="specBox">
						<view class="content" v-for="(item,index) in goodInfo.product_spec" :key="index">
							<view class="title">{{item.name}}</view>
							<view class="spec">
								<view :class="goodInfo.item_spec[index].item.id==item2.id?'item active':'item'" v-for="(item2,index2) in item.item" :key="index2" @click="changeSpec(index,item2.id)">{{item2.name}}</view>
							</view>
						</view>
					</view>
					<view class="quantity">
						<view class="title">数量</view>
						<xzw-numberBox :value="carNumber" @change="change" :max='goodInfo.item_quantity' :disabled="goodInfo.product_state_id!==1001"/>
					</view>
				</scroll-view>
				<view class="confirmButton normal" v-if="goodInfo.store_is_distributor&goodInfo.item_quantity>0&goodInfo.product_state_id==1001&goodInfo.product_verify_id==3001">
					<view class="left" @click="tap(1)">加入购物车</view>
					<view class="right" v-if="goodInfo.product_is_distributed" @click="tap(2)">直接购买</view>
					<view class='right' v-if="!goodInfo.product_is_distributed" @click="add()">立即分销</view>
				</view>
				<view class="confirmButton red text_center" v-if="!goodInfo.store_is_distributor" @click="submit()">申请分销商</view>
				<view class="confirmButton gray text_center" v-if="goodInfo.item_quantity==0||Number(goodInfo.product_state_id)!==1001||goodInfo.product_verify_id!==3001" @click="$refs.addPopup.close()">暂时缺货</view>
			</view>
		</uni-popup>

		<!-- #ifndef MP-WEIXIN -->
		<xzw-toTop  :style="'right: ' + (scrollTop>600 ? '40upx':'-1000upx')"/>
		<!-- #endif -->
		<!-- #ifdef MP-WEIXIN -->
		<xzw-toTop   v-if="scrollTop>600"/>
		<!-- #endif -->
	</view>
</template>

<script>
	export default {
		data() {
			return {
				opaStatus: 0, //顶部栏透明度
				data: {}, //商品请求参数
				goodInfo: [], //商品详情数组
				productInfo: [], //商品数据数组
				comment: [], //商品评论数组
				store_info: [], //店铺信息
				lunboList: [], //轮播图
				activity_item_row: [],
				item_sale_price: '',
				store_deliverycredit:5.0,
				store_desccredit:5.0,
				store_servicecredit:5.0,
				store_result:5,
				scrollTop:0,
				current:0,//轮播图下标
				isPlay:false,
				bottomShow:false,
				cartNum:0,
				carNumber:1//数量
			};
		},
		methods: {
			previewImage2(e){
				var arr=[]
				arr.push(e)
				uni.previewImage({
					urls: arr,
					current: 0
				})
			},
			//切换规格
			changeSpec(index,e){
				this.goodInfo.item_spec[index].item.id=e
				var arr=[]
				for(var i in this.goodInfo.item_spec){
					arr.push(this.goodInfo.item_spec[i].item.id)
				}
				for (var i =0;i<arr.length;i++) {
					for (var j = 0; j < arr.length; j++) {
						if (arr[j] > arr[j + 1]) {
							var tmp = arr[j]
							arr[j]=arr[j+1]
							arr[j+1]=tmp
						}
					}
				}
				var id=this.goodInfo.product_uniqid[arr.join('-')][0]
				if(this.item_id!==id){
					this.carNumber=1
					this.item_id=id
					this.data = {
						item_id: this.item_id
					}
					this.getDetail()
				}
			},
			change(e) {
				if (e.value < 1) {
					this.carNumber = 1
				} else if (e.value > e.max) {
					this.carNumber = e.value
				} else {
					this.carNumber = e.value
				}
			},
			tap(e){
				this.$refs.addPopup.close()
				if(e==1){
					this.$post('index.php?ctl=Cart&met=add&typ=json', {
						item_id: this.item_id,
						quantity:this.carNumber
					}).then(res => {
						if (res.status == 200) {
							this.getCartNum()
							this.toast('添加成功')
						} else {
							this.toast(res.msg)
						}
					})
				}else{
					this.navTo('/order/orderConfirm?ifcart=0&cart_id='+this.goodInfo.item_id+'|'+this.carNumber)
				}
			},
			add(){
				this.$post('index.php?mdu=supplier&ctl=Product&met=addDistributionProduct&typ=json', {
					product_id: this.goodInfo.product_id
				}).then(res => {
					this.toast(res.msg)
					if(res.status==200){
						this.getDetail()
					}
				})
			},
			submit(){
				this.$post('index.php?mdu=supplier&ctl=Store&met=applyDistritor&typ=json', {
					store_id: this.store_info.store_id
				}).then(res => {
					if(res.status==200){
						this.toast('申请成功')
					}else{
						this.toast(res.msg)
					}
				})
			},
			swiperChange(event) {
				this.current = event.detail.current;
			},
			previewImage(index){
				if(index==0&this.goodInfo.product_video!==''){
					return
				}else{
					uni.previewImage({
						urls: this.goodInfo.item_image_row,
						current: this.goodInfo.item_image_row[index]
					})
				}
			},
			playVideo(){
				this.isPlay = true
				// #ifdef H5
				setTimeout(()=>{
					this.$refs.video.play()
				},100)
				// #endif
			},
			getDetail() {
				this.$get('index.php?&mdu=supplier&ctl=Product&met=item&typ=json', this.data)
					.then(res => {	
						if(res.status==200){
							this.bottomShow=true
							this.productInfo = res.data.product_analytics
							this.store_info = res.data.store_info
							this.store_deliverycredit=Number(res.data.store_info.store_credit.store_deliverycredit.credit).toFixed(1)
							this.store_desccredit=Number(res.data.store_info.store_credit.store_desccredit.credit).toFixed(1)
							this.store_servicecredit=Number(res.data.store_info.store_credit.store_servicecredit.credit).toFixed(1)
							this.store_result=(Number(this.store_deliverycredit)+Number(this.store_desccredit)+Number(this.store_servicecredit))/3
							this.lunboList = res.data.item_row.item_image_row
							this.goodInfo = res.data.item_row
							this.item_id = this.goodInfo.item_id
							this.store_info.store_logo=this.toImgSize(this.store_info.store_logo)
							this.item_sale_price=Number(this.goodInfo.item_sale_price).toFixed(2)
							if(res.data.item_row.product_video_cover){
								this.lunboList.unshift(res.data.item_row.product_video_cover)
							}							
							if (this.productInfo.product_evaluation_num > 0) {
								this.getComment()
							}
							var product_detail=this.goodInfo.product_detail
							product_detail.replace(/<img [^>]*src=['"]([^'"]+)[^>]*>/gi, function (match, capture) {
								 if(capture.indexOf('http')==-1){
									 product_detail=product_detail.replace(match,"<img  style='width:100%;height:auto;display:block' src='https:"+capture+"'/>")
								 }else{
									 product_detail=product_detail.replace(match,"<img  style='width:100%;height:auto;display:block' src='"+capture+"'/>")
								 }	
							});
							this.goodInfo.product_detail=product_detail
							// #ifdef H5
							setTimeout(()=>{
								let scrnW = document.body.clientWidth;
							    let scrnSu = scrnW/750;
								if(document.getElementsByClassName("ssd-module-wrap")[0]!==undefined){
									if(scrnSu<1){
								        let contentImg = document.getElementsByClassName("ssd-module-wrap")[0];
										contentImg.style.transform = "scale(0.5)"
								        contentImg.style.transform = "scale('"+scrnSu+")"
								        contentImg.style.transformOrigin = "0 0"
								    }
									let height = document.getElementsByClassName("ssd-module-wrap")[0].clientHeight;
									height = height*scrnSu
									let CententBox = document.getElementsByClassName("goodsDetail")[0]
									CententBox.style.height = height+"px"
								}
							},1000)
							// #endif
						}else{
							this.toast('无访问权限!')
							setTimeout(()=>{
								this.reLaunch('/index/index')
							},1000)
						}
					})
			},
			getComment() {
				this.$get('index.php?ctl=Product&met=comment&typ=json', {
					item_id: this.goodInfo.item_id
				}).then(res => {
					this.comment = res.data.items.splice(0,1)
				})
			},
			getCartNum() {
				this.$get('index.php?ctl=User_Account&met=getCartNum&typ=json')
				.then(res => {
					this.cartNum=res.data.cart_count>99?99:res.data.cart_count
				})
			}
		},
		// #ifndef MP-WEIXIN
		onPageScroll(e) {
			this.scrollTop=e.scrollTop
			this.opaStatus = e.scrollTop / 200
		},
		// #endif
		onShow(){
			if(this.$state.hasLogin){
				this.getCartNum()
			}
		},
		onLoad(e) {
			if(this.$state.hasLogin){
				this.ifParam(e)
				if (e.product_id) {
					this.data = {
						product_id: e.product_id
					}
				} else {
					this.data = {
						item_id: e.item_id
					}
				}
				this.getDetail()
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
		padding: 0 0 120upx 0;

		/* #ifndef MP-WEIXIN */
		.headerBox {
			display: flex;
			align-items: center;
			position: fixed;
			z-index: 100;
			width: 100%;
			height: 80upx;
			left: 0;
			top:var(--status-bar-height);
			.left{
				position: absolute;
				left: 10upx;
				height: 60upx;
				width: 60upx;
				border-radius: 50%;
				background-color: rgba(0,0,0,0.3);
				.uni-icons{
					line-height: 60upx;
				}
			}
			.right{
				position: absolute;
				right: 10upx;
				height: 60upx;
				width: 60upx;
				border-radius: 50%;
				background-color: rgba(0,0,0,0.3);
				text-align: center;
				image {
					margin: 10upx 0 0 0;
					width: 40upx;
					height: 40upx;
				}
			}
			.center {
				text-align: center;
				width: 750upx;
				font-size: 32upx;
			}
		}

		.headerBox_after {
			background-color: #fff;
			.left,.right{
				background-color: #fff;
			}
		}
		/* #endif */

		.lunboBox {
			/* #ifdef APP-PLUS */
			margin:var(--status-bar-height) 0 0 0;
			/* #endif */
			height: 750upx;
			width: 750upx;
			position: relative;
			video{
				width: 750upx;
				height: 750upx;
			}
			swiper {
				width: 100%;
				height: 750upx;
				position: relative;
				.img-cache {
					width: 100%;
					height: 100%;
				}
				.playButton{
					left: 50%;
					top:50%;
					transform: translate(-50%,-50%);
					position: absolute;
					width: 120upx;
					height: 120upx;
				}
			}
			view{
				display: flex;
				justify-content: center;
				align-items: center;
				padding: 0 25upx;
				height: 40upx;
				border-radius: 40upx;
				font-size: 22upx;
				position: absolute;
				bottom: 20upx;
				right: 20upx;
				color: #fff;
				background-color: rgba(0, 0, 0, 0.2);
			}
		}

		.goodsInfo {
			padding: 32upx 20upx 22upx;
			background-color: #fff;
			.name {
				font-size: 28upx;
				font-weight: bold;
				text{
					font-weight: normal;
					color: #fff;
					padding: 0 8upx;
					border-radius: 10upx;
					font-size: 24upx;
					margin-right: 5upx;
					background-color: #FF5B3D;
				}
			}
			.number{
				color: $redColor;
				font-size: 28upx;
				margin: 10upx 0 10upx 0;
			}
			.bottom{
				display: flex;
				align-items: center;
				justify-content: space-between;
				.price{
					font-weight: bold;
					color: $redColor;
					font-size: 44upx;
					text{
						font-size: 28upx;
					}
				}
				.sales{
					color: #999999;
					font-size: 20upx;
				}
			}
		}
		.specSelectBox{
			padding: 30upx 20upx;
			font-size: 24upx;
			background-color: #fff;
			border-top: 1upx solid #d8d8d8;
			display: flex;
			justify-content: space-between;
			.left{
				color: #999;
				margin: 0 20upx 0 0;
			}
			.center{
				flex:1;
				display: flex;
				align-items: center;
				flex-wrap: wrap;
				margin: 0 20upx 0 0;
			}
		}
		.evaluate {
			margin: 20upx 0;
			padding: 28upx 22upx;
			background-color: #fff;
			.header {
				display: flex;
				justify-content: space-between;
				font-size: 24upx;
				color: #999;
				.number {
					margin: 0 0 0 40upx;
				}
			}
			.commentBox{
				.middle {
					display: flex;
					margin: 24upx 0;
					image {
						width: 60upx;
						height: 60upx;
						border-radius: 50%;
						margin: auto 24upx auto 0;
					}
				
					.right {
						font-size: 24upx;
						.uni-rate {
							margin: 13upx 0 0 -3upx;
						}
					}
				}
				.bottom {
					.content {
						font-size: 24upx;
						overflow: hidden;
						display: -webkit-box;
						-webkit-line-clamp: 1;
						-webkit-box-orient: vertical;
					}
					.img {
						.scrollBox{
							display: flex;
							view{							
								margin: 10upx 10upx 0 0;
								width: 172upx;
								height: 172upx;
								image {
									width: 172upx;
									height: 172upx;
								}
							}
						}
					}
				}
			}
			.more {
				width: 226upx;
				height: 60upx;
				border: 1upx #999 solid;
				text-align: center;
				line-height: 60upx;
				font-size: 24upx;
				border-radius: 30upx;
				margin: 30upx auto 0;
			}
		}

		.shopBox {
			background-color: #fff;
			padding: 46upx 20upx 34upx;
			.shopInfo {
				display: flex;
				justify-content: space-between;
				align-items: center;
				height: 120upx;
				.left {
					display: flex;
					image {
						background-color: #eee;
						width: 98upx;
						height: 98upx;
						margin: 0 30upx 0 0;
						border-radius: 6upx;
					}
					.content {
						margin: auto 0;
						font-size: 20upx;
						.shopName {
							font-size: 30upx;
							font-weight: bold;
						}
						.number{
							margin: 12upx 0 0 0;
							display: flex;
							align-items: center;
							.bg{
								height: 32upx;
								background-color: #DDDDDD;
								padding: 0 8upx;
								border-radius: 27upx;
								display: flex;
								align-items: center;
								.uni-rate{
									box-sizing: border-box;
									padding: 8upx 0 0 0;
								}
							}
							.text{
								margin: 0 0 0 15upx;
							}
						}
					}
				}
				.right {
					margin: auto 0;
					font-size: 20upx;
				}
			}
			.shopButton {
				display: flex;
				justify-content: space-between;
				padding: 36upx 150upx 0;
				text {
					height: 60upx;
					width: 170upx;
					border-radius: 30upx;
					border: 1upx solid #999;
					font-size: 28upx;
					text-align: center;
					line-height: 60upx;
				}
			}
		}

		.detailBox {
			font-size: 26upx;
			text-align: center;
			.header {
				height: 100upx;
				line-height: 100upx;
				text {
					display: inline-block;
					width: 34upx;
					border-top: 1upx solid #333;
					vertical-align: middle;
					margin: 0 12upx;
				}
			}
			.goodsDetail {
				padding: 10upx 0 0 0;
				width: 100%;
				overflow: hidden;
			}
		}

		.bottomContainer {
			z-index: 10;
			height: 100upx;
			width: 100%;
			position: fixed;
			bottom: 0;
			display: flex;
			justify-content: space-between;
			background-color: #fff;
			.left {
				width: 314upx;
				display: flex;
				justify-content: space-around;
				.leftButton {
					width: 33.33%;
					margin: auto;
					font-size: 20upx;
					text-align: center;
					position: relative;
					text{
						background-color: #fff;
						font-size: 18upx;
						position: absolute;
						right: 14upx;
						top:-10upx;
						width: 26upx;
						height: 26upx;
						line-height: 30upx;
						border-radius: 50%;
						border: 1upx solid $redColor;
						color: $redColor;
						text-align: center;
					}
					image {
						height: 40upx;
						width: 40upx;
					}
				}
			}
			.right {
				display: flex;
				margin: 0 20upx 0 0;
				view {
					width: 196upx;
					height: 76upx;
					color: #fff;
					text-align: center;
					display: flex;
					align-items: center;
					justify-content: center;
					font-size: 28upx;
				}
				.addCar {
					background-color: $lightColor;
					border-radius: 38upx 0 0 38upx;
					margin: auto 0 auto 22upx;
				}
				.rightButton2{
					background-color: $mainColor;
					margin: auto;
					border-radius:38upx;
					width: 300upx;
				}
				.rightButton {
					margin: auto;
					background-color: $mainColor;
					border-radius: 0 38upx 38upx 0;
				}
			}
		}
		.goodsDetail {
			background-color: #fff;
			p {
				padding: 0 20upx;
				text-align: left;
				font-size: 28upx !important;
				line-height: 50upx;
				img {
					margin: 0 0 0 -20upx !important;
					width: 750upx !important;
					display: block;
					height: auto !important;
				}
				a {
					text-decoration: none;
					color: #333333;
				}
			}
			ul {
				padding: 20upx;
				list-style: none;
				text-align: left;
				font-size: 24upx;
				line-height: 40upx;
		
				li {
					img {
						width: 750upx;
						display: block;
						height: 100%;
					}
				}
			}
		}
		.addPopup {
			background-color: #fff;
			border-radius: 20upx 20upx 0 0;
			height: 860upx;
			padding: 36upx 24upx 12upx;
			box-sizing: border-box;
			.close {
				text-align: right;
				image {
					height: 34upx;
					width: 34upx;
				}
			}
			.info {
				display: flex;
				margin: -44upx 0 0 0;
				.img-cache {
					width: 206upx;
					height: 206upx;
					margin: 0 36upx 0 0;
					border-radius: 10upx;
				}
				.right {
					flex:1;
					.price {
						margin: 130upx 0 0 0;
						font-size: 28upx;
						color: $redColor;
						.moneyNum {
							font-size: 48upx;
						}
					}
				}
			}
		
			.scrollBox {
				height: 430upx;
				margin: 30upx 10upx 0;
				.specBox {
					.content {
						.title {
							font-size: 28upx;
							font-weight: bold;
							margin: 0 0 30upx 0;
						}
						.spec {
							display: flex;
							flex-wrap: wrap;
							.item {
								margin: 0 38upx 20upx 0;
								font-size: 24upx;
								background-color: #F7F7F7;
								border: 1upx solid #F7F7F7;
								height: 60upx;
								line-height: 60upx;
								text-align: center;
								border-radius: 30upx;
								padding: 0 30upx;
							}
							.active {
								background-color: $lowColor;
								color: $mainColor;
								border: 1upx solid $mainColor;
							}
						}
					}
				}
				.quantity {
					display: flex;
					align-items: center;
					justify-content: space-between;
		
					.title {
						display: inline-block;
						font-size: 28upx;
						font-weight: bold;
					}
				}
			}
			.confirmButton {
				height: 76upx;
				width: 680upx;
				font-size: 28upx;
				color: #fff;
				border-radius: 43upx;
				position: fixed;
				bottom: 20upx;
				margin-bottom: env(safe-area-inset-bottom);
				left: 50%;
				transform: translateX(-50%);
				display:flex;
				justify-content: center;
				view{
					display: flex;
					align-items: center;
					justify-content: center;
				}
				.left{
					text-align: center;
					border-radius: 43upx 0  0 43upx;
					width: 50%;
					background-color: $lightColor;
				}
				.right{
					text-align: center;
					border-radius: 0 43upx 43upx 0;
					width: 50%;
					background-color: $mainColor;
				}
				.left2{
					background-color: $lightColor;
				}
				.right2{
					background-color: $mainColor;
				}
			}
			.gray{
				background-color: #999;
			}
			.red{
				background-color: $mainColor;
			}
		}
	}
</style>
