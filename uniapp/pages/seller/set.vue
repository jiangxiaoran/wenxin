<template>
	<view class="container">
		<!-- #ifndef MP-WEIXIN -->
		<uni-nav-bar title="店铺设置"/>
		<!-- #endif -->
		<view class="main" v-if="show">
			<view class="sub">
				<view class="left"><text>店铺名称</text></view>
				<input type="text"  v-model="store_name" maxlength="8" disabled="true">
			</view>
			<view class="sub">
				<view class="left"><text>店铺logo</text><text>建议200*200</text></view>
				<image class="logo" :src="store_logo" @click="upLoad(3)" v-if="store_logo!==''"/>
				<view class="add add3" v-if="store_logo==''"  @click="upLoad(3)">
					<image src="/static/icon/photo.png" />
				</view>
			</view>
			<view class="sub">
				<view class="left"><text>店铺横幅</text><text>手机端</text><text>建议750*480</text></view>
				<image class="banner" :src="mobile_store_banner" v-if="mobile_store_banner!==''" mode="aspectFill" @click="upLoad(1)"/>
				<view class="add" v-if="mobile_store_banner==''"  @click="upLoad(1)">
					<image src="/static/icon/photo.png" />
				</view>
			</view>
			<view class="sub">
				<view class="left"><text>店铺横幅</text><text>电脑端</text><text>建议1200*240</text></view>
				<image class="banner banner2" :src="store_banner" v-if="store_banner!==''" mode="aspectFill"  @click="upLoad(2)"/>
				<view class="add add2" v-if="store_banner==''"  @click="upLoad(2)">
					<image src="/static/icon/photo.png" />
				</view>
			</view>
			<view class="sub">
				<view class="left"><text>店铺电话</text></view>
				<input type="text" placeholder="店铺电话" v-model="store_tel" maxlength="14" @input="input($event)"> 
			</view>
			<view class="sub">
				<view class="left"><text>QQ</text></view>
				<input type="number" placeholder="QQ" v-model="store_qq" maxlength="10"> 
			</view>
			<view class="sub">
				<view class="left"><text>阿里旺旺</text></view>
				<input type="text" placeholder="阿里旺旺" v-model="store_ww" maxlength="20">
			</view>
			<view @click="submit" class="button">保存信息</view>
		</view>
		<!-- 图片压缩 -->
		<xzw-compress ref='wCompress'/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				store_logo:'',
				store_name:'',
				store_qq:'',
				store_tel:'',
				store_ww:'',
				store_banner:'',
				mobile_store_banner:'',
				show:false
			};
		},
		methods: {
			input(e){
			    var val=e.target.value.replace(/[^0-9-]+/,'')
			    this.$nextTick(() => {
			     this.store_tel=val
			    })
			  },
			upLoad(type) {
				uni.chooseImage({
					count: 1,
					sizeType: ['compressed'],
					sourceType: ['album'],
					success: res => {
						uni.showLoading({
						   title: '上传中...',
						   mask:true
						});
						if(res.tempFiles[0].size<100000){
							this.uploadFile(res.tempFilePaths[0])
						}else{
							this.$refs.wCompress.start(res.tempFilePaths[0], {
								pixels: 200000,
								quality: 0.9, 
								type: 'png', 
								base64: false, 
							}).then((compress)=>{
								this.uploadFile(compress)
							})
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
						if(type==1){
							this.mobile_store_banner = JSON.parse(res.data).data.url
						}else if(type==2){
							this.store_banner = JSON.parse(res.data).data.url
						}else{
							this.store_logo=JSON.parse(res.data).data.url
						}
					}
				})
			},
			getList() {
				this.$get('administrator.php?mdu=seller&ctl=Store_Base&met=get&typ=json')
				.then(res => {
					if(res.status==200){
						this.store_name=res.data.store_name
						if(res.data.store_logo!==''){
							this.store_logo=this.toImgSize(res.data.store_logo,200)
						}
						this.store_banner=res.data.info.store_banner
						this.mobile_store_banner=res.data.info.mobile_store_banner
						this.store_tel=res.data.info.store_tel
						this.store_qq=res.data.info.store_qq
						this.store_ww=res.data.info.store_ww
						this.show=true
					}else{
						this.toast(res.msg)
						setTimeout(()=>{
							this.reLaunch('/user/user')
						},1000)
					}
				})
			},
			submit() {
				if(this.store_tel.length<10){
					this.toast('店铺电话不正确')
				}else{
					return
					this.$post('administrator.php?mdu=seller&ctl=Store_Base&met=edit&typ=json',{
						store_logo:this.store_logo,
						store_banner:this.store_banner,
						mobile_store_banner:this.mobile_store_banner,
						store_tel:this.store_tel,
						store_qq:this.store_qq,
						store_ww:this.store_ww
					}).then(res => {
						this.toast(res.msg)
						if(res.status==200){
							setTimeout(()=>{
								this.jump('/seller/seller')
							},500)
						}
					})
				}

			}
		},
		onLoad() {
			if(this.$state.hasLogin){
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
	page{
		background-color: #fff;
	}
	.container{
		.main{
			padding:20upx;
			.sub{
				padding: 25upx 0;
				display: flex;
				align-items: center;
				font-size: 28upx;
				border-bottom: 1upx solid #ddd;
				.left{
					width: 168upx;
					text{
						display: block;
						color: #999999;
						font-size: 20upx;
					}
					text:nth-child(1){
						color: #333;
						font-size: 28upx;
					}
				}
				.logo{
					width: 172upx;
					height: 172upx;
					border-radius: 10upx;
				}
				.banner{
					width: 300upx;
					height: 192upx;
					border-radius: 10upx;
				}
				.banner2{
					width: 500upx;
					height: 100upx;
				}
				.add{
					width: 300upx;
					height: 192upx;
					border-radius: 10upx;
					border: 2upx solid #ddd;
					position: relative;
					image{
						position: absolute;
						left: 50%;
						top:50%;
						transform: translate(-50%,-50%);
						width: 42upx;
						height: 42upx;
					}
				}
				.add2{
					width: 500upx;
					height: 100upx;
				}
				.add3{
					width: 172upx;
					height: 172upx;
				}
				input{
					font-size: 28upx;
				}
			}
			.button{
				width:710upx;
				height:76upx;
				background-color: $mainColor;
				border-radius:43upx;
				font-size: 32upx;
				color: #fff;
				text-align: center;
				line-height: 76upx;
				margin: 60upx auto 30upx;
			}
		}
	}
</style>